<?php
function orchard_hof() {
	global $session;
	page_header("Hall of Fame");
	$names=array("","`\$Apple","`QOrange","`6Pear","`QApricot","`^Banana","`QPeach","`5Plum","`qFig","`^Mango","`\$Cherry","`QTangerine","`^Grapefruit","`^Lemon","`@Avocado","`2Lime","`\$Pomegranate","`qKiwi","`4Cranberry","`^Star Fruit","`@Dragon`\$fruit");
	$perpage = legacy_get_module_setting('perpage');
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$first = (legacy_num($subop)-1)*legacy_num($perpage);
	//This unserializes the pref to count the number of players with trees so we can set up pages, thanks to Danbi for helping with it
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$total=0;
	$new_array = array();
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefs=unserialize(legacy_get_module_pref('allprefs','orchard',$row['acctid']));
		if ($allprefs['tree']>0) {
			$total=legacy_num($total)+1;
			$new_array[$row['name']] = $allprefs['tree'];
		}
	}
	legacy_addnav("Pages");
	$totalpages=ceil(legacy_num($total)/legacy_num($perpage));
	if ($totalpages>1){
		for($i = 0; $i < $totalpages; $i++) {
			$j=legacy_num($i)+1;
			$minpage = ((legacy_num($j)-1)*legacy_num($perpage))+1;
			$maxpage = legacy_num($perpage)*legacy_num($j);
			if ($maxpage>$total) $maxpage=$total;
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=orchard&op=hof&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=orchard&op=hof&subop=$j");
		}
	}
	$name = legacy_translate_inline("Name");
	$tree = legacy_translate_inline("Best Tree");
	$none = legacy_translate_inline("No Trees Found");
	output("`c`b`@Greatest `qArborists`@ in the Land`b`c");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$name</td><td>$tree</td></tr>");
	$n=0;
	if ($total==0) output_notl("<tr class='trlight'><td colspan='2' align='center'>`&$none`0</td></tr>",true);
	else{
		//Thanks to Sichae for the next lines
		arsort($new_array);
		foreach($new_array AS $name => $value){
			$n=legacy_num($n)+1;
			if ($n>$first && $n<=(legacy_num($subop)*legacy_num($perpage))){
				if ($name==$session['user']['name']) legacy_rawoutput("<tr class='trhilight'><td>");
				else legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td>");
				output_notl("`&%s`0",$name);
				legacy_rawoutput("</td><td><center>");
				output_notl("`@%s`0",$names[$value]);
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