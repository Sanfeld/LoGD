<?php 
	$action = httpget('action');
	$op = httpget('op');
	page_header("Happy Couples");
	legacy_addnav('Navigation');
	villagenav();
	legacy_addnav('To the Garden','gardens.php');
	legacy_addnav("List");
	legacy_addnav("Currently Online","runmodule.php?module=marriage&op=newlyweds");
	$playersperpage=50;

	$sql = "SELECT count(acctid) AS c FROM " . db_prefix("accounts") . " WHERE (marriedto<>0 AND marriedto<>4294967295) AND locked=0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$totalplayers = $row['c'];

	$action = httpget('action');
	$page = httpget('page');
	$search = "";

	if ($op=="search"){
		$search="%";
		$n = httppost('name');
		for ($x=0;$x<strlen($n);$x++){
			$search .= substr($n,$x,1)."%";
		}
		$search=" AND a.login LIKE '".addslashes($search)."'";
	} else {
		$pageoffset = (int)$page;
		if ($pageoffset>0) $pageoffset--;
		$pageoffset= legacy_num($pageoffset) * legacy_num($playersperpage);
		$from = legacy_num($pageoffset)+1;
		$to = min(legacy_num($pageoffset)+legacy_num($playersperpage),$totalplayers);
	}

	$limit=" LIMIT $pageoffset,$playersperpage ";
	legacy_addnav("Pages");
	for ($i=0;$i<$totalplayers;$i= legacy_num($i) + legacy_num($playersperpage)){
		legacy_addnav(array("Page %s (%s-%s)", legacy_num($i)/legacy_num($playersperpage)+1, legacy_num($i)+1, min(legacy_num($i)+legacy_num($playersperpage),$totalplayers)), "runmodule.php?module=marriage&op=newlyweds&page=".(legacy_num($i)/legacy_num($playersperpage)+1));
	}

	if ($page=="" && $action==""){
		$title = legacy_translate_inline("Married Warriors Currently Online");
		$sql = "SELECT a.name as name,b.name as partnername,a.acctid as acctid,a.login as login,a.alive as alive,a.location as location,a.race as race,a.sex as sex,a.marriedto as marriedto,a.laston as laston,a.lastip as lastip,a.uniqueid as uniqueid FROM " . db_prefix("accounts") . " as a LEFT JOIN ".db_prefix("accounts")." as b ON a.marriedto=b.acctid WHERE a.locked=0 AND (a.marriedto<>0 AND a.marriedto<>4294967295) AND a.loggedin=1 AND a.laston>'".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",900)." seconds"))."' ORDER BY a.level DESC, a.dragonkills DESC, a.login ASC";
		$result = db_query_cached($sql,"marriage-marriedonline");
	} else {
		$title = sprintf_translate("Married Warriors in the realm (Page %s: %s-%s of %s)", (legacy_num($pageoffset)/legacy_num($playersperpage)+1), $from, $to, $totalplayers);
		legacy_rawoutput(tlbutton_clear());
		$sql = "SELECT a.name as name,b.name as partnername,a.acctid as acctid,a.login as login,a.alive as alive,a.location as location,a.race as race,a.sex as sex,a.marriedto as marriedto,a.laston as laston,a.lastip as lastip,a.uniqueid as uniqueid FROM " . db_prefix("accounts") . " as a LEFT JOIN ".db_prefix("accounts")." as b ON a.marriedto=b.acctid WHERE a.locked=0 AND (a.marriedto<>0 AND a.marriedto<>4294967295) $search"."ORDER BY a.level DESC, a.dragonkills DESC, a.login ASC $limit";
		$result = db_query_cached($sql,"marriage-marriedrealm");
	}



	$max = db_num_rows($result);
	if ($max>100) {
		output("`\$Too many names match that.  Showing only the first 100.`0`n");
		$max = 100;
	}

	output_notl("`c`b".$title."`b");

	$alive = legacy_translate_inline("Alive");
	$name = legacy_translate_inline("Name");
	$clan = legacy_translate_inline("Clan");
	$loc = legacy_translate_inline("Location");
	$race = legacy_translate_inline("Race");
	$sex = legacy_translate_inline("Sex");
	$who = legacy_translate_inline("Married To");
	$marriagedate = legacy_translate_inline("Marriage Date");
	$online = legacy_translate_inline("`#(Online)");
	$unlogged= legacy_translate_inline("`4long ago");

	legacy_rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>",true);
	legacy_rawoutput("<tr class='trhead'><td>$alive</td><td>$name</td><td>$loc</td><td>$race</td><td>$sex</td><td>$who</td><td>$marriagedate</td></tr>");
	$writemail = legacy_translate_inline("Write Mail");
	if ($max==0) {
		output_notl("<tr class='trhilight'><td colspan='8'><center>`^`b`c%s`c`b</center></td></tr>",legacy_translate_inline("No one is married!"),true);
	}
	for($i=0;$i<$max;$i++){
		$row = db_fetch_assoc($result);
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>",true);
		$a = legacy_translate_inline($row['alive']?"`1Yes`0":"`4No`0");
		output_notl("%s", $a);
		legacy_rawoutput("</td><td>");
		if ($session['user']['loggedin']) {
			legacy_rawoutput("<a href=\"mail.php?op=write&to=".rawurlencode($row['login'])."\" target=\"_blank\" onClick=\"".popup("mail.php?op=write&to=".rawurlencode($row['login'])."").";return false;\">");
			legacy_rawoutput("<img src='images/newscroll.GIF' width='16' height='16' alt='$writemail' border='0'></a>");
			legacy_rawoutput("<a href='bio.php?char=".rawurlencode($row['login'])."'>");
			legacy_addnav("","bio.php?char=".rawurlencode($row['login'])."");
		}
		output_notl("`&%s`0", $row['name']);
		if ($session['user']['loggedin'])
			legacy_rawoutput("</a>");
		legacy_rawoutput("</td><td>");
		$loggedin=(date("U") - strtotime($row['laston']) < getsetting("LOGINTIMEOUT",900) && $row['loggedin']);
		output_notl("`&%s`0", $row['location']);
		if ($loggedin) {
			output_notl("%s", $online);
		}
		legacy_rawoutput("</td><td>");
		output_notl("%s", legacy_translate_inline($row['race'],"race"));
		legacy_rawoutput("</td><td>");
		$sex = legacy_translate_inline($row['sex']?"`%Female`0":"`!Male`0");
		output_notl("%s", $sex);
		legacy_rawoutput("</td><td>");
		//$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid='".$row['marriedto']."' AND locked=0";
		//$res = db_fetch_assoc(db_query($sql));
		//output_notl("%s",$res['name']);
		output_notl("%s",$row['partnername']);
		legacy_rawoutput("</td><td>");
		$reg=legacy_get_module_objpref("marriage",$row['acctid'],"marriagedate");
		if ($reg=="0000-00-00 00:00:00" ||$reg==0) {
			$reg=$unlogged;
		}
		output_notl("%s",$reg);
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	output_notl("`n");
	$search = legacy_translate_inline("Search by name: ");
	$search2 = legacy_translate_inline("Search");
	legacy_rawoutput("<form action='runmodule.php?module=marriage&op=newlyweds&action=search' method='POST'>$search<input name='name'><input type='submit' class='button' value='$search2'></form>");
	legacy_addnav("","runmodule.php?module=marriage&op=newlyweds&action=search");
	output_notl("`c");
	page_footer();
?>