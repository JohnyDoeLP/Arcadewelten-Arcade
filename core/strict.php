<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\core;

/**
 * Strict mode: the browser may load a game's files only from this server.
 *
 * The arcade already looks through a game before it is installed and says
 * which outside addresses it names. That check reads files; it cannot know
 * what a game asks for once it is running. This closes that gap from the
 * other side: a rule for the folders the games live in, so the browser
 * itself refuses anything that does not come from this board.
 *
 * It is written as an .htaccess file, which means Apache with mod_headers.
 * On nginx the same line has to go into the server configuration by hand -
 * the ACP shows it. Without mod_headers the file does nothing at all, which
 * is why every directive sits inside an IfModule: a board that lacks the
 * module keeps working instead of answering every game file with an error.
 *
 * Inline code stays allowed. Games are built as one bundle with their script
 * written into the page, and a policy without it would turn nearly every
 * game off rather than make it safer. What this stops is the part that
 * matters: a request leaving the board to some other host.
 */
class strict
{
	/** Marks our own file, so one written by the administrator is left alone */
	const MARKER = '# Arcadewelten Arcade';

	const FILE = '.htaccess';

	protected $config;
	protected $games;
	protected $request;
	protected $root_path;

	public function __construct(\phpbb\config\config $config, games $games, \phpbb\request\request_interface $request, $root_path)
	{
		$this->config = $config;
		$this->games = $games;
		$this->request = $request;
		$this->root_path = $root_path;
	}

	public function enabled()
	{
		return !empty($this->config['aw_arcade_strict']);
	}

	/**
	 * The folders a game's files are served from.
	 *
	 * @return string[]
	 */
	public function folders()
	{
		return [
			$this->games->games_fs_path(),
			$this->root_path . importer::GAMEDATA_PATH,
		];
	}

	/**
	 * The policy itself, also shown in the ACP for nginx.
	 */
	public function policy()
	{
		return "default-src 'self'; "
			. "script-src 'self' 'unsafe-inline' 'unsafe-eval'; "
			. "style-src 'self' 'unsafe-inline'; "
			. "img-src 'self' data: blob:; "
			. "media-src 'self' data: blob:; "
			. "font-src 'self' data:; "
			. "connect-src 'self'; "
			. "frame-src 'self'; "
			. "object-src 'self'; "
			. "base-uri 'self'; "
			. "form-action 'self'";
	}

	/**
	 * What goes into the file.
	 */
	public function body()
	{
		return self::MARKER . " - strict mode\n"
			. "# Written by the arcade. Turn strict mode off in the arcade's\n"
			. "# settings and this file is removed again.\n"
			. "<IfModule mod_headers.c>\n"
			. "\tHeader set Content-Security-Policy \"" . $this->policy() . "\"\n"
			. "</IfModule>\n";
	}

	/**
	 * Write the rule into the game folders, or take it out again.
	 *
	 * A file that is not ours is never touched or overwritten: a board may
	 * have its own rules in there.
	 *
	 * @param bool|null $on Null follows the setting
	 * @return array ['written' => [...], 'removed' => [...], 'skipped' => [...], 'failed' => [...]]
	 */
	public function apply($on = null)
	{
		$on = $on === null ? $this->enabled() : (bool) $on;
		$result = ['written' => [], 'removed' => [], 'skipped' => [], 'failed' => []];

		foreach ($this->folders() as $folder)
		{
			if (!is_dir($folder))
			{
				continue;
			}

			$file = rtrim($folder, '/') . '/' . self::FILE;
			$exists = is_file($file);
			$ours = $exists && strpos((string) file_get_contents($file), self::MARKER) === 0;

			if ($exists && !$ours)
			{
				$result['skipped'][] = $file;
				continue;
			}

			if ($on)
			{
				if (@file_put_contents($file, $this->body()) === false)
				{
					$result['failed'][] = $file;
				}
				else
				{
					$result['written'][] = $file;
				}
			}
			else if ($ours)
			{
				if (@unlink($file))
				{
					$result['removed'][] = $file;
				}
				else
				{
					$result['failed'][] = $file;
				}
			}
		}

		return $result;
	}

	/**
	 * Whether the server is one the .htaccess reaches.
	 *
	 * @return string 'apache', 'nginx' or '' when it cannot be told
	 */
	public function server()
	{
		// Through the request class: phpBB switches the superglobals off.
		$software = strtolower($this->request->server('SERVER_SOFTWARE', ''));

		if (strpos($software, 'apache') !== false)
		{
			return 'apache';
		}

		if (strpos($software, 'nginx') !== false)
		{
			return 'nginx';
		}

		return '';
	}
}
