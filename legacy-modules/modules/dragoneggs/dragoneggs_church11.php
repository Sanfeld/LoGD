<?php
function dragoneggs_church11(){
	global $session;
	page_header("Old Church");
	$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(2);
	$expbonus=legacy_num($session['user']['dragonkills'])*e_rand(4,6);
	$expgain =legacy_num($session['user']['level'])*e_rand(45,55)+legacy_num($expbonus);
	$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
	output("You spend some quality time exchanging information with `5Capelthwaite`3.  It turns out to be a very useful session.");
	output("`n`nYou exchange `%2 gems`3 for `#%s experience`3.",$expgain);
	debuglog("gained $expgain experience for 2 gems while researching dragon eggs at the Church.");
	legacy_addnav("Return to the Church","runmodule.php?module=oldchurch");
	villagenav();
}
?>