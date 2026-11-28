<?php
function musicshop_startbuild(){
	global $session;
	musicshop_musicheader ();
	musicshop_levelstudy();
	$goldlevel=legacy_get_module_setting("goldlevel");
	$level = $session['user']['level'];
	$goldlesson=legacy_num($goldlevel)*legacy_num($level);
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($goldlesson);
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$musicvisit=$allprefs['musicvisit'];
	$choice=$allprefs['choice'];
	$musicstudy=legacy_translate_inline(array("","play the lute","play the fiddle","play bagpipes","play the flute","play kettledrums","make a lute","make a fiddle","make bagpipes","make a flute","make kettledrums","compose festival music","compose madrigal music","compose dirges","compose symphonies","compose sonatas"));
	$musicitem=legacy_translate_inline(array("","lute","fiddle","bagpipes","flute","kettledrums","lute","fiddle","bagpipe","flute","kettledrum","festival piece","madrigal","dirge","symphony","sonata"));
	output("`QYou hand over your `^%s gold`Q and look expectantly.`n`n",$goldlesson);
	if ($musicvisit<=4) {
		output("`%Amleine`Q takes you to the `%W`4ood `%S`4hop`Q and guides you with your lessons on how to make a `&%s`Q.",$musicitem[$choice]);
		output("`n`nIt's an intensive learning experience and after a while you feel like some of it is finally starting to sink in.`n`n");
		musicshop_earlylesson();
	}elseif	($musicvisit<=7) {
		output("`QYou grab your tools and head to the `%W`4ood `%S`4hop`Q where your incomplete `&%s`Q waits for you.",$musicitem[$choice]);
		output("When she arrives, you start to work on intermediate skills of `&%s`Q making.",$musicitem[$choice]);
		output("`n`nYou feel like you're doing a great job, and look up at `%Amleine`Q  expectantly.`n`n");
		musicshop_midlesson();
	}elseif ($musicvisit<=10){
		output("`%'Ready for another lesson?' Amleine`Q asks you with a smile.");
		output("Of course you are, and you follow her to the `%W`4ood `%S`4hop`Q to work on completing your `&%s`Q.",$musicitem[$choice]);
		output("The lessons are definitely becoming much more difficult, but `%Amleine`Q guides you expertly.`n`n");
		musicshop_latelesson();
	}elseif ($musicvisit>10){
		legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
		output("`QAs soon as you walk in, you realize something is different about today.");
		output("Yes, today will be your final day making your `&%s`Q.",$musicitem[$choice]);
		output("You've worked very hard to get to this point, and it's just a matter of making some finishing touches on your instrument.");
		output("You walk with `%Amleine`Q back to the `%W`4ood `%S`4hop`Q and together you put the master touches on your instrument.`n`n");		
		switch(e_rand(1,35)){
			case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: case 18: case 19:
				output("`QTogether you complete the instrument, modeled after the works of the `&%s`Q makers of old.",$musicitem[$choice]);
				output("`n`n`%'I have to admit, an instrument of this quality would be an honor for any musician to hold.");
				output("In fact, that will be the final test for you.");
				output("If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give your instrument a try in a public performance by Seth.");
				output("Remember, you haven't proven mastery of how to `&%s`% until the instrument has had a chance to shine under the hands of a master.'`n`n",$musicstudy[$choice]);
				output("`QThe excitement gives a lilt in your step and the people all see you walking a little more proudly.  You gain `&One Charm Point`Q.");
				$session['user']['charm']++;
			break;
			case 20: case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29:
				output("`%'You're instrument is wonderful.");
				output("Truly, it is.");
				output("Since this is a gem of an instrument, I want to give you something so that you don't forget about this amazing accomplishment.'");
				output("`n`n`%Amleine`Q takes out a beautiful `\$g`^e`@m`Q and you know its value is worth quite a bit.");
				output("`n`nIn fact, it's worth `%3 gems`Q.`n`n");
				output("`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give your instrument a try in a public performance by Seth.");
				output("Remember, you haven't proven mastery of how to `&%s`% until the instrument has had a chance to shine under the hands of a master.'`n`n",$musicstudy[$choice]);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(3);
			break;
			case 30: case 31: case 32:
				output("`%'This has come together beautifully.");
				output("What more can I say?'");
				output("`Q`n`nYou feel quite happy about your instrument.");
				output("Your hard work has paid off quite well.");
				output("The adrenaline gives you strength and energy.");
				output("`n`nYou decide you can go back to the forest `@3 times more`Q.`n`n");
				output("`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give your instrument a try in a public performance by Seth.");
				output("Remember, you haven't proven mastery of how to `&%s`% until the instrument has had a chance to shine under the hands of a master.'`n`n",$musicstudy[$choice]);
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
			break;	
			case 33: case 34:
				output("`%Amleine`Q reviews your instrument very thoughtfully.");
				output("`n`n`%'You know, I'm not sure about this piece.");
				output("I think it's pretty good, but there is something peculiar about its assembly that isn't quite typical of a standard `&%s`%.",$musicitem[$choice]);
				output("But don't take my word for it.");
				output("The proof will be how well it performs under the hands of a bard.");
				output("Nonetheless, the work is complete.'");
				output("`n`n`QThe lukewarm reception by `%Amleine`Q brings you down a little.");
				If ($session['user']['turns']>=2) {
					output("`QYou lose `@2 Turns`Q");
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(2);
				}elseif ($session['user']['turns']==1) {
					output("`QYou `&Lose one Charm`Q and `@One Turn`Q");
					$session['user']['charm']--;
					$session['user']['turns']--;
				}else{
					output("You `&Lose Three Charm`Q");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(3);
				}
				output("second-guessing your work.");
				output("`n`n`%'I tell you what, why don't you come back to my storefront and we'll talk about testing your instrument out in front of a public audience in the hands of a bard.");
				output("If you don't have the time today, you can come back later though.");
				output("Maybe I'm wrong, and it will turn out to be very successful!");
				output("Remember, you haven't mastered how to `&%s`% until the instrument has had a chance to shine under the hands of a master.'`n`n",$musicstudy[$choice]);
			break;	
			case 35:
				output("`QYou hold up the instrument and beam with pride.");
				output("`%Amleine`Q smiles with you in excitement and anticipation of hearing your instrument used in a public performance.");
				output("`n`nThe energy of a job well done gives you a chance to go back to the forest at least `@5 More Times`Q!!");
				output("`n`n`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give your instrument a try in a public performance by Seth.");
				output("Remember, you haven't proven mastery of how to `&%s`% until the instrument has had a chance to shine under the hands of a master.'`n`n",$musicstudy[$choice]);
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
			break;	
		}
	}
}
?>