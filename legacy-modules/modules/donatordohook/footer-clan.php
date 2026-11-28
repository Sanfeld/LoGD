<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("clanforge")){
		///blocknav ("runmodule.php?module=clanforge&op=enter");
	}
}
if ($donator==2){
	if (is_module_active("clanforge")){
		///blocknav ("runmodule.php?module=clanforge&op=enter");
	}
}
?>

