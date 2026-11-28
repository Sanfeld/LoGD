<?php
/*
Christmas Ornament Contest
File:    ornament.php
Author:  Ginny - based heavily on Red Yates Pumpkin module
Date:    11/11/2006
Version: 1.0 (11/11/2006)

Written for the Christmas festivities on Adept's RealityQuake server, 2006.
Player pays 30(default) gold to make an ornament for the Christmas tree, with 5(default) tries per day.
Player has a 1:30 (~3%) chance of getting their ornament put on display in
the square, and getting a small, Audrey-like buff, and winning 5 times the price.
30% chance of winning 3 times the price as a prize.
30% chance of winning the price as a prize.
*/
function ornament_getmoduleinfo(){
	$info = array(
		"name"=>"Christmas Ornament Contest",
		"version"=>"1.0",
		"author"=>"`\$Red Yates `#modifications by `%Ginny",
		"download"=>"core_module",
		"category"=>"Christmas",
		"settings"=>array(
			"ornament Module Settings, title",
			"perday"=>"Tries at making an ornament per day, int|5",
			"cost"=>"How much to make an ornament, int|30",
			"ornamentloc"=>"Village the Christmas Ornament Contest is in, location|",
			"winner"=>"Whose Christmas Ornament is on display, int|0",
		),
		"prefs"=>array(
			"ornament User Prefs, title",
			"tries"=>"Times made today,int|0"
		),
	);
	return $info;
}

function ornament_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("village-desc");
	return true;
}

function ornament_uninstall(){
	return true;
}

function ornament_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "village":
	if ($session['user']['location'] == legacy_get_module_setting("ornamentloc")){
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args["marketnav"]);
			tlschema();
			legacy_addnav("Ornament Contest","runmodule.php?module=ornament");
		}
		break;
	case "newday":
		legacy_set_module_pref("tries",0);
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == legacy_get_module_setting("ornamentloc")) {
				legacy_set_module_setting("ornamentloc", $args['new']);
			}
		}
		break;
	case "village-desc":
		$winner=legacy_get_module_setting("winner");
		if ($session['user']['location']==legacy_get_module_setting("ornamentloc") &&
				$winner>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$winner'";
			$result = db_query_cached($sql, "ornamentwinner");
			$row = db_fetch_assoc($result);
			output("`n`2A festive `\$C`4hristmas `@T`2ree `^Ornament `2is on display.  A shiny placard next to it reads the name of the contest winner \"`&%s`2\".`n",$row['name']);
		}
		break;
	}
	return $args;
}

