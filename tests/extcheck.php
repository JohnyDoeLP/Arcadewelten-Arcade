<?php
require __DIR__ . '/../core/unpacker.php';
$r = new ReflectionClass('arcadewelten\arcade\core\unpacker');
$u = $r->newInstanceWithoutConstructor();
$m = $r->getMethod('allowed'); $m->setAccessible(true);

$sets = [
 'Unity WebGL (unkomprimiert)' => ['index.html','Build/game.loader.js','Build/game.framework.js','Build/game.wasm','Build/game.data','TemplateData/style.css'],
 'Unity WebGL (Brotli)'        => ['index.html','Build/game.loader.js','Build/game.framework.js.br','Build/game.wasm.br','Build/game.data.br'],
 'Unity WebGL (gzip)'          => ['Build/game.framework.js.gz','Build/game.wasm.gz','Build/game.data.gz'],
 'Unity (alt, asm.js)'         => ['Build/game.asm.memory.mem','Build/game.data.unityweb','Build/game.asm.code.unityweb'],
 'Godot 4 HTML5'               => ['index.html','game.js','game.wasm','game.pck','game.audio.worklet.js'],
 'Phaser / Cocos / PixiJS'     => ['index.html','game.js','assets/atlas.json','assets/sheet.png','assets/font.fnt','assets/level.tmx','audio/shot.mp3'],
 'GameMaker HTML5'             => ['index.html','html5game/game.js','html5game/game.yy','sound/music.ogg'],
 'Flash (klassisch)'           => ['game.swf','index.html','preload.jpg'],
];
foreach ($sets as $name => $files) {
    $bad = [];
    foreach ($files as $f) { if (!$m->invoke($u, $f, 'install.php')) { $bad[] = $f; } }
    printf("%-28s %s\n", $name, $bad ? 'ABGEWIESEN: ' . implode(', ', $bad) : 'alles durch');
}
