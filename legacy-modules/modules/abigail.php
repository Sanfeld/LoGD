<?php
// addnews ready
// translator ready
// mail ready

/* Abigail the Street Hawker */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 23 Aug 2004 */

// default settings add average 6 charm points per 10 gems spent

///Same-gender tolerance fix by Kalisiin coding as TGTarheel on 07/16/2017

if ($_GET['op']=="download"){ // this offers the module on every server for download
	$dl=join("",file("abigail.php"));
	echo $dl;
}else{

function abigail_getmoduleinfo(){
	$info = array(
		"name"=>"Abigail the Street Hawker",
		"version"=>"4.0",
		"author"=>"Shannon Brown, changes by Christian Rutsch and Oliver Brendel, upgrade by DaveS, same-gender tweak by TGTarheel",
		"category"=>"Village Specials",
		"download"=>"modules/abigail.php?op=download",
		"requires"=>array(
			"lovers" => "1.0|Eric Stevens, core_module",
		),
		"settings"=>array(
			"Abigail the Street Hawker - Settings,title",
			"cost"=>"Number of gems the items cost,int|2",
			"charmchance"=>"What is the chance that the partner will like the gift?,range,5,100,5|80",
			"marriagepoints"=>"How many flirtpoints will a present bring if liked?,int|10",
		),
		"prefs"=>array(
			"Abigail the Street Hawker User Preferences,title",
			"bought" =>"Was a gift boight?, bool|0",
			"liked" =>"Was the gift liked?, bool|0",
			"partner" =>"Who is the player's partner?|",
			"gender" =>"What gender is the player's partner?|",
			"trinket" =>"What is the trinket offered?|",
		)
	);
	return $info;
}

function abigail_install(){
	module_addhook("newday");
	// we only want this to happen if they haven't seen her already today
	module_addeventhook("village","return 50;");
	return true;
}

function abigail_uninstall(){
	return true;
}

function abigail_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
	
		$bought = legacy_get_module_pref("bought");
			if ($bought == 1) {
			$mate = legacy_get_module_pref("partner");
			output("`n`n`5Just as you get ready to set off for the day, a messenger boy hands you a note from %s",$mate);
		$liked = legacy_get_module_pref("liked");
			if ($liked == 1) {
				output("\"`%What a wonderful surprise! Your gift was very thoughtful! I shall show everyone!\"`n`n`^You gain some charm!`n");
				$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);
			} else{
				output("\"`%I can't believe you think you can win my approval with a cheap gift like that!\"`n`n`^You `\$lose`^ some charm.`n");
				if ($session['user']['charm']>2){
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
				} else $session['user']['charm'] = 0;
			}
		}
		
		legacy_set_module_pref ("bought",0);
		legacy_set_module_pref ("liked",0);
		break;
	}
	return $args;
}

