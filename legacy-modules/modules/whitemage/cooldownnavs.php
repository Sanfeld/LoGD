<?php
			$script = $args['script'];
			$wmlevel = legacy_get_module_pref("wmlevel");
			$colorarray = array(1=>"`@",2=>"`2",3=>"`^",4=>"`6",5=>"`q",6=>"`Q",7=>"`$",8=>"`4",9=>"`%",10=>"`5",11=>"`5",12=>"`5",13=>"`5",14=>"`5",15=>"`5");

			legacy_addnav(array("$ccode$name (Cooldown: %s%s $ccode"."Rds)`0",$colorarray[$cooldown],$cooldown),"");

//Cure Spells; l=1
			if ($wmlevel < 14) {
			  $cost = 50;
				legacy_addnav(array(" $ccode2&#149; Cure I (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($wmlevel < 30) {
			  $cost = 75;
				legacy_addnav(array(" $ccode2&#149; Cure II (`\$%s$ccode2)`0",$cost),"", true);
			}
			elseif ($wmlevel < 50) {
			  $cost = 125;
				legacy_addnav(array(" $ccode2&#149; Cure III (`\$%s$ccode2)`0",$cost),"", true);
			}
			else {
			  $cost = 175;
				legacy_addnav(array(" $ccode2&#149; Cure IV (`\$%s$ccode2)`0",$cost),"", true);
			}


//Protect Spells; l=2
			if ($wmlevel >= 2) {
				if ($wmlevel < 20) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Protect I (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($wmlevel < 44) {
				  $cost = 150;
					legacy_addnav(array(" $ccode2&#149; Protect II (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 225;
					legacy_addnav(array(" $ccode2&#149; Protect III (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Inner Fire Spells; l=3
			if ($wmlevel >= 4) {
				if ($wmlevel < 18) {
				  $cost = 75;
					legacy_addnav(array(" $ccode2&#149; Inner Spark (`\$%s$ccode2)`0",$cost),"", true);
				}
				elseif ($wmlevel < 34) {
				  $cost = 125;
					legacy_addnav(array(" $ccode2&#149; Inner Fire (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Inner Flame (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Regen Spells; l=4
			if ($wmlevel >= 6) {
				if ($wmlevel < 32) {
				  $cost = 100;
					legacy_addnav(array(" $ccode2&#149; Regen I (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 200;
					legacy_addnav(array(" $ccode2&#149; Regen II (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Shrink Spells; l=5
			if ($wmlevel >= 16) {
				if ($wmlevel < 36) {
				  $cost = 175;
					legacy_addnav(array(" $ccode2&#149; Shrink (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Mini (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Reflect Spells; l=6
			if ($wmlevel >= 28) {
				if ($wmlevel < 48) {
				  $cost = 250;
					legacy_addnav(array(" $ccode2&#149; Reflect I (`\$%s$ccode2)`0",$cost),"", true);
				}
				else {
				  $cost = 350;
					legacy_addnav(array(" $ccode2&#149; Reflect II (`\$%s$ccode2)`0",$cost),"", true);
				}
			}

//Renew; l=7
			if ($wmlevel >= 52) {
				  $cost = 450;
					legacy_addnav(array(" $ccode2&#149; Renew (`\$%s$ccode2)`0",$cost),"", true);
			}

//Holy; l=8
			if ($wmlevel >= 64) {
				  $cost = 650;
					legacy_addnav(array(" $ccode2&#149; Holy (`\$%s$ccode2)`0",$cost),"", true);
			}

?>
