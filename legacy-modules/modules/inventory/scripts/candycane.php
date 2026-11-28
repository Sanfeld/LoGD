<?php
$tries = legacy_get_module_pref("tries","ornament");
$allowed = legacy_get_module_setting("perday","ornament");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"ornament");
		output("`^You may create another Christmas Ornament today!");
}else{
	output("You still can create a Christmas Ornament today...this would be a sad waste!!");
	add_item(109);
}
?>