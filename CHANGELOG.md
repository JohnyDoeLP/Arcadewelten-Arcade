# Changelog

## Unreleased

- **The upload no longer throws away files a game needs.** The list of what may come out of an archive was written from what the games of this world are made of – markup, scripts, pictures, sound, Flash – and that turned out to be narrower than the world is. A game built with Unity arrives without `game.data`, which is every asset it has; a game from Godot without `game.pck`, which is the same thing under another name. Neither archive is refused: the game installs, and then shows a blank page, and the one hint is a list of skipped files that scrolled past during the upload. Anything drawing in three dimensions lost its models and textures as well. The endings these engines use are now in the list, compressed builds included – though a `.br` or `.gz` file still needs the server to send the matching Content-Encoding, which is the board's own to set up, and exporting uncompressed is the simpler road
- **And it no longer throws away the licence.** A file called `LICENSE` has no ending, the list goes by endings, so it was dropped – while `LICENSE.txt` was kept, and `README.md` was not although `readme.txt` was. Nobody decided that; it fell out of how the check works. It matters more than it sounds: most games in an arcade are somebody else's work, and licences like CC-BY ask for their text and the names they credit to stay with the work. The file was removed at the moment of upload and is not recoverable afterwards without the original archive, which is how a game can end up sitting in an arcade with nothing left to say where it came from or what may be done with it. `LICENSE`, `COPYING`, `NOTICE`, `AUTHORS`, `README`, `CHANGELOG` and `CREDITS` are now kept with or without an ending, and `.md` files with them
- This changes nothing for games already uploaded – what was dropped was dropped at the time and is not on the server. A game missing its files has to be uploaded again

## 1.0.1 (2026-12-24)

- **What may come out of an uploaded archive is now a list of what is allowed, not of what is forbidden.** Until now the upload turned away a handful of endings it knew to be dangerous and let the rest through, and that list had holes: a file ending in `.pht`, `.phtm` or `.shtml` landed in the games folder, which is a folder the web can reach, and so did one called `picture.php.jpg`. Whether such a file then runs depends on the server - some map `.pht` to PHP, some have server-side includes switched on for `.shtml`, and a server that goes by any part of a name runs `picture.php.jpg` too - but the arcade should not be the one leaving that question open. It matters because of what the upload is for: fetching a game from another arcade and bringing it in, which means the archive comes from a stranger even though the person uploading it is the administrator. A game is made of a known and small set of things - markup, scripts, stylesheets, Flash, pictures, sound, film, type faces, and the files game engines put beside their levels - and that set is now what gets through. Every part of a name is held against the dangerous endings, not only the last one. Anything left out is named in the report after the upload, as before, so a game that loses a file says so instead of failing quietly
- **An archive can no longer lie about its size.** The ceiling of 200 MB was worked out from the sizes the archive states about itself in its own directory, and nothing checked what really came out. An archive stating small sizes and holding large files could write past the ceiling and fill the disk. Nothing is now read beyond one byte past the stated size, and what actually comes out is counted as it goes
- **A score over the old interfaces is now checked against the right to play, the way the new one always was.** The modern way of reporting a score asks again, at the moment the score arrives, whether the player may still use the arcade and still see that category - a round can last a while, and in that time a member can be moved out of a group or a category can be closed. The interfaces the old Flash games use (IBPro, IBPro v3 and v32, Activity Mod) asked only when the game was opened. They now ask again as well, and a round that has lost its right ends without a score rather than counting

## 1.0.0 (2026-12-20)

- **The end of the beta.** The feature set has been frozen since 1.0.0-RC1; the three candidates that followed each carried one piece of the tidying up - the import, the version markers, the queries - and the faults found along the way. Nothing has been reported against RC3 since it went out. The code of this version is the code of RC3: not one line of PHP, template or language file differs between the two, and what is written below changed around it, not in it. Before the release it was taken through the round once more - a board installed from nothing on phpBB 3.3.20 with all thirty-five migrations, every page of the arcade and every page of the ACP called up on 3.3.15 and on 3.3.20 without a single PHP message, the language files checked key by key and placeholder by placeholder, and the validator the extension database uses reporting no error
- **The documentation describes the arcade as it is now.** README and the installation guide still spoke of a board from before the help page, the download button, the season on the arcade page and the version markers, and they called the extension a beta. Two of their statements were not merely old but wrong: the German README said strict mode was "abschaltbar", which reads as though it were on - it is off to begin with - and the note that JV Arcade's HTML5 packages cannot be imported has been untrue since 0.38, when a game file given with a path started working. What the import turns away is a Flash game that calls JV's own interface, and it says so itself. The guide now also names the settings a board should know about before opening the arcade to its members, the way to upload games without FTP, the databases this was tested on, and where wishes for games and features are collected
- **Written down: on SQLite, do not choose "Delete data".** It breaks off halfway with a syntax error, leaving a database partly rolled back, and running it again gets no further. The cause is in phpBB, not here: when it removes a column it cuts its own statement at the next comma, and a `DECIMAL(20,2)` column - a score, a prize, a jackpot - carries one inside its type, so every extension with such a column is hit. On SQLite, disable the extension and delete the folder instead; the board runs on normally. README and the guide say what to remove by hand for anyone who wants no trace left. Boards on MySQL/MariaDB are not affected

## 1.0.0-RC3 (2026-12-10)

