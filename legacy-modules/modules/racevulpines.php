<?php

//Vulpine Race, by Cesar H. Araujo a.k.a. Twilight Vulpine
//v1.0b:	adaptation for city sharing;

// Begin Race getmoduleinfo
function racevulpines_getmoduleinfo(){
	$info = array(
		"name" => "Race - Vulpine",
		"author" => "Cesar H. Araujo",
		"version" => "1.0b",
		//"download" => "http://nowhere/racevulpines.zip",
		//"vertextloc" => "http://nowhere/",
		"category" => "Races",
		"requires"=>array(
			"racelupe"=>"1.0|By Rowne Mastaile",
		),
		"settings" => array(
			"Vulpine Race Settings,title",
					"minedeathchance"=>"Chance for Vulpine to die in the mine,range,0,100,1|10",
					"mindk"=>"How many DKs do you need before the race is available?,int|7",
		),

	);
	return $info;
}
// End Race getmoduleinfo
// Begin Share City install
function racevulpines_install(){
	// The vulpines share the city with elves
	if (!is_module_installed("racelupe")) {
		output("The Vulpine live in Lupinheim.   You must install Lupine race module.");
		return false;
	}
    module_addhook("chooserace");
    module_addhook("setrace");
    module_addhook("newday");
    module_addhook("villagetext");
    module_addhook("travel");
    module_addhook("validlocation");
	module_addhook("validforestloc");
    module_addhook("moderate");
    module_addhook("changesetting");
    module_addhook("raceminedeath");
    module_addhook("pvpadjust");
	module_addhook("racenames");
    return true;
}
// End sharecity install

// Begin Uninstall

function racevulpines_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = legacy_get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Vulpine to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Vulpine'";
	db_query($sql);
	if ($session['user']['race'] == 'Vulpine')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}
// End uninstall

// BeginShared DoHook
function racevulpines_dohook($hookname,$args){
    //yeah, the $resline thing is a hack.  Sorry, not sure of a better way
    //to handle this.
    // It could be passed as a hook arg?
    global $session,$resline;
	if (is_module_active("racelupe")) {
		$city = legacy_get_module_setting("villagename", "racelupe");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
    $race = "Vulpine";
    switch($hookname){
    case "raceminedeath":
        if ($session['user']['race'] == $race) {
            $args['chance'] = legacy_get_module_setting("minedeathchance");
            $args['racesave'] = "Your Vulpine perception made you notice the sliding earlier and you swiftly got out of there.`n";
        }
        break;
    case "chooserace":
	if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
			break;
        output("`Q<a class='link' href='newday.php?setrace=$race$resline'>Under the trees of %s</a>`2, exiled from an unknown land, living in an elaborate underground home, where the sounds echoes, yet is a silent place..`n`n",$city,true);
        legacy_addnav("`QVulpine`0","newday.php?setrace=$race$resline");
        legacy_addnav("","newday.php?setrace=$race$resline");
        break;
    case "setrace":
        if ($session['user']['race']==$race){
            output("`n`^As a Vulpine, you learned how use your natural senses for any movement and hearing any slight sound.`n");
			output("`n`QYou trained your perception and swiftness for protecting yourself.`n");
			output("`n`qHowever, because your careful nature, you won't fight as often as the others.`n");
            if (is_module_active("cities")) {
                if ($session['user']['dragonkills']==0 &&
                        $session['user']['age']==0){
                    //new farmthing, set them to wandering around this city.
                    legacy_set_module_setting("newest-$city",
                            $session['user']['acctid'],"cities");
                }
                legacy_set_module_pref("homecity",$city,"cities");
                $session['user']['location']=$city;
            }
        }
        break;
    case "newday":
        if ($session['user']['race']==$race){
            racevulpines_checkcity();
			$args['turnstoday'] .= ", Race (vulpine): -2";
			$session['user']['turns']=legacy_num($session['user']['turns'])-2;
			output("`n`QBecause you are Vulpine, you lose `qTWO`Q forest fights for today...`n`0");
			output("`n`@You hear the sound of a leaf falling, sights it and grabs before it falls on the ground. Your are sharp as ever.`n ");
            apply_buff("racialbenefit",array(
                "name"=>"`QPerception and Swiftness`0",
				"atkmod"=>"(<attack>?(1+((1+floor(<level>/5))/<attack>)):0)",
				"defmod"=>"(<defense>?(1+((1+floor(<level>/5))/<defense>)):0)",
                "allowintrain"=>1,
                "allowinpvp"=>1,
                "rounds"=>-1,
                )
            );
        }
        break;
	}
    return $args;
}
// End Shared DoHook

// Begin Share City Code
function racevulpines_checkcity(){
    global $session;
    $race="Vulpine";
    if (is_module_active("racelupe")) {
		$city = legacy_get_module_setting("villagename", "racelupe");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (legacy_get_module_pref("homecity","cities")!=$city){ //home city is wrong
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}
    return true;
}
// End Share City Code

// Begin End Code

function racevulpines_run(){
}
?>