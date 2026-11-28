<?php
function dag_run_private(){
	require_once("modules/dag/misc_functions.php");
	global $session;
	if (httpget('manage')!="true"){
		page_header("Dag Durnick's Table");
		output("<span style='color: #9900FF'>",true);
		output("`c`bDag Durnick's Table`b`c");
	}else{
		dag_manage();
	}

	$op = httpget('op');

	legacy_addnav("Navigation");
	legacy_addnav("I?Return to the Inn","inn.php");
	if ($op != '')
		legacy_addnav("Talk to Dag Durnick", "runmodule.php?module=dag");

	if ($op=="list"){
		output("Dag fishes a small leather bound book out from under his cloak, flips through it to a certain page and holds it up for you to see.");
		output("\"`7Deese ain't the most recent figgers, I ain't just had time to get th' other numbers put in.`0\"`n`n");
		// ***ADDED***
		// By Andrew Senger
		// Added for new Bounty Code
		output("`c`bThe Bounty List`b`c`n");
		$sql = "SELECT bountyid,amount,target,setter,setdate,clan FROM " . db_prefix("bounty") . " WHERE status=0 AND setdate<='".date("Y-m-d H:i:s")."' ORDER BY bountyid ASC";
		$result = db_query($sql);
		legacy_rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>");
		$amount = legacy_translate_inline("Amount");
		$level = legacy_translate_inline("Level");
		$name = legacy_translate_inline("Name");
		$loc = legacy_translate_inline("Location");
		$sex = legacy_translate_inline("Sex");
		$alive = legacy_translate_inline("Alive");
		$last = legacy_translate_inline("Last On");
		$clan = legacy_translate_inline("Clan name");
		legacy_rawoutput("<tr class='trhead'><td><b>$amount</b></td><td><b>$level</b></td><td><b>$name</b></td><td><b>$loc</b></td><td><b>$sex</b></td><td><b>$alive</b></td><td><b>$last</b></td><td><b>$clan</b></td>");
		$listing = array();
		$totlist = 0;
		for($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			if (legacy_get_module_setting("update")) {
				dag_check_clan($row['target'],$row['clan']);
				$sql = "SELECT bountyid,amount,target,setter,setdate,clan FROM " . db_prefix("bounty") . " WHERE status=0 AND setdate<='".date("Y-m-d H:i:s")."' ORDER BY bountyid ASC";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
			}
			$amount = (int)$row['amount'];
			$sql = "SELECT name,alive,sex,level,laston,loggedin,lastip,location,clanid,clanrank FROM " . db_prefix("accounts") . " WHERE acctid={$row['target']}";
			$result2 = db_query($sql);
			if (db_num_rows($result2) == 0) {
				/* this person has been deleted, clear bounties */
				$sql = "UPDATE " . db_prefix("bounty") . " SET status=1 WHERE target={$row['target']}";
				db_query($sql);
				continue;
			}
			$row2 = db_fetch_assoc($result2);
			$yesno = 0;
			for($j=0;$j<=$i;$j++){
				if(isset($listing[$j]) &&
						$listing[$j]['Name'] == $row2['name']) {
					$listing[$j]['Amount'] = legacy_num($listing[$j]['Amount']) + legacy_num($amount);
					$yesno = 1;
				}
			}
	
			if ($yesno==0) {
				$loggedin = (date("U")-strtotime($row2['laston'])<getsetting("LOGINTIMEOUT",900) && $row2['loggedin']);
				$listing[] = array('Amount'=>$amount,'Level'=>$row2['level'],'Name'=>$row2['name'],'Location'=>$row2['location'],'Sex'=>$row2['sex'],'Alive'=>$row2['alive'],'LastOn'=>$row2['laston'], 'LoggedIn'=>$loggedin, 'Clanid'=>$row2['clanid'], 'Clanname'=>'');
				$totlist = legacy_num($totlist) + 1;
			}
		}
		$sort = httpget("sort");
		if ($sort=="level")
			usort($listing, 'dag_sortbountieslevel');
		elseif ($sort != "")
			usort($listing, 'dag_sortbounties');
		else
			usort($listing, 'dag_sortbountieslevel');
		for($i=0;$i<$totlist;$i++) {
			if ($listing[$i]['Clanid'] == '0' || $row2['clanrank'] == '0') { $listing[$i]['Clanname'] = "None"; }
			else {
				$sql3 = "SELECT clanname FROM `".db_prefix("clans")."` WHERE `clanid` = ".$listing[$i]['Clanid']." LIMIT 1";
				$result3 = db_query($sql3);
				$row3 = db_fetch_assoc($result3);
				$listing[$i]['Clanname'] = $row3['clanname'];
			}
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			output_notl("`^%s`0", $listing[$i]['Amount']);
			legacy_rawoutput("</td><td>");
			output_notl("`^%s`0", $listing[$i]['Level']);
			legacy_rawoutput("</td><td>");
			output_notl("`^%s`0", $listing[$i]['Name']);
			legacy_rawoutput("</td><td>");
			output($listing[$i]['LoggedIn']?"`#Online`0":$listing[$i]['Location']);
			legacy_rawoutput("</td><td>");
			output($listing[$i]['Sex']?"`!Female`0":"`!Male`0");
			legacy_rawoutput("</td><td>");
			output($listing[$i]['Alive']?"`1Yes`0":"`4No`0");
			legacy_rawoutput("</td><td>");
			$laston = relativedate($listing[$i]['LastOn']);
			output_notl("%s", $laston);
			legacy_rawoutput("</td><td>");
			output_notl("`^%s`0", $listing[$i]['Clanname']);
			legacy_rawoutput("</td></tr>");
		}
		legacy_rawoutput("</table>");
		// ***END ADDING***
	}else if ($op=="addbounty"){
		if (legacy_get_module_pref("bounties") >= legacy_get_module_setting("maxbounties")) {
			output("Dag gives you a piercing look.");
			output("`7\"Ye be thinkin' I be an assassin or somewhat?  Ye already be placin' more than 'nuff bounties for t'day.  Now, be ye gone before I stick a bounty on yer head fer annoyin' me.\"`n`n");
		} else {
			$fee = legacy_get_module_setting("bountyfee");
			if ($fee < 0 || $fee > 100) {
				$fee = 10;
				legacy_set_module_setting("bountyfee",$fee);
			}
			$min = legacy_get_module_setting("bountymin");
			$max = legacy_get_module_setting("bountymax");
			output("Dag Durnick glances up at you and adjusts the pipe in his mouth with his teeth.`n");
			output("`7\"So, who ye be wantin' to place a hit on? Just so ye be knowing, they got to be legal to be killin', they got to be at least level %s, and they can't be having too much outstandin' bounty nor be getting hit too frequent like, so if they ain't be listed, they can't be contracted on!  We don't run no slaughterhouse here, we run a.....business.  Also, there be a %s%% listin' fee fer any hit ye be placin'.\"`n`n", legacy_get_module_setting("bountylevel"), legacy_get_module_setting("bountyfee"));
			legacy_rawoutput("<form action='runmodule.php?module=dag&op=finalize' method='POST'>");
			output("`2Target: ");
			legacy_rawoutput("<input name='contractname'>");
			output_notl("`n");
			output("`2Amount to Place: ");
			legacy_rawoutput("<input name='amount' id='amount' width='5'>");
			output_notl("`n`n");
			$final = legacy_translate_inline("Finalize Contract");
			legacy_rawoutput("<input type='submit' class='button' value='$final'>");
			legacy_rawoutput("</form>");
			legacy_addnav("","runmodule.php?module=dag&op=finalize");
		}
	}elseif ($op=="finalize") {
		if (httpget('subfinal')==1){
			$sql = "SELECT acctid,name,login,level,locked,age,dragonkills,pk,experience,clanid,clankrank FROM " . db_prefix("accounts") . " WHERE name='".addslashes(rawurldecode(stripslashes(httppost('contractname'))))."' AND locked=0";
		}else{
			$contractname = stripslashes(rawurldecode(httppost('contractname')));
			$name="%";
			for ($x=0;$x<strlen($contractname);$x++){
				$name.=substr($contractname,$x,1)."%";
			}
			$sql = "SELECT acctid,name,login,level,locked,age,dragonkills,pk,experience,clanid FROM " . db_prefix("accounts") . " WHERE name LIKE '".addslashes($name)."' AND locked=0";
		}
		$result = db_query($sql);
		if (db_num_rows($result) == 0) {
			output("Dag Durnick sneers at you, `7\"There not be anyone I be knowin' of by that name.  Maybe ye should come back when ye got a real target in mind?\"");
		} elseif(db_num_rows($result) > 100) {
			output("Dag Durnick scratches his head in puzzlement, `7\"Ye be describing near half th' town, ye fool?  Why don't ye be giving me a better name now?\"");
		} elseif(db_num_rows($result) > 1) {
			output("Dag Durnick searches through his list for a moment, `7\"There be a couple of 'em that ye could be talkin' about.  Which one ye be meaning?\"`n");
			legacy_rawoutput("<form action='runmodule.php?module=dag&op=finalize&subfinal=1' method='POST'>");
			output("`2Target: ");
			legacy_rawoutput("<select name='contractname'>");
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				legacy_rawoutput("<option value=\"".rawurlencode($row['name'])."\">".legacy_full_sanitize($row['name'])."</option>");
			}
			legacy_rawoutput("</select>");
			output_notl("`n`n");
			$amount = httppost('amount');
			output("`2Amount to Place: ");
			legacy_rawoutput("<input name='amount' id='amount' width='5' value='$amount'>");
			output_notl("`n`n");
			$final = legacy_translate_inline("Finalize Contract");
			legacy_rawoutput("<input type='submit' class='button' value='$final'>");
			legacy_rawoutput("</form>");
			legacy_addnav("","runmodule.php?module=dag&op=finalize&subfinal=1");
		} else {
			// Now, we have just the one, so check it.
			$row  = db_fetch_assoc($result);
			if ($row['locked']) {
				output("Dag Durnick sneers at you, `7\"There not be anyone I be knowin' of by that name.  Maybe ye should come back when ye got a real target in mind?\"");
			} elseif ($row['login'] == $session['user']['login']) {
				output("Dag Durnick slaps his knee laughing uproariously, `7\"Ye be wanting to take out a contract on yerself?  I ain't be helping no suicider, now!\"");
			} elseif ($row['level'] < legacy_get_module_setting("bountylevel") ||
						($row['age'] < getsetting("pvpimmunity",5) &&
						 $row['dragonkills'] == 0 && $row['pk'] == 0 &&
						 $row['experience'] < getsetting("pvpminexp",1500))) {
				output("Dag Durnick stares at you angrily, `7\"I told ye that I not be an assassin.  That ain't a target worthy of a bounty.  Now get outta me sight!\"");
			} elseif ($row['clanid'] == $session['user']['clanid'] && $row['clanid'] != "" && $row2['clanrank'] != '0' && $session['user']['clanrank'] != '0') {
				output("Dag Durnick stares at you angrily, `7\"Ye be wanting to take out a contract on yerfriend? I aught to be puttin' a contract on YE instead!");
			} else {
				// All good!
				$amt = abs((int)httppost('amount'));
				$min = legacy_num(legacy_get_module_setting("bountymin")) * legacy_num($row['level']);
				$max = legacy_num(legacy_get_module_setting("bountymax")) * legacy_num($row['level']);
				$fee = legacy_get_module_setting("bountyfee");
				$cost = round(legacy_num($amt)*((100+legacy_num($fee))/100), 0);
				$curbounty = 0;
				$sql = "SELECT sum(amount) AS total FROM " . db_prefix("bounty") . " WHERE status=0 AND target={$row['acctid']}";
				$result = db_query($sql);
				if (db_num_rows($result) > 0) {
					$nrow = db_fetch_assoc($result);
					$curbounty = $nrow['total'];
				}
				if ($amt < $min) {
					output("Dag Durnick scowls, `7\"Ye think I be workin' for that pittance?  Be thinkin' again an come back when ye willing to spend some real coin.  That mark be needin' at least %s gold to be worth me time.\"", $min);
				} elseif ($session['user']['gold'] < $cost) {
					output("Dag Durnick scowls, `7\"Ye don't be havin enough gold to be settin' that contract.  Wastin' my time like this, I aught to be puttin' a contract on YE instead!");
				} elseif (legacy_num($amt) + legacy_num($curbounty) > $max) {
					if ($curbounty) {
						output("Dag looks down at the pile of coin and just leaves them there.");
						output("`7\"I'll just be passin' on that contract.  That's way more'n `^%s`7 be worth and ye know it.  I ain't no durned assassin. A bounty o' %s already be on their head, what with the bounties I ain't figgered in to th' book already.  I might be willin' t'up it to %s, after me %s%% listin' fee of course\"`n`n",$row['name'], $curbounty, $max, $fee);
					} else {
						output("Dag looks down at the pile of coin and just leaves them there.");
						output("`7\"I'll just be passin' on that contract.  That's way more'n `^%s`7 be worth and ye know it.  I ain't no durned assassin.  I might be willin' t'let y' set one of %s, after me %s%% listin' fee of course\"`n`n", $row['name'], $max, $fee);
					}
				} else {
					output("You slide the coins towards Dag Durnick, who deftly palms them from the table.");
					output("`7\"I'll just be takin' me %s%% listin' fee offa the top.  The word be put out that ye be wantin' `^%s`7 taken care of. Be patient, and keep yer eyes on the news.\"`n`n", $fee, $row['name']);
					legacy_set_module_pref("bounties",legacy_num(legacy_get_module_pref("bounties"))+1);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
					// ***ADDED***
					// By Andrew Senger
					// Adding for new Bounty Code
					$setdate = time();
					// random set date up to 4 hours in the future.
					$setdate = legacy_num($setdate) + legacy_num( e_rand(0,14400));
					$sql = "INSERT INTO ". db_prefix("bounty") . " (amount, target, setter, setdate, clan) VALUES ($amt, ".$row['acctid'].", ".(int)$session['user']['acctid'].", '".date("Y-m-d H:i:s",$setdate)."', ".$row['clanid'].")";
					db_query($sql);
					// ***END ADD***
					debuglog("spent $cost to place a $amt bounty on {$row['name']}");
				}
			}
		}
	}else{
		output("You stroll over to Dag Durnick, who doesn't even bother to look up at you.");
		output("He takes a long pull on his pipe.`n");
		output("`7\"Ye probably be wantin' to know if there's a price on yer head, ain't ye.\"`n`n");
		// ***ADDED***
		// By Andrew Senger
		// Adding for new Bounty Code
		$sql = "SELECT sum(amount) as total FROM " . db_prefix("bounty") . " WHERE status=0 AND setdate<='".date("Y-m-d H:i:s")."' AND target=".$session['user']['acctid'];
		$result = db_query($sql);
		$curbounty = 0;
		if (db_num_rows($result) != 0) {
			$row = db_fetch_assoc($result);
			$curbounty = $row['total'];
		}
		if ($curbounty == 0) {
			output("\"`3Ye don't have no bounty on ya.  I suggest ye be keepin' it that way.\"");
		} else {
		 output("\"`3Well, it be lookin like ye have `^%s gold`3 on yer head currently. Ye might wanna be watchin yourself.\"", $curbounty);
		}
		// ***END ADD***
		legacy_addnav("Bounties");
		legacy_addnav("Check the Wanted List","runmodule.php?module=dag&op=list");
		legacy_addnav("Set a Bounty","runmodule.php?module=dag&op=addbounty");
	}
	modulehook('dagnav');
	if ($op == "list") {
		legacy_addnav("Sort List");
		legacy_addnav("View by Bounty",
				"runmodule.php?module=dag&op=list&sort=bounty");
		legacy_addnav("View by Level", "runmodule.php?module=dag&op=list&sort=level");
	}
	legacy_rawoutput("</span>");
	page_footer();
}
?>
