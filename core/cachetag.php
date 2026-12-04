<?php
/**
 * Arcadewelten Arcade
 *
 * @copyright (c) 2026 Patrick Overmann, arcadewelten.eu
 * @license GNU General Public License, version 2 (GPL-2.0-only)
 */

namespace arcadewelten\arcade\core;

/**
 * A version marker for the files a game pulls in by itself.
 *
 * The address of a game's main file already carries one, so a browser fetches
 * that file again after an update. What the file then pulls in - scripts,
 * stylesheets, pictures - keeps the address it had before, and a browser that
 * still holds the old copy has no reason to ask for it again. The player ends
 * up with the new main file and the old rest, which looks like a broken game
 * and is only cured by emptying the browser's store by hand.
 *
 * So after a game is written to disk its own pages and stylesheets are read
 * once and every address inside them that points at a file of the game gets a
 * marker: style.css becomes style.css?awv=1770000000. The file itself is not
 * renamed and nothing is moved, only the address changes, and with it the
 * browser's reason to ask again. The marker carries its own name (awv), so a
 * parameter a game uses itself is never mistaken for ours.
 *
 * Out of reach are the addresses a game puts together while it runs - in a
 * script, or inside a SWF. Those are not written down anywhere we could read.
 */
class cachetag
{
	/** The name of our marker. Nothing else is touched, and nothing else touches it. */
	const PARAM = 'awv';

	/** Files read per folder, and the size of one, beyond which a file is left alone. */
	const MAX_FILES = 200;
	const MAX_BYTES = 2097152;

	/** Which files are read. A game's pages and stylesheets write their addresses down; a script does not. */
	const EXTENSIONS = ['html', 'htm', 'css'];

	/** The tags whose addresses point at a file the browser loads, rather than at a page to go to. */
	const TAGS = 'script|link|img|source|audio|video|embed|iframe|track|object';

	/** @var games */
	protected $games;

	/** @var string */
	protected $root_path;

	public function __construct(games $games, $root_path)
	{
		$this->games = $games;
		$this->root_path = $root_path;
	}

	/**
	 * Whether a game's files are younger than the marker in them.
	 *
	 * A game can also arrive by FTP, and then nothing of the arcade runs: no
	 * marker is written, and the one standing in the pages is the old one. The
	 * date of the game's main file gives it away, and that date is read anyway
	 * to build the address of that file, so this costs nothing extra.
	 *
	 * Only the main file is looked at. Whoever swaps a single file below the
	 * game by hand, leaving the main file alone, leaves nothing to go by - for
	 * that there is the button in the ACP.
	 *
	 * @param array $game the game
	 * @return bool
	 */
	public function stale(array $game)
	{
		$file = $this->games->game_fs_base($game) . $game['game_file'];

		return (int) @filemtime($file) > (int) ($game['game_stamp'] ?? 0);
	}

	/**
	 * Writes a fresh marker into a game's files and notes when that was.
	 *
	 * The note is made first. Two players starting the same game in the same
	 * moment would otherwise both set about writing the files; this way the
	 * second one sees the work as done and goes straight into the game.
	 *
	 * @param array $game the game
	 * @return int how many files were written
	 */
	public function refresh(array $game)
	{
		$file = $this->games->game_fs_base($game) . $game['game_file'];

		// Never behind the files themselves: a clock running after the file
		// dates would leave the game looking out of date for ever.
		$rev = max(time(), (int) @filemtime($file));

		$this->games->set_stamp((int) $game['game_id'], $rev);

		$count = $this->stamp_game($game['game_dir'], $game['game_scorevar'], $rev);

		// Writing the files puts the moment of writing on them, and with many
		// files that moment can fall a second or more after the marker was
		// chosen. Were it left at that, the main file would be younger than
		// the marker beside the game, the game would look as if it had just
		// arrived by FTP, and it would be written anew at every single start -
		// handing every player the whole game again. So the later of the two
		// is what gets noted.
		clearstatcache(true, $file);
		$after = (int) @filemtime($file);

		if ($after > $rev)
		{
			$this->games->set_stamp((int) $game['game_id'], $after);
		}

		return $count;
	}

