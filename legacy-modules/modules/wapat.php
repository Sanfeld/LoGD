<?php
function wapat_getmoduleinfo(){
	$info = array(
		"name"=>"The patrol",
        	"version"=>"1.0",
        	"author"=>"`2A`@p`2o`@l`2l`@o`2n`0",
        	"category"=>"Village Specials",
        	"download"=>"www.dragonprime.com",
		"settings"=>array(
			"The patrol Settings,title",
			"allcities"=>"Does the patrol appear in every city?,bool|1",
			"wapatloc"=>"If not in which one it does?,location|".getsetting("villagename", LOCATION_FIELDS),
			"trunken"=>"From which level of drunknes does they do something?,int|65",
			"strafgem"=>"How many gems as alternate retribution?,int|1",
			"strafcharm"=>"How many charm do th user lose?,int|3",
			"rawchance"=>"Chance of meeting the patrol,range,5,50,5|25",
		),
		"prefs"=>array(
			"The patrol User Preferences,title",
			"strafe"=>"Has the user already had a retribution today?,bool|0",
		),
    );
    return $info;
}


function wapat_install(){
	module_addeventhook("village", "require_once(\"modules/wapat.php\"); return wapat_test();");
	module_addhook("newday");
	module_addhook("changesetting");
}

function wapat_uninstall(){
    return true;
}
function wapat_test(){
	global $session;	
	
	$loc = legacy_get_module_setting("wapatloc","wapat");
	$chance = legacy_get_module_setting("rawchance", "wapat");
	if (legacy_get_module_setting("allcities","wapat") == 0) {
		if ($loc !=$session['user']['location']) return 0;		
	}	
	if (legacy_get_module_pref("strafe","wapat") == 1) return 0; 
	return $chance; 
}

function wapat_dohook($hookname,$args){
    global $session;
	switch($hookname){

    	case "newday":
	legacy_set_module_pref("strafe",0);
	break;

	case "changesetting":
	if ($allowall == 1){
        	if ($args['setting'] == "villagename") {
            		if ($args['old'] == legacy_get_module_setting("wapatloc")) {
                		legacy_set_module_setting("wapatloc", $args['new']);
            		}
        	}
    	}
    	break;
    }    
	return $args;
}

function wapat_runevent($type){

	require_once("lib/http.php");
	global $session;
	$session['user']['specialinc'] = "module:wapat";
	$suff=legacy_get_module_setting("trunken","wapat");
	$gem=legacy_get_module_setting("strafgem","wapat");
	$charm=legacy_get_module_setting("strafcharm","wapat");
	$drunk=legacy_get_module_pref('drunkeness','drinks');
	$gold=legacy_num($session['user']['level'])*100;
	$op=httpget('op');

	if ($op ==""){
		if (legacy_get_module_pref("strafe")==1) {
			output("`7While walking the streets of town you once again see the Sheriff's patrol. With haste you hide behind a group of warriors that stand on the street...`n`n`0");
			$session['user']['specialinc'] = "";
		} else{
			output("`7While you're walking down the streets you see the Sheriff's Patrol, and now they are walking straight towards you!.");
			if ($drunk>$suff){
				output("`7`nThey stop and their commander asks you for your papers. You're so drunk you can't even answer clearly. The commander sniffs on you and shakes his head in disgust...\"You smell like an empty rum bottle!\"`n`n");
				output("`7\"`5Walking through the streets like a drunken pirate!  Who do you think you are and where do you think we are, huh?!?`7\" the commander shouts at you.");
				if ($session['user']['turns']>=1){
					output("`7`n`nThe Sheriff's trolls close in on you, disarm you, take you to the sheriff tower and imprison you so you can get sober.`nSome time later when you are able to show them you are sober they let you go.");
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(1);
					legacy_set_module_pref('drunkeness',63,'drinks');
					legacy_set_module_pref("strafe",1);
					$session['user']['specialinc'] = "";
				}elseif ($session['user']['gems']>=$gem){
					output("`7`n`nThe commander informs you that the fine for public drunkenness is `@%s Gems `7that you sheepish pay.`n`n",$gem);
					$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gem);
					legacy_set_module_pref("strafe",1);
					$session['user']['specialinc'] = "";
				}elseif ($session['user']['gold']>=$gold){
					output("`7`n`nThe commander informs you that the fine for public drunkenness is `^%s Gold `7that you sheepish pay.`n`n",$gold);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
					legacy_set_module_pref("strafe",1);
					$session['user']['specialinc'] = "";
				}else{
					output("`7\"`5What? You have nothing with you to pay your fine?! That can't be true!? You...`7\" the commander shouts in anger.");
					output("`7`nMore and more people crouwd around you and you're so embarrassed that you lose some charm.");
					$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num($charm);
					legacy_set_module_pref("strafe",1);
					$session['user']['specialinc'] = "";
				}
			}else{
				output("`7The Sheriff's Patrol approaches you and their commander asks you for your papers. You hand them to him and he looks them over.  Satisfied, he gives them back and with a short salute and the Patrol walks on.`n`n");
				$session['user']['specialinc'] = "";
			}
		}
	}
}
function wapat_run(){
}
?>