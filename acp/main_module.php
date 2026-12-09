<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\acp;

use arcadewelten\arcade\core\games;

class main_module
{
	public $u_action;
	public $tpl_name;
	public $page_title;

	/** @var \phpbb\template\template */
	protected $template;
	/** @var \phpbb\language\language */
	protected $language;
	/** @var \phpbb\request\request_interface */
	protected $request;
	/** @var \phpbb\config\config */
	protected $config;
	/** @var games */
	protected $games;
	/** @var \arcadewelten\arcade\core\scores */
	protected $scores;
	/** @var \arcadewelten\arcade\core\importer */
	protected $importer;
	/** @var \arcadewelten\arcade\core\access */
	protected $access;
	/** @var \arcadewelten\arcade\core\points */
	protected $points;
	/** @var \arcadewelten\arcade\core\ratings */
	protected $ratings;
	/** @var \arcadewelten\arcade\core\recent */
	protected $recent;
	/** @var \arcadewelten\arcade\core\duels */
	protected $duels;
	/** @var \arcadewelten\arcade\core\forum */
	protected $forum;
	/** @var \arcadewelten\arcade\core\favorites */
	protected $favorites;
	/** @var \arcadewelten\arcade\core\reports */
	protected $reports;
	/** @var \arcadewelten\arcade\core\season */
	protected $season;

	/** @var \arcadewelten\arcade\core\strict */
	protected $strict;
	/** @var \arcadewelten\arcade\core\tourneys */
	protected $tourneys;
	/** @var \arcadewelten\arcade\core\tourney_jobs */
	protected $tourney_jobs;
	/** @var \arcadewelten\arcade\core\external */
	protected $external;
	/** @var \arcadewelten\arcade\core\jackpot */
	protected $jackpot;
	/** @var \arcadewelten\arcade\core\sitemap */
	protected $sitemap;
	/** @var \arcadewelten\arcade\core\unpacker */
	protected $unpacker;

	/** @var \arcadewelten\arcade\core\cachetag */
	protected $cachetag;

	/** @var \phpbb\log\log_interface */
	protected $log;
	/** @var \arcadewelten\arcade\core\certificate */
	protected $certificate;
	/** @var \arcadewelten\arcade\core\certs */
	protected $certs;
	/** @var \phpbb\user */
	protected $user;
	/** @var string */
	protected $root_path;

	public function main($id, $mode)
	{
		global $phpbb_container;

		$this->template = $phpbb_container->get('template');
		$this->language = $phpbb_container->get('language');
		$this->request = $phpbb_container->get('request');
		$this->config = $phpbb_container->get('config');
		$this->games = $phpbb_container->get('arcadewelten.arcade.games');
		$this->scores = $phpbb_container->get('arcadewelten.arcade.scores');
		$this->sitemap = $phpbb_container->get('arcadewelten.arcade.sitemap');
		$this->unpacker = $phpbb_container->get('arcadewelten.arcade.unpacker');
		$this->cachetag = $phpbb_container->get('arcadewelten.arcade.cachetag');
		$this->certificate = $phpbb_container->get('arcadewelten.arcade.certificate');
		$this->certs = $phpbb_container->get('arcadewelten.arcade.certs');
		$this->importer = $phpbb_container->get('arcadewelten.arcade.importer');
		$this->access = $phpbb_container->get('arcadewelten.arcade.access');
		$this->points = $phpbb_container->get('arcadewelten.arcade.points');
		$this->season = $phpbb_container->get('arcadewelten.arcade.season');
		$this->strict = $phpbb_container->get('arcadewelten.arcade.strict');
		$this->ratings = $phpbb_container->get('arcadewelten.arcade.ratings');
		$this->recent = $phpbb_container->get('arcadewelten.arcade.recent');
		$this->duels = $phpbb_container->get('arcadewelten.arcade.duels');
		$this->forum = $phpbb_container->get('arcadewelten.arcade.forum');
		$this->favorites = $phpbb_container->get('arcadewelten.arcade.favorites');
		$this->reports = $phpbb_container->get('arcadewelten.arcade.reports');
		$this->tourneys = $phpbb_container->get('arcadewelten.arcade.tourneys');
		$this->tourney_jobs = $phpbb_container->get('arcadewelten.arcade.tourney_jobs');
		$this->external = $phpbb_container->get('arcadewelten.arcade.external');
		$this->jackpot = $phpbb_container->get('arcadewelten.arcade.jackpot');
		$this->user = $phpbb_container->get('user');
		$this->log = $phpbb_container->get('log');
		$this->root_path = $phpbb_container->getParameter('core.root_path');

		$this->language->add_lang(['common', 'acp'], 'arcadewelten/arcade');

		$this->tpl_name = 'acp_aw_arcade';
		$this->page_title = 'ACP_AW_ARCADE_' . strtoupper($mode);

		add_form_key('aw_arcade_acp');

		switch ($mode)
		{
			case 'games':
				$this->mode_games();
			break;

			case 'add':
				$this->mode_add();
			break;

			case 'cats':
				$this->mode_cats();
			break;

			case 'review':
				$this->mode_review();
			break;

			case 'tourneys':
				$this->mode_tourneys();
			break;

			default:
				$this->mode_settings();
		}

		$this->template->assign_vars([
			'AW_MODE'	=> $mode,
			'U_ACTION'	=> $this->u_action,
		]);
	}

	protected function check_form()
	{
		if (!check_form_key('aw_arcade_acp'))
		{
			trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}
	}

	/* ---------------------------------------------------------------
	 * Settings
	 * ------------------------------------------------------------- */

