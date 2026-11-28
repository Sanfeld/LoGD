<?php 
if (is_module_active("jail")==0){
	if (legacy_get_module_pref('injail')){
		if ($session['user']['restorepage'] != "runmodule.php?module=djail&op=wakeup") legacy_addnav("To Your Cell", "runmodule.php?module=djail&op=wakeup");
		legacy_set_module_pref('injail', 0);
		legacy_blocknav("news.php");
		legacy_blocknav("village.php");
	}
}
legacy_set_module_pref("sheriff",0);
if (legacy_get_module_pref("deputy")==1 && legacy_get_module_pref("daysdeputy")>=25){
	output("`n`QYou've completed your term as deputy. However, as an honorarium, you can keep the title of `2Deputy`Q.`0`n");
	legacy_set_module_pref("deputy",0);
	legacy_set_module_pref("wasdeputy",1);
	legacy_set_module_pref("daysdeputy",0);
}
if (legacy_get_module_pref("wasdeputy")==1 && legacy_get_module_pref("daysdeputy")>=25){
	legacy_set_module_pref("wasdeputy",0);
}
if (legacy_get_module_pref("deputy")==1){
	output("`n`QAs deputy, you gain `@2 extra turns`Q for the day.  Keep up the good work!`n`0");
	$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
}
?>