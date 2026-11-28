<?php
// translator ready
// addnews ready
// mail ready

/*
Easter Egg Decorating Contest
File:   eggcontest.php
*/
function eggcontest_getmoduleinfo(){
	$info = array(
		"name"=>"Easter Egg Decorating Contest",
		"version"=>"1.0",
		"author"=>"`\$Red Yates`# & Shannon Brown (Pumpkin), Modfied by `%K`!alisiin",
		"download"=>"core_module",
		"category"=>"Easter",
		"settings"=>array(
			"Easter Egg Decorating Module Settings, title",
			"perday"=>"Tries at decorating per day, int|2",
			"cost"=>"How much to decorate an Easter Egg, int|25",
			"eastereggloc"=>"Village the Easter Egg Decorating is in, location|",
			"winner"=>"Whose Easter Egg is on display, int|0",
		),
		"prefs"=>array(
			"Easter Egg Decorating User Prefs, title",
			"tries"=>"Times tried today,int|0"
		),
	);
	return $info;
}

function eggcontest_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("village-desc");
	return true;
}

function eggcontest_uninstall(){
	return true;
}

function eggcontest_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("eastereggloc")){
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args["marketnav"]);
			tlschema();
			legacy_addnav("`rEa`vst`1er `&Egg `GDecorating `^Contest","runmodule.php?module=eggcontest");
		}
		break;
	case "newday":
		legacy_set_module_pref("tries",0);
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == legacy_get_module_setting("eastereggloc")) {
				legacy_set_module_setting("eastereggloc", $args['new']);
			}
		}
		break;
	case "village-desc":
		$winner=legacy_get_module_setting("winner");
		if ($session['user']['location']==legacy_get_module_setting("eastereggloc") &&
				$winner>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$winner'";
			$result = db_query_cached($sql, "eastereggwinner");
			$row = db_fetch_assoc($result);
			output("`n`QA beautifully decorated `rEa`vst`1er `&Egg `Qis on display in the village, with a shiny placard reading \"`&%s`Q\".`n",$row['name']);
		}
		break;
	}
	return $args;
}

