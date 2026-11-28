<?php
// Easter Egg
// Robert of maddrio.com
// 16April2006

function easteregg_getmoduleinfo(){
	$info = array(
		"name"=>"Easter Egg",
		"version"=>"1.0",
		"author"=>"`2Robert",
		"category"=>"Forest Specials - Holidays",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=738",
		"description"=>"Designed to be active on Easter Sunday",
		"settings"=>array(
			"Easter Egg - Settings,title",
			"daystart"=>"What day is Easter this year - event is active?,dayrange,+10 days,+1 day|2006-04-16 00:00:00",
			"daylasts"=>"How long does this event last,datelength|24 hours",
			"mingold"=>"Min gold easter bunny pays,range,50,1000,5|25",
			"maxgold"=>"Max gold easter bunny pays ,range,250,5000,25|100",
			"findgem"=>"Rare chance - they find how many gems instead,range,1,100,1|1",
		),
	);
	return $info;
}

function easteregg_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function easteregg_uninstall(){
	return true;
}

function easteregg_dohook($hookname,$args){
	return $args;
}

function easteregg_runevent($type){
	global $session;
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:easteregg";
	$op = httpget('op');
	$mingold=legacy_get_module_setting("mingold");
	$maxgold=legacy_get_module_setting("maxgold");
	$findgem=legacy_get_module_setting("findgem");
	$rand=e_rand($mingold,$maxgold);

	if ($op=="" || $op=="search"){
	output("`n`n`v What the heck? ");
	output("`n`n You come upon a worn leather pouch lying upon the ground. ");
	output("`n`n Someone has lost their pouch ...");
	output("You wonder if there is anything in it,");
	output("or if it was just discarded because it is so old.");
	output("`n`n What will you do?"); 
	legacy_addnav("Old leather pouch"); 
	legacy_addnav("(P) Pick it up", $from."op=pick"); 
	legacy_addnav("(L) Leave it there", $from."op=dont");
}elseif ($op=="pick"){
	$start = strtotime(legacy_get_module_setting("daystart"));
	$end = strtotime(legacy_get_module_setting("daylasts"), $start);
	$now = time();

	if ($start <= $now && $end >= $now) {
	$session['user']['specialinc'] = "";
	output("`n`n`L Curiosity has the best of you. You pick up the worn leather pouch and notice the initials GK on it, "); 

	switch(e_rand(1,10)){ 
		case 1: 
		output("`n`n The heaviness of it suprises you.  You carefully look inside...and  you find `%%s gems!",$findgem); 
		output("`n `LYou look around to see if you can find who it belongs to.");
		output("`n Finally, giving up you carefully put it in your pack and continue on your way!`n`n`n");
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($findgem); 
		debuglog(" got `^$findgem gem `0from the easter egg");
		break;
		case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10:
		output(" and are surprised by the sudden appearance of a rather scruffy looking vagabond ! ");
		output("`n`n`L To your suprise, he tells you.... `i`#Thank you for finding my money pouch. "); 
		output("`n`n My wife made that for me herself before she died, I could never replace it. "); 
		output("`n`n Please accept these %s coins as my thank you.`i ",$rand); 
		output("`n`n`L You still are speechless as the Vagabond gently takes the pouch from your hand,"); 
		output("and with trembling hands, carefully takes out several gold coins and gives them to you before quickly disappearing back into the forest."); 
		output("`n`n`L You are so astounded by this event, you can't believe what has just happened.  You smile as you head on through the forest! `n`n`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($rand);
		debuglog(" got $rand gold from the easter bunny in forest `0");
		break; 
		} 
	}else{ 
	output("`n`n`^ You pick up the worn leather pouch and look at it."); 
	output("`n`n There appears to be nothing special about it, just an old leather pouch!"); 
	output("`n`n Sure does look old ..you think to yourself. ");
	output("`n`n Having no use for an old leather pouch, you toss it back on the ground, "); 
	output("`n hoping whoever lost it will return to retrieve it. ");  
	} 
}else{ 
	output("`n`n`$ Not wanting to bother with such trivial stuff, ");
	output("you foolishly walk away ...never to know what you just missed!`n`n`n ");
}
}

function easteregg_run(){
}
?>