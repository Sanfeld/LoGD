<?php
	if (legacy_get_module_setting("changeprice")==0 || (is_module_active("cities")==0 && legacy_get_module_setting("changeprice")>1)){
		legacy_set_module_setting('foxprice',e_rand(1,5));
		legacy_set_module_setting('fishprice',e_rand(5,10));
		legacy_set_module_setting('wormsprice',e_rand(3,8));
		legacy_set_module_setting('batprice',e_rand(8,13));
		legacy_set_module_setting('newtprice',e_rand(10,15));
		legacy_set_module_setting('dogprice',e_rand(15,20));
		legacy_set_module_setting('frogprice',e_rand(13,18));
		legacy_set_module_setting('headsprice',e_rand(100,200));
		legacy_set_module_setting('wortprice',e_rand(20,60));
		legacy_set_module_setting('woolprice',e_rand(legacy_get_module_setting('lowwool'),legacy_get_module_setting('highwool')));
		legacy_set_module_setting('clothprice',e_rand(legacy_get_module_setting('lowcloth'),legacy_get_module_setting('highcloth')));
		legacy_set_module_setting('leatherprice',e_rand(legacy_get_module_setting('lowleather'),legacy_get_module_setting('highleather')));
		legacy_set_module_setting('foxavail',e_rand(1,20));
		legacy_set_module_setting('fishavail',e_rand(1,20));
		legacy_set_module_setting('wormsavail',e_rand(1,20));
		legacy_set_module_setting('batavail',e_rand(1,20));
		legacy_set_module_setting('newtavail',e_rand(1,20));
		legacy_set_module_setting('dogavail',e_rand(1,20));
		legacy_set_module_setting('frogavail',e_rand(1,20));
		legacy_set_module_setting('wortavail',e_rand(1,20));
		legacy_set_module_setting('headsavail',e_rand(1,20));
		legacy_set_module_setting('woolavail',e_rand(1,24));
		legacy_set_module_setting('clothavail',e_rand(1,24));
		legacy_set_module_setting('leatheravail',e_rand(1,24));
	}
	if (legacy_get_module_setting("runonce")) {
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','trading',$row['acctid']));
			$allprefs['shop']="";
			$allprefs['today']=0;
			$allprefs['dailytrades']=legacy_get_module_setting('trades');
			legacy_set_module_pref('allprefs',serialize($allprefs),'trading',$row['acctid']);
		}
	}
?>