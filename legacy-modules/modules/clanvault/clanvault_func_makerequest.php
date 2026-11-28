<?php
function clanvault_MakeRequest($type,$amount) {
	global $session;
	$id = $session['user']['acctid'];
	$clanid = $session['user']['clanid'];
	$hit = 0;
	for($i=1;$i<11;$i++) {
		if (legacy_get_module_objpref("clans", $clanid, "request".$i, "clanvault")=="empty") {
			$request = $session['user']['name']."|".$amount."|".$type."|".$id;
			legacy_set_module_objpref("clans", $clanid, "request".$i,$request,"clanvault");
			$hit++;
			legacy_set_module_pref("hasrequested",1,"clanvault",$id);
			legacy_set_module_pref("requests",legacy_num(legacy_get_module_pref("requests"))-1, "clanvault", $id);
			output("Request sent");
			break;
		}
	}
	if ($hit==0) {
		output("There are too many request already in a line!`n");
		output("Try again later. Maybe the clan leaders have shortened the line then.");
	}
}
?>