<?php
//This module requires DaveS' Ocean Quest Module.
//You can download it at http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1180
function forestcrawlers_getmoduleinfo()
{
	$info = array
	(
		"name"	=> "Forest Crawlers",
		"version"	=> "1.1",
		"author"	=> "<a href='http://www.rpgee.com' target=_blank>`&RPGee.com</a>",
		"category"	=> "Forest Specials",
		"download"	=> "http://www.rpgee.com/lotgd/forestcrawlers.zip",
		"vertxtloc"	=> "http://www.rpgee.com/lotgd/",
		"requires"	=> array
		(
			"oceanquest"	=> "5.22|Author: DaveS, http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1180"
		),
	);
	return $info;
}
function forestcrawlers_install()
{
	module_addeventhook("forest", "return 100;");
	return true;
}
function forestcrawlers_uninstall(){return true;}
function forestcrawlers_runevent($type)
{
	switch ($type)
	{
		case 'forest':
			$allprefs				= unserialize(legacy_get_module_pref('allprefs', 'oceanquest'));
			$allprefs['bait']			= 1;
			$allprefs['fishingtoday']	= 0;
			$allprefs['pole']			= 1;
			legacy_set_module_pref('allprefs', serialize($allprefs), 'oceanquest');
			output
			(
				"`nThe air faintly smells of fresh rain and mud as you come into an oak grove. Looking down,
				 you notice night crawlers writhing within the moistened soil. You easily gather enough of
				 them to go fishing at the docks. Well what do you know? Leaning upon a sturdy oak is a brand
				 new fishing pole.`n`n`b`^`cYou gain night crawlers, a fishing pole and your fishing turns
				 have been reset!`c`7`b"
			);
			legacy_addnav("Continue", "forest.php");
			legacy_addnav("`qGo Fishing on the Dock", "runmodule.php?module=oceanquest&op=docks&op2=fishing");
		break;
	}
}
?>