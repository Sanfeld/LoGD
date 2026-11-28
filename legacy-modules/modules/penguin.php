<?php

function penguin_getmoduleinfo(){
	$info = array(
		"name"=>"Penguin Overlord",
		"author"=>"Chris Vorndran",
		"version"=>"1.02c",
		"category"=>"Forest",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=94",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"settings"=>array(
			"Penguin HoF and Statue,title",
				"lastpenk"=>"Latest Penguin Killer!,int|0",
				"pp"=>"Display how many per page,int|25",
				"login-disp"=>"Display on Login Page?,bool|0",
				"scity"=>"What city does the statue show in,location|".getsetting("villagename", LOCATION_FIELDS),
			"Penguin Restrictions and Hero,title",
				"minlevel"=>"Minimum level until Penguin can be seen in the forest?,range,1,18,1|7",
				"mindk"=>"Minimum amount of DKs before Penguin can be seen in the forest?,int|0",
				"allowspecial"=>"Allow the use of Specialties in Penguin Battle?,bool|1",
				"city"=>"Name of Penguin City,text|Pengington",
				"mayor-name"=>"Name of the Penguin City Mayor,text|Lamington",
			"Penguin Stat Control Panel,title",
				"weap"=>"Penguin's Weapon,text|Finger Ray",
                                "armr"=>"Penguin's Armor,text|Penguin Feather Mail",
				"hpflux"=>"Multiplier of user's hitpoints to set Penguin's HP,floatrange,1,2,.05|1.25",
				"atkflux"=>"Multiplier of user's attack to set Penguin's ATK,floatrange,1,2,.05|1.1",
				"defflux"=>"Multiplier of user's defense to set Penguin's DEF,floatrange,1,2,.05|1.1",
				"exp-win"=>"Multipler of user's experience at win,floatrange,0,1,.05|.15",
				"exp-lose"=>"Multipler of user's experience at loss,floatrange,0,1,.05|.1",
				"earn-gold"=>"Does the player earn gold at PK?,bool|1",
				"The amount of gold is based from the length of the user's name then raised to the 2.5 power.,note",
				"earn-gems"=>"Does the player earn gems at PK?,bool|1",
				"Gem gain is equivalent to the user's level.,note",
				"usebuff"=>"Penguin Overlord uses special weapon buff?,bool|1",
		),
		"prefs"=>array(
			"Penguin Overlord Prefs,title",
				"fal"=>"Has this user fought and lost to the Penguin?,bool|0",
				"faw"=>"Has this user fought and won against the Penguin?,bool|0",
				"penk"=>"Penguin Kills,int|0",
		),
	);
	return $info;
}
function penguin_install(){
	module_addhook("forest");
	// module_addhook("newday");
	module_addhook("biostat");
	module_addhook("dragonkilltext");
	module_addhook("village-desc");
	module_addhook("footer-hof");
	module_addhook("index");
	return true;
}
function penguin_uninstall(){
	return true;
}
function penguin_dohook($hookname,$args){
	global $session;
	$city = legacy_get_module_setting("scity");
	switch ($hookname){
		case "forest":
			if ($session['user']['level'] >= legacy_get_module_setting("minlevel") 
				&& $session['user']['dragonkills'] >= legacy_get_module_setting("mindk")){
					legacy_addnav("Fight");
					if (!legacy_get_module_pref("faw") && !legacy_get_module_pref("fal")) legacy_addnav("`QSeek out the Penguin`0","runmodule.php?module=penguin&op=enter");
			}
			break;
		// case "newday":
			// set_module_pref("fal",0);
			// break;
		case "dragonkilltext":
			legacy_set_module_pref("faw",0);
			legacy_set_module_pref("fal",0);
			break;
		case "biostat":
			global $target;
			$penk = legacy_get_module_pref("penk","penguin",$target['acctid']);
			if ($penk > 0) output("`^Penguin Kills: `@%s`0`n",$penk);
			break;
		case "footer-hof":
			legacy_addnav("Warrior Rankings");
			legacy_addnav("Penguin Kills","runmodule.php?module=penguin&op=hof");
			break;
		case "village-desc":
			if ($session['user']['location'] == $city){
				$id = legacy_get_module_setting("lastpenk");
				$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$id";
				$res = db_query($sql);
				$row = db_fetch_assoc($res);
				if ($id == 0){
					$name = "MightyE";
				}else{
					$name = $row['name'];
				}
				output("`n`QLooking around, you notice a small gaggle of penguins erecting a statue.");
				output("This is a statue of `@%s`Q, the Penguin Killer!`n",$name);
				if (has_buff("penoverlord") && $session['user']['weapon'] != legacy_get_module_setting("weap")) strip_buff("penoverlord");
				}
				break;		
		case "index":
			if (legacy_get_module_setting("login-disp")){
				$p_killer = "MightyE";
				$hero = legacy_get_module_setting("lastpenk");
				if ($hero != 0) {
					$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$hero'";
					$res = db_query($sql);
					$row = db_fetch_assoc($res);
					$p_killer = $row['name'];
				}
				output("`QThe Penguin Overlord was last destroyed by: `&%s`0`n",$p_killer);
			}
			break;
		}
	return $args;
}
function penguin_run(){
	global $session;
	$op = httpget('op');
	$page = httpget('page');
	
	$m_name = legacy_get_module_setting("mayor-name");
	// Fluxes
	$hpflux = legacy_get_module_setting("hpflux");
	$atkflux = legacy_get_module_setting("atkflux");
	$defflux = legacy_get_module_setting("defflux");
	// Now, let's build our stats...
	$hp = (floor(legacy_num($session['user']['maxhitpoints'])*legacy_num($hpflux)));
	$atk = (floor(legacy_num($session['user']['attack'])*legacy_num($atkflux)));
	$def = (floor(legacy_num($session['user']['defense'])*legacy_num($defflux)));
	$name = legacy_translate_inline("Penguin Overlord");
	$badguy = array(
		"creaturename"=>$name,
		"creatureweapon"=>legacy_translate_inline(legacy_get_module_setting("weap")),
		"creaturelevel"=>$session['user']['level'],
		"creatureattack"=>$atk,
		"creaturedefense"=>$def,
		"creaturehealth"=>$hp,
		"diddamage"=>0
		);
	page_header(array("%s: The City of Penguins",legacy_get_module_setting("city")));
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");
	switch ($op){
		case "hof":
			page_header("Hall of Fame");
			$pp = legacy_get_module_setting("pp");
			$pageoffset = (int)$page;
			if ($pageoffset > 0) $pageoffset--;
			$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
			$from = legacy_num($pageoffset)+1;
			$limit = "LIMIT $pageoffset,$pp";
			$sql = "SELECT COUNT(userid) AS c FROM $mu 
					WHERE modulename = 'penguin' 
					AND setting = 'penk' 
					AND value >= '1'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$total = $row['c'];
			if (legacy_num($from) + legacy_num($pp) < $total){
				$cond = legacy_num($pageoffset)+legacy_num($pp);
			}else{
				$cond = $total;
			}
			$sql = "SELECT (prefs.value+0) AS pks, users.name, users.level FROM $mu AS prefs, $ac AS users 
					WHERE prefs.setting='penk' 
					AND prefs.value>0 
					AND prefs.modulename='penguin' 
					AND prefs.userid=users.acctid 
					ORDER BY (prefs.value+0) DESC, 
					prefs.userid ASC 
					$limit";
			$result = db_query($sql);
			$count = db_num_rows($result);
			$rank = legacy_translate_inline("Rank");
			$name = legacy_translate_inline("Name");
			$pk = legacy_translate_inline("Penguin Kills");
			$lev = legacy_translate_inline("Level");
			legacy_rawoutput("<big>");
			output("`c`b`^Penguin Killers of the Land`b`c`0`n");
			legacy_rawoutput("</big>");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$pk</td><td>$lev</td></tr>");
			debug($cond.$count);
			if (db_num_rows($result)>0){
				$i = 0;
				while($row = db_fetch_assoc($result)){
					$i++;
					if ($row['name'] == $session['user']['name']){
						legacy_rawoutput("<tr class='trhilight'><td>");
					} else {
						legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
					}
					output_notl("$i.");
					legacy_rawoutput("</td><td>");
					output_notl("`&%s`0",$row['name']);
					legacy_rawoutput("</td><td>");
					output_notl("`c`@%s`c`0",$row['pks']);
					legacy_rawoutput("</td><td>");
					output_notl("`c`@%s`c`0",$row['level']);
					legacy_rawoutput("</td></tr>");
					}
				}
				legacy_rawoutput("</table>");
			if ($total>$pp){
				legacy_addnav("Pages");
				for ($p = 0; $p < $count && $cond; $p = legacy_num($p) + legacy_num( $pp)){
					legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$count)), "runmodule.php?module=penguin&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
				}
			}
			legacy_blocknav("forest.php");
			legacy_addnav("Other");
			legacy_addnav("Back to HoF", "hof.php");
			break;
		case "enter":
			output("`@Exitting the forest, you stumble upon a small city.");
			output("A very small city in fact... inhabited by Penguins.");
			output("A regal looking Penguin walks over to you, and says, \"`QHello there...`@\"");
			output("You extend your hand, to which he quickly inspects it, noting the scars and such.");
			output("He jumps in glee, \"`QAre ye here to destroy the Penguin Overlord?!`@\"");
			output("He shakes his head quickly, \"`QWhere are my manners... my name is %s.`@\"",$m_name);
			legacy_addnav("Options");
			legacy_addnav("Continue","runmodule.php?module=penguin&op=cave");
			legacy_addnav("`b`QLeave`b","runmodule.php?module=penguin&op=leave");
			break;
		case "cave":
			output("`@The regal penguin tucks his coattails behind him, and continues to walk with you through the city.");
			output("\"`QA long time ago, one of my own children had run away from the city.");
			output("In his running, he had found this cave up here.");
			output("Inside of this cave, is a massive crystal... quite radioactive.");
			output("This crystal gave my son super-penguin strength, and since then... he has been exacting his revenge upon our city.");
			output("It is pertinent that someone destroys him soon... he may be my son, but I did not raise him to do these things.");
			output("So, will you help us, and eradicate our problem?`@\"");
			output("One small penguin walks over to you, and places a necklace around your neck.");
			legacy_addnav("Options");
			legacy_addnav("Enter Cave","runmodule.php?module=penguin&op=pre");
			legacy_addnav("`b`QLeave`b","runmodule.php?module=penguin&op=leave");
			break;
		case "pre":
			output("`@%s smiles, and shakes your hand.",$m_name);
			output("He thanks you, before running back to town.`0");
			$session['user']['badguy'] = createstring($badguy);
			$op = "fight";
			httpset("op",$op);
			break;
		case "leave":
			output("`@%s's smile fades and then he nods.",$m_name);
			output("\"`QI understand... it is your time.");
			output("If you wish to spend it elsewhere, I understand.");
			output("Well, take care...`@\"");
			output("He takes one last look at you, as you depart from the city.");
			output("Penguin children swarm to your feet, beckoning you not to go.");
			legacy_addnav("Fight Penguin!","runmodule.php?module=penguin&op=pre");
			villagenav();
			break;
		}
	if ($op == "fight"){
		$battle = true;
		if (legacy_get_module_setting('usebuff') == 1) {
			$name = legacy_get_module_setting('weap');
			apply_buff('penoverlord',array(
				"name"=>$name,
				"roundmsg"=>"`#\"`Q{goodguy}`\$, prepare to die!`#\" `Qcackles `^Penguin Overlord`Q.",
				"atkmod"=>1 - min(legacy_num($session['user']['dragonkills']) / 100,0.4),
				"defmod"=>1 - min(legacy_num($session['user']['dragonkills']) / 100,0.4),
				"rounds"=>-1,
				"minioncount"=>1,
				"mingoodguydamage"=>min($session['user']['dragonkills'],25) + 1,
				"maxgoodguydamage"=>min($session['user']['dragonkills'],75) + legacy_num($session['user']['level']),
				"effectmsg"=>"`QYou are struck for `!{damage}`Q damage!",
				"expireafterfight"=>1,
				"schema"=>"module-penguin"
			));
		}
	}
	if ($battle){
		include("battle.php");
			if ($victory){
			if ($session['user']['hitpoints'] < 1) {
	         	$session['user']['alive'] = true;
	         	$session['user']['hitpoints'] = 1;
	        	 output("That Penguin almost gave YOU the bird!!");
	        	 } else {}
				global $badguy;
				$exp = round(legacy_num($session['user']['experience'])*legacy_num(legacy_get_module_setting("exp-win")));
				if (legacy_get_module_setting("earn-gold")) 
					$gold = round(pow(min(10,strlen($session['user']['name'])),2.5))+e_rand(1,1500);  
				if (legacy_get_module_setting("earn-gems")) $gems = $session['user']['level'];
				if ($badguy['diddamage'] == 0 &&  $session['user']['weapon'] != legacy_get_module_setting("weap")) {
					output("`c`b`\$Flawless Fight!`0`b`c`n");
					output("`QLamington comes up to you and proffers a`1 %s`Q, the weapon the Penguin Overlord used. \"`&We have no use for this. You may take it if it would help you in your adventures. It is the least we can offer you as thanks.`Q\"`n",legacy_get_module_setting("weap"));
					output("You gladly accept the fine gift, and offer to leave your %s `Qwith the Penguins as a memento.`0",$session['user']['weapon']);
					$gold = round(legacy_num($gold)*1.33);
					$gems = round(legacy_num($gems)*1.33);
					$session['user']['weapon'] = legacy_get_module_setting("weap");
					$session['user']['attack'] = legacy_num($session['user']['attack']) - legacy_num( $session['user']['weapondmg']);
					$session['user']['weapondmg'] = round(legacy_num($session['user']['weapondmg'])*1.33);
					$session['user']['weaponvalue']= legacy_num($session['user']['weaponvalue']) * legacy_num(1.33);
					$session['user']['attack'] = legacy_num($session['user']['attack']) + legacy_num( $session['user']['weapondmg']);
					$weapon = $session['user']['weapon'];
					$weaponmsg = "`b`1You have the mighty`^ $weapon`1 in your possession!`b`0";
	                legacy_addnews("`@".$session['user']['name']." `Qhas slain the Penguin, and saved the entire Penguin City from death and destruction!!  As a token of gratitude the penguins have presented `@".$session['user']['name']." `Qwith the legendary `1".legacy_get_module_setting("weap")."`Q!!`0");				
					apply_buff('penoverlord',array(
						"name"=>legacy_get_module_setting("weap"),
						"roundmsg"=>"`#\"`Q{badguy}`\$, feel my wrath!`#\" `Qshouts `^{goodguy}`Q.",
						"atkmod"=>1 + min(round(legacy_num(legacy_get_module_pref("penk"))/100,2),0.5),
						"rounds"=>-1,
						"minioncount"=>1,
						"minbadguydamage"=>min($session['user']['dragonkills'],25) + 1,
						"maxbadguydamage"=>min($session['user']['dragonkills'],75) + ceil(legacy_num($session['user']['level'])*0.8),
						"effectmsg"=>"`QYou strike {badguy} `Qfor `!{damage}`Q damage!",
						"survivenewday"=>1,
						"newdaymessage"=>$weaponmsg,
						"schema"=>"module-penguin"
					));
				legacy_set_module_setting("lastpenk",$session['user']['acctid']);
				legacy_set_module_pref("faw",1);
				$penk = legacy_get_module_pref("penk");
				$penk++;
				legacy_set_module_pref("penk",$penk);
				output("`n`@%s runs to the mouth of the cave, eager to shake your hand.",$m_name);
				output("\"`QThank you, so very much!");
				output("Now, we may live in peace...`@\"");
				output("`n`nNear the corner of the cave, you see a baby penguin walking inside of the cave.");
				output("Thinking nothing bad can come of it, you let the youngster on its way.");
				output("Next to the Cave, you etch another mark in, bringing your Penguin Kills to `^%s`@.",$penk);
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$reward = e_rand(1,4);
add_item ((int)$tok,(int)$reward);
				}else if($badguy['diddamage'] == 0 &&  $session['user']['armor'] != legacy_get_module_setting("armr")) {
     				output("`c`b`\$Flawless Fight!`0`b`c`n");
					output("`QLamington comes up to you and proffers a`1 %s`Q, the armor the Penguin Overlord used. \"`&We have no use for this. You may take it if it would help you in your adventures. It is the least we can offer you as thanks.`Q\"`n",legacy_get_module_setting("armr"));
					output("You gladly accept the fine gift, and offer to leave your %s `Qwith the Penguins as a memento.`0",$session['user']['armor']);
					$gold = round(legacy_num($gold)*1.33);
					$gems = round(legacy_num($gems)*1.33);
					$session['user']['armor'] = legacy_get_module_setting("armr");
					$session['user']['defense'] = legacy_num($session['user']['defense']) - legacy_num( $session['user']['armordef']);
					$session['user']['armordef'] = round(legacy_num($session['user']['armordef'])*1.33);
					$session['user']['armorvalue']= legacy_num($session['user']['armorvalue']) * legacy_num(1.33);
					$session['user']['defense'] = legacy_num($session['user']['defense']) + legacy_num( $session['user']['armordef']);
					$armor = $session['user']['armor'];
					$armrmsg = "`b`1You have the awesome`^ $armor`1 in your possession!`b`0";
					apply_buff('penoverlord',array(
						"name"=>legacy_get_module_setting("armr"),
						"roundmsg"=>"`#\"The Plutonium Penguin Feathers minimize the attack of the {badguy}!",
						"defmod"=>1 + min(round(legacy_num(legacy_get_module_pref("penk"))/100,2),0.5),
						"rounds"=>-1,
						"minioncount"=>1,
						"mingoodguydamage"=>min($session['user']['dragonkills'],25) + 1,
						"maxgoodguydamage"=>min($session['user']['dragonkills'],75) + ceil(legacy_num($session['user']['level'])*0.8),
						"survivenewday"=>1,
						"newdaymessage"=>$armrmsg,
						"schema"=>"module-penguin"
					));
				legacy_set_module_setting("lastpenk",$session['user']['acctid']);
				legacy_set_module_pref("faw",1);
				$penk = legacy_get_module_pref("penk");
				$penk++;
				legacy_set_module_pref("penk",$penk);
				output("`n`@%s runs to the mouth of the cave, eager to shake your hand.",$m_name);
				output("\"`QThank you, so very much!");
				output("Now, we may live in peace...`@\"");
				output("`n`nNear the corner of the cave, you see a baby penguin walking inside of the cave.");
				output("Thinking nothing bad can come of it, you let the youngster on its way.");
				output("Next to the Cave, you etch another mark in, bringing your Penguin Kills to `^%s`@.",$penk);
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$reward = e_rand(1,4);
add_item ((int)$tok,(int)$reward);
					legacy_addnews("`@".$session['user']['name']." `Qhas slain the Penguin, and saved the entire Penguin City from death and destruction!!  As a token of gratitude the penguins have presented `@".$session['user']['name']." `Qwith the legendary `1".legacy_get_module_setting("armr")."`Q!!`0");
				}else{
				legacy_set_module_setting("lastpenk",$session['user']['acctid']);
				legacy_set_module_pref("faw",1);
				$penk = legacy_get_module_pref("penk");
				$penk++;
				legacy_set_module_pref("penk",$penk);
				output("`n`@%s runs to the mouth of the cave, eager to shake your hand.",$m_name);
				output("\"`QThank you, so very much!");
				output("Now, we may live in peace...`@\"");
				output("`n`nNear the corner of the cave, you see a baby penguin walking inside of the cave.");
				output("Thinking nothing bad can come of it, you let the youngster on its way.");
				output("Next to the Cave, you etch another mark in, bringing your Penguin Kills to `^%s`@.",$penk);
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$reward = e_rand(1,4);
add_item ((int)$tok,(int)$reward);
					legacy_addnews("`@%s `Qhas slain the Penguin, and saved the entire Penguin City from death and destruction!!`0",$session['user']['name']);
				}
				$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($exp);
				if (legacy_get_module_setting("earn-gold")) $session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
				if (legacy_get_module_setting("earn-gems")) $session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
				debuglog("attained $exp experience, $gold gold and $gems gems for slaying the Penguin!");
				output("`n`n`^Spoils:`n");
				output("`^Experience: `@%s`n",$exp);
				if (legacy_get_module_setting("earn-gold")) output("`^Gold: `@%s`n",$gold);
				if (legacy_get_module_setting("earn-gems")) output("`^Gems: `@%s`n",$gems);
output("`QValor `^Tokens`@: %s`n",$reward);
			}elseif($defeat){
				$exp = round(legacy_num($session['user']['experience'])*legacy_num(legacy_get_module_setting("exp-lose")));
				$session['user']['alive']=false;
				$session['user']['gold']=0;
				$session['user']['hitpoints']=0;
				legacy_set_module_pref("fal",1);
				$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exp);
				debuglog("lost $exp experience to the Penguin");
				output("`@Penguin strikes down with his `^%s`@, and your body is crushed.",legacy_get_module_setting("weap"));
				output("He begins to cackle, and smiles softly.");
				output("`\$Charon `@comes forth, and whisks your body off to `\$Ramius`@.");
				legacy_addnews("%s `Qhas been destroyed by the Penguin Overlord. The city of Pengington now lies in radioactive ruin!",$session['user']['name']);
				legacy_addnav("Return to the Shades","shades.php");
				legacy_blocknav("forest.php");
			}else{
				$script = "runmodule.php?module=penguin";
				require_once("lib/fightnav.php");
				fightnav(legacy_get_module_setting("allowspecial"),true,$script);
				legacy_blocknav("forest.php");
			}
		}
	legacy_addnav(" Leave ");
	legacy_addnav("Return to the Forest","forest.php");
page_footer();
}
?>