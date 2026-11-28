<?php 
function specialtylunarianpowers_getmoduleinfo(){
$info = array(
"name" => "Specialty - Lunarian Powers",
"author" => "Zena Silverwinds`0",
"version" => "1.0",
"download" => "specialtylunarianpowers.zip",
"description"=>"Calling upon the ancient powers of the Moon Kingdom.",
"vertxtloc"=>"E:",
"category" => "Specialties",
"settings"=> array(
"Specialty - Lunarian Powers Settings,title",
"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
"cost"=>"How many points do you need before the specialty is available?,int|0",
),
"prefs" => array(
"Specialty - Lunarian Powers Skills User Prefs,title",
"skill"=>"Skill points in Lunarian Powers Skills,int|0",
"uses"=>"Uses of Lunarian Powers Skills allowed,int|0",
),
);
return $info;
}

function specialtylunarianpowers_install(){
$specialty="LP";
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

function specialtylunarianpowers_uninstall(){
$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='LP'";
db_query($sql);
return true;
}

function specialtylunarianpowers_dohook($hookname,$args){
global $session,$resline;
tlschema("fightnav");

$spec = "LP";
$name = "Lunarian Powers";
$ccode = "`7";
$cost = legacy_get_module_setting("cost");
$op69 = httpget('op69');

switch ($hookname) {

case "apply-specialties":
$skill = httpget('skill');
$l = httpget('l');
if ($skill==$spec){
if (legacy_get_module_pref("uses") >= $l){
switch($l){
case 1:
apply_buff('LP1', array(
"startmsg"=>"Using your understanding of the lunar cycles, you cast upon yourself a spell of the Ancient Lunarian Race.",
"name"=>"Lunarian Wisdom",
"rounds"=>"3",
"wearoff"=>"You spell falls into the Abysmal darkness, free from the lunar power of old.",
"lifetap"=>"1.9",
"atkmod"=>2.5,
"defmod"=>2.9,
"regen"=>round(legacy_num($session['user']['level'])+1),
"effectmsg"=>"The spell increases your attacks and defense and enables you to heal yourself.",
"schema"=>"specialtylunarianpowers"
));
break;
case 2:
apply_buff('LP2', array(
"startmsg"=>"Using your bloodline powers, you weaken {badguy} extensively.",
"name"=>"Powers of Ancient",
"rounds"=>"15",
"wearoff"=>"{badguy} breaks through your spell and releases itself, returning to its initial power",
"badguydefmod"=>"0",
"effectmsg"=>"With your spell upon it, {badguy} can barely move, amazed by your prowess and power.",
"maxbadguydamage"=>round(legacy_num($session['user']['level'])/2,0)+0,
"schema"=>"specialtylunarianpowers"
));
break;
case 3:
apply_buff('LP3', array(
"startmsg"=>"You call upon your ancestors. They send you a pack of hungering Wolves of the Moon. The wolves snarl and growl at {badguy}, ready to defend you.",
"name"=>"Wolves of the Moon",
"rounds"=>"7",
"wearoff"=>"The wolves back into the darkness, disappearing, leaving you alone with {badguy}",
"damageshield"=>"25",
"effectmsg"=>"The wolves attack {badguy} with their powers for {damage} damage",
"minioncount"=>round(legacy_num($session['user']['level'])/2)+7,
"maxbadguydamage"=>round(legacy_num($session['user']['level'])/2,0)+0,
"schema"=>"specialtylunarianpowers"
));
break;
case 5:
apply_buff('LP5', array(
"startmsg"=>"An enormous dragon appears from the skies, the mark of the moon upon its brow. With a mighty roar, it descends upon your enemy, causing {badguy} to freeze in terror and prevent from attacking you.",
"name"=>"Ancient Moon Dragon",
"rounds"=>"3",
"wearoff"=>"The Ancient Dragon disappears, leaving behind but a small glimmer of hope in your heart. You shall always remember how you were in awe of its power.",
"damageshield"=>"1.6",
"lifetap"=>"1.3",
"regen"=>legacy_num($session['user']['level'])+500,
"atkmod"=>"51",
"defmod"=>"55",
"badguydefmod"=>"0",
"effectmsg"=>"The Ancient Moon Dragon fights with you.  You feel INVINCIBLE!!",
//"minioncount"=>round($session['user']['level']/2)+9,
//"maxbadguydamage"=>round($session['user']['level']/2,0)+0,
"schema"=>"specialtylunarianpowers"
));
break;
}
legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) - legacy_num($l));
}else{
apply_buff('LP0', array(
"startmsg"=>"Your attempt to use a skill failed!",
"rounds"=>1,
"schema"=>"specialtylunarianpowers"
));
}
}
break;

case "choose-specialty":
if ($session['user']['dragonkills']>=legacy_get_module_setting("mindk")) {
if ($session['user']['specialty'] == "" ||
$session['user']['specialty'] == '0') {
legacy_addnav("`b$ccode$name`b`0","newday.php?setspecialty=".$spec."$resline");
$t1 = legacy_translate_inline("Staring at the moon every night. Your greatest pleasure was watching it cross the night sky.");
$t2 = legacy_appoencode(legacy_translate_inline("$ccode$name`0"));
legacy_rawoutput("<a class='link' href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br>");
legacy_addnav("","newday.php?setspecialty=$spec$resline");
}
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
legacy_addnav(array("%s%s (%s points)`0", $ccode, legacy_translate_inline($name), $uses), "");
legacy_addnav(array("%s &#149; Lunarian Wisdom`7 (%s)`0", $ccode, 1), 
$script."op=fight&skill=$spec&l=1", true);
}
if ($uses > 1) {
legacy_addnav(array("%s &#149; Powers of Ancient`7 (%s)`0", $ccode, 2),
$script."op=fight&skill=$spec&l=2",true);
}
if ($uses > 2) {
legacy_addnav(array("%s &#149; Wolves of the Moon`7 (%s)`0", $ccode, 3),
$script."op=fight&skill=$spec&l=3",true);
}
if ($uses > 4) {
legacy_addnav(array("%s &#149; Ancient Moon Dragon`7 (%s)`0", $ccode, 5),
$script."op=fight&skill=$spec&l=5",true);
}
break;

case "incrementspecialty":
if($session['user']['specialty'] == $spec) {
$new = legacy_num(legacy_get_module_pref("skill")) + 1;
legacy_set_module_pref("skill", $new);
$c = $args['color'];
$name=legacy_translate_inline($name);
output("`n%sYou gain a level in `&%s%s to `#%s%s!",
$c, $name, $c, $new, $c);
$x = legacy_num($new) % 3;
if ($x == 0){
output("`n`7You gain an extra use point!`n");
legacy_set_module_pref("uses", legacy_num(legacy_get_module_pref("uses")) + 1);
}else{
if (3-legacy_num($x) == 1) {
output("`n`7Only 1 more skill level until you gain an extra use point!`n");
} else {
output("`n`7Only %s more skill levels until you gain an extra use point!`n", (3-legacy_num($x)));
}
}
output_notl("`0");
}
break;

case "newday":
$bonus = getsetting("specialtybonus", 1);
if($session['user']['specialty'] == $spec) {
$name=legacy_translate_inline($name);
if ($bonus == 1) {
output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
} else {
output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
}
}
$amt = (int)(legacy_num(legacy_get_module_pref("skill")) / 3);
if ($session['user']['specialty'] == $spec) $amt++;
legacy_set_module_pref("uses", $amt);
break;

case "pointsdesc":
$cost = legacy_get_module_setting("cost");
if ($cost > 0){
$args['count']++;
$format = $args['format'];
$str = legacy_translate("The Lunarian Powers Specialty is availiable upon reaching %s Dragon Kills and %s points.");
$str = sprintf($str, legacy_get_module_setting("mindk"),$cost);
}
output($format, $str, true);
break;

case "set-specialty":
if($session['user']['specialty'] == $spec) {
page_header($name);
$session['user']['donationspent'] = legacy_num($session['user']['donationspent']) + legacy_num($cost);
output("`7Upon examining your past, you remember staring at the moon night after night, basking in its silver glow. After a while, you had begun having dreams of living on the moon as a subject. Then, upon your eighteenth birthday, you found that you were having dreams of being royalty of the Moon Kingdom. ");
}
break;

case "specialtycolor":
$args[$spec] = $ccode;
break;

case "specialtymodules":
$args[$spec] = "specialtylunarianpowers";
break;

case "specialtynames":
$pointsavailable = legacy_num($session['user']['donation']) - legacy_num($session['user']['donationspent']);
if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= legacy_get_module_setting("mindk") || legacy_get_module_setting("cost") <= $pointsavailable){
$args[$spec] = legacy_translate_inline($name);
}
break;

}
return $args;
}

function specialtylunarianpowers_run(){
}

 
?>