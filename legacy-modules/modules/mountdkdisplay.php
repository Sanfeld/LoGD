<?php
function mountdkdisplay_getmoduleinfo(){
	$info = array(
		"name"=>"Mount DK and ID Display for Mount Editor",
		"version"=>"1.0",
		"author"=>"Iori and Kickme",
		"category"=>"Mounts",
		"download"=>"here",
		"settings"=>array(
			"Mount DK and ID Displayer for the Mount Editor - Settings,title",
			"booldk"=>"Display Mount DK requirement?,bool|1",
			"boolid"=>"Display Mount ID?,bool|1",
		),
	);
	return $info;
}

function mountdkdisplay_install(){
	module_addhook("mountfeatures");
	return true;
}

function mountdkdisplay_uninstall(){
	return true;
}

function mountdkdisplay_dohook($hookname,$args){
	switch($hookname) {
	case "mountfeatures":
		if (legacy_get_module_setting("booldk")) {
			$mount = getmount($args['id']);
			$dk = $mount['mountdkcost'];
			$args['features']['DK']=$dk;
		}
		if (legacy_get_module_setting("boolid")) {
			$mount = getmount($args['id']);
			$id = $mount['mountid'];
			$args['features']['ID']=$id;
		}
		break;
	}
	return $args;
}

function mountdkdisplay_run(){
}
?>