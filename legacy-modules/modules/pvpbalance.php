<?php
// mod for quick fights in the wood
/*please visit dragonprime.net, I also share German translation, the name there is Nightborn*/
/*fight log copied from battle.php*/
/*
v1.01 added a cap as a setting
v1.02 moved it to pvpmodify targets with a text :) much better, no more changes to core pvp.php
v1.03 removed the unnecessary sql queries and also a major bug ... the location "real one" is not grabbable from here... I can only block, not notify
v1.04 summarized the notification who is sleeping here but not attackable...to make it easier and not have dozens of lines when many people are here.
*/

function pvpbalance_getmoduleinfo(){
	$info = array(
		"name"=>"PvP Balancing based on DKs",
		"version"=>"1.04",
		"author"=>"`2Oliver Brendel`0, idea from XChrisX",
		"category"=>"PVP",
		"download"=>"http://dragonprime.net/dls/pvpbalance.zip",
		 "settings"=>array(
							"PvP Balance - Preferences, title",
							"adjustment"=>"1. Attacked Player can be how many Dks lower than attacker,floatrange,1,100,1|5",
							"adjustmentup"=>"2. Attacked Player can be how many Dks higher than attacker,floatrange,1,100,1|10",
							"Now if you want to have it turned on or not,note",
							"attacklower"=>"Is option 1 active?,bool|1",
							"attackhigher"=>"Is option 2 active?,bool|0",
							),

	);
	return $info;
}

function pvpbalance_install(){
	module_addhook_priority("pvpmodifytargets", 100);
	if (!is_module_active('pvpbalance')){
		debug("`4Installing PvP Balancing Module.`n");
	}else{
		debug("`4Updating PvP Balancing Module.`n");
	}
	return true;
}

function pvpbalance_uninstall(){
	debug("Uninstalling this module.`n");
	return true;
}

function pvpbalance_dohook($hookname,$args){
	global $session;
	switch ($hookname)
	{
	case "pvpmodifytargets":
		$adjust=legacy_get_module_setting("adjustment");
		$adjusthigher=legacy_get_module_setting("adjustmentup");
		$lower=legacy_get_module_setting("attacklower");
		$higher=legacy_get_module_setting("attackhigher");
		$lownames=array();
		$highnames=array();
		while (list($key,$row)=each($args)) {
			if ((legacy_num($row['dragonkills'])+legacy_num($adjust))<$session['user']['dragonkills'] && $lower ) {
				$args[$key]['invalid'] = 1;
				if ($session['user']['location']!=$row['location']) continue;
				array_push($lownames,$row['name']);
			}
			if ($row['dragonkills']>(legacy_num($session['user']['dragonkills'])+legacy_num($adjusthigher)) && $higher ) {
				$args[$key]['invalid'] = 1;
				if ($session['user']['location']!=$row['location']) continue;
				array_push($highnames,$row['name']);
				output("`4You see %s`4 sleeping here, yet you dare not to attack such a frightening foe.",$row['name']);
				output_notl("`n`0");
			}
		}
		if (count($lownames)>0) {
			$out=implode("`4,",$lownames);
			if (count($lownames)==1) $count=legacy_translate_inline("a young foe");
				else $count=legacy_translate_inline("young foes");
			output("`4You see %s`4 sleeping here, yet you dare not to attack such %s.",$out,$count);
			output_notl("`n`0");
		}
		if (count($highnames)>0) {
			$out=implode("`4,",$highnames);
			if (count($highnames)==1) $count=legacy_translate_inline("a frightening foe");
				else $count=legacy_translate_inline("frightening foes");
			output("`4You see %s`4 sleeping here, yet you dare not to attack such %s.",$out,$count);
			output_notl("`n`0");
		}		
	break;
	}
	return $args;
}

function pvpbalance_run(){
}


?>