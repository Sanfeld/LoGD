/*
 * Noir Dragon: installable app + phone tab bar.
 * - Registers the service worker so phones offer "Install app" / "Add to Home screen".
 * - The tab bar's Mail button opens the same mail link as the header, and shows
 *   the number of new messages when the mail line contains "<n> new".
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

    document.addEventListener('DOMContentLoaded', function () {
        syncMail();
        var slot = mailSlot();
        if (slot && 'MutationObserver' in window) {
            new MutationObserver(syncMail).observe(slot, { childList: true, subtree: true, characterData: true });
        }
    });
})();
