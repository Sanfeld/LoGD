<?php
function signetd2_fight($op) {
	global $session,$badguy;
	$temp=legacy_get_module_pref("pqtemp");
	page_header("Temple Fight");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($op=="door"){
		if ($temp==970 && $allprefs['loc970']==0) $allprefs['loc970']=2;
		elseif ($temp==865 && $allprefs['loc865']==0) $allprefs['loc865']=2;
		elseif ($temp==946 && $allprefs['loc946']==0) $allprefs['loc946']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"`Qa Stubborn Door`0",
			"creaturelevel"=>2,
			"creatureweapon"=>"sharp splinters",
			"creatureattack"=>2,
			"creaturedefense"=>3,
			"creaturehealth"=>25,
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="trapdoor"){
		if ($temp==1012 && $allprefs['loc1012']==0) $allprefs['loc1012']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"`QTricky Traps`0",
			"creaturelevel"=>3,
			"creatureweapon"=>"sneaky needles",
			"creatureattack"=>4,
			"creaturedefense"=>4,
			"creaturehealth"=>45,
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="mgoblins"){
		if ($temp==1147 && $allprefs['loc1147']==0) $allprefs['loc1147']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Manacled Goblins",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"rusty weapons",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.85,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.80,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.8),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="orcs"){
		if ($temp==1010 && $allprefs['loc1010']==0) $allprefs['loc1010']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"A Group of Orcs",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"rusty swords",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(2,4)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(2,4)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.97),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="barbarian"){
		if ($temp==947 && $allprefs['loc947']==0) $allprefs['loc947']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Barbarian",
			"creaturelevel"=>$level,
			"creatureweapon"=>"big wooden club",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,4)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,4)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.9),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="troll"){
		if ($temp==776 && $allprefs['loc776']==0) $allprefs['loc776']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Troll",
			"creaturelevel"=>$level,
			"creatureweapon"=>"shackled claws",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.7,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.7,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.7),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="oldman"){
		if ($temp==386 && $allprefs['loc386']==0) $allprefs['loc386']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])+3;
		if ($level>=15) $level=15;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Old Man",
			"creaturelevel"=>$level,
			"creatureweapon"=>"vicious walking stalk",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*1.2,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*1.5,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*1.5),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="beetle"){
		if ($temp==947 && $allprefs['loc947']==0) $allprefs['loc947']=2;
		elseif ($temp==82 && $allprefs['loc82']==0) $allprefs['loc82']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Huge Beetle",
			"creaturelevel"=>$level,
			"creatureweapon"=>"very sharp pincers",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.65),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="dingo"){
		if ($temp==947 && $allprefs['loc947']==0) $allprefs['loc947']=2;
		elseif ($temp==82 && $allprefs['loc82']==0) $allprefs['loc82']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Dingo",
			"creaturelevel"=>$level,
			"creatureweapon"=>"teeth and claws",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3)*.7),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3)*.8),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.75),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="centipede"){
		if ($temp==59 && $allprefs['loc59']==0) $allprefs['loc59']=2;
		elseif ($temp==327 && $allprefs['loc327']==0) $allprefs['loc327']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Centipede",
			"creaturelevel"=>$level,
			"creatureweapon"=>"many little legs",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.8),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="bee"){
		if ($temp==55 && $allprefs['loc55']==0) $allprefs['loc55']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=$session['user']['level'];
		if ($level==0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Deadly Bee",
			"creaturelevel"=>$level,
			"creatureweapon"=>"poisonous stinger",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(2,3)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(2,3)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.75),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="rat"){
		if ($temp==537 && $allprefs['loc537']==0) $allprefs['loc537']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$level=legacy_num($session['user']['level'])-2;
		if ($level<=0) $level=1;
		$badguy = array(
			"type"=>"",
			"creaturename"=>"a Huge Rat",
			"creaturelevel"=>$level,
			"creatureweapon"=>"gnarled teeth",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(0,1)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(0,1)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.6),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="guards"){
		if ($temp==279 && $allprefs['loc279']==0) $allprefs['loc279']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"High Priest Guards",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"magic missile spells",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.8,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.85,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.87),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="vampire"){
		if ($temp==956 && $allprefs['loc956']==0) $allprefs['loc956']=2;
		elseif ($temp==1026 && $allprefs['loc1026']==0) $allprefs['loc1026']=2;
		elseif ($temp==890 && $allprefs['loc890']==0) $allprefs['loc890']=2;
		elseif ($temp==822 && $allprefs['loc822']==0) $allprefs['loc822']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Vampire",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"fangs",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.8,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,2))*.8,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.8),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="bvampire"){
		if ($temp==685 && $allprefs['loc685']==0) $allprefs['loc685']=2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$badguy = array(
			"type"=>"",
			"creaturename"=>"Huge Vampire",
			"creaturelevel"=>15,
			"creatureweapon"=>"fangs and dirty finger nails",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,2)),
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,2)),
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*1.05),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="scribe"){
		$badguy = array(
			"type"=>"",
			"creaturename"=>"An Evil Scribe",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"simple attack spells",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.62,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.52,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.78),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($op=="apdevil"){
		$badguy = array(
			"type"=>"",
			"creaturename"=>"An Apprentice Devil",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"Evil Eye",
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.67,
			"creaturedefense"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*.72,
			"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*.88),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=="fight" or $op=="run"){
		global $badguy;
		$battle=true;
		$fight=true;
		if ($battle){
			require_once("battle.php");
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	    if ($victory){
				//opening doors
				if (($temp==970 && $allprefs['loc970']==2) || ($temp==865 && $allprefs['loc865']==2) || ($temp==1012 && $allprefs['loc1012']==2) || ($temp==946 && $allprefs['loc946']==2)) {
					output("`^`n`bYou have opened the door safely.`b`n");
					$experience=legacy_num($session['user']['level'])*e_rand(3,6);
					output("`#You receive `6%s `#experience.`n",$experience);
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($experience);
					if ($allprefs['loc970']==2) $allprefs['loc970']=1;
					elseif ($allprefs['loc865']==2) $allprefs['loc865']=1;
					elseif ($allprefs['loc1012']==2) $allprefs['loc1012']=1;
					elseif ($allprefs['loc946']==2) $allprefs['loc946']=1;
					legacy_set_module_pref('allprefs',serialize($allprefs));
				//monsters
				}elseif (($temp==1147 && $allprefs['loc1147']==2) || ($temp==1010 && $allprefs['loc1010']==2) || ($temp==947 && $allprefs['loc947']==2) || ($temp==776 && $allprefs['loc776']==2) || ($temp==386 && $allprefs['loc386']==2) || ($temp==82 && $allprefs['loc82']==2) || ($temp==55 && $allprefs['loc55']==2) || ($temp==59 && $allprefs['loc59']==2) || ($temp==327 && $allprefs['loc327']==2) || ($temp==537 && $allprefs['loc537']==2) || ($temp==956 && $allprefs['loc956']==2) || ($temp==1026 && $allprefs['loc1026']==2) || ($temp==890 && $allprefs['loc890']==2) || ($temp==822 && $allprefs['loc822']==2) || ($temp==685 && $allprefs['loc685']==2)){
					output("`b`4You have slain `^%s`4.`b`n",$badguy['creaturename']);
					$gold=e_rand(50,150);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
					$expmultiply = e_rand(8,17);
					$expbonus=round(legacy_num($session['user']['dragonkills'])*1.5);
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`@You search through the smelly corpse and find `^%s gold`@.`n",$gold);
					output("`n`#You have gained `7%s `#experience.`n",$expgain);
					///
					if ($badguy['creaturename'] == "Huge Vampire") {
					if ($session['user']['hitpoints'] < 1) {
					$session['user']['alive'] = true;
					$session['user']['hitpoints'] = 1;
					output("You almost needed one of those convenient coffins you saw on your way in...this was a worthy challenge!!");
					}else{}
					$exreward = e_rand (1,4);
					if ($exreward == 3) {
					require_once("modules/lib/itemhandler.php");
					$tok = legacy_get_module_setting ("id","vixen");
					$valor = rand (1,3);
					add_item ((int)$tok,(int)$valor);
					output("`b`#You also receive `@%s `QValor `^Tokens!`b",$valor);
					} else {}
					} else {}
					///
					if ($allprefs['loc1147']==2) $allprefs['loc1147']=1;
					elseif ($allprefs['loc1010']==2) $allprefs['loc1010']=1;
					elseif ($allprefs['loc947']==2) $allprefs['loc947']=1;
					elseif ($allprefs['loc776']==2){
						$allprefs['loc776']=1;
						$allprefs['scroll4']=1;
						output("`n`&You continue to search through the troll's corpse and find a torn piece of paper.  It looks pretty worthless until you study it briefly.");
						legacy_addnav("Read Scroll 4","runmodule.php?module=signetd2&op=scroll4b");
					}elseif ($allprefs['loc82']==2) $allprefs['loc82']=1;
					elseif ($allprefs['loc55']==2) $allprefs['loc55']=1;
					elseif ($allprefs['loc59']==2) $allprefs['loc59']=1;
					elseif ($allprefs['loc537']==2) $allprefs['loc537']=1;
					elseif ($allprefs['loc327']==2) $allprefs['loc327']=1;
					elseif ($allprefs['loc685']==2){
						legacy_set_module_pref('pqtemp',719);
						$allprefs['loc685']=1;
						output("`n`0You also find `%2 gems`0!");
						$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(2);
					}elseif ($allprefs['loc956']==2){
						legacy_set_module_pref('pqtemp',957);
						$allprefs['loc956']=1;
					}elseif ($allprefs['loc1026']==2){
						legacy_set_module_pref('pqtemp',1025);
						$allprefs['loc1026']=1;
					}elseif ($allprefs['loc890']==2){
						legacy_set_module_pref('pqtemp',889);
						$allprefs['loc890']=1;
					}elseif ($allprefs['loc822']==2){
						legacy_set_module_pref('pqtemp',821);
						$allprefs['loc822']=1;
					}elseif ($allprefs['loc386']==2){
						output("`n`b`&You find keys to a hidden passageway on the southern wall.`b");
						$allprefs['loc386']=1;
					}
					legacy_set_module_pref('allprefs',serialize($allprefs));
				//random encounters
				}elseif ($temp==279 && $allprefs['loc279']==2){
					$allprefs['loc279']=1;
					legacy_set_module_pref('allprefs',serialize($allprefs));
					output("`n`n`&Before your final blow, the priest guards cast a spell of immobility on you.");
					output("`n`n`#'Ah, yes, you are worthy of seeing the High Priest. Please feel free to enter.'");
				}else{
					output("`b`4You have slain `^%s`4.`b`n",$badguy['creaturename']);
					$gold=e_rand(50,150);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
					$expmultiply = e_rand(8,17);
					$expbonus=$session['user']['dragonkills'];
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`@You search through the smelly corpse and find `^%s gold`@.`n",$gold);
					output("`n`#You have gained `7%s `#experience.`n",$expgain);				
				}
				if ((legacy_get_module_setting("healing")==1) && ($session['user']['hitpoints']<legacy_num($session['user']['maxhitpoints'])*.6)){
					$hpdown=legacy_num($session['user']['maxhitpoints'])-legacy_num($session['user']['hitpoints']);
					switch(e_rand(1,13)){
						case 1:
							if ($hpdown>200) $hpdown=200;
							output("`n`@You find a healing potion and take a deep drink.  You feel your strength return.");
							output("`n`nYou gain `b%s hitpoints`b!",$hpdown);
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($hpdown);
						break;
						case 2:
						case 3:
							output("`n`@You notice the remnants of a healing potion.  You have a chance to take a drink!");
							$hpheal=round(e_rand(legacy_num($hpdown)*.3,legacy_num($hpdown)*.7));
							if ($hpheal<=1) $hpheal=2;
							if ($hpheal>120) $hpheal=120;
							output("`n`nYou gain `b%s hitpoints`b!",$hpheal);
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($hpheal);
						break;
						case 4:
						case 5:
						case 6:
							output("`n`@You notice the remnants of a small healing potion.  You have a chance to take a quick drink!");;
							$hpheal=round(e_rand(legacy_num($hpdown)*.1,legacy_num($hpdown)*.4));
							if ($hpheal<=1) $hpheal=2;
							if ($hpheal>50) $hpheal=50;
							output("`n`nYou gain `b%s hitpoints`b!",$hpheal);
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($hpheal);
						break;
						case 7:
							$hpleft=$session['user']['hitpoints'];
							$hphurt=round(e_rand(legacy_num($hpleft)*.1,legacy_num($hpleft)*.4));
							if ($hphurt>50) $hphurt=50;
							if ($hphurt>1  && $hpleft>5){
								output("`n`@You find a healing potion and drink it down.  `\$Oh no! It was poisoned!");
								output("`n`n`@You lose `b`\$%s hitpoints`b`@!",$hphurt);
								$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hphurt);
							}
						break;
						case 8:
						case 9:
						case 10:
						case 11:
						case 12:
						case 13:
						break;
					}
				}
       			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".legacy_get_module_pref('pqtemp'));
				$badguy=array();
				$session['user']['badguy']="";
			}elseif ($defeat){
				//doors
				if (($temp==970 && $allprefs['loc970']==2) ||($temp==865 && $allprefs['loc865']==2) || ($temp==1012 && $allprefs['loc1012']==2) || ($temp==946 && $allprefs['loc946']==2)) {
					output("A splinter severs a major blood vessel and you die.`n");
					if ($allprefs['loc970']==2) $allprefs['loc970']=0;
					elseif ($allprefs['loc865']==2) $allprefs['loc865']=0;
					elseif ($allprefs['loc946']==2) $allprefs['loc946']=0;
					if ($allprefs['loc1012']==2) {
						$allprefs['loc1012']=0;
						legacy_addnews("`% %s`5 has been slain trying to pick a lock on a door.",$session['user']['name']);
					}else{
						legacy_addnews("`% %s`5 has been slain trying to break down a door.",$session['user']['name']);
					}
					legacy_set_module_pref('allprefs',serialize($allprefs));
				//monsters
				}elseif (($temp==279 && $allprefs['loc279']==2)||($temp==1147 && $allprefs['loc1147']==2) || ($temp==1010 && $allprefs['loc1010']==2) || ($temp==947 && $allprefs['loc947']==2) || ($temp==776 && $allprefs['loc776']==2) || ($temp==386 && $allprefs['loc386']==2) || ($temp==82 && $allprefs['loc82']==2) || ($temp==55 && $allprefs['loc55']==2) || ($temp==59 && $allprefs['loc59']==2) || ($temp==327 && $allprefs['loc327']==2) || ($temp==537 && $allprefs['loc537']==2) || ($temp==956 && legacy_get_module_pref("loc956")==2) || ($temp==1026 && legacy_get_module_pref("loc1026")==2) || ($temp==890 && legacy_get_module_pref("loc890")==2) || ($temp==822 && legacy_get_module_pref("loc822")==2) || ($temp==685 && legacy_get_module_pref("loc685")==2)){
					if ($allprefs['loc1147']==2) $allprefs['loc1147']=0;
					elseif ($allprefs['loc1010']==2) $allprefs['loc1010']=0;
					elseif ($allprefs['loc947']==2) $allprefs['loc947']=0;
					elseif ($allprefs['loc776']==2) $allprefs['loc776']=0;
					elseif ($allprefs['loc386']==2) $allprefs['loc386']=0;
					elseif ($allprefs['loc82']==2) $allprefs['loc82']=0;
					elseif ($allprefs['loc55']==2) $allprefs['loc55']=0;
					elseif ($allprefs['loc59']==2) $allprefs['loc59']=0;
					elseif ($allprefs['loc327']==2) $allprefs['loc327']=0;
					elseif ($allprefs['loc537']==2) $allprefs['loc537']=0;
					elseif ($allprefs['loc279']==2) $allprefs['loc279']=0;
					elseif ($allprefs['loc956']==2) $allprefs['loc956']=0;
					elseif ($allprefs['loc1026']==2) $allprefs['loc1026']=0;
					elseif ($allprefs['loc890']==2) $allprefs['loc890']=0;
					elseif ($allprefs['loc822']==2) $allprefs['loc822']=0;
					elseif ($allprefs['loc685']==2) $allprefs['loc685']=0;
					legacy_set_module_pref('allprefs',serialize($allprefs));
					output("As you hit the ground the `^%s`4 runs away.",$badguy['creaturename']);
					output("`n`nYou `^lose 25% of your gold`3 on hand.");
					$gold=round(legacy_num($session['user']['gold'])*.75);
					$session['user']['gold']=$gold; 
					legacy_addnews("`%%s`5 has been slain by an evil %s in a dungeon.",$session['user']['name'],$badguy['creaturename']);
				//random encounters
				}else{
					output("As you hit the ground the `^%s`3 runs away.",$badguy['creaturename']);
					legacy_addnews("`%%s`5 has been slain by an evil %s in a dungeon.",$session['user']['name'],$badguy['creaturename']);
					output("`n`nYou `^lose 25% of your gold`3 on hand.");
					$gold=round(legacy_num($session['user']['gold'])*.75);
					$session['user']['gold']=$gold;
				}
		        $badguy=array();
				$session['user']['badguy']="";  
				$session['user']['hitpoints']=0;
				$session['user']['alive']=false;
				legacy_addnav("Continue","shades.php");
			}else{
					require_once("lib/fightnav.php");
					fightnav(true,false,"runmodule.php?module=signetd2");
			}
		}else{
			redirect("runmodule.php?module=signetd2&loc=".legacy_get_module_pref('pqtemp'));	
		}
	}
	page_footer();
}
function signetd2_misc($op) {
	$temp=legacy_get_module_pref("pqtemp");
	page_header("Aarde Temple");
	global $session;
	$op = httpget('op');
	$gold = httpget('goldp');
	$costalign=legacy_get_module_setting("costalign");
	$temp=legacy_get_module_pref("pqtemp");
	$level=$session['user']['level'];
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($op=="reset"){
		$allprefsd1=unserialize(legacy_get_module_pref('allprefs','signetd1'));
		$allprefsd1['loc54']="";
		$allprefsd1['loc113']="";
		$allprefsd1['loc113b']="";
		$allprefsd1['loc303']="";
		$allprefsd1['loc333']="";
		$allprefsd1['loc453']="";
		$allprefsd1['loc465']="";
		$allprefsd1['loc494']="";
		$allprefsd1['loc521']="";
		$allprefsd1['loc593']="";
		$allprefsd1['loc623']="";
		$allprefsd1['loc673']="";
		$allprefsd1['loc677']="";
		$allprefsd1['loc685']="";
		$allprefsd1['loc689']="";
		$allprefsd1['loc711']="";
		$allprefsd1['loc759']="";
		$allprefsd1['loc787']="";
		$allprefsd1['loc891']="";
		$allprefsd1['loc899']="";
		$allprefsd1['loc973']="";
		$allprefsd1['loc983']="";
		$allprefsd1['loc1006']="";
		$allprefsd1['loc1008']="";
		$allprefsd1['loc1009']="";
		$allprefsd1['loc1011']="";
		$allprefsd1['loc1015']="";
		$allprefsd1['loc1133']="";
		$allprefsd1['loc1152']="";
		$allprefsd1['loc1197']="";
		$allprefsd1['loc1199']="";
		$allprefsd1['loc1216']="";
		$allprefsd1['loc1133b']="";
		$allprefsd1['mazeturn']="";
		$allprefsd1['loc411']="";
		$allprefsd1['loc1287']="";
		$allprefsd1['randomp']="";
		$allprefsd1['header']="";
		$allprefsd1['reset']=1;
		legacy_set_module_pref('allprefs',serialize($allprefsd1),'signetd1');
		legacy_clear_module_pref("maze","signetd1");
		legacy_clear_module_pref("pqtemp","signetd1");
		$allprefsd5=unserialize(legacy_get_module_pref('allprefs','signetd5'));
		if ($allprefsd5['powersignet']==1) redirect("runmodule.php?module=signetd5&op=eg1b");
		else redirect("runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="1098"){
		output("A priest sitting here says `#'You must be clean to see the High Priest.'`n`n");
		output("`#'Would you give a small offering?'`0`n`n");
		if (is_module_active('alignment') && legacy_get_module_setting("impalign")==1){
			legacy_addnav(array("Donate `^%s Gold",$costalign),"runmodule.php?module=signetd2&op=1098b");
		}else{
			legacy_addnav("Donate `^5000 Gold","runmodule.php?module=signetd2&op=1098d");
			legacy_addnav("Donate `^1000 Gold","runmodule.php?module=signetd2&op=1098e");
			legacy_addnav("Donate `^500 Gold","runmodule.php?module=signetd2&op=1098f");
			legacy_addnav("Donate `^100 Gold","runmodule.php?module=signetd2&op=1098g");
		}
		legacy_addnav("Donate `%Pocket Lint","runmodule.php?module=signetd2&op=1098c");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1098b"){
		if ($session['user']['gold']<$costalign){
			output("`#'Well, I don't think you have that much gold to give our temple.  Please come back when you're funds are a little higher.'");
		}else{
			$allprefs['donatenum']=legacy_num($allprefs['donatenum'])+1;
			$allprefs['donated']=legacy_num($allprefs['donated'])+legacy_num($costalign);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($costalign);
			output("`#'Thank you for your generous donation.'`n`n`0You feel pretty good about yourself.");
			if ($allprefs['donatenum']<legacy_get_module_setting("alignmax")) legacy_increment_module_pref("alignment",1,"alignment");			
			//donated big amount more than 5 times or they are good alignement
			if ($allprefs['donatenum']>5 || legacy_get_module_pref("alignment","alignment")>legacy_get_module_setting("goodalign","alignment")){
				output("`n`n`#'Your generosity proves that you are worthy of meeting the High Priest.'");
				$allprefs['loc1098']=1;
			}
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		if ($session['user']['gold']>=legacy_get_module_setting("costalign")){
			output("`#'Would you like to donate some more?'");
			legacy_addnav("Donate More","runmodule.php?module=signetd2&op=1098");
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1098c"){
		legacy_increment_module_setting("nodonate",1);
		$lint=legacy_num(legacy_get_module_setting("nodonate"))/10;
		output("You hand the priest some of your pocket lint and look at him expectantly for some kind of blessing.");
		output("`#`n`n'Thank you very much for the pocket lint.'");
		output("`n`n`0The priest puts the lint in a pile next to him which is");
		if ($lint==1) output("one inch tall."); 
		elseif ($lint<=4) output(" %s inches tall.",$lint);
		else output("shockingly over %s inches tall.",$lint);
		if ($lint>=24){
			output("`n`nThe priest looks at the towering pile of pocket lint and takes out a match.");
			output("He tosses the match on the pile and a huge `\$f`Ql`^a`Qm`\$e`0 erupts.  He smiles happily at the sight.");
			legacy_set_module_setting("nodonate",0);
		}
		legacy_addnav("Donate Some `^Gold","runmodule.php?module=signetd2&op=1098");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));		
	}
	if ($op=="1098d"){
		if ($session['user']['gold']<5000 && $session['user']['gold']>=100 ){
			output("`#'Well, I don't think you have that much money to give me.  Please consider an amount more within your means.'");
		}elseif ($session['user']['gold']<5000){
			output("`#'Well, I don't think you have that much gold to give our temple.  Please come back when you're funds are a little higher.'");		
			legacy_addnav("Donate","runmodule.php?module=signetd2&op=1098");
		}else{
			output("He takes your `^5000 gold`0.`n`n`#'Thank you for your very generous donation.'");
			output("`n`n`#'Your generosity proves that you are worthy of meeting the High Priest.'");
			$allprefs['loc1098']=1;			
			legacy_addnav("Donate Some More","runmodule.php?module=signetd2&op=1098");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(5000);
			$allprefs['donated']=legacy_num($allprefs['donated'])+5000;
			$allprefs['donatenum']=legacy_num($allprefs['donatenum'])+1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1098e"){
		if ($session['user']['gold']<1000 && $session['user']['gold']>=100 ){
			output("`#'Well, I don't think you have that much money to give me.  Please consider an amount more within your means.'");
			legacy_addnav("Donate","runmodule.php?module=signetd2&op=1098");
		}elseif ($session['user']['gold']<1000){
			output("`#'Well, I don't think you have that much gold to give our temple.  Please come back when you're funds are a little higher.'");		
		}else{
			legacy_addnav("Donate Some More","runmodule.php?module=signetd2&op=1098");
			output("He takes your `^1000 gold`0.`n`n`#'Thank you for your generous donation.'");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(1000);
			$allprefs['donated']=legacy_num($allprefs['donated'])+1000;
			$allprefs['donatenum']=legacy_num($allprefs['donatenum'])+1;
			if ($allprefs['donated']>=3000){
				output("`n`n`#'Your generosity proves that you are worthy of meeting the High Priest.'");
				$allprefs['loc1098']=1;	
			}else{
				output("`n`n`#'Your kind donations show you are on your way to becoming worthy of meeting the High Priest.");
				output("Perhaps you would like to give some more?'");
			}
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1098f"){
		if ($session['user']['gold']<500 && $session['user']['gold']>=100 ){
			output("`#'Well, I don't think you have that much money to give me.  Please consider an amount more within your means.'");
			legacy_addnav("Donate","runmodule.php?module=signetd2&op=1098");
		}elseif ($session['user']['gold']<500){
			output("`#'Well, I don't think you have that much gold to give our temple.  Please come back when you're funds are a little higher.'");		
		}else{
			legacy_addnav("Donate Some More","runmodule.php?module=signetd2&op=1098");
			output("He takes your `^500 gold`0.`n`n`#'Thank you for your nice donation.'");
			$allprefs['donated']=legacy_num($allprefs['donated'])+500;
			$allprefs['donatenum']=legacy_num($allprefs['donatenum'])+1;
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(500);
			if ($allprefs['donated']>=3000){
				output("`n`n`#'Your generosity proves that you are worthy of meeting the High Priest.'");
				$allprefs['loc1098']=1;	
			}else{
				output("`n`n`#'Your kind donations show you are on your way to becoming worthy of meeting the High Priest.");
				output("Perhaps you would like to give some more?'");
			}
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1098g"){
		if ($session['user']['gold']<100){
			output("`#'Well, I don't think you have that much gold to give our temple.  Please come back when you're funds are a little higher.'");		
		}else{
			legacy_addnav("Donate Some More","runmodule.php?module=signetd2&op=1098");
			output("He takes your `^100 gold`0.`n`n`#'Thank you for your donation.'");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(100);
			$allprefs['donated']=legacy_num($allprefs['donated'])+100;
			$allprefs['donatenum']=legacy_num($allprefs['donatenum'])+1;
			if ($allprefs['donated']>=3000){
				output("`n`n`#'Your generosity proves that you are worthy of meeting the High Priest.'");
				$allprefs['loc1098']=1;	
			}else{
				output("`n`n`#'Your kind donations show you are on your way to becoming worthy of meeting the High Priest.");
				output("Perhaps you would like to give some more?'");
			}
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="1148" || $op=="1082" || $op=="1012" || $op=="841"){
		output("The door ahead is trapped.  Would you like to disarm it?");
		if ($temp==1148) {
			legacy_addnav("Disarm","runmodule.php?module=signetd2&op=1148b");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
		}elseif ($temp==1082){
			legacy_addnav("Disarm","runmodule.php?module=signetd2&op=1082b");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
		}elseif ($temp==1012){
			legacy_addnav("Disarm","runmodule.php?module=signetd2&op=trapdoor");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
		}elseif ($temp==841){
			legacy_addnav("Disarm","runmodule.php?module=signetd2&op=841b");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
		}
	}
	if ($op=="1148b"){
		if($level>13) $trap=4;
		elseif($level>10) $trap=3;
		elseif($level>7) $trap=2;
		elseif($level>4) $trap=1;
		else $trap=1;
		switch(e_rand($trap,10)){
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
				output("You're unable to disarm the trap.");
				$hitpoints=round(legacy_num($session['user']['hitpoints'])*.08);
				if ($hitpoints>0) output("`n`nA cloud of `@poison gas`0 explodes from the trap.  You struggle to breath as you feel a burn in your lungs. You `\$lose %s %s`0.`n`n",$hitpoints,legacy_translate_inline($hitpoints>1?"hitpoints":"hitpoint"));
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hitpoints);
				legacy_increment_module_pref("pqtemp",+1);
			break;
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				output("You successfully disarm the trap.`n`n");
				$allprefs['loc1148']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
			break;
		}
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".legacy_get_module_pref('pqtemp'));
	}
	if ($op=="1082b"){
		if($level>13) $trap=4;
		elseif($level>10) $trap=3;
		elseif($level>7) $trap=2;
		elseif($level>4) $trap=1;
		else $trap=1;
		switch(e_rand($trap,10)){
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
				switch(e_rand(1,3)){
					case 1:
						output("You're unable to disarm the trap.");
						$hitpoints=round(legacy_num($session['user']['hitpoints'])*.1);
						if ($hitpoints>0) output("`n`nA cloud of `@poison gas`0 explodes from the trap.  You struggle to breath as you feel a burn in your lungs. You `\$lose %s %s`0.`n`n",$hitpoints,legacy_translate_inline($hitpoints>1?"hitpoints":"hitpoint"));
						$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hitpoints);
						legacy_increment_module_pref("pqtemp",-1);
					break;
					case 2:
						output("Although you fail to disarm the trap, it turns out to be a dud and you're able to open the door.");
						$allprefs['loc1082']=1;
					break;
					case 3:
						output("You fail to disarm the trap.");
						legacy_increment_module_pref("pqtemp",-1);
					break;
				}
			break;
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				output("You successfully disarm the trap.`n`n");
				$allprefs['loc1082']=1;
			break;
		}
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".legacy_get_module_pref('pqtemp'));
	}
	if ($op=="1010"){
		output("Some sly looking orcs ask `3'Would you like to buy a secret?'`0");
		legacy_addnav("Attack Them","runmodule.php?module=signetd2&op=orcs");
		legacy_addnav("Talk Some More","runmodule.php?module=signetd2&op=1010b");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
	}
	if ($op=="1010b"){
		output("`3'It's going to cost you `^85 gold`3 for our secret.'`n`n");
		if ($session['user']['gold']<85) {
			output("'We can wait until you get some more gold.'");
		}else{
			output("`0Would you like to buy their secret?");
			legacy_addnav("Buy Their Secret","runmodule.php?module=signetd2&op=1010c");
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
	}
	if ($op=="1010c"){
		output("`3'Here you go!'");
		output("`n`n`0The Orcs hand you a `%key`0 and wander off.");
		$allprefs['loc1010b']=legacy_num($allprefs['loc1010b'])+1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(85);
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="843"){
		output("You try to open the door but no matter what you do you can't get it open.");
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
	}
	if ($op=="843b"){
		output("The key the orcs sold to you opens the door!");
		$allprefs['loc843']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="776"){
		output("A troll chained to the wall says `@'If you let me go I will give you a valuable scroll.'`0");
		legacy_addnav("Attack Him","runmodule.php?module=signetd2&op=troll");
		legacy_addnav("Let Him Go","runmodule.php?module=signetd2&op=776b");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="776b"){
		output("You release the troll and he hands you a torn piece of paper.  It looks pretty worthless until you study it briefly.");
		$allprefs['loc776']=1;
		$allprefs['scroll4']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
		legacy_addnav("Read Scroll 4","runmodule.php?module=signetd2&op=scroll4b");
	}
	if ($op=="841b"){
		if($level>13) $trap=4;
		elseif($level>10) $trap=3;
		elseif($level>7) $trap=2;
		elseif($level>4) $trap=1;
		else $trap=1;
		switch(e_rand($trap,10)){
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
				switch(e_rand(1,6)){
					case 1:
					case 2:
					case 3:
						output("You disarm the trap and find the lock mechanism is made of gold and is worth `^45 gold`0!");
						$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(45);
					break;
					case 4:
					case 5:
						output("AYou disarm the trap.  The adrenaline gives you an `@extra turn`0!");
						$session['user']['turns']++;
					break;
					case 6:
						output("It turns out it wasn't a trap, but rather a `%gem`0 jamming the door!");
						$session['user']['gems']++;
					break;
				}
			break;
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				output("You successfully disarm the trap.`n`n");
			break;
		}
		$allprefs['loc841']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="799"){
		output("You try to jump into the telporter but nothing happens.  You look around and notice a sign.");
		output("`n`n`c`b`%Only the worthy can see the High Priest`b`c`n`0");
		output("Oh well...  Seems like you're not quite worthy yet.");
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="556"){	
		output("The room is empty except for a locked box.");
		output("`n`nWhat would you like to do?");
		legacy_addnav("Pick Lock","runmodule.php?module=signetd2&op=556b");
		legacy_addnav("Burn Box","runmodule.php?module=signetd2&op=556c");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="556b"){
		output("No matter how hard you try, you cannot pick the lock.");
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
	}
	if ($op=="556c"){
		if ($allprefs['loc109']==0){
			output("The box will not burn.");
			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
		}else{
			output("You take out the ember from the High Priest and place it on top of the box.");
			output("`n`nSoon enough, the box burns away leaving just ashes.");
			output("When you sift through the ashes, you feel a burning sensation on your wrist.");
			output("`n`nYou look at your wrist and notice that you now bear the `QEarth Signet`0.");
			output("`n`n`c`^Congratulations.  You have received the second of the `b`3E`Ql`!e`\$m`3e`Qn`!t`\$a`3l`^ Signets`b.`c");
			$allprefs['loc556']=1;
			$allprefs['earthsignet']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefssale=unserialize(legacy_get_module_pref('allprefssale',"signetsale"));
			legacy_set_module_pref("hoftemp",2200+legacy_num($allprefssale['completednum']),"signetsale");
			legacy_addnews("`@%s`@ was marked with the `QEarth Signet`@ in the `^Aarde Temple`@.",$session['user']['name']);
			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);	
		}
	}
	if ($op=="496"){
		output("You see a dresser full of clothing.  Would you like to search through it?");
		legacy_addnav("Search","runmodule.php?module=signetd2&op=496b");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="496b"){
		if (is_module_active('alignment')){
			output("You feel a twinge of `\$Evil`0 for going through the maid's clothing drawer.`n`n");
			legacy_increment_module_pref("alignment",-3,"alignment");
		}
		$allprefs['loc496']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		switch(e_rand(1,6)){
			case 1:
			case 2:
			case 3:
				output("You search through the drawer and find a little purse holding `^125 gold`0!");
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(125);
			break;
			case 4:
			case 5:
				output("You search through the drawer and find a shiny little `%gem`0!");
				$session['user']['gems']++;
			break;
			case 6:
				output("The maid walks in and sees you! She slaps you and tells you to leave.`n`n");
				if ($session['user']['turns']>0){
					output("You stand in stunned silence and embarrassment and `@lose a turn`0.");
					$session['user']['turns']--;
				}else{
					$hps=round(legacy_num($session['user']['hitpoints'])*.9);
					output("You feel the sting and rub your face.  You lose `\$%s hitpoints`0.",$hps);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hps);
				}
			break;
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="386"){
		output("An old man is sweeping with a broom.`n`nWhat will you do?");
		legacy_addnav("Attack Him","runmodule.php?module=signetd2&op=oldman");
		legacy_addnav("Ignore Him","runmodule.php?module=signetd2&op=386b");
	}
	if ($op=="386b"){
		output("He unlocks a secret door on the southern wall and disappears.");
		$allprefs['loc386']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="163"){
		output("You see a key on the wall.  Would you like to take it?");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
		legacy_addnav("Take the Key","runmodule.php?module=signetd2&op=163b");
	}
	if ($op=="163b"){
		output("Being attracted to shiny objects, you toss the key in your pocket.");
		$allprefs['loc163']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="537"){
		output("You stand before a very nice");
		if ($allprefs['loc537']==0) output("sink and ");
		output("toilet.  What would you like to do?");
		legacy_addnav("Use Toilet","runmodule.php?module=signetd2&op=537b");
		if ($allprefs['loc537']==0) legacy_addnav("Kick the Sink","runmodule.php?module=signetd2&op=537c");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="537b"){
		$going=e_rand(1,100);
		if ($allprefs['loc537b']==1 || $going==1){
			output("Okay, enough punishing this poor toilet for the day.");
			$allprefs['loc537b']=1;
		}elseif ($going<90){
			output("You don't have to go.");
		}else{
			if (is_module_active("drinks")){
				if (legacy_get_module_pref("drunkeness","drinks")>0){
					$args = array(
						'soberval'=>0.9,
						'sobermsg'=>"You soberup a little bit.",
						'schema'=>"module-signetd2",
					);
					modulehook("soberup", $args);
					$allprefs['loc537b']=1;
					output_notl("`n`n");
				}
			}
			output("You decide to pass the time and read some of the grafitti:`n`n");
			switch(e_rand(1,6)){
				case 1:
				case 2:
				case 3:
					output("`c`\$'The `@Green Dragon's`\$ momma sniffs faerie dust'`c");
				break;
				case 4:
				case 5:
					output("`c`#'For a good time, get off the toilet and go get a life.'`c");
				break;
				case 6:
					output("`c`%'Do you realize the odds of reading this graffiti is really small?'`c");
				break;
			}
		}
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="537c"){
		output("You wind up and give the sink a big kick...`n`n");
		switch(e_rand(1,6)){
			case 1:
			case 2:
			case 3:
				output("and the sink breaks!  You see a pretty `%gem`0 on the ground.");
				$session['user']['gems']++;
				$allprefs['loc537']=1;
				legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
			break;
			case 4:
			case 5:
				output("and you disturb a rat!  Looks like you're in for a fight...");
				legacy_addnav("Rat `\$Fight","runmodule.php?module=signetd2&op=rat");
			break;
			case 6:
				legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
				$allprefs['loc537']=1;
				output("`QOuch!!!`0  Turns out this is one of those high quality sinks.`n`n");
				if ($session['user']['turns']>0){
					output("You rub your big toe for a `@turn`0.");
					$session['user']['turns']--;
				}else{
					$hps=round(legacy_num($session['user']['hitpoints'])*.9);
					if ($hps>0)output("You feel like you broke a toe.  You lose `\$%s hitpoints`0.",$hps);
					else output("I hope you've learned your lesson.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hps);
				}
			break;	
		}
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	if ($op=="334"){
		if ($allprefs['loc334b']==0){
			output("An old gnome cooking here says `#'I like Adventurers.  Do you know the Great Kilmor?'");
			legacy_addnav("Yes","runmodule.php?module=signetd2&op=334b");
			legacy_addnav("No","runmodule.php?module=signetd2&op=334c");
			legacy_addnav("Ilfin Rocs","runmodule.php?module=signetd2&op=334d");
			legacy_addnav("Nifle Scro","runmodule.php?module=signetd2&op=334e");
			legacy_addnav("Finle Cors","runmodule.php?module=signetd2&op=334f");
			legacy_addnav("Fline Sroc","runmodule.php?module=signetd2&op=334g");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
		}else{
			output("The old gnome turns to you with an annoyed look.");
			output("`n`n`#'Listen, I don't have time for these games. If you want to talk to me it's going to cost you `^100 gold`#.'");
			output("`0`n`nWhat would you like to do?");
			legacy_addnav("Pay `^100 Gold","runmodule.php?module=signetd2&op=334h");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
		}
	}
	if ($op=="334h"){
		if ($session['user']['gold']>=100){
			output("The Gnome takes your gold and looks at you and asks you again `#'Do you know the Great Kilmor?'");
			legacy_addnav("Yes","runmodule.php?module=signetd2&op=334b");
			legacy_addnav("No","runmodule.php?module=signetd2&op=334c");
			legacy_addnav("Ilfin Rocs","runmodule.php?module=signetd2&op=334d");
			legacy_addnav("Nifle Scro","runmodule.php?module=signetd2&op=334e");
			legacy_addnav("Finle Cors","runmodule.php?module=signetd2&op=334f");
			legacy_addnav("Fline Sroc","runmodule.php?module=signetd2&op=334g");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(100);
		}else{
			output("Since you don't have enough gold, the Gnome continues to ignore you.");
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="334b"){
		output("`#'Isn't he wonderful?'`0 he says.");
		$allprefs['loc334b']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="334c"){
		output("`#'You should meet him,'`0 he says.");
		$allprefs['loc334b']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="334d" || $op=="334f" || $op=="334g"){
		output("The gnome ignores you.");
		$allprefs['loc334b']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}	
	if ($op=="334e"){
		output("`#'Tell him that Niscosnat said `3'Hello'`#, okay?'`0 he says.");
		$allprefs['loc334']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="381"){
		if ($allprefs['loc163']==0){
			output("The door is locked and cannot be opened.  If only you had a key that fit the lock...");
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
		}else{
			output("The door is locked but your shiny key from the natural cavern opens it!");
			$allprefs['loc381']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
		}
	}
	if ($op=="279"){
		output("This door is guarded by two robed men.  What do you do?");
		if ($session['user']['gold']>0) legacy_addnav("Bribe Them with `^Gold","runmodule.php?module=signetd2&op=279b");
		elseif ($session['user']['gems']>0) legacy_addnav("Bribe Them with a `%Gem","runmodule.php?module=signetd2&op=279b");
		else legacy_addnav("Bribe Them","runmodule.php?module=signetd2&op=279b");
		legacy_addnav("Attack Them","runmodule.php?module=signetd2&op=guards");
		legacy_addnav("Request Audience","runmodule.php?module=signetd2&op=279d");
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
	}
	if ($op=="279b"){
		$hps=round(legacy_num($session['user']['hitpoints'])*.1);
		$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) * legacy_num(.9);
		output("The guards look at your paltry bribe and laugh.`n`n`#'Do you think the guards of the High Priest can be so easily bribed?!?'");
		output("`n`n'Why don't you go and think about how petty that is?'");
		output("`n`n`0The guards cast a spell of teleporation.  You feel a sting as they cast the spell.");
		output("`n`nYou lose `\$%s hitpoints`0.",$hps);
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=1273");
	}
	if ($op=="279c"){
		if ($allprefs['loc109']==0){
			output("The guards insist that you finish your meeting with the High Priest before you leave.");
			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-34));
		}else{
			output("The guards prevent anyone from entering to speak to the High Priest without a word.");
			$allprefs['loc279']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
		}
	}
	if ($op=="279d"){
		output("You ask most eloquently for audience with the High Priest.");
		output("`n`nThe guards ignore you.");
		output("`n`nHa! I bet you thought that would work, didn't you?");
		legacy_addnav("Continue","runmodule.php?module=signetd2&op=279");
	}
	if ($op=="109"){
		if ($allprefs['loc109']==1) {
			output("The High Priest does not take notice of you anymore.");
		}else{
			output("There is a distinguised priest sitting here.");
			if ($allprefs['loc109b']==0) legacy_addnav("Attack Him","runmodule.php?module=signetd2&op=109b");
			legacy_addnav("Talk to Him","runmodule.php?module=signetd2&op=109c");		
		}
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
	}
	if ($op=="109b"){
		if (is_module_active('alignment')) legacy_increment_module_pref("alignment",-5,"alignment");	
		output("The priest barely takes notice of you.  He raises a hand slightly and suddenly you're held immobilized.");
		output("`n`nClearly you're in front of a great power.  Perhaps you should reconsider your options...");
		$allprefs['loc109b']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Talk to Him","runmodule.php?module=signetd2&op=109c");		
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));	
	}
	if ($op=="109c"){
		output("The High Priest speaks to you.");
		output("`n`n`&'I know you have worked hard for this meeting with me.");
		output("I also know about your desire to acquire all of the `3E`Ql`!e`\$m`3e`Qn`!t`\$a`3l`^ Signets`& in order to defeat Mierscri.'");
		output("`n`n`0A slight shiver runs through his body at the mention of such evil.");
		output("`n`n`&'I believe you will need this to help you accomplish your goals.'");
		output("`n`n`0The High Priest hands you a package.");
		legacy_addnav("Continue","runmodule.php?module=signetd2&op=109d");
	}
	if ($op=="109d"){
		output("You accept the package and look at the High Priest inquisitively.");
		output("`n`n`&'That is an ember taken from the charred remains of Tellusa's Staff; the Mage that created the `QEarth Signet`&.");
		output("I believe it will help you.  Good Luck.'");
		$allprefs['loc109']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
	}
	if ($op=="lcoff"){
		output("There is a coffin here.");
		legacy_addnav("Open It","runmodule.php?module=signetd2&op=lcoffb");	
		legacy_addnav("Leave It","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
	}
	if ($op=="lcoffb"){
		output("The Coffin is empty.");	
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
	}
	if ($op=="rcoff"){
		output("There is a coffin here.");
		legacy_addnav("Open It","runmodule.php?module=signetd2&op=rcoffb");	
		legacy_addnav("Leave It","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="rcoffb"){
		output("The Coffin is empty.");	
		legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="vamp"){
		output("There is a coffin here.");
		legacy_addnav("Open It","runmodule.php?module=signetd2&op=vampb");	
		if ($temp==956) legacy_addnav("Leave It","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
		elseif ($temp==1026 || $temp==890|| $temp==822) legacy_addnav("Leave It","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
	}
	if ($op=="vampb"){
		if (legacy_get_module_pref("visitnum","strigoitower")>=2){
			if ($temp==956) $allprefs['loc956']=1;
			elseif ($temp==1026) $allprefs['loc1026']=1;
			elseif ($temp==890) $allprefs['loc890']=1;
			elseif ($temp==822) $allprefs['loc822']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			if ($temp==956) legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+1));
			elseif ($temp==1026 || $temp==890|| $temp==822) legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".(legacy_num($temp)-1));
			output("You prepare one of the stakes that you found in the forest from `\$Strigoi's Tower`0.");
			output("`n`nYou open the coffin and drive the stake into the heart of the vampire making quick work of it!");
			output("`n`nWith a quick search of the coffin and you find");
			switch(e_rand(1,8)){
				case 1:
				case 2:
				case 3:
					output("a `%gem`0.");
					$session['user']['gems']++;
				break;
				case 4:
				case 5:
					$gold=e_rand(200,300);
					output("`^%s gold`0.",$gold);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
				break;
				case 6:
				case 7:
				case 8:
					output("nothing.");
				break;				
			}
		}else{
			output("A vampire attacks you!");
			legacy_addnav("Vampire `\$Fight","runmodule.php?module=signetd2&op=vampire");
		}			
	}
	if ($op=="685"){
		output("There is a coffin here.");
		legacy_addnav("Open It","runmodule.php?module=signetd2&op=685b");	
		legacy_addnav("Leave It","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));
	}
	if ($op=="685b"){
		if ($allprefs['loc685']==0){
			$gold=e_rand(800,1200);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			$gems=e_rand(2,5);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
			output("You find `^%s gold`0 and `%%s gems`0!",$gold,$gems);
			output("`n`nAs you count all your wonderful treasure, you are attacked by a `\$Huge Vampire`0!!!");
			legacy_addnav("Huge Vampire `\$Fight","runmodule.php?module=signetd2&op=bvampire");
		}else{
			output("The Coffin is empty.");	
			legacy_addnav("Leave","runmodule.php?module=signetd2&loc=".(legacy_num($temp)+34));		
		}
	}
	if ($op=="scroll1b"){
		output("`c`b`^The Aria Dungeon`0`c`b`n");
		output("The Aria Dungeon was once the center of a small community of dwarves.  About 15 years ago, a band of orcs invaded the community and defeated the dwarves.");
		output("`n`nIt is said that only the leader of the dwarves, Kilmor, and a few others escaped from the Orcs.");
		legacy_addnav("Return","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="scroll2b"){
		output("`c`b`^The Historical Scrolls of the `3E`Ql`!e`\$m`3e`Qn`!t`\$a`3l`^ Signets`0`c`b`n");
		output("Although there had until recently been general peace across the land, the evil sorcerer Mierscri has brought his great army of men and beasts to terrorize the land.");
		output("This great force laid waste to the land and its people. Soon, the battle would be over.");
		output("`n`nHowever, before this could happen, a coalition of the four greatest wizards of the land came together to end the reign of evil.");
		output("The wizards created 4 signets; each representing the great forces of nature:  `3Air`0, `QEarth`0, `!Water`0, and `\$Fire`0.");
		output("When one warrior was able to harness the power of these four signets, then the evil could be stopped.");
		output("`n`nMierscri learned of the plan and captured the four wizards before a warrior could be chosen to receive the signets.  His evil spells turned the wizards into Warlocks of great power but completely under his control.");
		output("`n`nPerhaps one day a warrior will be able to gather the four signets in order to finally defeat the evil Mierscri.");
		legacy_addnav("Return","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="scroll3b"){
		output("`c`b`^Prison Notes by Kilmor`0`c`b`n");
		output("The Orcs are less than wonderful captors. I hope to be able to break free soon.");
		output("My first journey will be to the `^Temple of the Aarde Priests`0.  It is rumored that the high priest of the temple has the power of prophesy, but few have been allowed to see him.");
		legacy_addnav("Return","runmodule.php?module=signetd2&loc=".$temp);
	}
	if ($op=="scroll4b"){
		output("`c`b`^Report from Evad the Sage`c`b");
		output("`n`0In `\$Fiamma's Fortress`0 there is a secret control room which can be accessed from one of two secret passages.");
		output("The first starts in `\$Fiamma's`0 room.  The other starts between the arena and the jail cell.");
		output("From this room various gates around the castle can be operated.");
		legacy_addnav("Continue","runmodule.php?module=signetd2&loc=".$temp);
	}
	//bio scroll
	if ($op=="scroll4"){
		$userid = httpget("user");
		output("`c`b`^Report from Evad the Sage`c`b");
		output("`n`0In `\$Fiamma's Fortress`0 there is a secret control room which can be accessed from one of two secret passages.");
		output("The first starts in `\$Fiamma's`0 room.  The other starts between the arena and the jail cell.");
		output("From this room various gates around the castle can be operated.");
		legacy_addnav("Return to Signets","runmodule.php?module=signetsale&op=signetnotes&user=$userid");
	}
	page_footer();
}
?>