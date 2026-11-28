<?php
			$script = $args['script'];
			$ragelevel = legacy_get_module_pref("ragelevel");
			$ragepower = legacy_get_module_pref("ragepower");
			$maxpower = legacy_num(legacy_get_module_setting("max"))/100;
			$percent = floor(legacy_num($ragepower)/legacy_num($maxpower));
			$colorarray = array(1=>"`@",2=>"`2",3=>"`^",4=>"`6",5=>"`q",6=>"`Q",7=>"`$",8=>"`4",9=>"`%",10=>"`5");
			legacy_addnav(array("$ccode$name (`@%s%% Rage"."$ccode)`0",$percent),"");
			legacy_addnav(array("$ccode" . "Cooldown: %s%s $ccode"."Rounds`0",$colorarray[$cooldown],$cooldown),"");
//Yelling Powers; l=1
			if ($ragelevel < 16) {
				$percent2 = floor(10/legacy_num($maxpower));
				legacy_addnav(array(" $ccode2&#149; Yell (`@%s%%$ccode2)`0",$percent2),"", true);
			}
			elseif ($ragelevel < 32) {
				$percent2 = floor(15/legacy_num($maxpower));
				legacy_addnav(array(" $ccode2&#149; Shout (`@%s%%$ccode2)`0",$percent2),"", true);
			}
			elseif ($ragelevel < 56) {
				$percent2 = floor(20/legacy_num($maxpower));
				legacy_addnav(array(" $ccode2&#149; Scream (`@%s%%$ccode2)`0",$percent2),"", true);
			}
			else {
				$percent2 = floor(25/legacy_num($maxpower));
				legacy_addnav(array(" $ccode2&#149; Battlecry (`@%s%%$ccode2)`0",$percent2),"", true);
			}

?>