<?php
function quarry_completeblock(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['blocks']=legacy_num($allprefs['blocks'])+1;
	$allprefs['blockshof']=legacy_num($allprefs['blockshof'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	if (is_module_active('lostruins') && legacy_get_module_setting("usequarry")==0){
		legacy_increment_module_setting("blocksleft",-1);
		if (legacy_get_module_setting("blocksleft")<10) output("`@T`3he `@Q`3uarry`% is looking low on stone and may have to be shut down soon.`n`n");
	}
}
function quarry_quarrynavs(){
	legacy_addnav("V?(V) Return to Village","village.php");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['usedqts']<legacy_get_module_setting("quarryturns")) legacy_addnav("Work the Quarry","runmodule.php?module=quarry&op=work");
	legacy_addnav("Office","runmodule.php?module=quarry&op=office");
}
function quarry_blocknavs(){
	legacy_blocknav("village.php");
	legacy_blocknav("runmodule.php?module=quarry&op=office");
	legacy_blocknav("runmodule.php?module=quarry&op=work");
} 
function quarry_giantkill(){
	global $session;
	legacy_increment_module_setting("giantleft",-1);
	if (legacy_get_module_setting("giantleft")<=0) {
		legacy_set_module_setting("underatk",0);
		debuglog("killed the last giant in the quarry.");
		legacy_addnews("%s killed the last giant in the quarry! It's safe to return to work there.",$session['user']['name']);
	}else{
		debuglog("killed a giant in the quarry.");
	}	
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['gianthof']++;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("V?(V) Return to Village","village.php");
}
function quarry_dead(){
	global $session;
	output("`b`%You may try again tomorrow.`b`n`n");
	legacy_addnav("Daily news","news.php");
	$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
	$session['user']['alive'] = false;
	$session['user']['hitpoints'] = 0;
	$session['user']['gold']=0;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['insured']==1){
		$inspaygold=legacy_get_module_setting("inspaygold");
		$inspaygems=legacy_get_module_setting("inspaygems");
		output("It's times like these that you're happy that you bought your `)D`\$eath `)I`\$nsurance`%.`n`n You will have`^ %s gold`% and`b an additional %s gems `bon your next day.",$inspaygold,$inspaygems);
		$session['user']['gold']=$inspaygold;
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($inspaygems);
		$allprefs['insured']=0;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
}
function quarry_giantdead(){
	global $session;
	output("`b`\$You may try again tomorrow.`b`n`n");
	legacy_addnav("Daily news","news.php");
	$session['user']['alive'] = false;
	$session['user']['hitpoints'] = 0;
	$session['user']['gold']=0;
}
?>