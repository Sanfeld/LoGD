<?php
//Idea based on Enhas' Farmie Help module
function elitehindrance_getmoduleinfo()
{
	$info = array
	(
		"name"		=> "Elite Hindrance",
		"version"	=> "1.02",
		"author"	=> "<a href='http://www.rpgee.com' target=_blank>`&RPGee.com</a>",
		"category"	=> "Administrative",
		"download"	=> "http://www.rpgee.com/lotgd/elitehindrance.zip",
		"vertxtloc"	=> "http://www.rpgee.com/lotgd/",		
		"settings"	=> array
		(
			"Elite Hindrance General,title",
				"dklimit"	=> "DK at which hindrance takes affect, int|50",
				"pvp"		=> "Apply in PvP?, bool|0",
				"train"	=> "Apply in Training?, bool|0",
			"Attack,title",
				"attper"	=> "Increase enemy Attack by this percentage, floatrange,0,3,.05|.5",
				"attinc"	=> "Add Attack increase every X DK's, int|1",
				"Where X is the number you enter - default of 1 or every DK, note",
				"----------, note",
				"attmax"	=> "Maximum Attack increase percentage, range,0,300,5|0",
				"Set to zero to disable maximum, note",
				"----------, note",
			"Defense,title",
				"defper"	=> "Increase enemy Defense by this percentage, floatrange,0,3,.05|.5",
				"definc"	=> "Add Defense increase every X DK's, int|1",
				"Where X is the number you enter - default of 1 or every DK, note",
				"----------, note",
				"defmax"	=> "Maximum Defense increase percentage, range,0,300,5|0",
				"Set to zero to disable maximum, note",
				"----------, note",
		),
	);
	return $info;
}
function elitehindrance_install()
{
	module_addhook("newday");
	return true;
}
function elitehindrance_uninstall(){return true;}
function elitehindrance_dohook($hookname,$args)
{
	global $session;
	if ($hookname == "newday")
	{
		$dklimit 	= legacy_get_module_setting('dklimit');
		$udk 		= $session['user']['dragonkills'];
		if ($udk > $dklimit)
		{
			$attmax 	= legacy_get_module_setting('attmax');
			$defmax 	= legacy_get_module_setting('defmax');
			$attadj 	= (floor((legacy_num($udk) - legacy_num($dklimit)) / legacy_num(legacy_get_module_setting('attinc')))) * legacy_num(legacy_get_module_setting('attper')) / 100;
			$defadj 	= (floor((legacy_num($udk) - legacy_num($dklimit)) / legacy_num(legacy_get_module_setting('definc')))) * legacy_num(legacy_get_module_setting('defper')) / 100;
			if ($attadj > $attmax && $attmax <> 0) $attadj = legacy_num($attmax) / 100;
			if ($defadj > $defmax && $defmax <> 0) $defadj = legacy_num($defmax) / 100;
			apply_buff("elitehindrance", array
			(
				"name"			=> "",
				"badguyatkmod"	=> 1 + legacy_num($attadj),
				"badguydefmod"	=> 1 + legacy_num($defadj),
				"allowinpvp"		=> legacy_get_module_setting('pvp'),
				"allowintrain"	=> legacy_get_module_setting('train'),
				"rounds"		=> -1,
				"schema"		=> "module-elitehindrance",
			));
		}
	}
	return $args;
}
?>