<?php
/*
Shady Salesman
File:	salesman.php
Author:	Randy Yates aka Deimos
Date:	8/31/2004
Version:1.1 (9/3/2004)

Shady Salesman is a special event module for the inn, wherein the Salesman
offers the player a deal.
The deal is that in exchange for gold*level the player purchases the mystery
item.
The mystery item is one of many things from the game, with a positive or
negative result.
Each result has a 1:4 chance of being negative.
The shady salesman will only offer a player this "great opportunity" once
per game day.
Also included is a rare gold coin item, which either Saucy or I will do something with at a later point.

v1.1
Added interface to Saucy's Matthias module.
Yay teamwork!

v1.2
Removed return to inn navs so as to be dropped back into the inn navs automatically. (Thanks Kendaer)
*/
function salesman_getmoduleinfo(){
	$info = array(
		"name"=>"Shady Salesman",
		"version"=>"1.2",
		"author"=>"Randy Yates",
		"category"=>"Inn Specials",
		"download"=>"http://dragonprime.net/users/Deimos/salesman.zip",
		"settings"=>array(
			"Shady Salesman Settings, title",
			"rawchance"=>"Raw chance of encountering the salesman,range,5,100,1|25",
			"costperlevel"=>"Gold per level to buy from salesman,int|25"
		),
		"prefs"=>array(
			"Shady Salesman User Prefs, title",
			"seentoday"=>"Has the player encountered the salesman today,bool|0",
			"hascoin"=>"Does the player have the rare gold coin,bool|0"
		)
	);
	return $info;
}

function salesman_seentest(){
	$test=legacy_get_module_pref("seentoday","salesman");
	$rawchance=legacy_get_module_setting("rawchance","salesman");
	$chance=($test?0:$rawchance);
	return $chance;
}

function salesman_install(){
	module_addeventhook("inn", "require_once(\"modules/salesman.php\"); return salesman_seentest();");	
	module_addhook("newday");
}

function salesman_uninstall(){
	return true;
}

function salesman_dohook($hookname,$args){
	switch($hookname){
		case "newday":
			legacy_set_module_pref("seentoday",0);
			break;
	}
	return $args;
}