	/**
	 * Marks the files of one game, in its own folder and in a gamedata folder of its own.
	 *
	 * @param string $dir      the game's folder below the games path
	 * @param string $scorevar the game's score variable, which names its gamedata folder
	 * @param int    $rev      the marker, by default the current time
	 * @return int how many files were written
	 */
	public function stamp_game($dir, $scorevar = '', $rev = 0)
	{
		$rev = $rev ?: time();
		$dir = basename((string) $dir);
		$count = 0;

		if ($dir !== '' && $dir !== '.' && $dir !== '..')
		{
			$count += $this->stamp_dir($this->games->games_fs_path() . $dir, $rev);
		}

		$data = $scorevar !== '' ? $this->games->gamedata_fs_path($scorevar) : '';

		if ($data !== '')
		{
			$count += $this->stamp_dir($data, $rev);
		}

		return $count;
	}

	/**
	 * Marks every page and stylesheet below one folder.
	 *
	 * @param string $path a folder on disk
	 * @param int    $rev  the marker
	 * @return int how many files were written
	 */
	public function stamp_dir($path, $rev)
	{
		$count = 0;

		foreach ($this->files($path) as $file)
		{
			$content = @file_get_contents($file);

			if ($content === false || $content === '')
			{
				continue;
			}

			$ext = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));
			$marked = ($ext === 'css') ? $this->mark_css($content, $rev) : $this->mark_html($content, $rev);

