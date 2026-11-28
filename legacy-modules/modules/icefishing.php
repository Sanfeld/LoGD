<?php
	//A thanks to Spindrifter, for giving me the idea for this, my first independent module.
	//Mad propz to DaveS for helping with the else/if loops that drive me bananas!! --Kalisiin
	//Upgrades
	//Version 2.0 adds Trophy Shop - Version update complete 04/22/2007
	//Props to Iori for the ability to convert from previous module versions to new module versions
	//without losing lifetime accumulation, for purposes of Trophy Store Exchange - Kalisiin
function icefishing_getmoduleinfo() {
	$info = array(
		"name"=>"Wholly Mackerel Ice Fishing",
		"author"=>"`%K`1alisiin `^and DaveS, HOF by Iori",
		"version"=>"2.1",
"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1182",
		"category"=>"Village",
		"settings"=>array(
			"Wholly Mackerel Ice Fishing,title",
			"perday"=>"Number of times player is allowed to fish per day,int|10",
			"licensecost"=>"How much does a fishing license cost?, int|200",
			"cost"=>"Cost of renting a shack and equipment (bait included), int|100",
			"rent"=>"How many times may a player rent the fishing equipment a day?,int|2",
		),
		"prefs"=>array(
			"Wholly Mackerel Ice Fishing User Prefs, title",
			"tries"=>"Times fished today,int|0",
			"mermaid"=>"Caught a mermaid today?,bool|0",
			"rented"=>"How many times has the player rented equipment today?,int|0",
			"license"=>"Has the player purchased a license?,bool|0",
			"rainbow"=>"How many rainbow trout has the player received?,int|0",
			"rainbowspent"=>"How many rainbow trout trophies does the player spent?,int|0",
			"fishtotal"=>"How many fish has the player caught total?,int|0",
			"redtotal"=>"How many red fish has the player caught total?,int|0",
			"orangetotal"=>"How many orange fish has the player caught total?,int|0",
			"yellowtotal"=>"How many  yellow fish has the player caught total?,int|0",
			"greentotal"=>"How many green fish has the player caught total?,int|0",
			"bluetotal"=>"How many blue fish has the player caught total?,int|0",
			"purpletotal"=>"How many purple fish has the player caught total?,int|0",
			"pinktotal"=>"How many pink fish has the player caught total?,int|0",
			"silvertotal"=>"How many silver fish has the player caught total?,int|0",
			"whitetotal"=>"How many white fish has the player caught total?,int|0",						
			"fish1"=>"Has player caught a Fish 1?,int|0",
			"fish2"=>"Has player caught a Fish 2?,int|0",
			"fish3"=>"Has player caught a Fish 3?,int|0",
			"fish4"=>"Has player caught a Fish 4?,int|0",
			"fish5"=>"Has player caught a Fish 5?,int|0",
			"fish6"=>"Has player caught a Fish 6?,int|0",
			"fish7"=>"Has player caught a Fish 7?,int|0",
			"fish8"=>"Has player caught a Fish 8?,int|0",
			"fish9"=>"Has player caught a Fish 9?,int|0",
		),
		"requires"=>array(
			"icetown" => "Ice Town by Shannon Brown",
		),
	);
	return $info;
}
function icefishing_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("footer-hof");
	return true;
}
function icefishing_uninstall(){
	return true;
}
function icefishing_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("villagename","icetown")){
				tlschema($args['schemas']['fightnav']);
				legacy_addnav($args['fightnav']);
				tlschema();
				legacy_addnav("Wholly Mackerel Ice Fishing","runmodule.php?module=icefishing&op=enter");
			}
			break;
		case "changesetting":
			if ($args['setting'] == "villagename"){
				if ($args['old'] == legacy_get_module_setting("where")){
					legacy_set_module_setting("where",$args['new']);
				}
			}
			break;
		case "newday":
			legacy_set_module_pref("mermaid",0);
			legacy_set_module_pref("tries",0);
			legacy_set_module_pref("rented",0);
			break;
		case "footer-hof":
			legacy_addnav("Warrior Rankings");
			legacy_addnav("Best Ice Fishermen","runmodule.php?module=icefishing&op=hof");
			break;
		}
	return $args;
}
function icefishing_run(){
page_header("Ice Fishing");
	global $session;
	$cost=legacy_get_module_setting("cost");
	$perday=legacy_get_module_setting("perday");
	$tries=legacy_get_module_pref("tries");
	$license=legacy_get_module_pref("license");
	$caught=legacy_get_module_pref("caught");
	$avail=legacy_num(legacy_get_module_pref("rainbow")) - legacy_num(legacy_get_module_pref("rainbowspent"));
	$licensecost=legacy_get_module_setting("licensecost");
	$op=httpget('op');
	//if (get_module_pref("rainbowavail")==-1) set_module_pref("rainbowavail",get_module_pref("rainbow"));
	if ($op=="enter"){
		output("`b`c`&Wholly Mackerel Ice Fishing Shoppe`b`c`n`0");
		if (legacy_get_module_pref("fish1")==1 && legacy_get_module_pref("fish2")==1 && legacy_get_module_pref("fish3")==1 && legacy_get_module_pref("fish4")==1 && legacy_get_module_pref("fish5")==1 && legacy_get_module_pref("fish6")==1 && legacy_get_module_pref("fish7")==1 && legacy_get_module_pref("fish8")==1 && legacy_get_module_pref("fish9")==1){
			output("You present your certificate of fishing completion.  `#Spindrifter`0 looks at you with pride. \"`&Congratulations.  You've caught one of each color fish. You get a reward!`0\"`n`n");
			output("`#Spindrifter`0 takes your license from you and gives you `%two gems`0 and a plaque with a `\$r`%a`!i`@n`^b`Qo`\$w `0trout on it.");
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(2);
			legacy_set_module_pref("fish1",0);
			legacy_set_module_pref("fish2",0);
			legacy_set_module_pref("fish3",0);
			legacy_set_module_pref("fish4",0);
			legacy_set_module_pref("fish5",0);
			legacy_set_module_pref("fish6",0);
			legacy_set_module_pref("fish7",0);
			legacy_set_module_pref("fish8",0);
			legacy_set_module_pref("fish9",0);
			legacy_set_module_pref("license",0);
			legacy_increment_module_pref("rainbow",1);
			//increment_module_pref("rainbowavail",1);
			legacy_addnews(" %s completed a rainbow at the Wholly Mackerel Ice Fishing Shoppe!",$session['user']['name']);
			legacy_blocknav("village.php");
			legacy_blocknav("runmodule.php?module=icefishing&op=rules");
			legacy_addnav("Continue","runmodule.php?module=icefishing&op=enter");
		}elseif ($tries<$perday){
			$title=legacy_translate_inline($session['user']['sex']?"Lassie":"Matey");
			output("You walk into the store, and notice a sign behind the proprietor that reads:`n`n `c`&Go fishing...just for the halibut!!`0`c`n");
			output("Behind the counter is the proprietor, who seems a friendly sort, with weathered looks.");
			output("Behind him, along the walls, are all manner of fishing rods.  A cold-case is built into the counter where live bait is kept.`n`n");
			output("The proprietor smiles as you enter, and greets you warmly, \"`&Hello there, %s.",$title);
			output("My name is `#Spindrifter`&, welcome to my shop! Would you like to try your hand at a little fishing?`0\"`n`n");
			if (legacy_get_module_pref("license")==1){
				if ($tries>0){
					legacy_addnav("To the Lake");
					legacy_addnav("Go Fishing","runmodule.php?module=icefishing&op=fish");
					legacy_addnav("Trophy Exchange");
					legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
				}else{
					output("\"`&It's only `^%s gold `&to rent a shack and the equipment.  I even provide the bait free of charge!`0\"",$cost);
					if ($session['user']['gold']<$cost){
						output("`n`nYou don't have enough gold.");
						output("You head back to %s.",$session['user']['location']);
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}elseif ($session['user']['turns']<1) {
						output("`n`nYou don't have enough energy to go fishing today. You need at least one turn.");
						output("You head back to %s.",$session['user']['location']);
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}else{
						legacy_addnav("To the Lake");
						legacy_addnav(array("Go Fishing (`^%s`0 gold)",$cost),"runmodule.php?module=icefishing&op=fish");
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}
				}
			}else{
				output("\"`&First, you need to buy a license.  That will cost you `^%s`& gold.`0\"",$licensecost);
				if ($session['user']['gold']<$licensecost){
					output("`n`nYou don't have enough gold for a license.");
					output("You head back to %s.",$session['user']['location']);
					legacy_addnav("Trophy Exchange");
					legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
				}else{
					legacy_addnav("License");
					legacy_addnav("Purchase License","runmodule.php?module=icefishing&op=license");
					legacy_addnav("Trophy Exchange");
					legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
				}
			}
		}else{
			output("You're ready to get some serious fishing in for the day but `#Spindrifter`0 stops you.`n");
			if (legacy_get_module_pref("rented")<legacy_get_module_setting("rent")){
				if (legacy_get_module_pref("license")==1){
					output("\"`&I'm sorry, but your equipment rental for today has expired.`0\"");
					output("`n`nHe continues, \"`&However, I can rent you the equipment again if you're interested.  It's still `^%s`& gold and you'll need to use another forest turn to set it up.`0\"",$cost);
					if ($session['user']['gold']<$cost){
						output("`n`nYou don't have enough gold.");
						output("You head back to %s.",$session['user']['location']);
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}elseif ($session['user']['turns']<1) {
						output("`n`nYou don't have enough energy to go fishing today. You need at least one turn.");
						output("You head back to %s.",$session['user']['location']);
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}else{
						legacy_addnav("To the Lake");
						legacy_addnav(array("Go Fishing (`^%s`0 gold)",$cost),"runmodule.php?module=icefishing&op=fish");
						legacy_addnav("Trophy Exchange");
						legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
					}
				}else{
					output("\"`&You'll need a license before we can even talk about going fishing!.`0\"");
					legacy_addnav("License");
					legacy_addnav("Purchase License","runmodule.php?module=icefishing&op=license");
				}
			}else{
				output("`n`nHaving had your fill of fishing anyway, you decide you'll come back tomorrow.");
				legacy_addnav("Trophy Exchange");
				legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
			}
		}
		legacy_addnav("Fishing Rules");
		legacy_addnav("Rules","runmodule.php?module=icefishing&op=rules");
	}
	if ($op=="license"){
		output("`b`c`&License Purchasing`b`c`n`0");
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($licensecost);
		legacy_set_module_pref("license",1);
		output("You happily purchase your license.");
		if ($tries<$perday && $tries>0){
			output("Looks like you're ready to go fishing.");
			legacy_addnav("To the Lake");
			legacy_addnav("Go Fishing","runmodule.php?module=icefishing&op=fish");
			legacy_addnav("Trophy Exchange");
			legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
		}elseif ($session['user']['turns']>=1 && $session['user']['gold']>=$cost){
			output("Looks like you have enough gold to rent the equipment.  It will cost you `^%s`0 gold.",$cost);
			if ($tries<$perday){
				legacy_addnav("To the Lake");
				legacy_addnav(array("Go Fishing (`^%s`0 gold)",$cost),"runmodule.php?module=icefishing&op=fish");
				legacy_addnav("Trophy Exchange");
				legacy_addnav("Trade In Trophies","runmodule.php?module=icefishing&op=trophystore");
			}
		}else{
			if ($session['user']['turns']<1 && $session['user']['gold']>=$cost) $reason=legacy_translate_inline("forest turns or gold");
			elseif ($session['user']['gold']<$cost) $reason=legacy_translate_inline("gold");
			else $reason=legacy_translate_inline("forest turns");
			output("However, you don't have enough %s left for fishing today.",$reason);
		}
		legacy_addnav("Fishing Rules");
		legacy_addnav("Rules","runmodule.php?module=icefishing&op=rules");
	}
	if ($op=="rules"){
		output("`b`c`&Wholly Mackerel Ice Fishing - Rules of Ice Fishing - by `#Spindrifter`&`c`b`n");
		output("1. Must have a license to fish.  Fishing license costs `^%s`& gold.`n",$licensecost);
		output("2. Cost (per day) of renting shack and all equipment, including bait - `^%s`& gold.`n",$cost);
		output("3. Setting up the rental equipment will take the time of one `@forest fight`&.`n");
		output("4. Each rental, you will have time for `^%s`& casts.`n",$perday);
		output("5. You are limited to `^%s`& equipment %s per day.`n",legacy_get_module_setting("rent"),legacy_translate_inline(legacy_get_module_setting("rent")>1?"rentals":"rental"));
		output("6. You will receive a special reward when you have caught at least one of each fish.`n");
		output("7. Once you have caught all nine colors, you must come back here to claim your prize.`n");
		output("8. Once you receive the reward, you must purchase a new license.`n");
		output("9. The nine kinds of fish: `\$Red, `QOrange, `^Yellow, `@Green, `!Blue, `%Purple,");
                legacy_rawoutput("<font color = '#FF99FF'>Pink,</font>");
                output("`)Silver,`& White.`n");
		output("10. Not responsible for any injuries.`n");
		if ($session['user']['gold']>=$licensecost && legacy_get_module_pref("license")==0){
			legacy_addnav("License");
			legacy_addnav("Purchase license","runmodule.php?module=icefishing&op=license");
		}
		if ($tries<$perday && legacy_get_module_pref("license")==1 && ($tries>0 || ($session['user']['gold']<$cost && $session['user']['turns']<1))){
			legacy_addnav("To the Lake");
			legacy_addnav("Go Fishing","runmodule.php?module=icefishing&op=fish");
		}
		legacy_addnav("Store Front");
		legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
		if (legacy_get_module_pref("fish1")==1 || legacy_get_module_pref("fish2")==1 || legacy_get_module_pref("fish3")==1 || legacy_get_module_pref("fish4")==1 || legacy_get_module_pref("fish5")==1 || legacy_get_module_pref("fish6")==1 || legacy_get_module_pref("fish7")==1 || legacy_get_module_pref("fish8")==1 || legacy_get_module_pref("fish9")==1){
			output("`n`c`^You have caught the following colors of fish:`c");
			if (legacy_get_module_pref("fish1")==1) output("`c`\$~ Red Snapper ~`c");
			if (legacy_get_module_pref("fish2")==1) output("`c`Q~ Orange Roughy ~`c");
			if (legacy_get_module_pref("fish3")==1) output("`c`^~ Yellow Perch ~`c");
			if (legacy_get_module_pref("fish4")==1) output("`c`@~ Green Pollock ~`c");
			if (legacy_get_module_pref("fish5")==1) output("`c`!~ Bluegill ~`c");
			if (legacy_get_module_pref("fish6")==1) output("`c`%~ Purple Anthias ~`c");
			if (legacy_get_module_pref("fish7")==1) output("`c");
			if (legacy_get_module_pref("fish7")==1) legacy_rawoutput("<FONT COLOR=#FF99FF>~ Pink Salmon ~</FONT>");
			if (legacy_get_module_pref("fish7")==1) output("`c");
			if (legacy_get_module_pref("fish8")==1) output("`c`)~ Silver Lighthouse Fish ~`c");
			if (legacy_get_module_pref("fish9")==1) output("`c`&~ Whitefish ~`c");
		}
	}
	if ($op=="trophystore"){
		output("`b`c`&Trophy Exchange`b`c`n");
		output("So, you'd like to trade in some of your trophies, would you, inquires `#Spindrifter`&.`n");
		output("Well, then, you have come to the right place!  I can offer you the companionship of a `@Mermaid`&, or a `!Merman`&");
		output("to assist you in your adventures in the forest.`n  The `@Mermaid`& will aid you in defense, the `!Merman`& will aid you in attack.`n`n");
		output("Whichever one you choose, it will cost you one trophy per ten rounds.`n`n");
		if ($avail<=0) {
			output("First, you must earn some trophies!  Would you be interested in renting some equipment?`n");
			legacy_addnav("Store Front");
			legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
		}else{
			output("You currently have %s trophies available to exchange.`n",$avail);
			legacy_addnav("Minions");
			legacy_addnav("`@Mermaid`0","runmodule.php?module=icefishing&op=mermaid");
			legacy_addnav("`!Merman`0","runmodule.php?module=icefishing&op=merman");
			legacy_addnav("Store Front");
			legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
		}
	}
	if ($op=="mermaid"){
		page_header("Exchange Trophies");
		output("`n`c`b`&Trophy Exchange`b`c`7");
		$trophies = abs((int)(httppost('submit')));
		if ($trophies==""){
		output("So, you'd like to have a `@Mermaid`& companion? asks `#Spindrifter`&.`n");
		output("You may come back as often as you like, so don't spend more than you need, advises `#Spindrifter`&.`n");
		output("For each trophy you turn in, a `@Mermaid`& will assist you for 10 rounds.`n");
		output("You can turn in up to %s trophies,`# Spindrifter`& informs you.`n`n",$avail);
		output("`#Spindrifter`& asks you how many trophies you would like to turn in.`n");
		legacy_rawoutput("<form action='runmodule.php?module=icefishing&op=mermaid&op2=try' method='POST'>");
		legacy_addnav("","runmodule.php?module=icefishing&op=mermaid&op2=try");
		legacy_rawoutput("<input name='submit' id='submit'><input type='submit' class='button' value='Submit'></form>");
	}else{
		if ($trophies<=$avail){
			legacy_increment_module_pref("rainbowspent",$trophies);
			$rounds=legacy_num($trophies)*10;
			output("`n`nOk, says `#Spindrifter`&, your `@Mermaid `&will assist you for %s rounds.`n",$rounds);
			apply_buff('mermaid',array(
			"name"=>"`@Mermaid Minion",
			"rounds"=>$rounds,
			"wearoff"=>"`&The `@Mermaid`& has returned to `#Spindrifter`&.",
			"defmod"=>1.25,
			"damageshield"=>1,
			"survivenewday"=>1,
			"newdaymessage"=>"`&Your `@Mermaid`& is still with you.",
			"effectmsg"=>"`&You feel a shock wave rush thru the surrounding air as the `@Mermaid`& deflects {damage} damage back to {badguy}!",
			//"effectnodmg"=>"",
			"schema"=>"module-icefishing",
			)
		);
		}else{
			output("`nUmm...you don't have that many trophies, so quit fooling around, says `#Spindrifter`&.");
		}
	}
	legacy_addnav("Store Front");
	legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
	//addnav("Return to Village","village.php");
	}
	if ($op=="merman"){
	page_header("Exchange Trophies");
		output("`n`c`b`&Trophy Exchange`b`c`7");
		$trophies = abs((int)(httppost('submit')));
		if ($trophies==""){
		output("So, you'd like to have a `!Merman`& companion? asks `#Spindrifter`&.`n");
		output("You may come back as often as you like, so don't spend more than you need, advises `#Spindrifter`&.`n");
		output("For each trophy you turn in, a `!Merman`& will assist you for 10 rounds.`n");
		output("You can turn in up to %s trophies, `#Spindrifter`& informs you.`n",$avail);
		output("`#Spindrifter`& asks you how many trophies you would like to turn in");
		legacy_rawoutput("<form action='runmodule.php?module=icefishing&op=merman&op2=try' method='POST'>");
		legacy_addnav("","runmodule.php?module=icefishing&op=merman&op2=try");
		legacy_rawoutput("<input name='submit' id='submit'><input type='submit' class='button' value='Submit'></form>");
	}else{
		if ($trophies<=$avail){
			legacy_increment_module_pref("rainbowspent",$trophies);
			$rounds=legacy_num($trophies)*10;
			output("Ok, says `#Spindrifter`&, your `!Merman `&will assist you for %s rounds.`n",$rounds);
			apply_buff('merman',array(
			"name"=>"`!Merman Minion",
			"rounds"=>$rounds,
			"wearoff"=>"`&The `!Merman`& has returned to `#Spindrifter`&.",
			"atkmod"=>1.35,
			"roundmsg"=>"`&The `!Merman`& hurls himself into the battle at your side!",
			"survivenewday"=>1,
			"newdaymessage"=>"`&Your `!Merman`& is still with you.",
			"schema"=>"module-icefishing",
			)
		);
		}else{
			output("Umm...you don't have that many trophies, so quit fooling around, says `#Spindrifter`&.");
		}
	}
	legacy_addnav("Store Front");
	legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
	//addnav("Return to Village","village.php");
	}	
	if ($op=="fish"){
		output("`b`c`&Ice Fishing`b`c`n");
		if (legacy_get_module_pref("tries")==0 || (legacy_get_module_pref("tries")==$perday && legacy_get_module_pref("rented")<legacy_get_module_setting("rent"))){
			legacy_set_module_pref("tries",0);
			legacy_increment_module_pref("rented",1);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
			$session['user']['turns']--;
			output("You pay `#Spindrifter`& his `^%s gold`&, and go to the shack he directed you to.",$cost);
			output("Within the shack is an ice-axe, which you use to chop a hole in the ice.`n`n");
			debuglog("spent $cost gold and one turn to go fishing.");
		}
		legacy_increment_module_pref("tries",1);
		switch (e_rand(1,40)) {
			case 1: case 2:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `\$Red Snapper!!");
				legacy_set_module_pref("fish1",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("redtotal",1);
			break;
			case 3:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `\$Red Snapper!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish1",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("redtotal",1);
			break;
			case 4: case 5:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught an `QOrange Roughy!!");
				legacy_set_module_pref("fish2",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("orangetotal",1);
			break;
			case 6:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught an `QOrange Roughy!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish2",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("orangetotal",1);
			break;
			case 7: case 8:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `^Yellow Perch!!");
				legacy_set_module_pref("fish3",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("yellowtotal",1);
			break;
			case 9:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `^Yellow Perch!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish3",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("yellowtotal",1);
			break;
			case 10: case 11:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `2Green Pollock!!");
				legacy_set_module_pref("fish4",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("greentotal",1);
			break;
			case 12:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `2Green Pollock!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish4",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("greentotal",1);
			break;
			case 13: case 14:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `!Bluegill!!");
				legacy_set_module_pref("fish5",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("bluetotal",1);
			break;
			case 15:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `!Bluegill!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish5",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("bluetotal",1);
			break;
			case 16: case 17:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `%Purple Anthias!!");
				legacy_set_module_pref("fish6",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("purpletotal",1);
			break;
			case 18:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `%Purple Anthias!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish6",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("purpletotal",1);
			break;
			case 19: case 20:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				legacy_rawoutput("You caught a <FONT COLOR=#FF99FF>Pink Salmon!!</FONT>");
				legacy_set_module_pref("fish7",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("pinktotal",1);
			break;
			case 21:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				legacy_rawoutput("You caught a <FONT COLOR=#FF99FF>Pink Salmon!!</FONT>");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish7",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("pinktotal",1);
			break;
			case 22: case 23:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `)Silver Lighthouse Fish!!");
				legacy_set_module_pref("fish8",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("silvertotal",1);
			break;
			case 24:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `)Silver Lighthouse Fish!!");
				if ($session['user']['hitpoints']>2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`n`&You also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`n`&You also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish8",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("silvertotal",1);
			break;
			case 25: case 26:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `&Whitefish!!");
				legacy_set_module_pref("fish9",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("whitetotal",1);
			break;
			case 27:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught a `&Whitefish!!");
				if ($session['user']['hitpoints']>2){
					output("`nYou also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("`nYou also managed to hook your thumb getting the fish off the line!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("`nYou also managed to hook your thumb getting the fish off the line!`n");
					output("Fortunately, this does not result in injury.");
					$session['user']['hitpoints'] = 1;
				}
				legacy_set_module_pref("fish9",1);
				legacy_increment_module_pref("fishtotal",1);
				legacy_increment_module_pref("whitetotal",1);
			break;
			case 28:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught `4an old boot!!");
			break;
			case 29:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You caught `7an old tire!!");
			break;
			case 30:
				if ($session['user']['hitpoints']>2){
					output("You hooked your thumb baiting your hook!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 2 hit points.`n");
					output("In addition, the time it takes you to re-bait your hook means you have wasted a fishing turn.");
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(2);
				}elseif	($session['user']['hitpoints']==2){
					output("You hooked your thumb baiting your hook!  Ouch!!`n");
					output("Fortunately, this is not a very serious injury.  You lose 1 hit point.`n");
					output("In addition, the time it takes you to re-bait your hook means you have wasted a fishing turn.");
					$session['user']['hitpoints'] = 1;
				}else{
					output("You hooked your thumb baiting your hook!`n");
					output("Fortunately, this does not result in injury.`n");
					output("However, the time it takes you to re-bait your hook means you have wasted a fishing turn.");
					$session['user']['hitpoints'] = 1;
				}
			break;
			case 31: case 32:
				output("You cast your line and wait.  Eventually, you feel something pulling on your line...`n");
				output("Eagerly, you reel in a pair of `qSOILED UNDERWEAR!! `&Now that is really crappie!");
			break;
			case 33: case 34:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You ever hear of the fish that got away?  Well, now you have!");
			break;
			case 35: case 36:
				output("You cast your line and wait...and wait...and wait...`n");
				output("Finally, frustrated, you pull in your line to discover the bait fell off the hook!`n");
				output("Well, that bites!!  NOT!!");
			break;
			case 37: case 38:
				output("You cast your line and wait.  You feel a tug on your line!`n");
				output("Eagerly, you begin to reel in your catch, and then realize it was a false alarm!!`n");
					if (legacy_get_module_pref("tries")>1){
					output("Fortunately, this does not cost you a fishing turn.");
					legacy_increment_module_pref("tries",-1);
				}else{
					output("Too bad you wasted a turn reeling in nothing!");
				}
			break;
			case 39:
				switch (e_rand(1,20)) {
					case 1: case 2:
						$hitpoints=floor(legacy_num($session['user']['hitpoints'])/2);
						$turns=floor(legacy_num($session['user']['turns'])/2);
						output("OH NO!!!  You have fallen thru the ice!!`n");
						output("You drop your fishing gear and struggle for your life!`n");
						if (legacy_get_module_pref("mermaid")==1){
							output("At that moment, the `@mermaid`& you saved earier comes up underneath you, and rescues you!`n");
							output("After she sees you safely out of the lake, she also retrieves the fishing equipment you dropped.`n");
							output("The `@mermaid`& places the equipment at your feet, and, before you have a chance to thank her, she retreats underwater.`n");
							output("You realize this would have been a lot worse, had the `@mermaid`& not come to your rescue!`n");
							output("Still, though, you decide you have had enough of fishing for the day.`n");
							if ($session['user']['turns']>=5){
								output("Your encounter has left you pretty rattled, though...you lose 5 forest turns.`n");
								$session['user']['turns'] = legacy_num($session['user']['turns']) - legacy_num(5);
							}else{
								output("Your encounter has left you pretty rattled, though...you lose all your forest turns.`n");
								$session['user']['turns']=0;
							}
							output("You have also lost `^%s`0 %s",$hitpoints, legacy_translate_inline($hitpoints<>1?"hitpoints":"hitpoint"));
							output("Considering what could have happened, you count yourself lucky to still be alive.");
							$session['user']['hitpoints']=round(legacy_num($session['user']['hitpoints'])/2);
						}else{
							output("Luckily for you, your fellow fishermen notice your plight and come to help.`n");
							output("They haul you out of the water without a moment to spare!`n");
							output("You barely survive your ordeal, with only 1 hitpoint remaining!`n");
							output("Your fellow fishermen lead you, teeth chattering, back to the storefront.`n");
							output("You have the unpleasant chore of telling `#Spindrifter`& you have lost his equipment...`n");
							output("`#Spindrifter`& takes pity on you and does not charge you for the lost equipment.`n");
							output("`#Spindrifter`& fusses over you like a mother hen, getting you in front of a warm fire, and giving you hot tea.`n");
							output("You decide you have had enough fishing for today.`n");
							output("After a while, you decide you have recovered enough to leave `#Spindrifter`&'s place.`n");
							output("The time you spent recovering cost you half your remaining forest fights!");
							output("You have lost `^%s`0 %s",$turns,legacy_translate_inline($turns<>1?"forest fights":"forest fight"));
							$session['user']['hitpoints'] = 1;
							$session['user']['turns']=round(legacy_num($session['user']['turns'])/2);
						}
						legacy_set_module_pref("tries",legacy_get_module_setting("perday"));
						legacy_set_module_pref("rented",legacy_get_module_setting("rent"));
					break;
					case 3: case 4:
						output("You cast your line and wait.`n");
						output("You feel a tremendous jerk on the line...You've hooked a huge one!!`n");
						output("You try to reel it in...There is another huge jerk on the line, and the rod slips from your hands!`n");
						output("You make a desperate grab for the rod, but to no avail...you watch helplessly as the rod disappears below the ice into the lake!`n");
						output("Now that you don't have a fishing rod, you can't fish anymore, and you must go back to `#Spindrifter`& with the bad news...`n");
						if ($session['user']['gold']>400){
						output("`#Spindrifter `&charges you `^400 gold`& for the lost equipment.");
						$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num(400);
						}else{
						output("You spend `^all your gold `&paying for the equipment.");
						$session['user']['gold']=0;
						}
						output("`nYou decide you have had enough fishing for today.");
						legacy_set_module_pref("tries",legacy_get_module_setting("perday"));
						legacy_set_module_pref("rented",legacy_get_module_setting("rent"));
					break;
					case 5: case 6:
						output("You cast your line and wait.`n");
						output("You feel a tremendous jerk on the line...You've hooked a huge one!!`n");
						output("You try to reel it in...There is another huge jerk on the line, and the rod breaks in half!`n");
						output("You watch helplessly as the top half of the rod disappears below the ice into the lake!`n");
						output("Now that you don't have a fishing rod, you can't fish anymore, and you must go back to `#Spindrifter`& with the bad news...`n");
						if ($session['user']['gold']>400){
						output("`#Spindrifter `&charges you `^400 gold`& for the lost equipment.");
						$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num(400);
						}else{
						output("You spend `^all your gold `&paying for the equipment.");
						$session['user']['gold']=0;
						}
						output("`nYou decide you have had enough fishing for today.");
						legacy_set_module_pref("tries",legacy_get_module_setting("perday"));
						legacy_set_module_pref("rented",legacy_get_module_setting("rent"));
					break;	
					case 7: case 8: case 9: case 10: case 11: case 12: case 13:
						output("As you are casting your line, you feel yourself beginning to slip on the icy surface!`n");
						output("Desperately, you try to regain your balance...you drop your rod, and pinwheel your arms...`n");
						output("All of these acrobatics are to no avail, and you fall down, twisting your ankle, and ending up on your rear end.`n");
						output("You also bang your head against the shack on your way down.`n");
						output("You managed to hurt your ankle, your tailbone, your head, and your pride...all in one fell swoop!");
						output("`nEven worse is the laughter of your fellow fishermen, which causes you embarrassment...`n");
						$hitpoints=floor(legacy_num($session['user']['hitpoints'])/5);
						output("You have lost `^%s`0 %s",$hitpoints, legacy_translate_inline($hitpoints<>1?"hitpoints":"hitpoint"));
						$session['user']['hitpoints']=round(legacy_num($session['user']['hitpoints'])*0.8);
						output("`nYou will be hobbling around on a twisted ankle for a while...");
						apply_buff('buffank',array(
						"name"=>"`4Twisted Ankle",
						"rounds"=>20,
						"wearoff"=>"The pain in your ankle finally subsides",
						"defmod"=>0.8,
						"atkmod"=>0.8,
						"roundmsg"=>"You wobble as your injured ankle still hurts!",
						"schema"=>"module-icefishing",
						)
					);
						output("`nYour embarrassment causes you to lose `@2 Charm points.`&");
						$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
						output("`nPicking yourself and your rod back up, you realize it could have been a lot worse...at least the ice was thick enough to support you!");
					break;
					case 14: case 15:
						output("As you are casting your line, you hear an ominous cracking sound!`n");
						output("Even as you begin to jump back, your foot goes thru the ice!  BRRRR!!`n");
						output("You have managed to twist your ankle, and freeze your foot!`n");
						$hitpoints=floor(legacy_num($session['user']['hitpoints'])/10);
						$session['user']['hitpoints']=round(legacy_num($session['user']['hitpoints'])*0.9);
						output("You have lost `^%s`0 %s",$hitpoints, legacy_translate_inline($hitpoints<>1?"hitpoints":"hitpoint"));
						output("`nYou will be hobbling around on a twisted ankle for a while...");
						apply_buff('buffank',array(
						"name"=>"`4Twisted Ankle",
						"rounds"=>20,
						"wearoff"=>"The pain in your ankle finally subsides",
						"defmod"=>0.8,
						"atkmod"=>0.8,
						"roundmsg"=>"You wobble as your injured ankle still hurts!",
						"schema"=>"module-icefishing",
						)
					);
						output("`n That was too close a call!!  You decide you have had enough fishing for today.");
						legacy_set_module_pref("tries",legacy_get_module_setting("perday"));
						legacy_set_module_pref("rented",legacy_get_module_setting("rent"));
					break;
					case 16: case 17: case 18:
					output("As you are casting, you feel yourself beginning to slip on the ice!!`n");
					output("You quickly drop your rod, and grab at the only thing you can, to keep your balance...the shack...`n");
					output("You managed to save yourself from a fall!  That was a close call!`n");
					output("Luckily for you, it did not result in any injury.`n");
					break;
					case 19: case 20:
					output("You cast your line and wait.`n");
					output("You feel a tremendous jerk on the line...You've hooked a huge one!!`n");
					output("You struggle to land this fantastic catch, but, too bad...the line suddenly breaks, leaving you empty-handed...`n");
					output("Better luck next time!`n");		
					break;			
				}
	        	break;
			case 40:
				output("You cast your line and wait.  Before too long, you feel something tugging on your line...`n");
				output("You pull up your line, and are amazed to discover that you have caught a `@MERMAID`&!!`n");
				output("You must let me go, says the `@mermaid`&, struggling to free herself...`n");
				output("If you let me go, she says, I shall boon you.  You decide to set the `@mermaid`& free...`n");
				output("Laughing joyously at her freedom, the `@mermaid`& stands on her hands and whaps you across the face with her tail!!`n");
				output("You have gained 2 Charm points!!");
				$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2); 
				legacy_set_module_pref("mermaid",1);
			break;
		}
		if (legacy_get_module_pref("tries")<$perday){
			legacy_addnav("Continue Fishing");
			legacy_addnav("Fish Again","runmodule.php?module=icefishing&op=fish");
			$left=legacy_num($perday)-legacy_num(legacy_get_module_pref("tries"));
			output("`n`n`c`&You have `^%s`& Fishing %s left before you have to return the equipment.`c",$left,legacy_translate_inline($left>1?"Turns":"Turn"));
		}else output("`n`n`&You have no more `#fishing turns`& remaining.");
		legacy_addnav("Fishing Rules");
		legacy_addnav("Rules","runmodule.php?module=icefishing&op=rules");
		legacy_addnav("Store Front");
		if (legacy_get_module_pref("fish1")==1 && legacy_get_module_pref("fish2")==1 && legacy_get_module_pref("fish3")==1 && legacy_get_module_pref("fish4")==1 && legacy_get_module_pref("fish5")==1 && legacy_get_module_pref("fish6")==1 && legacy_get_module_pref("fish7")==1 && legacy_get_module_pref("fish8")==1 && legacy_get_module_pref("fish9")==1){
			legacy_blocknav("runmodule.php?module=icefishing&op=rules");
			legacy_blocknav("village.php");
			legacy_blocknav("runmodule.php?module=icefishing&op=fish");
			legacy_addnav("Continue","runmodule.php?module=icefishing&op=enter");
			output("`n`n`&You realize that you've caught 1 of each fish type! Congratulations!");
		}else legacy_addnav("Return to Store Front","runmodule.php?module=icefishing&op=enter");
	} elseif ($op == "hof") {
		include("modules/icefishing/icefishing_hof.php");
	}
legacy_addnav("Return");
villagenav();
page_footer();
}
?>