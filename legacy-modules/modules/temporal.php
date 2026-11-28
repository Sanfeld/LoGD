<?php
function temporal_getmoduleinfo()
{
	$info = array
	(
		"name"	=> "The Temporal Mistress",
		"version"	=> "1.2",
		"author"	=> "<a href='http://www.rpgee.com' target=_blank>`&RPGee.com</a>",
		"category"	=> "Village",
		"download"	=> "http://www.rpgee.com/lotgd/temporal.zip",
		"vertxtloc"	=> "http://www.rpgee.com/lotgd/",
		"settings"	=> array
		(
			"Temporal Mistress - Settings,title",
				"chance"	=> "Chance in 1000 of obtaining a new day, range,0,1000,10|150",
				"dkdec"	=> "Decrease chance by X per Dragon Kill, int|1",
				"maxdays"	=> "Maximum amount of new days that can be saved?, int|3",
				"allvill"	=> "Does the Temporal Mistress appear in all villages?, bool|1",
				"temploc"	=> "Where does the Temporal Mistress appear if not in all villages?,
				 location|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"	=> array
		(
			"Temporal Mistress Settings,title",
				"new"		=> "Ever visited?, bool|0",
				"used"	=> "Used today?, bool|0",
				"saved"	=> "Days saved, int|0",
		)
	);
	return $info;
}
function temporal_install()
{
	module_addhook("changesetting");
	///module_addhook("village");
        module_addhook("gardens");
	////module_addhook("shades");
	module_addhook("newday-runonce");
	return true;
}
function temporal_uninstall(){return true;}
function temporal_dohook($hookname,$args)
{
	global $session;
	switch($hookname)
	{
   		case "changesetting":
			if ($args['setting'] == "villagename")
				if ($args['old'] == legacy_get_module_setting('temploc')) legacy_set_module_setting("temploc", $args['new']);
		break;
		case "village":
			if (legacy_get_module_setting('allvill'))
			{
				tlschema($args['schemas']['fightnav']);
				legacy_addnav($args['fightnav']);
				tlschema();
				legacy_addnav("`QThe Temporal Mistress`0", "runmodule.php?module=temporal&op=enter");
			}
			elseif ($session['user']['location'] == legacy_get_module_setting("temploc"))
			{
				tlschema($args['schemas']['fightnav']);
				legacy_addnav($args['fightnav']);
				tlschema();
				legacy_addnav("`QThe Temporal Mistress`0", "runmodule.php?module=temporal&op=enter");
			}
		break;
                case "gardens":
                        legacy_addnav("Garden Bazaar");
                        legacy_addnav("`QThe Temporal Mistress`0", "runmodule.php?module=temporal&op=enter");
                break;
		///case "shades":
			///addnav("`QThe Temporal Mistress`0", "runmodule.php?module=temporal&op=enter");
		///break;
		case "newday-runonce":
			$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='used'
			 and modulename='temporal'";
			db_query($sql);
		break;
	}
	return $args;
}
function temporal_run()
{
	global $session;
	page_header("The Temporal Mistress");
	$op = httpget("op");
	$output = 0;
	if ($op == "enter")
	{
		$maxdays = legacy_get_module_setting('maxdays');
		$saved = legacy_get_module_pref('saved');
		if ($saved > $maxdays) legacy_set_module_pref('saved', $maxdays);
		if (!legacy_get_module_pref('used'))
		{
		$winchance = rand (1,1000);
		$chance = legacy_get_module_setting("chance");
			if (!legacy_get_module_pref('new'))
			{
				legacy_increment_module_pref('saved');
				legacy_set_module_pref('new', 1);
			}
			elseif ($winchance <= (legacy_num($chance) - (legacy_num($session['user']['dragonkills']) * legacy_num(legacy_get_module_setting("dkdec"))) && $saved < $maxdays))
			 {
			 $temporaluse = legacy_get_module_pref("saved");
			 $temporaluse = legacy_num($temporaluse) + 1;
			 legacy_set_module_pref("saved",$temporaluse);
			 
				//increment_module_pref('saved');
				}
			else
			{
				if ($saved > 0) $output = 1;
				else $output = 2;
			}
			legacy_set_module_pref('used', 1);
		}
		else
		{
			if ($saved > 0) $output = 1;
			else $output = 2;
			legacy_set_module_pref('used', 1);
		}
		$saved = legacy_get_module_pref('saved');
		if ($saved > 0) legacy_addnav("Use Services", "runmodule.php?module=temporal&op=use");
		if ($session['user']['alive']) legacy_addnav("Move on", "gardens.php");
		else legacy_addnav("Move on", "shades.php");
		output("The Temporal Mistress seems to wave with each passing breeze.");
		output("Her translucent form shimmers and ripples like a lake's surface.");
		output("As you approach, you notice that the gowns enshrouding her emanate a silvery-black aura.");
		output("It's difficult to even focus upon her visage.`n`n");
		if (!$output)
		{
			output("Ah, the Adventurer of which I've heard.");
			output("Today, I will give you my blessings.");
			output("You may call upon my services when needed.`n`n");
		}
		elseif ($output == 1)
		{
			output("I'm terribly sorry Adventurer, you don't get any extra uses of my services today.");
			output("At least you have credit with me.`n`n");
		}
		else output("`iI'm sorry Adventurer, I haven't the energy to assist you right now so come back tomorrow.`i`n`n");
		output("`b`^You have %s out of a possible %s saved days.`0`b", $saved, $maxdays);
	}
	if ($op == "use")
	{
		output("The Temporal Mistress looks toward you with an ethereal solemness before speaking.`n`n");
		output("`i`bThe new day awaits, %s. Go forth and prevail.`b`i", $session['user']['name']);
		legacy_increment_module_pref('saved', -1);
		legacy_addnav("Continue", "newday.php");
	}
	page_footer();
}
?>