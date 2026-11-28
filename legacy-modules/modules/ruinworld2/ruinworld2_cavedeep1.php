<?php
function ruinworld2_cavedeep1(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bThe Cave`c`b`n`3");	
	$max=17;
	if ($allprefs['cavefind']==1) $max=15;
	$rand=(e_rand(1,$max));
	switch($rand){
		case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12:
		break;
		case 13:
			output("You look down and notice the bones of a dead penguin.");
			output("That's very strange.`n`n");
		break;
		case 14:
		case 15:
			output("You find a femur bone with some oily cloth.");
			if ($allprefs['haslight']==0){
				$allprefs['haslight']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
				output("After thinking it through for a moment, you realize that this could make a great torch.`n`n");
			}else{
				output("Since you already have a light source, you decide not to mess with the cloth.`n`n");
			}
		break;
		case 16: case 17:
			$allprefs['cavefind']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			output("A bright object catches your eye. You find a");
			if ($rand==17) {
				output("`%gem`3!`n`n");
				$session['user']['gems']++;
			}else{
				output("`^piece of gold`3.`n`n");
				$session['user']['gold']++;
			}
		break;
	}
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['haslight']==0){
		output("You start to take a couple steps into the cave but you suddenly hear some very ominous sounding noises.");
		output("Perhaps you should come back with some kind of torch or something.");
	}else{
		legacy_addnav("Left","runmodule.php?module=ruinworld2&op=cleft");
		legacy_addnav("Right","runmodule.php?module=ruinworld2&op=cright");
		if ($allprefs['cave2']==0){
			$allprefs['cave2']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			output("Now that you have a light source, you feel much safer going into the cave.  You walk in slowly and hear deep growling which makes you walk even more slowly.");
			output("`n`nSoon enough, you find you've come to a fork in the passage.");
			output("`n`nWhich direction will you go?");
		}else{
			output("You're back at the fork in the cave.");
		}
	}
	legacy_addnav("Back to the Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
}
?>