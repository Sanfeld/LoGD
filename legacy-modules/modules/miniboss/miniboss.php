<?php
global $session;
$op = httpget('op');
$dks=$session['user']['dragonkills'];
$type=ceil(legacy_num($dks)/10);
if ($type>10) $type=10;
$num=legacy_num($dks)-((floor(legacy_num($dks)/10))*10);
$prefix=array("`\$Fire ","`QOrange ","`^Yellow ","`6Gold ","`2Green ","`@Forest ","`#Ocean ","`3Sky ","`&Snow ","`)Death ");
$name=legacy_get_module_setting("monster".$type);
$color=$prefix[$num];
$header=legacy_color_sanitize($prefix[$num]);
page_header("%s%s",$header,$name);
if ($op=="enter"){
	output("`b`c%s %s Encounter`b`c",$color,$name);
	output("`n`0There's a %s %s`0 that has been threatening the safety of the kingdom.  You realize that this will be a good test of your skills and a source of glory for your name!",$color,$name);
	output("`n`nIt will not be an easy battle, so you should be at your best.");
	output("`n`nAre you  ready?");
	legacy_addnav("Yes","runmodule.php?module=miniboss&op=attack");
	legacy_addnav("No","forest.php");
}
if ($op=="traintoboss"){
	page_header("Bluspring's Warrior Training");
	output("`b`cBluspring's Warrior Training`b`c");
	output("`^'I see that you're here  for training.  Unfortunately, I cannot train you right now.  There are bigger problems in the kingdom.'");
	output("`n`n`^'Currently, there is a %s %s `^attacking innocent villagers and we need your help.  Go to the forest and seek out this bane.",$color,$name);
	output("When you return, we'll be ready to resume your training.'");
	villagenav();
}
if ($op=="forcedfight"){
	output("`b`c%s %s Encounter`b`c",$color,$name);
	output("`n`%Before you get a chance to think about what's going on in the world, you're attacked by a %s %s`%!",$color,$name);
	legacy_addnav(array("Fight the %s %s",$color,$name),"runmodule.php?module=miniboss&op=attack");
}
if ($op=="finish"){
	output("`b`c%s %s Defeated!`b`c",$color,$name);
	$expmultiply = e_rand(7,10);
	$expbonus=legacy_num($session['user']['dragonkills'])*4;
	$expgain =(legacy_num($session['user']['level'])*legacy_num($expmultiply)+legacy_num($expbonus));
	$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
	output("`n`%Congratulations! You have helped the kingdom by destroying the %s %s`%.",$color,$name);
	output("`n`nYou gain `^%s`% experience.",$expgain);
require_once("modules/lib/itemhandler.php");
$tok = legacy_get_module_setting ("id","vixen");
$reward = e_rand(1,4);
add_item ((int)$tok,(int)$reward);
$item=(e_rand(1,100));
if ($item > 93) {
$prize = 48;
$prizename = "`1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`0";
}elseif ($item >87){
$prize = 47;
$prizename = "`QCarving Certificate`0";
}elseif ($item >81){
$prize = 43;
$prizename = "`^Lucky Dip `@Voucher`0";
}elseif ($item >75){
$prize = 37;
$prizename = "`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`0";
}elseif ($item >68){
$prize = 31;
$prizename = "`!Elixir of Intelligence`0";
}elseif ($item >62){
$prize = 26;
$prizename = "`\$Draft `qof Living `\$Death`0";
}elseif ($item >56){
$prize = 25;
$prizename = "`QTorment Tonic`0";
}elseif ($item >50){
$prize = 24;
$prizename = "`qBurnt Offering`0";
}elseif ($item >43){
$prize = 20;
$prizename = "`QT`&r`qa`&i`2l `&M`Qi`&x`0";
}elseif ($item >37){
$prize = 16;
$prizename = "`2Herbs`0";
}elseif ($item >31){
$prize = 14;
$prizename = "`#Moon Dew`0";
}elseif ($item >24){
$prize = 108;
$prizename = "`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`0";
}elseif ($item >18){
$prize = 109;
$prizename = "`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`0";
}elseif ($item >12){
$prize = 110;
$prizename = "`GPruning `)Shears`0";
}elseif ($item >6){
$prize = 111;
$prizename = "`tFine-Grain Sand`0";
}else{
$prize =12;
$prizename = "`\$Red Bull`0";
}
add_item($prize);
output("Searching the dead body of the %s %s, ",$color,$name);
output("`%you find a %s`%!!",$prizename);
output("`nYou also find %s `QValor `^Tokens`2!!",$reward);
	legacy_addnav("To the Forest","forest.php");
}
if ($op=="attack"){
	$monster=$color.$name;
	$weapon=legacy_get_module_setting("weapon".$type);
	$badguy = array(
		"creaturename"=>$monster,
		"creatureweapon"=>$weapon,
		"creaturelevel"=>legacy_num($session['user']['level'])+1,
		"creatureattack"=>legacy_num($session['user']['attack'])*legacy_num(legacy_get_module_setting("att".$type)),
		"creaturedefense"=>legacy_num($session['user']['defense'])*legacy_num(legacy_get_module_setting("def".$type)),
		"creaturehealth"=>round(legacy_num($session['user']['hitpoints'])*legacy_num(legacy_get_module_setting("hp".$type))),
		"diddamage"=>0);
	$session['user']['badguy']=createstring($badguy);
	$op="fight";
}
if ($op=="fight"){ $battle=true; }
if ($battle){       
	include("battle.php");  
	if ($victory){
		if ($session['user']['hitpoints'] < 1) {
		$session['user']['alive'] = true;
		$session['user']['hitpoints'] = 1;
		output("You realize how close this battle was, this was a worthy challenge!!");
		}else{}
		legacy_set_module_pref("miniboss",1);
		legacy_addnews("%s `@ has proven great strength and valor by ridding the kingdom of a %s`@. Hazzah!",$session['user']['name'],$badguy['creaturename']);
		output("`n`#You've killed the %s`#!!",$badguy['creaturename']);
		legacy_addnav("Continue","runmodule.php?module=miniboss&op=finish");
	}elseif($defeat){
		legacy_set_module_pref("miniboss",2);
		$exploss = round(legacy_num($session['user']['experience'])*legacy_num(legacy_get_module_setting("exp".$type))/100);
		output("`n`nYou have been defeated by a %s.  You have died.",$badguy['creaturename']);
		output("`n`n^All gold on hand has been lost!`n");
		output("`#You lose `^%s `#experience.",$exploss);
		output("`n`n`c`@`bYou may begin fighting again tomorrow.`c`b");
		legacy_addnav("Daily news","news.php");
		$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
		$session['user']['alive'] = false;
		$session['user']['hitpoints'] = 0;
		$session['user']['gold']=0;
		legacy_addnews("%s `@was killed trying to defend the kingdom from a %s`@.",$session['user']['name'],$badguy['creaturename']);
	}else{
		require_once("lib/fightnav.php");
		fightnav(true,false,"runmodule.php?module=miniboss");
	}
}
page_footer();
?>
