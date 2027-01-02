<?php
/**
 * Fourth round: everything that touches the forum's currency. Costs, rewards,
 * the jackpot and the prizes a season pays out - the half of close() that an
 * earlier run could not reach because Ultimate Points was not installed.
 *
 * Usage: QA_BOARD=/path/to/board php logic4.php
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
$points  = $phpbb_container->get('arcadewelten.arcade.points');
$jackpot = $phpbb_container->get('arcadewelten.arcade.jackpot');
$season  = $phpbb_container->get('arcadewelten.arcade.season');
$prefix  = $table_prefix;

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

function make_game($db, $prefix, $name, array $over = [])
{
	$row = array_merge([
		'cat_id' => 0, 'game_name' => $name, 'game_desc' => '', 'game_dir' => strtolower($name),
		'game_scorevar' => strtolower($name), 'game_file' => strtolower($name) . '.swf', 'game_image' => '',
		'game_type' => 1, 'game_save_type' => 1, 'game_scoretype' => 1,
		'game_width' => 640, 'game_height' => 480, 'game_active' => 1, 'game_plays' => 0,
		'game_added' => time(), 'game_guest' => 0, 'game_cost' => -1, 'game_reward_play' => -1,
		'game_reward_1' => -1, 'game_reward_2' => -1, 'game_reward_3' => -1, 'game_min_time' => 0,
		'game_max_score' => 0, 'game_rating_sum' => 0, 'game_rating_count' => 0, 'game_touch' => 0,
		'game_not_new' => 1, 'game_topic_id' => 0, 'game_jackpot' => 0, 'game_jackpot_pot' => 0,
		'game_record' => 0, 'game_record_set' => '', 'game_external' => 0, 'game_external_checked' => '',
		'game_base' => 0, 'game_download' => 0, 'game_downloads' => 0, 'game_stamp' => 0,
	], $over);
	$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_games ' . $db->sql_build_array('INSERT', $row));
	return (int) $db->sql_nextid();
}

check('Ultimate Points ist angebunden', $points->active(), true);

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores');
$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$suffix = substr(md5((string) microtime(true)), 0, 6);
$a = make_user($db, 'PayA' . $suffix);
$b = make_user($db, 'PayB' . $suffix);

// ---------------------------------------------------------------------------
echo "\nGuthaben bewegen\n";

$start = (float) $points->balance($a);
$points->add($a, 100);
check('Gutschrift kommt an', (float) $points->balance($a) - $start, 100.0);

$points->subtract($a, 40);
check('Abbuchung wirkt', (float) $points->balance($a) - $start, 60.0);

$points->add($a, -10);
check('ein negativer Betrag bucht nichts', (float) $points->balance($a) - $start, 60.0);

// round() is commercial, so half a cent goes up and a third of one is lost.
$points->add($a, 0.005);
check('ein halber Cent rundet auf', (float) $points->balance($a) - $start, 60.01);

$points->add($a, 0.004);
check('weniger als das fällt weg', (float) $points->balance($a) - $start, 60.01);

// ---------------------------------------------------------------------------
echo "\nWoher ein Betrag kommt: Spiel vor Kategorie vor Vorgabe\n";

$config->set('aw_arcade_cost', 5);

$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_cats ' . $db->sql_build_array('INSERT', [
	'cat_name' => 'PayCat' . $suffix, 'cat_desc' => '', 'cat_image' => '', 'cat_order' => 99,
	'cat_password' => '', 'cat_cost' => 3, 'cat_reward_play' => 2,
	'cat_reward_1' => -1, 'cat_reward_2' => -1, 'cat_reward_3' => -1, 'cat_jackpot' => -1,
	'cat_news_forum' => 0, 'cat_online_hide' => 0, 'cat_show_mode' => 0,
	'cat_show_from' => 0, 'cat_show_to' => 0,
]));
$cat_id = (int) $db->sql_nextid();

$g_default = $games->get_game(make_game($db, $prefix, 'PayDef' . $suffix));
check('ohne eigene Werte gilt die Forenvorgabe', $points->value($g_default, 'cost'), 5.0);

$g_cat = $games->get_game(make_game($db, $prefix, 'PayCatG' . $suffix, ['cat_id' => $cat_id]));
check('die Kategorie schlägt die Vorgabe', $points->value($g_cat, 'cost'), 3.0);

$g_own = $games->get_game(make_game($db, $prefix, 'PayOwn' . $suffix, ['cat_id' => $cat_id, 'game_cost' => 7]));
check('das Spiel schlägt die Kategorie', $points->value($g_own, 'cost'), 7.0);

$g_free = $games->get_game(make_game($db, $prefix, 'PayFree' . $suffix, ['cat_id' => $cat_id, 'game_cost' => 0]));
check('eine ausdrückliche Null bleibt Null', $points->value($g_free, 'cost'), 0.0);

// ---------------------------------------------------------------------------
echo "\nSpielkosten abbuchen\n";

$before = (float) $points->balance($a);
check('bezahlen gelingt', $points->charge($a, $g_own), true);
check('der Preis des Spiels wurde abgebucht', $before - (float) $points->balance($a), 7.0);

$before = (float) $points->balance($a);
check('ein kostenloses Spiel gelingt auch', $points->charge($a, $g_free), true);
check('und kostet nichts', (float) $points->balance($a), $before);

// Jemanden auf fast null setzen und es noch einmal versuchen.
$poor = (float) $points->balance($b);
if ($poor > 0) { $points->subtract($b, $poor); }
check('ohne Guthaben wird abgelehnt', $points->charge($b, $g_own), false);
check('und nichts abgebucht', (float) $points->balance($b), 0.0);

// ---------------------------------------------------------------------------
echo "\nBelohnung für eine Runde\n";

$config->set('aw_arcade_reward_play', 4);
$g_rew = $games->get_game(make_game($db, $prefix, 'PayRew' . $suffix));

$before = (float) $points->balance($a);
$paid = $points->reward_round($a, $g_rew, 500);
check('die Runde wird belohnt', (float) $paid, 4.0);
check('das Guthaben steigt entsprechend', (float) $points->balance($a) - $before, 4.0);

$before = (float) $points->balance($a);
$paid = $points->reward_round($a, $g_rew, 0);
check('für null Punkte gibt es nichts', (float) $paid, 0.0);
check('und das Guthaben bleibt', (float) $points->balance($a), $before);

// ---------------------------------------------------------------------------
echo "\nJackpot\n";

$g_jack_id = make_game($db, $prefix, 'PayJack' . $suffix, ['game_jackpot' => 1, 'game_cost' => 10]);
$g_jack = $games->get_game($g_jack_id);
check('der Jackpot gilt für dieses Spiel', $jackpot->applies($g_jack), true);

$pot_before = (float) $jackpot->pot($g_jack);
$jackpot->on_play($g_jack, 10.0);
$g_jack = $games->get_game($g_jack_id);
$pot_after = (float) $jackpot->pot($g_jack);
check('der Topf wächst mit dem Spielen', $pot_after > $pot_before, true);

// ---------------------------------------------------------------------------
echo "\nSaisonabschluss zahlt aus\n";

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores');
$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$g1 = $games->get_game(make_game($db, $prefix, 'PaySe1' . $suffix));
$g2 = $games->get_game(make_game($db, $prefix, 'PaySe2' . $suffix));
$scores->save_score($g1, $a, 3000);
$scores->save_score($g1, $b, 1000);
$scores->save_score($g2, $a, 3000);
$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$plan = $season->preview();
check('die Vorschau nennt einen Gewinner', count($plan['users']) >= 1, true);

$expect = [];
foreach ($plan['users'] as $uid => $amount) { $expect[(int) $uid] = (float) $amount; }

$before = [];
foreach ($expect as $uid => $amount) { $before[$uid] = (float) $points->balance($uid); }

$season->close(false);

$all_paid = true;
foreach ($expect as $uid => $amount)
{
	$got = (float) $points->balance($uid) - $before[$uid];
	if (abs($got - $amount) > 0.001)
	{
		$all_paid = false;
		printf("    Mitglied %d: erwartet %.2f, bekommen %.2f\n", $uid, $amount, $got);
	}
}
check('jeder Platzierte bekommt genau den vorgesehenen Betrag', $all_paid, true);
echo '    (' . count($expect) . ' Platzierte, zusammen ' . number_format(array_sum($expect), 2) . ")\n";

// ---------------------------------------------------------------------------
echo "\nAufräumen\n";

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores');
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_certs WHERE ' . $db->sql_in_set('user_id', [$a, $b]));
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_games WHERE game_name LIKE "Pay%' . $suffix . '"');
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_cats WHERE cat_id = ' . (int) $cat_id);
$db->sql_query('DELETE FROM ' . USERS_TABLE . ' WHERE ' . $db->sql_in_set('user_id', [$a, $b]));
echo "  Testdaten entfernt\n";

printf("\n%d bestanden, %d durchgefallen\n", $pass, $fail);
exit($fail === 0 ? 0 : 1);
