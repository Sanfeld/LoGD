<?php
function monuments_getmoduleinfo(){
	$info = array(
		"name"=>"Monuments",
		"version"=>"2.0",
		"author"=>"Iori - Favor Bank, Adapted for Valhalla by `%K`!alisiin, Debugging by DaveS",
		"category"=>"Not Releasable",
		"download"=>"Not Released Publicly",
	);
	return $info;
}
function monuments_install() {
	module_addhook("ancienthall");
        module_addhook("village");
	return true;
}
function monuments_uninstall(){
	return true;
}
function monuments_dohook($hookname,$args) {
	global $session;
	switch($hookname) {
		case "ancienthall":
			$favor = $session['user']['deathpower'];
			$favorcost = legacy_get_module_setting("costdeathpower","mausoleums");
if (legacy_get_module_pref("bought","mausoleums") == 0 && $favor < $favorcost) {
                                legacy_addnav("Explore");
				legacy_addnav("`#Buy a Monument `^($favorcost favors)`0","");
}else{}
if (legacy_get_module_pref("bought","mausoleums") == 0 && $favor >= $favorcost) {
                                legacy_addnav("Explore");
				legacy_addnav("`#Buy a Monument `^($favorcost favors)`0","runmodule.php?module=monuments&op=valbuy");
			} elseif (legacy_get_module_pref("bought","mausoleums") == 1 && legacy_get_module_pref("built","mausoleums") == 0) {
                                legacy_addnav("Explore");
				legacy_addnav("`#Build your Monument`0","runmodule.php?module=monuments&op=valbuild");
			}
		
			if (legacy_get_module_pref("bought","mausoleums") && legacy_get_module_pref("built","mausoleums")) {
                                legacy_addnav("Explore");
				legacy_addnav("`#Frigga's Office`0","runmodule.php?module=monuments&op=valoffice");
			}
			if (legacy_get_module_pref("bought","mausoleums") && legacy_get_module_pref("built","mausoleums")) {
				require_once("lib/names.php");
				$name = get_player_basename();
				$name2 = $name . "'s `#Monument`0";
				legacy_addnav("Explore");
				legacy_addnav("$name2","runmodule.php?module=monuments&op=valenter");
			}
			break;
			case "village":
			$favor = $session['user']['deathpower'];
			      if ($session['user']['location'] == "Xanterra"){
				      if (legacy_get_module_pref ("built","mausoleums") && legacy_get_module_pref ("alignment","alignment") >= legacy_get_module_setting("howgood","valhalla")) {
                        tlschema($args['schemas']['marketnav']);
						legacy_addnav($args['marketnav']);
						tlschema();
							require_once("lib/names.php");
							$name = get_player_basename();
							$name2 = $name . "'s `#Monument";						
							legacy_addnav("`b$name2`b","runmodule.php?module=monuments&op=vlgenter");						
				}
					  if (legacy_get_module_pref ("built","mausoleums") && legacy_get_module_pref ("alignment","alignment") < legacy_get_module_setting("howgood","valhalla")) {
	                        tlschema($args['schemas']['marketnav']);
						legacy_addnav($args['marketnav']);
						tlschema();
							require_once("lib/names.php");
							$name = get_player_basename();
							$name2 = $name . "'s `\$Mausoleum`0";						
							legacy_addnav("$name2","runmodule.php?module=monuments&op=mausenter");
						}
			}
			break;
	}
	return $args;
}
function monuments_run(){
	global $session;
	page_header("Monuments");
    $op=httpget("op");
if ($op == "vlgenter") {
		$size = legacy_get_module_pref("currentsize","mausoleums");
		if($size <=5){
			output("`#You enter your drab `^Size %s`# stone Monument.`n`n",$size);
		}elseif($size >=6 && $size <=10){
			output("`#You enter your `^Size %s`# Monument.`n`n",$size);
		}elseif($size >=11 && $size <=15){
			output("`#You enter your stately `^Size %s`# Monument.`n`n",$size);
		}elseif($size >=16 && $size <=19){
			output("`#You enter your magnificent `^Size %s`# Monument.`n`n",$size);
		}elseif($size == 20){
			output("`#You enter your `^`bSize 20`b `#Monument.  This truly is a work to honor `&Odin`#!!`n`n");
		}
		$allowedtrans = legacy_num(legacy_get_module_pref("upgradetrans","mausoleums")) + legacy_num(legacy_get_module_setting("basetrans","mausoleums"));
		$timestrans = legacy_get_module_pref("timestrans","mausoleums");
		$transleft = legacy_num($allowedtrans) - legacy_num($timestrans);
		$cycle = legacy_get_module_setting("togglereset","mausoleums");
		$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");	
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));	
		if (legacy_get_module_setting("boolgravefights","mausoleums")==0){
			output("`#Your Monument is capable of storing a total of `^%s `@Favors`#.`n",$favorlimit);
			output("`#Currently, you have `^%s `@Favors`# stored here.`n`n",$favorinbank,$tormentsinbank);
		}else{
			$tormentsinbank = legacy_get_module_pref("storegravefights","mausoleums");
			$tormentslimit = legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums")) + legacy_num(legacy_get_module_setting("basefights","mausoleums"));	
			output("`#Your Monument is capable of storing a total of `^%s `@Favors`# and `^%s `@Bragging Turns`#.`n",$favorlimit,$tormentslimit);
			output("`#Currently, you have `^%s `@Favors`# and `^%s `@Bragging Turns`# stored here.`n`n",$favorinbank,$tormentsinbank);
			
		}	
		if($cycle == 0){
			output("`#You have `^%s `@transactions`# remaining to you today.`n`n",$transleft);
		}elseif($cycle == 1){
			output("`#You have `^%s `@transactions`# remaining to you this system newday.`n`n",$transleft);
		}else{
			output("`#You have `^%s `@transactions`# remaining to you this `@dragonkill`#.`n`n",$transleft);
			
			$grvfght = $session['user']['gravefights'];
			output("`#You have `^%s `#bragging turns`# available to deposit`#.`n`n",$grvfght);
			
			if ($grvfght == 0) {
			legacy_blocknav("runmodule.php?module=monuments&op=valtormentsdeposit");
			} else {}
		}
		if ($allowedtrans > legacy_get_module_pref("timestrans","mausoleums")) {
			if ($favorinbank < $favorlimit) {
				legacy_addnav("Deposit Favors","runmodule.php?module=monuments&op=vlgfavordeposit");
			}
			if ($favorinbank > 0) {
				legacy_addnav("Withdraw Favors","runmodule.php?module=monuments&op=vlgfavorwithdraw");
			}
			
		if (legacy_get_module_setting("boolgravefights","mausoleums")) {
			if ($tormentsinbank < $tormentslimit) {
				legacy_addnav("Deposit Bragging Turns","runmodule.php?module=monuments&op=valtormentsdeposit");
				}
			if ($tormentsinbank > 0) {
				legacy_addnav("Withdraw Bragging Turns","runmodule.php?module=monuments&op=valtormentswithdraw");
				}
			}
			
			
			
		} else {
			$toggle = legacy_get_module_setting("togglereset","mausoleums");
			if (!$toggle) {
				output("`#`nYou cannot make any more transactions until the next time you visit Valhalla.");
			} elseif ($toggle == 1) {
				output("`#`nYou cannot make any more transactions until tomorrow.");
			} else {
				output("`#`nYou cannot make any more transactions until you `@slay the Dragon.");
			}
		}
		villagenav();
	}elseif ($op == "vlgfavordeposit") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
                $favor = $session['user']['deathpower'];
                $maxcap = legacy_num($favorlimit) - legacy_num($storedfavor);
