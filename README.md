# Arcadewelten Arcade for phpBB 3.3

**Release candidate – the feature set is settled and the tidying up is done; what is left before 1.0.0 is a last round of testing. Please test on a copy of your board first. Current version: see the [latest release](https://github.com/JohnyDoeLP/Arcadewelten-Arcade/releases/latest).**

A self-hosted arcade for phpBB 3.3: game list with categories, highscores, tournaments, duels and a hall of fame.
No external connections, no ads, no licence server, no play limits. Open source under the GPL-2.0.

Step-by-step installation: see `INSTALL.en.md`. Deutsche Anleitung: `README.de.md` und `INSTALL.de.md`.

## Independent and privacy-friendly

- **Everything on your server:** the arcade, the games and the Flash emulator Ruffle are loaded from your own server only. There is no licence server and no connection to any service of the maker.
- Optional arcade block on the board index: new games, categories and a tournament line
- Own `sitemap.xml` for search engines: start page, categories and guest games
- Notification when somebody beats your record (can be switched off)
- Categories with a period: visible only at Christmas, Easter or Halloween
- Statistics page per member: rounds, medals, best places, duels and tournaments
- **Works with ad blockers and DNS filters** (e.g. Pi-hole or a router blocklist), because there is nothing to block. Even on a network without access to external servers everything works.
- **No ads, no tracking:** the extension itself includes none of this, and no data goes to third parties while playing. Whether you show ads on your board stays your decision. The matching section for the privacy policy is generated automatically.
- **No subscription, no limits, open source:** the arcade belongs to you. Even if the project were discontinued one day, it keeps running.

## Features

- phpBB permissions: user permission “Can use the arcade”, categories visible only for selected user groups (e.g. 18+)
- Game list with category tiles (image, number of games, category champion), search and pagination; optional password per category; 22 bundled category images (including Easter and Christmas), own images can simply be put into `images/arcade/cats/`
- “Who is online” shows who is in the arcade and what is being played – without game names from password-protected categories, from group-limited categories (for everybody without access) and from categories where you switch it off
- Cinema mode (“lights off”), mobile/touch games with fullscreen start (iPhone included), “recently played” bar
- Favourites (heart), medals 🥇🥈🥉 next to posts, “report game” with a list in the ACP, bulk editing of minimum time, maximum score and points
- Forum integration (ArcadeBot): new games and the season top 10 posted automatically, game topic as discussion thread, own news forum per category
- “Arcade” drop-down menu in the header with tournaments, duels and “random game” (switchable)
- Jackpot (with Ultimate Points, switchable): part of the play costs goes into a pot per game; whoever beats the all-time record wins it – adjustable globally, per category and per game
- Cheat protection: minimum play time, maximum score and outlier detection with a review list in the ACP
- Warning for games that load content from other servers (local check), with an optional note to players before they start
- Strict mode (off by default): the browser may load a game's files only from the own server, so what a game tries to pull in while it runs stays out too
- Tournaments: several games over a period, overall ranking by tournament points, countdown, optional prizes (Ultimate Points) and ArcadeBot topics at start and end
- Certificates for the first three places at the end of a season and of a tournament: as an image under the result in the forum and on the statistics page to download, in three looks to choose from
- Duels: members challenge each other with their record, with phpBB notifications; “New” badge for recently installed games
- Game ratings: 1–5 stars per member and game (only after playing, changeable), average shown in the game list; game list sortable by name, rating, popularity and newest
- Highscores per game with trophies for places 1–3, hall of fame (podium with avatars)
- Records in the forum: next to posts, in profiles, latest records on the board index and on the arcade page
- The running season on the arcade page: since when it has run and, if an end is set, how many days are left
- Help page for the arcade inside phpBB's own help (`app.php/help/arcade`), over 40 questions in German and English, readable by guests; blocks about parts you have switched off are left out. Can be switched off
- Hand a game out as a ZIP (off by default): bound to a permission, and every game has to be released for it one by one. The game list counts how often each game was handed out and can set that count back to zero
- Guests only see games you release for them; no highscores or protected categories for guests
- Flash games via [Ruffle](https://ruffle.rs) (self-hosted, no CDN)
- Fits light and dark styles (based on prosilver): borders and tiles take on the colours of the style; style authors can adjust the colours with CSS variables (`--aw-…` in `arcade.css`)
- Import of existing games from a games folder (install files are parsed, never executed); the score interface is detected from the game file itself. Install files written by SMF Arcade are understood as well
- Upload a game as a ZIP in the ACP, for boards without FTP access; only safe file types are unpacked. A game that is already installed can be updated the same way, without losing its highscores
- An updated game arrives whole: the arcade writes a version marker into the addresses of the files a game pulls in, so a browser holding the old copies fetches the new ones instead of serving a mixture. A game copied in by FTP is noticed by the date of its main file
- Protection for the install files: a button writes an `.htaccess` into the games folder so install files cannot be called from the address bar (Apache only)
- Optional: [Ultimate Points](https://github.com/dmzx/Ultimate-Points-Extension) integration – cost per game, reward per round, season prizes for places 1–3, monthly season close with preview
- Plausibility check against manipulated scores: minimum play time and maximum score; suspicious results go to a review list in the ACP
- ACP: settings, games, add games, categories, review list, season close, play counter reset, diagnostics log
- GDPR friendly: only the best score, date and number of tries per member and game are stored; data of deleted members is removed

## Supported score interfaces

| Game type | Interface |
| --- | --- |
| Flash | IBPro (`index.php?act=Arcade&do=newscore`) |
| Flash | IBPro v3 / v32 (`index.php?autocom=arcade&do=…`) |
| Flash | Activity Mod (`newscore.php`) – copy `contrib/root/newscore.php` into the board root |
| HTML5 | Own interface: the game calls `parent.awArcade.submitScore(score)` |

Not supported: a Flash game whose game file calls the JV-Arcade server's own interface. The import turns it away and names that as the reason. HTML5 packages from other arcades – including the ones that give their game file with a path, the way JV Arcade writes it – are read and imported; whether such a game saves its score depends on the interface it reports through, and the four above are the ones answered here.

## Requirements

- phpBB 3.3.x (tested up to 3.3.20)
- PHP 8.2 or newer
- Any database phpBB supports – every query is built by phpBB itself. Tested on MySQL/MariaDB and SQLite
- Optional: Ultimate Points extension (dmzx)

## Installation

Short version (details with folder overview in `INSTALL.en.md`):

1. Upload the folder `arcadewelten` into `ext/` of your board, so you get `ext/arcadewelten/arcade/`.
2. Put your games into `arcade/games/<name>/` in the board root (per game: `<name>.php`, `<name>.swf`, image).
   IBPro v3 games also need their data in `arcade/gamedata/<name>/`.
3. ACP → Customise → Manage extensions → enable “Arcadewelten Arcade”.
4. ACP → Extensions → Arcade → Add games → “Import games from the games folder”.
5. Only for Activity Mod games: copy `contrib/root/newscore.php` into the board root.

The arcade is reached at `app.php/arcadehall` (or `/arcadehall` with URL rewriting) and via the “Arcade” link in the navigation bar.

## Switching from JV phpBB Arcade

1. Back up your database.
2. Disable “phpBB Arcade” and “JVA Core” in the ACP and choose “Delete data”.
3. Delete `ext/jv/`. In the folder `arcade/` keep only `games/` and `gamedata/`.
4. Install this extension and import your games.
5. Optional: copy `contrib/root/arcade.php` to the board root (next to `index.php`). Old links in posts such as `arcade.php?mode=stats&u=2` then lead to the member's records page, other old arcade links to the arcade. Only needed if many old posts still contain such links.

## HTML5 games

An HTML5 game lives in `arcade/games/<name>/` with an `index.html`, an install file `<name>.php` with `'game_type' => GAME_TYPE_HTML5` and an image.
At game over it calls:

```javascript
parent.awArcade.submitScore(finalScore);
```

The arcade page takes care of the session and the form token.

## Roadmap

Planned features: see `ROADMAP.md`.

## Privacy

The arcade automatically appends an “Arcade” section to the board’s privacy policy (`ucp.php?mode=privacy`). The text follows the settings (guests, plausibility check, category passwords, points, diagnostics) and can be switched off in the ACP. If you maintain your own privacy policy, use the text block in `contrib/privacy.en.txt`.

## Known limitations

- Flash games run through the Ruffle emulator. Older ActionScript 1/2 games (practically all classic arcade games) work very well. Ruffle now supports ActionScript 3 largely, but not completely; AS3 games with their own score transfer (e.g. made for phpBB Arcade) do not save scores here.
- Scores of browser games can never be fully protected against manipulation. The arcade checks play sessions, the IBPro v3 checksum, a minimum play time and an optional maximum score per game.
- **On a board running on SQLite, “Delete data” breaks off** with a syntax error near `2`, and it does so halfway through: some of the migrations have been reverted by then, the rest have not, and a second attempt gets no further. This is phpBB's own doing: when it removes a column it cuts the statement at the next comma, and a `DECIMAL(20,2)` column – a score, a prize, a jackpot – carries one inside its type. Every extension with such a column is hit. **On SQLite, do not choose “Delete data”: disable the extension and delete the folder** – the board runs on normally afterwards. To get rid of everything, remove the `*_aw_arcade_*` tables, the `aw_arcade_%` settings and the extension's migration rows by hand. Boards on MySQL/MariaDB are not affected.
- Games that send their score from inside an ActionScript function do not save scores under Ruffle without a patch. Patch them with `contrib/tools/ruffle_function_geturl_patch.py` (Python 3, keep a backup of the original). The diagnostics switch in the ACP shows `super=…` / `arguments=` for affected games.

## Support

Questions about the installation, problems with games, bug reports: the support forum is at
[arcadewelten.eu](https://arcadewelten.eu/phpBB2/viewforum.php?f=59) — **Help & errors** is the place for questions,
**Announcements & downloads** holds the releases, the game packages and the guides, and **Wishes: games & features** is where what ends up on the roadmap is collected. Guests may post as well.

Reporting it on [GitHub](https://github.com/JohnyDoeLP/Arcadewelten-Arcade/issues) works too, whichever you prefer.

## Adding your own games

How an archive has to look so the arcade takes it is in [PACKAGING.md](PACKAGING.md) – the folder, the installation file for Flash and for HTML5, why the folder, the installation file and the score variable carry the same name, and what does not belong in an archive.

## Licence

GPL-2.0-only, see `license.txt`.
Ruffle is licensed under MIT / Apache-2.0, see `styles/all/theme/ruffle/LICENSE_*`.

© 2026 Patrick Overmann – [arcadewelten.eu](https://arcadewelten.eu)

## Category images

The 22 images in `ext/arcadewelten/arcade/images/cats/` were made for Arcadewelten with AI assistance (ChatGPT) and are released under **CC0** – they may be used, modified and redistributed without restriction, also independently of this extension. They contain no third-party characters or trademarks.
