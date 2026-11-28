<?php
	$memberlow = legacy_get_module_objpref('clans', $session['user']['clanid'], 'memberlow', 'clanvault');
	if (legacy_get_module_setting('vaultbonusgold') || legacy_get_module_setting('vaultbonusgems')) {
		if (legacy_get_module_setting('smartid') && legacy_get_module_setting('smartip')) {
			$sql="SELECT COUNT(clanid) AS members FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']." AND clanrank>0 AND uniqueid<>'".$session['user']['uniqueid']."' AND lastip LIKE '".$session['user']['lastip']."'";
			$plus=1;
 		} elseif (legacy_get_module_setting('smartid') && !legacy_get_module_setting('smartip')) {
 			$sql="SELECT COUNT(clanid) AS members FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']." AND clanrank>0 AND uniqueid<>'".$session['user']['uniqueid']."'";
			$plus=1;
		} elseif (!legacy_get_module_setting('smartid') && legacy_get_module_setting('smartip')) {
			$sql="SELECT COUNT(clanid) AS members FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']." AND clanrank>0 AND lastip LIKE '".$session['user']['lastip']."'";
			$plus=1;
		} else {
			$sql="SELECT COUNT(clanid) AS members FROM ".db_prefix("accounts")." WHERE clanid=".$session['user']['clanid']." AND clanrank>0";
		}
 		$result= db_query($sql);
 		$row=db_fetch_assoc($result);
 		$memberstotal=legacy_num($row['members']) + legacy_num($plus);
		$memberlow=legacy_get_module_objpref('clans', $session['user']['clanid'], 'memberlow', 'clanvault');
 		if ($memberstotal < $memberlow) {
			legacy_set_module_objpref('clans', $session['user']['clanid'], 'memberlow', $memberstotal);
 		}
		if ($memberlow >= legacy_get_module_setting('minmembersgold') && legacy_get_module_setting('vaultbonusgold')) {
	 		$membersgold = legacy_num($row['members']) + legacy_num($plus);
	 		$membersgold = legacy_num($membersgold) * legacy_num( legacy_num(legacy_get_module_setting('vaultpermembergold')));
	 	}
	 	if ($memberlow >= legacy_get_module_setting('minmembersgems') && legacy_get_module_setting('vaultbonusgems')){
	 		$membersgems 	= legacy_num($row['members']) + legacy_num($plus);
	 		$membersgems 	= legacy_num($membersgems) * legacy_num( legacy_num(legacy_get_module_setting('vaultpermembergems')));
	 	}
	 } else {
	 	$membersgold 	= 0;
	 	$membersgems 	= 0;
	 }
	$MAXAMOUNTOFGOLD = legacy_num(legacy_get_module_setting("maxgoldinvault")) + legacy_num($membersgold);
	$MAXAMOUNTOFGEMS = legacy_num(legacy_get_module_setting("maxgemsinvault")) + legacy_num($membersgems);
	$ranks = array(CLAN_APPLICANT=>"`!Applicant`0",CLAN_MEMBER=>"`#Member`0",CLAN_OFFICER=>"`^Officer`0",CLAN_LEADER=>"`&Leader`0");
	$ranks = legacy_translate_inline($ranks);
	$gold = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgold", "clanvault");
	if ($gold == "") $gold=0;
	$gems = legacy_get_module_objpref("clans", $session['user']['clanid'], "vaultgems", "clanvault");
	if ($gems == "") $gems=0;
	$op = httpget("op");
	if (!isset($_POST['action'])) {
		$action = httpget("action");
	}
	$reqnumb=0;
	for($i = 0; $i < 10; $i++) {
		if (legacy_get_module_objpref("clans", $session['user']['clanid'], "request".(legacy_num($i)+1), "clanvault")!="empty")
			$reqnumb++;
	}
?>