- **Every query that reads from more than one table is now put together by phpBB itself.** Twenty-five of them in ten files, written by hand before: the arcade spelled out its own SQL, which is fine on MySQL and not necessarily anywhere else. phpBB's own builder knows what each database it supports wants to read, and it is what the extension database asks for. Nothing a player notices; the same rows come back, and the arcade now runs on SQLite as readily as on MySQL - which is how this was checked
- **Fix: a tournament a member had won was never counted in their statistics.** The overall ranking of a tournament carries a rank, the standing within one game carries a place, and the statistics read the wrong one of the two: wins and podium places both stayed at zero, and every call left a warning in the log. A member who had won three tournaments was shown as having won none
- The three places where a checksum is worked out now say in a line what for. None of them guards anything: two give a cached check a name to be found again by, and one is phpBB's own field for spotting a double post. Written down so that nobody has to work it out from the code
- **Fix: the badge in a post showed the same number twice.** A record is a first place in a game, and a gold medal is a member's own first place - the two are counted from the same thing, so beside the cup the gold said nothing of its own: a member holding eleven records stood there behind "11 · 🥇 11". The badge now shows the cup for the records and, beside it, only second and third places, each of which adds something. 0.41.0 set out to end the confusion between records and medals and built a new one in its place; this is that one. The profile page is unchanged, where all three stand with the word medal and the full count beside them
- A badge standing there for medals alone no longer says "no records" when the pointer rests on it. The medals carry their own wording
- **The download count can be set back to zero.** It only ever counted upwards, and short of going into the database by hand there was no way to start over. The list of games now has **reset the download count** among the actions for the selected games, beside the ones that allow or forbid the download itself
- Eight explanations that had come loose from the functions they describe are back where they belong. They had been sitting above the wrong function since 0.34.0, saying one thing over code that does another - nothing a player notices, but the first thing a reader stumbles over

## 1.0.0-RC2 (2026-12-04)

- **The files a game pulls in itself now carry a version marker too.** The address of a game's main file has carried one for a while, so a browser fetches that file again after an update. What the file then pulls in – its scripts, its stylesheet, its pictures – kept the address it had before, and a browser holding the old copies had no reason to ask for them again: the player got the new main file and the old rest, which looks like a broken game and was only cured by emptying the browser's store by hand. The game's own pages and stylesheets are now read once after the files are written and every address in them that points at a file of the game gets the marker. Nothing is renamed and nothing is moved, only the address changes. This happens when a game is imported and whenever a game is uploaded or replaced as a ZIP in the ACP – which is the way to bring an updated game in. Out of reach are the addresses a game puts together while it runs, in a script or inside a SWF: those are written down nowhere the arcade could read them
- **A game brought in by FTP is noticed too.** Nothing of the arcade runs when files are copied onto the server by hand, so no marker gets written and the one standing in the pages is the old one. The date of the game's main file gives it away: when it is younger than the last marker, the arcade writes a fresh one before the next player starts the game. That date is read anyway to build the address of that file, so this costs nothing. Whoever swaps a single file below a game, leaving the main file alone, leaves nothing to go by – for that the list of games has **write a fresh version marker** among the actions for the selected games. After the update every game gets its marker written once, on the first start
- A game handed out as a ZIP leaves without that marker. What the arcade gives out is the game as it came, not the game with the arcade's bookkeeping in it; another arcade writes its own marker when the game arrives there

## 1.0.0-RC1 (2026-12-01)

- **The feature set is frozen.** From here to 1.0.0 only what is broken gets fixed and the round of tidying up gets done; everything else waits for 1.1. Each step of that round comes out as its own candidate, with a few days between them
- **The import looks harder before it turns a game away.** A game whose install file names an interface the arcade does not know was checked against the game file, but only for one exact string – so a game that puts its address together at run time, or spells it differently, fell through. The pieces are now looked for separately. When the game file says nothing, the files that sit beside it in gamedata are read as well, packed ones unpacked, because in several packages it is a small bridge beside the game that does the talking. An LZMA-packed game, which cannot be read at all, is no longer given up on for that reason alone
- A v32game.txt beside a game is the clearest word there is about what it speaks, and is no longer overruled by a guess from inside the game file

## 0.42.2-beta (2026-12-01)

- **Fix: the button for throwing the kept certificate images away refused the form.** It checked a form key by a name that is never set, so it answered every press with "the submitted form was invalid"
- The address of a certificate now carries a number that changes whenever the kept images are thrown away. Without it the address stayed the same after a repair, and a browser that had been handed an empty sheet went on showing that sheet for a day

## 0.42.1-beta (2026-12-01)

- **Fix: certificates came out blank on some servers.** The font was handed to the drawing library as a relative path. Given one, the library looks in GDFONTPATH first and only then where the arcade meant, so on a server where that variable is set the font was never found and the sheet came out with its frame, its wreath and no writing at all – including the ones posted with a season result. The full path is passed now, the file is checked before it is used, and a certificate whose font cannot be read says so instead of coming out empty
- A button in the settings throws the kept certificate images away. They were only discarded when the design was changed, so a repaired certificate kept showing the old picture
- A search engine fetching a game no longer raises the download count. The play counter has always left bots out; the download counter, added later, did not

## 0.42.0-beta (2026-11-30)

- **Newest records on the arcade page.** Who has just taken a record, with the game, the score and when – the five most recent. The board index has carried this for a while; the arcade page itself, where people actually come to play, did not. Categories a member cannot see stay out, as everywhere else
- **Fix: turning strict mode off took the protection of the install files with it.** Both write into the same .htaccess in the games folder, and both began it with the same line, so each took the other's file for its own: switching strict mode on overwrote the protection, switching it off deleted the file. The page meanwhile still reported the games folder as protected, because it only looked whether a file was there at all. Each now keeps its own marked section in that file, and lines belonging to neither are left alone. A file written before this change is recognised for what it holds and kept. **Boards that had strict mode on: check the protection of the install files in the settings and set it again if it says it is off.**
- The days left in a season stood at the far right of the line, a screen's width away from the dates they belong to – and that number is the part meant to catch the eye. It now follows the dates directly, in a small rounded badge, and turns red in the last three days and once the date has passed. The colour is not the only sign: it also gets an outline, heavier type and an hourglass, so it still stands out on a style that is reddish anyway and for anyone who does not tell red from the text colour

