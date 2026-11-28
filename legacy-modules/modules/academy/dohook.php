<?php
	$name = legacy_get_module_pref("name");
	$classarray = array(
		0=>legacy_translate_inline("Squire"),
		1=>legacy_translate_inline("Knight"),
		2=>legacy_translate_inline("Warlord")
	);
	$pclassarray = array(
		0=>legacy_translate_inline("`#Paladin`0"),
		1=>legacy_translate_inline("`&Templar`0"),
		2=>legacy_translate_inline("`QBerserker`0"),
		3=>legacy_translate_inline("`1Ninja`0"),
	);
	$maxarray = array(
		0=>legacy_get_module_setting("knight"),
		1=>legacy_get_module_setting("warlord"),
		2=>legacy_get_module_setting("max")
	);
	$class = legacy_get_module_pref("class");
	if (legacy_get_module_setting("exp") != 0){
		$exp = 1-(legacy_num(legacy_get_module_setting("exp"))/100);
	}else{
		$exp = 1;
	}
	$min = legacy_get_module_setting("mindmg");
	$max = legacy_get_module_setting("maxdmg");
	// Apply flux based on Squire's level and class
	$bk = (legacy_num(legacy_get_module_setting("boost-knight"))/100);
	$bw = (legacy_num(legacy_get_module_setting("boost-warlord"))/100);
	$minion = 1;
	$mindmg = legacy_num($min)+legacy_num(legacy_get_module_pref("level"));
	switch (legacy_get_module_pref("class")){
		case 0:
			$maxdmg = legacy_num($max)+legacy_num(legacy_get_module_pref("level"));
			break;
		case 1:
			$maxdmg = round(legacy_num($max)+legacy_num(legacy_get_module_pref("level"))*legacy_num($bk));
			break;
		case 2:
			$maxdmg = round(legacy_num($max)+legacy_num(legacy_get_module_pref("level"))*legacy_num($bw));
			$minion = 2; // Two Blades
			break;
		}
	$minstat = $mindmg;
	$maxstat = $maxdmg;
	// Applying miss calculation
	if (e_rand(1,100) > legacy_get_module_pref("acc")){
		$mindmg = 0;
		$maxdmg = $max;
	}
	switch ($hookname){
		case "footer-hof":
			if (legacy_get_module_setting("hof")){
				legacy_addnav("Warrior Rankings");
				legacy_addnav("Strongest Squires","runmodule.php?module=academy&op=hof");
			}
			break;
	case "pvpadjust":
		if (legacy_get_module_pref("active","academy",$args['acctid'])) {
			$name2 = legacy_get_module_pref("name","academy",$args['acctid']);
			$badname = "`\$".$args['creaturename']."`\$'s companion ".legacy_get_module_pref("name","academy",$args['acctid']);
			$class = legacy_get_module_pref("class","academy",$args['acctid']);
			$mindmg2 = legacy_num($min)+legacy_num(legacy_get_module_pref("level","academy",$args['acctid']));
			switch (legacy_get_module_pref("class","academy",$args['acctid'])) {
				case 0:
					$maxdmg2 = legacy_num($max)+legacy_num(legacy_get_module_pref("level","academy",$args['acctid']));
					$minion = 1;
				break;
				case 1:
					$maxdmg2 = round(legacy_num($max)+legacy_num(legacy_get_module_pref("level","academy",$args['acctid']))*legacy_num($bk));
					$minion = 1;
				break;
				case 2:
					$maxdmg2 = round(legacy_num($max)+legacy_num(legacy_get_module_pref("level","academy",$args['acctid']))*legacy_num($bw));
					$minion = 2; // Two Blades
				break;
			}
			$minstat2 = $mindmg2;
			$maxstat2 = $maxdmg2;
			// Applying miss calculation
			if (e_rand(1,100) > legacy_get_module_pref("acc","academy",$args['acctid'])){
				$mindmg2 = 0;
				$maxdmg2 = $max;
			}
			if (legacy_get_module_pref("pclass","academy",$args['acctid']) == 0){
				apply_buff("badguysquire", array(
					"name"=>$badname,
					"startmsg"=>sprintf_translate("`\$%s `4readies his weapon.",$name2),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"minioncount"=>$minion,
					"mingoodguydamage"=>$mindmg2,
					"maxgoodguydamage"=>$maxdmg2,
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`\$%s `4strikes `#{goodguy} `4for `\${damage}`4 damage!",$name2),
					"effectnodmgmsg"=>sprintf_translate("`#{goodguy} `^narrowly dodges the weapon of `\$%s",$name2),
					"effectfailmsg"=>sprintf_translate("`#{goodguy} `^narrowly dodges the weapon of `\$%s",$name2),
					"schema"=>"module-academy",
					)
				);
			} elseif (legacy_get_module_pref("pclass","academy",$args['acctid']) == 1) { //templar
				apply_buff("badguysquire", array(
					"name"=>$badname,
					"startmsg"=>sprintf_translate("`\$%s `5casts a `&protection spell`5 on `\${badguy}!`0",$name2),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"minioncount"=>1,
					"maxbadguydamage"=>($mindmg2==0?0:-legacy_num($maxdmg2)/2),
					"badguydefmod"=>($mindmg2==0?1:1.2),
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectfailmsg"=>sprintf_translate("`\$%s`5's spell regenerates `\${badguy}`5 for `&{damage}`5 hitpoints!`0",$name2),
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,50) == 25) { //templar special
					$hp = - legacy_num($args['playerstarthp']) + legacy_num($args['creaturehealth']);
					apply_buff("badguysquire-templar", array(
						"name"=>"`b`&Divine Blessing`0`b",
						"rounds"=>e_rand(1,5),
						"minbadguydamage"=>-legacy_num($hp),
						"maxbadguydamage"=>-legacy_num($hp),
						"expireafterfight"=>1,
						"badguydefmod"=>2.0,
						"minioncount"=>1,
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectfailmsg"=>sprintf_translate("`\$%s`5's spell completely refreshes `\${badguy}!`0",$name2),
						"schema"=>"module-academy",
						)
					);
				}
			} elseif (legacy_get_module_pref("pclass","academy",$args['acctid']) == 2) { //berserker
				apply_buff("badguysquire", array(
					"name"=>$badname,
					"startmsg"=>sprintf_translate("`\$%s `4charges wildly at `#{goodguy}`4!`0",$name2),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"mingoodguydamage"=>round(($mindmg2==0?0:e_rand(0,$minstat2)*legacy_num(legacy_get_module_setting("boost-berserker"))/100)),
					"maxgoodguydamage"=>round(($mindmg2==0?0:legacy_num($maxstat2)*legacy_num(legacy_get_module_setting("boost-berserker"))/100)),
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`\$%s `4strikes a `odevastating`4 blow against `#{goodguy} `4for `\${damage}`4 damage!`0",$name2),
				    "effectnodmgmsg"=>sprintf_translate("`#{goodguy} `^easily dodges the axe of `\$%s",$name2),
					"minioncount"=>1,
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,50) == 25) { //berserker special
					apply_buff("badguysquire-berserker", array(
						"name"=>"`b`\$Berserk Mode`0`b",
						"rounds"=>e_rand(0,2),
						"expireafterfight"=>1,
						"mingoodguydamage"=>round(legacy_num($minstat2)*legacy_num(legacy_get_module_setting("boost-berserker"))/25),
						"maxgoodguydamage"=>round(legacy_num($maxstat2)*legacy_num(legacy_get_module_setting("boost-berserker"))/25),
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectmsg"=>sprintf_translate("`\$%s `4strikes a `b`\$LETHAL`b`4 blow against `#{goodguy} `4for `\${damage}`4 damage!",$name2),
						"minioncount"=>1,
						"schema"=>"module-academy",
						)
					);
				}
			} elseif (legacy_get_module_pref("pclass","academy",$args['acctid']) == 3) { //ninja
				apply_buff("badguysquire", array(
					"name"=>$badname,
					"startmsg"=>sprintf_translate("`i`\$%s `%swings his twin shinobigatanas at `#{goodguy}`%!`i",$name2),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"mingoodguydamage"=>round(($mindmg2==0?$min:$minstat2)*legacy_num(legacy_get_module_setting("boost-ninja"))/100),
					"maxgoodguydamage"=>round(legacy_num($maxstat2)*legacy_num(legacy_get_module_setting("boost-ninja"))/100),
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`i`\$%s `%strikes a swift blow against `#{goodguy} `%for `\${damage}`% damage!`i",$name2),
				    "effectnodmgmsg"=>sprintf_translate("`i`#{goodguy} `^skillfully dodges one of the blades of `\$%s`i",$name2),
					"minioncount"=>e_rand(2,4),
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,50) == 25) { //ninja special
					apply_buff("badguysquire-ninja", array(
						"name"=>"Shurikenjutsu",
						"rounds"=>1,
						"expireafterfight"=>1,
						"mingoodguydamage"=>0,
						"maxgoodguydamage"=>legacy_num($maxstat2)*legacy_num(legacy_get_module_setting("boost-ninja"))/120,
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectmsg"=>sprintf_translate("`i`\$%s `%throws a shuriken at `#{goodguy}, `%dealing `\${damage}`% damage!`0`i",$name2),
					    "effectnodmgmsg"=>"`i`#{goodguy} `^skillfully dodges one of the Shurikens.`i`0",
						"minioncount"=>e_rand(5,11),
						"schema"=>"module-academy",
						)
					);
				}
			}
		}
		break;
		case "creatureencounter":
			$buffarray = array(0=>1.05,1=>$bk,2=>$bw);
			if (legacy_get_module_pref("active") && !legacy_get_module_pref("dead")){
				$args['creatureexp'] = round(legacy_num($args['creatureexp'])*legacy_num($exp),0);
				$args['creatureattack'] = round(legacy_num($args['creatureattack'])*($buffarray[$class]));
				$args['creaturedefense'] = round(legacy_num($args['creaturedefense'])*($buffarray[$class]));
				$args['creaturehealth'] = round(legacy_num($args['creaturehealth'])*($buffarray[$class]));
			}
			break;
		case "newday":
			if (legacy_get_module_pref("active") && !legacy_get_module_pref("dead")){
				if (e_rand(1,100) <= legacy_num(legacy_get_module_pref("level"))*5){
					apply_buff("academy", array(
							"name"=>sprintf_translate("%s's Melody",$name),
							"roundmsg"=>sprintf_translate("The tune of %s's melody empowers you.",$name),
							"rounds"=>e_rand(5,30),
							"atkmod"=>1.1,
							"defmod"=>1.1,
							"wearoff"=>sprintf_translate("The tune of %s's melody slowly fades amongst the wind...",$name),
							"schema"=>"module-academy",
						)
					);
				}
			}
			legacy_set_module_pref("tacc",0);
			break;
		case "battle":
			if (!legacy_get_module_setting("training") && $args['type'] == 'train') break;
			if (legacy_get_module_pref("active") && !legacy_get_module_pref("dead") && !legacy_get_module_pref("pclass")){
				apply_buff("battle-academy", array(
					"name"=>$name,
					"startmsg"=>sprintf_translate("%s `6readies his weapon.",$name),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"minioncount"=>$minion,
					"minbadguydamage"=>$mindmg,
					"maxbadguydamage"=>$maxdmg,
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`&%s `6strikes `\${badguy} `6for `^{damage}`6 damage!",$name),
				      "effectnodmgmsg"=>sprintf_translate("`\${badguy} `6narrowly dodges the weapon of `&%s",$name),
					"effectfailmsg"=>sprintf_translate("`\${badguy} `6narrowly dodges the weapon of `&%s",$name),
					"schema"=>"module-academy",
					)
				);
			} elseif (legacy_get_module_pref("pclass") == 1 && !legacy_get_module_pref("dead")) { //templar
				apply_buff("battle-academy", array(
					"name"=>$name,
					"startmsg"=>sprintf_translate("%s `rcasts a `&protection spell`r on you!`0",$name),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"regen"=>($mindmg==0?0:e_rand(1,$maxdmg)),
					"defmod"=>($mindmg==0?1:1.2),
					"minioncount"=>1,
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`&%s`r's spell regenerates you for `&{damage}`% hitpoints!`0",$name),
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,25) == 25) { //templar special
					apply_buff("battle-academy-templar", array(
						"name"=>"`b`&Divine Blessing`0`b",
						"rounds"=>e_rand(1,5),
						"regen"=>999999,
						"expireafterfight"=>1,
						"defmod"=>2.0,
						"minioncount"=>1,
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectmsg"=>sprintf_translate("`&%s`%'s spell completely refreshes you!`0",$name),
						"schema"=>"module-academy",
						)
					);
				}
			} elseif (legacy_get_module_pref("pclass") == 2 && !legacy_get_module_pref("dead")) { //berserker
				apply_buff("battle-academy", array(
					"name"=>$name,
					"startmsg"=>sprintf_translate("%s `4charges wildly at {badguy}`4!`0",$name),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"minbadguydamage"=>round(($mindmg==0?0:e_rand(0,$minstat)*legacy_num(legacy_get_module_setting("boost-berserker"))/100)),
					"maxbadguydamage"=>round(($mindmg==0?0:legacy_num($maxstat)*legacy_num(legacy_get_module_setting("boost-berserker"))/100)),
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`&%s `4strikes a `Qdevastating`4 blow against `\${badguy} `4for `^{damage}`4 damage!`0",$name),
				    "effectnodmgmsg"=>sprintf_translate("`\${badguy} `Qeasily dodges the axe of `&%s",$name),
					"minioncount"=>1,
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,25) == 25) { //berserker special
					apply_buff("battle-academy-berserker", array(
						"name"=>"`b`\$Berserk Mode`0`b",
						"rounds"=>e_rand(0,2),
						"expireafterfight"=>1,
						"minbadguydamage"=>round(legacy_num($minstat)*legacy_num(legacy_get_module_setting("boost-berserker"))/25),
						"maxbadguydamage"=>round(legacy_num($maxstat)*legacy_num(legacy_get_module_setting("boost-berserker"))/25),
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectmsg"=>sprintf_translate("`&%s `4strikes a `b`\$LETHAL`b`4 blow against `\${badguy} `4for `^{damage}`4 damage!",$name),
						"minioncount"=>1,
						"schema"=>"module-academy",
						)
					);
				}
			} elseif (legacy_get_module_pref("pclass") == 3 && !legacy_get_module_pref("dead")) { //ninja
				apply_buff("battle-academy", array(
					"name"=>$name,
					"startmsg"=>sprintf_translate("`i%s `1 swings his twin shinobigatanas at {badguy}`1!`i",$name),
					"rounds"=>-1,
					"expireafterfight"=>1,
					"minbadguydamage"=>round(($mindmg==0?$min:$minstat)*legacy_num(legacy_get_module_setting("boost-ninja"))/100),
					"maxbadguydamage"=>round(legacy_num($maxstat)*legacy_num(legacy_get_module_setting("boost-ninja"))/100),
					"allowinpvp"=>legacy_get_module_setting("pvp"),
					"effectmsg"=>sprintf_translate("`i`&%s `1strikes a swift blow against `\${badguy} `1for `^{damage}`1 damage!`i",$name),
				    "effectnodmgmsg"=>sprintf_translate("`i`\${badguy} `!skillfully dodges one of the blades of `&%s`i",$name),
					"minioncount"=>e_rand(2,4),
					"schema"=>"module-academy",
					)
				);
				if (e_rand(1,25) == 25) { //ninja special
					apply_buff("battle-academy-ninja", array(
						"name"=>"Shurikenjutsu",
						"rounds"=>1,
						"expireafterfight"=>1,
						"minbadguydamage"=>0,
						"maxbadguydamage"=>legacy_num($maxstat)*legacy_num(legacy_get_module_setting("boost-ninja"))/120,
						"allowinpvp"=>legacy_get_module_setting("pvp"),
						"effectmsg"=>sprintf_translate("`i`&%s `1throws a shuriken at `\${badguy}, `1dealing `^{damage}`1 damage!`0`i",$name),
					    "effectnodmgmsg"=>"`i`\${badguy} `!skillfully dodges one of the Shurikens.`i`0",
						"minioncount"=>e_rand(5,11),
						"schema"=>"module-academy",
						)
					);
				}
			}
			break;
	//	case "battle-victory":
	//		strip_buff("battle-academy");
	//		break;
		case "shades":
		case "graveyard":
		case "ancienthall":
                case "Temple":
			if (legacy_get_module_pref("active") && httpget('module') != "battlearena"){
				if (!legacy_get_module_pref("dead")){
					output("`n`n`)Sadly, %s `)has lost his life, trying to defend your body.`n",$name);
					debuglog("'s Squire is dead.");
				}
				legacy_set_module_pref("dead",1);
			}
			strip_buff("battle-academy");
			break;
		case "biostat":
			if (legacy_get_module_pref("user_bio","academy",$args['acctid']) 
				&& legacy_get_module_pref("active","academy",$args['acctid'])){
				$name = legacy_get_module_pref("name","academy",$args['acctid']);
				$class = legacy_get_module_pref("class","academy",$args['acctid']);
				$pclass = legacy_get_module_pref("pclass","academy",$args['acctid']);
				$level = legacy_get_module_pref("level","academy",$args['acctid']);
				$acc = legacy_get_module_pref("acc","academy",$args['acctid']) . "%";
				if ($class == 2) {
					$classout = $pclassarray[$pclass];
				} else {
					$classout = $classarray[$class];
				}
				if ($name != "")	output("`^%s`^'s Name: `@%s`0`n",$classout,$name);
				output("`^%s`^'s Level: `@%s`0`n",$classout,$level);

				output("`^%s`^'s Accuracy: `@%s`0`n",$classout,$acc);
			}
			break;
		case "dragonkill":
		case "training-victory":
			if (legacy_get_module_pref("active") && !legacy_get_module_pref("dead")){
				$levelsetting = legacy_get_module_setting("level");
				$levelpref = legacy_get_module_pref("level");
				$levelsincelevel = legacy_get_module_pref("lsl");
				if ($levelpref < $maxarray[$class]){
					if ($levelsincelevel != $levelsetting){
						output("`n`%%s `^is slowly becoming stronger!`n",$name);
						$levelsincelevel++;
						legacy_set_module_pref("lsl",$levelsincelevel);
					}else{
						output("`n`%%s `^should be able to level up now!`n",$name);
					}
				}else{
					output("`n%s has become the strongest he can be...`n",$name);
				}
			}
			break;			
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("academyloc")){
				tlschema($args['schemas']['fightnav']);
				legacy_addnav($args['fightnav']);
				tlschema();
				legacy_addnav("Dycedarg's Academy","runmodule.php?module=academy&op=enter");
			}
			break;
		case "changesetting":
			if ($args['setting'] == "villagename"){
				if ($args['old'] == legacy_get_module_setting("academyloc")){
					legacy_set_module_setting("academyloc",$args['new']);
				}
			}
			break;
		/*case "charstats":
			$classarray = array(0=>translate_inline("`@Squire"),1=>translate_inline("`&Knight"),2=>translate_inline("`tWarlord"));
			if (get_module_pref("class") == 2) {
				$classout = $pclassarray[get_module_pref("pclass")];
				if (get_module_pref("pclass") == 2) {
					$minstat = 0;
					$maxstat = round($maxstat * get_module_setting("boost-berserker") / 100);
				} elseif (get_module_pref("pclass") == 3) {
					$minstat = round($minstat * get_module_setting("boost-ninja") / 100);
					$maxstat = round($maxstat * get_module_setting("boost-ninja") / 100);
				}elseif (get_module_pref("pclass") == 1) {
					$minstat = "";
					$maxstat = "";
				}
			} else {
				$classout = $classarray[$class];
			}
			if (get_module_pref("user_showstats") && get_module_pref("active")){
				$alive = translate_inline(get_module_pref("dead")==1?" `\$[Dead]":"");
				$title = sprintf("%s Info".$alive,$classout);
				$status = translate_inline("Status");
				$level = translate_inline("`b`&Level:`b`^ ");
				$attack = translate_inline("`&`bAttack:`b`^ ");
				$train = translate_inline("Train Accuracy");
				$acc = translate_inline("`&`bHit %:`b`^ ");
				setcharstat($title,$name,$level.get_module_pref("level"));
				setcharstat($title,$attack.$minstat."-".$maxstat,$acc.get_module_pref("acc"));
				if (get_module_pref("lsl") == get_module_setting("level")) {
					$cond = translate_inline("Yes");
					$ready = translate_inline("Ready to Level");
					setcharstat($title,$ready,$cond);
				}
				if ($acc<get_module_setting("miss"))
					setcharstat($title,$train,translate_inline(get_module_pref("tacc")==1?"Unable":"Able")) ;
			}
			break;*/
		}
?>