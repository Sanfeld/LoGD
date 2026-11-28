# Noir Dragon

A dark glass skin for Legend of the Green Dragon (NB-Core): smoked-glass panels over a misty
dark backdrop, dragon-green highlights, gold section headings and a dragon-eye emblem.

* Supports live page updates and the in-page mail/MoTD dialog (`regions` and `overlay`).
* The game's colour codes are retuned so every colour reads well on the dark background.
* Phone layout: "Travel" and "Character" buttons open the navigation and stats as side panels.
* Fonts (Cinzel and Inter, SIL Open Font License) are included in `assets/fonts`, so nothing is
  loaded from other sites.

Colours, blur and corner radius are CSS variables at the top of `assets/style.css`.

## On phones

* A tab bar along the bottom: **Travel** (menu), **Mail** (with a badge for new mail) and
  **Character** (stats). Menu links, buttons and fields are thumb-sized.
* Installable as an app: in Chrome on Android open the menu and choose **Add to Home screen** →
  **Install**; on iPhone use Share → **Add to Home Screen**. It then opens full screen with
  the dragon-eye icon.
* The service worker (`assets/sw.js`) caches nothing of the game; it only shows a friendly
  "out of reach" page when the phone is offline.
