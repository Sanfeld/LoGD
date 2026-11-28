<?php
function mausoleums_getmoduleinfo(){
	$info = array(
		"name"=>"Mausoleums",
		"version"=>"2.0",
		"author"=>"Iori - Favor Bank, Completed by `%K`!alisiin, Debugging by DaveS",
		"category"=>"Not Releasable",
		"download"=>"Not Released Publicly",
		"settings"=>array(
			"Grave Bank - Base Settings,title",
			"basedeathpower"=>"Max favor storage per size,int|100",
			"basetrans"=>"Transactions allowed per cycle,int|5",
			"costdeathpower"=>"Cost in Favors of purchasing a Mausoleum/Monument,int|500",
			"costgravefights"=>"Cost in torments for constructing a Mausoleum/Monument,int|25",
			"maxtrans"=>"Maximum amount of favors that can be transferred per transaction,int|100",
			"maxsize"=>"Maximum size of Mausoleum/Monument,int|20",
			"deathpowerupgrade"=>"Amount of additional Favors that can be stored per size upgrade,int|100",
			"togglereset"=>"When to reset number of transfers?,enum,0,newday,1,system newday,2,dragonkill|1",
			"Grave Bank - Torment/Bragging Storage Settings,title",
			"boolgravefights"=>"Enable storage of torments/bragging?,bool|1",
			"basefights"=>"Maximum amount of torments/bragging that can be stored per size,int|5",
			"maxfighttrans"=>"Maximum amount of torments/bragging that can be transferred, per transaction,int|10",
			"fightupgrade"=>"Amount of additional torments/bragging that can be stored per size upgrade,int|5",
			"Grave Bank - Size Upgrade Settings,title",			
			"upgradecostfavors"=>"Amount of favors a size upgrade costs (per size upgrade),int|50",			
			"upgradecosttorments"=>"Amount of torments/bragging rounds a size upgrade costs (per size upgrade),int|5",			
			"upgradecostgems"=>"Amount of gems a size upgrade costs (per size upgrade),int|10",			
		),
		"prefs"=>array(
			"Grave Bank - User Preferences,title",
			"bought"=>"Has the player bought the Mausoleum/Monument?,bool|0",
			"built"=>"Has the player built their Mausoleum/Monument?,bool|0",
			"turnsleft"=>"If not then how many more torments/bragging do they need?,int|0",
			"upgradedeathpower"=>"how much favor allowed in addition to base?,int|0",
			"upgradetrans"=>"how many transactions allowed per day in addition to base?,int|0",
			"upgradegravefights"=>"how many torments/bragging allowed in addition to base (if enabled)?,int|0",
			"Grave Bank - Daily User Status,title",
			"storedeathpower"=>"Amount of favor stored?,int|0",
			"timestrans"=>"how many transactions have been used in this cycle?,int|0",
			"storegravefights"=>"Amount of torments/bragging stored?,int|0",
			"currentsize"=>"Size of current mausoleum/monument?,int|0",
			"upgradefavorsleft"=>"Amount of favors remaining to complete size upgrade?,int|0",			
			"upgradeturnsleft"=>"Amount of torments/bragging rounds remaining to complete size upgrade?,int|0",
			"upgradegemsleft"=>"Amount of gems remaining to complete size upgrade?,int|0",
			"upgradeinprogress"=>"Is an upgrade currently in progress?,bool|0",
			"buildingupgrade"=>"Are they currently building the upgrade?,bool|0",
		),
	);
	return $info;
}
function mausoleums_install() {
	module_addhook("shades");
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("dragonkill");
	return true;
}
function mausoleums_uninstall(){
	return true;
}
function mausoleums_dohook($hookname,$args) {
	global $session;
	switch($hookname) {
		case "shades":
			$favor = $session['user']['deathpower'];
			$favorcost = legacy_get_module_setting("costdeathpower");


if (legacy_get_module_pref("bought") == 0 && $favor < $favorcost) {
                                legacy_addnav("Places");
				legacy_addnav("`\$Buy a Mausoleum `^($favorcost favors)`0","");
}else{}
			if (legacy_get_module_pref("bought") == 0 && $favor >= $favorcost) {
				legacy_addnav("Places");
				legacy_addnav("`\$Buy a Mausoleum`^ ($favorcost favors)`0","runmodule.php?module=mausoleums&op=shadesbuy");
			} elseif (legacy_get_module_pref("bought") == 1 && legacy_get_module_pref("built") == 0) {
				legacy_addnav("Places");				
				legacy_addnav("`\$Build your Mausoleum`0","runmodule.php?module=mausoleums&op=shadesbuild");
			}
			if (legacy_get_module_pref("bought") && legacy_get_module_pref("built")) {
				legacy_addnav("Places");				
				legacy_addnav("`\$Tera's Office`0","runmodule.php?module=mausoleums&op=shadesoffice");
			}
			if (legacy_get_module_pref("bought") && legacy_get_module_pref("built")) {
				require_once("lib/names.php");
				$name = get_player_basename();
				$name2 = $name . "'s `\$Mausoleum`0";
				legacy_addnav("Places");
				legacy_addnav("$name2","runmodule.php?module=mausoleums&op=shadesenter");
			}
			break;
		case "newday-runonce":
			if (legacy_get_module_setting("togglereset") == 1) legacy_set_module_pref("timestrans",0);
			break;
		case "newday":
			if (legacy_get_module_setting("togglereset") == 0) legacy_set_module_pref("timestrans",0);
			break;
		case "dragonkill":
			if (legacy_get_module_setting("togglereset") == 2) legacy_set_module_pref("timestrans",0);
			break;
	}
	return $args;
}
function mausoleums_run(){
	global $session;
	page_header("Mausoleums");
	$op=httpget("op");
	if ($op == "shadesbuy") {
		$favorcost = legacy_get_module_setting("costdeathpower");
		output("`c`\$Buy a Mausoleum`c`7`n");
		output("`QA bespectacled imp carrying a stash of important looking documents scampers quickly towards you.`n`n");
		output("`Q`n\"Ah, hello there, pitiful lost soul. My name is Tera. I do believe you are interested in one of our specially designed Mausoleums?\"`n`n");
		output("`QQuickly, the imp places all but one scroll on the ground, and unfurls what could only be called the blueprint to a little box.`n`n");
		output("`Q\"Absolutely magnificento! Is it not?\", it croaks in a high-pitched sort of way. You tend to disagree, but nod slightly anyway, wishing to hear more.`n`n");
		output("`QTera continues, \"Well, you see, for a limited time, this majestic Mausoleum could be yours, for the paltry cost of `^%s `\$favors`Q!\"`n`n",$favorcost);
		output("`Q\"What's more, I'll even arrange to have your name engraved on it!\", the imp croaks excitedly.`n");
		output("`QPeering over its dimunitive frame, you see rows upon rows of boxes that look exactly like the one on the scroll.`n`n");
		output("`QSensing the gaze of your ethereal eyes, Tera comments, \"Ah, I see you have noticed that my clients are many. Every wandering soul loves the idea of somewhere they could call home. The more successful ones upgrade their Mausoleums to look even more impressive.\"`n`n");
		output("`Q`nSomething clicks in your transient brain, and you feel you might be able to impress the Overlord of Death if you acquired a decent Mausoleum. With that thought in mind, you make your decision...");
		legacy_addnav("I will buy it!","runmodule.php?module=mausoleums&op=shadesbought");
		legacy_addnav("Get away from me, swindler!","shades.php");
	} elseif ($op == "shadesbought") {
		legacy_set_module_pref("bought",1);
debuglog("spent $favorcost to buy a Mausoleum.");
		legacy_set_module_pref("turnsleft",legacy_get_module_setting("costgravefights"));
		$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num(legacy_num(legacy_get_module_setting("costdeathpower")));
		output("`QTera congratulates you on purchasing your very own personal Mausoleum.`n`n");
		output("`QA group of imps soon appears hauling blocks of stones. They dump them unceremoniously in front of you.`n`n");
		output("`Q\"Here's all the materials. You can construct your Mausoleum right here!\"`n Tera points to a spot a couple of metres away.`n`n");
		output("`QYou didn't really expect to have to build it yourself, did you? Ah well, time to get to work!");
		legacy_addnav("Build your Mausoleum","runmodule.php?module=mausoleums&op=shadesbuild");
		legacy_addnav("Return to the Shades","shades.php");
	} elseif ($op == "shadesbuild") {
		$turns = legacy_get_module_setting("costgravefights");
		$turnsleft = legacy_get_module_pref("turnsleft");
		output("`QYou know that if you spend time constructing the Mausoleum, you won't be able to torment has many souls as usual.`n`n You estimate that it is going to take energy equivalent to %s torments to finish this.`n`n",$turnsleft);
		output("`QHow hard do you want to work today?`n");
		output("`QYou have `^%s `\$torments`Q to go before finishing your Mausoleum.`n",$turnsleft);
		output("`QYou can spend up to `^%s `\$torments `Qtoday.",$session['user']['gravefights']);
		legacy_rawoutput("<form action='runmodule.php?module=mausoleums&op=shadesbuilding' method='POST'>");
		legacy_rawoutput("<input name='build' width='5' maxlength='2'>");
		legacy_rawoutput("<input type='submit' class='button' value='build'>");
		legacy_rawoutput("</form>");
		legacy_addnav("","runmodule.php?module=mausoleums&op=shadesbuilding");
		legacy_addnav("Return to the Shades","shades.php");
	} elseif ($op == "shadesbuilding") {
		$build = abs((int)(httppost('build')));
		$turnsleft = legacy_get_module_pref("turnsleft");
		if ($session['user']['gravefights'] <= 0) { 
			output("`QSadly, you do not feel like working anymore today.");
		} elseif ($build > $turnsleft) {
			output("`QYou do not need to work that much!");
			legacy_addnav("Build your Mausoleum","runmodule.php?module=mausoleums&op=shadesbuild");
		} elseif ($build > $session['user']['gravefights']) {
			output("`QYou cannot work that much!");
			legacy_addnav("Build your Mausoleum","runmodule.php?module=mausoleums&op=shadesbuild");
		} elseif ($build < $turnsleft) {
			legacy_set_module_pref("turnsleft",legacy_num(legacy_get_module_pref("turnsleft")) - legacy_num($build));
			$turnsleft = legacy_get_module_pref("turnsleft");
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($build);
			output("`QGood work! Looks like you only need to spend another `^%s `\$torments`Q to finish your Mausoleum!",$turnsleft);
debuglog("spent $build grave fights building a Mausoleum.");
			if ($session['user']['gravefights'] > 0) {
				legacy_addnav("Continue building your Mausoleum","runmodule.php?module=mausoleums&op=shadesbuild");
			}
		} elseif ($build == $turnsleft) {
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($build);
			output("`QSUCCESS! After toiling for what seems like forever, you finally manage to complete your Mausoleum.`n`n");
debuglog("successfully completed building a Mausoleum.");
			output("`QYou stand back and admire your handiwork, but honestly, it looks quite plain.`n At this moment, Tera scampers towards you.`n`n");
			if (legacy_get_module_setting("boolgravefights") == 1) {
				output("`Q\"Hoho, looks like you finally did it. Did you know, apart from being able to rest here, you can also store a little of your `\$favors and torments`Q?\"`n`n");
			} else {
				output("`Q\"Hoho, looks like you finally did it. Did you know, apart from being able to rest here, you can also store a little of your `\$favors`Q?\"`n`n");
			}
			output("`Q\"If at any time you feel you would like to upgrade your Mausoleum, feel free to contact me at my office.\"`n The imp procedes to hand you a Business Wisp.`n`n");
			output("`QYou mull over the imp's words and decide that afterall, it was a good deal.");
			legacy_addnav("To your Mausoleum","runmodule.php?module=mausoleums&op=shadesenter");
			legacy_set_module_pref("turnsleft",0);
			legacy_set_module_pref("built",1);
			legacy_set_module_pref("currentsize",1);
		}
		legacy_addnav("Return to the Shades","shades.php");
	} elseif ($op == "shadesenter") {
		$size = legacy_get_module_pref("currentsize");
		if($size <=5){
			output("`QYou enter your drab `^Size %s`Q stone Mausoleum.`n`n",$size);
		}elseif($size >=6 && $size <=10){
			output("`QYou enter your `^Size %s`Q Mausoleum.`n`n",$size);
		}elseif($size >=11 && $size <=15){
			output("`QYou enter your stately `^Size %s`Q Mausoleum.`n`n",$size);
		}elseif($size >=16 && $size <=19){
			output("`QYou enter your magnificent `^Size %s`Q Mausoleum.`n`n",$size);
		}elseif($size == 20){
			output("`QYou enter your `^`bSize 20`b `QMausoleum.  This truly is a work to honor Ramius!!`n`n");
		}
		$allowedtrans = legacy_num(legacy_get_module_pref("upgradetrans")) + legacy_num(legacy_get_module_setting("basetrans"));
		$timestrans = legacy_get_module_pref("timestrans");
		$transleft = legacy_num($allowedtrans) - legacy_num($timestrans);
		$cycle = legacy_get_module_setting("togglereset");
		$favorinbank = legacy_get_module_pref("storedeathpower");	
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower")) + legacy_num(legacy_get_module_setting("basedeathpower"));	
		if (legacy_get_module_setting("boolgravefights")==0){
			output("`QYour Mausoleum is capable of storing a total of `^%s `\$Favors`Q.`n",$favorlimit);
			output("`QCurrently, you have `^%s `\$Favors`Q stored here.`n`n",$favorinbank,$tormentsinbank);
		}else{
			$tormentsinbank = legacy_get_module_pref("storegravefights");
			$tormentslimit = legacy_num(legacy_get_module_pref("upgradegravefights")) + legacy_num(legacy_get_module_setting("basefights"));	
			output("`QYour Mausoleum is capable of storing a total of `^%s `\$Favors`Q and `^%s `\$Torments`Q.`n",$favorlimit,$tormentslimit);
			output("`QCurrently, you have `^%s `\$Favors`Q and `^%s `\$Torments`Q stored here.`n`n",$favorinbank,$tormentsinbank);
		}	
		if($cycle == 0){
			output("`QYou have `^%s `#transactions`Q remaining to you today.`n`n",$transleft);
		}elseif($cycle == 1){
			output("`QYou have `^%s `#transactions`Q remaining to you this system newday.`n`n",$transleft);
		}else{
			output("`QYou have `^%s `#transactions`Q remaining to you this dragonkill.`n`n",$transleft);
			
			$grvfght = $session['user']['gravefights'];
			output("`QYou have `^%s `\$torments`Q available to deposit`Q.`n`n",$grvfght);
			
			if ($grvfght == 0) {
			legacy_blocknav("runmodule.php?module=mausoleums&op=shadestormentsdeposit");
			} else {}
		}
		if ($allowedtrans > legacy_get_module_pref("timestrans")) {
			if ($favorinbank < $favorlimit) {
				legacy_addnav("Deposit Favors","runmodule.php?module=mausoleums&op=shadesfavordeposit");
			}
			if ($favorinbank > 0) {
				legacy_addnav("Withdraw Favors","runmodule.php?module=mausoleums&op=shadesfavorwithdraw");
			}
			if (legacy_get_module_setting("boolgravefights")) {
				if ($tormentsinbank < $tormentslimit) {
					legacy_addnav("Deposit Torments","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
				}
				if ($tormentsinbank > 0) {
					legacy_addnav("Withdraw Torments","runmodule.php?module=mausoleums&op=shadestormentswithdraw");
				}
			}
		} else {
			$toggle = legacy_get_module_setting("togglereset");
			if (!$toggle) {
				output("`Q`nYou cannot make any more transactions until the next time you visit the underworld.");
			} elseif ($toggle == 1) {
				output("`Q`nYou cannot make any more transactions until tomorrow.");
			} else {
				output("`Q`nYou cannot make any more transactions until you `@slay the Dragon.");
			}
		}
		if ($session['user']['alive']) {
		legacy_blocknav("shades.php");
		villagenav();
		} else {}
		legacy_addnav("Return to the Shades","shades.php");
	} elseif ($op == "shadesfavordeposit") {
		$maxfavortrans = legacy_get_module_setting("maxtrans");
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower")) + legacy_num(legacy_get_module_setting("basedeathpower"));	
                $storedfavor = legacy_get_module_pref("storedeathpower");
                $favor = $session['user']['deathpower'];
                $maxcap = legacy_num($favorlimit) - legacy_num($storedfavor);
if($maxcap < $maxfavortrans){
$maxfavortrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=mausoleums&op=shadesfavordepositfinish' method='POST'>");
		output("`QYou currently have `^%s `\$favor`Q available.`n",$favor);
		output("`QHow much favor would you like to deposit?`n");
		output("`QYou curently have `^%s `\$favor`Q stored.`n",legacy_get_module_pref("storedeathpower"));
		output("`QYour Mausoleum is capable of storing a total of `^%s `\$Favors`Q.`n",$favorlimit);		
		output("`QYou may store up to `^%s `\$favor`Q per transaction.`n",$maxfavortrans);
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='favordep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=mausoleums&op=shadesfavordepositfinish");
		legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
	}elseif($op == "shadesfavordepositfinish") {
		$favordep = abs((int)httppost('favordep'));
		if ($favordep <= legacy_get_module_setting("maxtrans")) {
			$favorinbank = legacy_get_module_pref("storedeathpower");
			if ((legacy_num($favordep) + legacy_num($favorinbank)) > (legacy_num(legacy_get_module_pref("upgradedeathpower")) + legacy_num(legacy_get_module_setting("basedeathpower")))) {
				output("`QYour Mausoleum can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavordeposit");
			} elseif ($favordep <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavordeposit");
			} elseif ($favordep > $session['user']['deathpower']) {
				output("`QYou don't have that much favor!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavordeposit");
			} else {
				debuglog("deposited " . $favordep . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) + legacy_num($favordep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans"))+1);
				legacy_set_module_pref("storedeathpower",$favorinbank);
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favordep);
				output("`QDeposited `^%s `\$favors`Q into your Mausoleum.`n Now you have `^%s `\$favors`Q stored.",$favordep, abs($favorinbank));
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
			}
		} else {
			output("`QYou can only deposit a maximum of `^%s `\$favor`Q each time!",legacy_get_module_setting("maxtrans"));
			legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavordeposit");
		}
	} elseif ($op == "shadesfavorwithdraw") {
		$maxfavortrans = legacy_get_module_setting("maxtrans");
                $storedfavor = legacy_get_module_pref("storedeathpower");
if ($storedfavor < $maxfavortrans){
$maxfavortrans = $storedfavor;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=mausoleums&op=shadesfavorwithdrawfinish' method='POST'>");
		output("`QHow much favor would you like to withdraw?`n");
		output("`QYou curently have `^%s `\$favor`Q stored.`n",legacy_get_module_pref("storedeathpower"));
		output("`QYou may withdraw up to `^%s `\$favor`Q per transaction.`n",$maxfavortrans);		
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='favorwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=mausoleums&op=shadesfavorwithdrawfinish");
		legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
	} elseif($op == "shadesfavorwithdrawfinish") {
		$favorwd = abs((int)httppost('favorwd'));
		if ($favorwd <= legacy_get_module_setting("maxtrans")) {
			$favorinbank = legacy_get_module_pref("storedeathpower");
			if ($favorwd > $favorinbank) {
				output("`QYou can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavorwithdraw");
			} elseif ($favorwd <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavorwithdraw");
			} else {
				debuglog("withdrew " . $favorwd . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) - legacy_num($favorwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans"))+1);
				legacy_set_module_pref("storedeathpower",$favorinbank);
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favorwd);
				output("`QWithdrew `^%s `\$favor`Q from your Mausoleum.`n Now you have `^%s `\$favors`Q stored.",$favorwd, abs($favorinbank));
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
			}
		} else {
			output("`QYou can only withdraw a maximum of `^%s `\$favor`Q each time!",legacy_get_module_setting("maxtrans"));
			legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesfavorwithdraw");
		}
	} elseif ($op == "shadestormentsdeposit") {
		$fightlimit=legacy_num(legacy_get_module_setting("basefights")) + legacy_num(legacy_get_module_pref("upgradegravefights"));
		$maxfighttrans=legacy_get_module_setting("maxfighttrans");
                $storedfights = legacy_get_module_pref("storegravefights");
                $maxcap = legacy_num($fightlimit) - legacy_num($storedfights);
if ($maxcap < $maxfighttrans){
                $maxfighttrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=mausoleums&op=shadestormentdepositfinish' method='POST'>");
		output("`QHow many `\$torments`Q would you like to deposit?`n");
		output("`QYou curently have `^%s `\$torments`Q stored.`n",legacy_get_module_pref("storegravefights"));
		output("`QYour Mausoleum is capable of storing a total of `^%s `\$Torments`Q.`n",$fightlimit);		
		output("`QYou may store up to `^%s `\$torments`Q per transaction.`n",$maxfighttrans);		
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='tormentdep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=mausoleums&op=shadestormentdepositfinish");
		legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
	}elseif($op == "shadestormentdepositfinish") {
		$tormentdep = abs((int)httppost('tormentdep'));
		if ($tormentdep <= legacy_get_module_setting("maxtrans")) {
			$tormentsinbank = legacy_get_module_pref("storegravefights");
			if ((legacy_num($tormentdep) + legacy_num($tormentsinbank)) > (legacy_num(legacy_get_module_pref("upgradegravefights")) + legacy_num(legacy_get_module_setting("basefights")))) {
				output("`QYour Mausoleum can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
			} elseif ($tormentdep <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
			} elseif ($tormentdep > $session['user']['gravefights']) {
				output("`QYou don't have that many torments!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
			} else {
				debuglog("deposited " . $tormentdep . " torments in the Mausoleum");
				$tormentsinbank= legacy_num($tormentsinbank) + legacy_num($tormentdep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans"))+1);
				legacy_set_module_pref("storegravefights",$tormentsinbank);
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($tormentdep);
				output("`QDeposited `^%s `\$torments`Q into your Mausoleum.`n Now you have `^%s `\$torments`Q stored.",$tormentdep, abs($tormentsinbank));
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
			}
		} else {
			output("`QYou can only deposit a maximum of `^%s `\$torments`Q each time!",legacy_get_module_setting("maxfighttrans"));
			legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
		}
	} elseif ($op == "shadestormentswithdraw") {
		$maxfighttrans=legacy_get_module_setting("maxfighttrans");
                $storedfights = legacy_get_module_pref("storegravefights","mausoleums");
if ($storedfights < $maxfighttrans){
$maxfighttrans = $storedfights;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=mausoleums&op=shadestormentwithdrawfinish' method='POST'>");
		output("`QHow many `\$torments`Q would you like to withdraw?`n");
		output("`QYou currently have `^%s `\$torments`Q stored.`n",legacy_get_module_pref("storegravefights"));
		output("`QYou may withdraw up to `^%s `\$torments`Q per transaction.`n",$maxfightrans);	
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='tormentwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=mausoleums&op=shadestormentwithdrawfinish");
		legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
	} elseif($op == "shadestormentwithdrawfinish") {
		$tormentwd = abs((int)httppost('tormentwd'));
		if ($tormentwd <= legacy_get_module_setting("maxtrans")) {
			$tormentsinbank = legacy_get_module_pref("storegravefights");
			if ($tormentwd > $tormentsinbank) {
				output("`QYou can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentwithdraw");
			} elseif ($tormentwd <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadestormentswithdraw");
			} else {
				debuglog("withdrew " . $tormentwd . " torments in the Mausoleum");
				$tormentsinbank= legacy_num($tormentsinbank) - legacy_num($tormentwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans"))+1);
				legacy_set_module_pref("storegravefights",$tormentsinbank);
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) + legacy_num($tormentwd);
				output("`QWithdrew `^%s `\$torments`Q from your Mausoleum.`n Now you have `^%s `\$torments`Q stored.",$tormentwd, abs($tormentsinbank));
				legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
			}
		} else {
			output("`QYou can only withdraw a maximum of `^%s `\$torments`Q each time!",legacy_get_module_setting("maxfighttrans"));
			legacy_addnav("Return","runmodule.php?module=mausoleums&op=shadesenter");
		}
	} elseif ($op == "shadesoffice") {
		$size = legacy_get_module_pref("currentsize");
		$upgrade = legacy_get_module_pref("upgradeinprogress");
		$building = legacy_get_module_pref("buildingupgrade");
		if($size < legacy_get_module_setting("maxsize")&& $upgrade == 0){
			output("`QTera welcomes you into his office...\"Well, well, what can I do for you today, Warrior?\"`n");
			output("`Q\"Come to upgrade your Mausoleum, have you??\" inquires Tera.`n");
			if ($size==0) output("\"Currently you have a Size Zero Mausoleum...are you ready for a bigger one?\"`n");
			else output("`Q\"Currently you have a `^Size %s `QMausoleum...are you ready for a bigger one?\"`n",$size);
			legacy_addnav("Upgrade Mausoleum","runmodule.php?module=mausoleums&op=shadesupgradesize");
			legacy_addnav("Return To Shades","shades.php");
		}elseif ($size == legacy_get_module_setting("maxsize")){
			output("`QTera looks at you with admiration as you walk into his office.`n");
			output("`Q\"Warrior, you have nothing left to prove, `\$Ramius`Q is quite impressed with your work...\"");
			legacy_addnav("Return To Shades","shades.php");
		}elseif ($upgrade == 1 && $building == 0){
			$upgradefavorsleft = legacy_get_module_pref("upgradefavorsleft");
			$upgradegemsleft = legacy_get_module_pref("upgradegemsleft");
			if ($upgradefavorsleft !=0 || $upgradegemsleft !=0) {
				output("`QTera welcomes you to his office, and consults a ledger.`n`n\"I see you are financing an upgrade to your Mausoleum.`n`n");
				if ($upgradegemsleft>0 && $upgradefavorsleft>0) output("`QCurrently, you still need `^%s `%Gems`Q and `^%s `\$Favor`Q to pay off the materials for your upgrade\"",$upgradegemsleft, $upgradefavorsleft);
				elseif ($upgradefavorsleft>0) output("`QCurrently, you still need `^%s `&Favor`Q to pay off the materials for your upgrade\"",$upgradefavorsleft);
				elseif ($upgradegemsleft>0) output("`QCurrently, you still need `^%s `%Gems`Q to pay off the materials for your upgrade\"",$upgradegemsleft);
				if ($upgradefavorsleft !=0) legacy_addnav("Spend Favors","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
				if ($upgradegemsleft !=0) legacy_addnav("Spend Gems","runmodule.php?module=mausoleums&op=shadesupgradespendgems");	
				legacy_addnav("Return To Shades","shades.php");						
			}elseif ($upgradefavorsleft ==0 && $upgradegemsleft == 0 && $building == 0){
				$size = legacy_get_module_pref("currentsize");
				$nextsize = (legacy_num($size) +1);
				$upgradeturns = legacy_num(legacy_get_module_setting("upgradecosttorments")) * legacy_num($nextsize);
				output("`Q\"Ho ho, Warrior, I see you have paid off all the needed materials for your upgrade...good work!!\"");
				output("`n`n`QTera whistles for a few gremlins, who come out, lugging the materials you have just bought.");
				output("`n`QThey dump them unceremoniously at your feet. `n`n\"Well, you didn't think WE were going to build it for you, did you?\"  ");
				output("`Qasks Tera, grinning wickedly.  \"All must build their own,\" Tera informs you.");
				output("`n`Q\"Better get busy, Warrior!  Good luck!\"  With a smile and a bow, Tera leaves you to begin construction on your upgrade.");
				legacy_set_module_pref("buildingupgrade",1);
				legacy_set_module_pref("upgradeturnsleft",$upgradeturns);
				legacy_addnav("Build Your Upgrade","runmodule.php?module=mausoleums&op=shadesbuildupgrade");			
				legacy_addnav("Return To Shades","shades.php");
				
						$upgradeturns = legacy_num(legacy_get_module_setting("upgradecosttorments")) *legacy_num($nextsize);
				
			}
		}elseif ($upgrade ==1 && $building ==1){
			$turnsleft = legacy_get_module_pref("upgradeturnsleft");
			output("`QTera appraises the work you have so far put into your upgrade, with a critical eye...");
			output("`Q\"Seems it ought to take you just about `^%s`Q more `\$Torments`Q to finish your upgrade, \"Tera informs you.",$turnsleft);
			legacy_addnav("Spend Turns","runmodule.php?module=mausoleums&op=shadesbuildupgrade");			
			legacy_addnav("Return To Shades","shades.php");
		}
	} elseif ($op == "shadesupgradesize"){
		$size = legacy_get_module_pref("currentsize");
		$nextsize = (legacy_num($size) +1);
		$upgradefavors = legacy_num(legacy_get_module_setting("upgradecostfavors")) * legacy_num($nextsize);
		$upgradegems = legacy_num(legacy_get_module_setting("upgradecostgems")) * legacy_num($nextsize);
		legacy_set_module_pref("upgradefavorsleft",$upgradefavors);
		legacy_set_module_pref("upgradegemsleft",$upgradegems);
		legacy_set_module_pref("upgradeturnsleft",$upgradeturns);
		legacy_set_module_pref("upgradeinprogress",1);
		output("`Q\"It costs `^%s `\$Favors`0 and `^%s`% Gems`Q to expand to a `^Size %s`Q Mausoleum,\" Tera informs you.`n",$upgradefavors, $upgradegems, $nextsize);
		legacy_addnav("Spend Favors","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
		legacy_addnav("Spend Gems","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
		legacy_addnav("Return To Shades","shades.php");
	} elseif ($op == "shadesupgradespendfavors"){
		$favorsleft = legacy_get_module_pref("upgradefavorsleft");
		$spend = legacy_translate_inline("Spend");		
		$favorspend = abs((int)httppost('shadesupspendfavors'));
		if ($favorspend==""){	
			output("`QYou need to spend `^%s `\$favor`Q to complete this upgrade.`n`n",$favorsleft);
			output("`QHow much `\$favor`Q would you like to spend?`n");
			output("<form action='runmodule.php?module=mausoleums&op=shadesupgradespendfavors' method='POST'><input id='input' name='shadesupspendfavors'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
		}else{
			if ($favorspend > $favorsleft){ 
			output("`QBeing honest, Tera only takes the `^%s `\$favors`Q that you need to pay for the upgrade.`n",$favorsleft);
			$favorspend = $favorsleft;
		}
			if ($favorspend > $session['user']['deathpower']) {
				output("`QYou don't have that much!!");
				if ($session['user']['deathpower']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
			}elseif ($favorspend <=0) {		
				output("`QWhat are you trying to do?");		
				if ($session['user']['deathpower']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
			}else{		
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favorspend);
debuglog("spent $favorspend favors on upgrading Mausoleum.");
				$favorsleft= legacy_num($favorsleft) - legacy_num($favorspend);
				legacy_set_module_pref("upgradefavorsleft",$favorsleft);
				output("`QYou have spent `^%s `\$favor `Qon your Upgrade.`n",$favorspend);
				if ($favorsleft>0){
					output("`QYou need to spend `^%s `Qmore `\$favor`Q.`n",$favorsleft);
					if ($session['user']['deathpower']>0) legacy_addnav("Spend More Favor","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
				}else{
					output("`QCongratulations! You don't need to spend anymore `\$favor`Q on the upgrade.");
				}
			}
		}
		if (legacy_get_module_pref("upgradegemsleft")>0 && $session['user']['gems']>0) legacy_addnav("Spend Gems","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
		legacy_addnav("Tera's Office","runmodule.php?module=mausoleums&op=shadesoffice");
		if (legacy_get_module_pref("upgradegemsleft") >0 || legacy_get_module_pref("upgradefavorsleft")>0)legacy_addnav("Return to Shades","shades.php");
	} elseif ($op == "shadesupgradespendgems"){
		$gemsleft = legacy_get_module_pref("upgradegemsleft");
		$spend = legacy_translate_inline("Spend");
		$gemsspend = abs((int)httppost('shadesupspendgems'));
		if ($gemsspend==""){
			output("`QYou need to spend `^%s `%%s`Q to complete this upgrade.`n`n",$gemsleft,legacy_translate_inline($gemsleft>1?"gems":"gem"));
			output("`QHow many `%gems`Q would you like to spend?`n");
			output("<form action='runmodule.php?module=mausoleums&op=shadesupgradespendgems' method='POST'><input id='input' name='shadesupspendgems'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
		}else{
			if ($gemsspend > $gemsleft){
			output("`QBeing honest, Tera only takes the `^%s `%gems`Q that you need to pay for the upgrade.`n",$gemsleft);
			$gemsspend = $gemsleft;
		}
			if ($gemsspend > $session['user']['gems']) {
				output("`QYou don't have that many!!");
				if ($session['user']['gems']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
			}elseif ($gemsspend <=0) {		
				output("`QWhat are you trying to do?");		
				if ($session['user']['gems']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
			}else{
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gemsspend);
debuglog("spent $gemsspend gems on upgrading Mausoleum.");
				$gemsleft= legacy_num($gemsleft) - legacy_num($gemsspend);
				legacy_set_module_pref("upgradegemsleft",$gemsleft);
				output("`QYou have spent `^%s `%%s `Qon your Upgrade.`n",$gemsspend,legacy_translate_inline($gemsspend>1?"gems":"gem"));
				if ($gemsleft>0){
					output("`QYou need to spend `^%s `Qmore`% %s`Q.`n",$gemsleft,legacy_translate_inline($gemsleft>1?"gems":"gem"));
					if ($session['user']['gems']>0) legacy_addnav("Spend More Gems","runmodule.php?module=mausoleums&op=shadesupgradespendgems");
				}else{
					output("`QCongratulations! You don't need to spend anymore `%gems`Q on the upgrade.");
				}
			}
		}
		if (legacy_get_module_pref("upgradefavorsleft")>0 && $session['user']['deathpower']>0) legacy_addnav("Spend Favor","runmodule.php?module=mausoleums&op=shadesupgradespendfavors");
		legacy_addnav("Tera's Office","runmodule.php?module=mausoleums&op=shadesoffice");
		if (legacy_get_module_pref("upgradegemsleft") >0 || legacy_get_module_pref("upgradefavorsleft")>0)legacy_addnav("Return to Shades","shades.php");
	} elseif($op == "shadesbuildupgrade"){
		$turnsleft = legacy_get_module_pref("upgradeturnsleft");	
		$spend = legacy_translate_inline("Spend");
		$turnsspend = abs((int)httppost('shadesbuildupgrade'));
		if ($turnsspend ==""){
			output("`QYou need to spend `^%s `\$%s`Q to complete this upgrade.`n`n",$turnsleft,legacy_translate_inline($turnsleft>1?"torments":"torment"));
			output("`QHow many `\$torments`Q would you like to spend?`n");
			output("<form action='runmodule.php?module=mausoleums&op=shadesbuildupgrade' method='POST'><input id='input' name='shadesbuildupgrade'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=mausoleums&op=shadesbuildupgrade");
		}else{
			if ($turnsspend > $turnsleft){
			output("`QAfter spending time equivalent to `^%s `\$torments`Q you realize you have finished building the upgrade.`n",$turnsleft);				
			$turnsspend = $turnsleft;
		}
			if ($turnsspend > $session['user']['gravefights']) {
				output("`QYou don't have that much!!");
				if ($session['user']['gravefights']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesbuildupgrade");
			}elseif ($turnsspend <=0) {		
				output("`QWhat are you trying to do?");		
				if ($session['user']['gravefights']>0) legacy_addnav("Try Again","runmodule.php?module=mausoleums&op=shadesbuildupgrade");
			}else{		
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($turnsspend);
debuglog("spent $turnspend torments on upgrading Mausoleum.");
				$turnsleft= legacy_num($turnsleft) - legacy_num($turnsspend);
				legacy_set_module_pref("upgradeturnsleft",$turnsleft);
				output("`QYou have spent `^%s `\$%s`Q on your Upgrade.`n`n",$turnsspend,legacy_translate_inline($turnsspend>1?"torments":"torment"));
				if ($turnsleft !=0){
					output("`QYou need to spend `^%s`Q more `\$%s`Q.`n",$turnsleft,legacy_translate_inline($turnsleft>1?"torments":"torment"));
					if ($session['user']['gravefights']>0) legacy_addnav("Spend More Torments","runmodule.php?module=mausoleums&op=shadesbuildupgrade");
					legacy_addnav("Tera's Office","runmodule.php?module=mausoleums&op=shadesoffice");
				}else{
					output("`QWell...well...you have completed building your upgrade!!  Congratulations!!");
debuglog("successfully upgraded Mausoleum.");
					legacy_addnav("Complete Upgrade","runmodule.php?module=mausoleums&op=shadesbuiltupgrade");
					legacy_blocknav("shades.php");
				}
			}
		}
		legacy_addnav("Return to Shades","shades.php");
	} elseif($op="shadesbuiltupgrade"){
		$size = legacy_get_module_pref("currentsize");
		$nextsize = (legacy_num($size) +1);
		legacy_set_module_pref("currentsize",$nextsize);
		legacy_set_module_pref("upgradeinprogress",0);
		legacy_set_module_pref("buildingupgrade",0);
        $size=legacy_get_module_pref("currentsize");
        if (legacy_num($size) * 0.25 == ceil(legacy_num($size) *0.25)){
	        legacy_increment_module_pref("upgradetrans",1);
        }
        output("`QYou now have a `^size %s `QMausoleum!!`n",$size);
        $deathupgrade = legacy_get_module_setting("deathpowerupgrade");
        $fightupgrade = legacy_get_module_setting("fightupgrade");
        legacy_increment_module_pref("upgradedeathpower",$deathupgrade);
        legacy_increment_module_pref("upgradegravefights",$fightupgrade);
        $favorhold = (legacy_num(legacy_get_module_setting("basedeathpower")) + legacy_num(legacy_get_module_pref("upgradedeathpower")));
        $fighthold = (legacy_num(legacy_get_module_setting("basefights")) + legacy_num(legacy_get_module_pref("upgradegravefights")));
        $trantotal = (legacy_num(legacy_get_module_setting("basetrans")) + legacy_num(legacy_get_module_pref("upgradetrans")));
		if (legacy_get_module_setting("boolgravefights")==0){       
        output("`QYour Mausoleum is now capabale of holding `^%s `\$Favors`Q.`n",$favorhold);       
    }else{
        output("`QYour Mausoleum is now capabale of holding `^%s `\$Favors`Q and `^%s `\$Torments`Q.`n",$favorhold,$fighthold);
    }
        $toggle = legacy_get_module_setting("togglereset");
        if ($toggle == 0){
	        output("`QYou may make %s transactions per day.",$trantotal);
        }elseif ($toggle == 1){
	        output("`QYou may make %s transactions per system newday.",$trantotal);
        }else{
	        output("`QYou may make %s transactions per `@dragonkill.",$trantotal);
        }
		legacy_addnav("Tera's Office","runmodule.php?module=mausoleums&op=shadesoffice");
		legacy_addnav("Return to Shades","shades.php");
	}
	page_footer(); 
}
?>