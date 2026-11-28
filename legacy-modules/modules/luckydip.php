<?php
// translator ready
// addnews ready
// mail ready

/* Lucky Dip */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 10th Nov 2004 */

require_once("lib/villagenav.php");
require_once("lib/http.php");

function luckydip_getmoduleinfo(){
	$info = array(
		"name"=>"Lucky Dip",
		"version"=>"1.0",
		"author"=>"Shannon Brown",
		"category"=>"Village",
		"download"=>"core_module",
		"settings"=>array(
			"Lucky Dip - Settings,title",
			"tryallowed"=>"How many tries may the player have?,int|3",
			"cost"=>"Price to play small?,int|2",
			"lcost"=>"Price to play large?,int|5",
			"luckydiploc"=>"Where does the stand appear,location|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"Lucky Dip - User Preferences,title",
			"trytoday"=>"How many times has the player tried today?,int|0",
		)
	);
	return $info;
}

function luckydip_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	return true;
}

function luckydip_uninstall(){
	return true;
}

function luckydip_dohook($hookname,$args){
	global $session;
	switch($hookname){
   	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == legacy_get_module_setting("luckydiploc")) {
				legacy_set_module_setting("luckydiploc", $args['new']);
			}
		}
		break;
   	case "newday":
		legacy_set_module_pref("trytoday",0);
		break;
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("luckydiploc")) {
			tlschema($args['schemas']['fightnav']);
			legacy_addnav($args['fightnav']);
			tlschema();
			legacy_addnav("Lucky Dip","runmodule.php?module=luckydip");
		}
		break;
	}
	return $args;
}

