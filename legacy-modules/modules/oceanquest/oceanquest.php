<?php
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	$op4 = httpget('op4');
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	require_once("modules/oceanquest/oceanquest_func.php");
	page_header("Ocean Quest");
	$knownmonsters = array('fishermanfight','fishcrew','fishshark','waterguardian','bear','pilinoriasoldier','reddragon','xavicon');
	if (in_array($op, $knownmonsters) || $op == "fight") {
		oceanquest_fight($op);
		die;
	}
	//villagenav();
	//addnav("Go to Pilinoria","runmodule.php?module=oceanquest&op=pilinoria&op2=landing");
if ($op=="docks") {
	require_once("modules/oceanquest/oceanquest_docks.php");
	oceanquest_docks();
}
//HoF Decree: HoF Hook
if ($op=="documents"){
	output("`b`c`^Hall of Fame Documents`b`c`7`n");
	output("You wander over to the document archives and can't figure out why you never noticed this before.");
	output("`n`nYou look through tons of records and papers that indicate how successful each individual in the kingdom is. It starts to get boring and you realize why you never came here before.");
	output("`n`nSuddenly, a slip of paper catches your eye.  This one seems interesting.  You flip it over and instantly recognize it...");
	output("`n`nYou've found one of the pieces of the `^Royal Decree of Passage`7!!");
	output("`n`nYou tuck the piece of paper away and start coughing.  Seems like you've inhaled a lot of dust.  You make a mental note to never come back here again.");
	apply_buff('buzzkill',array(
		"name"=>"`)Dust Cough",
		"rounds"=>10,
		"wearoff"=>"Your lungs clear.",
		"atkmod"=>.92,
		"roundmsg"=>"You're attack is weaker because you're still coughing.",
	));
	$allprefs['piece2']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Back to HoF","hof.php");
	villagenav();
}
//Healing the Decree: Healer Hook
if ($op=="healpaper"){
	page_header("Healer's Hut");
	output("`b`c`#Healer's Hut`b`c`n`3");
	if ($allprefs['healed']==2){
		if ($session['user']['gold']>=1000){
			output("You hand over your `^1000 gold`3 to the healer and then give him your precious `^4 pieces of the Decree of Passage`3 and hope for the best.");
			output("`n`n\"`6Come back tomorrow and it will be ready for you.`3\"");
			$allprefs['healed']=3;
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(1000);
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}else{
			output("You're a little short on gold right now. Perhaps you should come back later.");
		}
	}elseif($allprefs['healed']==3){
		output("You ask if your paper is healed yet and the healer just ignores you.  You ask again and he looks up and says \"`6What part of 'COME BACK TOMORROW' didn't you understand??`3\"");
		output("`n`nMaybe it'd be better if you just come back tomorrow.");
	}elseif($allprefs['healed']==4){
		$allprefs['healed']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("You come to pick up your `^Decree of Passage`3 and it's healed! Now it's time to board the `i`^Luckstar`i`3!!`n`n");
		legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/oceanquest/images/recovered.gif></td></tr></table></center><br>");
	}
	if (is_module_active("potions") && legacy_get_module_setting("movehealer","potions") == "1") $ret="village.php";
	else $ret="forest.php";
	legacy_addnav("Continue","healer.php?return=".$ret);
}
//Notarize: Bank Hook
if ($op=="notarize"){
	page_header("Ye Olde Bank");
	output("`c`b`^Ye Olde Bank`c`b`6");
	output("You pull out your `^Royal Decree of Passage`6 and `@Elessa`6 looks it over. `n`n\"`@Yes, this is an official decree and I can notarize this document.");
	if ($session['use']['goldinbank']>10000){
		output("Luckily for you, notarization for clients with more than `^10,000 gold`@ in the bank can receive free notarization.`6\"");
		legacy_addnav("Notarize","runmodule.php?module=oceanquest&op=notarypay&op2=1");
	}else{
		output("Unfortunately, only clients with more than `^10,000 gold`@ in the bank can receive free notarization.  Otherwise, it will cost you `^500 gold`@ for me to do that for you.`6\"");
		legacy_addnav("Notarize","runmodule.php?module=oceanquest&op=notarypay&op2=2");
	}
	legacy_addnav("Back to the Bank","bank.php");
}
if ($op=="notarypay"){
	page_header("Ye Olde Bank");
	output("`c`b`^Ye Olde Bank`c`b`6");
	if ($op2==2){
		if ($session['user']['gold']>=500){
			output("You hand over `^500 gold`6 and");
			$op2=1;
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(500);
		}elseif ($session['user']['goldinbank']>=500){
			output("`@Elessa`6 takes the `^500 gold`6 from your bank account.");
			$op2=1;
			$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) - legacy_num(500);
		}else{
			output("`@Elessa `6explains the part about requiring you to maintain `^10,000 gold`6 in your account or pay `^500 gold`6 to have documents notarized. She points out how you have neither.");
		}
	}
	if ($op2==1){
		output("`6She pulls out a large Notary Seal and takes your `^Decree of Passage`6 and clamps down on the bottom left corner.");
		output("She hands it back to you with a smile. \"`@Anything else I can do for you?`6\"`n`n");
		legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/oceanquest/images/notarized.gif></td></tr></table></center><br>");
		$allprefs['notary']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	legacy_addnav("Back to the Bank","bank.php");
}
if ($op=="explore") {
	// oceanquest_explore.php was missing from this copy of the module.
	if (is_file("modules/oceanquest/oceanquest_explore.php")) {
		require_once("modules/oceanquest/oceanquest_explore.php");
		oceanquest_explore();
	} else {
		output("`2The sea is too rough to explore today. Perhaps another time.`n`n");
		legacy_addnav("Back to the Docks","runmodule.php?module=oceanquest&op=docks");
	}
}
if ($op=="fishingexpedition"){
	require_once("modules/oceanquest/oceanquest_fishingexpedition.php");
	oceanquest_fishingexpedition();
}
if ($op=="sailing"){
	require_once("modules/oceanquest/oceanquest_sailing.php");
	oceanquest_sailing();
}
if ($op=="island"){
	require_once("modules/oceanquest/oceanquest_island.php");
	oceanquest_island();
}
if ($op=="pilinoria"){
	require_once("modules/oceanquest/oceanquest_pilinoria.php");
	oceanquest_pilinoria();
}
if ($op=="throne"){
	require_once("modules/oceanquest/oceanquest_throne.php");
	oceanquest_throne();
}
if ($op=="hof"){
	page_header("Hall of Fame");
	$page = httpget('page');
	$pp = 40;
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	if ($op2==1) $sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'oceanquest' AND setting = 'bearkills' AND value > 0";
	else $sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'oceanquest' AND setting = 'trades' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	if ($op2==1) $sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'oceanquest' AND setting = 'bearkills' AND value > 0 ORDER BY (value+0) DESC $limit";
	else $sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'oceanquest' AND setting = 'trades' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	if ($op2==1){
		$total = legacy_translate_inline("Bears Defeated");
		$none = legacy_translate_inline("No Bears Killed");
		output("`b`c`@Greatest Bear Slayers in the Land`c`b`n");
	}else{
		$total = legacy_translate_inline("Trades");
		$none = legacy_translate_inline("No Trades Made");
		output("`b`c`@Greatest Traders in the Land`c`b`n");
	}
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$total</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
	else{
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`^%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`^%s`c`b`0",$row['value']);
			legacy_rawoutput("</td></tr>");
        }
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=oceanquest&op=hof&op2=$op2&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	villagenav();
}
page_footer();
?>