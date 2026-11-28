<?php
function quarry_hof(){
	global $session;
	page_header("Hall of Fame");
	$op = httpget('op');
	$perpage = legacy_get_module_setting("perpage");
	if ($perpage==0) $perpage=40;
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$min = ((legacy_num($subop)-1)*legacy_num($perpage));
	$max = legacy_num($perpage)*legacy_num($subop);
	//This unserializes the pref to count the number of players with blocks so we can set up pages, thanks to Danbi for helping with it
	if (legacy_get_module_setting("nosuper")==1){
		//Thanks to Laroux for this		
		$superusermask = SU_HIDE_FROM_LEADERBOARD;
		$standardwhere = "(locked=0 AND (superuser & $superusermask) = 0)";
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")." WHERE $standardwhere";
	}else $sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$number=0;
	$new_array = array();
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$array=unserialize(legacy_get_module_pref('allprefs','quarry',$row['acctid']));
		if ($array[$op]>0){
			$number=legacy_num($number)+1;
			$new_array[$row['name']] = $array[$op];
		}
	}
	$totalpages=ceil(legacy_num($number)/legacy_num($perpage));
	legacy_addnav("Pages");
	if ($totalpages>1){
		for($i = 0; $i < $totalpages; $i++) {
			$j=legacy_num($i)+1;
			$minpage = ((legacy_num($j)-1)*legacy_num($perpage))+1;
			$maxpage = legacy_num($perpage)*legacy_num($j);
			if ($maxpage>$number) $maxpage=$number;
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=quarry&op=$op&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=quarry&op=$op&subop=$j");
		}
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	if ($op=="blockshof"){
		$blockshof = legacy_translate_inline("Blocks Quarried");
		$none = legacy_translate_inline("Nothing Quarried");
		output("`b`c`@Greatest`$ Masons `@in the Land`c`n`b");
	}else{
		$blockshof = legacy_translate_inline("Giants Killed");
		$none = legacy_translate_inline("No Giants Killed");
		output("`b`c`@Greatest`$ Giant Slayers `@in the Land`c`n`b");
	}
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$blockshof</td></tr>");
	$n=0;
	if ($number==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	else{
		//Thanks to Sichae for the next lines
		arsort($new_array);
		foreach($new_array AS $name => $value){
			$n=legacy_num($n)+1;
			if ($n>$min && $n<=$max){
				if ($name==$session['user']['name']) legacy_rawoutput("<tr class='trhilight'><td>");
				else legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td>");
				output_notl("`&%s",$n);
				legacy_rawoutput("</td><td>");
				output_notl("`&%s",$name);
				legacy_rawoutput("</td><td><center>");
				output_notl("`@%s",$value);
				legacy_rawoutput("</center></td></tr>");
			}
		}
	}
	legacy_rawoutput("</table>");
	legacy_addnav("Other");
	legacy_addnav("Back to HoF","hof.php");
	villagenav();
}
?>