## 0.41.0-beta (2026-11-29)

- **Strict mode for games.** A new setting, off to begin with: with it on, the browser may load a game's files only from this server, so advertising, counting services and other calls a game makes while it runs are refused as well. The check the arcade already does before a game is installed reads files and cannot know what a running game asks for; this closes that from the other side. The arcade writes the rule as an .htaccess into the game folders and removes it when the mode is turned off; an .htaccess of the board's own is left alone. It needs Apache with mod_headers, and on nginx the ACP shows the line to put into the server configuration. Inline code stays allowed, because a game is one bundle with its script in the page and a policy without it would switch nearly every game off rather than make it safer
- **A season is shown on the arcade page.** Seasons run and the first three get a certificate, but nothing said that one was on or when it ends. A line now names the season, since when it has run and, if an end is set, how many days are left. The end is chosen in the ACP: none, the last day of the month, or a fixed date. Nothing closes a season on its own – that stays a button in the ACP
- **Records, medals and the steps of the hall of fame are told apart.** Three different things wore the same cup and the same words: a record is a first place in a game, a medal is the member's own first, second or third place, and the steps rank members by how many records they hold. A member holding one second place stood in posts behind a golden cup showing 1 – which reads as one record – while the profile said no records and the records page said the member holds none. Posts now show the cup only for records and put the medals beside it with their own symbol, the profile writes the word medal after them instead of a bare number in brackets, and a step of the hall of fame says "2. place" where it said "silver"

## 0.40.1-beta (2026-11-28)

- **Fix: on a board with readable addresses, an old game lost its score.** A game of that kind sends its score by sending the browser to `index.php?act=Arcade&do=newscore`, and it builds that address from the page it is playing on – so on a board whose addresses hide `app.php` the call arrives at `app.php` with the arcade's own address in front of it, and phpBB answered "the requested page could not be found" before the arcade ever saw the score. The call is now taken wherever it lands: the parameters belong to no page of the board, and it is caught before the routing that turned it away
- The help page answer about contributing a game pointed at the packing guide of the project. A member on another board cannot act on that: the guide is for whoever administers the arcade, and the place to ask is the team of the board they are reading on. Reworded in German and English

## 0.40.0-beta (2026-11-28)

- **A count of how often a game has been handed out**, shown with the game in the ACP list. A number per game and nothing else: who downloaded what is not written down anywhere, here or elsewhere
- **A help page for the arcade**, inside phpBB's own help system at `app.php/help/arcade`, reached by a button in the arcade and readable by guests. Over 40 questions in German and English: why a result was not counted and what the checking list is, duels, tournaments, categories with a password or a period, the season and its certificates, points and the jackpot, favourites, ratings and medals, old Flash games on a phone, downloading, and what the arcade keeps about a member. A block whose part of the arcade is switched off is left out, so nobody reads about duels on a board that has none. The texts sit in `language/<language>/help/arcade.php` and can be reworded for a board. Can be switched off

## 0.39.1-beta (2026-11-27)

- **Fix: the download permission did not show up in the ACP.** It was created and handed to members, so the button worked, but a board could not take it away again or give it to chosen groups, because a permission has to be announced to phpBB on top of being created. It now stands with "Can use the arcade" under Misc

## 0.39.0-beta (2026-11-27)

- **A game can be handed out as a ZIP.** A button on the game page packs the game folder with its gamedata, the way the upload takes an archive – download it, upload it again, and the same game stands there. Three things have to agree before the button appears: the setting is on, the member holds the permission "Can download games from the arcade" (members do, guests do not), and the game itself is marked as one that may go. New games are not, so switching the setting on gives nothing away by itself; the game list sets the mark for many games at once. Most arcade games are somebody else's work, and offering them for download is a different matter from having them playable, so the board decides, game by game
- **A page on how to pack a game** (`PACKAGING.md`): the folder a game needs, the installation file with its fields for Flash and for HTML5, why the folder, the installation file and the score variable have to carry the same name, what games from other arcades bring along, and what does not belong in an archive

## 0.38.0-beta (2026-11-27)

- **A game file given with its path now works.** Another arcade writes the game file into the installation file as `gamedata/<name>/index.html` instead of naming it alone. That path was looked for inside the game folder, where it is not, and every such game was turned away with "game file missing". The path is now read, the game is served from the folder it names, and what kind of game it is follows from the name of the file – a number in `game_type` that means nothing here no longer turns an HTML page into a Flash game. A path given in the installation file also wins over an index.html that happens to lie in the game folder

## 0.37.0-beta (2026-11-26)

- **The upload now recognises an installation file written by SMF Arcade.** It was searched for by the name of our own field, so an archive that held one of theirs was turned away with "no installation file in the archive", although the importer has been able to read those files since 0.32. An HTML5 game of that arcade (`savetype` html5 or html52) reports its score to the old IBPro address, which this arcade answers, and is set up that way
- **Deleting a game with its folder now takes its gamedata along.** A game can keep files under `arcade/gamedata/` as well – the little text file a v3 game reads, or, for a game packed the way other arcades pack HTML5, the whole game. Those stayed behind. They go with it now, unless another game uses the same folder

## 0.36.0-beta (2026-11-26)

- **HTML5 games packed the way other arcades pack them now run.** Such a game keeps itself, index.html and all, under `arcade/gamedata/<name>/`, and its game folder holds only the installation file and the pictures. The arcade expected the index.html in the game folder and turned the game away as a foreign package, although the interface it reports its score through is one the arcade already answers. These games are now loaded from the folder they live in and their scores are taken. The message for a game that really has no index.html says so instead, and names both places that were searched

## 0.35.2-beta (2026-11-25)

