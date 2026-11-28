<?php
		$manalevel = legacy_get_module_pref("manalevel");
		$manapower = legacy_get_module_pref("manapower");
		$maxpower = legacy_num(legacy_get_module_setting("minmax")) + legacy_num($manalevel)*legacy_num(legacy_get_module_setting("increment"));
		if ($manapower > $maxpower) {
			$manapower = $maxpower;
			legacy_set_module_pref("manapower",$maxpower);
		}
			$pct = floor(legacy_num($manapower)/legacy_num($maxpower)*100);
	                $nonpct = 100-legacy_num($pct);
			if ($pct > 100) {
				$pct = 100;
				$nonpct = 0;
			} elseif ($pct < 0) {
				$pct = 0;
				$nonpct = 100;
			}
			$level = $manapower;
			if ($pct > 90) {
				$color = "#0000ff";
			} elseif ($pct > 60) {
				$color = "#00ff00";
			} elseif ($pct > 25) {
				$color = "#ffff00";
			} else {
				$color = "#ff0000";
			}
		$barbgcol = "#777777";
		$level = legacy_translate_inline($level);
		$mana = "";
		$mana .= "`b$level / $maxpower`b";
		$mana .= "<br />";
		$mana .= "<table style='border: solid 1px #000000' bgcolor='$barbgcol' cellpadding='0' cellspacing='0' width='70' height='5'><tr><td width='$pct%' bgcolor='$color'></td><td width='$nonpct%'></td></tr></table>";
	global $SCRIPT_NAME;
if ($SCRIPT_NAME != "village.php" && $SCRIPT_NAME != "train.php"){
setcharstat("`^Magical Powers`0","Mana",$mana);
}
?>