<?php
	if (legacy_get_module_setting("requireapp") && legacy_get_module_pref("super")==1){
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		$countapps=0;
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsc=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsc['jobapp']>0) $countapps=legacy_num($countapps)+1;
		}
		if ($countapps>0) legacy_addnav(array("Process Job Applications `^(%s)",$countapps),"runmodule.php?module=jobs&place=super");
	}
	if (legacy_get_module_setting("woodapprove")==1 && legacy_get_module_pref("super")==1){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);			
			$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefs['cust1']==2) $furncount=legacy_num($furncount)+1;
			if ($allprefs['cust2']==2) $furncount=legacy_num($furncount)+1;
			if ($allprefs['cust3']==2) $furncount=legacy_num($furncount)+1;
			if ($allprefs['cust4']==2) $furncount=legacy_num($furncount)+1;
			if ($allprefs['cust5']==2) $furncount=legacy_num($furncount)+1;
			if ($allprefs['cust6']==2) $furncount=legacy_num($furncount)+1;
		}
		if ($furncount>0) legacy_addnav(array("Process Furniture Names `@(%s)",$furncount),"runmodule.php?module=jobs&place=supername");
	}
?>