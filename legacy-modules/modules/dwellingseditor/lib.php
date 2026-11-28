<?php
function dwellingform(){
        $dwid = httpget("dwid");
		$dwell=array();
		if($dwid>0){
			$sql = "SELECT * FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
			$res = db_query($sql);
			$dwell = db_fetch_assoc($res);
		}
        page_header("Create a dwelling");
        require_once("lib/showform.php");        
        legacy_rawoutput("<form action='runmodule.php?module=dwellingseditor&op=dwsave&dwid=$dwid' method='POST'>");
        legacy_addnav("","runmodule.php?module=dwellingseditor&op=dwsave&dwid=$dwid");
        legacy_rawoutput("<table align=left>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("ID:");
        legacy_rawoutput("</td><td align=left>");
		output("`^$dwid`0");
		legacy_rawoutput("</td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Owner: ");
        legacy_rawoutput("<a href='runmodule.php?module=dwellingseditor&op=lookup' target='_blank' onClick=\"".popup("runmodule.php?module=dwellingseditor&op=lookup").";return false;\">");
        output("(Look up User ID)");
        legacy_rawoutput("</a>");        
        legacy_addnav("","runmodule.php?module=dwellingseditor&op=lookup");
        legacy_rawoutput("</td><td align=left><input name='ownerid' value=\"".htmlentities($dwell['ownerid'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Name:");
        legacy_rawoutput("</td><td align=left><input name='name' value=\"".htmlentities($dwell['name'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Type:");
        legacy_rawoutput("</td><td nowra align=left>");
		$types = array();
        $sql3 = "SELECT module FROM ".db_prefix("dwellingtypes")."";
        $res3 = db_query($sql3);
		while($row3 = db_fetch_assoc($res3)){
			$vname = $row3['module'];
			$types[$vname] = sprintf_translate("%s", $vname);
		}
		ksort($types);
		reset($types);
		legacy_rawoutput("<select name='type'>");
		foreach($types as $typ=>$name) {
			$name = legacy_translate_inline(legacy_sanitize(legacy_get_module_setting("dwname",$name)));
			legacy_rawoutput("<option value='$typ'".($dwell['type']==$typ?" selected":"").">$name</option>");
		}
		legacy_rawoutput("</td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Location:");
        legacy_rawoutput("</td><td nowrap align=left>");
		$vname = getsetting('villagename', LOCATION_FIELDS);
		$locs = array($vname => sprintf_translate("%s", $vname));
        $sql2 = "SELECT cityname FROM ".db_prefix("cityprefs")."";
        $res2 = db_query($sql2);
        while($row2 = db_fetch_assoc($res2)){
			$vname = $row2['cityname'];
			$locs[$vname] = sprintf_translate("%s", $vname);
		}
		ksort($locs);
		reset($locs);
		legacy_rawoutput("<select name='location'>");
		foreach($locs as $loc=>$name) {
			legacy_rawoutput("<option value='$loc'".($dwell['location']==$loc?" selected":"").">$name</option>");
		}
		legacy_rawoutput("</td></tr>");
        require_once("lib/nltoappon.php");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Gold in coffers:");
        legacy_rawoutput("</td><td align=left><input name='gold' value=\"".htmlentities($dwell['gold'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Gems in coffers:");
        legacy_rawoutput("</td><td align=left><input name='gems' value=\"".htmlentities($dwell['gems'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Gold value:");
        legacy_rawoutput("</td><td align=left><input name='goldvalue' value=\"".htmlentities($dwell['goldvalue'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Gems value:");
        legacy_rawoutput("</td><td align=left><input name='gemvalue' value=\"".htmlentities($dwell['gemvalue'], ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
        output("Status:");
        legacy_rawoutput("</td><td nowrap align=left>");
		$stats = array();
		$stats[1] = legacy_translate_inline("`#Occupied");
		$stats[2] = legacy_translate_inline("`@Financing");
		$stats[3] = legacy_translate_inline("`QIn Construction");
		$stats[4] = legacy_translate_inline("`!Abandoned");
		$stats[5] = legacy_translate_inline("`%For Sale");
		$stats = modulehook("dwellings-status", $stats);
		ksort($stats);
		reset($stats);
		legacy_rawoutput("<select name='status'>");
		foreach($stats as $stat=>$name) {
			legacy_rawoutput("<option value='$stat'".($dwell['status']==$stat?" selected":"").">$name</option>");
		}
		legacy_rawoutput("</td></tr><tr><td>");
        //'storedinfo
        output("Internal Description:");
        legacy_rawoutput("</td><td><textarea name='description' rows='10' cols='60' class='input'>".stripslashes(htmlentities($dwell['description'], ENT_COMPAT, getsetting("charset", "ISO-8859-1")))."</textarea></td></tr>");
        legacy_rawoutput("<tr><td nowrap align=left>");
         output("Public Description:");
        legacy_rawoutput("</td><td><textarea name='windowpeer' rows='10' cols='60' class='input'>".stripslashes(htmlentities($dwell['windowpeer'], ENT_COMPAT, getsetting("charset", "ISO-8859-1")))."</textarea></td></tr>");
        $button = legacy_translate_inline("Save");
        if($dwid == "")$button = legacy_translate_inline("Create");
        legacy_rawoutput("<tr><td><input type='submit' class='button' value='$button'></td></tr></form>");
        legacy_rawoutput("</table>");
}
?>