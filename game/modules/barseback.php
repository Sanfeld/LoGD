<?php

declare(strict_types=1);

/**
 * The Wool in the Water: Barsebäck 2, 28 July 1992.
 * A safety valve opens during start-up, steam blasts insulation off the
 * pipes, and mineral wool clogs the strainers that the emergency cooling
 * pumps drink through: in about an hour, not the ten hours the analysis
 * promised. The real crew backflushed and shut down. If the player ignores
 * it, a real pipe break at full power follows (fiction, as the debrief says).
 * Sources: US NRC Information Notice 92-71 and Bulletin 93-02, OECD NEA/CSNI,
 * SSM report 2020:07.
 */

require_once __DIR__ . '/nuclear/engine.php';

function barseback_getmoduleinfo(): array
{
    return nuclear_moduleinfo('The Wool in the Water (Barsebäck)', ['danger' => 4]);
}

function barseback_install(): bool
{
    return nuclear_install('barseback');
}

function barseback_uninstall(): bool
{
    return true;
}

function barseback_dohook(string $hookname, array $args): array
{
    return nuclear_dohook($hookname, $args);
}

function barseback_runevent(string $type, string $link = ''): void
{
    nuclear_runevent(barseback_event(), $link);
}

function barseback_run(): void
{
    nuclear_debrief(barseback_event());
}

