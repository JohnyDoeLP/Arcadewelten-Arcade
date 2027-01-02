<?php
/**
 * Second round of logic checks: the figures on a member's statistics page,
 * and what is left behind when a game or a member is deleted.
 *
 * Usage: QA_BOARD=/path/to/board php logic2.php
 */

define('IN_PHPBB', true);
$phpbb_root_path = rtrim(getenv('QA_BOARD') ?: '/home/claude/board', '/') . '/';
$phpEx = 'php';
include $phpbb_root_path . 'common.' . $phpEx;

$db     = $phpbb_container->get('dbal.conn');
$cache  = $phpbb_container->get('cache.driver');
$games  = $phpbb_container->get('arcadewelten.arcade.games');
$scores = $phpbb_container->get('arcadewelten.arcade.scores');
$duels  = $phpbb_container->get('arcadewelten.arcade.duels');
$tourn  = $phpbb_container->get('arcadewelten.arcade.tourneys');
$stats  = $phpbb_container->get('arcadewelten.arcade.stats');
$prefix = $table_prefix;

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
		'game_width' => 640, 'game_height' => 480, 'game_active' => 1, 'game_plays' => 0,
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

/** Every table that points at a game, so nothing can hide. */
$game_tables = ['duels', 'favorites', 'flagged', 'ratings', 'recent', 'reports', 'scores', 'sessions', 'tourney_games', 'tourney_scores'];

function left_over($db, $prefix, array $tables, $column, $value)
{
	$left = [];
	foreach ($tables as $t)
	{
		$r = $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_' . $t . ' WHERE ' . $column . ' = ' . (int) $value);
		$c = (int) $db->sql_fetchfield('c');
		$db->sql_freeresult($r);
		if ($c)
		{
			$left[] = $t . '=' . $c;
		}
	}
	return $left;
}

$suffix = substr(md5((string) microtime(true)), 0, 6);
$a = make_user($db, 'StatA' . $suffix);
$b = make_user($db, 'StatB' . $suffix);
$c = make_user($db, 'StatC' . $suffix);
$g1 = make_game($db, $prefix, 'StatOne' . $suffix);
$g2 = make_game($db, $prefix, 'StatTwo' . $suffix);
$game1 = $games->get_game($g1);
$game2 = $games->get_game($g2);

echo "Spiele $g1 und $g2, Mitglieder $a, $b, $c\n\n";

// ---------------------------------------------------------------------------
echo "Statistik eines Mitglieds\n";

// A is first in both games, B second, C third.
$scores->save_score($game1, $a, 3000);
$scores->save_score($game1, $b, 2000);
$scores->save_score($game1, $c, 1000);
$scores->save_score($game2, $a, 300);
$scores->save_score($game2, $b, 200);
$scores->save_score($game2, $c, 100);

$stats->forget($a);
$cache->destroy('_aw_arcade_scores');
$cache->destroy('_aw_arcade_medals');

$s = $stats->for_user($a);
check('zwei Spiele gespielt', (int) $s['games_played'], 2);
check('zwei Rekorde (erste Plätze)', (int) $s['records'], 2);
check('zwei Goldmedaillen', (int) $s['medals'][1], 2);
check('keine Silbermedaille', (int) $s['medals'][2], 0);

$stats->forget($b);
$sb = $stats->for_user($b);
check('der Zweite hat keinen Rekord', (int) $sb['records'], 0);
check('der Zweite hat zwei Silbermedaillen', (int) $sb['medals'][2], 2);

// Duels: one won, one lost, one still open.
$d_win = $duels->create($game1, $a, $b, 3000.0, 7);
$duels->on_score($game1, $b, 2500.0);
$db->sql_query('UPDATE ' . $prefix . 'aw_arcade_duels SET deadline = ' . (time() - 60) . ' WHERE duel_id = ' . (int) $d_win);
$duels->expire();

$d_lost = $duels->create($game1, $a, $c, 3000.0, 7);
$duels->on_score($game1, $c, 4000.0);

$duels->create($game2, $a, $b, 300.0, 7);

$stats->forget($a);
$sa = $stats->for_user($a);
check('ein Duell gewonnen', (int) $sa['duels']['won'], 1);
check('ein Duell verloren', (int) $sa['duels']['lost'], 1);
check('ein Duell noch offen', (int) $sa['duels']['open'], 1);

// Tournament: A wins it. This is the figure that was once read from the wrong column.
$t_id = $tourn->save(0, [
	'tourney_name' => 'StatCup' . $suffix, 'tourney_desc' => '',
	'tourney_start' => time() - 3600, 'tourney_end' => time() + 3600,
	'tourney_prize_1' => 0, 'tourney_prize_2' => 0, 'tourney_prize_3' => 0,
	'tourney_announced' => 1, 'tourney_finished' => 0, 'tourney_topic_id' => 0,
], [$g1, $g2]);

$tourn->on_score($game1, $a, 3000.0);
$tourn->on_score($game1, $b, 2000.0);
$tourn->on_score($game2, $a, 300.0);
$tourn->on_score($game2, $b, 200.0);

// Only now is it over: on_score counts for running tournaments, the statistics
// count finished ones, so the order matters.
$db->sql_query('UPDATE ' . $prefix . 'aw_arcade_tourneys SET tourney_finished = 1 WHERE tourney_id = ' . (int) $t_id);

