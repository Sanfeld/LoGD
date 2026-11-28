<?php
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");
	page_header("Hall of Fame");
	$page = httpget('page');
	$pp = 25;
	$classarray = array(
				0=>legacy_translate_inline("Squire"),
				1=>legacy_translate_inline("Knight"),
				2=>legacy_translate_inline("Warlord")
	);
	$pclassarray = array(
				0=>legacy_translate_inline("`#Paladin`0"),
				1=>legacy_translate_inline("`&Templar`0"),
				2=>legacy_translate_inline("`QBerserker`0"),
				3=>legacy_translate_inline("`1Ninja`0"),
	);
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM $mu WHERE modulename = 'academy' AND setting = 'active' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT a.value AS name, b.value AS class, (c.value+0) AS level, (d.value+0) AS acc, f.value AS pclass, $ac.name AS fullname
			FROM $ac
			INNER JOIN $mu AS a ON $ac.acctid=a.userid
			INNER JOIN $mu AS b ON $ac.acctid=b.userid
			INNER JOIN $mu AS c ON $ac.acctid=c.userid
			INNER JOIN $mu AS d ON $ac.acctid=d.userid
			INNER JOIN $mu AS e ON $ac.acctid=e.userid
			INNER JOIN $mu AS f ON $ac.acctid=f.userid
			WHERE (a.setting = 'name' AND a.modulename = 'academy')
			AND (b.setting = 'class' AND b.modulename = 'academy')
			AND (c.setting = 'level' AND c.modulename = 'academy')
			AND (d.setting = 'acc' AND d.modulename = 'academy')
			AND (e.setting = 'active' AND e.modulename = 'academy' AND e.value = '1')
			AND (f.setting = 'pclass' AND f.modulename = 'academy')
			ORDER BY class DESC, level DESC, acc DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$sname = legacy_translate_inline("Squire Name");
	$class = legacy_translate_inline("Class");
	$level = legacy_translate_inline("Level");
	output("`b`c`@Strongest Squires In The Land`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$sname</td><td>$class</td><td>$level</td></tr>");
	if (db_num_rows($result)!=0){
		$i = 0;
		while($row = db_fetch_assoc($result)){
			if ($row['class'] != 2) {
				$class2 = $classarray[$row['class']];
			} else {
				$class2 = $pclassarray[$row['pclass']];
			}
			$i++;
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			output_notl("$i.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['fullname']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$class2);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['level']);
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=academy&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
?>