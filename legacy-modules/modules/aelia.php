<?php

require_once("lib/http.php");

function aelia_getmoduleinfo(){
	$info = array(
		"name"=>"Aelia's Gem Shop",
		"author"=>"Aelia",
		"version"=>"1.0",
		"category"=>"Village",
		"download"=>"Ask Admin For Release",
	);
	return $info;
}

function aelia_install(){
	////module_addhook("village");
        module_addhook("dwellings");
}

function aelia_uninstall(){
	output("Uninstalling this module.`n");
	return true;
}

function aelia_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "village":
		///if ($session['user']['location'] == getsetting("villagename", LOCATION_FIELDS)){
			///tlschema($args['schemas']['marketnav']);
			///addnav($args["marketnav"]);
			///tlschema();
			///addnav("A?Aelia's Gem Shop","runmodule.php?module=aelia");
		///}
		break;
	case "dwellings":
                        legacy_addnav("Towne Emporium");
			legacy_addnav("A?Aelia's Gem Shop","runmodule.php?module=aelia");
		break;
	}
	return $args;
}

function aelia_run(){
	global $session;
	// Does the player have enough gold to use the Private Toilet?
	page_header("Aelia's Gem Shop");
	$op = httpget('op');
	if ($op == "pay30"){
		if ($session['user']['gems'] < 30) {
			output("`7You dont have that many!");
		} else {
		$session['user']['gems'] = legacy_num($session['user']['gems']) - legacy_num( 30);
		$session['user']['donation'] = legacy_num($session['user']['donation']) + legacy_num( 10);
		debuglog("spent 30 gems to buy 10 donation points");
		output("`2You spent `%30 gems `2to buy `\$10 donation points`2!");
		}
	}elseif ($op == "pay300"){
		if ($session['user']['gems'] < 300) {
			output("`7You dont have that many!");
		} else {
		$session['user']['gems'] = legacy_num($session['user']['gems']) - legacy_num( 300);
		$session['user']['donation'] = legacy_num($session['user']['donation']) + legacy_num( 100);
		debuglog("spent 300 gems to buy 100 donation points");
		output("`2You spent `%300 gems `2to buy `\$100 donation points`2!");
		}
	} else {
		output("`2This is Aelia's Gem Shop. Here, you can exchange gems for dontation points at a rate of 3 to 1`n`n");
				legacy_addnav("Pay `%30 Gems", "runmodule.php?module=aelia&op=pay30");
				legacy_addnav("Pay `%300 Gems", "runmodule.php?module=aelia&op=pay300");
	}
	require_once("lib/villagenav.php");
	////villagenav();
        legacy_addnav("Return To Hamlet","runmodule.php?module=dwellings");
	page_footer();
}
?>
