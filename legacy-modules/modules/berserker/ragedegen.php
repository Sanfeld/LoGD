<?php
				$rounds = $args['rounds'];
				$cooldown = legacy_get_module_pref("cooldown");
				$berserktimer = legacy_get_module_pref("berserktimer");
				$berserklevel = legacy_get_module_pref("berserklevel");
				if ($cooldown > 0) {
					$cooldown= legacy_num($cooldown) - legacy_num($rounds);
					if ($cooldown < 0)
						$cooldown = 0;		
					legacy_set_module_pref("cooldown",$cooldown);
				}
				if ($berserktimer > 0) {
					$berserktimer= legacy_num($berserktimer) - legacy_num($rounds);
					if ($berserktimer < 0)
						$berserktimer = 0;		
					legacy_set_module_pref("berserktimer",$berserktimer);
				}
				if ($berserktimer == 0 && $berserklevel > 0) {
					switch($berserklevel) {
						case 1:
							$mod = .5;
							$buffrounds = 10;
							break;
						case 2:
							$mod = .6;
							$buffrounds = 9;
							break;
						case 3:
							$mod = .7;
							$buffrounds = 8;
							break;
						case 3:
							$mod = .8;
							$buffrounds = 7;
							break;
						case 3:
							$mod = .9;
							$buffrounds = 5;
							break;
					}
					legacy_set_module_pref("berserklevel",0);
					apply_buff('bs1b', array(
						"name"=>"`\$Over-Exertion`0",
						"startmsg"=>"`\$As your rage fades, you feel very tired!`0",
						"roundmsg"=>"`\$You are so exhausted you can barely move!`0",
						"wearoff"=>$ccode."Your exhaustion passes finally`0",
						"atkmod"=>$mod,
						"defmod"=>$mod,
						"rounds"=>$buffrounds,
						"survivenewday"=>1,
						"schema"=>"module-specialtyberserk"
					));
				}
				$bslevel = legacy_get_module_pref("bslevel");
				if ($bslevel >= 8) {
					$degen = $args['degen'];
					if ($bslevel < 20) {
						$degen = legacy_num($degen) * legacy_num( .9);
					}
					elseif ($bslevel < 34) {
						$degen = legacy_num($degen) * legacy_num( .8);
					}
					elseif ($bslevel < 52) {
						$degen = legacy_num($degen) * legacy_num( .7);
					}
					else {
						$degen = legacy_num($degen) * legacy_num( .6);
					}
					$args['degen']=$degen;
				}

?>