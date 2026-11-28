<?php
	if ($session['user']['superuser'] & SU_EDIT_USERS){
		$id=httpget('userid');
		legacy_addnav("Forest Modules");
		legacy_addnav("Lumber Yard","runmodule.php?module=lumberyard&op=superuser&subop=edit&userid=$id");
	}
?>