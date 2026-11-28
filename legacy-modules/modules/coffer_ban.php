<?php

function coffer_ban_getmoduleinfo(){
	$info = array(
		"name"=>"Dwellings Coffer Ban",
		"author"=>"Chris Vorndran",
		"version"=>"1.0",
		"category"=>"Dwellings",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1120",
		"prefs-dwellings"=>array(
			"Coffer Ban - Dwelling Prefs,title",
			"banlist"=>"Those that have been banned in this particular dwelling,viewonly|",
		),
		"prefs-dwellingtypes"=>array(
			"Coffer Ban - Type Settings,title",
				"allow-ban"=>"Does this dwelling type allow coffer banning?,bool|1",
		),
	);
	return $info;
}
function coffer_ban_install(){
	module_addhook("dwellings-sold");
	module_addhook("dwellings-inside");
	module_addhook("dwellings-manage");
	return true;
}
function coffer_ban_uninstall(){
	return true;
}
function coffer_ban_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "dwellings-sold":
			$banlist = array();
			legacy_set_module_objpref("dwellings",$args['dwid'],"banlist",serialize($banlist),"coffer_ban");
			break;
		case "dwellings-inside":
			$banlist = unserialize(legacy_get_module_objpref("dwellings",$args['dwid'],"banlist","coffer_ban"));
			if (!is_array($banlist)) {
				$banlist = array();
				legacy_set_module_objpref("dwellings",$args['dwid'],"banlist",serialize($banlist),"coffer_ban");
			}
			if (in_array($session['user']['acctid'],$banlist)) 
				legacy_blocknav("runmodule.php?module=dwellings&op=coffers",true);
			break;
		case "dwellings-manage":
			$typeid = legacy_get_module_setting("typeid",$args['type']);
			if (legacy_get_module_objpref("dwellingtypes",$typeid,"allow-ban","coffer_ban"))
				legacy_addnav("Coffer Ban","runmodule.php?module=coffer_ban&dwid=".$args['dwid']);
			break;
	}
	return $args;
}
function coffer_ban_run(){
	global $session;
	$dwid = (int)httpget('dwid');
	$id = httpget('id');
	$op = httpget('op');
	$banlist = unserialize(legacy_get_module_objpref("dwellings",$dwid,"banlist","coffer_ban"));
	if (!is_array($banlist)) {
		$banlist = array();
		legacy_set_module_objpref("dwellings",$dwid,"banlist",serialize($banlist),"coffer_ban");
	}
	page_header("Coffer Bans");
	
	switch($op){
		case "ban":
			if(httppost('submit')){
				$banlist[$id] = $id;
				output("User has been banned from using your coffers.`n`n");
				$subj = sprintf_translate("%s has issued a coffer ban!",$session['user']['name']);
				require_once("lib/systemmail.php");
				require_once("lib/nltoappon.php");
				systemmail($id,$subj,nltoappon(stripslashes(httppost('message'))));
				legacy_set_module_objpref("dwellings",$dwid,"banlist",serialize($banlist),"coffer_ban");
			}else{
				output("Please provide a reason for the banning.");
				output("This reason shall be mailed to the user, so they can better ascertain why they lost their coffer access.`n`n");
				legacy_rawoutput("<form action='runmodule.php?module=coffer_ban&op=ban&id=$id&dwid=$dwid' method='post'>");
				legacy_rawoutput("<textarea name='message' cols='60' rows='10'></textarea><br/>");
				legacy_rawoutput("<input type='submit' name='submit' class='button' value='".legacy_translate_inline("Submit")."'></form>");
			}
			legacy_addnav("","runmodule.php?module=coffer_ban&op=ban&id=$id&dwid=$dwid");
			break;
		case "remove":
			unset($banlist[$id]);
			output("User has been removed from the ban list.`n`n");
			legacy_set_module_objpref("dwellings",$dwid,"banlist",serialize($banlist),"coffer_ban");
			break;
	}

	$sql = "SELECT name,keyowner,keyid FROM ".db_prefix("dwellingkeys")."
			INNER JOIN ".db_prefix("accounts")." ON keyowner=acctid
			WHERE dwid = $dwid 
			AND keyowner != ".$session['user']['acctid']." 
			ORDER BY keyid ASC";
	$res = db_query($sql);
	$num = legacy_translate_inline("Num");
	$owner = legacy_translate_inline("Owner");
	$ops = legacy_translate_inline("Ops");
	$ban = legacy_translate_inline("Ban");
	$remove = legacy_translate_inline("Remove");
	legacy_rawoutput("<table border='0' cellpadding='3' cellspacing='0' align='center'>");
	legacy_rawoutput("<tr class='trhead'><td>$num</td><td align=center>$owner</td><td align=center>$ops</td></tr>"); 
	$i = 0;
	debug($banlist);
	while($row = db_fetch_assoc($res)){
		$keyid = $row['keyowner'];
		legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
		output_notl(legacy_num($i)+1);
		legacy_rawoutput("</td><td>");
		output_notl($row['name']);
		legacy_rawoutput("</td><td>");
		if (!in_array($keyid,$banlist)){
			legacy_rawoutput("<a href='runmodule.php?module=coffer_ban&op=ban&id=$keyid&dwid=$dwid'>$ban</a>");
			legacy_addnav("","runmodule.php?module=coffer_ban&op=ban&id=$keyid&dwid=$dwid");
		}else{
			legacy_rawoutput("<a href='runmodule.php?module=coffer_ban&op=remove&id=$keyid&dwid=$dwid'>$remove</a>");
			legacy_addnav("","runmodule.php?module=coffer_ban&op=remove&id=$keyid&dwid=$dwid");
		}
		legacy_rawoutput("</td></tr>");
		$i++;
	}
	legacy_rawoutput("</table>");
	legacy_addnav("Return to Management","runmodule.php?module=dwellings&op=manage&dwid=$dwid");
	page_footer();
}
?>