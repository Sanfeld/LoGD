<?php 
	if($args['type']=="dwinns" && $args['status']==1 && legacy_get_module_setting("maxkeys")==123456789){
		legacy_addnav("","runmodule.php?module=dwellings&op=enter&dwid={$args['dwid']}");
		$tress=legacy_translate_inline("Tresspass");
		legacy_rawoutput("<a href='runmodule.php?module=dwellings&op=enter&dwid={$args['dwid']}'>$tress</a>");
	}
?>