<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
	protected $legacy;
	protected $scores;
	protected $ratings;
	protected $recent;
	protected $access;
	protected $duels;
	protected $favorites;
	protected $reports;
	/** @var array|null */
	protected $medal_counts;
	protected $helper;
	protected $template;
	protected $request;
	protected $user;
	protected $language;
	protected $config;

	/** @var array|null user_id => number of records */
	protected $record_counts;

	/** @var \arcadewelten\arcade\core\tourneys */
	protected $tourneys;

	/** @var \arcadewelten\arcade\core\games */
	protected $games;

	/** @var \arcadewelten\arcade\core\certs|null */
	protected $certs;

	public function __construct(\arcadewelten\arcade\core\legacy $legacy, \arcadewelten\arcade\core\scores $scores, \arcadewelten\arcade\core\ratings $ratings, \arcadewelten\arcade\core\recent $recent, \arcadewelten\arcade\core\access $access, \arcadewelten\arcade\core\duels $duels, \arcadewelten\arcade\core\favorites $favorites, \arcadewelten\arcade\core\reports $reports, \phpbb\controller\helper $helper, \phpbb\template\template $template, \phpbb\request\request_interface $request, \phpbb\user $user, \phpbb\language\language $language, \phpbb\config\config $config, \arcadewelten\arcade\core\tourneys $tourneys, \arcadewelten\arcade\core\games $games, ?\arcadewelten\arcade\core\certs $certs = null)
	{
		$this->certs = $certs;
		$this->config = $config;
		$this->user = $user;
		$this->language = $language;
		$this->legacy = $legacy;
		$this->scores = $scores;
		$this->ratings = $ratings;
		$this->recent = $recent;
		$this->access = $access;
		$this->duels = $duels;
		$this->favorites = $favorites;
		$this->reports = $reports;
		$this->helper = $helper;
		$this->template = $template;
		$this->request = $request;
		$this->tourneys = $tourneys;
		$this->games = $games;
	}

	public static function getSubscribedEvents()
	{
		return [
			'core.common'				=> 'legacy_scores',
			'core.user_setup'			=> 'load_language',
			'core.permissions'			=> 'add_permissions',
			'core.page_header'			=> 'page_header',
			'core.delete_user_after'	=> 'delete_users',
			'core.viewtopic_modify_post_row'	=> 'post_records',
			'core.memberlist_view_profile'		=> 'profile_records',
			'core.index_modify_page_title'		=> 'latest_records',
		];
	}

	/**
	 * Old arcade games send their scores to the board's index.php.
	 */
	public function legacy_scores()
	{
		$script = basename((string) $this->request->server('SCRIPT_NAME', ''));

		if ($script === 'newscore.php')
		{
			// Activity Mod games: root file newscore.php starts phpBB, we take over here.
			$response = $this->legacy->handle(true);
		}
		else if ($this->legacy->is_legacy_request())
		{
			// Which file the call lands in does not matter. A game builds the
			// address from the page it runs on, so on a board with readable
			// addresses it can end up at app.php instead of index.php, and
			// with a path in front that is a route rather than a folder. The
			// request is ours either way: no page of the board carries these
			// parameters, and this runs before the routing that would answer
			// such an address with "page not found".
			$response = $this->legacy->handle();
		}
		else if ($script === 'arcade.php')
		{
			// Old links of the JV arcade (arcade.php in the board root, e.g. in old forum posts).
			$response = $this->old_arcade_link();
		}
		else
		{
			return;
		}

		$response->send();

		garbage_collection();
		exit_handler();
	}

	/**
	 * Permanent redirect for old JV arcade links:
	 * arcade.php?mode=stats&u=ID → records page of the member, everything else → arcade.
	 * Game ids of the JV arcade differ from ours, so game links go to the arcade start page.
	 */
	protected function old_arcade_link()
	{
		$mode = $this->request->variable('mode', '');
		$user_id = $this->request->variable('u', 0);

		$url = ($mode === 'stats' && $user_id > 0)
			? $this->helper->route('arcadewelten_arcade_user', ['user_id' => $user_id], false, false, \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL)
			: $this->helper->route('arcadewelten_arcade_index', [], false, false, \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL);

		return new \Symfony\Component\HttpFoundation\RedirectResponse($url, 301);
	}

	public function load_language($event)
	{
		$lang_set_ext = $event['lang_set_ext'];
		$lang_set_ext[] = [
			'ext_name'	=> 'arcadewelten/arcade',
			'lang_set'	=> 'common',
		];
		$event['lang_set_ext'] = $lang_set_ext;
	}

	/**
	 * Permission "Can use the arcade" in the ACP (user permissions, tab "Misc").
	 */
	public function add_permissions($event)
	{
		$permissions = $event['permissions'];
		$permissions['u_aw_arcade_play'] = ['lang' => 'ACL_U_AW_ARCADE_PLAY', 'cat' => 'misc'];
		$permissions['u_aw_arcade_download'] = ['lang' => 'ACL_U_AW_ARCADE_DOWNLOAD', 'cat' => 'misc'];
		$event['permissions'] = $permissions;
	}

	public function page_header()
	{
		// Remove expired play sessions at most once per hour (privacy: no data kept longer than needed).
		if (time() - (int) $this->config['aw_arcade_last_cleanup'] > 3600)
		{
			$this->config->set('aw_arcade_last_cleanup', time(), false);
			$this->scores->cleanup_sessions();
		}

		$this->template->assign_vars([
			'U_AW_ARCADE'	=> $this->helper->route('arcadewelten_arcade_index'),
			'S_AW_ARCADE_ALLOWED'	=> $this->access->can_use(),
			'S_AW_CREDIT'	=> !empty($this->config['aw_arcade_credit']),
		]);

		// Drop-down menu under "Arcade" in the header (switchable in the ACP).
		if (!empty($this->config['aw_arcade_nav_menu']) && $this->access->can_use())
		{
			$member = $this->user->data['user_id'] != ANONYMOUS && empty($this->user->data['is_bot']);

			$this->template->assign_vars([
				'S_AW_NAV_MENU'		=> true,
				'U_AW_NAV_RANDOM'	=> !empty($this->config['aw_arcade_nav_random']) ? $this->helper->route('arcadewelten_arcade_random') : '',
				'U_AW_NAV_TOURNEYS'	=> $this->tourneys->enabled() ? $this->helper->route('arcadewelten_arcade_tourneys') : '',
				'S_AW_NAV_TOURNEY_RUNNING'	=> $this->tourneys->enabled() && $this->tourneys->has_running(),
				'U_AW_NAV_DUELS'	=> ($member && !empty($this->config['aw_arcade_duels'])) ? $this->helper->route('arcadewelten_arcade_duels') : '',
				'AW_NAV_DUELS_OPEN'	=> ($member && !empty($this->config['aw_arcade_duels'])) ? $this->duels->count_incoming($this->user->data['user_id']) : 0,
			]);
		}
	}

	public function delete_users($event)
	{
		$this->scores->delete_users($event['user_ids']);
		$this->ratings->delete_users($event['user_ids']);
		$this->recent->delete_users($event['user_ids']);
		$this->duels->delete_users($event['user_ids']);
		$this->favorites->delete_users($event['user_ids']);
		$this->reports->delete_users($event['user_ids']);
		$this->tourneys->delete_users($event['user_ids']);

		if ($this->certs)
		{
			$this->certs->delete_users($event['user_ids']);
		}
	}

	/* ---------------------------------------------------------------
	 * Records in the forum (members only)
	 * ------------------------------------------------------------- */

	protected function is_member()
	{
		return $this->user->data['user_id'] != ANONYMOUS && empty($this->user->data['is_bot']);
	}

	/**
	 * Medals text like "🥇 3 · 🥈 1 · 🥉 4" (empty when switched off or none).
	 *
	 * Which places are wanted can be narrowed. The badge in a post asks for
	 * second and third only: a record is a first place and a gold medal is a
	 * first place, so beside the cup the gold would be the same number twice
	 * and say nothing of its own.
	 *
	 * @param int   $user_id the member
	 * @param array $places  which places to show
	 * @return string
	 */
	protected function medals_of($user_id, array $places = [1, 2, 3])
	{
		if (empty($this->config['aw_arcade_medals']))
		{
			return '';
		}

		if ($this->medal_counts === null)
		{
			$this->medal_counts = $this->scores->medal_counts();
		}

		$m = isset($this->medal_counts[(int) $user_id]) ? $this->medal_counts[(int) $user_id] : null;

		if (!$m || !array_sum($m))
		{
			return '';
		}

		$parts = [];
		foreach ([1 => '🥇', 2 => '🥈', 3 => '🥉'] as $place => $icon)
		{
			if ($m[$place] && in_array($place, $places, true))
			{
				$parts[] = '<span title="' . $this->language->lang('AW_ARCADE_MEDAL_' . $place, $m[$place]) . '">' . $icon . ' ' . (int) $m[$place] . '</span>';
			}
		}

		return implode(' · ', $parts);
	}

	/**
	 * How many medals in total, so the word beside them can be put in the
	 * right number.
	 */
	protected function medal_sum_of($user_id)
	{
		if ($this->medal_counts === null)
		{
			$this->medal_counts = $this->scores->medal_counts();
		}

		$m = isset($this->medal_counts[(int) $user_id]) ? $this->medal_counts[(int) $user_id] : null;

		return $m ? (int) array_sum($m) : 0;
	}

	protected function records_of($user_id)
	{
		if ($this->record_counts === null)
		{
			$this->record_counts = $this->scores->record_counts();
		}

		return isset($this->record_counts[(int) $user_id]) ? $this->record_counts[(int) $user_id] : 0;
	}

	public function post_records($event)
	{
		if (!$this->is_member() || $event['poster_id'] == ANONYMOUS)
		{
			return;
		}

		$count = $this->records_of($event['poster_id']);

		// With medals switched on, members with only 2nd/3rd places are shown too.
		$medals = $this->medals_of($event['poster_id'], [2, 3]);

		if (!$count && !$medals)
		{
			return;
		}

		$post_row = $event['post_row'];
		// The number and the wording are kept apart: the badge shows the cup
		// only for records, so a member with nothing but a second place no
		// longer stands there behind a golden cup.
		$post_row['AW_RECORDS'] = (int) $count;
		// Without records the wording would read "no records" over a badge that
		// is standing there for the medals. Then the medals speak for themselves.
		$post_row['AW_RECORDS_TEXT'] = $count ? $this->language->lang('AW_ARCADE_RECORDS', $count) : '';
		$post_row['AW_MEDALS'] = $medals;
		$post_row['U_AW_RECORDS'] = $this->helper->route('arcadewelten_arcade_user', ['user_id' => (int) $event['poster_id']]);
		$event['post_row'] = $post_row;
	}

	public function profile_records($event)
	{
		if (!$this->is_member())
		{
			return;
		}

		$user_id = (int) $event['member']['user_id'];

		$this->template->assign_vars([
			'AW_PROFILE_MEDALS'		=> $this->medals_of($user_id),
			'AW_PROFILE_MEDAL_SUM'	=> $this->medal_sum_of($user_id),
			'AW_PROFILE_RECORDS'	=> $this->records_of($user_id),
			'U_AW_PROFILE_RECORDS'	=> $this->helper->route('arcadewelten_arcade_user', ['user_id' => $user_id]),
		]);
	}

	public function latest_records()
	{
		if (!$this->access->can_use())
		{
			return;
		}

		$this->index_block();

		if (!$this->is_member())
		{
			return;
		}

		foreach ($this->scores->latest_records(5, $this->access->hidden_cats()) as $row)
		{
			$this->template->assign_block_vars('aw_latest_records', [
				'USER'		=> get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'GAME'		=> $row['game_name'],
				'DATE'		=> $this->user->format_date($row['score_time']),
				'U_SCORES'	=> $this->helper->route('arcadewelten_arcade_scores', ['game_id' => (int) $row['game_id']]),
			]);
		}

		$this->template->assign_var('U_AW_ARCADE_HALL', $this->helper->route('arcadewelten_arcade_index'));
	}

	/**
	 * Arcade block on the board index: newest games, categories, running tournament.
	 * Shown to everybody who may use the arcade; hidden, password and
	 * group-only categories stay out, exactly as on the arcade pages.
	 */
	protected function index_block()
	{
		if (empty($this->config['aw_arcade_index_block']))
		{
			return;
		}

		$is_guest = !$this->is_member();

		if ($is_guest)
		{
			$this->games->set_guest_mode(true);
		}

		$hidden = $this->access->hidden_cats();
		$exclude = $hidden;
		$total = 0;

		foreach ($this->games->get_cats() as $c)
		{
			$cid = (int) $c['cat_id'];

			if (in_array($cid, $hidden, true))
			{
				continue;
			}

			$locked = $is_guest ? $this->access->is_protected($c) : !$this->access->has_access($c);

			if ($locked)
			{
				// No games from locked categories; guests do not see them at all.
				$exclude[] = $cid;

				if ($is_guest)
				{
					continue;
				}
			}

			if (!(int) $c['game_count'])
			{
				continue;
			}

			$total += (int) $c['game_count'];

			if (!empty($this->config['aw_arcade_index_cats']))
			{
				$this->template->assign_block_vars('aw_index_cats', [
					'NAME'	=> $c['cat_name'],
					'COUNT'	=> (int) $c['game_count'],
					'U_CAT'	=> $this->helper->route('arcadewelten_arcade_cat', ['cat_id' => $cid]),
				]);
			}
		}

		$limit = max(1, min(12, (int) $this->config['aw_arcade_index_games']));

		foreach ($this->games->list_games(0, 0, $limit, true, '', $exclude, 'new') as $row)
		{
			$image = '';

			if ($row['game_image'] !== '' && $row['game_image'] !== null)
			{
				$image = generate_board_url() . '/' . $this->games->games_path() . rawurlencode($row['game_dir']) . '/' . rawurlencode($row['game_image']);
			}

			$this->template->assign_block_vars('aw_index_games', [
				'NAME'		=> $row['game_name'],
				'IMAGE'		=> $image,
				'S_TOUCH'	=> (bool) $row['game_touch'],
				'U_PLAY'	=> $this->helper->route('arcadewelten_arcade_play', ['game_id' => (int) $row['game_id']]),
			]);
		}

		$tourney_text = '';

		if ($this->tourneys->enabled() && ($running = $this->tourneys->get_running()))
		{
			$tourney_text = $this->language->lang('AW_ARCADE_INDEX_TOURNEY', $running[0]['tourney_name'], $this->user->format_date($running[0]['tourney_end']));
		}

		$this->template->assign_vars([
			'S_AW_INDEX_BLOCK'	=> true,
			'AW_INDEX_TOTAL'	=> $total,
			'AW_INDEX_TOURNEY'	=> $tourney_text,
			'U_AW_TOURNEYS'		=> $this->helper->route('arcadewelten_arcade_tourneys'),
			'U_AW_ARCADE_HALL'	=> $this->helper->route('arcadewelten_arcade_index'),
		]);
	}
}
