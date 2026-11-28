<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("bakeryloc")) legacy_set_module_setting("bakeryloc", $args['new']);
	}
?>