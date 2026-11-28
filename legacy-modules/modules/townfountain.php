<?php
/******************************************************
Name: Town Fountain
Author: Eth - ethstavern(at)gmail(dot)com 
Version: 1.1
Release Date: 02-19-2005
About: Just a small fountain for a town/village. 
	   Toss a coin, chat with others, or have a splash.
Translation compatible.
*******************************************************/
require_once("lib/http.php");
require_once("lib/villagenav.php");
require_once("lib/commentary.php");
function townfountain_getmoduleinfo(){
	$info = array(
		"name"=>"Town Fountain",
		"version"=>"1.1",
		"author"=>"Eth",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/users/Eth/townfountain.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Eth/",
		"settings"=>array(
		"Fountain Settings,title",
		"fountainloc"=>"Where does the fountain appear?,location|".getsetting("villagename", LOCATION_FIELDS),
		"Foundtain Odor Settings,title",	
		"You need to have the bathhouse/odor module installed and active for this to work.,note",
		"cleanup"=>"How many points removed from odor for jumping in fountain?,int|3"
		),
		"prefs"=>array(
			"Fountain Preferences,title",
			"tossedcoin"=>"Tossed Coin Today?,bool|0",
			"splashedaround"=>"Played in Fountain Today?,bool|0",					
		)
	);
	return $info;
}
function townfountain_install(){
	///module_addhook("village-desc");
        module_addhook("gardens");	
	module_addhook("newday");
	module_addhook("moderate");		
	module_addhook("changesetting");
	return true;
}
function townfountain_uninstall(){
	return true;
}
function townfountain_dohook($hookname,$args){
	global $session;
	switch($hookname){	
	case "changesetting":
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("fountainloc")) {
			legacy_set_module_setting("fountainloc", $args['new']);
		}
	}	
	break;
	case "moderate":
	$args['townfountain'] = legacy_translate_inline("Village Fountain");
	break;
	case "newday":
	legacy_set_module_pref("tossedcoin",0);
	legacy_set_module_pref("splashedaround",0);
	break;	
   	///case "village-desc":
   		///if ($session['user']['location'] == get_module_setting("fountainloc")) {	
		///	$loc = get_module_setting("fountainloc");			
		///	output("`n`3You happen to see a fountain in the center of town.");
   		///	output(" `3Would you like to <a ///href=\"runmodule.php?module=townfountain\">[visit it]</a>?`n",true);
   			///addnav("", "runmodule.php?module=townfountain");	
		///}   	
	break;
        case "gardens":
        legacy_addnav("Rest and Relaxation");
        legacy_addnav("Fountain","runmodule.php?module=townfountain");
        break;




	}
	return $args;
}
function townfountain_run(){
	global $session;
	$loc = legacy_get_module_setting("fountainloc");	
	///page_header("$loc Fountain");
        page_header("Garden Fountain");
	$op = httpget("op");
	$from = "runmodule.php?module=townfountain&";
	$coins = legacy_get_module_setting("fountaingold");
	$tossedcoin = legacy_get_module_pref("tossedcoin");
	$splashed = legacy_get_module_pref("splashedaround");		
	if ($op==""){
		$gold = $session['user']['gold'];
		output("`2Walking over to the large, circular fountain in the center of the gardens, you take a moment to gaze upon it's calm, reflective waters and the ornate font within it's center.`n`n");
		output("`2Near you, many peasants, merchants, and other residents of the realm are gathered around the fountain engaged in conversation while small children sit along it's edge, dangling their feet into it's chilled waters.`n`n");
		legacy_addnav("Options");		
		if ($gold>0 && $tossedcoin == 0) legacy_addnav("Toss Coin In",$from."op=options&what=tosscoin");
		legacy_addnav("Talk with Others", $from."op=options&what=chat");
		if ($splashed == 0) legacy_addnav("Jump In", $from."op=options&what=jumpin");
                legacy_addnav("Return To Gardens","gardens.php");
		///villagenav();
				
	}else if ($op=="options"){
		switch(httpget('what')){
			case "tosscoin":
			$session['user']['gold']--;
			legacy_set_module_pref("tossedcoin",1);
			legacy_addnav("Go Back", "runmodule.php?module=townfountain");
			output("`2Pulling a coin from your pouch, you utter a small wish and toss it in.`n`n");
			//this is cheap, I know...
			$cantoss = 1;				
				if ($cantoss == 1){
                        $outcome = 23;
require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator==true){
        $outcome = legacy_num($outcome) + legacy_num(5);
}else if($donator==false){}
require_once("lib/buffs.php");
$has=has_buff("`^Felix Felicitas`0");
if ($has==true){
        $outcome = legacy_num($outcome) + legacy_num(3);
}else if ($has==false){}
					switch(e_rand(1,$outcome)){
						case 1: case 2: case 3: case 4:
						output("`2The coin sinks to the bottom and you wonder if your wish for a safe journey will be granted.`n`n");
						break;
						case 5: case 6: case 7: case 8:
						output("`2The coin sinks to the bottom and glimmers in the sun.");
						output(" `2You hope your wish for a good adventure will soon come true.`n`n");
						break;
						case 9: case 10: case 11: 
						output("`2Before your coin can reach the water, a little hooligan snatches it up and runs away laughing!`n`n");
						break;
						case 12: case 13: case 14: case 24: case 25: case 26:
						output("`2As your coin hits the bottom, your mood improves over the prospect of your wish and you feel a bit more energetic.`n`n");
						output(" `#You gain a forest fight!`n`n");
						$session['user']['turns']++;
						break;
						case 15: case 16: case 17: case 27: case 29: case 30:

						output("`2As your coin floats to the bottom, you catch a glimmer of something smaller in the waters.");
						output(" `2Bending over, ever so slightly, you see a gem resting on the bottom!`n`n");
						output(" `2Casually, you bend down as to take a sip of the waters and snatch it up.");
						$session['user']['gems']++;						
						break;
						case 18: case 19: case 20:
						output("`2Moments after your coin sinks to the bottom, a bandy-legged old man wades into the waters and steals it!`n`n");
						break;
						case 21: case 22: case 23:
						$lover = $session['user']['sex']?"Seth":"Violet";
						output("`2The coin hits the water and you wonder if `5%s `2will be desperately in love with you, as you had wished for.`n`n", $lover);
                                                case 28: case 31:
                                                require_once("modules/lib/itemhandler.php");
                                                $tok = legacy_get_module_setting ("id","vixen");
                                                add_item ((int)$tok,1);
                                                output("`2As the coin hits the water, you look down and discover a `QValor `^Token `2lying on the ground at your feet!  Quickly, you snatch it up!  Lucky you!!");

						break;
					}
				}
			break;
			case "chat":
			addcommentary();
			output("`2You decide to take a moment to talk with others gathered around the fountain.`n`n");
			viewcommentary("townfountain","Speak Quietly",15,"says");
			legacy_addnav("Go Back", "runmodule.php?module=townfountain");	
			break;
			case "jumpin":
			$cleanup = legacy_get_module_setting("cleanup");
			//just a little fun...
			output("`2Feeling particularly giddy, you decide to cast off your boots and have a splash in the fountain.");
			output(" `2After a few moments of walking around the cool waters and kicking coins about, you decide it would be best to get out before anyone takes notice.`n`n");
			output("`2Spotted or not, your spirits have been raised by the brief respite.`n`n");
			$session['user']['spirits']=2;
			legacy_set_module_pref("splashedaround",1);
			if (is_module_active("odor")) {
            output("`3You also feel slightly cleaner now as well.`n`n");
			legacy_set_module_pref("odor", (legacy_num(legacy_get_module_pref("odor","odor")) - legacy_num($cleanup)),"odor");
        	}
			if (e_rand(1,5)==1){
				//yup, someone saw you
				legacy_addnews("%s `2was seen splashing around in the town fountain!",$session['user']['name']);
			}
			legacy_addnav("Go Back", "runmodule.php?module=townfountain");
			break;
		}
	}	
	page_footer();
}
?>