<?php
page_header("Points by Clan");
$cl = db_prefix("clans");
$mp = db_prefix("module_objprefs");
$sql = "SELECT $cl.clanname AS name,
$cl.clanid AS clanid,
$cl.clanname AS clanname,
$mp.value AS points,
$mp.objid FROM $mp INNER JOIN $cl
ON $cl.clanid = $mp.objid
WHERE $mp.modulename = 'clanpyramid'
AND $mp.setting = 'clanwins'
AND $mp.objtype = 'clans'
AND $mp.value > 0 ORDER BY ($mp.value+0)
DESC limit ".legacy_get_module_setting("list")."";
$result = db_query($sql);
$rank = legacy_translate_inline("Points");
$name = legacy_translate_inline("Clan Name");
output_notl("`n`b`c");
output("`4Clan Points");
output_notl("`n`n`c`b");
legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'>");
legacy_rawoutput("<tr class='trhead'><td align=center>$name</td><td align=center>$rank</td></tr>");
$countrow=db_num_rows($result);
for ($i=0;$i < $countrow;$i++){
	$row = db_fetch_assoc($result);
	if ($row['clanid']==$session['user']['clanid']){
		legacy_rawoutput("<tr class='trhilight'><td>");
	}else{
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td align=left>");
	}
	output_notl("%s",$row['name']);
	legacy_rawoutput("</td><td align=right>");
	output_notl("%s",$row['points']);
	legacy_rawoutput("</td></tr>");
}
legacy_rawoutput("</table>");
legacy_addnav("Clan Halls","clan.php");
page_footer();
?>