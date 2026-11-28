<?php
// translator ready
// addnews ready
// mail ready

/***************************************************************************/
/* Name: City                                                              */
/* ver 1.5                                                                 */
/* Billie Kennedy => dannic06@gmail.com                                    */
/*                                                                         */
/*  Find and replace all text that says cityamwayr to make a clone of this */
/*    for another city.                                                    */
/*2-19-05                                                                  */
/*  - Fixed possibility of having 2 nav's for a city when traveling        */
/*  - Added Check Module Version compatability                             */
/*2-24-05                                                                  */
/*  - Fixed Major bug that would allow for unlimited travel between cities */
/*    in effect allowing unlimited turns.                                  */
/*2-25-05                                                                  */
/*  - Squashed a stupid bug I created.  Caused a module not found error.   */
/*  - Added Requires                                                       */
/*2-26-05                                                                  */
/*  - Added support for World Module inclusion.                            */
/*3-27-05                                                                  */
/*  - Fixed travel yet once again.  Still doesn't work quite right but it  */
/*    is much better.                                                      */
/*  - Added Free Travel Stat since the module that makes it show up is     */
/*    blocked                                                              */
/***************************************************************************/


function cityamwayr_getmoduleinfo(){
	$info = array(
		"name"=>"City - Amwayr",
		"version"=>"1.6",
		"author"=>"Billie Kennedy",
		"category"=>"Cities",
		"download"=>"http://www.nuketemplate.com/modules.php?name=Downloads&d_op=viewdownload&cid=31",
		"vertxtloc"=>"http://dragonprime.net/users/Dannic/",
		"requires"=>array(
			"cities"=>"1.0|Eric Stevens, part of the core download",
		),
		"settings"=>array(
			"Amwayr Village Settings,title",
			"villagename"=>"Name for the village|Amwayr",
			"showforest"=>"Is the forest available from here?,bool|0",
			"cost"=>"How much does it cost for city access?,int|0",
			"mindk"=>"How many Dragon Kills does a player have to have for access?,int|0",
			
		),
	);
	return $info;
}

function cityamwayr_install(){
	module_addhook("villagetext");
	module_addhook("village");
	module_addhook("travel");
	module_addhook("validlocation");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("pvpstart");
	module_addhook("pvpwin");
	module_addhook("pvploss");
	module_addhook("pointsdesc");
	module_addhook("mountfeatures");
	return true;
}

function cityamwayr_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = legacy_get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	return true;
}

