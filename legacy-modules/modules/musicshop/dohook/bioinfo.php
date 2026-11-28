<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs','musicshop',$args['acctid']));
	if (legacy_get_module_setting("musicbookbio")==1){
		if ($allprefs['nummastered']>=1 || $allprefs['masterful']>=1){
			$argsid = $args['acctid'];
			$argsname = $args['login'];
			legacy_addnav("Musicbook", "runmodule.php?module=musicshop&op=musicbook&user=$argsid&username=$argsname&return=".URLencode($_SERVER['REQUEST_URI']));
		}
	}
	if (legacy_get_module_setting("musicbio")==1){
		if ($allprefs['masterful']>0) output("`^Musical Achievement Title: ");
		if ($allprefs['masterful']>9) output("`5`bThe Ultimate Supreme Grandmaster of Music`b");
		elseif ($allprefs['masterful']==9) output("`6Third Level Supreme Grandmaster of Music");
		elseif ($allprefs['masterful']==8) output("`QSecond Level Supreme Grandmaster of Music");
		elseif ($allprefs['masterful']==7) output("`&First Level Supreme Grandmaster of Music");
		elseif ($allprefs['masterful']==6) output("`\$Third Level Grandmaster of Music");
		elseif ($allprefs['masterful']==5) output("`%Second Level Grandmaster of Music");
		elseif ($allprefs['masterful']==4) output("`!First Level Grandmaster of Music");
		elseif ($allprefs['masterful']==3) output("`#Third Level Master of Music");
		elseif ($allprefs['masterful']==2) output("`@Second Level Master of Music");
		elseif ($allprefs['masterful']==1) output("`^First Level Master of Music");
		if ($allprefs['masterful']>0) output_notl("`n");
	}
?>