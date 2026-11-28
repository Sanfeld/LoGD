<?php 
function specialtymoonmage_getmoduleinfo(){
	$info = array(
		"name" => "Specialty - Night Mage",
		"author" => "`6D`ty`&l`ta`6n `&& `RSerena",
		"version" => "1.0",
		"download" => "http://dragonprime.net/users/Dylan/specialtynightmage.zip",
		"category" => "Specialties",
		"settings"=>array(
			"Specialty - Night Mage Settings,title",
			"mindk"=>"Minimum DK for specialty,int|25",
		),
		"prefs" => array(
			"Specialty - Night Magic User Prefs,title",
			"skill"=>"Skill points in Moon Magic,int|0",
			"uses"=>"Uses of Moon Magic allowed,int|0",
		),
	);
	return $info;
}

function specialtymoonmage_install(){
$specialty="NM";
module_addhook("apply-specialties");
module_addhook("choose-specialty");
module_addhook("dragonkill");
module_addhook("fightnav-specialties");
module_addhook("incrementspecialty");
module_addhook("newday");
module_addhook("pointsdesc");
module_addhook("set-specialty");
module_addhook("specialtycolor");
module_addhook("specialtymodules");
module_addhook("specialtynames");
return true;
}

function specialtymoonmage_uninstall(){
$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='NM'";
db_query($sql);
return true;
}

function specialtymoonmage_dohook($hookname,$args){
global $session,$resline;
tlschema("fightnav");

	$spec = "NM";
	$name = "Night Mage";
	$ccode = "`L";

switch ($hookname) {

case "apply-specialties":
$skill = httpget('skill');
$l = httpget('l');
if ($skill==$spec){
if (legacy_get_module_pref("uses") >= $l){
switch($l){
	
case 1:
apply_buff('ts1',array(
"startmsg"=>"`#You feel the stars up above make you stronger.",
"name"=>"`#Star Power",
"rounds"=>20,
"wearoff"=>"`#The stars feel you need their help no more.",
"roundmsg"=>"`#The stars make you feel stronger",
"badguyatkmod"=>0.9,
"badguydefmod"=>0.7,
"schema"=>"module-specialtymoonmage"
));
break;

case 2:
apply_buff('ts2',array(
"startmsg"=>"`#The sun decides to respond to your call and help you.",
"name"=>"`#Sundown Power",
"rounds"=>40,
"wearoff"=>"`#The sunlight fades.",
"minioncount"=>8,
"minbadguydamage"=>15,
"maxbadguydamage"=>20,
"effectmsg"=>"`#The sun burns {badguy} `#for {damage} `#damage.",
"effectnodmgmsg"=>"`#The sun's rays does not reach the enemy.",
"schema"=>"module-specialtymoonmage"
));
break;

case 3:
apply_buff('ts3', array(
"startmsg"=>"`#The moonlight will help you.",
"name"=>"`#Moonbeam Regeneration",
"rounds"=>25,
"wearoff"=>"`#The moonlight fades.",
"roundmsg"=>"`#The moonlight heals your wounds.",
"regen"=>20,
"schema"=>"module-specialtymoonmage"
));
break;

case 5:
apply_buff('ts5',array(
"startmsg"=>"`#The moon empowers you.",
"name"=>"`#Moon Power",
"rounds"=>40,
"wearoff"=>"`#The moon leaves you to fight on your own.",
"atkmod"=>1.5,
"defmod"=>1.5,
"roundmsg"=>"`#The moon empowers you.",
"schema"=>"module-specialtymoonmage"
));
break;
}

legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
}else{
apply_buff('ts0', array(
"startmsg"=>"Your attempt to use a skill failed!",
"rounds"=>1,
"schema"=>"specialtymoonmage"
));
}
}
break;

case "choose-specialty":
if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0') {
if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk")) break;
legacy_addnav("`b$ccode$name`0`b","newday.php?setspecialty=".$spec."$resline");
$t1 = legacy_translate_inline("You feel stronger at the full moon. Your magic is much more powerful at night.");
$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
legacy_rawoutput("<a class='link' href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
legacy_addnav("","newday.php?setspecialty=$spec$resline");
}
break;

case "dragonkill":
legacy_set_module_pref("uses", 0);
legacy_set_module_pref("skill", 0);
break;

case "fightnav-specialties":
$uses = legacy_get_module_pref("uses");
$script = $args['script'];
if ($uses > 0) {
	legacy_addnav(array("$ccode$name (%s points)`0", $uses), "");
	legacy_addnav(array("$ccode &#149; Star Power`7 (%s)`0", 1),
	$script."op=fight&skill=$spec&l=1", true);
	}
if ($uses > 1) {
	legacy_addnav(array("$ccode &#149; Sun Power`7 (%s)`0", 2),
	$script."op=fight&skill=$spec&l=2",true);
	}
if ($uses > 2) {
	legacy_addnav(array("$ccode &#149; Moonlight Regenaration`7 (%s)`0", 3),
	$script."op=fight&skill=$spec&l=3",true);
	}
if ($uses > 4) {
	legacy_addnav(array("$ccode &#149 Moon Power`7 (%s)`0", 5),
	$script."op=fight&skill=$spec&l=5",true);
	}
break;

case "incrementspecialty":
if($session['user']['specialty'] == $spec) {
	$new = legacy_num(legacy_get_module_pref("skill")) + 1;
	legacy_set_module_pref("skill", $new);
	$name = legacy_translate_inline($name);
	$c = $args['color'];
	output("`n%sYou gain a level in `&%s%s to `#%s%s!",$c, $name, $c, $new, $c);
	$x = legacy_num($new) % 3;
	if ($x == 0){
		output("`n`LYou gain an extra use point!`n");
		legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
		} else {
			if (3-legacy_num($x) == 1) {   
				output("`n`LOnly 1 more skill level until you gain an extra use point!`n");
				} else {   
					output("`n`LOnly %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
					}
				}
				output_notl("`0");
}
break;

case "newday":
$bonus = getsetting("specialtybonus", 1);
if($session['user']['specialty'] == $spec) {
	$name = legacy_translate_inline($name);
	if ($bonus == 1) {
		output("`n`#For being interested in %s%s`#, you receive `^1`# extra `&%s%s`# use for today. Use your magic well!`0`n", $ccode, $name, $ccode, $name);
		} else {
			output("`n`#For being interested in %s%s`#, you receive `^%s`# extra `&%s%s`# uses for today.`0`n", $ccode, $name, $bonus, $ccode, $name);
			}
}
$amt = (int)(legacy_num(legacy_get_module_pref("skill")) / 3);
if ($session['user']['specialty'] == $spec) $amt = legacy_num($amt) + legacy_num($bonus);
legacy_set_module_pref("uses", $amt);
break;

case "set-specialty":
if($session['user']['specialty'] == $spec) {
	page_header($name);
	output("As a night mage, you have always worshipped the moons and so have your ancestors generations before that. You pray every day of the full moon and your magic is replenished every night.");
}
break;

case "specialtycolor":
$args[$spec] = $ccode;
break;

case "specialtymodules":
$args[$spec] = "specialtymoonmage";
break;

case "specialtynames":
$args[$spec] = legacy_translate_inline($name);
break;

}
return $args;
}

function specialtymoonmage_run(){
}
 
?>