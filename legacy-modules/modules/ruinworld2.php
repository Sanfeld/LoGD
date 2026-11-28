<?php
function ruinworld2_getmoduleinfo(){
	$info = array(
		"name"=>"Ruin World 2: Dinosaur World",
		"version"=>"5.02",
		"author"=>"DaveS",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=992",
		"settings"=>array(
			"Ruin World 2: Dinosaur World,title",
			"mindk"=>"Minimum dks for player to encounter the Dinosaur World:,int|1",
			"forest"=>"Chance to encounter in the forest:,range,5,100,5|100",
			"dkreset"=>"Dks since starting the module to reset the module?,range,1,30,1|8",
			"usepics"=>"Allow player to see pictures?,bool|1",
			"random"=>"How many times can players run into a random dinosaur,range,0,10,1|3",
			"permhp"=>"Allow chance to gain a permanent hp from healer?,bool|1",
			"healerstall"=>"Dks since starting the module needed to visit the Healer's Stall?,range,0,30,1|1",
			"weaponstall"=>"Dks since starting the module needed to visit the Weapon Stall?,range,0,30,1|3",
			"foodstall"=>"Dks since starting the module needed to visit the Food Stall?,range,0,30,1|4",
			"mysticstall"=>"Dks since starting the module needed to visit the Mystic Stall?,range,0,30,1|5",
			"pterodk"=>"Dks since starting the module needed to hunt the Pterodactyl?,range,0,30,1|4",
			"pterogold"=>"Maximum gold that could be stolen from the Pterodactyl nest?,int|1000",
			"pterogem"=>"Maximum gems that could be stolen from the Pterodactyl nest?,int|3",
			"permhppter"=>"Allow chance to gain a permanent hp from eating pterodactyl egg?,bool|1",
			"Cave Dinosaur,title",
			"dlhp"=>"Multiplier for Cave Dinosaur's hitpoints:,floatrange,1.0,2.0,0.1|1.2",
			"dlatt"=>"Multiplier for Cave Dinosaur's attack:,floatrange,1.0,2.0,0.1|1.2",
			"dldef"=>"Multiplier for Cave Dinosaur's defense:,floatrange,1.0,2.0,0.1|1.2",
			"Pterodactyl Pet,title",
			"dbabyid1"=>"Baby Pterodactyl Mount ID,viewonly",
			"djuvenileid1"=>"Juvenile Pterodactyl Mount ID,viewonly",
			"dadultid1"=>"Adult Pterodactyl Mount ID,viewonly",
			"Raptor Pet, title",
			"dbabyid2"=>"Baby Raptor Mount ID,viewonly",
			"djuvenileid2"=>"Juvenile Raptor Mount ID,viewonly",
			"dadultid2"=>"Adult Raptor Mount ID,viewonly",
			"Triceratops Pet,title",
			"dbabyid3"=>"Baby Triceratops Mount ID,viewonly",
			"djuvenileid3"=>"Juvenile Triceratops Mount ID,viewonly",
			"dadultid3"=>"Adult Triceratops Mount ID,viewonly",
		),
		"prefs"=>array(
			"Ruin World 2 User Preferences,title",
			"allprefs"=>"Preferences for Ruin World 2,textarea|",
		),
	);
	return $info;
}
function ruinworld2_chance() {
	global $session;
	$ret= legacy_get_module_setting('forest','ruinworld2');
	$allprefs=unserialize(legacy_get_module_pref('allprefs','ruinworld2',$session['user']['acctid']));
	if ($session['user']['dragonkills']<legacy_get_module_setting("mindk","ruinworld2")||$allprefs['encountered']==1) $ret=0;
	return $ret;
}
function ruinworld2_install(){
	if (!is_module_active('ruinworld2')){
		include("modules/ruinworld2/ruinworld2_install.php");
	}
	module_addeventhook("forest","require_once(\"modules/ruinworld2.php\");
	return ruinworld2_chance();");
	module_addhook("dragonkill");
	module_addhook("newday");	
	return true;
}
function ruinworld2_uninstall(){
	require_once("modules/ruinworld2/ruinworld2_install.php");
	return true;
}
function ruinworld2_dohook($hookname,$args){
	global $session;
	require("modules/ruinworld2/dohook/$hookname.php");
	return $args;
}
function ruinworld2_runevent($type) {
	redirect("runmodule.php?module=ruinworld2&op=enter1");
}
function ruinworld2_run(){
	include("modules/ruinworld2/ruinworld2.php");
}
?>