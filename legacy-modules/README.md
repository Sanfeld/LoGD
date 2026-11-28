# Old DragonPrime modules for NB-Core on PHP 8

Your old `modules` folder, fixed so it runs on this game (NB-Core 2.0.9, PHP 8.4,
MariaDB 11.4). It has **614 modules** with their images, shared libraries and
a new helper module. `MODULES.csv` lists every module with its install result
and any notes.

## How it was tested

The fixed modules were run against a real test copy of the game (NB-Core, PHP
8.3, MariaDB):

* **Installing:** every module's install routine ran against the database.
  * 593 installed cleanly.
  * 18 installed but don't report success. Those modules forgot `return true;`,
    which is harmless.
  * 3 did not install (see "Not working" below).
* **Playing:** with all modules active at once, a script opened about 1,375
  pages:
  * the main game pages: village, forest, inn, gardens, bank, shops, new day
    and so on;
  * every module's own pages, two levels deep;
  * every random event (forest, village, inn, graveyard, travel), triggered on
    purpose.

  At the end, none of those pages ended in a PHP error.

That covers a lot, but not everything. A random walk can't reach every branch of
600 modules (a rare outcome, a fight at a specific level). If a page breaks
while you play, the error page shows the file and line: send it to me.

## What was changed

All changes were made automatically, using PHP's own tokenizer so text in
strings is never touched. Each kind of change was then tested:

| Problem in PHP 8 / NB-Core | Fix | Scale |
|---|---|---|
| `<?` short tags (code shown as text) | changed to `<?php` | 96 files |
| `$string{0}` offsets | changed to `$string[0]` | 50 places |
| `each()`, `ereg()`, `split()`, `mysql_*()` no longer exist | re-created in `modules\lib\legacy_compat.php` | about 100 places |
| `"" + 1` is a fatal error (PHP 7 used 0) | values in arithmetic pass through `legacy_num()`, which gives PHP 7's result | 13,940 operands |
| NB-Core's typed module API (`get_module_pref('x', false)`, incrementing an empty pref) | calls go through `legacy_*` wrappers that accept the old arguments | 22,081 calls |
| Unquoted words (`$session[user]`, `case forest:`, `array(a,b,c)`) are fatal | quoted, as PHP 7 did implicitly | about 6,640 places |
| `implode($array, ",")` argument order | swapped | 17 places |
| `TYPE=MyISAM` in CREATE TABLE | `ENGINE=MyISAM` | 9 files |
| Files in Windows-1252 shown as `�` | converted to UTF-8 | 31 files |
| Constants defined twice (warnings) | `defined() \|\| define()` | 43 places |
| Shared libraries expected in the game's own `lib\` folder | kept in `modules\lib\`, includes updated | 283 includes |
| Missing `lib/donator.php` | small replacement written | used by 26 modules |
| Inventory library older than the Inventory 2.0 module | updated to the 2.0 functions | 65 files depend on it |

On top of the automatic changes, about 30 individual bugs were fixed by hand.
They're listed in the notes column of `MODULES.csv`.

**Not copied:**

* **NB-Core's own versions:** `charrestore`, `cities`, `darkhorse`, `expbar`,
  `fairy`, `healthbar`, `lovers`, `namecolor`, the six `race*` and four
  `specialty*` modules, `titlechange` and `tutor`. NB-Core ships newer versions
  of these, which stay.
* **`clanranks`:** NB-Core has clan ranks built in. This version also replaced
  core files.
* **`filecheck`:** it checks the files of the old LoGD core.
* **Stray duplicates and backups:** the `* original` folders, `academybackup`,
  and `.bak` / `.orig` files.

## Installing

1. Copy this folder to the server, for example `C:\Install\legacy-modules`.
2. Open **PowerShell as Administrator** and run:

   ```powershell
   cd C:\Install\legacy-modules
   Set-ExecutionPolicy -Scope Process Bypass
   .\Install-LegacyModules.ps1 -InstallAll
   ```

The script does the following, in order:

1. Backs up the current modules folder to `C:\inetpub\lotgd\data\private\backups\`.
2. Copies the modules into the game. NB-Core's own modules are never touched.
3. Loads `legacy_compat.php` before every page (and for `cron.php`), through the
   PHP prepend file that `Setup-LoGD.ps1` created.
4. Sets MariaDB to the relaxed SQL mode old LoGD was written for, and restarts
   MariaDB. In strict mode, old modules fail on things like writing `""` into a
   number column or charm going below 0. Use `-KeepStrictSql` to skip this.
5. Installs and activates `legacycompat`, the helper module.
6. With `-InstallAll`, installs every module (without activating any) and writes
   the results to `install-results-<date>.txt`.

## Choosing what to activate

Installing doesn't change the game. A module only does something once it's
**active**. You can activate modules in either of these ways:

* **In the game:** go to **Superuser → Manage Modules**, open a category and
  activate what you want.
* **From PowerShell:** anything a module requires is activated with it.

  ```powershell
  .\Install-LegacyModules.ps1 -SkipCopy -Activate dwellings,inventory,drinks,alignment
  ```

A few tips:

* **Start small** and add a category at a time. Activating everything at once
  works (that's how it was tested), but you'll get a very busy village.
* **Don't activate `serversuspend`** unless you want to close the game for
  maintenance. While it's active, only admins can play.
* **"Not Releasable"** (32 modules) is the category the original authors gave to
  server-specific modules. They work, but they may mention another server's
  names or staff.

## Not working

| Module | Why |
|---|---|
| `dwellings_antiplunder` | Needs `dwellings_plunder` 1.02 or newer; this collection has 1.0. |
| `dwellingstats` | Needs `dwellings_pvp` 1.022; this collection has 1.1, which the game counts as older. |
| `forestcrawlers` | Needs `oceanquest` 5.22 or newer; this collection has 5.02. |

If you find newer versions of those three, send them to me.

## Undoing it

* **Deactivate or uninstall a module:** use Superuser → Manage Modules.
* **Get the old modules folder back:** unzip the backup from
  `C:\inetpub\lotgd\data\private\backups\` into `C:\inetpub\lotgd\game\modules`.
* **Turn off the compatibility library:** delete the block marked
  `legacy-modules` at the end of `C:\inetpub\lotgd\data\cloudflare-real-ip.php`.
  Do that only once no old modules are active.
