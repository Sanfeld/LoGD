<?php
			legacy_addnav("Back to the Vault","runmodule.php?module=clanvault&op=enter");
			if (httpget('action')=='on') {
				legacy_set_module_pref('showNot',1);
				output("`%`b`cNotifications are ON.`c`b`n");
			} elseif (httpget('action')=='off') {
				legacy_set_module_pref('showNot',0);
				output("`%`b`cNotifications are OFF.`c`b`n");
			}
			output("`@This is where you can choose to show `^Ye Olde Mail`@ notifications.`n");
			legacy_addnav("Actions");
			if (legacy_get_module_pref('showNot','clanvault')==1) {
				legacy_addnav("`@Toggle notifications `\$OFF","runmodule.php?module=clanvault&op=preference&action=off");
			} else {
				legacy_addnav("`@Toggle notifications `\$ON","runmodule.php?module=clanvault&op=preference&action=on");
			}
?>