function ornament_run(){
	page_header("The Christmas Ornament Contest");
	require_once("lib/villagenav.php");
	global $session;
	$cost=legacy_get_module_setting("cost");
	$perday=legacy_get_module_setting("perday");
	$tries=legacy_get_module_pref("tries");
	$op=httpget('op');
	if ($op==""){
		if ($tries<$perday){
			$title=legacy_translate_inline($session['user']['sex']?"Lady":"Sir");
			output("`2You happen across a beautiful big `\$C`4hristmas `@T`2ree, tall and majestic, it's ornaments leaving much to be desired.");
			output( "You also notice a box brimming with all manner of materials...glitter, ribbon, everything required to make the most festive of ornaments nearby.");
			output("On a small table is a selection of scissors, glue, pins and the like.");
			output("You ponder who could have left such an array and, as if in answer to your unspoken question, an `#Elf `2lighty taps you on the shoulder.`n`n");
			output("You spin at the `#Elf`2, ready to attack after a fright like that, your sword narrowly missing his head!");
			output("He giggles impishly as he jumps back, his eyes dancing with mischief as he says, \"`6Hey there, my good %s.",$title);
 			output("I surely didn't mean to frighten you!");
			output("My name is `!Nic`2, and this is the `\$C`4hristmas `@T`2ree that `\$Santa Claus `2has asked me to decorate.");
			output("I got a little bored hanging around here on my own and I'm quickly running out of ideas so I've decided to have a `\$C`4hristmas `^Ornament `@C`2ontest.");
			output("There are materials to your left if you'd like to give it a try?\" `2he gestures with his little hand.");
			output("\"`6It's only `^%s`6 gold.`2\"",$cost);
			if ($session['user']['gold']<$cost){
				output("`n`nIf only you had enough gold.");
				output("You head back to %s.",$session['user']['location']);
			}else{
				legacy_addnav(array("Make a `\$C`4hristmas `@O`2rnament (`^%s`0 gold)",$cost),
						"runmodule.php?module=ornament&op=create");
			}
		}else{
			output("`2You walk over to the box, picking and choosing the materials you want for your `^Ornament`2. You approach the impish `#Elf`2.`n`n");
			output("He just stands there.");
		}
		villagenav();
	}elseif ($op=="create"){
		$tries++;
		legacy_set_module_pref("tries",$tries);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		debuglog("spent $cost gold to make a `\$C`4hristmas `^Ornament`2.");
		villagenav();
		output("`2You decide to make an `^Ornament `2for the `\$C`4hristmas `@T`2ree.");
		output("You pay `!Nic `2his `^%s`2 gold, and walk over to the table.",$cost);
		output("Setting aside your weapon and armor you roll up your sleeves and set to work, making good use of the materials in the box, as `!Nic `2watches with interest.`n`n");
		output("After a lot of effort, you wipe your brow and look at what you've accomplished.`n`n");
		$result=e_rand(1,30);
		if ($result==30){ //30, 1:30
			legacy_set_module_setting("winner",$session['user']['acctid']);
			apply_buff('ornamentwin',array("name"=>"`3First Prize","rounds"=>10, "atkmod"=>1.02,"defmod"=>1.02, "schema"=>"module-ornament"));
			$reward=41*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold for making a `\$C`4hristmas `@T`2ree `^Ornament`2.");
			output("`!Nic `2cheers and applauds your sumptuous feast.");
			output("\"`6Wonderous! Just wonderous! A most excellent job indeed.");
			output("I can't remember the last time I saw such an awesome `^Ornament`6.");
			output("You win First Prize.`2\"");
			output("`!Nic `2tosses you a small jewelled bag with a tidy sum of gold in it.`n`n");
			output("`!Nic `2continues, \"`6This really needs to go on display.");
			output("I'll have it put on display in the village, as a matter of fact.`2\"`n`n");
			output("You beam with pride as you head back to %s, `^%s`2 gold richer than when you came in.",$session['user']['location'], $richer);
		}elseif ($result<6){ //1 to 5, 5:30, 1:6
			output("Your ornament is now just a mess of ribbons, glue and glitter.");
			output("What did you expect to happen when you obviously have no creative talent?");
			output("`!Nic `2giggles and shakes his head, \"`6Perhaps next time, eh?`2\"");
			output("`n`nDisappointed, you head back to %s.",$session['user']['location']);
		}elseif ($result<30 && $result >20){ //21 to 29, 9:30, 3:10
			$reward=21*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold for creating an ornament.");
			output("Your `\$C`4hristmas `@T`2ree `^Ornament `2looks quite pretty.");
			output("`!Nic `2looks at your `^Ornament `2closely and says, \"`6Yes, very nice!");
			output("This is quite a high quality `^Ornament`6. Very well done!`2\"");
			output("`!Nic `2tosses you a beaded bag with some gold in it.`n`n");
			output("You head back to %s, `^%s`2 gold richer than when you came in.",$session['user']['location'], $richer);
		}elseif ($result>5 && $result<11){ //6 to 10, 5:30, 1:6
			output("Your `^Ornament `2is crudely created with what might be called a haphazzard effort.");
			output("`!Nic `2taps his chin as he looks at your `\$C`4hristmas `@T`2ree `^Ornament `2skeptically, \"`6I can tell you put a lot of, err, effort into this.");
			output("I suppose I have seen worse, just not recently.");
			output("Well, you did your best, right?");
			output("Hopefully you'll do better next time.`2\"`n`n");
			output("Disappointed, you head back to %s.",$session['user']['location']);
		}else{ //11 to 20, 9:30, 3:10
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
			debuglog("won $cost gold for creating an `^Ornament`2.");
			output("Your `\$C`4hristmas `@T`2ree `^Ornament `2is created but looks rather average.");
			output("`!Nic `2looks at your `^Ornament `2and says, \"`6Not bad.");
			output("This is relatively good, really.");
			output("A very nice attempt, I must say.");
			output("With a little more effort this could easily win First Prize.`2\"`n`n");
			output("`!Nic `2tosses you a small tasselled bag of gold.");
			output("You head back to %s, having won back your `^%s`2 gold.",$session['user']['location'], $cost);
		}
	}
	page_footer();
}
?>
