<?php
	page_header("Dwellings Registry");
	$sortby = httpget('sortby');
	$ref = httpget('ref');
	$page = httpget('page');
 	$order = httpget('order');
	$showonly = httpget('showonly');
	
	$limit = "";
	if($order=="") $order="desc";
	if($sortby=="") $sortby="dwid";
	
	if($ref == "hof"){
		page_header("Dwellings Registry");
	    legacy_addnav("Navigation");
	    legacy_addnav("Return to HoF","hof.php");
	}else{
	    legacy_addnav("Navigation");
	    legacy_addnav("Back to the Hamlet","runmodule.php?module=dwellings");
	}
	$dwellsperpage = legacy_get_module_setting("listnum");
	$onlyshow = "";
	if($showonly!="") $onlyshow = " WHERE type='".$showonly."'";
	if($ref == "hamlet"){
		if($showonly!=""){
			$onlyshow=$onlyshow." and location='".$session['user']['location']."'";
		}else{	
			$onlyshow=" WHERE location='".$session['user']['location']."'";
		}
	}
	$sql = "SELECT count(dwid) AS c FROM " . db_prefix("dwellings") . "$onlyshow";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$totaldwellings = $row['c'];
	$pageoffset = (int)$page;
	if ($pageoffset>0) $pageoffset--;
	$pageoffset= legacy_num($pageoffset) * legacy_num($dwellsperpage);
	$limit=" LIMIT $pageoffset,$dwellsperpage ";
	//}
	legacy_addnav("Pages");
	for ($i = 0; $i < $totaldwellings; $i = legacy_num($i) + legacy_num( $dwellsperpage)){
		$pnum = legacy_num($i)/legacy_num($dwellsperpage)+1;
		if ($page == $pnum) {
			legacy_addnav(array(" ?`b`#Page %s`0 (%s-%s)`b", $pnum, legacy_num($i)+1, min(legacy_num($i)+legacy_num($dwellsperpage),$totaldwellings)), "runmodule.php?module=dwellings&op=list&ref=$ref&sortby=$sortby&showonly=$showonly&order=$order&page=$pnum");
		} else {
			legacy_addnav(array(" ?Page %s (%s-%s)", $pnum, legacy_num($i)+1, min(legacy_num($i)+legacy_num($dwellsperpage),$totaldwellings)), "runmodule.php?module=dwellings&op=list&ref=$ref&sortby=$sortby&showonly=$showonly&order=$order&page=$pnum");
		}
	}
	modulehook("dwellings-list-type",array("ref"=>$ref,"order"=>$order,"showonly"=>$showonly,"sortby"=>$sortby));
	$sql = "SELECT * FROM ".db_prefix("dwellings")." $onlyshow ORDER BY $sortby $order $limit";
	$result = db_query($sql);
	$name = legacy_translate_inline("Name");
	$owner = legacy_translate_inline("Owner");
	$type = legacy_translate_inline("Type");		
	$desc = legacy_translate_inline("Description");
	$status = legacy_translate_inline("Status");
	$loc = legacy_translate_inline("Location");
	$interact = legacy_translate_inline("Interact");
	$imgdesc="<img src=modules/dwellings/images/desc.gif>";
	$imgasc="<img src=modules/dwellings/images/asc.gif>";		
	legacy_rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'>");
	legacy_rawoutput("<td><a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=name&showonly=$showonly&order=desc&page=$pnum'>$imgdesc</a>");
	legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=name&showonly=$showonly&order=asc&page=$pnum'>$imgasc</a>");
	legacy_rawoutput("$name</td>");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=name&showonly=$showonly&order=desc&page=$pnum");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=name&showonly=$showonly&order=asc&page=$pnum");

	legacy_rawoutput("<td><a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=ownerid&showonly=$showonly&order=desc&page=$pnum'>$imgdesc</a>");
	legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=ownerid&showonly=$showonly&order=asc&page=$pnum'>$imgasc</a>");
	legacy_rawoutput("$owner</td>");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=ownerid&showonly=$showonly&order=desc&page=$pnum");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=ownerid&showonly=$showonly&order=asc&page=$pnum");

	legacy_rawoutput("<td>$desc</td>");
 	if($showonly == ""){	   
		legacy_rawoutput("<td><a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=type&showonly=$showonly&order=desc&page=$pnum'>$imgdesc</a>");
		legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=type&showonly=$showonly&order=asc&page=$pnum'>$imgasc</a>");
		legacy_rawoutput("$type</td>");
		legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=type&showonly=$showonly&order=desc&page=$pnum");
		legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=type&showonly=$showonly&order=asc&page=$pnum");
	}else{
		legacy_addnav("Show Only Types");
		legacy_addnav("Show All","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=status&showonly=&order=asc&page=$pnum");
	}
	if($ref != "hamlet"){
		legacy_rawoutput("<td><a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=location&showonly=$showonly&order=desc&page=$pnum'>$imgdesc</a>");
		legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=location&showonly=$showonly&order=asc&page=$pnum'>$imgasc</a>");
		legacy_rawoutput("$loc</td>");
		legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=location&showonly=$showonly&order=desc&page=$pnum");
		legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=location&showonly=$showonly&order=asc&page=$pnum");
	}
	legacy_rawoutput("<td><a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=status&showonly=$showonly&order=desc&page=$pnum'>$imgdesc</a>");
	legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=list&ref=$ref&sortby=status&showonly=$showonly&order=asc&page=$pnum'>$imgasc</a>");
	legacy_rawoutput("$status</td>");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=status&showonly=$showonly&order=desc&page=$pnum");
	legacy_addnav("","runmodule.php?module=dwellings&op=list&ref=$ref&sortby=status&showonly=$showonly&order=asc&page=$pnum");

	if($ref!="hof"){
		legacy_rawoutput("<td>$interact</td>");
	}
	legacy_rawoutput("</tr>");
