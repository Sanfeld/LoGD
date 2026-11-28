<?php
/*
Temple of Shadow and Light
File Name: temple.php
Author: Chris Vorndran (Sichae)
Version: 1.0

One of my moderators notices a barreness to the Gardens.
So, him and I concocted some ideas.
I rushed out and decided to make this one.
I hope it all works out.
Wish me luck!
*/
function temple_getmoduleinfo(){
    $info = array(
        "name"=>"Temple of Shadow and Light",
        "author"=>"Chris Vorndran",
        "version"=>"1.5",
        "category"=>"Gardens",
        "download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=82",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module provides something new for the Gardens. By helping/destroying people in the forest, a user will be able to trade in points for certain boons.",
        "settings"=>array(
			"Temple of Shadow and Light Settings,title",
            "times"=>"How many times can you encounter a special per DK,int|20",
			"alignamnt"=>"How much does this increase Alignment,int|5",
			"Temple Costs,title",
			"speccost"=>"How much does increment specialty cost,int|1",
			"statcost"=>"How much do attack and defense cost.int|6",
        ),
        "prefs"=>array(
			"Temple of Shadow and Light Preferences,title",
            "used"=>"How many times has the special been found this DK,int|0",
            "points"=>"How many points has the user earned,int|0",
            "quota"=>"Has the quota been filled for this dk,bool|0",
        ),
		"requires"=>array(
			"alignment"=>"1.76|Chris Vorndran - `6Original Script by: `QWebPixie - `6Status Bar by: `#Lonny Luberts, http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=64",
		),
    );
    return $info;
}
function temple_install(){
    module_addhook("gardens");
    module_addhook("dragonkilltext");
    module_addeventhook("forest", "return 100;");
    return true;
}
function temple_uninstall(){
    return true;
}
function temple_dohook($hookname,$args){
    global $session;
	
	require_once("modules/alignment/func.php");
	$align = get_align();
	$evilalign = legacy_get_module_setting('evilalign','alignment');
	$goodalign = legacy_get_module_setting('goodalign','alignment');
    switch($hookname){      
	    case "gardens":
	        legacy_addnav("Rest and Relaxation");
	        legacy_addnav("Temple of Shadow & Light","runmodule.php?module=temple&op=enter");
	        break;
	    case "dragonkilltext":
	        if ($align >= $goodalign){
	            $color = legacy_translate_inline("`&white`0");
	        }elseif ($align <= $evilalign){
	            $color = legacy_translate_inline("`)black`0");
	        }else{
				$color = legacy_translate_inline("`7gray`0");
			}
	        output("`n`n`@A small faerie walks over to you and begins to sap a %s`@ energy from you.",$color);
	        output(" As your spirit is drained, the small faerie returns to the gardens.");
	        legacy_set_module_pref("used",0);
	        legacy_set_module_pref("quota",0);
	        break;
		}
    return $args;
}
function temple_runevent($type){
    temple_helpers($type);
}

