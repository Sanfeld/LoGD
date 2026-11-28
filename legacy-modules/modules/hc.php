<?php

function hc_getmoduleinfo(){
	$info = array(
		"name"=>"Asgard, Valhalla City of Heroes",
		"author"=>"Kalisiin, based on Dead City by Chris Vorndran",
		"version"=>"1.01",
		"category"=>"Valhalla",
		"download"=>"Contact Admin For Release",
		"description"=>"Adds something fun for Valhalla. A city in which a player can drink and other things. Provides three hooks, so that other modules can hook here.",
		"settings"=>array(
			"Valhalla City Settings,title",
			"dk"=>"How many dragonkills are needed before the city of heroes becomes active?,int|5",
			"vcost"=>"Cost for a Valkyrie (`iin favor`i),int|5",
			"cname"=>"Name of the city of heroes,text|Asgard",
			"pname"=>"Name of the Tavern,text|Thor's Hammer",
			"dval"=>"Drunkeness value before no more is allowed?,int|60",
		),
		"prefs"=>array(
			"Valhalla City Prefs,title",
			"Valkyrie"=>"Has this users hired a Valkyrie?,bool|0",
			"valkyrie-color"=>"Color of the Valkyrie and it's text,text|`Q",
			"booned"=>"Was the player booned by Mimir today?,bool|0",
		),
		"requires"=>array(
			"drinks"=>"Exotic Drinks, part of Core Download",
		),
	);
	return $info;
}
function hc_install(){
module_addhook("ancienthall");
	module_addhook("newday");
	module_addhook("moderate");
	return true;
}
function hc_uninstall(){
	db_query("DELETE FROM ".db_prefix("commentary")." WHERE section='hc-folkvang'");
	return true;
}
function hc_dohook($hookname, $args){
	global $session;
	switch ($hookname){
case "ancienthall":
			if ($session['user']['dragonkills'] >= legacy_get_module_setting("dk")){
                                legacy_addnav("Explore");
				legacy_addnav(array("Journey to %s",legacy_get_module_setting("cname")),"runmodule.php?module=hc&op=enter");
			}
			break;
		case "newday":
			if ($session['user']['alive'] != true || legacy_get_module_pref("valkyrie")){
				output("`n`)Your Valkyrie wanders away from you...`0");
				legacy_set_module_pref("valkyrie",0);
			}
			legacy_set_module_pref("booned",0);
			break;
		case "moderate":
			$args['hc-folkvang'] = "The City Of Heroes";
			break;
		}
	return $args;
}
function hc_run(){
	global $session;
	checkday();
	$op = httpget('op');
	$ch = httpget('ch');
	$vcost = legacy_get_module_setting("vcost");
	$city = legacy_get_module_setting("cname");
	$vc = legacy_get_module_pref("valkyrie-color");
	$dr = legacy_get_module_pref("drunkeness","drinks");
	$order = httpget('order');
	page_header(array("%s",$city));
	switch ($op){
		case "enter":
			output("`)Wandering into the City of Heroes, you are overcome with a sense of awe and wonder.");
			output("You feel as if the spirits of heroes are around you... as you are one of their kind.");
			output("Around you, Valkyries are circling around the city.");
			if (!legacy_get_module_pref("valkyrie")){
				legacy_addnav(array("Hire A Valkyrie (%s Favor)",$vcost),"runmodule.php?module=hc&op=valkyrie");
			}else{
				output("`n`n`)Your Valkyrie walks over to you and bows.");
				output("It mutters an incantation, and suddenly you are able to see all of the shoppes around.");
				legacy_addnav("Hero Avenue");
legacy_addnav("V?Valhalla's Vault","valbank.php");
				legacy_addnav("The Well of Wisdom","runmodule.php?module=hc&op=wisdom");
				modulehook("hc-hero");
				legacy_addnav("Monumental Boulevard");
                                legacy_addnav("A?Asgard Acres","valstables.php");
				legacy_addnav("Folkvang, Resting Place of Heroes","runmodule.php?module=hc&op=folkvang");
				modulehook("hc-monument");
			}
			legacy_addnav("Leave");
			legacy_addnav("Return to Valhalla","runmodule.php?module=valhalla&location=valhalla");
			break;
		case "valkyrie":
			switch ($ch){
				case "":
					output("`)A Valkyrie drifts over to you and in a lovely tenor voice, it begins to speak.");
					output("\"So... ye wish to hire a Valkyrie? They serve as a good guides %s.`)\"",$city);
					legacy_addnav("Yes","runmodule.php?module=hc&op=valkyrie&ch=yes");
					legacy_addnav("No","runmodule.php?module=hc&op=valkyrie&ch=no");
					break;
				case "yes":
					if ($session['user']['deathpower'] >= $vcost){
						$c = array(1=>"`6","`\$","`3","`2","`7","`)","`Q");
						$o = e_rand(1,count($c));
						legacy_set_module_pref("v-color",$c[$o]);
						output("`)A tiny %sValkyrie `)rushes to your side.",$vc);
						output("\"%sGlad to be at ye're service matey!`)\"",$vc);
						legacy_set_module_pref("valkyrie",1);
						output("`n`n`)The gigantic Valkyrie floats to you, and places his hand upon your shoulder.");
						$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($vcost);
						debuglog("traded $vcost favor for a Valkyrie in the City of Heroes");
						output("You feel an intense heat, as you lose `\$%s `)Favor.",$vcost);
						output("\"`#'Tis a fine Valkyrie ye got there... I hope it serves ye well...`)\"");
					}else{
						output("`)The Gigantic Valkyrie looms over you and points you to the `7Ancient Halls`).");
					}
					break;
				case "no":
					output("`)The gigantic valkyrie simply shakes a little bit and drifts away.");
					output("You shrug it off, and depart for the city.");
					break;
				}
			break;
		case "wisdom":
			page_header("The Well Of Wisdom");
			output("`#Your Valkyrie walks you in, and begins to dictate.");
			output("\"%sThis is the house of `@Mimir%s.",$vc,$vc);
			output("She stands guard here, over the Well of Wisdom.",$vc);
			output("She traded a drink from this well to Odin, in exchange for one of his all-seeing eyes...thus now she, too, sees all - she can see what is in your heart.`)\"");
			output("`n`nOut from the shadows, `@Mimir`# appears.");
			output("Her eyes dash about, and they land on you...");
			if (!legacy_get_module_pref("booned")){
				legacy_set_module_pref("booned",1);
				switch (e_rand(1,4)){
					case 1:
						if ($session['user']['gravefights']){
							$session['user']['gravefights']--;
							output("`2Out of pure fear, you lose bragging rights!");
							debuglog("lost a torment to Mimir");
						}else{
							$fl = e_rand(1,10);
							output("`@Mimir `#presses her finger to your forehead, and you lose `\$%s `)Favor.",$fl);
							$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($fl);
							debuglog("lost $fl favor to Mimir");
						}
						break;
					case 2:
						output("`@Mimir `#smiles, \"`2I like your candor... here...`)\"");
						output("She taps your chest, and you receive `\$1 `)Bragging Rights.");
						$session['user']['gravefights']++;
						debuglog("gained one bragging round from Mimir.");
						break;
					case 3:
						output("`@Mimir's `)eyes go wide.");
						output("\"`2Ye are after my all-seeing sight!`)\"");
						output("She pushes you over, and you are injured badly...");
						$session['user']['soulpoints']=1;
						debuglog("lost most soulpoints due to Mimir pushing over.");
						break;
					case 4:
						output("`@Mimir `#looks you over.");
						output("She shrugs, and hits your Valkyrie... making it vanish.");
						legacy_set_module_pref("valkyrie",0);
						break;
					}
				}else{
					output("`@Mimir `#just glances a smile, before returning to her masterwork.");
				}
			break;
		case "folkvang":
			page_header("Folkvang");
			output("`)Your Valkyrie smiles, as he begins to guide you about the city.");
			output("\"%sThe life of a soldier is short.",$vc);
			output("They go off on noble quests, and many are never seen again.");
			output("They all end up here, in Folkvang...");
			output("The final resting place for all noble heroes.`)\"`n`n");
			require_once("lib/commentary.php");
			addcommentary();
			viewcommentary("hc-folkvang","Ask advice of the fallen warriors",15,"speaks");
			legacy_addnav("Heroes Memorial");
			legacy_addnav(array("`b`^%s`b",legacy_get_module_setting("pname")),"runmodule.php?module=hc&op=tav");
			modulehook("hc-heroes");
			break;
		case "tav":
			page_header(array("%s",legacy_get_module_setting("pname")));
			if ($order == ""){
				output("`)You walk into a spacious, well-lit, comfortably appointed tavern with a barely subdued crowd of heroes, bragging amongst each other of their deeds.");
				output("You mosey on over to the bar and bang your fist down, \"`3What does a dead person have to do to get a friggin' drink around here?`)\"");
				output("The bartender floats on over to you and asks you, \"`#Name yer poison!`)\"");
				if ($dr > legacy_get_module_setting("dval")){
					output("`n`n`)The bartender looks down at you, as you bang your mug on the counter.");
					output("\"`#I be sorry, but I cannae be servin' ya any more...`)\"");
				}else{
					legacy_addnav("Honey Mead","runmodule.php?module=hc&op=tav&order=mead");
					legacy_addnav("Fire Whiskey","runmodule.php?module=hc&op=tav&order=fire");
					legacy_addnav("Thor's Hammer","runmodule.php?module=hc&op=tav&order=hammer");
				}
			}else{
				switch ($order){
					case "mead":
						output("`#The bartender brings over your `^Honey Mead`#, and bangs it down in front of you.");
						output("You nod to him and tip your head back, as all the mead slides down your throat.");
						output("You smile, set your mug down, wipe your chin and head out... feeling a little bit more drunk.");
						break;
					case "fire":
						output("`#The bartender sets down your `\$Fire Whiskey`#, and walks away.");
						output("You quickly down the drink, and your eyes go wide for a second.");
						output("Your fingers begin to tingle, as you feel a bit more happy.");
						break;
					case "hammer":
						output("`#The bartender sets down your `\$T`4h`^o`&r`)s Hammer`#, and wipes his own brow.");
						output("You grin as you down the entire thing, your esophogus burning.");
						output("You jerk around a bit and fall to the floor, waking up moments later.");
						break;
				}
legacy_increment_module_pref("drunkeness",e_rand(20,66),"drinks");
legacy_increment_module_pref("harddrinks",1,"drinks");
if (legacy_get_module_pref("drunkeness","drinks")<legacy_get_module_setting("maxdrunk","drinks")) legacy_addnav("Return to the Counter","runmodule.php?module=hc&op=tav");
			}
			break;
	}
	legacy_addnav("Leave");
	if ($op != "enter") legacy_addnav(array("Return to %s",$city),"runmodule.php?module=hc&op=enter");
page_footer();
}
?>