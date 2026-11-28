<?php
/*
Name: Draug Encounter
Author: Eth - ethstavern(at)gmail(dot)com, Valhalla Modification by Kalisiin
Version: 1.1
Release Date: 01-11-2007
About: Encounter a draug, give him a gem, get a boon...converted from Lich Encounter (Graveyard Module by Eth)      
Translation compatible.
*/
function draugencounter_getmoduleinfo(){
	$info = array(
		"name"=>"Draug Encounter",
		"version"=>"1.1",
		"author"=>"Eth (Lich Encounter), Valhalla Modification by `%K`1alisiin",
		"category"=>"Valhalla Specials",
		"download"=>"Contact Admin For Release",
		"settings"=>array(
			"Draug Encounter - Main,title",
			"draugchance"=>"Chance of encountering draug?,int|50"		
		),				
		"prefs"=>array(	
			"seendraug"=>"Run into Draug Yet?,bool|0"				
		),
	);
	return $info;
}
function draugencounter_install(){	
	module_addhook("newday");		
	module_addeventhook("ancienthall", "require_once(\"modules/draugencounter.php\"); return draugencounter_test();");
	return true;
}
function draugencounter_uninstall(){
	return true;
}
function draugencounter_test(){
	global $session;		
	$chance = legacy_get_module_setting("draugchance","draugencounter");	
	if (legacy_get_module_pref("seendraug","draugencounter") == 1) return 0; 	 
	return $chance; 
}
function draugencounter_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":	
		legacy_set_module_pref("seendraug",0);	
		break;	
	}
	return $args;
}
function draugencounter_runevent($type){
	global $session;
	$op = httpget('op');		
	$session['user']['specialinc'] = "module:draugencounter";
	output("`n");
	if ($op=="" || $op=="search") {
		output("`2While sitting in a meadow, you are approached by a tall figure wrapped in bandages and a dark robe.");
		output(" `2Looking into the creature's burning blue eyes, you have no doubt a draug is standing before you.`n`n");
		output("`3\"Fear me not, spiritling,\" says the draug in a sepulchral voice.");
		output(" `3\"I ask only a favor of ye. A gem I seek to extend my magicks. A favor I shall grant, in return.\"`n`n");
		if ($session['user']['gems']<1){
			output("`2However, upon sensing you have none, the draug merely grunts his disgust, and walks away.`n`n");
			$session['user']['specialinc'] = "";
			legacy_addnav("Return to Bragging","runmodule.php?module=valhalla&location=ancienthall");	
		}else{
			legacy_addnav("Give Gem","runmodule.php?module=valhalla&location=ancienthall&op=givegem");
			legacy_addnav("Decline","runmodule.php?module=valhalla&location=ancienthall&op=decline");
		}
	}
	if ($op=="givegem"){
		$session['user']['gems']--;
		legacy_set_module_pref("seendraug",1);
		switch(e_rand(1,3)){
			case 1:
				output("`2Relunctantly parting with one of your precious gemstones, you hand it to the draug.");
				output(" `2Papery lips pull back to form a smile and he reaches into his robes.`n`n");
				output("`3\"My thanks, spiritling. Take this,\" he says, and hands you a small, faintly glowing gem.");
				output(" `3\"'Tis but a bauble, and I have no need for it.\"`n`n");
				output("`2As you cradle the `4soul gem `2in your hands, the draug calmly walks away.`n`n");
				$session['user']['gravefights']++;
				output("`&Your soul feels as if its capacity for bragging has been increased.`n");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num(e_rand(4,10));
				output("`&You feel that Odin is pleased.`n`0");
			break;
			case 2:
				output("`2You relunctantly part with one of your gems and hand it to the draug.");
				output(" `2His paper-like lips pull back to form a smile and he gives a soft laugh.`n`n");
				output("`3\"So foolish, these young folk,\" he says with a sneer and suddenly vanishes, his mocking laughter still faintly echoing in the air.`n`n");
				output("`2That horrid thing tricked you!");
				output(" `2No matter you conclude, as a hot desire for revenge takes hold in the core of your soul.`n`n");
				output("`&You gain a torment!`n`n");
				$session['user']['gravefights']++;
			break;
			case 3:
				output("`2With a bit of hesitation, you hand one of your precious gems to the draug.");
				output(" `2He gives you a bemused smirk and begins muttering a soft incantation.`n`n");
				output("`2Moments later, you feel a burning agony deep within your soul, and you cry out in absolute pain.`n`n");
				output("`2After what seems an eternity, the draug finishes his incantation, and then vanishes in a swirl of smoke.");
				output(" `2Fighting to get to your knees, you struggle to stay conscious.");
				output(" `2Just as you open your mouth to curse the foul being, you hear his words echoing in your mind:`n`n");
				output("\"Ye shall thank me when life once again embraces ye...\"`n`n");
				$reward = e_rand(1,3);
				if ($reward == 1) { $what = "hitpoint"; }
				else if ($reward>1) { $what = "hitpoints"; }
				output("`#You've gained %s permanent %s!",$reward,$what);
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num($reward);
			break;
		}
		$session['user']['specialinc'] = "";
		legacy_addnav("Return to Bragging","runmodule.php?module=valhalla&location=ancienthall");
	}
	if ($op=="decline"){
		output("`2The draug grunts his disapproval and stares at you with his burning eyes.`n`n");
		output("`3\"What need have ye of riches here?\" he chides you, sweeping an emaciated arm about the Ancient Halls.`n`n");
		output("`2Annoyed with you, he simply sighs and walks away.`n`n");			
		$session['user']['specialinc'] = "";
		legacy_addnav("Return to Bragging","runmodule.php?module=valhalla&location=ancienthall");
	}
}
function draugencounter_run(){	
}
?>