function temple_helpers($type){
    global $session;
	$evilalign = legacy_get_module_setting('evilalign','alignment');
	$goodalign = legacy_get_module_setting('goodalign','alignment');
	require_once("./modules/alignment/func.php");
    $align = get_align();
	$alignamnt = legacy_get_module_setting("alignamnt");
    $used = legacy_get_module_pref("used");
    $quota = legacy_get_module_pref("quota");
	$times = legacy_get_module_setting("times");
    $from = "forest.php?";
    $session['user']['specialinc'] = "module:temple";
    $op = httpget('op');

	if ($align == 0){
		output("You look around and see nothing.");
		output(" A brief image of the gardens flashes in your mind, but you dismiss it.");
	}else{
	    if ($op=="" || $op=="search"){
	        if ($quota == 1){
	            if ($align>=$goodalign){
					$apref = legacy_translate_inline("`&good`0");
	            }if ($align<$evilalign){
					$apref = legacy_translate_inline("`)bad`0");
	            }else{
					$apref = legacy_translate_inline("`7normal`0");
	            }
	            output("A small faerie wanders out and beats you on the nose.");
	            output(" You have already done enough %s deeds for this lifetime.",$apref);
	        } else {
	            output("You wander into a small clearing and from the outside, you can hear shrill cries.`n");
	            output("You pick up your things and dash out of the forest and over to the source of crying.`n");
	            output("You stop in the middle of your trek and wonder. \"`3Should I stay or should I go?\"");
	            legacy_addnav("Help Them", $from . "op=help");
	            legacy_addnav("Destroy Them", $from . "op=dest");
	        }
	    }
	}
    if ($op == "help"){
		require_once("./modules/alignment/func.php");
		align("+$alignamnt");				
		$points = legacy_num(legacy_get_module_pref("points"))+1;
		legacy_set_module_pref("points",$points);
		$used = legacy_num(legacy_get_module_pref("used"))+1;
		legacy_set_module_pref("used",$used);
		if ($used >= $times){
			legacy_set_module_pref("quota",1);
		}    
        output("You cautiously run over to the source of the screaming and you find");
        switch(e_rand(1,3)){
            case 1:
                output(" a little girl, being attacked by a wolf.");
                output(" You walk over and beat the wolf on the head, making it scamper away.");
                output(" The girl stands up and hugs you tightly.`n`n");
                output(" `3\"Thanks so much!\"");        
                break;
            case 2:
                output(" a little boy, stuck in a well.");
                output(" You take out a long silver rope and lower it into the well.");
                output(" You hoist the boy out and he hugs you.`n`n");
                output(" `3\"Thanks a bunch!\"");
                break;
            case 3:
                output(" an old man, trapped under a fallen log.");
                output(" You walk over and easily lift the log off of him.");
                output(" He gains his stance and kindly shakes your hand.`n`n");
                output(" `3\"Thanks Kiddo!\"");
                break;
            }
        }
    if($op=="dest"){
		require_once("./modules/alignment/func.php");
		align("-$alignamnt");
		$points = legacy_num(legacy_get_module_pref("points"))+1;
		legacy_set_module_pref("points",$points);
		$used = legacy_num(legacy_get_module_pref("used"))+1;
		legacy_set_module_pref("used",$used);
		if ($used >= $times){
			legacy_set_module_pref("quota",1);
		}
        output("You cautiously run over to the source of the screaming and you find");
        switch(e_rand(1,3)){
            case 1:
                output(" a little girl, being attacked by a wolf.");
                output(" You heckle the wolf and it begins to chew into the girl harder.");
                output(" Your sadistic self can't help but watch.");
                output(" In the end, the little girl dies.");
                output(" You shrug it off and continue in the woods.");
				break;
            case 2:
				output(" an old man, trapped under a log.");
                output(" You walk over and sit on the log.");
                output(" You watch as the old man writhes about and screams.");
                output(" The screams die out and you look down and see a puddle of blood.");
                output(" You finish up your sandwich and walk off.");
				break;
            case 3:
				output(" a little boy, stuck in a well.");
                output(" You look down and hear the little boy call out for help.");
                output(" Smiling, you chuck a few rocks down, bludgeoning the kid.");
                output(" After you throw a rather large rock, no sound is heard.");
                output(" You dust of your hands and walk off into the woods.");
				break;
		}
	}
}
function temple_run(){
    global $session;
	$evilalign = legacy_get_module_setting('evilalign','alignment');
	$goodalign = legacy_get_module_setting('goodalign','alignment');
	require_once("./modules/alignment/func.php");
    $align = get_align();
    $points = legacy_get_module_pref("points");
    $quota = legacy_get_module_pref("quota");
	$speccost = legacy_get_module_setting("speccost");
	$statcost = legacy_get_module_setting("statcost");
    if ($align>=$goodalign){
        $talign = legacy_translate_inline("`&Light`0");
    }elseif ($align<$evilalign){
        $talign = legacy_translate_inline("`)Shadow`0");
    } else {
        $talign = legacy_translate_inline("`7Neutrality`0");
    }
    page_header("Temple of Shadow and Light");
    $op = httpget('op');
    output("`c`b`&Temple of Shadow and Light`0`b`c`n");
	switch ($op){
		case "enter":
	        output("A vast temple folds out in front of you.");
	        output(" A grand tapestry lines the floor, depicting a heroic battle against the Dragon Queen.");
	        output(" A surge of power overwhelms you and you collapse to the ground.");
	        output("`n`n You awake in a small chamber and look all around.");
	        output(" Not a single thing to look upon.");
	        output(" A small faerie flutters over to you.`n`n");
	        output(" \"`5So, you have found this temple, eh?`0\" she smirks.`n`n");
	        output(" You look upon her and laugh.`n`n");
	        output(" \"`5Do you want my services or not?`0\" she scoffs.`n`n");
	        legacy_addnav("Answer");
	        legacy_addnav("Yes, I do","runmodule.php?module=temple&op=agree");
	        legacy_addnav("No, I'm leaving","gardens.php");
			break;
		case "agree":
			if($points >= $speccost) {
		        output("The tiny faerie frees you and takes you over to a small pedestal.");
		        output(" \"`5So...it seems you are aligned with the %s.",$talign);
		        output(" `5Well, I do offer some services. What would you like?`0\"");
				legacy_addnav("Options");
		        if ($points >= $speccost) {
					legacy_addnav("Increase Specialty","runmodule.php?module=temple&op=spec");
}else{
output("Why don't you try going to the forest and feeding your alignment.`n`n");
		    }
		        if ($points >= $statcost){
					legacy_addnav("Options");
		            legacy_addnav("Increase Attack","runmodule.php?module=temple&op=atk");
		            legacy_addnav("Increase Defense","runmodule.php?module=temple&op=def");
		        }    
			}else{
		        output("Why don't you try going to the forest and feeding your alignment.`n`n");
		    }
			break;
		case "spec":
	        output("The tiny faerie taps you on the brow, and a small speck of blood drapes down.");
	        $points = legacy_num(legacy_get_module_pref("points"))-legacy_num($speccost);
	        legacy_set_module_pref("points",$points);
	        require_once("lib/increment_specialty.php");
	        increment_specialty("`3");
			break;
		case "atk":
	        output("The tiny faerie attacks at your arms, and your muscles get larger.");
	        $session['user']['attack']++;
			$points = legacy_num(legacy_get_module_pref("points"))-legacy_num($statcost);
	        legacy_set_module_pref("points",$points);
			break;
		case "def":
	        output("The tiny faerie attacks at your back, and your skin gets a bit more hard.");
	        $session['user']['defense']++;
	        $points = legacy_num(legacy_get_module_pref("points"))-legacy_num($statcost);
	        legacy_set_module_pref("points",$points);
			break;
	    }
	if ($op != "enter"){
		legacy_addnav("Gardens");
		legacy_addnav("Return to Reality","gardens.php");
	}
page_footer();
}
?> 