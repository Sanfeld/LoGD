<?php
$eaten = legacy_get_module_pref("eatentoday","kitchen");
$eats = legacy_get_module_setting("eatsallowed","kitchen");
if ($eaten >= $eats) {
$eaten = legacy_num($eaten) - legacy_num(1);
		legacy_set_module_pref("eatentoday",$eaten,"kitchen");
		output("`^You may purchase another meal at the Witch's Kitchen today!");
}else{
	output("You haven't eaten yet today...this would be a sad waste!!");
	add_item(46);
}
?>