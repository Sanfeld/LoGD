<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("sichshop")){
		legacy_blocknav ("runmodule.php?module=sichshop&op=enter");
	}

}
?>