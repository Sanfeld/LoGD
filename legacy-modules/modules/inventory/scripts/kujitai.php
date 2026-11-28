<?php
global $session;
	apply_buff('kujitai',array(
		"name"=>"`%K`!ujitai `%T`!hrowing `%S`!tars`0",
		"rounds"=>1,
		"minioncount"=>e_rand(1,4),
		"maxbadguydamage"=> round(legacy_num($session['user']['dragonkills'])/5),
		"minbadguydamage"=> round(legacy_num($session['user']['dragonkills'])/10),
		"effectmsg"=>"`!You throw `%K`!ujitai `%T`!hrowing `%S`!tars at {badguy}`!, causing `\${damage} `!damage to {badguy}`!.",
		"effectnodmgmsg"=>"`!You throw `%K`!ujitai `%T`!hrowing `%S`!tars at {badguy}`! and miss!.",
		"schema"=>"module-inventory",
	));
?>