<?php
function musicshop_practiceplay(){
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
		output("`%Amleine`Q takes you to the `%P`4ractice `%R`4oom`Q and guides you with your lessons on how to play the `&%s`Q.",$musicitem[$choice]);
		output("`n`nIt's an intensive learning experience and after a while you feel like some of it is finally starting to sink in.`n`n");
		musicshop_earlylesson();
	}elseif	($musicvisit<=7) {
		output("`QYou borrow a `&%s`Q from `%Amleine`Q and wander back to the `%P`4ractice `%R`4oom`Q.  When she arrives, you start to work on intermediate skills of the `&%s`Q.",$musicitem[$choice],$musicitem[$choice]);
		output("`n`nYou feel like you're doing a great job, and look up at `%Amleine`Q  expectantly.`n`n");
		musicshop_midlesson();
	}elseif ($musicvisit<=10){
		output("`%'Ready for another lesson?' Amleine`Q asks you with a smile.");
		output("Of course you are, and you follow her to the `%P`4ractice `%R`4oom`Q with your`& %s`Q.",$musicitem[$choice]);
		output("The lessons are definitely becoming much more difficult, but `%Amleine`Q guides you expertly.`n`n");
		musicshop_latelesson();
	}elseif ($musicvisit>10){
		legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
		output("`QAs soon as you walk in, you realize something is different about today.");
		output("Yes, today will be your final lesson on the `&%s`Q.",$musicitem[$choice]);
		output("You've worked very hard to get to this point, and it's just a matter of learning a couple extra subtle techniques.");
		output("You walk with `%Amleine`Q back to the `%P`4ractice `%R`4oom`Q together to take your last lesson.");
		output("You perform a very complicated composition for `%Amleine`Q and look at her expectantly.`n`n");		
		switch(e_rand(1,35)){
			case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: case 18: case 19:
				output("`%'I have to admit, a performance of such skill would enthrall even the most unappreciative audience.");
				output("In fact, that will be the final test for you.'");
				output("`n`n'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give a public concert.");
				output("Remember, you haven't proven mastery of how to `&%s`% until you've proven yourself in concert.'`n`n",$musicstudy[$choice]);
				output("`QThe excitement gives a lilt in your step and the people all see you walking a little more proudly.");
				output("You gain `&One Charm Point`Q.");
				$session['user']['charm']++;
			break;
			case 20: case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29:
				output("`%'You're performance is wonderful.");
				output("Truly, it is.");
				output("Since this is a gem of a performance, I want to give you something so that you don't forget about this amazing accomplishment.'");
				output("`n`n`%Amleine`Q takes out a beautiful `\$g`^e`@m`Q and you know its value is worth quite a bit.");
				output("`n`n  In fact, it's worth `%3 gems`Q.`n`n");
				output("`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give a public concert.");
				output("Remember, you haven't proven mastery of how to `&%s`% until you've proven yourself in concert.'`n`n",$musicstudy[$choice]);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(3);
			break;
			case 30: case 31: case 32:
				output("`%'This has come together beautifully.");
				output("What more can I say?'");
				output("`Q`n`nYou feel quite happy about your performance.");
				output("Your hard work has paid off quite well.");
				output("The adrenaline gives you strength and energy.`n`n");
				output("You decide you can go back to the forest `@3 times more`Q.`n`n");
				output("`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give a public concert.");
				output("Remember, you haven't proven mastery of how to `&%s`% until you've proven yourself in concert.'`n`n",$musicstudy[$choice]);
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
			break;	
			case 33: case 34:
				output("`%Amleine`Q reviews your performance very thoughtfully.");
				output("`%`n`n'You know, I'm not sure about your technique.");
				output("I think it's pretty good, but there is something peculiar about your approach to the second movement that is different than that of a typical performance on a `&%s`%.",$musicitem[$choice]);
				output("But don't take my word for it.");
				output("The proof will be how well an audience receives you.");
				output("Nonetheless, your lessons are complete.'");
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
				output("`n`n`%'I tell you what, why don't you come back to my storefront and we'll talk about performing in front of a public audience.");
				output("If you don't have the time today, you can come back later though.");
				output("Maybe I'm wrong, and it will turn out to be very successful!");
				output("Remember, you haven't mastered how to `&%s`% until you've shown the world your talent.'`n`n",$musicstudy[$choice]);
			break;	
			case 35:
				output("`QYou put down your instrument and beam with pride.");
				output("`%Amleine`Q smiles with you in excitement at your performance.");
				output("`n`nThe energy of a job well done gives you a chance to go back to the forest at least `@5 More Times`Q!!`n`n");
				output("`%'If you have some time, we can go back to the front of the office to talk a little more.");
				output("Otherwise, come and visit me one more time and we'll see if you're ready to give a public concert.");
				output("Remember, you haven't proven mastery of how to `&%s`% until you've proven yourself in concert.'`n`n",$musicstudy[$choice]);
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
			break;	
		}
	}
}
?>