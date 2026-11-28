<?php
$tries = legacy_get_module_pref("tries","snowbuild");
$allowed = legacy_get_module_setting("perday","snowbuild");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"snowbuild");
		output("`^You may build another snowman today!");
}else{
	output("You still can build a snowman today...this would be a sad waste!!");
	add_item(48);
}
?>