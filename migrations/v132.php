<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\migrations;

/**
 * Strict mode for games, off to begin with.
 *
 * It is off because it writes a rule into the game folders and because a
 * game that really needs a file from somewhere else stops working under it.
 * Each board decides that for itself.
 */
class v132 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['aw_arcade_strict']);
	}

	public static function depends_on()
	{
		return ['\arcadewelten\arcade\migrations\v131'];
	}

	public function update_data()
	{
		return [
			['config.add', ['aw_arcade_strict', 0]],
			['config.update', ['aw_arcade_version', '1.3.2']],
		];
	}
}
