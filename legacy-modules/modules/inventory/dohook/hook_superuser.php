<?php
	global $session;
	if ($session['user']['superuser'] & SU_EDIT_USERS) {
		legacy_addnav("Editors");
		legacy_addnav("X?Item Editor", "runmodule.php?module=inventory&op=editor");
	}
?>