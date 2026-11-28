<?php
function metalmine_hof(){
	global $session;
	$op = httpget('op');
	page_header("Hall of Fame");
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
		$array=unserialize(legacy_get_module_pref('allprefs','metalmine',$row['acctid']));
		if ($array[$op]>0){
			$number=legacy_num($number)+1;
			$new_array[$row['acctid']] = $array[$op];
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
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=metalmine&op=$op&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=metalmine&op=$op&subop=$j");
		}
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	if ($op=="metalhof"){
		$birdname = legacy_translate_inline("Canary Name");
		$metalhof = legacy_translate_inline("Total Grams Mined");
		$none = legacy_translate_inline("Nothing Mined");
		output("`b`c`@Greatest`$ Miners `@in the Land`c`b`n");
	}else{
		$metalhof = legacy_translate_inline("Rescue Attempts");
		$none = legacy_translate_inline("No Rescue Attempts");
		output("`b`c`@Greatest`$ Miner Rescuers `@in the Land`c`b`n");
	}
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	if ($op=="metalhof") legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$metalhof</td><td>$birdname</td></tr>");
	else legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$metalhof</td></tr>");
	$n=0;
	if ($number==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		//Thanks to Sichae for the next lines
		arsort($new_array);
		foreach($new_array AS $acctid => $value){
			$n=legacy_num($n)+1;
			if ($n>$min && $n<=$max){
				if ($acctid==$session['user']['acctid']) legacy_rawoutput("<tr class='trhilight'><td>");
				else legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td>");
				$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=".$acctid;
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				$name=$row['name'];
				$allprefshof=unserialize(legacy_get_module_pref('allprefs','metalmine',$acctid));
				$bird=$allprefshof['canary'];
				if ($bird=="") $bird=legacy_translate_inline("None");
				output_notl("`&%s",$n);
				legacy_rawoutput("</td><td>");
				output_notl("`&%s",$name);
				legacy_rawoutput("</td><td><center>");
				output_notl("`@%s",$value);
				if ($op=="metalhof"){
					legacy_rawoutput("</center></td><td><center>");
					output_notl("`^%s",$bird);
				}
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