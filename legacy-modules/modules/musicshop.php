<?php

function musicshop_getmoduleinfo(){
	$info = array(
		"name"=>"Amleine's Music Shop",
		"version"=>"5.08",
		"author"=>"DaveS, HoF idea by Arieswind",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=181",
		"settings"=>array(
			"Amleine's Music Shop Settings,title",
			"musicshoploc"=>"Where does the Music Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"goldlevel"=>"Price per lesson times their level:,int|100",
			"musicbookbio"=>"Show list of disciplines completed in Music Book under Bio?,bool|1",
			"musicbio"=>"Show title for completing a full set of disciplines in Bio?,bool|1",
			"permhp"=>"Allow permanent hitpoints to be given as an award?,bool|1",
			"hof"=>"Show HoF?,bool|0",
			"pp"=>"Number of players to show per page on the HoF?,int|25",
		),
		"prefs"=>array(
			"Amleine's Music Shop Preferences,title",
			"allprefs"=>"Preferences for Music Shop,textarea|",		
		)
    );
    return $info;
}

function musicshop_install(){
    module_addhook("changesetting");
    module_addhook("village");
	module_addhook("dragonkill");
	module_addhook("footer-hof");
	module_addhook("bioinfo");
   return true;
}

function musicshop_uninstall(){
    return true;
}
function musicshop_dohook($hookname,$args){
	global $session, $REQUEST_URI;
	require("modules/musicshop/dohook/$hookname.php");
	return $args;
}
function musicshop_run(){
	require_once("modules/musicshop/musicshop_func.php");
	include("modules/musicshop/musicshop.php");
}
?>
