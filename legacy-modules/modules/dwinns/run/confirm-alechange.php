<?php 
	$dwid = httpget("dwid");
	$rounds = httppost("rounds");
	$attack = httppost("attack");
	$defense = httppost("defense");
	page_header("Customizing your ale");
	
	if($rounds=="")
		$rounds=0;
	if($attack=="")
		$attack=0;
	if($defense=="")
		$defense=0;
	
	legacy_addnav(array("Back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
	
	$maxtotal = legacy_get_module_setting("maxalepoints");
	$maxeach = legacy_get_module_setting("maxalepointseach");
	if(legacy_num($rounds)+legacy_num($attack)+legacy_num($defense) > $maxtotal){
		output("`2You exceeded the maximum total of %s points`n", $maxtotal);
		legacy_addnav("Retry","runmodule.php?module=dwinns&op=change-ale&dwid=$dwid");
	}elseif($rounds > $maxeach || $rounds < 0 || $attack > $maxeach || $attack < 0 || $defense > $maxeach || $defense < 0){
		output("`2One of your attributes is out of bounds!`n");
		legacy_addnav("Retry","runmodule.php?module=dwinns&op=change-ale&dwid=$dwid");
	}else{
		output("`2Congratulations, you tweaked the recipe of you ale a bit.`n`n");
		output("`&Rounds:  %s`n`n", $rounds);
		output("`&Attack:  %s`n`n", $attack);
		output("`&Defense: %s`n`n", $defense);
		
		$sql = "UPDATE " . db_prefix("dwinns") . " SET alerounds='$rounds', aleattack='$attack', aledefense='$defense' WHERE dwid='$dwid'";
		db_query($sql);
		
		if(legacy_num($rounds)+legacy_num($attack)+legacy_num($defense) < $maxtotal){
			output("`2You didn't use all of your points, you might want to try again.`n");
			legacy_addnav("Retry","runmodule.php?module=dwinns&op=change-ale&dwid=$dwid");
		}
	}
?>