<?php
	if ($session['user']['superuser'] & SU_EDIT_USERS){
		$id=httpget('userid');
		legacy_addnav("Village Modules");
		legacy_addnav("Quarry","runmodule.php?module=quarry&op=superuser&subop=edit&userid=$id");
	}
?>