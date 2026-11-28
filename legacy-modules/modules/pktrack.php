<?php

function pktrack_getmoduleinfo(){
	$info = array(
		"name"=>"PK Tracking",
		"author"=>"Chris Vorndran",
		"version"=>"1.5",
		"category"=>"Stat Display",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=66",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will track the amount of PKs (Player Kills) that a user has, and generate a Hall of Fame page from the information.",
		"settings"=>array(
			"PK Tracking Settings,title",
			"pp"=>"Display how many results in the HoF page,int|50",
			"shz"=>"Show people with zero PKs,bool|1",
			"dispad"=>"Show superusers in HoF listing,enum,0,Yes,1,No|1",
			"This applies to even those that have the 'Account Never Expires' Flag,note",
		),
		"prefs"=>array(
			"PK Tracking Prefs,title",
			"count"=>"Amount of PKs (Player Kills),int|0",
		),
		);
	return $info;
}
function pktrack_install(){
	module_addhook("battle-victory");
	module_addhook("footer-hof");
	module_addhook("biostat");
	return true;
	}
function pktrack_uninstall(){
	return true;
}
function pktrack_dohook($hookname,$args){
	global $session;
	$count = legacy_get_module_pref("count");
	$char = httpget('char');
	switch ($hookname){

		case "battle-victory":
			if ($args['type'] == 'pvp'){
				$count++;
				legacy_set_module_pref("count",$count);
			}
			break;
		case "biostat":
			$sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE login='$char'";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$id = $row['acctid'];
			$cpk = legacy_get_module_pref("count","pktrack",$id);
			output("`^Player Kills: `@%s`0",$cpk);
			output_notl("`n");
			break;
		case "footer-hof":
			legacy_addnav("Warrior Rankings");
			legacy_addnav("Player Kills","runmodule.php?module=pktrack&op=hof");
			break;
		}
	return $args;
}
function pktrack_run(){
	global $session;
	$op = httpget('op');
	$page = httpget('page');
	if (legacy_get_module_setting("shz") == 1){
		$f = 0;
	}else{
		$f = 1;
	}
	if (legacy_get_module_setting("dispad") == 1){
		$hide = SU_HIDE_FROM_LEADERBOARD;
		$g = "AND ((superuser & $hide) = 0)";
	}else{
		$g = "";
	}
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");
			
	switch ($op){
		case "hof":
			page_header("Hall of Fame");
			$pp = legacy_get_module_setting("pp");
			$pageoffset = (int)$page;
			if ($pageoffset > 0) $pageoffset--;
			$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
			$from = legacy_num($pageoffset)+1;
			$limit = "LIMIT $pageoffset,$pp";
			$sql = "SELECT COUNT(userid) AS c FROM $mu 
					WHERE modulename = 'pktrack' 
					AND setting = 'count' 
					AND value >= '$f'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$total = $row['c'];
			if (legacy_num($from) + legacy_num($pp) < $total){
				$cond = legacy_num($pageoffset) + legacy_num($pp);
			}else{
				$cond = $total;
			}
			$sql = "SELECT $mu.value, $ac.name, $ac.level FROM $mu , $ac 
					WHERE acctid = userid 
					AND modulename = 'pktrack' 
					AND setting = 'count' 
					AND value >= '$f' $g 
					ORDER BY (value+0) DESC $limit";
			$result = db_query($sql);
			$count = db_num_rows($result);
			$rank = legacy_translate_inline("Rank");
			$name = legacy_translate_inline("Name");
			$pk = legacy_translate_inline("Player Kills");
			$ran = legacy_translate_inline("In PvP Range?");
			legacy_rawoutput("<big>");
			output("`c`b`^Fiercest Warriors in the Land`b`c`0`n");
			legacy_rawoutput("</big>");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$pk</td><td>$ran</td></tr>");
			if (db_num_rows($result)>0){
				$i = 0;
				while($row = db_fetch_assoc($result)){
					$i++;
					if ($row['name']==$session['user']['name']){
						legacy_rawoutput("<tr class='trhilight'><td>");
					} else {
						legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
					}
					output_notl("$i.");
					legacy_rawoutput("</td><td>");
					output_notl("`&%s`0",$row['name']);
					legacy_rawoutput("</td><td>");
					output_notl("`c`@%s`c`0",$row['value']);
					legacy_rawoutput("</td><td>");
					if ($row['level'] <= (legacy_num($session['user']['level'])+2) && $row['level'] >= (legacy_num($session['user']['level'])-1)){
						$q = legacy_translate_inline("Yes");
					}else{
						$q = legacy_translate_inline("No");
					}
					if ($row['name'] == $session['user']['name']) $q = legacy_translate_inline("N/A");
					output_notl("`c`@%s`c`0",$q);
					legacy_rawoutput("</td></tr>");
				}
			}
			legacy_rawoutput("</table>");
			if ($total>$pp){
				legacy_addnav("Pages");
				for ($p = 0; $p < $count && $cond; $p = legacy_num($p) + legacy_num( $pp)){
					legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$count)), "runmodule.php?module=pktrack&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
			}
		}
		break;
	}
legacy_addnav("Other");
legacy_addnav("Back to HoF", "hof.php");
villagenav();
page_footer();
}
?>