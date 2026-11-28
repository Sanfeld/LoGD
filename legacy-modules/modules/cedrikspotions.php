<?php

//Converted to a module by Zach Lawson, with the addition of settings

/*
Version History:
Version 1.0 - Original public release
Version 2.0 - Added a feature that allows the cost of the potions to vary by day
Version 2.1 - Fixed some broken stuff
Version 2.2 - Really fixed it this time
Version 2.3 - fixed random cost.
*/

function cedrikspotions_getmoduleinfo(){
	$info = array(
		"name"=>"Cedrik's Potion Shop",
		"version"=>"2.6",
		"author"=>"Eric Stevens<br>Modifications by: Chris Vorndran",
		"category"=>"Inn",
		"download"=>"core_module",
		"settings"=>array(
			"Cedrik's Potion Shop - Potion Availability,title",
			"ischarm"=>"Is Charm potion available,bool|1",
			"ismax"=>"Is Vitality potion available,bool|1",
			"istemp"=>"Is Health potion available,bool|1",
			"isforget"=>"Is Forgetfulness potion available,bool|1",
			"istrans"=>"Is Transmutation potion available,bool|1",
			"Cedrik's Potion Shop - Costs,title",
			"charmcost"=>"Cost for Charm Potion,range,1,10,1|2",
			"maxcost"=>"Cost for Vitality Potion,range,1,10,1|2",
			"tempcost"=>"Cost for Health Potion,range,1,10,1|2",
			"forgcost"=>"Cost for Forgetfulness Potion,range,1,10,1|2",
			"transcost"=>"Cost for Transmutation Potion,range,1,10,1|2",
			"random"=>"Is the cost per point of potion random,bool|0",
			"minrand"=>"Minimum cost per point of effect,range,1,9,1|2",
			"maxrand"=>"Maximum cost per point of effect,range,2,10,1|5",
			"randcost"=>"Current random cost,rang,1,10,1|2",
			"Note: Each <x> amount of gems spent will give the effect the potion.  The actual effects can vary based on configuration.,note",
			"Cedrik's Potion Shop - Effects,title",
			"transmuteturns"=>"How many turns will the transmutation sickness last?,range,1,20,1|10",
			"defmod"=>"How much is the multiplier for Transmutation Sickness (defense)?,floatrange,.1,2,.05|.75",
			"atkmod"=>"How much is the multiplier for Transmutation Sickness (attack)?,floatrange,.1,2,.05|.75",
			"survive"=>"Will transmutation sickness carry over new days?,bool|1",
			"charmgain"=>"How much charm do you get per potion,int|1",
			"vitalgain"=>"How many maxhp do you get per potion,int|1",
			"tempgain"=>"How many current hp do you get per potion,int|20",
			"carrydk"=>"Do MaxHitpoint (vitality) potions carry across DKs?,bool|1",
		),
		"prefs"=>array(
			"Cedrik's Potion Shop User Preferences,title",
			"extrahps"=>"How many extra hitpoints has the user bought?,int",
		),
	);
	return $info;
}

function cedrikspotions_install(){
	module_addhook("header-inn");
	module_addhook("newday-runonce");
	module_addhook("hprecalc");
	return true;
}

function cedrikspotions_uninstall(){
	return true;
}

function cedrikspotions_dohook($hookname,$args){
	switch($hookname){
	case "header-inn":
		$op = httpget("op");
		$act = httpget("act");
		if($op=="bartender" && $act == "") {
			tlschema("inn");
			legacy_addnav("Cedrik");
			tlschema();
			legacy_addnav("Gems","runmodule.php?module=cedrikspotions&op=gems");
		}
		break;
	case "newday-runonce":
		if (legacy_get_module_setting("random")){
			$min = legacy_get_module_setting("minrand");
			$max = legacy_get_module_setting("maxrand");
			$randcost = e_rand($min,$max);
			legacy_set_module_setting("randcost",$randcost);
		}
		break;
	case "hprecalc":
		$args['total'] = legacy_num($args['total']) - legacy_num( legacy_num(legacy_get_module_pref("extrahps")));
		if (!legacy_get_module_setting("carrydk")) {
			$args['extra'] = legacy_num($args['extra']) - legacy_num( legacy_num(legacy_get_module_pref("extrahps")));
			legacy_set_module_pref("extrahps", 0);
		}
	}
	return $args;
}

