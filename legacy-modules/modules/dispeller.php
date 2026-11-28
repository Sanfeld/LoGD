<?php

/*
Thanks to Maeher and XChrisX for code to access buffs by type.
Thanks for Iori and Catscradler for code to handle field replacements.

To-do list:
-village placement code [DONE]
-code/text for having no buffs [DONE]
-allow round reduction when player can't afford full removal [DONE]
-tweak judgement formula [ONGOING]
-fill in texts [DONE?]
*/

function dispeller_getmoduleinfo() {
	$info = array(
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix",
		"category"=>"Village",
		"description"=>"Allows players to remove buffs, for a price.",
		"download"=>"",
		"name"=>"Dispeller",
		"version"=>"0.95",
		"settings"=>array(
			"city"=>"In which city should the shop appear?, location|".getsetting("villagename", LOCATION_FIELDS),
		),
	);
	return $info;
}

function dispeller_install() {
	module_addhook("village");
	return true;
}

function dispeller_uninstall() {
	return true;
}

function dispeller_dohook($hookname, $args) {
	global $session;

	$city = legacy_get_module_setting("city");
	if($hookname == "village") {
		if ($session['user']['location'] == $city) {
			tlschema($args['schemas']['tavernnav']);
			legacy_addnav($args["tavernnav"]);
			tlschema();
			legacy_addnav("Retsac the Dispeller", "runmodule.php?module=dispeller&op=enter");
		}
		else {
			if (e_rand(0,19) == 0) {
				output("`n`vYou note a sign posted in the square. It says \"`tVisit Retsac the Dispeler in %s for all your disenchantment needs! No hex too strong!`v\"`n", $city);
			}
		}
	}
	return $args;
}

function buff_calc($value){
	global $session;
	$value=preg_replace("/<([A-Za-z0-9]+)\\|([A-Za-z0-9]+)>/", "get_module_pref('\\2','\\1')", $value);
	$value=preg_replace("/<([A-Za-z0-9]+)>/", "\$session['user']['\\1']",$value);
	eval('$value='.$value.";");
	return $value;
}

function calc_rounds($value) {
	if ($value == -1) {
		$roundpoint = 5;
	}
	else {
		$roundpoint = max(floor((legacy_num($value) - 5) / 5), 0);
	}
	return $roundpoint;
}

