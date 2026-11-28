<?php

function moneytree_getmoduleinfo() {
	$info = array(
		"name"=>"Money Tree",
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix",
		"version"=>"0.75",
		"category"=>"Forest Specials",
		"description"=>"Find a tree with golden leaves!",
		"download"=>"http://www.freewebs.com/brokenpremise/moneytree.zip",
	);
	return $info;
}

function moneytree_install() {
	module_addeventhook("forest", "return 80;");
	return true;
}

function moneytree_uninstall() {
	return true;
}

function moneytree_dohook($hookname,$args) {
	return $args;
}

function moneytree_runevent($type,$link) {
	global $session;
	page_header("The Money Tree");
	$session['user']['specialinc'] = "module:moneytree";
	$from = "forest.php?";
	$op = httpget('op');

	if ($op=="" || $op=="search") {
		output("`2As you approach a clearing, you see something that makes you shake your head in disbelief - a tree with `^golden leaves`2!");
		output("It seems too good to be true... but what harm is there in looking?");

		legacy_addnav("Investigate", $from."op=look");
		legacy_addnav("Run away!", $from."op=leave");
	}

	elseif ($op=="look") {
		$chance = e_rand(1, $session['user']['level']);
		if ($chance <= 5) {//safe through level 5
			$gold = e_rand(legacy_num($session['user']['level'])*3, legacy_num($session['user']['level'])*15) + 25;
			$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
			$session['user']['specialinc'] = "";
			output("`2The tree's leaves seem to be made of actual `^gold`2. You remove your foot gear and get down to calculating.");
			output("`n`nIt seems they're worth `^%s gold `2in coins!", $gold);
			legacy_addnav("Return to the Forest", "forest.php");
		}
		else {
			output("`2It seems that the 'leaves' are pancakes, light and `^golden`2.");
			output("Baffled, you reach out to take one, and a bunch of nasty-looking men leap out of their hiding spots!");
			output("Seeing the manacled chains some of them wield, you understand that they are slavers.");
			legacy_addnav("Fight the Slavers!", $from."op=attack");
		}
	}

	elseif ($op=="leave") {
		output("Whatever it is, your decide it's too suspicious and leave it for the next warrior to deal with.");
	}

	elseif ($op=="attack") {
		$badguy = array(
			"creaturename"=>"Slavers",
			"creaturelevel"=>legacy_num($session['user']['level']) + e_rand(-1,1),
			"creatureweapon"=>"Chains, shackles, and false promises",
			"creatureattack"=>legacy_num($session['user']['attack']) + 1,
			"creaturedefense"=>$session['user']['defense'],
			"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints']) * 1.1, 0),
			"creaturegold"=>0,
			"creatureexp"=>0,
			"diddamage"=>0,
			"didsurprise"=>1
		);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
		httpset('op', "fight");
	}

	if ($op=="fight") {
		$battle = true;
	}

	if ($battle) {
		include_once("battle.php");
		if ($victory) {
			output("`n`2Some of the slavers lay unconscious nearby, the others can be heard running away through the forest.");
			output("You feel good about beating them, but you know it's not the end.");
			output("`n`nYou know a specialty shop where you can sell their chains for `%a gem`2, so you got something for your troubles.");
			output("It's a shame about the tree, though, you think to yourself, but the pancake tastes good.");

			$badguy=array();
			$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( 1);
			$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( 10);
			$session['user']['specialinc'] = "";
			$session['user']['badguy'] = "";
			legacy_addnews("`0A bunch of slavers ran from %s `0in the forest!", $session['user']['name']);
			legacy_addnav("Return to the Forest", "forest.php");
		}
		elseif ($defeat) {
			output("As you lie helpless, you hear the jeers of the slavers.");
			output("They decide you're not worth their time, but they take your money and leave some ugly bruises in exchange.");

			$session['user']['hitpoints'] = 1;
			$session['user']['gold'] = 0;
			$session['user']['charm'] = legacy_num($session['user']['charm']) - legacy_num( 2);
			$session['user']['specialinc'] = "";
			legacy_addnews("%s `0was beaten by slavers in the forest.", $session['user']['name']);
			legacy_addnav("Crawl Back to the Forest","forest.php");
		}
		else {
			require_once("lib/fightnav.php");
			fightnav(true,false);
		}
	}
}

function moneytree_run() {}

?>