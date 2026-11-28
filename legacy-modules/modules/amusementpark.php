<?php 
function amusementpark_getmoduleinfo(){
	$info = array(
		"name" => "Amusement Park",
		"author" => "`b`&Ka`6laza`&ar`b modularized by sixf00t4, debugged by DaveS",
		"version" => "1.11",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1041",
		"category" => "Not Releasable",
		"description" => "Amusement Park",
		"settings"=>array(
			"Amusement Park Setup,title",
			"parkopen"=>"Is Park open?,bool",
			"oneloc"=>"Only show the link in one location?,bool",
			"loc"=>"If one location - Where does it appear?,location|".getsetting("villagename", LOCATION_FIELDS),
			"parkname"=>"Park Name,text|`b`^T`6he `^A`6musement `^P`6ark`b",
			"ticketname"=>"What is the name of the ticket seller?,text|Laurana",
			"ticketsex"=>"What is the sex of the ticket seller?,enum,0,Male,1,Female|1",
			"parkgold"=>"Gold to enter Park,int|1000",
			"parkgem"=>"Gems to enter Park,int|1",
			"parkchance"=>"What is the chance of an event?,range,0,100,1|10",
			),
		"prefs"=>array(
			"stamped"=>"Did the player get their hand stamped for the day?,bool|0",
			),
		);
	return $info;
}

function amusementpark_install(){
	module_addhook("village");
	module_addhook("newday");
	return true;
}

function amusementpark_uninstall(){
	return true;
}
function amusementpark_dohook($hookname,$args){
	global $session;
	$name = legacy_get_module_setting("name");
	switch ($hookname){
		case "village":
			if (legacy_get_module_setting("parkopen") && (($session['user']['location'] == legacy_get_module_setting("loc") && legacy_get_module_setting("oneloc")==1) || legacy_get_module_setting("oneloc")==0)) {
				tlschema($args['schemas']['tavernnav']);
				legacy_addnav($args['tavernnav']);
				tlschema();
				$name = legacy_get_module_setting("parkname");
				legacy_addnav(array("%s",$name),"runmodule.php?module=amusementpark&op2=stamp");
			}
		break;
		case "newday":
			if (legacy_get_module_pref("stamped")==1){
				output("`n`@You wash your hand and the amusement park stamp washes off.`n");
				legacy_set_module_pref("stamped",0);
			}
		break;
	}
	return $args;
}

