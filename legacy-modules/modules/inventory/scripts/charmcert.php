<?php
// Fixed for PHP 8: the original had a missing ";", a stray "}" and used $gain before setting it.
$amt = rand(1,3);
$gain = (int) legacy_num(legacy_get_module_pref("chmuses","forestguild")) + legacy_num($amt);
legacy_set_module_pref("chmuses",$gain,"forestguild");
output("`@You turn in your `RCharm Certificate`@ at `tThe `GForest `tGuild`@, and gain %s uses of `RThe Charm Guild!",$amt);
?>
