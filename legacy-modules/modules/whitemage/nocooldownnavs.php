<?php
	$script = $args['script'];
	$wmlevel = legacy_get_module_pref("wmlevel");
	$manapower = legacy_get_module_pref("manapower","mana");

	legacy_addnav("$ccode$name (Cooldown: `#Ready$ccode)`0","");

//Cure Spells; l=1
	if ($wmlevel < 14) {
		$cost = 50;
		if($manapower >= $cost) 
			legacy_addnav(array(" $ccode&#149; Cure I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=1", true);
		else
			legacy_addnav(array(" $ccode2&#149; Cure I (`\$%s$ccode2)`0",$cost),"", true);
	}
	elseif ($wmlevel < 30) {
		$cost = 75;
		if($manapower >= $cost) 
			legacy_addnav(array(" $ccode&#149; Cure II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=2", true);
		else
			legacy_addnav(array(" $ccode2&#149; Cure II (`\$%s$ccode2)`0",$cost),"", true);
	}
	elseif ($wmlevel < 50) {
		$cost = 125;
		if($manapower >= $cost) 
			legacy_addnav(array(" $ccode&#149; Cure III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=3", true);
		else
			legacy_addnav(array(" $ccode2&#149; Cure III (`\$%s$ccode2)`0",$cost),"", true);
	}
	else {
		$cost = 175;
		if($manapower >= $cost) 
			legacy_addnav(array(" $ccode&#149; Cure IV (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=4", true);
		else
			legacy_addnav(array(" $ccode2&#149; Cure IV (`\$%s$ccode2)`0",$cost),"", true);
	}


//Protect Spells; l=2
	if ($wmlevel >= 2) {
		if ($wmlevel < 20) {
			$cost = 75;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Protect I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protect I (`\$%s$ccode2)`0",$cost),"", true);
		}
		elseif ($wmlevel < 44) {
			$cost = 150;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Protect II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protect II (`\$%s$ccode2)`0",$cost),"", true);
		}
		else {
			$cost = 225;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Protect III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protect III (`\$%s$ccode2)`0",$cost),"", true);
		}
	}

//Inner Fire Spells; l=3
	if ($wmlevel >= 4) {
		if ($wmlevel < 18) {
			$cost = 75;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Inner Spark (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Inner Spark (`\$%s$ccode2)`0",$cost),"", true);
		}
		elseif ($wmlevel < 34) {
			$cost = 125;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Inner Fire (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Inner Fire (`\$%s$ccode2)`0",$cost),"", true);
		}
		else {
			$cost = 175;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Inner Flame (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Inner Flame (`\$%s$ccode2)`0",$cost),"", true);
		}
	}

//Regen Spells; l=4
	if ($wmlevel >= 6) {
		if ($wmlevel < 32) {
			$cost = 100;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Regen I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regen I (`\$%s$ccode2)`0",$cost),"", true);
		}
		else {
			$cost = 200;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Regen II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regen II (`\$%s$ccode2)`0",$cost),"", true);
		}
	}

//Shrink Spells; l=5
	if ($wmlevel >= 16) {
		if ($wmlevel < 36) {
			$cost = 175;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Shrink (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Shrink (`\$%s$ccode2)`0",$cost),"", true);
		}
		else {
			$cost = 250;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Mini (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mini (`\$%s$ccode2)`0",$cost),"", true);
		}
	}

//Reflect Spells; l=6
	if ($wmlevel >= 28) {
		if ($wmlevel < 48) {
			$cost = 250;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Reflect I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=6&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Reflect I (`\$%s$ccode2)`0",$cost),"", true);
		}
		else {
			$cost = 350;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Reflect II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=6&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Reflect II (`\$%s$ccode2)`0",$cost),"", true);
		}
	}

//Renew Spell; l=7
	if ($wmlevel >= 52) {
			$cost = 450;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Renew (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=7&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Renew (`\$%s$ccode2)`0",$cost),"", true);
	}

//Holy Spell; l=8
	if ($wmlevel >= 64) {
			$cost = 650;
			if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Holy (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=8&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Holy (`\$%s$ccode2)`0",$cost),"", true);
	}

?>