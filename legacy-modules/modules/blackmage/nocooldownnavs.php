<?php
			$script = $args['script'];
			$bmlevel = legacy_get_module_pref("bmlevel");
			$manapower = legacy_get_module_pref("manapower","mana");

			legacy_addnav("$ccode$name (Cooldown: `#Ready$ccode)`0","");

//Fire Spells; l=1
			if ($bmlevel < 14) {
			  $cost = 75;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Fire I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=1", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Fire I (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($bmlevel < 30) {
			  $cost = 125;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Fire II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=2", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Fire II (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($bmlevel < 48) {
			  $cost = 175;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Fire III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=3", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Fire III (`\$%s$ccode2)`0",$cost),"", true);
			}
			else {
			  $cost = 250;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode&#149; Hellfire (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=4", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Hellfire (`\$%s$ccode2)`0",$cost),"", true);
			}


//Ice Spells; l=2
			if ($bmlevel >= 2) {
				if ($bmlevel < 16) {
				  $cost = 75;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Ice I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Ice I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 32) {
				  $cost = 125;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Ice II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Ice II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 50) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Ice III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Ice III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Absolute Zero (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Absolute Zero (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Bolt Spells; l=3
			if ($bmlevel >= 4) {
				if ($bmlevel < 18) {
				  $cost = 75;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bolt I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bolt I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 34) {
				  $cost = 125;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bolt II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bolt II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 52) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bolt III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bolt III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Thor's Hammer (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Thor's Hammer (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Bio Spells; l=4
			if ($bmlevel >= 6) {
				if ($bmlevel < 20) {
				  $cost = 100;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bio I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bio I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 36) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bio II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bio II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 54) {
				  $cost = 225;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Bio III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Bio III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 300;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Toxic (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Toxic (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Meteo Spells; l=5
			if ($bmlevel >= 28) {
				if ($bmlevel < 44) {
				  $cost = 300;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Meteo I (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Meteo I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 64) {
				  $cost = 450;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Meteo II (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Meteo II (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 600;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode&#149; Meteo III (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Meteo III (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

?>