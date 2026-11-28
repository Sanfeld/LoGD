<?php
	//This is the Dry Rot Tree Event; reset because player can only encounter it once per system-newday
	if (legacy_get_module_setting("dryenable")==1){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','orchard',$row['acctid']));
			$allprefs['dietreehit']=0;
			legacy_set_module_pref('allprefs',serialize($allprefs),'orchard',$row['acctid']);
		}
	}
	//This is for trees that grow only on the system newday
	if (legacy_get_module_setting("everyday")==0){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','orchard',$row['acctid']));
			$allprefs['treegrowth']=legacy_num($allprefs['treegrowth'])-1;
			if ($allprefs['treegrowth']==0) $allprefs['tree']=legacy_num($allprefs['tree'])+1;						
			legacy_set_module_pref('allprefs',serialize($allprefs),'orchard',$row['acctid']);
		}
	}
?>