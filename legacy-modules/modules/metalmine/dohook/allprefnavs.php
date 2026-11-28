<?php
	$id=httpget('userid');
	legacy_addnav("Forest Modules");
	legacy_addnav("Metal Mine","runmodule.php?module=metalmine&op=superuser&subop=edit&userid=$id");
?>