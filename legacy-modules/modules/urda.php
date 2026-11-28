<?php
// addnews ready
// mail ready
// translator ready
// Spring of Urda - by Kalisiin, based on OASIS, by Zachery Delafosse
// Random event in ancient halls
// Sprite offers a player Gold, Gems, or Wisdom
// If they choose gold or gems, she gets mad and leaves
// If wisdom is chosen, they will get 2 of these
// 1/4 chance of getting all 3.

function urda_getmoduleinfo(){
	$info = array(
		"name"=>"Spring of Urda",
		"version"=>"1.0",
		"author"=>"`%K`1alisiin`^ based on Oasis, by Zachery Delafosse",
		"category"=>"Valhalla Specials",
		"download"=>"Not Available for public release yet",
	);
	return $info;
}

function urda_install(){
	module_addeventhook("ancienthall", "return 60;");
	return true;
}

function urda_uninstall(){
	return true;
}

function urda_dohook($hookname,$args){
	return $args;
}

function urda_runevent($type)
{
	global $session;
	// We assume this event only shows up in the forest currently.
	$from = "valhalla.php?";
	$session['user']['specialinc'] = "module:urda";

	$op = httpget('op');
	if ($op==""||$op=="search"){
		//First Visit
		legacy_addnav("Approach the Spring of Urda","runmodule.php?module=valhalla&location=ancienthall&op=urda");
		legacy_addnav("Leave it alone","runmodule.php?module=valhalla&location=ancienthall&op=leaveurda");
		output("You unsuspectingly find yourself in front of the legendary Spring of Urda!!`nPerhaps it's a mirage, or perhaps riches... or even a trap!`0");
	}else if ($op=="urda"){
		output("`^As you approach the Spring, the beautiful waters stir...`n `n`%");
            output("A sprite rises from the pool and chants:`n`!");
		output("Step forward, valiant one,`n");
		output("For a brief moment of rest.`n");
		output("Of the 3 gifts I hold in my hands,`n");
		output("Select which you think is best.`n");
		output("Choose wisely, mortal being`n");
		output("Your blessing or your curse.`n");
		output("The choice you make may change your life,");
		output("For the better or for the worse.");
		legacy_addnav("Ask for gold","runmodule.php?module=valhalla&location=ancienthall&op=gold");
		legacy_addnav("Ask for gems","runmodule.php?module=valhalla&location=ancienthall&op=gems");
		legacy_addnav("Ask for wisdom","runmodule.php?module=valhalla&location=ancienthall&op=wisdom");
	}else if ($op=="leaveurda"){
		$session['user']['specialinc']="";
		output("`#Unknowing of what awaits you at the Spring of Urda, you step back and run away... `n`@What a coward!`0");
$session['user']['specialinc']="";
	}else if ($op=="gold"||$op=="gems"){
		output("`^The sprite stares in rage...`n`#`%Fool!`nIs money all you care for? You are nothing more than a whisper, yet you still seek corruption.`0");
		$session['user']['soulpoints']=0;
		$session['user']['gravefights']=0;
$session['user']['specialinc']="";
output("`0");
	}else if ($op=="wisdom"){
		output("`^The sprite smiles...`n `n`#`%You turned away gold and gems... You shall now have...`n`n");
$noget=e_rand(1,4);
if($noget!=1){
            $gemget=e_rand(2,4);
		$session['user']['gems']=legacy_num($session['user']['gems'])+legacy_num($gemget);
output("`!$gemget gems`n`n");
}if($noget!=2){
            $gpget=e_rand(300,1500);
		$session['user']['gold']=legacy_num($session['user']['gold'])+legacy_num($gpget);
output("`^$gpget gold`n`n");
}if($noget!=3){
		legacy_addnav("Continue","newday.php");
output("`!A new life");
}
$session['user']['specialinc']="";
$op="leve";
output("`0");
	}//else{
//$session['user']['specialinc']="";
//$op="leve";
//output("`0");
	//}
}

function urda_run(){
}
?>


