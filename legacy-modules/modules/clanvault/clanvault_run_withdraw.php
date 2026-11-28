<?php
			legacy_addnav("Back to the Vault","runmodule.php?module=clanvault&op=enter");			
			switch ($action) {
				case "form":
				output("You may only withdraw `^%s gold`0 per day which is %s per level.`n", legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level']), legacy_get_module_setting('goldperlevel'));
				output("You may only withdraw `%%s gems`0 per day which is %s per level.`n`n", legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level']), legacy_get_module_setting('gemsperlevel'));
				if (legacy_get_module_setting('allowwithdraw'))
				{
					if ($session['user']['level'] >= legacy_get_module_setting("leaderwithdrawlevel")) {
			//END
			
						if (legacy_get_module_setting("allowgemsinvault")==1 and legacy_get_module_setting("allowgoldinvault")==1) {
							output("Withdraw Gold/Gems`n`n");
						}
						else {
							if (legacy_get_module_setting("allowgoldinvault")==1)
								output("Withdraw Gold`n`n");
							if (legacy_get_module_setting("allowgemsinvault")==1)
								output("Withdraw Gems`n`n");
						}
						legacy_rawoutput("<form action='runmodule.php?module=clanvault&op=withdraw&action=withdraw' method='POST'>");
						legacy_addnav("","runmodule.php?module=clanvault&op=withdraw&action=withdraw");
						if (legacy_get_module_setting("allowgoldinvault")==1) {
							legacy_rawoutput("<input type='radio' name='type' value='gold' checked>");
							output("Gold`n");
						}
						if (legacy_get_module_setting("allowgemsinvault")==1) {
							legacy_rawoutput("<input type='radio' name='type' value='gems'>");
							output("Gems`n");
						}
						output("Amount: ");
						legacy_rawoutput("<input type='text' name='amount' size='5'>");
						output("(0 to withdraw all)`n");
						$text = legacy_translate_inline("Withdraw");
						legacy_rawoutput("<input type='submit' class='button' value='$text'></form>");
					}
					else {
						output("Maybe you shouldn't take advantage of your access to the vault until you're level ".legacy_get_module_setting("leaderwithdrawlevel")." or higher...");
					}
				}
			//END
				break;
				case "withdraw":
					$type = httppost("type");
					$amount = httppost("amount");
					switch ($type) {
						case "gold":
							if ($gold < $amount) {
								output("You can't withdraw more gold than there's available.`n");
							}

			//DAHZL - withdraw cap
							elseif(legacy_num(legacy_get_module_pref('withdrawgoldtoday')) + legacy_num($amount) > legacy_get_module_setting('leaderlimitgold') || legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level']) < legacy_num(legacy_get_module_pref('withdrawgoldtoday')) + legacy_num($amount))
							{
								output("Sorry, you can't withdraw that much or you have met or exceeded your withdraw limit.");
							}
							elseif($amount > legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level']))
							{
								output("You may only withdraw %s gold per day which is %s per level.`n", legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level']), legacy_get_module_setting('goldperlevel'));
							}
			//END
			
							else {
								if ($amount>=0) {

								//DAHZL - limit check for 0
									if ($amount==0 && $gold <= legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level'])) {
										$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
										legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",0,"clanvault");
										$withdraw = $gold;
										legacy_set_module_pref('withdrawgoldtoday', legacy_num(legacy_get_module_pref('withdrawgoldtoday')) + legacy_num($amount));
										debuglog("withdrew ".$gold." gold from clan vault");
									}
									elseif ($amount==0 && $gold > legacy_num(legacy_get_module_setting('goldperlevel')) * legacy_num($session['user']['level']))
									{
										output("Sorry, you aren't allowed to withdraw that much.`n`n");
										$withdraw = 0;
									}
								//END
								
									else {
										$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($amount);
										legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",(legacy_num($gold)-legacy_num($amount)),"clanvault");
										$withdraw = $amount;
										debuglog("withdrew ".$amount." gold from clan vault");
										
								//DAHZL - withdraw cap
										legacy_set_module_pref('withdrawgoldtoday', legacy_num(legacy_get_module_pref('withdrawgoldtoday')) + legacy_num($amount));
									}
									if ($amount <> 0)
									{
										output("Withdraw completed`n`n");
									}
								//END
									output("Status of the Vault: `n");
									if (legacy_get_module_setting("allowgoldinvault")==1) {
										output("`^Gold: `&%s",$gold);
										output_notl("- %s`n",$withdraw);
									}
									if (legacy_get_module_setting("allowgemsinvault")==1) {
										output("`@Gems: `&%s",$gems);
										output_notl("`n");
									}
								}
								else
									output("Minus withdraws are not allowed");
							}
						break;
						case "gems":
							if ($gems < $amount) {
								output("You can't withdraw more gems than there's available.`n");
							}

			//DAHZL - withdraw cap
							elseif(legacy_num(legacy_get_module_pref('withdrawgemstoday')) + legacy_num($amount) > legacy_get_module_setting('leaderlimitgems') || floor(legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level']) < legacy_num(legacy_get_module_pref('withdrawgoldtoday')) + legacy_num($amount)))
							{
								output("You can't withdraw more than %s gems per day or you have reached your limit in withdraws today!`n", legacy_get_module_setting('leaderlimitgems'));
							}
							elseif($amount > legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level']))
							{
								output("You may only withdraw %s gems per day which is %s per level.`n", legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level']), legacy_get_module_setting('gemsperlevel'));
							}
			//END
			
							else {
								if ($amount>=0) {

								//DAHZL - limit check for 0
									if ($amount==0 && $gems <= legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level'])) {
										$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
										legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",0,"clanvault");
										$withdraw = $gems;
										legacy_set_module_pref('withdrawgemstoday', legacy_num(legacy_get_module_pref('withdrawgemstoday')) + legacy_num($gems));
										debuglog("withdrew ".$gems." gems from clan vault");
										
									}
									elseif ($amount==0 && $gems > legacy_num(legacy_get_module_setting('gemsperlevel')) * legacy_num($session['user']['level']))
									{
										output("Sorry, you aren't allowed to withdraw that much.`n`n");
										$withdraw = 0;
										debuglog("withdrew ".$gems." gems from clan vault");
									}
								//END
								
									else {
										$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($amount);
										legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",(legacy_num($gems)-legacy_num($amount)),"clanvault");
										$withdraw = $amount;
										debuglog("withdrew ".$gems." gems from clan vault");
								//DAHZL - withdraw cap
										legacy_set_module_pref('withdrawgemstoday', legacy_num(legacy_get_module_pref('withdrawgemstoday')) + legacy_num($amount));
									}
									if ($amount <> 0)
									{
										output("Withdraw completed`n`n");
									}
								//END
									output("Status of the Vault: `n");
									if (legacy_get_module_setting("allowgemsinvault")==1) {
										output("`^Gold: `&%s",$gold);
										output_notl("`n");

									}
									if (legacy_get_module_setting("allowgemsinvault")==1) {
										output("`@Gems: `&%s",$gems);
										output_notl("- %s`n",$withdraw);
									}
								}
								else
									output("Minus withdraws are not allowed");
							}
						break;
					}
					break;
				}

?>