<?php
function drinks_run_private(){
	require_once("modules/drinks/misc_functions.php");
	require_once("lib/partner.php");

	global $session;
	$partner = get_partner();
	$act = httpget('act');
	if ($act=="editor"){
		drinks_editor();
	}elseif ($act=="buy"){
		$texts = drinks_gettexts();
		$drinktext = modulehook("drinks-text",$texts);
	
		tlschema($drinktext['schemas']['title']);
		page_header("The Bar");
		//page_header($drinktext['title']);
		legacy_rawoutput("<span style='color: #9900FF'>");
		output_notl("`c`b");
		output($drinktext['title']);
		output_notl("`b`c");
		tlschema();
		$drunk = legacy_get_module_pref("drunkeness");
		$end = ".";
		if ($drunk > legacy_get_module_setting("maxdrunk"))
			$end = ",";
		tlschema($drinktext['schemas']['demand']);
		$drinktext['demand'] = legacy_translate_inline($drinktext['demand']);
		tlschema();
		output_notl("%s$end", $drinktext['demand']);
		$drunk = legacy_get_module_pref("drunkeness");
		if ($drunk > legacy_get_module_setting("maxdrunk")) {
			tlschema($drinktext['schemas']['toodrunk']);
			output($drinktext['toodrunk']);
			tlschema();
		} else {
			$sql = "SELECT * FROM " . db_prefix("drinks") . " WHERE drinkid='".httpget('id')."'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$drinkcost = legacy_num($session['user']['level']) * legacy_num($row['costperlevel']);
			if ($session['user']['gold'] >= $drinkcost) {
				$drunk = legacy_get_module_pref("drunkeness");
				$drunk = legacy_num($drunk) + legacy_num( $row['drunkeness']);
				legacy_set_module_pref("drunkeness", $drunk);
				$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $drinkcost);
				debuglog("spent $drinkcost on {$row['name']}");
				$remark = str_replace("{lover}",$partner."`0", $row['remarks']);
				if (count($drinktext['drinksubs']) > 0) {
					$keys = array_keys($drinktext['drinksubs']);
					$vals = array_values($drinktext['drinksubs']);
					$remark = preg_replace($keys, $vals, $remark);
				}
				output($remark);
				output_notl("`n`n");
				if ($row['harddrink']) {
					$drinks = legacy_get_module_pref("harddrinks");
					legacy_set_module_pref("harddrinks", legacy_num($drinks)+1);
				}
				$givehp = 0;
				$giveturn = 0;
				if ($row['hpchance']>0 || $row['turnchance']>0) {
					$tot = legacy_num($row['hpchance']) + legacy_num($row['turnchance']);
					$c = e_rand(1, $tot);
					if ($c <= $row['hpchance'] && $row['hpchance']>0)
						$givehp = 1;
					else
						$giveturn = 1;
				}
				if ($row['alwayshp']) $givehp = 1;
				if ($row['alwaysturn'])  $giveturn = 1;
				if ($giveturn) {
					$turns = e_rand($row['turnmin'], $row['turnmax']);
					$oldturns = $session['user']['turns'];
					$session['user']['turns'] = legacy_num($session['user']['turns']) + legacy_num( $turns);
					// sanity check
					if ($session['user']['turns'] < 0)
						$session['user']['turns'] = 0;

					if ($oldturns < $session['user']['turns']) {
						output("`&You feel vigorous!`n");
					} else if ($oldturns > $session['user']['turns']) {
						output("`&You feel lethargic!`n");
					}
				}
				if ($givehp) {
					$oldhp = $session['user']['hitpoints'];

					// Check for percent increase first
					if ($row['hppercent'] != 0.0) {
						$hp = round(legacy_num($session['user']['maxhitpoints']) *
								(legacy_num($row['hppercent'])/100), 0);
					} else {
						$hp = e_rand($row['hpmin'], $row['hpmax']);
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp);
					// Sanity check
					if ($session['user']['hitpoints'] < 1)
						$session['user']['hitpoints'] = 1;

					if ($oldhp < $session['user']['hitpoints']) {
						output("`&You feel healthy!`n");
					} else if ($oldhp > $session['user']['hitpoints']) {
						output("`&You feel sick!`n");
					}
				}
				$buff = array();
				$buff['name'] = $row['buffname'];
				$buff['rounds'] = $row['buffrounds'];
				if ($row['buffwearoff'])
					$buff['wearoff'] = $row['buffwearoff'];
				if ($row['buffatkmod'])
					$buff['atkmod'] = $row['buffatkmod'];
				if ($row['buffdefmod'])
					$buff['defmod'] = $row['buffdefmod'];
				if ($row['buffdmgmod'])
					$buff['dmgmod'] = $row['buffdmgmod'];
				if ($row['buffdmgshield'])
					$buff['damageshield'] = $row['buffdmgshield'];
				if ($row['buffroundmsg'])
					$buff['roundmsg'] = $row['buffroundmsg'];
				if ($row['buffeffectmsg'])
					$buff['effectmsg'] = $row['buffeffectmsg'];
				if ($row['buffeffectnodmgmsg'])
					$buff['effectnodmgmsg'] = $row['buffeffectnodmgmsg'];
				if ($row['buffeffectfailmsg'])
					$buff['effectfailmsg'] = $row['buffeffectfailmsg'];
				$buff['schema'] = "module-drinks";
				apply_buff('buzz',$buff);
			} else {
				output("You don't have enough money.  How can you buy %s if you don't have any money!?!", $row['name']);
			}
		}
		legacy_rawoutput("</span>");
		if ($drinktext['return']>""){
			tlschema($drinktext['schemas']['return']);
			legacy_addnav($drinktext['return'],$drinktext['returnlink']);
			tlschema();
		}else{
			legacy_addnav("I?Return to the Inn","inn.php");
			legacy_addnav("Go back to talking to Cedrik","inn.php?op=bartender");
		}
		require_once("lib/villagenav.php");
		villagenav();
		page_footer();
	}
}
?>
