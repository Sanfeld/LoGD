<?php

declare(strict_types=1);

/**
 * Twenty Minutes in the Dark: Forsmark 1, 25 July 2006.
 * A short circuit outside the plant, an overvoltage, two of four backup
 * diesels that don't deliver, half the screens dark. The real crew got it
 * back by hand in about twenty minutes; the player has to do as well, and
 * then decide how honestly to report it. Hush it up and the same fault
 * takes all four diesels next summer (fiction, as the debrief says).
 * Sources: SKI statements (Nord Pool message 52/2006), IAEA INES report via
 * Laka, Swiss HSK report (Feb 2007).
 */

require_once __DIR__ . '/nuclear/engine.php';

function forsmark_getmoduleinfo(): array
{
    return nuclear_moduleinfo('Twenty Minutes in the Dark (Forsmark)', ['danger' => 3]);
}

function forsmark_install(): bool
{
    return nuclear_install('forsmark');
}

function forsmark_uninstall(): bool
{
    return true;
}

function forsmark_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function forsmark_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(forsmark_event(), $link);
}

function forsmark_run(): void
{
    nuclear_debrief(forsmark_event());
}

function forsmark_event(): array
{
    return [
        'module' => 'forsmark',
        'hook' => [
            'text' => "It is a warm summer day, and the forest smells of pine and blueberries. Then every bird goes up at once.`n`nThrough the trees you see a big white building by the sea, and a voice on a loudspeaker says something calm in Swedish. It says it again, slightly less calmly.",
            'follow' => 'Go towards the loudspeaker',
            'leave' => 'Go and pick blueberries instead',
            'fled' => "You pick blueberries until your fingers are purple. Behind you, a loudspeaker says \"`&fika är inställt`7\". You don't speak Swedish, but it sounds serious.",
        ],
        'enter' => "You end up in a calm, carpeted control room where nobody smokes and everybody has a coffee cup with their name on it. Somebody hands you a badge: `&SKIFTCHEF, FORSMARK 1`7. It is just after lunch. The crew look at you with polite Scandinavian expectation.",
        'stages' => [
            1 => [
                'time' => '25 July 2006, just after noon',
                'scene' => "A bang from outside: a short circuit in the switchyard, where a maintenance crew was working. The plant is cut off from the grid, the reactor scrams by itself, and then a voltage spike hits the plant's own power. Half the screens in the room freeze. Some instruments show numbers. Some show nonsense.",
                'history' => "A short circuit during maintenance in the 400 kV switchyard outside the plant cut Forsmark 1 off from the grid. An overvoltage of about 120% tripped two of the four battery-backed power supplies (UPS), and part of the control room lost its displays. The reactor's automatic shutdown worked.",
                'options' => [
                    ['Use the screens that still work', 0, true, "You trust the two divisions that still make sense and follow the procedure from there. The reactor is shut down and the water level is fine, according to the half of the room that is telling the truth."],
                    ['Reboot the frozen computers', 1, false, "You try turning it off and on again. It is an IT classic. The computers think about it for a very long time."],
                    ['Restart: it\'s just a glitch', 2, false, "You propose restarting the reactor, since it's probably a glitch. Your crew look at you the way only a Swede who has just been interrupted during lunch can look at someone."],
                ],
            ],
            2 => [
                'time' => '25 July 2006, a few minutes later',
                'scene' => "Each of the four safety divisions has its own diesel generator. Two are feeding their divisions. The other two are not delivering anything: the same spike knocked out their controls. The automatics are not going to fix this.",
                'history' => "Two of the four emergency diesel generators did not supply power. After about 20 minutes, the operators connected the affected 500 V busbars by hand to the off-site supply, and all systems were working again.",
                'options' => [
                    ['Connect them to off-site power by hand', 0, true, "You send two operators to connect the dead busbars to the off-site supply by hand. About twenty minutes later, every screen in the room wakes up at once, like teenagers on a school morning."],
                    ['Wait for the automatics', 2, false, "You wait for the automatics. The automatics wait for you. A long and very Swedish silence follows."],
                    ['Try to restart the dead diesels', 1, false, "You try restarting the diesels. They would love to help, but their controls are fried. You lose ten minutes and gain a story."],
                ],
            ],
            3 => [
                'time' => '26 July 2006',
                'scene' => "Everything is quiet again. The report to the regulator is due. Your manager suggests a nice, small rating: \"`&Two diesels worked. That's what four are for, isn't it?`7\"",
                'history' => "The event was first rated level 1 on the international scale, because two diesels had worked. When it turned out that the same fault could have stopped all four, it was raised to level 2. The regulator, SKI, called it a serious incident, demanded fixes before restart, and other countries checked their own plants.",
                'options' => [
                    ['Dig for the common cause', 0, false, "You ask the uncomfortable question: why did two fail, and could all four? The answer is \"yes\", and not knowing it would have been far worse than finding it."],
                    ['Rate it small: two worked', 1, true, "You rate it small, because two diesels worked. It is true, and it is not the whole truth. The whole truth arrives later, by itself."],
                    ['Don\'t report it: no harm done', 3, false, "No harm, no report. You file it under \"glitch\". The fault stays exactly where it is, waiting for summer."],
                ],
            ],
        ],
        'gate' => [
            'label' => 'One year later',
            'time' => 'July 2007',
            'text' => "Another summer. Another bang in the switchyard. Another voltage spike.",
            'safe' => "This time the fixed power supplies shrug it off. All four diesels start, all four connect, all the screens stay on, and the crew finish their coffee. Nobody outside the plant ever hears about it.",
            'fail' => "Nobody fixed the fault, so it does what it did last time, only better: `\$all four`7 battery-backed supplies trip, `\$all four`7 diesels fail to deliver, and the control room goes dark.",
            'onward' => 'Find a torch',
        ],
        'disaster' => [
            'time' => 'July 2007, in the dark',
            'text' => "`7With no power for the pumps, the core heats up while the crew read old procedures by torchlight. They get power back eventually. Not soon enough.",
        ],
        'win' => [
            'banner' => 'FORSMARK 1 IS SAFE.',
            'text' => "The best nuclear event is the one that only appears in a regulator's report, in a paragraph nobody reads. Yours is that paragraph.",
            'loot' => "The canteen staff slip you %s, %s and a cinnamon bun as big as your head.",
            'size' => 0.8,
            'news' => [
                "`@%s`2 got the lights back on at `&Forsmark`2 in about twenty minutes. `#Fika was only slightly delayed.",
                "`@%s`2 got the lights back on at `&Forsmark`2 and found the real cause. `^A perfect shift.",
            ],
        ],
        'lose' => [
            'type' => 'death',
            'text' => "`\$Sweden gets its own Chernobyl, and you are standing in it.`n`n`bYOU ARE DEAD.`b",
            'grade' => ["Hiding a near miss turned it into a real one."],
            'news' => ["`\$%s`7 hid a near miss at `&Forsmark`7. `\$It came back.`7 There will be no fika for some time."],
        ],
        'debrief' => [
            'intro' => 'The crew were made up. The fault, the times and the decisions were real, until the last part.',
            'disaster' => "This part is fiction: the real fault was found and fixed. A former Forsmark design chief later said that \"only luck\" had prevented a meltdown, though that view was disputed, and five years later Fukushima showed what losing all power really looks like.",
            'closing' => "The lesson of Forsmark: four identical safety systems can fail for one identical reason. Look for the common cause.",
        ],
    ];
}
