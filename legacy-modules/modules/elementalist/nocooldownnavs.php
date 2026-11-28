<?php
			$script = $args['script'];
			$ellevel = legacy_get_module_pref("ellevel");
			$manapower = legacy_get_module_pref("manapower","mana");

			legacy_addnav("$ccode$name (Cooldown: `#Ready$ccode)`0","");

//Fire Spells; l=1
			if ($ellevel < 14) {
			  $cost = 75;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode3&#149; Heatwave &#149; $ccode (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=1", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Heatwave (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($ellevel < 30) {
			  $cost = 125;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode3&#149; Fireball &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=2", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Fireball (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($ellevel < 48) {
			  $cost = 175;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode3&#149; Inferno &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=3", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Inferno (`\$%s$ccode2)`0",$cost),"", true);
			}
			else {
			  $cost = 250;
			  if($manapower >= $cost) 
				legacy_addnav(array(" $ccode3&#149; Flames of Fury &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=1&m=4", true);
			  else
				legacy_addnav(array(" $ccode2&#149; Flames of Fury (`\$%s$ccode2)`0",$cost),"", true);
			}


//Water Spells; l=2
			if ($ellevel >= 2) {
				if ($ellevel < 16) {
				  $cost = 75;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode4&#149; Flood &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Flood (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 32) {
				  $cost = 125;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode4&#149; Monsoon &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Monsoon (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 50) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode4&#149; Tidal Wave &#149; $ccode (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Tidal Wave (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode4&#149; Tsunami &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=2&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Tsunami (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Earth Spells; l=3
			if ($ellevel >= 4) {
				if ($ellevel < 18) {
				  $cost = 75;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode5&#149; Mudslide &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Mudslide (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 34) {
				  $cost = 125;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode5&#149; Boulder Bash &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Boulder Bash (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 52) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode5&#149; Avalanche &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Avalanche (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode5&#149; Earthquake &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=3&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Earthquake (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Air Spells; l=4
			if ($ellevel >= 6) {
				if ($ellevel < 20) {
				  $cost = 100;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode6&#149; Cyclone &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Cyclone (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 36) {
				  $cost = 175;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode6&#149; Hurricane &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Hurricane (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 54) {
				  $cost = 225;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode6&#149; Wind Blade &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Wind Blade (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 300;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode6&#149; Vacuum &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=4&m=4", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Vacuum (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Meteo Spells; l=5
			if ($ellevel >= 28) {
				if ($ellevel < 44) {
				  $cost = 300;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode7&#149; Shock &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=1", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Shock (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 64) {
				  $cost = 450;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode7&#149; Jolt &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=2", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Jolt (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 600;
				  if($manapower >= $cost) 
					legacy_addnav(array(" $ccode7&#149; Thunderbolt &#149; $ccode  (`\$%s$ccode)`0",$cost),$script."op=fight&skill=$spec&l=5&m=3", true);
				  else
					legacy_addnav(array(" $ccode2&#149; Thunderbolt (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

?>