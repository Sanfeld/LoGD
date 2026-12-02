<?php

declare(strict_types=1);

/**
 * The Sirens of Unit 4: a forest event that follows the Chernobyl accident
 * of 25-26 April 1986, decision by decision.
 *
 * Wailing sirens lead the player through the trees to a control room where
 * it is 25 April 1986, and they are the shift supervisor. Five decisions
 * follow the real ones (emergency cooling off, the delay to the night shift,
 * the power drop, the rod margin, the blocked trips). Each choice is safe,
 * historic (2 danger) or a tempting half-measure (1 danger). Stopping the
 * test at decisions 3-5 saves the plant at once; arriving at the test with
 * 4 or more danger destroys it, whatever is pressed then: as in 1986, the
 * last chance to stop comes long before the emergency button.
 *
 * Saved: permanent max hit points, gems, gold, experience, a hero in the news.
 * Meltdown: the player dies. The aftermath choices (firefighters, evacuation,
 * telling the truth) decide how much they lose and what the news says.
 * Everyone gets a debrief comparing their choices with 1986.
 *
 * The characters are fictional; the decisions and the timeline are real
 * (IAEA INSAG-7, World Nuclear Association, OECD NEA).
 */

use Lotgd\Random;

function chernobyl_getmoduleinfo(): array
{
    return [
        'name' => 'The Sirens of Unit 4 (Chernobyl)',
        'version' => '1.0',
        'author' => 'Sanfeld',
        'category' => 'Forest Specials',
        'download' => '',
        'settings' => [
            'The Sirens of Unit 4,title',
            'chance' => 'How likely compared with other forest events (100 = as likely as most),range,0,500,10|60',
            'minlevel' => 'Lowest level that can find it (the meltdown kills),range,1,15,1|3',
            'danger' => 'Danger points that destroy the reactor (historic choice = 2),range,2,10,1|4',
            'carrydk' => 'Do the max hit points from saving the plant carry across dragon kills?,bool|1',
            'hp' => 'Max hit points for saving the plant (double for a perfect run),range,1,5,1|1',
        ],
        'prefs' => [
            'The Sirens of Unit 4,title',
            'seen' => 'Found the plant today?,bool|0',
            'danger' => 'Danger points in the current run,int|0',
            'run' => 'Choices in the current run (JSON),viewonly|',
            'saves' => 'Times the plant was saved,int|0',
            'meltdowns' => 'Times the plant blew up,int|0',
            'extrahps' => 'Max hit points gained from saving the plant,int|0',
        ],
    ];
}

function chernobyl_install(): bool
{
    module_addeventhook('forest', 'require_once("modules/chernobyl.php"); return chernobyl_chance();');
    module_addhook('newday');
    module_addhook('hprecalc');
    return true;
}

function chernobyl_uninstall(): bool
{
    return true;
}

/** How likely the event is for this player right now (0 = not today). */
function chernobyl_chance(): int
{
    global $session;
    if ((int) get_module_pref('seen', 'chernobyl') === 1) {
        return 0;
    }
    if ((int) $session['user']['level'] < (int) get_module_setting('minlevel', 'chernobyl')) {
        return 0;
    }
    return (int) get_module_setting('chance', 'chernobyl');
}

function chernobyl_dohook(string $hookname, array $args): array
{
    switch ($hookname) {
        case 'newday':
            set_module_pref('seen', 0);
            break;
        case 'hprecalc':
            $args['total'] -= (int) get_module_pref('extrahps');
            if (!get_module_setting('carrydk')) {
                $args['extra'] -= (int) get_module_pref('extrahps');
                set_module_pref('extrahps', 0);
            }
            break;
    }
    return $args;
}