function eggcontest_run(){
	page_header("Easter Egg Contest");
	require_once("lib/villagenav.php");
	global $session;
	$cost=legacy_get_module_setting("cost");
	$perday=legacy_get_module_setting("perday");
	$tries=legacy_get_module_pref("tries");
	$op=httpget('op');
	if ($op==""){
		if ($tries<$perday){
			$title=legacy_translate_inline($session['user']['sex']?"Lady":"Sir");
			output("`2You walk to the edge of the square, where a large `rEa`vst`1er `ebasket `2full of `&eggs `2has been set out.`n`n");
			output("`2You also notice a box brimming with all manner of materials...glitter, ribbon, glue, dye...everything required to make the most elaborate of `rEa`vst`1er `&eggs `2nearby.`n`n");
			output("`2Visitors are decorating `&eggs `2all around you.`n");
			output("`2You wonder what could be going on, and, as if in answer to your unspoken question, a `&rabbit `2lighty taps you on the shoulder.`n`n");
			output("`2You spin at the `&rabbit`2, ready to attack after a fright like that, your sword narrowly missing his head!`n");
			output("`2He squeals as he jumps back, his eyes darting about nervously as he says, \"`6Hey there, my good %s.\"`n",$title);
 			output("`6\"I surely didn't mean to frighten you!\"`n`n");
 			output("`6\"My name is `&Peter`6, and this is the `rEa`vst`1er `eBasket `6that `rThe `vEas`1ter `&Bunny `6has asked me to fill with beautifully decorated eggs.\"`n`n");
			output("`6\"I got a little bored hanging around here on my own and I'm quickly running out of ideas so I've decided to have an `rEa`vst`1er `&Egg `6Decorating Contest!\"`n`n");
			output("`6\"There are materials to your left if you'd like to give it a try...\"`n `2He gestures with his little paw.`n`n");
			output("\"`6It's only `^%s`6 gold.`2\"",$cost);
			if ($session['user']['gold']<$cost){
				output("`n`nIf only you had enough gold.");
				output("You head back to the other villagers.");
			}else{
				legacy_addnav(array("Decorate an `rEa`vst`1er `&Egg `^(%s`0 gold)",$cost),
						"runmodule.php?module=eggcontest&op=build");
			}
		}else{
			output("`2You walk over to the box, picking and choosing the materials you want for your `rEa`vst`1er `&Egg`2. You approach the skittish `&rabbit`2.`n`n");
			output("He just stands there.");
		}
		villagenav();
	}elseif ($op=="build"){
		$tries++;
		legacy_set_module_pref("tries",$tries);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		debuglog("spent $cost gold to decorate an Easter egg.");
		villagenav();
		output("`2You decide to decorate an `rEa`vst`1er `&egg`2.`n`n");
		output("`2You pay `&Peter`2 the `^%s`2 gold, and walk over to the table.`n`n",$cost);
		output("`2Setting aside your weapon and armor you roll up your sleeves and set to work, making good use of the materials in the box, as `&Peter `2watches with interest.`n`n");
		output("`2After a lot of effort, you wipe your brow and look at what you've accomplished.`n`n");
		$result=e_rand(1,30);
		if ($result==30){ //30, 1:30
			legacy_set_module_setting("winner",$session['user']['acctid']);
			apply_buff('eastereggwin',array("name"=>"`&Egghead","rounds"=>10, "atkmod"=>1.02,"defmod"=>1.02, "schema"=>"module-eggcontest"));
			$reward=21*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold from decorating an Easter egg.");
			output("`2The villagers cheer and applaud your `rEa`vst`1er `&egg`2.");
			output("`&Peter`2 exclaims, \"`6Wonderful! Just wonderful! A most excellent job indeed.\"`n");
			output("`6\"I can't remember the last time I've seen such an `rEa`vst`1er `&egg`6.\"`n");
			output("`6\"You win First Prize!\"`n`n");
			output("`2He tosses you a small bag with some gold in it.`n`n");
			output("`6\"This needs to stay on display!\"`n");
			output("`6\"I'll have it roped off, as a matter of fact!\"`n`n");
			output("`2You beam with pride as you head back to the other villagers, `^%s`2 extra gold in your hand.",$richer);
		}elseif ($result<6){ //1 to 5, 5:30, 1:6
			output("`2Your `rEa`vst`1er `&egg `2is now just a mess of ribbons, glue, dye and glitter.`n`n");
			output("`6\"What did you expect to happen when you obviously have no creative talent?\"`n");
			output("`&Peter`2 laughs softly and shakes his head, `6\"Perhaps next time, eh?\"`n`n");
			output("`2Disappointed, you head back towards the other villagers.");
		}elseif ($result<30 && $result >20){ //21 to 29, 9:30, 3:10
			$reward=3*legacy_num($cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($reward);
			$richer=legacy_num($reward)-legacy_num($cost);
			debuglog("won $reward gold from decorating an Easter egg.");
				output("`2Your `rEa`vst`1er `&egg `2looks quite pretty.`n`n");
			output("`&Peter `2looks at your `rEa`vst`1er `&egg `2closely and says, `6\"Yes, very nice.\"`n");
			output("`6\"This is a high quality `rEa`vst`1er `&egg`6. Very well done!\"`n`n");
			output("`2He tosses you a small bag with some gold in it.`n`n");
			output("`2You head back to the others, `^%s gold `2richer than when you came in.",$richer);
		}elseif ($result>5 && $result<11){ //6 to 10, 5:30, 1:6
			output("`2Your `rEa`vst`1er `&egg `2is crudely created with what might be called a haphazzard effort.`n`n");
			output("`&Peter `2looks at your `rEa`vst`1er `&egg `2skeptically, `6\"I can tell you put a lot of, err, effort into this...\"`n");
			output("`6\"I suppose I have seen worse, just not recently.\"`n");
			output("`6\"Well, you did your best, right?\"`n");
			output("`6\"Hopefully you'll do better next time...\"`n`n");
			output("`2Disappointed, you head back to the other villagers.");
		}else{ //11 to 20, 9:30, 3:10
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
			debuglog("won $cost gold from decorating an Easter egg.");
			output("`2Your `rEa`vst`1er `&egg `2is created but looks rather average.`n`n");
			output("`&Peter `2looks at your `rEa`vst`1er `&egg `2and says, `6\"Not bad...");
			output("`6This is relatively good, really.\"`n");
			output("`6\"A very nice attempt, I must say...");
			output("`6With a little more intricacy, this could easily win First Prize.\"`n`n");
			output("`&Peter `2tosses you a small bag of `^gold`2.`n`n");
			output("`2You head back to the crowd having won back your `^%s gold`2.",$cost);
		}
	}
	page_footer();
}
?>
