<?php
function racedarkpixie_getmoduleinfo(){
$info = array(
"name"=>"Race - Dark Pixie",
"version"=>"1.1",
"author"=>"Justin (Diego) Holland - Built with Module Builder by `3Lonny Luberts`0",
"category"=>"Races",
"download"=>"",
"settings"=>array(
"Dark Pixie Race Settings,title",
"minedeathchance"=>"Percent chance for Dark Pixies to die in the mine,range,0,100,1|40",
"goldgemchance"=>"Percent chance for Dark Pixies to find a gem on battle victory,range,0,100,1|5",
"goldgemmessage"=>"Message to display when finding a gem|`&Your Dark Pixie senses tingle, and you notice a `%gem`&!",
"goldloss"=>"How much less gold (in percent) do the Dark Pixies find?,range,0,100,1|15",
"mindk"=>"How many DKs do you need before the race is available?,int|0",
),
);
return $info;
}

function racedarkpixie_install(){
if (!is_module_installed("racedarkelf")) {
output("The Dark Pixie choose to live with dark elfs. You must install that race module.");
return false;
}

module_addhook("chooserace");
module_addhook("setrace");
module_addhook("newday");
module_addhook("charstats");
module_addhook("raceminedeath");
module_addhook("battle-victory");
module_addhook("creatureencounter");
module_addhook("pvpadjust");
module_addhook("adjuststats");
module_addhook("racenames");
return true;
}

function racedarkpixie_uninstall(){
global $session;
$sql = "UPDATE " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Dark Pixie'";
db_query($sql);
if ($session['user']['race'] == 'Dark Pixie')
$session['user']['race'] = RACE_UNKNOWN;
return true;
}

function racedarkpixie_dohook($hookname,$args){
global $session,$resline;

if (is_module_active("racedarkelf")) {
$city = legacy_get_module_setting("villagename", "racedarkelf");
} else {
$city = getsetting("villagename", LOCATION_FIELDS);
}
$race = "Dark Pixie";
switch($hookname){
case "racenames":
$args[$race] = $race;
break;
case "pvpadjust":
if ($args['race'] == $race) {
$args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num((2+floor(legacy_num($args['creaturelevel'])/5)));
}
break;
case"adjuststats":
if ($args['race'] == $race) {
$args['attack'] = legacy_num($args['attack']) + legacy_num( (2+floor(legacy_num($args['level'])/5)));
}
break;
case "raceminedeath":
if ($session['user']['race'] == $race) {
$args['chance'] = legacy_get_module_setting("minedeathchance");
$args['racesave'] = "Fortunately your Dark Pixie skills let you escape unscathed.`n";
$args['schema']="module-racedarkpixie";
}
break;
case "charstats":
if ($session['user']['race']==$race){
addcharstat("Vital Info");
addcharstat("Race", legacy_translate_inline($race));
}
break;
case "chooserace":
if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
break;
output("In the city of Kemsley, your race of `5Dark Pixies`0, ", true);
legacy_addnav("`5Dark Pixie`0","newday.php?setrace=$race$resline");
legacy_addnav("","newday.php?setrace=$race$resline");
break;
case "setrace":
if ($session['user']['race']==$race){
output("`&As a Dark Pixie, your amazing dark powers allow you to attack very quickly.`n");
output("You gain extra attack!`n");
output("`%As a dark pixie you can sense were certain riches are.`n");
if (is_module_active("cities")) {
if ($session['user']['dragonkills']==0 &&
$session['user']['age']==0){
legacy_set_module_setting("newest-$city",
$session['user']['acctid'],"cities");
}
legacy_set_module_pref("homecity",$city,"cities");
if ($session['user']['age'] == 0)
$session['user']['location']=$city;
}
}
break;
case "battle-victory":
if ($session['user']['race'] != $race) break;
if ($args['type'] != "forest") break;
if ($session['user']['level'] < 15 &&
e_rand(1,100) <= legacy_get_module_setting("goldgemchance")) {
output(legacy_get_module_setting("goldgemmessage")."`n`0");
$session['user']['gems']++;
//debuglog("found a gem when slaying a monster, for being a Dark Pixie.");
}
break;

case "creatureencounter":
if ($session['user']['race']==$race){

racedarkpixie_checkcity();
$loss = (100 - legacy_num(legacy_get_module_setting("goldloss")))/100;
$args['creaturegold']=round(legacy_num($args['creaturegold'])*legacy_num($loss),0);
}
break;
case "newday":
if ($session['user']['race']==$race){
racedarkpixie_checkcity();
apply_buff("racialbenefit",array(
"name"=>"`4Black Magic`0",
"atkmod"=>"(<attack>?(1+((2+floor(<level>/5))/<attack>)):0)",
"badguydmgmod"=>1.05,
"allowinpvp"=>1,
"allowintrain"=>1,
"rounds"=>-1,
"schema"=>"module-racedarkpixie",
)
);
}
break;
}

return $args;
}

function racedarkpixie_checkcity(){
global $session;
$race="Dark Pixie";
if (is_module_active("racedarkelf")) {
$city = legacy_get_module_setting("villagename", "racedarkelf");
} else {
$city = getsetting("villagename", LOCATION_FIELDS);
}

if ($session['user']['race']==$race && is_module_active("cities")){
if (legacy_get_module_pref("homecity","cities")!=$city){
legacy_set_module_pref("homecity",$city,"cities");
}
}
return true;
}

function racedarkpixie_run(){
}
?>
