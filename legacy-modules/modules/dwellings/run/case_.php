<?php
	$enter = legacy_translate_inline("Enter");
	page_header("Dwellings");
	if(legacy_get_module_pref("dwelling_saver")>0){
		$session['user']['location'] = legacy_get_module_pref("location_saver");
		legacy_set_module_pref("dwelling_saver",0);
	}else{
	  legacy_set_module_pref("location_saver",$session['user']['location'],"dwellings");
	}
	if($cityid == ""){
		require_once("modules/cityprefs/lib.php");
		$cityid = get_cityprefs_cityid("location",$session['user']['location']);
	}
	output("You leave the village in search of a place to dwell.");
	legacy_addnav("The Hamlet Registry","runmodule.php?module=dwellings&op=list&ref=hamlet");
	legacy_addnav("Dwellings for Sale","runmodule.php?module=dwellings&op=forsale");
	// Let SQL do, what SQL can do... No need to select *everything* here... just count the rows...
	$sql = "SELECT COUNT(dwid) AS count FROM ".db_prefix("dwellings")." WHERE location='".$session['user']['location']."'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$allsumloc = $row['count'];
// We don't need this anymore, so we will free up the consumed memory.
	db_free_result($result);
	$sql = "SELECT * FROM ".db_prefix("dwellings")." WHERE location='".$session['user']['location']."' AND ownerid=".$session['user']['acctid']." ORDER BY type DESC";
	$result = db_query($sql);
	$sumownedloc=db_num_rows($result);
	$allowbuy=1;
	if(legacy_get_module_objpref("city",$cityid,"allcitylimit")!=0 
		&& ($allsumloc >= legacy_get_module_objpref("city",$cityid,"allcitylimit"))){
		$allowbuy = 0;
		output("`n`n`^If you're thinking about setting up a dwelling here, good luck finding available property.`0`n`n");
	}elseif(legacy_get_module_objpref("city",$cityid,"ownercitylimit")!=0 
		&& ($sumownedloc >= legacy_get_module_objpref("city",$cityid,"ownercitylimit"))){
		$allowbuy = 0;
		output("`n`n`^Due to city restrictions on the number of dwellings you already own here, you cannot build another dwelling here.`0`n`n");
	}
	modulehook("dwellings",array("allowbuy"=>$allowbuy,"cityid"=>$cityid));
	output("`n`n`cYou own the following completed dwellings here:`c`n");
	$loc = $session['user']['location'];
	$tname = legacy_translate_inline("Name");
	$towner = legacy_translate_inline("Owner");
	$ttype = legacy_translate_inline("Type");		
	$tdesc = legacy_translate_inline("Description");
	legacy_rawoutput("<table border='0' cellpadding='3' cellspacing='0' align='center'>");
	legacy_rawoutput("<tr class='trhead'><td style='width:180px'>$tname</td><td style='width:300px'>$tdesc</td><td>$ttype</td><td>&nbsp;</td></tr>"); 
	if(!db_num_rows($result)){
		$none = legacy_translate_inline("None");
		legacy_rawoutput("<tr class='trdark'><td align=center colspan=4><i>$none</i></td></tr>");
	}else{
		$outed = 0;
		$i = 0;
		while($row = db_fetch_assoc($result)){
			$rtype = $row['type'];
			$rdwid = $row['dwid'];
			if($row['name']==""){
				$name = legacy_translate_inline("Unnamed");
			}else{
				$name = $row['name'];
			}
			$cname = legacy_translate_inline(legacy_get_module_setting("dwname",$rtype));
			if ($row['status']==2){
				legacy_addnav("Make a Payment...");
				legacy_addnav(array("On your %s",$cname),
					"runmodule.php?module=dwellings&op=buy&type=$rtype&subop=payment&dwid=$rdwid");
			}elseif($row['status']==3 /*&& 
				(get_module_objpref("dwellings",$rdwid,"buildturns")<get_module_setting("turncost",$rtype))*/){
				legacy_addnav("Construction on...");
				legacy_addnav(array("Your %s",$cname),
					"runmodule.php?module=dwellings&op=build&type=$rtype&dwid=$rdwid");					
			}elseif($row['status']==1){
				$outed++;
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
				// Changed this, so coloured names will display correctly
				$name = legacy_appoencode($name);
				$cname = legacy_appoencode($cname);
				legacy_rawoutput($name);
				legacy_rawoutput("</td><td>");
				legacy_rawoutput(legacy_appoencode($row['windowpeer']));
				legacy_rawoutput("</td><td>");
				legacy_rawoutput($cname);
				legacy_rawoutput("</td>");
				legacy_rawoutput("<td nowrap>[<a href='runmodule.php?module=dwellings&op=enter&dwid=$rdwid'>");
				output_notl($enter);
				legacy_rawoutput("</a>]</td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=enter&dwid=$rdwid");
			}
			if($row['status'] != 1 && $session['user']['level'] >= legacy_get_module_setting("levelsell")){
				legacy_addnav("Demolish...");
				legacy_addnav(array("Your %s",$cname),
					"runmodule.php?module=dwellings&op=demo&dwid=$rdwid");
			}
			// Hmmm... this hook would have only triggered dwellings with the status 4 or 5 (which we won't be the owner of anymore...)
			// So I moved this here...
			modulehook("dwellings-owned",array("type"=>$rtype,"dwid"=>$rdwid,"status"=>$row['status']));
			$i++;
		}
		if($outed == 0){ 
			$none = legacy_translate_inline("None"); 
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td align=center colspan=3><i>$none</i></td></tr>"); 
		}
	}
	legacy_rawoutput("</table>");
	output("`n`n`cYou have keys to the following dwellings here:`c`n");
	$dwellings = db_prefix("dwellings");
	$dwellingkeys = db_prefix("dwellingkeys");
	$sql = "SELECT $dwellings.name AS name,
			$dwellings.dwid AS dwid,
			$dwellings.ownerid AS ownerid,
			$dwellings.type AS type,
			$dwellings.status AS status,
			$dwellings.windowpeer AS windowpeer, 
			$dwellingkeys.keyowner FROM $dwellingkeys 
			INNER JOIN $dwellings ON $dwellings.dwid = $dwellingkeys.dwid 
			WHERE $dwellingkeys.dwidowner != ".$session['user']['acctid']." 
			AND $dwellingkeys.keyowner = ".$session['user']['acctid']." 
			AND $dwellings.status = 1
			AND $dwellings.location = '".$session['user']['location']."'	
			ORDER BY $dwellingkeys.keyid DESC";
	$result = db_query($sql);
	legacy_rawoutput("<table border='0' cellpadding='3' cellspacing='0' align=center>");
	legacy_rawoutput("<tr class='trhead'><td style='width:100px;' nowrap>$tname</td><td style='width:100px;' nowrap>$towner</td><td style='width:300px;'>$tdesc</td><td>$ttype</td><td>&nbsp;</td></tr>"); 
	if(!db_num_rows($result)){
		$none = legacy_translate_inline("None");
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td align=center  colspan=4><i>$none</i></td></tr>");
	}else{
		$i = 0;
		while ($row = db_fetch_assoc($result)){
			$type = $row['type'];
			// $long_objpref = get_module_objpref("city",$cityid,"show$type",$type);
			// if ($long_objpref) continue;
			$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=".$row['ownerid']."";
			$result2 = db_query($sql2);
			$row2 = db_fetch_assoc($result2);
			$owner = $row2['name'];
			$dwid = $row['dwid'];
			$cname = legacy_translate_inline(legacy_get_module_setting("dwname",$row['type']));
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
			if($row['name'] == ""){
				$name = legacy_translate_inline("Unnamed");
			}else{
				$name = $row['name'];
			}
			output_notl($name);
			legacy_rawoutput("</td><td>");
			output_notl($owner);
			legacy_rawoutput("</td><td>");
			legacy_rawoutput(legacy_appoencode($row['windowpeer']));
			legacy_rawoutput("</td><td>");
			output_notl($cname);
			legacy_rawoutput("</td>");
			legacy_rawoutput("<td nowrap>[<a href='runmodule.php?module=dwellings&op=enter&dwid=$dwid'>");
			output_notl($enter);
			legacy_rawoutput("</a>]</td></tr>");
			legacy_addnav("","runmodule.php?module=dwellings&op=enter&dwid=$dwid");
			$i++;
		}
	}	
	legacy_rawoutput("</table>");
?>