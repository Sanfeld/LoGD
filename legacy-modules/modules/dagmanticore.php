<?php

require_once("lib/http.php");
require_once("lib/villagenav.php");

function dagmanticore_getmoduleinfo(){
	$info = array(
		"name"=>"Manticore Quest",
		"version"=>"1.0b",
		"author"=>"`%Sneakabout`0, additions by Iori.",
		"category"=>"Quest",
		"download"=>"core_module",
		"settings"=>array(
			"Manticore Quest Settings,title",
			"rewardgold"=>"What is the gold reward for the Manticore Quest?,int|2000",
			"rewardgems"=>"What is the gem reward for the Manticore Quest?,int|3",
			"jackpotmult"=>"Multiplier of rewards for finding an un-looted wagon?,float|5.5",
			"odds"=>"1 in what chance that the wagon will be unlooted?,range,0,10,1|5",
			"Set to 0 to never find unlooted wagon,note",
			"rand"=>"percentage of possible randomisation of rewards,range,0,100,5|25",
			"experience"=>"What is the quest experience multiplier for the Manticore Quest?,floatrange,1.01,1.2,0.01|1.1",
			"mindk"=>"Minimum DK to access this quest,int|3",
			"minlevel"=>"What is the minimum level for this quest?,range,1,15|10",
			"maxlevel"=>"What is the maximum level for this quest?,range,1,15|14",
		),
		"prefs"=>array(
            "status"=>"How far has the player gotten in the Manticore Quest?,int|0",
		"mk"=>"Total manticore kills,int|0",
        ),
        "requires"=>array(
	       "dagquests"=>"1.1|By Sneakabout",
		),
	);
	return $info;
}

function dagmanticore_install(){
	module_addhook("village");
	module_addhook("dragonkilltext");
	module_addhook("newday");
	module_addhook("dagquests");
	return true;
}

function dagmanticore_uninstall(){
	return true;
}

function dagmanticore_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "village":
		if ($session['user']['location']==
				getsetting("villagename", LOCATION_FIELDS)) {
			tlschema($args['schemas']['gatenav']);
			legacy_addnav($args['gatenav']);
			tlschema();
			if (legacy_get_module_pref("status")==1) {
				legacy_addnav("Search the Trails (1 turn)",
					"runmodule.php?module=dagmanticore&op=search");
			}
		}
		break;
	case "dragonkilltext":
		legacy_set_module_pref("status",0);
		break;
	case "newday":
		if (legacy_get_module_pref("status")==1 &&
				$session['user']['level']>(legacy_num(legacy_get_module_setting("maxlevel"))+1)){
			legacy_set_module_pref("status",4);
			output("`n`6You hear that another adventurer defeated the manticore which had slaughtered the travellers.`0`n");
			require_once("modules/dagquests.php");
			dagquests_alterrep(-1);
		}
		break;
	case "dagquests":
		if ($args['questoffer']) break;
		if (legacy_get_module_setting("minlevel")<=$session['user']['level'] && $session['user']['dragonkills']>=legacy_get_module_setting('mindk') &&
				$session['user']['level']<=legacy_get_module_setting("maxlevel") &&
				!legacy_get_module_pref("status")) {
			output("He seems very busy, but when you ask him about work, he nods and leans in closer.`n`n");
			output("\"Yer just the person I be needin'. There be a wagon found destroyed, the sides filled with spikes. The survivor be tellin' the tale o' the trouble. I figger one manticore, maybe more, t' be claimin' that trail fer their territory. They be very aggressive, so ye should be havin' no trouble findin' the beasts, and yer trained well enough that I be willin' t' trust this t' ye. There be no bounty though 'cause we ain't let the information get out, but the wagon owner be killed in th' attack, so whatever ye find at the scene ye can keep.  Do ye be wantin' t' take on the beast?\"");
			output("You almost take a full second to consider how mean this creature might be, but you're a hero after all.");
			output("How hard could killing some small monster blocking the trails be?");
			legacy_addnav("Take the Job","runmodule.php?module=dagmanticore&op=take");
			legacy_addnav("Refuse","runmodule.php?module=dagmanticore&op=nottake");
			$args['questoffer']=1;
		}
		break;
	}
	return $args;
}

function dagmanticore_runevent($type) {
}

