<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("tims")){
		legacy_blocknav ("runmodule.php?module=tims&op=enter");
	}	
	if (is_module_active("arcadia")){
		legacy_blocknav ("runmodule.php?module=arcadia");
	}	
	if (is_module_active("sichshop")){
		legacy_blocknav ("runmodule.php?module=sichshop&op=enter");
	}	
	if (is_module_active("jewels")){
		legacy_blocknav ("runmodule.php?module=jewels&op=enter");
	}	
	if (is_module_active("hiklit")){
		legacy_blocknav ("runmodule.php?module=hiklit&op=enter");
	}	
	if (is_module_active("houses")){
		legacy_blocknav ("runmodule.php?module=houses&op=office");
                //blocknav ("runmodule.php?module=houses&op=house");
	}	
	if (is_module_active("turntavern")){
		legacy_blocknav ("runmodule.php?module=turntavern&op=enter");
	}		
	///if (is_module_active("battlearena")){
		///blocknav ("runmodule.php?module=battlearena");
	///}
	if (is_module_active("namechange")){
		legacy_blocknav ("runmodule.php?module=namechange&op=enter");
	}		
}
if ($donator==2){
	if (is_module_active("houses")){
		legacy_blocknav ("runmodule.php?module=houses&op=office");
                legacy_blocknav ("runmodule.php?module=houses&op=house");
	}	
}
?>