function abigail_runevent($type) {
	global $session;
	$from = "village.php?";
	$session['user']['specialinc'] = "module:abigail";
	$cost=legacy_get_module_setting("cost");
	require_once("./lib/partner.php");
	$systempartner=get_partner();
	$partner = db_fetch_assoc(db_query("SELECT name FROM ".db_prefix("accounts")." WHERE acctid = {$session['user']['marriedto']}"));
	$op = httpget('op');
	$bought = legacy_get_module_pref("bought");
	if ($bought == 0) {
	if ($partner['name'] <> ""){
		$pgender = db_fetch_assoc(db_query("SELECT sex FROM ".db_prefix("accounts")." WHERE acctid = {$session['user']['marriedto']}"));
		$partnersex = $pgender['sex'];
		$pname = $partner['name'];
		legacy_set_module_pref("partner",$pname);
		
			if ($partnersex == 0){
				$gender = "Male";
				}
			if ($partnersex == 1){
				$gender = "Female";
				} else {}
		legacy_set_module_pref("gender",$gender);
		}
	else {
		legacy_set_module_pref("partner",$systempartner);
		$plyrsex = $session['user']['sex'];
			if ($plyrsex == 0) {
				$gender = "Female";
				}
			if ($plyrsex == 1) {
				$gender = "Male";
				} else {}
		legacy_set_module_pref("gender",$gender);
		}
	
	$pname = legacy_get_module_pref("partner");
		
		if ($op == "") {
			$psex = legacy_get_module_pref("gender");
			
				if ($psex == "Male") {
					$gift = array(
					"pair of cufflinks",
					"leather belt",
					"hat",
					"pair of boots",
					);
				}else 
					
				if ($psex == "Female"){
					$gift = array(
					"pair of earrings",
					"pair of satin slippers",
					"jeweled necklace",
					"pretty bracelet",
					);
				} 
		$gift = legacy_translate_inline($gift);
		$trinket = $gift[e_rand(0, count($gift)-1)];
		legacy_set_module_pref("trinket",$trinket);

		output("`7While you are wandering idly, minding your own business, you are approached by a diminutive elf in a green cloak. `n`n");
		$greeting = legacy_translate_inline($session['user']['sex']?"Madam":"Sir");
		output("\"`&Happy Day to ye, %s!", $greeting);
		output("Can I interest you in a lovely %s for somebody special?", $trinket);
		output("It's a fine gift, crafted with care and skill! And, for you, only `%%s`& gem`%",$cost,legacy_translate_inline($cost>1?"s":""));
		output_notl("`7\"`n`n");
		output("`7You survey the %s, admiring the fine craftsmanship, and try to imagine %s`7 wearing such a gift.",$trinket,$pname);
		legacy_addnav("Purchase this gift",$from."op=shop");
		legacy_addnav("Don't buy anything",$from."op=nope");
	}elseif($op=="nope"){
		output("`7You decide not to buy the %s from Abigail.`n`n`7You're sure that %s`7 wouldn't like something like that, anyway.`n",$trinket,$pname);
	}elseif($session['user']['gems']<$cost){
		output("`7Abigail stares at");
		$gems=$session['user']['gems'];
		if($gems==0) output("your empty");
		else output("the %s gems%s in your",$gems,legacy_translate_inline($gems>1?"s":""));
		output("hand.`n`n`7How can you buy `^%s`7 a gift without enough gems?",$pname);
		legacy_addnav("Walk Away",$from."op=leave");
	}elseif($op=="shop"){
		villagenav();
		legacy_set_module_pref("bought",1);
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
		debuglog("spent $cost gems on a gift for their lover");
		$trinket = legacy_get_module_pref("trinket");
		output("`7Agreeing to buy the %s, you hand over the %s gem%s.`n`n",$trinket, $cost,legacy_translate_inline($cost>1?"s":""));
		$likechance = (e_rand(1,100));
		$charmchance=legacy_get_module_setting("charmchance");
		if ($likechance<=$charmchance) {
		legacy_set_module_pref("liked",1);
		} else {
		legacy_set_module_pref("liked",0);
		}
		if ($partner['name'] <> "") {
			$trinket = legacy_get_module_pref("trinket");
			output("`7Abigail promises to have the %s delivered to %s`7 right away.`n`n", $trinket, "`^".$partner['name']);
			output("`7You can't wait to find out what %s`7 thinks of the gift!", "`^".$partner['name']);
			require_once("lib/systemmail.php");
			$ehepartner=$session['user']['marriedto'];
			$subject = array("`%Abigail delivers you a present!");
			$likeit = legacy_get_module_pref("liked");
			if ($likeit != 0){
			   $body = array("%s `^sent you %s`^ as a present.. You really like it!",$session['user']['name'],$trinket);
				if (is_module_active('marriage')) {
					require_once("./modules/marriage/marriage_func.php");
					marriage_modifyflirtpoints($ehepartner,legacy_get_module_setting('marriagepoints'));
				}
			}else $body = array("%s `^sent you %s`^ as a present.. You don't like it at all!",$session['user']['name'],$trinket);
			systemmail($ehepartner, $subject, $body, 0);
		} else {
			$trinket = legacy_get_module_pref("trinket");
			output("`7Abigail promises to have the %s delivered to %s`7 right away.`n`n", $trinket, $systempartner);
			output("`7You can't wait to find out what %s`7 thinks of the gift!", $systempartner);
		}
	}
} else {
		output("`7You see a street vendor hawking wares.  Having already bought something today, you pass her by.");
		}
	if ($op == "leave") output("`5Not having any gems to buy a gift for %s`5, you wander sadly away.`n`n", "`^".$pname);
	if ($op != "")  $session['user']['specialinc'] = "";
}
}
?>