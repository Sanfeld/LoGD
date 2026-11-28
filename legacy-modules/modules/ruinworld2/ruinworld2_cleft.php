<?php
function ruinworld2_cleft(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bThe Cave`c`b`n`3");
	output("Having always found 'left' to be more fun, you wander down the passage way to the left.");
	output("Soon enough, you find yourself at a dead end.");
	output("`n`nMaybe going left isn't as fun as you'd thought.`n`n");
	legacy_addnav("Go Back to the Fork","runmodule.php?module=ruinworld2&op=cavedeep1");
	$max=17;
	if ($allprefs['cavefind']==1) $max=15;
	$rand=(e_rand(1,$max));
	switch($rand){
		case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12:
		break;
		case 13:
			output("You look down and notice the bones of a dead polar bear.");
			output("That's very strange.");
		break;
		case 14: case 15:
			output("You find a femur bone with some oily cloth.");
			output("Since you already have a light source, you decide not to mess with the cloth.");
		break;
		case 16: case 17:
			legacy_set_module_pref("cavefind",1);
			output("A bright object catches your eye. You find a");
			if ($rand==17) {
				output("`%gem`3!");
				$session['user']['gems']++;
			}else{
				output("`^piece of gold`3.");
				$session['user']['gold']++;
			}
		break;
	}
}
?>