<?php
$moves = legacy_get_module_pref("moves","chest");
$boxes = legacy_get_module_setting("chestmoves","chest");
if ($moves<=0) {
$moves = legacy_num($moves) + legacy_num( $boxes);
		legacy_set_module_pref("moves",$moves,"chest");
		output("`^You may open more treasure chests today!");
}else{
	output("You still can open treasure chests today...this would be a sad waste!!");
	add_item(45);
}
?>