if($maxcap < $maxfavortrans){
$maxfavortrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=vlgfavordepositfinish' method='POST'>");
		output("`#You currently have `^%s `@favor`# available.`n",$favor);
		output("`#How much favor would you like to deposit?`n");
		output("`#You curently have `^%s `@favor`# stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`#Your Monument is capable of storing a total of `^%s `@Favors`#.`n",$favorlimit);		
		output("`#You may store up to `^%s `@favor`# per transaction.`n",$maxfavortrans);
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='favordep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=monuments&op=vlgfavordepositfinish");
		villagenav();
	}elseif($op == "vlgfavordepositfinish") {
		$favordep = abs((int)httppost('favordep'));
		if ($favordep <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ((legacy_num($favordep) + legacy_num($favorinbank)) > (legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums")))) {
				output("`#Your Monument can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavordeposit");
			} elseif ($favordep <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavordeposit");
			} elseif ($favordep > $session['user']['deathpower']) {
				output("`#You don't have that much favor!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavordeposit");
			} else {
				debuglog("deposited " . $favordep . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) + legacy_num($favordep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favordep);
				output("`#Deposited `^%s `@favors`# into your Monument.`n Now you have `^%s `@favors`# stored.",$favordep, abs($favorinbank));
				villagenav();
			}
		} else {
			output("`#You can only deposit a maximum of `^%s `@favor`# each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavordeposit");
		}
	}elseif ($op == "vlgfavorwithdraw") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
if ($storedfavor < $maxfavortrans){
$maxfavortrans = $storedfavor;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=vlgfavorwithdrawfinish' method='POST'>");
		output("`#How much favor would you like to withdraw?`n");
		output("`#You curently have `^%s `@favor`# stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`#You may withdraw up to `^%s `@favor`# per transaction.`n",$maxfavortrans);		
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='favorwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=monuments&op=vlgfavorwithdrawfinish");
		villagenav();
	} elseif($op == "vlgfavorwithdrawfinish") {
		$favorwd = abs((int)httppost('favorwd'));
		if ($favorwd <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ($favorwd > $favorinbank) {
				output("`#You can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavorwithdraw");
			} elseif ($favorwd <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavorwithdraw");
			} else {
				debuglog("withdrew " . $favorwd . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) - legacy_num($favorwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favorwd);
				output("`#Withdrew `^%s `@favor`# from your Monument.`n Now you have `^%s `@favors`# stored.",$favorwd, abs($favorinbank));
				legacy_addnav("Return to Xanterra");
				villagenav();
			}
		} else {
			output("`#You can only withdraw a maximum of `^%s `@favor`# each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=vlgfavorwithdraw");
		}
	}elseif ($op == "mausenter") {
		$size = legacy_get_module_pref("currentsize","mausoleums");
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
		$allowedtrans = legacy_num(legacy_get_module_pref("upgradetrans","mausoleums")) + legacy_num(legacy_get_module_setting("basetrans","mausoleums"));
		$timestrans = legacy_get_module_pref("timestrans","mausoleums");
		$transleft = legacy_num($allowedtrans) - legacy_num($timestrans);
		$cycle = legacy_get_module_setting("togglereset","mausoleums");
		$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");	
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));	
		if (legacy_get_module_setting("boolgravefights","mausoleums")==0){
			output("`QYour Mausoleum is capable of storing a total of `^%s `\$Favors`Q.`n",$favorlimit);
			output("`QCurrently, you have `^%s `\$Favors`Q stored here.`n`n",$favorinbank,$tormentsinbank);
		}else{
			$tormentsinbank = legacy_get_module_pref("storegravefights","mausoleums");
			$tormentslimit = legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums")) + legacy_num(legacy_get_module_setting("basefights","mausoleums"));	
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
		if ($allowedtrans > legacy_get_module_pref("timestrans","mausoleums")) {
			if ($favorinbank < $favorlimit) {
				legacy_addnav("Deposit Favors","runmodule.php?module=monuments&op=mausfavordeposit");
			}
			if ($favorinbank > 0) {
				legacy_addnav("Withdraw Favors","runmodule.php?module=monuments&op=mausfavorwithdraw");
			}
			

			

					if (legacy_get_module_setting("boolgravefights","mausoleums")) {
			if ($tormentsinbank < $tormentslimit) {
				legacy_addnav("Deposit Torments","runmodule.php?module=mausoleums&op=shadestormentsdeposit");
				}
			if ($tormentsinbank > 0) {
				legacy_addnav("Withdraw Torments","runmodule.php?module=mausoleums&op=shadestormentswithdraw");
				}
			}

			
			
			
			
		} else {
			$toggle = legacy_get_module_setting("togglereset","mausoleums");
			if (!$toggle) {
				output("`Q`nYou cannot make any more transactions until the next time you visit the underworld.");
			} elseif ($toggle == 1) {
				output("`Q`nYou cannot make any more transactions until tomorrow.");
			} else {
				output("`Q`nYou cannot make any more transactions until you `@slay the Dragon.");
			}
		}
		villagenav();
	}elseif ($op == "mausfavordeposit") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
                $maxcap = legacy_num($favorlimit) - legacy_num($storedfavor);
