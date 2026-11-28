<?php
/**
 * Loaded before every request via php.ini auto_prepend_file.
 *
 * Behind Cloudflare Tunnel every request reaches IIS from cloudflared on
 * 127.0.0.1, so without this every player would share one IP address and the
 * game's IP bans and multi-account checks would be useless.
 *
 * The IIS site is bound to 127.0.0.1 only, so the only thing that can reach it
 * is cloudflared on this machine. The CF-Connecting-IP header is therefore only
 * believed when the peer is loopback.
 */
(static function (): void {
    $peer = $_SERVER['REMOTE_ADDR'] ?? '';
    if ($peer !== '127.0.0.1' && $peer !== '::1') {
        return;
    }

    $claimed = trim((string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? ''));
    if ($claimed === '' || filter_var($claimed, FILTER_VALIDATE_IP) === false) {
        return;
    }

    $_SERVER['REMOTE_ADDR'] = $claimed;
    $_SERVER['LOTGD_TUNNEL_PEER'] = $peer;
})();
