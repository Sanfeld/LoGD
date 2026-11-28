<?php
	for ($i = 10; $i < 13; $i++){
		if (legacy_get_module_setting("prankon".$i)==$session['user']['acctid']){
			legacy_set_module_setting("prankon".$i,"");
			legacy_set_module_setting("weapon".$i,"");
		}
	}
	for ($i = 16; $i < 19; $i++){
		if (legacy_get_module_setting("prankon".$i)==$session['user']['acctid']){
			legacy_set_module_setting("prankon".$i,"");
			legacy_set_module_setting("title".$i,"");
		}
	}
?>