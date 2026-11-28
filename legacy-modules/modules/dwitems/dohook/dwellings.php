<?php
///if(get_module_setting("location","dwitems") == $session['user']['location'] && ///$session['user']['dragonkills'] >= get_module_setting("mindk","dwitems")){
///tlschema($args['schemas']['marketnav']);
///addnav($args['marketnav']);
///tlschema();
///addnav("Owlfeather's Home Decor", "runmodule.php?module=dwitems&op=shop");
///}
	




                if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk","dwitems")){
		legacy_addnav("Home Supply Shops");
		legacy_addnav("Owlfeather's Home Decor", "runmodule.php?module=dwitems&op=shop");
	}
?>