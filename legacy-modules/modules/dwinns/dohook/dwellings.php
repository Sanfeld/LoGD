<?php 
	$dwname = legacy_get_module_setting("dwname","dwinns");
	if(legacy_get_module_objpref("city",$args['cityid'],"showdwinns")){
		output("  `2The newest addition to the dwellings area seems to be player owned %s`2, which seem to be under some remodeling still.`0",legacy_translate_inline(legacy_get_module_setting("dwnameplural")));
		if($args['allowbuy']==1 && $session['user']['dragonkills']>=legacy_get_module_setting("dkreq")){
			$cityid=$args['cityid'];
			legacy_addnav("Options");
			legacy_addnav(array("Establish a %s",legacy_translate_inline(ucfirst($dwname))),"runmodule.php?module=dwellings&op=buy&type=dwinns&subop=presetup&cityid=$cityid");
		}
	}
	$tname = legacy_translate_inline("Name");
	$tstars = legacy_translate_inline("Stars");
	$tdesc = legacy_translate_inline("Description");
	$enter = legacy_translate_inline("Enter");
	$location = $session['user']['location'];
	$sql = "SELECT name, dwid, windowpeer FROM " . db_prefix("dwellings") . " WHERE type='dwinns' AND status=1 AND location='$location'";
	$result = db_query($sql);
	if (db_num_rows($result)>0){
	 output("`n`n`n`n`cYou can find music, screaming and ale flowing out of the following establishments:`c`n");
	 legacy_rawoutput("<table border='0' cellpadding='3' cellspacing='0' align='center'><tr class='trhead'><td style=\"width:150px\">$tname</td><td style='width:350px' align=center>$tdesc</td><td align=center>$tstars</td><td align=center style='width:75px'>&nbsp;</td></tr>"); 
	
	 for($i = 0; $i < db_num_rows($result); $i++){
	 	$row = db_fetch_assoc($result);
	 	if($row['name']==""){
	 		$name = legacy_translate_inline("Unnamed");
	 	}else{
	 		$name = $row['name'];
	 	}
	 	$rdwid = $row['dwid'];
	 	$name = legacy_appoencode($name);
		$sql2 = "SELECT stars, closed FROM " . db_prefix("dwinns") . " WHERE dwid=$rdwid";
		$result2 = db_query($sql2);
		$row2 = db_fetch_assoc($result2);
		$stars=$row2['stars'];
		$closed=$row2['closed'];
		switch($stars){
			case 0: $stars = legacy_appoencode("`)-"); break;
			case 1: $stars = legacy_appoencode("`)*"); break;
			case 2: $stars = legacy_appoencode("`)**"); break;
			case 3: $stars = legacy_appoencode("`)***"); break;
			case 4: $stars = legacy_appoencode("`Q****"); break;
			case 5: $stars = legacy_appoencode("`Q*****"); break;
			case 6:	$stars = legacy_appoencode("`Q******"); break;
			case 7: $stars = legacy_appoencode("`7*******"); break;
			case 8: $stars = legacy_appoencode("`7********"); break;
			case 9: $stars = legacy_appoencode("`^*********"); break;
			case 10: $stars = legacy_appoencode("`^**********"); break;
		}
	 	legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
	 	legacy_rawoutput("$name</td><td>".legacy_appoencode($row['windowpeer'])."</td><td>$stars</td>");
		 if($closed==0)
		 	legacy_rawoutput("<td>[ <a href=runmodule.php?module=dwellings&op=enter&dwid=$rdwid>$enter</a> ]</td></tr>");
		 else{
		 	$tclosed = legacy_translate_inline("Closed");
		 	legacy_rawoutput("<td align=center> - $tclosed - </td></tr>");
		 }
	 	legacy_addnav("","runmodule.php?module=dwellings&op=enter&dwid=$rdwid");
	 }
  	 legacy_rawoutput("</table>");
	}
?>
