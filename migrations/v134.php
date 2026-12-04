<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\migrations;

/**
 * When a game's own files last got their version marker.
 *
 * The marker is written when a game is imported and when it is uploaded as a
 * ZIP, but a game can also arrive by FTP, and then nothing of the arcade runs.
 * With this date beside the game the arcade can see for itself that the files
 * on disk are younger than the marker in them, and write a fresh one before
 * the next player starts the game.
 */
class v134 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'aw_arcade_games', 'game_stamp');
	}

	public static function depends_on()
	{
		return ['\arcadewelten\arcade\migrations\v133'];
	}

	public function update_schema()
	{
		return [
			'add_columns' => [
				$this->table_prefix . 'aw_arcade_games' => [
					'game_stamp' => ['TIMESTAMP', 0],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_columns' => [
				$this->table_prefix . 'aw_arcade_games' => ['game_stamp'],
			],
		];
	}

	public function update_data()
	{
		return [
			['config.update', ['aw_arcade_version', '1.3.4']],
		];
	}
}
