<?php 
if (is_module_active("jail")==0){
	if (legacy_get_module_pref('injail')) redirect("runmodule.php?module=djail");
	if ((legacy_get_module_setting('oneloc')&& $session['user']['location'] == legacy_get_module_setting('jailloc'))|| legacy_get_module_setting("oneloc")==0){
		tlschema($args['schemas']['marketnav']);
		legacy_addnav($args['marketnav']);
		tlschema();
		legacy_addnav(array("%s Jail",$session['user']['location']), "runmodule.php?module=djail");
	}
}
?>