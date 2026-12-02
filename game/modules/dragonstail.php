<?php

declare(strict_types=1);

/**
 * Tickling the Dragon's Tail: Los Alamos, 21 May 1946.
 * Two beryllium half-shells around a plutonium core, held apart by a
 * screwdriver. A short event: choose the tool, choose how close to go.
 * If it goes critical, the last choices decide how many others you save.
 * Sources: Atomic Heritage Foundation, APS News, Los Alamos accounts via
 * the National Park Service, Smithsonian.
 */

require_once __DIR__ . '/nuclear/engine.php';

function dragonstail_getmoduleinfo(): array
{
    return nuclear_moduleinfo("Tickling the Dragon's Tail (Los Alamos)", ['danger' => 3, 'chance' => 30]);
}

function dragonstail_install(): bool
{
    return nuclear_install('dragonstail');
}

function dragonstail_uninstall(): bool
{
    return true;
}

function dragonstail_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function dragonstail_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(dragonstail_event(), $link);
}

function dragonstail_run(): void
{
    nuclear_debrief(dragonstail_event());
}

function dragonstail_event(): array
{
    return [
        'module' => 'dragonstail',
        'hook' => [
            'text' => "Among the trees stands a plain wooden hut in the desert sun, which is odd, because this is a forest. From inside comes a steady `&click... click... click`7, like a very patient woodpecker.`n`nA sign on the door says: `\$CRITICAL ASSEMBLY. KEEP OUT.`7 Underneath, someone has written in pencil: \"`&Tickling the dragon's tail, 2 pm. All welcome!`7\"",
            'follow' => 'Go in. You like dragons.',
            'leave' => 'Leave dragons alone',
            'fled' => "You decide that any dragon that needs tickling can tickle itself. As a veteran dragon hunter, you know one thing above all: never poke the tail.",
        ],
        'enter' => "Inside, seven people in shirtsleeves stand round a small table. On it sits a shiny half-sphere of beryllium, and inside it, a grey metal ball the size of a grapefruit: a bomb core, the one they call the `\$demon core`7. Someone gives you a badge: `&LOS ALAMOS, CRITICAL ASSEMBLY GROUP`7.`n`n\"`&You're doing the demonstration,`7\" they say. \"`&Lower the top shell over the core, slowly, and watch the counter. Not too close.`7\"",
        'stages' => [
            1 => [
                'time' => 'Los Alamos, 21 May 1946, afternoon',
                'scene' => "The top shell must never touch the bottom one. The procedure says to use spacers that keep the two halves apart. They're fiddly and slow. Lying on the table is a long flat-head screwdriver, already famous for this job. The room is waiting.",
                'history' => "Louis Slotin, a highly experienced physicist, held the top shell with his left thumb in a hole on top, and kept the gap open with a flat-head screwdriver in his right hand. He had done it many times before.",
                'options' => [
                    ['Use the spacers, however slow', 0, false, "You fit the spacers, one by one. Somebody yawns. Somebody looks at their watch. The two halves physically cannot meet. You can feel your heartbeat slow down."],
                    ['The screwdriver, like always', 2, true, "You wedge the screwdriver under the edge of the shell. It's a good screwdriver. It's done this many times. It doesn't know it's holding back a nuclear reaction."],
                    ['Hold the gap with your fingers', 3, false, "You decide your fingers are more precise than any screwdriver. Your fingers are also, it turns out, sweatier."],
                ],
            ],
            2 => [
                'time' => 'Los Alamos, a minute later',
                'scene' => "The counter clicks faster, then faster. The core is close to critical: the closer the shells, the more neutrons bounce back into it. A little closer would give better numbers. Your colleagues lean in.",
                'history' => "The experiment depended on keeping the gap just open while bringing the shells as close as possible. In the earlier accident in August 1945, Harry Daghlian, working late, had dropped a reflector brick onto a core and gone critical.",
                'options' => [
                    ['That\'s enough. Stop here.', 0, false, "You lift the shell away and write down the numbers you have. They are slightly less impressive than they could have been. Everyone in the room will live to complain about it.", 'saved'],
                    ['Just a little closer...', 2, true, "You ease the shell down a little further. The clicks merge into a steady buzz. Your right hand is tired. The screwdriver is very slightly damp."],
                    ['Close it for one second, for science', 3, false, "You decide to close it for just one second, for science. Science would like to point out it never asked for that."],
                ],
            ],
        ],
        'gate' => [
            'label' => 'Hold it steady...',
            'time' => 'Los Alamos, the next second',
            'text' => "You hold your breath. The buzz of the counter fills the hut.",
            'safe' => "The spacers hold. The shells never touch. You get your measurements, lift the top shell away, and the counter calms down to a slow, sleepy click. The dragon stays asleep.",
            'fail' => "The screwdriver slips. The shell drops shut.`n`n`#A blue flash`7 fills the room, and a wave of heat washes over your hands. The counter screams. Everyone in the room knows exactly what just happened.",
            'buttons' => [
                ['Flick the top shell off', "Without thinking, you knock the top shell off with your hand. It clatters onto the floor, and the reaction stops. Your hand took the worst of it. The others took much less.", 1, true],
                ['Freeze', "You freeze. A second goes by, then another, before someone else knocks the shell away. Every second counted.", 0],
                ['Dive under the table', "You dive under the table, which is made of wood, and is no help against neutrons whatsoever.", 0],
            ],
        ],
        'disaster' => [
            'time' => 'Los Alamos, 21 May 1946',
            'text' => "`7The room is quiet. Your hand is tingling, and there is a sour taste in your mouth. You have had a lethal dose, and you know it.",
        ],
        'after' => [
            1 => [
                'scene' => "Your colleagues are pale and shaking. Doctors will want to know how much radiation each of them received.",
                'history' => "Slotin had everyone mark where they had been standing, so their doses could be worked out. He died nine days later. The others in the room survived the immediate exposure.",
                'options' => [
                    ['Mark where everyone stood', 1, true, "You chalk everybody's position on the floor so the doctors can work out their doses. It is a calm, careful thing to do. It may be the most important experiment you ever ran."],
                    ['Blame the screwdriver', 0, false, "You blame the screwdriver. The screwdriver, as always, says nothing."],
                    ['Run outside and keep running', 0, false, "You run outside. The desert is enormous, and you cannot outrun what is already in you."],
                ],
            ],
        ],
        'win' => [
            'banner' => 'THE DRAGON SLEEPS.',
            'text' => "Nobody remembers the afternoon the demonstration went perfectly. You go home for dinner, which is exactly what everyone in that hut should have been able to do.",
            'loot' => "In the hut you find %s and %s, left by a physicist who lost a bet about you.",
            'size' => 0.6,
            'news' => [
                "`@%s`2 tickled the dragon's tail at `&Los Alamos`2 and walked away. `#The screwdriver has been retired.",
                "`@%s`2 used the spacers at `&Los Alamos`2 like the procedure said. `^Boring. Perfect.",
            ],
        ],
        'lose' => [
            'type' => 'death',
            'text' => "`\$Nine days later, the forest gets you back.`n`n`bYOU ARE DEAD.`b",
            'grade' => [
                "You had no time to think, and the others paid for it.",
                "You did one thing right in the worst second of your life.",
                "You knocked the shell away and made sure the others were looked after. They lived because of you. You keep your gold.",
            ],
            'news' => [
                "`\$%s`7 tickled the `&dragon's tail`7 with a screwdriver. `\$The dragon woke up.",
                "`\$%s`7 tickled the `&dragon's tail`7 at Los Alamos. It ended in a blue flash.",
                "`\$%s`7 woke the `&demon core`7 but shielded everyone else in the room. `@A hero.",
            ],
        ],
        'debrief' => [
            'intro' => 'You were made up. The hut, the core and the screwdriver were real.',
            'disaster' => "On 21 May 1946 Louis Slotin's screwdriver slipped, the two shells closed and the core went critical. He knocked the top shell off with his hand, which stopped the reaction. He died nine days later. The same core had killed Harry Daghlian the year before. After Slotin's death, Los Alamos stopped doing these experiments by hand and moved to remote control, and the core was melted down and its plutonium used again.",
            'closing' => "Richard Feynman called these experiments \"tickling the tail of a sleeping dragon\". In memory of Harry Daghlian and Louis Slotin.",
        ],
    ];
}
