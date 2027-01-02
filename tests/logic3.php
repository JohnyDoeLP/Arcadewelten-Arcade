<?php
/**
 * Third round: closing a season. This is the one thing in the arcade that
 * cannot be undone - prizes are paid, certificates written, the result posted
 * and every highscore list emptied - so the order of those steps matters as
 * much as the figures.
 *
 * Usage: QA_BOARD=/path/to/board php logic3.php
 */

define('IN_PHPBB', true);
$phpbb_root_path = rtrim(getenv('QA_BOARD') ?: '/home/claude/board', '/') . '/';
$phpEx = 'php';
include $phpbb_root_path . 'common.' . $phpEx;

$db      = $phpbb_container->get('dbal.conn');
$cache   = $phpbb_container->get('cache.driver');
$config  = $phpbb_container->get('config');
$games   = $phpbb_container->get('arcadewelten.arcade.games');
$scores  = $phpbb_container->get('arcadewelten.arcade.scores');
$season  = $phpbb_container->get('arcadewelten.arcade.season');
$certs   = $phpbb_container->get('arcadewelten.arcade.certs');
$prefix  = $table_prefix;

// Closing writes a log entry, which wants a user behind it. A full session is
// not available on the command line, so the few fields it reads are set here.
$user->data = array_merge((array) $user->data, ['user_id' => 2, 'username' => 'admin', 'user_type' => 3]);
$user->ip = '127.0.0.1';

$pass = 0;
$fail = 0;

function check($what, $got, $want)
{
	global $pass, $fail;
	$ok = $got === $want;
	$ok ? $pass++ : $fail++;
	printf("  %s %-52s %s\n", $ok ? '✓' : '✗', $what,
		$ok ? '' : 'erwartet ' . var_export($want, true) . ', bekommen ' . var_export($got, true));
}

function make_user($db, $name)
{
	$r = $db->sql_query('SELECT * FROM ' . USERS_TABLE . ' WHERE user_type = 0 LIMIT 1');
	$tpl = $db->sql_fetchrow($r);
	$db->sql_freeresult($r);
	unset($tpl['user_id']);
	$tpl['username'] = $name;
	$tpl['username_clean'] = strtolower($name);
	$tpl['user_email'] = '';
	$db->sql_query('INSERT INTO ' . USERS_TABLE . ' ' . $db->sql_build_array('INSERT', $tpl));
	return (int) $db->sql_nextid();
}

function make_game($db, $prefix, $name)
{
	$row = [
		'cat_id' => 0, 'game_name' => $name, 'game_desc' => '', 'game_dir' => strtolower($name),
		'game_scorevar' => strtolower($name), 'game_file' => strtolower($name) . '.swf', 'game_image' => '',
		'game_type' => 1, 'game_save_type' => 1, 'game_scoretype' => 1,
		'game_width' => 640, 'game_height' => 480, 'game_active' => 1, 'game_plays' => 7,
		'game_added' => time(), 'game_guest' => 0, 'game_cost' => 0, 'game_reward_play' => 0,
		'game_reward_1' => 0, 'game_reward_2' => 0, 'game_reward_3' => 0, 'game_min_time' => 0,
		'game_max_score' => 0, 'game_rating_sum' => 0, 'game_rating_count' => 0, 'game_touch' => 0,
		'game_not_new' => 1, 'game_topic_id' => 0, 'game_jackpot' => 0, 'game_jackpot_pot' => 0,
		'game_record' => 0, 'game_record_set' => '', 'game_external' => 0, 'game_external_checked' => '',
		'game_base' => 0, 'game_download' => 0, 'game_downloads' => 0, 'game_stamp' => 0,
	];
	$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_games ' . $db->sql_build_array('INSERT', $row));
	return (int) $db->sql_nextid();
}

// record_counts() counts first places across the whole board, so anything else
// standing in a highscore list would decide the ranking instead of the test.
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores');
$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$suffix = substr(md5((string) microtime(true)), 0, 6);
$a = make_user($db, 'SeasA' . $suffix);
$b = make_user($db, 'SeasB' . $suffix);
$c = make_user($db, 'SeasC' . $suffix);

// Three games, so first places can be counted: A takes two, B one, C none.
$g = [];
for ($i = 1; $i <= 3; $i++)
{
	$g[$i] = make_game($db, $prefix, 'Seas' . $i . $suffix);
}

$row = [];
foreach ($g as $i => $id) { $row[$i] = $games->get_game($id); }

