<?php
$used = legacy_get_module_pref("used","jewels");
$times = legacy_get_module_setting("times","jewels");
if ($used >= $times) {
$amount=(e_rand(2,5));
$used = legacy_num($used) - legacy_num($amount);
		legacy_set_module_pref("used",$used,"jewels");
		output("`^You may purchase %s more jewels today at Jewels By Yara!",$amount);
}else{
	output("You still can purchase more jewels today...this would be a sad waste!!");
	add_item(44);
}
?>