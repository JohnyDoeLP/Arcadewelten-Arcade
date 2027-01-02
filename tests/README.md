# Tests

Scripts that drive the arcade's own services and hold every result against
what it should be. They are not part of the extension: `.gitattributes`
keeps this folder out of the release archive.

They are not unit tests and they need no framework. Each one boots a real
phpBB with the arcade enabled, does something through the arcade's services,
and checks what came out. That is the point: the things worth checking here
are not whether a function returns a value, but whether a highscore list is
in the right order, whether a season pays the right people, and whether
deleting a game leaves anything behind.

## Running them

```
QA_BOARD=/path/to/board php tests/logic.php
```

`QA_BOARD` is a phpBB installation with the arcade enabled. The scripts
write to it — they create members, games and scores, and `logic3.php`
closes a season, which empties the highscore lists. **Point them at a test
board, never at a live one.**

`logic4.php` additionally needs `dmzx/ultimatepoints` installed and enabled,
along with the arcade's points settings (`points_enable`,
`aw_arcade_points_enable`, and for the jackpot `aw_arcade_jackpot_enable`).
Without them it will report failures that are not failures.

`extcheck.php` is the exception: it needs no board at all. It loads
`core/unpacker.php` directly and asks the upload filter what it makes of the
file names that the common game engines produce.

## What each one covers

| Script | What it checks |
| :--- | :--- |
| `logic.php` | Scoring and ranking: order of a highscore list, ties, low-score games, decimals, rejection of zero and negative scores, the binding of a score to a play session, all four duel outcomes and their expiry, tournament standings |
| `logic2.php` | The statistics page, and what deletion leaves behind — a game with a row in every referencing table, and a member with duels |
| `logic3.php` | Closing a season: record counts and their order, who gets which certificate, what `$reset` empties and what it does not |
| `logic4.php` | Money: balances, rounding in both directions, the three-level value cascade, charging and refusing, round rewards, the jackpot, the season payout |
| `extcheck.php` | What the upload filter accepts of Unity, Godot, GameMaker, Phaser, Cocos and Flash file names |

## Reading the output

Every check prints one line, and the script ends with a count. A failing
line names what was expected and what arrived, which is usually enough to
tell a broken expectation from a broken arcade — and in this project's
history it has more often been the former. A test that fails is a claim
about the arcade, not a verdict: check the claim before changing the code.
