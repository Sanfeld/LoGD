<?php


/* Grog House */
/* based on Grog House ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* New text by John McNally*/


require_once("lib/villagenav.php");
require_once("lib/http.php");

function groghouse_getmoduleinfo(){
    $info = array(
        "name"=>"Grog House",
        "version"=>"1.0",
        "author"=>"Text by John M: Code by Shannon Brown",
        "category"=>"Village",

		"requires"=>array(
			"drinks"=>"1.1|By John J. Collins, from the core download",
		),
        "settings"=>array(
            "Grog House - Settings,title",
			"price"=>"Cost per Grog pint,int|5",
			"cprice"=>"Cost per Rum bottle,int|10",
			"groghouseloc"=>"Where does the Grog House appear,location|".getsetting("villagename", LOCATION_FIELDS)
        ),
    );
    return $info;
}

function groghouse_install(){
	module_addhook("changesetting");
	///module_addhook("village");
        module_addhook("dwellings");
    return true;
}

function groghouse_uninstall(){
    return true;
}

function groghouse_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "changesetting":
		//if ($args['setting'] == "villagename") {
			//if ($args['old'] == get_module_setting("groghouseloc")) {
				//set_module_setting("groghouseloc", $args['new']);
			//}
		//}
	break;
	case "village":
		//if ($session['user']['location'] == get_module_setting("groghouseloc")) {
            //tlschema($args['schemas']['tavernnav']);
			//addnav($args['tavernnav']);
            //tlschema();
			//addnav("G?The Grog //House","runmodule.php?module=groghouse");
		//}
		break;


	case "dwellings":
		if ($session['user']['location'] == legacy_get_module_setting("groghouseloc")) {
                        legacy_addnav("Towne Emporium");
			legacy_addnav("G?The Grog House","runmodule.php?module=groghouse");
		}
		break;



	}
    return $args;
}

function groghouse_run() {
    global $session;
	
	page_header("Grog House");
	$city = legacy_get_module_setting("villagename","ghosttown");
	$op=httpget("op");
	$price=legacy_get_module_setting("price");
	$cprice=legacy_get_module_setting("cprice");
	$drunkeness=0;
	$maxdrunk=0;
	$drunkeness=legacy_get_module_pref("drunkeness","drinks");
	$maxdrunk=legacy_get_module_setting("maxdrunk","drinks");
	$gold=$session['user']['gold'];
	$suits=(array("`2frog`7","stupid-looking `qdog`7, and his nametag says, `Q\"Toto\"`7"));
	$suits = legacy_translate_inline($suits);
	$suit = $suits[e_rand(0, count($suits)-1)];
	if($op==""){
		output("`&`c`bThe Grog House`b`c");
		output("`7You enter a ramshackle drinking hall, populated by pirates, wenches, dockworkers and scaliwags of every kind imaginable.`n`n");
		output("One eyed Jake, the bartender looks at you and smiles, displaying an unnerving array of missing teeth.`n`n");
		output("`7He approaches and asks, `7\"`&What can I ya matey?`7\"`n`n");
		if($drunkeness>$maxdrunk){
			output("One eyed Jake stops abruptly, and takes a step back as he notices the smell of alcohol on your breath.`n`n");
			output("He smiles.`n`n");
			output("\"`&Arr, Don't you think you be havin' enough for today? Get yer scurvy arse to the Inn fer some sleep!`7\"`n`n");
		}else{
			legacy_addnav(array("G?Grog (%s gold`0)",$price),"runmodule.php?module=groghouse&op=grog");
			legacy_addnav(array("R?Jake's Home Brewed Rum (%s gold`0)",$cprice),"runmodule.php?module=groghouse&op=rum");
		}
	}elseif($op=="grog" && $gold>=$price){
		output("The bartender places a glass of golden liquid in front of you.");
		output("It's sweet and a little tangy going down, but it burns a fire clear down to your belly.`n`n");
		output("You think to yourself `!that wasn't so bad, `&but almost fall over when you try to get up from the barstool!`n`n");
		output("You feel `@healthy!`n`n");
		$drunkeness= legacy_num($drunkeness) + legacy_num(30);
		$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) * legacy_num(1.07);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($price);
		apply_buff('buzz',array("name"=>"Up Spirits!","rounds"=>10,"atkmod"=>1.04, "schema"=>"module-groghouse"));
		legacy_set_module_pref("drunkeness",$drunkeness,"drinks");
		legacy_addnav("B?Back to the Bar","runmodule.php?module=groghouse&op=");
	}elseif($op=="rum"&& $gold>=$cprice){
		output("One eyed Jake clunks a brown bottle down in front of you.`^\"Ye won't be needin' no glass, this ain't no sippin' wine!\"`7`n`n");
		output("Afraid of being called a landlubber, you grab the bottle and tilt it way back. As the sweet liquid burns your throat and makes your eyes tear, you start to regret this decision. Finally, you slam it down, only spraying a small amount of it across the bar!`n`n");
		output("The other pirates laugh and cheer for you! `&\"Arr, ye 'll be gettin' yer sea legs now!\" one grizzled looking old sailor shouts. `7You realize what he means when you try to stand up and fall flat on your arse!`n`n");
		output("You feel `@healthy!`n`n");
		$drunkeness= legacy_num($drunkeness) + legacy_num(50);
		$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) * legacy_num(1.15);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cprice);
		apply_buff('rum',array(
                "name"=>"Yo Ho Ho",
                "rounds"=>10,
                "atkmod"=>1.15,
                "rndmsg"=>"`!You sing at the top of your lungs!",
                "endmsg"=>"`!Yo Ho Ho and a bottle of Rum!",
                
                "schema"=>"module-groghouse"));
		legacy_set_module_pref("drunkeness",$drunkeness,"drinks");
		legacy_addnav("B?Back to the Bar","runmodule.php?module=groghouse&op=");
	}else{
		output("One eyed Jake just frowns.`n`n");
		output("Ya scurvy landlubber! Com back when ye have some gold!");
	}
	///villagenav();
legacy_addnav("Return To Hamlet","runmodule.php?module=dwellings");
	page_footer();
}
?>
