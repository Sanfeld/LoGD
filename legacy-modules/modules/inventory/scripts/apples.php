<?php
$eaten = legacy_get_module_pref("eattoday","applebob");
$eats = legacy_get_module_setting("eatallowed","applebob");
if ($eaten >= $eats) {
$amount=(e_rand(2,3));
$eaten = legacy_num($eaten) - legacy_num($amount);
		legacy_set_module_pref("eattoday",$eaten,"applebob");
		output("`^You may bob for %s more apples today at Sichae's Apple Shop!",$amount);
}else{
	output("You still can bob for apples...this would be a sad waste!!");
	add_item(38);
}
?>