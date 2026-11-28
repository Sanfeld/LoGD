<?php 
	$owner = httpget('owner');
	$ac = db_prefix("accounts"); 
	$mu = db_prefix("module_userprefs");
	$sql = "SELECT $ac.name AS name,
			$ac.acctid AS acctid,
			$ac.level AS level,
			$ac.login AS login,
			$ac.laston AS laston,
			$ac.dragonkills AS dragonkills,
			$mu.userid FROM $mu 
			INNER JOIN $ac ON $ac.acctid = $mu.userid 
			WHERE $mu.setting = 'dwelling_saver'
			and $mu.value = $dwid 
			and $ac.loggedin = 0";
	$result = db_query($sql);
	$count = db_num_rows($result);
	$allowed = legacy_get_module_setting("maxsleep",$type);
	$hook = modulehook("dwellings-addsleepers",array("type"=>$row['type'],"dwid"=>$dwid,"allowed"=>$allowed));
	$allowed = $hook['allowed'];
	if($count >= $allowed){
	   output("There is no place for you to sleep here!  The following people are already taking up the available sleeping areas:`n`n");
		$name = legacy_translate_inline("Name");
		$level = legacy_translate_inline("Level");
		$dks = legacy_translate_inline("Dragon kills");		
		$laston = legacy_translate_inline("Last on");
		legacy_rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>");
		legacy_rawoutput("<tr class='trhead'><td>$name</td><td>$level</td><td>$dks</td><td>$laston</td></tr>");
		$i = 0;
		while($row = db_fetch_assoc($result)){
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
			output_notl("%s",$row['name']);
			if($owner==1){
				$kickout = legacy_translate_inline("`$(Kick out)");
				legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=kickout&who={$row['acctid']}&dwid=$dwid>$kickout</a>");
				legacy_addnav("","runmodule.php?module=dwellings&op=kickout&who={$row['acctid']}&dwid=$dwid");
			}
			legacy_rawoutput("</td><td>");
			output_notl("%s",$row['level']);
			legacy_rawoutput("</td><td>");
			output_notl("%s",$row['dragonkills']);
			legacy_rawoutput("</td><td>");
			$laston = relativedate($row['laston']);
			output_notl("%s", $laston);
			legacy_rawoutput("</td></tr>");
			$i++;
		}
		legacy_rawoutput("</table>");
	}else{
		$loc = legacy_get_module_setting("logoutlocation");
		if ($session['user']['loggedin']){
			$session['user']['restorepage'] = "runmodule.php?module=dwellings&op=enter&dwid=$dwid";
			$sql = "UPDATE " . db_prefix("accounts") . " SET loggedin=0, location='".legacy_get_module_setting("logoutlocation")."',restorepage='{$session['user']['restorepage']}' WHERE acctid = ".$session['user']['acctid'];
			db_query($sql);
			invalidatedatacache("charlisthomepage");
			invalidatedatacache("list.php-warsonline");
			invalidatedatacache("dwellings-sleepers-$dwid");
			modulehook("player-logout");
		}
		$session = array();
		redirect("index.php");
	}
?>