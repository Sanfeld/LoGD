<?php
	global $session;
	$op = httpget("op");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$musicvisit=$allprefs['musicvisit'];
	$award=$allprefs['award'];
	$choice=$allprefs['choice'];
	$firstmusic=$allprefs['firstmusic'];
	$musicstudy=legacy_translate_inline(array("","play the lute","play the fiddle","play bagpipes","play the flute","play kettledrums","make a lute","make a fiddle","make bagpipes","make a flute","make kettledrums","compose festival music","compose madrigal music","compose dirges","compose symphonies","compose sonatas"));
	$musicitem=legacy_translate_inline(array("","lute","fiddle","bagpipes","flute","kettledrums","lute","fiddle","bagpipe","flute","kettledrum","festival piece","madrigal","dirge","symphony","sonata"));
	$goldlevel=legacy_get_module_setting("goldlevel");
	$level = $session['user']['level'];
	$goldlesson=legacy_num($goldlevel)*legacy_num($level);

if ($op=="music"){
	require_once("modules/musicshop/musicshop_music.php");
	musicshop_music();
}
if ($op=="amleine"){
	require_once("modules/musicshop/musicshop_amleine.php");
	musicshop_amleine();
}
if ($op=="continues"){
	musicshop_musicheader ();
	legacy_blocknav ("village.php");
	output("`%Amleine`Q looks at you as a tear falls from her eye.");
	output("`n`n`%'I will never forget escaping my home town with my best friend.");
	output("I'm sorry, but do you remember what kind of animal my best friend was?'`n`n");
	legacy_addnav("Penguin","runmodule.php?module=musicshop&op=1");
	legacy_addnav("Dog","runmodule.php?module=musicshop&op=2");
	legacy_addnav("Cat","runmodule.php?module=musicshop&op=3");
	legacy_addnav("Frog","runmodule.php?module=musicshop&op=4");
	legacy_addnav("Platypus","runmodule.php?module=musicshop&op=5");
	legacy_addnav("Hummingbird","runmodule.php?module=musicshop&op=6");
	legacy_addnav("Duck","runmodule.php?module=musicshop&op=7");
	legacy_addnav("Scorpion","runmodule.php?module=musicshop&op=8");
	legacy_addnav("Monkey","runmodule.php?module=musicshop&op=9");
	legacy_addnav("Horse","runmodule.php?module=musicshop&op=10");
}
if ($op=="1" || $op=="2" || $op=="3" || $op=="4" || $op=="5" || $op=="6" || $op=="7" || $op=="8" || $op=="9" || $op=="10"){
	musicshop_musicheader ();
	$animalname=legacy_translate_inline(array("","Plunky Penguin","Dougy Dog","Klicky Kitty","Flicky Froggy","Patience the Platypus","Humly Hummingbird","Dinky Duck","Scrungy Scorpion","Macky Monkey","Humphrey Horsey"));
	$animaltype=legacy_translate_inline(array("","bird","dog","cat","frog","platypus","bird","bird","scorpion","monkey","horse"));
	$animal=$allprefs['animal'];
	if ($animal==$op){
		output("`%'Yeah, `#%s`% was his name. He was a really good %s.'",$animalname[$animal],$animaltype[$animal]);
		musicshop_goodanimal();
	}else{
		musicshop_badanimal();
	}
}
if ($op=="story"){
	require_once("modules/musicshop/musicshop_story.php");
	musicshop_story();
}
if ($op=="continue2"){
	musicshop_musicheader ();
	legacy_blocknav ("village.php");
	output("`QYou stagger from the story.`n`n`%'By now I'm sure you can understand why that is the one race in the world that I have little love for.'`n`n");
	output("`%Amleine`Q looks at you for a glimmer of confirmation and understanding. You can only reply that you understand why she would hate...`n`n");
	legacy_addnav("Dwarves","runmodule.php?module=musicshop&op=11");
	legacy_addnav("Imps","runmodule.php?module=musicshop&op=12");
	legacy_addnav("Dark Elves","runmodule.php?module=musicshop&op=13");
	legacy_addnav("Felynes","runmodule.php?module=musicshop&op=14");
	legacy_addnav("Drow","runmodule.php?module=musicshop&op=15");
	legacy_addnav("Trolls","runmodule.php?module=musicshop&op=16");
	legacy_addnav("Humans","runmodule.php?module=musicshop&op=17");
	legacy_addnav("Storm Giants","runmodule.php?module=musicshop&op=18");
	legacy_addnav("Halflings","runmodule.php?module=musicshop&op=19");
	legacy_addnav("Gnomes","runmodule.php?module=musicshop&op=20");
}
if ($op=="11" || $op=="12" || $op=="13" || $op=="14" || $op=="15" || $op=="16" || $op=="17" || $op=="18" || $op=="19" || $op=="20"){
	musicshop_musicheader ();
	$racetype=legacy_translate_inline(array("","Dwarves","Imps","Dark Elves","Felynes","Drow","Trolls","Humans","Storm Giants","Halflings","Gnomes"));
	if ($allprefs['race']==$op){
		$race=legacy_num($allprefs['race'])-10;
		output("`%'Well, I don't want you to get the wrong impression. I don't hate %s, I just fear them more than other races.",$racetype[$race]);	
		musicshop_rightrace();
	}else{
		musicshop_wrongrace();
	}
}
if ($op=="rules"){
	require_once("modules/musicshop/musicshop_rules.php");
	musicshop_rules();
}
if ($op=="completed"){
	musicshop_musicheader ();
	output("`%'You have completed studies in the following areas:'`n`n");
	if ($allprefs['plute']==2) output("`^Lute Performance`n");
	if ($allprefs['pfiddle']==2) output("`!Fiddle Performance`n");
	if ($allprefs['pbagpipes']==2) output("`\$B`@a`\$g`@p`\$i`@p`\$e`@s `\$P`@e`\$r`@f`\$o`@r`\$m`@a`\$n`@c`\$e`n");
	if ($allprefs['pflute']==2) output("`#Flute Performance`n");
	if ($allprefs['pkettledrums']==2) output("`%Kettledrum Performance`n");
	if ($allprefs['mlute']==2) output("`^Lute Making`n");
	if ($allprefs['mfiddle']==2) output("`!Fiddle Making`n");
	if ($allprefs['mbagpipes']==2) output("`\$B`@a`\$g`@p`\$i`@p`\$e`@s `\$M`@a`\$k`@i`\$n`@g`n");
	if ($allprefs['mflute']==2) output("`#Flute Making`n");
	if ($allprefs['mkettledrums']==2) output("`%Kettledrum Making`n");
	if ($allprefs['festival']==2) output("`@F`2estival `^M`6usic `@C`2omposition`n");	
	if ($allprefs['madrigal']==2) output("`%M`5adrigal `%M`5usic `%C`5omposition`n");
	if ($allprefs['dirges']==2) output("`)Dirge Composition`n");
	if ($allprefs['symphonies']==2) output("`3Symphony Composition`n");
	if ($allprefs['sonatas']==2) output("`\$S`4onata `\$C`4omposition`n");
	if ($musicvisit==0) {
		output("`Q`nAre you ready to choose your area of study?`n`n");
		legacy_addnav("Learn an Instrument","runmodule.php?module=musicshop&op=practice");
		legacy_addnav("Learn Instrument Making","runmodule.php?module=musicshop&op=build");
		legacy_addnav("Learn Composition","runmodule.php?module=musicshop&op=compose");
		legacy_addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	}elseif ($session['user']['gold']<$goldlesson){
		legacy_addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	}else{	
		musicshop_musicnavs();
		legacy_blocknav("runmodule.php?module=musicshop&op=completed");
	}
	legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
}
if ($op=="practice"){
	require_once("modules/musicshop/musicshop_practice.php");
	musicshop_practice();
}
if ($op=="learnlute"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to play the `^Lute`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to your new instrument.`n`n");
	musicshop_lute();
	output("`QYou begin your rudimentary exploration of the `^Lute");
	$allprefs['plute']=1;
	$allprefs['choice']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="learnfiddle"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to play the `!Fiddle`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to your new instrument.`n`n");
	musicshop_fiddle();
	output("`QYou begin your rudimentary exploration of the `!Fiddle");
	$allprefs['pfiddle']=1;
	$allprefs['choice']=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="learnbagpipes"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to play the `\$B`@a`\$g`@p`\$i`@p`\$e`@s`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to your new instrument.`n`n");
	musicshop_bagpipes();
	output("`QYou begin your rudimentary exploration of the `\$B`@a`\$g`@p`\$i`@p`\$e`@s");
	$allprefs['pbagpipes']=1;
	$allprefs['choice']=3;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="learnflute"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to play the `#Flute`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to your new instrument.`n`n");
	musicshop_flute();
	output("`QYou begin your rudimentary exploration of the `#flute");
	$allprefs['pflute']=1;
	$allprefs['choice']=4;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="learnkettledrums"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to play the `%Kettledrums`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to your new instrument.`n`n");
	musicshop_kettledrums();
	output("`QYou begin your rudimentary exploration of the `%Kettledrums ");
	$allprefs['pkettledrums']=1;
	$allprefs['choice']=5;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="build"){
	require_once("modules/musicshop/musicshop_build.php");
	musicshop_build();
}
if ($op=="makelute"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to make `^Lutes`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the history of the instrument you're going to make.`n`n");
	musicshop_lute();
	output("`QYou begin your rudimentary exploration of `^Lute`Q making");
	$allprefs['mlute']=1;
	$allprefs['choice']=6;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="makefiddle"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to make `!Fiddles`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the history of the instrument you're going to make.`n`n");
	musicshop_fiddle();
	output("`QYou begin your rudimentary exploration of `!Fiddle`Q making");
	$allprefs['mfiddle']=1;
	$allprefs['choice']=7;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="makebagpipes"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to make `\$B`@a`\$g`@p`\$i`@p`\$e`@s`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the history of the instrument you're going to make.`n`n");
	musicshop_bagpipes();
	output("`QYou begin your rudimentary exploration of `\$B`@a`\$g`@p`\$i`@p`\$e `Qmaking");
	$allprefs['mbagpipes']=1;
	$allprefs['choice']=8;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="makeflute"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to make `#Flute`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the history of the instrument you're going to make.`n`n");
	musicshop_flute();
	output("`QYou begin your rudimentary exploration of `#Flute `Qmaking");
	$allprefs['mflute']=1;
	$allprefs['choice']=9;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="makekettledrums"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to make `%Kettledrums`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the history of the instrument you're going to make.`n`n");
	musicshop_kettledrums();
	output("`QYou begin your rudimentary exploration of `%Kettledrum `Qmaking");
	$allprefs['mkettledrums']=1;
	$allprefs['choice']=10;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
}
if ($op=="compose"){
	require_once("modules/musicshop/musicshop_compose.php");
	musicshop_compose();
}
if ($op=="writefestival"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to compose `@F`2estival `^M`6usic`Q.`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the basics of `@F`2estival `^M`6usic`Q.`n`n");
	output("`%'The increasing reliance on the interval of the third as a consonance is one of the most pronounced features of early Festival Music. Previously, thirds had been considered dissonances.");
	output("Polyphony, in use since the 12th century, became increasingly elaborate with highly independent voices throughout the 14th century:");
	output("the beginning of the 15th century showed simplification, with the voices often striving for smoothness. `@F`2estival `^M`6usic`% often focused on a basic three chord structure accented with simple meter.'");
	output("`n`n`QYou begin your rudimentary exploration of `@F`2estival `^M`6usic`Q Composition");
	$allprefs['festival']=1;
	$allprefs['choice']=11;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
	//information thanks to http://en.wikipedia.org/wiki/Renaissance_music
}
if ($op=="writemadrigal"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to compose `%M`5adrigal `%M`5usic`Q.");
	output("`n`n `%Amleine`Q begins your first lesson (which is free) by introducing you to the basics of `%M`5adrigal `%M`5usic`Q.`n`n");
	output("`%'M`5adrigal`% is a vocal music form that flourished in the Renaissance, originating in Italy.");
	output("The M`5adrigal`% is generally written for four to six voices that may or may not be accompanied.");
	output("M`5adrigals`% are usually set to short love poems, though the words are occasionally about death, war, etc.");
	output("They were extremely popular in England and Italy, and also produced in France, Germany, and a few in Spain.'");
	output("`n`n`QYou begin your rudimentary exploration of `%M`5adrigal `%M`5usic`Q Composition");
	$allprefs['madrigal']=1;
	$allprefs['choice']=12;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
	//information thanks to http://www.music.vt.edu/musicdictionary/textm/Madrigal.html
}
if ($op=="writedirges"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to compose `)Dirge Music`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the basics of `)Dirge `QComposition.`n`n");
	output("`%'A `)Dirge`% is a somber song expressing mourning or grief, such as would be appropriate for performance at a funeral.'");
	output("`n`n`QYou begin your rudimentary exploration of `)Dirge`Q Composition");
	$allprefs['dirges']=1;
	$allprefs['choice']=13;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
	//information thanks to http://en.wikipedia.org/wiki/Dirge
}
if ($op=="writesymphonies"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to compose `3Symphonies`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the basics of `3Symphony `QComposition.`n`n");
	output("`%'`3Symphonies`% are large compositions for orchestra, generally in three or four movements.");
	output("The `3Symphony`% may also be defined as a sonata for orchestra.");
	output("The earlier `3Symphonies`%, those of the Classical era, were generally simpler, and of a smaller scale.'");
	output("`n`n`QYou begin your rudimentary exploration of `3Symphony`Q Composition");
	$allprefs['symphonies']=1;
	$allprefs['choice']=14;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
	//information thanks to http://www.music.vt.edu/musicdictionary
}
if ($op=="writesonatas"){
	musicshop_musicheader ();
	output("`QYou decide to learn how to compose `\$S`4onatas`Q.");
	output("`n`n`%Amleine`Q begins your first lesson (which is free) by introducing you to the basics of `\$S`4onata `QComposition.`n`n");
	output("`%'A `\$S`4onata `% is a composition for one or more solo instruments, one of which is usually a harpsicord, usually consisting of three or four independent movements varying in key, mood, and tempo.'");
	output("`n`n`QYou begin your rudimentary exploration of `\$S`4onata`Q Composition");
	$allprefs['sonatas']=1;
	$allprefs['choice']=15;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_firstlesson();
	musicshop_levelstudy();
	//information thanks to http://www.answers.com/topic/sonata
}
if ($op=="maestro"){
	require_once("lib/titles.php");
	require_once("lib/names.php");
	musicshop_musicheader ();
	$newtitle = "Maestro";
	$newname = change_player_title($newtitle);
	$session['user']['title'] = $newtitle;
	$session['user']['name'] = $newname;
	output("`%'Good job, `^%s`%!!'",$session['user']['name']);
}	
if ($op=="practiceplay"){
	require_once("modules/musicshop/musicshop_practiceplay.php");
	musicshop_practiceplay();
}
if ($op=="startbuild"){
	require_once("modules/musicshop/musicshop_startbuild.php");
	musicshop_startbuild();
}
if ($op=="startcompose"){
	require_once("modules/musicshop/musicshop_startcompose.php");
	musicshop_startcompose();
}
if ($op=="award"){
	require_once("modules/musicshop/musicshop_award.php");
	musicshop_award();
}
if ($op=="hof"){
	require_once("modules/musicshop/musicshop_hof.php");
	musicshop_hof();
}
if ($op=="musicbook"){
	require_once("modules/musicshop/musicshop_musicbook.php");
	musicshop_musicbook();
}
page_footer();
?>