<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\migrations;

/**
 * When the running season is meant to end.
 *
 * A season has only ever had a start; the administrator closes it by hand.
 * That stays so - nothing here closes anything. The end is a date to show
 * the players, so they can see the clock before the last day has passed.
 *
 * mode 0: no end, 1: the last day of the month, 2: the date in aw_arcade_season_end
 */
class v131 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['aw_arcade_season_end_mode']);
	}

	public static function depends_on()
	{
		return ['\arcadewelten\arcade\migrations\v130'];
	}

	public function update_data()
	{
		return [
			['config.add', ['aw_arcade_season_end_mode', 0]],
			['config.add', ['aw_arcade_season_end', 0]],
			['config.update', ['aw_arcade_version', '1.3.1']],
		];
	}
}