//		for ($i = 0; $i < db_num_rows($result); $i++){ 
//			$row = db_fetch_assoc($result);
// Better to have it here, so we can translate everything at once.
	$status1 = legacy_translate_inline("`#Occupied");
	$status2 = legacy_translate_inline("`@Financing");
	$status3 = legacy_translate_inline("`QIn Construction");
	$status4 = legacy_translate_inline("`!Abandoned");
	$status5 = legacy_translate_inline("`%For Sale");
	while ($row = db_fetch_assoc($result)) {
		$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid='{$row['ownerid']}'";
		$result2 = db_query($sql2);
		$row2 = db_fetch_assoc($result2);			
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
		$ctype = legacy_translate_inline(ucwords(legacy_get_module_setting("dwname",$row['type'])));
// That's much better :) (No, it isn't but it looks like you're a really cool coder...)
		$name = "status".$row['status'];
		$status = $$name;
		$stat=modulehook("dwellings-status",array("rowstatus"=>$row['status'],"dwid"=>$row['dwid'],"type"=>$row['type'],"status"=>$status));
		$status=$stat['status'];
		$name = $row['name'];
		if($name == ""){ 
			$name = legacy_translate_inline("Unnamed");
		}
		output_notl($name);
		legacy_rawoutput("</td><td>");
		output_notl($row2['name']);
		legacy_rawoutput("</td><td>");
		$windowpeer = $row['windowpeer'];
		if($windowpeer == ""){
				$windowpeer = legacy_translate_inline("This dwelling has no public description yet.");
			if ($row['status']==2){
				$windowpeer = legacy_translate_inline("This dwelling is still being built.");
			}
		}
		output_notl("%s", $windowpeer);
		legacy_rawoutput("</td><td>");
		if($showonly == ""){
			output_notl($ctype);
			legacy_rawoutput("</td><td>");
		}
		if($ref != "hamlet"){
			output_notl($row['location']);
			legacy_rawoutput("</td><td>");
		}
		output_notl("%s",$status);
		if($ref!="hof"){
			legacy_rawoutput("</td><td>");
			modulehook("dwellings-list-interact",array("type"=>$row['type'],"dwid"=>$row['dwid'],"status"=>$row['status'],"location"=>$row['location']));
		}
		legacy_rawoutput("</td></tr>");			 
	}
	legacy_rawoutput("</table>");
?>