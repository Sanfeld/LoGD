<?php
/**
 * Legacy module compatibility for PHP 8.
 *
 * PHP 7 reported "Undefined index", "Undefined variable" and similar as
 * notices, which the game hides unless notices are switched on. PHP 8 turned
 * them into warnings, which the game shows to administrators on every page.
 * Old modules produce plenty of them (unset prefs read as arrays, and so on).
 *
 * This module puts a thin filter in front of the game's error handler: those
 * particular messages, when they come from a file under modules/, are handed
 * on as notices again. Everything else - real warnings, errors, anything from
 * the game itself - passes through unchanged.
 */

function legacycompat_getmoduleinfo()
{
    return [
        'name' => 'Legacy Module Compatibility',
        'version' => '1.0',
        'author' => 'Sanfeld',
        'category' => 'Administrative',
        'download' => '',
        'description' => 'Treats PHP 8 "undefined index/variable" warnings from old modules as notices again, as PHP 7 did.',
    ];
}

function legacycompat_install()
{
    module_addhook_priority('everyhit', 1);
    return true;
}

function legacycompat_uninstall()
{
    return true;
}

function legacycompat_dohook($hookname, $args)
{
    if ($hookname === 'everyhit') {
        legacycompat_wrap_error_handler();
    }
    return $args;
}

function legacycompat_wrap_error_handler()
{
    static $installed = false;
    if ($installed) {
        return;
    }
    $installed = true;

    $previous = null;
    $previous = set_error_handler(static function ($errno, $errstr, $errfile = '', $errline = 0) use (&$previous) {
        if ($errno === E_WARNING
            && strpos(str_replace('\\', '/', (string) $errfile), '/modules/') !== false
            && preg_match('/^(Undefined (array key|variable|offset|property|global variable)|Trying to access array offset on|Attempt to read property)/', (string) $errstr)
        ) {
            $errno = E_NOTICE;
        }
        if ($previous === null) {
            return false;
        }
        return $previous($errno, $errstr, $errfile, $errline);
    });
}