/* ------------------------------------------------------------------------ */
/* The decisions. Each option: [label, kind, danger, outcome text].          */
/* kind: safe | historic | half | abort (stops the test: plant saved).       */
/* ------------------------------------------------------------------------ */
function chernobyl_stages(): array
{
    return [
        1 => [
            'time' => '25 April 1986, 14:00',
            'scene' => "Deputy Chief Engineer `&Krempel`7 slaps a test programme on your desk. A medal ribbon is already pinned to his own jacket, in advance. \"`&Turbine rundown test. Purely electrical. Page four: disconnect the emergency core cooling, so it doesn't get in the way. Sign here.`7\"",
            'history' => "The emergency core cooling system was switched off at 14:00 on 25 April, as the test programme said. The test was treated as an electrical test, and the reactor safety staff were not brought in.",
            'options' => [
                ['Refuse: the cooling stays on', 'safe', 0, "You hand the pen back. Krempel goes the colour of borscht, but the emergency cooling stays on, humming quietly like a disappointed parent."],
                ['Sign it: only an electrical test', 'historic', 2, "You sign. Somewhere deep in the building, the emergency cooling system shuts down with a sad little click. Krempel pats your shoulder. \"`&See? Paperwork.`7\""],
                ['Sign, then ask the physicists', 'half', 1, "You sign and send the programme to the reactor physicists for review. Their out-of-office reply says they are at a dacha until May."],
            ],
        ],
        2 => [
            'time' => '25 April 1986, 14:05',
            'scene' => "The phone rings. It is the grid dispatcher in Kyiv. \"`&The factories need power until tonight. Keep Unit 4 running and do your little test later.`7\" The day shift, who actually read the test programme, go home at midnight.",
            'history' => "Kyiv's grid controller asked them to keep the reactor running, and the power reduction only continued around 23:00. By then the night shift was on duty, and they had not been properly prepared for the test.",
            'options' => [
                ['Postpone to a briefed day shift', 'safe', 0, "You postpone the test to a day shift that has read page four. Krempel mutters about medals. The factories get their power."],
                ['Fine: the night shift will do it', 'historic', 2, "The night shift arrives at midnight to find a test programme with half the steps crossed out and the other half initialled by people who went home."],
                ['Ignore Kyiv and run it now', 'half', 1, "You run it now anyway. Half of Kyiv's trams stop. The dispatcher's language is educational. You still have the same reactor."],
            ],
        ],
        3 => [
            'time' => '26 April 1986, 00:28',
            'scene' => "While handing over control, the power falls off a cliff: about `\$30 MW`7, where the test needs 700. The core is poisoned with xenon and doesn't want to come back. Krempel is already shouting. \"`&Raise the power! Pull the rods!`7\"",
            'history' => "At 00:28 the power fell to about 30 MW. Xenon poisoning held it down, so the operators switched off the automatic regulators and pulled control rods out by hand to bring the power back up.",
            'options' => [
                ['Abort the test and shut down', 'abort', 0, "You abort the test and shut the reactor down by the book. Krempel throws his medal ribbon into the bin. The turbine test will have to wait for the next outage. Nobody will ever know what you prevented, which is exactly how it should be."],
                ['Pull the rods: get power back', 'historic', 2, "Rod after rod comes out of the core. The power crawls up to 200 MW and stops there, sulking. The reactor is now held only by the rods it has left, and it has very few left."],
                ['Wait and see if it recovers', 'half', 1, "You wait. The xenon does not. The power stays down, and Krempel's patience runs out a lot faster than the xenon will."],
            ],
        ],
        4 => [
            'time' => '26 April 1986, 00:50',
            'scene' => "The reactivity margin comes from a computer printout that takes fifteen minutes. Young engineer `&Lyosha`7 squints at it. \"`&This says fewer rods than the minimum of fifteen. Maybe six? Maybe eight?`7\" The rules say: with fewer than fifteen, shut down. Immediately.",
            'history' => "With so many rods withdrawn, the operating reactivity margin fell below the minimum the rules allowed. The operators seem to have believed the reactor was safe as long as that number stayed above the limit, whatever the actual configuration of the core.",
            'options' => [
                ['Below 15? Rods in, test off', 'abort', 0, "You order the rods in and stop. Lyosha exhales for the first time since midnight. The reactor goes quiet and very, very boring. Boring is your new favourite word."],
                ['The printout is probably wrong', 'historic', 2, "You decide the computer is being dramatic. Lyosha slides the printout under a coffee cup, where it can't upset anyone."],
                ['Ask Krempel what he thinks', 'half', 1, "Krempel thinks the medal ceremony is on Thursday. The conversation does not get more scientific than that."],
            ],
        ],
        5 => [
            'time' => '26 April 1986, 01:15',
            'scene' => "All eight main coolant pumps are running. The water at the bottom of the core is close to boiling. To be able to repeat the test, someone has blocked the automatic trips that would shut the reactor down when the turbine stops. A red light blinks politely.",
            'history' => "The reactor ran with all eight pumps and almost no margin to boiling at the core inlet, and with several key safety systems switched off or blocked, including the emergency cooling and automatic shutdown signals.",
            'options' => [
                ['Restore the trips and shut down', 'abort', 0, "You restore the automatic trips and shut the reactor down. The red light stops blinking. Krempel files a complaint about you, which you frame."],
                ['Keep them blocked: we may repeat', 'historic', 2, "The trips stay blocked, so that if the test fails you can try again. The reactor now has nothing standing between it and its own physics except good intentions."],
                ['Run every pump harder, to be safe', 'half', 1, "More pumps, more water, more safety? The water arrives even closer to boiling. In this reactor, steam makes the power go up, not down."],
            ],
        ],
    ];
}

