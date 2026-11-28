<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("storeloc")) {
			legacy_set_module_setting("storeloc", $args['new']);
		}
	}
?>