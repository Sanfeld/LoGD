<?php

function specialtyrhetoric_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Rhetoric",
		"author" => "Sixf00t4",
		"version" => "20050909",
		"category" => "Specialties",
		"download"=>"http://dragonprime.net/users/Sixf00t4/specialtyrhetoric.zip",
		"description"=>"Specialty dedicated to dictation and enunciation.",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
		"settings"=> array(
			"Specialty - Rhetoric Settings,title",
			"mindk"=>"How many DKs do you need before the specialty is available?,int|0",
			"cost"=>"How many points do you need before the specialty is available?,int|0",
			"costdonation"=>"Does donation points get deducted every time the specialty is chosen?,bool|0",

      ),
      "prefs" => array(
			"Specialty - Rhetoric User Prefs,title",
			"skill"=>"Skill points in Rhetoric,int|0",
			"uses"=>"Uses of Rhetoric left,int|0",
		),
	);
	return $info;
}

function specialtyrhetoric_install(){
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
	return true;
}

function specialtyrhetoric_uninstall(){
	// Reset the specialty of anyone who had this specialty so they get to
	// rechoose at new day
	$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='RH'";
	db_query($sql);
	return true;
}

function specialtyrhetoric_dohook($hookname,$args){
	global $session,$resline;
	tlschema("fightnav");
	
	$spec = "RH";
	$name = "Rhetoric Skills";
	$ccode = "`\$";
	
	switch ($hookname) {
    
	/*case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The Rhetoric Specialty is availiable upon reaching %s Dragon Kills and %s points.");
		$str = sprintf($str, get_module_setting("mindk"),
		get_module_setting("cost"));
		output($format, $str, true);
		break;*/
	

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
			legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=$spec$resline");
			$t1 = legacy_translate_inline("Language is an ancient weapon that is as sharp as the mind.");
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
			output("`\$While others were out playing rough, you were learning about Plato and Socrates.  Your mind is your best weapon.");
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
	    $args[$spec] = "specialtyrhetoric";
		break;
		
	case "incrementspecialty":
		if($session['user']['specialty'] == $spec) {
			$new = legacy_num(legacy_get_module_pref("skill")) + 1;
			legacy_set_module_pref("skill", $new);
			$c = $args['color'];
			output("`n%sYou gain a level in `&%s%s to `#%s%s!", $c, $name, $c, $new, $c);
			$x = legacy_num($new) % 3;
			
			if ($x == 0) {
				output("`n`\$You gain an extra use point!`n");
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
			}
			
			else {
				if (3-legacy_num($x) == 1) {
					output("`n`\$Only 1 more skill level until you gain an extra use point!`n");
				}
				
				else {
					output("`n`\$Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
				}
			}
			output_notl("`0");
		}
		break;
		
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
	
	case "fightnav-specialties":
		$uses = legacy_get_module_pref("uses");
		$script = $args['script'];
		
		if ($uses > 0) {
			legacy_addnav(array("$ccode$name (%s points)`0", $uses), "");
			legacy_addnav(array("$ccode &#149; Dictionaries`7 (%s)`0", 1), 
			$script."op=fight&skill=$spec&l=1", true);
		}
		
		if ($uses > 1) {
			legacy_addnav(array("$ccode &#149; Large Words`7 (%s)`0", 2),
			$script."op=fight&skill=$spec&l=2",true);
		}
		
		if ($uses > 2) {
			legacy_addnav(array("$ccode &#149; Tongue Twisters`7 (%s)`0", 3),
			$script."op=fight&skill=$spec&l=3",true);
		}
		
		if ($uses > 4) {
			legacy_addnav(array("$ccode &#149; A Long Speech`7 (%s)`0", 5), $script."op=fight&skill=$spec&l=5",true);
		}
		break;
		
	case "apply-specialties":
		$skill = httpget('skill');
		$l = httpget('l');
		
		if ($skill==$spec){
			if (legacy_get_module_pref("uses") >= $l){
				switch($l){
					case 1:
						apply_buff('rh1',
							array(
								"startmsg"=>"`^You begin to throw dictionaries!",
								"name"=>"`%Dictionaries",
								"rounds"=>5,
								"wearoff"=>"`2You have stopped throwing dictionaries.`0",
								"minioncount"=>3,
                                "schema"=>"specialtyrhetoric"
							)
						);
						break;
						
					case 2:
						apply_buff('rh2',
							array(
								"startmsg"=>"`^{badguy}`% is confused when you use big words!",
								"name"=>"`%Big Words",
                                "rounds"=>5,
                                "badguyatkmod"=>0,
                                "wearoff"=>"they stop listenning to you.",
								"schema"=>"specialtyrhetoric"
							)
						);
						break;
						
					case 3:
						apply_buff('rh3'
							,array(
								"startmsg"=>"`^You begin saying tounge twisters.",
								"name"=>"`%Tongue Twisters",
								"rounds"=>5,
								"wearoff"=>"Your tongue is tied.",
								"atkmod"=>1.5,
								"schema"=>"specialtyrhetoric"
							)
						);
					break;
						
					case 5:
						apply_buff('rh5'
							,array(
								"startmsg"=>"`^You being a long speech, which lets you heal.",
								"name"=>"`%Long Speech",
								"rounds"=>9,
								"wearoff"=>"You have stopped healing.",
								"regen"=>$session['user']['level'],
                                "effectmsg"=>"You regenerate for {damage} health.",
                                "effectnodmgmsg"=>"You have no wounds to regenerate.",
                                "schema"=>"specialtyrhetoric"
							)
						);
					break;
				}
				
				legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
			}
			
			else {
				apply_buff('rh0',
					array(
						"startmsg"=>"You can't think of any words.",
						"rounds"=>1,
						"schema"=>"specialtyrhetoric"
					)
				);
			}
		}
		break;
	}
	return $args;
}

function specialtyrhetoric_run() {
}
?>
