<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("forestmod")){
		legacy_blocknav ("runmodule.php?module=forestmod&op=fight&auto=full");
		legacy_blocknav ("runmodule.php?module=forestmod&op=fight&auto=full&type=slum");
		legacy_blocknav ("runmodule.php?module=forestmod&op=fight&auto=full&type=thrill");
		legacy_blocknav ("runmodule.php?module=forestmod&op=heal");
		legacy_blocknav ("Actions");
	}
	if (is_module_active("instabank")){
		legacy_blocknav ("runmodule.php?module=instabank");
	}
	if (is_module_active("darkhorse")){
		legacy_blocknav("runmodule.php?module=darkhorse&op=enter");
	}
}
?>

