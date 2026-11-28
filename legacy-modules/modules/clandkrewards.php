<?php
require_once("lib/http.php");
require_once("lib/villagenav.php");
require_once("lib/systemmail.php");

function clandkrewards_getmoduleinfo() {
	$info = array(
		"name"		=>	"Clan Automatic DK Rewards",
		"author"	=>	"<a href='http://cap.portalkeeper.info/'>`!Nicholas Moline</a>",
		"version"	=>	"1.0.2",
		"vertxtloc"	=>	"http://cap.portalkeeper.info/lotgd/",
		"category"	=>	"Clan",
		"download"	=>	"http://cap.portalkeeper.info/lotgd/clandkrewards.zip",
		"prefs-clans"	=>	array(
			"Clan Vault - Automatic Rewards,title",
			"autoStipend"	=>	"Automatically Stipend users who have a DragonKill?,bool|0",
			"autoAmountGold"	=>	"Amount of Gold to automatically stipend?,int|0",
			"autoAmountGems"	=>	"Amount of Gems to automatically stipend?,int|0",
			"daydkbonusgold"	=>	"Amount of EXTRA Gold to automatically stipend per DK for multiple DKs in 24 hours.,int|0",
			"daydkbonusgems"	=>	"Amount of EXTRA Gems to automatically stipend per DK for multiple DKs in 24 hours.,int|0",
		),
		"prefs"		=>	array(
			"lastdkctime"		=>	"Last time dragon was killed in unixtime,int|0",
		),
		"requires"	=>	array(
			"clanvault"	=>	"Clan Vault Mod by `^Damien`3 and `@CortalUX`3, http://dragonprime.net/users/CortalUX/clanvault.zip",
		),
	);
	return $info;
}

function clandkrewards_install() {
	module_addhook("dragonkill");
	module_addhook("footer-clan");
	return true;
}

function clandkrewards_uninstall() {
	return true;
}

