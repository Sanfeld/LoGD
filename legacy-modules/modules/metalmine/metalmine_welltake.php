<?php
function metalmine_welltake(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`n`c`b`&Metal `)Mine`c`b`n`0");
	output("You gather up `^67 gold`0.");
	$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(67);
	$chance=e_rand(1,5);
	if (is_module_active('alignment')) legacy_increment_module_pref("alignment",-1,"alignment");
	if ($chance==1){
		output("Suddenly, the `%'Under the Well Troll'`0 sees you stealing all it's money!");
		output("`n`n`%'GARRRGGGGHHHHH!!!!!!'`0 it screams.");
		output("`n`nHaving an understanding of `%'Under the Well Troll Speak'`0 you realize he just said:");
		output("`n`n`%'Kind sir, I believe that your actions are intrusive and uninspiring.  In fact, I believe that you are violating the sacred trust of the faithful and pure of heart.");
		output("Due to your inappropriate activities, I challenge you to a duel.'");
		legacy_addnav("Fight `%Under the Well Troll","runmodule.php?module=metalmine&op=welltroll");
	}else{
		$mineturnset=legacy_get_module_setting("mineturnset");
		$usedmts=$allprefs['usedmts'];
		$mineturns=legacy_num($mineturnset)-legacy_num($usedmts);
		if ($mineturns>0) output("`n`nYou have `^%s Mine %s`0 left.",$mineturns,legacy_translate_inline($mineturns>1?"Turns":"Turn"));
		elseif ($session['user']['hitpoints']>0) output("`n`nYou've used up all your `^Mine Turns`0 for the day. It's probably time for you to head out.");
		legacy_addnav("Metal Mine");
		if ($usedmts<$mineturnset){
			legacy_addnav("Work The Mine More","runmodule.php?module=metalmine&op=work");
			if (legacy_get_module_setting("limitloc")<=1) legacy_addnav("Travel To a Different Area","runmodule.php?module=metalmine&op=travel");
		}
		legacy_addnav("Leave Mine","runmodule.php?module=metalmine&op=leavemine");
	}
}
?>