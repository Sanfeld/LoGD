<?php
			if (legacy_get_module_setting("dktax")==1) {
				$gems = 0;
				$gold = 0;
				$sql = "SELECT COUNT(clanid) AS members FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']."";
			 	$result = db_query($sql);
			 	$row = db_fetch_assoc($result);
			 	$members = $row['members'];
				if (legacy_get_module_setting("allowgoldinvault")==1) {
					$gold = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgold", "clanvault");
					if ($members==1)
						$goldaftertax =  round(legacy_num($gold)*((100-(int)legacy_get_module_setting("oneplayertax"))/100));
					else
						$goldaftertax =  legacy_num($gold) - round(legacy_num($gold)/legacy_num($members));
					legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",$goldaftertax,"clanvault");
					$msg = sprintf("::`7killed `@the Green dragon`7 and the clan has been taxed `$%s `^gold.", (legacy_num($gold)-legacy_num($goldaftertax)));
				}
				if (legacy_get_module_setting("allowgemsinvault")==1) {
					$gems = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgems", "clanvault");
					if ($members==1)
						$gemsaftertax =  round(legacy_num($gems)*((100-(int)legacy_get_module_setting("oneplayertax"))/100));
					else
						$gemsaftertax =  legacy_num($gems) - round(legacy_num($gems)/legacy_num($members));
					legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",$gemsaftertax,"clanvault");
					$msg = sprintf("::`7killed `@the Green dragon`7 and the clan has been taxed `$%s `@gems.", (legacy_num($gems)-legacy_num($gemsaftertax)));
				}	
				if (legacy_get_module_setting("allowgemsinvault")==1 and legacy_get_module_setting("allowgoldinvault")==1) {
					$msg = sprintf("::`7killed `@the Green dragon`7 and the clan has been taxed `$%s `^gold`7 and `$%s `@gems.", (legacy_num($gold)-legacy_num($goldaftertax)), (legacy_num($gems)-legacy_num($gemsaftertax)));
				}
				$name = $session['user']['name'];
				if ($gold>0) {
					if (legacy_get_module_setting("taxannouncement")==1) injectcommentary("clan-".$session['user']['clanid'], "", $msg, $schema=false);
					output("`nYour clan has to pay taxes because of the dragon kill.");
					$sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE acctid<>".$session['user']['acctid']." AND clanid=".$session['user']['clanid']." and clanrank=".CLAN_LEADER;
					$result = db_query($sql);
					while ($row = db_fetch_assoc($result)) {
						if (legacy_get_module_pref('showNot','clanvault',$row['acctid'])==1) {
							$subject = array("Dragon Kill Tax");
							$msg = array("A member of your clan, %s, `^has slain the dragon which means that your clan has to pay a special dragon kill tax.`nConsidering the amount of members in your clan the tax is %s gold and %s gems.`n`nSincerely,`nTaxman", $session['user']['name'], (legacy_num($gold)-legacy_num($goldaftertax)), (legacy_num($gems)-legacy_num($gemsaftertax)));
							systemmail($row['acctid'], $subject, $msg);
						}
					}
				}
			}
?>