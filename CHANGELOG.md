# Changelog

Each version here is published as a GitHub release when `VERSION` changes on
`master`. The server's LoGD Updater installs it from the game's
**Superuser Grotto → Game updates** page.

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