- **Fix: a game that counts in fractions had its score turned away.** An IBPro v3 game sends its score twice, plainly and encoded, and the two are compared. The game works the encoded one out by multiplying first and dropping the fraction afterwards, which is what Flash does to the operands of an XOR; the arcade dropped it beforehand and arrived at another number. Any score with a decimal point was taken for forged and quietly went nowhere. Both readings are now accepted
- **The check for foreign content now looks in the gamedata folder as well.** A game loads part of itself from `arcade/gamedata/` at run time, and a score API sitting there can pull in an advertising network of its own. Only the game folder was searched, so those addresses went unseen: a game of ours was found to name two servers, and two more only came to light once the second folder was searched too

## 0.35.1-beta (2026-11-24)

- **A gamedata folder packed with the game now lands where the game looks for it.** A game packed as one archive – game folder and its `gamedata` folder together – had that folder written through into `arcade/games/<game>/gamedata/`. An IBPro v3 game reads `arcade/gamedata/<name>/<name>.txt` to learn which variable holds the score, so out of reach it submitted nothing, and it could not load its own end screen either, which left a black picture. The same file is what tells the arcade the game is an IBPro v3 one, so the game was also taken for one without scores. The files are now put in `arcade/gamedata/`, and the message after the upload says how many were moved

## 0.35.0-beta (2026-11-23)

- **Certificates for the winners.** At the end of a season and at the end of a tournament the first three places get a certificate as an image: place, member name, records or tournament points, the period and the prize. It is written at the moment it is earned, so a later season or a recount does not quietly change a certificate somebody already has. Three looks to choose from in the ACP – classic on parchment, light in the board colours, dark with gold – and two switches: under the result in the forum, and on the member's own statistics page to look at and download. The arcade brings the fonts it needs; a board writing in a script they do not carry puts its own font in `arcade/fonts/`
- **Fix: the page links under "Add games" were empty.** With more than 50 games in the folder the list says it shows 1 to 50 of all of them, but the links to the other pages were not drawn, so only the first page could be reached. The links are there now, above and below the list

## 0.34.0-beta (2026-11-23)

- **The arcade says when a game is missing the file it needs to report a score.** A game with the IBPro v3/v32 interface reads `arcade/gamedata/<name>/<name>.txt` when it starts; that file holds the name of the variable its score sits in. Without it the game sends an empty score, a zero lands in the highscores and nothing says why. Both lists in the ACP – the installed games and the games found in the folder – now name the missing file, so it is seen before anybody wonders why a game counts nothing

## 0.33.1-beta (2026-11-23)

- The diagnosis now writes its line after the work, not before, and says what the arcade made of a score sent in `enscore`: which key the play session held and which number came out of it. That turns a report into something one can act on
- A score from `enscore` that does not come apart with the key of its session is no longer put into the highscores as it stands. It goes to the review list with a reason of its own, so a number nobody can verify is seen by a human first

## 0.33.0-beta (2026-11-22)

- **Update a game over the zip upload.** Uploading a game that is already there was refused; with the new tick “Replace the game that is there” its files are exchanged instead. The new version is unpacked beside the game and only put in its place once it is whole, so a damaged archive leaves the game as it was. Highscores, ratings, category and prizes hang on the entry in the database and are kept
- The message for an archive whose game is already installed now names the game and says what to do, instead of only refusing

## 0.32.1-beta (2026-11-22)

- **Fix: after the Ruffle update games stopped loading** with “Ruffle could not load the Flash file”, in truth because the browser went on using the loader it had kept from before. That one looks for files of the old Ruffle, which the update removed. The loader is now called with the date of the file behind it, so a new version arrives at once instead of after a day. Anyone caught by this can also reload the page once with Ctrl+F5

## 0.32.0-beta (2026-11-22)

- **Games that send their score only in `enscore` now count.** Some IBPro v3 games put the number there and leave `gscore` empty; the arcade read `gscore`, so such a game scored zero and was thrown out by the integrity check on top of it. The number is now read back out of `enscore` – decoded with the key of the play session where the game asked for one, taken as it stands where it did not. The plausibility check and the review list still have the last word
- **Install files written by SMF Arcade are read.** Those hold `$config = array('gname' => …, 'savetype' => …)` instead of our `$game_data`, so until now nothing in them was understood and the game ended up in the list under its folder name and in the wrong size. Name, description, size, score interface and game type are now taken from them. Nothing changes for phpBB install files: the other format is only looked at when a file holds none of our own fields
- **Ruffle 0.8.0**, the first stable release since 0.7.1. Maintenance rather than a new feature: its release notes name a stricter enforcement of `allowNetworking`, which is the path old games use to report their scores, so the player is given that setting on the load call as well. Checked against Flash games of both kinds, ActionScript 2 and 3 – they run as they did before

## 0.31.1-beta (2026-11-21)

- **The ZIP upload now finds the game itself.** Before, the archive had to hold exactly one folder with an install file named after it; a read-me beside the folder, a whole `arcade/games/` tree or an install file under another name all ended in “no install file found”. The upload now looks for the install file — first by its name, then by what is written in it — and takes its folder as the game. Files beside it, a `__MACOSX` folder among them, are left out and named in the report
- When the archive holds several games, the message says so and names them, instead of refusing without a reason
- Refused an archive, the message now lists what is in it, so the reason can be seen at a glance
- The text of the check for other servers says that it covers the installed games; games found in the folder are checked when they are listed

## 0.31.0-beta (2026-11-21)

- **Own page “Add games” in the ACP**, between “Games” and “Categories”. The upload field and the list of games found in the games folder moved there. The games page now holds only the installed games and loads faster, because the install files of the games found are no longer read every time you open it
- The games page shows a line when new games are lying in the games folder, with a link to the new page – for everybody who uploads over FTP and would otherwise not notice
- In the list of games found, games that load something from another server are now at the top of the page instead of in alphabetical order, so they are seen before the whole page is imported