function clandkrewards_dohook($hookname,$args) {
	global $session;
	$op = httpget('op');
	$clan = $session['user']['clanid'];
	switch($hookname) {
		case "dragonkill":
			if (legacy_get_module_objpref("clans",$session['user']['clanid'],"autoStipend","clandkrewards") == 1) {
				$clangold = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgold", "clanvault");
				$clangems = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgems", "clanvault");
				$stipgoldamt = legacy_get_module_objpref("clans", $session['user']['clanid'],"autoAmountGold","clandkrewards");
				$stipgemsamt = legacy_get_module_objpref("clans", $session['user']['clanid'],"autoAmountGems","clandkrewards");
				$totalstipgold = $stipgoldamt;
				$totalstipgems = $stipgemsamt;
				$bonusgold = 0;
				$bonusgems = 0;
				if (time() - legacy_num(legacy_get_module_pref("lastdkctime")) < 86400) {
					$bonusgold = legacy_get_module_objpref("clans",$session['user']['clanid'],"daydkbonusgold","clandkrewards");
					$bonusgems = legacy_get_module_objpref("clans",$session['user']['clanid'],"daydkbonusgems","clandkrewards");
					
					$totalstipgold = legacy_num($stipgoldamt) + legacy_num($bonusgold);
					$totalstipgems = legacy_num($stipgemsamt) + legacy_num($bonusgems);
					
					if ($totalstipgold > 0) {
						if ($clangold < 1) {
							output("`n`nYour Clan is set to automatically reward you " . $stipgoldamt . " Gold for this kill, but unfortunately the clan vault has no gold in it at this time, so you cannot be rewarded, please contact the owner of your clan.");
							$totalstipgold = 0;
						} elseif ($totalstipgold > $clangold) {
							output("`n`nYour clan is set to automatically reward you " . $stipgoldamt . " Gold for this kill, and " . $bonusgold . " extra for doing so more then once in a 24 hour period, unfortunatly the clan vault only has " . $clangold . " available at the moment, so you will only be stipended that amount.");
							$totalstipgold = $clangold;
						} else {
							output("`n`nYour clan has been set to automatically reward you " . $stipgoldamt . " Gold for this kill, and, since you have done this more then once in 24 hours, you will also be stipended " . $bonusgold . " additional gold for a total of " . $totalstipgold . " gold.  This gold is being put directly into your hand, congratulations!");
						}
					}
					if ($totalstipgems > 0) {
						if ($clangems < 1) {
							output("`n`nYour clan is set to automatically reward you " . $stipgemsamt . " Gems for this kill, but unfortunately the clan vault has no gems in it at this time, so you cannot be rewarded, please contact the owner of your clan.");
							$totalstipgems = 0;
						} elseif ($totalstipgems > $clangems) {
							output("`n`nYour clan is set to automatically reward you " . $stipgemsamt . " Gems for this kill, and " . $bonusgems . " extra for doing so more then once in a 24 hour period, unfortunately the clan vault only has " . $clangems . " gems available at the moment, so you will only be stipended that amount.");
							$totalstipgems = $clangems;
						} else {
							output("`n`nYour clan has been set to automatically reward you " . $stipgemsamt . " Gems for this kill, and, since you have done this more then once in 24 hours, you will also be stipended " . $bonusgems . " additional gems for a total of " . $totalstipgems . " gems.  These gems are being put directly into your hand, congratulations!");
						}
					}
				} else {
					if ($totalstipgold > 0) {
						if ($clangold < 1) {
							output("`n`nYour Clan is set to automatically reward you " . $stipgoldamt . " Gold for this kill, but unfortunately the clan vault has no gold in it at this time, so you cannot be rewarded, please contact the owner of your clan.");
							$totalstipgold = 0;
						} elseif ($totalstipgold > $clangold) {
							output("`n`nYour clan is set to automatically reward you " . $stipgoldamt . " Gold for this kill, unfortunatly the clan vault only has " . $clangold . " available at the moment, so you will only be stipended that amount.");
							$totalstipgold = $clangold;
						} else {
							output("`n`nYour clan has been set to automatically reward you " . $stipgoldamt . " Gold for this kill.  This gold is being put directly into your hand, congratulations!");
						}
					}
					if ($totalstipgems > 0) {
						if ($clangems < 1) {
							output("`n`nYour clan is set to automatically reward you " . $stipgemsamt . " Gems for this kill, but unfortunately the clan vault has no gems in it at this time, so you cannot be rewarded, please contact the owner of your clan.");
							$totalstipgems = 0;						
						} elseif ($totalstipgems > $clangems) {
							output("`n`nYour clan is set to automatically reward you " . $stipgemsamt . " Gems for this kill, unfortunately the clan vault only has " . $clangems . " gems available at the moment, so you will only be stipended that amount.");
							$totalstipgems = $clangems;						
						} else {
							output("`n`nYour clan has been set to automatically reward you " . $stipgemsamt . " Gems for this kill.  These Gems are being put directly into your hand, congratulations!");
						}
					}
				}
				if ($totalstipgold > 0) {
					legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgold",legacy_num($clangold) - legacy_num($totalstipgold),"clanvault");
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num($totalstipgold);
					
				}
				if ($totalstipgems > 0) {
					legacy_set_module_objpref("clans", $session['user']['clanid'], "vaultgems",legacy_num($clangems) - legacy_num($totalstipgems),"clanvault");
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num($totalstipgems);
				}
				if (legacy_num($totalstipgold) + legacy_num($totalstipgems) > 1) {
					$sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE acctid<>".$session['user']['acctid']." AND clanid=".$session['user']['clanid']." and clanrank>=".CLAN_OFFICER;
					$result = db_query($sql);
					$subject = "Automatic Reward to " . $session['user']['name'];
					$msg = $session['user']['name'] . " has been automatically Rewarded " . $totalstipgold . " gold and " . $totalstipgems . " gems for completing a leveling cycle.";
					if (legacy_num($bonusgold) + legacy_num($bonusgems) > 0) {
						$msg .= " Of this, " . $bonusgold . " gold and " . $bonusgems . " gems was a bonus for completing a cycle in under 24 hours.";
					}
					$msg .= " There is now " . legacy_get_module_objpref("clans",$session['user']['clanid'],"vaultgold","clanvault") . " gold and " . legacy_get_module_objpref("clans",$session['user']['clanid'],"vaultgems","clanvault") . " gems remaining in the clan vault.";
					while ($row = db_fetch_assoc($result)) {
						if (legacy_get_module_pref('showNot','clanvault',$row['acctid'])==1) {
							systemmail($row['acctid'],$subject,$msg);
						}
					}
				}
			}
			legacy_set_module_pref("lastdkctime",time());
			break;
		case "footer-clan":
			if ($op == 'enter'&&$clan!=0||$op==''&&$clan!=0) {
				if ($session['user']['clanrank'] >= 30) {
					legacy_addnav("~");
					legacy_addnav("Automatic Reward Setup","runmodule.php?module=clandkrewards&op=admin");
				}
			}
			break;
	}
	return $args;
}

