<?php
function masons_givenonmason(){
	global $session;
	masons_masonnav1();
	$who = httpget('who');
	if ($who==""){
		output("`&Who would you like to help?`n`n");
		$subop = httpget('subop');
		if ($subop!="search"){
			$search = legacy_translate_inline("Search");
			legacy_rawoutput("<form action='runmodule.php?module=masons&op=givenonmason&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
			legacy_addnav("","runmodule.php?module=masons&op=givenonmason&subop=search");
			legacy_addnav("Give to Non-Mason");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givenonmason");
			legacy_rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
		}else{
			legacy_addnav("Give to Non-Mason");
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givenonmason");
			$search = "%";
			$name = httppost('name');
			for ($i=0;$i<strlen($name);$i++){
				$search.=substr($name,$i,1)."%";
			}
			$sql = "SELECT name,level,login FROM " . db_prefix("accounts") . " WHERE (locked=0 AND name LIKE '$search') ORDER BY level DESC";
			$result = db_query($sql);
			$max = db_num_rows($result);
			if ($max > 100) {
				output("`n`n`&There are too many Villagers to pick from.");
				output("Please choose from the first couple...`n");
				$max = 100;
			}
			$n = legacy_translate_inline("");
			if ($max < 1) output("`&There are no Villagers by that name. Please try to search again.`n`n");
			legacy_rawoutput("<table border=0 cellpadding=0><tr><td>$n</td></tr>");
			for ($i=0;$i<$max;$i++){
				$row = db_fetch_assoc($result);
				legacy_rawoutput("<tr><td><a href='runmodule.php?module=masons&op=givenonmason&who=".rawurlencode($row['login'])."'>");
				output_notl("%s", $row['name']);
				legacy_rawoutput("</a></td><td></tr>");
				legacy_addnav("","runmodule.php?module=masons&op=givenonmason&who=".rawurlencode($row['login']));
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
			legacy_addnav("Search Again","runmodule.php?module=masons&op=givenonmason");
			legacy_addnav("Gift Benefits");
			$dkstart=legacy_get_module_setting("dkstart");
			$dragonkills=$session['user']['dragonkills'];
			$gturns=legacy_get_module_setting("gturns");
			$ggold=legacy_get_module_setting("ggold");
			$ghps=legacy_get_module_setting("ghps");
			$ggems=legacy_get_module_setting("ggems");
			$gfavor=legacy_get_module_setting("gfavor");
			$gcharm=legacy_get_module_setting("gcharm");
			$gtrav=legacy_get_module_setting("gtrav");
			$ghealpot=legacy_get_module_setting("ghealpot");
			$gtorment=legacy_get_module_setting("gtorment");
			$gimpdef=legacy_get_module_setting("gimpdef");
			$gimpatk=legacy_get_module_setting("gimpatk");
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			$dksincego=$allprefs['dksincego'];
			if ((($dkstart==0&&$dragonkills>=$gturns) || ($dksincego>=$gturns))&&($gturns>=0)) legacy_addnav("`@Peace","runmodule.php?module=masons&op=givepeace");
			if ((($dkstart==0&&$dragonkills>=$ggold) || ($dksincego>=$ggold))&&($ggold>=0)) legacy_addnav("`^Wealth","runmodule.php?module=masons&op=givewealth");
			if ((($dkstart==0&&$dragonkills>=$ghps) || ($dksincego>=$ghps))&&($ghps>=0)) legacy_addnav("`&Health","runmodule.php?module=masons&op=givehealth");
			if ((($dkstart==0&&$dragonkills>=$ggems) || ($dksincego>=$ggems))&&($ggems>=0)) legacy_addnav("`%Sparkle","runmodule.php?module=masons&op=givesparkle");
			if ((($dkstart==0&&$dragonkills>=$gfavor) || ($dksincego>=$gfavor))&&($gfavor>=0)) legacy_addnav("`\$Occult","runmodule.php?module=masons&op=giveoccult");
			if ((($dkstart==0&&$dragonkills>=$gcharm)|| ($dksincego>=$gcharm))&&($gcharm>=0)) legacy_addnav("`&Charisma","runmodule.php?module=masons&op=givecharisma");
			if ((is_module_active('cities'))&&(($dkstart==0&&$dragonkills>=$gtrav)|| ($dksincego>=$gtrav))&&($gtrav>=0)) legacy_addnav("`QTravel","runmodule.php?module=masons&op=givetravel");
			if ((is_module_active('potions'))&&(($dkstart==0&&$dragonkills>=$ghealpot)|| ($dksincego>=$ghealpot))&&($ghealpot>=0)) legacy_addnav("`@Pure `!Health","runmodule.php?module=masons&op=givepurehealth");
			if ((($dkstart==0&&$dragonkills>=$gtorment)|| ($dksincego>=$gtorment))&&($gtorment>=0)) legacy_addnav("`\$Afterlife","runmodule.php?module=masons&op=giveafterlife");
			if ((($dkstart==0&&$dragonkills>=$gimpdef)|| ($dksincego>=$gimpdef))&&($gimpdef>=0)) legacy_addnav("`2Dexterity","runmodule.php?module=masons&op=givedexterity");
			if ((($dkstart==0&&$dragonkills>=$gimpatk)|| ($dksincego>=$gimpatk))&&($gimpatk>=0)) legacy_addnav("`@Strength","runmodule.php?module=masons&op=givestrength");
			$allprefs['gifttoname']=$name;
			$allprefs['gifttoid']=$id;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}else output("'`7 don't know anyone named that.'");
	}
}
?>