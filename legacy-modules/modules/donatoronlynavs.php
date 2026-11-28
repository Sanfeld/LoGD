<?php
function donatoronlynavs_getmoduleinfo(){
	$info=array(
	"author"=>"`!K`%alisiin`0",
	"name"=>"Donator Only Navigations",
	"version"=>"1.0",
	"category"=>"Donor Rewards",	
	///"category"=>"Not Releasable",(change to this line after initial install)
	"description"=>"Allows donor-only access to some of the best modules.",
	"download"=>"`\$Not Publicly Released",
	);
	return $info;
}
function donatoronlynavs_install(){
	////addhooks in here!!!
	module_addhook("gardens");
	module_addhook("forest");
	module_addhook("header-inn");
	module_addhook("footer-clan");
	module_addhook("village");
        module_addhook("dwellings");
	return true;
}
function donatoronlynavs_uninstall(){
	return true;
}
function donatoronlynavs_dohook($hookname,$args){
	global $session;
	$op=httpget('op');
	switch ($hookname){
	case $hookname:
	require_once("modules/donatordohook/$hookname.php");
	break;
	}
	return $args;
}
?>
