<?php 
function bakery_getmoduleinfo(){
	require_once("modules/bakery/bakery_getmoduleinfo.php");
	return $info;
}
function bakery_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("newday");
	module_addhook("sheriff-jail");
	return true;
}
function bakery_uninstall(){
	return true;
}
function bakery_dohook($hookname,$args){
	global $session;
	require("modules/bakery/dohook/$hookname.php");
	return $args;
}
function bakery_run(){
	include("modules/bakery/bakery.php");
}
?>