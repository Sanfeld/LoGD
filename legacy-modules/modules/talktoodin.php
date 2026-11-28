<?php

function talktoodin_getmoduleinfo(){
	$info = array(
		"name"=>"Talk Odin",
		"version"=>"1.0",
		"author"=>"`#Kalisiin",
		"category"=>"Valhalla Specials",
		"download"=>"Not Available for public release yet",
		"settings"=>array(
			"Talk to Odin Settings,title",
			"gravefightsmin"=>"Number of gravefights gained min:,int|2",
			"gravefightsmax"=>"Number of gravefights gained max:,int|5",
			"favormin"=>"Amount of favor gained min:,int|20",
			"favormax"=>"Amount of favor gained max:,int|75",
		),
		"requires"=>array(
			"valhalla" => "Valhalla by Sixf00t4",
		),
	);
	return $info;
}

function talktoodin_install(){
	module_addeventhook("ancienthall", "return 100;");
	return true;
}

function talktoodin_uninstall(){
	return true;
}

function talktoodin_dohook($hookname,$args){
	return $args;
}

function talktoodin_runevent($type)
{
	global $session;
	output("`n`n `7While wandering around the Ancient Halls, you see `&Odin`7 sitting on a bench.`n`n");
	output("You walk over and sit down next to him, discussing battles you have fought and won, philosophy and religion.`n`n");
	output("After a while you realize that `&Odin`7 is a really cool guy!`n");
	output("`n`&And you feel that Odin is very pleased with you too!");
	$session['user']['gravefights']= legacy_num($session['user']['gravefights']) + legacy_num(e_rand(legacy_get_module_setting("gravefightsmin"),legacy_get_module_setting("gravefightsmax")));
	$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num(e_rand(legacy_get_module_setting("favormin"),legacy_get_module_setting("favormax")));
}

function talktoodin_run(){
}
?>