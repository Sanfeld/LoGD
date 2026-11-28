<?php 
if (legacy_get_module_pref("deputy")==1){
	legacy_set_module_pref("deputy",0);
	legacy_set_module_pref("wasdeputy",1);
}elseif (legacy_get_module_pref("wasdeputy")==1){
	legacy_set_module_pref("wasdeputy",0);
}
?>