# LoGD: Legend of the Green Dragon, updated

> *2014: "This will be used for all Legend of the Green Dragon code. The project
> will be for updating all code to the latest and greatest. If it is all new
> code or just updated code is yet to be seen. Lets get this Repo started."*
>
> 2026: it turned out to be both. 🐉

A complete, working Legend of the Green Dragon server for **Windows Server
(IIS, PHP 8.4, MariaDB)**, published safely through a **Cloudflare Tunnel**, with:

* the modern [NB-Core](https://github.com/NB-Core/lotgd) version of the game,
* **Noir Dragon**, a dark glass skin that works as an installable phone app,
* **700+ old DragonPrime modules** fixed to run on PHP 8 and NB-Core,
* scripts that install, harden and maintain all of it.

It runs at **https://lotgd.sanfeld.com**.

## What's where

| Folder / file | What it is |
|---|---|
| [`SETUP.md`](SETUP.md) | Step-by-step install: setup script, web installer, tunnel, lock-down |
| `Setup-LoGD.ps1` | Installs IIS, PHP, MariaDB, the site, the cron task and cloudflared |
| `support/` | `cloudflare-real-ip.php`: gives PHP the player's real IP behind the tunnel |
| `game/` | The game (NB-Core) with the Noir Dragon skin and our fixes, ready to deploy (dependencies included in `vendor/`) |
| `game/templates_twig/noir_dragon/` | The Noir Dragon skin |
| [`legacy-modules/`](legacy-modules/README.md) | The old modules, fixed for PHP 8, plus `Install-LegacyModules.ps1` and the `legacy-modules` command-line tool |
| `tools/Set-LoGDSecurity.ps1` | Turns on HSTS and proxy trust (clears the Admin Recommendations warnings) |
| `tools/Install-PhpMyAdmin.ps1` | Optional: phpMyAdmin on `http://127.0.0.1:8081`, reachable only on the server |
| [`tools/module-fixers/`](tools/module-fixers/README.md) | The scripts that converted the old modules, for converting more |

## Noir Dragon skin

* Dark glass look with emerald and gold accents, Cinzel and Inter fonts.
* **Installable phone app (PWA):** home-screen icon, full screen, offline page.
* **Bottom tab bar** on phones: Travel, Mail, Character, More.
* **Action buttons** above the tab bar that change with the page:
  Fight · Run · ×5 · ×10 · All · Skills in battle (with an HP bar),
  Hunt · Slum · Thrill · Heal in the forest, Heal all and Potions at the healer,
  Buy lists in the shops, Deposit and Withdraw at the bank, and the page's own
  choices everywhere else.
* **Travel menu for phones:** search box, star to pin places to the village
  buttons, and a *Menu layout* switch (fold sections, tiles, your places,
  jump chips, full screen), saved per phone.
* Readable admin pages (Module Manager, editors, tables).

## Fixes in the game itself

* `src/Lotgd/Entity/Account.php`: numbers that old modules store in text
  fields are converted instead of crashing ("Cannot assign int to …").
* `modules/darkhorse.php`: the old man only offers games when a game module
  is active.

If NB-Core is updated, check these two files again.

## Install

See [`SETUP.md`](SETUP.md) for the game, then
[`legacy-modules/README.md`](legacy-modules/README.md) for the old modules.

**Never commit** `dbconnect.php`, `setup-secrets.txt` or anything from the
server's data folder: they hold the database passwords. `.gitignore` keeps
them out.

## License

Legend of the Green Dragon and NB-Core are licensed under
[Creative Commons BY-NC-SA 2.0](game/LICENSE.txt) (non-commercial, share alike),
and so are the changes in this repository. The old modules keep their
authors' own licenses, as stated in each module.
