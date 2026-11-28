<?php
function quarry_completeblock(){
	legacy_increment_module_pref("blocks",1);
	legacy_increment_module_pref("blockshof",1);
	if (is_module_active('lostruins')){
		legacy_increment_module_setting("blocksleft",-1);
		if (legacy_get_module_setting("blocksleft")<10) output("`@T`3he `@Q`3uarry`% is looking low on stone and may have to be shut down soon.`n`n");
	}
}
function quarry_quarrynavs(){
	legacy_addnav("V?(V) Return to Village","village.php");
	if (legacy_get_module_pref("usedqts")<legacy_get_module_setting("quarryturns")) legacy_addnav("Work the Quarry","runmodule.php?module=quarry&op=work");
	legacy_addnav("Office","runmodule.php?module=quarry&op=office");
}
function quarry_blocknavs(){
	legacy_blocknav("village.php");
	legacy_blocknav("runmodule.php?module=quarry&op=office");
	legacy_blocknav("runmodule.php?module=quarry&op=work");
} 
function quarry_giantkill(){
	legacy_increment_module_setting("giantleft",-1);
	if (legacy_get_module_setting("giantleft")<=0) {
		legacy_set_module_setting("underatk",0);
		debuglog("killed the last giant in the quarry.");
	}else{
		debuglog("killed a giant in the quarry.");
	}	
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
	if (legacy_get_module_pref("insured")==1){
		$inspaygold=legacy_get_module_setting("inspaygold");
		$inspaygems=legacy_get_module_setting("inspaygems");
		output("It's times like these that you're happy that you bought your `)D`\$eath `)I`\$nsurance`%.`n`n You will have`^ %s gold`% and`b an additional %s gems `bon your next day.",$inspaygold,$inspaygems);
		$session['user']['gold']=$inspaygold;
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($inspaygems);
		legacy_set_module_pref("insured",0);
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