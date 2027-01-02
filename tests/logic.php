<?php
/**
 * Drives the arcade's own services through the things that have to come out
 * right, and holds every result against what it should be. This is not about
 * pages loading or queries being fast - it is about a highscore list being in
 * the right order and a record being a record.
 *
 * Usage: QA_BOARD=/path/to/board php logic.php
 */

define('IN_PHPBB', true);
$phpbb_root_path = rtrim(getenv('QA_BOARD') ?: '/home/claude/board', '/') . '/';
$phpEx = 'php';
include $phpbb_root_path . 'common.' . $phpEx;

$db     = $phpbb_container->get('dbal.conn');
$games  = $phpbb_container->get('arcadewelten.arcade.games');
$scores = $phpbb_container->get('arcadewelten.arcade.scores');
$prefix = $table_prefix;

$pass = 0;
$fail = 0;

function check($what, $got, $want)
{
	global $pass, $fail;

	$ok = $got === $want;
	$ok ? $pass++ : $fail++;

	printf("  %s %-54s %s\n", $ok ? '✓' : '✗', $what,
		$ok ? '' : 'erwartet ' . var_export($want, true) . ', bekommen ' . var_export($got, true));
}

/** Two throwaway members, so nothing real is touched. */
function make_user($db, $name)
{
	$cols = [];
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

/** A game of our own, so the expected numbers are ours to decide. */
function make_game($db, $prefix, $name, $scoretype)
{
	$row = [
		'cat_id' => 0, 'game_name' => $name, 'game_desc' => '', 'game_dir' => strtolower($name),
		'game_scorevar' => strtolower($name), 'game_file' => strtolower($name) . '.swf', 'game_image' => '',
		'game_type' => 1, 'game_save_type' => 1, 'game_scoretype' => $scoretype,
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

$suffix = substr(md5((string) microtime(true)), 0, 6);
$u1 = make_user($db, 'LogicA' . $suffix);
$u2 = make_user($db, 'LogicB' . $suffix);
$u3 = make_user($db, 'LogicC' . $suffix);

$high_id = make_game($db, $prefix, 'LogicHigh' . $suffix, 0);   // highest wins
$low_id  = make_game($db, $prefix, 'LogicLow' . $suffix, 2);    // lowest wins (SCORE_LOW = 2)

$high = $games->get_game($high_id);
$low  = $games->get_game($low_id);

echo "Spiel 'höchste gewinnt' = $high_id, 'niedrigste gewinnt' = $low_id\n";
echo "Mitglieder: $u1, $u2, $u3\n\n";

// ---------------------------------------------------------------------------
echo "Punkte speichern\n";

$r = $scores->save_score($high, $u1, 1000);
check('erster Eintrag zählt als Verbesserung', !empty($r['improved']), true);

$r = $scores->save_score($high, $u1, 500);
check('schlechterer Wert verbessert nicht', !empty($r['improved']), false);

$r = $scores->save_score($high, $u1, 2000);
check('besserer Wert verbessert', !empty($r['improved']), true);

$r = $scores->save_score($high, $u1, 0);
check('Null wird nicht gespeichert', !empty($r['zero']), true);

$r = $scores->save_score($high, $u1, -5);
check('negativer Wert wird nicht gespeichert', !empty($r['zero']), true);

$r = $db->sql_query('SELECT score FROM ' . $prefix . 'aw_arcade_scores WHERE game_id = ' . (int) $high_id . ' AND user_id = ' . (int) $u1);
$kept = $db->sql_fetchfield('score');
$db->sql_freeresult($r);
check('gespeichert ist der beste Wert', (float) $kept, 2000.0);

// ---------------------------------------------------------------------------
echo "\nBestenliste und Reihenfolge\n";

$scores->save_score($high, $u2, 3000);
$scores->save_score($high, $u3, 2000);   // Gleichstand mit u1, aber später

$list = $scores->get_scores($high, 0, 10);
check('drei Einträge in der Liste', count($list), 3);
check('höchster Wert steht oben', (int) $list[0]['user_id'], $u2);
check('bei Gleichstand gewinnt der frühere', (int) $list[1]['user_id'], $u1);
check('der spätere steht dahinter', (int) $list[2]['user_id'], $u3);

check('Rang des Besten ist 1', (int) $scores->get_rank($high, $u2), 1);
check('Rang bei Gleichstand ist 2', (int) $scores->get_rank($high, $u1), 2);
// Competition ranking: who is level shares a place, so both stand second.
check('bei Gleichstand teilen sich beide Rang 2', (int) $scores->get_rank($high, $u3), 2);

// ---------------------------------------------------------------------------
echo "\nSpiel, bei dem die niedrigere Punktzahl gewinnt\n";

$r = $scores->save_score($low, $u1, 90.0);
check('erster Eintrag zählt', !empty($r['improved']), true);

$r = $scores->save_score($low, $u1, 120.0);
check('höherer Wert verbessert hier nicht', !empty($r['improved']), false);

$r = $scores->save_score($low, $u1, 45.5);
check('niedrigerer Wert verbessert', !empty($r['improved']), true);

$scores->save_score($low, $u2, 30.0);
$list = $scores->get_scores($low, 0, 10);
check('niedrigster Wert steht oben', (int) $list[0]['user_id'], $u2);
check('Nachkommastellen bleiben erhalten', (float) $list[1]['score'], 45.5);

// ---------------------------------------------------------------------------
echo "\nSpielsitzung\n";

$play_id = $scores->start_play($u1, $high_id);
check('Sitzung wird angelegt', $play_id !== '' && $play_id !== false, true);

$play = $scores->get_play($u1, $high_id);
check('Sitzung wird gefunden', !empty($play), true);

$foreign = $scores->get_play($u2, $high_id, (string) $play_id);
check('fremde Sitzung wird nicht geliefert', empty($foreign), true);

$scores->end_play($play_id);
$after = $scores->get_play($u1, $high_id);
check('beendete Sitzung ist weg', empty($after), true);


// ---------------------------------------------------------------------------
echo "\nDuelle\n";

$duels = $phpbb_container->get('arcadewelten.arcade.duels');

$duel_id = $duels->create($high, $u1, $u2, 2000.0, 7);
check('Duell wird angelegt', $duel_id > 0, true);
check('offenes Duell wird gefunden', $duels->exists_open($high_id, $u1, $u2), true);
check('Zahl der offenen Duelle stimmt', (int) $duels->count_open_by($u1), 1);

// Der Herausgeforderte bleibt darunter - der Herausforderer gewinnt.
$duels->on_score($high, $u2, 1500.0);
$d = $duels->get($duel_id);
check('wer nicht schlägt, beendet das Duell nicht', (int) $d['duel_status'], 0);
check('und es gibt noch keinen Gewinner', (int) $d['winner_id'], 0);

// Zweites Duell: diesmal überbietet der Herausgeforderte.
$duel2 = $duels->create($high, $u1, $u3, 2000.0, 7);
$duels->on_score($high, $u3, 2500.0);
$d2 = $duels->get($duel2);
check('wer überbietet, gewinnt', (int) $d2['winner_id'], $u3);

// Und im Spiel, in dem die niedrigere Punktzahl gewinnt.
$duel3 = $duels->create($low, $u1, $u2, 45.5, 7);
$duels->on_score($low, $u2, 30.0);
$d3 = $duels->get($duel3);
check('bei niedrigster Wertung gewinnt der kleinere Wert', (int) $d3['winner_id'], $u2);

$duel4 = $duels->create($low, $u1, $u3, 45.5, 7);
$duels->on_score($low, $u3, 60.0);
$d4 = $duels->get($duel4);
check('ein höherer Wert beendet dort nichts', (int) $d4['duel_status'], 0);

// Erst die Frist entscheidet: wer nicht geschlagen hat, hat verloren.
$db->sql_query('UPDATE ' . $prefix . 'aw_arcade_duels SET deadline = ' . (time() - 60) . '
	WHERE duel_id IN (' . (int) $duel_id . ', ' . (int) $duel4 . ')');
$duels->expire();

$d = $duels->get($duel_id);
check('nach Ablauf ist das Duell entschieden', (int) $d['duel_status'], 1);
check('nach Ablauf gewinnt der Herausforderer', (int) $d['winner_id'], $u1);
$d4 = $duels->get($duel4);
check('das gilt auch bei niedrigster Wertung', (int) $d4['winner_id'], $u1);

// ---------------------------------------------------------------------------
echo "\nTurnier mit Gesamtwertung\n";

$tourneys = $phpbb_container->get('arcadewelten.arcade.tourneys');

$t_id = $tourneys->save(0, [
	'tourney_name'		=> 'LogicCup' . $suffix,
	'tourney_desc'		=> '',
	'tourney_start'		=> time() - 3600,
	'tourney_end'		=> time() + 3600,
	'tourney_prize_1'	=> 0,
	'tourney_prize_2'	=> 0,
	'tourney_prize_3'	=> 0,
	'tourney_announced'	=> 1,
	'tourney_finished'	=> 0,
	'tourney_topic_id'	=> 0,
], [$high_id, $low_id]);
check('Turnier wird angelegt', $t_id > 0, true);

$t = $tourneys->get($t_id);

// Spiel 1 (höchste gewinnt): u1 3000, u2 2000, u3 1000  -> 10 / 8 / 6
// Spiel 2 (niedrigste gewinnt): u3 10, u2 20, u1 30     ->  6 /  8 / 10
// Gesamt: u1 16, u2 16, u3 16 - absichtlich gleichauf.
$tourneys->on_score($high, $u1, 3000.0);
$tourneys->on_score($high, $u2, 2000.0);
$tourneys->on_score($high, $u3, 1000.0);
$tourneys->on_score($low, $u3, 10.0);
$tourneys->on_score($low, $u2, 20.0);
$tourneys->on_score($low, $u1, 30.0);

$st = $tourneys->standings($t, $tourneys->get_games($t_id));
$overall = $st['overall'];
check('alle drei stehen in der Gesamtwertung', count($overall), 3);

$by_user = [];
foreach ($overall as $row) { $by_user[(int) $row['user_id']] = $row; }

check('Punkte aus Platz 1 und Platz 3 ergeben 16', (int) $by_user[$u1]['points'], 16);
check('zweimal Platz 2 ergibt ebenfalls 16', (int) $by_user[$u2]['points'], 16);
check('Platz 3 und Platz 1 ergeben auch 16', (int) $by_user[$u3]['points'], 16);
// Unlike a game's highscore list, the overall ranking breaks every tie, down
// to the name, so that a tournament can name a first, second and third.
check('die Gesamtwertung vergibt eindeutige Ränge', (int) $overall[0]['rank'], 1);
check('wer einen ersten Platz hat, steht vor wer keinen hat', (int) $by_user[$u2]['rank'], 3);
check('zwischen Gleichen entscheidet der Name', (int) $by_user[$u1]['rank'], 1);
check('und der zweite davon folgt direkt', (int) $by_user[$u3]['rank'], 2);

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourney_scores WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourney_games WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_tourneys WHERE tourney_id = ' . (int) $t_id);
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_duels WHERE game_id IN (' . (int) $high_id . ', ' . (int) $low_id . ')');

// ---------------------------------------------------------------------------
echo "\nAufräumen\n";

$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_scores WHERE game_id IN (' . (int) $high_id . ', ' . (int) $low_id . ')');
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_sessions WHERE game_id IN (' . (int) $high_id . ', ' . (int) $low_id . ')');
$db->sql_query('DELETE FROM ' . $prefix . 'aw_arcade_games WHERE game_id IN (' . (int) $high_id . ', ' . (int) $low_id . ')');
$db->sql_query('DELETE FROM ' . USERS_TABLE . ' WHERE user_id IN (' . (int) $u1 . ', ' . (int) $u2 . ', ' . (int) $u3 . ')');
echo "  Testdaten entfernt\n";

printf("\n%d bestanden, %d durchgefallen\n", $pass, $fail);
exit($fail === 0 ? 0 : 1);