			if ($marked !== $content && @file_put_contents($file, $marked) !== false)
			{
				$count++;
			}
		}

		return $count;
	}

	/**
	 * The same files with every marker of ours taken out again.
	 *
	 * Used when a game is handed out as a ZIP: what leaves the arcade is the
	 * game as it came, not the game with our bookkeeping in it.
	 *
	 * @param string $content the file
	 * @param string $ext     its extension
	 * @return string
	 */
	public function strip($content, $ext)
	{
		$ext = strtolower((string) $ext);

		if (!in_array($ext, self::EXTENSIONS, true) || strpos($content, self::PARAM . '=') === false)
		{
			return $content;
		}

		$rev = 0;

		return ($ext === 'css') ? $this->mark_css($content, $rev) : $this->mark_html($content, $rev);
	}

	/**
	 * Marks the addresses in a page.
	 *
	 * Only the tags that make the browser load a file are looked at, and in
	 * them only src and href. A link to another page is left alone: it is the
	 * player who follows it, and a marker there would only show up in the
	 * address bar.
	 */
	protected function mark_html($content, $rev)
	{
		$out = preg_replace_callback(
			'#<!--.*?-->'
				. '|<script\b[^>]*>.*?</script\s*>'
				. '|<style\b[^>]*>.*?</style\s*>'
				. '|<(?:' . self::TAGS . ')\b[^>]*>#is',
			function ($m) use ($rev)
			{
				$piece = $m[0];

				// A remark says nothing to the browser and is left as it is.
				if (strncmp($piece, '<!--', 4) === 0)
				{
					return $piece;
				}

				// Inside a script only the opening tag is ours. What the script
				// itself says is none of our business, even where it looks like
				// a tag: a script that compares its own text would trip over it.
				if (preg_match('#^(<script\b[^>]*>)(.*)$#is', $piece, $parts))
				{
					return $this->mark_tag($parts[1], $rev) . $parts[2];
				}

				// A stylesheet written into the page carries its addresses the
				// way a stylesheet does.
				if (preg_match('#^(<style\b[^>]*>)(.*?)(</style\s*>)$#is', $piece, $parts))
				{
					return $parts[1] . $this->mark_css($parts[2], $rev) . $parts[3];
				}

				return $this->mark_tag($piece, $rev);
			},
			$content
		);

		// A pattern that runs out of backtracking room returns null; then the file stays as it is.
		return ($out === null) ? $content : $out;
	}

	/**
	 * Marks src, href and data of one tag.
	 */
	protected function mark_tag($tag, $rev)
	{
		$out = preg_replace_callback(
			'#\b(src|href|data)\s*=\s*(["\'])([^"\']*)\2#i',
			function ($attr) use ($rev)
			{
				$url = $this->mark_url($attr[3], $rev);

				return ($url === null) ? $attr[0] : $attr[1] . '=' . $attr[2] . $url . $attr[2];
			},
			$tag
		);

		return ($out === null) ? $tag : $out;
	}

	/**
	 * Marks the addresses in a stylesheet, which are all of the form url(...).
	 */
	protected function mark_css($content, $rev)
	{
		$out = preg_replace_callback(
			'#\burl\(\s*(["\']?)([^"\')]*)\1\s*\)#i',
			function ($m) use ($rev)
			{
				$url = $this->mark_url($m[2], $rev);

				return ($url === null) ? $m[0] : 'url(' . $m[1] . $url . $m[1] . ')';
			},
			$content
		);

		return ($out === null) ? $content : $out;
	}

	/**
	 * One address with our marker put on, or null when it is none of our business.
	 *
	 * Left alone: an empty address, one that only points inside the page, one
	 * that names a server or a scheme of its own, and one that carries its data
	 * with it. What stays is an address pointing at a file of the game.
	 *
	 * A marker of ours that is already there comes off first, so a game that is
	 * updated again does not collect one marker after another.
	 *
	 * @param string $url the address as it stands in the file
	 * @param int    $rev the marker, or 0 to only take an old one off
	 * @return string|null
	 */
	protected function mark_url($url, $rev)
	{
		$url = trim($url);

		if ($url === '' || $url[0] === '#' || preg_match('#^(?:[a-z][a-z0-9+.\-]*:|//)#i', $url))
		{
			return null;
		}

		$fragment = '';
		$hash = strpos($url, '#');

		if ($hash !== false)
		{
			$fragment = substr($url, $hash);
			$url = substr($url, 0, $hash);
		}

		if ($url === '')
		{
			return null;
		}

		$clean = $this->unmark($url);

		if (!$rev)
		{
			return ($clean === $url) ? null : $clean . $fragment;
		}

		return $clean . (strpos($clean, '?') === false ? '?' : '&') . self::PARAM . '=' . (int) $rev . $fragment;
	}

	/**
	 * One address with a marker of ours taken out of it.
	 */
	protected function unmark($url)
	{
		$url = preg_replace('#([?&])' . self::PARAM . '=\d*(&|$)#', '$1', $url);

		// A question mark or an ampersand left over from a list that held only our marker.
		return (string) preg_replace('#[?&]$#', '', $url);
	}

	/**
	 * The pages and stylesheets below a folder, as paths on disk.
	 *
	 * Links are stepped over, and nothing outside the folder is returned, so a
	 * link pointing somewhere else on the server cannot drag a strange file in.
	 */
	protected function files($path)
	{
		$real = realpath($path);
		$found = [];

		if ($real === false || !is_dir($real) || is_link($path))
		{
			return $found;
		}

		$root = rtrim(str_replace('\\', '/', $real), '/');

		try
		{
			$walk = new \RecursiveIteratorIterator(
				new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
				\RecursiveIteratorIterator::LEAVES_ONLY
			);
		}
		catch (\Exception $e)
		{
			return $found;
		}

		foreach ($walk as $item)
		{
			if (count($found) >= self::MAX_FILES)
			{
				break;
			}

			if (!$item->isFile() || $item->isLink() || $item->getSize() > self::MAX_BYTES
				|| !in_array(strtolower((string) $item->getExtension()), self::EXTENSIONS, true))
			{
				continue;
			}

			$full = realpath($item->getPathname());

			if ($full === false || strpos(str_replace('\\', '/', $full), $root . '/') !== 0 || !is_writable($full))
			{
				continue;
			}

			$found[] = $full;
		}

		return $found;
	}
}
