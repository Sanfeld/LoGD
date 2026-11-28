<?php

function sweets_boon(){
	global $session;
        $outcome = 15;
require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator==true){
        $outcome = legacy_num($outcome) + legacy_num(5);
}else if($donator==false){}
require_once("lib/buffs.php");
$has=has_buff("`^Felix Felicitas`0");
if ($has==true){
        $outcome = legacy_num($outcome) + legacy_num(3);
}else if ($has==false){}
	$int = e_rand(1,$outcome);
	switch ($int){
		case 1: case 2: case 3: case 4: case 5: case 16: case 21:
			// Gold Rewards
			$gold_gain = floor(1000/legacy_num($int));
			output("`3Mystie grins and pulls a ripcord.");
			output("\"`%Congratulations! You have won `^%s `%gold for being our random choice customer!`3\"",$gold_gain);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold_gain);
			break;
		case 6: case 7: case 8: case 9: case 10:
			// HP Loss
			$hp_loss = legacy_num($int)*3;
			output("`3You begin to convulse and fall out of your chair.");
			output("You hit the ground and lose `\$%s `3hitpoints.",$hp_loss);
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hp_loss);
			if ($session['user']['hitpoints'] < 1) $session['user']['hitpoints'] = 1;
			break;
		case 11: case 12: case 13: case 17: case 19: case 22:
			// Turns
			$turn_gain = e_rand(1,3);
			output("`3After you are finished with your snack, you feel energetic!");
			output("You feel as if you could face `@%s `3forest %s!",$turn_gain, legacy_translate_inline($turn_gain==1?"creature":"creatures"));
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($turn_gain);
			break;
		case 14: case 15: case 18: case 20: case 23:
			// Gem Reward
			$gem_gain = ($int==14?1:2);
			output("`3After you are done, you feel the need to sneeze.");
			output("You find yourself sneezing quite vigorously and see %s %s underneath your chair!",$gem_gain, legacy_translate_inline($gem_gain==1?"gem":"gems"));
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gem_gain);
			break;
	}
}

?>