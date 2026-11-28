# Module fixer tools

The scripts that turned the old DragonPrime modules in `legacy-modules/` into
code that runs on PHP 8 and NB-Core. Kept so the same can be done to more old
modules later. They work on a **copy** of a modules folder; run them in this
order and read the diff before using the result.

| Script | What it does |
|---|---|
| `fix.php` | Short open tags, `$a{0}` offsets, old `implode()` argument order, lib paths |
| `casefix.php` | `case word:` → `case 'word':` (undefined constants are fatal in PHP 8) |
| `quotekeys.php` | `$array[key]` → `$array['key']` |
| `barewordsfix.php` | Other stray bare words that PHP 8 treats as undefined constants |
| `numwrap.php` | Wraps module prefs/settings used in arithmetic in `legacy_num()` (`"" + 1` is a TypeError in PHP 8) |
| `arith.php` | PHP 7 string arithmetic → `legacy_num()` everywhere else |
| `renameapi.php` | Calls of NB-Core's typed API → the null-safe `legacy_` wrappers in `legacy_compat.php` |
| `check.php` | Static checks: unknown functions, duplicate definitions, too few arguments, removed PHP features |
| `smoke.py` | Clicks through every module page and random event on a **test** install and reports errors |

`casefix.php`, `quotekeys.php` and `barewordsfix.php` take a list of real
constant names as the second argument (one per line) so they leave those
alone. `smoke.py` needs `LOTGD_ADMIN_PASSWORD` set and must never be pointed
at the live game: it activates every module and edits accounts directly.

The modules also need `legacy-modules/modules/lib/legacy_compat.php` loaded
before the game starts; `Install-LegacyModules.ps1` sets that up.
