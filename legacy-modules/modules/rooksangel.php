<?php

function rooksangel_getmoduleinfo(){
	$info = array(
		"name"=>"Spirit of RooksAngel",
		"version"=>"1.0",
		"author"=>"`4Talisman",
		"category"=>"Not Releasable",
	);
	return $info;
}

function rooksangel_install(){
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 20;");
	return true;
}

function rooksangel_uninstall(){
	return true;
}

function rooksangel_dohook($hookname,$args){
	return $args;
}

function rooksangel_runevent($type,$link)
{
	global $session;	
	output("`n`nYou are awestruck by a wonderous burst of kalaidescopic colors shining from the heavens.");
	output("The spirit of RooksAngel descends from the light and touches you softly...`n`n");
	output("You sense, rather than hear the beautiful vision tell you to go in peace before she disappears with a giggle in a fine mist of light.");
	output("`n`nYou're not quite certain what miracle you've just encountered, but you feel a new confidence and strength.");
	output("`n`n`^You've found a gem!");
	$session['user']['gems']++;
	debuglog("received a fem from RooksAngel");

	$buff = array(
		"name"=>"`!RooksAngel's `#Tranquility",
		"rounds"=>15,
		"wearoff"=>"The tranquility passes, yet the memory remains.",
		"defmod"=>1.3,
		"atkmod"=>1.1,
		"roundmsg"=>"The spirit of RooksAngel watches over you.",
		);
	apply_buff("rooksbuff", $buff);	
}

function rooksangel_run(){
}
?>