if($maxcap < $maxfavortrans){
$maxfavortrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=mausfavordepositfinish' method='POST'>");
		output("`QHow much favor would you like to deposit?`n");
		output("`QYou curently have `^%s `\$favor`Q stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`QYour Mausoleum is capable of storing a total of `^%s `\$Favors`Q.`n",$favorlimit);		
		output("`QYou may store up to `^%s `\$favor`Q per transaction.`n",$maxfavortrans);
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='favordep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=monuments&op=mausfavordepositfinish");
		villagenav();
	}elseif($op == "mausfavordepositfinish") {
		$favordep = abs((int)httppost('favordep'));
		if ($favordep <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ((legacy_num($favordep) + legacy_num($favorinbank)) > (legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums")))) {
				output("`QYour Mausoleum can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavordeposit");
			} elseif ($favordep <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavordeposit");
			} elseif ($favordep > $session['user']['deathpower']) {
				output("`QYou don't have that much favor!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavordeposit");
			} else {
				debuglog("deposited " . $favordep . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) + legacy_num($favordep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favordep);
				output("`QDeposited `^%s `\$favors`Q into your Mausoleum.`n Now you have `^%s `\$favors`Q stored.",$favordep, abs($favorinbank));
				villagenav();
			}
		} else {
			output("`QYou can only deposit a maximum of `^%s `\$favor`Q each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavordeposit");
		}
	}elseif ($op == "mausfavorwithdraw") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
if ($storedfavor < $maxfavortrans){
$maxfavortrans = $storedfavor;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=mausfavorwithdrawfinish' method='POST'>");
		output("`QHow much favor would you like to withdraw?`n");
		output("`QYou curently have `^%s `\$favor`Q stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`QYou may withdraw up to `^%s `\$favor`Q per transaction.`n",$maxfavortrans);		
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='favorwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=monuments&op=mausfavorwithdrawfinish");
		villagenav();
	} elseif($op == "mausfavorwithdrawfinish") {
		$favorwd = abs((int)httppost('favorwd'));
		if ($favorwd <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ($favorwd > $favorinbank) {
				output("`QYou can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavorwithdraw");
			} elseif ($favorwd <= 0) {
				output("`QWhat are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavorwithdraw");
			} else {
				debuglog("withdrew " . $favorwd . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) - legacy_num($favorwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favorwd);
				output("`QWithdrew `^%s `\$favor`Q from your Mausoleum.`n Now you have `^%s `\$favors`Q stored.",$favorwd, abs($favorinbank));
				legacy_addnav("Return to Xanterra");
				villagenav();
			}
		} else {
			output("`QYou can only withdraw a maximum of `^%s `\$favor`Q each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=mausfavorwithdraw");
		}
	}elseif ($op == "valbuy") {
		$favorcost = legacy_get_module_setting("costdeathpower","mausoleums");
		output("`c`#Buy a Monument`c`n");
		output("`#A fierce-looking, yet beautiful woman greets you as you walk into the building.`n`n");
		output("`#`n\"Ah, hello there, noble warrior!! My name is Frigga. The very fact that you could find me at all tells me that you are, indeed, a warrior of great strength and nobility.  Would you like to buy one of our specially designed Monuments to commemorate your noble deeds?\"`n`n");
		output("`#Quickly, she places all but one scroll on the ground, and unfurls what could only be called the blueprint to a little box.`n`n");
		output("`#\"A start to commemorating great and noble deeds, is it not?\", she says in a sing-song voice. You tend to disagree, but nod slightly anyway, wishing to hear more.`n`n");
		output("`#Frigga continues, \"Well, you see, for a limited time, this majestic Monument could be yours, for the paltry cost of `^%s `@favors`#!\"`n`n",$favorcost);
		output("`#\"What's more, I'll even arrange to have your name engraved on it!\", she says, with a knowing smirk that tells you she knows exactly what you're thinking.`n`n");
		output("`#In the fields behind Frigga, you see rows upon rows of boxes that look exactly like the one on the scroll.`n`n");
		output("`#Sensing the gaze of your ethereal eyes, Frigga comments, \"Ah, I see you have noticed that there are many noble warriors. All come to me to obtain a place their wandering souls might call home. The more successful ones upgrade their Monuments to look even more impressive.\"`n`n");
		output("`#`nSomething clicks in your transient brain, and you feel you might be able to impress Odin if you acquired a decent Monument. With that thought in mind, you make your decision...");
		legacy_addnav("I will buy it!","runmodule.php?module=monuments&op=valbought");
		legacy_addnav("Get away from me, swindler!","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valbought") {
		legacy_set_module_pref("bought",1,"mausoleums");
		legacy_set_module_pref("turnsleft",legacy_get_module_setting("costgravefights","mausoleums"),"mausoleums");
		$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num(legacy_num(legacy_get_module_setting("costdeathpower","mausoleums")));
		output("`#Frigga congratulates you on purchasing your very personal Monument.`n`n");
		output("`#A group of Valkyries soon appear, hauling blocks of stones. They set them down at your feet, in front of you.`n`n");
		output("`#\"Here's all the materials. You can construct your Monument right here!\"`n Frigga points to a spot a couple of metres away.`n`n");
		output("`#A truly noble warrior, such as yourself, would not allow another to build their Monument for them!  Time to get to work!");
debuglog("spent $favorspend buying a Monument.");
		legacy_addnav("Build your Monument","runmodule.php?module=monuments&op=valbuild");
		legacy_addnav("Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valbuild") {
		$turns = legacy_get_module_setting("costgravefights","mausoleums");
		$turnsleft = legacy_get_module_pref("turnsleft","mausoleums");
		output("`#You know that if you spend time constructing the Monument, you won't be able to brag as much today. You estimate that it is going to take energy equivalent to `^%s `@bragging turns`# to finish this.`n`n",$turnsleft);
		output("`#How hard do you want to work today?`n");
		output("`#You have `^%s `@bragging turns`# to go before finishing your Monument.`n",$turnsleft);
		output("`#You can spend up to `^%s `@bragging turns`# today.",$session['user']['gravefights']);
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=valbuilding' method='POST'>");
		legacy_rawoutput("<input name='build' width='5' maxlength='2'>");
		legacy_rawoutput("<input type='submit' class='button' value='build'>");
		legacy_rawoutput("</form>");
		legacy_addnav("","runmodule.php?module=monuments&op=valbuilding");
		legacy_addnav("Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valbuilding") {
		$build = abs((int)(httppost('build')));
		$turnsleft = legacy_get_module_pref("turnsleft","mausoleums");
		if ($session['user']['gravefights'] <= 0) { 
			output("`#Sadly, you do not feel like working anymore today.");
		} elseif ($build > $turnsleft) {
			output("`#You do not need to work that much!");
			legacy_addnav("Build your Monument","runmodule.php?module=monuments&op=valbuild");
		} elseif ($build > $session['user']['gravefights']) {
			output("`#You cannot work that much!");
			legacy_addnav("Build your Monument","runmodule.php?module=monuments&op=valbuild");
		} elseif ($build < $turnsleft) {
 			legacy_set_module_pref("turnsleft",legacy_num(legacy_get_module_pref("turnsleft","mausoleums")) - legacy_num($build), "mausoleums");			
			$turnsleft = legacy_get_module_pref("turnsleft","mausoleums");
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($build);
			output("`#Good work! Looks like you only need to spend another `^%s `@bragging turns`# to finish your Monument!",$turnsleft);
debuglog("spent $build bragging turns building a Monument.");
			if ($session['user']['gravefights'] > 0) {
				legacy_addnav("Continue building your Monument","runmodule.php?module=monuments&op=valbuild");
			}
		} elseif ($build == $turnsleft) {
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($build);
			output("`#SUCCESS! After toiling for what seems like forever, you finally manage to complete your Monument.`n`n");
debuglog("successfully built a Monument.");
			output("`#You stand back and admire your handiwork, but honestly, it looks quite plain.`n At this moment, Frigga strides towards you.`n`n");
			if (legacy_get_module_setting("boolgravefights","mausoleums") == 1) {
				output("`#\"Well, well, looks like you finally did it. Did you know, apart from being able to rest here, you can also store a little of your `@favors `#and `@bragging turns`#?\"`n`n");
			} else {
				output("`#\"Well, well, looks like you finally did it. Did you know, apart from being able to rest here, you can also store a little of your `@favors`#?\"`n`n");
			}
			output("`#\"If at any time you feel you would like to upgrade your Monument, feel free to contact me at my office.\"`n`n");
			output("`#You mull over Frigga's words and decide that afterall, it was a good deal.");
			legacy_addnav("To your Monument","runmodule.php?module=monuments&op=valenter");
			legacy_set_module_pref("turnsleft",0,"mausoleums");
			legacy_set_module_pref("built",1,"mausoleums");
			legacy_set_module_pref("currentsize",1,"mausoleums");
		}
		legacy_addnav("Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valenter") {
		$size = legacy_get_module_pref("currentsize","mausoleums");
		if($size <=5){
			output("`#You enter your drab `^Size %s`# stone Monument.`n`n",$size);
		}elseif($size >=6 && $size <=10){
			output("`#You enter your `^Size %s`# Monument.`n`n",$size);
		}elseif($size >=11 && $size <=15){
			output("`#You enter your stately `^Size %s`# Monument.`n`n",$size);
		}elseif($size >=16 && $size <=19){
			output("`#You enter your magnificent `^Size %s`# Monument.`n`n",$size);
		}elseif($size == 20){
			output("`#You enter your `^`bSize 20`b `#Monument.  This truly is a work to honor `&Odin`#!!`n`n");
		}
		$allowedtrans = legacy_num(legacy_get_module_pref("upgradetrans","mausoleums")) + legacy_num(legacy_get_module_setting("basetrans","mausoleums"));
		$timestrans = legacy_get_module_pref("timestrans","mausoleums");
		$transleft = legacy_num($allowedtrans) - legacy_num($timestrans);
		$cycle = legacy_get_module_setting("togglereset","mausoleums");
		$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");	
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));	
		if (legacy_get_module_setting("boolgravefights","mausoleums")==0){
			output("`#Your Monument is capable of storing a total of `^%s `@Favors`#.`n",$favorlimit);
			output("`#Currently, you have `^%s `@Favors`# stored here.`n`n",$favorinbank,$tormentsinbank);
		}else{
			$tormentsinbank = legacy_get_module_pref("storegravefights","mausoleums");
			$tormentslimit = legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums")) + legacy_num(legacy_get_module_setting("basefights","mausoleums"));	
			output("`#Your Monument is capable of storing a total of `^%s `@Favors`# and `^%s `@Bragging Turns`#.`n",$favorlimit,$tormentslimit);
			output("`#Currently, you have `^%s `@Favors`# and `^%s `@Bragging Turns`# stored here.`n`n",$favorinbank,$tormentsinbank);
		}	
		if($cycle == 0){
			output("`#You have `^%s `@transactions`# remaining to you today.`n`n",$transleft);
		}elseif($cycle == 1){
			output("`#You have `^%s `@transactions`# remaining to you this system newday.`n`n",$transleft);
		}else{
			output("`#You have `^%s `@transactions`# remaining to you this `@dragonkill`#.`n`n",$transleft);
		}
		if ($allowedtrans > legacy_get_module_pref("timestrans","mausoleums")) {
			if ($favorinbank < $favorlimit) {
				legacy_addnav("Deposit Favors","runmodule.php?module=monuments&op=valfavordeposit");
			}
			if ($favorinbank > 0) {
				legacy_addnav("Withdraw Favors","runmodule.php?module=monuments&op=valfavorwithdraw");
			}
			if (legacy_get_module_setting("boolgravefights","mausoleums")) {
				if ($tormentsinbank < $tormentslimit) {
					legacy_addnav("Deposit Bragging Turns","runmodule.php?module=monuments&op=valtormentsdeposit");
				}
				if ($tormentsinbank > 0) {
					legacy_addnav("Withdraw Bragging Turns","runmodule.php?module=monuments&op=valtormentswithdraw");
				}
			}
		} else {
			$toggle = legacy_get_module_setting("togglereset","mausoleums");
			if (!$toggle) {
				output("`#`nYou cannot make any more transactions until the next time you visit Valhalla.");
			} elseif ($toggle == 1) {
				output("`#`nYou cannot make any more transactions until tomorrow.");
			} else {
				output("`#`nYou cannot make any more transactions until you `@slay the Dragon.");
			}
		}
		$grvfght = $session['user']['gravefights'];
		output ("`#You have `^%s `#bragging turns available to deposit.",$grvfght);
		if ($grvfght == 0) {
		legacy_blocknav("runmodule.php?module=monuments&op=valtormentsdeposit");
		} else {}
		if ($session['user']['alive']){
		legacy_blocknav("runmodule.php?module=valhalla&location=ancienthall");
		villagenav();
		} else {}
		legacy_addnav("Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valfavordeposit") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
		$favorlimit = legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums"));
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
                $maxcap = legacy_num($favorlimit) - legacy_num($storedfavor);
                $favor = $session['user']['deathpower'];
if($maxcap < $maxfavortrans){
$maxfavortrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=valfavordepositfinish' method='POST'>");
		output("`#You currently have `^%s `@favor`# available.`n",$favor);
		output("`#How much favor would you like to deposit?`n");
		output("`#You curently have `^%s `@favor`# stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`#Your Monument is capable of storing a total of `^%s `@Favors`#.`n",$favorlimit);		
		output("`#You may store up to `^%s `@favor`# per transaction.`n",$maxfavortrans);
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='favordep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=monuments&op=valfavordepositfinish");
		legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
	}elseif($op == "valfavordepositfinish") {
		$favordep = abs((int)httppost('favordep'));
		if ($favordep <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ((legacy_num($favordep) + legacy_num($favorinbank)) > (legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")) + legacy_num(legacy_get_module_setting("basedeathpower","mausoleums")))) {
				output("`#Your Monument can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valfavordeposit");
			} elseif ($favordep <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valfavordeposit");
			} elseif ($favordep > $session['user']['deathpower']) {
				output("`#You don't have that much favor!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valfavordeposit");
			} else {
				debuglog("deposited " . $favordep . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) + legacy_num($favordep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favordep);
				output("`#Deposited `^%s `@favors`# into your Monument.`n Now you have `^%s `@favors`# stored.",$favordep, abs($favorinbank));
				legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
			}
		} else {
			output("`#You can only deposit a maximum of `^%s `@favor`# each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=valfavordeposit");
		}
	} elseif ($op == "valfavorwithdraw") {
		$maxfavortrans = legacy_get_module_setting("maxtrans","mausoleums");
                $storedfavor = legacy_get_module_pref("storedeathpower","mausoleums");
if ($storedfavor < $maxfavortrans){
$maxfavortrans = $storedfavor;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=valfavorwithdrawfinish' method='POST'>");
		output("`#How much favor would you like to withdraw?`n");
		output("`#You curently have `^%s `@favor`# stored.`n",legacy_get_module_pref("storedeathpower","mausoleums"));
		output("`#You may withdraw up to `^%s `@favor`# per transaction.`n",$maxfavortrans);		
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='favorwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=monuments&op=valfavorwithdrawfinish");
		legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
	} elseif($op == "valfavorwithdrawfinish") {
		$favorwd = abs((int)httppost('favorwd'));
		if ($favorwd <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$favorinbank = legacy_get_module_pref("storedeathpower","mausoleums");
			if ($favorwd > $favorinbank) {
				output("`#You can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valfavorwithdraw");
			} elseif ($favorwd <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valfavorwithdraw");
			} else {
				debuglog("withdrew " . $favorwd . " favors in the favor bank");
				$favorinbank= legacy_num($favorinbank) - legacy_num($favorwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storedeathpower",$favorinbank,"mausoleums");
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favorwd);
				output("`#Withdrew `^%s `@favor`# from your Monument.`n Now you have `^%s `@favors`# stored.",$favorwd, abs($favorinbank));
				legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
			}
		} else {
			output("`#You can only withdraw a maximum of `^%s `@favor`# each time!",legacy_get_module_setting("maxtrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=valfavorwithdraw");
		}
	} elseif ($op == "valtormentsdeposit") {
		$fightlimit=legacy_num(legacy_get_module_setting("basefights","mausoleums")) + legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums"));
		$maxfighttrans=legacy_get_module_setting("maxfighttrans","mausoleums");
                $storedfights = legacy_get_module_pref("storegravefights","mausoleums");
                $maxcap = legacy_num($fightlimit) - legacy_num($storedfights);
if ($maxcap < $maxfighttrans){
                $maxfighttrans = $maxcap;
}else{}
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=valtormentdepositfinish' method='POST'>");
		output("`#How many `@bragging turns`# would you like to deposit?`n");
		output("`#You curently have `^%s `@bragging turns`# stored.`n",legacy_get_module_pref("storegravefights","mausoleums"));
		output("`#Your Monument is capable of storing a total of `^%s `@Bragging Turns`#.`n",$fightlimit);		
		output("`#You may store up to `^%s `@bragging turns`# per transaction.`n",$maxfighttrans);		
		output("`^Store how much?");
		$store = legacy_translate_inline("Store");
		legacy_rawoutput(" <input id='input' name='tormentdep' width=5 > <input type='submit' class='button' value='$store'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=monuments&op=valtormentdepositfinish");
		legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
	}elseif($op == "valtormentdepositfinish") {
		$tormentdep = abs((int)httppost('tormentdep'));
		if ($tormentdep <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$tormentsinbank = legacy_get_module_pref("storegravefights","mausoleums");
			if ((legacy_num($tormentdep) + legacy_num($tormentsinbank)) > (legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums")) + legacy_num(legacy_get_module_setting("basefights","mausoleums")))) {
				output("`#Your Monument can't hold that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentsdeposit");
			} elseif ($tormentdep <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentsdeposit");
			} elseif ($tormentdep > $session['user']['gravefights']) {
				output("`#You don't have that many bragging turns!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentsdeposit");
			} else {
				debuglog("deposited " . $tormentdep . " bragging turns in the Monument");
				$tormentsinbank= legacy_num($tormentsinbank) + legacy_num($tormentdep);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storegravefights",$tormentsinbank,"mausoleums");
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($tormentdep);
				output("`#Deposited `^%s `@bragging turns`# into your Monument.`n Now you have `^%s `@bragging turns`# stored.",$tormentdep, abs($tormentsinbank));
				legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
			}
		} else {
			output("`#You can only deposit a maximum of `^%s `@bragging turns`# each time!",legacy_get_module_setting("maxfighttrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentsdeposit");
		}
	} elseif ($op == "valtormentswithdraw") {
		$maxfighttrans=legacy_get_module_setting("maxfighttrans","mausoleums");
                $storedfights = legacy_get_module_pref("storegravefights","mausoleums");
if ($storedfights < $maxfighttrans){
$maxfighttrans = $storedfights;
}else{}
		$withdraw = legacy_translate_inline("Withdraw");
		legacy_rawoutput("<form action='runmodule.php?module=monuments&op=valtormentwithdrawfinish' method='POST'>");
		output("`#How many `@bragging turns`# would you like to withdraw?`n");
		output("`#You currently have `^%s `@bragging turns`# stored.`n",legacy_get_module_pref("storegravefights","mausoleums"));
		output("`#You may withdraw up to `^%s `@bragging turns`# per transaction.`n",$maxfighttrans);	
		output("`^Withdraw how much?");
		legacy_rawoutput("<input id='input' name='tormentwd' width=5 > <input type='submit' class='button' value='$withdraw'>");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=monuments&op=valtormentwithdrawfinish");
		legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
	} elseif($op == "valtormentwithdrawfinish") {
		$tormentwd = abs((int)httppost('tormentwd'));
		if ($tormentwd <= legacy_get_module_setting("maxtrans","mausoleums")) {
			$tormentsinbank = legacy_get_module_pref("storegravefights","mausoleums");
			if ($tormentwd > $tormentsinbank) {
				output("`#You can't withdraw that much!");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentwithdraw");
			} elseif ($tormentwd <= 0) {
				output("`#What are you trying to do?");
				legacy_addnav("Return","runmodule.php?module=monuments&op=valtormentswithdraw");
			} else {
				debuglog("withdrew " . $tormentwd . " bragging turns in the Monument");
				$tormentsinbank= legacy_num($tormentsinbank) - legacy_num($tormentwd);
				legacy_set_module_pref("timestrans",legacy_num(legacy_get_module_pref("timestrans","mausoleums"))+1,"mausoleums");
				legacy_set_module_pref("storegravefights",$tormentsinbank,"mausoleums");
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) + legacy_num($tormentwd);
				output("`#Withdrew `^%s `@bragging turns`# from your Monument.`n Now you have `^%s `@bragging turns`# stored.",$tormentwd, abs($tormentsinbank));
				legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
			}
		} else {
			output("`#You can only withdraw a maximum of `^%s `@bragging turns`# each time!",legacy_get_module_setting("maxfighttrans","mausoleums"));
			legacy_addnav("Return","runmodule.php?module=monuments&op=valenter");
		}
	} elseif ($op == "valoffice") {
		$size = legacy_get_module_pref("currentsize","mausoleums");
		$upgrade = legacy_get_module_pref("upgradeinprogress","mausoleums");
		$building = legacy_get_module_pref("buildingupgrade","mausoleums");
		if($size < legacy_get_module_setting("maxsize","mausoleums")&& $upgrade == 0){
			output("`#Frigga welcomes you into her office...\"Well, well, what can I do for you today, Warrior?\"`n");
			output("`#\"Come to upgrade your Monument, have you??\" inquires Frigga.`n");
			if ($size==0) output("\"Currently you have a Size Zero Monument...are you ready for a bigger one?\"`n");
			else output("`#\"Currently you have a `^Size %s `#Monument...are you ready for a bigger one?\"`n",$size);
			legacy_addnav("Upgrade Monument","runmodule.php?module=monuments&op=valupgradesize");
			legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
		}elseif ($size == legacy_get_module_setting("maxsize","mausoleums")){
			output("`#Frigga looks at you with admiration as you walk into her office.`n");
			output("`#\"Warrior, you have nothing left to prove, `&Odin`# is quite impressed with your work...\"");
			legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
		}elseif ($upgrade == 1 && $building == 0){
			$upgradefavorsleft = legacy_get_module_pref("upgradefavorsleft","mausoleums");
			$upgradegemsleft = legacy_get_module_pref("upgradegemsleft","mausoleums");
			if ($upgradefavorsleft !=0 || $upgradegemsleft !=0) {
				output("`#Frigga welcomes you to her office, and consults a ledger.`n`n\"I see you are financing an upgrade to your Monument.`n`n");
				if ($upgradegemsleft>0 && $upgradefavorsleft>0) output("`#Currently, you still need `^%s `%Gems`# and `^%s `@Favor`# to pay off the materials for your upgrade\"",$upgradegemsleft, $upgradefavorsleft);
				elseif ($upgradefavorsleft>0) output("`#Currently, you still need `^%s `@Favor`# to pay off the materials for your upgrade\"",$upgradefavorsleft);
				elseif ($upgradegemsleft>0) output("`#Currently, you still need `^%s `%Gems`# to pay off the materials for your upgrade\"",$upgradegemsleft);
				if ($upgradefavorsleft !=0) legacy_addnav("Spend Favors","runmodule.php?module=monuments&op=valupgradespendfavors");
				if ($upgradegemsleft !=0) legacy_addnav("Spend Gems","runmodule.php?module=monuments&op=valupgradespendgems");	
				legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");						
			}elseif ($upgradefavorsleft ==0 && $upgradegemsleft == 0 && $building == 0){
				$size = legacy_get_module_pref("currentsize","mausoleums");
				$nextsize = (legacy_num($size) +1);
				$upgradeturns = legacy_num(legacy_get_module_setting("upgradecosttorments","mausoleums")) * legacy_num($nextsize);
				output("`#\"Well, well, Warrior, I see you have paid off all the needed materials for your upgrade...good work!!\"");
				output("`n`n`#Frigga makes a bird call to the distance.  A few Valkyries come out, lugging the materials you have just bought.");
				output("`n`#They place them at your feet. `n`n\"Well, you didn't think WE were going to build it for you, did you?\"  ");
				output("`#asks Frigga, smirking.  \"All noble warriors build their own,\" Frigga informs you.");
				output("`n`#\"Better get busy, Warrior!  Good luck!\"`n`n  With a smile and a bow, Frigga leaves you to begin construction on your upgrade.");
				legacy_set_module_pref("buildingupgrade",1,"mausoleums");
				legacy_set_module_pref("upgradeturnsleft",$upgradeturns,"mausoleums");
				legacy_addnav("Build Your Upgrade","runmodule.php?module=monuments&op=valbuildupgrade");			
				legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
				
						$upgradeturns = legacy_num(legacy_get_module_setting("upgradecosttorments","mausoleums")) *legacy_num($nextsize);
				
			}
		}elseif ($upgrade ==1 && $building ==1){
			$turnsleft = legacy_get_module_pref("upgradeturnsleft","mausoleums");
			output("`#Friggaa appraises the work you have so far put into your upgrade, with a critical eye...");
			output("`#\"Seems it ought to take you just about `^%s`# more `@Bragging Turns`# to finish your upgrade, \"Frigga informs you.",$turnsleft);
			legacy_addnav("Spend Turns","runmodule.php?module=monuments&op=valbuildupgrade");			
			legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
		}
	} elseif ($op == "valupgradesize"){
		$size = legacy_get_module_pref("currentsize","mausoleums");
		$nextsize = (legacy_num($size) +1);
		$upgradefavors = legacy_num(legacy_get_module_setting("upgradecostfavors","mausoleums")) * legacy_num($nextsize);
		$upgradegems = legacy_num(legacy_get_module_setting("upgradecostgems","mausoleums")) * legacy_num($nextsize);
		legacy_set_module_pref("upgradefavorsleft",$upgradefavors,"mausoleums");
		legacy_set_module_pref("upgradegemsleft",$upgradegems,"mausoleums");
		legacy_set_module_pref("upgradeturnsleft",$upgradeturns,"mausoleums");
		legacy_set_module_pref("upgradeinprogress",1,"mausoleums");
		output("`#\"It costs `^%s `@Favors`0 and `^%s`% Gems`# to expand to a `^Size %s`# Monument,\" Frigga informs you.`n",$upgradefavors, $upgradegems, $nextsize);
		legacy_addnav("Spend Favors","runmodule.php?module=monuments&op=valupgradespendfavors");
		legacy_addnav("Spend Gems","runmodule.php?module=monuments&op=valupgradespendgems");
		legacy_addnav("Return To Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valupgradespendfavors"){
		$favorsleft = legacy_get_module_pref("upgradefavorsleft","mausoleums");
		$spend = legacy_translate_inline("Spend");		
		$favorspend = abs((int)httppost('valupspendfavors'));
		if ($favorspend==""){	
			output("`#You need to spend `^%s `@favor`# to complete this upgrade.`n`n",$favorsleft);
			output("`#How much `@favor`# would you like to spend?`n");
			output("<form action='runmodule.php?module=monuments&op=valupgradespendfavors' method='POST'><input id='input' name='valupspendfavors'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=monuments&op=valupgradespendfavors");
		}else{
			if ($favorspend > $favorsleft){ 
			output("`#Being honest, Frigga only takes the `^%s `@favors`# that you need to pay for the upgrade.`n",$favorsleft);
			$favorspend = $favorsleft;
		}
			if ($favorspend > $session['user']['deathpower']) {
				output("`#You don't have that much!!");
				if ($session['user']['deathpower']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valupgradespendfavors");
			}elseif ($favorspend <=0) {		
				output("`#What are you trying to do?");		
				if ($session['user']['deathpower']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valupgradespendfavors");
			}else{		
				$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($favorspend);
				$favorsleft= legacy_num($favorsleft) - legacy_num($favorspend);
				legacy_set_module_pref("upgradefavorsleft",$favorsleft,"mausoleums");
				output("`#You have spent `^%s `@favor `#on your Upgrade.`n",$favorspend);
debuglog("spent $favorspend  favors upgrading a Monument.");
				if ($favorsleft>0){
					output("`#You need to spend `^%s `#more `@favor`#.`n",$favorsleft);
					if ($session['user']['deathpower']>0) legacy_addnav("Spend More Favor","runmodule.php?module=monuments&op=valupgradespendfavors");
				}else{
					output("`#Congratulations! You don't need to spend anymore `@favor`# on the upgrade.");
				}
			}
		}
		if (legacy_get_module_pref("upgradegemsleft","mausoleums")>0 && $session['user']['gems']>0) legacy_addnav("Spend Gems","runmodule.php?module=monuments&op=valupgradespendgems");
		legacy_addnav("Frigga's Office","runmodule.php?module=monuments&op=valoffice");
		if (legacy_get_module_pref("upgradegemsleft","mausoleums") >0 || legacy_get_module_pref("upgradefavorsleft","mausoleums")>0)legacy_addnav("Return to Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif ($op == "valupgradespendgems"){
		$gemsleft = legacy_get_module_pref("upgradegemsleft","mausoleums");
		$spend = legacy_translate_inline("Spend");
		$gemsspend = abs((int)httppost('valupspendgems'));
		if ($gemsspend==""){
			output("`#You need to spend `^%s `%%s`# to complete this upgrade.`n`n",$gemsleft,legacy_translate_inline($gemsleft>1?"gems":"gem"));
			output("`#How many `%gems`# would you like to spend?`n");
			output("<form action='runmodule.php?module=monuments&op=valupgradespendgems' method='POST'><input id='input' name='valupspendgems'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=monuments&op=valupgradespendgems");
		}else{
			if ($gemsspend > $gemsleft){
			output("`#Being honest, Frigga only takes the `^%s `%gems`# that you need to pay for the upgrade.`n",$gemsleft);
			$gemsspend = $gemsleft;
		}
			if ($gemsspend > $session['user']['gems']) {
				output("`#You don't have that many!!");
				if ($session['user']['gems']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valupgradespendgems");
			}elseif ($gemsspend <=0) {		
				output("`#What are you trying to do?");		
				if ($session['user']['gems']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valupgradespendgems");
			}else{
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gemsspend);
				$gemsleft= legacy_num($gemsleft) - legacy_num($gemsspend);
				legacy_set_module_pref("upgradegemsleft",$gemsleft,"mausoleums");
				output("`#You have spent `^%s `%%s `#on your Upgrade.`n",$gemsspend,legacy_translate_inline($gemsspend>1?"gems":"gem"));
debuglog("spent $gemsspend gems upgrading a Monument.");
				if ($gemsleft>0){
					output("`#You need to spend `^%s `#more`% %s`#.`n",$gemsleft,legacy_translate_inline($gemsleft>1?"gems":"gem"));
					if ($session['user']['gems']>0) legacy_addnav("Spend More Gems","runmodule.php?module=monuments&op=valupgradespendgems");
				}else{
					output("`#Congratulations! You don't need to spend anymore `%gems`# on the upgrade.");
				}
			}
		}
		if (legacy_get_module_pref("upgradefavorsleft","mausoleums")>0 && $session['user']['deathpower']>0) legacy_addnav("Spend Favor","runmodule.php?module=monuments&op=valupgradespendfavors");
		legacy_addnav("Frigga's Office","runmodule.php?module=monuments&op=valoffice");
		if (legacy_get_module_pref("upgradegemsleft","mausoleums") >0 || legacy_get_module_pref("upgradefavorsleft","mausoleums")>0)legacy_addnav("Return to Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif($op == "valbuildupgrade"){
		$turnsleft = legacy_get_module_pref("upgradeturnsleft","mausoleums");	
		$spend = legacy_translate_inline("Spend");
		$turnsspend = abs((int)httppost('valbuildupgrade'));
		if ($turnsspend ==""){
			output("`#You need to spend `^%s `@%s`# to complete this upgrade.`n`n",$turnsleft,legacy_translate_inline($turnsleft>1?"bragging turns":"bragging turn"));
			output("`#How many `@bragging turns`# would you like to spend?`n");
			output("<form action='runmodule.php?module=monuments&op=valbuildupgrade' method='POST'><input id='input' name='valbuildupgrade'><input type='submit' class='button' value='$spend'></form>",true);
			legacy_addnav("","runmodule.php?module=monuments&op=valbuildupgrade");
		}else{
			if ($turnsspend > $turnsleft){
			output("`#After spending time equivalent to `^%s `@bragging turns`# you realize you have finished building the upgrade.`n",$turnsleft);				
			$turnsspend = $turnsleft;
		}
			if ($turnsspend > $session['user']['gravefights']) {
				output("`#You don't have that much!!");
				if ($session['user']['gravefights']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valbuildupgrade");
			}elseif ($turnsspend <=0) {		
				output("`#What are you trying to do?");		
				if ($session['user']['gravefights']>0) legacy_addnav("Try Again","runmodule.php?module=monuments&op=valbuildupgrade");
			}else{		
				$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($turnsspend);
				$turnsleft= legacy_num($turnsleft) - legacy_num($turnsspend);
				legacy_set_module_pref("upgradeturnsleft",$turnsleft,"mausoleums");
				output("`#You have spent `^%s `@%s`# on your Upgrade.`n`n",$turnsspend,legacy_translate_inline($turnsspend>1?"bragging turns":"bragging turn"));
debuglog("spent $turnsspend bragging turns upgrading a Monument.");
				if ($turnsleft !=0){
					output("`#You need to spend `^%s`# more `@%s`#.`n",$turnsleft,legacy_translate_inline($turnsleft>1?"bragging turns":"bragging turn"));
					if ($session['user']['gravefights']>0) legacy_addnav("Spend More Bragging Turns","runmodule.php?module=monuments&op=valbuildupgrade");
					legacy_addnav("Frigga's Office","runmodule.php?module=monuments&op=valoffice");
				}else{
					output("`#Well...well...you have completed building your upgrade!!  Congratulations!!");
debuglog("successfully upgraded a Monument.");
					legacy_addnav("Complete Upgrade","runmodule.php?module=monuments&op=valbuiltupgrade");
					legacy_blocknav("runmodule.php?module=valhalla&location=ancienthall");
				}
			}
		}
		legacy_addnav("Return to Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
	} elseif($op="valbuiltupgrade"){
		$size = legacy_get_module_pref("currentsize","mausoleums");
		$nextsize = (legacy_num($size) +1);
		legacy_set_module_pref("currentsize",$nextsize,"mausoleums");
		legacy_set_module_pref("upgradeinprogress",0,"mausoleums");
		legacy_set_module_pref("buildingupgrade",0,"mausoleums");
        $size=legacy_get_module_pref("currentsize","mausoleums");
        if (legacy_num($size) * 0.25 == ceil(legacy_num($size) *0.25)){
	        legacy_increment_module_pref("upgradetrans",1,"mausoleums");
        }
        output("`#You now have a `^size %s `#Monument!!`n",$size);
        $deathupgrade = legacy_get_module_setting("deathpowerupgrade","mausoleums");
        $fightupgrade = legacy_get_module_setting("fightupgrade","mausoleums");
        legacy_increment_module_pref("upgradedeathpower",$deathupgrade,"mausoleums");
        legacy_increment_module_pref("upgradegravefights",$fightupgrade,"mausoleums");
        $favorhold = (legacy_num(legacy_get_module_setting("basedeathpower","mausoleums")) + legacy_num(legacy_get_module_pref("upgradedeathpower","mausoleums")));
        $fighthold = (legacy_num(legacy_get_module_setting("basefights","mausoleums")) + legacy_num(legacy_get_module_pref("upgradegravefights","mausoleums")));
        $trantotal = (legacy_num(legacy_get_module_setting("basetrans","mausoleums")) + legacy_num(legacy_get_module_pref("upgradetrans","mausoleums")));
		if (legacy_get_module_setting("boolgravefights","mausoleums")==0){       
        output("`#Your Monument is now capabale of holding `^%s `@Favors`#.`n",$favorhold);       
    }else{
        output("`#Your Monument is now capabale of holding `^%s `@Favors`# and `^%s `@Bragging Turns`#.`n",$favorhold,$fighthold);
    }
        $toggle = legacy_get_module_setting("togglereset","mausoleums");
        if ($toggle == 0){
	        output("`#You may make %s transactions per day.",$trantotal);
        }elseif ($toggle == 1){
	        output("`#You may make %s transactions per system newday.",$trantotal);
        }else{
	        output("`#You may make %s transactions per `@dragonkill.",$trantotal);
        }
		legacy_addnav("Frigga's Office","runmodule.php?module=monuments&op=valoffice");
		legacy_addnav("Return to Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
}
	page_footer(); 
}
?>