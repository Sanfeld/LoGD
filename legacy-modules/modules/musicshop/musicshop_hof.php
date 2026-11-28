<?php
function musicshop_hof(){
	global $session;
	page_header("Hall of Fame");
	$perpage =legacy_get_module_setting("pp");
	if ($perpage==0) $perpage=40;
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$min = ((legacy_num($subop)-1)*legacy_num($perpage));
	$max = legacy_num($perpage)*legacy_num($subop);
	//This unserializes the pref to count the number of players with masteries so we can set up pages, thanks to Danbi for helping with it
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$number=0;
	$new_array = array();
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$array=unserialize(legacy_get_module_pref('allprefs','musicshop',$row['acctid']));
		if ($array['masterful']>0){
			$number=legacy_num($number)+1;
			$masterhof=legacy_num($array['masterful'])*15+legacy_num($array['nummastered']);
			$new_array[$row['acctid']] = $masterhof;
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
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=musicshop&op=hof&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=musicshop&op=hof&subop=$j");
		}
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$title = legacy_translate_inline("Title");
	$nummastered = legacy_translate_inline("Areas Mastered");
	$none = legacy_translate_inline("No Musicians Available");
	output("`b`c`@Most Talented Musicians In The Land`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$title</td><td>$nummastered</td></tr>");
	$n=0;
	if ($number==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		//Thanks to Sichae for the next lines
		arsort($new_array);
		foreach($new_array AS $id => $value){
			$n=legacy_num($n)+1;
			if ($n>$min && $n<=$max){
				$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid='$id'";
				$res = db_query($sql);
				$row = db_fetch_assoc($res);
				$name = $row['name'];
				$allprefs=unserialize(legacy_get_module_pref('allprefs','musicshop',$id));
				if ($name==$session['user']['name']) legacy_rawoutput("<tr class='trhilight'><td>");
				else legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td>");
				output_notl("%s.",$n);
				legacy_rawoutput("</td><td>");
				output_notl("`&%s`0",$name);
				legacy_rawoutput("</td><td>");
				$masterful=$allprefs['masterful'];
				if ($masterful>9) $newtitle="`5`bThe Ultimate Supreme Grandmaster of Music`b";
				elseif ($masterful==9) $newtitle="`6Third Level Supreme Grandmaster of Music";
				elseif ($masterful==8) $newtitle="`QSecond Level Supreme Grandmaster of Music";
				elseif ($masterful==7) $newtitle="`&First Level Supreme Grandmaster of Music";
				elseif ($masterful==6) $newtitle="`\$Third Level Grandmaster of Music";
				elseif ($masterful==5) $newtitle="`%Second Level Grandmaster of Music";
				elseif ($masterful==4) $newtitle="`!First Level Grandmaster of Music";
				elseif ($masterful==3) $newtitle="`#Third Level Master of Music";
				elseif ($masterful==2) $newtitle="`@Second Level Master of Music";
				elseif ($masterful==1) $newtitle="`^First Level Master of Music";
				else $newtitle="`^Disciple of Music";
				output_notl("`c`Q%s`c`0",$newtitle);
				legacy_rawoutput("</td><td>");
				output_notl("`c`b`Q%s`c`b`0",$allprefs['nummastered']);
				legacy_rawoutput("</td></tr>");
			}
		}
	}
	legacy_rawoutput("</table>");
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
}
?>