function barseback_event(): array
{
    return [
        'module' => 'barseback',
        'hook' => [
            'text' => "A long, furious `&hiss`7 tears through the forest, like the world's biggest kettle. Tufts of something grey and fluffy drift down between the trees like summer snow.`n`nIt tickles your nose. Across the water you can almost see Copenhagen.",
            'follow' => 'Follow the hiss',
            'leave' => 'Sneeze, and leave',
            'fled' => "You sneeze three times and walk away. The grey fluff follows you for a while, then gets bored. You will be finding bits of it in your armour for a week.",
        ],
        'enter' => "You come out at a reactor on the shore of the Öresund. Someone hands you a hard hat and a badge: `&SKIFTCHEF, BARSEBÄCK 2`7. The annual outage is almost over, everyone is sunburnt, and the plan is to start up today and go back on holiday tomorrow.",
        'stages' => [
            1 => [
                'time' => 'Spring 1992, the annual outage',
                'scene' => "The insulation contractor is finishing the pipes inside the containment. \"`&Mineral wool with a sheet-metal jacket. Cheap, warm, standard everywhere.`7\" Someone asks what would happen to it if a steam valve opened right next to it. Everyone laughs, a little.",
                'history' => "Pipes inside the containment were insulated with mineral wool in metal jackets, which was normal practice at the time. The safety analysis assumed that any debris would not clog the emergency cooling strainers for at least ten hours.",
                'options' => [
                    ['Ask: what if steam hits it?', 0, false, "You don't laugh. You ask for the test results. There aren't any, so you ask for a test. The contractor sighs, cuts a sample, and points a steam hose at it. It turns into grey candyfloss. Everyone stops laughing."],
                    ['Standard is standard: approve it', 1, true, "You sign. It's what every plant does. You will soon learn that \"what every plant does\" and \"what steam does\" are different things."],
                    ['The cheapest, no jackets', 2, false, "You go for the bare wool, no jackets. It is very cheap. It is also, it turns out, very portable."],
                ],
            ],
            2 => [
                'time' => '28 July 1992, start-up',
                'scene' => "The reactor is at one or two percent power, pressure about 30 bar, when a leaking pilot valve makes a safety valve pop open. Steam blasts straight into the containment. The reactor scrams, and the emergency core spray and containment spray start automatically, flooding everything with water.",
                'history' => "A leaking pilot valve opened a safety valve, which blew steam into the containment. The reactor scrammed and the emergency cooling and containment spray systems started automatically, as designed.",
                'options' => [
                    ['Let the safety systems run', 0, true, "You let the automatic systems do what they were built for. The containment fills with steam, spray and noise. Somewhere in that noise, about 200 kilos of insulation is being ripped off the pipes."],
                    ['Stop the sprays: they make a mess', 2, false, "You stop the containment spray, because it is making a terrible mess. A containment is not, in fact, a kitchen."],
                    ['Turn down the core spray a bit', 1, false, "You turn down the core spray, just a bit, to be gentle. The core would like to point out that it doesn't need gentle. It needs water."],
                ],
            ],
            3 => [
                'time' => '28 July 1992, about an hour later',
                'scene' => "The emergency pumps drink from the big pool at the bottom of the containment, through strainers. The pressure drop across the strainers is climbing. One pump starts sounding like it's chewing gravel. Your safety analysis is very clear: `&strainers will not clog for at least ten hours`7.",
                'history' => "About 100 kilos of mineral wool washed into the suppression pool and partly plugged the two strainers in use. Within about an hour one pump showed signs of cavitation, far sooner than the ten hours in the safety analysis. The operators backflushed the strainers and shut down safely.",
                'options' => [
                    ['Backflush the strainers', 0, true, "You reverse the flow and blow the strainers clean. A grey cloud of soggy wool billows back into the pool. The pump stops chewing gravel. You make a note to never trust the word \"ten\" again."],
                    ['Trust the analysis: ten hours', 3, false, "The analysis says ten hours, and analysis is science. The pump disagrees, loudly, and then not at all."],
                    ['Throttle the pumps down', 1, false, "You slow the pumps so they pull less wool onto the strainers. It helps a bit, and it also means less water for the core. Physics gives you a reluctant nod."],
                ],
            ],
            4 => [
                'time' => '29 July 1992',
                'scene' => "The reactor is safely shut down. Sweden wants electricity, and everybody wants their holiday back. The question is what to do next.",
                'history' => "The event was reported and studied. Five Swedish reactors were shut down for months, strainers were made much larger, and plants all over the world changed their insulation and strainers. Regulators had believed the strainer question was solved.",
                'options' => [
                    ['Shut down and tell the world', 0, true, "You tell the regulator, who tells everyone. Five Swedish reactors stop for months, and plants around the world start looking very hard at their pipe insulation. It is a very expensive phone call. It is the right one."],
                    ['Clean up, restart, say nothing', 2, false, "You fish the wool out of the pool, restart, and say nothing. The wool is gone. The reason it got there isn't."],
                    ['Tell the regulator, quietly', 1, false, "You tell the regulator, quietly, and hope it stays quiet. It doesn't, which is a good thing, but it costs everyone a year."],
                ],
            ],
        ],
        'gate' => [
            'label' => 'Some years later',
            'time' => 'Some years later, full power',
            'text' => "A real pipe breaks inside the containment, at full power this time. Steam everywhere. The emergency pumps start drinking from the pool.",
            'safe' => "And they keep drinking. The new strainers are the size of garden sheds, the insulation is metal, and the pool water stays clear. The core stays covered. It is a bad day that ends as a training example.",
            'fail' => "And within half an hour, they choke. The same grey wool, on the same small strainers, only far more of it. Pump after pump starts chewing gravel and then stops.",
            'onward' => 'Run',
        ],
        'disaster' => [
            'time' => 'Later that day',
            'text' => "`7With no water reaching the core, the fuel overheats. People in Copenhagen, twenty kilometres away, can see the steam over the water.",
        ],
        'win' => [
            'banner' => 'BARSEBÄCK 2 IS SAFE.',
            'text' => "Five reactors stop for months because of you, and every nuclear plant on Earth gets bigger strainers. Nobody thanks you in person. The insulation contractor never sends you a Christmas card again.",
            'loot' => "Fishing grey wool out of the pool, you find %s and %s that somebody dropped during the outage.",
            'size' => 0.8,
            'news' => [
                "`@%s`2 spotted wool in the water at `&Barsebäck`2. Plants around the world are buying bigger strainers.",
                "`@%s`2 spotted wool in the water at `&Barsebäck`2 before it was even in the water. `^A perfect shift.",
            ],
        ],
        'lose' => [
            'type' => 'death',
            'text' => "`\$You are found later, wrapped in grey wool like a sad, radioactive sheep.`n`n`bYOU ARE DEAD.`b",
            'grade' => ["Ten hours, said the analysis. It was wrong, and nobody was told."],
            'news' => ["`\$%s`7 trusted the ten-hour analysis at `&Barsebäck`7. `#Copenhagen could see the steam."],
        ],
        'debrief' => [
            'intro' => 'The crew were made up. The plant, the wool and the decisions were real, until the last part.',
            'disaster' => "This part is fiction. In reality the event was reported, five Swedish reactors were stopped for months, and strainers worldwide were made far larger. International regulators had believed strainer clogging was a solved problem until Barsebäck showed otherwise.",
            'closing' => "The lesson of Barsebäck: a near miss you share is worth more than a near miss you hide. Barsebäck 2 was closed in 2005 and is being dismantled.",
        ],
    ];
}
