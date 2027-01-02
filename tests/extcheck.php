<?php
/**
 * Asks the upload filter what it makes of the file names that real game
 * packages carry - and of the ones an attacker would like it to take.
 *
 * Needs no board: it loads core/unpacker.php and calls the filter directly.
 *
 * Usage: php tests/extcheck.php
 */

require __DIR__ . '/../core/unpacker.php';

$r = new ReflectionClass('arcadewelten\arcade\core\unpacker');
$u = $r->newInstanceWithoutConstructor();
$m = $r->getMethod('allowed');
$m->setAccessible(true);

$pass = 0;
$fail = 0;

/**
 * @param string $group  what these names have in common
 * @param bool   $want   true if every name must be kept, false if every one must go
 * @param array  $names  the file names, as they stand in the archive
 */
function check($group, $want, array $names)
{
	global $m, $u, $pass, $fail;

	$wrong = [];

	foreach ($names as $name)
	{
		if ($m->invoke($u, $name, 'install.php') !== $want)
		{
			$wrong[] = $name;
		}
	}

	if ($wrong)
	{
		$fail++;
		printf("FEHLER  %-42s %s: %s\n", $group, $want ? 'verworfen' : 'durchgelassen', implode(', ', $wrong));
	}
	else
	{
		$pass++;
		printf("ok      %-42s %s\n", $group, $want ? 'alles kommt an' : 'alles bleibt draussen');
	}
}

echo "--- was ankommen muss -------------------------------------------------\n";

check('Phaser, Cocos, PixiJS', true, [
	'index.html', 'game.js', 'assets/atlas.json', 'assets/sheet.png', 'assets/font.fnt', 'assets/level.tmx', 'audio/shot.mp3',
]);
check('Construct 2 und 3', true, [
	'c2runtime.js', 'data.xml', 'workermain.js', 'media/music.m4a', 'images/spritesheet0.png',
]);
check('Flash', true, [
	'game.swf', 'index.html', 'preload.jpg',
]);
check('Lizenz und Begleitpapiere', true, [
	'LICENSE', 'LICENSE.txt', 'LICENSE.md', 'COPYING', 'NOTICE', 'AUTHORS', 'README', 'README.md', 'readme.txt', 'CREDITS.txt', 'credits.md', 'CHANGELOG',
]);

echo "\n--- was draussen bleiben muss ----------------------------------------\n";

check('Ausfuehrbares', false, [
	'evil.php', 'evil.php5', 'evil.pht', 'evil.phtm', 'evil.phtml', 'evil.phar', 'evil.shtml', 'evil.cgi', 'evil.pl', 'evil.py', 'evil.sh', 'evil.asp', 'evil.aspx', 'evil.jsp',
]);
check('Doppelendungen', false, [
	'picture.php.jpg', 'sheet.phtml.png', 'sound.php.mp3', 'notes.php.md', 'terms.phtml.md',
]);
check('Serverkonfiguration', false, [
	'.htaccess', '.htpasswd', '.user.ini', 'web.config', 'php.ini', 'sub/.htaccess',
]);
check('Pfade, die ausbrechen', false, [
	'../evil.js', 'a/../../evil.js', '/etc/passwd', 'C:/windows/evil.js',
]);
check('Unbekanntes und Muell', false, [
	'game.exe', 'game.dll', 'setup.msi', 'script.bat', 'game.yy', '.DS_Store', 'Thumbs.db', 'notes.doc',
]);
check('Namen, die nur fast ein Readme sind', false, [
	'readme.php', 'license.phtml', 'copying.sh',
]);

printf("\n%d Gruppen in Ordnung, %d fehlerhaft\n", $pass, $fail);

/**
 * Below is not a test and nothing here fails.
 *
 * These engines build games the arcade would turn away, and that is a known
 * and deliberate gap, written down in ROADMAP.md: no game built this way has
 * turned up in a phpBB arcade, and the list is not grown for a case nobody
 * has met. It is measured here rather than argued about, so that the day one
 * does turn up the answer takes a minute instead of an afternoon.
 */
echo "\n--- bekannte Luecke, bewusst offen (kein Fehler) ----------------------\n";

$gaps = [
	'Unity WebGL'        => ['Build/game.data', 'Build/game.data.br', 'Build/game.data.unityweb', 'Build/game.asm.memory.mem'],
	'Godot 4'            => ['game.pck'],
	'3D-Modelle, Texturen' => ['model.glb', 'scene.gltf', 'tex.ktx2', 'tex.basis', 'sky.hdr', 'mesh.drc', 'model.obj', 'model.mtl', 'model.fbx'],
];

foreach ($gaps as $engine => $names)
{
	$out = [];

	foreach ($names as $name)
	{
		if (!$m->invoke($u, $name, 'install.php'))
		{
			$out[] = basename($name);
		}
	}

	printf("        %-42s %s\n", $engine, $out ? 'draussen: ' . implode(', ', $out) : 'kommt inzwischen an');
}

exit($fail ? 1 : 0);
