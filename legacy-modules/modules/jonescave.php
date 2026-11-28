<?php
/*
Module Name:  Secret Cave
Category:  Forest Specials
Worktitle:  jonescave
Author:  DaveS
Date: October 10, 2005

Description:
Multi-visit module based on the beginning adventure by a famous archaeologist using a whip and wearing
a fedora going into a cave and grabbing an artifact.

This module will take at least 3 separate encounters to complete, and has 10 different artifacts to retrieve.
Stage 1:  Hire 2 helpers and get to the cave entrance
Stage 2:  Fight Spiders and swing across a pit
Stage 3:  Grab the artifact, dodge arrows, jump the pit, and dodge a huge rolling boulder.
It finishes with an award and a chance to leave a commentary.

v1.01 Parrots or parots? Yeah, I fixed the typo.  Thanks Dager!
v1.1 fixed a specialinc error and a typo, prefs clarified
v3.0 added vertxtloc
v3.11 Changed module to a jonescave folder and did a lot of debugging
v3.15 Translation improved, added Bio Title and Museum of Artifacts
v3.16 Minimum level and dk settings added
v3.17 Settings for all rewards and debugged even more.
v3.19 HoF fixes by Arieswind
*/
function jonescave_getmoduleinfo(){
	$info = array(
		"name"=>"Secret Cave",
		"version"=>"3.19",
		"author"=>"DaveS, Hof by Arieswind",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=183",
		"vertxtloc"=>"",
		"description"=>"Multi-visit trip to retrieve an artifact from a cave.",
		"settings"=>array(
			"Secret Cave Settings, title",
			"minlevel"=>"Minimum level before encountering the Cave?,int|0",
			"mindk"=>"Minimum number of dks before encountering the Cave?,int|0",
			"jonesbookbio"=>"Show list of artifacts obtained in Museum of Artifacts under Bio?,bool|1",
			"jonesbio"=>"Show title for finding all the artifacts in Bio?,bool|1",
			"hof"=>"Use HoF?,bool|0",
			"pp"=>"Number of players to show per page on the HoF?,int|25",
			"First Item,title",
			"You may customize the names but try to keep the item similar: Rewards are tied to the item,note",
			"cfirstt"=>"`!First Treasure to be found:,text|`@A`4ncient `@Q`4uill `@o`4f `@E`4vad",
			"`!Try to make the 1st item a writing instrument,note",
			"firstgold"=>"`!Gold gained for the 1st item?,int|800",
			"firstgem"=>"`!Gem gained for the 1st item?,int|3",
			"Second Item,title",
			"csecondt"=>"`1Second Treasure to be found:,text|`&N`)armyan's `&S`)undial",
			"`1Try to make the 2nd item a time piece of some type,note",
			"secondturns"=>"`1Turns gained for the 2nd item?,int|5",
			"Third Item,title",
			"cthirdt"=>"`@Third Treasure to be found:,text|`%Amleine's Lost Flute of the Ancients",
			"`@Try to make the 3rd item an instrument,note",
			"thirdattack"=>"`@Attack points gained for 3rd item?,int|2",
			"thirdgold"=>"`@Gold gained for 3rd item?,int|900",
			"Fourth Item,title",
			"cfourtht"=>"`2Fourth Treasure to be found:,text|`\$Uraal's `^Helm",
			"`2Try to make the 4th item a piece of armor,note",
			"fourthdefense"=>"`2Defense gained for 4th item?,int|2",
			"fourthcharm"=>"`2Charm lost for 4th item?,int|1",
			"Fifth Item,title",
			"cfiftht"=>"`3Fifth Treasure to be found:,text|`\$A`7bacus `\$o`7f `\$S`7h`&y`\$l`7l`&e`^",
			"`3Try to make the 5th item something that counts gold,note",
			"fifthgold"=>"`3How much gold is lost because of this item?,enum,10,10%,25,25%,75,75%,95,95%,100,100%|75",
			"Sixth Item,title",
			"csixtht"=>"`#Sixth Treasure to be found:,text|`&Sacred Parchment of Dr. Mit",
			"`#Try to make the 6th item something that has writing on it,note",
			"sixthgold"=>"`#Gold gained for 6th item?,int|2000",
			"Seventh Item,title",
			"cseventht"=>"`4Seventh Treasure to be found:,text|`b`^Gold Coins`b of `@H`7annos`^",
			"`4Try to make the 7th item something that can be dropped and lost,note",
			"Eighth Item,title",
			"ceigtht"=>"`\$Eighth Treasure to be found:,text|`@Salve of Hara",
			"giveperm"=>"`\$If Allowed: Number of Permanent hitpoints gained for 8th item?,int|5",
			"eighthhps"=>"`\$If not: How many temp hitpoints are gained?,int|50",
			"eighthgold"=>"`\$Gold gained for 8th item?,int|1000",
			"Nineth Item,title",
			"cninetht"=>"`5Nineth Treasure to be found:,text|`0C`0rystal `7of `&Lakinne",
			"`5Try to make the 9th item something that could be a good-luck charm,note",
			"ninethcharm"=>"`5Charm gained for 9th item?,int|2",
			"ninethturns"=>"`5Turns gained for 9th item?,int|2",
			"ninethgold"=>"`5Gold gained for 9th item?,int|2000",
			"Tenth Item,title",
			"ctentht"=>"`%Tenth Treasure to be found:,text|`2Magic Beans of Giantdom",
			"`%Try to make the 10th item something that could be eaten,note",
			"tenthdefense"=>"`%Defense gained for 10th item?,int|1",
			"tenthattack"=>"`%Attack gained for 10th item?,int|1",
			"tenthgold"=>"`%Gold gained for 10th item?,int|2500",
		),
		"prefs"=>array(
			"Secret Jones Cave Preferences,title",
			"cavetried"=>"Been to the cave in the forest this newday?,bool|0",
			"cavestage"=>"What Stage of the event are they on?,enum,0,First,1,Second,2,Third|0",
			"tempweapon"=>"What weapon do they normally have?,text|0",
			"temparmor"=>"what armor do they normally have?,text|0",
			"monsternum"=>"What number monster are they fighting?,range,1,5,1|1",
			"treasurenum"=>"What number treasure are they seeking?,range,0,10,1|0",
			"treasurehof"=>"Total number of treasures found,int|0",
			"cchicken"=>"When did the player turn chicken?,enum,0,Never,1,First Stage,2,Second Stage,3,Third Stage|0",
			"artfinder"=>"How many times have they found ALL artifacts?,int|0",
		),
	);
	return $info;
}

