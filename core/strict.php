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
		return "# Written by the arcade: strict mode. Turn the mode off in the\n"
			. "# arcade's settings and these lines go away again.\n"
			. "<IfModule mod_headers.c>\n"
			. "\tHeader set Content-Security-Policy \"" . $this->policy() . "\"\n"
			. "</IfModule>\n";
	}

	/**
	 * One .htaccess, several owners.
	 *
	 * The arcade writes two different things into the games folder: this
	 * mode, and the rule that keeps a game's install file from being run as
	 * a page. Each gets its own marked section, so switching one off never
	 * takes the other with it - which is exactly what happened while both
	 * simply wrote the whole file.
	 *
	 * Lines that belong to neither are somebody else's and stay untouched.
	 *
	 * @param string      $folder Folder the file lives in
	 * @param string      $name   Section name, e.g. strict or protect
	 * @param string|null $body   What goes in it, null removes the section
	 * @return bool
	 */
	public function section($folder, $name, $body = null)
	{
		$file = rtrim($folder, '/') . '/' . self::FILE;
		$content = is_file($file) ? (string) file_get_contents($file) : '';
		$content = $this->adopt_legacy($content);

		$open = '# >>> aw:' . $name;
		$close = '# <<< aw:' . $name;

		// Take the old section out, wherever it sits
		$pattern = '/\n*' . preg_quote($open, '/') . '.*?' . preg_quote($close, '/') . '\n*/s';
		$content = (string) preg_replace($pattern, "\n", $content);

		if ($body !== null)
		{
			$content = rtrim($content) . "\n\n" . $open . "\n" . $body . "\n" . $close . "\n";
		}

		$content = ltrim($content, "\n");

		// Nothing of ours and nothing of anybody else's: then no file either
		if (trim($content) === '')
		{
			return !is_file($file) || @unlink($file);
		}

		return @file_put_contents($file, $content) !== false;
	}

	/**
	 * Whether a section is in the file.
	 */
	public function has_section($folder, $name)
	{
		$file = rtrim($folder, '/') . '/' . self::FILE;

		if (!is_file($file))
		{
			return false;
		}

		return strpos($this->adopt_legacy((string) file_get_contents($file)), '# >>> aw:' . $name) !== false;
	}

	/**
	 * A file written before the sections existed keeps what it says.
	 *
	 * Boards that already protect their install files, or that had strict
	 * mode on, would otherwise lose that the first time the other one is
	 * touched. The content is recognised and wrapped, not rewritten.
	 */
	protected function adopt_legacy($content)
	{
		if ($content === '' || strpos($content, '# >>> aw:') !== false || strpos($content, self::MARKER) !== 0)
		{
			return $content;
		}

		$name = strpos($content, 'Content-Security-Policy') !== false ? 'strict' : (strpos($content, 'FilesMatch') !== false ? 'protect' : '');

		if ($name === '')
		{
			return $content;
		}

		return '# >>> aw:' . $name . "\n" . rtrim($content) . "\n" . '# <<< aw:' . $name . "\n";
	}

	/**
	 * Put the rule into the game folders, or take it out again.
	 *
	 * @param bool|null $on Null follows the setting
	 * @return array ['written' => [...], 'removed' => [...], 'failed' => [...]]
	 */
	public function apply($on = null)
	{
		$on = $on === null ? $this->enabled() : (bool) $on;
		$result = ['written' => [], 'removed' => [], 'failed' => []];

		foreach ($this->folders() as $folder)
		{
			if (!is_dir($folder))
			{
				continue;
			}

			$ok = $this->section($folder, 'strict', $on ? $this->body() : null);
			$file = rtrim($folder, '/') . '/' . self::FILE;

			if (!$ok)
			{
				$result['failed'][] = $file;
			}
			else
			{
				$result[$on ? 'written' : 'removed'][] = $file;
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
