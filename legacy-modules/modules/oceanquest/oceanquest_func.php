<?php
function oceanquest_expeditionnav(){
	legacy_addnav("Deep Sea Fishing");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$fishingtoday=$allprefs['fishingtoday'];
	if ($fishingtoday<5){
		$fishingleft=5-legacy_num($fishingtoday);
		$op3=$allprefs['quality'];
		legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=fishingexpedition&op2=fish&op3=$op3");
		legacy_addnav("Check Gauges","runmodule.php?module=oceanquest&op=fishingexpedition&op2=gauge&op3=$op3");
		output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
	}else{
		output("`n`n`c`\$No Fishing Turns Left`7`c");
		$allprefs['bait']=0;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	legacy_addnav("Move the Ship","runmodule.php?module=oceanquest&op=fishingexpedition&loc=".legacy_get_module_pref("pqtemp"));
}
function oceanquest_drinknav(){
	global $session;
	$ale=legacy_num($session['user']['level'])*legacy_num(legacy_get_module_setting("price1"));
	$mead=legacy_num($session['user']['level'])*legacy_num(legacy_get_module_setting("price2"));
	$rum=legacy_num($session['user']['level'])*legacy_num(legacy_get_module_setting("price3"));
	$saltydog=legacy_num($session['user']['level'])*legacy_num(legacy_get_module_setting("price4"));
	$round=legacy_get_module_setting("round");
	$aleround=legacy_num($ale)*legacy_num($round);
	$meadround=legacy_num($mead)*legacy_num($round);
	$rumround=legacy_num($rum)*legacy_num($round);
	$saltydoground=legacy_num($saltydog)*legacy_num($round);
	legacy_addnav("The Bar");
	legacy_addnav(array("Ale - `^%s Gold", $ale),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=1&op4=$ale");
	legacy_addnav(array("Mead - `^%s Gold", $mead),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=2&op4=$mead");
	legacy_addnav(array("Rum - `^%s Gold", $rum),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=3&op4=$rum");
	legacy_addnav(array("Salty Dog - `^%s Gold", $saltydog),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=4&op4=$saltydog");
	legacy_addnav(array("`5Round of `&Ale - `^%s Gold", $aleround),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=5&op4=$aleround");
	legacy_addnav(array("`5Round of `&Mead - `^%s Gold", $meadround),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=6&op4=$meadround");
	legacy_addnav(array("`5Round of `&Rum - `^%s Gold", $rumround),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=7&op4=$rumround");
	legacy_addnav(array("`5Round of `&Salty Dogs - `^%s Gold", $saltydoground),"runmodule.php?module=oceanquest&op=docks&op2=pubdrink&op3=8&op4=$saltydoground");
}
function oceanquest_pubnav(){
	legacy_addnav("Seaside Pub");
	legacy_addnav("Listen to Musicians","runmodule.php?module=oceanquest&op=docks&op2=pubsingers");
	legacy_addnav("Go to the Bar","runmodule.php?module=oceanquest&op=docks&op2=pubbar");
	legacy_addnav("Chat with `&Ulber","runmodule.php?module=oceanquest&op=docks&op2=pubchat&op3=1"); // Likes Salty Dogs 8
	legacy_addnav("Chat with `QTrandor","runmodule.php?module=oceanquest&op=docks&op2=pubchat&op3=2"); // Likes Rum 7, knows the freestone
	legacy_addnav("Chat with `!Quint","runmodule.php?module=oceanquest&op=docks&op2=pubchat&op3=3"); // Likes Anything 5 6 7 8, knows the corinth
	legacy_addnav("Chat with `)Piper","runmodule.php?module=oceanquest&op=docks&op2=pubchat&op3=4"); // Likes Mead 6
	legacy_addnav("Chat with `\$Rinto","runmodule.php?module=oceanquest&op=docks&op2=pubchat&op3=5"); // Likes Ale 5
	legacy_addnav("Leave");
	legacy_addnav("Return to the Docks","runmodule.php?module=oceanquest&op=docks&op2=enter");
}
function oceanquest_baitnav(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$rand=e_rand(1,3);
	page_header("Bait and Tackle Shop");
	legacy_addnav("Bait Shop");
	legacy_addnav("Chat with Hoglin","runmodule.php?module=oceanquest&op=docks&op2=fishchat");
	if ($allprefs['coconut']==1 && $rand==1) legacy_addnav("Chat with Bernie","runmodule.php?module=oceanquest&op=docks&op2=coconut");
	legacy_addnav("Fishing Poles","runmodule.php?module=oceanquest&op=docks&op2=fishpoles");
	legacy_addnav("Bait","runmodule.php?module=oceanquest&op=docks&op2=fishbait");
	if ($allprefs['fishbook']=="") legacy_addnav("Buy Fishing Book","runmodule.php?module=oceanquest&op=docks&op2=fishbooks");
	else legacy_addnav("Read Your Fishing Book","runmodule.php?module=oceanquest&op=docks&op2=readfishbook&op3=store");
	legacy_addnav("Notices","runmodule.php?module=oceanquest&op=docks&op2=fishnotices");
	legacy_addnav("Biggest Fish Caught","runmodule.php?module=oceanquest&op=docks&op2=bigfish");
	legacy_addnav("Most Fish by Weight","runmodule.php?module=oceanquest&op=docks&op2=fishweight");
	legacy_addnav("Most Fish by Number","runmodule.php?module=oceanquest&op=docks&op2=numberfish");
	legacy_addnav("Docks");
	legacy_addnav("Return to the Docks","runmodule.php?module=oceanquest&op=docks&op2=enter");
}
function oceanquest_noticenav(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_addnav("Notices");
	if ($allprefs["iou1"]=="") legacy_addnav("IOU - Francis","runmodule.php?module=oceanquest&op=docks&op2=iou&op3=francis");
	if ($allprefs["piece3"]=="") legacy_addnav("IOU - Trandor","runmodule.php?module=oceanquest&op=docks&op2=iou&op3=trandor");
	if ($allprefs["iou2"]=="") legacy_addnav("IOU - Yoglin","runmodule.php?module=oceanquest&op=docks&op2=iou&op3=yoglin");
	if ($allprefs["iou3"]=="") legacy_addnav("IOU - Bondo","runmodule.php?module=oceanquest&op=docks&op2=iou&op3=bondo");
	legacy_addnav("For Sale - Used Fish","runmodule.php?module=oceanquest&op=docks&op2=forsale&op3=usedfish");
	legacy_addnav("For Sale - New Fish","runmodule.php?module=oceanquest&op=docks&op2=forsale&op3=newfish");
	legacy_addnav("For Sale - Stick with String","runmodule.php?module=oceanquest&op=docks&op2=forsale&op3=stickstring");
	legacy_addnav("Wanted - Coconuts","runmodule.php?module=oceanquest&op=docks&op2=wanted&op3=coconut");
	legacy_addnav("Wanted - Used Fish","runmodule.php?module=oceanquest&op=docks&op2=wanted&op3=usedfish");
	legacy_addnav("Job Available #1","runmodule.php?module=oceanquest&op=docks&op2=jobavailable&op3=1");
	legacy_addnav("Job Available #2","runmodule.php?module=oceanquest&op=docks&op2=jobavailable&op3=2");
	legacy_addnav("Job Available #3","runmodule.php?module=oceanquest&op=docks&op2=jobavailable&op3=3");
	legacy_addnav("Job Available #4","runmodule.php?module=oceanquest&op=docks&op2=jobavailable&op3=4");
	legacy_addnav("Job Available #5","runmodule.php?module=oceanquest&op=docks&op2=jobavailable&op3=5");
}

function oceanquest_fight($op) {
	$temp=legacy_get_module_pref("pqtemp");
	page_header("Fight");
	global $session,$badguy;
	$op2 = httpget('op2');
	if ($op=='xavicon'){
		$name=legacy_translate_inline("Xavicon");
		$weapon=legacy_translate_inline("`\$Fire Ball Spell`0");
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		if ($allprefs['xaviconhp']==""){
			$allprefs['xaviconhp']=legacy_num($session['user']['maxhitpoints'])*1.5 + 3;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		$hitpoints=$allprefs['xaviconhp'];
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>17,
			"creatureweapon"=>$weapon,
            "creatureattack"=>legacy_num($session['user']['attack'])*1.5 + 3,
            "creaturedefence"=>legacy_num($session['user']['defense'])*1.5 + 3,
            "creaturehealth"=>$hitpoints,
			"diddamage"=>0,
			"type"=>"endboss",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='reddragon'){
		$name=legacy_translate_inline("Red Dragon");
		$weapon=legacy_translate_inline("`\$Fire Breath Weapon`0");
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		if ($allprefs['dragonhp']==""){
			$allprefs['dragonhp']=legacy_num($session['user']['maxhitpoints'])*1.2;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}
		$hitpoints=$allprefs['dragonhp'];
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>16,
			"creatureweapon"=>$weapon,
            "creatureattack"=>legacy_num($session['user']['attack'])*1.3 + 2,
            "creaturedefence"=>legacy_num($session['user']['defense'])*1.3 + 2,
            "creaturehealth"=>$hitpoints,
			"diddamage"=>0,
			"type"=>"reddragon",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='fishermanfight'){
		$name=legacy_translate_inline("A Burly Fisherman");
		$weapon=legacy_translate_inline("Flying Fists");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>$weapon,
			"creatureattack"=>legacy_num($session['user']['attack'])*.9,
			"creaturedefense"=>legacy_num($session['user']['defense'])*.9,
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*1.1),
			"diddamage"=>0,
			"type"=>"burly",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='waterguardian'){
		$name=legacy_translate_inline("The `!Water `1Guardian");
		$weapon=legacy_translate_inline("Waves of Pain");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>legacy_num($session['user']['level'])+1,
			"creatureweapon"=>$weapon,
			"creatureattack"=>$session['user']['attack'],
			"creaturedefense"=>$session['user']['defense'],
			"creaturehealth"=>legacy_num($session['user']['maxhitpoints'])+25,
			"diddamage"=>0,
			"type"=>"guardian",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='fishcrew'){
		$name=legacy_translate_inline("a Beefy Fisherman");
		$weapon=legacy_translate_inline("Beefy Fists");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>$weapon,
			"creatureattack"=>$session['user']['defense'],
			"creaturedefense"=>$session['user']['attack'],
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*1.1),
			"diddamage"=>0,
			"type"=>"beefy",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='fishshark'){
		$name=legacy_translate_inline("a shark that you're reeling in");
		$weapon=legacy_translate_inline("strength against you");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>1,
			"creatureweapon"=>$weapon,
			"creatureattack"=>1,
			"creaturedefense"=>1,
			"creaturehealth"=>2000,
			"diddamage"=>0,
			"type"=>"fishshark",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=='pilinoriasoldier'){
		$name=legacy_translate_inline("Pilinoria Soldier");
		$weapon=legacy_translate_inline("a Halberd");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>$weapon,
			"creatureattack"=>legacy_num($session['user']['attack'])-1,
			"creaturedefense"=>legacy_num($session['user']['defense'])-1,
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*.8),
			"diddamage"=>0,
			"type"=>"soldier",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=="bear"){
		$name=legacy_translate_inline("`qG`^reat `qB`^ig `qB`^ear");
		$weapon=legacy_translate_inline("`@its`% Claws");
		$badguy = array(
			"creaturename"=>$name,
			"creaturelevel"=>legacy_num($session['user']['level'])+1,
			"creatureweapon"=>$weapon,
			"creatureattack"=>round(legacy_num($session['user']['attack'])*.85),
			"creaturedefense"=>round(legacy_num($session['user']['defense'])*1.3),
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*0.98),
			"diddamage"=>0,
			"type"=>"bear",
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
	if ($op=="fight"){
		global $badguy;
		$battle=true;
		$fight=true;
		if ($battle){
			require_once("battle.php");
			if ($victory){
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
				if ($badguy['creaturename']=='Xavicon'){
					output("`n`n`&`bYou've defeated Xavicon! Huzzah!!");
					legacy_addnews("`% %s`0 has destroyed the `\$Evil Sorceror`0 in a foreign land.",$session['user']['name']);
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=pilinoria&op2=endgame1");
				}elseif ($badguy['creaturename']=='Red Dragon'){
					$expmultiply = e_rand(25,40);
					$expbonus=legacy_num($session['user']['dragonkills'])*6;
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`#You defeat the `\$Red Dragon`#!!`n");
					output("`n`#You have gained `7%s `#experience.`n",$expgain);
					output("`nYou also find `^450 gold pieces`# by the corpse.`n");
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(450);
					$allprefs['reddragon']=1;
					legacy_addnews("`% %s`0 has defeated a  `\$Red Dragon`0 in a foreign land.",$session['user']['name']);
					output("`n`#It looks like the way into the Sorcerer's Fortress is open... are you ready?");
					legacy_addnav("Retreat North","runmodule.php?module=oceanquest&op=pilinoria&op2=village");
					legacy_addnav("Enter the Fortress","runmodule.php?module=oceanquest&op=pilinoria&op2=fortress");
				}elseif ($badguy['creaturename']=='Pilinoria Soldier'){
					$allprefs['pass']=2;
					output("`n`#You knock the Pilinoria Guard unconscious and grab his badge.`n");
					output("`nHopefully you won't have any more trouble!");
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=pilinoria&op2=servant");
				}elseif($badguy['creaturename']=="The `!Water `1Guardian"){
					$expmultiply = e_rand(12,18);
					$expbonus=legacy_num($session['user']['dragonkills'])*4;
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`#You defeat the `!Water `1Guardian`#!!`n");
					output("`n`#You have gained `7%s `#experience.`n",$expgain);
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=island&op2=getscroll");
				}elseif($badguy['creaturename']=="A Burly Fisherman"){
					$expmultiply = e_rand(10,20);
					$expbonus=legacy_num($session['user']['dragonkills'])*2;
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`@You decide leaving him beaten to a pulp is good enough for you.`n");
					output("`n`#You have gained `7%s `#experience.`n",$expgain);
					legacy_addnav("Dock Fishing");
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=docks&op2=godockfishing");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Read Rules","runmodule.php?module=oceanquest&op=docks&op2=fishingrules");
					legacy_addnav("Chat with Fishermen","runmodule.php?module=oceanquest&op=docks&op2=fishingchat");
					legacy_addnav("Docks");
					legacy_addnav("Return to the Docks","runmodule.php?module=oceanquest&op=docks&op2=enter");
				}elseif($badguy['creaturename']=="`qG`^reat `qB`^ig `qB`^ear"){
					$expbonus=legacy_num($session['user']['dragonkills'])*4;
					$expgain =(legacy_num($session['user']['level'])*39+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					if (is_module_active("bearhof")) legacy_increment_module_pref("bearkills",1,"bearhof");
					$allprefs['bear']=0;
					output("`n`%Silly `qB`^ear`%! When will you ever learn?`n");
					output("`n`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=island&op2=cave");
				}elseif($badguy['creaturename']=="a Beefy Fisherman"){
                                        require_once("modules/lib/itemhandler.php");
					$expbonus=legacy_num($session['user']['dragonkills'])*3;
					$expgain =(legacy_num($session['user']['level'])*20+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
					output("`n`7You stand over the Beefy Fisherman and beat your chest.  You've won!`n");
                                        output("Searching his pockets, you find a `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`7!!  Lucky you!!");
add_item(37);
					output("`n`@`bYou've also gained `#%s experience`@.`b`n`n",$expgain);
					legacy_addnav("Deep Sea Fishing");
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						$op3=$allprefs['quality'];
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=fishingexpedition&op2=fish&op3=$op3");
						legacy_addnav("Check Gauges","runmodule.php?module=oceanquest&op=fishingexpedition&op2=gauge&op3=$op3");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Move the Ship","runmodule.php?module=oceanquest&op=fishingexpedition&loc=".legacy_get_module_pref("pqtemp"));
				}elseif($badguy['creaturename']=="a shark that you're reeling in"){
					output("`n`7You haul in the shark to the applause of everyone on board!  You've won! The captain shakes your hand and you feel proud. You `@gain a turn`7!");
					$session['user']['turns']++;
					legacy_addnav("Deep Sea Fishing");
					$weight=e_rand(700,1000);
					$pounds=floor(legacy_num($weight)/16);
					$ounces=legacy_num($weight)-(legacy_num($pounds)*16);
					output("`n`nYou check the weight:`n`n`&");
					if ($pounds>0) output("%s %s%s`7",$pounds,legacy_translate_inline($pounds>1?"Pounds":"Pound"),legacy_translate_inline($ounces>0?",":""));
					if ($ounces>0) output("`&%s %s`7",$ounces,legacy_translate_inline($ounces>1?"Ounces":"Ounce"));
					$allprefs['numberfish']++;
					$allprefs['fishweight']= legacy_num($allprefs['fishweight']) + legacy_num($weight);
					if ($weight>$allprefs['bigfish']){
						output("`n`nThis is the biggest fish you've ever caught!");
						$allprefs['bigfish']=$weight;
					}
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						$op3=$allprefs['quality'];
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=fishingexpedition&op2=fish&op3=$op3");
						legacy_addnav("Check Gauges","runmodule.php?module=oceanquest&op=fishingexpedition&op2=gauge&op3=$op3");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Move the Ship","runmodule.php?module=oceanquest&op=fishingexpedition&loc=".legacy_get_module_pref("pqtemp"));
				}
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$badguy=array();
				$session['user']['badguy']="";
			}elseif ($defeat){
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
				if ($badguy['creaturename']=='Xavicon'){
					$allprefs['xaviconhp']=$badguy['creaturehealth'];
					$exploss = round(legacy_num($session['user']['experience'])*.1);
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
					$session['user']['gold']=0;
					$session['user']['hitpoints']=0;
					legacy_addnav("Shades","shades.php");
					legacy_addnews("`% %s`0 has been slain by an `\$Evil Sorceror`0 in a foreign land.",$session['user']['name']);
					output("`n`nYou die slowly under the devastating magic of Xavicon.  As your life energy fades, you feel confident that you've wounded the sorceror. Luckily, the next time you fight him, he won't be as strong.`n`n");
					output("`b`^All gold on hand has been lost!`b`n");
					output("`b`%You lose `#%s experience`4.`b`n`n",$exploss);
					output("`b`\$Xavicon uses your blood to strengthen his fortress and also to give the master bedroom a nice tint of iron-red on the crown moulding.");
				}elseif ($badguy['creaturename']=='Red Dragon'){
					$allprefs['dragonhp']=$badguy['creaturehealth'];
					$exploss = round(legacy_num($session['user']['experience'])*.1);
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
					$session['user']['gold']=0;
					$session['user']['hitpoints']=0;
					$session['user']['alive']=false;
					legacy_addnav("Shades","shades.php");
					legacy_addnews("`% %s`0 has been slain by a `\$Red Dragon`0 in a foreign land.",$session['user']['name']);
					output("`n`nYou die slowly in the jaws of the dragon.  As your life energy fades, you feel confident that you've wounded the creature. Luckily, the next time you fight it, it won't be as strong.`n`n");
					output("`b`^All gold on hand has been lost!`b`n");
					output("`b`%You lose `#%s experience`4.`b`n`n",$exploss);
				}elseif ($badguy['creaturename']=='Pilinoria Soldier'){
					$session['user']['hitpoints']=1;
					$session['user']['gold']=0;
					$session['user']['experience']= legacy_num($session['user']['experience']) * legacy_num(.9);
					output("`n`#The guard knocks you almost unconsious.  Fearing having to do a lot of paperwork, he steals all your gold and dumps your body on the pier.");
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=pilinoria&op2=landing");
				}elseif($badguy['creaturename']=="The `!Water `1Guardian"){
					$expmultiply = e_rand(12,18);
					$expbonus=legacy_num($session['user']['dragonkills'])*4;
					$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($expgain);
					output("`n`#You are defeated by the `!Water `1Guardian`#!!`n");
					output("`n`#You have lost `7%s `#experience.`n",$expgain);
					output("`nThe `1Guardian`# leaves you for dead but you're not.  You have 1 hitpoint to crawl away with.");
					$session['user']['hitpoints']=1;
					legacy_addnav("Continue","runmodule.php?module=oceanquest&op=island&op2=crawlaway");
				}elseif($badguy['creaturename']=="A Burly Fisherman"){
					$expbonus=legacy_num($session['user']['dragonkills'])*5;
					$exploss =(legacy_num($session['user']['level'])*30+legacy_num($expbonus));
					if ($exploss>$session['user']['experience']) $exploss=$session['user']['experience'];
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
					output("`n`7The Burly Fisherman stands over you and beats his chest, accepts the applause from the other anglers, and leaves you with one hitpoint left.`n");
					output("`n`@`bYou've lost `#%s experience`@.`b`n`n",$exploss);
					$session['user']['hitpoints']=1;
					legacy_addnav("Deep Sea Fishing");
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						$op3=$allprefs['quality'];
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=docks&op2=godockfishing");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Read Rules","runmodule.php?module=oceanquest&op=docks&op2=fishingrules");
					legacy_addnav("Chat with Fishermen","runmodule.php?module=oceanquest&op=docks&op2=fishingchat");
					legacy_addnav("Docks");
					legacy_addnav("Return to the Docks","runmodule.php?module=oceanquest&op=docks&op2=enter");
				}elseif($badguy['creaturename']=="a Beefy Fisherman"){
					$expbonus=legacy_num($session['user']['dragonkills'])*6;
					$exploss =(legacy_num($session['user']['level'])*40+legacy_num($expbonus));
					if ($exploss>$session['user']['experience']) $exploss=$session['user']['experience'];
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
					output("`n`7The Beefy Fisherman stands over you and beats his chest.  You've lost!`n");
					output("`n`@`bYou've lost `#%s experience`@.`b`n`n",$exploss);
					output("You spend your next turn swobbing the deck. The captain gives you a potion that restores half of your hitpoints.");
					$session['user']['hitpoints']=round(legacy_num($session['user']['maxhitpoints'])/2);
					$session['user']['turns']--;
					legacy_addnav("Deep Sea Fishing");
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						$op3=$allprefs['quality'];
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=fishingexpedition&op2=fish&op3=$op3");
						legacy_addnav("Check Gauges","runmodule.php?module=oceanquest&op=fishingexpedition&op2=gauge&op3=$op3");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Move the Ship","runmodule.php?module=oceanquest&op=fishingexpedition&loc=".legacy_get_module_pref("pqtemp"));
				}elseif($badguy['creaturename']=="a shark that you're reeling in"){
					output("`n`7You run out of energy and the shark gets away.");
					if ($session['user']['turns']>0){
						output("You lose a turn recovering your strength.");
						$session['user']['turns']--;
					}
					output("The captain gives you a potion that restores half of your hitpoints.");
					$session['user']['hitpoints']=round(legacy_num($session['user']['maxhitpoints'])/2);
					legacy_addnav("Deep Sea Fishing");
					$fishingtoday=$allprefs['fishingtoday'];
					if ($fishingtoday<5){
						$fishingleft=5-legacy_num($fishingtoday);
						$op3=$allprefs['quality'];
						legacy_addnav("More Fishing","runmodule.php?module=oceanquest&op=fishingexpedition&op2=fish&op3=$op3");
						legacy_addnav("Check Gauges","runmodule.php?module=oceanquest&op=fishingexpedition&op2=gauge&op3=$op3");
						output("`n`n`c`@Fishing Turns Left: `^%s`c",$fishingleft);
					}else{
						output("`n`n`c`\$No Fishing Turns Left`7`c");
						$allprefs['bait']=0;
					}
					legacy_addnav("Move the Ship","runmodule.php?module=oceanquest&op=fishingexpedition&loc=".legacy_get_module_pref("pqtemp"));				
				}elseif($badguy['creaturename']=="a Burly Fisherman"){
					output("`nThe `@Burly Fisherman`0 gives you one last whack and leaves you on the brink of death. All the other fishermen look over then look away, trying not to notice.");
					output("`n`nHe goes through your gold sack and steals `^all your gold`0, your bait, your fishing pole, and you `#lose 10 percent`0 of your experience.");
					output("`n`nYou're done fishing for today.");
					legacy_addnews("%s`0 hooked a Burly Fisherman then got beat to a pulp!",$session['user']['name']);
					$session['user']['hitpoints']=1;
					$session['user']['gold']=0;
					$session['user']['experience']= legacy_num($session['user']['experience']) * legacy_num(.9);
					$allprefs['fishingtoday']=5;
					$allprefs['bait']=0;
					$allprefs['pole']=0;
					legacy_addnav("Return to the Docks","runmodule.php?module=oceanquest&op=docks&op2=enter");
				}elseif($badguy['creaturename']=="`qG`^reat `qB`^ig `qB`^ear"){
					$exploss = round(legacy_num($session['user']['experience'])*.1);
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
					$session['user']['gold']=0;
					$session['user']['hitpoints']=0;
					$session['user']['alive']=false;
					legacy_addnews("`% %s`0 has been slain by a `qG`^reat `qB`^ig `qB`^ear`0 after rooting around in its den.",$session['user']['name']);
					output("`n`n`b`%You can't `Q'bear'`% to think how you got killed...`b`n");
					output("`b`%You shouldn't have `%'picked'`% on him!`b`n");
					output("`b`^All gold on hand has been lost!`b`n");
					output("`b`%You lose `#%s experience`4.`b`n`n",$exploss);
					$allprefs['island']=0;
				}
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$badguy=array();
				$session['user']['badguy']="";
			}else{
				require_once("lib/fightnav.php");
				fightnav(true,false,"runmodule.php?module=oceanquest");
			}
		}
	}
	page_footer();
}
?>