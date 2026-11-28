<?php
function treasurehunter_getmoduleinfo(){
	$info = array(
		"name"=>"Crazed Treasure Hunter",
		"version"=>"1.0",
		"author"=>"`@`bMinato`b",
		"category"=>"Minato",
		"settings"=> array(
			"chance"=>"How often does the forest event occur? less than 100 is fewer, more than 100 is higher,int|100",
			"gems"=>"How many gems does the player salvage from the crystal remains?,int|3",
			"expmin"=>"Minimum experience per level for victory?,int|50",
			"expmax"=>"Maximum experience per level for victory?,int|100",
		),
	);
return $info;
}

function treasurehunter_install(){
$chance = legacy_get_module_setting("chance");
	module_addeventhook("forest", "return $chance;");
return true;
}

function treasurehunter_uninstall(){
return true;
}

function treasurehunter_dohook($hookname,$args){
return $args;
}

function treasurehunter_runevent($type,$link){
	page_header("Treasure");
	output("`@While travelling through the woods you see a glint of some sort of sparkling object obscured by some bushes. Upon investigation, you find that this sparkling object is a large diamond! Will you take it?");
	legacy_addnav("The Diamond");
	legacy_addnav("Take the Diamond","runmodule.php?module=treasurehunter&op=diamondtake");
	legacy_addnav("Don't take the Diamond","runmodule.php?module=treasurehunter&op=diamondnotake");
}

function treasurehunter_run(){
$op = httpget('op');
global $session;	
	page_header("The Mysterious Diamond");
	if ($op=="diamondtake"){
		output("`@You stoop over to take the diamond, but immedietely feel a sharp pain in your back. Standing back up, and with a grimace of pain, you turn around to see an arrow protruding from your back. You have been severely wounded!`n`n");
		output("`@You spin around painfully to find your assailant, who isn't even hiding. In fact, he is walking up to you, his bow drawn, and another arrow notched as he says, `^\"I am sorry, but you are going to have to give that diamond to me. I have been searching for it for a long time.\" `@As he finishes, you think upon your decision...");
		$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) * legacy_num( .5);
		legacy_addnav("The Mysterious Man");
		legacy_addnav("Give Him the Diamond","runmodule.php?module=treasurehunter&op=givediamond");
		legacy_addnav("Refuse","runmodule.php?module=treasurehunter&op=refuse");
	}
	if ($op=="diamondnotake"){
		output("`@You decide to not take the sparking diamond, thinking it obviously booby trapped or something, and continue on your way through the forest.");
		legacy_addnav("Return");
		legacy_addnav("Return to the Forest","forest.php");
	}
	if ($op=="givediamond"){
		output("`@Feeling bad, and not wanting a fight, you give the diamond to the demanding man and head off back down the forest road.");
		legacy_addnav("Return");
		legacy_addnav("Return to the Forest","forest.php");
	}
	if ($op=="refuse"){
		output("`@Knowing the diamond is rightfully yours, you pocket the brilliant gemstone and give the man the finger with a wide grin. The man is thoroughly enraged at your response, completely dropping his drawn bow, and unsheathing his sword before charging after you.");
		legacy_addnav("The Enraged Man");
		legacy_addnav("Duel the Man","runmodule.php?module=treasurehunter&op=attack");
	}
	if ($op=="attack") {
	$level = legacy_num($session['user']['level'])+1;
	if ($level<=0) $level=1;
	$badguy = array(
		"creaturename"=>"`@Crazed Treasure Hunter",
		"creaturelevel"=>$level,
		"creatureweapon"=>" `)Steel Sword`0",
		"creatureattack"=>round(legacy_num($session['user']['attack'])*1.2),
		"creaturedefense"=>round(legacy_num($session['user']['defense'])*1.2),
		"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*1.5,0),
		"diddamage"=>0,
		"type"=>"mysterious");
	$session['user']['badguy']=createstring($badguy);
	$op="fight";
}
if ($op=="fight"){ $battle=true; }
	if ($battle){       
		include("battle.php"); 
		if ($victory){
			if ($session['user']['hitpoints'] < 1) {
			$session['user']['hitpoints'] =1;
			output("That was a close one...was it really worth it over a bit of treasure??");
			} else {}
			$gems = legacy_get_module_setting("gems");
			$expmin= legacy_get_module_setting("expmin");
			$expmax= legacy_get_module_setting("expmax");
			$expmultiply = e_rand($expmin,$expmax);
			$expbonus=legacy_num($session['user']['dragonkills'])*4;
			$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gems);
			$goldgain = round (legacy_num($session['user']['hitpoints']) * 1.2);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldgain);
			output("`@The crazed treasure hunter had`^ %s `6gold `@on his corpse`n", $goldgain);
			output("`@You gained `#%s `@expereince from your encounter.`n",$expgain);
			output("`@The diamond was broken in the battle, from it you were able to salvage `^%s `5gems`@!`n`n", $gems);
			output("`@You have defeated the Crazed Treasure Hunter! The diamond is yours!");
			legacy_addnews("%s `@survived an encounter with the crazed treasure hunter in the forest!", $session['user']['name']);
			legacy_addnav("The Forest");
			legacy_addnav("Return to the Forest","forest.php");
			} elseif($defeat) {
				output("`@You've been slain in your duel with the crazed treasure hunter!");
				legacy_addnews("%s `@was slain in a duel against the crazed treasure hunter over a shiny rock", $session['user']['name']);
				legacy_addnav("You are Dead");
				legacy_addnav("Daily News","news.php");
			} else {
				require_once("lib/fightnav.php");
				fightnav(true,false,"runmodule.php?module=treasurehunter");
			}
		}
	page_footer();
}
?>