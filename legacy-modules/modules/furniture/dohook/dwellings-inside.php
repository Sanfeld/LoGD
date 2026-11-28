<?php
	$dwid=$args['dwid'];
	legacy_addnav("Furniture");
	if (legacy_get_module_objpref("dwellings",$dwid,"chair","furniture")>0) {
		if (legacy_get_module_objpref("dwellings",$dwid,"chair","furniture")==1) legacy_addnav("Use Chair","runmodule.php?module=furniture&loc=inside&op=furniture&op2=chair&dwid=$dwid");
		else legacy_addnav(array("Use Chair: %s",legacy_get_module_objpref("dwellings",$dwid,"custchair","furniture")),"runmodule.php?module=furniture&loc=inside&op=furniture&op2=chair&dwid=$dwid");
	}
	if (legacy_get_module_objpref("dwellings",$dwid,"table","furniture")>0) {
		if (legacy_get_module_objpref("dwellings",$dwid,"table","furniture")==1) legacy_addnav("Use Table","runmodule.php?module=furniture&loc=inside&op=furniture&op2=table&dwid=$dwid");
		else legacy_addnav(array("Use Table: %s",legacy_get_module_objpref("dwellings",$dwid,"custtable","furniture")),"runmodule.php?module=furniture&loc=inside&op=furniture&op2=table&dwid=$dwid");
	}
	if (legacy_get_module_objpref("dwellings",$dwid,"bed","furniture")>0) {
		if (legacy_get_module_objpref("dwellings",$dwid,"bed","furniture")==1) legacy_addnav("Use Bed","runmodule.php?module=furniture&loc=inside&op=furniture&op2=bed&dwid=$dwid");
		else legacy_addnav(array("Use Bed: %s",legacy_get_module_objpref("dwellings",$dwid,"custbed","furniture")),"runmodule.php?module=furniture&loc=inside&op=furniture&op2=bed&dwid=$dwid");
	}
?>