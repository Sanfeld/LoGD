<?php
	$vaulttime = legacy_num(legacy_get_module_setting('vaulttime')) * 3600;
			if ($session['user']['clanid']!=0 and httpget("op")=="" && $session['user']['clanjoindate'] < date("Y-m-d H:i",time()-legacy_num($vaulttime))) {
				if ($session['user']['clanrank']>0) {
					legacy_addnav("~");
					legacy_addnav("Clan Vault","runmodule.php?module=clanvault&op=enter");
				}
			}
?>