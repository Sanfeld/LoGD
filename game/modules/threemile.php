<?php

declare(strict_types=1);

/**
 * The Light That Lied: Three Mile Island Unit 2, 28 March 1979.
 * A relief valve sticks open while its lamp says "closed". Find it early,
 * keep the emergency water on and keep the pumps running, and the core
 * stays covered. Lose and nobody dies (nobody did), but your career melts.
 * Sources: US NRC backgrounder and IE Bulletin 79-05A, World Nuclear Association.
 */

require_once __DIR__ . '/nuclear/engine.php';

function threemile_getmoduleinfo(): array
{
    return nuclear_moduleinfo('The Light That Lied (Three Mile Island)', ['danger' => 4]);
}

function threemile_install(): bool
{
    return nuclear_install('threemile');
}

function threemile_uninstall(): bool
{
    return true;
}

function threemile_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function threemile_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(threemile_event(), $link);
}

function threemile_run(): void
{
    nuclear_debrief(threemile_event());
}

function threemile_event(): array
{
    return [
        'module' => 'threemile',
        'hook' => [
            'text' => "It is four in the morning, which is strange, because it was midday a moment ago.`n`nA klaxon honks through the trees, then another, then what sounds like a hundred of them at once. Above the treetops rise two enormous grey cooling towers, puffing gently, like giants sharing a cigar.",
            'follow' => 'Go and see what the honking is',
            'leave' => 'Not my towers. Leave.',
            'fled' => "You leave the towers to their honking. Somewhere behind you, a printer starts printing an alarm log that will still be printing when you reach the next village.",
        ],
        'enter' => "The control room is the size of a barn and every wall is covered in lamps, and every lamp is on. Somebody hands you a coffee and a badge: `&SHIFT SUPERVISOR, UNIT 2`7. Your crew look at you hopefully. The alarm printer is already two hours behind and losing.`n`n\"`&The feedwater pumps tripped,`7\" says your senior operator, `&Ed`7. \"`&Turbine's off, reactor scrammed. All normal. Probably.`7\"",
        'stages' => [
            1 => [
                'time' => '28 March 1979, 04:00',
                'scene' => "The pressure spiked and a relief valve on top of the pressurizer opened, as it should. It should have closed ten seconds later. Its lamp on the panel says `@CLOSED`7. Ed taps the drain-tank temperature gauge: \"`&Tailpipe's hot. But that valve has always leaked a bit.`7\"",
                'history' => "The relief valve stuck open. The lamp only showed that the signal to close had been sent, not where the valve actually was. Hot tailpipe temperatures were put down to an old, known leak.",
                'options' => [
                    ['Check it: close the block valve', 0, false, "You don't trust a lamp you can't see behind. You close the block valve below the relief valve, just in case. The drain-tank temperature drops at once. Ed stares at it. \"`&Huh. It really was open.`7\" The reactor cools down quietly, as reactors are supposed to.", 'saved'],
                    ['Trust the lamp: it says closed', 2, true, "The lamp says closed. Lamps don't lie. You write \"`&relief valve: closed`7\" on your clipboard and underline it twice. Cooling water keeps pouring out of the valve you just underlined."],
                    ['Log it for the day shift', 1, false, "You write \"`&check tailpipe temp?`7\" in the shift log for the day shift. The day shift arrives at seven. The water leaves now."],
                ],
            ],
            2 => [
                'time' => '28 March 1979, 04:02',
                'scene' => "The emergency high-pressure injection has started by itself and is pumping water in. The pressurizer level is climbing fast. Everything in your training screams one thing: `\$never let the pressurizer go solid`7, never let it fill completely with water.",
                'history' => "The pressurizer level looked high because steam was forming in the reactor and pushing water up into it. The operators believed the system was too full, and cut back the emergency injection to a trickle.",
                'options' => [
                    ['Leave the injection on full', 0, false, "You leave it on. The pressurizer level reads high, and so does Ed's blood pressure, but the water going in is the only thing replacing the water going out."],
                    ['Throttle it back: it\'s too full', 2, true, "You cut the injection back to a trickle. The pressurizer level settles. Everyone relaxes. The core, which cannot read the pressurizer gauge, does not."],
                    ['Turn down one pump of two', 1, false, "You turn down one pump and keep the other. A compromise. The core takes half your advice."],
                ],
            ],
            3 => [
                'time' => '28 March 1979, 05:14',
                'scene' => "The four main reactor coolant pumps are shaking like washing machines full of bricks. The flow readings are falling. Ed suggests turning them off before they shake themselves apart.",
                'history' => "The pumps were vibrating because the water was full of steam. To protect them, the operators turned off the pumps in one loop at 05:14 and the other at 05:41. Without them, the steam and water separated, and the top of the core was soon uncovered.",
                'options' => [
                    ['Keep them running', 0, false, "The pumps keep shaking, and keep pushing a frothy mix of water and steam through the core. It is ugly, it is loud, and it is keeping the fuel wet."],
                    ['Turn them all off', 2, true, "The pumps go quiet. Lovely. In the silence, the steam rises to the top of the core and the water sinks to the bottom, and nothing moves them round any more."],
                    ['Off in one loop, keep the other', 1, false, "You stop the pumps in loop B and keep loop A going for now. Ed asks \"`&for now?`7\" and you both pretend not to have heard."],
                ],
            ],
            4 => [
                'time' => '28 March 1979, 06:20',
                'scene' => "A supervisor from the next shift walks in, still wearing his coat, looks at the drain-tank temperatures for about eleven seconds and says: \"`&Why is that relief valve open?`7\"",
                'history' => "A supervisor arriving for the next shift suggested closing the block valve, and it was closed at about 06:22, more than two hours after the valve stuck open. By then the core was badly damaged; about half of it melted.",
                'options' => [
                    ['Close the block valve now', 0, true, "You close the block valve. The leak stops. Now everybody finds out whether that was early enough."],
                    ['Call the vendor first', 2, false, "You call the reactor vendor. They are very interested, and would like a written report."],
                    ['Hold on until the day shift', 2, false, "The day shift is only forty minutes away. The coffee machine is broken. Nobody wants to touch anything else."],
                ],
            ],
        ],
        'gate' => [
            'label' => 'Look at the core temperatures',
            'time' => '28 March 1979, 07:00',
            'text' => "The core thermocouples, which only read up to 700 °F, are printing question marks.",
            'safe' => "Then the question marks turn back into numbers. Low, boring, beautiful numbers. The core stayed covered. The towers puff on as if nothing happened, which, thanks to you, is exactly what happened.",
            'fail' => "The question marks stay question marks. Somewhere under your feet, half of a reactor core has quietly turned into a lumpy grey puddle at the bottom of the vessel.",
            'onward' => 'Talk to the press',
        ],
        'disaster' => [
            'time' => '30 March 1979',
            'text' => "`7The vessel holds. Almost nothing gets out. No one is hurt. But for five days the whole world thinks the reactor is about to explode: the radio talks about a \"hydrogen bubble\", the Governor advises pregnant women and small children to leave, and reporters camp at your gate.`n`nSomeone has to stand in front of the cameras.",
        ],
        'after' => [
            1 => [
                'scene' => "Two hundred reporters. One microphone. The company's press officer whispers: \"`&Say everything is under control.`7\"",
                'history' => "The plant's owner, Met-Ed, played the accident down in its first statements, and the confusing and contradictory information that followed did lasting damage to public trust.",
                'options' => [
                    ['Tell them what you know, and don\'t', 1, false, "You tell them the truth, including the parts you don't know yet. It is not reassuring. It is believed."],
                    ['"Everything is under control."', 0, true, "You say everything is under control. The next day, everything turns out not to have been under control. The reporters remember your face."],
                    ['Hide behind the press officer', 0, false, "You hide behind the press officer. He is a thin man. It does not work."],
                ],
            ],
            2 => [
                'scene' => "Washington calls: there is a hydrogen bubble in the reactor vessel. Could it explode?",
                'history' => "On 30 March, fears spread that a hydrogen bubble in the vessel might explode. It could not: there was no oxygen in the vessel for it to burn with. The bubble was gradually removed over the following days.",
                'options' => [
                    ['Ask: where would the oxygen come from?', 1, false, "You point out that a bubble of hydrogen with no oxygen in it can't burn. There is a long, thoughtful silence from Washington, followed by a much shorter press release."],
                    ['Panic, quietly, with everyone else', 0, true, "You panic along with Washington. It is very sociable, and it gives everyone something to talk about for five days."],
                    ['Suggest lighting a match to check', 0, false, "Your suggestion is entered into the official record. Your badge is not entered into anything ever again."],
                ],
            ],
        ],
        'win' => [
            'banner' => 'UNIT 2 IS FINE.',
            'text' => "Nobody will make a film about the morning a lamp told a lie and somebody didn't believe it. Ed buys you breakfast. The alarm printer finishes at about lunchtime.",
            'loot' => "The grateful utility gives you %s and %s, and a very small framed photograph of a valve.",
            'news' => [
                "`@%s`2 doubted a lamp at `&Three Mile Island`2. Nobody outside Pennsylvania ever heard of the place.",
                "`@%s`2 doubted a lamp at `&Three Mile Island`2 and did everything right. `^A perfect shift.",
            ],
        ],
        'lose' => [
            'type' => 'disgrace',
            'text' => "`\$Your career has melted down.`n`n`7You are summoned before a presidential commission, which would like to know, at length, about the lamp. You spend the rest of the day answering questions in a room with no windows.",
            'grade' => [
                "The public will never trust the industry's word again, and your face is on the evening news.",
                "You told part of the truth. Part is better than none.",
                "You were honest about what went wrong and kept people calm. The commission thanks you. You keep your gold.",
            ],
            'news' => [
                "`\$%s`7 melted half a reactor at `&Three Mile Island`7 and told the press everything was under control.",
                "`\$%s`7 had a very bad morning at `&Three Mile Island`7. Nobody was hurt. Except the reactor.",
                "`\$%s`7 melted half a reactor at `&Three Mile Island`7, but kept everyone calm and told the truth. `@Respect.",
            ],
        ],
        'debrief' => [
            'intro' => 'The crew were made up. The plant, the times and the decisions were real.',
            'disaster' => "About half the core melted, but the reactor vessel held it, and the radiation released was very small: the NRC found no detectable health effects on workers or the public. TMI-2 never ran again. The accident changed nuclear power everywhere: operator training, control-room design (lamps that show where a valve really is), emergency planning and how plants share lessons.",
            'closing' => 'The lesson every control room learned from Three Mile Island: know what your instrument actually measures.',
        ],
    ];
}
