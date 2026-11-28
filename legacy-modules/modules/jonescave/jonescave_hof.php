<?php
$op = httpget("op");
if ($op=="hof") {
	page_header("Hall of Fame");
	$pp = legacy_get_module_setting("pp");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'jonescave' AND setting = 'treasurehof' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("module_userprefs").".userid, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'jonescave' AND setting = 'treasurehof' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$title = legacy_translate_inline("Title");
	$numtreas = legacy_translate_inline("Artifacts Found");
	$none = legacy_translate_inline("No Archaeologists");
	output("`b`c`@Most Famous Archaeologists In The Land`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$title</td><td>$numtreas</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			$artfinder=legacy_get_module_pref("artfinder","jonescave",$row['userid']);
			if ($artfinder>9) $newtitle="`5`bWorld Renowned Archaeologist`b";
			if ($artfinder==9) $newtitle="`6Dean of Archaeology";
			if ($artfinder==8) $newtitle="`QDirector of Archaeology";
			if ($artfinder==7) $newtitle="`&Senior Professor of Archaeology";
			if ($artfinder==6) $newtitle="`\$Professor of Archaeology";
			if ($artfinder==5) $newtitle="`%Associate Professor of Archaeology";
			if ($artfinder==4) $newtitle="`!Assistant Professor of Archaeology";
			if ($artfinder==3) $newtitle="`#Teaching Assistant of Archaeology";
			if ($artfinder==2) $newtitle="`@Graduate Student of Archaeology";
			if ($artfinder==1) $newtitle="`^Student of Archaeology";
			if ($artfinder==0) $newtitle="`^Initiate of Archaeology";
			output_notl("`c`Q%s`c`0",$newtitle);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",legacy_get_module_pref("treasurenum","jonescave",$row['userid']));
			legacy_rawoutput("</td></tr>");
        }
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=jonescave&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Return");
	legacy_addnav("Back to HoF", "hof.php");
	villagenav();
}
page_footer();
?>