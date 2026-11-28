<?php
function villageimp_getmoduleinfo(){
	$info = array(
		"name" => "Village Imp",
		"author" => "`%K`1alisiin",
		"version" => "1.0",
		"Download" => "`\$Not Released Publicly",
		"category" => "Village Specials",
		"description" => "Catch an Imp, do various things, minor boon/bane - mostly humor",
		);
	return $info;
}
function villageimp_install(){
	module_addeventhook("village", "return 35;");
	return true;
}
function villageimp_uninstall(){
	return true;
}
function villageimp_runevent($type){
	global $session;	
	$session['user']['specialinc'] = "module:villageimp";
	$from = "village.php?";
	$op=httpget('op');
	switch($op){
		case "search":
		case "":
		output("Suddenly an imp bounds out of the forest racing helter skelter across the Village Square.`n`n");
		legacy_addnav("What Do You Do");
		legacy_addnav("Chase the Imp",$from."op=chase");
		legacy_addnav("Ignore it",$from."op=nope");
	break;
		case "chase":
              output("putting on a burst of speed, you pelt after the Imp across the village, determined to catch him...`n`n");
               	$rand =e_rand(1,6);
               	switch ($rand) {
            	case 1: case 2:
	              output("Just as it appears he is going to escape, he seems to trip over his own feet and lands face first on the Village Green.  Screaming at the top of your lungs you jump onto him.  You've Caught an Imp!!");
		legacy_addnav("What Do You Do");
		legacy_addnav("Tickle The Imp",$from."op=tickle");
		legacy_addnav("Drop-Kick The Imp",$from."op=dropkick");
		legacy_addnav("Dress Up The Imp",$from."op=dress");
		legacy_addnav("Roast The Imp",$from."op=roast");
		legacy_addnav("Release The Imp",$from."op=release");
              	break;
              	case 3:
	              output("Slowly you gain on him, just as you can almost reach out and grab him by the scruff of the neck he looks over his shoulder.  Gasping he reaches quickly into his pocket and tosses some round pebbles right under your feet!!`n`n");
	              output("Skidding across the now slippery surface of the village you find yourself stopped by an oddly placed rock...`n`n");
	              output("Unfortunately, about half the town has just seen how the Imp just managed to outwit you and not only that, injure you as well..`n`n");
	              $hploss = round(legacy_num($session ['user']['hitpoints']) * 0.03);
	              output("You lose 2 Charm Points from embarrassment, and %s hitpoints from the fall!!",$hploss);
	              $session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
	              $session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
	              legacy_addnews("%s `2just got up close and personal with a large rock compliments of an Imp!",$session['user']['name']);
		          legacy_addnav("Continue","village.php");
                          $session['user']['specialinc']="";	              
              	break;
              	case 4:
	              output("Racing as fast as you possibly can, you reach out to grab the Imp just as he zigzags around a large pile of something.. which you step straight in and slide right on through!!`n`n");
	              output("The Imp stops at the edge of the forest, pokes his tongue out at you, sticks his thumbs in his ears and waggles his fingers at you, and then  disappears amongst the follaige.  At that moment you are overcome with a powerful stench, and suddenly, you realize just what it was you stepped in!!`n`n");
	              output("The townspeople point and laugh at your misfortune...you lose 2 Charm Points, and spend one turn cleaning Dragon Poo off your boots!");
	              $session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num( 1);
	              $session['user']['charm'] = legacy_num($session['user']['charm']) - legacy_num( 2);
	              legacy_addnews("%s `2stepped in a pile of dragon poo while chasing an Imp! Bring a clothespin!!",$session['user']['name']);
		          legacy_addnav("Continue","village.php");
                          $session['user']['specialinc']="";
              	break;
              	case 5: case 6:
	              output("Suddenly he turns left, straight down a passageway you never noticed before, something about it being Imp-sized is probably why.  There's no way you can fit in there!!`n`n");
	              output("Cursing your luck, you drop to your knees to peer down the passageway, just as the Imp turns a distant corner laughing madly to himself.  Sighing you start to stand when something glints just inside the entrance.  A piece of `^gold`0`n`n");
	              output("Shrugging, you poke your hand into the passageway, and snag the `^gold piece`0 and stuff it into your pouch.");
	              $session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(1);
		          legacy_addnav("Continue","village.php");
                          $session['user']['specialinc']="";
              	break;
          	}
          break;
		case "tickle":
		$losthp = round(legacy_num($session ['user']['hitpoints']) * 0.03);
		output("A vicious gleam comes into your eye, and you begin to mercilessly tickle the poor, helpless Imp!!");
		output("The Imp starts thrashing and twisting in your hands, laughing hysterically trying to break free as you mercilessly tickle him...`n`n");
		$rand=e_rand(1,3);
               	switch ($rand) {		
				case 1:
					output("Eventually, one of his fists connects...slamming hard into your nose!  OUCH, that smarts!!  You lose %s hit points, and the Imp squirms from your grasp and makes a mad dash into the woods, as you grab your now bleeding nose.",$losthp);
					output("Nursing your bruised ego and nose, you look around for something else to do.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($losthp);
					legacy_addnews("%s got punched in the nose by an Imp!",$session['user']['name']);	
		          	legacy_addnav("Continue","village.php");				
				break;
				case 2:
					output("You keep a firm grip whilst continuing to tickle him, and before long, he screams \"UNCLE!!\" and you smell something ....foul... Not only that, you feel something.. Warm?!?!`n");
					output("Looking down, you let out a gasp and drop the Imp as you realise the Imp has wet his pants!!  And yours!!  Ewwwww!!");
					output("Your alignment goes down slightly for your actions, and you lose 2 Charm Points because of the pee-pee...");
					legacy_increment_module_pref("alignment",-2,"alignment");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
					legacy_addnews("%s made an Imp go pee-pee in his pants!",$session['user']['name']);
		          	legacy_addnav("Continue","village.php");	
				break;
				case 3:
					output("The Imp struggles and squirms trying to break free, thrashing and kicking to no avail...`n");
					output("Finally, he emits a small whimpering sound and looks you directly in the eye with tears rolling down his cheeks.  He begs you to stop.  Feeling sorry for the poor pathetic little creature, you decide to stop and set him free.`n`n");
					output("He rewards you by kicking you soundly in the shins before darting off into the safety of the forest.  Your alignment receives a boost because of your kindness.");
					legacy_increment_module_pref("alignment",2,"alignment");
					legacy_addnav("Continue","village.php");
				break;
			}
              	$session['user']['specialinc']="";				
			break;
		case "dropkick":
	    $hploss = round(legacy_num($session ['user']['hitpoints']) * 0.03);	
		output("You get a good running start, to administer a good drop-kick on the helpless Imp...`n`n");
		$rand=e_rand(1,4);
               	switch ($rand) {
				case 1:
					output("You plant your left foot, drop the Imp, and wind up with your right foot, looking for some serious yardage...`n");
					output("You connect with his backside, and let out a high pitched yelp... dropping the Imp you hop about holding your foot... Looking up just in time to see several rocks falling out of the Imp's pockets!! ");
					output("The Imp scuttles off into the forest, and you hop around for quite some time cursing the tricky little Imp.`n");
					output("You lose %s hit points due to your injured foot.",$hploss);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
					legacy_addnews("%s injured a foot trying to give an Imp \"flying lessons!\"",$session['user']['name']);
					legacy_addnav("Continue","village.php");				
				break;
				case 2:
					output("So intent are you on getting good 'hang time' that you don't notice there's a large pile of something right in your path.. that is until you slip in it!!`n");
					output("You slide halfway across the village and before ending up in a pile of manure near the Stables.  You're covered from head to toe in dragon poo and stable manure... getting it all over your armor.  Meanwhile, the Imp scampers harmlessly away, laughing!!`n");
					output("The worst part is, everyone in the village saw you slip in the dragon poo AND land in manure!  You lose 2 Charm Points!");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
					legacy_addnews("%s had a crappy day, slipping in a pile of dragon poo and landing in some manure while trying to give an Imp \"flying lessons!\"",$session['user']['name']);
					legacy_addnav("Continue","village.php");					
				break;
				case 3:
					output("You plant your left foot, drop the Imp, and wind up with your right foot, looking for some serious yardage...`n");
					output("You connect with his backside to the tune of a satisfying thud, and watch as the Imp, yelling, cursing and screaming, goes hooking over the village square,");
					output("right in between two trees at the edge of the forest...SCORE!!`n`n");
					output("Dusting off your hands and with a big grin plastered over your face, you walk off into the village, looking for something else to do...");
					legacy_addnews("%s successfully gave an Imp \"flying lessons\" today",$session['user']['name']);
								apply_buff('hangtime',array(
								"name"=>"Hang Time",
								"rounds"=>7,
								"wearoff"=>"`4The high-flying feeling fades.",
								"atkmod"=>1.03,
								"defmod"=>1.06,
								"activate"=>"offense"
								));	
					legacy_addnav("Continue","village.php");	
				break;
				case 4:
					output("You plant your left foot, drop the Imp, and wind up with your right foot, looking for some serious yardage...`n");
					output("You plant the kick, feeling good.. Until you look up.. The Imp landed just about 5 feet in front of you, jumping to his feet he laughs as he scuttles off into the woods.  Too bad.`n");
					output("You lose a charm point, because everyone saw what a lousy attempt you made...");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(1);
					legacy_addnews("%s failed in an attempt to give an Imp \"flying lessons\" today",$session['user']['name']);
					legacy_addnav("Continue","village.php");					
				break;
			}
              	$session['user']['specialinc']="";				
			break;
		case "dress":
		$hploss = round(legacy_num($session ['user']['hitpoints']) * 0.03);
		output("You pin down the helpless Imp, and whip some baby-doll clothes out of your pack, intent on dressing up the little Imp...`n`n  Not that anyone is wondering why you're carrying baby-doll clothes!");
		$rand=e_rand(1,3);
               	switch ($rand) {
				case 1:
					output("You manage to get the Imp's dirty, filthy, rags of clothing off him, but the Imp, spitting, clawing, kicking, hitting, and squirming, manages to squiggle away from you and run into the forest, naked!`n");
					output("You wasted a turn trying, but no other harm was done...");
              



                                                  legacy_rawoutput("<CENTER><embed 
src='http://www.kalisiin.com/music/streak1.mp3' loop=false height='15px' hidden=true>");
			legacy_rawoutput("</CENTER><BR><BR>");



		                                ///  break;
                                                ///  case 2:
                                                ///  rawoutput("<CENTER><embed 
///src='http://www.kalisiin.com/music/streak2.mp3' loop=false height='15px' ///hidden=true>");
			// 
///output("%s",$trackname);
////			rawoutput("</CENTER><BR><BR>");
///		                                  break;
///                                                  case 3:
///                                                  rawoutput("<CENTER><embed 
///src='http://www.kalisiin.com/music/streak3.mp3' loop=false height='15px' ///hidden=true>");
			// 
////output("%s",$trackname);
////			rawoutput("</CENTER><BR><BR>");
////		                                  break;
////                                                  case 4:
////                                                  rawoutput("<CENTER><embed 
////src='http://www.kalisiin.com/music/streak4.mp3' loop=false height='15px' ///hidden=true>");
			// 
////output("%s",$trackname);
////			rawoutput("</CENTER><BR><BR>");
////		                                  break;
////                                                  case 5:
///                                                  rawoutput("<CENTER><embed 
/////src='http://www.kalisiin.com/music/streak5.mp3' loop=false height='15px' ////hidden=true>");
			// 
output("%s",$trackname);
////			rawoutput("</CENTER><BR><BR>");
////		                                  break;
///}



///can we add music files here for Ray Steven's The Streak??
///one of 2 or 3 possible random snips of the music...
///need to add stuff to the module settings

////		if (random number==1){
/////			$trackname = 
////get_module_setting("trackname1");
/////			$trackurl = 
////get_module_setting("trackurl1");
////			rawoutput("<CENTER><embed 
////src='http://".$trackurl."' loop=false height='15px' hidden=true>");
////			// 
///output("%s",$trackname);
			////rawoutput("</CENTER><BR><BR>");
////		}
//// if (random number==2){
////stuff in here
////}

////or, could just have only one clip....


					legacy_addnews("A naked Imp was seen scuttling into the Forest today.");
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1);	
					legacy_addnav("Continue","village.php");			
				break;
				case 2:
					output("You manage to get the Imp's dirty, filthy rags off him, even as he struggles mightily against you...`n`n");
					output("However, as you get the new clothes on him, he stops struggling.  Deciding he likes the new clothes better than his old ones, ");
					output("the Imp asks to be allowed to keep them, and you agree.  You gain 2 Charm Points for your good fashion sense!");
					$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);
					legacy_addnews("The Village Idiot bears news about an \"Imp Beauty Contest\" going on in the Forest."); 
					legacy_addnav("Continue","village.php");
				break;
				case 3:
					output("The Imp struggles mightily against you, spitting, clawing, kicking, punching, and thrashing.  Just as you're about to apply lipstick.... the Imp manages a lucky kick right in your nose!!`n`n");
					output("OUCH, that really smarts!  The Imp squiggles away and dashes to the Forest while your eyes tear up from the pain.`n");
					output("You lose %s hit points.",$hploss);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
					legacy_addnews("%s got kicked in the nose trying to teach fashion sense to an Imp",$session['user']['name']);
					legacy_addnav("Continue","village.php");
				break;
				}
              	$session['user']['specialinc']="";					
			break;
		case "roast":
		$hploss = round(legacy_num($session ['user']['hitpoints']) * 0.05);
		output("Ooooohhh...that is pure `\$evil!!`n");
		output("Your alignment goes down for your evil intentions...`n`n");
		legacy_increment_module_pref("alignment",-5,"alignment");		
		output("With a malicious grin on your face, your grab a sharp stick, and prepare to impale the Imp for roasting...`n`n");
		$rand=e_rand(1,3);
               	switch ($rand) {		
				case 1:
					output("The stick makes a satisfying \"SQUELCH!!\" sound as you impale the helpless Imp...`n");
					output("You suspend the stick over the fire, turning it occasionally (you don't want it to be burnt), until your Imp is well done! Then enjoy a tasty snack, before heading once again into the Forest for more battles...");
					legacy_addnews("%s was seen snacking on an Imp",$session['user']['name']);
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					legacy_addnav("Continue","village.php");
				break;
				case 2:
					output("You ram the stick thru the Imp, impaling him, and set your stick over the fire...`n");
					output("You take one bite and make a run for the forest yourself!!  You've never tasted anything quite so disgusting!!`n");
					output("You lose 2 Charm Points, and feel sick to your stomach for a while....");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
					legacy_addnews("%s was seen backing out of the bushes after snacking on something \"IMP\"perfect...",$session['user']['name']);
								apply_buff('IMP Perfection',array(
								"name"=>"IMP Perfection",
								"rounds"=>15,
								"wearoff"=>"`4The nauseous feeling fades.",
								"atkmod"=>0.88,
								"defmod"=>0.84,
								"activate"=>"offense"
								));
					legacy_addnav("Continue","village.php");	
				break;
				case 3:
					output("Grasping the Imp in one hand and the stick in the other, you start to impale him only to find he's twisted from your grasp.`n");
					output("YEEEE-OWCH!!!  You look down in surprise...and pain...at the stick rammed straight through the palm of your hand!  Man, does that hurt!!  You lost %s hit points!",$hploss);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
					output("You also spend a turn bandaging your wound");
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1);
					legacy_addnav("Continue","village.php");
			    break;
		    }
              	$session['user']['specialinc']="";			    
			break;
		case "release":
		$hploss = round(legacy_num($session ['user']['hitpoints']) * 0.03);
		output("Having had your fun chasing and catching the Imp, you decide, in kindness, to release him unharmed...`n`n");
		$rand=e_rand(1,3);
               	switch ($rand) {		
				case 1:
					output("The Imp, in gratitude, gives you a chunk of something shiny.  On closer examination, you realize he just gave you a `%gem`0!!");
					$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(1);
					legacy_addnav("Continue","village.php");
				break;
				case 2:
					output("As you are about to release him, you notice one of his horns is bent round the wrong way, and you kindly straighten it for him.`n`n");
					output("The Imp mutters a few words of gratitude before heading back to the Forest.  You feel good about your kind-hearted deed.");
								apply_buff('kindness',array(
								"name"=>"Kindness",
								"rounds"=>15,
								"atkmod"=>1.04,
								"defmod"=>1.07,
								"activate"=>"offense"
								));	
					legacy_addnav("Continue","village.php");		
					break;
				case 3:
					output("As you release him, the ungrateful little punk punches you in the eye, kicks you in the shins, and sprints for the Forest!`n");
					output("You lose %s hit points!",$hploss);
					legacy_addnews("%s has been seen limping around with a black eye",$session['user']['name']);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
					legacy_addnav("Continue","village.php");
				break;
			}
              	$session['user']['specialinc']="";				
			break;	
		case "nope":
		output("You decide to leave the Imp alone, and go on your merry way...");
              	$session['user']['specialinc']="";				
			break;				
		}
		}			
?>