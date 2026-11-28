<?php 
	$dwid = httpget("dwid");
	$quant = httpget("quant");
	page_header("Brewing Ale");
	
	$sql = "SELECT drinks, brewexp FROM " . db_prefix("dwinns") . " WHERE dwid='$dwid'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	
	$drinks = legacy_num($row['drinks']) + legacy_num($quant);
	$brewexp = legacy_num($row['brewexp']) + legacy_num($quant);
	$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($quant);
	$bexp = floor(($row['brewexp'])/1000);
	$expneed = (legacy_num($bexp)+1) * 1000 - legacy_num($brewexp);
	
	output("`2You brew `5%s liters of ale`2. This takes you the same amount of turns until it's brewed, aged, bottled and corked.`n",$quant);
	output("`2`nYou now have `5%s liters of ale`2 ready to be served.`n`n",$drinks);
	debuglog("brewed $quant liters of ale for dwelling $dwid");
	output("`2In this brewery `5%s liters of ale`2 have been brewed until today. The currenct experience of the brewer is `0%s`2, and will improve after brewing further `5%s liters of ale`2.",$brewexp,$bexp,$expneed);
	
	$sql = "UPDATE " . db_prefix("dwinns") . " SET drinks='$drinks', brewexp='$brewexp' WHERE dwid='$dwid'";
	db_query($sql);
	
	legacy_addnav("Customize your Ale","runmodule.php?module=dwinns&op=change-ale&dwid=$dwid");
	if($session['user']['turns']>0){
		output("`2`nDo you wish to brew more ale?");
		legacy_addnav("Yes, brew one liter","runmodule.php?module=dwinns&op=brew-ale&dwid=$dwid&drinkqual=$drinkqual&quant=1");
	} 
	if($session['user']['turns']>=5)
		legacy_addnav("Yes, brew five liters","runmodule.php?module=dwinns&op=brew-ale&dwid=$dwid&drinkqual=$drinkqual&quant=5"); 
	if($session['user']['turns']>=10)
		legacy_addnav("Yes, brew ten liters","runmodule.php?module=dwinns&op=brew-ale&dwid=$dwid&drinkqual=$drinkqual&quant=10"); 
	
	legacy_addnav(array("No, back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
?>
