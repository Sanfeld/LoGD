<?php
if ($session['user']['superuser'] & SU_EDIT_USERS) {
	legacy_addnav("Editors");
	legacy_addnav("Dwelling Items", "runmodule.php?module=dwitems&op=editor");
}
?>