<?php
function restrack_getmoduleinfo(){
	$info = array(
		"name"=>"Resurrections, Dag Quest, and Tournament Tracker",
		"author" => "Iori",
		"version" => "1.0",
		"download" => "here",
		"category"=>"General",
		"prefs" => array(
			"totalres"=>"Total resurrections for this player,int|0",
			"plyrtournhi"=>"High Tournament Score for this player,int|0",
                        "dagquests"=>"Number of successfully completed Dag Quests for this player,int|0",     
		),
		"settings" => array(
			"realmtournhi"=>"High Tournament Score for the Realm,int|0", 
		),
   	);
	return $info;
}
function restrack_install(){
	module_addhook("dk-preserve");
	return true;
}
function restrack_uninstall(){
	return true;
}
function restrack_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "dk-preserve":
		if ($session['user']['resurrections'] > 0) {
			legacy_increment_module_pref("totalres",$session['user']['resurrections']);
		}
	}
return $args;
}
?>