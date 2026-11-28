<?php
function allprefseditor_getmoduleinfo(){
	$info = array(
		"name"=>"Allprefs Editor",
		"version"=>"1.0",
		"author"=>"DaveS",
		"category"=>"Administrative",
		"download"=>"",
	);
	return $info;
}
function allprefseditor_install(){
	module_addhook("footer-user");
	module_addhook("superuser");
	return true;
}
function allprefseditor_uninstall(){
	return true;
}
function allprefseditor_dohook($hookname,$args){
	global $session;
	$id = httpget('userid');
	if ($id=="") $id=1;
	$op = httpget('op');	
	switch($hookname){
		case "footer-user":
			$id = httpget('userid');
			if ($id=="") $id=1;
			$op = httpget('op');
			if ($op=="edit"){
				legacy_addnav("Operations");
				legacy_addnav("Allprefs Editors","runmodule.php?module=allprefseditor&userid=$id");
			}
		break;
		case "superuser":
			if ($session['user']['superuser'] & SU_EDIT_USERS){
				legacy_addnav("Editors");
				legacy_addnav("Allprefs Editor","runmodule.php?module=allprefseditor&userid=$id");
			}
		break;
	}
	return $args;
}
function allprefseditor_run(){
page_header("Allprefs Editor");
$id = httpget('userid');
legacy_addnav("Navigation");
legacy_addnav("Return to the Grotto","superuser.php");
villagenav();
legacy_addnav("Edit user","user.php?op=edit&userid=$id");
modulehook("allprefs");
allprefseditor_search();
page_footer();
}
function allprefseditor_search(){
	$id = httpget('userid');
	if ($id=="") $id=1;
	$sql1 = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$id'";
	$result1 = db_query($sql1);
	$row1 = db_fetch_assoc($result1);
	output("`^`c`bCurrent User:`b`0 %s`c",$row1['name']);
	$subop1 = httpget('subop1');
	output("`nSearch for Another Player: ");
	$search = legacy_translate_inline("Search");
	legacy_rawoutput("<form action='runmodule.php?module=allprefseditor&subop1=search&userid=$id' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
	legacy_addnav("","runmodule.php?module=allprefseditor&subop1=search&userid=$id");
	if ($subop1=="search"){
		$search = "%";
		$name = httppost('name');
		for ($i=0;$i<strlen($name);$i++){
			$search.=substr($name,$i,1)."%";
		}
		$sql = "SELECT acctid,name,level,login FROM " . db_prefix("accounts") . " WHERE (locked=0 AND name LIKE '$search') ORDER BY level DESC";
		$result = db_query($sql);
		$max = db_num_rows($result);
		if ($max > 100) {
			output("^Listing first 100:");
			$max = 100;
		}
		$o = legacy_translate_inline("Op");
		$n = legacy_translate_inline("Name");
		$l = legacy_translate_inline("Login");
		$a = legacy_translate_inline("AcctID");
		$le = legacy_translate_inline("Level");
		legacy_rawoutput("<table align=center> <tr class='trhead'><td>$o</td><td>$n</td><td>$l</td><td>$a</td><td>$le</td></tr>");
		for ($i=0;$i<$max;$i++){
			$n=legacy_num($n)+1;
			$row = db_fetch_assoc($result);
			$playerid=$row['acctid'];
			legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td><a href='runmodule.php?module=allprefseditor&userid=$playerid'>");
			output_notl("[ Edit ]");
			legacy_rawoutput("</a></td><td>");
			output_notl("`&%s", $row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("%s", $row['login']);
			legacy_rawoutput("</td><td align=center>");
			output_notl("%s", $row['acctid']);
			legacy_rawoutput("</td><td align=center>");
			output_notl("`^%s", $row['level']);
			legacy_rawoutput("</td></tr>");
			legacy_addnav("","runmodule.php?module=allprefseditor&userid=$playerid");
		}
		legacy_rawoutput("</table>");
	}
}
?>