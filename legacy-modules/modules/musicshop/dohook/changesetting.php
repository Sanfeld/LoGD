<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("musicshoploc")) {
			legacy_set_module_setting("musicshoploc", $args['new']);
		}
	}
?>