/*
 * Noir Dragon: installable app + phone tab bar.
 * - Registers the service worker so phones offer "Install app" / "Add to Home screen".
 * - The tab bar's Mail button opens the same mail link as the header, and shows
 *   the number of new messages when the mail line contains "<n> new".
 * - "Play it as an app" card on the login page and in the village, and an
 *   "Install the app" entry in the Travel menu:
 *     Chrome / Edge / Samsung Internet: an Install button (the browser's own
 *     install question); iPhone/iPad: the Share > Add to Home Screen steps;
 *     Firefox on Android: menu > Install. Never shown inside the installed app.
 */
(function () {
    'use strict';

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker
                .register('/templates_twig/noir_dragon/assets/sw.js', { scope: '/' })
                .catch(function () { /* the game works without it */ });
        });
    }

    function mailSlot() { return document.querySelector('[data-lotgd-slot="mail"]'); }
    function mailLink() { var s = mailSlot(); return s ? s.querySelector('a') : null; }

    function syncMail() {
        var tab = document.querySelector('.nd-tab--mail');
        var slot = mailSlot();
        if (!tab || !slot) { return; }
        tab.hidden = !mailLink();
        var badge = tab.querySelector('.nd-tab__badge');
        var match = (slot.textContent || '').match(/(\d+)\s*new/i);
        var count = match ? parseInt(match[1], 10) : 0;
        badge.textContent = count > 99 ? '99+' : String(count);
        badge.hidden = !(count > 0);
        tab.setAttribute('aria-label', count > 0 ? 'Mail, ' + count + ' new' : 'Mail');
    }

    document.addEventListener('click', function (event) {
        var tab = event.target.closest ? event.target.closest('.nd-tab--mail') : null;
        if (!tab) { return; }
        event.preventDefault();
        var link = mailLink();
        if (link) { link.click(); }
    });


    /* ------------------------------------------------------------------ */
    /* Installing the app                                                  */
    /* ------------------------------------------------------------------ */
    var DISMISS_KEY = 'nd-install-later';
    var deferredPrompt = null;

    function isInstalled() {
        try {
            return window.matchMedia('(display-mode: standalone)').matches ||
                window.matchMedia('(display-mode: fullscreen)').matches || window.navigator.standalone === true;
        } catch (e) { return false; }
    }

    function device() {
        var ua = navigator.userAgent || '';
        var ios = /iPhone|iPad|iPod/.test(ua) || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1);
        return {
            ios: ios,
            iosSafari: ios && !/CriOS|FxiOS|EdgiOS|OPiOS/.test(ua),
            android: /Android/.test(ua),
            firefox: /Firefox|FxiOS/.test(ua)
        };
    }

    /* How this browser installs it: 'prompt', 'ios', 'firefox', or '' (can't, or already done). */
    function installWay() {
        if (isInstalled()) { return ''; }
        if (deferredPrompt) { return 'prompt'; }
        var d = device();
        if (d.ios) { return 'ios'; }
        if (d.android && d.firefox) { return 'firefox'; }
        return '';
    }

    function laterUntil() {
        try { return Number(window.localStorage.getItem(DISMISS_KEY) || 0); } catch (e) { return 0; }
    }

    function later(days) {
        try { window.localStorage.setItem(DISMISS_KEY, String(Date.now() + days * 86400000)); } catch (e) { /* ignore */ }
    }

    var SHARE_ICON = '<svg class="nd-install__glyph" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M8 7l4-4 4 4M6 11H5v10h14V11h-1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    var PLUS_ICON = '<svg class="nd-install__glyph" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
    var DOTS_ICON = '<svg class="nd-install__glyph" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="1.8" fill="currentColor"/><circle cx="12" cy="12" r="1.8" fill="currentColor"/><circle cx="12" cy="19" r="1.8" fill="currentColor"/></svg>';

    function cardHtml(way) {
        var icon = '<img class="nd-install__icon" src="/templates_twig/noir_dragon/assets/icon-192.png" alt="" width="52" height="52">';
        var head = '<div class="nd-install__head">' + icon + '<div><div class="nd-install__title">Play Green Dragon as an app</div>' +
            '<div class="nd-install__text">Its own icon on your home screen, full screen, no browser bar.</div></div></div>';
        if (way === 'prompt') {
            return head + '<div class="nd-install__actions"><button type="button" class="nd-install__go" data-nd-install="go">Install</button>' +
                '<button type="button" class="nd-install__later" data-nd-install="later">Not now</button></div>';
        }
        if (way === 'ios') {
            var where = device().iosSafari ? 'at the bottom of Safari' : 'in your browser (top or bottom bar, or its menu)';
            return head + '<ol class="nd-install__steps">' +
                '<li>Tap ' + SHARE_ICON + ' <b>Share</b> ' + where + '.</li>' +
                '<li>Scroll down and tap ' + PLUS_ICON + ' <b>Add to Home Screen</b>.</li>' +
                '<li>Tap <b>Add</b>. Then open the game from its new icon.</li></ol>' +
                '<div class="nd-install__actions"><button type="button" class="nd-install__later" data-nd-install="later">Got it</button></div>';
        }
        return head + '<ol class="nd-install__steps">' +
            '<li>Tap ' + DOTS_ICON + ' the <b>menu</b> in Firefox.</li>' +
            '<li>Tap <b>Install</b> (or <b>Add to Home screen</b>).</li></ol>' +
            '<div class="nd-install__actions"><button type="button" class="nd-install__later" data-nd-install="later">Got it</button></div>';
    }

    /* The card at the top of the login page and the village. */
    function showCard(force) {
        var way = installWay();
        var old = document.getElementById('ndInstall');
        if (!way) { if (old) { old.remove(); } return; }
        if (!force && Date.now() < laterUntil()) { return; }
        var page = (window.location.pathname.split('/').pop() || 'index.php').toLowerCase();
        if (!force && !/^(|index\.php|home\.php|village\.php)$/.test(page)) { return; }
        var content = document.querySelector('[data-lotgd-region="content"]') || document.querySelector('main');
        if (!content) { return; }
        var card = old || document.createElement('section');
        card.id = 'ndInstall';
        card.className = 'nd-install';
        card.setAttribute('aria-label', 'Install the app');
        card.innerHTML = cardHtml(way);
        if (!old) { content.insertBefore(card, content.firstChild); }
        if (force) { card.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    }

    /* An entry at the bottom of the Travel menu, whenever installing is possible. */
    function menuEntry() {
        var body = document.querySelector('#leftSidebar .offcanvas-body');
        if (!body) { return; }
        var btn = body.querySelector('.nd-install-entry');
        if (!installWay()) { if (btn) { btn.remove(); } return; }
        if (btn) { return; }
        btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'nd-install-entry';
        btn.innerHTML = PLUS_ICON + '<span>Install the app</span>';
        btn.addEventListener('click', function () {
            if (deferredPrompt) { runPrompt(); return; }
            var side = document.getElementById('leftSidebar');
            if (side && window.bootstrap) { window.bootstrap.Offcanvas.getOrCreateInstance(side).hide(); }
            showCard(true);
        });
        body.appendChild(btn);
    }

    function runPrompt() {
        var ev = deferredPrompt;
        if (!ev) { return; }
        deferredPrompt = null;   /* a prompt can be used once */
        ev.prompt();
        ev.userChoice.then(function (choice) {
            if (choice && choice.outcome === 'accepted') {
                var card = document.getElementById('ndInstall');
                if (card) { card.remove(); }
            } else {
                later(30);
            }
            refreshInstall();
        }, function () { refreshInstall(); });
    }

    function refreshInstall() {
        showCard(false);
        menuEntry();
    }

    /* The browser says the game can be installed: keep its question for our button. */
    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        deferredPrompt = event;
        if (document.readyState !== 'loading') { refreshInstall(); }
    });

    window.addEventListener('appinstalled', function () {
        deferredPrompt = null;
        later(3650);
        refreshInstall();
    });

    document.addEventListener('click', function (event) {
        var b = event.target.closest ? event.target.closest('[data-nd-install]') : null;
        if (!b) { return; }
        event.preventDefault();
        if (b.getAttribute('data-nd-install') === 'go') { runPrompt(); return; }
        later(30);
        var card = document.getElementById('ndInstall');
        if (card) { card.remove(); }
    });

    document.addEventListener('DOMContentLoaded', function () {
        refreshInstall();
        syncMail();
        var slot = mailSlot();
        if (slot && 'MutationObserver' in window) {
            new MutationObserver(syncMail).observe(slot, { childList: true, subtree: true, characterData: true });
        }
    });
})();
