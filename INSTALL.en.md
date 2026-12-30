# Installation guide – Arcadewelten Arcade

This guide walks you through installation, game import and setup step by step.
Time needed: about 15 minutes plus uploading your games.

> **Before you start:** back up your database (ACP → Maintenance → Backup, or phpMyAdmin).
> As with any extension: ideally try it on a copy of your board first.

## 1. Check the requirements

- phpBB **3.3.x** (ACP → index → “Board version”), tested up to **3.3.20**
- PHP **8.2 or newer** (ACP → index → “PHP version”), in live use on **8.5**
- FTP access to your web space, for the extension itself. Games can also be uploaded as a ZIP in the ACP afterwards (step 4)
- optional: the **Ultimate Points** extension (dmzx) if games should cost or earn points

## 2. Upload the extension

1. Unzip the archive. It contains the folder `arcadewelten`.
2. Upload the whole folder `arcadewelten` via FTP into the `ext/` folder of your board.
3. It must look like this:

```
your-board/
└── ext/
    └── arcadewelten/
        └── arcade/
            ├── composer.json
            ├── ext.php
            └── …
```

If `composer.json` ends up one level deeper (e.g. `ext/arcadewelten/arcade/arcade/`), unzipping created one folder too many and phpBB will not detect the extension.

## 3. Enable the extension

1. ACP → **Customise** → **Manage extensions**
2. Click **Enable** next to “Arcadewelten Arcade”.
3. The navigation bar now shows an **Arcade** link, and the ACP has an **Arcade** section under **Extensions**.

## 4. Upload games

Put your games into the board root, one folder per game:

```
your-board/
└── arcade/
    ├── games/
    │   └── tetris2/
    │       ├── tetris2.php    ← install file
    │       ├── tetris2.swf    ← game
    │       └── tetris2.gif    ← image
    └── gamedata/              ← only for IBPro v3 games
        └── <gamename>/
```

- Install files in the common phpBB arcade format (`$game_data = array(...)`) are understood, and so are the ones written by SMF Arcade and JV Arcade.
- IBPro v3 games also need their folder in `arcade/gamedata/`.
- Recommended permissions: folders **755**, files **644** (777 is not needed).

**Without FTP:** ACP → Extensions → Arcade → **Add games** has an upload field for a single game as a ZIP. The archive holds the game folder with its install file; the arcade unpacks it into the games folder, leaving out anything that does not belong in a game (see `PACKAGING.md`). Uploading a game that is already there replaces it, with its highscores kept. For a large collection FTP stays the quicker way.

### Your own font for the certificates (only if needed)

Certificates are drawn with the fonts the extension brings along. They carry Latin with all its accents, Greek, Cyrillic and Vietnamese – nothing is missing for a European board.

If your members write in a script those do not carry (Chinese, Japanese, Korean, Thai), put your own font file in `arcade/fonts/`, named after the file it replaces: `serif.ttf`, `serif-bold.ttf`, `serif-italic.ttf`, `sans.ttf`, `sans-bold.ttf`, `sans-light.ttf`. One file is enough, the rest stay as they are. The folder sits outside the extension and survives every update.

Arabic and Hebrew do not work even with your own font: GD does not join Arabic letters and does not turn the line around.

## 5. Import games

1. ACP → Extensions → Arcade → **Categories**: create categories (e.g. Action, Puzzle, Classics).
2. ACP → Extensions → Arcade → **Add games**: there you find “Import games from the games folder”.
3. Tick the games, choose a category, click **Import selected games**.
4. Games marked red cannot be imported (e.g. game file missing or JV specific interface).

The score interface is detected from the game file itself during import. You can change it for every game under “Edit”.

## 6. Activity Mod games (only if you have any)

Games using the “Activity Mod” interface send their scores to `newscore.php` in the board root.
Copy `ext/arcadewelten/arcade/contrib/root/newscore.php` into the board root (next to `index.php`).

**Switching from another arcade (e.g. JV):** old posts often still link to `arcade.php` (e.g. `arcade.php?mode=stats&u=2` in old “Top 10” posts). Copy `ext/arcadewelten/arcade/contrib/root/arcade.php` to the board root as well: player statistics then lead to the member's records page, all other old links to the arcade.
ACP → Arcade → Settings shows a green tick when it is in the right place.

## 7. Settings

ACP → Extensions → Arcade → **Settings**:

| Setting | Recommendation |
| --- | --- |
| Guests may play released games | Yes – and pick single games via “release for guests” |
| Minimum play time | 5 seconds (faster results go to the review list) |
| “Arcade: Arcadewelten Arcade” credit | appreciated, not required |
| Diagnostics | only for troubleshooting |
| Points (Ultimate Points) | cost, round reward, season prizes – optional |
| Protect the install files | switch it on – they are data for the arcade and nothing has to call them from outside (Apache only) |
| Strict mode for games | off to begin with. With it on, the browser loads a game's files only from your own server, so what a game tries to pull in while it runs stays out too. Needs Apache with mod_headers; on nginx the page shows the line for the server configuration |
| Offer games for download | off to begin with. It also needs the permission “Can download games from the arcade” and a release per game in the game list – most arcade games are somebody else's work. Needs ZIP support in PHP |
| Help page for the arcade | on; it sits in phpBB's own help at `app.php/help/arcade` and a button in the arcade leads to it |

