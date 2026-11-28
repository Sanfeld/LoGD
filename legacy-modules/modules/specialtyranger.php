<?php

/*
Details:
 * This is a Specialty Module
 * It contains a Ranger
History Log:
 v1.0:
 o Seems to be Stable
 v1.1:
 o Buffs fixed by XChrisX - thanks:)
 v2.0: Fixed problem with Holy Redeemers Guild and Dark Slayers Guild
  not incrementing Uses of This Specialty - Modification by Kalisiin
*/

function specialtyranger_getmoduleinfo(){
    $info = array(
        "name" => "Specialty - Ranger Senses",
        "author" => "`6Admin Lexington - Kalisiin Modifications",
        "version" => "1.0",
        "category" => "Specialties",
        "download"=>"By Request",
        "settings"=> array(
            "Specialty - Ranger Settings,title",
            "mindk"=>"How many DKs do you need before the specialty is available?,int|0",
            "cost"=>"How many points do you need before the specialty is available?,int|0",
            "costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",

      ),
      "prefs" => array(
            "Specialty - Ranger  User Prefs,title",
            "skill"=>"Skill points in Ranger,int|0",
            "uses"=>"Uses of Ranger allowed,int|0",
        ),
    );
    return $info;
}

function specialtyranger_install(){
    module_addhook("choose-specialty");
    module_addhook("set-specialty");
    module_addhook("fightnav-specialties");
    module_addhook("apply-specialties");
    module_addhook("newday");
    module_addhook("incrementspecialty");
    module_addhook("specialtynames");
    module_addhook("specialtycolor");
    module_addhook("specialtymodules");
    module_addhook("dragonkill");
    module_addhook("pointsdesc");
    module_addhook("newday");
    return true;
}

function specialtyranger_uninstall(){
    // Reset the specialty of anyone who had this specialty so they get to
    // rechoose at new day
    $sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='RS'";
    db_query($sql);
    return true;
}

