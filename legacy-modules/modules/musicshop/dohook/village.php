<?php
	if ($session['user']['location'] == legacy_get_module_pref("homecity","cities")) {
		tlschema($args['schemas']['marketnav']);
		legacy_addnav($args['marketnav']);
		tlschema();
		legacy_addnav("Amleine's Music Shop","runmodule.php?module=musicshop&op=music");
	}
?>