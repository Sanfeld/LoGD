<?php
	tlschema($args['schemas']['fightnav']);
	legacy_addnav($args['fightnav']);
	tlschema();
	legacy_addnav(array("%s",legacy_translate_inline(legacy_get_module_setting("villagenav"))),"runmodule.php?module=dwellings");
	legacy_set_module_pref("dwelling_saver",0);
?>