function luckydip_run() {
	global $session;
	$op = httpget('op');
	$cost=legacy_get_module_setting("cost");
	$lcost=legacy_get_module_setting("lcost");
	$tryallowed=legacy_get_module_setting("tryallowed");
	$trytoday=legacy_get_module_pref("trytoday");
	page_header("Lucky Dip Stand");
	output("`&`c`bElias' Lucky Dip`b`c");
	if ($trytoday>=$tryallowed){
		output("`n`7Much as you'd like to play again, Elias scowls at you and turns to the child beside you.");
		legacy_addnav("Leave","village.php");
	}elseif ($session['user']['gold']<$cost){ // less than 2
		output("`n`7Much as you'd like to play, your purse doesn't yield enough to pay for the privilege.");
		legacy_addnav("Leave","village.php");
	}elseif ($op==""){
		output("`n`7You begin to approach the Lucky Dip, peering into the bins with interest.");
		output("You dimly make out small colored packages in the darkness.");
		output("Elias stands behind the brightly-colored bins.`n`n");
		output("`&\"Hello traveler!");
		output("So you think yourself lucky?");
		output("There are many treasures in these boxes!\"`n`n");
		output("`7He motions to the smaller box, and then to the larger one.");
		output("`&\"%s gold for the small, %s for the large.",$cost,$lcost);
		output("Who knows what you will find?\"");
		legacy_addnav(array("Small (%s gold)",$cost),"runmodule.php?module=luckydip&op=small");
		legacy_addnav(array("Large (%s gold)",$lcost),"runmodule.php?module=luckydip&op=large");
		legacy_addnav("Leave","village.php");
	}elseif ($op=="small"  || ($session['user']['gold']>=$lcost && $op=="large")){
		$trytoday++;
		legacy_set_module_pref("trytoday",$trytoday);
		if ($op=="small") {
                $outcome = 50;
require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator == 1){
			$outcome = legacy_num($outcome) - legacy_num(10);
}else if($donator != 1){}
require_once("lib/buffs.php");
$has=has_buff("`^Felix Felicitas`0");
if ($has==true){
			$outcome = legacy_num($outcome) - legacy_num(10);
}else if ($has==false){}
			$dipchance=(e_rand(1,$outcome));
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
			debuglog("spent $cost gold on a lucky dip.");
			output("`n`7You hand Elias your %s gold, and reach one arm into the blue and white box.`n",$cost);
		}else{


////this coding, in here, accesses donator test function, and allows for different variables to be set for donors versus non-donors

///require_once("modules/lib/donator.php");
///$donator=donator_test();
///if ($donator == 1){
///$rnd = 25;
///}else{
///$rnd = 40;
///}
///$luckychance=(e_rand(1,$rnd));
///output("Random Variable: $luckychance");

/////end of donor versus non-donor donator test code function



                        $outcome = 25;
require_once("modules/lib/donator.php");
$donator=donator_test();
if ($donator == 1){
			$outcome = legacy_num($outcome) - legacy_num(5);
}else if($donator != 1){}
require_once("lib/buffs.php");
$has=has_buff("`Felix Felicitas`0");
if ($has==true){
			$outcome = legacy_num($outcome) - legacy_num(5);
}else if($has==false){}
			$dipchance=(e_rand(1,$outcome));
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($lcost);
			debuglog("spent $lcost gold on a lucky dip.");
			output("`n`7You hand Elias your %s gold, and reach one arm into the red and white box.`n",$lcost);
		}
		output("Dragging a package out, you unwrap it with excitement.`n");
		output("Elias smiles.`n`n");
		output("`&\"So you see, a treasure!");
		$gift=(e_rand(1,4));
		if ($dipchance==1){
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$item=(e_rand(1,100));
if ($item > 95) {
$prize = 54;
$prizename = "`@F`^i`@zz`^y L`@i`^f`@t`0";
}elseif ($item >88){
$prize = 45;
$prizename = "`&Skeleton `^Key`0";
}elseif ($item >81){
$prize = 55;
$prizename = "`^Star Mist`0";
}elseif ($item >77){
$prize = 31;
$prizename = "`1Elixir of Intelligence`0";
}elseif ($item >70){
$prize = 38;
$prizename = "`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`0";
}elseif ($item >64){
$prize = 20;
$prizename = "`QT`&r`qa`&i`2l `&M`Qi`&x`0";
}elseif ($item >57){
$prize = 16;
$prizename = "`2Herbs`0";
}elseif ($item >51){
$prize = 53;
$prizename = "`\$Qu`Qick `^Shot`0";
}elseif ($item >45){
$prize = 14;
$prizename = "`#Moon Dew`0";
}elseif ($item >39){
$prize = 25;
$prizename = "`QTorment Tonic`0";
}elseif ($item >32){
$prize =12;
$prizename = "`\$Red Bull`0";
}elseif ($item >26){
$prize =108;
$prizename = "`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`0";
}elseif ($item >20){
$prize =109;
$prizename = "`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`0";
}elseif ($item >14){
$prize =110;
$prizename = "`GPruning `)Shears`0";
}elseif ($item >7){
$prize =111;
$prizename = "`tFine-Grain Sand`0";
}else{
$prize = $tok;
$prizename = "`QValor `^Token`0";
}
add_item($prize);
			output("A treasure indeed!");
			output("I hope you shall keep it safe, noble warrior!\"`n`n");
			output("`7In your hands is %s`7!",$prizename);
			output("`7You're rather amazed to find such a treasure in a simple lucky dip!");
		}elseif ($gift==4){
			output("I hope you shall keep it safe, noble warrior!\"`n`n");
			output("`7In your hands is a `5gem`7!");
			$session['user']['gems']++;
		}elseif ($gift==3){
			output("I hope you shall spend it wisely!\"");
			output("`n`n`7You look down to find `^10 gold`7.");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(10);
		}elseif ($gift==2){
			output("You shall have hours of joy playing with such a treasure!\"");
			output("`n`n`7You look down to find a cheap children's toy.");
			output("`n`n`7You frown in annoyance, before handing it to the nearest small child, who is delighted.");
		}else{
			output("I hope you enjoy it!\"");
			output("`n`n`7You look down to find a small iced cookie.");
			output("`n`n`^You bite into it with joy!");
			// Don't let it heal them too far
			if ($session['user']['hitpoints'] <=
					legacy_num($session['user']['maxhitpoints'])*1.1) {
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) * legacy_num(1.05);
				output("`@You feel healthy!");
				$addturn=(e_rand(1,4));
				if ($addturn==1) {
					$session['user']['turns']++;
					output("`@You feel `@vigorous!");
				}
			}
		}
		legacy_addnav("Try again");
		legacy_addnav(array("Small (%s gold)",$cost),"runmodule.php?module=luckydip&op=small");
		legacy_addnav(array("Large (%s gold)",$lcost),"runmodule.php?module=luckydip&op=large");
		legacy_addnav("Leave","village.php");
	}elseif ($op!=""){		
		output("Elias looks at you with annoyance.`n`n");
		output("`&\"I told you!");
		output("That box costs %s to play!\"`n`n",$lcost);
		legacy_addnav("Leave","village.php");
	}
	page_footer();
}
?>