function dagmanticore_run(){
	global $session;
	$op = httpget('op');
	
	switch($op){
	case "take":
		$iname = getsetting("innname", LOCATION_INN);
		//page_header($iname);
		page_header("Dag Durnick's Table");
		legacy_rawoutput("<span style='color: #9900FF'>");
		output_notl("`c`b");
		output($iname);
		output_notl("`b`c");
		output("`3Dag nods, and tells you which trail the caravan was lost down.");
		output("He advises you to prepare before you go for the monster.");
		legacy_set_module_pref("status",1);
		legacy_addnav("I?Return to the Inn","inn.php");
villagenav();
		break;
	case "nottake":
		$iname = getsetting("innname", LOCATION_INN);
		//page_header($iname);
		page_header("Dag Durnick's Table");
		legacy_rawoutput("<span style='color: #9900FF'>");
		output_notl("`c`b");
		output($iname);
		output_notl("`b`c");
		output("`3Dag chuckles a little then turns away, spitting to one side.");
		output("You leave that table, feeling a little cowardly.");
		legacy_set_module_pref("status",4);
		legacy_addnav("I?Return to the Inn","inn.php");
		require_once("modules/dagquests.php");
		dagquests_alterrep(-1);
		break;
	case "search":
		page_header("The Trails");
		if (!$session['user']['turns']) {
			output("`2You feel far too tired to hike to the trails today.");
			output("Maybe tomorrow.`n`n");
			villagenav();
			page_footer();
		}
		output("`2You hitch a ride with a wagon, and they drop you off at the start of the trail, leaving you to walk the remaining distance on your own.");
		$session['user']['turns']--;
		output("You start down the trail, looking for the remains of the wagon.");
		$rand=e_rand(1,7);
		switch($rand){
		case 1:
		case 2:
			output("You walk down the trail, eyes peeled, strung tight for ages, until you spot a wagon travelling towards you.");
			output("Confused, as you thought this part of the trail was closed until the threat had been dealt with, you hail the driver, only to find that you were left at the wrong trail!`n`n");
			output("Fortunately he is kind enough to give you a lift back to town and you return, your time wasted.");
			villagenav();
			break;
		case 3:
		case 4:
			output("You walk down the trail, eyes peeled, strung tight for ages, until you spot what seems to be the caravan in the distance.");
			output("However, as you drop your guard to move closer you hear a howl to your left and you back away as a grey wolf stalks towards you!");
			output("You must ready your %s`2 to defend yourself!",$session['user']['weapon']);
			legacy_addnav("Fight the Wolf","runmodule.php?module=dagmanticore&fight=wolffight");
			break;
		case 5:
		case 6:
		case 7:
			output("You walk down the trail, eyes peeled, strung tight for ages, until you spot what seems to be the wagon in the distance.");
			output("Remaining careful, you circle round, and spot the hideous creature lying in wait by the side of the road, spiked tail waving as it awaits its prey.");
			output("You charge the monster, which whips around to face you and hisses before pouncing with its terrible claws!");
			legacy_addnav("Fight the Manticore","runmodule.php?module=dagmanticore&fight=manticorefight");
			break;
		}
		break;
	}
	$fight=httpget("fight");
	switch($fight){
	case "wolffight":
		$badguy = array(
			"creaturename"=>"Grey Wolf",
			"creaturelevel"=>legacy_num($session['user']['level'])-1,
			"creatureweapon"=>"Hungry Jaws",
			"creatureattack"=>$session['user']['attack'],
			"creaturedefense"=>round(legacy_num($session['user']['defense'])*0.75, 0),
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*1.1, 0), 
			"diddamage"=>0,
			"type"=>"quest"
		);
		$session['user']['badguy']=createstring($badguy);
		$battle=true;
		// drop through
	case "wolffighting":
		page_header("The Trails");
		require_once("lib/fightnav.php");
		include("battle.php");
		if ($victory) {
			output("`2The wolf collapses on the ground, bleeding from its wounds.");
			output("You quickly flee the scene, hoping to avoid the rest of the pack.`n`n");
			if ($session['user']['hitpoints'] < 1) {
			$session['user']['alive'] = true;
			$session['user']['hitpoints'] = 1;
			output("You realize how close this battle was, this was a worthy challenge!!");
			}else{}
			$expgain=round(legacy_num($session['user']['experience'])*(e_rand(1,2)*0.01));
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			output("`&You gain %s experience from this fight!",$expgain);
			output("`2You return to town, shaken by the attack.");
			villagenav();
		} elseif ($defeat) {
			output("`6Your vision blacks out as the wolf tears the throat out of your already badly injured body.`n`n");
			output("`%You have died!`n");
			output("You lose 10% of your experience, and your gold is stolen by scavengers!`n");
			output("Your soul drifts to the shades.");
			$session['user']['gold']=0;
			$session['user']['experience']= legacy_num($session['user']['experience']) * legacy_num(0.9);
			$session['user']['alive'] = false;
			debuglog("was killed by a wolf on a trail.");
			legacy_addnews("%s's body turned up, torn to shreds!",
				$session['user']['name']);
			legacy_addnav("Return to the News","news.php");
		} else {
			fightnav(true,true,
				"runmodule.php?module=dagmanticore&fight=wolffighting");
		}
		break;
	case "manticorefight":
		$badguy = array(
			"creaturename"=>"Manticore",
			"creaturelevel"=>legacy_num($session['user']['level'])+2,
			"creatureweapon"=>"Terrible Claws",
			"creatureattack"=>round(legacy_num($session['user']['attack'])*e_rand(105,125)*0.01, 0),
			"creaturedefense"=>round(legacy_num($session['user']['defense'])*e_rand(100,120)*0.01, 0),
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*e_rand(130,160)*0.01, 0), 
			"diddamage"=>0,
			"type"=>"quest"
		);
		$dk = round(legacy_num($session['user']['dragonkills']) * 0.2);
		apply_buff('manticorespike',array(
			"name"=>"`\$Manticore Spikes",
			"roundmsg"=>"The manticore flicks its tail over its head and sends a volley of spikes at you!",
			"effectmsg"=>"You are hit by one of the spikes for `4{damage}`) points!",
			"effectnodmgmsg"=>"You dodge one of the spikes!",
			"rounds"=>20,
			"wearoff"=>"The monster runs out of spikes!",
			"minioncount"=>3+legacy_num($dk),
			"maxgoodguydamage"=>$session['user']['level'],
			"schema"=>"module-dagmanticore"
		));
		$session['user']['badguy']=createstring($badguy);
		$battle=true;
		// drop through
	case "manticorefighting":
		page_header("The Trails");
		require_once("lib/fightnav.php");
		include("battle.php");
		if ($victory) {
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$reward = e_rand(1,7);
if ($reward == 2){
add_item ((int)$tok,1);
}else{}
			output("`2The manticore falls to the ground with a scream which resonates over the hills, mortally wounded by your blows!");
			output("You have avenged the deaths of the wagon!`n`n");
			$expgain = round(legacy_num($session['user']['experience']) *
					(legacy_num(legacy_get_module_setting("experience"))-1), 0);
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			output("`&You gain %s experience from this fight!",$expgain);
                        if ($reward == 2){
                        output("`&You also see a `QValor `^Token`& on the ground, next to where the manticore fell, which you quickly grab!");
}else{}
			legacy_increment_module_pref('mk',1);
			if ($session['user']['hitpoints']<1) {
				// Coping with the doublebuffkill scenario
				output("Near to death, you spot a potion in the pouch of a dead traveller.");
				output("Mortally wounded, you crawl there and quickly down the potion.");
				output("It eases your wounds somewhat, but you are still barely able to stand.");
				$session['user']['hitpoints']=1;
			}
			$odds = legacy_get_module_setting('odds');
			if ($odds != 0) {
				$lo = 1;
				$hi = $odds;
			} else {
				$lo = 10;
				$hi = 10;
			}
			$random=e_rand($lo,$hi);
			switch($random){

			case 1:
				$rand = legacy_get_module_setting('rand');
				$gold = legacy_get_module_setting("rewardgold");
				$goldlow = round(legacy_num($gold)-(legacy_num($gold)*legacy_num($rand)/100));
				$goldhi = round(legacy_num($gold)*legacy_num($rand)/100+legacy_num($gold));
				$gem = legacy_get_module_setting("rewardgems");
				$gemlow = round(legacy_num($gem)-(legacy_num($gem)*legacy_num($rand)/100));
				$gemhi = round(legacy_num($gem)*legacy_num($rand)/100+legacy_num($gem));
				$mult = legacy_get_module_setting('jackpotmult');
				$goldgain = e_rand(legacy_num($goldlow)*legacy_num($mult),legacy_num($goldhi)*legacy_num($mult));
				$gemgain = e_rand(legacy_num($gemlow)*legacy_num($mult),legacy_num($gemhi)*legacy_num($mult));
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldgain);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gemgain);
				debuglog("found $goldgain gold and $gemgain gems after slaying a manticore.");
				output("`n`n`2With the monster dead, you search through the wagon, looking for any treasure that may be left.");
				output("In a corner, partially hidden by a giant Manticore Spike, you find a chest that looks like it could contain treasure!");
				output("`nCurious, you decide to use your %s`2 to pry open the lid.",$session['user']['weapon']);
				output("Inside the chest is the most `^Gold`2 and `%Gems`2 you've ever seen in your life!");
				output("Meticulously, you begin counting. It seems that there are`^ %s Gold`2 and`% %s %s `2in the chest!`n",$goldgain,$gemgain,($gemgain==1)?"Gem":"Gems");
				output("`n`2Elated at your good fortune and keen eyesight, you secure your newly acquired loot and prepare to leave.");
				legacy_addnews("%s defeated a Manticore on the trails and found a huge stash of treasure!",$session['user']['name']);
				break;

			case 2:
			case 3:
			case 4:
			case 5:
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				$rand = legacy_get_module_setting('rand');
				$gold = legacy_get_module_setting("rewardgold");
				$goldlow = round(legacy_num($gold)-(legacy_num($gold)*legacy_num($rand)/100));
				$goldhi = round(legacy_num($gold)*legacy_num($rand)/100+legacy_num($gold));
				$gem = legacy_get_module_setting("rewardgems");
				$gemlow = round(legacy_num($gem)-(legacy_num($gem)*legacy_num($rand)/100));
				$gemhi = round(legacy_num($gem)*legacy_num($rand)/100+legacy_num($gem));
				$goldgain = e_rand($goldlow,$goldhi);
				$gemgain = e_rand($gemlow,$gemhi);
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldgain);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gemgain);
				debuglog("found $goldgain gold and $gemgain gems after slaying a manticore.");
				output("`n`n`2With the monster dead, you search through the wagon, but most of the goods are missing!");
				output("Someone else has already been here and looted it without killing the manticore!");
				if ($goldgain && $gemgain) {
					output("All you can find is `^%s gold`2 lying around and `%%s %s`2 which were hidden by the wagon master.",$goldgain,$gemgain,legacy_translate_inline(($gemgain==1)?"gem":"gems"));
				} elseif ($gemgain) {
					output("All you can find is `%%s %s`2 which were hidden by the wagon master.",$gemgain,legacy_translate_inline(($gemgain==1)?"gem":"gems"));
				} elseif ($goldgain) {
					output("All you can find is `^%s gold`2 lying around.",$goldgain);
				} else {
					output("You don't find anything!");
				}
				legacy_addnews("%s defeated a Manticore on the trails! The victims have been avenged!",$session['user']['name']);
				break;
			}
			output("You make your way back to the fork in the trail, and tell the next wagon the news on the way back to town.");
			legacy_set_module_pref("status",2);
			villagenav();
			strip_buff("manticorespike");
			require_once("modules/dagquests.php");
			dagquests_alterrep(3);
		} elseif ($defeat) {
			output("`2You fall backwards to the ground as the final volley of spikes from the manticore pierces your skull.");
			output("You have failed in your mission to kill the foul creature!`n`n");
			output("`%You have died!`n");
			output("You lose 10% of your experience, and your gold is stolen by scavengers!`n");
			output("Your soul drifts to the shades.");
			debuglog("was killed by a manticore on a trail and lost ".
					$session['user']['gold']." gold.");
			$session['user']['gold']=0;
			$session['user']['experience']= legacy_num($session['user']['experience']) * legacy_num(0.9);
			$session['user']['alive'] = false;
			legacy_set_module_pref("status",3);
			legacy_addnews("%s was slain by a Manticore on a trail!",
					$session['user']['name']);
			legacy_addnav("Return to the News","news.php");
			strip_buff("manticorespike");
			require_once("modules/dagquests.php");
			dagquests_alterrep(-1);
		} else {
			fightnav(true,true,
				"runmodule.php?module=dagmanticore&fight=manticorefighting");
		}
		break;
	}
	page_footer();
}
?>
