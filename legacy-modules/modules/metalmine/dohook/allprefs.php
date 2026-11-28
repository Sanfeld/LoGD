<?php
	if ($session['user']['superuser'] & SU_EDIT_USERS){
		$id=httpget('userid');
		legacy_addnav("Forest Modules");
		legacy_addnav("Metal Mine","runmodule.php?module=metalmine&op=superuser&subop=edit&userid=$id");
	}
?>