function clandkrewards_run() {
	global $session;
	$op = httpget('op');
	switch ($op) {
		case "admin":
			page_header("Clan Automatic Rewards");
			global $session;
			$clan = $session['user']['clanid'];
			$type = httpget('type');
			$link = "runmodule.php?module=clandkrewards&op=admin";
			legacy_addnav("Navigation");
			legacy_addnav("Return to your Clan","clan.php");
			villagenav();
			switch ($type) {
				case "save":
					$gold = httppost('autoAmountGold');
					$gems = httppost('autoAmountGems');
					$bonusgold = httppost('daydkbonusgold');
					$bonusgems = httppost('daydkbonusgems');
					if (is_numeric($gold)) 		{ legacy_set_module_objpref("clans",$clan,"autoAmountGold",$gold,"clandkrewards"); }
					if (is_numeric($bonusgold))	{ legacy_set_module_objpref("clans",$clan,"daydkbonusgold",$bonusgold,"clandkrewards"); }
					if (is_numeric($gems)) 		{ legacy_set_module_objpref("clans",$clan,"autoAmountGems",$gems,"clandkrewards"); }
					if (is_numeric($bonusgold))	{ legacy_set_module_objpref("clans",$clan,"daydkbonusgems",$bonusgems,"clandkrewards"); }
					output ("Settings Saved");
					break;
				case "toggle":
					if (legacy_get_module_objpref("clans",$clan,"autoStipend","clandkrewards") == 1) {
						legacy_set_module_objpref("clans",$clan,"autoStipend",0,"clandkrewards");
						output ("Automatic Stipend has been turned `boff`b for this clan.");
					} else {
						legacy_set_module_objpref("clans",$clan,"autoStipend",1,"clandkrewards");
						output ("Automatic Stipending has been turned `bon`b for this clan.");
					}
					break;
			}
			if (legacy_get_module_objpref("clans",$clan,"autoStipend","clandkrewards") == 1) {
				$togmsg = "Turn AutoRewards off";
			} else {
				$togmsg = "Turn AutoRewards on";
			}
			legacy_addnav("Actions");
			legacy_addnav($togmsg,$link . "&type=toggle");
			legacy_rawoutput("<form action='".$link."&type=save' method='post'>
			<fieldset>
				<legend>Setup your automatic Stipend amounts:</legend>
				<div><label for='autoAmountGold'>Gold to Automatically Reward:</label><input type='text' name='autoAmountGold' id='autoAmountGold' value='".legacy_get_module_objpref("clans",$clan,"autoAmountGold","clandkrewards")."' size='5' /></div>
				<div><label for='autoAmountGems'>Gems to Automatically Reward:</label><input type='text' name='autoAmountGems' id='autoAmountGems' value='".legacy_get_module_objpref("clans",$clan,"autoAmountGems","clandkrewards")."' size='5' /></div>
			</fieldset>
			
			<fieldset>
				<legend>Bonus Stipend Amounts:</legend>
				<div>The amounts below are given additionally if the user has multiple DKs in a single 24 hour period</div>
				<div><label for='daydkbonusgold'>Gold:</label><input type='text' name='daydkbonusgold' id='daydkbonusgold' value='".legacy_get_module_objpref("clans",$clan,"daydkbonusgold","clandkrewards")."' size='5' /></div>
				<div><label for='daydkbonusgems'>Gems:</label><input type='text' name='daydkbonusgems' id='daydkbonusgems' value='".legacy_get_module_objpref("clans",$clan,"daydkbonusgems","clandkrewards")."' size='5' /></div>
			</fieldset>
			<div align='center'><input type='submit' name='submit' value='Save Settings!' /></div>
			</form>");
			legacy_addnav("",$link."&type=save");
			break;
	}
	page_footer();
}
?>