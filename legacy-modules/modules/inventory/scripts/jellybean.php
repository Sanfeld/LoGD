<?php
$tries = legacy_get_module_pref("tries","eggcontest");
$allowed = legacy_get_module_setting("perday","eggcontest");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"eggcontest");
		output("`^You may decorate another Easter Egg today!");
}else{
	output("You still can decorate Easter Eggs today...this would be a sad waste!!");
	add_item(108);
}
?>