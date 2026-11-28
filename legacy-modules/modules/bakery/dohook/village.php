<?php
	if ($session['user']['location'] == legacy_get_module_setting("bakeryloc")) {
		tlschema($args['schemas']['marketnav']);
		legacy_addnav($args['marketnav']);
		tlschema();
		legacy_addnav("B?Hara's Bakery","runmodule.php?module=bakery&op=food");
	}
?>