/** The aftermath, if the reactor is destroyed: [label, honour, text]. */
function chernobyl_aftermath(): array
{
    return [
        1 => [
            'scene' => "Firefighters arrive in their ordinary uniforms. Bits of glowing graphite lie on the roof of Unit 3. The fire chief salutes: \"`&Where do you want us?`7\"",
            'history' => "The first firefighters arrived within minutes, with no knowledge of the radiation and no protective clothing. Many of the 28 people who died of acute radiation syndrome in the following weeks were firefighters and plant staff.",
            'options' => [
                ['Find dosimeters first, then go', 1, "You send for dosimeters and rotate the crews in short shifts. It still hurts. It hurts far fewer people."],
                ['Send them up to the roof now', 0, "They go straight up. They are very brave and nobody has told them anything."],
                ['Send Krempel up first', 1, "Krempel discovers that he is not, in fact, a man of action. The firefighters get time to find dosimeters while he finds a staircase."],
            ],
        ],
        2 => [
            'scene' => "In Pripyat, 49,000 people are getting ready for a sunny Saturday: weddings, gardening, fishing. Evacuating needs permission from Moscow, and it's the weekend.",
            'history' => "The order to evacuate Pripyat came about 36 hours after the explosion. Residents were told it was for three days; most never returned.",
            'options' => [
                ['Evacuate now, without waiting', 1, "You call the buses yourself. Somebody will be very angry with you in Moscow. 49,000 people will never know how angry."],
                ['Wait for permission from Moscow', 0, "You wait for the right stamp on the right form. The children of Pripyat play outside all Saturday."],
                ['Iodine tablets, then evacuate', 1, "Iodine tablets first, then the buses. The pharmacist has never been so popular."],
            ],
        ],
        3 => [
            'scene' => "Moscow is on the line. They would like to hear that this is all a small misunderstanding.",
            'history' => "The Soviet authorities said nothing for two days. On 28 April, detectors at the Forsmark nuclear plant in Sweden went off on a worker's shoes, Sweden asked questions, and only that evening did Moscow admit an accident had happened.",
            'options' => [
                ['Tell them the truth', 1, "You tell Moscow the truth, all of it. There is a long silence, then a click. You hear later that it was useful."],
                ['"A small fire. Under control."', 0, "You report a small fire, under control. Two days later, a chemist in Sweden walks through a radiation detector on the way to brush his teeth."],
                ['Phone Sweden yourself', 1, "You phone Sweden directly. They are very polite, very surprised, and already checking their shoes."],
            ],
        ],
    ];
}

/* ------------------------------------------------------------------------ */

function chernobyl_runlog(): array
{
    $log = json_decode((string) get_module_pref('run'), true);
    return is_array($log) ? $log : [];
}

function chernobyl_log(string $key, string $label, string $kind): void
{
    $log = chernobyl_runlog();
    $log[$key] = ['label' => $label, 'kind' => $kind];
    set_module_pref('run', (string) json_encode($log));
}

