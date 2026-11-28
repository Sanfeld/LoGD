<?php
function dragoneggs_weapons25(){
	global $session;
	$op = httpget("op");
	$op2 = httpget("op2");
	$op3 = httpget("op3");
	page_header("Weapon Shoppe");
	output("`c`b`&MightyE's Weapons`b`c`7");
	output("Deciding that you know a good deal when you hear one, you go through your gems to give to `!MightyE`7.");
	output("`n`nTrying to be fair, you give him some of your better gems.`n`n");
	if ($op2==1){
		output("He gives you `^300 gold`7 for the `%gem`7.");
		$session['user']['gems']--;
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(300);
		debuglog("spent 1 gem to gain 300 gold by researching at the MightyE's Weapons.");
	}elseif ($op2==2){
		output("He gives you `^900 gold`7 for the `%2 gems`7.");
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(2);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(900);
		debuglog("spent 2 gems to gain 900 gold by researching at the MightyE's Weapons.");
	}else{
		output("He gives you `^1500 gold`7 for the `%3 gems`7.");
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(3);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(1500);
		debuglog("spent 3 gems to gain 1500 gold by researching at the MightyE's Weapons.");
	}
	legacy_addnav("Return to MightyE's Weapons","weapons.php");
	villagenav();
}
?>