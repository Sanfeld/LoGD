<?php

				$rounds = $args['rounds'];
				$cooldown = legacy_get_module_pref("cooldown");
				$laststandtimer = legacy_get_module_pref("laststandtimer");
				$laststandlevel = legacy_get_module_pref("laststandlevel");
				if ($cooldown > 0) {
					$cooldown= legacy_num($cooldown) - legacy_num($rounds);
					if ($cooldown < 0)
						$cooldown = 0;		
					legacy_set_module_pref("cooldown",$cooldown);
				}
				if ($laststandtimer > 0) {
					$laststandtimer= legacy_num($laststandtimer) - legacy_num($rounds);
					if ($laststandtimer < 0)
						$laststandtimer = 0;		
					legacy_set_module_pref("laststandtimer",$laststandtimer);
				}
				if ($laststandtimer == 0 && $laststandlevel > 0) {
					switch($laststandlevel) {
						case 1:
							$mod = .5;
							$buffrounds = 10;
							break;
						case 2:
							$mod = .25;
							$buffrounds = 20;
							break;
						case 3:
							$mod = .1;
							$buffrounds = 30;
							break;
					}
					legacy_set_module_pref("laststandlevel",0);
					apply_buff('lg9b', array(
						"name"=>"`\$Over-Exertion`0",
						"startmsg"=>"`\$As your power fades, the price for your burst of power hits you like a truck!`0",
						"roundmsg"=>"`\$You are so exhausted you can barely move!`0",
						"wearoff"=>$ccode."Your exhaustion passes finally`0",
						"atkmod"=>$mod,
						"defmod"=>$mod,
						"rounds"=>$buffrounds,
						"survivenewday"=>1,
						"schema"=>"module-specialtylastguard"
					));
				}
				$lglevel = legacy_get_module_pref("lglevel");
				if ($lglevel >= 8) {
					$degen = $args['degen'];
					if ($lglevel < 20) {
						$degen = legacy_num($degen) * legacy_num( .9);
					}
					elseif ($lglevel < 34) {
						$degen = legacy_num($degen) * legacy_num( .8);
					}
					elseif ($lglevel < 52) {
						$degen = legacy_num($degen) * legacy_num( .7);
					}
					else {
						$degen = legacy_num($degen) * legacy_num( .6);
					}
					$args['degen']=$degen;
				}
				if (has_buff("lgaura")) {
					$cost = legacy_num($session['bufflist']['lgaura']['cost']) * legacy_num($rounds);
					$cost = round($cost,0);
					$ragepower = legacy_get_module_pref("ragepower","rage");
					$maxpower = legacy_num(legacy_get_module_setting("max","rage"))/100;
					if ($ragepower < $cost) {
						legacy_set_module_pref("auraactive",0);			
						strip_buff("lgaura");
						output($ccode."You do not have enough rage to keep your aura active!`nYour aura dissipates!`0`n");
						$ragepower = 0;
					}
					else {
						$ragepower = legacy_num($ragepower) - legacy_num( $cost);
						$percent = floor(legacy_num($cost)/legacy_num($maxpower));
						output($ccode."You expend `4%s%%$ccode rage to keep your aura active for `4%s$ccode round%s.`0`n",$percent,$rounds,($rounds==1?"":"s"));
					}
					legacy_set_module_pref("ragepower",$ragepower,"rage");
				}
?>