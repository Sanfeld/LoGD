<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("masonsloc")) legacy_set_module_setting("masonsloc", $args['new']);
	}
?>