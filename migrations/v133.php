<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\migrations;

/**
 * A number that changes whenever the kept certificate images are thrown away.
 *
 * It rides along in the address of the picture. Without it the address stays
 * the same after a repair, so a browser that was handed an empty sheet keeps
 * showing that sheet for as long as it holds on to it - and the arcade looks
 * broken although it has long since been put right.
 */
class v133 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['aw_arcade_certs_rev']);
	}

	public static function depends_on()
	{
		return ['\arcadewelten\arcade\migrations\v132'];
	}

	public function update_data()
	{
		return [
			['config.add', ['aw_arcade_certs_rev', 1]],
			['config.update', ['aw_arcade_version', '1.3.3']],
		];
	}
}
