<?php 
if (is_module_active("jail")==0){
	if ($args['setting'] == "villagename")
		if ($args['old'] == legacy_get_module_setting('jailloc')) legacy_set_module_setting('jailloc', $args['new']);
}
?>