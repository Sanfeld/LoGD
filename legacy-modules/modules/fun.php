<?php

require_once("lib/villagenav.php");
require_once("lib/http.php");
require_once("lib/commentary.php");
function fun_getmoduleinfo(){
	$info = array(
		"name"=>"Dragon Riders Fun House",
		"author"=>"Chris Vorndran hooked up by killinmachine",
		"version"=>"1.0",
		"category"=>"Village",
		"download"=>"killin hookup",
		"settings"=>array(
			"Dragon Riders Fun House Settings,title",
			"flickal"=>"How many times to flick boogers,int|10",
			"shootal"=>"How many times to shoot spitballs,int|10",
			"flingal"=>"How many times to fling dingleberries,int|10",
			"flipal"=>"How many times to flip cow patties,int|10",
			"lungeal"=>"How many times to lunge hairballs,int|10",
			"throwal"=>"How many times to throw firebombs,int|10",
			"hurlal"=>"How many times to hurl grenades,int|10",
			"tossal"=>"How many times to toss bricks,int|10",
			"dropal"=>"How many times to drop eggs,int|10",
			"slapal"=>"How many times to slap fish,int|10",
			"pullal"=>"How many times to pull down pants,int|10",
			"wedgeal"=>"How many times to give wedgies,int|10",
			"Dragon Riders Fun House Location,title",
			"funloc"=>"Where does Dragon Riders Fun House appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"hook"=>"Hook to a single city?,bool|0",
			),
		"prefs"=>array(
			"Dragon Riders Fun House Preferences,title",
			"flick"=>"How many times have flick boogers,int|0",
			"shoot"=>"How many times have shoot spitballs,int|0",
			"fling"=>"How many times have fling dingleberries,int|0",
			"flip"=>"How many times have flip cow patties,int|0",
			"lunge"=>"How many times have lunge hairballs,int|0",
			"throw"=>"How many times have throw firebombs,int|0",
			"hurl"=>"How many times have hurl grenades,int|0",
			"toss"=>"How many times have toss bricks,int|0",
			"drop"=>"How many times have drop eggs,int|0",
			"slap"=>"How many times have slap fish,int|0",
			"pull"=>"How many times have pulled pants down,int|0",
			"wedge"=>"How many times have given wedgies,int|0",
			"used"=>"How many times been used,int|0",
			"event"=>"Event Message,text|",
			)
		);
	return $info;
	}
