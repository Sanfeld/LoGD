<?php

function ramcry_getmoduleinfo(){
	$info = array(
		"name"=>"Ramius' Crystals",
		"author"=>"Chris Vorndran, Kalisiin Modifications",
		"version"=>"1.01",
		"category"=>"Graveyard",
		"download"=>"Contact Admin For Release",
		"description"=>"Gem Dump. Gem is traded for favor.",
		"settings"=>array(
			"Ramius' Crystals - General Settings,title",
				"take"=>"Take Torments/Turns in exchange for favor?,bool|0",
				"amnt"=>"How many torments/turns?<br> `iif above statement is 
true`i,int|1",
				"max"=>"How many gems can be given daily?,int|3",
				"incgood"=>"Alignment decrease for Good players that give to 
Ramius:,int|5",
				"incneut"=>"Alignment decrease for Neutral players that give to 
Ramius:,int|2",
				"range"=>"Which two numbers will the favor be chosen out of?,int|5-20",
				"Make sure that the above values is set up in a `^`ix-x`i`0 
formula.,note",
			"Ramius' Crystals - Living Settings,title",
				"living"=>"Does this shop exist in the living realm?,bool|0",
				"where"=>"If yes, then where does it 
exist?,location|".getsetting("villagename",LOCATION_FIELDS),
			),
		"prefs"=>array(
			"Ramius' Crystals Prefs,title",
				"times"=>"How many times has this been used?,int|0",
			),
					);
	return $info;
}
function ramcry_install(){
	module_addhook("ramiusfavors");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("changesetting");
	return true;
}
function ramcry_uninstall(){
	return true;
}
function ramcry_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			if (legacy_get_module_setting("living")){
				if ($session['user']['location'] == legacy_get_module_setting("where")){
					tlschema($args['schemas']['tavernnav']);
					legacy_addnav($args['tavernnav']);
					tlschema();
					legacy_addnav("Ramius' Crystals","runmodule.php?module=ramcry&op=enter");
				}
			}
			break;
		case "changesetting":
			if ($args['setting'] == "villagename"){
				if ($args['old'] == legacy_get_module_setting("where")){
					legacy_set_module_setting("where",$args['new']);
				}
			}
			break;
		case "ramiusfavors":
			legacy_addnav("Ramius Favors");
			legacy_addnav("a?Ramius' Crystals","runmodule.php?module=ramcry&op=enter");
			break;
		case "newday":
			legacy_set_module_pref("times",0);
			break;
		}
	return $args;
}
function ramcry_run(){
	global $session;
	$op = httpget('op');
	$max = legacy_get_module_setting("max");
	$times = legacy_get_module_pref("times");
	page_header("Crystals of Ramius");
	legacy_addnav("Options");
	switch($op){
		case "enter":
if(legacy_get_module_pref("times","yggdrasil") != 0){
output("Ramius spurns you...\"Why don't you go suck up to Odin some more today??\"");
legacy_addnav("Continue","runmodule.php?module=ramcry&op=exchange&d=no");
break;
}else{}

			if ($session['user']['gems'] >= 1){
				output("`)You enter a dark celler, beneath the Mausoleum.");
				output("Seeing that there is no light around, you begin to 
concentrate.");
				output("A small flame emits light from your hand, and you walk deeper 
in.");
				output("`\$Ramius `)sneaks up behind you, noticing a jingling in your 
gem pouch.`n`n");
				if ($times < $max){
					output("He strides a bit closers...");
					output("\"`\$Might I be able to nick a gem or more?`)\"");
					legacy_addnav("Hear More","runmodule.php?module=ramcry&op=exchange");
				}else{
					output("But, he merely slinks by you, proceeding onto a more wanton 
fervor.");
					output("You shake your fist at him, and frown.");
				}
			}else{
				output("`\$Ramius `)casts his glance on you, but no shimmer returns to 
him.");
				output("Noticing that you have no gems, you understand why he doesn't 
wish to speak with you.");
			}
			break;
		case "exchange":
			$d = httpget('d');
			switch($d){
				case "yes":
					$range = explode("-",legacy_get_module_setting("range"));
					$favor = e_rand($range[0],$range[1]);
					debug("Bottom ".$range[0]." Top ".$range[1]." Rand ".$favor);
					output("`\$Ramius `)lunges forward, and steals a gem from your 
pouch.");
					output("Instantly, you feel more power surging into you.");
					output("`n`nYou have gained `\$%s `)favor with `\$Ramius`)!",$favor);
					if (legacy_get_module_setting("take")){
						if ($session['user']['alive']){
							$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(legacy_num(legacy_get_module_setting("amnt")));
							$turns = legacy_translate_inline(legacy_get_module_setting("amnt")==1?"Forest 
Fight":"Forest Fights");
						}else{
							$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num(legacy_num(legacy_get_module_setting("amnt")));
							$turns = 
legacy_translate_inline(legacy_get_module_setting("amnt")==1?"Gravefight":"Gravefights");
						}
						output("`n`nBut, you have lost `^%s `)%s!",
								legacy_get_module_setting("amnt"),
								$turns
							);
					}
					$chance=0;
					$session['user']['gems']--;
					if 
(legacy_get_module_pref("alignment","alignment")>legacy_get_module_setting("goodalign","alignment")){
						output("`n`n`0Your gift impresses `\$Ramius`0. `&'I did not expect one 
with such devotion to that OTHER diety to try to approach me!'");
						output("`n`n`0Your alignment decreases because of your dark deed!");
						$chance=e_rand(0,1);
						legacy_set_module_pref("alignment", legacy_num(legacy_get_module_pref ("alignment","alignment")) - legacy_num(legacy_get_module_setting ("incgood")),"alignment");
///increment_module_pref("alignment","alignment", -get_module_setting("incgood"));
					}elseif 
(legacy_get_module_pref("alignment","alignment")>legacy_get_module_setting("evilalign","alignment")){
						output("`n`n`0Your gift impresses `\$Ramius`0. `&'I usually don't 
receive gifts from those whose souls are in balance.  I appreciate your 
gesture.'");
						output("`n`n`0Your alignment decreases because of your dark deed.");
						$chance=e_rand(0,3);
						legacy_set_module_pref("alignment", legacy_num(legacy_get_module_pref ("alignment","alignment")) - legacy_num(legacy_get_module_setting ("incneut")),"alignment");
					}
					if ($chance==1){
						output("You feel a bit of pride at your dark deed when suddenly you 
feel the presence of `#Odin`0!");
						output("`n`n`\$'Foolish mortal! How dare you betray me by giving to 
`\$Ramius`\$! I take back the favor!'");
						output("`n`n`0You don't gain any favor from your gift.");
						$favor=0;
					}
					$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favor);
					debuglog("traded 1 gem for $favor favor");
					legacy_increment_module_pref("times",1);
					break;
				case "no":
					output("`\$Ramius `)is quite displeased with you, and spits at your 
shadow.");
					break;
				default:
					output("`\$Ramius `)ushers you further in, and eyes your gem pouch 
warily.");
					output("\"`\$You know I be wanting them gems...");
					output("Now, why don't you be a good little mortal, and hand them 
over...`)\"");
					legacy_addnav("Give Gem","runmodule.php?module=ramcry&op=exchange&d=yes");
					legacy_addnav("Don't Give Gem","runmodule.php?module=ramcry&op=exchange&d=no");
					break;
				}
			break;
		}
legacy_addnav("Leave");
if ($session['user']['alive']){
	villagenav();
}else{
	legacy_addnav("Return to Mausoleum","graveyard.php?op=enter");
}
page_footer();
}
?>

