<?php
global $badguy;
//original line below added  && $badguy['creaturehealth'] >= $session['user']['hitpoints'] - add back in if this does not work
if ($badguy['type'] == 'dragon') {
	apply_buff('mistletoe',array(
		"name"=>"Mistletoe",
		"rounds"=>1,
		"minioncount"=>1,
		"maxbadguydamage"=>legacy_num($session['user']['dragonkills'])*10, 
		"effectmsg"=>"`&The `@mistletoe arrow `&hits {badguy}`&, causing `\${damage} `&damage to {badguy}`&.",
		"effectnodmgmsg"=>"`&You load up your `@mistletoe arrow`&, fire and miss!.",
		"schema"=>"module-inventory",
	));
} else {
	output("`n`7You missed!  Maybe you should try using this on a Dragon next time...`0");
}
?>