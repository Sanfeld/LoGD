<?php

/*
		Ninja Skills...
			,,,a boon for the Ninja warrior,
				you have not been forgotten.
				
		Tower Shield
			Defense is heightened by the appearance
			of a gigantic tower-shield.

		Dual {weapon}s.
			Yup, like Dual Rake-wielding, which I
			thought was really rather funny.  It's a
			damage modifier, pretty much.

		Great {weapon}
			Weapon triples in size, the player frequently
			drops it and does mass damage to the poor
			recipient.  WHAM!

		Firing Squad
			A batallion of Eythgim Soldiers materialize
			and let rip with blunderbusses.  This is
			thanks to [backstory - see below *].

		* Yes, I'm lazy.

		~~ History ~~

		1.0.0
			Initial release.
			
		1.0.1
			A bug in the uninstall() function has been
			fixed thanks to dvd871.
			
		2.0
		   Fixed bug where specialty was not incrementing as should by use of
		   Holy Redeemr's guild and Dark Slayer's Guild - Modification by Kalisiin
			
		~~ Credits ~~
		
		Danic
			Based on his Elementalist skill.
*/

function specialtyninjaskills_getmoduleinfo(){
    $info = array(
		"name" => "Specialty - Ninjitsu",
		"author" => "killinmachine - Kalisiin Modifications",
        "version" => "2.0",
        "category" => "Specialties",
        "download"=>"By Request",
        "settings"=> array(
			"Specialty - Ninja Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|0",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
			"costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",

      ),
      "prefs" => array(
			"Specialty - Ninja Skills User Prefs,title",
			"skill"=>"Skill points in Ninja Skills,int|1",
			"uses"=>"Uses of Ninja Skills allowed,int|0",
        ),
    );
    return $info;
}

function specialtyninjaskills_install(){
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

function specialtyninjaskills_uninstall(){
    // Reset the specialty of anyone who had this specialty so they get to
    // rechoose at new day
    $sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='NJ'";
    db_query($sql);
    return true;
}

function specialtyninjaskills_dohook($hookname,$args){
    global $session,$resline;
    tlschema("fightnav");

    $spec = "NJ";
    $name = "Ninja Skills";
    $ccode = "`4";
    $cost = legacy_get_module_setting("cost");

    switch ($hookname) {

    /*case "pointsdesc":
        $args['count']++;
        $format = $args['format'];
        $str = translate("The Ninja Skills Specialty is availiable upon reaching %s Dragon Kills and %s points.");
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
            legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
            $t1 = legacy_translate_inline("From a young age you were trained in the art of war and all its weapons.");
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
            output("`3In your youth, you were taken in by a great Ninja master, he was a Master of the ways of War and you became his apprentice.");
			output("In time, much was learned from him of various forms of the Ninja art and how it mights are best applied.");
			output("One night, after a fairly brutal battle with your first mortal foe your master was slain.");
			output("Since that night, your abilities as a warrior have only strengthen as you fight your enemies with evilness in your eyes.");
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
        $args[$spec] = "specialtyninjaskills";
    break;

    case "incrementspecialty":
        if($session['user']['specialty'] == $spec) {
            $new = legacy_num(legacy_get_module_pref("skill")) + 1;
            legacy_set_module_pref("skill", $new);
            $c = $args['color'];
            output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
            $x = legacy_num($new) % 3;

            if ($x == 0) {
                output("`n`4You gain an extra use point!`n");
                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
            }

            else {
                if (3-legacy_num($x) == 1) {
                    output("`n`4Only 1 more skill level until you gain an extra use point!`n");
                }

                else {
                    output("`n`4Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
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
			legacy_addnav(array("%s &#149; Kusari-gama`7 (%s)`0", $ccode, 1), 
			$script."op=fight&skill=$spec&l=1", true);
		}
		
		if ($uses > 1) {
			legacy_addnav(array("%s &#149; Twin Blood Stained %ss`7 (%s)`0", $ccode, $session['user']['weapon'], 2),
			$script."op=fight&skill=$spec&l=2",true);
		}

		if ($uses > 2) {
			legacy_addnav(array("%s &#149; Fire Bombs`7 (%s)`0", $ccode, 3), $script."op=fight&skill=$spec&l=3",true);
		}

		if ($uses > 4) {
			legacy_addnav(array("%s &#149; Lethal Ninjas`7 (%s)`0", $ccode, 5), $script."op=fight&skill=$spec&l=5",true);
		}
    break;

    case "apply-specialties":
        $skill = httpget('skill');
        $l = httpget('l');

        if ($skill==$spec){
            if (legacy_get_module_pref("uses") >= $l){
                switch($l){
                    case 1:
						apply_buff('el1',
							array(
								"startmsg"=>"`2You pull out your kusari-gama with chain whip with an attached flash powder to ditract {badguy}.",
								"name"=>"`2Kusari-gama",
								"rounds"=>5,
								"wearoff"=>"You pull back your kusari-gama ... only to see {badguy} grinning evilly.",
								"roundmsg"=>"You slam {badguy}s skull with your kusari-gama as you watch his skull cave in.",
								"atkmod"=>2,
								"defmod"=>2,
								"schema"=>"specialtyninjaskills"
							)
						);
						break;
						
					case 2:
						apply_buff('el2',
							array(
								"startmsg"=>"`2You spin your {weapon} rapidly and suddenly, as {badguy} watches helplessly and becomes two!",
								"name"=>"`2T`@win `2B`@lood `2S`@tained {weapons}s",
								"rounds"=>10,
								"wearoff"=>"Your second {weapon} vanishes into thin air.",
								"atkmod"=>5,
								"defmod"=>2,
								"roundmsg"=>"In a quick move you swing your Twin Blood Stained {weapon} and take {badguy}s head off!", 
								"schema"=>"specialtyninjaskills"
							)
						);
						break;
						
					case 3:
						apply_buff('el3', 
							array(
								"startmsg"=>"`2You toss Fire Bombs up in the air as they land in front of {badguy}!",
								"name"=>"`4Fire Bombs",
								"rounds"=>3,
								"wearoff"=>"Your Fire Bombs simmer down to nothing but are still deadly.",
								"defmod"=>3,
								"roundmsg"=>"You drop your firebomb down {badguy}s throat and you watch his head blow off!",
								"schema"=>"specialtyninjaskills"
							)
						);
						break;

					case 5:
						apply_buff('el5',
							 array(
								"startmsg"=>"`2You motion for aid and a line of Ninja Soldiers gather behind you, {badguy} looks terrified!",
								"name"=>"`2Leathal Ninjas",
								"rounds"=>8,
								"wearoff"=>"The Ninja Soldiers disapear as quickly as they appeared.",
								"minioncount"=>5,
								"minbadguydamage"=>1,
								"maxbadguydamage"=>5,
								"effectmsg"=>"`)A Dark Ninja attacks With cunning and precision!",
								"effectnodmgmsg"=>"`)The Ninjas attack {badguy} and kills {badguy} in an instant!  `\$MISSING`) {badguy} completely.",
								"roundmsg"=>"`&You call out, \"`2Yami u chi!`&\" and your enemy becomes dust.",
								"schema"=>"specialtyninjaskills"
                            )
                        );
                    break;
                }

                legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
            }

            else {
                apply_buff('el0',
					array(
						"startmsg"=>"You summon the Dark Ninjas to aid you, only to be greeted by Devil Hanzo himself as he rips {badguy}s heart out.",
						"rounds"=>3,
						"schema"=>"specialtyninjaskills"
                    )
                );
            }
        }
        break;
    }
    return $args;
}

function specialtyninjaskills_run() {
}
?>
