<?php
function lancelot_getmoduleinfo(){
	$info = array(
		"name"=>"Lancelot",
		"version"=>"1.0",
		"author"=>"`@`bMinato`b",
		"category"=>"Forest Event",
		"settings"=> array(
			"Lancelot Module Settings,title",
			"chance"=>"How often does the mysterious stranger appear? less than 100 is fewer, more than 100 is higher,int|100",
			"atk"=>"The multiplier for Lancelot's attack points:,int|1.5",
			"def"=>"The multiplier for Lancelot's defense points:,int|1.5",
			"hp"=>"The multiplier for Lancelot's hit points:,int|1.5",
			"expmin"=>"The mimimum multiplier for Lancelot's exp drop,int|1",
			"expmax"=>"The maximum multiplier for Lancelot's exp drop:,int|5",
			"dead"=>"Does Lancelot stay dead when slain?,bool|1",
			"reset"=>"If Lancelot stays dead should he like him reset on dragonkill?,bool|1"
		),
		"prefs"=> array(
			"Lancelot Module Prefs,title",
			"death"=>"Is Lancelot dead for user?,bool|0"
		),
	);
return $info;
}

function lancelot_install(){
    $chance = legacy_get_module_setting("chance");
	module_addhook("dragonkill");
	module_addeventhook("forest", "return $chance;");
return true;
}

function lancelot_uninstall(){
return true;
}

function lancelot_dohook($hookname,$args){
switch($hook){
	case "dragonkill":
	if(legacy_get_module_setting("reset") == 1) {
		legacy_set_module_pref("death", 0);
	}
	break;
}
return $args;
}

function lancelot_runevent($type,$link){
	page_header("The Shining Knight of Honor");
	if(legacy_get_module_pref("death") == 1) {
		output("`@While travelling through the forest you come across a very familiar bridge. At your end of the bridge there is a sign with a dedication on it:`n`n");
		output("`c`b`\$LANCELOT BRIDGE	`b`n`\$Here we honor the brave knight who died defending this bridge from invasion. He was a brave knight without peer whose like shall likely never be matched again, even unto the ending of the earth.`c");
		legacy_addnav("Return");
		legacy_addnav("Return to the Forest","forest.php");
	} else {
	output("`@While travelling through the forest you eventually encounter a river, but almost immedietely spy a fine white bridge not but a few seconds away as an arrow flies. You decide to take the bridge, as the current of the river is much too rapid for a safe crossing. Finally, you make it to the bridge.");
	legacy_addnav("The White Bridge");
	legacy_addnav("Cross the Bridge","runmodule.php?module=lancelot&op=cross");
	}
}

