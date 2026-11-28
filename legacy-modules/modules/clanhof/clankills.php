<?php
page_header("Clan Pyramid Kills");
$clanid=$session['user']['clanid'];
$acc = db_prefix("accounts");
$mp = db_prefix("module_userprefs");
$sql = "SELECT $acc.name AS name,
$acc.acctid AS acctid,
$mp.value AS kills,
$mp.userid FROM $mp INNER JOIN $acc
ON $acc.acctid = $mp.userid
WHERE $mp.modulename = 'clanhof'
AND $acc.clanid = $clanid
AND $mp.setting = 'kills'
AND $mp.value > 0 ORDER BY ($mp.value+0)
DESC limit ".legacy_get_module_setting("list")."";
$result = db_query($sql);
$rank = legacy_translate_inline("Kills");
$name = legacy_translate_inline("Name");
output_notl("`n`b`c");
output("`6Pyramid Kills");
output_notl("`n`n`c`b");
legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'>");
legacy_rawoutput("<tr class='trhead'><td align=center>$name</td><td align=center>$rank</td></tr>");
$countrow=db_num_rows($result);
for ($i=0;$i < $countrow;$i++){
	$row = db_fetch_assoc($result);
	if ($row['name']==$session['user']['name']){
		legacy_rawoutput("<tr class='trhilight'><td>");
	}else{
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td align=left>");
	}
	output_notl("%s",$row['name']);
	legacy_rawoutput("</td><td align=right>");
	output_notl("%s",$row['kills']);
	legacy_rawoutput("</td></tr>");
}
legacy_rawoutput("</table>");
legacy_addnav("Clan Halls","clan.php");
page_footer();
?>