$stats->forget($a);
$sa = $stats->for_user($a);
check('an einem Turnier teilgenommen', (int) $sa['tourneys']['joined'], 1);
check('das Turnier gewonnen', (int) $sa['tourneys']['won'], 1);
check('und damit auf dem Podium', (int) $sa['tourneys']['podium'], 1);

$stats->forget($b);
$sb = $stats->for_user($b);
check('der Zweite hat teilgenommen', (int) $sb['tourneys']['joined'], 1);
check('der Zweite hat nicht gewonnen', (int) $sb['tourneys']['won'], 0);
check('steht aber auf dem Podium', (int) $sb['tourneys']['podium'], 1);

// ---------------------------------------------------------------------------
echo "\nEin Spiel löschen, an dem alles hängt\n";

// Put a row in every table that points at the game.
$now = time();
$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_favorites ' . $db->sql_build_array('INSERT', ['user_id' => $a, 'game_id' => $g1, 'fav_time' => $now]));
$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_ratings ' . $db->sql_build_array('INSERT', ['user_id' => $a, 'game_id' => $g1, 'rating' => 5, 'rating_time' => $now]));
$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_reports ' . $db->sql_build_array('INSERT', ['user_id' => $a, 'game_id' => $g1, 'report_reason' => 'loading', 'report_text' => '', 'report_time' => $now]));
$scores->start_play($a, $g1);
$scores->flag($game1, $a, 99999, ['play_id' => 'x', 'start_time' => $now, 'game_id' => $g1], 'too_fast');

$before = left_over($db, $prefix, $game_tables, 'game_id', $g1);
check('vor dem Löschen hängt überall etwas', count($before) >= 8, true);
echo '    (' . implode(', ', $before) . ")\n";

// Exactly the chain the ACP runs.
$scores->delete_game_scores($g1);
$phpbb_container->get('arcadewelten.arcade.ratings')->delete_game($g1);
$phpbb_container->get('arcadewelten.arcade.recent')->delete_game($g1);
$duels->delete_game($g1);
$tourn->delete_game($g1);
$phpbb_container->get('arcadewelten.arcade.favorites')->delete_game($g1);
$phpbb_container->get('arcadewelten.arcade.reports')->delete_game($g1);
$games->delete_game($g1);

$after = left_over($db, $prefix, $game_tables, 'game_id', $g1);
check('nach dem Löschen bleibt nichts zurück', $after, []);
if ($after)
{
	echo '    übrig: ' . implode(', ', $after) . "\n";
}
check('das Spiel selbst ist weg', empty($games->get_game($g1)), true);

// ---------------------------------------------------------------------------
echo "\nEin Mitglied löschen\n";

$user_tables = ['favorites', 'flagged', 'ratings', 'recent', 'reports', 'scores', 'sessions', 'tourney_scores'];

$db->sql_query('INSERT INTO ' . $prefix . 'aw_arcade_favorites ' . $db->sql_build_array('INSERT', ['user_id' => $c, 'game_id' => $g2, 'fav_time' => $now]));
$scores->start_play($c, $g2);

$before = left_over($db, $prefix, $user_tables, 'user_id', $c);
check('vor dem Löschen hängt etwas am Mitglied', count($before) >= 3, true);
echo '    (' . implode(', ', $before) . ")\n";

$scores->delete_users([$c]);
$duels->delete_users([$c]);
$phpbb_container->get('arcadewelten.arcade.ratings')->delete_users([$c]);
$phpbb_container->get('arcadewelten.arcade.recent')->delete_users([$c]);
$phpbb_container->get('arcadewelten.arcade.favorites')->delete_users([$c]);
$phpbb_container->get('arcadewelten.arcade.reports')->delete_users([$c]);
$tourn->delete_users([$c]);

$after = left_over($db, $prefix, $user_tables, 'user_id', $c);
check('nach dem Löschen bleibt nichts am Mitglied', $after, []);
if ($after)
{
	echo '    übrig: ' . implode(', ', $after) . "\n";
}

$r = $db->sql_query('SELECT COUNT(*) AS c FROM ' . $prefix . 'aw_arcade_duels WHERE challenger_id = ' . (int) $c . ' OR opponent_id = ' . (int) $c);
$open_duels = (int) $db->sql_fetchfield('c');
$db->sql_freeresult($r);
check('auch Duelle des Mitglieds sind weg', $open_duels, 0);

// ---------------------------------------------------------------------------
echo "\nAufräumen\n";

foreach (array_merge($game_tables, ['certs']) as $t)
{
	$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_' . $t . ' WHERE ' . ($t === 'certs' ? 'user_id' : 'game_id') . ' IN (' . (int) $g1 . ', ' . (int) $g2 . ')');
}
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourney_scores WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourney_games WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourneys WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_games WHERE game_id IN (' . (int) $g1 . ', ' . (int) $g2 . ')');
$db->sql_query('DELETE FROM ' . USERS_TABLE . ' WHERE user_id IN (' . (int) $a . ', ' . (int) $b . ', ' . (int) $c . ')');
echo "  Testdaten entfernt\n";

printf("\n%d bestanden, %d durchgefallen\n", $pass, $fail);
exit($fail === 0 ? 0 : 1);
