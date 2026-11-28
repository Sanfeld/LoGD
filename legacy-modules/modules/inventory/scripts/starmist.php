<?php
	global $session;
	require_once("lib/http.php");
	require_once("lib/increment_specialty.php");
	$oldspecialty = $session['user']['specialty'];
		$effect = e_rand(1,9);
	switch($effect){
		case 1:
		$session['user']['specialty'] = "RY";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 2 usage points in `b`^Archer`b`2!!");
		}else{
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 1 usage point in `b`^Archer`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 2:
		$session['user']['specialty'] = "CM";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`6");
			increment_specialty("`6");
			increment_specialty("`6");
			increment_specialty("`6");
			increment_specialty("`6");
			increment_specialty("`6");
			output("`2You have gained 2 usage points in `b`6Chicken Mage`b`2!!");
		}else{
			increment_specialty("`6");
			increment_specialty("`6");
			increment_specialty("`6");
			output("`2You have gained 1 usage point in `b`6Chicken Mage`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 3:
		$session['user']['specialty'] = "DA";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");		
			output("`2You have gained 2 usage points in `b`\$Dark Arts`b`2!!");
		}else{
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			output("`2You have gained 1 usage point in `b`\$Dark Arts`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 4:
		$session['user']['specialty'] = "GE";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`2");
			increment_specialty("`2");
			increment_specialty("`2");
			increment_specialty("`2");
			increment_specialty("`2");
			increment_specialty("`2");
			output("`2You have gained 2 usage points in `b`2Geomancy`b`2!!");
		}else{
			increment_specialty("`2");
			increment_specialty("`2");
			increment_specialty("`2");
			output("`2You have gained 1 usage point in `b`2Geomancy`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 5:
		$session['user']['specialty'] = "MP";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`%");
			increment_specialty("`%");
			increment_specialty("`%");
			increment_specialty("`%");
			increment_specialty("`%");
			increment_specialty("`%");
			output("`2You have gained 2 usage points in `b`%Mystical Powers`b`2!!");
		}else{
			increment_specialty("`%");
			increment_specialty("`%");
			increment_specialty("`%");
			output("`2You have gained 1 usage point in `b`%Mystical Powers`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 6:
		$session['user']['specialty'] = "NI";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`3");
			increment_specialty("`3");
			increment_specialty("`3");
			increment_specialty("`3");
			increment_specialty("`3");
			increment_specialty("`3");
			output("`2You have gained 2 usage points in `b`3Samurai Skills`b`2!!");
		}else{
			increment_specialty("`3");
			increment_specialty("`3");
			increment_specialty("`3");
			output("`2You have gained 1 usage point in `b`3Samurai Skills`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 7:
		$session['user']['specialty'] = "SW";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 2 usage points in `b`^Swordsman`b`2!!");
		}else{
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 1 usage point in `b`^Swordsman`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 8:
		$session['user']['specialty'] = "TS";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 2 usage points in `b`^Thieving Skills`b`2!!");
		}else{
			increment_specialty("`^");
			increment_specialty("`^");
			increment_specialty("`^");
			output("`2You have gained 1 usage point in `b`^Thieving Skills`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
		case 9:
		$session['user']['specialty'] = "WS";
		$amount=(e_rand(1,2));
		if($amount == 2){
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			output("`2You have gained 2 usage points in `b`\$Warrior Skills`b`2!!");
		}else{
			increment_specialty("`\$");
			increment_specialty("`\$");
			increment_specialty("`\$");
			output("`2You have gained 1 usage point in `b`\$Warrior Skills`b`2!!");
		}
		$session['user']['specialty'] = $oldspecialty;
		break;
}															
?>