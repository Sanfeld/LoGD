<?php
if ($session['user']['dragonkills'] >= 50) {
$tries = legacy_get_module_pref("tries","beach_sandcastle");
$allowed = legacy_get_module_setting("perday","beach_sandcastle");
if ($tries >= $allowed) {
$tries = legacy_num($tries) - legacy_num(1);
		legacy_set_module_pref("tries",$tries,"beach_sandcastle");
		output("`^You may build another Sandcastle today!");
}else{
	output("You still build a Sandcastle today...this would be a sad waste!!");
	add_item(111);
}
} else {}
if ($session['user']['dragonkills'] < 50) {
add_item(111);
output("This item is not useful to you until you can access Kujitai Beach.");
}
?>