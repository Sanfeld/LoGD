<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("orchardloc")) legacy_set_module_setting("orchardloc", $args['new']);
	}
?>