function cityamwayr_dohook($hookname,$args){
	global $session,$resline;
	$city = legacy_get_module_setting("villagename");
	switch($hookname){
	/*case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("Access to %s and beyond will cost %s points.  (These are not used up)");
		$str = sprintf($str, get_module_setting("villagename"),
				get_module_setting("cost"));
		output($format, $str, true);
		break;*/
	case "pvpwin":
		if ($session['user']['location'] == $city) {
			$args['handled']=true;
			legacy_addnews("`4%s`3 defeated `4%s`3 in fair combat near the campfire in %s.", $session['user']['name'],$args['badguy']['creaturename'], $args['badguy']['location']);
		}
		break;
	case "pvploss":
		if ($session['user']['location'] == $city) {
			$args['handled']=true;
			legacy_addnews("`%%s`5 has been slain while attacking `^%s`5 near the campfire in `&%s`5.`n%s`0", $session['user']['name'], $args['badguy']['creaturename'], $args['badguy']['location'], $args['taunt']);
		}
		break;
	case "pvpstart":
		if ($session['user']['location'] == $city) {
			$args['atkmsg'] = "`4You wander through the village gates, to where a large group of warriors are singing around the campfire. At the edges of the scrub, in the darkness and away from the others, some foolish warriors have bedded down for the night...`n`nYou have `^%s`4 PvP fights left for today.`n`n";
			$args['schemas']['atkmsg'] = 'module-cityamwayr';
		}
		break;
	case "travel":
		$capital = getsetting("villagename", LOCATION_FIELDS);
		$hotkey = substr($city, 0, 1);
		$cost = legacy_get_module_setting("cost");
		
		tlschema("module-cities");
		if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk") || $cost > $session['user']['donation'])
			break;
		if ($session['user']['location']!=$city){
			legacy_addnav("More Dangerous Travel");
			// Actually make the travel dangerous
			legacy_addnav(array("%s?Go to %s", $hotkey, $city),
					"runmodule.php?module=cities&op=travel&city=$city&d=1");
		}
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			legacy_addnav("Superuser");
			legacy_addnav(array("%s?Go to %s", $hotkey, $city),
					"runmodule.php?module=cities&op=travel&city=$city&su=1");
		}
		tlschema();
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting']=="villagename" && $args['module']=="cityamwayr") {
			if ($session['user']['location'] == $args['old']) {
				$session['user']['location'] = $args['new'];
			}
			$sql = "UPDATE " . db_prefix("accounts") . " SET location='" .
				$args['new'] . "' WHERE location='" . $args['old'] . "'";
			db_query($sql);
		}
		break;
	case "validlocation":
		if (is_module_active("cities"))
			$args[$city]="village-cityamwayr";
		break;
	case "moderate":
		if (is_module_active("cities")) {
			tlschema("commentary");
			$args["village-cityamwayr"]=sprintf_translate("%s Village", $city);
			tlschema();
		}
		break;
	case "villagetext":

		if ($session['user']['location'] == $city){
			$args['text']="`\$`c`@`bA small village named $city`b`@`c`n`n`2 The residents of $city busy themselves with various tasks of everyday life.  Small farm animals scurry underfoot as you make your way through the sparce buildings.`n`nMost of the villagers of $city seem to stare at you.  Unsure of who you are, they appear quite suspious of your intent.  Some stop what they are doing just to watch you pass by.`n`nYou get the feeling as if you are quite out of place here.`n`n";
            $args['schemas']['text'] = "module-cityamwayr";
			$args['clock']="`n`7A small sundial at the center of the village reads `&%s`7.`n";
            $args['schemas']['clock'] = "module-cityamwayr";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`2Overheard whispers suggest that it is `&%s`2, `&%s %s %s`2.`n";
				$args['schemas']['calendar'] = "module-cityamwayr";
			}
			$args['title']=array("%s Village", $city);
			$args['schemas']['title'] = "module-cityamwayr";
			$args['sayline']="brags";
			$args['schemas']['sayline'] = "module-cityamwayr";
			$args['talk']="`n`&Nearby some visitors brag:`n";
			$args['schemas']['talk'] = "module-cityamwayr";
			$args['newest'] = "";
			
			//block all the multicity navs and modules. configure as needed for your server
				legacy_blocknav("runmodule.php?module=lostruins&op=enter");		
			if (!legacy_get_module_setting("showforest"))
				legacy_blocknav("forest.php");
			
			$args['schemas']['newest'] = "module-cityamwayr";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-cityamwayr";
			$args['fightnav']="Nearby Forest";
			$args['schemas']['fightnav'] = "module-cityamwayr";
			$args['marketnav']="Village Market";
			$args['schemas']['marketnav'] = "module-cityamwayr";
			$args['tavernnav']="Drunkard's Lane";
			$args['schemas']['tavernnav'] = "module-cityamwayr";
			$args['section']="village-cityamwayr";
			$args['infonav']="Village Council";
			$args['schemas']['infonav'] = "module-cityamwayr";
		}
		break;
		
	case "village":
		if ($session['user']['location']==$city){
			tlschema($args['schemas']['gatenav']);
			legacy_addnav($args['gatenav']);
			tlschema();
			legacy_addnav("V?Visit the Campsite","pvp.php?campsite=1");
	}
		break;
	}
	return $args;
}

function cityamwayr_run(){
}
?>