function cedrikspotions_run(){
	global $session;
	$wish = httppost('wish');
	$op = httpget("op");
	$iname = getsetting("innname", LOCATION_INN);
	tlschema("inn");
	page_header($iname);
	legacy_rawoutput("<span style='color: #9900FF'>");
	output_notl("`c`b");
	output($iname);
	output_notl("`b`c");
	tlschema();
	$mincost = 0;
	$maxcost = 0;
	$cost = 0;
	$gemcount = httppost('gemcount');
	if ($gemcount == "") {
		if(legacy_get_module_setting("random")) {
			$cost =legacy_get_module_setting("randcost");
		} else {
			if (legacy_get_module_setting("ischarm")) {
				$cm = legacy_get_module_setting("charmcost");
				if ($mincost==0 || $cm < $mincost) $mincost = $cm;
				if ($maxcost==0 || $cm > $maxcost) $maxcost = $cm;
			}
			if (legacy_get_module_setting("ismax")) {
				$cm = legacy_get_module_setting("maxcost");
				if ($mincost==0 || $cm < $mincost) $mincost = $cm;
				if ($maxcost==0 || $cm > $maxcost) $maxcost = $cm;
			}
			if (legacy_get_module_setting("istemp")) {
				$cm = legacy_get_module_setting("tempcost");
				if ($mincost==0 || $cm < $mincost) $mincost = $cm;
				if ($maxcost==0 || $cm > $maxcost) $maxcost = $cm;
			}
			if (legacy_get_module_setting("isforget")) {
				$cm = legacy_get_module_setting("forgcost");
				if ($mincost==0 || $cm < $mincost) $mincost = $cm;
				if ($maxcost==0 || $cm > $maxcost) $maxcost = $cm;
			}
			if (legacy_get_module_setting("istrans")) {
				$cm = legacy_get_module_setting("transcost");
				if ($mincost==0 || $cm < $mincost) $mincost = $cm;
				if ($maxcost==0 || $cm > $maxcost) $maxcost = $cm;
			}
			if ($mincost == $maxcost) $cost = $mincost;
		}
	}

	if (!legacy_get_module_setting("random")){
		switch ($wish){
		case 1:
			$cost = legacy_get_module_setting("charmcost");
			break;
		case 2:
			$cost = legacy_get_module_setting("maxcost");
			break;
		case 3:
			$cost = legacy_get_module_setting("tempcost");
			break;
		case 4:
			$cost = legacy_get_module_setting("forgcost");
			break;
		case 5:
			$cost = legacy_get_module_setting("transcost");
			break;
		}
	}else{
		$cost = legacy_get_module_setting("randcost");
	}

	if($op=="gems"){
		if ($gemcount==""){
			if (legacy_get_module_setting("random") || $mincost == $maxcost) {
				output("\"`%You have gems, do ya?`0\" Cedrik asks.  \"`%Well, I'll make you a magic elixir for `^ %s %s`%!`0\"",$cost, legacy_translate_inline($cost == 1?"gem" : "gems"));
			} else {
				output("\"`%You have gems, do ya?`0\" Cedrik asks.  \"`%Well, I'll make you a magic elixir for between `^%s and %s gems`%, depending on which one you want!`0\"",$mincost, $maxcost);
			}
			output("`n`nGive him how many gems?");
			$give = legacy_translate_inline("Give");
			$link = appendcount("runmodule.php?module=cedrikspotions&op=gems");
			legacy_addnav("", $link);
			legacy_rawoutput("<form action='$link' method='POST'>");
			legacy_rawoutput("<input name='gemcount' value='0'>");
			legacy_rawoutput("<input type='submit' class='button' value='$give'>");
			output("`nAnd what do you wish for?`n");
			if (legacy_get_module_setting("ischarm") == 1) {
				legacy_rawoutput("<input type='radio' name='wish' value='1' checked>");
				output("Charm");
				if ($mincost != $maxcost) {
					$cm = legacy_get_module_setting("charmcost");
					output_notl("(%s %s for %s charm)", $cm, legacy_translate_inline($cm==1?"gem":"gems"), legacy_get_module_setting("charmgain"));
				}
				output_notl("`n");
			}
			if (legacy_get_module_setting("ismax") == 1) {
				legacy_rawoutput("<input type='radio' name='wish' value='2'>");
				output("Vitality");
				if ($mincost != $maxcost) {
					$cm = legacy_get_module_setting("maxcost");
					$hm = legacy_get_module_setting("vitalgain");
					$hptype = "permanent";
					if (!legacy_get_module_setting("carrydk") ||
							(is_module_active("globalhp") &&
							 !legacy_get_module_setting("carrydk", "globalhp")))
						$hptype = "temporary";
					$hptype = legacy_translate_inline($hptype);

					output_notl("(%s %s for %s %s max %s)", $cm,
							legacy_translate_inline($cm==1?"gem":"gems"), $hm,
							$hptype,
							legacy_translate_inline($hm==1?"hitpoint":"hitpoints"));
				}
				output_notl("`n");
			}
			if (legacy_get_module_setting("istemp") == 1) {
				legacy_rawoutput("<input type='radio' name='wish' value='3'>");
				output("Health");
				if ($mincost != $maxcost) {
					$cm = legacy_get_module_setting("tempcost");
					$hm = legacy_get_module_setting("tempgain");
					output_notl("(%s %s for %s %s)", $cm, legacy_translate_inline($cm==1?"gem":"gems"), $hm, legacy_translate_inline($hm == 1? "hitpoint":"hitpoints"));
				}
				output_notl("`n");
			}
			if (legacy_get_module_setting("isforget") == 1) {
				legacy_rawoutput("<input type='radio' name='wish' value='4'>");
				output("Forgetfulness");
				if ($mincost != $maxcost) {
					$cm = legacy_get_module_setting("forgcost");
					output_notl("(%s %s)", $cm, legacy_translate_inline($cm==1?"gem":"gems"));
				}
				output_notl("`n");
			}
			if (legacy_get_module_setting("istrans") == 1) {
				legacy_rawoutput("<input type='radio' name='wish' value='5'>");
				output("Transmutation");
				if ($mincost != $maxcost) {
					$cm = legacy_get_module_setting("transcost");
					output_notl("(%s %s)", $cm, legacy_translate_inline($cm==1?"gem":"gems"));
				}
				output_notl("`n");
			}
			legacy_rawoutput("</form>");
		}else{
			$gemcount = abs((int)$gemcount);
			if ($gemcount>$session['user']['gems']){
				output("Cedrik stares at you blankly.");
				output("\"`%You don't have that many gems, `bgo get some more gems!`b`0\" he says.");
			}else{
				output("`#You place %s %s on the counter.", $gemcount, legacy_translate_inline($gemcount==1?"gem":"gems"));
				if (($wish == 4 || $wish == 5) && $gemcount > $cost) {
					output("Cedrik, feeling sorry for you, prevents you from paying for multiple doses of a potion that only needs a single dose.");
					$gemcount = $cost;
				}
				$strength = (legacy_num($gemcount)/legacy_num($cost));
				if(!is_integer($strength)){
					output("Cedrik, knowing about your fundamental misunderstanding of math, hands some of them back to you.");
					$strength = floor($strength);
					$gemcount=(legacy_num($strength) * legacy_num($cost));
				}
				if ($gemcount>0) {
					output("You drink the potion Cedrik hands you in exchange for your %s, and.....`n`n", legacy_translate_inline($gemcount==1?"gem":"gems"));
					$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gemcount);
					switch($wish){
					case 1:
						$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( (legacy_num($strength) *
								legacy_num(legacy_get_module_setting("charmgain"))));
						output("`&You feel charming!");
						output("`^(You gain %s charm %s.)",
								legacy_num($strength)*legacy_num(legacy_get_module_setting("charmgain")),
								legacy_translate_inline(legacy_num($strength) *
									legacy_num(legacy_get_module_setting("charmgain"))==1 ?
									"point" : "points"));
						$potiontype = "charm";
						break;
					case 2:
						$session['user']['maxhitpoints'] = legacy_num($session['user']['maxhitpoints']) + legacy_num(
							(legacy_num($strength)*legacy_num(legacy_get_module_setting("vitalgain"))));
						$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num(
							(legacy_num($strength)*legacy_num(legacy_get_module_setting("vitalgain"))));
						output("`&You feel vigorous!");
						$hptype = "permanently";
						if (!legacy_get_module_setting("carrydk") ||
								(is_module_active("globalhp") &&
								 !legacy_get_module_setting("carrydk", "globalhp")))
							$hptype = "temporarily";
						$hptype = legacy_translate_inline($hptype);

						output("`^(You %s gain %s max %s.)", $hptype,
								legacy_num($strength) * legacy_num(legacy_get_module_setting("vitalgain")),
								legacy_translate_inline(legacy_num($strength) *
									legacy_num(legacy_get_module_setting("vitalgain")) == 1 ?
									"hitpoint" : "hitpoints"));
						$potiontype = "vitality";
						legacy_set_module_pref("extrahps",
								legacy_num(legacy_get_module_pref("extrahps")) +
								(legacy_num($strength) * legacy_num(legacy_get_module_setting("vitalgain"))));
						break;
					case 3:
						if ($session['user']['hitpoints'] <
								$session['user']['maxhitpoints'])
							$session['user']['hitpoints'] =
								$session['user']['maxhitpoints'];
						$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num(
							(legacy_num($strength) * legacy_num(legacy_get_module_setting("tempgain"))));
						output("`&You feel healthy!");
						output("`^(You gain %s temporary %s.)",
								legacy_num($strength) * legacy_num(legacy_get_module_setting("tempgain")),
								legacy_translate_inline(legacy_num($strength) *
									legacy_num(legacy_get_module_setting("tempgain")) == 1 ?
									"hitpoint" : "hitpoints"));
						$potiontype = "health";
						break;
					case 4:
						$session['user']['specialty']="";
						output("`&You feel completely directionless in life.");
						output("You should rest and make some important decisions about your life!");
						output("`^(Your specialty has been reset.)");
						$potiontype = "forgetfulness";
						break;
					case 5:
						$session['user']['race']=RACE_UNKNOWN;
						output("`@You double over retching from the effects of transformation potion as your bones turn to gelatin!`n");
						output("`^(Your race has been reset and you will be able to chose a new one tomorrow.)");
						strip_buff('racialbenefit');
						$potiontype = "transmutation";
						if (isset($session['bufflist']['transmute'])) {
							$session['bufflist']['transmute']['rounds'] = legacy_num($session['bufflist']['transmute']['rounds']) + legacy_num( legacy_num(legacy_get_module_setting("transmuteturns")));
						} else {
							apply_buff('transmute',
								array("name"=>"`6Transmutation Sickness",
									"rounds"=>legacy_get_module_setting("transmuteturns"),
									"wearoff"=>"You stop puking your guts up.  Literally.",
									"atkmod"=>legacy_get_module_setting("atkmod"),
									"defmod"=>legacy_get_module_setting("defmod"),
									"roundmsg"=>"Bits of skin and bone reshape themselves like wax.",
									"survivenewday"=>legacy_get_module_setting("survive"),
									"newdaymessage"=>"`6Due to the effects of the Transmutation Potion, you still feel `2ill`6.",
									"schema"=>"module-cedrikspotions"
								)
							);
						}
						break;
					}
					debuglog("used $gemcount gems on $potiontype potions");
				}else{
					output("`n`nYou feel as though your gems would be better used elsewhere, not on some smelly potion.");
				}
			}
		}
		legacy_addnav("I?Return to the Inn","inn.php");
		villagenav();
	}
	legacy_rawoutput("</span>");
	page_footer();
} 
?>
