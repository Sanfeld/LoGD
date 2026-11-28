<?php
	if (legacy_get_module_setting("limitloc")==0 || (legacy_get_module_setting("limitloc")==1 && $session['user']['location'] == legacy_get_module_setting("metalloc1"))){
		if (legacy_get_module_setting("ffs")>0) legacy_addnav("Go to the Mine","runmodule.php?module=metalmine");
		else legacy_addnav("To the Mine","runmodule.php?module=metalmine&op=enter");
	}
	if (legacy_get_module_setting("limitloc")==2){
		for ($i=1;$i<=3;$i++) {
			if ($session['user']['location'] == legacy_get_module_setting("metalloc".$i)){
				$entrance=legacy_get_module_setting("name".$i);
				if (legacy_get_module_setting("ffs")>0) legacy_addnav(array("%s Entrance", $entrance),"runmodule.php?module=metalmine&op3=$i");
				else legacy_addnav(array("%s Entrance", $entrance),"runmodule.php?module=metalmine&op=enter&op3=$i");
			}
		}
	}
?>