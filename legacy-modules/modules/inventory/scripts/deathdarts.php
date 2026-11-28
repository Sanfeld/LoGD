<?php
global $session;
	apply_buff('deathdart',array(
		"name"=>"`\$De`4a`\$th `4D`\$ar`4t`\$s`0",
		"rounds"=>1,
		"minioncount"=>e_rand(1,4),
		"maxbadguydamage"=> round(legacy_num($session['user']['dragonkills'])/5),
		"minbadguydamage"=> round(legacy_num($session['user']['dragonkills'])/10),
		"effectmsg"=>"`!You throw `\$De`4a`\$th `4D`\$ar`4t`\$s`! at {badguy}`!, causing `\${damage} `!damage to {badguy}`!.",
		"effectnodmgmsg"=>"`!You throw `\$De`4a`\$th `4D`\$ar`4t`\$s`! at {badguy}`! and miss!.",
		"schema"=>"module-inventory",
	));
?>