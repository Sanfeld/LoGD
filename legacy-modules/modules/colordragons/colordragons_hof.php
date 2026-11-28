<?php
	$page = httpget('page');
	page_header("Hall of Fame");
	$dragname=array("","`\$Red","`^Yellow","`!Blue","`&White","`)Black","`6Gold","`@Green");
	$cdragname=array("","Red","Yellow","Blue","White","Black","Gold","Green");
	$dname=$dragname[$op2];
	$cname=$cdragname[$op2];
	$pp = legacy_get_module_setting("pp");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'colordragons' AND setting = 'dks".$op2."' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'colordragons' AND setting = 'dks".$op2."' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$dks = legacy_translate_inline("".$cname." Dragons Killed");
	$none = legacy_translate_inline("`0No ".$dname." Dragon`0 Slayers in the Land");
	output("`n`b`c`0Greatest %s Dragon`0 Slayers in the Land`c`b`n",$dname);
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$dks</td></tr>");
	if (db_num_rows($result)>0){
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
			output_notl("`c`b`Q%s`c`b`0",$row['value']);
			legacy_rawoutput("</td></tr>");
        }
	}else output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=colordragons&op=hof&op2=$op2&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Dragons");
	if ($op2!=1) legacy_addnav("`\$Red Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=1");
	if ($op2!=2) legacy_addnav("`^Yellow Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=2");
	if ($op2!=3) legacy_addnav("`!Blue Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=3");
	if ($op2!=4) legacy_addnav("`&White Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=4");
	if ($op2!=5) legacy_addnav("`)Black Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=5");
	if ($op2!=6) legacy_addnav("`6Gold Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=6");
	if ($op2!=7) legacy_addnav("`@Green Dragon `0Slayers","runmodule.php?module=colordragons&op=hof&op2=7");
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
?>