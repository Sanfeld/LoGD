<?php
	$id=httpget('userid');
	legacy_addnav("Forest Modules");
	legacy_addnav("Lumber Yard","runmodule.php?module=lumberyard&op=superuser&subop=edit&userid=$id");
?>