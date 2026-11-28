<?php
	if (legacy_get_module_setting("limitloc")==0 || (legacy_get_module_setting("limitloc")==1 && $session['user']['location'] == legacy_get_module_setting("lumberloc"))){
		legacy_addnav("`4Lumber Yard`0","runmodule.php?module=lumberyard&op=enter");
	}
?>