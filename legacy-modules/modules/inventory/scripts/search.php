<?php
$searches = legacy_get_module_pref("researches","dragoneggs");
$allowed = legacy_get_module_setting("research","dragoneggs");
if ($searches >= $allowed) {
$amount=(e_rand(3,5));
$searches = legacy_num($searches) - legacy_num($amount);
		legacy_set_module_pref("researches",$searches,"dragoneggs");
		output("`^You may search %s more times today for Dragon eggs!",$amount);
}else{
	output("You still have searches left...this would be a sad waste!!");
	add_item(65);
}
?>