Per category you can set an **image** and a **password**. The image is picked from a list: the 22 that come with the extension, plus anything you put in `images/arcade/cats/` in the board root – that folder sits outside the extension and survives every update.
Per game you can set **minimum play time**, **maximum score** and point values.

**Forum integration (ArcadeBot):** under **Settings → Forum integration** enter a bot user (e.g. “ArcadeBot”) and a news forum. New games and the season result are then posted as topics automatically; categories can have their own news forum (e.g. for 18+). Games installed earlier can be posted with the bulk action “post to the forum” in the game list.

**Permissions:** who may use the arcade is set with the user permission **“Can use the arcade”** (ACP → Permissions → user or group permissions, tab “Misc”). After installation guests, registered users and search engines (group “Bots”, they only see what guests see) have it – nothing changes until you adjust it. A category can also be limited to certain **user groups** (e.g. an 18+ category only for the group “Verified”); everybody else does not see it at all.

## 8. Update your privacy policy

By default the arcade automatically appends a matching section to the board’s privacy policy (`ucp.php?mode=privacy`) – nothing to do. You can switch it off under **Settings → “Arcade” section in the privacy policy**. If you maintain your own privacy policy, a ready-made text block is in `contrib/privacy.en.txt`.

## 9. Test

1. Play a game until the end – the highscores must appear with “New personal best”.
2. If not: ACP → Settings → **Diagnostics** on, play again, then check ACP → Maintenance → **Admin log**.
   - No entry: the game did not send a score.
   - Entry with `super=…` / `arguments=`: the game sends from inside a function → patch it with `contrib/tools/ruffle_function_geturl_patch.py` (see README).
3. Switch diagnostics off again.

## Updating to a new version

1. ACP → Manage extensions → **Disable** “Arcadewelten Arcade” (not “Delete data”!).
2. **Delete** the folder `ext/arcadewelten/` over FTP, then upload the new one – do not just copy over it.
   Copying over leaves behind files that the new version no longer has, above all in the template, and those can cause errors. Save your own changes to language files or templates first.
3. **Enable** the extension again – new database fields are created automatically.
4. ACP → General → **Purge the cache**.
5. **Play one round to check.** Before updating, note the first place and its score on a game that already works. Afterwards open that same game from the arcade, play a round to the end, and reload the page.

That last step costs two minutes and, if anything is wrong, already tells you where:

| What you see | Where it is stuck |
| :--- | :--- |
| The game does not start at all | at the start – the game file, Ruffle or the play session; nothing to do with the highscore list |
| It runs, but no new entry appears after the round | at the reporting of the score |
| The new entry is there, the noted first place is gone or wrong | at the display or the data, not at the reporting |

Putting that in a bug report means the search does not start from nothing. It is worth doing after an update in particular, because two things happen at once there and either can go wrong on its own: the database is changed, and the browser may still be holding old game files.

## Switching from JV phpBB Arcade

1. Back up your database.
2. Disable “phpBB Arcade” and then “JVA Core” in the ACP and choose **Delete data** for both.
3. Delete `ext/jv/` via FTP. In the folder `arcade/` keep only `games/` and `gamedata/`.
4. Install this extension (steps 2–9).
5. Optional: copy `contrib/root/arcade.php` to the board root (next to `index.php`). Old links in posts such as `arcade.php?mode=stats&u=2` then lead to the member's records page, other old arcade links to the arcade. Only needed if many old posts still contain such links.

Note: a Flash game whose game file calls JV's own interface works only with the JV server and is turned away by the import, which names that as the reason. JV's HTML5 packages are read and imported; whether such a game saves its score depends on the interface it reports through.

## Help

Something not working? Ask in the support forum under **Hilfe & Fehler** (Help & errors): https://arcadewelten.eu/phpBB2/viewforum.php?f=61
The developer answers there himself, and you don't need an account. Releases and game packages are under **Ankündigungen & Downloads**: https://arcadewelten.eu/phpBB2/viewforum.php?f=60
Missing a feature, or wishing for a particular game? That belongs in **Wünsche: Spiele & Funktionen**, in the same section – the roadmap grows out of it.

## Uninstalling

ACP → Manage extensions → disable → **Delete data**. Then delete `ext/arcadewelten/` and, if present, `newscore.php` and `arcade.php` in the root. Your games in the `arcade/` folder are kept.

**On a board running on SQLite, do not choose “Delete data”.** It breaks off with a syntax error near `2`, and it does so halfway through – some of the migrations have been reverted by then, the rest have not, and a second attempt gets no further. That is phpBB's own doing: when it removes a column it cuts the statement at the next comma, and a `DECIMAL(20,2)` column carries one inside its type; every extension with such a column is hit.

On SQLite do this instead: **disable the extension and delete the folder `ext/arcadewelten/`.** The board runs on normally afterwards and the arcade's address simply answers 404 (purge the cache once). To remove every trace, drop the `*_aw_arcade_*` tables, the `aw_arcade_%` settings and the extension's rows in `phpbb_migrations` by hand. None of this affects boards on MySQL/MariaDB.