function chernobyl_runevent(string $type, string $link): void
{
    global $session;
    $from = $link !== '' ? $link : 'forest.php?';
    $session['user']['specialinc'] = 'module:chernobyl';
    $op = (string) httpget('op');
    $choice = (int) httpget('pick');
    $stages = chernobyl_stages();

    switch ($op) {
        case '':
        case 'search':
            set_module_pref('seen', 1);
            output("`7The birds have gone quiet.`n`nThen you hear it: a long, rising `\$wail`7, then another, sirens echoing through the trees from somewhere they shouldn't be. Your skin prickles. Even your weapon seems to hum.`n`n");
            output("Through the pines you glimpse a grey concrete block with a red-and-white chimney, and a single lit window.");
            addnav('The sirens');
            addnav('Follow the sirens', $from . 'op=enter');
            addnav('Walk the other way, quickly', $from . 'op=flee');
            break;

        case 'flee':
            $session['user']['specialinc'] = '';
            output("`7You turn round and walk away, briskly and with great dignity. The sirens fade. Some instinct, older than you, says you did the right thing.`n`n`2(It may also have been the clever thing. You'll never know.)");
            break;

        case 'enter':
            set_module_pref('danger', 0);
            set_module_pref('run', '[]');
            output("`7The door opens onto a long room full of dials, buzzing lights and men in white coats smoking under a `\$No Smoking`7 sign. A calendar on the wall says `&25 April 1986`7. Someone hands you a clipboard and a badge: `&SHIFT SUPERVISOR, UNIT 4`7.`n`n");
            output("\"`&Finally!`7\" says a large man with a larger moustache. \"`&We have a test to run.`7\"");
            chernobyl_stage($from, 1);
            break;

        case 'stage':
            $n = (int) httpget('n');
            if (!isset($stages[$n]) || !isset($stages[$n]['options'][$choice])) {
                chernobyl_stage($from, 1);
                break;
            }
            [$label, $kind, $danger, $text] = $stages[$n]['options'][$choice];
            chernobyl_log((string) $n, $label, $kind);
            set_module_pref('danger', (int) get_module_pref('danger') + $danger);
            output("`c`b`7%s`b`c`n", $stages[$n]['time']);
            output("`7%s`n`n", $text);
            if ($kind === 'abort') {
                chernobyl_saved($from, 'aborted');
                break;
            }
            if ($n < 5) {
                addnav('Carry on');
                addnav('Next', $from . 'op=next&n=' . ($n + 1));
            } else {
                addnav('Carry on');
                addnav('01:23:04: start the test', $from . 'op=test');
            }
            break;

        case 'next':
            chernobyl_stage($from, max(1, min(5, (int) httpget('n'))));
            break;

        case 'test':
            $danger = (int) get_module_pref('danger');
            output("`c`b`726 April 1986, 01:23:04`b`c`n");
            output("`7The steam to the turbine is cut off. The turbine begins to coast down. Everyone stares at the dials.`n`n");
            if ($danger < (int) get_module_setting('danger')) {
                output("`7The power... does nothing much. The turbine slows, the diesel generators kick in, the numbers behave. Lyosha writes \"`&test complete`7\" in the log in very neat handwriting and you all go out for a cigarette under the stars.`n`n");
                chernobyl_saved($from, 'test');
                break;
            }
            output("`7The power begins to rise. Then it rises faster. Lyosha's voice goes up an octave: \"`\$Power surge!`7\"`n`n");
            output("Everyone looks at the big red button: `\$AZ-5`7, emergency shutdown. Every rod drops back into the core at once.");
            addnav('Now');
            addnav('Press AZ-5!', $from . 'op=boom&how=az5');
            addnav('Hit it with your weapon', $from . 'op=boom&how=weapon');
            addnav('Pray', $from . 'op=boom&how=pray');
            break;

        case 'boom':
            $how = (string) httpget('how');
            output("`c`b`\$01:23:40`b`c`n");
            if ($how === 'az5') {
                output("`7You press AZ-5. The rods start their long slow fall into the core, and the graphite tips at their ends go in first, pushing the water out of the bottom of the core. For a few seconds the emergency stop does the opposite of stopping.`n`n");
            } elseif ($how === 'weapon') {
                output("`7You hit the console with your %s`7. It is a very satisfying sound. Unfortunately, physics was not listening.`n`n", $session['user']['weapon']);
            } else {
                output("`7You pray. Someone presses AZ-5 for you anyway. It doesn't help, and nor, it turns out, does prayer.`n`n");
            }
            output("`\$The floor jumps. Then the roof leaves.`7 Two explosions. A thousand-tonne lid lifts and lands crooked. Glowing chunks of graphite rain down on the roof of Unit 3. Your dosimeter, which only goes up to a very small number, displays that very small number and stays there, smugly.`n`n");
            output("`7You are still standing. For now. There are decisions left.");
            chernobyl_log('6', 'The test went ahead', 'boom');
            set_module_pref('meltdowns', (int) get_module_pref('meltdowns') + 1);
            set_module_pref('danger', 0);
            chernobyl_after($from, 1, 0);
            break;

        case 'after':
            $n = (int) httpget('n');
            $honour = (int) httpget('h');
            $after = chernobyl_aftermath();
            if (!isset($after[$n]['options'][$choice])) {
                chernobyl_after($from, 1, 0);
                break;
            }
            [$label, $add, $text] = $after[$n]['options'][$choice];
            $honour += $add;
            chernobyl_log('a' . $n, $label, $add ? 'safe' : 'historic');
            output("`7%s`n`n", $text);
            if ($n < 3) {
                addnav('Carry on');
                addnav('Next', $from . 'op=afternext&n=' . ($n + 1) . '&h=' . $honour);
            } else {
                chernobyl_dead($from, $honour);
            }
            break;

        case 'afternext':
            chernobyl_after($from, max(1, min(3, (int) httpget('n'))), max(0, min(3, (int) httpget('h'))));
            break;

        default:
            $session['user']['specialinc'] = '';
            output("`7The building shimmers and is gone. Only the pines, and a faint metallic taste.");
            break;
    }
}

