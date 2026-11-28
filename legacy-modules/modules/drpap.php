<?php

function drpap_getmoduleinfo(){
	$info = array(
		"name"=>"Dr. Paprika MD",
		"author"=>"Chris Vorndran, birth certificate tweak by `%K`!alisiin",
		"version"=>"1.0",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=21",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows users to get a sex change operation.",
			"settings"=>array(
				"Dr Paprika MD - Settings,title",
				"times"=>"How many times are users allowed to visit Dr Paprika?,int|2",
				"The amount of times per users is never reset by default. This is to impede the rampant usage of it,note",
				"reset"=>"Does the amount of times reset at DK?,bool|0",
				"paploc"=>"Where is Dr Paprika's Office located,location|".getsetting("villagename", LOCATION_FIELDS),
				"Dr Paprika MD - Cost Settings,title",
				"dk"=>"How many DKs are needed before this is available,int|5",
				"gold"=>"Cost in gold for operation,int|5000",
				"gems"=>"Cost in gems for operation,int|10",
			),
			"prefs"=>array(
				"Dr Paprika MD - Prefs,title",
				"count"=>"How many times has this person changed their gender this dragonkill?,int|0",
				"countlife"=>"How many times has this person changed their gender in their lifetime?,int|0",
			),
	);
	return $info;
}
function drpap_install(){
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("dragonkilltext");
	module_addhook("moderate");
	return true;
}
function drpap_uninstall(){
	db_query("DELETE FROM ".db_prefix("commentary")." WHERE section='drpap'");
	return true;
}
function drpap_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("paploc") && $session['user']['dragonkills'] >= legacy_get_module_setting("dk")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("Dr Paprika's Office","runmodule.php?module=drpap&op=enter");
			}
			break;
	    case "changesetting":
		    if ($args['setting'] == "villagename") {
				if ($args['old'] == legacy_get_module_setting("paploc")) {
					legacy_set_module_setting("paploc", $args['new']);
				}
			}
			break;
		case "dragonkilltext":
			if (legacy_get_module_setting("reset") == 1) legacy_set_module_pref("count",0);
			break;
		case "moderate":
			$args['drpap'] = "Dr Paprika's Waiting Room";
			break;
	}
	return $args;
}
function drpap_run(){
	global $session;
	$c = legacy_get_module_pref("count");

	$t = legacy_get_module_setting("times");
	$gold = legacy_get_module_setting("gold");
	$gems = legacy_get_module_setting("gems");

	$op = httpget('op');
	$dec = httpget('dec');

	$gen = legacy_translate_inline($session['user']['sex']==0?"sir":"madam");
	$ngen = legacy_translate_inline($session['user']['sex']==1?"man":"woman");
	$g = legacy_translate_inline($gems==1?"Gem":"Gems");

	page_header("Dr Paprika's Clinic");

	switch ($op){
		case "enter":
			if ($c < $t){
				output("`3Subtle tunes play in the background; classic rock.");
				output("In the Center of the waiting room, is a large table - covered with out-of-date magazines.");
				output("A beautiful receptionist looks at you, across a pane of glass.");
				output("She glances at you, and waves, \"`%Hello there %s.",$gen);
				output("Are you here to see `QDr Paprika`%?");
				output("He is the only doctor in %s, excelling in the field of `\$Sex-Reassignment Surgery`%.`3\"",legacy_get_module_setting("paploc"));
				legacy_addnav("Where to?");
				legacy_addnav("Dr Paprika's Room","runmodule.php?module=drpap&op=office");
				legacy_addnav("Waiting Room","runmodule.php?module=drpap&op=waitroom");
			}else{
				output("`3\"`%I am sorry %s, but you have already had a `\$Sex-Reassignment Surgery`%.",$gen);
				output("We are unable to offer you service now.");
				output("Please take care.`3\"");
				if (legacy_get_module_setting("reset") == 1) output("`3The receptionist adds, \"`%If you come back with some `@dragon's blood`%, we might be able to work something out.`3\"");
			}
			break;
		case "office":
			if ($dec != "yes"){
				if ($session['user']['gold'] >= $gold && $session['user']['gems'] >= $gems){
					output("`3You walk in a white room, very white.");
					output("A long operating table, is accompanied by a small swivel chair.");
					output("Strutting out from the shadows, `QDr Paprika `3appears, and shakes your hand.");
					output("\"`\$So, you wish to have a `%Sex-Reassignment `\$Surgery?`3\"");
					legacy_addnav("Choices");
					legacy_addnav("Yes","runmodule.php?module=drpap&op=office&dec=yes");
					legacy_addnav("Return to the Waiting Room","runmodule.php?module=drpap&op=waitroom");
				}else{
					output("`QDr Paprika `3stares at your blankly.");
					output("\"`\$I am sorry %s, but you do not have the proper funds for this operation.`3\"",$gen);
					output("`QDr Paprika `3points to a sign, stating \"`%Sex-Reassignment Surgery cost `^%s `%Gold and `5%s `%%s.`3\"",$gold,$gems,$g);
				}
			}else{
				output("`QDr Paprika `3nods and begins to prep himself.");
				output("\"`\$Please lay down on the operating table... I will be with your shortly...`3\"");
				output("`QDr Paprika `3hovers over you and then pulls out a tiny bottle of ether.");
				output("He presses it to your nose and instructs, \"`\$Please count to One Hundred...`3\"");
				output("You begin to count...`n`n");
				for ($i = 1; $i <= $session['user']['level']; $i++){
					output("%s...`n",$i);
				}
				$sex = $session['user']['sex'];
				 switch ($sex) {
					 
					 case 0:
					if ($session['user']['race'] == "Barbarian"){
						$session['user']['race'] = "Amazon";
					}
					require_once("modules/lib/itemhandler.php");
					$id = 106;
					$inv = get_inventory_item((int)$id);
					$bcert = $inv['quantity'];
					if ($bcert = 1) {
						remove_item(106);
						add_item(98);
						}
					$session['user']['sex'] = 1;
					break;
					
					case 1:
					if ($session['user']['race'] == "Amazon") {
						$session['user']['race'] = "Barbarian";
					}
					require_once("modules/lib/itemhandler.php");
					$id = 98;
					$inv = get_inventory_item((int)$id);
        			$bcert = $inv['quantity'];
        			if ($bcert = 1) {
						remove_item(98);
						add_item(106);
						}
					$session['user']['sex'] = 0;
					break;
				 }
				$c++;
				legacy_set_module_pref("count",$c);
				legacy_increment_module_pref("countlife",1);
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gems);
				require_once("lib/titles.php");
				$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
				require_once("lib/names.php");
				$newname = change_player_title($newtitle);
				$session['user']['title'] = $newtitle;
				$session['user']['name'] = $newname;
				output("`nYou awaken hours later, your muscles shuddering.");
				output("You grasp the mirror to your side, and then look at yourself.");
				output("Surprisingly, you are now a healthy looking %s.",$ngen);
				output("`nYou stand quickly, and shake `QDr Paprika's `3hand, thanking him profusely.");
				output("`n`nDr. Paprika hands you your new birth certificate!");
				output("`n`nYou get dressed in the new clothes you brought with you, clothes appropriate for your gender!");
				output("`nTaking up your new birth certificate, you strut out from the office, smiling happily.");
			}
			break;
		case "waitroom":
			output("`3All around you, people are sitting.");
			output("Some are thumbing through magazines, whilst others are tapping their feet in anticipation.`n`n");
			require_once("lib/commentary.php");
			addcommentary();
			viewcommentary("drpap","Nervous People are Around",15,"says");
			legacy_addnav("Return to Lobby","runmodule.php?module=drpap&op=enter");
			break;
	}
	legacy_addnav("Leave");
	villagenav();
page_footer();
}
?>