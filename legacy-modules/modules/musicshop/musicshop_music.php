<?php
function musicshop_music(){
	global $session;
	musicshop_musicheader ();
	$goldlevel=legacy_get_module_setting("goldlevel");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$firstmusic=$allprefs['firstmusic'];
	$choice=$allprefs['choice'];
	$musicvisit=$allprefs['musicvisit'];
	$award=$allprefs['award'];
	$musicstudy=legacy_translate_inline(array("","play the lute","play the fiddle","play bagpipes","play the flute","play kettledrums","make a lute","make a fiddle","make bagpipes","make a flute","make kettledrums","compose festival music","compose madrigal music","compose dirges","compose symphonies","compose sonatas"));
	$musicitem=legacy_translate_inline(array("","lute","fiddle","bagpipes","flute","kettledrums","lute","fiddle","bagpipe","flute","kettledrum","festival piece","madrigal","dirge","symphony","sonata"));
	if ($allprefs['level1']==1) $level1=1;
	if ($allprefs['level2']==1) $level2=2;
	if ($allprefs['level3']==1) $level3=3;
	if ($allprefs['level4']==1) $level4=4;
	if ($allprefs['level5']==1) $level5=5;
	if ($allprefs['level6']==1) $level6=6;
	if ($allprefs['level7']==1) $level7=7;
	if ($allprefs['level8']==1) $level8=8;
	if ($allprefs['level9']==1) $level9=9;
	if ($allprefs['level10']==1) $level10=10;
	if ($allprefs['level11']==1) $level11=11;
	if ($allprefs['level12']==1) $level12=12;
	if ($allprefs['level13']==1) $level13=13;
	if ($allprefs['level14']==1) $level14=14;
	if ($allprefs['level15']==1) $level15=15;
	$level = $session['user']['level'];
	$goldlesson=legacy_num($goldlevel)*legacy_num($level);
	if ($firstmusic==0) {
		output("`QWhen you push open the door to the `%M`4usic `%S`4hop`Q you hear the little ding noise of the bells hanging from the door.`n`n`c`b`@<ding> <dong>`Q`c`b`n");
		output("You slowly look around and take in the details of the shop.`n`nOn the wall are a wide variety of minstrel's instruments.");
		output("Lutes, fiddles, bagpipes, flutes, and kettledrums each capture a piece of your imagination. Ah, the possibilities...`n`n");
		output("Then your eyes wander to the woman behind the counter. Her elfish features accent her fiery red hair, but you're quickly distracted by the sharp green from her eyes.");
		output("Is it wisdom or war that caused them to burn so brightly? Perhaps that's a story for the bard to share with you some other day.`n`n");
		output("`%'Welcome to my `%M`4usic `%S`4hop`%. I am, of course,  `%Amleine`%. My specialty is the flute, but perhaps that's not as important to you as what I have to offer.'");
		output("`n`n'Music is, in my opinion, one of the most difficult disciplines to master.");
		output("It requires the dexterity of a master swordsman and the perseverance and wisdom of the most powerful of Wizards.");
		output("The rewards for success can be more impressive than you could ever dream.'`n`n'My shop is always open for you, and I am at your service.");
		output("My prices can be a little steep, but my promise is that your dedication to this art will be well worth your effort.");
		output("As you become familiar with me, I will become more familiar with you.'`n`n'Perhaps you'd like to learn more?'");
		legacy_addnav("Rules","runmodule.php?module=musicshop&op=rules");
	}elseif ($choice==0) {
		output("`QWhen you push open the door to the `%M`4usic `%S`4hop`Q you hear the little ding noise of a the bells hanging from the door.`n`n");
		output("`c`b`@<ding> <dong>`Q`c`b`nYou look at `%Amleine`Q and tell her that you think you're ready to choose a discipline to study.`n`n");
		output("`%'Sounds good to me.  What would you like to focus on?'");
		legacy_addnav("Learn an Instrument","runmodule.php?module=musicshop&op=practice");
		legacy_addnav("Learn Instrument Making","runmodule.php?module=musicshop&op=build");
		legacy_addnav("Learn Composition","runmodule.php?module=musicshop&op=compose");
		if ($allprefs['nummastered']>0) legacy_addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
		legacy_addnav("Rules","runmodule.php?module=musicshop&op=rules");
	}elseif	($musicvisit>11 && $award==0){
		if ($session['user']['level']<15){
			output("`QYou open the door, wait a couple seconds, and hear the wonderful sound...`n`n`c`b`2<`@ding`2> `#<`3d`#on`3g`#>`Q`c`b`n");
			output("You chime up and sing a perfect 5th, completing the Major Chord. You wander over to the counter and smile at `%Amleine`Q. She smiles back.");
			output("`n`n`%'You have mastered your skill of how to `&%s`%.",$musicstudy[$choice]);
			output("There is not much that I can teach you anymore. However, your performance will have to wait until you have reached level 15.");
			output("I know you're excited to see what you're going to get, but you'll just have to wait.'`n`n `QYou give `%Amleine`Q a smile of understanding and walk out of the `%M`4usic `%S`4hop`Q.");
			output("`n`n`b`c`&Just don't forget to come back back when you reach Level 15!`n`n`b`c");
		}else{
			output("`QWhen you open the door this time, you quickly grab the bells before they hit the door. You sing in perfect pitch the sound they make, including the slight dissonance of the second bell.");
			output("`n`n`c`b`2<`@ding`2> `#<`3d`#on`3g`#>`Q`c`b`n`%Amleine `Qlooks up and smiles.");
			output("`n`n`%'Ah, my favorite student. You know, you are always welcome here, `^%s`%.'",$session['user']['name']);
			output("`n`n`QShe comes over to you and gives you a hug that communicates the friendship that can only come between two close friends and equals.");
			output("`n`n`%'Yes,	there's nothing more that I can teach you. I think you're ready to prove to the world that you know how to `&%s`%.",$musicstudy[$choice]);
			output("It's time for you to shine.'");
			legacy_addnav("Performance","runmodule.php?module=musicshop&op=award");	
		}
	}elseif($award==1){
		output("`QYou're distracted by the call of the `@Green Dragon`Q. The bells ring pleasantly in your ear, but you barely notice them.");
		output("`n`n`c`b`2<`@ding`2> `#<`3d`#on`3g`#>`Q`c`b`n`%Amleine`Q smiles at you and comes to give you a hug.`n`n`%'I have to admit, I want to be able to help you, but there's nothing more I can teach you.");
		output("It's time you put your skills to use to slay that beast that is terrorizing our kingdom. Good luck.'`n`n`Q");				
	}elseif ($level<15 && ($level == $level1 || $level == $level2 || $level == $level3 || $level == $level4 || $level == $level5 || $level == $level6 || $level == $level7 || $level == $level8 || $level == $level9 || $level == $level10 || $level == $level11 || $level == $level12 || $level == $level13 || $level == $level14 || $level == $level15)){
		output("`QYou smile as the door opens and you hear the pleasant sounds...`n`n`c`b`@<ding> <dong>`Q`c`b`n");
		output("`%Amleine`Q looks at you happily, but starts to shake her head.`n`n");
		output("`%'Oh no, you really only can study one lesson per level, and you've already completed your lessons for learning to`& %s`% for this level.",$musicstudy[$choice]);
		output("Come back once you've gained another level.'`n`n");
	}elseif((16-legacy_num($level)) < (12-legacy_num($musicvisit))){
		output("`QWith a sense of urgency you enter `%Amleine's `%M`4usic `%S`4hop`Q. In your haste, you barely notice the bells ringing.");
		output("`n`n`c`b`@<ding> <dong>`Q`c`b`n`%'Oh my!' Amleine `Qsays as she looks at you, `%'This is not good.");
		output("Unfortunately, you won't be able to finish mastering your lessons as you have fallen behind. I think it would be best if you focus your studies on something else.'");
		output("`n`n`QYou shake your head sadly as you realize that because you are `#Level %s`Q and you have only finished",$level);
		if ($musicvisit==1) {
			output("`#one lesson`Q,");
		}else{
			output("`#%s lessons`Q,",$musicvisit);
		}
		output("you won't be able to master your studies before it's time to kill the `@Green Dragon`Q.");
		output("`n`nYou will have to try again after you kill the `@Green Dragon`Q and perhaps you'll be a little more attentive to your studies next time.");
	}elseif ($session['user']['gold']<$goldlesson){
		output("`QAs soon as you enter the `%M`4usic `%S`4hop`Q you hear the bells...`n`n`c`b`@<ding> <dong>`Q`c`b`n");
		output("You're about to approach the counter when you decide to do a quick inventory of you current finances.");
		output("You do the math and realize you will need `^%s gold`Q for today's lesson.",$goldlesson);
		output("`n`nNo, you don't have enough. You better stop at the bank before you bother `%Amleine`Q.");
		if ($allprefs['nummastered']>0) legacy_addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
		legacy_addnav("Rules","runmodule.php?module=musicshop&op=rules");		
	}elseif ($musicvisit<=2) {
		output("`QYou open the door and hear the bells.`n`n`c`b`@<ding> <dong>`Q`c`b`n`%Amleine`Q smiles at your approach.");
		output("`n`n`%'I know you're familiar to me, what was your name again?'`n`n`QYou remind her of your name and `%Amleine`Q nods.");
		output("`n`n`%'Ah, yes `^ %s`%, I'm sorry.",$session['user']['name']);
		output("Don't worry, I'll remember it eventually. What can I do for you today?'");
		musicshop_musicnavs();
	}elseif ($musicvisit<=5) {
		output("`QYou open the door and hear the bells ding.`n`n`c`b`@<ding> `#<dong>`Q`c`b`nYou hum as you recognize that the bells don't play cacophonous notes, but rather play the first and third notes of the major scale.");
		output("You are starting to learn the fundamentals of music. `%Amleine`Q smiles and looks at you for a second, snaps her fingers, and greets you.");
		output("`n`n `%'Hello `^%s`%, welcome back!",$session['user']['name']);
		output("I have to tell you, you're progressing very well.'");
		if ($allprefs['amleine']==0){
			output("`n`n'It reminds me a little bit about how I started. You might find that an interesting story if you have a moment.'");
			legacy_addnav("Amleine's Story","runmodule.php?module=musicshop&op=amleine");
		}				
		output("`n`n'What would you like to do today?'`n`n");	
		musicshop_musicnavs();  
	}elseif ($musicvisit<=8) {
		output("`QThe door opens and this time you pay particular attention to the bells.`n`n`c`b`@<`2ding`@> `#<`3dong`#>`Q`c`b`n");
		output("This time you realize the notes come from the key of C. You're definitely getting a hang of music. `%Amleine`Q smiles happily upon recognizing you.");
		output("`%`n`n'It's always my pleasure to see you, `^%s`%. What would you like to do?'",$session['user']['name']);
		musicshop_musicnavs();  
	}elseif ($musicvisit<=11) {
		output("`QThe door opens and instinctively your ears perk up.`n`n`c`b`@<`2ding`@> `#<`3d`#on`3g`#>`Q`c`b`n");
		if ($allprefs['bellstory']==0) {
			output("Something's a little off though... something that was always there but that you had never noticed until today.");
			output("The second note actually is a little dissonant. When you look up at the bell, you notice a small chip out of the second one, causing the slightest impurity of sound.");
			output("You turn and notice a smile slowly glow across `%Amleine's`Q face.`n`n`%'I was waiting for the day that you would notice this,`^ %s`%.",$session['user']['name']);
			output("It means that you're close to finally appreciating music at its highest level. You're making me very proud.");
			output("If you're interested, allow me to tell you the story of the bell. If you don't have time, you can just get to your studies.'`n`n'What would you like to do today?'");
			legacy_addnav("Bell Story","runmodule.php?module=musicshop&op=story");
		}else{
			output("Something's a little off though and you recall the story that `%Amleine`Q told you about the break in the bell.");
			output("`n`n `%'Who else would be here at this time except my favorite student,`^ %s`%? Welcome back. Are you ready to study?'",$session['user']['name']);	
		}
		musicshop_musicnavs();
	}
}
?>