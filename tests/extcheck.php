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

check('Unity WebGL, unkomprimiert', true, [
	'index.html', 'Build/game.loader.js', 'Build/game.framework.js', 'Build/game.wasm', 'Build/game.data', 'TemplateData/style.css',
]);
check('Unity WebGL, Brotli und gzip', true, [
	'Build/game.framework.js.br', 'Build/game.wasm.br', 'Build/game.data.br', 'Build/game.data.gz',
]);
check('Unity, aeltere asm.js-Builds', true, [
	'Build/game.asm.memory.mem', 'Build/game.data.unityweb',
]);
check('Godot 4', true, [
	'index.html', 'game.js', 'game.wasm', 'game.pck', 'game.audio.worklet.js',
]);
check('3D: Modelle und Texturen', true, [
	'model.glb', 'scene.gltf', 'geometry.bin', 'tex.ktx2', 'tex.basis', 'sky.hdr', 'mesh.drc', 'model.obj', 'model.mtl', 'model.fbx',
]);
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
	'picture.php.jpg', 'sheet.phtml.png', 'sound.php.mp3', 'archive.php.gz', 'build.php.br', 'notes.php.md',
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

exit($fail ? 1 : 0);
