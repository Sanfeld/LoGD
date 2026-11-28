<?php

require_once("lib/http.php");
require_once("lib/villagenav.php");

function playergifts_getmoduleinfo(){
	$info = array(
		"name"=>"Player Gifting Module",
		"version"=>"1.0",
		"author"=>"`4Talisman`n`@based on Shannon Brown's addgems ",
		"category"=>"Donator Rewards",
		"download"=>"http://dragonprime.net/users/Talisman/playergifts.zip",
		"settings"=>array(
			"gems"=>"How many gems to give?,int|2",
			"gold"=>"How much gold to give?,int|0",
			"message"=>"Reason to be given:,text|`^In recognition of players' donations to our server, we are happy to give each player a special gift!",
		),
		"prefs"=>array(
			"Add Gems User Preferences,title",
			"gotgift"=>"Has the player received their gift yet?,bool|0",
		)
	);
	return $info;
}

function playergifts_install(){
	module_addhook("newday");
	return true;
}

function playergifts_uninstall(){
	return true;
}

function playergifts_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		$gotgift=legacy_get_module_pref("gotgift");
		if ($gotgift==0) {
			global $session;
			$gems=legacy_get_module_setting("gems");
			$gold=legacy_get_module_setting("gold");
			$message=legacy_get_module_setting("message");
			
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(2);
			output("`^`n`n`n`c* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("`n`%$message`n`nYou have received ");
			if ($gems > 0) {
				output("%s gems",$gems);
				$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gems);
			}
			if (($gems > 0) && ($gold > 0)){
				output(" and ");
			}
			if ($gold > 0){
				output("%s gold",$gold);
				$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
			}
			output(".`n`n* * * * * * * * * * * * * * * * * * * * * * * * *`n");
			output("* * * * * * * * * * * * * * * * * * * * * * * * *`c`n`n`n");
			legacy_set_module_pref("gotgift",1);
		}
		break;
	}
	return $args;
}

?>
