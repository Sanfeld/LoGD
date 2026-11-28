<?php
function trading_getmoduleinfo(){
	$info = array(
		"name"=>"Trading",
		"version"=>"5.0",
		"author"=>"Lonny Luberts, DaveS Upgrade",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1144",
		"settings"=>array(
			"Trading Module Settings,title",
			"eventtype"=>"Where will the Robber Event be encountered?,enum,1,Forest Special,2,Forest/Travel Special,3,Travel Special|1",
			"runonce"=>"Reset trading turns/event only on server-generated game day?,bool|0",
			"trades"=>"Daily Trades,int|20",
			"robberhp"=>"Robber Hitpoints,enum,.75,Low,1,Medium-Low,1.5,Medium,2,Medium-High,3,High,4,Very High",
			"singletown"=>"Is this a single town installation,bool|0",
			"changeprice"=>"How should new prices be decided?,enum,0,Each System Newday,1,Each Newday,2,Any Travel to New Town,3,50% Chance Each New Town,4,25% Chance Each New Town,5,10% Chance Each New Town|3",
			"room1"=>"Room in Backpack (gold-costed items), int|50",
			"room2"=>"Room in Sac (gem-costed items), int|5",
			"Prices for System,title",
			"These only matter if New Prices are Changed with Each System Newday,note",
			"foxprice"=>"Fox Pelts Price,int|0",
			"fishprice"=>"Fish Eyes Price,int|0",
			"wormsprice"=>"Worms Price,int|0",
			"batprice"=>"Bat Wings Price,int|0",
			"newtprice"=>"Eye of Newt Price,int|0",
			"dogprice"=>"Puppy Dog Tails Price,int|0",
			"frogprice"=>"Frog Legs Price,int|0",
			"wortprice"=>"Wort Price,int|0",
			"headsprice"=>"Shrunken Heads Price,int|0",
			"woolprice"=>"Wool Price,int|0",
			"clothprice"=>"Cloth Price,int|0",
			"leatherprice"=>"Leather Price,int|0",
			"foxavail"=>"Fox Pelts Available,int|0",
			"fishavail"=>"Fish Eyes Available,int|0",
			"wormsavail"=>"Worms Available,int|0",
			"batavail"=>"Bat Wings Available,int|0",
			"newtavail"=>"Eye of Newt Available,int|0",
			"dogavail"=>"Puppy Dog Tails Available,int|0",
			"frogavail"=>"Frog Legs Available,int|0",
			"wortavail"=>"Wort Available,int|0",
			"headsavail"=>"Shrunken Heads Available,int|0",
			"woolavail"=>"Wool Available,int|0",
			"clothavail"=>"Cloth Available,int|0",
			"leatheravail"=>"Leather Available,int|0",
		),
		"prefs"=>array(
			"Trading Module User Preferences,title",
			"allprefs"=>"Preferences for Trading,textarea|",
		),
	);
	return $info;
}
function trading_chance() {
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs','trading',$session['user']['acctid']));
	if ($allprefs['today']==1) return 0;
	else return 100;
}
function trading_install(){
	module_addhook("charstats");
	module_addhook("dragonkill");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("village");
	if (legacy_get_module_setting("eventtype")<3)
		module_addeventhook("forest","require_once(\"modules/trading.php\"); 
		return trading_chance();");
	if (legacy_get_module_setting("eventtype")>1)
		module_addeventhook("travel","require_once(\"modules/trading.php\"); 
		return trading_chance();");
	return true;
}

function trading_uninstall(){
	return true;
}

function trading_dohook($hookname,$args){
	global $session;
	require("modules/trading/dohook/$hookname.php");
	return $args;
}

function trading_runevent(){
	include("modules/trading/trading_event.php");
}

function trading_run(){
	include("modules/trading/trading.php");
}
?>