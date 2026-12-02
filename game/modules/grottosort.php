<?php

declare(strict_types=1);

/**
 * Sorted Grotto menus: on the Superuser Grotto and every admin page that
 * links back to it (creature editor, player editor, module manager...), the
 * menu headings, sub-headings and links are sorted alphabetically.
 *
 * Players' own pages are left alone; anyone can still sort those for
 * themselves under Preferences.
 */

use Lotgd\Nav;
use Lotgd\Util\ScriptName;

function grottosort_getmoduleinfo(): array
{
    return [
        'name' => 'Sorted Grotto menus',
        'version' => '1.0',
        'author' => 'Sanfeld',
        'category' => 'Administrative',
        'download' => '',
        'settings' => [
            'Sorted Grotto menus,title',
            'headings' => 'Sort the menu headings,bool|1',
            'links' => 'Sort the links (and sub-headings) under each heading,bool|1',
        ],
    ];
}

function grottosort_install(): bool
{
    module_addhook('everyfooter');
    return true;
}

function grottosort_uninstall(): bool
{
    return true;
}

/** Is this the Grotto, or a page with a "Return to the Grotto" link? */
function grottosort_is_grotto(): bool
{
    if (ScriptName::current() === 'superuser') {
        return true;
    }
    foreach (Nav::getSections() as $section) {
        $items = $section->getItems();
        foreach ($section->getSubSections() as $sub) {
            $items = array_merge($items, $sub->getItems());
        }
        foreach ($items as $item) {
            // Every page of a superuser has a "Superuser Grotto" link, even
            // the village; only admin pages have "Return to the Grotto".
            $text = is_array($item->text) ? (string) ($item->text[0] ?? '') : (string) $item->text;
            if (is_string($item->link) && preg_match('/^superuser\.php(\?|$)/', $item->link)
                && stripos($text, 'Return to the Grotto') !== false) {
                return true;
            }
        }
    }
    return false;
}

function grottosort_dohook(string $hookname, array $args): array
{
    global $session;
    if ($hookname !== 'everyfooter' || empty($session['user']['loggedin']) || empty($session['user']['superuser'])) {
        return $args;
    }
    $headings = (bool) get_module_setting('headings');
    $links = (bool) get_module_setting('links');
    if (($headings || $links) && grottosort_is_grotto()) {
        Nav::navSort($headings ? 'asc' : 'off', $links ? 'asc' : 'off', $links ? 'asc' : 'off');
    }
    return $args;
}