function specialtyranger_dohook($hookname,$args){
    global $session,$resline;
    tlschema("fightnav");

    $spec = "RS";
    $name = "Ranger Senses";
    $ccode = "`@";
    $cost = legacy_get_module_setting("cost");

    switch ($hookname) {

    /*case "pointsdesc":
        $args['count']++;
        $format = $args['format'];
        $str = translate("The Ranger Specialty is availiable upon reaching %s Dragon Kills and %s points.");
        $str = sprintf($str, get_module_setting("mindk"), $cost);
        output($format, $str, true);
        break;*/

    case "newday":
        $bonus = getsetting("specialtybonus", 1);

        if($session['user']['specialty'] == $spec) {
            if ($bonus == 1) {
                output("`n`3For being interested in %s%s`3, you gain `^1`3 extra use of `&%s%s`3 for today.`n",$ccode,$name,$ccode,$name);
            }

            else {
                output("`n`3For being interested in %s%s`3, you gain `^%s`3 extra uses of `&%s%s`3 for today.`n",$ccode,$name,$bonus,$ccode,$name);
            }
        }

        $amt = (int)(legacy_num(legacy_get_module_pref("skill")) / 3);
        if ($session['user']['specialty'] == $spec) $amt++;
        legacy_set_module_pref("uses", $amt);
        break;

    case "dragonkill":
        legacy_set_module_pref("uses", 0);
        legacy_set_module_pref("skill", 0);
    break;

    case "choose-specialty":
        if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0') {
            //$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
            $pointsavailable = $session['user']['donation'];
            if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable) break;
            if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")) {
            legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
            $t1 = legacy_translate_inline("Living in tune with nature.");
            $t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
            legacy_rawoutput("<a href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
            legacy_addnav("","newday.php?setspecialty=$spec$resline");
            } else {}
        }
        break;

    case "set-specialty":
        if($session['user']['specialty'] == $spec) {
            page_header($name);
			if (legacy_get_module_setting('costdonation') == 1) {
			$session['user']['donationspent'] = legacy_num($session['user']['donationspent']) + legacy_num($cost);
			}
            output("`@Your `&mind`@ was covered with a great `7cloud`@ until you matured.");
			output("You seemed to `!awake`@ one day, and you looked around you, to see Wolven brethren looking solemnly at you.");
			output("You lived for a time among them, but your heart yearned for more, so you went to search for your own kind, but upon meeting them, you repudiated them, for they were fighting with nature and this alarmed you.");
			output("You set yourself apart, and became `%other`@. ");
			output("`^A Ranger.`@ Running to a secluded part of a nearby forest, you wept into a grassy meadow, and gasped as others like you walked up, and howled like wolves.");
			output("From then onwards, you all hunted as one, and you learnt the ways of the Ranger.`n`n");
			output("`@You `^lost `\$rancor`@ for your `%blood`@ kind, and decided that if you could not accept the world, you would change it.");
			output("Into a hidden, pure glade you wandered, stepping through a mighty waterfall, to enter the world once more...");
        }  
    break;

    case "specialtycolor":
        $args[$spec] = $ccode;
    break;

    case "specialtynames":
        $pointsavailable = legacy_num($session['user']['donation']) - legacy_num($session['user']['donationspent']);
        if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") <= $pointsavailable){
            $args[$spec] = legacy_translate_inline($name);
        }
    break;

    case "specialtymodules":
        $args[$spec] = "specialtyranger";
    break;

    case "incrementspecialty":
        if($session['user']['specialty'] == $spec) {
            $new = legacy_num(legacy_get_module_pref("skill")) + 1;
            legacy_set_module_pref("skill", $new);
            $c = $args['color'];
            output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
            $x = legacy_num($new) % 3;

            if ($x == 0) {
                output("`n`@You gain an extra use point!`n");
                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
            }

            else {
                if (3-legacy_num($x) == 1) {
                    output("`n`@Only 1 more skill level until you gain an extra use point!`n");
                }

                else {
                    output("`n`@Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
                }
            }
            output_notl("`0");
        }
        break;

    case "fightnav-specialties":
        $uses = legacy_get_module_pref("uses");
        $script = $args['script'];

        if ($uses > 0) {
            legacy_addnav(array("$ccode$name (%s points)`0", $uses), "");
            legacy_addnav(array("$ccode &#149; Bear Necessities`7 (%s)`0", 1),
            $script."op=fight&skill=$spec&l=1", true);
        }

        if ($uses > 1) {
            legacy_addnav(array("$ccode &#149; Wolf Call`7 (%s)`0", 2),
            $script."op=fight&skill=$spec&l=2",true);
        }

        if ($uses > 2) {
            legacy_addnav(array("$ccode &#149; Tree Growth`7 (%s)`0", 3),
            $script."op=fight&skill=$spec&l=3",true);
        }

        if ($uses > 4) {
            legacy_addnav(array("$ccode &#149; Singing Bow`7 (%s)`0", 5), $script."op=fight&skill=$spec&l=5",true);
        }
        break;

    case "apply-specialties":
        $skill = httpget('skill');
        $l = httpget('l');

        if ($skill==$spec){
            if (legacy_get_module_pref("uses") >= $l){
                switch($l){
                    case 1:
							apply_buff('rs1', array(
								"startmsg"=>"`^A Bear appears!",
								"name"=>"`@Bear Necessities",
								"rounds"=>5,
								"wearoff"=>"Your Bear disappears into the undergrowth.",
								"minioncount"=>1,
								"effectmsg"=>"A gigantic Bear chases {badguy} for `^{damage}`) points.",
								"minbadguydamage"=>1,
								"maxbadguydamage"=>legacy_num($session['user']['level'])*2,
								"schema"=>"specialtyranger"
							));
						break;
						case 2:
							apply_buff('rs2', array(
								"startmsg"=>"`@You stare at `^{badguy}`@ and howl like a Wolf!",
								"name"=>"`@Wolf Call",
								"rounds"=>1,
								"wearoff"=>"You stop howling...",
								"minioncount"=>1,
								"effectmsg"=>"`^A gigantic Wolf appears, and shakes {badguy} like a doll, incurring `@{damage}`^ points.`)",
								"minbadguydamage"=>30,
								"maxbadguydamage"=>legacy_num($session['user']['dragonkills'])*3,
								"schema"=>"specialtyranger"
							));
						break;
						case 3:
							apply_buff('rs3', array(
								"startmsg"=>"`@You extend your thought into the land, and become one with it, and Trees begin to shield you!",
								"name"=>"`@Tree Growth",
								"rounds"=>5,
								"wearoff"=>"`^The Trees wither and die, as {badguy} strikes your senses down!`)",
								"lifetap"=>2,
								"atkmod"=>0,
								"defmod"=>2,
								"effectmsg"=>"`%The Trees seem to heal you by feeding you magical sap.`)",
								"effectnodmgmsg"=>"You feel a tingle as the Trees try to heal your already healthy body.",
								"effectfailmsg"=>"The Trees wail in anger at {badguy}.",
								"schema"=>"specialtyranger"
							));
						break;
						case 5:
							apply_buff('rs5', array(
								"startmsg"=>"`^You take out your Singing Bow, which emits a piercing shriek, breaking all glass objects within a five mile radius. You consider the wine at `@".getsetting("innname", LOCATION_INN)."`^... and hope it's in a barrel.",
								"name"=>"`@Singing Bow",
								"rounds"=>5,
								"wearoff"=>"{badguy}`^ throws a sheet of bad music lyrics, stopping your Singing Bow dead. You really should take some lessons yourself...`)",
								"damageshield"=>1.5,
								"minbadguydamage"=>round(legacy_num($session['user']['level'])/5),
								"minbadguydamage"=>$session['user']['level'],
								"effectmsg"=>"{badguy}`% rolls about moaning on the ground, as tantalizing siren songs sound in it's head. {badguy}`% yells for `^{damage}`% damage.",
								"effectnodmg"=>"{badguy}`& is slightly amused by your Singing Bow, but otherwise unharmed. \"`^What a rubbish trinket,`&\" you hear through your senses.",
								"effectfailmsg"=>"{badguy}`& is slightly amused by your Singing Bow, but otherwise unharmed. \"`^What a rubbish trinket,`&\" you hear through your senses.",
								"schema"=>"specialtyranger"
							));
						break;
                }

                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
            }

            else {
                apply_buff('rs0',
                    array(
                        "startmsg"=>"You can not feel the power of Nature swelling inside your stomach...or maybe that's just gas...",
                        "rounds"=>1,
                        "schema"=>"specialtyranger"
                    )
                );
            }
        }
        break;
    }
    return $args;
}

function specialtyranger_run() {
}
?>
