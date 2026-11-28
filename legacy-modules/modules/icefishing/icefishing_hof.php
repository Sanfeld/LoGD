<?php
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");
	page_header("Hall of Fame");
	$page = httpget('page');
	$pp = 25;
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM $mu WHERE modulename = 'icefishing' AND setting = 'rainbow' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT (a.value+0) AS rainbow, (b.value+0) AS fishtotal, $ac.name AS name
			FROM $ac
			INNER JOIN $mu AS a ON $ac.acctid=a.userid
			INNER JOIN $mu AS b ON $ac.acctid=b.userid
			WHERE (a.setting = 'rainbow' AND a.modulename = 'icefishing')
			AND (b.setting = 'fishtotal' AND b.modulename = 'icefishing')
			ORDER BY rainbow DESC, fishtotal DESC $limit";
	$result = db_query($sql);
	$trophies = legacy_translate_inline("Trophies");
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$total = legacy_translate_inline("Fish Caught");
	output("`b`c`&Best `#Ice`& Fishermen`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$trophies</td><td>$total</td>");
	if (db_num_rows($result)>0){
		$i = 0;
		while($row = db_fetch_assoc($result)){
			$i++;
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			output_notl("$i.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['rainbow']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['fishtotal']);
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=icefishing&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
?>