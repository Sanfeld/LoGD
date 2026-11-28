<?php
	tlschema($args["schemas"]["fightnav"]);
	legacy_addnav($args["fightnav"]);
	tlschema();
	legacy_addnav("Lost Ruins","runmodule.php?module=lostruins&op=enter");
?>