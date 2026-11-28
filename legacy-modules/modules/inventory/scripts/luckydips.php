<?php
$today = legacy_get_module_pref("trytoday","luckydip");
$allow = legacy_get_module_setting("tryallowed","luckydip");
if ($today >= $allow) {
		legacy_set_module_pref("trytoday",0,"luckydip");
		output("`^You may visit the Lucky Dip again today!");
}else{
	output("You still can visit the Lucky Dip today...this would be a sad waste!!");
	add_item(43);
}
?>