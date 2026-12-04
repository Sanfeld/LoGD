<?php

declare(strict_types=1);

/**
 * OKG link: a card on the login page and in the village that tells players
 * about the second game, The Dismantling of OKG, and links to it.
 */

function okglink_getmoduleinfo(): array
{
    return [
        'name' => 'Link to The Dismantling of OKG',
        'version' => '1.0',
        'author' => 'Sanfeld',
        'category' => 'General',
        'download' => '',
        'settings' => [
            'Link to OKG,title',
            'url' => 'Address of the OKG game,text|https://okg.sanfeld.com/',
            'onlogin' => 'Show the card on the login page?,bool|1',
            'invillage' => 'Show the card in the village?,bool|1',
        ],
    ];
}

function okglink_install(): bool
{
    module_addhook('index');
    module_addhook('village-desc');
    return true;
}

function okglink_uninstall(): bool
{
    return true;
}

/** The radiation symbol, drawn in the page (no image to load). */
function okglink_icon(): string
{
    return '<svg class="okglink-card__icon" width="44" height="44" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"> <circle cx="256" cy="256" r="246" fill="#ffcc00" stroke="#111" stroke-width="20"/> <circle cx="256" cy="256" r="40.00" fill="#111"/> <path d="M356.00,429.21 A200.00,200.00 0 0 1 156.00,429.21 L226.00,307.96 A60.00,60.00 0 0 0 286.00,307.96 Z" fill="#111"/> <path d="M56.00,256.00 A200.00,200.00 0 0 1 156.00,82.79 L226.00,204.04 A60.00,60.00 0 0 0 196.00,256.00 Z" fill="#111"/> <path d="M356.00,82.79 A200.00,200.00 0 0 1 456.00,256.00 L316.00,256.00 A60.00,60.00 0 0 0 286.00,204.04 Z" fill="#111"/> </svg>';
}

function okglink_card(bool $short): string
{
    $url = htmlspecialchars((string) get_module_setting('url', 'okglink'), ENT_QUOTES);
    $body = $short
        ? 'Our second game: take apart the reactor O1 piece by piece, survey it, cut it and sort it into the right waste box.'
        : 'Our second game is open at okg.sanfeld.com. Instead of a forest you work in O1, the shut-down reactor at OKG: '
            . 'survey each system for contamination, cut it up with tools from a screwdriver to a plasma cutter, and sort '
            . 'the pieces into the right waste box. Pick a job (Electrician, Radiation Protection, Logistics, Waste or Demolition), '
            . 'sit your HSE courses, and work your way up to the final boss: the O3 outage. Made by people who are taking O1 and O2 apart for real.';
    return "<aside class='okglink-card'>"
        . okglink_icon()
        . "<div class='okglink-card__text'>"
        . "<strong class='okglink-card__title'>New: The Dismantling of OKG</strong>"
        . "<span class='okglink-card__body'>" . htmlspecialchars($body, ENT_QUOTES) . '</span>'
        . "<a class='okglink-card__go' href='$url' target='_blank' rel='noopener'>Play The Dismantling of OKG &rarr;</a>"
        . "<span class='okglink-card__note'>A separate game: make a new character there. Your character here stays as it is.</span>"
        . '</div></aside>';
}

function okglink_dohook(string $hookname, array $args): array
{
    if ($hookname === 'index' && get_module_setting('onlogin')) {
        rawoutput(okglink_card(false));
    } elseif ($hookname === 'village-desc' && get_module_setting('invillage')) {
        rawoutput(okglink_card(true));
    }
    return $args;
}

function okglink_run(): void
{
}