function salesman_runevent($type){
	 
	$innname = getsetting("innname", LOCATION_INN);
	page_header("The Boar's Head Inn");
	//page_header($innname);
	require_once("lib/http.php");
	global $session;
	$session['user']['specialinc'] = "module:salesman";
	$from="inn.php?";
	$cost=legacy_num(legacy_get_module_setting("costperlevel"))*legacy_num($session['user']['level']);
	$op=httpget('op');
	
	if ($session['user']['gold']<$cost){
		$session['user']['specialinc'] = "";
		legacy_set_module_pref("seentoday",1);
		output("`n`7While passing through the inn, a shady figure in a trenchcoat and fedora catches your eye and motions you over into his dark corner.");
		output("As you approach, however, he notices a distinct lack of jangle in your gold purse, and slinks off into the shadows.`n`n");
		output("You wonder what that was about, but turn around and continue on your way.");
	}elseif ($op=="pass"){
		$session['user']['specialinc'] = "";
		output("`n`7The salesman seems just too shady for you, and you pass on his offer.`n`n");
		output("`7He slinks away, muttering, \"`)You don't know what you're missing, pal.`7\"`n`n");
		output("`7You shake your head, and turn around to head back to the inn.");
	}elseif ($op=="accept"){
		$session['user']['specialinc'] = "";
		$die=e_rand(1,legacy_get_module_pref("hascoin")?44:46);
		output("`n`7Shady though he is, you decide to take up the salesman on his offer.`n`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		debuglog("spent $cost on the shady salesman.");
		switch($die){
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
			case 6:
				output("`7The salesman reaches into one of his deep pockets and pulls out a gem.");
				output("He hands the gem to you and and congratulates you on your wise purchase, ");
				output("then slinks off into the shadows.`n`n");
				$session['user']['gems']++;
				output("You recieve a `%gem`7!");
				debuglog("got a gem from the shady salesman.");
				break;
			case 7:
			case 8:
				output("`7The salesman reaches into one of his deep pockets and pulls out a gold coin in a plastic case.");
				output("The salesman explains to you that this coin is very rare, and very old.");
				output("He then slinks off into the shadows as you examine the coin, ");
				output("which you angrily realize looks rather like every other gold coin you've ever seen.`n`n");
				$session['user']['gold']++;
				output("You recieve `^1 gold`7...");
				debuglog("recieved 1 gold from the shady salesman.");
				break;
			case 5:
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial and explains that it is a salve that he got from Crazy Audrey herself, and a wise purchase.");
				output("He then slinks off into the shadows as you apply the salve to your toes.`n`n");
				output("You `@gain`7 a turn!");
				$session['user']['turns']++;
				break;
			case 11:
			case 12:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial and explains that it is a salve that he got from Crazy Audrey herself, and a wise purchase.");
				output("He then slinks off into the shadows as you apply the salve to your toes.`n`n");
				output("Your toes soon smell as bad as Mireraband's!`n");
				if ($session['user']['turns']>0){
					output("You `\$lose`7 a turn!");
					$session['user']['turns']--;
				}
				break;
			case 13:
			case 14:
			case 15:
			case 16:
			case 17:
			case 18:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("`&You feel healthy!`7");
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(legacy_num($session['user']['maxhitpoints'])/4);
				break;
			case 19:
			case 20:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("You feel `\$sick`7!");
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(legacy_num($session['user']['maxhitpoints'])/4);
				if ($session['user']['hitpoints']<1){
					$session['user']['hitpoints']=1;
				}
				break;
			case 21:
			case 22:
			case 23:
			case 24:
			case 25:
			case 26:
				output("`7The salesman searches his deep pockets, then looking slightly embarrassed, ");
				output("he picks up a mug from the table behind him.");
				output("He says to you, \"`)You've purchased on of the best things there are around here, an ale from this very inn!`7\"");
				output("He hands you the mug and slinks off into the shadows as you drink it down.`n`n");
				
				$drunk=legacy_get_module_pref("drunkeness","drinks");
				if ($drunk<legacy_get_module_setting("maxdrunk","drinks")){
					output("You enjoy a cold ale!`n");
					$drunk= legacy_num($drunk) + legacy_num(33);
					legacy_set_module_pref("drunkeness",$drunk,"drinks");
					$add=e_rand(1,3);
					if ($add==1){
						$session['user']['turns']++;
						output("`&You feel vigorous!`7");
					}else{
						$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(round(legacy_num($session['user']['maxhitpoints'])/10));
						output("`&You feel healthy!`7");
					}
					output("`nYou feel buzzed!");
					apply_buff('buzz', array(
						"name"=>"`#Buzz",
						"rounds"=>10,
						"wearoff"=>"Your buzz fades.",
						"atkmod"=>1.25,
						"roundmsg"=>"You\'ve got a nice buzz going.",
						));
				}else{
					output("`7In your drunkenness, you spill the drink on yourself, completely missing your mouth.");
				}
				break;
			case 27:
			case 28:
				output("`7The salesman searches his deep pockets, then looking slightly embarrassed, ");
				output("he picks up a mug from the table behind him.");
				output("He says to you, \"`)You've purchased on of the best things there are around here, an ale from this very inn!`7\"");
				output("He hands you the mug and slinks off into the shadows as you start to drink it down.`n`n");
				$drunk=legacy_get_module_pref("drunkeness","drinks");
				if ($drunk<legacy_get_module_setting("maxdrunk","drinks")){
					output("You make an ugly face, as it turned out to be one of Cedrick's beers!`n");
					$drunk= legacy_num($drunk) + legacy_num(33);
					legacy_set_module_pref("drunkeness",$drunk,"drinks");
					$add=e_rand(1,3);
					if ($add==1){
						$session['user']['turns']--;
						output("You feel `\$sluggish`7!");
					}else{
						$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(round(legacy_num($session['user']['maxhitpoints'])/20));
						output("You feel `\$sick`7!");
					}
					output("`nYou feel tipsy!");
					apply_buff('buzz', array(
						"name"=>"`#Tipsiness",
						"rounds"=>10,
						"wearoff"=>"Your head clears up.",
						"defmod"=>.95,
						"roundmsg"=>"You are feeling rather tipsy."
						));
				}else{
					output("`7In your drunkenness, you spill the drink on yourself, completely missing your mouth.");
				}
				break;
			case 29:
			case 30:
			case 31:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial, and explains that it is one of Cedrick's magic vitality potions, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("Your hitpoints have been `bpermanently`b `@increased`7 by 1!");
				$session['user']['maxhitpoints']++;
				$session['user']['hitpoints']++;
				break;
			case 32:
				if ($session['user']['maxhitpoints']>legacy_num($session['user']['level'])*10){	
					output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
					output("He hands you the vial, and explains that it is one of Cedrick's magic vitality potions, and a wise purchase.");
					output("He then slinks off into the shadows as you drink the potion.`n`n");
					output("You cough and choke as the potion seems to go down all wrong.`n");
					output("Your hitpoints have been `bpermanently`b `\$decreased`7 by 1!");
					$session['user']['maxhitpoints']--;
					if ($session['user']['hitpoints']>1){
						$session['user']['hitpoints']--;
					}
				}else{
					output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
					output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
					output("He then slinks off into the shadows as you drink the potion.`n`n");
					output("You feel `\$sick`7!");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(legacy_num($session['user']['maxhitpoints'])/4);
					if ($session['user']['hitpoints']<1){
						$session['user']['hitpoints']=1;
					}
				}
				break;
			case 33:
			case 34:
			case 35:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial, and explains that it is one of Cedrick's magic charm potions, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("`&You feel charming!`7");
				$session['user']['charm']++;
				break;
			case 36:
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial, and explains that it is one of Cedrick's magic charm potions, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("You cough and choke as the potion seems to go down all wrong.`n");
				if ($session['user']['charm']>0){
					output("You feel less charming!");
					$session['user']['charm']--;
				}else{
					output("You feel less charming!");
				}
				break;
			case 37:
			case 38:
			case 39:
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your weapon, and a wise purchase.");
				output("He then slinks off into the shadows with your current weapon, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['weapon']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['weapon']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					$session['user']['weapondmg']++;
					$session['user']['attack']++;
					$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) * legacy_num(1.33);
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}elseif ($previously_upgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['weapon']);
				}else{
					$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) * legacy_num(1.33);
					$session['user']['weapon'] =
						str_replace(" -1","",$session['user']['weapon']);
					$session['user']['weapondmg']++;
					$session['user']['attack']++;
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}
				break;
			case 40:
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your weapon, and a wise purchase.");
				output("He then slinks off into the shadows with your current weapon, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['weapon']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['weapon']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					$session['user']['weapondmg']--;
					$session['user']['attack']--;
					$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) * legacy_num(.75);
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);	
				}elseif ($previously_downgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['weapon']);
				}else{
					$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) * legacy_num(.75);
					$session['user']['weapon'] =
						str_replace(" +1","",$session['user']['weapon']);
					$session['user']['weapondmg']--;
					$session['user']['attack']--;
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}
				break;
			case 41:
			case 42:
			case 43:
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your armor, and a wise purchase.");
				output("He then slinks off into the shadows with your current armor, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['armor']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['armor']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					$session['user']['armordef']++;
					$session['user']['defense']++;
					$session['user']['armorvalue']= legacy_num($session['user']['armorvalue']) * legacy_num(1.33);
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}elseif ($previously_upgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['armor']);
				}else{
					$session['user']['armorvalue']= legacy_num($session['user']['armorvalue']) * legacy_num(1.33);
					$session['user']['armor'] =
						str_replace(" -1","",$session['user']['armor']);
					$session['user']['armordef']++;
					$session['user']['defense']++;
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}
				break;
			case 44:
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your armor, and a wise purchase.");
				output("He then slinks off into the shadows with your current armor, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['armor']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['armor']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					$session['user']['armordef']--;
					$session['user']['defense']--;
					$session['user']['armorvalue']= legacy_num($session['user']['armorvalue']) * legacy_num(.75);
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}elseif ($previously_downgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['armor']);
				}else{
					$session['user']['armorvalue']= legacy_num($session['user']['armorvalue']) * legacy_num(.75);
					$session['user']['armor'] =
						str_replace(" +1","",$session['user']['armor']);
					$session['user']['armordef']--;
					$session['user']['defense']--;
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}
				break;
			case 45:
			case 46:
				output("`7The salesman reaches into one of his deep pockets and pulls out a gold coin in a plastic case.");
				output("The salesman explains to you that this coin is very rare, and very old.");
				output("He then slinks off into the shadows as you examine the coin, ");
				output("which you look at skeptically, before realizing it really is very rare and very old.`n`n");
				legacy_set_module_pref("hascoin",1);
				output("You put the rare gold coin into a hidden pocket, and hope you don't forget it is there.");
				
				if (is_module_active("matthias")){
					$astute=legacy_get_module_pref("astuteness","matthias");
					$astute++;
					legacy_set_module_pref("astuteness",$astute,"matthias");
				}
				break;
			}
			output("`n`nYou turn around and head back to the inn.");
				
	}else{
		legacy_set_module_pref("seentoday",1);
		output("`n`7While passing through the inn, a shady figure in a black trenchcoat and fedora catches your eye and motions you over into his dark corner.");
		output("You cautiously apporach the man, wondering what he could want with you.");
		output("Once you are close by he finally speaks, \"`)Greetings, adventurer.");
		output("You look like you could use a break, and I am just the person to give you such a break.");
		output("For the pittance of only `^%s`) gold, I can offer you something that will be a great asset to you on your travels.", $cost);
		output("Bear in mind, I don't offer my services to just anyone, so you're very lucky.");
		output("Although, you will have to decide quickly, as I am quite busy.`7\"");
		output("He stands there with his hands in his deep pockets, awaiting your decision.`n`n");
		output("You ponder the shady salesman's pitch carefully, wondering how useful this mystery item might actually be, somewhat doubting that the salesman was fully honest.");
		legacy_addnav(array("Accept the Salesman's Offer (`^%s`0 gold)", $cost), $from."op=accept");
		legacy_addnav("Pass on the Salesman's Offer",$from."op=pass");
	}
}

function salesman_run(){
}
?>
