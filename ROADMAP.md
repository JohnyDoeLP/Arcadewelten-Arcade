# Roadmap

Ideas for upcoming versions of Arcadewelten Arcade, roughly in the planned order.
Suggestions are welcome – the list grows with the community. They go in
**Wünsche: Spiele & Funktionen** in the support forum
(<https://arcadewelten.eu/phpBB2/viewforum.php?f=59>), where no account is
needed, or on GitHub as an issue.

## Done

- 0.11 – automatic arcade section in the board's privacy policy
- 0.12 – game ratings (1–5 stars), sortable game list
- 0.13 – cinema mode ("lights off"), mobile/touch games with fullscreen start, "recently played" bar
- 0.14 – permission "Can use the arcade", categories visible only for selected user groups
- 0.15 – duels with phpBB notifications, "NEW" badge, ACP version check
- 0.16 – forum integration (ArcadeBot): game topics as discussion threads, season top 10
- 0.17 – favourites, medals next to posts, bulk editing in the ACP, "report game"
- 0.18 – tournaments with overall ranking, countdown and prizes; importer recognises wrongly filled installation files
- 0.19 – tournament changes as replies in the start topic, optional deletion of game folders
- 0.20 – drop-down menu in the header with “random game”, privacy note on browser storage
- 0.21 – jackpot per game with three-level settings
- 0.22 – outlier detection, external content check with player notice, resets for ratings and play counters, results of 0 leave the highscores
- 0.23 – arcade adapts to light and dark styles
- 0.24 – arcade block on the board index, powered-by line
- 0.25 – sitemap.xml for search engines
- 0.26 – notification when a record is beaten
- 0.27 – categories with a period (Christmas, Easter, Halloween)
- 0.28 – statistics page per member
- 0.29 – import of large game collections, protection for install files
- 0.30 – upload a game as a ZIP in the ACP
- 0.31 – own ACP page for adding games
- 0.32 – games from other arcades: enscore scores, SMF install files
- 0.33 – update a game over the zip upload
- 0.34 – name the missing gamedata file of a v3/v32 game
- 0.35 – certificates for the winners of a season and of a tournament
- 0.36 – HTML5 games packed the way other arcades pack them
- 0.37 – SMF installation files in an uploaded archive
- 0.38 – a game file given with its path (JV arcade)
- 0.39 – hand a game out as a ZIP, and a page on how one is packed
- 0.40 – a help page for the arcade inside phpBB's help, and a count of how often a game was handed out
- 0.40.1 – a score a game sends to the board's index.php is taken wherever it lands, so boards with readable addresses keep their results
- 0.41 – strict mode, so the browser loads a game's files only from the own server, and the running season shown on the arcade page
- 0.42 – the records most recently taken, shown on the arcade page; switching strict mode off no longer takes the protection of the install files with it
- 1.0.0-RC1 – the feature set frozen, and an import that looks harder before it turns a game away: the parts of a score address are looked for separately, the files beside a game are read when the game itself says nothing, and a v32game.txt is no longer overruled by a guess
- 1.0.0-RC2 – the files a game pulls in itself carry a version marker too, so an updated game no longer arrives half new and half out of the browser's own store
- 1.0.0-RC3 – every query over more than one table built by phpBB itself, a won tournament counted in the statistics again, the badge in a post no longer showing the same number twice, and the download count resettable
- 1.0.0 – the end of the beta: the documentation brought up to the state of the arcade, a last round of testing on phpBB 3.3.15 and 3.3.20, and the limits of the uninstall on SQLite written down

## Next

**The beta is over.** The feature set was frozen with 1.0.0-RC1, the tidying up went out in three candidates – the import, the version markers, the queries – and 1.0.0 carries that same code with the documentation set right around it.

Two things follow, in this order and at their own pace. First the arcade runs in the field as a released version for a while, so that whatever only shows up on real boards has room to show up. Then it is submitted to the phpBB extension database, which is its own process with its own review and is in no hurry; anything found in the meantime goes out as 1.0.1 rather than being pushed in mid-review.

New features start again after that, from the list below. Not before: the point of a freeze is that it holds past the release it was made for.

## 1.1 and later

Ideas for after 1.0.0, in no particular order:

- **A tab in the member's profile** leading to the statistics page. The line under the avatar in topics is already there
- **Closing a season by itself**: a cron that closes the running season on the planned end instead of waiting for the button. Off unless switched on, because closing pays out points, writes the certificates, posts the result and clears the highscores – none of which can be taken back. The date is only shown to the players today
- **Game of the week**: a game picked in the ACP that is shown on the arcade start page and in the block on the board index
- **Badges** beyond the medals, for things like 100 rounds played or a record in every game of a category
- **Comments on the game page** instead of only the link to the forum topic (the topic stays, so nothing is lost for the forum)
- **What a game runs on, in the ArcadeBot's post**: the line of facts under the title already carries the size, the measurements, whether the game can be played on a phone and whether it keeps scores. What it does not say is what the game is made of. "HTML5" or "Flash (Ruffle)" belongs there, first in the line and without a label of its own, the way the other entries stand – `Infos: HTML5 · 1.08 MiB · 420 × 460 px`. Both words together on the Flash side, because one alone says the wrong thing: "Flash" on its own reads as dead and gone, and "Ruffle" on its own means nothing to anyone who has not heard of it, while the two together say old but running, with no plugin to install. The arcade knows which it is already – it is the game's type, sitting in the same row the post is built from, so this is one more entry in that line and a word in each language, and unlike the description, which has one field for every language at once, it reaches each reader in theirs. It is worth more than it looks: a missing phone line only means nobody marked the game as one, while "Flash (Ruffle)" says outright what to expect, keyboard and all, and it tells another board owner picking games which of them will need the emulator. Whether an HTML5 game is a remake of an old Flash one is a different matter – nothing in the arcade knows that, and it would take a mark of its own per game, so a column and a migration, to say "HTML5 port" rather than "HTML5". The description field says it today for free
- **Games for two players** at the same game, which would need games that can do it – a big piece of work, listed here as a wish rather than a plan
- **A download that cannot be counted from elsewhere** (found while going over the extension for security): every other action that writes carries a form key, the download does not. Another site could set the call off in a member's browser and the game's download count would rise by one. The game itself goes nowhere – the answer lands in that member's browser – so the whole of it is a number that can be nudged. The obvious fix, a form key on the route, would change the address, and any address copied out of the arcade into a post or a bookmark would stop working. Not worth it for a counter. So guard the counting rather than the route: without a valid key the address still hands out the game, exactly as today, but does not raise the count. Nothing that exists breaks, and the number stops being something a stranger can move
- **What a certificate may show** (same round): certificates are public awards and are fetched without a check, which is how they are meant to work. But a season won in a game from a password-protected category names that game to anyone who has the address. Three ways out, and the choice is the work: leave it, leave the game's name off such a certificate, or do not serve it at all. Nothing in the database changes either way, so this can be decided whenever
- **`.tar` archives in the ZIP upload** (asked for in the forum): other arcades hand a game out as `name.tar`, which the upload turns away today, so the game has to be repacked as a ZIP or carried over by FTP first. The case that prompted it was the IPB arcade, whose games use the IBPro interfaces the importer already reads – so this is about the wrapper, not about a format the arcade would have to learn. PHP reads tar and tar.gz by itself through `PharData`, with no library to add, so the work is in the unpacker, which takes a `ZipArchive` directly in three places and would need a thin layer offering both formats the same two things: list the entries, read an entry. The checks on file types, paths, counts and sizes stay as they are and apply to tar unchanged – which matters, because a tar can carry absolute paths and symlinks. Some hosts switch `phar` off, so the check for what a server can unpack has to answer per format

What the arcade will not get: a page in front of the game, of the kind other arcades use to show their own advertising.

## phpBB 4

phpBB 4.0 changes a lot under the hood (no ACP/MCP/UCP modules any more, Doctrine instead of the phpBB DBAL, services only by dependency injection, Symfony 7). The arcade will get its own branch for phpBB 4 once phpBB 4 reaches beta / release candidate and its interfaces are stable. Both versions are then offered side by side – the phpBB 3.3 version keeps getting fixes (and new features where possible) as long as phpBB 3.3 itself is supported.

## Later / optional

- **Looked at and left alone: the file endings of the big game engines.** The upload takes what a game is made of and turns the rest away, and measured against real build output that list turns Unity, Godot and anything drawing in three dimensions away with it – Unity packs every asset it has into `game.data`, Godot into `game.pck`, and neither ending is on the list, so the archive is not refused, the game installs, and then shows a blank page. Adding the endings would cost nothing and break nothing. It was still left out, because no game built that way has turned up in a phpBB arcade: the stock of this world is old Flash and the lighter HTML5 engines, which go through untouched, and a list that grows for cases nobody has met is a list nobody can defend. `tests/extcheck.php` measures it on every run and prints what falls out, under a heading saying it is not a fault – so the day such a game does turn up, the answer is a line in a list rather than an afternoon of looking
- To think about: a way to the download that does not go through the game page – a filter "to download" in the arcade list, or a small symbol on the game tile. Left out on purpose for now, because going by way of the game page shows the visitor the highscores, the rating and the duel offer as well; worth having if a board ever hands out a collection of its own games, and needed if such a game costs points to play, because the payment form then stands in front of the download
- To think about: jackpot top-up by the admin – a field "top up the jackpot by …" when editing a game (one-off, e.g. for a weekend event)
- To think about: jackpot base amount – after a win the pot starts at a fixed amount instead of 0 (global, per category, per game like the other points settings); note that these points are created by the board, not paid by players
- To think about: own placement on every game card for members ("You: place 4 of 9", "not played yet")
- To think about: one line "Last record: <member> in <game>" on the category tiles, hidden on small screens so the tiles do not get crowded
- Notification for administrators when a game is reported (phpBB bell, e-mail optional in the UCP) – switchable, so nobody gets more notifications than wanted
- Points interface: other points systems can be connected (detected automatically when installed, or attached by other extensions through a phpBB event). The existing Ultimate Points support stays exactly as it is – nothing changes in Ultimate Points itself or in how the arcade uses it.
- Shoutbox support: new records and duel results in mChat or AJAX Chat, only offered in the ACP when one of them is installed – built once somebody actually uses it
- Group duels (group against group, average of the members) – only once the normal duels are well used; fairness with very different group sizes needs a good answer first
- Game downloads, switchable by the board admin
- Discord webhook for new records – optional and off by default, because it sends data to an external service
- Own HTML5 games and a free starter pack (separate repository)

## Decided against

- Own backup/export of the arcade: everything lives in the board's database and the `arcade/` folder, so a normal phpBB backup already contains games, highscores and trophies, and a board move takes the arcade along.
- Embedding external games via iframe (e.g. itch.io): this would load third-party content and cookies and break the "no external connections" promise. Instead, games whose licence allows it are hosted on the board itself.