function jonescave_chance() {
	global $session;
	if (legacy_get_module_pref('cavetried','jonescave',$session['user']['acctid'])==1 || $session['user']['level']<legacy_get_module_setting("minlevel",'jonescave') || $session['user']['dragonkills']<legacy_get_module_setting("mindk",'jonescave')) return 0;
	else return 100;
}

function jonescave_install(){
	module_addeventhook("forest","require_once(\"modules/jonescave.php\"); return jonescave_chance();");
	module_addhook("newday");
	module_addhook("footer-hof");
	module_addhook("footer-prefs");
	module_addhook("bioinfo");
	return true;
}

function jonescave_uninstall(){
	return true;
}

function jonescave_dohook($hookname,$args){
	global $session;
	global $session, $REQUEST_URI;
	$userid = $session['user']['acctid'];
	$argsid = $args['acctid'];
	$argsname = $args['login'];
	switch ($hookname) {
	case "footer-hof":
	if (legacy_get_module_setting("hof")==1){
		legacy_addnav("Warrior Rankings");
		legacy_addnav("Famous Archaeologists","runmodule.php?module=jonescave&op=hof");
	}	
	break;
	case "newday":
		legacy_set_module_pref("cavetried",0);
	break;
	case "bioinfo":
	if (legacy_get_module_setting("jonesbookbio")==1){	
	if ((legacy_get_module_pref("treasurenum","jonescave",$args['acctid'])>=1)||(legacy_get_module_pref("artfinder","jonescave",$args['acctid'])>=1)) 
		legacy_addnav("Museum of Artifacts", "runmodule.php?module=jonescave&op=artmuseum&user=$argsid&username=$argsname&return=".URLencode($_SERVER['REQUEST_URI']));
	}
	if (legacy_get_module_setting("jonesbio")==1){
		
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])>0) output("`^Archaeological Title: ");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])>9) output("`5`bWorld Renowned Archaeologist`b");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==9) output("`6Dean of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==8) output("`QDirector of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==7) output("`&Senior Professor of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==6) output("`\$Professor of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==5) output("`%Associate Professor of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==4) output("`!Assistant Professor of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==3) output("`#Teaching Assistant of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==2) output("`@Graduate Student of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])==1) output("`^Student of Archaeology");
		if (legacy_get_module_pref("artfinder","jonescave",$args['acctid'])>0) output_notl("`n");
	}
	break;	
	}
	return $args;
}

