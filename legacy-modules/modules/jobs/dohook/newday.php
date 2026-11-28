<?php
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['jobworked']==0 && $allprefs['vacation']==0) $allprefs['dayssince']=legacy_num($allprefs['dayssince'])+1;
	elseif ($allprefs['jobworked']==1) $allprefs['dayssince']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if (legacy_get_module_setting("fire")==1 && $allprefs['dayssince']>=legacy_get_module_setting("xdays") && $allprefs['job']>0){
		if(legacy_get_module_setting("vacation")==1) output("You have been fired for not showing up to work for too long! Next time you should apply for vacation at the Job Services Office if you will be gone for a long time!`n`n");
		else output("You have been fired for not showing up to work for too long!`n`n");
		$allprefs['dayssince']=0;
		if ($allprefs['job']==1) {
			$allprefs['jobexp']=legacy_num($allprefs['jobexp'])-15;
			if ($allprefs['jobexp']<0) $allprefs['jobexp']=0;
		}
		if ($allprefs['job']==2) $allprefs['jobexp']=200;
		if ($allprefs['job']==3) $allprefs['jobexp']=500;
		if ($allprefs['job']==4) $allprefs['jobexp']=1000;
		if ($allprefs['job']==5) $allprefs['jobexp']=3500;
		if ($allprefs['job']==6){
			$allprefs['jobexp']=4500;
			$allprefs['type']=0;
			$allprefs['ffspent']=0;
		}
		if ($allprefs['job']>6) $allprefs['jobexp']=7000;
                if ($allprefs['job']==12) $allprefs['jobexp']=37000;
		$allprefs['lastworked']=date("Y-m-d H:i:s");
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==7 && $allprefs['job']==1){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Farm");
			}
			if ($allprefsj['job']==8 && $allprefs['job']==2){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Mill");
			}
			if ($allprefsj['job']==9 && $allprefs['job']==3){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Textile Mill");
			}
			if ($allprefsj['job']==10 && $allprefs['job']==4){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Brewery");
			}
			if ($allprefsj['job']==11 && $allprefs['job']==5){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Foundry");
			}
			if ($allprefsj['job']==12 && $allprefs['job']==6){
				$name = $row['name'];
				$id = $row['acctid'];
				$location=legacy_translate_inline("Wood Shop");
			}
		}
		if (legacy_get_module_pref("user_stat","jobs",$id)==1) {
			require_once("lib/systemmail.php");
			$subj = sprintf("`2Delinquent Employee %s `2at the %s",$session['user']['name'],$location);
			$body = sprintf("`&Dear %s`&,`n`nAs the manager of the %s, I thought you should know that %s`& has been fired for failure to show up to work.`n`nSincerely,`nThe Foreman",$name,$location,$session['user']['name']);
			systemmail($id,$subj,$body);
		}
		$allprefs['job']=0;
	}
	$allprefs['jobworked']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs));
?>