	protected function mode_settings()
	{
		$action = $this->request->variable('action', '');

		// Write or remove the .htaccess that keeps install files from being run
		if ($action === 'protect' || $action === 'unprotect')
		{
			$this->protect_games_dir($action === 'protect');
		}

		if ($this->request->variable('action', '') === 'season')
		{
			$this->season_page();
			return;
		}

		if ($this->request->variable('action', '') === 'reset_ratings')
		{
			if (confirm_box(true))
			{
				$this->ratings->reset();
				trigger_error($this->language->lang('ACP_AW_ARCADE_RATINGS_RESET_DONE') . adm_back_link($this->u_action));
			}

			confirm_box(false, $this->language->lang('ACP_AW_ARCADE_RATINGS_RESET_CONFIRM'), build_hidden_fields(['action' => 'reset_ratings']));
			redirect($this->u_action);
		}

		if ($this->request->variable('action', '') === 'reset_plays')
		{
			if (confirm_box(true))
			{
				$this->games->reset_plays();
				trigger_error($this->language->lang('ACP_AW_ARCADE_PLAYS_RESET_DONE') . adm_back_link($this->u_action));
			}

			confirm_box(false, $this->language->lang('ACP_AW_ARCADE_PLAYS_RESET_CONFIRM'), build_hidden_fields(['action' => 'reset_plays']));
			redirect($this->u_action);
		}

		if ($this->request->is_set_post('clear_certs'))
		{
			if (!check_form_key('aw_arcade_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			// Certificates are drawn once and kept. After a change to the
			// fonts or a repair there has to be a way to throw the old
			// sheets away without changing the design to force it.
			$this->clear_cert_cache();

			trigger_error($this->language->lang('ACP_AW_ARCADE_CERTS_CLEARED') . adm_back_link($this->u_action));
		}

		if ($this->request->is_set_post('submit'))
		{
			$this->check_form();

			$path = trim(str_replace('\\', '/', $this->request->variable('aw_games_path', '')), '/');

			if ($path === '' || strpos($path, '..') !== false || !preg_match('#^[A-Za-z0-9_\-/]+$#', $path))
			{
				trigger_error($this->language->lang('ACP_AW_ARCADE_PATH_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->config->set('aw_arcade_games_path', $path . '/');
			$this->config->set('aw_arcade_guest_play', $this->request->variable('aw_guest_play', 0) ? 1 : 0);
			$this->config->set('aw_arcade_debug', $this->request->variable('aw_debug', 0) ? 1 : 0);
			$this->config->set('aw_arcade_credit', $this->request->variable('aw_credit', 0) ? 1 : 0);
			$this->config->set('aw_arcade_privacy', $this->request->variable('aw_privacy', 0) ? 1 : 0);
			$this->config->set('aw_arcade_external_consent', $this->request->variable('aw_external_consent', 0) ? 1 : 0);
			$this->config->set('aw_arcade_ratings', $this->request->variable('aw_ratings', 0) ? 1 : 0);
			$this->config->set('aw_arcade_recent', $this->request->variable('aw_recent', 0) ? 1 : 0);
			$this->config->set('aw_arcade_new_days', max(0, min(365, $this->request->variable('aw_new_days', 14))));
			$this->config->set('aw_arcade_duels', $this->request->variable('aw_duels', 0) ? 1 : 0);
			$this->config->set('aw_arcade_duel_days', max(1, min(30, $this->request->variable('aw_duel_days', 7))));
			$this->config->set('aw_arcade_duel_max', max(1, min(50, $this->request->variable('aw_duel_max', 5))));
			$this->config->set('aw_arcade_tourneys', $this->request->variable('aw_tourneys', 0) ? 1 : 0);
			$this->config->set('aw_arcade_nav_menu', $this->request->variable('aw_nav_menu', 0) ? 1 : 0);
			$this->config->set('aw_arcade_nav_random', $this->request->variable('aw_nav_random', 0) ? 1 : 0);
			$this->config->set('aw_arcade_index_block', $this->request->variable('aw_index_block', 0) ? 1 : 0);
			$this->config->set('aw_arcade_index_games', max(1, min(12, $this->request->variable('aw_index_games', 6))));
			$this->config->set('aw_arcade_index_cats', $this->request->variable('aw_index_cats', 0) ? 1 : 0);
			$this->config->set('aw_arcade_sitemap', $this->request->variable('aw_sitemap', 0) ? 1 : 0);
			$this->config->set('aw_arcade_record_notify', $this->request->variable('aw_record_notify', 0) ? 1 : 0);
			$this->config->set('aw_arcade_news_forum', $this->request->variable('aw_news_forum', 0));
			$this->config->set('aw_arcade_favorites', $this->request->variable('aw_favorites', 0) ? 1 : 0);
			$this->config->set('aw_arcade_reports', $this->request->variable('aw_reports', 0) ? 1 : 0);
			$this->config->set('aw_arcade_medals', $this->request->variable('aw_medals', 0) ? 1 : 0);
			$this->config->set('aw_arcade_post_games', $this->request->variable('aw_post_games', 0) ? 1 : 0);
			$this->config->set('aw_arcade_post_season', $this->request->variable('aw_post_season', 0) ? 1 : 0);
			$this->config->set('aw_arcade_post_tourneys', $this->request->variable('aw_post_tourneys', 0) ? 1 : 0);
			$this->config->set('aw_arcade_post_batch', max(0, min(100, $this->request->variable('aw_post_batch', 5))));
			$this->config->set('aw_arcade_help', $this->request->variable('aw_help', 0) ? 1 : 0);
			$this->config->set('aw_arcade_download', $this->request->variable('aw_download', 0) ? 1 : 0);
			$this->config->set('aw_arcade_certs', $this->request->variable('aw_certs', 0) ? 1 : 0);
			$this->config->set('aw_arcade_certs_post', $this->request->variable('aw_certs_post', 0) ? 1 : 0);
			$this->config->set('aw_arcade_certs_page', $this->request->variable('aw_certs_page', 0) ? 1 : 0);

			$theme = $this->request->variable('aw_certs_theme', '');
			$theme = in_array($theme, \arcadewelten\arcade\core\certificate::themes(), true) ? $theme : 'classic';

			if ($theme !== (string) $this->config['aw_arcade_certs_theme'])
			{
				$this->clear_cert_cache();
			}

			$this->config->set('aw_arcade_certs_theme', $theme);

			$bot_name = trim($this->request->variable('aw_bot', '', true));
			$bot_id = 0;
			if ($bot_name !== '')
			{
				$bot_id = $this->user_id_by_name($bot_name);
				if (!$bot_id)
				{
					trigger_error($this->language->lang('ACP_AW_ARCADE_BOT_UNKNOWN', $bot_name) . adm_back_link($this->u_action), E_USER_WARNING);
				}
			}
			$this->config->set('aw_arcade_bot_id', $bot_id);
			$this->config->set('aw_arcade_min_time', max(0, min(600, $this->request->variable('aw_min_time', 5))));
			$this->config->set('aw_arcade_outlier_factor', max(0, min(1000, $this->request->variable('aw_outlier_factor', 20))));
			$this->config->set('aw_arcade_outlier_min', max(1, min(100, $this->request->variable('aw_outlier_min', 5))));
			$this->config->set('aw_arcade_outlier_notice', $this->request->variable('aw_outlier_notice', 0) ? 1 : 0);
			// Strict mode writes a rule into the game folders, so the files on
			// disk follow the setting right here rather than at some later
			// moment the administrator cannot see.
			$strict_was = (int) $this->config['aw_arcade_strict'];
			$strict_now = $this->request->variable('aw_strict', 0) ? 1 : 0;
			$this->config->set('aw_arcade_strict', $strict_now);

			if ($strict_now !== $strict_was)
			{
				$done = $this->strict->apply((bool) $strict_now);

				if (!empty($done['failed']))
				{
					trigger_error($this->language->lang('ACP_AW_ARCADE_STRICT_FAILED', implode(', ', $done['failed'])) . adm_back_link($this->u_action), E_USER_WARNING);
				}
			}

			$this->config->set('aw_arcade_games_per_page', max(5, min(200, $this->request->variable('aw_games_per_page', 30))));
			$this->config->set('aw_arcade_scores_per_page', max(5, min(200, $this->request->variable('aw_scores_per_page', 25))));

			if ($this->points->available())
			{
				$this->config->set('aw_arcade_points_enable', $this->request->variable('aw_points_enable', 0) ? 1 : 0);
				$this->config->set('aw_arcade_jackpot_enable', $this->request->variable('aw_jackpot_enable', 0) ? 1 : 0);

				foreach (\arcadewelten\arcade\core\points::KEYS as $key)
				{
					$value = max(0, (float) str_replace(',', '.', $this->request->variable('aw_' . $key, '0')));
					$this->config->set('aw_arcade_' . $key, $key === 'jackpot' ? min(100, $value) : $value);
				}
			}

			trigger_error($this->language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action));
		}

		$this->assign_forum_options('news_forums', (int) $this->config['aw_arcade_news_forum']);

		$this->template->assign_vars([
			'AW_GAMES_PATH'			=> $this->games->games_path(),
			'AW_GAMES_PATH_OK'		=> is_dir($this->games->games_fs_path()),
			'AW_GAMES_FS_PATH'		=> $this->expected_games_dir(),
			'S_AW_HTACCESS'			=> $this->strict->has_section($this->games->games_fs_path(), 'protect'),
			'U_AW_PROTECT'			=> $this->u_action . '&amp;action=protect&amp;hash=' . generate_link_hash('aw_arcade_protect'),
			'U_AW_UNPROTECT'		=> $this->u_action . '&amp;action=unprotect&amp;hash=' . generate_link_hash('aw_arcade_protect'),
			'AW_GAMEDATA_OK'		=> is_dir($this->games->games_fs_path() . '../gamedata'),
			'AW_AMOD_BRIDGE_OK'		=> is_file($this->root_path . 'newscore.php'),
			'AW_GUEST_PLAY'			=> (bool) $this->config['aw_arcade_guest_play'],
			'AW_DEBUG'				=> (bool) $this->config['aw_arcade_debug'],
			'AW_CREDIT'				=> (bool) $this->config['aw_arcade_credit'],
			'AW_PRIVACY'			=> (bool) $this->config['aw_arcade_privacy'],
			'AW_EXTERNAL_CONSENT'	=> (bool) $this->config['aw_arcade_external_consent'],
			'AW_EXTERNAL_GAMES'		=> implode(', ', array_column($this->games->external_games(false, true), 'game_name')),
			'AW_RATINGS'			=> (bool) $this->config['aw_arcade_ratings'],
			'AW_RECENT'				=> (bool) $this->config['aw_arcade_recent'],
			'AW_NEW_DAYS'			=> (int) $this->config['aw_arcade_new_days'],
			'AW_DUELS'				=> (bool) $this->config['aw_arcade_duels'],
			'AW_DUEL_DAYS'			=> (int) $this->config['aw_arcade_duel_days'],
			'AW_DUEL_MAX'			=> (int) $this->config['aw_arcade_duel_max'],
			'AW_TOURNEYS'			=> (bool) $this->config['aw_arcade_tourneys'],
			'AW_NAV_MENU'			=> (bool) $this->config['aw_arcade_nav_menu'],
			'AW_NAV_RANDOM'			=> (bool) $this->config['aw_arcade_nav_random'],
			'AW_INDEX_BLOCK'		=> (bool) $this->config['aw_arcade_index_block'],
			'AW_INDEX_GAMES'		=> (int) $this->config['aw_arcade_index_games'],
			'AW_INDEX_CATS'			=> (bool) $this->config['aw_arcade_index_cats'],
			'AW_SITEMAP'			=> (bool) $this->config['aw_arcade_sitemap'],
			'AW_RECORD_NOTIFY'		=> (bool) $this->config['aw_arcade_record_notify'],
			'AW_SITEMAP_URL'		=> $this->sitemap ? $this->sitemap->url() : '',
			'S_AW_SITEMAP_GUESTS'	=> $this->sitemap ? $this->sitemap->guests_may_play() : true,
			'AW_POST_TOURNEYS'		=> (bool) $this->config['aw_arcade_post_tourneys'],
			'AW_BOT'				=> ($bot = $this->forum->bot()) ? $bot['username'] : '',
			'AW_POST_GAMES'			=> (bool) $this->config['aw_arcade_post_games'],
			'AW_FAVORITES'			=> (bool) $this->config['aw_arcade_favorites'],
			'AW_REPORTS'			=> (bool) $this->config['aw_arcade_reports'],
			'AW_MEDALS'				=> (bool) $this->config['aw_arcade_medals'],
			'AW_HELP'				=> (bool) $this->config['aw_arcade_help'],
			'AW_DOWNLOAD'			=> (bool) $this->config['aw_arcade_download'],
			'S_AW_ZIP'				=> class_exists('\\ZipArchive'),
			'AW_CERTS'				=> (bool) $this->config['aw_arcade_certs'],
			'AW_CERTS_POST'			=> (bool) $this->config['aw_arcade_certs_post'],
			'AW_CERTS_PAGE'			=> (bool) $this->config['aw_arcade_certs_page'],
			'AW_CERTS_THEME'		=> (string) $this->config['aw_arcade_certs_theme'],
			'S_AW_CERTS_GD'			=> $this->certificate ? $this->certificate->available() : false,
			'AW_POST_SEASON'		=> (bool) $this->config['aw_arcade_post_season'],
			'AW_STRICT'				=> (bool) $this->config['aw_arcade_strict'],
			'AW_STRICT_POLICY'		=> $this->strict->policy(),
			'AW_STRICT_SERVER'		=> $this->strict->server(),
			'AW_POST_BATCH'			=> (int) $this->config['aw_arcade_post_batch'],
			'U_AW_FIND_BOT'			=> append_sid($this->phpbb_root_path_web() . 'memberlist.php', 'mode=searchuser&amp;form=aw_settings&amp;field=aw_bot&amp;select_single=true'),
			'U_AW_PRIVACY'			=> generate_board_url() . '/ucp.php?mode=privacy#' . \arcadewelten\arcade\core\privacy::ANCHOR,
			'AW_OUTLIER_FACTOR'		=> (int) $this->config['aw_arcade_outlier_factor'],
			'AW_OUTLIER_MIN'		=> (int) $this->config['aw_arcade_outlier_min'],
			'AW_OUTLIER_NOTICE'		=> (bool) $this->config['aw_arcade_outlier_notice'],
			'AW_MIN_TIME'			=> (int) $this->config['aw_arcade_min_time'],
			'AW_GAMES_PER_PAGE'		=> (int) $this->config['aw_arcade_games_per_page'],
			'AW_SCORES_PER_PAGE'	=> (int) $this->config['aw_arcade_scores_per_page'],
			'S_AW_POINTS_AVAILABLE'	=> $this->points->available(),
			'S_AW_POINTS_ENABLE'	=> (bool) $this->config['aw_arcade_points_enable'],
			'S_AW_JACKPOT_ENABLE'	=> (bool) $this->config['aw_arcade_jackpot_enable'],
			'AW_POINTS_NAME'		=> $this->points->name(),
			'AW_SEASON_START'		=> $this->user->format_date((int) $this->config['aw_arcade_season_start']),
			'U_AW_SEASON'			=> $this->u_action . '&amp;action=season',
			'U_AW_RESET_PLAYS'		=> $this->u_action . '&amp;action=reset_plays',
			'U_AW_RESET_RATINGS'	=> $this->u_action . '&amp;action=reset_ratings',
		]);

		foreach (\arcadewelten\arcade\core\points::KEYS as $key)
		{
			$this->template->assign_var('AW_' . strtoupper($key), $this->points->format($this->config['aw_arcade_' . $key]));
		}
	}

	protected function season_page()
	{
		$confirmed = confirm_box(true);

		// Saved on its own, well away from the button that closes a season.
		if ($this->request->is_set_post('season_end_save'))
		{
			if (!check_form_key('aw_season_end'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action . '&amp;action=season'), E_USER_WARNING);
			}

			$mode = $this->request->variable('season_end_mode', 0);
			$mode = in_array($mode, [\arcadewelten\arcade\core\season::END_NONE, \arcadewelten\arcade\core\season::END_MONTH, \arcadewelten\arcade\core\season::END_DATE], true) ? $mode : 0;
			$date = trim($this->request->variable('season_end_date', ''));
			$stamp = 0;

			if ($mode === \arcadewelten\arcade\core\season::END_DATE)
			{
				// The whole day belongs to the season, so the end is its last second.
				$stamp = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m) ? (int) gmmktime(23, 59, 59, (int) $m[2], (int) $m[3], (int) $m[1]) : 0;

				if (!$stamp)
				{
					trigger_error($this->language->lang('ACP_AW_ARCADE_SEASON_END_BAD') . adm_back_link($this->u_action . '&amp;action=season'), E_USER_WARNING);
				}
			}

			$this->config->set('aw_arcade_season_end_mode', $mode);
			$this->config->set('aw_arcade_season_end', $stamp);

			trigger_error($this->language->lang('ACP_AW_ARCADE_SEASON_END_SAVED') . adm_back_link($this->u_action . '&amp;action=season'));
		}

		add_form_key('aw_season_end');

		if ($this->request->is_set_post('season_close') || $confirmed)
		{
			$reset = $this->request->variable('season_reset', 0) ? 1 : 0;
			$reset_plays = $this->request->variable('season_reset_plays', 0) ? 1 : 0;

			if ($confirmed)
			{
				$result = $this->season->close($reset, $reset_plays);
				trigger_error($this->language->lang('ACP_AW_ARCADE_SEASON_DONE', $this->points->format($result['paid']), $this->points->name(), $result['players']) . adm_back_link($this->u_action));
			}

			confirm_box(false, $this->language->lang($reset ? 'ACP_AW_ARCADE_SEASON_CONFIRM_RESET' : 'ACP_AW_ARCADE_SEASON_CONFIRM'), build_hidden_fields([
				'action'				=> 'season',
				'season_reset'			=> $reset,
				'season_reset_plays'	=> $reset_plays,
			]));

			redirect($this->u_action . '&amp;action=season');
		}

		$plan = $this->season->preview();

		foreach ($plan['rows'] as $row)
		{
			$this->template->assign_block_vars('season_rows', [
				'GAME'		=> $row['game_name'],
				'PLACE'		=> $row['place'],
				'USER'		=> get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'SCORE'		=> $row['score'] + 0,
				'AMOUNT'	=> $this->points->format($row['amount']),
			]);
		}

		$names = [];
		foreach ($plan['rows'] as $row)
		{
			$names[$row['user_id']] = $row;
		}

		foreach ($plan['users'] as $uid => $amount)
		{
			$this->template->assign_block_vars('season_users', [
				'USER'		=> get_username_string('full', $uid, $names[$uid]['username'], $names[$uid]['user_colour']),
				'AMOUNT'	=> $this->points->format($amount),
			]);
		}

		$this->template->assign_vars([
			'S_AW_SEASON'			=> true,
			'S_AW_POINTS_ACTIVE'	=> $this->points->active(),
			'AW_SEASON_TOTAL'		=> $this->points->format($plan['total']),
			'AW_POINTS_NAME'		=> $this->points->name(),
			'AW_SEASON_START'		=> $this->user->format_date((int) $this->config['aw_arcade_season_start']),
			'AW_SEASON_END_MODE'	=> (int) $this->config['aw_arcade_season_end_mode'],
			'AW_SEASON_END_DATE'	=> (int) $this->config['aw_arcade_season_end'] ? gmdate('Y-m-d', (int) $this->config['aw_arcade_season_end']) : '',
			'AW_SEASON_END_SHOWN'	=> $this->season->planned_end() ? $this->user->format_date($this->season->planned_end(), 'd. M Y') : '',
			'U_AW_SEASON_ACTION'	=> $this->u_action . '&amp;action=season',
			'U_BACK'				=> $this->u_action,
		]);
	}

	/**
	 * Read the five point fields of a game or category form. Empty = inherit (-1).
	 */
	protected function read_point_fields($prefix)
	{
		$data = [];

		foreach (\arcadewelten\arcade\core\points::KEYS as $key)
		{
			$raw = trim(str_replace(',', '.', $this->request->variable('pt_' . $key, '')));
			$data[$prefix . '_' . $key] = $raw === '' ? -1 : max(0, (float) $raw);

			if ($key === 'jackpot' && $data[$prefix . '_' . $key] > 100)
			{
				$data[$prefix . '_' . $key] = 100;
			}
		}

		return $data;
	}

	protected function assign_point_fields(array $row, $prefix)
	{
		$this->template->assign_var('S_AW_POINTS_AVAILABLE', $this->points->available());

		foreach (\arcadewelten\arcade\core\points::KEYS as $key)
		{
			$v = isset($row[$prefix . '_' . $key]) ? (float) $row[$prefix . '_' . $key] : -1;
			$this->template->assign_block_vars('point_fields', [
				'KEY'		=> $key,
				'LABEL'		=> $this->language->lang('ACP_AW_ARCADE_PT_' . strtoupper($key)),
				'VALUE'		=> $v >= 0 ? $v + 0 : '',
				'GLOBAL'	=> $this->points->format($this->config['aw_arcade_' . $key]),
			]);
		}
	}

	/* ---------------------------------------------------------------
	 * Games
	 * ------------------------------------------------------------- */

	/* ---------------------------------------------------------------
	 * Add games
	 * ------------------------------------------------------------- */

	protected function mode_add()
	{
		$action = $this->request->variable('action', '');

		// Import all games in chunks, so a big collection cannot run into a time limit
		if ($action === 'import_all')
		{
			$this->import_all();
		}

		// Upload one game as a zip archive
		if ($this->request->is_set_post('upload_zip'))
		{
			$this->upload_zip();
		}

		// Import from the games folder
		if ($this->request->is_set_post('import'))
		{
			$this->check_form();

			$dirs = $this->request->variable('import_dirs', ['']);
			$cat_id = $this->request->variable('import_cat', 0);
			$new_cat = $this->request->variable('import_new_cat', '', true);

			if ($new_cat !== '')
			{
				$cat_id = $this->games->cat_id_by_name($new_cat);
			}

			$count = $this->importer->import(array_filter($dirs), $cat_id, true);
			$topics = $this->forum->announce_games($this->importer->last_imported);

			trigger_error($this->language->lang('ACP_AW_ARCADE_IMPORTED', $count) . ($topics ? ' ' . $this->language->lang('ACP_AW_ARCADE_POSTED', $topics) : '') . adm_back_link($this->u_action));
		}

		// Only the install files of the current page are read, so the page stays
		// fast with thousands of games in the folder.
		$candidates = $this->importer->candidate_dirs();
		$found_total = count($candidates);
		$imp_per_page = 50;
		$imp_start = min(max(0, $this->request->variable('is', 0)), max(0, $found_total - 1));
		$scan = $this->importer->scan_dirs(array_slice($candidates, $imp_start, $imp_per_page));
		$importable = 0;
		$rows = [];

		foreach ($scan as $g)
		{
			if ($g['supported'])
			{
				$importable++;
			}

			$rows[] = [
				'DIR'			=> $g['dir'],
				'NAME'			=> $g['name'],
				'SAVE_TYPE'		=> $this->language->lang('ACP_AW_ARCADE_SAVE_' . (int) $g['save_type']),
				'SIZE'			=> $g['width'] . ' × ' . $g['height'],
				'S_SUPPORTED'	=> $g['supported'],
				'REASON'		=> $this->import_reason($g),
				'NOTE'			=> $g['note'] === 'DETECTED' ? $this->language->lang('ACP_AW_ARCADE_NOTE_DETECTED', $g['reason_arg']) : '',
				'EXTERNAL'		=> $g['supported'] ? implode(', ', $this->external->scan_game($this->games->games_fs_path() . $g['dir'], $this->games->gamedata_fs_path($g['scorevar']))) : '',
				'S_NO_GAMEDATA'	=> $g['supported'] && $this->games->gamedata_missing($g['scorevar'], $g['save_type']),
			];
		}

		// Games that load from another server go to the top of the page, so they
		// are seen before anybody imports the whole page.
		usort($rows, function ($a, $b)
		{
			$flag = ($b['EXTERNAL'] !== '' ? 1 : 0) <=> ($a['EXTERNAL'] !== '' ? 1 : 0);

			return $flag ?: strnatcasecmp($a['NAME'], $b['NAME']);
		});

		foreach ($rows as $row)
		{
			$this->template->assign_block_vars('import', $row);
		}

		if ($found_total > $imp_per_page)
		{
			global $phpbb_container;
			$pagination = $phpbb_container->get('pagination');
			// The block has to be called "pagination": the template phpBB ships
			// reads that name, and a different one renders an empty list.
			$pagination->generate_template_pagination($this->u_action, 'pagination', 'is', $found_total, $imp_per_page, $imp_start);
		}

		$this->assign_cat_options(0);

		$this->template->assign_vars([
			'AW_IMPORTABLE'		=> $importable,
			'AW_FOUND_TOTAL'	=> $found_total,
			'AW_IMP_FIRST'		=> $imp_start + 1,
			'AW_IMP_LAST'		=> min($imp_start + $imp_per_page, $found_total),
			'S_AW_IMP_PAGED'	=> $found_total > $imp_per_page,
			'S_AW_ZIP'			=> $this->unpacker->available(),
			'AW_MAX_UPLOAD'		=> $this->max_upload(),
			'U_AW_IMPORT_ALL'	=> $this->u_action . '&amp;action=import_all&amp;hash=' . generate_link_hash('aw_arcade_import_all'),
			'AW_GAMES_PATH'		=> $this->games->games_path(),
			'S_AW_GAMES_DIR'	=> is_dir($this->games->games_fs_path()),
		]);
	}

	/**
	 * Link to the "add games" page, from wherever we are in the arcade modules.
	 */
	protected function add_url()
	{
		return str_replace('mode=games', 'mode=add', $this->u_action);
	}

	protected function mode_games()
	{
		$action = $this->request->variable('action', '');
		$game_id = $this->request->variable('g', 0);

		// Check games for addresses of other servers (all games, or only the unchecked ones)
		if ($action === 'check_external')
		{
			if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_external'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$checked = 0;
			$found = [];
			$all = $this->request->variable('all', 0);
			$rows = $all ? $this->games->list_games(0, 0, 100000, false) : $this->games->external_games(true);

			foreach ($rows as $row)
			{
				$hosts = $this->external->scan_game($this->games->games_fs_path() . $row['game_dir'], $this->games->gamedata_fs_path($row['game_scorevar']));
				$this->games->set_external($row['game_id'], $hosts);
				$checked++;

				if ($hosts)
				{
					$found[] = '<strong>' . utf8_htmlspecialchars($row['game_name']) . '</strong>: ' . utf8_htmlspecialchars(implode(', ', $hosts));
				}
			}

			$message = $this->language->lang('ACP_AW_ARCADE_EXTERNAL_CHECKED', $checked, count($found));
			if ($found)
			{
				$message .= '<br><br>' . implode('<br>', $found);
			}

			trigger_error($message . adm_back_link($this->u_action));
		}


		// Bulk actions on installed games
		if ($this->request->is_set_post('bulk') || $this->request->is_set_post('bulk_values'))
		{
			$this->check_form();

			$ids = array_map('intval', $this->request->variable('game_ids', [0]));
			$bulk_action = $this->request->variable('bulk_action', '');
			$cat_id = $this->request->variable('bulk_cat', 0);

			if ($this->request->is_set_post('bulk_values'))
			{
				$changed = $this->bulk_values(array_filter($ids));
				trigger_error($this->language->lang('ACP_AW_ARCADE_BULK_VALUES_DONE', $changed) . adm_back_link($this->u_action));
			}

			if ($bulk_action === 'post_topic')
			{
				$topics = $this->forum->announce_games(array_filter($ids), true);
				trigger_error($this->language->lang('ACP_AW_ARCADE_POSTED', $topics) . adm_back_link($this->u_action), $this->forum->enabled() ? E_USER_NOTICE : E_USER_WARNING);
			}

			// A new version brought in by FTP that left the main file alone
			// gives the arcade nothing to notice. This is the way to say so.
			if ($bulk_action === 'restamp')
			{
				$games = 0;
				$files = 0;

				foreach (array_filter($ids) as $id)
				{
					$row = $this->games->get_game($id, false);

					if ($row)
					{
						$files += $this->cachetag->refresh($row);
						$games++;
					}
				}

				$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_AW_ARCADE_RESTAMPED', false, [$games, $files]);

				trigger_error($this->language->lang('ACP_AW_ARCADE_RESTAMPED', $games, $files) . adm_back_link($this->u_action));
			}

			foreach (array_filter($ids) as $id)
			{
				switch ($bulk_action)
				{
					case 'activate':
						$this->games->update_game($id, ['game_active' => 1]);
					break;

					case 'deactivate':
						$this->games->update_game($id, ['game_active' => 0]);
					break;

					case 'guest_on':
						$this->games->update_game($id, ['game_guest' => 1]);
					break;

					case 'guest_off':
						$this->games->update_game($id, ['game_guest' => 0]);
					break;

					case 'touch_on':
						$this->games->update_game($id, ['game_touch' => 1]);
					break;

					case 'touch_off':
						$this->games->update_game($id, ['game_touch' => 0]);
					break;

					case 'download_on':
						$this->games->update_game($id, ['game_download' => 1]);
					break;

					case 'download_off':
						$this->games->update_game($id, ['game_download' => 0]);
					break;

					case 'downloads_reset':
						$this->games->update_game($id, ['game_downloads' => 0]);
					break;

					case 'new_on':
						$this->games->update_game($id, ['game_not_new' => 0, 'game_added' => time()]);
					break;

					case 'new_off':
						$this->games->update_game($id, ['game_not_new' => 1]);
					break;

					case 'move':
						$this->games->update_game($id, ['cat_id' => $cat_id]);
					break;
				}
			}

			$this->scores->purge_cache();
			trigger_error($this->language->lang('ACP_AW_ARCADE_UPDATED') . adm_back_link($this->u_action));
		}

		if ($action === 'delete' && $game_id)
		{
			$game = $this->games->get_game($game_id, false);

			if (!$game)
			{
				trigger_error($this->language->lang('AW_ARCADE_NO_GAME') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			if (confirm_box(true))
			{
				// Decide about the folder before the game row is gone (shared-folder check).
				$files = $this->request->variable('delete_files', 0) ? $this->games->delete_game_dir($game) : null;

				$this->scores->delete_game_scores($game_id);
				$this->ratings->delete_game($game_id);
				$this->recent->delete_game($game_id);
				$this->duels->delete_game($game_id);
				$this->tourneys->delete_game($game_id);
				$this->favorites->delete_game($game_id);
				$this->reports->delete_game($game_id);
				$this->games->delete_game($game_id);

				$message = $this->language->lang($files !== null ? 'ACP_AW_ARCADE_GAME_REMOVED' : 'ACP_AW_ARCADE_GAME_DELETED');

				if ($files !== null)
				{
					$message .= '<br><br>' . $this->language->lang('ACP_AW_ARCADE_FILES_' . strtoupper($files['status']), $this->games->games_path() . $game['game_dir'] . '/');

					if ($files['left'])
					{
						$shown = array_slice($files['left'], 0, 50);
						$message .= '<br><code>' . implode('<br>', array_map('utf8_htmlspecialchars', $shown)) . '</code>'
							. (count($files['left']) > 50 ? '<br>' . $this->language->lang('ACP_AW_ARCADE_FILES_MORE', count($files['left']) - 50) : '');
					}
				}

				trigger_error($message . adm_back_link($this->u_action));
			}

			$this->template->assign_vars([
				'AW_DELETE_DIR'		=> $this->games->games_path() . $game['game_dir'] . '/',
			]);

			confirm_box(false, $this->language->lang('ACP_AW_ARCADE_DELETE_GAME_CONFIRM', $game['game_name']), build_hidden_fields([
				'action'	=> 'delete',
				'g'			=> $game_id,
			]), '@arcadewelten_arcade/acp_aw_arcade_confirm_delete.html');

			redirect($this->u_action);
		}

		if ($action === 'edit' && $game_id)
		{
			$this->edit_game($game_id);
			return;
		}

		// List installed games
		$start = max(0, $this->request->variable('start', 0));
		$filter_cat = $this->request->variable('fc', -1);
		$search = $this->request->variable('q', '', true);
		$per_page = 50;

		$cat_filter = $filter_cat > 0 ? $filter_cat : 0;
		$total = $this->games->count_games($cat_filter, false, $search);
		$rows = $this->games->list_games($cat_filter, $start, $per_page, false, $search);

		foreach ($rows as $row)
		{
			$this->template->assign_block_vars('games', [
				'ID'			=> (int) $row['game_id'],
				'NAME'			=> $row['game_name'],
				'DIR'			=> $row['game_dir'],
				'CAT'			=> $row['cat_name'],
				'SAVE_TYPE'		=> $this->language->lang('ACP_AW_ARCADE_SAVE_' . (int) $row['game_save_type']),
				'PLAYS'			=> (int) $row['game_plays'],
				'RATING'		=> $this->rating_text($row),
				'S_ACTIVE'		=> (bool) $row['game_active'],
				'S_GUEST'		=> (bool) $row['game_guest'],
				'S_TOUCH'		=> (bool) $row['game_touch'],
				'S_DOWNLOAD'	=> (bool) $row['game_download'],
				'DOWNLOADS'		=> (int) $row['game_downloads'],
				'S_NEW'			=> $this->games->is_new($row),
				'EXTERNAL'		=> isset($row['game_external']) ? implode(', ', \arcadewelten\arcade\core\external::split($row['game_external'])) : '',
				'S_NO_GAMEDATA'	=> $this->games->gamedata_missing($row['game_scorevar'], $row['game_save_type']),
				'U_EDIT'		=> $this->u_action . '&amp;action=edit&amp;g=' . (int) $row['game_id'],
				'U_DELETE'		=> $this->u_action . '&amp;action=delete&amp;g=' . (int) $row['game_id'],
			]);
		}

		global $phpbb_container;
		$pagination = $phpbb_container->get('pagination');
		$base = $this->u_action . ($filter_cat > 0 ? '&amp;fc=' . $filter_cat : '') . ($search !== '' ? '&amp;q=' . urlencode($search) : '');
		$pagination->generate_template_pagination($base, 'pagination', 'start', $total, $per_page, $start);

		$this->assign_cat_options($cat_filter);

		foreach (\arcadewelten\arcade\core\points::KEYS as $key)
		{
			$this->template->assign_block_vars('bulk_points', [
				'KEY'	=> $key,
				'LABEL'	=> $this->language->lang('ACP_AW_ARCADE_PT_' . strtoupper($key)),
			]);
		}
		$this->template->assign_var('S_AW_POINTS_AVAILABLE', $this->points->available());

		$this->template->assign_vars([
			'AW_TOTAL_GAMES'	=> $total,
			'AW_FILTER_CAT'		=> $filter_cat,
			'AW_SEARCH'			=> $search,
			'AW_FOUND_TOTAL'	=> count($this->importer->candidate_dirs()),
			'U_AW_ADD'			=> $this->add_url(),
			'AW_UNCHECKED'		=> count($this->games->external_games(true)),
			'U_AW_CHECK_EXTERNAL'		=> $this->u_action . '&amp;action=check_external&amp;hash=' . generate_link_hash('aw_arcade_external'),
			'U_AW_CHECK_EXTERNAL_ALL'	=> $this->u_action . '&amp;action=check_external&amp;all=1&amp;hash=' . generate_link_hash('aw_arcade_external'),
			'AW_GAMES_PATH'		=> $this->games->games_path(),
			'S_AW_GAMES_DIR'	=> is_dir($this->games->games_fs_path()),
		]);
	}

	/**
	 * "4,3 (12)" or "–" for unrated games.
	 */
	protected function rating_text(array $game)
	{
		if (!(int) $game['game_rating_count'])
		{
			return '–';
		}

		return number_format(\arcadewelten\arcade\core\ratings::average($game), 1, $this->language->lang('AW_ARCADE_DEC_POINT'), '') . ' (' . (int) $game['game_rating_count'] . ')';
	}

	protected function edit_game($game_id)
	{
		$game = $this->games->get_game($game_id, false);

		if (!$game)
		{
			trigger_error($this->language->lang('AW_ARCADE_NO_GAME') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		if ($this->request->is_set_post('submit'))
		{
			$this->check_form();

			$this->games->update_game($game_id, [
				'game_name'			=> $this->request->variable('game_name', '', true),
				'game_desc'			=> $this->request->variable('game_desc', '', true),
				'cat_id'			=> $this->request->variable('cat_id', 0),
				'game_width'		=> max(100, min(4000, $this->request->variable('game_width', 640))),
				'game_height'		=> max(100, min(4000, $this->request->variable('game_height', 480))),
				'game_scoretype'	=> $this->request->variable('game_scoretype', 1) == games::SCORE_LOW ? games::SCORE_LOW : games::SCORE_HIGH,
				'game_save_type'	=> min(4, max(0, $this->request->variable('game_save_type', 0))),
				'game_active'		=> $this->request->variable('game_active', 0) ? 1 : 0,
				'game_guest'		=> $this->request->variable('game_guest', 0) ? 1 : 0,
				'game_touch'		=> $this->request->variable('game_touch', 0) ? 1 : 0,
				'game_download'		=> $this->request->variable('game_download', 0) ? 1 : 0,
				'game_min_time'		=> max(0, min(3600, $this->request->variable('game_min_time', 0))),
				'game_max_score'	=> max(0, (float) str_replace(',', '.', $this->request->variable('game_max_score', '0'))),
			] + $this->read_point_fields('game'));

			if ($this->request->variable('reset_scores', 0))
			{
				$this->scores->delete_game_scores($game_id);
				$this->jackpot->reset_record($game_id);
			}

			if ($this->request->variable('reset_plays', 0))
			{
				$this->games->reset_plays($game_id);
			}

			if ($this->request->variable('reset_ratings', 0))
			{
				$this->ratings->delete_game($game_id);
			}

			// Files may have changed by FTP since the import: check again.
			$this->games->set_external($game_id, $this->external->scan_game($this->games->games_fs_path() . $game['game_dir'], $this->games->gamedata_fs_path($game['game_scorevar'])));

			if ($this->request->variable('reset_ratings', 0))
			{
				$this->ratings->delete_game($game_id);
			}

			$this->scores->purge_cache();

			trigger_error($this->language->lang('ACP_AW_ARCADE_UPDATED') . adm_back_link($this->u_action));
		}

		foreach ([games::SAVE_NONE, games::SAVE_IBPRO, games::SAVE_IBPROV3, games::SAVE_AMOD, games::SAVE_HTML5] as $type)
		{
			$this->template->assign_block_vars('save_types', [
				'VALUE'		=> $type,
				'LABEL'		=> $this->language->lang('ACP_AW_ARCADE_SAVE_' . $type),
				'S_SEL'		=> (int) $game['game_save_type'] === $type,
			]);
		}

		$this->assign_cat_options((int) $game['cat_id']);
		$this->assign_point_fields($game, 'game');

		$this->template->assign_vars([
			'S_AW_EDIT'			=> true,
			'GAME_ID'			=> (int) $game['game_id'],
			'GAME_NAME'			=> $game['game_name'],
			'GAME_DESC'			=> $game['game_desc'],
			'GAME_DIR'			=> $game['game_dir'],
			'GAME_FILE'			=> $game['game_file'],
			'GAME_SCOREVAR'		=> $game['game_scorevar'],
			'GAME_WIDTH'		=> (int) $game['game_width'],
			'GAME_HEIGHT'		=> (int) $game['game_height'],
			'S_LOW_WINS'		=> (int) $game['game_scoretype'] === games::SCORE_LOW,
			'S_GAME_ACTIVE'		=> (bool) $game['game_active'],
			'S_GAME_GUEST'		=> (bool) $game['game_guest'],
			'S_GAME_TOUCH'		=> (bool) $game['game_touch'],
			'S_GAME_DOWNLOAD'	=> (bool) $game['game_download'],
			'S_AW_DOWNLOAD_ON'	=> (bool) $this->config['aw_arcade_download'],
			'GAME_MIN_TIME'		=> (int) $game['game_min_time'],
			'GAME_MAX_SCORE'	=> (float) $game['game_max_score'] + 0,
			'GAME_RATING'		=> $this->rating_text($game),
			'S_AW_RATINGS'		=> (bool) $this->config['aw_arcade_ratings'],
			'AW_MIN_TIME'		=> (int) $this->config['aw_arcade_min_time'],
			'U_EDIT_ACTION'		=> $this->u_action . '&amp;action=edit&amp;g=' . (int) $game['game_id'],
			'AW_GAME_EXTERNAL'	=> implode(', ', \arcadewelten\arcade\core\external::split($game['game_external'])),
			'S_AW_GAME_EXTERNAL_CHECKED'	=> !empty($game['game_external_checked']),
			'U_BACK'			=> $this->u_action,
		]);
	}

	/* ---------------------------------------------------------------
	 * Review list (implausible results)
	 * ------------------------------------------------------------- */

	protected function mode_review()
	{
		$action = $this->request->variable('action', '');
		$flag_id = $this->request->variable('f', 0);

		if (in_array($action, ['approve', 'delete'], true) && $flag_id)
		{
			if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_review'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$flag = $this->scores->get_flag($flag_id);
			$is_note = $flag && substr((string) $flag['flag_reason'], -5) === '_note';

			// A note was already counted: "done" only removes it from the list.
			if ($flag && !$is_note && $action === 'approve' && ($game = $this->games->get_game($flag['game_id'], false)))
			{
				$this->scores->save_score($game, $flag['user_id'], $flag['score'], (int) $flag['flag_time']);
				$this->points->reward_round($flag['user_id'], $game, $flag['score']);
			}

			$this->scores->delete_flag($flag_id);
			redirect($this->u_action);
		}

		if ($action === 'report_done' && ($report_id = $this->request->variable('r', 0)))
		{
			if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_review'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->reports->delete($report_id);
			redirect($this->u_action);
		}

		$hash = generate_link_hash('aw_arcade_review');

		foreach ($this->reports->get_all() as $row)
		{
			$this->template->assign_block_vars('reports', [
				'GAME'		=> $row['game_name'] !== null ? $row['game_name'] : '–',
				'USER'		=> get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'REASON'	=> $this->language->lang('AW_ARCADE_REPORT_' . strtoupper($row['report_reason'])),
				'TEXT'		=> $row['report_text'],
				'DATE'		=> $this->user->format_date($row['report_time']),
				'U_EDIT'	=> str_replace('mode=review', 'mode=games', $this->u_action) . '&amp;action=edit&amp;g=' . (int) $row['game_id'],
				'U_DONE'	=> $this->u_action . '&amp;action=report_done&amp;r=' . (int) $row['report_id'] . '&amp;hash=' . $hash,
			]);
		}
		$this->template->assign_var('S_AW_REPORTS_ON', $this->reports->enabled());

		foreach ($this->scores->get_flagged() as $row)
		{
			$this->template->assign_block_vars('flagged', [
				'GAME'		=> $row['game_name'],
				'USER'		=> get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'SCORE'		=> $row['score'] + 0,
				'SECONDS'	=> (int) $row['play_seconds'],
				'REASON'	=> $this->language->lang('ACP_AW_ARCADE_FLAG_' . strtoupper($row['flag_reason'])),
				'S_NOTE'	=> substr((string) $row['flag_reason'], -5) === '_note',
				'DATE'		=> $this->user->format_date($row['flag_time']),
				'U_APPROVE'	=> $this->u_action . '&amp;action=approve&amp;f=' . (int) $row['flag_id'] . '&amp;hash=' . $hash,
				'U_DELETE'	=> $this->u_action . '&amp;action=delete&amp;f=' . (int) $row['flag_id'] . '&amp;hash=' . $hash,
			]);
		}
	}

	/* ---------------------------------------------------------------
	 * Categories
	 * ------------------------------------------------------------- */

	protected function mode_cats()
	{
		$action = $this->request->variable('action', '');
		$cat_id = $this->request->variable('c', 0);

		if ($action === 'add' && $this->request->is_set_post('submit'))
		{
			$this->check_form();
			$name = $this->request->variable('cat_name', '', true);

			if ($name === '')
			{
				trigger_error($this->language->lang('ACP_AW_ARCADE_CAT_NAME_EMPTY') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$new_id = $this->games->add_cat($name);
			$this->save_cat_details($new_id);

			trigger_error($this->language->lang('ACP_AW_ARCADE_UPDATED') . adm_back_link($this->u_action));
		}

		if (in_array($action, ['up', 'down'], true) && $cat_id)
		{
			if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_move'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->games->move_cat($cat_id, $action);
			redirect($this->u_action);
		}

		if ($action === 'delete' && $cat_id)
		{
			$cat = $this->games->get_cat($cat_id);

			if ($cat && confirm_box(true))
			{
				$this->games->delete_cat($cat_id);
				$this->access->delete_cat($cat_id);
				trigger_error($this->language->lang('ACP_AW_ARCADE_UPDATED') . adm_back_link($this->u_action));
			}

			if ($cat)
			{
				confirm_box(false, $this->language->lang('ACP_AW_ARCADE_DELETE_CAT_CONFIRM', $cat['cat_name']), build_hidden_fields([
					'action'	=> 'delete',
					'c'			=> $cat_id,
				]));
			}

			redirect($this->u_action);
		}

		if ($action === 'edit' && $cat_id)
		{
			$cat = $this->games->get_cat($cat_id);

			if (!$cat)
			{
				trigger_error($this->language->lang('AW_ARCADE_NO_CAT') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			if ($this->request->is_set_post('submit'))
			{
				$this->check_form();
				$name = $this->request->variable('cat_name', '', true);

				if ($name === '')
				{
					trigger_error($this->language->lang('ACP_AW_ARCADE_CAT_NAME_EMPTY') . adm_back_link($this->u_action), E_USER_WARNING);
				}

				$this->games->update_cat($cat_id, ['cat_name' => $name]);
				$this->save_cat_details($cat_id);

				if ($this->request->variable('cat_reset_plays', 0))
				{
					$this->games->reset_plays_cat($cat_id);
				}

				if ($this->request->variable('cat_reset_ratings', 0) && ($ids = $this->games->cat_game_ids($cat_id)))
				{
					$this->ratings->reset($ids);
				}

				trigger_error($this->language->lang('ACP_AW_ARCADE_UPDATED') . adm_back_link($this->u_action));
			}

			$this->assign_point_fields($cat, 'cat');
			$this->assign_cat_images($cat['cat_image']);
			$this->assign_group_options($this->access->get_cat_groups($cat_id));
			$this->assign_forum_options('cat_forums', (int) $cat['cat_news_forum']);

			$this->template->assign_vars([
				'S_AW_CAT_EDIT'		=> true,
				'CAT_NAME'			=> $cat['cat_name'],
				'CAT_DESC'			=> $cat['cat_desc'],
				'S_CAT_PROTECTED'	=> $cat['cat_password'] !== '',
				'S_CAT_ONLINE_HIDE'	=> !empty($cat['cat_online_hide']),
				'S_CAT_SHOW_MODE'	=> isset($cat['cat_show_mode']) ? (int) $cat['cat_show_mode'] : 0,
				'CAT_SHOW_FROM'		=> $this->show_date_value($cat, 'cat_show_from'),
				'CAT_SHOW_TO'		=> $this->show_date_value($cat, 'cat_show_to'),
				'U_CAT_ACTION'		=> $this->u_action . '&amp;action=edit&amp;c=' . $cat_id,
				'U_BACK'			=> $this->u_action,
			]);

			return;
		}

		$hash = generate_link_hash('aw_arcade_move');

		foreach ($this->games->get_cats() as $cat)
		{
			$id = (int) $cat['cat_id'];
			$this->template->assign_block_vars('cats', [
				'NAME'			=> $cat['cat_name'],
				'DESC'			=> $cat['cat_desc'],
				'COUNT'			=> (int) $cat['game_count'],
				'S_PROTECTED'	=> $cat['cat_password'] !== '',
				'S_ONLINE_HIDE'	=> !empty($cat['cat_online_hide']),
				'S_OUT_OF_SEASON'	=> !\arcadewelten\arcade\core\access::in_season($cat),
				'GROUPS'		=> $this->group_names($this->access->get_cat_groups($id)),
				'U_EDIT'		=> $this->u_action . '&amp;action=edit&amp;c=' . $id,
				'U_DELETE'		=> $this->u_action . '&amp;action=delete&amp;c=' . $id,
				'U_UP'			=> $this->u_action . '&amp;action=up&amp;c=' . $id . '&amp;hash=' . $hash,
				'U_DOWN'		=> $this->u_action . '&amp;action=down&amp;c=' . $id . '&amp;hash=' . $hash,
			]);
		}

		$this->assign_point_fields([], 'cat');
		$this->assign_cat_images('');
		$this->assign_group_options([]);
		$this->assign_forum_options('cat_forums', 0);
		$this->template->assign_var('U_CAT_ADD', $this->u_action . '&amp;action=add');
	}

	/**
	 * Bundled category images plus the board's own folder images/arcade/cats/.
	 *
	 * @return array path relative to the board root => label
	 */
	protected function cat_image_choices()
	{
		$choices = [];
		$dirs = [
			'ext/arcadewelten/arcade/images/cats/'	=> '',
			'images/arcade/cats/'					=> $this->language->lang('ACP_AW_ARCADE_CAT_IMAGE_OWN') . ': ',
		];

		foreach ($dirs as $dir => $prefix)
		{
			$files = is_dir($this->root_path . $dir) ? scandir($this->root_path . $dir) : [];

			foreach ($files as $file)
			{
				if (preg_match('#^[A-Za-z0-9_\-.]+\.(png|gif|jpe?g|webp|svg)$#i', $file))
				{
					$name = pathinfo($file, PATHINFO_FILENAME);
					$key = 'ACP_AW_ARCADE_IMG_' . strtoupper($name);
					$label = ($prefix === '' && $this->language->is_set($key)) ? $this->language->lang($key) : ucwords(str_replace(['_', '-'], ' ', $name));
					$choices[$dir . $file] = $prefix . $label;
				}
			}
		}

		return $choices;
	}

	protected function assign_cat_images($current)
	{
		$choices = $this->cat_image_choices();
		$custom = ($current !== '' && !isset($choices[$current])) ? $current : '';

		foreach ($choices as $path => $label)
		{
			$this->template->assign_block_vars('cat_images', [
				'PATH'		=> $path,
				'LABEL'		=> $label,
				'URL'		=> $this->root_path . $path,
				'S_SELECTED'	=> $path === $current,
			]);
		}

		$this->template->assign_vars([
			'CAT_IMAGE_CUSTOM'	=> $custom,
			'CAT_IMAGE_PREVIEW'	=> $current !== '' ? $this->root_path . $current : '',
			'AW_BOARD_ROOT'		=> $this->root_path,
		]);
	}

	protected function save_cat_details($cat_id)
	{
		$image = trim(str_replace('\\', '/', $this->request->variable('cat_image_custom', '')), '/');

		if ($image === '')
		{
			$picked = $this->request->variable('cat_image_pick', '');
			$image = isset($this->cat_image_choices()[$picked]) ? $picked : '';
		}

		if ($image !== '' && (strpos($image, '..') !== false || !preg_match('#^[A-Za-z0-9_\-./]+\.(png|gif|jpe?g|webp|svg)$#i', $image)))
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_CAT_IMAGE_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$show = $this->read_show_fields();

		$data = [
			'cat_desc'			=> $this->request->variable('cat_desc', '', true),
			'cat_image'			=> $image,
			'cat_news_forum'	=> $this->request->variable('cat_news_forum', 0),
			'cat_online_hide'	=> $this->request->variable('cat_online_hide', 0) ? 1 : 0,
			'cat_show_mode'		=> $show['mode'],
			'cat_show_from'		=> $show['from'],
			'cat_show_to'		=> $show['to'],
		] + $this->read_point_fields('cat');
		$password = $this->request->variable('cat_password', '', true);

		if ($this->request->variable('cat_password_remove', 0))
		{
			$data['cat_password'] = '';
		}
		else if ($password !== '')
		{
			$data['cat_password'] = $this->access->hash($password);
		}

		$this->games->update_cat($cat_id, $data);
		$this->access->set_cat_groups($cat_id, $this->request->variable('cat_groups', [0]));
	}

	/**
	 * Set minimum play time, maximum score and point values for several games.
	 * Empty fields stay unchanged; "-" puts a point value back to category/global.
	 *
	 * @return int number of changed games
	 */
	protected function bulk_values(array $ids)
	{
		$data = [];

		$min_time = trim($this->request->variable('bv_min_time', ''));
		if ($min_time !== '')
		{
			$data['game_min_time'] = max(0, min(3600, (int) $min_time));
		}

		$max_score = trim(str_replace(',', '.', $this->request->variable('bv_max_score', '')));
		if ($max_score !== '')
		{
			$data['game_max_score'] = max(0, (float) $max_score);
		}

		foreach (\arcadewelten\arcade\core\points::KEYS as $key)
		{
			$raw = trim(str_replace(',', '.', $this->request->variable('bv_pt_' . $key, '')));
			if ($raw === '-')
			{
				$data['game_' . $key] = -1;
			}
			else if ($raw !== '')
			{
				$data['game_' . $key] = $key === 'jackpot' ? min(100, max(0, (float) $raw)) : max(0, (float) $raw);
			}
		}

		if (!$data || !$ids)
		{
			return 0;
		}

		foreach ($ids as $id)
		{
			$this->games->update_game((int) $id, $data);
		}

		return count($ids);
	}

	protected function user_id_by_name($name)
	{
		global $db;

		$sql = 'SELECT user_id FROM ' . USERS_TABLE . "
			WHERE username_clean = '" . $db->sql_escape(utf8_clean_string($name)) . "'
				AND user_id <> " . ANONYMOUS;
		$result = $db->sql_query($sql);
		$user_id = (int) $db->sql_fetchfield('user_id');
		$db->sql_freeresult($result);

		return $user_id;
	}

	protected function phpbb_root_path_web()
	{
		global $phpbb_root_path;

		return $phpbb_root_path;
	}

	/**
	 * Postable forums as a select list (template block $block).
	 */
	protected function assign_forum_options($block, $selected)
	{
		$default = (int) $this->config['aw_arcade_news_forum'];
		if (!function_exists('make_forum_select'))
		{
			global $phpbb_root_path, $phpEx;
			include $phpbb_root_path . 'includes/functions_admin.' . $phpEx;
		}

		foreach (make_forum_select(false, false, true, true, true, false, true) as $forum)
		{
			$this->template->assign_block_vars($block, [
				'ID'		=> (int) $forum['forum_id'],
				'NAME'		=> $forum['padding'] . $forum['forum_name'],
				'S_SEL'		=> (int) $forum['forum_id'] === (int) $selected,
				'S_POST'	=> (int) $forum['forum_type'] === FORUM_POST,
			]);

			if ((int) $forum['forum_id'] === $default)
			{
				$this->template->assign_var('AW_DEFAULT_NEWS_FORUM', $forum['forum_name']);
			}
		}
	}

	/**
	 * Group choice for a category (multi-select; nothing selected = everybody).
	 */
	protected function assign_group_options(array $selected)
	{
		global $phpbb_container;

		$group_helper = $phpbb_container->get('group_helper');
		$db = $phpbb_container->get('dbal.conn');

		$sql = 'SELECT group_id, group_name, group_type FROM ' . GROUPS_TABLE . "
			WHERE group_name <> 'BOTS'
			ORDER BY group_type DESC, group_name ASC";
		$result = $db->sql_query($sql);
		while ($row = $db->sql_fetchrow($result))
		{
			$this->template->assign_block_vars('cat_groups', [
				'ID'		=> (int) $row['group_id'],
				'NAME'		=> $group_helper->get_name($row['group_name']),
				'S_SEL'		=> in_array((int) $row['group_id'], $selected, true),
			]);
		}
		$db->sql_freeresult($result);
	}

	/**
	 * Names of the groups a category is limited to, for the category list.
	 */
	protected function group_names(array $group_ids)
	{
		global $phpbb_container;

		if (!$group_ids)
		{
			return '';
		}

		$group_helper = $phpbb_container->get('group_helper');
		$db = $phpbb_container->get('dbal.conn');

		$names = [];
		$result = $db->sql_query('SELECT group_name FROM ' . GROUPS_TABLE . ' WHERE ' . $db->sql_in_set('group_id', $group_ids) . ' ORDER BY group_name');
		while ($row = $db->sql_fetchrow($result))
		{
			$names[] = $group_helper->get_name($row['group_name']);
		}
		$db->sql_freeresult($result);

		return implode(', ', $names);
	}

	/* ---------------------------------------------------------------
	 * Tournaments
	 * ------------------------------------------------------------- */

	protected function mode_tourneys()
	{
		// Start and end what is due, so the list shows the real state.
		$this->tourney_jobs->run();

		$action = $this->request->variable('action', '');
		$tourney_id = $this->request->variable('t', 0);

		if ($action === 'delete' && $tourney_id)
		{
			$tourney = $this->tourneys->get($tourney_id);

			if ($tourney && confirm_box(true))
			{
				$this->tourneys->delete($tourney_id);
				$this->certs->delete_tourney($tourney_id);
				$this->log_admin('LOG_AW_ARCADE_TOURNEY_DELETED', [$tourney['tourney_name']]);
				trigger_error($this->language->lang('ACP_AW_ARCADE_TOURNEY_DELETED') . adm_back_link($this->u_action));
			}
			else if ($tourney)
			{
				confirm_box(false, $this->language->lang('ACP_AW_ARCADE_TOURNEY_DELETE_CONFIRM', $tourney['tourney_name']), build_hidden_fields(['action' => 'delete', 't' => $tourney_id]));
			}

			redirect($this->u_action);
		}

		if ($action === 'add' || $action === 'edit')
		{
			$this->tourney_form($action === 'edit' ? $tourney_id : 0);
			return;
		}

		$players = $this->tourneys->count_players();

		foreach ($this->tourneys->get_all() as $tourney)
		{
			$status = \arcadewelten\arcade\core\tourneys::status($tourney);
			$id = (int) $tourney['tourney_id'];

			$this->template->assign_block_vars('tourneys', [
				'NAME'		=> $tourney['tourney_name'],
				'START'		=> $this->user->format_date((int) $tourney['tourney_start']),
				'END'		=> $this->user->format_date((int) $tourney['tourney_end']),
				'STATUS'	=> $this->language->lang('ACP_AW_ARCADE_TOURNEY_' . strtoupper($status)),
				'GAMES'		=> count($this->tourneys->get_game_ids($id)),
				'PLAYERS'	=> isset($players[$id]) ? $players[$id] : 0,
				'U_VIEW'	=> append_sid($this->phpbb_root_path_web() . 'app.php/arcadehall/tourney/' . $id),
				'U_EDIT'	=> $status !== \arcadewelten\arcade\core\tourneys::FINISHED ? $this->u_action . '&amp;action=edit&amp;t=' . $id : '',
				'U_DELETE'	=> $this->u_action . '&amp;action=delete&amp;t=' . $id,
			]);
		}

		$this->template->assign_vars([
			'S_AW_TOURNEYS_ON'	=> $this->tourneys->enabled(),
			'U_AW_TOURNEY_ADD'	=> $this->u_action . '&amp;action=add',
		]);
	}

	protected function tourney_form($tourney_id)
	{
		$tourney = $tourney_id ? $this->tourneys->get($tourney_id) : false;

		if ($tourney_id && (!$tourney || \arcadewelten\arcade\core\tourneys::status($tourney) === \arcadewelten\arcade\core\tourneys::FINISHED))
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_TOURNEY_LOCKED') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$errors = [];
		$data = $tourney ?: [
			'tourney_name'		=> '',
			'tourney_desc'		=> '',
			'tourney_start'		=> mktime((int) date('G') + 1, 0, 0),
			'tourney_end'		=> mktime((int) date('G') + 1, 0, 0) + 7 * 86400,
			'tourney_prize_1'	=> 0,
			'tourney_prize_2'	=> 0,
			'tourney_prize_3'	=> 0,
		];
		$game_ids = $tourney ? $this->tourneys->get_game_ids($tourney_id) : [];
		$started = $tourney && (int) $tourney['tourney_start'] <= time();

		if ($this->request->is_set_post('submit'))
		{
			$this->check_form();

			$data['tourney_name'] = utf8_normalize_nfc(trim($this->request->variable('tourney_name', '', true)));
			$data['tourney_desc'] = utf8_normalize_nfc(trim($this->request->variable('tourney_desc', '', true)));
			// A running tournament keeps its start (the locked field is not even sent by the browser).
			$start = $started ? (int) $tourney['tourney_start'] : $this->parse_datetime($this->request->variable('tourney_start', ''));
			$end = $this->parse_datetime($this->request->variable('tourney_end', ''));
			$game_ids = array_map('intval', $this->request->variable('tourney_games', [0]));
			$game_ids = array_values(array_filter($game_ids));

			foreach ([1, 2, 3] as $place)
			{
				$data['tourney_prize_' . $place] = max(0, round((float) str_replace(',', '.', $this->request->variable('tourney_prize_' . $place, '0')), 2));
			}

			// A running tournament keeps its start; changing it would change who already counted.
			if (!$started)
			{
				$data['tourney_start'] = $start;
			}
			$data['tourney_end'] = $end;

			if ($data['tourney_name'] === '')
			{
				$errors[] = $this->language->lang('ACP_AW_ARCADE_TOURNEY_ERR_NAME');
			}

			if (!$start || !$end || $end <= (int) $data['tourney_start'])
			{
				$errors[] = $this->language->lang('ACP_AW_ARCADE_TOURNEY_ERR_PERIOD');
			}
			else if ($end <= time())
			{
				$errors[] = $this->language->lang('ACP_AW_ARCADE_TOURNEY_ERR_PAST');
			}

			if (!$game_ids)
			{
				$errors[] = $this->language->lang('ACP_AW_ARCADE_TOURNEY_ERR_GAMES');
			}

			if (!$errors)
			{
				$save = [
					'tourney_name'		=> $data['tourney_name'],
					'tourney_desc'		=> $data['tourney_desc'],
					'tourney_start'		=> (int) $data['tourney_start'],
					'tourney_end'		=> (int) $data['tourney_end'],
					'tourney_prize_1'	=> $data['tourney_prize_1'],
					'tourney_prize_2'	=> $data['tourney_prize_2'],
					'tourney_prize_3'	=> $data['tourney_prize_3'],
				];

				$before_games = $tourney ? $this->tourneys->get_game_ids($tourney_id) : [];
				$this->tourneys->save($tourney_id, $save, $game_ids);

				// Running tournament: tell the start topic what changed.
				if ($tourney)
				{
					$this->tourney_jobs->changed($tourney, $before_games, $tourney_id);
				}
				$this->log_admin($tourney_id ? 'LOG_AW_ARCADE_TOURNEY_EDITED' : 'LOG_AW_ARCADE_TOURNEY_ADDED', [$save['tourney_name']]);

				// Starting right now: announce at once instead of waiting for the cron.
				$this->tourney_jobs->run();

				trigger_error($this->language->lang('ACP_AW_ARCADE_TOURNEY_SAVED') . adm_back_link($this->u_action));
			}
		}

		// Games grouped by category, active games only.
		$cats = [0 => $this->language->lang('ACP_AW_ARCADE_NO_CAT')];
		foreach ($this->games->get_cats() as $cat)
		{
			$cats[(int) $cat['cat_id']] = $cat['cat_name'];
		}

		$by_cat = [];
		foreach ($this->games->list_games(0, 0, 100000, true) as $game)
		{
			if ((int) $game['game_save_type'] === games::SAVE_NONE)
			{
				continue;
			}
			$by_cat[(int) $game['cat_id']][] = $game;
		}

		foreach ($cats as $cat_id => $cat_name)
		{
			if (empty($by_cat[$cat_id]))
			{
				continue;
			}

			$this->template->assign_block_vars('tg_cats', ['NAME' => $cat_name]);

			foreach ($by_cat[$cat_id] as $game)
			{
				$this->template->assign_block_vars('tg_cats.games', [
					'ID'		=> (int) $game['game_id'],
					'NAME'		=> $game['game_name'],
					'S_SEL'		=> in_array((int) $game['game_id'], $game_ids, true),
				]);
			}
		}

		$this->template->assign_vars([
			'S_AW_TOURNEY_FORM'		=> true,
			'S_AW_TOURNEY_STARTED'	=> $started,
			'AW_TOURNEY_ERRORS'		=> $errors ? implode('<br>', $errors) : '',
			'AW_TOURNEY_NAME'		=> $data['tourney_name'],
			'AW_TOURNEY_DESC'		=> $data['tourney_desc'],
			'AW_TOURNEY_START'		=> $this->format_datetime((int) $data['tourney_start']),
			'AW_TOURNEY_END'		=> $this->format_datetime((int) $data['tourney_end']),
			'AW_TOURNEY_PRIZE_1'	=> (float) $data['tourney_prize_1'],
			'AW_TOURNEY_PRIZE_2'	=> (float) $data['tourney_prize_2'],
			'AW_TOURNEY_PRIZE_3'	=> (float) $data['tourney_prize_3'],
			'S_AW_POINTS_AVAILABLE'	=> $this->points->available(),
			'U_AW_TOURNEY_FORM'		=> $this->u_action . '&amp;action=' . ($tourney_id ? 'edit&amp;t=' . (int) $tourney_id : 'add'),
		]);
	}

	/**
	 * "2026-11-20T18:00" in the admin's time zone -> timestamp (0 if invalid).
	 */
	protected function parse_datetime($value)
	{
		$date = \DateTime::createFromFormat('Y-m-d\TH:i', (string) $value, $this->user->timezone);

		return $date ? $date->getTimestamp() : 0;
	}

	protected function format_datetime($timestamp)
	{
		$date = new \DateTime('@' . (int) $timestamp);
		$date->setTimezone($this->user->timezone);

		return $date->format('Y-m-d\TH:i');
	}

	protected function log_admin($key, array $args)
	{
		global $phpbb_container;

		$phpbb_container->get('log')->add('admin', $this->user->data['user_id'], $this->user->ip, $key, false, $args);
	}

	/**
	 * Certificates already drawn are kept as files. After a change of look
	 * they show the old one, so they go.
	 */
	protected function clear_cert_cache()
	{
		// The number rides along in the address of every certificate, so a
		// browser that was handed an old picture asks for a new one instead
		// of showing what it kept.
		$this->config->increment('aw_arcade_certs_rev', 1);

		$dir = $this->root_path . 'cache/aw_arcade_certs';

		if (!is_dir($dir))
		{
			return;
		}

		foreach ((array) glob($dir . '/*.png') as $file)
		{
			@unlink($file);
		}
	}

	protected function assign_cat_options($selected)
	{
		foreach ($this->games->get_cats() as $cat)
		{
			$this->template->assign_block_vars('cat_options', [
				'ID'		=> (int) $cat['cat_id'],
				'NAME'		=> $cat['cat_name'],
				'S_SEL'		=> (int) $cat['cat_id'] === (int) $selected,
			]);
		}
	}

	/**
	 * Why a game cannot be imported, in words (also for constants we have no text for).
	 */
	protected function import_reason(array $g)
	{
		if ($g['reason'] === '')
		{
			return '';
		}

		$key = 'ACP_AW_ARCADE_REASON_' . $g['reason'];

		if (!$this->language->is_set($key))
		{
			return $this->language->lang('ACP_AW_ARCADE_REASON_UNKNOWN', $g['reason']);
		}

		return $this->language->lang($key, $g['reason_arg']);
	}

	/**
	 * Take one game as a zip archive and unpack it into the games folder.
	 */
	protected function upload_zip()
	{
		$this->check_form();

		if (!$this->unpacker->available())
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_NO_ZIP') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$file = $this->request->file('aw_zip');

		$error = isset($file['error']) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;

		if (empty($file['name']) || $error !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name']))
		{
			$key = in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'ACP_AW_ARCADE_ZIP_TOO_LARGE' : 'ACP_AW_ARCADE_ZIP_NO_FILE';
			trigger_error($this->language->lang($key, $this->max_upload()) . adm_back_link($this->u_action), E_USER_WARNING);
		}

		if (strtolower((string) pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'zip')
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_ZIP_ONLY') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		try
		{
			$dir = $this->unpacker->unpack($file['tmp_name'], $file['name'], (bool) $this->request->variable('aw_replace', 0));
		}
		catch (\RuntimeException $e)
		{
			$args = array_map('utf8_htmlspecialchars', $this->unpacker->error_args);
			$text = $this->language->lang($e->getMessage(), ...$args);

			trigger_error($text . adm_back_link($this->u_action), E_USER_WARNING);
		}

		// The files the game pulls in itself get a fresh marker, so a player who
		// already has the old ones gets the new ones instead of a mixture. A
		// game that is not installed yet gets its date written down on import.
		$row = $this->games->game_by_dir($dir);

		if ($row)
		{
			$this->cachetag->refresh($row);
		}
		else
		{
			$this->cachetag->stamp_game($dir, $dir);
		}

		$message = $this->language->lang($this->unpacker->replaced ? 'ACP_AW_ARCADE_ZIP_REPLACED' : 'ACP_AW_ARCADE_ZIP_DONE', $dir);

		if ($this->unpacker->gamedata)
		{
			$message .= '<br><br>' . $this->language->lang('ACP_AW_ARCADE_ZIP_GAMEDATA', $this->unpacker->gamedata);
		}

		if ($this->unpacker->skipped)
		{
			$message .= '<br><br>' . $this->language->lang('ACP_AW_ARCADE_ZIP_SKIPPED', implode(', ', array_map('utf8_htmlspecialchars', array_slice($this->unpacker->skipped, 0, 20))));
		}

		trigger_error($message . adm_back_link($this->u_action));
	}

	/**
	 * What the server allows per upload, as a readable size.
	 */
	protected function max_upload()
	{
		$to_bytes = function ($value) {
			$value = trim((string) $value);
			$units = ['k' => 1024, 'm' => 1048576, 'g' => 1073741824];
			$unit = strtolower(substr($value, -1));

			return (int) ((float) $value * (isset($units[$unit]) ? $units[$unit] : 1));
		};

		$limits = array_filter([$to_bytes(ini_get('upload_max_filesize')), $to_bytes(ini_get('post_max_size'))]);

		return get_formatted_filesize($limits ? min($limits) : 0);
	}

	/**
	 * Write or remove the .htaccess in the games folder.
	 *
	 * Game install files are data for the arcade, which only ever reads them.
	 * The web server would still run one if somebody called it directly, and
	 * this file stops that. Images, SWF and HTML files stay reachable.
	 */
	protected function protect_games_dir($write)
	{
		if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_protect'))
		{
			trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$folder = $this->games->games_fs_path();
		$file = $folder . '.htaccess';

		// Only this section is written or taken out. Strict mode keeps its own
		// in the same file, and lines from neither of us are left alone.
		if (!$write)
		{
			if (!$this->strict->section($folder, 'protect', null))
			{
				trigger_error($this->language->lang('ACP_AW_ARCADE_PROTECT_FAILED', $file) . adm_back_link($this->u_action), E_USER_WARNING);
			}

			trigger_error($this->language->lang('ACP_AW_ARCADE_PROTECT_REMOVED') . adm_back_link($this->u_action));
		}

		$content = "# Written by the arcade: install files of games are read by it,\n"
			. "# they are never pages.\n"
			. "<FilesMatch \"\\.(php|php3|php4|php5|php7|php8|phtml|inc)$\">\n"
			. "\t<IfModule mod_authz_core.c>\n"
			. "\t\tRequire all denied\n"
			. "\t</IfModule>\n"
			. "\t<IfModule !mod_authz_core.c>\n"
			. "\t\tOrder allow,deny\n"
			. "\t\tDeny from all\n"
			. "\t</IfModule>\n"
			. "</FilesMatch>";

		if (!$this->strict->section($folder, 'protect', $content))
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_PROTECT_FAILED', $file) . adm_back_link($this->u_action), E_USER_WARNING);
		}

		trigger_error($this->language->lang('ACP_AW_ARCADE_PROTECT_WRITTEN') . adm_back_link($this->u_action));
	}

	/**
	 * Import every game in the folder, a chunk at a time.
	 *
	 * The page sends itself on again after each chunk, so even thousands of
	 * games cannot run into the time limit of the server. Games that cannot
	 * be read are skipped and counted, and no topics are announced here: with
	 * a big collection that would flood the forum.
	 */
	protected function import_all()
	{
		if (!check_link_hash($this->request->variable('hash', ''), 'aw_arcade_import_all'))
		{
			trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$chunk = 25;
		$cat_id = $this->request->variable('cat', 0);
		$done = max(0, $this->request->variable('done', 0));
		$skipped = max(0, $this->request->variable('skipped', 0));

		$candidates = $this->importer->candidate_dirs();
		$total = count($candidates) + $done;
		$slice = array_slice($candidates, $skipped, $chunk);

		if (!$slice)
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_IMPORT_ALL_DONE', $done, $skipped) . adm_back_link($this->u_action));
		}

		$count = $this->importer->import($slice, $cat_id, true);
		$done += $count;
		$skipped += count($slice) - $count;

		$url = $this->u_action . '&amp;action=import_all&amp;hash=' . generate_link_hash('aw_arcade_import_all')
			. '&amp;cat=' . (int) $cat_id . '&amp;done=' . (int) $done . '&amp;skipped=' . (int) $skipped;

		meta_refresh(1, str_replace('&amp;', '&', $url));

		trigger_error($this->language->lang('ACP_AW_ARCADE_IMPORT_ALL_PROGRESS', $done, max($total, $done)) . '<br><br><a href="' . $url . '">' . $this->language->lang('ACP_AW_ARCADE_IMPORT_ALL_NEXT') . '</a>');
	}

	/**
	 * Where the games folder is expected, written out, so an admin can
	 * compare it with what the FTP program shows.
	 */
	protected function expected_games_dir()
	{
		$path = $this->games->games_fs_path();
		$real = realpath($this->root_path);

		return ($real !== false) ? str_replace('\\', '/', $real) . '/' . $this->games->games_path() : $path;
	}

	/**
	 * Period of a category from the form: mode plus the two days.
	 *
	 * Once: timestamps, from the start of the first day to the end of the
	 * last one, in the board's time zone. Every year: the year of the chosen
	 * dates does not matter, only day and month are kept (as MMDD).
	 */
	protected function read_show_fields()
	{
		$mode = $this->request->variable('cat_show_mode', 0);
		$mode = in_array($mode, [\arcadewelten\arcade\core\access::SHOW_ONCE, \arcadewelten\arcade\core\access::SHOW_YEARLY], true) ? $mode : \arcadewelten\arcade\core\access::SHOW_ALWAYS;

		if ($mode === \arcadewelten\arcade\core\access::SHOW_ALWAYS)
		{
			return ['mode' => $mode, 'from' => 0, 'to' => 0];
		}

		$from = $this->parse_show_date($this->request->variable('cat_show_from', ''), $mode, false);
		$to = $this->parse_show_date($this->request->variable('cat_show_to', ''), $mode, true);

		if ($mode === \arcadewelten\arcade\core\access::SHOW_YEARLY && (!$from || !$to))
		{
			trigger_error($this->language->lang('ACP_AW_ARCADE_CAT_SHOW_NEED_DAYS') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		return ['mode' => $mode, 'from' => $from, 'to' => $to];
	}

	/**
	 * One date of the form as a timestamp (once) or as MMDD (every year).
	 */
	protected function parse_show_date($value, $mode, $end_of_day)
	{
		if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', trim($value), $m))
		{
			return 0;
		}

		if ($mode === \arcadewelten\arcade\core\access::SHOW_YEARLY)
		{
			return (int) ($m[2] . $m[3]);
		}

		try
		{
			$zone = new \DateTimeZone($this->config['board_timezone'] ? $this->config['board_timezone'] : 'UTC');
		}
		catch (\Exception $e)
		{
			$zone = new \DateTimeZone('UTC');
		}

		$date = new \DateTime(trim($value) . ($end_of_day ? ' 23:59:59' : ' 00:00:00'), $zone);

		return (int) $date->getTimestamp();
	}

	/**
	 * A stored day as the value of a date field (YYYY-MM-DD).
	 */
	protected function show_date_value(array $cat, $field)
	{
		$value = isset($cat[$field]) ? (int) $cat[$field] : 0;

		if (!$value)
		{
			return '';
		}

		if ((int) $cat['cat_show_mode'] === \arcadewelten\arcade\core\access::SHOW_YEARLY)
		{
			// Only day and month are stored; the year is just for the date field.
			// A period over new year ends in the following year, so it reads right.
			$year = (int) date('Y');
			$wraps = (int) $cat['cat_show_from'] > (int) $cat['cat_show_to'];

			if ($wraps && $field === 'cat_show_to')
			{
				$year++;
			}

			return sprintf('%04d-%02d-%02d', $year, (int) floor($value / 100), $value % 100);
		}

		return date('Y-m-d', $value);
	}
}
