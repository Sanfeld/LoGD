<?php
	if (is_module_active('lostruins') && legacy_get_module_setting("usequarry")==0) {
		if(legacy_get_module_setting("quarryfound","lostruins")==1){
			if ($session['user']['location'] == legacy_get_module_setting("quarryloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`)Th`&e Q`)uar`&ry","runmodule.php?module=quarry&op=enter");
			}
		}
	}else{
		if ($session['user']['location'] == legacy_get_module_setting("quarryloc")) {
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args['marketnav']);
			tlschema();
			legacy_addnav("`)Th`&e Q`)uar`&ry","runmodule.php?module=quarry&op=enter");
		}
	}
?>