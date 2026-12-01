# LoGD Updater: game updates from GitHub

Every new version of the game is published here as a **GitHub release**. The
server installs it when an admin taps **Update** in the game, under
**Superuser Grotto → Mechanics → Game updates**. It can also update nightly,
which is **off** until you turn it on.

## How it fits together

```
GitHub: VERSION changes on master
  └─ workflow "Release": checks the PowerShell (Windows PowerShell 5.1) and PHP,
     builds lotgd-<version>.zip + .sha256, publishes release v<version>

Server: "LoGD Updater" task (SYSTEM, every minute; most runs do nothing)
  ├─ every 6 h, or when asked: asks GitHub for the latest release
  ├─ writes data\update\status.json  ──▶  the game's "Game updates" page reads it
  └─ reads  data\update\request-*.json ◀── the page leaves a request when you tap a button
```

The game never changes its own files: after lock-down they're read-only for
the web server. The page can only *ask*. The only things it can ask for are
check, update to the latest release, go back one version, and nightly
updates on or off. The updater only installs releases from this repository,
and only when their checksum matches.

## What "Update" does

1. **Download:** fetches `lotgd-<version>.zip` from the release and checks its
   SHA-256. If it doesn't match, nothing is changed.
2. **Back up:** copies the current game to `data\private\update-previous`,
   which only Administrators and SYSTEM can read.
3. **Install:** stops the game, then copies the new files over it.
   * The server's own files are never touched: `dbconnect.php`, the
     installer and logs.
   * Old modules are only updated where they are already installed, and
     never over a module the game itself includes.
4. **Finish:** runs the database migrations, clears the caches and starts the
   game. Players see it unavailable for about a minute.
5. **Check:** loads the home page. If the game doesn't answer normally, the
   updater **puts the old files back by itself** and reports what went wrong.

**Go back** on the page restores the previous version's files, one step back.
**Nightly updates** install a new release between 03:00 and 05:00. A version
that failed once is not tried again automatically.

Everything is logged to `data\private\updater.log`. The last 20 events are
also shown on the page.

## One-time setup on the server

In PowerShell as Administrator, from a copy of this repository (for example
`C:\Install\LoGD`):

```powershell
Set-ExecutionPolicy -Scope Process Bypass -Force
C:\Install\LoGD\updater\Install-LoGDUpdater.ps1
```

It:

* copies `Update-LoGD.ps1` to `C:\inetpub\lotgd\updater`, where only
  Administrators and SYSTEM can reach it;
* creates `data\update`, the only folder the game and the updater share;
* creates the **LoGD Updater** scheduled task;
* installs and activates the **Game updates (GitHub)** module;
* runs a first check.

The repository is public, so no GitHub token is needed.

The first update brings a server that was set up by hand onto the release.
From then on the page shows the installed version.

## Publishing a new version

1. Change the game, the skin or the modules on a branch and merge it.
2. Add a `## <version>` section to `CHANGELOG.md`. Those lines become the
   release notes shown on the Game updates page.
3. Change `VERSION`, for example `2026.12.2`, and merge to `master`.

The **Release** workflow checks everything and publishes the release. The
server sees it within 6 hours, or at once with **Check for updates now**.
