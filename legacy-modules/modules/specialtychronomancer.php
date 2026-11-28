<?php

//Chronomancy module based on druid.php by Enderandrew
//Fix by Kalisiin to make this specialty increment properly with 
//Holy Redeemer's Guild and Dark Slayer's Guild

function specialtychronomancer_getmoduleinfo(){
    $info = array(
		"name" => "Specialty - Chronomancy",
		"author" => "John M, `!Enderandrew - Kalisiin Modifications",
        "version" => "2.0",
        "category" => "Specialties",
        "download"=>"By Request",
        "settings"=> array(
			"Specialty - Chronomancy Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|5",
			"cost"=>"How many points do you need before the specialty is available?,int|5",
			"costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",
      ),
      "prefs" => array(
			"Specialty - Chronomancer User Prefs,title",
			"skill"=>"Skill points in Chronomancy,int|0",
			"uses"=>"Uses of Chronomancy allowed,int|0",
        ),
    );
    return $info;
}

function specialtychronomancer_install(){
	$specialty="CH";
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

function specialtychronomancer_uninstall(){
    // Reset the specialty of anyone who had this specialty so they get to
    // rechoose at new day
    $sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='CH'";
    db_query($sql);
    return true;
}

function specialtychronomancer_dohook($hookname,$args){
    global $session,$resline;
    tlschema("fightnav");

    $spec = "CH";
    $name = "Chronomancy";
    $ccode = "`6";
    $cost = legacy_get_module_setting("cost");
    $op69 = httpget('op69');

    switch ($hookname) {

    /*case "pointsdesc":
        $args['count']++;
        $format = $args['format'];
        $str = translate("The Chronomancer Specialty is availiable upon reaching %s Dragon Kills and %s points.");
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
    
    	case "castlelib":
		if ($op69 == 'chrono'){
			output("You enter the library and are immediately swept into a vortex.`n");
			output("Time seems to move slowly around you, yet when you return to normal, you discover that you've lost`n");
			output("3 Turns.`n`n");
			output("You inspect the vortex and  began to understand the underpinnings of space and time`n");

			output("it.  You use this knowledge to gain power as a Chronomancer!`n");
			$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(3);
			legacy_set_module_pref('skill',(legacy_num(legacy_get_module_pref('skill','specialtychrono')) + 1),'specialtychrono');
			legacy_set_module_pref('uses', legacy_num(legacy_get_module_pref("uses",'specialtychrono')) + 1,'specialtychrono');
			legacy_addnav("Continue","runmodule.php?module=lonnycastle&op=library");
			}
		break;

	case "castlelibbook":
		output("Time After Time. (3 Turns)`n");
		legacy_addnav("Read a Book");
		legacy_addnav("Time After Time","runmodule.php?module=lonnycastle&op=library&op69=chrono");
	break;

    case "choose-specialty":
        if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0') {
            $pointsavailable = $session['user']['donation'];
            if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable) break;
            if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")){
            legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
            $t1 = legacy_translate_inline("Contemplating the time/space continuum");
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
            			output("Growing up as a child, you realized that no matter how late you left the house, you were always on time for school.");
			output("You realized you could sense the movement of time, and even control it to a degree. ");
			output("With some experimentation, you soon learned that you could affect the way time flows around yourself or others if they were nearby. ");
			output("Reality is no longer so fixed for you. You are starting to understand the universe from a fourth dimensional perspective. ");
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
        $args[$spec] = "specialtychronomancer";
    break;

    case "incrementspecialty":
        if($session['user']['specialty'] == $spec) {
            $new = legacy_num(legacy_get_module_pref("skill")) + 1;
            legacy_set_module_pref("skill", $new);
            $c = $args['color'];
            output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
            $x = legacy_num($new) % 3;

            if ($x == 0) {
                output("`n`6You gain an extra use point!`n");
                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
            }

            else {
                if (3-legacy_num($x) == 1) {
                    output("`n`6Only 1 more skill level until you gain an extra use point!`n");
                }

                else {
                    output("`n`6Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
                }
            }
            output_notl("`0");
        }
        break;

    case "fightnav-specialties":
        $uses = legacy_get_module_pref("uses");
        $script = $args['script'];

       if ($uses > 0) {
			legacy_addnav(array("%s%s (%s points)`0", $ccode, $name, $uses), "");
			legacy_addnav(array("%s &#149; Slow Time`7 (%s)`0", $ccode, 1),
					$script."op=fight&skill=$spec&l=1", true);
		}
		if ($uses > 1) {
			legacy_addnav(array("%s &#149; Rapid Aging`7 (%s)`0", $ccode, 2),
					$script."op=fight&skill=$spec&l=2",true);
		}
		if ($uses > 2) {
			legacy_addnav(array("%s &#149; Turn Back Time`7 (%s)`0", $ccode, 3),
					$script."op=fight&skill=$spec&l=3",true);
		}
		if ($uses > 4) {
			legacy_addnav(array("%s &#149; Freeze Time`7 (%s)`0", $ccode, 5),
					$script."op=fight&skill=$spec&l=5",true);
		}
		break;

    case "apply-specialties":
        $skill = httpget('skill');
        $l = httpget('l');

        if ($skill==$spec){
            if (legacy_get_module_pref("uses") >= $l){
                switch($l){
                    case 1:
					apply_buff('ch1', array(
						"startmsg"=>"`!You slow the passage of time.",
						"name"=>"`^Slow Time",
						"rounds"=>5,
						"wearoff"=>"Time returns to it's normal pace.",
                                                "atkmod"=>1.95,
                                                  "roundmsg"=>"{badguy} moves in slow motion.",

						"schema"=>"specialtychrono"
					));
					break;
				case 2:
					apply_buff('ch2', array(
						"startmsg"=>"`!You focus on {badguy} causing them to age horibly!",
						"name"=>"`^Rapid Aging",
						"rounds"=>5,
						"badguyatkmod"=>0.5,
						"badguydefmod"=>0.5,
						"roundmsg"=>"`!The ravages of old age have weakened {badguy}!",
						"wearoff"=>"`!{badguy} drinks some Ensure, and is back in the fight!",
						"schema"=>"specialtychrono"
					));
					break;
				case 3:
					apply_buff('ch3', array(
						"startmsg"=>"`!You reverse the flow of time around yourself.",
						"name"=>"`^Turn Back Time",
						"rounds"=>5,
						"wearoff"=>"`!You re-enter the time stream.",
                                                 "regen"=>(legacy_num($session['user']['level'])*3),
                                                  "effectmsg"=>"`1The reversal of time is erasing your wounds, you heal for {damage} points.",
						



						"schema"=>"specialtychrono"
					));
					break;
				case 5:
					apply_buff('ch5', array(
						"startmsg"=>"`!You freeze time!",
						"name"=>"`^Freeze Time",
						"rounds"=>1,
						"wearoff"=>"Time begins moving forward again.",
						"roundmsg"=>"{badguy} is frozen in place!",
						"defmod"=>5,
						"atkmod"=>5,
						"badguyatkmod"=>0,


						"schema"=>"specialtychrono"
                            )
                        );
                    break;
                }

                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
            }

            else {
                apply_buff('ch0', array(
					"startmsg"=>"`^You look at your watch and realize you're late for work.",
					"rounds"=>1,
					"schema"=>"specialtychrono"
                    )
                );
            }
        }
        break;
    }
    return $args;
}

function specialtychronomancer_run() {
}
?>