## 0.30.0-beta (2026-11-20)

- **Upload a game as a ZIP:** for boards without FTP access there is now an upload field in the ACP above the list of games found. The archive holds the game folder with its install file, the arcade unpacks it into the games folder, and the game then appears in the list and is imported as usual. The ACP names the largest file size the server allows; for a big collection FTP stays the way
- The archive is treated as something from the outside: paths that point out of the game folder are refused, and of all the files only the install file may be a PHP program. Anything else of that kind – further PHP files, `.htaccess`, shell scripts – is left out and named in the report, so a prepared archive cannot plant a program on the server

## 0.29.0-beta (2026-11-20)

- **Large game collections:** the list of games found in the games folder is now shown 50 at a time, and only the install files of the current page are read. A folder with thousands of games no longer slows the page down (tested with 120 new games: half a second)
- **“Import all games found”** for big collections: the games are imported in chunks of 25 while the page sends itself on, with a progress line, so no time limit of the server is reached. Games that cannot be read are skipped and counted at the end. No topics are announced for these, which would flood the forum (tested: 120 games in 7 seconds)
- **Protect install files:** a button in the settings writes an `.htaccess` into the games folder so the install files of games cannot be called from the address bar – they are data for the arcade, which only ever reads them. Images, SWF and HTML files stay reachable, and the protection can be removed again with one click (Apache only)

## 0.28.3-beta (2026-11-20)

- Settings: the two optional lines (`arcade/gamedata/` folder and `newscore.php`) no longer say “not found” in red, but “not there – only needed for the games named above”, so a fresh board does not look broken
- Settings: when the games folder is missing, the full path the arcade expects is now named, along with the usual reasons (wrong place, upper case, permissions)

## 0.28.2-beta (2026-11-19)

- Statistics page: “played most” has a “show all” that folds out the remaining games, and “best places” links to the member's full list of records

## 0.28.1-beta (2026-11-19)

- Statistics page, “best places”: within one place the newest result comes first instead of alphabetical order, so with many first places the fresh records are the ones on show. The date of the result is named as well

## 0.28.0-beta (2026-11-19)

- **Statistics page per member:** rounds played, games played, favourites and ratings, the gold, silver and bronze places, the games played most, the best places, and the duel and tournament record. Reachable with the “My statistics” button in the arcade and from the hall of fame; members only, like the highscores. Everything is worked out from what the arcade stores anyway – no play time or anything else is recorded for it. Lists that name games only hold games the reader may see

## 0.27.1-beta (2026-11-18)

- Category form: the two date fields of a period sit on one line, and the explanation below them has some air

## 0.27.0-beta (2026-11-18)

- **Categories with a period:** a category can be set to be visible only in a certain period – once between two dates, or every year between two days, for Christmas, Easter or Halloween. A yearly period may run over new year (1 December to 6 January). Outside it the category and its games are invisible to everybody: no tile, no games in the list, no highscores, no entry in the arcade block and the sitemap, and a direct link answers 404. Records, ratings and comments are kept and are back next time. Administrators still see the category, marked “hidden right now” in the category list

## 0.26.0-beta (2026-11-17)

- **Notification when a record is beaten:** whoever loses first place in a game gets a notification with the new record and their own score, and a link to the highscores. Only first place counts; being overtaken further down the list, improving your own record and an equal score trigger nothing. Every member can switch it off (bell and email separately) in their notification settings, and there is an ACP switch for the whole board

## 0.25.0-beta (2026-11-17)

- **Sitemap for search engines:** the arcade provides its own `sitemap.xml` with its start page, the categories and the games guests may play, plus the tournament page. It always describes what a guest sees, whoever asks for it; categories with a password, categories limited to user groups, games without guest access and the highscores (which need a login) stay out. The addresses come from the board's own server settings and carry no session id. New ACP setting with the address and the line for robots.txt
- The sitemap answers 404 while it is switched off or guests may not use the arcade

## 0.24.0-beta (2026-11-16)

- **Arcade block on the board index:** at the bottom of the board index the arcade now shows its newest games as tiles, a line with all visible categories and their game counts, and – while a tournament runs – a line with its name and end. Visible to everybody who may use the arcade, guests and search engines included; hidden, password and group-only categories stay out. Three new ACP settings: block on/off, number of games (1–12), category line on/off
- Game cards: long game names end with “…” before the favourite heart; the full name shows on hover
- Credit line is now “Spielhalle powered by Arcadewelten Arcade” and links to the arcade section on arcadewelten.eu
- Duels: the table columns line up under their headings, like in the tournament tables

## 0.23.1-beta (2026-11-15)

- Styles with a dark page background but dark body text (e.g. Silver Xmas Modern): the game list with search and sorting, favourites, “recently played” and the cost line on the game page now sit in phpBB panels, so the style's own panel colours keep all text readable; the games heading on the tournament page is a page heading

## 0.23.0-beta (2026-11-15)

- **Dark styles:** the arcade now follows the colours of the board style. Tiles, cards and lines are neutral and see-through instead of white, the selected category and hover frames use the style's link colour, table headings and the note about other servers on the pay page use the style's text colour. Light styles look nearly unchanged
- Style authors can adjust the arcade colours with CSS variables (`--aw-line`, `--aw-tile-bg`, `--aw-note-bg`, … at the top of `arcade.css`)

## 0.22.5-beta (2026-11-14)

