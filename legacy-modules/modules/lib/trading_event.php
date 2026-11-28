<?php
global $session;
$op = httpget('op');
page_header("Robbers");
output("`@`c`bA Band of Robbers`b`c`n");
output("You are being robbed, by a band of robbers!");
if ($op==""){
	$badguy = array(        "creaturename"=>"`@Band of Robbers`0"
                                ,"creaturelevel"=>0
                                ,"creatureweapon"=>"Swords"
                                ,"creatureattack"=>1
                                ,"creaturedefense"=>2
                                ,"creaturehealth"=>2
                                ,"diddamage"=>0);


                                //buff badguy up a little
                                $userlevel=legacy_num($session['user']['level']) + 1;
                                $userattack=legacy_num($session['user']['attack'])+e_rand(1,3);
                                $userhealth=legacy_num($session['user']['hitpoints'])*legacy_num(legacy_get_module_setting('robberhp'));
                                $userdefense=legacy_num($session['user']['defense'])+e_rand(1,3);
                                $badguy['creaturelevel']= legacy_num($badguy['creaturelevel']) + legacy_num($userlevel);
                                $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num($userattack);
                                $badguy['creaturehealth']=$userhealth;
                                $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num($userdefense);
                                $session['user']['badguy']=createstring($badguy);
	$session['user']['specialinc']="module:trading";
output("What would you like to do?");
legacy_addnav("Fight","forest.php?op=fight");
legacy_addnav("Run","forest.php?op=fight");
legacy_addnav("Give them what they want","forest.php?op=give");
}
if ($op=="win"){
	$session['user']['specialinc']="";
	redirect("forest.php");
}
if ($op=="fight"){
$battle=true;

// battle him                               
if ($battle){
    include_once ("battle.php");
    $session['user']['specialinc']="module:trading";
        if ($victory){
                output("You have beaten `^%s.",$badguy['creaturename']);
                $badguy=array();
                $session['user']['badguy']="";
                legacy_addnav("Continue","forest.php?op=win");
	}
	elseif ($defeat){
         		output("As you hit the ground `^%s take your stuff.",$badguy['creaturename']);
                legacy_addnews("`% %s`5 has been slain when %s fought %s.",$session['user']['name'],legacy_translate_inline($session['user']['sex']?"she":"he"),$badguy['creaturename']);
                $badguy=array();
                $session['user']['badguy']="";  
                $session['user']['hitpoints']=0;
                legacy_addnav("Continue","forest.php?op=lost");
	}
	else{
                fightnav(true,false);
	}
}
}
if ($op=="lost" or $op=="give"){
$name = $session['user']['name'];
$inventory=0;
$fox=legacy_get_module_pref('fox');
	$inventory=legacy_get_module_pref('fox');
	$fish=legacy_get_module_pref('fish');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('fish')));
	$worms=legacy_get_module_pref('worms');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('worms')));
	$bat=legacy_get_module_pref('bat');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('bat')));
	$newt=legacy_get_module_pref('newt');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('newt')));
	$dog=legacy_get_module_pref('dog');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('dog')));
	$frog=legacy_get_module_pref('frog');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('frog')));
	$wort=legacy_get_module_pref('wort');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('wort')));
	$heads=legacy_get_module_pref('heads');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('heads')));
	$wool=legacy_get_module_pref('wool');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('wool')));
	$cloth=legacy_get_module_pref('cloth');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('cloth')));
	$leather=legacy_get_module_pref('leather');
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('leather')));
legacy_addnews("%s was robbed in the forest by a band of robbers!",$name);
output("They have taken:`n");
$number = e_rand(1,3);
if ($number > 1 and $inventory > 0){
$robbed = e_rand(1,$inventory);
$number = e_rand(1,4);
// rob expensive stuff first
if ($number > 3){
	if (legacy_get_module_pref('leather') > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('leather')) $steal=legacy_get_module_pref('leather');
	legacy_set_module_pref('leather', (legacy_num(legacy_get_module_pref('leather')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Leather to the robbers!",$name,$steal);
	output("`4%s - Leather`n",$steal);
}
if (legacy_get_module_pref('cloth') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('cloth')) $steal=legacy_get_module_pref('cloth');
	legacy_set_module_pref('cloth', (legacy_num(legacy_get_module_pref('cloth')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Cloth to the robbers!",$name,$steal);
	output("`4%s - Cloth`n",$steal);
}
if (legacy_get_module_pref('wool') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('wool')) $steal=legacy_get_module_pref('wool');
	legacy_set_module_pref('wool', (legacy_num(legacy_get_module_pref('wool')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Wool to the robbers!",$name,$steal);
	output("`4%s - Wool`n",$steal);
}
if (legacy_get_module_pref('heads') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('heads')) $steal=legacy_get_module_pref('heads');
	legacy_set_module_pref('heads', (legacy_num(legacy_get_module_pref('heads')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Shrunken Heads to the robbers!",$name,$steal);
	output("`4%s - Shrunken Heads`n",$steal);
}
if (legacy_get_module_pref('wort') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('wort')) $steal=legacy_get_module_pref('wort');
	legacy_set_module_pref('wort', (legacy_num(legacy_get_module_pref('wort')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Wort to the robbers!",$name,$steal);
	output("`4%s - Wort`n",$steal);
}
if (legacy_get_module_pref('frog') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('frog')) $steal=legacy_get_module_pref('frog');
	legacy_set_module_pref('frog', (legacy_num(legacy_get_module_pref('frog')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Frog Legs to the robbers!",$name,$steal);
	output("`4%s - Frog Legs`n",$steal);
}
if (legacy_get_module_pref('dog') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('dog')) $steal=legacy_get_module_pref('dog');
	legacy_set_module_pref('dog', (legacy_num(legacy_get_module_pref('dog')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Puppy Dog Tails to the robbers!",$name,$steal);
	output("`4%s - Puppy Dog Tails`n",$steal);
}
if (legacy_get_module_pref('newt') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('newt')) $steal=legacy_get_module_pref('newt');
	legacy_set_module_pref('newt', (legacy_num(legacy_get_module_pref('newt')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Eye of Newt to the robbers!",$name,$steal);
	output("`4%s - Eye of Newt`n",$steal);
}
if (legacy_get_module_pref('bat') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('bat')) $steal=legacy_get_module_pref('bat');
	legacy_set_module_pref('bat', (legacy_num(legacy_get_module_pref('bat')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Bat Wings to the robbers!",$name,$steal);
	output("`4%s - Bat Wings`n",$steal);
}
if (legacy_get_module_pref('worms') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('worms')) $steal=legacy_get_module_pref('worms');
	legacy_set_module_pref('worms', (legacy_num(legacy_get_module_pref('worms')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Worms to the robbers!",$name,$steal);
	output("`4%s - Worms`n",$steal);
}
if (legacy_get_module_pref('fish') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('fish')) $steal=legacy_get_module_pref('fish');
	legacy_set_module_pref('fish', (legacy_num(legacy_get_module_pref('fish')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Fish Eyes to the robbers!",$name,$steal);
	output("`4%s - Fish Eyes`n",$steal);
}
if (legacy_get_module_pref('fox') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('fox')) $steal=legacy_get_module_pref('fox');
	legacy_set_module_pref('fox', (legacy_num(legacy_get_module_pref('fox')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Fox Pelts to the robbers!",$name,$steal);
	output("`4%s - Fox Pelts`n",$steal);
}
}
// end rob expensive stuff
else{
// rob cheap things first
if (legacy_get_module_pref('fox') > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('fox')) $steal=legacy_get_module_pref('fox');
	legacy_set_module_pref('fox', (legacy_num(legacy_get_module_pref('fox')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Fox Pelts to the robbers!",$name,$steal);
	output("`4%s - Fox Pelts`n",$steal);
}
if (legacy_get_module_pref('fish') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('fish')) $steal=legacy_get_module_pref('fish');
	legacy_set_module_pref('fish', (legacy_num(legacy_get_module_pref('fish')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Fish Eyes to the robbers!",$name,$steal);
	output("`4%s - Fish Eyes`n",$steal);
}
if (legacy_get_module_pref('worms') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('worms')) $steal=legacy_get_module_pref('worms');
	legacy_set_module_pref('worms', (legacy_num(legacy_get_module_pref('worms')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Worms to the robbers!",$name,$steal);
	output("`4%s - Worms`n",$steal);
}	
if (legacy_get_module_pref('bat') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('bat')) $steal=legacy_get_module_pref('bat');
	legacy_set_module_pref('bat', (legacy_num(legacy_get_module_pref('bat')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Bat Wings to the robbers!",$name,$steal);
	output("`4%s - Bat Wings`n",$steal);
}
if (legacy_get_module_pref('newt') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('newt')) $steal=legacy_get_module_pref('newt');
	legacy_set_module_pref('newt', (legacy_num(legacy_get_module_pref('newt')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Eye of Newt to the robbers!",$name,$steal);
	output("`4%s - Eye of Newt`n",$steal);
}
if (legacy_get_module_pref('dog') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('dog')) $steal=legacy_get_module_pref('dog');
	legacy_set_module_pref('dog', (legacy_num(legacy_get_module_pref('dog')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Puppy Dog Tails to the robbers!",$name,$steal);
	output("`4%s - Puppy Dog Tails`n",$steal);
}
if (legacy_get_module_pref('frog') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('frog')) $steal=legacy_get_module_pref('frog');
	legacy_set_module_pref('frog', (legacy_num(legacy_get_module_pref('frog')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Frog Legs to the robbers!",$name,$steal);
	output("`4%s - Frog Legs`n",$steal);
}
if (legacy_get_module_pref('wort') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('wort')) $steal=legacy_get_module_pref('wort');
	legacy_set_module_pref('wort', (legacy_num(legacy_get_module_pref('wort')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Wort to the robbers!",$name,$steal);
	output("`4%s - Wort`n",$steal);
}
if (legacy_get_module_pref('heads') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('heads')) $steal=legacy_get_module_pref('heads');
	legacy_set_module_pref('heads', (legacy_num(legacy_get_module_pref('heads')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Shrunken Heads to the robbers!",$name,$steal);
	output("`4%s - Shrunken Heads`n",$steal);
}
if (legacy_get_module_pref('wool') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('wool')) $steal=legacy_get_module_pref('wool');
	legacy_set_module_pref('wool', (legacy_num(legacy_get_module_pref('wool')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Wool to the robbers!",$name,$steal);
	output("`4%s - Wool`n",$steal);
}
if (legacy_get_module_pref('cloth') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('cloth')) $steal=legacy_get_module_pref('cloth');
	legacy_set_module_pref('cloth', (legacy_num(legacy_get_module_pref('cloth')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Cloth to the robbers!",$name,$steal);
	output("`4%s - Cloth`n",$steal);
}
if (legacy_get_module_pref('leather') > 0 and $robbed > 0){
	$steal = e_rand(1,$robbed);
	if ($steal > legacy_get_module_pref('leather')) $steal=legacy_get_module_pref('leather');
	legacy_set_module_pref('leather', (legacy_num(legacy_get_module_pref('leather')) - legacy_num($steal)));
	$robbed= legacy_num($robbed) - legacy_num($steal);
	if ($steal > 0) legacy_addnews("%s lost %s Leather to the robbers!",$name,$steal);
	output("`4%s - Leather`n",$steal);
}
}
//end rob cheap things first
	
$fox=legacy_get_module_pref('fox');
$fish=legacy_get_module_pref('fish');
$worms=legacy_get_module_pref('worms');
$bat=legacy_get_module_pref('bat');
$newt=legacy_get_module_pref('newt');
$dog=legacy_get_module_pref('dog');
$frog=legacy_get_module_pref('frog');
$wort=legacy_get_module_pref('wort');
$heads=legacy_get_module_pref('heads');
$wool=legacy_get_module_pref('wool');
$cloth=legacy_get_module_pref('cloth');
$leather=legacy_get_module_pref('leather');
legacy_addnav("`@Return to Forest","forest.php");
output("`n`2You now have in your pack.`n");
output("`1Fox Pelts - %s`n",$fox);
output("`!Fish Eyes - %s`n",$fish);
output("`1Worms - %s`n",$worms);
output("`!Bat Wings - %s`n",$bat);
output("`1Eye of Newt - %s`n",$newt);
output("`!Puppy Dog Tails - %s`n",$dog);
output("`1Frog Legs - %s`n",$frog);
output("`!Wort - %s`n",$wort);
output("`1Shrunken Heads - %s`n",$heads);
output("`!Wool - %s`n",$wool);
output("`1Cloth - %s`n",$cloth);
output("`!Leather - %s`n",$leather);
}else{
	$gold = $session['user']['gold'];
	$robbed = e_rand(1,$gold);
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($robbed);
	output("`4%s - `^gold`n",$robbed);
	if ($robbed > 0) legacy_addnews("%s lost %s gold to the robbers!",$name,$robbed);
	$gems = $session['user']['gems'];
	$robbed = e_rand(1,$gmes);
	$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($robbed);
	output("`4%s - `%gems`n",$robbed);
	if ($robbed > 0) legacy_addnews("%s lost %s gems to the robbers!",$name,$robbed);
	$session['user']['specialinc']="";
	if ($session['user']['hitpoints'] > 0) legacy_addnav("`@Return to Forest","forest.php");
	if ($session['user']['hitpoints'] < 1) redirect("shades.php");
	}
}
?>