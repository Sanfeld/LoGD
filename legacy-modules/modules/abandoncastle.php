<?php
//original 0.9.8 conversion by Frederic Hutow
//V2.13 Minor Spelling Corrections by DaveS
require_once("lib/fightnav.php");

function abandoncastle_getmoduleinfo(){
	$info = array(
		"name"=>"Abandoned Castle Maze",
		"version"=>"2.13",
		"author"=>"`#Lonny Luberts",
		"category"=>"PQcomp",
		"download"=>"http://www.pqcomp.com/modules/mydownloads/visit.php?cid=3&lid=28",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Abandoned Module User Preferences,title",
			"wasfound"=>"User found the Abandoned Castle?,bool|0",
			"maze"=>"Maze|",
			"mazeturn"=>"Maze Return,int|0",
			"pqtemp"=>"Temporary Information,viewonly",
			"enteredtoday"=>"User has entered the castle today,bool|0",
			"super"=>"Superuser Features,bool|0",
		),
		"settings"=>array(
			"Abandoned Castle Settings,title",
			"castleloc"=>"Where does the Abandonded Castle appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"dkenter"=>"Minimum Number of Dragon Kills to Enter Castle,range,0,100,1|9",
			"forestvil"=>"Yes = Forest Event No = Village Nav,bool|0",
		)
	);
	return $info;
}

function abandoncastle_install(){
	module_addhook("newday");
	module_addhook("village");
	module_addeventhook("forest", "return 100;");
	return true;
}

function abandoncastle_uninstall(){
	return true;
}

function abandoncastle_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		legacy_set_module_pref("enteredtoday",0);
	break;
	case "village":
		if (legacy_get_module_setting("forestvil") == 0) {
			if ($session['user']['location'] == legacy_get_module_setting("castleloc")){
				tlschema($args['schemas']['tavernnav']);
				legacy_addnav($args['tavernnav']);
	    		tlschema();
				legacy_addnav("Abandoned Castle","runmodule.php?module=abandoncastle");
			}
		}
	break;
	}
	return $args;
}

function abandoncastle_runevent($type){
	global $session;
	if (!legacy_get_module_pref("wasfound") and legacy_get_module_setting("forestvil") == 1) {
		output("`n`2While walking in the Forest, you have found a path that leads to an `bAbandoned Castle`b, which is very old.`n`nA sign near the castle says:`n\"`#Beware, only the bravest warrior should enter the Castle. If you decide to enter, your chance to die is pretty high.");
		legacy_addnews("%s has found a path to the Abandoned Castle.",$session['user']['name']);
		debuglog("found the Abandoned Castle");
		legacy_addnav("Enter the Castle","runmodule.php?module=abandoncastle");
		legacy_addnav("Back to the Forest","forest.php");
	} else {
		redirect("forest.php?op=search");
	}
}

function abandoncastle_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "abandoncastle") include("modules/lib/abandoncastle.php");
	}
}
	
function abandoncastle_fight($op) {
	page_header("Maze Monster");
	global $session,$badguy;
	if ($op=="ghost1"){
		$badguy = array(        "creaturename"=>"`@Disembodied Spectre`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"ghostly powers"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>2
                                ,"creaturehealth"=>1000
                                ,"diddamage"=>0);


                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=round(legacy_num($session['user']['hitpoints'])/2);
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']=$session['user']['level'];
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num((legacy_num($userattack)*.5));
                                $badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num($userhealth);
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num((legacy_num($userdefense)*2));
                                $session['user']['badguy']=createstring($badguy);
								$op="fight";
	}
	if ($op=="ghost2"){
		$badguy = array(        "creaturename"=>"`@Angry Spectre`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"ghostly powers"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>2
                                ,"creaturehealth"=>400
                                ,"diddamage"=>0);


                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=round(legacy_num($session['user']['hitpoints'])/2);
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']=$session['user']['level'];
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num((legacy_num($userattack)*.5));
                                $badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num($userhealth);
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num((legacy_num($userdefense)*1.5));
                                $session['user']['badguy']=createstring($badguy);
								$op="fight";
	}
	if ($op=="bat"){
		$badguy = array(        "creaturename"=>"`@Bat`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"Sharp Fangs"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>2
                                ,"creaturehealth"=>1
                                ,"diddamage"=>0);


                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=round(legacy_num($session['user']['hitpoints'])/2);
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']=$session['user']['level'];
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num((legacy_num($userattack)*.5));
                                $badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num((legacy_num($userhealth)*.5));
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num((legacy_num($userdefense)*.5));
                                $session['user']['badguy']=createstring($badguy);
								$op="fight";
	}
	if ($op=="rat"){
		$badguy = array(        "creaturename"=>"`@Huge Rat`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"Sharp Fangs"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>2
                                ,"creaturehealth"=>1
                                ,"diddamage"=>0);


                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=round(legacy_num($session['user']['hitpoints'])/2);
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']=$session['user']['level'];
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num((legacy_num($userattack)*.75));
                                $badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num((legacy_num($userhealth)*.75));
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num((legacy_num($userdefense)*.75));
                                $session['user']['badguy']=createstring($badguy);
								$op="fight";
	}
	if ($op=="minotaur"){
		$badguy = array(        "creaturename"=>"`@Minotaur`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"Sharp Fangs"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>40
                                ,"creaturehealth"=>1000
                                ,"diddamage"=>0);


                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=round(legacy_num($session['user']['hitpoints'])/2);
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']=$session['user']['level'];
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num((legacy_num($userattack)-4));
                                $badguy['creaturehealth']= legacy_num($badguy['creaturehealth']) + legacy_num($userhealth);
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num($userdefense);
                                $session['user']['badguy']=createstring($badguy);
								$op="fight";
	}

	if ($op=="fight" or $op=="run"){
		global $badguy;
		$battle=true;
		$fight=true;
		if ($battle){
			$session['user']['specialinc'] = "module:abandoncastle";
			require_once("battle.php");
    
	    if ($victory){
				output("`b`4You have slain `^%s`4.`b`n",$badguy['creaturename']);
				$badguy=array();
				$session['user']['badguy']="";
		        $gold=e_rand(50,250);
		        $experience=legacy_num($session['user']['level'])*e_rand(37,99);
		        output("`#You receive `6$gold `#gold!`n");
		        $session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
		        output("`#You receive `6$experience `#experience!`n");
		        $session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($experience);
				$session['user']['specialinc'] = "";
       			legacy_addnav("Continue","runmodule.php?module=abandoncastle&loc=".legacy_get_module_pref('pqtemp'));
			}elseif ($defeat){
				output("As you hit the ground `^%s runs away.",$badguy['creaturename']);
				legacy_addnews("`% %s`5 has been slain when ".($session['user']['sex']?"she":"he")." encountered a %s in the Abandoned Castle.",$session['user']['name'],$badguy['creaturename']);
		        $badguy=array();
		        $session['user']['badguy']="";  
		        $session['user']['hitpoints']=0;
		        $session['user']['alive']=false;
		        $session['user']['specialinc']="";
		        legacy_addnav("Continue","shades.php");
			}else{
					require_once("lib/fightnav.php");
					fightnav(true,false,"runmodule.php?module=abandoncastle");
         			if ($badguy['creaturehealth'] > 0){
						$hp=$badguy['creaturehealth'];
					}
			}
		}else{
			redirect("runmodule.php?module=abandoncastle&loc=".legacy_get_module_pref('pqtemp'));	
		}
	}
	page_footer();
}
?>