function jonescave_runevent($type) {
	global $session;
	$session['user']['specialinc']="module:jonescave";
	$op = httpget('op');
	$ctreasure=array(legacy_get_module_setting("cfirstt"),legacy_get_module_setting("csecondt"),legacy_get_module_setting("cthirdt"),legacy_get_module_setting("cfourtht"),legacy_get_module_setting("cfiftht"),legacy_get_module_setting("csixtht"),legacy_get_module_setting("cseventht"),legacy_get_module_setting("ceigtht"),legacy_get_module_setting("cninetht"),legacy_get_module_setting("ctentht"));
	legacy_addnav("What do you do?");
	output("`n");
	legacy_set_module_pref("tempweapon",$session['user']['weapon']);
	legacy_set_module_pref("temparmor",$session['user']['armor']);
	if (legacy_get_module_pref("cchicken")==1){
		legacy_set_module_pref("monsternum",1);
		output("`^You think about going on an adventure to that `%S`3ecret `%C`3ave`^, but you forget that `\$Barca`^ stole it last time you met.");
		output("`n`nYou track down the old scoundrel and demand that he give you your map back.`n`n");
		legacy_addnav("Fight with `\$Barca`^","runmodule.php?module=jonescave&op=attack");
	}elseif (legacy_get_module_pref("cchicken")==2){

		legacy_addnav("Return to the Forest","runmodule.php?module=jonescave&op=cforest");
		output("`#Zatipolio`^ has gotten weary of your silly games.");
		output("If you don't want to give him");
		if ($session['user']['gold']>=1000){
			output("1000 gold, he will not help you and you won't be able to make the journey.");
			output("`n`nWill you pay him?");
			legacy_addnav("Give him the `^Gold","runmodule.php?module=jonescave&op=cpayoffgold");
		}elseif ($session['user']['gems']>=2){
			output("`%2 gems`^, he will not help you and you won't be able to make the journey.");
			output("`n`nWill you pay him?");
			legacy_addnav("Give him the `%Gems","runmodule.php?module=jonescave&op=cpayoffgems");
		}else{
			output("`&Three of your charm points`^.");
			output("He explains that he has a special potion that will take three of your charm and give it to his... errr... somewhat lacking appearance.");
			legacy_addnav("Give him Charm","runmodule.php?module=jonescave&op=cpayoffcharm");
		}	
	}elseif (legacy_get_module_pref("cchicken")==3){
		output("`#Zatipolio`^ taps his foot and looks at you anxiously.");
		output("`n`n`#'I'm not going to make a big deal about you turning tail and running last time.");
		output("Let's just get going back to the `%C`3ave`#, okay?'`n`n");
		legacy_set_module_pref("cchicken",0);
		$session['user']['weapon']="`QWhip";
		$session['user']['armor']="`qFedora";
		legacy_addnav("Adventure Awaits","runmodule.php?module=jonescave&op=ccave3");		
	}else{
		if (legacy_get_module_pref("cavestage")==0) {
			output("`^On your journeys you find a map to a `%S`3ecret `%C`3ave`^ where treasures untold lie!`n`n");
			output("Since you know this will be a treacherous journey, you get `2two helpful guides`^ to travel with you.");
			output("`n`n The first is a bold fellow named `\$Barca`^.");
			output("He doesn't seem very trustworthy at all, but his knowledge of the area is unparalleled.");
			output("`n`n The second is named `#Zatipolio`^.");
			output("He isn't one of the smartest companions you've ever traveled with, but he is a good worker and is helping carry a lot of your supplies.");
			output("His anxiety about this adventure is readily apparent.`n`n");
			legacy_addnav("Leave","runmodule.php?module=jonescave&op=leavecave");
			legacy_addnav("Yes! Adventure Awaits","runmodule.php?module=jonescave&op=cjourney");
		}elseif (legacy_get_module_pref("cavestage")==1){
			output("`^You decide it's time to return to the `%C`3ave`^ and see if you can figure out where the %s`^ really is.",$ctreasure[legacy_get_module_pref("treasurenum")]);
			output("After getting `#Zatipolio`^ from the local bar, you set out for some more adventure.`n`n");
			legacy_addnav("Leave","runmodule.php?module=jonescave&op=leavecave2");
			legacy_addnav("Yes! Adventure Awaits","runmodule.php?module=jonescave&op=ccave2");
		}elseif (legacy_get_module_pref("cavestage")==2){
			output("`^You recall that your trip to through the `%C`3ave`^ has been pretty rough so far.");
			output("You've been betrayed by `\$Barca`^, had to fight scary `)S`\$piders`^, and you set a `QWhip`^ up across the perilous pit.");
			output("Luckily, you know where to get another `QWhip`^!`n`nOnce again, you go to the local bar and find `#Zatipolio`^.");
			output("He looks excited to continue the journey!`n`n");
			legacy_addnav("Leave","runmodule.php?module=jonescave&op=leavecave3");
			legacy_addnav("Yes! Adventure Awaits","runmodule.php?module=jonescave&op=ccave3");
		}
		output("`^In preparation, you decide to store your `#%s`^ and your `#%s`^ for later.",$session['user']['weapon'],$session['user']['armor']);
		output("Instead, you'll use your trusty `QWhip`^ and `qFedora`^ for protection.`n`n");
		output("Are you ready to seek the %s`^?",$ctreasure[legacy_get_module_pref("treasurenum")]);
		$session['user']['weapon']="`QWhip";
		$session['user']['armor']="`qFedora";
	}
}
function jonescave_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "jonescave"){
			$op = httpget("op");
			if ($op == "hof") include("modules/jonescave/jonescave_hof.php");
			else include("modules/jonescave/jonescave.php");
		}
	}
}
?>