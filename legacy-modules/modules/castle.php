<?php

//Idea and programming
//Morpheus aka Apollon & Lilith
//2005 for logd.at(LoGD 0.9.7 +jt ext (GER) 3)
//First programming for 1.0.X BansheeElhayn, BUGfixed and overworked by Apollon
//Translation by Apollon
//Mail to Morpheus@magic.ms or Apollon@magic.ms
//Dedicated to my beloved little flower
//Thanks to Elessa for helping me with the translation

function castle_getmoduleinfo(){
	$info = array(
		"name"=>"The castle",
		"version"=>"1.2",
		"author"=>"Apollon",
		"category"=>"Castle",
		"download"=>"http://dragonprime.net",
		"settings"=>array(
			"Castle Settings,title",
			"castleloc"=>"Where does the castle appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"cade"=>"Which text should be shown in the village descrition,text|`nHigh above the city lies the castle, the home of the rulers of this world.`n",
			"cana"=>"What's the name of the castle,text|Thunderpoint",
		),
	);
	return $info;
}
function castle_install(){
		output("Installing the castle modul.");
		module_addhook("village");
		module_addhook("village-desc");
		module_addhook("moderate");
		return true;
}
function castle_uninstall(){
	output("Uninstalling castle modul.");
	return true;
}
function castle_dohook($hookname, $args){
	global $session;
	switch($hookname){

	case "village":
		$display = true;
		if ($session['user']['location'] == legacy_get_module_setting("castleloc")){
			legacy_addnav($args['fightnav']);
			legacy_addnav("Viking Fortress", "runmodule.php?module=castle");
		}
		break;

		case ("village-desc"):
		if ($session['user']['location'] == legacy_get_module_setting("castleloc")){
			$loc = legacy_get_module_setting("castleloc");
			$cd = legacy_get_module_setting("cade");
			output("%s",$cd);
		}
		break;

		case "moderate":
		$args['castle'] = legacy_translate_inline("Castle");
		break;
	}
	return $args;
}
function castle_run(){
	global $session;
	$calo = legacy_get_module_setting("castleloc");
	$cn = legacy_get_module_setting("cana");
	$op = httpget('op');
	$what = httpget('what');
	require_once("lib/commentary.php");
	require_once("common.php");
	page_header("%s",$cn);
	if ($op == ""){
		output("`3`nHigh above `6%s`3 on a mighty hill lies castle `6%s`3. From this stronghold the gods rule the lands.`n",$calo,$cn);
		output("`3A mighty gate guarded by two grim looking `4troll warriors `3leads into the yard cobbled with big hard cobblestones.");
		output("`3The high walls seem to be unconquerable and the big, old tower seems to reach high up in the sky. You must have a wonderful view from high up there.`n");
		modulehook("castle_desc");
		output("`n`3Beside the keep are two houses in which the gods of this land live.`n On the yard are standing some warriors in conversation:`n`n");
		addcommentary();
		viewcommentary("castle","`3Speak:`0",25,"says");
		legacy_addnav("The Fortress");
		legacy_addnav("Climb the Keep","runmodule.php?module=castle&op=tower");
		legacy_addnav("`b`6To `7the Fortress `6Tavern`b","runmodule.php?module=castle&op=tavern");
		modulehook("castle");
		legacy_addnav("Before the Gate");
		villagenav();
	}
	if ($op=="tower"){
		output("`3`nYou climb up the stairs of the big keep and are quickly out of breath. ");
		output("`3As you walk beside a window you take a look and imagine how the view must be from high above.");
		switch(e_rand(1,12)){
			case 1:
			case 2:
			case 3:
			case 4:
			case 5:
			case 6:
			case 7:
			case 8:
			case 9:
			output("`n`n`3 Soon you reach the platform and enjoy the wonderful view over the hills and villages.");
			output("`3 You stay a moment in silence before returning to the yard.");
			legacy_addnav("Back");
			legacy_addnav("Back to the Yard","runmodule.php?module=castle");
			break;
			case 10:
			case 11:
			output("`n`n`3Soon you reach the platform and enjoy the wonderful view over the hills and villages. You can even see the bright blooms of flowers on the village square`n`n");
			output("`^It's all so inspiring that you gain a charm point.");
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(1);
			legacy_addnav("Back");
			legacy_addnav("Back to the Yard","runmodule.php?module=castle");
			break;
			case 12:
			output("`n`n`3You're near the platform when you step on a loose stone.");
			output("`3At the last moment you attempt to grab a joist near a window, but unfortunately it's also loose, and you fall out of the window.`n`n`4YOU ARE NEARLY DEAD!");
			$session['user']['alive']=true;
			//$session['user']['deathpower']+=15;
			$session['user']['hitpoints']=1;
			//$session['user']['gold']=0;
			$session['user']['experience']= legacy_num($session['user']['experience']) * legacy_num(0.97);
			legacy_addnews("`2%s `4fell from a window at The Viking Fortress and hit the ground hard.",$session['user']['name']);
			legacy_addnav("Daily News","news.php");
			break;
			}
	}
	if($op=="tavern"){
		page_header("The Castle's Tavern");
		if($what==""){
			output("`3`nAs you reach the Castle's Tavern, your mouth waters from the good smell of well-cooked meals. Behind the landlord hangs a big sign that reads:`n`n");
			output("`7`c- - -  MEALS  - - -`c`n");
			output("`6Mush:`n`3delicious mush of fresh maize with fresh fruit from the `7Castle's `2garden`3.`n`n");
			output("`qPartridge:`n`3Today hunted in the `2forest, with fresh selfmade `&dumplings`3.`n`n");
			output("`2Wild pig:`n`3Just delivered by the royal hunters and well done, with fresh bread.`n`n`n");
			output("`7`c- - -  DRINKS  - - -`c`n");
			output("`#Fresh spring water:`n`3directly from the Castle's own `!we`1ll`3, cool and refreshing.`n`n");
			output("`5Grape juice:`n`3from the last crop of the Castle's own `2V`5ine`2y`5ar`2d`3.`n`n");
			output("`&Fresh milk:`n`3directly from the Castle's own `2St`4abl`2es`3.`n`n");
			$mushcost=legacy_num($session['user']['level'])*11;
			$partridgecost=legacy_num($session['user']['level'])*25;
			$pigcost=legacy_num($session['user']['level'])*35;
			$watercost=legacy_num($session['user']['level'])*8;
			$juicecost=legacy_num($session['user']['level'])*10;
			$milkcost=legacy_num($session['user']['level'])*12;
			legacy_addnav("Back");
			legacy_addnav("Back to Castle","runmodule.php?module=castle");
			legacy_addnav("Meals");
			legacy_addnav("`6Mush `^($mushcost gold)","runmodule.php?module=castle&op=tavern&what=mush");
			legacy_addnav("`qPartridge `^($partridgecost gold)","runmodule.php?module=castle&op=tavern&what=roast");
			legacy_addnav("`4Wild pig `^($pigcost gold)","runmodule.php?module=castle&op=tavern&what=wild");
			legacy_addnav("Drinks");
			legacy_addnav("`#Spring water `^($watercost gold)","runmodule.php?module=castle&op=tavern&what=water");
			legacy_addnav("`5Grape juice `^($juicecost gold)","runmodule.php?module=castle&op=tavern&what=juice");
			legacy_addnav("`&Milk `^($milkcost gold)","runmodule.php?module=castle&op=tavern&what=milk");
		}
		if($what=="mush"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*11) && $session['user']['turns']>0){
				switch(e_rand(1,3)){
					case 1:
					output("`n`3You enjoy your `6mush with fruit `3till the last bite.");
					output("`3Now you feel satisfied and content, with the energy to be able to kill another monster.`n`n"); 
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(1);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*11));
					break;
					
					case 2:
					output("`n`3You enjoy your `6mush with fruit `3till the last bite.");
					output("`3Now you feel satisfied and content, but also full and lose the time for one forest fight.`n`n");
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1); 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*11));
					break;
					
					case 3:
					output("`n`3You enjoy your `6mush with fruit `3till the last bite.");
					output("`3That was really delicious!`n`n"); ; 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*11));
					break;
				}
		    }else if ($session['user']['turns']<=0){
					output("`n`3 The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't eat that much. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		if ($what=="roast"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*25) && $session['user']['turns']>0){
				switch(e_rand(1,4)){
				case 1:
				case 2:
				output("`n`3You enjoy your `qpartridge with dumplings `3till the last bite.");
				output("`3Now you feel satisfied and content as your wounds begin to heal.`n`n"); 
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(1);
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*25));
				$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num((2.5*($session['user']['level'])));
				//if ($session['user']['hitpoints']>$session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				break;
				case 3:
				case 4:
				output("`n`3You enjoy your `qpartridge with dumplings `3till the last bite.");
				output("`3Now you feel satisfied and content, but also too full. You lose the time for one forest fight. But your wounds begin to heal.`n`n"); 
				$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1); 
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*25));
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num((2.5*legacy_num($session['user']['level'])));
				//if ($session['user']['hitpoints']>$session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				break;
				}
		    }else if ($session['user']['turns']<=0){
					output("`n`3The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't eat that much. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		if($what=="wild"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*25) && $session['user']['turns']>0){
				switch(e_rand(1,4)){
					case 1:
					output("`n`3You enjoy your `2 wild pig with bread `3till the last bite.");
					output("`3Now you feel satisfied and content, and will be able to kill another monster.`n`n"); 
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(1);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*35));
					if ($session['user']['hitpoints'] < $session['user']['maxhitpoints']){
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) * legacy_num(1.02));
					} else {}
					break;
					case 2:
					case 3:
					case 4:
					output("`n`3You enjoy your `2 wild pig with bread `3till the last bite.");
					output("`3Now you feel satisfied and content, but also too full. You lose the time for one forest fight. Your wounds begin to heal and you feel reinvigorated.`n`n"); 
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1); 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*35));
					if ($session['user']['hitpoints'] < $session['user']['maxhitpoints']){
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) * legacy_num(1.01));
					} else {}
					break;
					}
		    }else if ($session['user']['turns']<=0){
					output("`n`3The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't eat that much. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		if($what=="water"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*8) && $session['user']['turns']>0){
				switch(e_rand(1,10)){
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, the `#water `3really was cool and refreshing!");
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*8));
					break;
					case 9:
					case 10:
					output("`n`3Aaaaah, the `#water `3really was cool and refreshing!");
					output("`3You feel fine and your wounds begin to heal."); 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*8));
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( (2.5*legacy_num($session['user']['level'])));
					//if ($session['user']['hitpoints'] > $session['user']['maxhitpoints']) $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
					break;
				}
		    }else if ($session['user']['turns']<=0){
					output("`n`3The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't drink something cold. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		if($what=="juice"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*10) && $session['user']['turns']>0){
				switch(e_rand(1,10)){
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, the `5grape juice `3really was cool and refreshing!");
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*10));
					break;
					case 9:
					case 10:
					output("`n`3Aaaaah, the `5grape juice `3realy was cool and refreshing!");
					output("`3Your wounds begin to heal and you feel reinvigorated."); 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*10));
					if ($session['user']['hitpoints'] < $session['user']['maxhitpoints']){
					$session['user']['hitpoints'] = ($session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) * legacy_num(1.01));
					} else {}
					break;
				}
		    }else if ($session['user']['turns']<=0){
					output("`n`3The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't drink something cold. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		if($what=="milk"){
			if ($session['user']['gold'] >= (legacy_num($session['user']['level'])*12) && $session['user']['turns']>0){
				switch(e_rand(1,10)){
					case 1:
					case 2:
					case 3:
					case 4:
					case 5:
					case 6:
					case 7:
					case 8:
					output("`n`3Aaaaah, the `&milk `3really was cool and refreshing!");
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*12));
					break;
					case 9:
					case 10:
					output("`n`3Aaaaah, the `&milk `3really was cool and refreshing!");
					output("`3You feel a little more sober!"); 
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($session['user']['level'])*12));
					$session['user']['drunkenness']= legacy_num($session['user']['drunkenness']) - legacy_num(5);
					break;
				}
		    }else if ($session['user']['turns']<=0){
					output("`n`3The landlord takes a look at you and says `#\"It is nearly time for sleeping.  You shouldn't drink something cold. You will only get nightmares from that.\"");
			}else{
					output("`n`3The landlord just looks at you and shakes his head `#\"I'm afraid you haven't got enough money.\"");
			}
		legacy_addnav("Back");
		legacy_addnav("`b`#Back to Tavern`b","runmodule.php?module=castle&op=tavern");
		}
		page_footer();
	}
	page_footer();
}
?>