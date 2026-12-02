<?php

declare(strict_types=1);

/**
 * The Wall Was Too Low: Fukushima Daiichi, 2008 to 12 March 2011.
 * The plant is mostly saved or lost years before the wave: raise the
 * seawall, or get the backup power out of the basement. After the wave,
 * the isolation condenser, venting and the famous seawater order decide
 * the rest. Realistic: with neither preparation, it is too late.
 * Sources: TEPCO Fukushima accident reports, Japanese government
 * investigation committee (ICANPS), World Nuclear Association, US National
 * Research Council (2014).
 */

require_once __DIR__ . '/nuclear/engine.php';

function fukushima_getmoduleinfo(): array
{
    return nuclear_moduleinfo('The Wall Was Too Low (Fukushima)', ['danger' => 5]);
}

function fukushima_install(): bool
{
    return nuclear_install('fukushima');
}

function fukushima_uninstall(): bool
{
    return true;
}

function fukushima_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function fukushima_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(fukushima_event(), $link);
}

function fukushima_run(): void
{
    nuclear_debrief(fukushima_event());
}

function fukushima_event(): array
{
    return [
        'module' => 'fukushima',
        'hook' => [
            'text' => "The ground starts to shake. Not a little: the trees sway like grass, and it goes on, and on, for far too long.`n`nWhen it stops, the forest is silent. Then, far away, a siren starts to wail, and a voice keeps repeating one word you don't understand, over and over: `\$tsunami`7.",
            'follow' => 'Run towards the siren',
            'leave' => 'Run uphill, now',
            'fled' => "You run uphill without stopping until your lungs burn. Every old story about the sea says the same thing: when the ground shakes like that, go high. You were right to listen.",
        ],
        'enter' => "You arrive at a power station on the coast, six reactors in a row along the sea. But the badge in your hand is dated three years ago: `&SITE SAFETY MANAGER`7. Before the wave, there is a meeting.",
        'stages' => [
            1 => [
                'time' => '2008, head office',
                'scene' => "An engineer slides a report across the table. A new estimate says a tsunami here could reach about `\$15.7 metres`7. The site stands about 10 metres above the sea. The seawall was designed for a few metres. Your boss frowns: \"`&That's just a model. Realistic? I don't think so.`7\"",
                'history' => "In 2008 TEPCO's own study estimated a tsunami of up to 15.7 m was possible. The company decided the scenario was not realistic and did not strengthen the defences. The original design had assumed a tsunami of about 3 m.",
                'options' => [
                    ['Build the wall higher. Now.', 0, false, "You push it through: a higher wall, along the whole front of the site. It is enormously expensive and nobody thanks you. Concrete trucks queue for a year."],
                    ['Agree: not realistic', 3, true, "You agree it isn't realistic. The report is filed in a drawer. The drawer is not waterproof."],
                    ['Order another study', 2, false, "You order another study, which concludes that further study is needed. The ocean does not order a study."],
                ],
            ],
            2 => [
                'time' => '2009, a walk round the site',
                'scene' => "You go down to the turbine building basements. Here, a few steps from the sea, are most of the emergency diesel generators and the switchgear that every pump in the plant depends on. A cleaner is mopping up a small puddle.",
                'history' => "Most of the emergency diesel generators and the electrical switchgear were in the basements of the turbine buildings, near the sea. When they flooded, Units 1 to 4 lost almost all power. One air-cooled diesel at Unit 6, higher up, survived and kept Units 5 and 6 safe.",
                'options' => [
                    ['Move backup power uphill', 0, false, "You get generators and switchgear moved up the hill, in watertight rooms. It costs a fortune, and a lot of people ask why you're worried about water in a basement."],
                    ['Leave them: they\'ve always been there', 3, true, "You leave them where they are. They've always been there. So has the sea."],
                    ['Park a generator truck on the hill', 1, false, "You park a big mobile generator on the hill, just in case. It isn't wired in to anything, but it is there, and it is dry."],
                ],
            ],
            3 => [
                'time' => '11 March 2011, about 16:00',
                'scene' => "The earthquake struck at 14:46. The wave came at 15:35, over everything. Now the control room is dark except for torches. Unit 1's emergency condenser should be cooling the reactor without any power at all. The operators believe it is working. Outside, only a thin wisp of steam rises from its vent.",
                'history' => "Unit 1's isolation condenser could cool the reactor without power, but when the plant's DC power was lost its valves were left closed. For hours, many believed it was working. Only a little steam was seen from its vent.",
                'options' => [
                    ['A wisp? Check it, open the valves', 0, false, "A wisp is not a working condenser. You send someone out with a torch to open the valves by hand. Big clouds of steam pour out of the vent. Unit 1 has a few more hours."],
                    ['It\'s working: trust it', 2, true, "Everyone says it's fine. You move on to the other five reactors. Unit 1 quietly boils itself dry."],
                    ['Ask head office what to do', 1, false, "You ask head office. The phone line is crackling and head office would like a report, preferably with diagrams."],
                ],
            ],
            4 => [
                'time' => '12 March 2011, early morning',
                'scene' => "Unit 1's containment pressure is far above anything it was designed for. You need to vent, letting some radioactive steam out to keep the containment in one piece. The valves have no power. Tokyo wants to be sure the evacuation is finished first. The Prime Minister is on his way, by helicopter.",
                'history' => "Venting Unit 1 took many hours: the valves had to be opened by hand, in the dark and in high radiation, while waiting for the evacuation and for approval. It succeeded in the afternoon of 12 March, shortly before the explosion.",
                'options' => [
                    ['Vent now, by hand', 0, false, "You send two volunteers with breathing gear into the dark reactor building to open the valves by hand. They come back. The steam goes out. The containment holds."],
                    ['Wait for approval and the evacuation', 2, true, "You wait. The pressure doesn't. Meanwhile, you spend a precious hour briefing the Prime Minister."],
                    ['Vent a little, carefully', 1, false, "You open the valves just a crack. A crack is better than nothing. Nothing is what the hydrogen leaking out of the containment is thinking about."],
                ],
            ],
            5 => [
                'time' => '12 March 2011, 19:25',
                'scene' => "Fire engines are finally pumping seawater into Unit 1. It will ruin the reactor forever, which is the point: it's the only water there is. Head office calls on the teleconference: \"`&The Prime Minister's office is worried. Stop the seawater.`7\"",
                'history' => "Seawater injection began around 19:04. At 19:25 head office ordered it stopped. Plant manager Masao Yoshida quietly told his staff to keep pumping, then announced loudly on the teleconference that injection would be stopped. It never stopped.",
                'options' => [
                    ['Say "stopping!", keep pumping', 0, true, "You announce loudly on the teleconference that you are stopping. Then you turn to your team and whisper: \"`&Whatever happens, do not stop.`7\" They don't."],
                    ['Obey: stop the seawater', 3, false, "You stop the pumps. Orders are orders. The reactor does not report to head office."],
                    ['Argue it out on the call', 2, false, "You argue on the teleconference for 30 minutes. You win. The reactor did not wait for the result."],
                ],
            ],
        ],
        'gate' => [
            'label' => 'And then?',
            'time' => '12 March 2011, 15:36',
            'text' => "The hours go by. Everyone is waiting for the same sound.",
            'safe' => "It never comes. The reactors are hurt, but the cores stay cool enough, the buildings stand, and the people who left come home. The sea took enough this week.",
            'fail' => "`\$A deep, flat boom.`7 Hydrogen from the overheating core has leaked into the top of the Unit 1 reactor building, and the top of the building is gone.",
            'onward' => 'Get up',
        ],
        'disaster' => [
            'time' => '12 March 2011',
            'text' => "`7Over the next three days, three reactor cores melt and three buildings explode. Radioactive material falls on the farms and towns to the north-west, and more than a hundred thousand people leave their homes.",
        ],
        'after' => [
            1 => [
                'scene' => "The nearby hospitals and care homes are full of patients who can't walk. The evacuation order says: leave now.",
                'history' => "The rushed evacuation was very hard on the sick and the elderly. Patients died during or after the evacuation of hospitals and care homes, and many more evacuees died in the years that followed from the stress and disruption, far more than radiation harmed.",
                'options' => [
                    ['Plan it: move the frail carefully', 1, false, "You get proper ambulances, staff and somewhere warm to take them. It is slower. Fewer people die on the road."],
                    ['Everyone onto buses, now', 0, true, "Everyone onto buses, at once, patients and all. The buses drive for hours. Not everyone arrives."],
                    ['Shelter them indoors for now', 1, false, "You keep the frailest indoors behind closed windows until they can be moved safely. It's what radiation experts would later recommend."],
                ],
            ],
            2 => [
                'scene' => "A computer system can predict where the radioactive cloud will go. The forecast says north-west, the very direction some evacuees are being sent.",
                'history' => "The SPEEDI forecasts of where the radiation would go were not shared with the public or used to guide evacuations in the first days, and some people fled towards the areas that were most contaminated.",
                'options' => [
                    ['Publish the forecast now', 1, false, "You publish it. Nobody is allowed to drive north-west. A few thousand people go a different way."],
                    ['Not verified: keep it internal', 0, true, "The forecast isn't verified, so it stays internal. Some people drive towards the cloud, with the windows open."],
                    ['Send it only to the town halls', 1, false, "You send it to the town halls. Some of them read it."],
                ],
            ],
        ],
        'win' => [
            'banner' => 'FUKUSHIMA DAIICHI HOLDS.',
            'text' => "The wave still comes. Nothing could stop that. But behind your wall, with power up the hill and water still going in, the reactors stay a story about engineering rather than one about loss. The concrete trucks were worth it.",
            'loot' => "The board, suddenly very interested in walls, gives you %s and %s.",
            'news' => [
                "`@%s`2 kept `&Fukushima Daiichi`2 under control after the tsunami. `#Nobody ever calls a seawall boring again.",
                "`@%s`2 built the wall, moved the generators and kept `&Fukushima Daiichi`2 safe. `^A perfect run.",
            ],
        ],
        'lose' => [
            'type' => 'death',
            'text' => "`\$The blast throws you across the yard. You don't get up.`n`n`bYOU ARE DEAD.`b",
            'grade' => [
                "The reactor was lost years ago, in a meeting room. The evacuation cost more lives than the radiation.",
                "You got some of the hardest calls right, even after it all went wrong.",
                "You protected the frail and told people where the cloud was going. You keep your gold.",
            ],
            'news' => [
                "`\$%s`7 decided a tsunami was `&not realistic`7 at Fukushima Daiichi. `#The sea had a different model.",
                "`\$%s`7 lost Fukushima Daiichi, but kept fighting.",
                "`\$%s`7 lost Fukushima Daiichi to the sea, but saved the frail and told the truth. `@A hero.",
            ],
        ],
        'debrief' => [
            'intro' => 'You were made up. The plant, the times and the decisions were real.',
            'disaster' => "On 12 March Unit 1's building exploded; Units 3 and 4 followed, and three cores melted. Nobody at the plant died of radiation sickness in the accident, but two workers were killed by the tsunami, and the long evacuation cost many lives, mostly of elderly people. The investigations found that the accident could have been prevented with better preparation for a tsunami that had been foreseen.",
            'closing' => "The tsunami of 11 March 2011 left about 18,000 people dead or missing along the coast. In their memory, and of the workers who stayed at Fukushima Daiichi.",
        ],
    ];
}