function dispeller_run() {
	global $session;
	$op = httpget('op');
	$price = httpget('cost');
	$buff = httpget('buff');
	$amt = httpget('amt');
	$gold = ceil(legacy_num($session['user']['level']) / 3) * 13;
	$bob = 0;

	page_header("The Dispeller");
	switch($op) {
		case "strip":
			if ($price == "gem") {
				if ($session['user']['gems'] > 0) {
					output("`vRetsac takes your `%gem `vand slams his fist down on the cube. Many thin tendrils of smoke come out of it.");
					output("One grabs ahold of you, then another, and soon you're enveloped in a grey cloud. It sort of tingles.`n`n");
					output("Retsac pounds the cube again, and the smoke dissipates. \"`tAll better?`v\" he asks.");
					output("You concede that you do feel more normal. \"`tAnything else? If not, will you please leave? I'm a very busy man.`v\"");
					$session['user']['gems']--;
					strip_buff($buff);
				}
				else {
					output("`vRetsac blinks at your outstretched hand, then rolls his eyes.");
					output("\"`tHaven't got any gems, eh? I can't compete if I don't charge, you know.`v\"`n`n");
					output("Embarrassed, you hang your head, your cheeks flushing with shame.");
				}
			}
			else {
				if ($session['user']['gold'] >= $price) {
					output("`vRetsac takes your `^%s gold `vand slams his fist down on the cube. A few thin tendrils of smoke come out of it.", $price);
					output("They slowly entwine themselves around you, and you feel like you're wearing fog.`n`n");
					output("Retsac pounds the cube again, and the smoke dissipates.\"`tRight, so %s `tis gone. Will there be anything else?`v\"", $session['bufflist'][$buff]['name']);
					output("You ");

					$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $price);
					strip_buff($buff);
				}
				else {
					output("`v\"`t'ey now,`v\" Retsac growls, \"`tyou don't have `^%s gold`t!`v\"", $price);
					$perround = legacy_num($price)/legacy_num($session['bufflist'][$buff]['rounds']);
					$amt = floor(legacy_num($session['user']['gold']) / legacy_num($perround));
					$price = legacy_num($amt) * legacy_num($perround);
					debug("perround: $perround, amount: $amt");
					if ($amt == 0) {
						output("`vRetsac blinks in disbelief, then again in frustration. \"`tThere's nothing I can do if you're broke!`v\" he shouts.");
					}
					else {
						output("\"`tHowever, I can reduce it by %s rounds, for `^%s gold. How does that sound?`v\"", $amt, $price);
						legacy_addnav("Reduce", "runmodule.php?module=dispeller&op=reduce&buff=$buff&cost=$price&amt=$amt");
					}
				}
			}
			legacy_addnav("Return to shop", "runmodule.php?module=dispeller&op=return");
		break;

		case "reduce":
			$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $price);
			$session['bufflist'][$buff]['rounds'] = legacy_num($session['bufflist'][$buff]['rounds']) - legacy_num( $amt);
			output("`v\"`tThat's the best I could do for that amount,\" `vRetsac says. \"`tNext time bring more money!`v\"");
			legacy_addnav("Return to shop", "runmodule.php?module=dispeller&op=return");
		break;

		case "enter":
			output("`c`b`^Retsac the Dispeller`b`c`n");
			output("`vA sign outside the door proclaims, in large, bright letters, \"`tTired? Ill? Cursed? Retsac the Dispeller can remedy that!`v\"");
			output("You enter the homely shop and look around. The furniture is worn and miscellaneous personal objects are strewn about.");
			output("Cheaply-made signs are stacked on a small table, and what appears to be a wizard's hat hangs upside-down from the ceiling.");
			output("You have to wonder how effective Retsac's treatment is, if he's operating out of his home, as it seems.`n`n");
			output("A door opens and a young man with a scraggly beard walks out, carrying another sign, this one freshly painted.");
			output("He sees you staring and blinks apologetically. \"`tOh, sorry`v\", he says. \"`tJust making a sign, please wait....`v\"`n`n");
			output("Placing the new sign on top of the stack on the table, he sighs and bemoans the difficulties of this competitive world.");
			output("`v\"`tYou've got to advertise if you want to stay ahead of the others,`v\" he explains.`n`n");
			output("You know of no other shop providing this service, and wonder who he is competing with.`n`n");
			output("Retsac digs through a pile of junk under the table until he locates a slightly chipped granite cube, which he sets beside the signs.");
			output("He rests his hand on it and says, \"`tAlright, let's have a look at you.`v\"`n`n");

		case "return":// Yes, we fell through deliberately. Entry text only for enter, navs and buff descriptions for enter AND return/no op.
			/* The buffless need not apply. */			
			if (count($session['bufflist']) == 0) {
				output("`vRetsac squints at you intently. \"`tYou don't need my services,`v\" he declares.");
				output("\"`tNow please leave, I have very important work to do.`v\"`n`n");
				output("As you turn to leave, you see him correcting a misspelled sign.");
			}
		default:// Still falling.
			addnavheader("Remove");
			foreach ($session['bufflist'] as $name => $buff) {
				$rounds = buff_calc($session['bufflist'][$name]['rounds']);
				$cost = legacy_num($rounds) * legacy_num($gold);

				/* For simplicity's sake, I'm currently assuming that buffs with either expireafterfight
				or survivenewday set will have 1 for the value and also that they won't coexist,
				though that's trusting others' mad logic skillz too much for my taste. */
				if (array_key_exists("expireafterfight", $buff)) {
					$cost = 0;
				}
				if (array_key_exists("survivenewday", $buff)) {
					$cost = legacy_num($cost) * legacy_num( 1.025);
				}

				/* To prevent unnamed buffs making unnamed navs: */
				if (!$session['bufflist'][$name]['name']) {
					$buffname = "`7Unknown";
				
				}
				else {
					$buffname = $session['bufflist'][$name]['name'];
				}
				legacy_blocknav("runmodule.php?module=dispeller&op=strip&buff=backup&cost=gem");
				legacy_blocknav("runmodule.php?module=dispeller&op=strip&buff=elitehindrance&cost=gem");
				legacy_blocknav("runmodule.php?module=dispeller&op=strip&buff=clanbuff2&cost=$cost");
				legacy_blocknav("runmodule.php?module=dispeller&op=strip&buff=clanbuff3&cost=$cost");
				legacy_blocknav("runmodule.php?module=dispeller&op=strip&buff=marriage-married&cost=$cost");

				/* Generation of navs and related outputs. */
				if ($bob == 0) {
					output("`vRetsac's fingers move across the cube's surface, presumably tracing arcane patterns.");
					$bob++;
				}
				else {
					if ($buffname != "`7Unknown"){
					output("His fingers continue to move, sometimes slowly, sometimes quickly.");
					}else {}
				}

				if ($rounds > 0) {
					legacy_addnav(array("%s", $buffname), "runmodule.php?module=dispeller&op=strip&buff=$name&cost=$cost");
					if ($cost == 0) {// If expireafterfight buff somehow still exists...
						output("`v\"`tOh!`v\" he says, \"`tI'll remove %s `tfor free, since it seems you shouldn't still have it! It", $buffname);
					}
					else {
						if ($buffname != "`7Unknown"){
						output("`vHe says, \"`tThe %s `tbuff will cost a mere `^%s gold `tto remove, and", $buffname, $cost);
						} else {}
						
					}
				}
				else {
					legacy_addnav(array("%s", $buffname), "runmodule.php?module=dispeller&op=strip&buff=$name&cost=gem");
					if ($buffname != "`7Unknown") {
					output("`v\"`tThe %s `tbuff is really strong and will cost `%a gem `tto remove, and", $buffname);
					} else {}
				}
				$assess = 0;// In case nothing below modifies it... it should default to 0.

				while(list($key, $val) = each($buff)) {

					/* Handle pesky <field> replacements in formulas: */
					if (strpos($val, '<') || strpos($val, '>')) {
						$val = buff_calc($val);
					}
					debug("key: $key, val: $val");

					switch($key) {
						case "minioncount":// Can be good or bad, for player or badguy... harder to assess than stat multipliers, too.
							$minions = $session['bufflist'][$name]['minioncount'];
							if ($session['bufflist'][$name]['minbadguydamage'] < 0) {// Heals badguy.
								$assess = legacy_num($assess) - legacy_num( round((legacy_num($minions) * legacy_num($session['bufflist'][$name]['maxgoodguydamage'])) / legacy_num($session['user']['level'])) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($session['bufflist'][$name]['maxbadguydamage'] > 0) {// Harms badguy.
								$assess = legacy_num($assess) + legacy_num( round((legacy_num($minions) * legacy_num($session['bufflist'][$name]['maxbadguydamage'])) / legacy_num($session['user']['level'])) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($session['bufflist'][$name]['mingoodguydamage'] < 0) {// Heals goodguy.
								$assess = legacy_num($assess) - legacy_num( round((legacy_num($minions) * legacy_num($session['bufflist'][$name]['maxgoodguydamage'])) / ceil(legacy_num($session['user']['level']) / 2)) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($session['bufflist'][$name]['maxgoodguydamage'] > 0) {// Harms goodguy.
								$assess = legacy_num($assess) - legacy_num( round((legacy_num($minions) * legacy_num($session['bufflist'][$name]['maxgoodguydamage'])) / legacy_num($session['user']['level'])) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
						break;

						case "badguydmgmod": case "badguydefmod": case "badguyatkmod":// Under 1: greatly hinders badguy, over 1: helps it.
							if ($val < 1) {
								$assess = legacy_num($assess) + legacy_num( max(1, floor((legacy_num($val) - 1) / 0.25)) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($val > 1) {
								$assess = legacy_num($assess) - legacy_num( round((1 - legacy_num($val)) * 10) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
						break;

						case "dmgmod": case "defmod": case "atkmod":// Over 1: helps player, under 1: greatly hinders.
							if ($val > 1) {
								$assess = legacy_num($assess) + legacy_num( max(1, floor((legacy_num($val) - 1) / 0.25)) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($val < 1) {
								$assess = legacy_num($assess) - legacy_num( round((1 - legacy_num($val)) * 10) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
						break;

						case "regen":// Negative regen damages the player.
							if ($val > 0) {
								$assess = legacy_num($assess) + legacy_num( round(legacy_num($val) / legacy_num($session['user']['level'])) * legacy_num($session['bufflist'][$name]['rounds']));
							}
							elseif ($val < 0) {
								$assess = legacy_num($assess) - legacy_num( round(legacy_num($val) / legacy_num($session['user']['level'])) * legacy_num($session['bufflist'][$name]['rounds']));
							}
						break;

						case "damageshield":// This is only good, even with negative values.
							if ($val != 0) {
								$assess = legacy_num($assess) + legacy_num( max(1, round(legacy_num($val) / 5)) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
						break;

						case "lifetap":
							if ($val <= -1) {// One hundred percent or better damage absorption - i.e., invincibility.
								$assess = legacy_num($assess) + legacy_num( 20 + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($val < 0) {
								$assess = legacy_num($assess) + legacy_num( max(1, abs(legacy_num($val) * 20)) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
							elseif ($val > 0) {
								$assess = legacy_num($assess) + legacy_num( max(1, legacy_num($val) * 10) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])));
							}
						break;

						case "invulnerable":// Ultimate buff flag, hard to top...
							if ($val != 0) {
								$assess = legacy_num($assess) + legacy_num( round(legacy_num($session['bufflist'][$name]['rounds']) * 2.5));
							}
						break;

						case (strpos($key, 'tempstat-')):// Captures all tempstats, none of which are modifiers. The hyphen excludes 'tempstats_calculated'.
							if ($val > 0) {
								$assess = legacy_num($assess) + legacy_num( min(legacy_num($val) + legacy_num(calc_rounds($session['bufflist'][$name]['rounds'])), 20));
							}
						break;
					}

					/* Begin processing assessments for judgement, based on sum of $assess. */
					if ($assess > 20) {
							$judge = "`b`#amazing`b`t!";
					}
					elseif ($assess > 5) {
						$judge = "`#pretty good`t.";
					}
					elseif ($assess > 0) {
						$judge = "`^beneficial`t.";
					}
					elseif ($assess == 0) {
						$judge = "`7nothing special`t.";
					}
					elseif ($assess < -20) {
						$judge = "`b`Qterrible`b`t!";
					}
					elseif ($assess < -5) {
						$judge = "`\$rather nasty`t.";
					}
					elseif ($assess < 0) {
						$judge = "`4harmful`t.";
					}

					/* Different messages for race, specialty, and mount buffs. */
					if (strpos($session['bufflist'][$name]['schema'], 'race')) {
						$judge = legacy_translate("`tthe power of your race`t. I can suppress it, but it'll probably come back in a day or so.");
					}
					elseif (strpos($session['bufflist'][$name]['schema'], 'specialty')) {
						$judge = legacy_translate("`tself-effected`t. Did you do this yourself?");
					}
					elseif ($session['bufflist'][$name]['schema'] == 'mounts') {
						$judge = legacy_translate("`tyour mount`t. You could just sell it, if you want to be rid of it.");
					}
				}
				debug("assess: $assess, judge: $judge, name: $name");
				if ($buffname != "`7Unknown") {
				output("appears to be %s`v\"", $judge);
				output_notl("`n`n");
				} else {}
				
			}
		break;//Just to see the end of the switch() in my nesting ;)
	}

	addnavheader("Never mind");
	villagenav();

	page_footer();
}

?>