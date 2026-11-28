<?php 
	legacy_addnav("Show Only Types");
	legacy_addnav(array("%s",legacy_translate_inline(ucfirst(legacy_get_module_setting("dwnameplural","dwinns")))),"runmodule.php?module=dwellings&op=list&showonly=dwinns&ref={$args['ref']}&sortby={$args['sortby']}&order={$args['order']}");
?>