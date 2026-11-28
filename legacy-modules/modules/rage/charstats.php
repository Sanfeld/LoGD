<?php
		$ragepower = legacy_get_module_pref("ragepower");
		$maxpower = legacy_get_module_setting("max");
		if ($ragepower > $maxpower) {
			$ragepower = $maxpower;
			legacy_set_module_pref("ragepower",$maxpower);
		}
			$pct = floor(legacy_num($ragepower)/legacy_num($maxpower)*100);
	                $nonpct = 100-legacy_num($pct);
			if ($pct > 100) {
				$pct = 100;
				$nonpct = 0;
			} elseif ($pct < 0) {
				$pct = 0;
				$nonpct = 100;
			}
			$level = $pct . "%";
			if ($pct > 90) {
				$color = "#ff0000";
			} elseif ($pct > 60) {
				$color = "#ffff00";
			} elseif ($pct > 25) {
				$color = "#00ff00";
			} else {
				$color = "#0000ff";
			}
		$barbgcol = "#777777";
		$level = legacy_translate_inline($level);
		$rage = "";
		$rage .= "`b$level`b";
		$rage .= "<br />";
		$rage .= "<table style='border: solid 1px #000000' bgcolor='$barbgcol' cellpadding='0' cellspacing='0' width='70' height='5'><tr><td width='$pct%' bgcolor='$color'></td><td width='$nonpct%'></td></tr></table>";
global $SCRIPT_NAME;
if ($SCRIPT_NAME != "village.php" && $SCRIPT_NAME != "train.php"){
	setcharstat("`^Magical Powers`0","Rage",$rage);
}
?>