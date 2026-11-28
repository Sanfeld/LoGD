<?php
function turns_getmoduleinfo(){
	$info = array(
		"name"=>"Carry over turns",
		"author"=>"`%kickme`0",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=161",
		"vertxtloc"=>"http://dragonprime.net/users/kickme/",
		"settings"=>array(
			"Carry over turns - settings,title",
			"max"=>"Is the max how much turns are carried over or the total amount of turns?,enum,0,Carried over,1,Total|0",
			"amount"=>"Max amount of turns allowed?,int|200"
			),
		"prefs"=>array(
			"turns"=>"Should be zero,int|0",
			"alive"=>"Was user alive in previous day?,bool|1",
			),
		"category"=>"General",
		"version"=>"1.3.0"
		);
	return $info;
}
function turns_install(){
	module_addhook("newday-intercept");
	module_addhook_priority("newday",1);
	return true;
}
function turns_uninstall(){
	return true;
}
function turns_dohook($where,$args){
	global $session;
	if(!(legacy_get_module_setting("amount") > getsetting("turns",10)) && legacy_get_module_setting("max") == 1) return $args;
	switch($where){
		case "newday-intercept":
			if ($session['user']['alive'] == 1) {
				legacy_set_module_pref('alive',1);
				legacy_set_module_pref("turns",$session['user']['turns']);
			} else {
				legacy_set_module_pref('alive',0);
				legacy_set_module_pref("turns",0);
			}
			break;

		case "newday":
			$resu=$session['user']['resurrections'];
			if(legacy_get_module_setting("max") == 1 && $session['user']['age'] > 1){
				$turns = legacy_num($session['user']['turns']) + legacy_num(legacy_get_module_pref("turns"));
				if($turns > legacy_get_module_setting("amount")){
					$turns2 = legacy_num(legacy_get_module_setting("amount")) - legacy_num($session['user']['turns']);
					legacy_set_module_pref("turns",$turns2);
				}
				$session['user']['turns'] = legacy_num($session['user']['turns']) + legacy_num( legacy_num(legacy_get_module_pref("turns")));
				if($session['user']['turns'] >= legacy_get_module_setting("amount")) output("`@You would gain more forest fights but you all ready have to much!`0");
				elseif(legacy_get_module_pref("turns") == 0);
				else output("`@You gain `^%s`@ forest fights due to not using them yesterday!`0",legacy_get_module_pref("turns"));
				legacy_set_module_pref("turns",0);
				break;
			}elseif ($session['user']['age'] > 1) {
				$turns = legacy_get_module_pref("turns");
				if($turns > legacy_get_module_setting("amount")) $turns = legacy_get_module_setting("amount");
				$session['user']['turns'] = legacy_num($session['user']['turns']) + legacy_num( $turns);
				if($turns != 0) output("`@You gain `^%s`@ forest fights due to not using them yesterday!`0",legacy_get_module_pref("turns"));
				legacy_set_module_pref("turns",0);
			}
			$args['turnstoday'] = $session['user']['turns'];
	}
	return $args;
}
function turns_run(){}
?>