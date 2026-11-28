<?php
$tries = legacy_get_module_pref("tries","pumpkin");
$allowed = legacy_get_module_setting("perday","pumpkin");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"pumpkin");
		output("`^You may carve another pumpkin today in the Pumpkin Patch!");
}else{
	output("You still can carve pumpkins today...this would be a sad waste!!");
	add_item(47);
}
?>