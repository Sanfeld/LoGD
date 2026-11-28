<?php
if (legacy_get_module_pref("weapon") == 1) legacy_blocknav("weapons.php");
if (legacy_get_module_pref("armor") == 1) legacy_blocknav("armor.php");
$shop = legacy_get_module_setting("shopname");
legacy_addnav($args['marketnav']);		
if ($session['user']['location'] == legacy_get_module_setting("shoploc") && legacy_get_module_setting("shopall") == 0){
	if (legacy_get_module_pref("pass") == 1 && legacy_get_module_setting("shopappear") == 1){
		legacy_addnav("$shop",$from."op=shop&what=enter");
	}else if (legacy_get_module_setting("shopappear") == 0 && $session['user']['dragonkills']>=legacy_get_module_setting("dkreq")){									
		legacy_addnav("$shop",$from."op=shop&what=enter");
	}
}else if (legacy_get_module_setting("shopall") == 1){
	if (legacy_get_module_pref("pass") == 1 && legacy_get_module_setting("shopappear") == 1){
			legacy_addnav("$shop",$from."op=shop&what=enter");
	}else if (legacy_get_module_setting("shopappear") == 0
		&& $session['user']['dragonkills']>=legacy_get_module_setting("dkreq")){									
			legacy_addnav("$shop",$from."op=shop&what=enter");
	}
}
?>