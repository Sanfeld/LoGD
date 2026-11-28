<?php
	global $session;

	checkday();
	page_header("Battle Arena");
	output("`c`b`&Battle Arena`0`b`c`n`n");

	$ubattlepoints = legacy_get_module_pref('battlepoints');
	$fee=legacy_get_module_setting('fee');
	$op = httpget('op');
	$gladiators=array();
	array_push($gladiators,array("name"=>"`2Cicero","level"=>"9","battlepoints"=>-500,"dks"=>0,"weapon"=>legacy_translate_inline("an Iaculum")));
	array_push($gladiators,array("name"=>"`@Vibius","level"=>"10","battlepoints"=>12,"dks"=>1,"weapon"=>legacy_translate_inline("a Spiked Club")));
	array_push($gladiators,array("name"=>"`2Quintus","level"=>"11","battlepoints"=>36,"dks"=>2,"weapon"=>legacy_translate_inline("a Sica")));
	array_push($gladiators,array("name"=>"`@Cassius","level"=>"12","battlepoints"=>72,"dks"=>3,"weapon"=>legacy_translate_inline("a Stave")));
	array_push($gladiators,array("name"=>"`3Lucius","level"=>"13","battlepoints"=>120,"dks"=>4,"weapon"=>legacy_translate_inline("Pikes")));
	array_push($gladiators,array("name"=>"`@Aurelius","level"=>"14","battlepoints"=>180,"dks"=>5,"weapon"=>legacy_translate_inline("a Hasta")));
	array_push($gladiators,array("name"=>"`\$Proximo","level"=>"15","battlepoints"=>336,"dks"=>7,"weapon"=>legacy_translate_inline("a Harpoon")));
	array_push($gladiators,array("name"=>"`4Maximus","level"=>"15","battlepoints"=>1000,"dks"=>9,"weapon"=>legacy_translate_inline("a Gladius")));
	array_push($gladiators,array("name"=>"`2Optimus","level"=>"16","battlepoints"=>1600,"dks"=>12,"weapon"=>legacy_translate_inline("a Gladius")));
	array_push($gladiators,array("name"=>"`@Ultimus","level"=>"17","battlepoints"=>2000,"dks"=>16,"weapon"=>legacy_translate_inline("a Gladius")));

	switch ($op) {
	
	case "lounge":
		output("`c`b`&Veteran's Lounge`0`b`c`n`n");
		require_once("lib/commentary.php");
		addcommentary();
		viewcommentary("battlearena","Boast here",20,"boasts");
		legacy_addnav("Back to the Arena","runmodule.php?module=battlearena");
		break;

	case "rank":
		output("`3The following warriors have proven themselves in battle.`n`n");
		$sql = "SELECT userid,name,value FROM " . db_prefix('module_userprefs') . " LEFT JOIN " . db_prefix('accounts') . " ON (acctid = userid) WHERE modulename='battlearena' AND setting='battlepoints' and value > 0 ORDER BY value + 0 DESC,name";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
		  	$row = db_fetch_assoc($result);
			output("%s `7has %s `7battlepoints.`n",$row['name'],number_format($row['value']));
		}
		legacy_addnav("Continue","runmodule.php?module=battlearena");
		break;

	case "pay":
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($fee);
		$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1);
		output("`cYou must choose your Opponent.`c");
		legacy_addnav("Choose your opponent");
		while (list($key,$val) = each ($gladiators))
			{
			if ($ubattlepoints>=$val['battlepoints'] && $session['user']['dragonkills']>=$val['dks']) legacy_addnav(array("%s) %s`0 `3Level %s`0`n",legacy_num($key)+1,$val['name'],$val['level']),"runmodule.php?module=battlearena&op=prepare&who=$key");
			}
		villagenav();
		break;

	case "win":
		$number = httpget('who');
		output("`&Congratulations! You have beaten %s`&!  You have been awarded %s %s!`n",$gladiators[$number]['name'],legacy_num($number)+1,legacy_translate_inline(($number==0?"battlepoint":"battlepoints")));
		$winnings=e_rand(75+(legacy_num($number)*15),100+(legacy_num($number)*75));
		if ($number>7) $winnings= legacy_num($winnings) + legacy_num(e_rand(0,200)); //little extra for the though ones
		output("Your winnings total %s gold!`n",$winnings);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($winnings);
		$ubattlepoints= legacy_num($ubattlepoints) + legacy_num(legacy_num($number)+1);
		$winnings = e_rand(75,100);
		legacy_addnews("%s`7 has beaten %s`7 in the Battle Arena!",$session['user']['name'],$gladiators[$number]['name']);
		if ($session['user']['hitpoints']<$session['user']['maxhitpoints']) output("`# The Arena healers heal your wounds.");
		if ($session['user']['hitpoints']==$session['user']['maxhitpoints']){
			$bonus=50;
			output("`4Perfect Fight! You get a bonus of %s gold!`n",$bonus);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($bonus);
		}
		legacy_set_module_pref("battlepoints",$ubattlepoints);
		$session['user']['hitpoints']=$session['user']['maxhitpoints'];
		battlearena_isnewleader();
		legacy_addnav("Continue","runmodule.php?module=battlearena");
		break;

	case "loose":
		$number = httpget('who');
		$ubattlepoints= legacy_num($ubattlepoints) - legacy_num(legacy_num($number)+1);
		output("`&You have lost to %s`&.`n",$gladiators[$number]['name']);
		legacy_addnews("%s`0 has lost to %s`0 at the Battle Arena.",$session['user']['name'],$gladiators[$number]['name']);
		output("`#The Arena healers heal your wounds.`n");
		legacy_set_module_pref("ubattlepoints",$ubattlepoints);
		$session['user']['hitpoints']=$session['user']['maxhitpoints'];
		battlearena_isnewleader();
		legacy_addnav("Continue","runmodule.php?module=battlearena");
		break;
	case "prepare":
		$number=(httpget('who'));
		legacy_set_module_pref('who',$number);
		//set up the roots
		$badguy = array("creaturename"=>$gladiators[$number]['name']."`0"
						,"creaturelevel"=>$gladiators[$number]['level']
      					,"creatureweapon"=>$gladiators[$number]['weapon']
      					,"creatureattack"=>70+(legacy_num($number)*5)
      					,"creaturedefense"=>70+(legacy_num($number)*5)
      					,"creaturehealth"=>120+(legacy_num($number)*20)
      					,"creaturegold"=>0
      					,"diddamage"=>0);
		//and now buff him up a bit
		if ($number>6) {

			$badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num(e_rand(1,160)+legacy_num($session['user']['hitpoints']));
			$badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num(e_rand(0,50));
			$badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num(e_rand(0,50));
			if ($number>7) {
				$badguy['creaturelevel']= legacy_num($badguy['creaturelevel']) + legacy_num(e_rand(1,2));
				if ($badguy['creaturelevel'] == legacy_num($gladiators[$number]['level'])+2) output("`\$`b%s`\$ levels up!`b`n",$gladiators[$number]['name']);			
				$badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num(300*(legacy_num($number)-7));			
				if ($badguy['creatureattack'] < $session['user']['attack']) $badguy['creatureattack'] = (legacy_num($session['user']['attack']) + e_rand(5,25));
				if ($badguy['creaturehealth'] < $session['user']['hitpoints']) $badguy['creaturehealth'] = (legacy_num($session['user']['hitpoints']) + e_rand(5,250));
				} else {
				if ($badguy['creatureattack'] < $session['user']['attack']) $badguy['creatureattack'] = (legacy_num($session['user']['attack']) + e_rand(5,15));
				if ($badguy['creaturehealth'] < $session['user']['hitpoints']) $badguy['creaturehealth'] = (legacy_num($session['user']['hitpoints']) + e_rand(5,150));				
				}
			} else {
			$badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num(e_rand(1,50+(legacy_num($number)*10)));
			$badguy['creaturelevel']= legacy_num($badguy['creaturelevel']) + legacy_num(1);
			$badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num(5);
			$badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num(e_rand(1,50));
			}
			debug($badguy);
    	$session['user']['badguy']=createstring($badguy);
		//Opponent is now set up
		$skill = httpget('skill');
		if ($skill!="" && (bool)legacy_get_module_setting("allowspecial") == false){
		output("Your honor prevents you from using any special ability");
		$skill="";
		httpset('skill', $skill);
		}
		legacy_set_module_pref('crhealth',$badguy['creaturehealth']);
		output("`#You are led down to the battle arena, and literally thrown in.`n");
		output("`#The crowd roars with delight as you are thrown into the arena.`n");
		output("%s `#comes at you in a fury, and the battle begins.`n",$badguy['creaturename']);
		legacy_set_module_pref('healthtemp', $badguy['creaturehealth']);
		if ((bool)legacy_get_module_setting("allowspecial") == false){
			include("battle.php");
			suspend_buffs('allowintrain',"`\$Your honor prevents you from using special abilities!`0");
		}

	case "fight":
		$battle=true;
		break;
	default:
		legacy_set_module_pref('health',$session['user']['hitpoints']);
		legacy_set_module_pref('newfight',true);
		output("`3The Battle Arena is full of spectators, the noise is deafening.  There are warriors ");
		output("fighting in the center arena. There is a door marked Veteran's Lounge. You notice a plaque on the wall.`n");
		$leader = legacy_get_module_setting('leader');
		if ($leader != 0) {
			$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$leader'";
			$result = db_query_cached($sql, "battleleader");
			$row = db_fetch_assoc($result);
			$plaque = $row['name'];
		}
		output("`7On the Plaque it says Battle Arena Champion ");
		if ($plaque <> ""){
			output_notl("$plaque`7.`n");
		}else{
			output("no one.`n");
		}
		output("`#At the registration table you see that you can fight the following warriors.`n");
		while (list($key,$val) = each ($gladiators))
			{
			if ($ubattlepoints>=$val['battlepoints'] && $session['user']['dragonkills']>=$val['dks']) 
				output("%s`0 `3 Level %s`0`n",$val['name'],$val['level']);
			}
		output("`n`#Battling at the arena takes 1 turn.`n");
		output("`3It is recommended you be in your best condition when you battle.`n");
		output("`#You are required to pay an entry fee to battle in the arena.`n");
		if ($session['user']['gold'] < 1) output("However you notice that your pockets are empty.`n");
		if ($session['user']['gold'] > 0 and $session['user']['gold'] <$fee) output("However you notice that you don't have enough gold.`n");
		if ($session['user']['gold'] >= $fee and $session['user']['turns'] > 0) legacy_addnav(array("Pay Entry Fee (%s gold)",$fee),"runmodule.php?module=battlearena&op=pay");
		if ($ubattlepoints > 120 and $session['user']['dragonkills'] > 4) legacy_addnav("Veterans Lounge","runmodule.php?module=battlearena&op=lounge");
		legacy_addnav("Rankings","runmodule.php?module=battlearena&op=rank");
		villagenav();
		break;
	}
	
	if ($battle){
		require_once("battle.php");
		$session['user']['specialinc'] = "module:battlearena";
		if ($victory){
			if ((bool)legacy_get_module_setting("allowspecial") == false){
				unsuspend_buffs('allowintrain',"`&You are now free to use your buffs again.`0");
			}
			output("`n`7You have beaten `^%s`7.`n",$badguy['creaturename']);
			output("`#The crowd chants \"%s `#%s`#.\"`n",$session['user']['name'],$session['user']['name']);
			output("`6Announcer: %s`6 deals the final blow!",$session['user']['name']);
			legacy_addnav("Continue","runmodule.php?module=battlearena&op=win&who=".legacy_get_module_pref('who'));
			output("`n`n`3Your health: `n");
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
				}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				if ($session['user']['hitpoints'] > legacy_num($session['user']['maxhitpoints']) * legacy_num($i)){
					$bar.="<img src=\"./images/chart.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 12px;\">";
					}
				}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			output("`n%s`3 health: `n",$badguy['creaturename']);
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
				}
			output_notl("%s",$bar,true);
			output_notl("`n`n");
			$badguy=array();
			$session['user']['badguy']="";
			$session['user']['specialinc']="";
			legacy_set_module_pref('healthtemp', 0);
		} elseif ($defeat){
			if ((bool)legacy_get_module_setting("allowspecial") == false){
				unsuspend_buffs('allowintrain',"`&You are now free to use your buffs again.`0");
			}
			output("`n`7You have been beaten by `^%s `7.`n",$badguy['creaturename']);
			output("`#The crowd chants \"%s `#%s`#.\"`n",$badguy['creaturename'],$badguy['creaturename']);
			output("`6Announcer: %s`6 deals the final blow!",$badguy['creaturename']);
			$session['user']['hitpoints']=1;
			$who=$badguy['creaturename'];
			legacy_addnav("Continue","runmodule.php?module=battlearena&op=loose&who=".legacy_get_module_pref('who'));
			output("`n`n`3Your health: `n");
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
			}
			output_notl("%s",$bar,true);
			output_notl("`n`n");
			$bar="";
			output("`n%s`3 health: `n",$badguy['creaturename']);
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
				}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				if ($badguy['creaturehealth'] > legacy_num(legacy_get_module_pref('healthtemp')) * legacy_num($i)){
					$bar.="<img src=\"./images/chart2.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 12px;\">";
				}
			}
			output_notl("%s",$bar,true);
			$session['user']['specialinc']="";
			legacy_set_module_pref('healthtemp',0);
		} else {
			require_once("lib/fightnav.php");
			fightnav((bool)legacy_get_module_setting("allowspecial"),false,"runmodule.php?module=battlearena");
			output_notl("`n");
			switch(e_rand(1,11)){
				case 1:
				output("`b%s`4 tries to take a cheap shot.`b`n",$badguy['creaturename']);
				break;
				case 4:
				output("`b%s`4 snarles at you.`b`n",$badguy['creaturename']);
				break;
				case 5:
				output("`b%s`4 tries to bite your ear off!`b`n",$badguy['creaturename']);
				break;
				case 6:
				output("`b%s`4 calls you a wimp!`b`n",$badguy['creaturename']);
				break;
				case 7:
				break;
				case 8:
				output("`b%s`4 says your granny fights better!`b`n",$badguy['creaturename']);
				break;
				case 9:
				output("`b%s`4 says you fight like a child!`b`n",$badguy['creaturename']);
				break;
				case 10:
				output("`b%s`4 says your ugly and your mommy dresses you funny!`b`n",$badguy['creaturename']);
				break;
			}
			switch(e_rand(1,15)){
					case 1:
					output("`#The crowd roars with delight!`n");
					break;
					case 2:
					output("`#The crowd chants \"%s `#%s`#.\"`n",$session['user']['name'],$session['user']['name']);
					break;
					case 3:
					output("`#The crowd chants \"%s `#%s`#.\"`n",$badguy['creaturename'],$badguy['creaturename']);
					break;
					case 4:
					output("`#The crowd Goes Silent.`n");
					break;
					case 5:
					output("`#The crowd is getting excited!`n");
					break;
					case 6:
					output("`#The crowd does the Wave.`n");
					break;
					case 7:
					output("`#The tension builds.`n");
					break;
					case 8:
					output("`#The crowd chants \"down with %s `#\".`n",$badguy['creaturename']);
					break;
					case 9:
					output("`#The crowd chants \"down with %s `#\".`n",$session['user']['name']);
					break;
					case 10:
					output("`#The crowd gets into the action!`n A few of them fall into the arena, only to	 drug off by an arena guard.`n");
					break;
					case 11:
					output("`#The crowd screams \"finish him, finish him\".`n");
					break;
					case 12:
					output("`#The crowds sceams loudly at that last blow!`n");
					break;
					case 13:
					output("`#The crowd surges forward.`n");
					break;
					case 14:
					output("`#A big fat guy painted red hops up and does a dance.`n");
					break;
					case 15:
					output("`#A fan runs across the arena, %s`# clotheslines him and tosses him in a heap in corner.`n",$badguy['creaturename']);
					break;
					case 15:
					output("`#A fan runs across the arena, you clothesline him and toss him in a heap in a corner.`n");
					break;
			}
			if (!legacy_get_module_pref('newfight')){
				output("`6Announcer: ");
				if (legacy_get_module_pref('health') > $session['user']['hitpoints']) output("`6Ouch %s`6 hits %s`6 for %s hitpoints!`n",$badguy['creaturename'],$session['user']['name'],(legacy_num(legacy_get_module_pref('health')) - legacy_num($session['user']['hitpoints'])));
				if (legacy_get_module_pref('health') == $session['user']['hitpoints']) output("%s`6 swings at %s`6 but misses!`n",$badguy['creaturename'],$session['user']['name']);
				output("`6Announcer: ");
				if (legacy_get_module_pref('crhealth') > $badguy['creaturehealth']) output("`6Ouch %s`6 hits %s`6 for %s hitpoints!`n",$session['user']['name'],$badguy['creaturename'],(legacy_num(legacy_get_module_pref('crhealth')) - legacy_num($badguy['creaturehealth'])));
				if (legacy_get_module_pref('crhealth') == $badguy['creaturehealth']) output("%s`6 swings at %s`6 but misses!`n",$session['user']['name'],$badguy['creaturename']);
			}else{
				output("`6Announcer: ");
				output("`6Our two contenders %s`6 and %s`6 square off.`n",$session['user']['name'],$badguy['creaturename']);
			}
			legacy_set_module_pref('newfight',false);
			legacy_set_module_pref('health',$session['user']['hitpoints']);
			legacy_set_module_pref('crhealth',$badguy['creaturehealth']);
	    	output("`n`n`3Your health: `n");
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
				$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
				}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
			if ($session['user']['hitpoints'] > legacy_num($session['user']['maxhitpoints']) * legacy_num($i)){
				$bar.="<img src=\"./images/chart.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 12px;\">";
				}
			}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			output("`n%s`3 health: `n",$badguy['creaturename']);
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
			$bar.="<img src=\"./images/chart3.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 2px;\">";
			}
			output_notl("%s",$bar,true);
			output_notl("`n");
			$bar="";
			$bar="";
			for ($i=0;$i<1;$i= legacy_num($i) + legacy_num(.02)){
			if ($badguy['creaturehealth'] > legacy_num(legacy_get_module_pref('healthtemp')) * legacy_num($i)){
				$bar.="<img src=\"./images/chart2.gif\" title=\"\" alt=\"\" style=\"width: 4px; height: 12px;\">";
				}
			}
			output_notl("%s",$bar,true);
		}
	}
	page_footer();
?>