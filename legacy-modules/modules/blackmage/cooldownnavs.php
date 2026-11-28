<?php
			$script = $args['script'];
			$bmlevel = legacy_get_module_pref("bmlevel");
			$colorarray = array(1=>"`@",2=>"`2",3=>"`^",4=>"`6",5=>"`q",6=>"`Q",7=>"`$",8=>"`4",9=>"`%",10=>"`5",11=>"`5",12=>"`5",13=>"`5",14=>"`5",15=>"`5");

			legacy_addnav(array("$ccode$name (Cooldown: %s%s $ccode"."Rds)`0",$colorarray[$cooldown],$cooldown),"");

//Fire Spells; l=1
			if ($bmlevel < 14) {
			  $cost = 75;
				legacy_addnav(array(" $ccode2&#149; Fire I (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($bmlevel < 30) {
			  $cost = 125;
				legacy_addnav(array(" $ccode2&#149; Fire II (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($bmlevel < 48) {
			  $cost = 175;
				legacy_addnav(array(" $ccode2&#149; Fire III (`\$%s$ccode2)`0",$cost),"", true);
			}
			else {
			  $cost = 250;
				legacy_addnav(array(" $ccode2&#149; Hellfire (`\$%s$ccode2)`0",$cost),"", true);
			}


//Ice Spells; l=2
			if ($bmlevel >= 2) {
				if ($bmlevel < 16) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Ice I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 32) {
				  $cost = 125;
					legacy_addnav(array(" $ccode2&#149; Ice II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 50) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Ice III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Absolute Zero (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Bolt Spells; l=3
			if ($bmlevel >= 4) {
				if ($bmlevel < 18) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Bolt I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 34) {
				  $cost = 125;
					legacy_addnav(array(" $ccode2&#149; Bolt II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 52) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Bolt III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Thor's Hammer (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Bio Spells; l=4
			if ($bmlevel >= 6) {
				if ($bmlevel < 20) {
				  $cost = 100;
					legacy_addnav(array(" $ccode2&#149; Bio I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 36) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Bio II (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 54) {
				  $cost = 225;
					legacy_addnav(array(" $ccode2&#149; Bio III (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 300;
					legacy_addnav(array(" $ccode2&#149; Toxic (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Meteo Spells; l=5
			if ($bmlevel >= 28) {
				if ($bmlevel < 44) {
				  $cost = 300;
					legacy_addnav(array(" $ccode2&#149; Meteo I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($bmlevel < 64) {
				  $cost = 450;
					legacy_addnav(array(" $ccode2&#149; Meteo II (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 600;
					legacy_addnav(array(" $ccode2&#149; Meteo III (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

?>
