<?php
legacy_addnav("Back to the Vault","runmodule.php?module=clanvault&op=enter");
switch ($action) {
	case "form":
		if (legacy_get_module_setting("allowgemsinvault")==1 and legacy_get_module_setting("allowgoldinvault")==1) {
			output("Deposit Gold/Gems`n`n");
		}else {
			if (legacy_get_module_setting("allowgoldinvault")==1){
				output("Deposit Gold`n`n");
			}
			if (legacy_get_module_setting("allowgemsinvault")==1){
				output("Deposit Gems`n`n");
			}
		}
		if ($gold == $MAXAMOUNTOFGOLD && $gems == $MAXAMOUNTOFGEMS) {
			output("The vault is full, no more gold or gem deposits are allowed.`n");
		} else {
			legacy_rawoutput("<form action='runmodule.php?module=clanvault&op=deposit&action=deposit' method='POST'>");
			legacy_addnav("","runmodule.php?module=clanvault&op=deposit&action=deposit");
			if (legacy_get_module_setting("allowgoldinvault")==1) {
				if ($gold == $MAXAMOUNTOFGOLD) {
					output("`iThere's no room for more gold!`i`n");
				} else {
					legacy_rawoutput("<input type='radio' name='type' value='gold' checked>");
					output("Gold`n");
				}
			}
			if (legacy_get_module_setting("allowgemsinvault")==1) {
				if ($gems == $MAXAMOUNTOFGEMS) {
					output("`iThere's no room for more gems!`i`n");
				} else {
					legacy_rawoutput("<input type='radio' name='type' value='gems'>");
					output("Gems`n");
				}
			}
			output("Amount: ");
			legacy_rawoutput("<input type='text' name='amount' size='5'>");
			output("(0 to deposit all)`n");
			$text = legacy_translate_inline("Deposit");
			legacy_rawoutput("<input type='submit' class='button' value='$text'></form>");
		}
	break;
	case "deposit":
		$type = httppost("type");
		$checkdeposit = false;
		$amount = httppost("amount");
		switch ($type) {
			case "gold":
				if ($session['user']['gold'] < $amount || (legacy_num($gold) + legacy_num($amount)) > $MAXAMOUNTOFGOLD) {
					if (isset($_POST['donate']) && $_POST['donate'] == 1) {
						output("You don't have enough gold to donate or there's no room for more gold in your clan's vault.`n");
					} else {
						output("You don't have enough gold to deposit or there's no room for more gold in your clan's vault.`n");
					}
				}elseif(!is_numeric($amount)) {
					output("That is not a number.`n");
				} else {
					if ($amount>=0) {
						$checkdeposit = true;
						if ($amount==0) {
							if ((legacy_num($gold) + legacy_num($session['user']['gold'])) <= $MAXAMOUNTOFGOLD) {
								legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",(legacy_num($gold)+legacy_num($session['user']['gold'])),"clanvault");
								$deposit = $session['user']['gold'];
								$session['user']['gold']=0;
								debuglog("put ".$deposit." in clan vault");
							} else {
								output("There's no room for more gold in your clan's vault.`n");
								$checkdeposit = false;
							}
						} else {
							$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($amount);
							legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",(legacy_num($gold)+legacy_num($amount)),"clanvault");
							$deposit = $amount;
							debuglog("put ".$deposit." in clan vault");
						}
						if (isset($_POST['donate']) && $_POST['donate'] == 1 && $checkdeposit) {
							output("Donation completed`n`n");
						} else {
							if ($checkdeposit) {
								output("Deposit completed`n`n");
								output("Status of the Vault: `n");
								if (legacy_get_module_setting("allowgoldinvault")==1) {
									output("`^Gold: `&%s",$gold);
									output_notl("+%s`n",$deposit);
								}
								if (legacy_get_module_setting("allowgemsinvault")==1) {
									output("`@Gems: `&%s",$gems);
									output_notl("`n");
								}
							}
						}
					} else {
						output("Minus deposits are not allowed");
					}
				}
			break;
			case "gems":
				if ($session['user']['gems'] < $amount || (legacy_num($gems) + legacy_num($amount)) > $MAXAMOUNTOFGEMS) {
					if (isset($_POST['donate']) && $_POST['donate'] == 1) {
						output("You don't have enough gems to donate or there's no room for more gems in your clan's vault.`n");
					} else {
						output("You don't have enough gems to deposit or there's no room for more gems in your clan's vault.`n");
					}
				}elseif(!is_numeric($amount)) {
					output("That is not a number.`n");
				} else {
					if ($amount>=0) {
						$checkdeposit = true;
						if ($amount==0) {
							if ((legacy_num($gems) + legacy_num($session['user']['gems'])) <= $MAXAMOUNTOFGEMS) {
								legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",(legacy_num($gems)+legacy_num($session['user']['gems'])),"clanvault");
								$deposit = $session['user']['gems'];
								$session['user']['gems']=0;
								debuglog("put ".$deposit." in clan vault");
							} else {
								output("There's no room for more gems in your clan's vault.`n");
								$checkdeposit = false;
							}
						} else {
							$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($amount);
							legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",(legacy_num($gems)+legacy_num($amount)),"clanvault");
							$deposit = $amount;
							debuglog("put ".$deposit." gems in clanvault");
						}
						if (isset($_POST['donate']) && $_POST['donate'] == 1 && $checkdeposit) {
							output("Donation completed`n`n");
						} else {
							if ($checkdeposit) {
								output("Deposit completed`n`n");
								output("Status of the Vault: `n");
								if (legacy_get_module_setting("allowgoldinvault")==1) {
									output("`^Gold: `&%s",$gold);
									output_notl("`n");
								}
								if (legacy_get_module_setting("allowgemsinvault")==1) {
									output("`@Gems: `&%s",$gems);
									output_notl("+%s`n",$deposit);
								}
							}
						}
					} else {
					output("Minus deposits are not allowed");
				}
			}
			break;
		}
		if (isset($_POST['donate']) && $_POST['donate'] == 1 && $checkdeposit) {
			$sql="SELECT acctid FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']." and clanrank=".CLAN_LEADER."";
			$result = db_query($sql);
			while ($row = db_fetch_assoc($result)) {
				if (legacy_get_module_pref('showNot','clanvault',$row['acctid'])==1) {
					$subject = array("A Donation");
					$msg = array("Here's a little donation for our clan, %s %s `n`n%s", $deposit, $type, $session['user']['name']);
					systemmail($row['acctid'], $subject, $msg);
				}
			}
		}
	break;
}
?>