<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("temporal")){
		legacy_blocknav ("runmodule.php?module=temporal&op=enter");
	}
	if (is_module_active("temple")){
	legacy_blocknav ("runmodule.php?module=temple&op=enter");
	}
	if (is_module_active("dianfall")){
		legacy_blocknav ("runmodule.php?module=dianfall&op=enter");
	}
	if (is_module_active("temporal")){
		legacy_blocknav ("runmodule.php?module=temporal&op=enter");
	}
	if (is_module_active("tims")){
		legacy_blocknav ("runmodule.php?module=tims&op=enter");
	}	
	if (is_module_active("arcadia")){
		legacy_blocknav ("runmodule.php?module=arcadia");
	}	
	if (is_module_active("sichshop")){
		legacy_blocknav ("runmodule.php?module=sichshop&op=enter");
	}	
}
?>

