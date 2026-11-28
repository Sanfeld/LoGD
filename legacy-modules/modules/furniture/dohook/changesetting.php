<?php
	if ($args['setting'] == "villagename") {
		if ($args['old'] == legacy_get_module_setting("furnitureshoploc")) legacy_set_module_setting("furnitureshoploc", $args['new']);
	}
?>