<?php
function masons_donorlist(){
	global $session;
	$perpage = legacy_get_module_setting("perpage");
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$min = ((legacy_num($subop)-1)*legacy_num($perpage));
	$max = legacy_num($perpage)*legacy_num($subop);
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$number=0;
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefs=unserialize(legacy_get_module_pref('allprefs','masons',$row['acctid']));
		if ($allprefs['donated']>0) $number=legacy_num($number)+1;
	}
	$totalpages=ceil(legacy_num($number)/legacy_num($perpage));
	legacy_addnav("Pages");
	if ($totalpages>1){
		for($i = 0; $i < $totalpages; $i++) {
			$j=legacy_num($i)+1;
			$minpage = ((legacy_num($j)-1)*legacy_num($perpage))+1;
			$maxpage = legacy_num($perpage)*legacy_num($j);
			if ($maxpage>$number) $maxpage=$number;
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=masons&op=donorlist&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=masons&op=donorlist&subop=$j");
		}
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$donated = legacy_translate_inline("Total Amount Donated");
	$none = legacy_translate_inline("No Donations Received");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$donated</td></tr>");
	if ($number==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	else{
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		//Thanks to Sichae for the next lines
		$new_array = array();
		while($row = db_fetch_assoc($res)){
			$array = unserialize(legacy_get_module_pref('allprefs','masons',$row['acctid']));
			$new_array[$row['name']] = $array['donated'];
		}
		arsort($new_array);
		foreach($new_array AS $name => $value){
			if ($value>0){
			//End Sichae code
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
	}
	legacy_rawoutput("</table>");
	legacy_addnav("The Order");
	legacy_addnav("`&Donate To The Order","runmodule.php?module=masons&op=donate");
	legacy_addnav("`&Narmyan's Office","runmodule.php?module=masons&op=office");
	legacy_addnav("`&The Lounge","runmodule.php?module=masons&op=enter");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
}
?>