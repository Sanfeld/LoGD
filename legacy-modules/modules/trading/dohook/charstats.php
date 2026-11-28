<?php
	if ($session['user']['alive'] == 1){
		if (is_module_active('backpack')){
			modulehook("tradebackpack",$args);
		}else{
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			if ($allprefs['fox'] > 0 or $allprefs['fish'] > 0 or $allprefs['worms'] > 0 or $allprefs['bat'] > 0 or $allprefs['newt'] >0 or $allprefs['dog'] > 0 or  $allprefs['frog'] > 0 or $allprefs['wort'] > 0 or $allprefs['heads'] > 0) addcharstat("Backpack");
			if ($allprefs['fox'] > 0) addcharstat("Fox Pelts", $allprefs['fox']);
			if ($allprefs['fish'] > 0) addcharstat("Fish Eyes", $allprefs['fish']);
			if ($allprefs['worms'] > 0) addcharstat("Worms", $allprefs['worms']);
			if ($allprefs['bat'] > 0) addcharstat("Bat Wings", $allprefs['bat']);
			if ($allprefs['newt'] > 0) addcharstat("Eye of Newt", $allprefs['newt']);
			if ($allprefs['dog'] > 0) addcharstat("Puppy Dog Tails", $allprefs['dog']);
			if ($allprefs['frog'] > 0) addcharstat("Frog Legs", $allprefs['frog']);
			if ($allprefs['wort'] > 0) addcharstat("Wort", $allprefs['wort']);
			if ($allprefs['heads'] > 0) addcharstat("Shrunken Heads", $allprefs['heads']);
			if ($allprefs['wool'] > 0 or $allprefs['cloth'] > 0 or $allprefs['leather'] > 0) addcharstat("Sac");
			if ($allprefs['wool'] > 0) addcharstat("Wool", $allprefs['wool']);
			if ($allprefs['cloth'] > 0) addcharstat("Cloth", $allprefs['cloth']);
			if ($allprefs['leather'] > 0) addcharstat("Leather", $allprefs['leather']);
		}
	}
?>