<?php
//dragon colors: red: fire, yellow: toxic gas, blue: lightning, white: cold, black: acid, gold: fire, Green: fire
function colordragons_getmoduleinfo(){
	$info = array(
		"name"=>"Colored Dragons",
		"version"=>"3.0",
		"author"=>"DaveS, Aelia additions and cleanup",
		"category"=>"Dragon Mods",
		"download"=>"",
		"vertxtloc"=>"",
		"settings"=>array(
			"Colored Dragons,title",
			"storename"=>"What is the name of the store?,text|`@Dragon Lore",
			"owner"=>"Who is the store owner?,text|Douglas",
			"ownersex"=>"What is the sex of the owner?,enum,0,Male,1,Female|0",
			"storeloc"=>"Where does the store appear?,location|".getsetting("villagename", LOCATION_FIELDS),
			"gemcost"=>"How many gems does it cost to convert dragon scales into a sword or armor?,int|1",
			"minlevel"=>"Minimum level to receive dragon scales sword or armor?,range,3,15,1|10",
			"swordatk"=>"What is the attack of the sword?,range,100,1000,25|100",
			"swordturns"=>"How many turns does the player get for wielding the sword?,int|1",
			"armordef"=>"What is the defense of the armor?,range,100,1000,25|100",
			"armortrav"=>"How many extra travel turns does the player get for wearing the armor?,int|1",
			"dragonbio"=>"Show list of dragon kills for all to see in the bio?,bool|1",
			"pp"=>"Names per page in the HoF?,int|40",
			"Red Dragon,title",
			"The First Dragon to be encountered is the `\$Red Dragon,note",
			"`\$Red Dragon Breath Weapon:  `i`bFire`i`b,note",
			"breathchance1"=>"`\$Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|0",
			"breathbase1"=>"`\$Base max buff Breath damage:,int|3",
			"breathbydk1"=>"`\$Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.5",
			"`\$Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio1"=>"`\$Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.1",
			"defenseratio1"=>"`\$Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.1",
			"hpratio1"=>"`\$Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.1",
			"Yellow Dragon,title",
			"The Second Dragon to be encountered is the `^Yellow Dragon,note",
			"`^Yellow Dragon Breath Weapon: `i`bToxic Gas`i`b,note",
			"breathchance2"=>"`^Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|20",
			"breathbase2"=>"`^Base max buff Breath damage:,int|3",
			"breathbydk2"=>"`^Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.6",
			"`^Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio2"=>"`^Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.2",
			"defenseratio2"=>"`^Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.1",
			"hpratio2"=>"`^Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.2",
			"drag2"=>"`^Min dks before encountering a Dragon:,int|5",
			"gold2"=>"`^Gold Bonus for this Dragon:,int|25",
			"gem2"=>"`^Gem Bonus for this Dragon:,int|0",
			"Blue Dragon, title",
			"The Third Dragon to be encountered is the `!Blue Dragon,note",
			"`!Blue Dragon Breath Weapon: `i`bLightning`i`b,note",
			"breathchance3"=>"`!Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|30",
			"breathbase3"=>"`!Base max buff Breath damage:,int|4",
			"breathbydk3"=>"`!Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.6",
			"`!Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio3"=>"`!Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.2",
			"defenseratio3"=>"`!Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.2",
			"hpratio3"=>"`!Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.2",
			"drag3"=>"`!Min dks before encountering a Dragon:,int|10",
			"gold3"=>"`!Gold Bonus for this Dragon:,int|50",
			"gem3"=>"`!Gem Bonus for this Dragon:,int|1",
			"White Dragon, title",
			"The Fourth Dragon to be encountered is the `&White Dragon,note",
			"`&White Dragon Breath Weapon: `i`bCone of Ice`i`b,note",
			"breathchance4"=>"`&Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|40",
			"breathbase4"=>"`&Base max buff Breath damage:,int|4",
			"breathbydk4"=>"`&Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.7",
			"`&Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio4"=>"`&Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.3",
			"defenseratio4"=>"`&Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.2",
			"hpratio4"=>"`&Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.3",
			"drag4"=>"`&Min dks before encountering a Dragon:,int|20",
			"gold4"=>"`&Gold Bonus for this Dragon:,int|100",
			"gem4"=>"`&Gem Bonus for this Dragon:,int|1",
			"Black Dragon, title",
			"The Fifth Dragon to be encountered is the `)Black Dragon,note",
			"`)Black Dragon Breath Weapon: `i`bAcid`i`b,note",
			"breathchance5"=>"`)Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|50",
			"breathbase5"=>"`)Base max buff Breath damage:,int|5",
			"breathbydk5"=>"`)Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.7",
			"`)Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio5"=>"`)Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.3",
			"defenseratio5"=>"`)Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.3",
			"hpratio5"=>"`)Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.3",
			"drag5"=>"`)Min dks before encountering a Dragon:,int|30",
			"gold5"=>"`)Gold Bonus for this Dragon:,int|150",
			"gem5"=>"`)Gem Bonus for this Dragon:,int|2",
			"Gold Dragon, title",
			"The Sixth Dragon to be encountered is the `6Gold Dragon,note",
			"`6Gold Dragon Breath Weapon: `i`bFire`i`b,note",
			"breathchance6"=>"`6Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|70",
			"breathbase6"=>"`6Base max buff Breath damage:,int|5",
			"breathbydk6"=>"`6Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.8",
			"`6Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio6"=>"`6Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.4",
			"defenseratio6"=>"`6Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.3",
			"hpratio6"=>"`6Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.4",
			"drag6"=>"`6Min dks before encountering a Dragon:,int|40",
			"gold6"=>"`6Gold Bonus for this Dragon:,int|700",
			"gem6"=>"`6Gem Bonus for this Dragon:,int|0",
			"Green Dragon,title",
			"The Seventh Dragon to be encountered is the `@Green Dragon,note",
			"`@Green Dragon Breath Weapon: `i`bFire`i`b,note",
			"breathchance7"=>"`@Chance of Dragon receiving Breath Weapon Buff:,range,0,100,5|90",
			"breathbase7"=>"`@Base max buff Breath damage:,int|6",
			"breathbydk7"=>"`@Base buff Breath damage per dk:,floatrange,0.0,2.0,0.1|0.9",
			"`@Max Damage = Base + DamageperDK*numberofdks,note",
			"attackratio7"=>"`@Ratio of Dragon's attack to Player's:,floatrange,1.0,3.0,0.1|1.4",
			"defenseratio7"=>"`@Ratio of Dragon's defense to player's:,floatrange,1.0,3.0,0.1|1.4",
			"hpratio7"=>"`@Ratio of Dragon's hp to player's:,floatrange,1.0,3.0,0.1|1.4",
			"drag7"=>"`@Min dks before encountering a Dragon:,int|60",
			"gold7"=>"`@Gold Bonus for this Dragon:,int|500",
			"gem7"=>"`@Gem Bonus for this Dragon:,int|2",
		),
		"prefs"=>array(
			"Dragon Kills,title",
			"color"=>"What color dragon are they fighting?,enum,1,Red,2,Yellow,3,Blue,4,White,5,Black,6,Gold,7,Green|0",
			"dks1"=>"Number of times to have slain the Red Dragon?,int|0",
			"dks2"=>"Number of times to have slain the Yellow Dragon?,int|0",
			"dks3"=>"Number of times to have slain the Blue Dragon?,int|0",
			"dks4"=>"Number of times to have slain the White Dragon?,int|0",
			"dks5"=>"Number of times to have slain the Black Dragon?,int|0",
			"dks6"=>"Number of times to have slain the Gold Dragon?,int|0",
			"dks7"=>"Number of times to have slain the Green Dragon?,int|0",
			"Dragon Scales and Artifacts,title",
			"dragweap"=>"Is the player wielding the Dragon Sword?,enum,0,No,1,Yes,2,Being Made,3,Ready for Pickup|0",
			"dragarm"=>"Is the player wearing the Dragon Armor?,enum,0,No,1,Yes,2,Being Made,3,Ready for Pickup|0",
			"scale1"=>"Does the player have a Red Dragon Scale?,bool|0",
			"scale2"=>"Does the player have a Yellow Dragon Scale?,bool|0",
			"scale3"=>"Does the player have a Blue Dragon Scale?,bool|0",
			"scale4"=>"Does the player have a White Dragon Scale?,bool|0",
			"scale5"=>"Does the player have a Black Dragon Scale?,bool|0",
			"scale6"=>"Does the player have a Gold Dragon Scale?,bool|0",
			"scale7"=>"Does the player have a Green Dragon Scale?,bool|0",
		)
    );
    return $info;
}
function colordragons_install(){
	module_addhook("buffdragon");
	module_addhook("dragonkilltext");
	module_addhook("village");
	module_addhook("footer-hof");
	module_addhook("bioinfo");
	module_addhook("newday");
	return true;
}
function colordragons_uninstall(){
	return true;
}
function colordragons_dohook($hookname,$args){
	global $session, $REQUEST_URI;
	$argsid = $args['acctid'];
	switch($hookname){
	case "newday":
    include("modules/colordragons/colordragons_newday.php");
	break;
	case "buffdragon":
    include("modules/colordragons/colordragons_buffdragon.php");
	break;
	case "dragonkilltext":
    include("modules/colordragons/colordragons_dragonkilltext.php");    
	break;
	case "shades":
			strip_buff('dragonfire');
	break;
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("storeloc")) {
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args['marketnav']);
			tlschema();
			legacy_addnav(array("%s",legacy_get_module_setting("storename")),"runmodule.php?module=colordragons&op=enter");
		}
	break;
	case "footer-hof":
		legacy_addnav("Warrior Rankings");
		legacy_addnav("`\$C`^o`!l`&o`)r`6e`@d `\$D`^r`!a`&g`)o`6n`@s", "runmodule.php?module=colordragons&op=hof&op2=7");	
	break;
	case "bioinfo":
		for ($i=1;$i<=7;$i++) {
			$count = legacy_num($count) + legacy_num( legacy_num(legacy_get_module_pref("dks".$j,"colordragons",$args['acctid'])));
			$j=legacy_num($i)+1;
		}
		if (($count>0 && legacy_get_module_setting("dragonbio")==1)||($count>0 && $session['user']['acctid']==$args['acctid']))
			legacy_addnav("Dragon Kills","runmodule.php?module=colordragons&op=dragonbio&user=$argsid&return=".URLencode($_SERVER['REQUEST_URI']));
	break;
	}
	return $args;
}
function colordragons_run(){
    include("modules/colordragons/colordragons.php");
}
?>