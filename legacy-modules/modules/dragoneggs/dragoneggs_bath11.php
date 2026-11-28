<?php
function dragoneggs_bath11(){
	global $session;
	page_header("The Outhouse");
	output("`n`c`b`2The Outhouse`b`c`2`n");
	$gems=e_rand(1,3);
	if ($gems==3 && e_rand(1,3)<3) $gems=2;
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(400);
	$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
	output("You pay the money and buy the book.  You read through it quickly and discover a way of identifying gems.  You look around and find `%%s %s`2.",$gems,legacy_translate_inline($gems>1?"gems":"gem"));
	debuglog("lost 400 gold and gained $gems gems while researching dragon eggs at the Outhouse.");
	legacy_addnav("Return to the Outhouse","runmodule.php?module=outhouse");
	legacy_addnav("Return to the Forest","forest.php");
}
?>