$scores->save_score($row[1], $a, 3000);  $scores->save_score($row[1], $b, 2000);  $scores->save_score($row[1], $c, 1000);
$scores->save_score($row[2], $a, 3000);  $scores->save_score($row[2], $b, 2000);  $scores->save_score($row[2], $c, 1000);
$scores->save_score($row[3], $b, 3000);  $scores->save_score($row[3], $a, 2000);  $scores->save_score($row[3], $c, 1000);

$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

echo "Mitglieder $a (2 Rekorde), $b (1 Rekord), $c (0)\n\n";

// ---------------------------------------------------------------------------
echo "Vorschau vor dem Abschluss\n";

$counts = $scores->record_counts();
check('der Beste hat zwei Rekorde', (int) ($counts[$a] ?? 0), 2);
check('der Zweite hat einen', (int) ($counts[$b] ?? 0), 1);
check('wer keinen hat, steht nicht in der Liste', isset($counts[$c]), false);

$keys = array_keys($counts);
check('die Reihenfolge beginnt beim Besten', (int) $keys[0], $a);

$plan = $season->preview();
check('die Vorschau nennt die Gewinner', is_array($plan['users']), true);

// ---------------------------------------------------------------------------
echo "\nAbschluss ohne Leeren der Listen\n";

$before_start = (int) $config['aw_arcade_season_start'];
$certs_before = (int) $db->sql_fetchfield('c', false, $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_certs'));

$season->close(false);

$kept = (int) $db->sql_fetchfield('c', false, $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_scores
	WHERE ' . $db->sql_in_set('game_id', array_values($g))));
check('ohne Leeren bleiben die Bestenlisten stehen', $kept, 9);
check('die Saison beginnt neu', (int) $config['aw_arcade_season_start'] > $before_start, true);

$certs_after = (int) $db->sql_fetchfield('c', false, $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_certs'));

if ($certs->enabled())
{
	// Only who holds a record can be placed: there is no certificate for nobody.
	check('es gibt so viele Urkunden wie Platzierte', $certs_after - $certs_before, 2);

	$none = (int) $db->sql_fetchfield('c', false, $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_certs WHERE user_id = ' . (int) $c));
	check('wer keinen Rekord hält, bekommt keine', $none, 0);

	$r = $db->sql_query('SELECT user_id, cert_place FROM ' . $prefix . 'aw_arcade_certs
		ORDER BY cert_id DESC LIMIT 3');
	$issued = [];
	while ($x = $db->sql_fetchrow($r)) { $issued[(int) $x['cert_place']] = (int) $x['user_id']; }
	$db->sql_freeresult($r);

	check('die Urkunde für Platz 1 gehört dem Besten', $issued[1] ?? 0, $a);
	check('die für Platz 2 dem Zweiten', $issued[2] ?? 0, $b);
}
else
{
	echo "  (Urkunden sind abgeschaltet - übersprungen)\n";
}

// ---------------------------------------------------------------------------
echo "\nAbschluss mit Leeren der Listen\n";

$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$plays_before = (int) $db->sql_fetchfield('game_plays', false, $db->sql_query('SELECT game_plays FROM ' . $prefix . 'aw_arcade_games WHERE game_id = ' . (int) $g[1]));
check('vor dem Leeren hat das Spiel Runden gezählt', $plays_before, 7);

$season->close(true);

$left = (int) $db->sql_fetchfield('c', false, $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_scores'));
check('danach ist keine Bestenliste mehr da', $left, 0);

$plays_after = (int) $db->sql_fetchfield('game_plays', false, $db->sql_query('SELECT game_plays FROM ' . $prefix . 'aw_arcade_games WHERE game_id = ' . (int) $g[1]));
check('der Spielezähler bleibt ohne ausdrückliches Zurücksetzen', $plays_after, 7);

// ---------------------------------------------------------------------------
echo "\nAufräumen\n";

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_certs WHERE ' . $db->sql_in_set('user_id', [$a, $b, $c]));
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores WHERE ' . $db->sql_in_set('game_id', array_values($g)));
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_games WHERE ' . $db->sql_in_set('game_id', array_values($g)));
$db->sql_query('DELETE FROM ' . USERS_TABLE . ' WHERE ' . $db->sql_in_set('user_id', [$a, $b, $c]));
$config->set('aw_arcade_season_start', $before_start);
echo "  Testdaten entfernt\n";

printf("\n%d bestanden, %d durchgefallen\n", $pass, $fail);
exit($fail === 0 ? 0 : 1);
