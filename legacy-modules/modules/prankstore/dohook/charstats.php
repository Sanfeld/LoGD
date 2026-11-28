<?php
	for ($i = 13; $i < 16; $i++){
		if ($session['user']['acctid']==legacy_get_module_setting("prankon".$i)){
			$vitresult=legacy_get_module_setting("result".$i);
			$info=legacy_get_module_setting($vitresult."prank".$i);
			if ($i==13) $type=legacy_translate_inline("`QBowel `@Movements");
			elseif ($i==14) $type=legacy_translate_inline("`^Back `!Hair");
			else $type=legacy_translate_inline("`%Potency");
			setcharstat("`\$Vital Info`0", "$type", "`\$`b$info`b");
		}
	}
?>