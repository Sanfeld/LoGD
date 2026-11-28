<?php
function ruinworld2_pteridrops3(){
	global $session;
	output("`#`c`bLanding`c`b`n`3");
	$dropped=e_rand(1,5);
	output("You realize that you're going to die from the fall. You close your eyes, say some very poetic final words...");
	if ($dropped<=4){
		output("`n`nAnd land in a large pile of... err... well... how can I put this?");
		output("`n`nI'd rather not talk about what you landed in.  However, it's not pretty.  And neither are you anymore.");
		output("`n`nYou `&lose 3 charm`3.");
		output("`n`nLuckily, you don't sustain any significant injuries.");
		legacy_addnews("%s smells like they jumped into a large pile of triceratops manure.",$session['user']['name']);
		apply_buff('manure',array(
			"startmsg"=>"`n`3Your opponent cringes at your smell.",
			"name"=>"`3Dinosaur Manure Smell",
			"rounds"=>-1,
		));
		legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
	}else{
		output("`n`nAnd land in what appears to be a nest!");
		output("`n`nYou look around, a little bit shocked by your luck, and realize where you are...");
		output("It looks like you've been dropped into the nest of the pterodactyl!!!");
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		if ($allprefs['pteronest']==0){
			output("`n`nThe pterodactyl is nowhere to be found!");
			output("What would you like to do next?");
			legacy_addnav("Search the Nest","runmodule.php?module=ruinworld2&op=searchnest");
		}else{
			output("`n`nYou suddenly recognize that you've been in this nest before. You try to find anything of value but all you can see are broken eggshells and degraded armor.");
			$chance=e_rand(1,4);
			if ($chance==4) {
				require_once("modules/ruinworld2/ruinworld2_func.php");
				ruinworld2_ptero();
				legacy_blocknav("runmodule.php?module=ruinworld2&op=exit");
			}
		}
		legacy_addnav("Leave the Nest","runmodule.php?module=ruinworld2&op=exit");
	}
}
?>