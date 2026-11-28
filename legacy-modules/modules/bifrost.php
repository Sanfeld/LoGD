<?php
require_once("lib/fightnav.php");
//Lisstrielle added removal of bard and barmaid's hardcoded names so settings could be utilized.
function bifrost_getmoduleinfo(){
	$info = array(
		"name"=>"Bifrost Bridge",
		"version"=>"20070109",
		"description"=>"Another way to return to life",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a> - enhanced by enderwiggin and eth, Valhalla Modification by `%K`1alisiin",
		"category"=>"Valhalla",
		"download"=>"Contact Admin For Release",
	);
	return $info;
}

function bifrost_install(){
	if (!is_module_active('bifrost')){
		output("`4Installing Bifrost Bridge Module.`n");
	}else{
		output("`4Updating Bifrost Bridge Module.`n");
	}
	module_addhook("ancienthall");
	return true;
}

function bifrost_uninstall(){
	output("`4Un-Installing Bifrost Bridge Module.`n");
	return true;
}

function bifrost_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "ancienthall":
        legacy_addnav("Explore");
		legacy_addnav("T?Take the Bifrost Bridge","runmodule.php?module=bifrost");
	break;
	}
return $args;    
}
require_once("./modules/alignment/func.php");
function bifrost_run(){
global $session;
$op = httpget('op');
page_header("The Bifrost Bridge");
if ($op==""){
	if ($session['user']['marriedto'] == '0'){
  	$lover = legacy_translate_inline("Mother");
	}elseif ($session['user']['marriedto'] == "4294967295"){
		$lover = legacy_translate_inline($session['user']['sex']?(getsetting("bard","`^Seth")):(getsetting("barmaid","`%Violet")));
	}else{
  		  $sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid='".$session['user']['marriedto']."'";
		  $res = db_query($sql);
		  $row = db_fetch_assoc($res);
		  $lover = $row['name'];
	  }	
      output("`7You approach `@Heimdal `7 who stands guard at the entrance to the Bifrost Bridge.`n");
      output(" You are lonely, and miss %s, `7you ask if there is anyway to return to earth.`n",$lover);
      output(" `@Heimdal `7will grant you `&passage `7but you must take the long way across the bridge back to the surface. `n");
      output(" You must not look back or you will lose 5 torments.`n");
      output(" The choice is yours. `n");
      tlschema("nav");
      legacy_addnav("T?Take the Bifrost Bridge","runmodule.php?module=bifrost&op=agree");
      legacy_addnav("N?Never mind","runmodule.php?module=valhalla&location=ancienthall");
      tlschema();
}else if ($op=="agree"){
	//I moved this to the top as to be less confusing from a coding view (mine at least) - Eth
	if ($session['user']['gravefights']<5) {
		output("You do not have enough energy left for the passage.  You need at least 5 turns.");      	
      	legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");      	
	}else{
	//
	$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) - legacy_num( 5);
	switch(e_rand(1,10)){
   	case 1:
      output("`2With grim determination, you start out across the Bifrost Bridge.  Behind you, you hear brave warriors in ");
      output("battles of honor, and ahead of you lies another chance at life.  You keep walking towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  However, the light begins to ",$lover);
      output("move. That light at the end of the tunnel is nothing more than light glinting off the fangs of Jormungand, ");
      output("The World Serpent hissing and screaming as it slithers towards you!`n");
      output("`2%s has told tales of this creature, Serpent of the Deep, and the Jotuns. But those ", getsetting("bard", "`^Seth"));
      output("were simple horror stories and couldn't possibly be real.  You shudder as you consider if those ");
      output("stories could possibly be true.  What if Jormungand himself rested in this place, waiting to ");
      output("rise and consume the flesh and souls of the unwary?`n");
      output("Jormungand shrieks as it rapidly approaches you, and you panic in pure horror as it telepathically ");
      output("fills your brain with images of Niflheim and Muspellheim, where the Ancient Ones prepare to feast upon the unwitting ");
      output("population on the surface.  Your friends and family beg for death as the world turns into nightmare ");
      output("unending.  You reach to claw at your eyes, trying desperately hoping to erase these fiendish images, ");
      output("and you end up running back along the Bifrost Bridge, back to the Ancient Halls.`n");
      output("`3Were the nightmares a vision of what's to come, or was it merely a trick of Loki's?`n");
      tlschema("nav");
      legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
      tlschema();
      break;
   case 2:
      output("`3As you step onto the Bridge, you hear a valkyrie running to his master, `#Odin, `3The valkyrie explains ");
      output("that if you were allowed to escape, `#Odin`3 would lose power.  Your brave deed would inspire souls ");
      output("to also attempt to cross, instead of remaining and respecting `#Odins`3' control over Asgard.  While initially ");
      output("`#Odin`3 enjoyed playing this game with you, he is no longer amused.  You feel his wrath descend ");
      output("upon you!  You are immediately swept off of the Bridge and back into the Ancient Halls. `n");
      output("`#Odin `3tells a valkyrie to keep a close eye on you from now on!`n");
      output("You have lost all favor with `#Odin`3!`n");
      $session['user']['deathpower'] = 0;
      tlschema("nav");
      legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
      tlschema();
      break;
   case 3:   	 
      output("`2With grim determination, you start walking along the Bifrost Bridge.  Behind you, you hear valiant warriors ");
      output("bragging, and ahead of you lies another chance at life.  You keep climbing towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  However, the Bridge begins to ",$lover);
      output("get more narrow, until you find yourself unable to proceed!`n");
      output("You can hear `@Heimdal `2laughing at you from behind `n");
      output("`4Loki `7tricked you!!  `@Heimdal grabs you by your arm and pulls you back, and tells you to get lost.`n");
      tlschema("nav");
      legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
      tlschema();
      break;
   case 4:
      output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors ");
      output("bragging, and ahead of you lies another chance at life.  You keep walking along the Bridge towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  However, the light fades, and ",$lover);
      output("you hear %s's voice behind you!  You turn to catch a reassuring sight of your love, but see only",$lover);
      output("the visage of Loki, as he resumes his normal form!  You have been tricked!`n");
      output("You recall `@Heimdal`2 telling you that you must not look back.  The Bridge narrows to the point of impassibility, and Loki drags ");
      output("you back past `@Heimdal `2and back into the Ancient Halls!  What you had truly believed to be your beacon of ");
      output("hope and inspiration was actually used against you.  `4Loki`2 cackles, fully enjoying his devilish ");
      output("machinations.  To him, souls are but toys.");
      tlschema("nav");
      legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
      tlschema();
      break;
   case 5:
      output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors ");
      output("bragging, and ahead of you lies another chance at life.  You keep walking along the Bridge towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  However, the light fades, and ",$lover);
      output("you hear %s's voice behind you!  You want nothing more than to turn around and see %s's ",$lover,$lover);
      output("face again, but you hear something else in the distance!  It the sound of a Lyre being played!`n");
      output("You remember a tale %s often told of a fellow who entered Helheim ", getsetting("bard", "`^Seth"));
      output("and faced death to rescue his true love.  His songs ");
      output("were powerful enough to convince Hela, and his determination moving.  Yet, he failed his love ");
      output("because he turned back to look.  Heeding this lesson, you refuse to look back!`n");
      output("You hear `@Heimdal`2 cursing `4Loki `2for failing to trick you, yet you make it across the Bridge! ");
      legacy_addnews("". ($session['user']['name']) . " returned to life by way of the Bifrost Bridge! `n");
      $session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( 100);
      tlschema("nav");
      legacy_addnav("R?Return To Life","newday.php?resurrection=true");
      tlschema();
      break;
   case 6:
      output("As you reach the gate on the other end, you begin to wonder how long the Bridge really is `n");
      output("You begin to turn around to look back down the Bridge when you notice the remains of a farmboy`n");
      output("who had looked back.  It's a good thing you didn't fully turn around!`n");
      $gems = e_rand(2,3);
      if ($gems = 2){
            output("You search his bones and find a gem!`n");
            $session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( 1);
      }
      legacy_addnews("". ($session['user']['name']) . " returned to life by way of the Bifrost Bridge! `n");
      $session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( 100);
      tlschema("nav");
      legacy_addnav("R?Return To Life","newday.php?resurrection=true");
      tlschema();
      break;
   case 7:
      //fight fenrir	
      output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors in ");
      output("battle, and ahead of you lies another chance at life.  You keep climbing towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  After a lengthy walk, you ",$lover);
      output("realize that neither `@Heimdal`2, nor `#Odin`2 like to let people get off that easy!`n`n");
      output("`2You reach the exit, which is guarded by `1Fenrir-Wolf`2!`n`n");
      output("`@Heimdal`2 tricked you!  Now you are going to have to face `1Fenrir-Wolf`2!  Yet, if you defeat him, ");
      output("perhaps you will be free!`n");  	
      legacy_addnav("F?Fight Fenrir-Wolf","runmodule.php?module=bifrost&op=prefight&who=fenrir");
      break;
   case 8:
      //fight frost ogre
      output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors engaged in ");
      output("battle, and ahead of you lies another chance at life.  You keep walking towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  After a lengthy walk, your ",$lover);
      output("feet fall upon what appears to be the surface below, and you keep walking.  However, this isn't ");
      output("the land you know.  Instead, you find yourself in a cold, foggy, misty, unfamiliar place.  You've come this far, ");
      output("and your determined to reach the land of the living.  For hours on end, you stumble through the mist, and ");
      output("you finally realize you are in Jotunheim!  Waiting for you is a `#Frost Ogre`2!`n`n");
      output("`@Heimdal`2 tricked you!  Now you are going to be fodder for a `#Frost Ogre`2!  Yet, if you defeat him, ");
      output("perhaps you will be free!`n");
      legacy_addnav("F?Fight the Frost Ogre","runmodule.php?module=bifrost&op=prefight&who=ogre");     
      break;
   case 9:
      //fight grendel
      output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors engaged in ");
      output("battles, and ahead of you lies another chance at life.  You keep walking towards a small speck ");
      output("of light, envisioning it as %s, or perhaps a guardian angel.  You begin to reach the light ",$lover);
      output("only to find that it's a magical portal!`n");
      output("`1You find yourself in an alien and bizarre land that you've only heard stories about from ");
      output("travelers to the Far East!  This land appears to be `4Niflheim`1, the land of 1000 Hells!`n");
      output("`1And coming right for you is a particularly nasty-looking monster you know all too well, `4Grendel`1!`n`n");
      output("`1His skin is black and chitinous.  All over his body there are series of hooks, and beaks, as ");
      output("if his entire body is a series of small mouths to tear your flesh asunder and devour it! There ");
      output("is no place to run, but there are stories of people escaping `4Grendel`1, so if you defeat this beast, ");
      output("there may be a way out of here!`n");      	
      legacy_addnav("F?Fight Grendel","runmodule.php?module=bifrost&op=prefight&who=grendel");
      break;
   case 10:
      if (is_module_active('alignment')) { $al = get_align(); }
      else { $al = e_rand(1,1000); }
      if ($al > 950) {
            output("`2With grim determination, you start out across the Bridge.  Behind you, you hear warriors engaged in ");
            output("bragging, and ahead of you lies another chance at life.  You keep climbing towards a small speck ");
            output("of light, envisioning it as %s, or perhaps a guardian angel.  And as it just so turns out, ",$lover);
            output("that's exactly what this is!  The `!Angel`2 descends, and lifts you up off the Bridge and sets you down again in the land of the living!`n");
            legacy_addnews("". ($session['user']['name']) . " returned to life by way of the Bifrost Bridge! `n");
            $session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( 100);
            tlschema("nav");
            legacy_addnav("R?Return To Life","newday.php?resurrection=true");
            tlschema();         
     	 }else{
            output("`2With grim determination, you start out along the Bridge.  Behind you, you hear warriors engaged in ");
            output("bragging, and ahead of you lies another chance at life.  You keep walking towards a small speck ");
            output("of light, envisioning it as %s, or perhaps a guardian angel.  However, what descends upon ",$lover);
            output("you is far from an Angel!  It is `#Odin`2, and he doesn't look happy!`n");
            output("`#Odin`2 explains that you have not been valorous enough to deserve another chance at life, and that you must return to Valhalla!`n");
            legacy_addnews("". ($session['user']['name']) . " was denied passage along the Bifrost Bridge! `n");
            tlschema("nav");
            legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
            tlschema();           
      		}      
       break; 
   	}     
	}
	}else if ($op=="prefight"){	
	  $who=httpget('who');	
	  if ($who=="grendel"){
	  $attack = array(1,3,4,6,7,8,9,11,13,14,16,18,20,21,22);
      $attack = $attack[$session['user']['level']];
      $defense = array(1,3,5,7,9,11,13,15,17,19,21,23,25,27,29);
      $defense = $defense[$session['user']['level']];
      $badguy = array(
            "creaturename"=>"`4Grendel",
            "creaturelevel"=>$session['user']['level'],
            "creatureweapon"=>"`4Feral Claws",
            "creatureattack"=>$attack,
            "creaturedefense"=>$defense,
            "creaturehealth"=>$session['user']['maxhitpoints'],							
            "diddamage"=>0,
            "type"=>"grendel");
      $session['user']['badguy']=createstring($badguy);
      $op="fight";
      httpset('op', "fight");		
  	}else if ($who=="ogre"){
	  		 $attack = array(1,3,5,7,9,11,13,15,17,19,21,23,25,27,29);
     		 $attack = $attack[$session['user']['level']];
     		 $defense = array(1,3,4,6,7,8,9,11,13,14,16,18,20,21,22);
      		$defense = $defense[$session['user']['level']];
      		$badguy = array(
            "creaturename"=>"`#Frost Ogre",
            "creaturelevel"=>$session['user']['level'],
            "creatureweapon"=>"`1Fists of Ice",
            "creatureattack"=>$attack,
            "creaturedefense"=>$defense,
            "creaturehealth"=>$session['user']['maxhitpoints'],							
            "diddamage"=>0,
            "type"=>"ogre");
      		$session['user']['badguy']=createstring($badguy);
     		$op="fight";
      		httpset('op', "fight");	      		
  	}else if ($who=="fenrir"){
	  		  $attack = array(1,2,4,6,7,8,9,11,13,15,17,19,21,23,25);
		      $attack = $attack[$session['user']['level']];
		      $defense = array(1,2,4,6,7,8,9,11,13,15,17,19,21,23,25);
		      $defense = $defense[$session['user']['level']];
		      $badguy = array(
		            "creaturename"=>"`1Fenrir-Wolf",
		            "creaturelevel"=>$session['user']['level'],
		            "creatureweapon"=>"`1Fangs and Claws",
		            "creatureattack"=>$attack,
		            "creaturedefense"=>$defense,
		            "creaturehealth"=>$session['user']['maxhitpoints'],							
		            "diddamage"=>0,
		            "type"=>"fenrir");
		      $session['user']['badguy']=createstring($badguy);
		      $op="fight";
		      httpset('op', "fight");
  		}
	}
	if ($op=="run"){
		output("`4Trying desperately to find a way to escape, %s `4blocks your path!`0`n`n", $badguy['creaturename']);
		$op="fight";
		httpset('op', "fight");
	}
    if ($op=="fight"){ $battle=true; }
		if ($battle){		
		$originalhitpoints = $session['user']['hitpoints'];
		$session['user']['hitpoints'] = $session['user']['soulpoints'];
		include("battle.php");
		$session['user']['soulpoints'] = $session['user']['hitpoints'];
		$session['user']['hitpoints'] = $originalhitpoints;
		if ($victory){	
			$exp = array(1=>14,2=>24,3=>24,4=>45,5=>55,6=>66,7=>77,8=>88,9=>99,10=>101,11=>114,12=>127,13=>141,14=>156,15=>172);
			$expbonus = $exp[$session['user']['level']];
			output("`4It almost doesn't seem possible, but you vanquish your powerful foe!"); 	
			output("`3You gain `#%s experience `3from this battle.`n`n", $expbonus);			
			if ($badguy['diddamage'] == 0){
				output("`#Flawless fight! You gain an extra turn.`n`n");
				$session['user']['turns']++;
			}
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expbonus);
			legacy_addnews("%s `2reurned to life after slaying a powerful beast on the Bifrost Bridge!",$session['user']['name'],$loc);
			$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( 100);
			tlschema("nav");
			legacy_addnav("R?Return To Life","newday.php?resurrection=true");
			tlschema();			
		}else if ($defeat){
require_once("lib/taunt.php");		
			$taunt = select_taunt_array();
			legacy_addnews("`)%s`) has been defeated on the Bifrost Bridge by %s`n%s",$session['user']['name'],$badguy['creaturename'],$taunt);
			output("`b`&You have been defeated by `%%s`&!!!`n", $badguy['creaturename']);
			output("You may not brag any more today.");
			$session['user']['gravefights']=0;
			tlschema("nav");
			legacy_addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
			tlschema();						
		}else{
			fightnav(true,false, "runmodule.php?module=bifrost");
		}
	}		
//}
page_footer();
}
?>
