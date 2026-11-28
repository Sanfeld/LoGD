<?php
	require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==false){
	if (is_module_active("cedrikspotions")){
		legacy_blocknav ("runmodule.php?module=cedrikspotions&op=gems");
	}
	legacy_blocknav ("inn.php?op=bartender&act=bribe");
}
?>

