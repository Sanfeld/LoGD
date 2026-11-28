<?php
       		if (!legacy_get_module_setting('stipendrunonce')) {
				if ($session['user']['clanid']!=0) {
					legacy_set_module_pref("stipends", legacy_get_module_setting("maxstipends"));
					legacy_set_module_pref("requests", legacy_get_module_setting("maxrequests"));
				}
			}
       		if (!legacy_get_module_setting('resetlimitrunonce')) {
				if ($session['user']['clanid']!=0) {
					legacy_set_module_pref("withdrawgoldtoday", 0);
					legacy_set_module_pref("withdrawgemstoday", 0);
				}
			}		
			if (!legacy_get_module_setting('resetreceiverunonce')) {
				if ($session['user']['clanid']!=0)
				{
					legacy_set_module_pref("stipendreceive", 0);
				}
			}
?>