function fun_install(){
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("newday");
	module_addhook("everyhit");
	return true;
}
function fun_uninstall(){
	return true;
}
function fun_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "changesetting":
			if ($args['setting'] == "villagename") {
		    if ($args['old'] == legacy_get_module_setting("funloc")) {
			legacy_set_module_setting("funloc", $args['new']);
       }
    }
		break;
		case "moderate":
			$args['sweettalk'] = "Fun House";
			break;
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("funloc")) {
			tlschema($args['schemas']['marketnav']);
		    legacy_addnav($args['marketnav']);
			tlschema();
			legacy_addnav("`^Dragon `4Riders `^Fun House","runmodule.php?module=fun&op=enter");
		}
        break;
		case "newday":
			legacy_set_module_pref("used",0);
			legacy_set_module_pref("flick",0);
			legacy_set_module_pref("shoot",0);
			legacy_set_module_pref("fling",0);
			legacy_set_module_pref("flip",0);
			legacy_set_module_pref("lunge",0);
			legacy_set_module_pref("throw",0);
			legacy_set_module_pref("hurl",0);
			legacy_set_module_pref("toss",0);
			legacy_set_module_pref("drop",0);
			legacy_set_module_pref("slap",0);
			legacy_set_module_pref("pull",0);
			legacy_set_module_pref("wedge",0);
	break;
		case "everyhit":
			if (legacy_get_module_pref('event') <> ""){
				$message=legacy_get_module_pref('event');
				output("`4`c`bSpecial News Bulletin: %s`b`c`7`n`n",$message);
				legacy_set_module_pref('event',"");
			}
}
return $args;
}
function fun_run(){
global $session;
$times = legacy_get_module_setting("times");
$used = legacy_get_module_pref("used");
$flickal = legacy_get_module_setting("flickal");
$flick = legacy_get_module_pref("flick");
$shootal = legacy_get_module_setting("shootal");
$shoot = legacy_get_module_pref("shoot");
$flingal = legacy_get_module_setting("flingal");
$fling = legacy_get_module_pref("fling");
$flipal = legacy_get_module_setting("flipal");
$flip = legacy_get_module_pref("flip");
$lungeal = legacy_get_module_setting("lungeal");
$lunge = legacy_get_module_pref("lunge");
$throwal = legacy_get_module_setting("throwal");
$throw = legacy_get_module_pref("throw");
$hurlal = legacy_get_module_setting("hurlal");
$hurl = legacy_get_module_pref("hurl");
$tossal = legacy_get_module_setting("tossal");
$toss = legacy_get_module_pref("toss");
$dropal = legacy_get_module_setting("dropal");
$drop = legacy_get_module_pref("drop");
$slapal = legacy_get_module_setting("slapal");
$slap = legacy_get_module_pref("slap");
$pullal = legacy_get_module_setting("pullal");
$pull = legacy_get_module_pref("pull");
$wedgeal = legacy_get_module_setting("wedgeal");
$wedge = legacy_get_module_pref("wedge");
$op = httpget("op");
page_header("Dragon Riders Fun House");
	
	if($op=="enter"){
			output("`7A bell rings on the shop door as you step in to investigate this new establishment.");
			output(" `7Sweet aromas assault your senses and a warm angelic seeming voice greets you.");
			output(" `7You turn to see a woman, of goddess like beauty and an ageless face.");
			output(" `7She smiles brightly, \"Hello there...I am Fantasy Star...`7welcome to Dragon Riders Fun shop!");
			output(" `4What would you like to do today?\"`n`n");
			legacy_addnav("Other Fun Stuff");
			legacy_addnav("Talk Amongst Others","runmodule.php?module=fun&op=talk");
		if ($flick<$flickal) legacy_addnav("Flick Boogers","runmodule.php?module=fun&op=flick");
		if ($shoot<$shootal) legacy_addnav("Shoot Spitballs","runmodule.php?module=fun&op=shoot");
		if ($fling<$flingal) legacy_addnav("Pick Dingleberries","runmodule.php?module=fun&op=fling");
		if ($flip<$flipal) legacy_addnav("Toss Cow Patties","runmodule.php?module=fun&op=flip");
		if ($lunge<$lungeal) legacy_addnav("Throw Hairballs","runmodule.php?module=fun&op=lunge");
		if ($throw<$throwal) legacy_addnav("Throw Firebombs","runmodule.php?module=fun&op=throw");
		if ($hurl<$hurlal) legacy_addnav("Drop Grenades","runmodule.php?module=fun&op=hurl");
		if ($drop<$dropal) legacy_addnav("Drop Eggs","runmodule.php?module=fun&op=drop");
		if ($slap<$slapal) legacy_addnav("Fish Slapping","runmodule.php?module=fun&op=slap");
		if ($pull<$pullal) legacy_addnav("Pull Pants Down","runmodule.php?module=fun&op=pull");
		if ($wedge<$wedgeal) legacy_addnav("Wedgy","runmodule.php?module=fun&op=wedge");
			legacy_addnav("Leave");
		villagenav();
	}elseif($op=="talk"){
		output("You enter a adjoining room off the fun shop, and others seem to be sitting there eating delicious Crabby Pattys.`n`n"); 
		addcommentary();
		viewcommentary("funtalk","Talking Amongst Others",25,"says sweetly");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
		villagenav();
	}elseif($op=="flick"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick a big juicy booger from your nose.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,name,location,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Flick boogers on People","runmodule.php?module=fun&op=flicked");
	}elseif($op=="flicked"){
		$flick++;
		legacy_set_module_pref("flick",$flick);
		if ($used<$times) legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3flicked `@Juicy Boogers on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit in the eye with a `@booger`7! ";
		$message.=$name;
		$message.=" `7flicked a `@Juicy Booger `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! You need to learn how to aim!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="shoot"){
		$water="";
		output("`7You walk into a room and look out the window.");
		output(" A small grin peeks across your lips, as you ready your staw and spitballs.");
		if ($used<$times) legacy_addnav("Return for more Fun","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Shoot Spitballs at People","runmodule.php?module=fun&op=shooted");
	}elseif($op=="shooted"){
		$shoot++;
		legacy_set_module_pref("shoot",$shoot);
		if ($used<$times) legacy_addnav("Return for more Fun","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3shot a spitball at %s!",$name,$inchat);
		$message="\"";
		$message.="`7You got hit in the side of the head with a spitball`7! ";
		$message.=$name;
		$message.="`7  shot a `4Spitball `7at you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one!  Better luck next time!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="fling"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick a big crusty dingelberry from your....");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Fling Dingleberries on People","runmodule.php?module=fun&op=flinged");
	}elseif($op=="flinged"){
		$fling++;
		legacy_set_module_pref("fling",$fling);
		if ($used<$times) legacy_addnav("Return to toss more Crusties","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3flicked `6Crusty Dingleberries on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit in the head with a `6Crusty Dingleberry`7! ";
		$message.=$name;
		$message.="`7 flicked a `6Crusty Dingleberry `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! Maybe you should pick out a bigger one!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="flip"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick out the biggest Cow Patty.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Throw Cow Patties on People","runmodule.php?module=fun&op=flipped");
	}elseif($op=="flipped"){
		$flip++;
		legacy_set_module_pref("flip",$flip);
		if ($used<$times) legacy_addnav("Return to throw more Patties","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3tossed `5Cow Patties on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been smacked upside the head with a fresh `5Cow Patty`7! ";
		$message.=$name;
		$message.="`7 tossed a `5Cow Patty `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! How about another one!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="lunge"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you cough up a gigantic hairball.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Drop Hairballs on People","runmodule.php?module=fun&op=lungeed");
	}elseif($op=="lungeed"){
		$lunge++;
		legacy_set_module_pref("lunge",$lunge);
		if ($used<$times) legacy_addnav("Return for more Hairballs","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3dropped a `7Hairball on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit with a `7Juicy Hairball`7! ";
		$message.=$name;
		$message.="`7 dropped a `7Juicy Hairball `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! Maybe you should cough up a bigger one!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="throw"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick a Firebomb.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Throw Firebombs at People","runmodule.php?module=fun&op=throwed");
	}elseif($op=="throwed"){
		$throw++;
		legacy_set_module_pref("throw",$throw);
		if ($used<$times) legacy_addnav("Return to toss more Firebombs","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3tossed a `4Firebomb at %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit with a `4Firebomb`7! ";
		$message.=$name;
		$message.="`7 threw a `4Firebomb `7at you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! Maybe you need another one!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="hurl"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you put together a homemade grenade.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Toss Grenades at People","runmodule.php?module=fun&op=hurled");
	}elseif($op=="hurled"){
		$hurl++;
		legacy_set_module_pref("hurl",$hurl);
		if ($used<$times) legacy_addnav("Return to toss more Grenades","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3threw a `7Grenade `3at %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit with a `7Grenade`7! ";
		$message.=$name;
		$message.="`7 tossed a `7Grenade `7at you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! You throw like a girl!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="toss"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick up a brick.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Throw Bricks at People","runmodule.php?module=fun&op=tossed");
	}elseif($op=="tossed"){
		$toss++;
		legacy_set_module_pref("toss",$toss);
		if ($used<$times) legacy_addnav("Return for more Bricks","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3tossed a `4Brick `7on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit in the head with a `4Brick`7! ";
		$message.=$name;
		$message.="`7 tossed a `4Brick `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! Maybe brick throwing isn't for you!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="drop"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick out the most rotten egg available.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing below.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Drop Eggs on People","runmodule.php?module=fun&op=droped");
	}elseif($op=="droped"){
		$drop++;
		legacy_set_module_pref("drop",$drop);
		if ($used<$times) legacy_addnav("Return for more Eggs","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3dropped a `@Rotten Egg `7on %s!",$name,$inchat);
		$message="\"";
		$message.="`7You have been hit in the head with a `@Rotten Egg`7! ";
		$message.=$name;
		$message.="`7 dropped a `@Rotten Egg `7on you from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! How about Jumping out the window!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="slap"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick a big rotten fish.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You sneek outside to slap someone.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Slap People with Fish","runmodule.php?module=fun&op=slapped");
	}elseif($op=="slapped"){
		$slap++;
		legacy_set_module_pref("slap",$slap);
		if ($used<$times) legacy_addnav("Return to slap more people","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3slapped %s with a `@Rotten Fish!",$name,$inchat);
		$message="\"";
		$message.="`7You have been slapped with a `@Fish`7! ";
		$message.=$name;
		$message.=" `7slapped you with a `@Rotten Fish `7from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! You couldn't hit the broad side of a barn!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="pull"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you look for someones shorts to pull down.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You also see standing there.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Pull Peoples Pants Down","runmodule.php?module=fun&op=pulled");
	}elseif($op=="pulled"){
		$drop++;
		legacy_set_module_pref("pull",$pull);
		if ($used<$times) legacy_addnav("Return for More","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3snuck up behind %s pulled down their pants!",$name,$inchat);
		legacy_addnews("%s`7 has decided to run around the village nekked!",$name);
		$message="\"";
		$message.="`7You have had your pants pulled down`7! ";
		$message.=$name;
		$message.="`7 pulled down your pants `7a fun prank from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! You pulled down your own pants!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
	}elseif($op=="wedge"){
		$water="";
		output("`7Fantasy Star walks you over to a window`7.");
		output(" A small grin peeks across your lips, as you pick a victim to give a wedgy.");
		if ($used<$times) legacy_addnav("Return to the Shoppe","runmodule.php?module=fun&op=enter");
		villagenav();
		output("`7You sneak outside to slap someone.`n");
		$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if ($row['acctid'] <> $session['user']['acctid'] and $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> "") $water=1;
		output("%s`7..`6",$inchat);	
	}	
	}
	legacy_addnav("Give People Wedgies","runmodule.php?module=fun&op=wedgeed");
	}elseif($op=="wedgeed"){
		$wedge++;
		legacy_set_module_pref("wedge",$wedge);
		if ($used<$times) legacy_addnav("Return for more","runmodule.php?module=fun&op=enter");
		villagenav();
		$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
		output("You hit....");
		$name=$session['user']['name'];
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
		if (legacy_get_module_pref('event','fun',$row['acctid']) == "" AND $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
		$inchat = $row['name'];
		if ($inchat <> ""){
		legacy_addnews("%s `3gave %s an `4Atomic Wedgy!",$name,$inchat);
		legacy_addnews("%s`7 has an obsession with `4Hairy Goats!",$name);
		$message="\"";
		$message.="`7You have been given a Wedgy`7! ";
		$message.=$name;
		$message.=" `7gave you an `4Atomic Wedgy `7from `4Bartokk's `7Fun House.\"";
		legacy_set_module_pref('event',$message,'fun',$row['acctid']);
		$water=1;
		}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one! Time to go pump some iron!");
		legacy_addnav("Return to torture more people","runmodule.php?module=fun&op=enter");
}
page_footer();		
}
?>
