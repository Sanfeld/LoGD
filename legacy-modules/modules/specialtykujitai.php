<?php

/*************************************************
This is totally an ego-trip for me.  The specialty of Kujitai is based on a mythical race of people
known as the Kujitai, from the land of Kujita.  They have a unique code of honor and sense of justice
which may seem brutish to outsiders, but to Kujitai, the rest of the world is too wishy-washy, and 
Kujita are simply decisive in upholding their personal code of honor and values.  The training of a 
Kujitai Warrior involves reflex training, defense, and weapons training, it is similar to a martial art.
*************************************************/

function specialtykujitai_getmoduleinfo(){
    $info = array(
        "name" => "Specialty - Kujitai Skills",
        "author" => "`1Kalisiin",
        "version" => "1.0",
        "category" => "Specialties",
        "download"=>"Contact Admin For Release",
        "settings"=> array(
            "Specialty - Kujitai Skills Settings,title",
            "mindk"=>"How many DKs do you need before the specialty is available?,int|100",
            "cost"=>"How many points do you need before the specialty is available?,int|0",
            "costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",
      ),
      "prefs" => array(
            "Specialty - Kujitai Skills User Prefs,title",
            "skill"=>"Skill points in Kujitai,int|0",
            "uses"=>"Uses of Kujitai allowed,int|0",
        ),
    );
    return $info;
}

function specialtykujitai_install(){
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

function specialtykujitai_uninstall(){
    $sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='KU'";
    db_query($sql);
    return true;
}

function specialtykujitai_dohook($hookname,$args){
    global $session,$resline;
    tlschema("fightnav");

    $spec = "KU";
    $name = "Kujitai Skills";
    $ccode = "`5";
    $cost = legacy_get_module_setting("cost");

    switch ($hookname) {

    /*case "pointsdesc":
        $args['count']++;
        $format = $args['format'];
        $str = translate("The Kujitai Skills Specialty is availiable upon reaching %s Dragon Kills and %s points.");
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
            $pointsavailable = $session['user']['donation'];
            if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") > $pointsavailable) break;
            if ($session['user']['dragonkills'] >= legacy_get_module_setting("mindk") && $pointsavailable >= legacy_get_module_setting("cost")){
            legacy_addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
            $t1 = legacy_translate_inline("The Kujitai are masters of combat and defense.");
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
            output("`5All manner of folk have heard stories of the Kujitai Warriors, but few have ever encountered them.");
            output(" The Kujitai live secluded from the rest of society, on the Island of Kujita.  Their entire lives are");
            output(" dedicated to the training and perfection of the art of combat and defense.  They have a very strict");
            output(" code of honor and sense of justice that may seem brutish to outsiders, however, the Kujitai regard the");
            output(" rest of society as wishy-washy, and unable to make the hard decisions required for a fair and just world.");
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
        $args[$spec] = "specialtykujitai";
    break;

    case "incrementspecialty":
        if($session['user']['specialty'] == $spec) {
            $new = legacy_num(legacy_get_module_pref("skill")) + 1;
            legacy_set_module_pref("skill", $new);
            $c = $args['color'];
            output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
            $x = legacy_num($new) % 3;

            if ($x == 0) {
                output("`n`5You gain an extra use point!`n");
                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
            }

            else {
                if (3-legacy_num($x) == 1) {
                    output("`n`5Only 1 more skill level until you gain an extra use point!`n");
                }

                else {
                    output("`n`5Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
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
            legacy_addnav(array("$ccode &#149; Lightning Reflexes`7 (%s)`0", 1),
            $script."op=fight&skill=$spec&l=1", true);
        }

        if ($uses > 1) {
            legacy_addnav(array("$ccode &#149; Dual Blades`7 (%s)`0", 2),
            $script."op=fight&skill=$spec&l=2",true);
        }

        if ($uses > 2) {
            legacy_addnav(array("$ccode &#149; Kujitai Katana`7 (%s)`0", 3),
            $script."op=fight&skill=$spec&l=3",true);
        }

        if ($uses > 4) {
            legacy_addnav(array("$ccode &#149; Throwing Stars`7 (%s)`0", 5), $script."op=fight&skill=$spec&l=5",true);
        }
        break;

    case "apply-specialties":
        $skill = httpget('skill');
        $l = httpget('l');

        if ($skill==$spec){
            if (legacy_get_module_pref("uses") >= $l){
                switch($l){
                    case 1:
                        apply_buff('ku1',
                            array(
                                "startmsg"=>"`5Your years of training kick in almost without a thought, and your reflexes quicken.",
                                "name"=>"`5Lightning Reflexes",
                                "rounds"=>5,
                                "wearoff"=>"Your reflexes return to normal.",
                                "atkmod"=>round(legacy_num($session['user']['level'])/5)+1,
                                "defmod"=>round(legacy_num($session['user']['level'])/5)+1,
                                "schema"=>"specialtykujitai"
                            )
                        );
                        break;

                    case 2:
                        apply_buff('ku2',
                            array(
                                "startmsg"=>"`5You slip your dual Kujitai Blades from your arm sheathes.",
                                "name"=>"`Dual Blades",
                                "rounds"=>round(legacy_num($session['user']['level'])/3,0)+3,
                                "wearoff"=>"`5 You return your Kujitai Blades to your arm sheathes.",
								"atkmod"=>round(legacy_num($session['user']['level'])/5)+3,
								"defmod"=>round(legacy_num($session['user']['level'])/5)-3,
                                "schema"=>"specialtykujitai"
                            )
                        );
                        break;

                    case 3:
                        apply_buff('ku3'
                            ,array(
                                "startmsg"=>"`5You draw out your Kujitai Katana from its sling",
                                "name"=>"`5Kujitai Katana",
                                "rounds"=>5,
                                "wearoff"=>"`2You return your Kujitai Katana to its sling.",
                  				"atkmod"=>round(legacy_num($session['user']['level'])/5)+2,
                  				"defmod"=>round(legacy_num($session['user']['level'])/5)+2,
                                "schema"=>"specialtykujitai"
                            )
                        );
                    break;

                    case 5:
                        apply_buff('ku5'
                            ,array(
                                "startmsg"=>"`5You reach into the pouches at your hips and withdraw many pointed Kujitai Throwing Stars!",
                                "name"=>"`5Throwing Stars",
                                "rounds"=>round(legacy_num($session['user']['level'])*1.5)+1,
                                "wearoff"=>"`5You run out of Stars for the time being.",
                                "atkmod"=>round(legacy_num($session['user']['level'])/3)+2,
                                "roundmsg"=>"`5You throw many sharply-pointed Kujitai Stars at your enemy!",
                                "schema"=>"specialtykujitai"
                            )
                        );
                    break;
                }

                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
            }

            else {
                apply_buff('ku0',
                    array(
                        "startmsg"=>"You call upon the teachings of Kwam, but to no avail...",
                        "rounds"=>1,
                        "schema"=>"specialtykujitai"
                    )
                );
            }
        }
        break;
    }
    return $args;
}

function specialtykujitai_run() {
}
?>
