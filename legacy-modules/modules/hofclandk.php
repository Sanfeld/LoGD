<?php

function hofclandk_getmoduleinfo(){
	$info = array(
		"name"=>"Hall of Fame: Clan Dragon Kills",
		"author"=>"Chris Vorndran",
		"version"=>"1.0",
		"category"=>"General",
		"download"=>"http://dragonprime.net/users/Sichae/hofclandk.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display DKs of a clan in the Hall of Fame",
		"settings"=>array(
			"Hall of Fame: Clan Dragon Kills Settings,title",
			"pp"=>"How many listings Per Page,int|50",
		),
	);
	return $info;
}
function hofclandk_install(){
	module_addhook("header-hof");
	return true;
}
function hofclandk_uninstall(){
	return true;
}
function hofclandk_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "header-hof":
			legacy_addnav("Clan Rankings");
			legacy_addnav("Clan Dragon Kills","runmodule.php?module=hofclandk");
			break;
		}
	return $args;
}
function hofclandk_run(){
	global $session;
	page_header("Clan Dragon Kills");
	$op = httpget('op');
	$pp = legacy_get_module_setting("pp");
	$page = (int)httpget('page');
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$from = legacy_num($pageoffset)+1;
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(clanid) AS c FROM ".db_prefix("clans")."";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if (legacy_num($from) + legacy_num($pp) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT sum(".db_prefix("accounts").".dragonkills) AS dks, count(".db_prefix("accounts").".clanid) AS memcount, ".db_prefix("clans").".clanname,".db_prefix("accounts").".clanid FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("clans")." ON ".db_prefix("accounts").".clanid=".db_prefix("clans").".clanid WHERE ".db_prefix("accounts").".clanid != 0 GROUP BY ".db_prefix("accounts").".clanid ORDER BY dks DESC, memcount ASC $limit";
	$res = db_query($sql);
	legacy_rawoutput("<big>");
	output("`c`b`^Clan Dragon Kill Rankings`b`c`0`n");
	legacy_rawoutput("</big>");
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Clan Name");
	$mem = legacy_translate_inline("# of Members");
	$dk = legacy_translate_inline("Dragonkills");
	$ratio = legacy_translate_inline("DK to Member Ratio");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td align='center'>$name</td><td>$mem</td><td>$dk</td><td>$ratio</td></tr>");
	if (db_num_rows($res)>0){
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($res);
			if ($row['clanid']==$session['user']['clanid']){
				legacy_rawoutput("<tr class='trhilight'><td align='center'>");
			} else {
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td align='center'>");
			}
			$j=legacy_num($i)+1;
			output_notl("$j");
			legacy_rawoutput("</td><td align='center'>");
			output_notl("`^%s`0",$row['clanname']);
			legacy_rawoutput("</td><td align='center'>");
			output_notl("`@%s`0",$row['memcount']);
			legacy_rawoutput("</td><td align='center'>");
			output_notl("`@%s`0",$row['dks']);
			legacy_rawoutput("</td><td align='center'>");
			output_notl("`@%s`0",round(legacy_num($row['dks'])/legacy_num($row['memcount']),2));
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=hofclandk&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
legacy_addnav("Leave");
legacy_addnav("Return to HoF","hof.php");
page_footer();
}
?>