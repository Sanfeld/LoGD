<?php
	//add a diffent trading post to each village
	$town = $session['user']['location'];
	tlschema($args['schemas']['gatenav']);
    legacy_addnav($args['gatenav']);
    tlschema();
	legacy_addnav(array("%s Trading Post",$town),"runmodule.php?module=trading");
?>