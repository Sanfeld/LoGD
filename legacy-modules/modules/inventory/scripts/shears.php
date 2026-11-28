<?php
$tries = legacy_get_module_pref("tries","topiary");
$allowed = legacy_get_module_setting("perday","topiary");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"topiary");
		output("`^You may trim  another Bonsai Tree today!");
}else{
	output("You still can trim a Bonsai Tree today...this would be a sad waste!!");
	add_item(110);
}
?>