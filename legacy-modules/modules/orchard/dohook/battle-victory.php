<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['monsterid']==$args['creatureid'] && $args['type']=="forest" && $allprefs['monsterid']>0){
		output("`nYou find a small seed on the slain monsters corpse.  It appears to be exactly the seed you were looking for!");
		$allprefs['monsterid']="";
		$allprefs['monsterlevel']="";
		$allprefs['monstername']="";
		legacy_set_module_pref('allprefs',serialize($allprefs));
		require_once("modules/orchard/orchard_func.php");
		orchard_findseed();
	}
?>