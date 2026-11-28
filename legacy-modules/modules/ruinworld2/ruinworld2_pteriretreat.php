<?php
function ruinworld2_pteriretreat(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bRetreat!`c`b`n`3");
	output("You decide it's a good idea to head back.`n`n");
	$rand=10;
	if ($allprefs['pterofight']==1) $rand=9;
	switch(e_rand(1,$rand)){
		case 1: case 2: case 3: case 4:
			output("You make it back feeling a little disappointed in yourself.  Maybe you weren't ready to track down the pterodactyl quite yet.");
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=continue");
		break;
		case 5: case 6: case 7:
			output("You get lost trying to find your way back and `\$lose a turn`3.");
			$session['user']['turn']--;
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=continue");
		break;
		case 8: case 9:
			output("You make it back in record time.  In fact, you feel like you could spend more time looking around. You `@gain 2 extra turns`3.");
			$session['user']['turn']= legacy_num($session['user']['turn']) + legacy_num(2);
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=continue");
		break;
		case 10:
			output("You are just about to get back when suddenly you hear an ear splitting squawk. It seems like the Pterodactyl has been tracking you!");
			output("`n`nYou don't have a chance to escape.  You'll have to fight!");
			$allprefs['pterofight']=2;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Fight the Pterodactyl","runmodule.php?module=ruinworld2&op=attack");
		break;
	}
}
?>