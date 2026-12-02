<?php

declare(strict_types=1);

/**
 * The Sirens of Unit 4: Chernobyl, 25-26 April 1986.
 * Five real decisions; stopping the test at 3-5 saves the plant, reaching
 * the test with too much risk destroys it whatever is pressed. Played by
 * the shared engine in modules/nuclear/engine.php.
 * Sources: IAEA INSAG-1 and INSAG-7, World Nuclear Association, OECD NEA.
 */

require_once __DIR__ . '/nuclear/engine.php';

function chernobyl_getmoduleinfo(): array
{
    return nuclear_moduleinfo('The Sirens of Unit 4 (Chernobyl)', ['danger' => 4]);
}

function chernobyl_install(): bool
{
    return nuclear_install('chernobyl');
}

function chernobyl_uninstall(): bool
{
    return true;
}

function chernobyl_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function chernobyl_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(chernobyl_event(), $link);
}

function chernobyl_run(): void
{
    nuclear_debrief(chernobyl_event());
}

/** Options: [label, danger, what really happened?, outcome text, 'saved' ends it]. */
function chernobyl_event(): array
{
    return [
        'module' => 'chernobyl',
        'hook' => [
            'text' => "The birds have gone quiet.`n`nThen you hear it: a long, rising `\$wail`7, then another, sirens echoing through the trees from somewhere they shouldn't be. Your skin prickles. Even your weapon seems to hum.`n`nThrough the pines you glimpse a grey concrete block with a red-and-white chimney, and a single lit window.",
            'follow' => 'Follow the sirens',
            'leave' => 'Walk the other way, quickly',
            'fled' => "You turn round and walk away, briskly and with great dignity. The sirens fade. Some instinct, older than you, says you did the right thing.`n`n`2(It may also have been the clever thing. You'll never know.)",
        ],
        'enter' => "The door opens onto a long room full of dials, buzzing lights and men in white coats smoking under a `\$No Smoking`7 sign. A calendar on the wall says `&25 April 1986`7. Someone hands you a clipboard and a badge: `&SHIFT SUPERVISOR, UNIT 4`7.`n`n\"`&Finally!`7\" says a large man with a larger moustache. \"`&We have a test to run.`7\"",
        'stages' => [
            1 => [
                'time' => '25 April 1986, 14:00',
                'scene' => "Deputy Chief Engineer `&Krempel`7 slaps a test programme on your desk. A medal ribbon is already pinned to his own jacket, in advance. \"`&Turbine rundown test. Purely electrical. Page four: disconnect the emergency core cooling, so it doesn't get in the way. Sign here.`7\"",
                'history' => "The emergency core cooling system was switched off at 14:00 on 25 April, as the test programme said. The test was treated as an electrical test, and the reactor safety staff were not brought in.",
                'options' => [
                    ['Refuse: the cooling stays on', 0, false, "You hand the pen back. Krempel goes the colour of borscht, but the emergency cooling stays on, humming quietly like a disappointed parent."],
                    ['Sign it: only an electrical test', 2, true, "You sign. Somewhere deep in the building, the emergency cooling system shuts down with a sad little click. Krempel pats your shoulder. \"`&See? Paperwork.`7\""],
                    ['Sign, then ask the physicists', 1, false, "You sign and send the programme to the reactor physicists for review. Their out-of-office reply says they are at a dacha until May."],
                ],
            ],
            2 => [
                'time' => '25 April 1986, 14:05',
                'scene' => "The phone rings. It is the grid dispatcher in Kyiv. \"`&The factories need power until tonight. Keep Unit 4 running and do your little test later.`7\" The day shift, who actually read the test programme, go home at midnight.",
                'history' => "Kyiv's grid controller asked them to keep the reactor running, and the power reduction only continued around 23:00. By then the night shift was on duty, and they had not been properly prepared for the test.",
                'options' => [
                    ['Postpone to a briefed day shift', 0, false, "You postpone the test to a day shift that has read page four. Krempel mutters about medals. The factories get their power."],
                    ['Fine: the night shift will do it', 2, true, "The night shift arrives at midnight to find a test programme with half the steps crossed out and the other half initialled by people who went home."],
                    ['Ignore Kyiv and run it now', 1, false, "You run it now anyway. Half of Kyiv's trams stop. The dispatcher's language is educational. You still have the same reactor."],
                ],
            ],
            3 => [
                'time' => '26 April 1986, 00:28',
                'scene' => "While handing over control, the power falls off a cliff: about `\$30 MW`7, where the test needs 700. The core is poisoned with xenon and doesn't want to come back. Krempel is already shouting. \"`&Raise the power! Pull the rods!`7\"",
                'history' => "At 00:28 the power fell to about 30 MW. Xenon poisoning held it down, so the operators switched off the automatic regulators and pulled control rods out by hand to bring the power back up.",
                'options' => [
                    ['Abort the test and shut down', 0, false, "You abort the test and shut the reactor down by the book. Krempel throws his medal ribbon into the bin. The turbine test will have to wait for the next outage. Nobody will ever know what you prevented, which is exactly how it should be.", 'saved'],
                    ['Pull the rods: get power back', 2, true, "Rod after rod comes out of the core. The power crawls up to 200 MW and stops there, sulking. The reactor is now held only by the rods it has left, and it has very few left."],
                    ['Wait and see if it recovers', 1, false, "You wait. The xenon does not. The power stays down, and Krempel's patience runs out a lot faster than the xenon will."],
                ],
            ],
            4 => [
                'time' => '26 April 1986, 00:50',
                'scene' => "The reactivity margin comes from a computer printout that takes fifteen minutes. Young engineer `&Lyosha`7 squints at it. \"`&This says fewer rods than the minimum of fifteen. Maybe six? Maybe eight?`7\" The rules say: with fewer than fifteen, shut down. Immediately.",
                'history' => "With so many rods withdrawn, the operating reactivity margin fell below the minimum the rules allowed. The operators seem to have believed the reactor was safe as long as that number stayed above the limit, whatever the actual configuration of the core.",
                'options' => [
                    ['Below 15? Rods in, test off', 0, false, "You order the rods in and stop. Lyosha exhales for the first time since midnight. The reactor goes quiet and very, very boring. Boring is your new favourite word.", 'saved'],
                    ['The printout is probably wrong', 2, true, "You decide the computer is being dramatic. Lyosha slides the printout under a coffee cup, where it can't upset anyone."],
                    ['Ask Krempel what he thinks', 1, false, "Krempel thinks the medal ceremony is on Thursday. The conversation does not get more scientific than that."],
                ],
            ],
            5 => [
                'time' => '26 April 1986, 01:15',
                'scene' => "All eight main coolant pumps are running. The water at the bottom of the core is close to boiling. To be able to repeat the test, someone has blocked the automatic trips that would shut the reactor down when the turbine stops. A red light blinks politely.",
                'history' => "The reactor ran with all eight pumps and almost no margin to boiling at the core inlet, and with several key safety systems switched off or blocked, including the emergency cooling and automatic shutdown signals.",
                'options' => [
                    ['Restore the trips and shut down', 0, false, "You restore the automatic trips and shut the reactor down. The red light stops blinking. Krempel files a complaint about you, which you frame.", 'saved'],
                    ['Keep them blocked: we may repeat', 2, true, "The trips stay blocked, so that if the test fails you can try again. The reactor now has nothing standing between it and its own physics except good intentions."],
                    ['Run every pump harder, to be safe', 1, false, "More pumps, more water, more safety? The water arrives even closer to boiling. In this reactor, steam makes the power go up, not down."],
                ],
            ],
        ],
        'gate' => [
            'label' => '01:23:04: start the test',
            'time' => '26 April 1986, 01:23:04',
            'text' => "The steam to the turbine is cut off. The turbine begins to coast down. Everyone stares at the dials.",
            'safe' => "The power... does nothing much. The turbine slows, the diesel generators kick in, the numbers behave. Lyosha writes \"`&test complete`7\" in the log in very neat handwriting and you all go out for a cigarette under the stars.",
            'fail' => "The power begins to rise. Then it rises faster. Lyosha's voice goes up an octave: \"`\$Power surge!`7\"`n`nEveryone looks at the big red button: `\$AZ-5`7, emergency shutdown. Every rod drops back into the core at once.",
            'buttons' => [
                ['Press AZ-5!', "You press AZ-5. The rods start their long slow fall into the core, and the graphite tips at their ends go in first, pushing the water out of the bottom of the core. For a few seconds the emergency stop does the opposite of stopping.", 0, true],
                ['Hit it with your weapon', "You hit the console with your %weapon%. It is a very satisfying sound. Unfortunately, physics was not listening.", 0],
                ['Pray', "You pray. Someone presses AZ-5 for you anyway. It doesn't help, and nor, it turns out, does prayer.", 0],
            ],
        ],
        'disaster' => [
            'time' => '01:23:40',
            'text' => "`\$The floor jumps. Then the roof leaves.`7 Two explosions. A thousand-tonne lid lifts and lands crooked. Glowing chunks of graphite rain down on the roof of Unit 3. Your dosimeter, which only goes up to a very small number, displays that very small number and stays there, smugly.",
        ],
        'after' => [
            1 => [
                'scene' => "Firefighters arrive in their ordinary uniforms. Bits of glowing graphite lie on the roof of Unit 3. The fire chief salutes: \"`&Where do you want us?`7\"",
                'history' => "The first firefighters arrived within minutes, with no knowledge of the radiation and no protective clothing. Many of the 28 people who died of acute radiation syndrome in the following weeks were firefighters and plant staff.",
                'options' => [
                    ['Find dosimeters first, then go', 1, false, "You send for dosimeters and rotate the crews in short shifts. It still hurts. It hurts far fewer people."],
                    ['Send them up to the roof now', 0, true, "They go straight up. They are very brave and nobody has told them anything."],
                    ['Send Krempel up first', 1, false, "Krempel discovers that he is not, in fact, a man of action. The firefighters get time to find dosimeters while he finds a staircase."],
                ],
            ],
            2 => [
                'scene' => "In Pripyat, 49,000 people are getting ready for a sunny Saturday: weddings, gardening, fishing. Evacuating needs permission from Moscow, and it's the weekend.",
                'history' => "The order to evacuate Pripyat came about 36 hours after the explosion. Residents were told it was for three days; most never returned.",
                'options' => [
                    ['Evacuate now, without waiting', 1, false, "You call the buses yourself. Somebody will be very angry with you in Moscow. 49,000 people will never know how angry."],
                    ['Wait for permission from Moscow', 0, true, "You wait for the right stamp on the right form. The children of Pripyat play outside all Saturday."],
                    ['Iodine tablets, then evacuate', 1, false, "Iodine tablets first, then the buses. The pharmacist has never been so popular."],
                ],
            ],
            3 => [
                'scene' => "Moscow is on the line. They would like to hear that this is all a small misunderstanding.",
                'history' => "The Soviet authorities said nothing for two days. On 28 April, detectors at the Forsmark nuclear plant in Sweden went off on a worker's shoes, Sweden asked questions, and only that evening did Moscow admit an accident had happened.",
                'options' => [
                    ['Tell them the truth', 1, false, "You tell Moscow the truth, all of it. There is a long silence, then a click. You hear later that it was useful."],
                    ['"A small fire. Under control."', 0, true, "You report a small fire, under control. Two days later, a chemist in Sweden walks through a radiation detector on the way to brush his teeth."],
                    ['Phone Sweden yourself', 1, false, "You phone Sweden directly. They are very polite, very surprised, and already checking their shoes."],
                ],
            ],
        ],
        'win' => [
            'banner' => 'UNIT 4 IS SAFE.',
            'text' => "Nobody will write songs about the night nothing happened. Krempel will not get his medal. Somewhere in Sweden, a chemist will brush his teeth on Monday morning and think about nothing at all.",
            'loot' => "You find %s and %s in Krempel's desk (he won't be needing his \"emergency medal fund\").",
            'news' => [
                "`@%s`2 was the shift supervisor at `&Unit 4`2 and nothing happened. History has been quietly rewritten.",
                "`@%s`2 was the shift supervisor at `&Unit 4`2 and nothing happened. `^A perfect shift.",
            ],
        ],
        'lose' => [
            'type' => 'death',
            'text' => "`\$You notice you have a lovely tan, and that you can taste metal.`n`nThen you notice you are glowing.`n`n`bYOU ARE DEAD.`b",
            'grade' => [
                "Moscow was told it was a small fire. The town waited. The firefighters went up without dosimeters. History will remember this version.",
                "You did some things right after it went wrong. Some is better than none.",
                "You did everything right after it went wrong. The people of Pripyat will never know your name, and they will grow old. You keep your gold.",
            ],
            'news' => [
                "`\$%s`7 caused a meltdown at `&Unit 4`7 and told Moscow it was a small fire. `#Sweden's shoe detectors disagreed.",
                "`\$%s`7 blew up `&Unit 4`7 in the forest. The fire is out. Mostly.",
                "`\$%s`7 died at `&Unit 4`7, but got the firefighters dosimeters, the town onto buses and the truth to Moscow. `@A hero.",
            ],
        ],
        'debrief' => [
            'intro' => 'The characters were made up. The decisions were real.',
            'disaster' => "The emergency stop was pressed. In the RBMK design the control rods had graphite sections at their ends: entering the core, they first pushed water out of its lower part and added power for a few seconds, in a reactor that was already running away. Two explosions followed. Investigators later (INSAG-7, 1992) put the main cause on the reactor's design, and both IAEA reports blamed a missing safety culture, not just the people on shift.",
            'closing' => 'In memory of the operators, firefighters and liquidators of Chernobyl.',
        ],
    ];
}

/**
 * Kept for servers that installed 2026.12.9: its stored forest hook calls
 * chernobyl_chance(). Same rules as every nuclear event now.
 */
function chernobyl_chance(): int
{
    return nuclear_chance('chernobyl');
}
