<?php
function dkspent_sitepoints_getmoduleinfo(){
	$info = array(
		"name"=>"Site points for dragonpoints",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - Updated by Kendaer",
		"version"=>"20060103",
		"category"=>"Dragonpoint Spending",
		"download"=>"http://dragonprime.net/users/sixf00t4/dkspent_sitepoints.zip",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
		"settings"=>array(
			"DK Points - Site Points Settings,title",
			"dkpoints"=>"How many dragonpoints does it cost to get sitepoints?-<i>Requires Save Points Module</i>,int|1",            
			"sitepnts"=>"How many site points do they get?,int|5",
		), 
	);
	return $info;
}

function dkspent_sitepoints_install(){
	module_addhook_priority("header-newday", 100);
	module_addhook_priority("dkpointlabels", 100);
	module_addhook("pdkpointrecalc");
	module_addhook("dkpointspentreset");
	return true;
}
function dkspent_sitepoints_uninstall(){
	return true;
}

function dkspent_sitepoints_dohook($hookname,$args){
	global $session;
	$dp = count($session['user']['dragonpoints']);
	$dksunspent = legacy_num($session['user']['dragonkills']) - legacy_num($dp);
	switch($hookname){
	case "pdkpointrecalc":
		global $pdks;
		// We need to make sure that the points allocated here are a
		// whole amount of the real cost.
		$count = $pdks['spnt'];
		$diff = legacy_num($count) % legacy_num(legacy_get_module_setting("dkpoints"));
		$pdks['spnt'] = legacy_num($pdks['spnt']) - legacy_num( $diff);
		break;
		case "dkpointlabels":
			$dpoints =legacy_get_module_setting("sitepnts");
		$cost = legacy_get_module_setting("dkpoints");
		$save = 0;
		if(is_module_active("dkspent_savepoints")){
			$save = legacy_get_module_pref("saved", "dkspent_savepoints");
		}
		$args['desc']['spnt'] =
			array("Site Points + %s (%s dkpoints)",$dpoints, $cost);
		if (legacy_num($save) + 1 >= $cost) {
			$args['buy']['spnt'] = 1;
		} else {
			$args['buy']['spnt'] = 0;
		}
		break;
	case "dkpointspentreset":
		reset($session['user']['dragonpoints']);
		$count = 0;
		foreach($session['user']['dragonpoints'] as $key=>$type) {
			if ($type == 'spnt') $count++;
		}
		$count = floor(legacy_num($count) / legacy_num(legacy_get_module_setting("dkpoints")));
		$count = legacy_num($count) * legacy_num( legacy_num(legacy_get_module_setting("sitepnts")));
		$session['user']['donation'] = legacy_num($session['user']['donation']) - legacy_num( $count);
		// NOTE; this could result in someone going negative on their available
		// donation points.  Hopefully all the donation modules handle this
		// correctly.
		// Otherwise the heidi code for the orange candle would effectively
		// give infinite donation points :/
		break;
	case "header-newday":
		$dk = httpget('dk');
		$pdk = httpget('pdk');
		if ($pdk == 1) {
			global $pdks;
			$count = $pdks['spnt'];
			$count = legacy_num($count) * legacy_num( legacy_num(legacy_get_module_setting("sitepnts")));
			$session['user']['donation'] == $count;
		} elseif ($dk == "spnt") {
			$savepoints = 0;
			if(is_module_active("dkspent_savepoints")) {
				$savepoints = legacy_get_module_pref("saved","dkspent_savepoints");
			}
			$savepoints++; // add in the current point;
			$savepoints = legacy_num($savepoints) - legacy_num( legacy_num(legacy_get_module_setting("dkpoints"))); // subtract cost
			if(is_module_active("dkspent_savepoints")) {
				legacy_set_module_pref("saved","dkspent_savepoints");
			}
			// Now spend it and convert the existing saved points
			$session['user']['donation'] = legacy_num($session['user']['donation']) + legacy_num( legacy_num(legacy_get_module_setting("sitepnts")));
			$count = legacy_num(legacy_get_module_setting("dkpoints")) - 1;
			reset($session['user']['dragonpoints']);
			foreach($session['user']['dragonpoints'] as $key=>$type) {
				if (!$count) break;
				if ($type == "sv") {
					$session['user']['dragonpoints'][$key] = "spnt";
					$count--;
				}
			}
		}
		break;
	}
	return $args;
}
?>
