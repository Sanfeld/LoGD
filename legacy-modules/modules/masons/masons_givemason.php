<?php
function masons_givemason(){
	global $session;
	masons_masonnav1();
	$who = httpget('who');
	if ($who==""){
		output("`&Who would you like to help?`n`n");
		$subop = httpget('subop');
		if ($subop!="search"){
			$search = legacy_translate_inline("Search");
			legacy_rawoutput("<form action='runmodule.php?module=masons&op=givemason&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
			legacy_addnav("","runmodule.php?module=masons&op=givemason&subop=search");
			legacy_addnav("Give to Mason");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givemason");
			legacy_rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
		}else{
			legacy_addnav("Give to Mason");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givemason");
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
			$n = legacy_translate_inline("");
			if ($max < 1) output("`&There are no `&M`)asons`& by that name. Please try to search again.`n`n");
			legacy_rawoutput("<table border=0 cellpadding=0><tr><td>$n</td></tr>");
			for ($i=0;$i<$max;$i++){
				$row = db_fetch_assoc($result);
				legacy_rawoutput("<tr><td><a href='runmodule.php?module=masons&op=givemason&who=".rawurlencode($row['login'])."'>");
				output_notl("%s", $row['name']);
				legacy_rawoutput("</a></td><td></tr>");
				legacy_addnav("","runmodule.php?module=masons&op=givemason&who=".rawurlencode($row['login']));
			}
		legacy_rawoutput("</table>");
		}
	}else{
		$sql = "SELECT name,acctid FROM " . db_prefix("accounts") . " WHERE login='$who'";
		$result = db_query($sql);
		if (db_num_rows($result)>0){
			$row = db_fetch_assoc($result);
			$id = $row['acctid'];
			$name = $row['name'];
			output("`&What benefit would you like to give to %s`&?",$name);
			legacy_addnav("Search");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givemason");
			legacy_addnav("Gift Benefits");
			$dragonkills=$session['user']['dragonkills'];
			$dkstart=legacy_get_module_setting("dkstart");
			$mgturns=legacy_get_module_setting("mgturns");
			$mggold=legacy_get_module_setting("mggold");
			$mghps=legacy_get_module_setting("mghps");
			$mggems=legacy_get_module_setting("mggems");
			$mgfavor=legacy_get_module_setting("mgfavor");
			$mgcharm=legacy_get_module_setting("mgcharm");
			$mgtrav=legacy_get_module_setting("mgtrav");
			$mghealpot=legacy_get_module_setting("mghealpot");
			$mgtorment=legacy_get_module_setting("mgtorment");
			$mgimpdef=legacy_get_module_setting("mgimpdef");
			$mgimpatk=legacy_get_module_setting("mgimpatk");
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			$dksincego=$allprefs['dksincego'];
			if ((($dkstart==0&&$dragonkills>=$mgturns) || ($dksincego>=$mgturns))&&($mgturns>=0)) legacy_addnav("`@Peace","runmodule.php?module=masons&op=givepeace");
			if ((($dkstart==0&&$dragonkills>=$mggold) || ($dksincego>=$mggold))&&($mggold>=0)) legacy_addnav("`^Wealth","runmodule.php?module=masons&op=givewealth");
			if ((($dkstart==0&&$dragonkills>=$mghps) || ($dksincego>=$mghps))&&($mghps>=0)) legacy_addnav("`&Health","runmodule.php?module=masons&op=givehealth");
			if ((($dkstart==0&&$dragonkills>=$mggems) || ($dksincego>=$mggems))&&($mggems>=0)) legacy_addnav("`%Sparkle","runmodule.php?module=masons&op=givesparkle");
			if ((($dkstart==0&&$dragonkills>=$mgfavor) || ($dksincego>=$mgfavor))&&($mgfavor>=0)) legacy_addnav("`\$Occult","runmodule.php?module=masons&op=giveoccult");
			if ((($dkstart==0&&$dragonkills>=$mgcharm)|| ($dksincego>=$mgcharm))&&($mgcharm>=0)) legacy_addnav("`&Charisma","runmodule.php?module=masons&op=givecharisma");
			if ((is_module_active('cities'))&&(($dkstart==0&&$dragonkills>=$mgtrav)|| ($dksincego>=$mgtrav))&&($mgtrav>=0)) legacy_addnav("`QTravel","runmodule.php?module=masons&op=givetravel");
			if ((is_module_active('potions'))&&(($dkstart==0&&$dragonkills>=$mghealpot)|| ($dksincego>=$mghealpot))&&($mghealpot>=0)) legacy_addnav("`@Pure `!Health","runmodule.php?module=masons&op=givepurehealth");
			if ((($dkstart==0&&$dragonkills>=$mgtorment)|| ($dksincego>=$mgtorment))&&($mgtorment>=0)) legacy_addnav("`\$Afterlife","runmodule.php?module=masons&op=giveafterlife");
			if ((($dkstart==0&&$dragonkills>=$mgimpdef)|| ($dksincego>=$mgimpdef))&&($mgimpdef>=0)) legacy_addnav("`2Dexterity","runmodule.php?module=masons&op=givedexterity");
			if ((($dkstart==0&&$dragonkills>=$mgimpatk)|| ($dksincego>=$mgimpatk))&&($mgimpatk>=0)) legacy_addnav("`@Strength","runmodule.php?module=masons&op=givestrength");
			$allprefs['gifttoname']=$name;
			$allprefs['gifttoid']=$id;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}else output("'`7 don't know anyone named that.'");
	}
}
?>