<?php
//Added deposits and withdrawls, including max values
//Added the commentary/log thingy at the bottom of the page.

	$dwid = httpget("dwid");
	$subop = httpget('subop');
	$g = httpget('g');
	$amount = httppost('amount');
	if ($amount == "") $amount = httpget('amount');
	if (!is_numeric($amount)) $amount = 0;

	page_header("Coffers");

	$sql = "SELECT name,gold,gems,type FROM " . db_prefix("dwellings") . " WHERE dwid='$dwid'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$type = $row['type'];
	$cofferdeps = legacy_num(legacy_get_module_setting("maxcofferdeps"))-legacy_num(legacy_get_module_pref("cofferdeps")); 
	$cofferwiths = legacy_num(legacy_get_module_setting("maxcofferwiths"))-legacy_num(legacy_get_module_pref("cofferwiths")); 
	
	switch ($subop){
		case "with":
			if ($cofferwiths > 0){
				$amount = abs((int)$amount);
				$cofg = $row[$g];
				$xfer = legacy_get_module_setting("gemsxfer",$type);
				if($g == "gold") $xfer = legacy_num(legacy_get_module_setting("goldxfer",$type))*legacy_num($session['user']['level']);
				if ($amount == 0) $amount = $cofg;
				if ($amount > $cofg){
					output("You don't have enough %s available in your coffers.",legacy_translate_inline($g));
				/*elseif(($amount>$xfer) && $xfer>0) note add curly brackets back if needed
					output("You are not allowed to transfer more than %s %s per transaction.",$xfer,translate_inline($g));*/
				}else{
					debuglog("withdrew $amount $g from dwelling $dwid in ".$session['user']['location']);
					$tamount = legacy_num($cofg) - legacy_num($amount);
					$session['user'][$g]= legacy_num($session['user'][$g]) + legacy_num($amount);
					$message = sprintf_translate("::withdrew `4%s %s%s`&.", $amount, $g=="gems"?"`%":"`^", legacy_translate_inline($g));	
					require_once("lib/commentary.php");
					injectrawcomment("coffers-$dwid", $session['user']['acctid'], $message);
					db_query("UPDATE ".db_prefix("dwellings")." SET $g=$g-$amount WHERE dwid=$dwid");
					legacy_increment_module_pref("cofferwiths",1);		
					output("`2You withdraw %s %s.",$amount,legacy_translate_inline($g));
					output("`n`@The coffers now hold a balance of `^%s`@ %s.`n",$tamount,legacy_translate_inline($g));
				}
			}
			break;
		case "dep":
			if ($cofferdeps > 0){
				$amount = abs((int)$amount);
				if ($amount > 0){
					$cofg = $row[$g];			
					$sql2 = "SELECT SUM($g) AS $g FROM ".db_prefix("dwellings")."  WHERE ownerid=".$session['user']['acctid']." AND status=1";
					$result2 = db_query($sql2);
					$row2 = db_fetch_assoc($result2);
					$globalg = $row2[$g];
					$xfer = legacy_get_module_setting("gemsxfer",$type);
					if($g == "gold") $xfer = legacy_num(legacy_get_module_setting("goldxfer",$type))*legacy_num($session['user']['level']);
					if ($amount > $session['user'][$g]){
						output("Not enough %s on hand to deposit.",legacy_translate_inline($g));
					}elseif(((legacy_num($amount) + legacy_num($globalg)) > legacy_get_module_setting("maxcoffer$g")) && legacy_get_module_setting("maxcoffer$g")>0){
						output("You have reached your global limit for coffers. $globalg -");
					}elseif(((legacy_num($amount) + legacy_num($cofg)) > legacy_get_module_setting("max$g",$type)) && legacy_get_module_setting("max$g",$type)!=12345){
						output("Your %s`0 cannot hold that amount.",legacy_translate_inline(legacy_get_module_setting("dwname",$type)));
					/*elseif(($amount>$xfer) && $xfer>0) note add curly brackets back if needed
						output("You are not allowed to transfer more than %s %s per transaction.",$xfer,translate_inline($g));*/
					}else{
						// Added check to remove commentary post after refreshing or posting a comment.
						debuglog("deposited $amount $g in dwelling $dwid in ".$session['user']['location']);
						$tamount = legacy_num($cofg) + legacy_num($amount);
						$row[$g] = $tamount;
						$session['user'][$g]= legacy_num($session['user'][$g]) - legacy_num($amount);
						$message = sprintf_translate("::deposited `4%s %s%s`&.", $amount, $g=="gems"?"`%":"`^", $g);
						require_once("lib/commentary.php");
						injectrawcomment("coffers-$dwid", $session['user']['acctid'], $message);
						db_query("UPDATE ".db_prefix("dwellings")." SET $g=$g+$amount WHERE dwid=$dwid");
						legacy_increment_module_pref("cofferdeps",1);
						output("`2You deposited %s %s.",$amount,legacy_translate_inline($g));
						output("`n`@The coffers now hold a balance of `^%s`@ %s.`n",$tamount,legacy_translate_inline($g));
					}
				}
			}
			break;	
		}
		if($subop != ""){
			$sql = "SELECT gold,gems,type FROM " . db_prefix("dwellings") . " WHERE dwid='$dwid'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$type = $row['type'];
			output("`n`n");
		}
		output("`2You walk up to your coffers, open them and try to decide what you want to do with your gold and gems.`n`n");
	
		if($name == "") $name = legacy_translate_inline("- None -"); 
		$coffersgold = $row['gold'];
		$coffersgems = $row['gems'];
		$dwgold = legacy_translate_inline("gold");
		$dwgems = legacy_translate_inline("gems");

		if(legacy_get_module_setting("maxgold",$type)!=0){
	        $goldwith = legacy_num(legacy_get_module_setting("goldxfer",$type))*legacy_num($session['user']['level']);
	        $golddep = $goldwith;
	        $sql = "SELECT gold FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
	      	$result = db_query($sql);
	        $row = db_fetch_assoc($result);
	        $gold = $row['gold'];
	        if($gold < $goldwith) $goldwith = $gold;
	        
	        $gold2 = $session['user']['gold'];
	        if($gold2 < $golddep) $golddep = $gold2;
	        if($golddep > legacy_num(legacy_get_module_setting("maxgold",$type))-legacy_num($gold) 
				&& legacy_get_module_setting("maxgold",$type) != "12345") 
					$golddep = legacy_num(legacy_get_module_setting("maxgold",$type))-legacy_num($gold);
	        
	    }
		if(legacy_get_module_setting("maxgems",$type) != 0){
	        $gemwith = legacy_get_module_setting("gemsxfer",$type);
	        $gemdep = $gemwith;
	        $sql = "SELECT gems FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
	      	$result = db_query($sql);
	        $row = db_fetch_assoc($result);
	        $gems = $row['gems'];
	        if($gems < $gemwith) $gemwith = $gems;

	        $gems2 = $session['user']['gems'];
	        if($gems2 < $gemdep) $gemdep = $gems2;
	        if($gemdep > legacy_num(legacy_get_module_setting("maxgems",$type))-legacy_num($gems) 
				&& legacy_get_module_setting("maxgems",$type)!="12345") 
					$gemdep = legacy_num(legacy_get_module_setting("maxgems",$type))-legacy_num($gems);
	    }
		legacy_rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999' width=95% align=center>");

		$maxallow = legacy_translate_inline(", the maximum amount allowed is");		
		$doot_coffer = legacy_translate_inline("Dwelling's Coffers");
		$goldcof = legacy_translate_inline("Gold in Coffers");
		$gemscof = legacy_translate_inline("Gems in Coffers");
		$maxallow = legacy_translate_inline(", the maximum amount allowed is");
		legacy_rawoutput("<tr><td colspan=2 class='trhead' style='text-align:center;'>$doot_coffer</td></tr>");
		legacy_rawoutput("<tr height=30px class='trlight'><td>");
		output_notl($goldcof);
		legacy_rawoutput("</td><td>");
		output_notl("`^%s `0%s%s `^%s `0%s.",$coffersgold,$dwgold,$maxallow,legacy_get_module_setting("maxgold",$type),$dwgold);
		legacy_rawoutput("</td></tr>");
		legacy_rawoutput("<tr height=30px class='trlight'><td>");
		output_notl($gemscof);
		legacy_rawoutput("</td><td>");
		output_notl("`%%s `0%s%s `%%s `0%s.",$coffersgems,$dwgems,$maxallow,legacy_get_module_setting("maxgems",$type),$dwgems);
		legacy_rawoutput("</td></tr>");
		
		$doot_deposit = legacy_translate_inline("Coffers - Deposit");
		legacy_rawoutput("<tr><td colspan=2 class='trhead' style='text-align:center;'>$doot_deposit</td></tr>");

		$trdepositgold = legacy_translate_inline("Deposit gold");
		$trdepositgems = legacy_translate_inline("Deposit gems");
		$trdepositmax = legacy_translate_inline("Deposit max");
		$trwithdrawgold = legacy_translate_inline("Withdraw gold");
		$trwithdrawgems = legacy_translate_inline("Withdraw gems");
		$trwithmax = legacy_translate_inline("Withdraw max");

		legacy_rawoutput("<tr height=30px class='trlight'><td rowspan=2>$trdepositgold</td><td>");
		if($golddep > 0 && $cofferdeps > 0){
				//rawoutput("<a href='runmodule.php?module=dwellings&op=coffers&subop=dep&g=gold&dwid=$dwid&amount=$golddep'>$trdepositmax $dwgold ($golddep $dwgold)</a></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=dep&g=gold&dwid=$dwid&amount=$golddep");
				legacy_rawoutput("<tr height=30px class='trdark'><td><form action='runmodule.php?module=dwellings&op=coffers&subop=dep&g=gold&dwid=$dwid' method='POST'>");
				legacy_rawoutput("<input id='input' name='amount' width=5> <input type='submit' class='button' value='".legacy_translate_inline("Deposit")."'>");
				legacy_rawoutput("</form></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=dep&g=gold&dwid=$dwid");
		}
		elseif($golddep==0 && $cofferdeps>0 && $session['user']['gold']>0){
				$coffull = legacy_translate_inline("Your coffers are full.");
				legacy_rawoutput("$coffull</td></tr><tr height=30px class='trdark'><td>");
				output("You can't deposit any more gold.");
				legacy_rawoutput("</td></tr>");
		}
		elseif($session['user']['gold']==0){
				$pocketemp = legacy_translate_inline("Your pockets are empty.");
				$nodeposithave = legacy_translate_inline("You can't deposit what you don't have.");
				legacy_rawoutput("$pocketemp</td></tr><tr height=30px class='trdark'><td>$nodeposithave</td></tr>");
		}
		else{
				$nodeptoday = legacy_translate_inline("You can't deposit anything else today.");
				legacy_rawoutput("$nodeptoday</td></tr><tr height=30px class='trdark'><td>&nbsp;</td></tr>");
		}
		legacy_rawoutput("<tr height=30px class='trdark'><td rowspan=2>$trdepositgems</td><td>");
		if($gemdep>0 && $cofferdeps>0){
				//rawoutput("<a href='runmodule.php?module=dwellings&op=coffers&subop=dep&g=gems&dwid=$dwid&amount=$gemdep'>$trdepositmax $dwgems ($gemdep $dwgems)</a></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=dep&g=gems&dwid=$dwid&amount=$gemdep");
				legacy_rawoutput("<tr height=30px class='trlight'><td><form action='runmodule.php?module=dwellings&op=coffers&subop=dep&g=gems&dwid=$dwid' method='POST'>");
				legacy_rawoutput("<input id='input' name='amount' width=5> <input type='submit' class='button' value='".legacy_translate_inline("Deposit")."'>");
				legacy_rawoutput("</form></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=dep&g=gems&dwid=$dwid");
		}
		elseif($gemdep==0 && $cofferdeps>0 && $session['user']['gems']>0){
				$coffull = legacy_translate_inline("Your coffers are full.");
				legacy_rawoutput("$coffull</td></tr><tr height=30px class='trlight'><td>");
				output("You can't deposit any more gems.");
				legacy_rawoutput("</td></tr>");
		}
		elseif($session['user']['gems']==0){
				$pocketemp = legacy_translate_inline("Your pockets are empty.");
				$nodeposithave = legacy_translate_inline("You can't deposit what you don't have.");
				legacy_rawoutput("$pocketemp</td></tr><tr height=30px class='trdark'><td>$nodeposithave</td></tr>");
		}
		else{
				$nodeptoday = legacy_translate_inline("You can't deposit anything else today.");
				legacy_rawoutput("$nodeptoday</td></tr><tr height=30px class='trdark'><td>&nbsp;</td></tr>");
		}

		legacy_rawoutput("<tr height=30px class='trlight'><td colspan=2>");
		output("You are allowed to make %s more deposits today.",$cofferdeps);
		legacy_rawoutput("</td></tr>");
		$doot_withdraw = legacy_translate_inline("Coffers - Withdrawl");
		legacy_rawoutput("<tr><td colspan=2 class='trhead' style='text-align:center;'>$doot_withdraw</td></tr>");

		legacy_rawoutput("<tr height=30px class='trlight'><td rowspan=2>$trwithdrawgold</td><td>");
		if($goldwith>0 && $cofferwiths>0){
				//rawoutput("<a href='runmodule.php?module=dwellings&op=coffers&subop=with&g=gold&dwid=$dwid&amount=$goldwith'>$trwithmax $dwgold ($goldwith $dwgold)</a></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=with&g=gold&dwid=$dwid&amount=$goldwith");
				legacy_rawoutput("<tr height=30px class='trdark'><td><form action='runmodule.php?module=dwellings&op=coffers&subop=with&g=gold&dwid=$dwid' method='POST'>");
				legacy_rawoutput("<input id='input' name='amount' width=5> <input type='submit' class='button' value='".legacy_translate_inline("Withdraw")."'>");
				legacy_rawoutput("</form></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=with&g=gold&dwid=$dwid");
		}
		elseif($goldwith==0 && $cofferwiths>0){
				$cofempty = legacy_translate_inline("Your coffers are empty.");
				legacy_rawoutput("$cofempty</td></tr><tr class='trdark'><td>");
				output("You can't withdraw any more gold.");
				legacy_rawoutput("</td></tr>");
		}
		else{
				$nowithtoday = legacy_translate_inline("You can't withdraw anything else today.");
				legacy_rawoutput("$nowithtoday</td></tr><tr height=30px class='trdark'><td>&nbsp;</td></tr>");
		}
		legacy_rawoutput("<tr height=30px class='trdark'><td rowspan=2>$trwithdrawgems</td><td>");
		if($gemwith>0 && $cofferwiths>0){
				//rawoutput("<a href='runmodule.php?module=dwellings&op=coffers&subop=with&g=gems&dwid=$dwid&amount=$gemwith'>$trwithmax $dwgems ($gemwith $dwgems)</a></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=with&g=gems&dwid=$dwid&amount=$gemwith");
				legacy_rawoutput("<tr height=30px class='trlight'><td><form action='runmodule.php?module=dwellings&op=coffers&subop=with&g=gems&dwid=$dwid' method='POST'>");
				legacy_rawoutput("<input id='input' name='amount' width=5> <input type='submit' class='button' value='".legacy_translate_inline("Withdraw")."'>");
				legacy_rawoutput("</form></td></tr>");
				legacy_addnav("","runmodule.php?module=dwellings&op=coffers&subop=with&g=gems&dwid=$dwid");
		}
		elseif($gemwith==0 && $cofferwiths>0){
				$cofempty = legacy_translate_inline("Your coffers are empty.");
				$nowith = legacy_translate_inline("You can't withdraw any more");
				legacy_rawoutput("$cofempty</td></tr><tr height=30px class='trlight'><td>");
				output("You can't withdraw any more");
				legacy_rawoutput("</td></tr>");
		}
		else{
				$nowithtoday = legacy_translate_inline("You can't withdraw anything else today.");
				legacy_rawoutput("$nowithtoday</td></tr><tr height=30px class='trdark'><td>&nbsp;</td></tr>");
		}
				
				legacy_rawoutput("<tr height=30px class='trlight'><td colspan=2>");
				output("You are allowed to make %s more withdrawls today.",$cofferwiths);
				legacy_rawoutput("</td></tr>");
		
		legacy_rawoutput("</table><br><hr><br>"); 

		require_once ("lib/commentary.php");
		addcommentary();
		viewcommentary("coffers-".$dwid,"A log of deposits is kept here", 10, "says"); 
	
		legacy_addnav("The Coffers","runmodule.php?module=dwellings&op=coffers&dwid=$dwid");
		modulehook("dwellings-coffers", array("type"=>$type, "dwid"=>$dwid));
		legacy_addnav("Leave");
		legacy_addnav("Back to Dwelling","runmodule.php?module=dwellings&op=enter&dwid=$dwid");
	
?>