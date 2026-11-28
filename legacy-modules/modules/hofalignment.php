<?php

function hofalignment_getmoduleinfo(){
	$infos = array(
		"name"=>"Alignment in HOF",
		"version"=>"1.0",
		"author"=>"`2Oliver Brendel",
		"category"=>"General",
		"download"=>"",
		"description"=>"Show the most good or evil in the HOF",
		"requires"=>array(
		"alignment"=>"1.72|WebPixie<br> `#Lonny Luberts<br>`^and Chris Vorndran",
		), 
	);
	return $infos;
}
function hofalignment_install(){
	module_addhook("header-hof");
	return true;
}
function hofalignment_uninstall(){
	return true;
}
function hofalignment_dohook($hookname,$args)
{
	global $session;
	switch($hookname){
	case "header-hof":
		legacy_addnav("Alignment");
		legacy_addnav("Most Good Guys","runmodule.php?module=hofalignment&op=good");
		legacy_addnav("Most Evil Guys","runmodule.php?module=hofalignment&op=evil");
		break;
	}
	return $args;
}

function hofalignment_run(){
	global $session;
	$op=httpget('op');
	$evilalign = legacy_get_module_setting('evilalign','alignment');
	$goodalign = legacy_get_module_setting('goodalign','alignment');
	//$useralign = get_module_pref('alignment','alignment');
	switch ($op) { //+0 in the query to convert to integer, thanks to xchrisx
		case "good":
			page_header("Best servants of the Good");
			$title="Best servants of the Good";
			$select="AND b.value>=$goodalign AND (a.locked=0 AND (a.superuser & ".SU_HIDE_FROM_LEADERBOARD.") = 0)ORDER BY b.value+0 DESC;";
		break;
		case "evil":
			page_header("Best servants of the Evil");
			$title="Best servants of the Evil";
			$select="AND b.value<=$evilalign AND (a.locked=0 AND (a.superuser & ".SU_HIDE_FROM_LEADERBOARD.") = 0)ORDER BY b.value+0 ASC;";
			break;
		default:
			page_header("Best servants of the Good");
			$title="Best servants of the Good";
			$select="AND b.value>=$goodalign AND (a.locked=0 AND (a.superuser & ".SU_HIDE_FROM_LEADERBOARD.") = 0)ORDER BY b.value+0 DESC;";
			break;
	}
	$sql="SELECT a.name as name, a.level as level, a.race as data1, b.value as data2 FROM ".db_prefix("accounts")." AS a INNER JOIN ".db_prefix("module_userprefs")." AS b ON a.acctid=b.userid WHERE b.modulename='alignment' AND b.setting='alignment' $select";
	hof_alignment_display_table(legacy_translate_inline($title),$sql,false,false,array("Race"));
	legacy_addnav("Back to HOF","hof.php");
	legacy_addnav("Refresh","runmodule.php?module=hofalignment&op=$op");
	if ($op=="evil") 
		legacy_addnav("Most Good Guys","runmodule.php?module=hofalignment&op=good");
	else
		legacy_addnav("Most Evil Guys","runmodule.php?module=hofalignment&op=evil");
	page_footer();

	return true;
}

//taken from HOF.php
function hof_alignment_display_table($title, $sql, $none=false, $foot=false,
		$data_header=false, $tag=false, $translate=false)
{
	global $session, $from, $to, $page, $playersperpage, $totalplayers;
	$from=1;
	$title = legacy_translate_inline($title);
	if ($foot !== false) $foot = legacy_translate_inline($foot);
	if ($none !== false) $none = legacy_translate_inline($none);
	else $none = legacy_translate_inline("No players found.");
	if ($data_header !== false) {
		$data_header = legacy_translate_inline($data_header);
		reset ($data_header);
	}
	if ($tag !== false) $tag = legacy_translate_inline($tag);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	if ($totalplayers > $playersperpage) {
		output("`c`b`^%s`0`b `7(Page %s: %s-%s of %s)`0`c`n", $title, $page, $from, $to, $totalplayers);
	} else {
		output("`c`b`^%s`0`b`c`n", $title);
	}
	legacy_rawoutput("<table cellspacing='0' cellpadding='2' align='center'>");
	legacy_rawoutput("<tr class='trhead'>");
	output_notl("<td>`b$rank`b</td><td>`b$name`b</td>", true);
	if ($data_header !== false) {
		for ($i = 0; $i < count($data_header); $i++) {
			output_notl("<td>`b{$data_header[$i]}`b</td>", true);
		}
	}
	$result = db_query($sql);
	if (db_num_rows($result)==0){
		$size = ($data_header === false) ? 2 : 2+count($data_header);
		output_notl("<tr class='trlight'><td colspan='$size' align='center'>`&$none`0</td></tr>",true);
	} else {
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='hilight'>");
			} else {
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'>");
			}
			output_notl("<td>%s</td><td>`&%s`0</td>",(legacy_num($i)+legacy_num($from)), $row['name'], true);
			if ($data_header !== false) {
				for ($j = 0; $j < count($data_header); $j++) {
					$id = "data" . (legacy_num($j)+1);
					$val = $row[$id];
					if (isset($translate[$id]) &&
							$translate[$id] == 1 && !is_numeric($val)) {
						$val = legacy_translate_inline($val);
					}
					if ($tag !== false) $val = $val . " " . $tag[$j];
					output_notl("<td align='right'>%s</td>", $val, true);
				}
			}
			legacy_rawoutput("</tr>");
		}
	}
	legacy_rawoutput("</table>");
	if ($foot !== false) output_notl("`n`c%s`c", $foot);
}
?>
