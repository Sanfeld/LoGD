<?php
			require_once("modules/clanvault/clanvault_func_makerequest.php");
			require_once("modules/clanvault/clanvault_func_removerequest.php");

			$amount = httppost("amount");
			$type = httppost("type");

		//DAHZL - max request settings
			$stipendgoldlevel = legacy_num(legacy_get_module_setting('stipendgoldlevel')) * legacy_num($session['user']['level']);
			$stipendgemlevel = floor(legacy_num(legacy_get_module_setting('stipendgemlevel')) * legacy_num($session['user']['level']));
		//END
		
			switch ($action) {
				case "form":
					if (legacy_get_module_pref("requests") > 0) {
						if (legacy_get_module_pref("hasrequested")==0) {
							if (legacy_get_module_setting("allowgemsinvault")==1 and legacy_get_module_setting("allowgoldinvault")==1) {
								output("Request Gold/Gems`n`n");
							}
							else {
								if (legacy_get_module_setting("allowgoldinvault")==1)
									output("Request Gold`n`n");
								if (legacy_get_module_setting("allowgemsinvault")==1)
								output("Request Gems`n`n");
							}
							legacy_rawoutput("<form action='runmodule.php?module=clanvault&op=request&action=request' method='POST'>");
							legacy_addnav("","runmodule.php?module=clanvault&op=request&action=request");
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
							$text = legacy_translate_inline("Send a request");
							legacy_rawoutput("<input type='submit' class='button' value='$text'></form>");
						} else {
							output("There's already one request from you in a line!`n");
							output("Try again after the clan leaders have made their decision about your current request in a line.");
						}
					} else
						output("Looks like you have requested enough for today...");
				break;
				case "request":
					$amount = httppost('amount');
					if ($amount>0 and is_numeric($amount)) {
						$amount = round($amount);
						
					//DAHZL - check for max request
						if (($type=="gold" and $amount <= $stipendgoldlevel) or ($type=="gems" and $amount <= $stipendgemlevel)) {
							clanvault_MakeRequest($type,$amount);	
						} else {
							if ($type=="gold")
								output("Your request size is limited to `^%s %s`0", $stipendgoldlevel, $type);
							if ($type=="gems")
								output("Your request size is limited to `%%s %s`0", $stipendgemlevel, $type);
					//END
					
						}
					} else output("Zero or minus requests are not allowed!");
				break;
				case "accept":
					$type = httpget("type");
					$name = str_replace("*"," ",httpget('name'));
					$amount = httpget("amount");
					$id = httpget("id");
					if ((($gold >= $amount) and $type == "gold") or (($gems >= $amount) and $type == "gems")) {
						if ($type == "gold") {
							if (legacy_get_module_setting("goldtransfer")==1) {
								$type = "goldinbank";
							}
						}
						$sql="UPDATE ".db_prefix("accounts")." SET ".$type."=".$type."+".$amount." WHERE acctid=".$id."";
						db_query($sql);
						if ($type == "goldinbank")
							$type = "gold";
						$subject = legacy_translate_inline("About your request");
						$msg = array("Your request for %s %s has been accepted by the clan management.`n`n%s of the clan`n%s", $amount, $type, $ranks[$session['user']['clanrank']], $session['user']['name']);
						systemmail($id, $subject, $msg);
						legacy_set_module_pref("hasrequested",0,"clanvault",$id);
						clanvault_RemoveRequest($id);
						output("Request accepted");
						if ($type=="gold" || $type == "goldinbank")
							legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",(legacy_num($gold)-legacy_num($amount)),"clanvault");
						if ($type=="gems")
							legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",(legacy_num($gems)-legacy_num($amount)),"clanvault");										   
						$sql="SELECT acctid FROM ".db_prefix("accounts")." WHERE acctid<>".$session['user']['acctid']." AND acctid<>".$id." AND clanid=".$session['user']['clanid']." and clanrank>=".CLAN_OFFICER."";
						$result = db_query($sql);
						while ($row = db_fetch_assoc($result)) {
							if (legacy_get_module_pref('showNot','clanvault',$row['acctid'])==1) {
								$subject = legacy_translate_inline("Accepted member's request");
								$msg = array("%s requested for %s %s and I have accepted it.`n`n%s of the clan`n%s", $name, $amount, $type, $ranks[$session['user']['clanrank']], $session['user']['name']);
								systemmail($row['acctid'], $subject, $msg);
							}
						}
					}
					else
					output("There's not enough %s in the vault!", $type);
					legacy_addnav("Back to the list","runmodule.php?module=clanvault&op=request&action=displayrequests");
				break;
				case "deny":
					$type = httpget("type");
					$amount = httpget("amount");
					$name = str_replace("*"," ",httpget('name'));
					$id = httpget("id");
					$subject = legacy_translate_inline("About your request");
					$msg = array("Your request for %s %s has been denied by the clan management.`nReason for this is probably too high amount or too many request from same person and too often.`n`n%s of the clan`n%s", $amount, $type, $ranks[$session['user']['clanrank']], $session['user']['name']);
					systemmail($id, $subject, $msg);
					legacy_set_module_pref("hasrequested",0,"clanvault",$id);
					clanvault_RemoveRequest($id);
					$sql="SELECT acctid FROM ".db_prefix("accounts")." WHERE acctid<>".$session['user']['acctid']." AND acctid<>".$id." AND clanid=".$session['user']['clanid']." and clanrank>=".CLAN_OFFICER."";
					$result = db_query($sql);
					while ($row = db_fetch_assoc($result)) {
						if (legacy_get_module_pref('showNot','clanvault',$row['acctid'])==1) {
							$subject = "Denied member's request";
							$msg = array("%s requested for %s %s and I have denied it.`n`n%s of the clan`n%s", $name, $amount, $type, $ranks[$session['user']['clanrank']], $session['user']['name']);
							systemmail($row['acctid'], $subject, $msg);
						}
					}
					output("Request denied");
					legacy_addnav("Back to the list","runmodule.php?module=clanvault&op=request&action=displayrequests");
				break;
		case "displayrequests":
			legacy_rawoutput("<table cellspacing='1' cellpadding='2' border='0'>");
			$name = legacy_translate_inline("Name");
			$amount = legacy_translate_inline("Requested");
			$options = legacy_translate_inline("Options");
			legacy_rawoutput("<tr class='trhead'><td>$name</td><td>$amount</td><td>$options</td></tr>");
			$requests=0;
			for($i=1;$i<11;$i++) {
				if (($request = legacy_get_module_objpref("clans", $session['user']['clanid'], "request".$i, "clanvault"))!="empty") {
					$requests++;
					$temp = explode("|",$request);
					legacy_rawoutput("<tr><td>");
					output_notl($temp[0]); //name
					$temp[0] = str_replace(" ","*",$temp[0]);
					$temp[0] = rawurlencode(legacy_color_sanitize($temp[0]));
					legacy_rawoutput("</td><td>");
					output_notl($temp[1]); //amount
					output(" ");
					output_notl($temp[2]); //type
					legacy_rawoutput("</td>");
					$accept = legacy_translate_inline("Accept");
					$deny = legacy_translate_inline("Deny");
					if ($temp[3] != $session['user']['acctid']) {
						legacy_rawoutput("<td><a href='runmodule.php?module=clanvault&op=request&action=accept&id=".$temp[3]."&amount=".$temp[1]."&type=".$temp[2]."&name=".rawurlencode(legacy_color_sanitize($temp[0]))."'>$accept</a>");
						legacy_addnav("","runmodule.php?module=clanvault&op=request&action=accept&id=".$temp[3]."&amount=".$temp[1]."&type=".$temp[2]."&name=".rawurlencode(legacy_color_sanitize($temp[0]))."");
						output("|");
						legacy_rawoutput("<a href='runmodule.php?module=clanvault&op=request&action=deny&id=".$temp[3]."&name=".rawurlencode(legacy_color_sanitize($temp[0]))."&amount=".$temp[1]."&type=".$temp[2]."'>$deny</a></td>");
						legacy_addnav("","runmodule.php?module=clanvault&op=request&action=deny&id=".$temp[3]."&name=".rawurlencode(legacy_color_sanitize($temp[0]))."&amount=".$temp[1]."&type=".$temp[2]."");
					} else {
						legacy_rawoutput("<td>Accept | Deny</td>");
					}
					legacy_rawoutput("</tr>");
				}
			}
			if ($requests==0)legacy_rawoutput("<tr><td>No requests</td></tr>");
			legacy_rawoutput("</table>");
}
legacy_addnav("Back to the Clan Vault","runmodule.php?module=clanvault&op=enter");
?>
