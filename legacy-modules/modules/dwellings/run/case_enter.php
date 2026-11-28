<?php
	if ($session['user']['location'] != legacy_get_module_setting("logoutlocation"))
		legacy_set_module_pref("location_saver", $session['user']['location']);
	$sql = "SELECT name,description,ownerid FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
	$result = db_query($sql);
	$row = db_fetch_assoc($result); 
	if($row['name'] == ""){
		$name = legacy_translate_inline("Unnamed");
	}else{
		$name = $row['name'];
	}
	page_header("%s",legacy_sanitize($name));
	legacy_set_module_pref("dwelling_saver", $dwid, "dwellings");
	output_notl("`c`b%s`b`n`n%s`n`n`c`0",$row['name'],$row['description']);
	if(legacy_get_module_setting("ownersleep",$type) && $session['user']['acctid']==$row['ownerid']){
		legacy_addnav("Leave");
		legacy_addnav("Go to Sleep (Log Out)","runmodule.php?module=dwellings&op=logout&dwid=$dwid&type=$type&owner=1");
	}
	if(legacy_get_module_setting("othersleep",$type)){
		if( $session['user']['acctid'] != $row['ownerid']) 
			legacy_addnav("Go to Sleep (Log Out)","runmodule.php?module=dwellings&op=logout&dwid=$dwid&type=$type");			
		$ac = db_prefix("accounts");
		$mu = db_prefix("module_userprefs");
		$sql = "SELECT $ac.name AS name,
				$ac.acctid AS acctid,
				$mu.userid FROM $mu 
				INNER JOIN $ac ON $ac.acctid = $mu.userid 
				WHERE $mu.setting = 'dwelling_saver'
				and $mu.value = $dwid 
				and $ac.loggedin = 0";
		$res = db_query_cached($sql,"dwellings-sleepers-$dwid");
		$i = 0;
		$num = db_num_rows($res);
		while($row1 = db_fetch_assoc($res)){
			$pre = "";
			$suf = "";
			if ($i == 0) $pre = legacy_translate_inline("`nThe following people are sleeping here: ");
			elseif($i > 0 && $num > 2) $pre = ", ";
			if ($i > 0 && $i == (legacy_num($num)-1)) $pre = $pre."".legacy_translate_inline("and ");
			if ($i == (legacy_num($num)-1)) $suf=".`n`n";
			output_notl("%s%s%s",$pre,$row1['name'],$suf);
			$i++;
		}
	}
	/* 
	Removed for aesthetic purposes.
	$city_link = urlencode(get_module_pref("location_saver","dwellings"));
	if (is_module_active("cities")) 
		$link = "runmodule.php?module=cities&op=travel&city=$city_link&su=1";
	}else {
		$link ="village.php";
	}
	addnav("Leave");
addnav(array("%s",translate_inline(get_module_setting("villagenav"))),"runmodule.php?module=dwellings");
	set_module_pref("dwelling_saver",0);
        */
	
	///$session['user']['location'] = get_module_setting("logoutlocation");
	legacy_addnav("Dwellings Extras");
	modulehook("dwellings-inside", array("type"=>$type, "dwid"=>$dwid, "owner"=>$row['ownerid']));
	if(legacy_get_module_setting("enablecof") && legacy_get_module_setting("enablecof",$type)==1){
		legacy_addnav("The Coffers","runmodule.php?module=dwellings&op=coffers&dwid=$dwid");
	}
	if($session['user']['acctid'] != $row['ownerid']){
		legacy_addnav("Turn in Key","runmodule.php?module=dwellings&op=keys&subop=giveback&dwid=$dwid");
	} else {
		legacy_addnav("Dwelling Management","runmodule.php?module=dwellings&op=manage&dwid=$dwid");
	}
	require_once("lib/commentary.php");
	addcommentary();
	$tl = legacy_get_module_objpref("dwellings",$dwid,"dwidtalkline");
	viewcommentary("dwellings-".$dwid, "The walls echo past comments", 20, $tl); 
?>