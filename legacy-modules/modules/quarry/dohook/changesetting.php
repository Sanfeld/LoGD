<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("quarryloc")) legacy_set_module_setting("quarryloc", $args['new']);
	}
?>