<?php
	global $session;

	$op = httpget("op");
	$type = httpget("type");
	if(!isset($_POST['action']))
		$action = httpget("action");

	page_header("Clan Buffs Vault");

	switch($op){

		case "enter":
			if(legacy_get_module_objpref("clans", $session['user']['clanid'],"buffactive")==0){
				legacy_addnav("Clan Buffs");
				legacy_addnav(array("Activate Clan Buff (`5%s Gems`0)",legacy_get_module_setting("buffaprice")),"runmodule.php?module=clanbuffs&op=activate&type=buff");
				legacy_addnav("~");
				output("`!Clan buffs are extremely expensive, but potentially very powerful assets.`0`n");
				output("`!There are a total of `^%s`! gems in your clan bank.`0`n", legacy_get_module_objpref("clans", $session['user']['clanid'],"gems"));
			}
			else{
				calculate_level();
				if (legacy_get_module_objpref("clans", $session['user']['clanid'],"ultactive")==0){
				legacy_addnav("Clan Buffs");
				legacy_addnav("Deposit Gems","runmodule.php?module=clanbuffs&op=deposit");
				} else {
					output ("`b`LDon't deposit any gems here, they will be wasted as Clan Buff is at full strength!`b`n");
					  }
				if ($session['user']['clanrank']>=31) {
				if (legacy_get_module_setting("allowatk")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"atkactive")==0){
					legacy_addnav(array("Activate Atk Mult (`5%s Gems`0)",legacy_get_module_setting("atkaprice")),"runmodule.php?module=clanbuffs&op=activate&type=atk");
				}elseif (legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel")<legacy_get_module_setting("maxatk")){
					legacy_addnav(array("Upgrade Atk Mult (`5%s Gems`0)",legacy_num(legacy_get_module_setting("atkbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel"))+1)*legacy_num(legacy_get_module_setting("atkinc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=atk");
				} }

				if (legacy_get_module_setting("allowdef")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"defactive")==0){
					legacy_addnav(array("Activate Def Mult (`5%s Gems`0)",legacy_get_module_setting("defaprice")),"runmodule.php?module=clanbuffs&op=activate&type=def");
				}elseif (legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel")<legacy_get_module_setting("maxdef")){
					legacy_addnav(array("Upgrade Def Mult (`5%s Gems`0)",legacy_num(legacy_get_module_setting("defbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel"))+1)*legacy_num(legacy_get_module_setting("definc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=def");
				} }

				if (legacy_get_module_setting("allowdrain")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"drainactive")==0){
					legacy_addnav(array("Activate Drain HP (`5%s Gems`0)",legacy_get_module_setting("drainaprice")),"runmodule.php?module=clanbuffs&op=activate&type=drain");
				}elseif (legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel")<legacy_get_module_setting("maxdrain")){
					legacy_addnav(array("Upgrade Drain HP (`5%s Gems`0)",legacy_num(legacy_get_module_setting("drainbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel"))+1)*legacy_num(legacy_get_module_setting("draininc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=drain");
				} }

				if (legacy_get_module_setting("allowthorn")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"thornactive")==0){
					legacy_addnav(array("Activate Reflect (`5%s Gems`0)",legacy_get_module_setting("thornaprice")),"runmodule.php?module=clanbuffs&op=activate&type=thorn");
				}elseif (legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel")<legacy_get_module_setting("maxthorn")){
					legacy_addnav(array("Upgrade Reflect (`5%s Gems`0)",legacy_num(legacy_get_module_setting("thornbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel"))+1)*legacy_num(legacy_get_module_setting("thorninc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=thorn");
				} }

				if (legacy_get_module_setting("allowregen")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"regenactive")==0){
					legacy_addnav(array("Activate Regen (`5%s Gems`0)",legacy_get_module_setting("regenaprice")),"runmodule.php?module=clanbuffs&op=activate&type=regen");
				}elseif (legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel")<legacy_get_module_setting("maxregen")){
					legacy_addnav(array("Upgrade Regen (`5%s Gems`0)",legacy_num(legacy_get_module_setting("regenbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel"))+1)*legacy_num(legacy_get_module_setting("regeninc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=regen");
				} }

				if (legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel")<legacy_get_module_setting("maxround")){
					legacy_addnav(array("Upgrade Duration (`5%s Gems`0)",legacy_num(legacy_get_module_setting("roundbase"))+(legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel"))+1)*legacy_num(legacy_get_module_setting("roundinc"))),"runmodule.php?module=clanbuffs&op=upgrade&type=round");
				}

				if (legacy_get_module_setting("allowult")) {
				if (!legacy_get_module_objpref("clans", $session['user']['clanid'],"ultactive") && legacy_get_module_setting("allowult") && legacy_get_module_objpref("clans", $session['user']['clanid'],"ultready")){
					legacy_addnav(array("Infinite Duration (`5%s Gems`0)",legacy_get_module_setting("ultaprice")),"runmodule.php?module=clanbuffs&op=activate&type=ult");
				}				
				}}

                  	output("`!Clan buffs are extremely expensive, but potentially very powerful assets.`0`n");
			output("`!There are a total of `^%s`! gems in your clan bank.`0`n`n", legacy_get_module_objpref("clans", $session['user']['clanid'],"gems"));
                  	output("`!The stats of your clan's buff are as follows:`0`n");

				if (legacy_get_module_setting("allowatk")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"atkactive")){
					output("Attack Multiplier: `!`b%sx (Level %s)`b`0`n",1+legacy_num(legacy_get_module_setting("eatkbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel"))*legacy_num(legacy_get_module_setting("eatkinc")),legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel")==legacy_get_module_setting("maxatk")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel"));
				}else{
					output("Attack Multiplier: `b`)Not Active`b`0`n");
				} }

				if (legacy_get_module_setting("allowdef")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"defactive")){
					output("Defense Multiplier: `!`b%sx (Level %s)`b`0`n",1+legacy_num(legacy_get_module_setting("edefbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel"))*legacy_num(legacy_get_module_setting("edefinc")),legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel")==legacy_get_module_setting("maxdef")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel"));
				}else{
					output("Defense Multiplier: `b`)Not Active`b`0`n");
				} }

				if (legacy_get_module_setting("allowdrain")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"drainactive")){
					output("HP Drain: `!`b%s (Level %s)`b`0`n",100*(legacy_num(legacy_get_module_setting("edrainbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel"))*legacy_num(legacy_get_module_setting("edraininc")))."%",legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel")==legacy_get_module_setting("maxdrain")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel"));
				}else{
					output("HP Drain: `b`)Not Active`b`0`n");
				} }

				if (legacy_get_module_setting("allowthorn")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"thornactive")){
					output("Damage Reflection: `!`b%s (Level %s)`b`0`n",100*(legacy_num(legacy_get_module_setting("ethornbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel"))*legacy_num(legacy_get_module_setting("ethorninc")))."%",legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel")==legacy_get_module_setting("maxthorn")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel"));
				}else{
					output("Damage Reflection: `b`)Not Active`b`0`n");
				} }

				if (legacy_get_module_setting("allowregen")) {
				if(legacy_get_module_objpref("clans", $session['user']['clanid'],"regenactive")){
					output("Regeneration: `!`b%sHP/Level (Level %s)`b`0`n",legacy_num(legacy_get_module_setting("eregenbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel"))*legacy_num(legacy_get_module_setting("eregeninc")),legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel")==legacy_get_module_setting("maxregen")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel"));
				}else{
					output("Regeneration: `b`)Not Active`b`0`n");
				} }

				if(legacy_get_module_setting("allowult") && legacy_get_module_objpref("clans", $session['user']['clanid'],"ultactive")){
					output("Duration: `!`bInfinite (Level Max)`b`0`n");
				}else{
					output("Duration: `!`b%s Rounds (Level %s)`b`0`n",legacy_num(legacy_get_module_setting("eroundbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel"))*legacy_num(legacy_get_module_setting("eroundinc")),legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel")==legacy_get_module_setting("maxround")?"Max":legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel"));
				}
				$total=legacy_get_module_objpref("clans", $session['user']['clanid'],"totallevel")."%";
				if ($total==100) output("Total Strength: `b`@%s`b`0`n",$total);
				elseif ($total>=90) output("Total Strength: `b`2%s`b`0`n",$total);
				elseif ($total>=80) output("Total Strength: `b`!%s`b`0`n",$total);
				elseif ($total>=70) output("Total Strength: `b`1%s`b`0`n",$total);
				elseif ($total>=60) output("Total Strength: `b`^%s`b`0`n",$total);
				elseif ($total>=50) output("Total Strength: `b`6%s`b`0`n",$total);
				elseif ($total>=40) output("Total Strength: `&%s`0`n",$total);
				elseif ($total>=30) output("Total Strength: `%%s`0`n",$total);
				elseif ($total>=20) output("Total Strength: `\$%s`0`n",$total);
				elseif ($total>=10) output("Total Strength: `4%s`0`n",$total);
				else output("Total Strength: `)%s`0`n",$total);

				
			}		    
		break;


		case "activate":
			legacy_addnav("Return to Clan Buffs","runmodule.php?module=clanbuffs&op=enter");
			switch ($type) {
				case "buff":
					$text=legacy_translate_inline("become active.");
					break;
				case "atk":
					$text=legacy_translate_inline("increase your `!`battack power.");
					break;
				case "def":
					$text=legacy_translate_inline("increase your `!`bdefense power.");
					break;
				case "drain":
					$text=legacy_translate_inline("`!`bdrain the enemies life.");
					break;
				case "thorn":
					$text=legacy_translate_inline("`!`breflect damage.");
					break;
				case "regen":
					$text=legacy_translate_inline("`!`bregenerate your life.");
					break;
				case "ult":
					$text=legacy_translate_inline("now be `!`bpermanently active!");
					break;
			}
			$price=legacy_get_module_setting($type."aprice");
			$gems=legacy_get_module_objpref("clans", $session['user']['clanid'],"gems");
			if($gems>=$price){
				$gems= legacy_num($gems) - legacy_num($price);
				legacy_set_module_objpref("clans", $session['user']['clanid'],$type."active",1);
				legacy_set_module_objpref("clans", $session['user']['clanid'],"gems",$gems);
				output("You can feel the power of your clan's aura gathering around you.  Your clan's buff will now %s`b`0",$text);
				apply_clan_buff();
			} else {
				output("`\$Your clan bank doesn't have enough gems to purchase the activation!`0");
			}
		break;

		case "upgrade":
			legacy_addnav("Return to Clan Buffs","runmodule.php?module=clanbuffs&op=enter");
			switch ($type) {
				case "atk":
					$text=legacy_translate_inline("attack power");
					break;
				case "def":
					$text=legacy_translate_inline("defense power");
					break;
				case "drain":
					$text=legacy_translate_inline("drain power");
					break;
				case "thorn":
					$text=legacy_translate_inline("reflection power");
					break;
				case "regen":
					$text=legacy_translate_inline("regeneration power");
					break;
				case "round":
					$text=legacy_translate_inline("duration");
					break;
			}
			
			$level=legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],$type."level"))+1;
			$max=legacy_get_module_setting("max".$type);
			$price=legacy_num(legacy_get_module_setting($type."base"))+legacy_num($level)*legacy_num(legacy_get_module_setting($type."inc"));
			$gems=legacy_get_module_objpref("clans", $session['user']['clanid'],"gems");
			if($gems>=$price){
				$gems= legacy_num($gems) - legacy_num($price);
				legacy_set_module_objpref("clans", $session['user']['clanid'],$type."level",$level);
				legacy_set_module_objpref("clans", $session['user']['clanid'],"gems",$gems);
				if ($level==$max) {
					output("You can feel the power of your clan's aura gathering around you.  Your clan's buff's %s is now `!`bmaximized!`b`0",$text);
				}else{
					output("You can feel the power of your clan's aura gathering around you.  Your clan's buff's %s is now `!`blevel %s!`b`0",$text,$level);
				}
				apply_clan_buff();
			}else{
				output("`\$Your clan bank doesn't have enough gems to purchase the upgrade!`0");
			}
		break;


	//This part shamelessly borrowed from bankmod.php (which was shamelessly borrowed from bank.php)
	case "deposit":
		legacy_addnav("Return to Clan Buffs","runmodule.php?module=clanbuffs&op=enter");
		legacy_rawoutput("<form action='runmodule.php?module=clanbuffs&op=depositfinish' method='POST'>");
		output("`!There are a total of `^%s`! gems in your clan bank.`0`n", legacy_get_module_objpref("clans", $session['user']['clanid'],"gems"));
		output("`!Searching through all your pockets and pouches, you find that you currently have `^%s`! gems on hand.`n`n", $session['user']['gems']);
		output("`!Deposit how much?");
		$dep = legacy_translate_inline("Deposit");
		legacy_rawoutput(" <input id='input' name='amount' width=5 > <input type='submit' class='button' value='$dep'>");
		output("`n`iEnter 0 or nothing to deposit all of your gems`i");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
	  legacy_addnav("","runmodule.php?module=clanbuffs&op=depositfinish");
	  break;
	
	case "depositfinish":
		legacy_addnav("Return to Clan Buffs","runmodule.php?module=clanbuffs&op=enter");
		$amount = abs((int)httppost('amount'));
		if ($amount==0){
			$amount=$session['user']['gems'];
		}
		$notenough = legacy_translate_inline("`\$ERROR: Not enough gems on your person to deposit.");
		$depositbalance= legacy_translate_inline("`!Your deposit of `^%s `!gems was successful. There is now a total of `^%s`! gems in your clan bank and `^%s`! gems on your person.`6\"");
		if ($amount>$session['user']['gems']){
			output($notenough);
		}else{
			debuglog("deposited " . $amount . " gems in the clan bank");
			$gems = legacy_get_module_objpref("clans", $session['user']['clanid'],"gems");
			$gems= legacy_num($gems) + legacy_num($amount);
			legacy_set_module_objpref("clans", $session['user']['clanid'],"gems",$gems);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($amount);
			output($depositbalance,$amount,$gems,$session['user']['gems']);
		}
	break;
	//end shameless borrowing


	case "hof":
	page_header("Hall of Fame");
	$page = httpget('page');
	$pp = 25;
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_objprefs") . " WHERE modulename = 'clanbuffs' AND setting = 'buffactive' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT ".db_prefix("module_objprefs").".value, ".db_prefix("module_objprefs").".objid, ".db_prefix("clans").".clanname FROM " . db_prefix("module_objprefs") . "," . db_prefix("clans") . " WHERE clanid = objid AND modulename = 'clanbuffs' AND setting = 'totallevel' AND value >= 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$atk = legacy_translate_inline("Atk Lv.");
	$def = legacy_translate_inline("Def Lv.");
	$drain = legacy_translate_inline("Drain Lv.");
	$reflect = legacy_translate_inline("Reflect Lv.");
	$regen = legacy_translate_inline("Regen Lv.");
	$rounds = legacy_translate_inline("Rounds");
	$total = legacy_translate_inline("Total");
	output("`b`c`!Strongest Clan Buffs In The Land`n`n`c`b");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td>");
	if (legacy_get_module_setting("allowatk")) legacy_rawoutput("<td>$atk</td>");
	if (legacy_get_module_setting("allowdef")) legacy_rawoutput("<td>$def</td>");
	if (legacy_get_module_setting("allowdrain")) legacy_rawoutput("<td>$drain</td>");
	if (legacy_get_module_setting("allowthorn")) legacy_rawoutput("<td>$reflect</td>");
	if (legacy_get_module_setting("allowregen")) legacy_rawoutput("<td>$regen</td>");
	legacy_rawoutput("<td>$rounds</td><td>$total</td></tr>");
	if (db_num_rows($result)>0){
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['objid']==$session['user']['clanid']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['clanname']);
			legacy_rawoutput("</td><td>");
			if (legacy_get_module_setting("allowatk")) {
				$temp=legacy_get_module_objpref("clans", $row['objid'],'atklevel','clanbuffs',$row['objid']);
				if ($temp==0) $temp="`)N/A`0";
				output_notl("`c`b`Q%s`c`b`0",$temp);
				legacy_rawoutput("</td><td>");
			}
			if (legacy_get_module_setting("allowdef")) {
				$temp=legacy_get_module_objpref("clans", $row['objid'],'deflevel','clanbuffs',$row['objid']);
				if ($temp==0) $temp="`)N/A`0";
				output_notl("`c`b`Q%s`c`b`0",$temp);
				legacy_rawoutput("</td><td>");
			}
			if (legacy_get_module_setting("allowdrain")) {
				$temp=legacy_get_module_objpref("clans", $row['objid'],'drainlevel','clanbuffs',$row['objid']);
				if ($temp==0) $temp="`)N/A`0";
				output_notl("`c`b`Q%s`c`b`0",$temp);
				legacy_rawoutput("</td><td>");
			}
			if (legacy_get_module_setting("allowthorn")) {
				$temp=legacy_get_module_objpref("clans", $row['objid'],'thornlevel','clanbuffs',$row['objid']);
				if ($temp==0) $temp="`)N/A`0";
				output_notl("`c`b`Q%s`c`b`0",$temp);
				legacy_rawoutput("</td><td>");
			}
			if (legacy_get_module_setting("allowregen")) {
				$temp=legacy_get_module_objpref("clans", $row['objid'],'regenlevel','clanbuffs',$row['objid']);
				if ($temp==0) $temp="`)N/A`0";
				output_notl("`c`b`Q%s`c`b`0",$temp);
				legacy_rawoutput("</td><td>");
			}
			if (legacy_get_module_objpref("clans", $row['objid'],'ultactive','clanbuffs',$row['objid']))
				$temp=legacy_translate_inline("Inf");
			else {
			$temp=legacy_get_module_objpref("clans", $row['objid'],'roundlevel','clanbuffs',$row['objid']);
			$temp= legacy_num($temp) * legacy_num(legacy_num(legacy_get_module_setting("eroundinc")));
			$temp= legacy_num($temp) + legacy_num(legacy_num(legacy_get_module_setting("eroundbase")));
			}
			output_notl("`c`b`Q%s`c`b`0",$temp);
			legacy_rawoutput("</td><td>");
			$total=legacy_get_module_objpref("clans", $row['objid'],'totallevel','clanbuffs',$row['objid']);
				if ($total==100) $total="`@".$total."%`0";
				elseif ($total>=90) $total="`2".$total."%`0";
				elseif ($total>=80) $total="`!".$total."%`0";
				elseif ($total>=70) $total="`1".$total."%`0";
				elseif ($total>=60) $total="`^".$total."%`0";
				elseif ($total>=50) $total="`6".$total."%`0";
				elseif ($total>=40) $total="`&".$total."%`0";
				elseif ($total>=30) $total="`%".$total."%`0";
				elseif ($total>=20) $total="`\$".$total."%`0";
				elseif ($total>=10) $total="`4".$total."%`0";
				else $total="`)".$total."%`0";
			output_notl("`c`b%s`c`b`0",$total);
			legacy_rawoutput("</td></tr>");
        }
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=clanbuffs&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	break;
	}

	if ($op!="hof") legacy_addnav("Return to your Clan Hall","clan.php");
	villagenav();
	page_footer();
?>
