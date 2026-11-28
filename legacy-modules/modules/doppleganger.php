<?php
function doppleganger_getmoduleinfo(){
	require_once("modules/doppleganger/doppleganger_getmoduleinfo.php");
	return $info;
}
function doppleganger_chance() {
	global $session;
	$ret= legacy_get_module_setting('forest','doppleganger');
	$allprefs=unserialize(legacy_get_module_pref('allprefs','doppleganger',$session['user']['acctid']));
	if ($session['user']['dragonkills']<legacy_get_module_setting("mindk","doppleganger")||$allprefs['encountered']==1) $ret=0;
	return $ret;
}
function doppleganger_install(){
	module_addeventhook("forest","require_once(\"modules/doppleganger.php\");
	return doppleganger_chance();");
	module_addhook("newday");
	module_addhook("superuser");
	return true;
}
function doppleganger_uninstall(){
	return true;
}
function doppleganger_dohook($hookname,$args){
	global $session;
	require("modules/doppleganger/dohook/$hookname.php");
	return $args;
}
function doppleganger_runevent($type) {
	redirect("runmodule.php?module=doppleganger&op=enter");
}
function doppleganger_run(){
	include("modules/doppleganger/doppleganger.php");
}
?>