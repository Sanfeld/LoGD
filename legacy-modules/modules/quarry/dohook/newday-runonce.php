<?php
	//set the stone price for the day
	$blockpay=(e_rand(legacy_get_module_setting("blockpaymin"),legacy_get_module_setting("blockpaymax")));
	legacy_set_module_setting("blockpay",$blockpay);

	//if not using lost ruins, the stone giants attack by counters.
	if ((is_module_active('lostruins') && legacy_get_module_setting("usequarry")==1) || is_module_active("lostruins")==0) {
		if (e_rand(1,100)<=legacy_get_module_setting("sgpercent") && legacy_get_module_setting("underatk")==0) legacy_increment_module_setting("sgcount",1);
		if (legacy_get_module_setting("sgcount")>=legacy_get_module_setting("giantatk")) {
			legacy_set_module_setting("underatk",1);
			legacy_set_module_setting("giantleft",legacy_get_module_setting("numbgiant"));
			legacy_set_module_setting("sgcount",0);
			$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
			$res = db_query($sql);
			//this resets the announcements so that players are told when the attacks start/end in the newday screen
			for ($i=0;$i<db_num_rows($res);$i++){
				$row = db_fetch_assoc($res);
				$allprefs=unserialize(legacy_get_module_pref('allprefs','quarry',$row['acctid']));
				$allprefs['sgattack']=0;
				$allprefs['sgend']=0;
				legacy_set_module_pref('allprefs',serialize($allprefs),'quarry',$row['acctid']);
			}
		}
	}
	//reset the turns on newday-runonce if set for that
	if (legacy_get_module_setting("runonce")){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','quarry',$row['acctid']));
			$allprefs['usedqts']=0;
			$allprefs['sgfought']=0;
			$allprefs['insured']=0;
			$allprefs['stonesold']=0;
			legacy_set_module_pref('allprefs',serialize($allprefs),'quarry',$row['acctid']);
		}
	}
	//reset the offer to join masons society
	if (is_module_active("masons")){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','masons',$row['acctid']));
			$allprefs['offermember']=0;
			legacy_set_module_pref('allprefs',serialize($allprefs),'masons',$row['acctid']);
		}
	}
?>