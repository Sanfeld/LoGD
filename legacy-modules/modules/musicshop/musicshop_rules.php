<?php
function musicshop_rules(){
	musicshop_musicheader ();
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$choice=$allprefs['choice'];
	$musicvisit=$allprefs['musicvisit'];
	$goldlevel=legacy_get_module_setting("goldlevel");
	$level = $session['user']['level'];
	$goldlesson=legacy_num($goldlevel)*legacy_num($level);
	$musicstudy=legacy_translate_inline(array("","play the lute","play the fiddle","play bagpipes","play the flute","play kettledrums","make a lute","make a fiddle","make bagpipes","make a flute","make kettledrums","compose festival music","compose madrigal music","compose dirges","compose symphonies","compose sonatas"));
	if ($allprefs['firstmusic']==0){
		output("`%'As I mentioned, music is not a skill that can be mastered lightly. Here's how my shop works:`n`n");
		$allprefs['firstmusic']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	output("`c`b`%R`4ules`n`n`c`b");
	if ($choice==0) {
		output("`61. You will first need to choose a discipline to study.");
		output("Once you make your choice, you will need to follow through with studying it.");
		output("There are 3 types of musical studies you can work on:");
		output("`!Performance`6, `@Instrument Making`6, and `\$Composition`6.");
		output("Each has five different focuses from which you will need to choose one from.`n`n");
	}else{
		output("`61. You are currently studying how to`b`& %s`b`6.",$musicstudy[$choice]);
		output("This is your current focus.");
		output("Due to the difficulty of mastering a discipline, you will be required to continue focusing on this until you have completed your studies.");
		output("You can't change your studies once you've started them.`n`n");
	}
	output("`72. Each day of study will cost you more as your lessons become more difficult.");
	output("You will need to pay `^%s gold`7 per level.",$goldlevel);
	if ($choice==0) output("By the way, your first lesson is always free!");
	else output  ("Your current fee for today's lesson is`^ %s gold`7.",$goldlesson);
	output("`n`n`63. In order to master your lessons, you'll need to study for `b`& at least 12 Different Levels`b`6.");
	output("It's up to you to remember to practice!");
	if ($musicvisit==1) output("You have `b`&completed ONE lesson`b`6 so far.");
	if ($musicvisit>1) output("You have `b`&completed %s lessons`b`6 so far.",$musicvisit);	
	output("If you get behind in your studies, you will not be able to master your discipline no matter what.");
	output("Music is a harsh master.`n`n");
	output("`74.  Upon completion of your studies, you will have to demonstrate your abilities, after which I will present you with your award.");
	output("Each award is different depending on what you have chosen to study.`n`n");
	output("`65.  You may not repeat studying any area until you have completed every focus in every discipline.");
	output("After all, I want you to expand your talents in all directions.");
	if (legacy_get_module_setting("musicbio")==1){
		if ($allprefs['masterful']==0) output("Once you have completed all of the disciplines, your Bio will show you as `^First Level Master of Music`6.  Every time you complete all areas, your bio will update with a new title to reflect this.");
		if ($allprefs['masterful']>0 && $allprefs['nummastered']<10) output("Your bio will update as you continue to demonstrate mastery of all the areas of music.");
		if ($allprefs['masterful']>=10) output("You are the `5`bThe Ultimate Supreme Grandmaster of Music`b`6.  You may continue your studies, but your title shows you are the best there is.");
	}
	output_notl("`n`n");
	if ($choice==0) {
		output("`%'Are you ready to choose your discipline?'`n`n");
		legacy_addnav("Learn an Instrument","runmodule.php?module=musicshop&op=practice");
		legacy_addnav("Learn Instrument Making","runmodule.php?module=musicshop&op=build");
		legacy_addnav("Learn Composition","runmodule.php?module=musicshop&op=compose");
	}elseif ($session['user']['gold']<	$goldlesson){
		legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");		
	}else{
		output("`%'Are you ready to continue your studies on how to`& %s`%?'",$musicstudy[$choice]);
		legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
		legacy_blocknav("runmodule.php?module=musicshop&op=rules");
	}
	if ($allprefs['nummastered']>0) legacy_addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
}
?>