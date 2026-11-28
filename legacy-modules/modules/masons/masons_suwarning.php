<?php
function masons_suwarning(){
	masons_masonnav1();
	masons_superdiscipline();
	$who = httpget('who');
	if ($who==""){
		output("`^Which `&M`)ason`^ would you like to discipline?`n`n");
		$subop = httpget('subop');
		if ($subop!="search"){
			$search = legacy_translate_inline("Search");
			legacy_rawoutput("<form action='runmodule.php?module=masons&op=superuserwarning&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
			legacy_addnav("","runmodule.php?module=masons&op=superuserwarning&subop=search");
			legacy_addnav("Warning");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=superuserwarning");
			legacy_rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
		}else{
			legacy_addnav("Discipline");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=superuserwarning");
			$search = "%";
			$name = httppost('name');
			for ($i=0;$i<strlen($name);$i++){
				$search.=substr($name,$i,1)."%";
			}
			$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name,login FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE (locked=0 AND name LIKE '$search') AND acctid = userid AND modulename = 'masons' AND setting = 'masonnumber' AND value > 0 ORDER BY (0-value)";
			$result = db_query($sql);
			$max = db_num_rows($result);
			if ($max > 100) {
				output("`n`n`&There are too many `&M`)asons `&to pick from.");
				output("Please choose from the first couple...`n");
				$max = 100;
			}
			if ($max < 1) output("`&There are no `&M`)asons`& by that name. Please try to search again.`n`n");
			if ($max >0) $n = legacy_translate_inline("");
				legacy_rawoutput("<table border=0 cellpadding=0><tr><td>$n</td><td>$lev</td></tr>");
				for ($i=0;$i<$max;$i++){
					$row = db_fetch_assoc($result);
					legacy_rawoutput("<tr><td><a href='runmodule.php?module=masons&op=superuserwarning&who=".rawurlencode($row['login'])."'>");
					output_notl("%s", $row['name']);
					legacy_rawoutput("</a></td><td>{$row['level']}</td></tr>");
					legacy_addnav("","runmodule.php?module=masons&op=superuserwarning&who=".rawurlencode($row['login']));
				}
			legacy_rawoutput("</table>");
		}
	}else{
		$sql = "SELECT name,acctid FROM " . db_prefix("accounts") . " WHERE login='$who'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$id = $row['acctid'];
		$name = $row['name'];
		output("`^Which Discipline will you administer to %s`^?",$name);
		legacy_addnav("Masons To Discipline");
		legacy_addnav("Search Again","runmodule.php?module=masons&op=superuserwarning");
		legacy_addnav("Discipline Actions");
		legacy_addnav("1. Warning for Sharing","runmodule.php?module=masons&op=warningsharing");
		legacy_addnav("2. Warning Nonspecific","runmodule.php?module=masons&op=nonspecwarning");
		legacy_addnav("3. Dismissal for Sharing","runmodule.php?module=masons&op=dismisssharing");
		legacy_addnav("4. Dismissal Nonspecific","runmodule.php?module=masons&op=nonspecdismiss");
		legacy_set_module_setting("disciplinename",$name);
		legacy_set_module_setting("disciplineid",$id);
	}
}
?>