function lancelot_run(){
$op = httpget('op');
global $session;	
	$atkmultiplier = legacy_get_module_setting("atk");
	$defmultiplier = legacy_get_module_setting("def");
	$hpmultiplier = legacy_get_module_setting("hp");
	page_header("Battle of Fate: Lancelot!");
	if($op == "cross"){
		output("`@You make to cross the bridge but, unfortunately you only make it halfway across before you find your path barred by a man dressed to the teeth in shiny plate mail, a large sword in a scabbard on his back. You ask yourself once again why you must always find `ifreaks`i in this forest...`n`n `&\"Halt!\"`n`n `@The man yells at you,`n`n `&\"I am Lancelot! None in this land have ever matched me in battle, as far as I know, I am without peer. So I lay here in wait for travellors, seeking strong foes from the lands outside of this realm. Do you have what it takes to do battle with Sir Lancelot, Champion of Camelot and Knight of the Round Table?\"`n`n `@The man's chest seems to inflate as he gets to his titles. `@Will you do battle with Lancelot or run away?");
		legacy_addnav("Lancelot's Challenge");
		legacy_addnav("Accept","runmodule.php?module=lancelot&op=attack");
		legacy_addnav("Decline","runmodule.php?module=lancelot&op=decline");
	}
	if ($op == "decline"){
		output("`@You meekly decline the heavily armored knight's challenge and back off, the last thing you see from Lancelot as you leave with your pride hurt and not a small amount of shame is a look of disgust and slight revulsion at your action...");
		legacy_addnav("Return");
		legacy_addnav("Return to the Forest","forest.php");
	}
	if ($op=="attack") {
	$level = legacy_num($session['user']['level'])-1;
	if ($level<=0) $level=1;
	$badguy = array(
		"creaturename"=>"`&Sir Lancelot",
		"creaturelevel"=>$level,
		"creatureweapon"=>" `&Shining Longsword`0",
		"creatureattack"=>round(legacy_num($session['user']['attack'])*legacy_num($atkmultiplier)),
		"creaturedefense"=>round(legacy_num($session['user']['defense'])*legacy_num($defmultiplier)),
		"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*legacy_num($hpmultiplier),0),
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
			$session['user']['hitpoints'] = 1;
			output("That was close, Lancelot almost defeated you!");
			} else {}
			$expmin= legacy_get_module_setting("expmin");
			$expmax= legacy_get_module_setting("expmax");
			$expmultiply = e_rand($expmin,$expmax);
			$expbonus=legacy_num($session['user']['dragonkills'])*4;
			$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			$goldgain = round (legacy_num($session['user']['hitpoints']) *1.2);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldgain);
			output("`@The heavily armored knight falls to his knees dropping`^ %s `6gold `@in the process.`n`n`&\"Go ahead, scoundrel! Take it!\"`n`n`@The defeated knight seems to wither after saying this.`n", $goldgain);
			output("`@You gained `#%s `@experience in your battle with Sir Lancelot.`n",$expgain);
			output("`@You have defeated the mighty Sir Lancelot! You can now proceed across the bridge!");
			output("`@`nIt seems like the local villages have been notified of your victory over Sir Lancelot!");
			legacy_addnews("%s `@has defeated `&Sir Lancelot`@ in a duel on a bridge deep in the forest!", $session['user']['name']);
			legacy_addnav("Choices");
			legacy_addnav("Slay the Man!","runmodule.php?module=lancelot&op=slay");
			legacy_addnav("Help the Man","runmodule.php?module=lancelot&op=helpman");
			legacy_addnav("Cross the Bridge","runmodule.php?module=lancelot&op=bridgego");
			} elseif($defeat) {
				output("`@You've been slain by Sir Lancelot in epic combat!");
				legacy_addnews("%s `@was slain by `&Sir Lancelot `@for attempting to cross his bridge. What a territorial man...", $session['user']['name']);
				legacy_addnav("You are Dead");
				legacy_addnav("Daily News","news.php");
			} else {
				require_once("lib/fightnav.php");
				fightnav(true,false,"runmodule.php?module=lancelot");
			}
		}
if ($op == "slay"){
				output("`@You quickly step over to the dishonoured knight and swiftly execute him for his insolence. That will teach fools from crossing you!");
				legacy_addnav("Return");
				legacy_addnav("Return to the Forest","forest.php");
				if (is_module_active('alignment')) {
					output("`n`n`\$Your alignment has gone down for your terrible deed!");
					require_once("modules/alignment/func.php");
					$align=legacy_num(legacy_get_module_pref("alignment","alignment"))-2;
					legacy_set_module_pref("alignment",$align,"alignment");
					debuglog("decreased alignment points by 2 to $align for killing an innocent.");
					debug("decreased alignment points by 2 to $align for killing an innocent.");
				}
			legacy_set_module_pref("death", 1);
			}
if ($op == "helpman"){
				output("`@You help the man up to his feet, knowing his wounds are no `itoo`i severe. After helping him too his feet you sit him down on a log, where he haliriously faints.");
				output("`@`n`nYou feel very good after helping the man, could he have cast a spell or something...?");
				legacy_addnav("Return");
				legacy_addnav("Return to the Forest","forest.php");
				if (is_module_active('alignment')) {
					output("`n`n`@Your alignment has gone up for your good deeds!");
					require_once("modules/alignment/func.php");
					$align=legacy_num(legacy_get_module_pref("alignment","alignment"))+2;
					legacy_set_module_pref("alignment",$align,"alignment");
					debuglog("increased alignment points by 2 to $align for helping lancelot");
					debug("increased alignment points by 2 to $align for helping lancelot");
					apply_buff('blessing',array(
						"name"=>"`&Warrior Blessing",
						"rounds"=>10,
						"wearoff"=>"`@Your `&Blessing`@ fades...",
						"atkmod"=>1.2,
						"defmod"=>1.2,
						"schema"=>"module-lancelot",
						));
				}
}
if ($op == "bridgego"){
				output("`@Ignoring the downed knight, you cross the bridge and continue your journey through the forest.");
				legacy_addnav("Return");
				legacy_addnav("Return to the Forest","forest.php");
}
	page_footer();
}
?> 