function amusementpark_run(){
require_once("lib/events.php");
global $session;
tlschema('amusementpark'); 	
$origtexts = array(
	"text"=>$basetext,
	"talk"=>"`n`%`@Nearby some others talk:`n",
	"sayline"=>"says",
	"allnav"=>"Where Will You Go",
	"section"=>"amusementpark",
);
$schemas = array(
	"text"=>"amusementpark",
	"talk"=>"amusementpark",
	"sayline"=>"amusementpark",
	"allnav"=>"amusementpark",
	"section"=>"amusementpark",
);
$gold = legacy_get_module_setting("parkgold");
$gems = legacy_get_module_setting("parkgem");
$origtexts['schemas'] = $schemas;
$texts = modulehook("parktext",$origtexts);
$name = legacy_get_module_setting("parkname");
$header= legacy_color_sanitize($name);
page_header("%s",$header);
$sex=legacy_get_module_setting("ticketsex");
$skipamusementparkdesc=handle_event("amusementpark"); 
if (module_events("amusementpark", legacy_get_module_setting("parkchance")) != 0) {
	if (checknavs()) {
		page_footer();
	}else{
		$session['user']['specialinc'] = "";
		$session['user']['specialmisc'] = "";
		$skipamusementparkdesc=true;
		$op = "";
		httpset("op", "");
	}
}
if ($session['user']['alive']<1) redirect("shades.php");
$op = httpget('op');
$op2 = httpget('op2');
if (legacy_get_module_pref("entered","parkprizes")==0 && $op!="ticket"){
	output("`@`b`cThe Main Gate`c`b");
	output("`n`@You see a ticket booth with a sign reading:`n");
	output("`n`c`&Tickets for One Day of Entry:`n");
	if ($gold>0) output("`^%s Gold`n",$gold);
	if ($gems>0) output("`%%s Gem%s`n",$gems,legacy_translate_inline($gems>1?"s":""));
	if ($gold==0 && $gems==0) output("Free Entrance Today`n");
	output("`c`n`@If you're interested in going in then perhaps you should stop by and purchase a ticket.`n`n");
	tlschema($schemas['ticketnav']);
	legacy_addnav($texts['ticketnav']);
	tlschema();
	legacy_addnav("Tickets");
	legacy_addnav("T?Ticket Booth","runmodule.php?module=amusementpark&op=ticket");
}
if (!$skipamusementparkdesc){
	if (legacy_get_module_pref("entered","parkprizes")==1){
		tlschema($schemas['allnav']);
		legacy_addnav($texts['allnav']);
		tlschema();
		legacy_addnav("Midway","runmodule.php?module=amusementpark&op=street1");
		legacy_addnav("Rides N Stuff","runmodule.php?module=amusementpark&op=street2");
		legacy_addnav("Refreshments","runmodule.php?module=amusementpark&op=street3");
		modulehook("amusementpark-footer");
		legacy_addnav("Hall of Fame","runmodule.php?module=amusementpark&op=hof");
		tlschema('nav');
	}
	$runby = legacy_get_module_setting("ticketname");
	if ($op=="ticket"){
		output("`b`c%s`b`c`0",$name);
		output_notl("`n");
		legacy_addnav("Where Will You Go");
		if ($gold==0 && $gems==0){
			output("%s`@ tells you that the park is free today and hands you an entry ticket, gesturing towards the Park. `#\"Have Fun!\"",$runby);
			legacy_blocknav("runmodule.php?module=amusementpark&op=ticket");	
			legacy_set_module_pref("entered",1,"parkprizes");
			legacy_addnav("Amusement Park","runmodule.php?module=amusementpark");
		}elseif ($session['user']['gold']==0 && $session['user']['gems']==0){
			if (e_rand(1,40)==1){
				output("%s`@ looks at you and has a sudden wave of pity at your poverty. She hands you an entry ticket, gesturing towards the Park. `#\"Don't tell anyone I gave you that. Have Fun!\"",$runby);
				legacy_blocknav("runmodule.php?module=amusementpark&op=ticket");
				legacy_set_module_pref("entered",1,"parkprizes");
				legacy_addnav("Amusement Park","runmodule.php?module=amusementpark");
			}else output("%s`@ tells you that you'll need to have something more than pocket lint to get into the park today.",$runby);
		}elseif ($session['user']['gold']<$gold || $session['user']['gems']<$gems){
			output("`@Looking at your outstretched hand, %s`@ suggests you come back when you have",$runby);
			if ($session['user']['gold']<$gold) output("`^%s gold`@",$gold);
			if ($session['user']['gold']<$gold && $session['user']['gems']<$gems) output("and");
			if ($session['user']['gems']<$gems) output("`%%s gem`%`@",$gems,legacy_translate_inline($gems>1?"s":""));
			output("to get in."); 	
		}else{
			output("%s`@ takes your `^%s gold `@and `%%s gem%s`@ and hands you an entry ticket. %se gestures towards the Park, `#\"Have Fun!\"",$runby,$gold,$gems,legacy_translate_inline($gems>1?"s":""),legacy_translate_inline($sex>0?"Sh":"H"));
			legacy_blocknav("runmodule.php?module=amusementpark&op=ticket");
			legacy_set_module_pref("entered",1,"parkprizes");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gems);
			legacy_addnav("Amusement Park","runmodule.php?module=amusementpark");
		}
	}
	if ($op==""){
		if (legacy_get_module_pref("entered","parkprizes")==1) {
			require_once("lib/commentary.php");
			addcommentary();
			output("`@`c`bThe Entrance`b`c");
			if ($op2=="stamp") output("`nYou show your stamp to the attendant at the gate and you get the nod to go in.`n");
			output("`nYou stand in the middle of a busy Square with several side streets.  ");
			output("You see the lights of various attractions and games flickering out from these streets.  You can hear the excited voices of the crowd around you.`n`n");
			output("You wonder where to go first.`n`n");
			$args = modulehook("blockcommentarea", array("section"=>$texts['section']));
			if (!isset($args['block']) || $args['block'] != 'yes') {
				tlschema($schemas['talk']);
				output($texts['talk']);
				tlschema();
				viewcommentary("Park","Talk with others",20,"says");
			}
		}
	}
	if ($op=="leave"){
		output("`c`b`@Exit Gate`b`c`n");
		
		output("You stop by to get your hand stamped so you can come back in later. Then you exit through the turnstile.");
		legacy_set_module_pref("stamped",1);
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
	}
	if (legacy_get_module_pref("entered","parkprizes")==0 || legacy_get_module_pref("stamped","amusementpark")==1) villagenav();
	else legacy_addnav("Leave the Park","runmodule.php?module=amusementpark&op=leave");
	if ($op=="street1"){
		output("`b`c`@Midway`b`c`n");
		legacy_addnav("Where Will You Go");
		modulehook("amusementpark-street1");
		output("You can see several people in front of various sideshows, hawking their wares. Where will you go first?");
		legacy_addnav("Return to Amusement Park", "runmodule.php?module=amusementpark");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
		output_notl("`n`n");
	}
	if ($op=="street2"){
		output("`c`b`@Rides N Stuff`b`c`n");
		legacy_addnav("Where Will You Go");
		modulehook("amusementpark-street2");
		output("You can see others on various rides, which one will you go on first?");
		legacy_addnav("Return to Amusement Park", "runmodule.php?module=amusementpark");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
		output_notl("`n`n");
	}
	if ($op=="street3"){
		legacy_addnav("Where Will You Go");
		modulehook("amusementpark-street3");
		output("`c`b`@Refreshments`b`c`n");
		output("You feel Hungry? or maybe Thirsty? What will it be?");
		legacy_addnav("Return to Amusement Park", "runmodule.php?module=amusementpark");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
		output_notl("`n`n");
	}	
	if ($op=="street4"){
		legacy_addnav("Where Will You Go");
		modulehook("amusementpark-street4");
		output("Gazing around you ponder your choices.");
		legacy_addnav("Return to Amusement Park", "runmodule.php?module=amusementpark");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
		output_notl("`n`n");
	}
	if ($op=="hof"){
		output("`b`c`@Hall of Fame`b`c`n");
		output("You stand before lists of winners.  Which would you like to see?");
		legacy_addnav("Hall of Fame");
		modulehook("amusementparkhof-header");
		modulehook("amusementparkhof-footer");
		legacy_addnav("Return to Amusement Park", "runmodule.php?module=amusementpark");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street1");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street2");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street3");
		legacy_blocknav("runmodule.php?module=amusementpark&op=street4");
		legacy_blocknav("runmodule.php?module=amusementpark&op=hof");
	}
	module_display_events("amusementpark", "runmodule.php?module=amusementpark");
}
legacy_addnav("Superuser");
if ($session['user']['superuser']&~SU_DOESNT_GIVE_GROTTO){
	legacy_addnav("X?`bSuperuser Grotto`b","superuser.php");
}
if ($session['user']['superuser'] & SU_INFINITE_DAYS){
	legacy_addnav("/?New Day","newday.php");
}
tlschema();
page_footer();
}
?>