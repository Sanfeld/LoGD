<?php 
function rawsqlfilter_getmoduleinfo(){
	$info = array(
		"name"=>"RAWSQL Filter",
		"author"=>"Rohen",
		"version"=>"0.1",
		"category"=>"Administrative",
		"download"=>"",
		"settings"=>array(
			"RawSQL Filter Settings, title",
			"notifyadmin"=>"Notify an admin someone tries to run forbitten script,bool|0",
			"adminid"=>"Account-ID of the admin,int|0"
		),
	);
	return $info;
}

function rawsqlfilter_install(){
	module_addhook("rawsql-execsql");
	module_addhook("rawsql-execphp");
	return true;
}

function rawsqlfilter_uninstall(){
	return true;
}

function rawsqlfilter_dohook($hookname, $args){
	global $session;
	switch($hookname) {
		case "rawsql-execsql":
			$sql=strtolower($args['sql']);
			if ((strpos($sql,'delete')===false || ($session['user']['superuser'] & SU_MEGAUSER)) && (strpos($sql,'drop')===false) && (strpos($sql,'truncate')===false)) {
			} else {
				//cancel sql
				if (legacy_get_module_setting("notifyadmin")==true) {
					require_once("lib/systemmail.php");
					$body = "Blocked the sql statement \"$sql\" from Staff Member " . $session['user']['name'] . "`0";
					systemmail(legacy_get_module_setting("adminid"),"SQL Warning",$body);
				}
				
				$args['sql']="";
			}
			break;
		case "rawsql-execphp":
			$sql=strtolower($args['php']);
			if ((strpos($sql,'delete')===false || ($session['user']['superuser'] & SU_MEGAUSER)) && (strpos($sql,'drop')===false) && (strpos($sql,'truncate')===false)) {
			} else {
				//cancel php
				if (legacy_get_module_setting("notifyadmin")==true) {
					require_once("lib/systemmail.php");
					$body = "Blocked the php statement \"$sql\" from Staff Member " . $session['user']['name'] . "`0";
					systemmail(legacy_get_module_setting("adminid"),"PHP Warning",$body);
				}
				
				$args['php']="";
			}
			break;
	}
	return $args;
}

function rawsqlfilter_run() {
}
?>