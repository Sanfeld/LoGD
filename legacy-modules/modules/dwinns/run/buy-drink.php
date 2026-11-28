<?php 
	$dwid = httpget("dwid");
	page_header("Drinking");
	
	$sql = "SELECT drinkqual, brewexp, brewname, alerounds, aleattack, aledefense FROM " . db_prefix("dwinns") . " WHERE dwid='$dwid'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	
	$drinkqual = $row['drinkqual'];
	$bexp = floor(($row['brewexp'])/1000)+1;
	$brewprice = 10 * (legacy_num($bexp) + legacy_num($drinkqual)) * legacy_num($session['user']['level']);	
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($brewprice);
	
	output("`2You drink a frosty ale and seem to win enough courage to draw your weapon and fight everything in your way.`n`n");
	
	if($row['alerounds']==0)
		$rounds=1;
	else
		$rounds = (legacy_num($row['alerounds']) * 2) * (legacy_num($bexp) + legacy_num($drinkqual));
	
	apply_buff('User Inn Ale',
		array(
			"name"=>array("`5%s",$row['brewname']),
			"rounds"=>$rounds,
			"defmod"=>((legacy_num($row['aledefense']) / 100) * (legacy_num($bexp) + legacy_num($drinkqual))) + 0.95,
			"atkmod"=>((legacy_num($row['aleattack']) / 50) * (legacy_num($bexp) + legacy_num($drinkqual))) + 0.9,
			"roundmsg"=>array("`2The %s`2 you drank gives you enough courage to take on the whole world. Attack!!!",$row['brewname']),
			"schema"=>"module-dwinns",
		)
	);
	
	$sql = "UPDATE " . db_prefix("dwinns") . " SET logdrinks=logdrinks+$brewprice, drinks=drinks-1, statdrinksprofit=statdrinksprofit+$brewprice, statdrinks=statdrinks+1 WHERE dwid='$dwid'";
	db_query($sql);
		
	$drunk = legacy_get_module_pref("drunkeness","drinks");
	if($drunk < 0 || $drunk == "")
		$drunk = 0;
	$drunk = legacy_num($drunk) + legacy_num( legacy_num(legacy_get_module_setting("aledrunk")));
	legacy_set_module_pref("drunkeness",$drunk,"drinks");
	legacy_set_module_pref("harddrinks",legacy_num(legacy_get_module_pref("harddrinks","drinks"))+1,"drinks");
	
	legacy_addnav(array("Back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
?>
