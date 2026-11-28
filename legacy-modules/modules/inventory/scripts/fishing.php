<?php
$rented = legacy_get_module_pref("rented","icefishing");
$rent = legacy_get_module_setting("rent","icefishing");
if ($rented >= $rent) {
$rented = legacy_num($rented) - legacy_num(1);
		legacy_set_module_pref("rented",$rented,"icefishing");
		output("`^You may rent equipment again today at Wholly Mackerel Ice Fishing Shoppe!");
}else{
	output("You still have rental turns available...this would be a sad waste!!");
	add_item(37);
}
?>