function chernobyl_stage(string $from, int $n): void
{
    $s = chernobyl_stages()[$n];
    output("`c`b`7%s`b`c`n", $s['time']);
    output("`7%s`n`n", $s['scene']);
    output("`^What do you do?`0");
    $order = array_keys($s['options']);
    shuffle($order);
    addnav('Decide');
    foreach ($order as $i) {
        addnav($s['options'][$i][0], $from . 'op=stage&n=' . $n . '&pick=' . $i);
    }
}

function chernobyl_after(string $from, int $n, int $honour): void
{
    $a = chernobyl_aftermath()[$n];
    output("`n`n`7%s`n`n`^What do you do?`0", $a['scene']);
    $order = array_keys($a['options']);
    shuffle($order);
    addnav('Decide');
    foreach ($order as $i) {
        addnav($a['options'][$i][0], $from . 'op=after&n=' . $n . '&h=' . $honour . '&pick=' . $i);
    }
}

/** The plant is saved: big rewards. */
function chernobyl_saved(string $from, string $how): void
{
    global $session;
    $perfect = (int) get_module_pref('danger') === 0;
    $hp = (int) get_module_setting('hp') * ($perfect ? 2 : 1);
    $gems = Random::eRand(4, 6) + ($perfect ? 2 : 0);
    $gold = 150 * (int) $session['user']['level'] + Random::eRand(0, 100);
    if (function_exists('exp_for_next_level')) {
        $exp = (int) round(0.25 * max(0, exp_for_next_level((int) $session['user']['level'], (int) $session['user']['dragonkills']) - (int) $session['user']['experience']));
    } else {
        $exp = (int) round(0.15 * (int) $session['user']['experience']);
    }
    $exp = max($exp, 50 * (int) $session['user']['level']);

    $session['user']['maxhitpoints'] += $hp;
    $session['user']['hitpoints'] += $hp;
    $session['user']['gems'] += $gems;
    $session['user']['gold'] += $gold;
    $session['user']['experience'] += $exp;
    set_module_pref('extrahps', (int) get_module_pref('extrahps') + $hp);
    set_module_pref('saves', (int) get_module_pref('saves') + 1);
    debuglog("saved Unit 4 ($how): +$hp max hp, +$gems gems, +$gold gold, +$exp exp");

    output("`n`@`bUNIT 4 IS SAFE.`b`0`n`n");
    output("`7Nobody will write songs about the night nothing happened. Krempel will not get his medal. Somewhere in Sweden, a chemist will brush his teeth on Monday morning and think about nothing at all.`n`n");
    if ($perfect) {
        output("`^A perfect shift: not one risky decision.`n");
    }
    output("`^Your maximum hit points rise permanently by %s.`n", $hp);
    output("`^You find `5%s gems`^ and `^%s gold`^ in Krempel's desk (he won't be needing his \"emergency medal fund\").`n", $gems, $gold);
    output("`^You gain `#%s experience`^.`0`n", $exp);
    addnews("`@%s`2 was the shift supervisor at `&Unit 4`2 and nothing happened. %s", $session['user']['name'], $perfect ? '`^A perfect shift.' : '`2History has been quietly rewritten.');

    addnav('Afterwards');
    addnav('What really happened?', 'runmodule.php?module=chernobyl&op=debrief');
    addnav('Back to the forest', 'forest.php');
    $session['user']['specialinc'] = '';
}