- Pay page note about other servers: the text uses the full width, names the real button (“Play for 100 Points”) and has a tick box “Do not show this note for this game again” (stored in the player's browser only, shared with the prompt of free games)

## 0.22.4-beta (2026-11-14)

- Four new bundled category images for seasonal categories: Easter (bunny, egg) and Christmas (gift, bauble), selectable in the category image list; 22 bundled images in total (CC0 like the others)

## 0.22.3-beta (2026-11-13)

- Games with costs and other servers: the note about the other servers now appears on the pay page, right above the button. Nothing is charged before the player has seen it, and after paying the game starts at once without a second prompt. Free games keep the prompt on the game page
- After a round, the reward for the round is now named before a jackpot win, so the two amounts no longer read like one

## 0.22.2-beta (2026-11-13)

- ACP → Games loads much faster with many games in the folder: the import list remembers the results of reading and checking each game folder until a file in it changes, and already installed games are no longer inspected on every visit
- ACP → Games: “Check all games for external content” is now a button instead of a small text link
- External content check: the board's own domain is recognised with and without “www.” as well as all its subdomains, on any domain

## 0.22.1-beta (2026-11-13)

- External content check: far fewer false alarms. Plain links (`<a href>`, e.g. “share on Twitter”) and placeholder addresses (`.invalid`, `.test`, …) are no longer reported; in Flash games only addresses of files a game could load (e.g. `.swf`, `.xml`, `.php`) count, not the lists of game sites or “more games” links inside old games. Please run “check all games” once after the update

## 0.22.0-beta (2026-11-13)

- **Results of 0** no longer go into the highscores: they count as played, but give no place, no trophy, no duel and no reward per round. Existing 0 entries are removed on update
- **Reset ratings and play counters** in three levels: per game (game edit), per category (category edit, for all its games) and globally (ACP → Settings, with confirmation)
- **Outlier detection:** results far beyond the game’s record or the player’s own best (default 20 times, “lowest wins” correspondingly) go to the review list with the reason. Only with enough history (default 5 entries / own attempts), factor and history adjustable, 0 = off. Optional “only report”: the result counts at once and the review list shows a note with “Done”
- **External content check:** the arcade searches a game’s own files for addresses of other servers (ads, tracking, CDN libraries, embeds of game portals) – locally only, no lookups on the internet
  - Warning in the import list, the games list and the game edit page; checked automatically on import and when saving a game, plus “check all games” in the ACP (needed once after the update and after FTP changes)
  - While an active game names other servers, the privacy section no longer says “no data to third parties” and the settings page reminds the admin to add the services to the privacy policy
  - Optional (on by default): players see a note with the servers before such a game starts; the game is only loaded after their click, “do not ask again” is kept in their browser only

## 0.21.0-beta (2026-11-12)

- **Jackpot (Ultimate Points, off by default):** part of every play cost goes into a pot per game. Whoever beats the all-time record of that game wins the whole pot; then it starts again at 0
  - Share in percent with three levels like the other points settings: global default (ACP → Settings, with on/off switch), per category and per game (empty = inherit, 0 = no jackpot there); also in the bulk editing
  - Current pot on the game card and the play page; message “JACKPOT! New all-time record …” after a win; admin log entry
  - The all-time record is kept on the game itself, so it survives season resets; the current best scores become the record on update. Resetting a game’s highscores in the ACP also starts a fresh record (the pot stays)
  - Records from the review list are only paid after approval; simultaneous results can never pay a pot twice; without Ultimate Points the jackpot does not appear at all
- Privacy section: the paragraph about external connections now clearly refers to the arcade itself; advertising the board shows on all pages is covered by the rest of the privacy policy

## 0.20.0-beta (2026-11-11)

- **Drop-down menu in the header:** a click on “Arcade” opens a menu with arcade, tournaments (with a “live” marker while one runs), duels (members only, with the number of open challenges) and “random game”. Tournaments and duels only appear if switched on; the whole menu and “random game” can be switched off in the settings (then the link leads straight to the arcade as before)
- **Random game:** picks an active game from the categories the visitor may see – never from categories with a password; guests only get games released for guests
- Privacy section: new paragraph about the browser’s local storage (cinema mode setting, save data of Flash games stored by Ruffle)

## 0.19.0-beta (2026-11-11)

- **Tournament changes in the forum:** a tournament remembers its start topic. If the end, the games or the prizes of a running tournament change in the ACP, the ArcadeBot replies there (“Tournament change: the tournament now ends on … (previously …)”, “New: …”, “No longer included: …”, “New prizes: …”), so subscribers get a notification. Games from categories with a password or group visibility are only counted. When the tournament ends, the result stays a separate topic and the start topic gets a short final reply linking to it. Deleted or locked start topics are left alone
- **Delete game files (optional):** deleting a game in the ACP now offers the checkbox “Also delete the game folder from the server” (unticked by default). Only the game’s own folder directly inside the games folder is removed – never a folder another game uses, never anything outside, symbolic links are removed without following them. Files PHP may not delete (e.g. uploaded by FTP under a different user) are listed so they can be removed by FTP

## 0.18.2-beta (2026-11-10)

- Fix: in tournaments a result of 0 earned a place and tournament points. Only results above 0 count now; existing 0 results disappear from the ranking at once

## 0.18.1-beta (2026-11-10)

- Fix: a running tournament could not be saved in the ACP (“Please enter start and end”), because the browser does not send the locked start field
- Tournament pages: values are centred under their column headings, the prize column shows the points name (e.g. “900 Points”)

## 0.18.0-beta (2026-11-10)

- **Tournaments:** the admin picks several games and a period (ACP → Tournaments). Per game every member’s best result within the period counts; places 1–8 earn tournament points (10, 8, 6, 5, 4, 3, 2, 1), their total is the overall ranking (tie: first, second, third places, then games played). Normal highscores are not affected
  - Tournament list (running, planned, finished) and a page per tournament with live countdown, overall ranking and the places per game; banner in the arcade while a tournament runs, hint on the play page of every tournament game, note after a result that counted
  - Optional prizes in Ultimate Points for places 1–3, paid automatically when the tournament ends
  - ArcadeBot: topic “[Tournament]” at the start and “[Tournament result]” with the top 10 at the end (switchable). Games from categories with a password or group visibility are only counted there, not named
  - Games from group-limited categories are only shown to members who may see them; approved results from the review list count with the time they were played
  - Start and end run through phpBB’s cron and on the tournament pages, protected against double payouts; a running tournament keeps its start, finished ones can only be deleted
  - New switches “Tournaments” and “Post tournaments” in the settings; privacy section, “Who is online” and member deletion cover tournaments
- **Import:** wrongly filled installation files are recognised. If the installation file names an interface we do not support (e.g. `ARCADELIB_GAME`), the importer still looks into the game file; if it finds IBPro, IBPro v3 or Activity Mod there, the game is imported with that interface and the list says “interface detected from the game file”
- **Import:** clearer reasons for games that cannot be imported: game file damaged or not a Flash file, strongly compressed (ZWS) and not checkable, no known score interface found; unknown values from the installation file are shown by name instead of a raw language key
- ACP → Categories: the category list shows “hidden in “Who is online”” next to the password column for categories with that switch

## 0.17.1-beta (2026-11-09)

- **“Who is online”:** arcade pages no longer appear as “Board index”. The list shows “Is in the arcade”, “Playing “Game”” and “Viewing the highscores of “Game”” (with link), plus duels and records pages. Game names only appear if the viewer may see the game: never for categories with a password, for group-limited categories only to members of those groups, and for guests only games released for guests
- ACP → Categories: new switch “Hide game names in “Who is online”” per category
- README: Ruffle note on ActionScript 3 updated

## 0.17.0-beta (2026-11-09)

- **Favourites:** members mark games with a heart (on the game cards and the play page); “My favourites” appear at the top of the arcade. Up to 24 per member, only visible to the member. ACP switch (on by default); privacy section mentions favourites
- **Medals next to posts:** instead of only the number of records, posts and profiles show first, second and third places (🥇 2 · 🥈 1 · 🥉 4) over all games, “lower wins” games included. Members with only 2nd/3rd places now get the badge too. ACP switch (on by default)
- **Bulk editing in the ACP:** set minimum play time, maximum score and point values for all selected games at once; empty fields stay unchanged, “-” resets a point value to category/global
- **“Report game”:** members report problems on the play page (scores not saved, graphics/sound, phone/tablet, does not load, other) with an optional text; one open report per member and game. Reports appear in the ACP review list with a link to the game and “Done”. ACP switch (on by default); privacy section mentions reports
- README/INSTALL: optional `arcade.php` step in the “Switching from JV” section

## 0.16.2-beta (2026-11-08)

- Old links of the previous (JV) arcade keep working: copy the new file `contrib/root/arcade.php` to the board root (next to `index.php`). `arcade.php?mode=stats&u=…` (player statistics, e.g. in the old “Top 10” posts) then leads to the member's records page, all other old arcade links to the arcade (permanent redirect, also tells search engines the new address)
- “[Top 10 of the arcade]” posts link every player to their records page, in their group colour
- ACP → Categories: link “Clear selection (visible for everybody)” below the group selection
- ACP → Categories: the news forum choice shows which forum the “default news forum” is (or that none is chosen yet)

## 0.16.1-beta (2026-11-08)

- Forum integration: no more PHP warning “Undefined array key "enable_markdown"” from the extension “Markdown” (alfredoramos) when the ArcadeBot posts (e.g. at the season close). Bot posts now tell such extensions explicitly that they use BBCode, not Markdown.

## 0.16.0-beta (2026-11-08)

- **Forum integration (ArcadeBot):** a user chosen in the ACP posts arcade news as normal forum posts (subscriptions, notifications, search and feeds work as usual; stored as finished text in the board's default language, no placeholders)
  - “[Game installed] – name”: one topic per installed game with image, category, description, size, dimensions and links to play and to the highscores. The topic doubles as the game's discussion thread: “Tips & discussion” button on the play page and the highscores page (only for members who may read that forum)
  - collective topic “[Games installed] – x new games” when one import installs many games (ACP, default from 5 games, 0 = always single topics)
  - “[Top 10 of the arcade] – date” at every season close: top 10 players by records with their season prizes – an archive of monthly winners
  - default news forum plus an own news forum per category (e.g. an 18+ forum only the 18+ group can read)
  - bulk action “post to the forum” for games installed earlier
  - every post type can be switched off; the privacy section mentions the season ranking while it is posted

## 0.15.0-beta (2026-11-08)

- **Duels:** members challenge others from the highscores page of a game in which they have a score. Their personal best is frozen; the opponent has to beat it with a genuine result (same play session and plausibility check as the highscores, “lower wins” games included) before the deadline – otherwise the challenger wins. The opponent may decline.
  - phpBB notifications for the challenge and the result (bell; e-mail if chosen in the UCP, new group “Arcade notifications”)
  - new page “Duels” with challenges to answer, own challenges and finished duels; counter on the arcade page and a banner on the play page
  - duels past their deadline are closed by phpBB's cron (and whenever the duels page is opened)
  - only opponents who may use the arcade and see the game's category can be challenged; one open duel per pair and game; limit of open challenges per member
  - ACP: switch (on by default), longest duration (default 7 days), open challenges per member (default 5)
  - duels of deleted members or games are removed; the privacy section mentions duels while they are switched on
- **“New” badge** on games installed in the last X days (ACP, default 14, 0 = off); category tiles show “3 new”. Bulk actions in the game list: “mark as new” and “remove ‘New’ badge” (e.g. after a big import)
- ACP → Extensions: the version check now finds new versions of the arcade (via `version.json` on GitHub; only when you open the extension details or click “Re-check version”)
- Code checked with EPV, the phpBB extension coding standard (PHP_CodeSniffer), PHPCompatibility (PHP 8.2+) and a YAML check: no errors

## 0.14.1-beta (2026-11-07)

- Search engines can use the arcade again, as before 0.14: the permission “Can use the arcade” is now also granted to the group “Bots” (they see exactly what guests see – no highscores, no protected or group-limited categories). Remove it there if you want to keep search engines out.
- Visits of search engines no longer increase the “played x times” counter
- ACP: explanation on the categories page mentions the group visibility

## 0.14.0-beta (2026-11-07)

- New phpBB permission **“Can use the arcade”** (user permissions, tab “Misc”). Granted to guests, registered users and the usual user roles on installation, so nothing changes until you adjust it. Without it the arcade link is hidden, guests are asked to log in and members get a notice.
- Categories can be limited to **user groups** (ACP → Categories, “Visible for groups”). For everybody else the category and its games do not exist: no tile, not in the game list or search, not in “recently played”, the records page or the latest records on the board index; direct links answer “not found”. Administrators always see everything. Members of the groups see a small group icon on the tile.
- Category list in the ACP shows who can see each category

## 0.13.0-beta (2026-11-07)

- Cinema mode: "Lights off" button on the play page darkens the whole forum around the game; the choice is remembered in the browser. Click on the dark area or the button switches the light back on.
- Mobile/touch games: new switch per game (and as bulk action) in the ACP. Such games get a phone icon in the game list; on phones and tablets they start with a big "Play in fullscreen" button, wide games try to switch to landscape. Other games show a hint on touch devices that they need a keyboard or mouse.
- Fullscreen also works on browsers without element fullscreen (iPhone): the game then covers the whole window and gets a close button.
- "Recently played" bar at the top of the arcade for members (the last 6 games; at most 10 are stored per member, only visible to the member). Can be switched off in the ACP; included in the privacy section.
- Ratings: games in the "recently played" list count as played
- New `ROADMAP.md` with the planned features

## 0.12.0-beta (2026-11-07)

- Game ratings: members rate games with 1–5 stars (one changeable rating per game, only after playing it). Average and number of ratings on the play page, the highscores page and in the game list; without JavaScript the rating works as a normal form.
- Game list can be sorted by name, best rating, most played and newest
- ACP: ratings can be switched off (on by default), rating column in the game list, ratings of a game can be reset when editing it
- Ratings of deleted members are removed and the averages recalculated; the privacy section mentions ratings while they are switched on

## 0.11.0-beta (2026-11-07)

- Privacy policy: an “Arcade” section is appended automatically to the board’s privacy policy (`ucp.php?mode=privacy`). The text follows the settings (guest play, plausibility check, category passwords, Ultimate Points, diagnostic mode). On by default, can be switched off in the ACP settings.
- Text blocks in `contrib/privacy.*.txt`: optional paragraph for the cookie of password-protected categories

## 0.10.5-beta (2026-11-07)

- Category tiles wrap into rows instead of a horizontal scroll bar
- Empty categories are no longer shown as tiles (they stay visible in the ACP)

## 0.10.4-beta (2026-11-06)

- Fix (Firefox): game keys no longer open the quick find bar ("search for text when you start typing") while the mouse is over an HTML5 game or the game is in fullscreen.

## 0.10.3-beta (2026-11-06)

- Fix: HTML5 games get the keyboard focus automatically (on load and when the mouse enters the game). Before, keys of some games (e.g. WASD in Radius Raid) went to the forum page and opened the browser's quick find.

## 0.10.2-beta (2026-11-06)

- Fix: the fullscreen button enlarged an invisible element instead of the game (Flash games), the game could then not be clicked. Now the whole game area goes fullscreen; a second click or Esc ends it.

## 0.10.1-beta (2026-11-06)

- 18 bundled category images (`images/cats/`, 144 × 144 WebP)
- Checked with the official phpBB Extension Pre-Validator (EPV): no errors; `stripslashes` replaced, two queries restructured, Ruffle licence files renamed to `.txt`
- ACP: category image picker with preview; own images in `images/arcade/cats/` appear in the list automatically; a custom path is still possible

## 0.10.0-beta (2026-11-06)

- Category tiles: image per category (own image or the image of the most played game), number of games and category champion
- Plausibility check: minimum play time (global and per game) and maximum score per game
- Review list in the ACP: implausible results are kept for approval instead of entering the highscores
- Installation guides `INSTALL.de.md` / `INSTALL.en.md`

## 0.9.2-beta (2026-11-06)

- Game files are loaded with `?v=<modification time>`, so a replaced game file is never taken from the browser cache.

## 0.9.1-beta (2026-11-06)

- Fix: scores of games that call getURL from inside an ActionScript function did not arrive under Ruffle (Ruffle sends the function's locals). New tool `contrib/tools/ruffle_function_geturl_patch.py` patches such SWF files.
- Score handler ignores variables with the value "undefined" and accepts comma decimals.

## 0.9.0-beta (2026-11-06)

First public development version.

- Arcade with categories, search, pagination and optional category passwords
- Highscores with trophies for places 1–3, hall of fame with avatars, records page per member
- Records next to posts, in profiles and on the board index (members only)
- Guest mode: only games released for guests, no highscores for guests
- Flash games via self-hosted Ruffle 0.7.1, long browser caching via `.htaccess`
- Score interfaces: IBPro, IBPro v3/v32, Activity Mod (`contrib/root/newscore.php`), HTML5 (`parent.awArcade.submitScore()`)
- Import of games from a games folder; score interface detected from the SWF
- Ultimate Points: cost per game, reward per round, season prizes, season close with preview and log entry
- Play counter reset (with season close, globally or per game)
- Diagnostics switch: logs incoming score requests to the admin log
- Optional credit line on arcade pages (can be switched off)
- Members' arcade data is removed when a member is deleted
- Requires phpBB 3.3 and PHP 8.2+
