<?php
			$script = $args['script'];
			$ragelevel = legacy_get_module_pref("ragelevel");
			$ragepower = legacy_get_module_pref("ragepower");
			$maxpower = legacy_num(legacy_get_module_setting("max"))/100;
			$percent = floor(legacy_num($ragepower)/legacy_num($maxpower));
			legacy_addnav(array("$ccode$name (`@%s%% Rage"."$ccode)`0",$percent),"");
			legacy_addnav("$ccode"."Cooldown: `#Ready to Act`0","");
//Yelling Powers; l=1
			if ($ragelevel < 16) {
				$percent2 = floor(10/legacy_num($maxpower));
				legacy_addnav(array(" $ccode&#149; Yell (`@%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=1", true);
			}
			elseif ($ragelevel < 32) {
				$percent2 = floor(15/legacy_num($maxpower));
				legacy_addnav(array(" $ccode&#149; Shout (`@%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=2", true);
			}
			elseif ($ragelevel < 56) {
				$percent2 = floor(20/legacy_num($maxpower));
				legacy_addnav(array(" $ccode&#149; Scream (`@%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=3", true);
			}
			else {
				$percent2 = floor(25/legacy_num($maxpower));
				legacy_addnav(array(" $ccode&#149; Battlecry (`@%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=4", true);
			}

?>