/** The reactor is destroyed and the player dies; honour (0-3) sets the price. */
function chernobyl_dead(string $from, int $honour): void
{
    global $session;
    $lost_gold = (int) $session['user']['gold'];
    $exp_pct = [0 => 0.15, 1 => 0.10, 2 => 0.10, 3 => 0.05][$honour] ?? 0.10;
    $lost_exp = (int) round((int) $session['user']['experience'] * $exp_pct);
    $lost_gems = 0;

    output("`n`\$You notice you have a lovely tan, and that you can taste metal.`n`nThen you notice you are glowing.`n`n`bYOU ARE DEAD.`b`0`n`n");
    if ($honour >= 3) {
        $lost_gold = 0;
        output("`7You did everything right after it went wrong. The people of Pripyat will never know your name, and they will grow old. You keep your gold.`n");
        addnews("`\$%s`7 died at `&Unit 4`7, but got the firefighters dosimeters, the town onto buses and the truth to Moscow. `@A hero.", $session['user']['name']);
    } elseif ($honour >= 1) {
        output("`7You did some things right after it went wrong. Some is better than none.`n");
        addnews("`\$%s`7 blew up `&Unit 4`7 in the forest. The fire is out. Mostly.", $session['user']['name']);
    } else {
        $lost_gems = min(2, (int) $session['user']['gems']);
        output("`7Moscow was told it was a small fire. The town waited. The firefighters went up without dosimeters. History will remember this version.`n");
        addnews("`\$%s`7 caused a meltdown at `&Unit 4`7 and told Moscow it was a small fire. `#Sweden's shoe detectors disagreed.", $session['user']['name']);
    }

    $session['user']['gold'] -= $lost_gold;
    $session['user']['gems'] -= $lost_gems;
    $session['user']['experience'] = max(0, (int) $session['user']['experience'] - $lost_exp);
    $session['user']['hitpoints'] = 0;
    $session['user']['alive'] = false;
    debuglog("died at Unit 4 (honour $honour): -$lost_gold gold, -$lost_gems gems, -$lost_exp exp");

    output("`n`\$You lose %s gold, %s experience%s.`0", $lost_gold, $lost_exp, $lost_gems ? sprintf(' and %d gems', $lost_gems) : '');
    addnav('Afterwards');
    addnav('What really happened?', 'runmodule.php?module=chernobyl&op=debrief');
    addnav('Daily News', 'news.php');
    $session['user']['specialinc'] = '';
}

/** Your choices next to 1986. */
function chernobyl_debrief(): void
{
    $log = chernobyl_runlog();
    $stages = chernobyl_stages();
    $after = chernobyl_aftermath();
    output("`c`b`&What really happened`b`c`n");
    output("`7The characters were made up. The decisions were real.`n`n");
    foreach ($stages as $n => $s) {
        if (!isset($log[(string) $n])) {
            continue;
        }
        $mine = $log[(string) $n];
        $mark = ['safe' => '`@', 'abort' => '`@', 'half' => '`^', 'historic' => '`$'][$mine['kind']] ?? '`7';
        output("`b`7%s`b`n", $s['time']);
        output("`7You: %s%s`7`n", $mark, $mine['label']);
        output("`71986: `&%s`7`n`n", $s['history']);
    }
    if (isset($log['6'])) {
        output("`b`701:23:40`b`n`7The emergency stop was pressed. In the RBMK design the control rods had graphite sections at their ends: entering the core, they first pushed water out of its lower part and added power for a few seconds, in a reactor that was already running away. Two explosions followed. Investigators later (INSAG-7, 1992) put the main cause on the reactor's design, and both reports blamed a missing safety culture, not just the people on shift.`n`n");
        foreach ($after as $n => $a) {
            if (!isset($log['a' . $n])) {
                continue;
            }
            $mine = $log['a' . $n];
            output("`7You: %s%s`7`n", $mine['kind'] === 'safe' ? '`@' : '`$', $mine['label']);
            output("`71986: `&%s`7`n`n", $a['history']);
        }
    }
    output("`7In memory of the operators, firefighters and liquidators of Chernobyl.`0");
    set_module_pref('run', '[]');
}

/** The debrief page ("What really happened?"), after the event has ended. */
function chernobyl_run(): void
{
    global $session;
    page_header('What really happened');
    chernobyl_debrief();
    if ($session['user']['alive']) {
        addnav('Return');
        addnav('Back to the forest', 'forest.php');
    } else {
        addnav('Daily News', 'news.php');
    }
    page_footer();
}
