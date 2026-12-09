# Changelog

Each version here is published as a GitHub release when `VERSION` changes on
`master`. The server's LoGD Updater installs it from the game's
**Superuser Grotto → Game updates** page.

## 2026.12.31

- **New module: Revenge** (install it under Manage Modules, category PVP). Killed in your sleep? For 48 hours you get a **Revenge on …** link in the village: one fight against your killer wherever they sleep and whatever their level, with their defence 15% down. Win and you get extra experience (20 per level of the killer) and the news says you took revenge; either way the chance is used up, and a revenge kill gives no revenge back. It uses one of the day's player fights, and the killer must not be online. All of it can be changed under the module's settings.

## 2026.12.30

- **Fixed: "your navs are corrupted" when logging in after quitting to the fields and being killed there.** Since 2026.12.29 the login emptied the stored links, so the trip to the village (and on to the Shades) was refused. The stored links are kept again.
- **Fixed: a master could be fought again after logging back in**, with no new day and without the experience. The login sends you back to your last page, and when that was the master fight, the beaten master was still stored and the fight started over. A finished master fight is now cleared, an old fight link says the fight is over, and quitting no longer stores fight pages as the place to return to.

## 2026.12.29

- **Fixed: logging in when a new day had started ended on a "your navs are corrupted" page** (and a dead character could not get out of the shades). The login saved the account through a copy the database layer had already let go of, so the save was silently lost. Logging in now goes straight to the New Day, which brings a dead character back as before.

## 2026.12.28

