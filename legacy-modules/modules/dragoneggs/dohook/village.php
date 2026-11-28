<?php	
	if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")&&$session['user']['location']==getsetting("villagename", LOCATION_FIELDS)){
                legacy_addnav("Store Street");
		///addnav("Dragon Egg Research");
		if (legacy_get_module_setting("allopen")>=1) $c="`&";
		else $c="`@";
		legacy_addnav(array("%sSearch Town for Eggs",$c),"runmodule.php?module=dragoneggs&op=town");
		if (legacy_get_module_setting("left")>0) {
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args['marketnav']);
			tlschema();
			$name=legacy_get_module_setting("found");
			legacy_addnav(array("%s's Gem Exchange",$name),"runmodule.php?module=dragoneggs&op=exchange");
		}
		if (legacy_get_module_setting("townegg")==1){
			legacy_addnav("Dragon Egg Research");
			legacy_addnav("Destroy Deserted Egg","runmodule.php?module=dragoneggs&op=town1b");
		}
	}
?>