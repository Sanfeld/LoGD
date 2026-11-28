<?php
// Holy shit, heavy load.
global $SCRIPT_NAME;
if ($SCRIPT_NAME == "village.php"){
if (legacy_get_module_pref("user_display")){
	$amulet = legacy_get_module_pref("amuletname");
	$ring = legacy_get_module_pref("ringname");
	$cloak = legacy_get_module_pref("cloakname");
	$glove = legacy_get_module_pref("glovename");
	$boot = legacy_get_module_pref("bootname");
	$helm = legacy_get_module_pref("helmname");
	$misc = legacy_get_module_pref("miscname");
        addcharstat("Vital Info");
        addcharstat("`VEquipment Info`0");
if ($helm != "None" && $helm != "" && $amulet != "None" && $amulet != "") {
addcharstat($helm, "`b" .$amulet. "`b");
}
}else{
	if ($helm != 'None' && $helm != "") addcharstat("`1Equipment Info`0", "`b" .$helm. "`b");
        if ($amulet != 'None' && $amulet != "") addcharstat("`1Equipment Info`0", "`b" .$amulet. "`b");
}
if ($glove != 'None' && $glove != "" && $ring != 'None' && $ring != ""){ addcharstat($glove, "`b" .$ring. "`b");
}else{
        if ($glove != 'None' && $glove != "") addcharstat("`1Equipment Info`0", "`b" .$glove. "`b");
        if ($ring != 'None' && $ring != "") addcharstat("`1Equipment Info`0", "`b" .$ring. "`b");
}
if ($cloak != 'None' && $cloak != "" && $boot != 'None' && $boot != ""){ addcharstat($cloak, "`b" .$boot. "`b");
}else{
	if ($cloak != 'None' && $cloak != "") addcharstat("`1Equipment Info`0", "`b" .$cloak. "`b");
	if ($boot != 'None' && $boot != "") addcharstat("`1Equipment Info`0", "`b" .$boot. "`b");
}
	if ($misc != 'None' && $misc != ""){
        addcharstat("Accessory:", "`b" .$misc. "`b");
}
}
?>