- **A faster server.** On its next run the updater applies these once (players see a few seconds' pause while the game restarts):
  - **The game stays warm.** The IIS app pool is always running and no longer shuts down after 20 quiet minutes; PHP's workers stay up for a quiet day instead of 5 minutes; and the pool's routine restart moves from every 29 hours to 04:30. Before, the first player after a quiet spell waited while PHP started and compiled the whole game again.
  - **OPcache also keeps compiled code on disk** (`data\opcache`), so even after a restart or an update the game does not start cold.
  - **IIS warms the game up itself** after every start: the updater installs Windows Server's **Application Initialization** feature and has IIS load the home page, so no player is the first.
  - **The game's own data cache is on** (settings, module hooks and similar lookups are kept in `data\cache` instead of read from the database on every page).
- New setups get all of this straight away.

## 2026.12.27

- **A smoother new day.**
  - **Logging in when a new day has started goes straight to the New Day page**, instead of first showing the page you were on and jumping to New Day on your first click. (Continue then takes you on as before.)
  - **The daily work no longer slows down the first player of each game day.** The server's maintenance task started `cron.php` without saying what to do, so it did nothing, and the cleanup and daily runs happened on a player's page load (with a table locked). The updater now repairs the task to run `cron.php 31` every 5 minutes; `cron.php` does the daily work once per game day, on time, and from then on players never wait for it. New setups get the right task straight away.

## 2026.12.26

- **Player List.** New module **Player List** (Manage Modules → Administrative) adds a page under **Superuser Grotto → Editors**: every account with when it was created and when it was last online (with "3 hours ago" style times), whether it is online, dead, staff or locked, and its level, dragon kills, race, specialty, gold (in hand and in the bank), gems, location and clan. Search it, sort it by any column, and tap a name to open the player in the User Editor. Each player is a card, so it reads well on a phone.

## 2026.12.25

- **A link to The Dismantling of OKG.** New module **Link to The
  Dismantling of OKG** (Manage Modules → General) shows a card on the login
  page (with a short description of the game) and in the village (shorter),
  with a button that opens okg.sanfeld.com in a new tab. The address, and
  where the card shows, can be changed in the module's settings.

## 2026.12.24

- **Fixed: a "DataTables warning" pop-up on Manage Modules** when a list was empty (for example after cleaning up, with no uninstalled modules left). An empty list now just says "No modules here."

## 2026.12.23

- **Login box: the emblem sits inside the box.** It stuck out over the top
  edge and could cover the end of the text above the login form.

## 2026.12.22

- **The Navigation section always comes first.** The alphabetical sorting of the Grotto menus also sorted the "Navigation" section (Return to the Grotto, back to the village) in among the categories, under N. It now always stays at the top, on every page and with any menu sorting.

## 2026.12.21

- **No more getting stuck on staff pages on a computer.** On Manage Modules and the other Grotto pages, the desktop menu listed every module category first and put "Return to the Grotto" and the way back to the village at the very bottom. They are now at the top of the menu (and of the pull-out menu).

## 2026.12.20

- **Fixed: a library file missing from the releases.** Two data files of
  `symfony/string` (used when the database update prints its progress) were
  left out by a `.gitignore` rule meant for the game's own data folder. A
  server set up from an older install still had them; a new one did not, and
  its database update failed. They are in the release again.

## 2026.12.19

- **Staff pages have a bottom bar on phones.** Manage Modules, the Creature
  Editor, Game Settings and the other Grotto pages showed no buttons, and the
  way back was folded away in the menu. They now show **Grotto**, **Village**
  and **Menu** (the full menu); the Grotto itself shows Village and Menu.

## 2026.12.18

- **Claude connector.** The game can now be added to Claude as a connector,
  so Claude can look after it from any chat: check how the game is doing,
  list, create, change and delete creatures, read and change game and module
  settings, switch modules on and off, look up players, and read the game
  log, the debug log, the news and petitions. Passwords and e-mail addresses
  are never shown.
  - Install **Claude connector (MCP)** in Manage Modules (Administrative),
    then open **Superuser Grotto → Game updates → Claude connector** and
    choose **Switch on**. Copy the address it shows into Claude: Settings →
    Connectors → Add custom connector.
  - The address holds a secret key. **New key** cuts off the old address at
    once; **Look only** lets Claude read but not change anything; **Switch
    off** closes it completely.
  - Every change Claude makes is written to the game log under "claude".

## 2026.12.17

- **Fixed: the Creature Editor only showed level 1 on a phone.** The level
  links were in a folded "Levels" section of the phone menu. The editor now
  shows a row of level buttons above the creatures, each with its number of
  creatures and the current level highlighted.

## 2026.12.16

- **Nuclear creatures.** A new module, **Nuclear creatures** (Manage Modules →
  Forest). Installing it adds 40 creatures to the forest, all editable in the
  Creature Editor:
  - **Two for every level, 1 to 16** (category "Nuclear"), with that level's
    standard strength: from the Tritium Glowmoth and the Lost Summer Intern up
    to the Elephant's Foot and the Demon Core Specter.
  - **Eight that turn up at any level** (category "Any level"): the Radiation
    Protection Officer, the QA Auditor, the Decommissioning Robot and more.
    Now and then (10% of forest fights, a setting) the forest's creature takes
    on one of their names and messages and keeps its own strength, so they fit
    every level. Give any creature the category "Any level" (with "In forest"
    off) and it joins them.
  - Uninstalling removes the ones nobody has edited.

## 2026.12.15

- **Cedrik's drinks are easy to find.** On a phone the drinks were folded
  away in a closed "Drinks" section of the Travel menu, while the bottom bar
  only offered "Bribe", so they looked missing. The bar page now shows them as
  buttons under Cedrik's greeting ("On tap: Ale · 60 gold ..."), on phones
  and computers. They are still in the menu as well.

## 2026.12.14

- **Fixed: saving in the old editors.** Saving a drink in the **Drinks
  Editor** failed with "Application Error ... SQL syntax ... near 'WHERE
  drinkid='1''". The same bug hit the editors of five other converted
  modules: the gift shop, park prizes, mystical shop buffs, party supplies
  and the dwellings editor. They used the old game's `postparse()`, which
  NB-Core changed. They now use `legacy_postparse()` in the compatibility
  library, which works the old way and escapes what is saved.

## 2026.12.13

- **A maintenance page during updates.** While the game updates, players now
  see a Sanfeld maintenance page in the Noir Dragon style ("The realm is being
  updated") instead of a plain white "503 Service Unavailable". It checks the
  game every 10 seconds and takes them back to where they were as soon as the
  update is done.
  - The updater no longer stops the IIS app pool. It switches on a maintenance
    flag (`game\maintenance.on`), and a web.config rule answers every request
    with the page (a real 503, so nothing caches it). At the end it recycles
    the app pool, which causes no outage, and removes the flag, also when the
    update fails and goes back. A flag left by a crashed run is removed on the
    next run.
  - This update already uses it: the new updater brings the page and the rule
    in first.

## 2026.12.12

- **Stay signed in.** A new module, **Stay signed in** (Manage Modules →
  Administrative). Players no longer have to type their name and password in
  the phone app every time.
  - The login form gets a **Stay signed in on this device** box, ticked by
    itself in the installed app.
  - Next time, the login page shows **Continue as …**: one tap. When the app
    is opened, it continues by itself (except straight after quitting).
  - Characters still go to sleep in the fields when they quit or time out, so
    they can still be attacked. Only the typing is skipped.
  - Each device gets a random token, replaced on every use and expiring after
    60 days without use (a setting). An old copy of it no longer works.
  - **Preferences → Signed-in devices** lists the remembered devices, to
    forget one or all. "Not you? Forget this device" is on the login page.
  - Settings: how many days, whether staff accounts may use it, and whether
    the app continues by itself.

## 2026.12.11

- **Game updates are one tap away.** The Superuser Grotto shows a Game updates
  card with the installed version and **Check for updates**, **Update to …**
  (when a new version is out) and **Details**. The same buttons are in their
  own **Game updates** menu, always at the bottom of the Grotto menu.
- **Sorted Grotto menus.** A new module, **Sorted Grotto menus** (Manage
  Modules → Administrative), sorts the menus of the Grotto and every admin page
  (creature editor, player editor, module manager...) alphabetically: the
  headings and the links under them. Its settings can switch either off.
  Players' pages are not changed.
- Menu sorting (also the players' own Preferences option) now ignores
  capitals and puts numbers in order: "Level 2" before "Level 10".

## 2026.12.10

- **Five more nuclear-history forest events**, joining Chernobyl from
  2026.12.9 (which now runs on the same engine, unchanged). Each one puts the
  player in a real control room at a real moment, with the real decisions, in
  dark-humour style and with the options in a different order each time. Each is realistic:
  the disaster can only be prevented in time, and once too many risky choices
  have been made it happens whatever the player presses.
  - **The Sirens of Unit 4** (Chernobyl, 1986): the turbine test, from 2026.12.9.
  - **The Light That Lied** (Three Mile Island, 1979): the relief valve whose
    lamp said "closed". Losing doesn't kill (nobody died), but it costs all
    your gold and the rest of the day's forest fights.
  - **Twenty Minutes in the Dark** (Forsmark, 2006): the voltage spike and
    the two silent diesels, then how honestly to report it.
  - **The Wool in the Water** (Barsebäck, 1992): insulation in the
    emergency cooling strainers.
  - **The Wall Was Too Low** (Fukushima Daiichi, 2008–2011): decided years
    before the wave, then the condenser, venting and the seawater order.
  - **Tickling the Dragon's Tail** (Los Alamos, 1946): the demon core and
    the screwdriver. Short.

  Preventing it gives permanent extra max hit points (double for a perfect
  run), gems, gold, experience and the Daily News. A disaster kills (except
  Three Mile Island); the last choices decide how much you lose and what the
  news says. **"What really happened?"** compares each choice with history.
  They appear from level 3, and each at most once per game day. Activate
  them under **Manage Modules → Forest Specials**; each has settings for how
  often it appears, the lowest level and how much risk it tolerates.
  - **Nuclear events: daily limit** (also under Forest Specials) sets how
    many of them a player can get per game day: 1 by default, 0 turns them
    all off. Events added later count towards the same limit.
- **Creature Editor on a phone.** The creature list is now a set of cards
  (on a computer too), and every settings form in the game (creatures,
  mounts, module settings) puts the label above a full-width field on a phone.

## 2026.12.9

- **New forest event: The Sirens of Unit 4.** Sirens wail through the trees;
  follow them and it is 25 April 1986, and you are the shift supervisor at
  Chernobyl. Five decisions follow the real ones (the emergency cooling, the
  delay to the night shift, the power drop, the rod margin, the blocked
  trips), in dark-humour style, with the options in a different order each
  time.
  - **Realistic:** the plant can only be saved during the build-up. Reach the
    test after too many risky choices and the reactor goes, whatever you press.
  - **Save it:** permanent extra max hit points (double for a perfect shift),
    4–8 gems, a pile of gold, a big chunk of experience, and the Daily News.
  - **Blow it up:** you die. Three aftermath choices (firefighters,
    evacuating Pripyat, telling Moscow the truth) decide what you lose and
    what the news says.
  - **"What really happened?"** compares each of your choices with 1986.
  - Once per game day, from level 3. Activate it under **Manage Modules →
    Forest Specials**; its settings change how often it appears, the lowest
    level and how many risky choices the reactor tolerates.

## 2026.12.8

- **Only the dragon skins remain.** Noir Dragon and its seven colour versions
  are the game's skins. The older skins (Aurora, Modern, Puritanic, Jade,
  Yarbrough and their variants) are removed: they had no phone buttons, no
  app install and no swipe handling. A player who had one of them now gets
  Noir Dragon, which is also the game's built-in default.
- **The updater can remove files** a new version no longer has
  (`updater/removed-files.txt`), so those skins disappear from the server too.
- **Fix: Preferences crashed** ("explode(): Argument #2 must be of type
  string, array given") when an old module with array-style preferences was
  active.

## 2026.12.7

- **Install the app from the game.** The login page and the village show a
  "Play Green Dragon as an app" card when the game isn't installed yet:
  - **Chrome, Edge, Samsung Internet** (Android and computers): an
    **Install** button that opens the browser's own install question;
  - **iPhone / iPad:** the three steps (Share → Add to Home Screen → Add);
  - **Firefox on Android:** menu → Install.

  "Not now" hides it for 30 days, and it is never shown inside the installed
  app. **Install the app** is also at the bottom of the Travel menu.

## 2026.12.6

- **Swipe back on phones.** The Android back gesture (or back button) now
  fits the game instead of going to an old page and an error:
  - with a menu or panel open (Travel, Character, Skills), it closes it;
  - in a shop, the healer, the bank, the inn, the forest and so on, it goes
    back the way the page offers (Village, Forest, Back);
  - in the village, the Shades or a fight, it shows "Swipe back again to
    leave the game", and a second swipe closes the app.
- Taps no longer add to the phone's back history, so leaving the app is
  always one or two swipes, not one per page visited.

## 2026.12.5

- **Fix: "Whoops, your navigation is broken" in the phone app.** The game's
  redirects guessed https only when the server port is 443. Behind the
  Cloudflare Tunnel IIS uses port 8443, so redirects pointed to `http://`,
  which the installed phone app treats as outside the app: the redirect never
  happened and players were left on the "navigation is broken" page (after a
  new day, dying, and many module actions). Redirects now send just the path,
  so the browser stays on the same https address.

## 2026.12.4

- **Seven new colour versions of Noir Dragon**, each its own skin in
  **Preferences → Skin**: Crimson (red), Amethyst (purple), Sandstone (tan),
  Bloodmoon (dark red), Shadow (silver on black), Frost (ice blue) and
  Ember (orange). Same layout, phone buttons and Travel menu, each with its
  own coloured dragon eye.
- Noir Dragon's colours are now settings, so the colour versions share all
  of its code and every future improvement reaches them too.

## 2026.12.3

- **Updater fix: database step.** Updates failed at "Updating the database"
  with an empty error, and were put back. The game's `bin\doctrine` helper
  needs `passthru()`, which the server's hardened PHP settings switch off,
  and PHP showed no error because error display is off. The updater now runs
  Doctrine's own command directly, which needs no disabled functions, and
  shows the real error text if this step ever fails.
- **The updater updates itself first.** When a release brings a newer updater,
  it replaces itself before installing and then continues. A bug in the
  updater can then no longer block the update that fixes it.

## 2026.12.2

- **Updater fix:** release notes with special characters (such as the ·
  between button names) were garbled a little more every minute, and the
  updater's status file kept growing. The updater now reads its files as
  UTF-8, never lets the notes grow past 4,000 characters, and fetches
  garbled notes again.

## 2026.12.1

- **Game updates from GitHub:** new *Game updates* page in the Superuser
  Grotto. It checks for new versions, installs them with one click
  (with an automatic way back if anything goes wrong), and can update
  nightly (off by default).
- **PvP fix:** a character killed in PvP now stays dead until the next day
  and logs in at the Land of the Shades, without broken navigation.
- **Phone buttons in the Shades:** Graveyard · Haunt · More · News. Log out is
  never offered as a page button.
