<?php
#  Freya's Fjord  10Janusary2007
#  Author: Robert of Maddrio.com and Talisman of DragonPrime.net, Valhalla Modification by Kalisiin
#  Something to amuse players while dead
#  Version 1.1 added settings, updated 3July2006

function ffjord_getmoduleinfo(){
	$info = array(
	"name"=>"Freya's Fjord",
	"version"=>"1.1",
	"author"=>"`2Robert`7/`4Talisman, `^Valhalla Modifications by `%K`1alisiin",
	"category"=>"Valhalla",
	"download"=>"Contact Admin For Release",
		"settings"=>array(
			"Freya's Fjord - Settings,title",
			"who1"=>"first - 'who' wrote their name on the wall?,|Sir Robert of Camelot",
			"who2"=>"second - 'who' wrote their name on the wall?,|the Talisman",
			"who3"=>"third - 'who' wrote their name on the wall?,|Empress Kalisiin of Kujita",
			"message"=>"write your own message on the wall,|It's a good day to die",
		),
	);
	return $info;
}

function ffjord_install(){
	if (!is_module_active('ffjord')){
		output("`^ Installing Freya's Fjord `n`0");
	}else{
		output("`^ Updating Freya's Fjord `n`0");
	}
	module_addhook("ancienthall");
	return true;
}
function ffjord_uninstall(){
	return true;
}

function ffjord_dohook($hookname,$args){
	switch($hookname){
	case "ancienthall":
		legacy_addnav("Explore");
		legacy_addnav("Freya's Fjord","runmodule.php?module=ffjord");
		break;  
	}
return $args;
}

function ffjord_run(){
	global $session;
	$op = httpget('op');
	$from = "runmodule.php?module=ffjord&";
	page_header("Freya's Fjord");
	legacy_rawoutput("<font size='+1'>");
	output("`c`# Freya's Fjord `c`0");
	legacy_rawoutput("</font>");
	legacy_addnav(" things to do ");  
	legacy_addnav("(1) Finger Wrestle",$from."op=wrestle");  
	legacy_addnav("(2) Grab Shovel",$from."op=shovel");  
	legacy_addnav("(3) Flip a coin",$from."op=coin");  
	legacy_addnav("(4) Hum a tune",$from."op=hum");  
	legacy_addnav("(5) Pick up Rocks",$from."op=rocks"); 
	legacy_addnav("(6) Read etchings",$from."op=walls"); 
	legacy_addnav("(7) Read another etching",$from."op=another");
	legacy_addnav("(8) Sit Down",$from."op=sit"); 
	legacy_addnav("(9) Walk Around",$from."op=walk"); 
	legacy_addnav("(R) Return to Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	if ($op==""){
	output("`n`n You wander around the Asgard and come upon Freya's Fjord. "); 
	output("`n Bored out of your mind you decided to enter this place and look around.  ");
}
if ($op=="walk"){ output("`n You are bored and decide to walk in circles, now you are dizzy. ");
}
if ($op=="sit"){
	    output("`n You see a large ice outcropping that is shaped like a chair and decide to sit down. `n");
	    output(" As you sit, it seems to be cold but quite comfortable. You drift to sleep and fall out of your chair. ");
}
if ($op=="rocks"){ output("`n Seeing many colored rocks on the ground, you decide to pick some up and look at them. ");
}
if ($op=="hum"){ output("`n This place reminds you of one of your favorite tune's, you start humming it. ");
}
if ($op=="wrestle"){ 
	output("`n You fold the fingers of both hands together and prepare for the battle of the wrestling thumbs! ");
	output(" You WIN!!!!  Pity there's no prize. Shortly afterward, this little game of yours becomes boring. ");
}
if ($op=="coin"){ output("`n You take a coin from your pocket and begin to flip it in the air - calling out HEADS or TAILS, you tire easy from this little game of yours! ");
}
if ($op=="walls"){
	output("`n You look upon a wall and notice someone etched into it . . ");
	switch(e_rand(1,8)){ 
		case 1: output("`%\"beware of Grendel\" "); break;
		case 2: output("`%for a good time call: 555-3525 "); break;
		case 3: output("`%LotGD Rocks! "); break;
		case 4: output("`%I would rather be alive than be here "); break;
		case 5: output("`% %s was here ",legacy_get_module_setting("who1")); break;
		case 6: output("`% %s was here ",legacy_get_module_setting("who2")); break;
		case 7: output("`% %s was here ",legacy_get_module_setting("who3")); break;
		case 8: output("`% %s ",legacy_get_module_setting("message")); break;
	}
}
if ($op=="another"){
	output("`n As you near another wall, you can make out what appears to be a head looking over a wall, ");
	output(" next to the words \"`&Kilroy wuz here\". ");
}
if ($op=="shovel"){
	output("`n You found an old shovel near a small pit that someone else dug. ");
	output(" Seeing how hard the frozen soil is here, you give up any effort to continue digging this hole.");
}
page_footer();
}
?>