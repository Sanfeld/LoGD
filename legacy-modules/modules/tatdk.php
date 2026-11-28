<?php
function tatdk_getmoduleinfo() {
	$info = array(
		"name"=>"Tattoo DK Rewards",
		"version"=>"1.1",
		"author"=>"Iori, with improvement help from kickme",
		"category"=>"Village",
		"download"=>"www.dragonprime.net",
		"requires"=>array(
			"petra"=>"1.3|by Shannon Brown and dying",
		),
		"settings"=>array(
			"Tattoo DK Rewards - Misc Settings,title",
			"reqtatnumber"=>"Required number of tattoos before rewards can be given,int|1",
			"boolreqtattoo"=>"Does rewards trigger only when player has a certain tattoo?,bool|0",
			"reqtattoo"=>"If a tattoo is required for rewards, what is its non-coloured name?,text|dragon",
			"Tattoo DK Rewards - Charm Settings,title",
			"givecharm"=>"Does tattoos give extra charm upon DK?,bool|1",
			"maxcharm"=>"Maximum extra charm that can be rewarded at one time,int|15",
			"reqdkcharm"=>"Required DK before charm rewards are given,int|0",
			"charmmult"=>"Multiplier for charm reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*charm multiplier),note",
			"Tattoo DK Rewards - Gem Settings,title",
			"givegem"=>"Does tattoos give extra gems upon DK?,bool|0",
			"maxgem"=>"Maximum extra gems that can be rewarded at one time,int|15",
			"reqdkgem"=>"Required DK before gem rewards are given,int|0",
			"gemmult"=>"Multiplier for gem reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*gem multiplier),note",
			"Tattoo DK Rewards - Gold Settings,title",
			"givegold"=>"Does tattoos give extra gold upon DK?,bool|0",
			"maxgold"=>"Maxumum extra gold that can be rewarded at one time,int|1500",
			"reqdkgold"=>"Required DK before gold rewards are given,int|0",
			"goldmult"=>"Multiplier for gold reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*gold multiplier),note",
			"goldmult2"=>"further multiplier for gold reward,int|100",
		),
		"prefs"=>array(
			"Tattoo DK Rewards User Preferences,title",
			"charmgiven"=>"Total number of charm received from DK charm rewards,int|0",
			"gemsgiven"=>"Total number of gems received from DK gem rewards,int|0",
			"goldgiven"=>"Total amount of gold received from DK gold rewards,int|0",
		)
	);
	return $info;
}

function tatdk_install(){
	module_addhook("newday");
	module_addhook("dragonkill");

	return true;
}

function tatdk_uninstall(){
	return true;
}

function tatdk_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "dragonkill":
		$dk = $session['user']['dragonkills'];
		$tatnumber = legacy_get_module_pref('tatnumber','petra');
		$reqtatnumber = legacy_get_module_setting('reqtatnumber');
		$tats = unserialize(legacy_get_module_pref('tatname','petra'));
		debug($tats);
		$reqtattoo = legacy_get_module_setting('reqtattoo');
		if ((legacy_get_module_setting('boolreqtattoo') == 1 && isset($tats[$reqtattoo])) || (legacy_get_module_setting('boolreqtattoo') == 0)) {
			if ($dk >= legacy_get_module_setting('reqdkcharm') && $tatnumber >= $reqtatnumber && legacy_get_module_setting('givecharm') == 1) {
				$maxcharm = legacy_get_module_setting('maxcharm');
				$charm = ceil(e_rand(0,$tatnumber) * legacy_num(legacy_get_module_setting('charmmult')));
				$charmgiven = legacy_get_module_pref('charmgiven');
				if ($charm <= $maxcharm && $charm != 0) {
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm);
					legacy_set_module_pref('charmgiven',legacy_num($charmgiven)+legacy_num($charm));
					output("`n`#Due to your tattoos, you gain an additional `%$charm`& charm`#!`0`n");
					debuglog("Gained $charm extra charm due to tattoos upon DK.");
				}elseif ($charm > $maxcharm && $maxcharm != 0) {
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $maxcharm);
					legacy_set_module_pref('charmgiven',legacy_num($charmgiven)+legacy_num($maxcharm));
					output("`n`#Due to your tattoos, you gain an additional `%$maxcharm `&charm`#!`0`n");
					debuglog("Gained $maxcharm extra charm due to tattoos upon DK.");
				}
			}
			if ($dk >= legacy_get_module_setting('reqdkgem') && $tatnumber >= $reqtatnumber && legacy_get_module_setting('givegem') == 1) {
				$maxgem = legacy_get_module_setting('maxgem');
				$gem = ceil(e_rand(0,$tatnumber) * legacy_num(legacy_get_module_setting('gemmult')));
				$gemsgiven = legacy_get_module_pref('gemsgiven');
				if ($gem <= $maxgem && $gem != 0) {
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem);
					legacy_set_module_pref('gemsgiven',legacy_num($gemsgiven)+legacy_num($gem));
					output("`n`^Due to your tattoos, you gain an additional `%$gem `5gems`^!`0`n");
					debuglog("Gained $gem extra gems due to tattoos upon DK.");
				}elseif ($gem > $maxgem && $maxgem != 0) {
					$session['user']['gem'] = legacy_num($session['user']['gem']) + legacy_num( $maxgem);
					legacy_set_module_pref('gemsgiven',legacy_num($gemsgiven)+legacy_num($maxgem));
					output("`n`^Due to your tattoos, you gain an additional `%$maxgem `5gems`^!`0`n");
					debuglog("Gained $maxgem extra gems due to tattoos upon DK.");
				}
			}
		}		
		break;

	case "newday":
		$dk = $session['user']['dragonkills'];
		$tatnumber = legacy_get_module_pref('tatnumber','petra');
		$tats = unserialize(legacy_get_module_pref('tatname','petra'));
		$reqtatnumber = legacy_get_module_setting('reqtatnumber');
		$reqtattoo = legacy_get_module_setting('reqtattoo');
		if ((legacy_get_module_setting('boolreqtattoo') == 1 && isset($tats[$reqtattoo])) || (legacy_get_module_setting('boolreqtattoo') == 0)) {
			if ($dk >= legacy_get_module_setting('reqdkgold') && $tatnumber >= $reqtatnumber && legacy_get_module_setting('givegold') == 1 && $session['user']['age'] == 1) {
				$maxgold = legacy_get_module_setting('maxgold');
				$goldmult = legacy_get_module_setting('goldmult');
				$goldmult2 = legacy_get_module_setting('goldmult2');
				$gold = ceil(e_rand(0,$tatnumber) * legacy_num($goldmult) * legacy_num($goldmult2));
				$goldgiven = legacy_get_module_pref('goldgiven');
				if ($gold <= $maxgold && $gold != 0) {
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
					legacy_set_module_pref('goldgiven',legacy_num($goldgiven)+legacy_num($gold));
					output("`n`@Due to your tattoos, you gain an additional `%$gold `^gold`@!`0`n");
					debuglog("Gained $gold extra gold due to tattoos upon DK.");
				}elseif ($gold > $maxgold && $maxgold != 0) {
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $maxgold);
					legacy_set_module_pref('goldgiven',legacy_num($goldgiven)+legacy_num($maxgold));
					output("`n`@Due to your tattoos, you gain an additional `%$maxgold `^gold`@!`0`n");
					debuglog("Gained $maxgold extra gold due to tattoos upon DK.");
				}
			}		
		}
		break;
	}	
	return $args;
}

function tatdk_run() {
	}
?>