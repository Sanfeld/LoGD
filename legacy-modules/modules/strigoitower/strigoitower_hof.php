<?php
$op = httpget('op');

if ($op=="hof") {
	global $session;
	page_header("Hall of Fame");
	$pp = legacy_get_module_setting("pp");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'strigoitower' AND setting = 'completednum' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$names=array(
		1=>legacy_translate_inline("`^Ghoul Vanquisher"),
		2=>legacy_translate_inline("`@Cadaver Exorciser"),
		3=>legacy_translate_inline("`#Revenant Slayer"),
		4=>legacy_translate_inline("`1Defiler Abolisher"),
		5=>legacy_translate_inline("`6Bane of Strigoi"),
		6=>legacy_translate_inline("`3Feared by Undead"),
		7=>legacy_translate_inline("`QVampire Hunter"),
		8=>legacy_translate_inline("`!Nosferatu Slayer"),
		9=>legacy_translate_inline("`\$Lich Slayer"),
		10=>legacy_translate_inline("`%Slayer of the Damned"),
		11=>legacy_translate_inline("`^`bDestroyer of Elder Vampires`b")
	);
	$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'strigoitower' AND setting = 'completednum' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$title = legacy_translate_inline("Vampire Slayer Title");
	$none = legacy_translate_inline("No Slayers Yet");
	output("`b`c`@Slayers of the Vampire Strigoi`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$title</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	else{
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			if ($row['value']>11) $row['value']=11;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`@%s`0",$names[$row['value']]);
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=strigoitower&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	villagenav();
}
if ($op=="hof2") {
	global $session;
	page_header("Hall of Fame");
	$pp = legacy_get_module_setting("pp");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'strigoitower' AND setting = 'visitnum' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'strigoitower' AND setting = 'visitnum' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$title = legacy_translate_inline("Visits so far");
	$none = legacy_translate_inline("No Slayers Yet");
	output("`b`c`@Strigoi Tower Quest Status`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$title</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	else{
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			if ($row['value']>11) $row['value']=11;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`@`b`c%s`c`b`0",$row['value']);
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=strigoitower&op=hof2&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	villagenav();
}
page_footer();
?>
