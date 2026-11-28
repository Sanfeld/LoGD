<?php
		$script = $args['script'];
		$ammo = legacy_get_module_pref('ammo');
		if (legacy_get_module_pref('weapon') == "Bow" AND $ammo > 0){
			legacy_addnav("Second Weapon");
			legacy_addnav("`bBow`b","");
			legacy_addnav(array("Shoot Arrow! (%s)",$ammo),$script."op=fight&skill=arrow", true);
		}elseif (legacy_get_module_pref('weapon') == "Crossbow" AND $ammo > 0){
			legacy_addnav("Second Weapon");
			legacy_addnav("`bCrossbow`b","");
			legacy_addnav(array("Shoot Bolt! (%s)",$ammo),$script."op=fight&skill=bolt", true);
		}elseif (legacy_get_module_pref('weapon') == "Sling" AND $ammo > 0){
			legacy_addnav("Second Weapon");
			legacy_addnav("`bSling`b","");
			legacy_addnav(array("Fling Stone! (%s)",$ammo),$script."op=fight&skill=stone", true);
		}
?>