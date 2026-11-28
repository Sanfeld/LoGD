<?php
			$script = $args['script'];
			$ellevel = legacy_get_module_pref("ellevel");
			$colorarray = array(1=>"`@",2=>"`2",3=>"`^",4=>"`6",5=>"`q",6=>"`Q",7=>"`$",8=>"`4",9=>"`%",10=>"`5",11=>"`5",12=>"`5",13=>"`5",14=>"`5",15=>"`5");

			legacy_addnav(array("$ccode$name (Cooldown: %s%s $ccode"."Rds)`0",$colorarray[$cooldown],$cooldown),"");

//Fire Spells; l=1
			if ($ellevel < 14) {
			  $cost = 75;
				legacy_addnav(array(" $ccode2&#149; Heatwave (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($ellevel < 30) {
			  $cost = 125;
				legacy_addnav(array(" $ccode2&#149; Fireball (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($ellevel < 48) {
			  $cost = 175;
				legacy_addnav(array(" $ccode2&#149; Inferno (`\$%s$ccode2)`0",$cost),"", true);
			}
			else {
			  $cost = 250;
				legacy_addnav(array(" $ccode2&#149; Flames of Fury (`\$%s$ccode2)`0",$cost),"", true);
			}


//Water Spells; l=2
			if ($ellevel >= 2) {
				if ($ellevel < 16) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Flood (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 32) {
				  $cost = 125;
					legacy_addnav(array(" $ccode2&#149; Monsoon (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 50) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Tidal Wave (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Tsunami (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Earth Spells; l=3
			if ($ellevel >= 4) {
				if ($ellevel < 18) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Mudslide (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 34) {
				  $cost = 125;
					legacy_addnav(array(" $ccode2&#149; Boulder Bash (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 52) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Avalanche (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Earthquake (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Air Spells; l=4
			if ($ellevel >= 6) {
				if ($ellevel < 20) {
				  $cost = 100;
					legacy_addnav(array(" $ccode2&#149; Cyclone (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 36) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Huuricane (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 54) {
				  $cost = 225;
					legacy_addnav(array(" $ccode2&#149; Wind Blade (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 300;
					legacy_addnav(array(" $ccode2&#149; Vacuum (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Lightning Spells; l=5
			if ($ellevel >= 28) {
				if ($ellevel < 44) {
				  $cost = 300;
					legacy_addnav(array(" $ccode2&#149; Shock (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($ellevel < 64) {
				  $cost = 450;
					legacy_addnav(array(" $ccode2&#149; Jolt (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 600;
					legacy_addnav(array(" $ccode2&#149; Thunderbolt (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

?>
