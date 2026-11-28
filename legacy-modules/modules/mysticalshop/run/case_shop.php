<?php
$shopkeep = legacy_get_module_setting("shopkeepname");
$shopdesc = legacy_get_module_setting("shopdesc");
$hasgift = legacy_get_module_pref("gifted");
$disnum = legacy_get_module_setting("discountnum");
if ($disnum == 0) $disnum = 1;
$id = httpget('id');
require_once("modules/mysticalshop/run/shop_what/$what.php");
?>