<?php 
	$dwid = httpget("dwid");
	page_header("Eating a meal");
		
	if($session['user']['hitpoints'] < $session['user']['maxhitpoints']){
		output("`2You eat a nourishing meal and replenish any lost health points.`n`n");
		$loglev = log($session['user']['level']);
		$cost = round((legacy_num($loglev) * (legacy_num($session['user']['maxhitpoints'])-legacy_num($session['user']['hitpoints']))) + (legacy_num($loglev)*10),0);
		$result=modulehook("healmultiply",array("alterpct"=>1.0));
		$cost= legacy_num($cost) * legacy_num($result['alterpct']);
		$session['user']['hitpoints']=$session['user']['maxhitpoints'];
	}else{
		output("`2You eat a nourishing meal, which gives you more energy to fight creatures.`n`n");
		
		$sql = "SELECT stars FROM " . db_prefix("dwinns") . " WHERE dwid='$dwid'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		
		$cost = (legacy_num($session['user']['level']) + legacy_num($row['stars'])) * (120 - (2 * legacy_num($row['stars'])));
		$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num( legacy_num($session['user']['level']) + legacy_num($row['stars']));
		
		$meals=legacy_get_module_pref("dwinnsmeals","dwinns");
		$meals++;
		legacy_set_module_pref("dwinnsmeals",$meals,"dwinns");
	}
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
	
	$sql = "UPDATE " . db_prefix('dwinns') . " SET logmeals=logmeals+$cost, meals=meals-1, statmealsprofit=statmealsprofit+$cost, statmeals=statmeals+1 WHERE dwid='$dwid'";
	db_query($sql);
	
	legacy_addnav(array("Back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
?>
