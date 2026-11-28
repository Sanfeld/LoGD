<?php 
function jail_getmoduleinfo(){
	$info = array(
		"name"=>"The Jail",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>`^Sixf00t4</a>, <a href=http://www.niksolo.com>`^Niksolo</a>, and Lonny",
		"version"=>"20051130",
		"category"=>"Jail",
		"download"=>"http://dragonprime.net/users/sixf00t4/jail.zip",  
		"description"=>"Jail system and court system for the evil-doers.",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
        "requires"=>array(
	       "alignment"=>"1.0|By Lonnyl, available on DragonPrime",
        ),  
		"settings"=>array(
			"Jail Settings,title",
                "oneloc"=>"Does the jail only show in one village?,bool|0",
                "jailloc"=>"`iif yes`i Where does the jail appear?,location|".getsetting("villagename", LOCATION_FIELDS),			
                "sheriffname"=>"Name of sheriff?,text|Andy Griffith",            
                "bond"=>"Bond price per DK?,int|3000",
                "maxbond"=>"Max bond price?,int|50000",
                "baillvl"=>"Bail per level?,int|3000",            
                "baildk"=>"Bail per dk?,int|1",
                "bailevil"=>"Percent of evil removed on bail or bond?,int|1",
                "maxtowncries"=>"How many towncries per newday?,int|1",
                "evilremoved"=>"Percent of evil removed on new day release?,int|10",
                "usewanted"=>"Use wanted status for arrest?,bool|1",   
                "useevil"=>"Use evil for arrest?,bool|1", 
                "minevil"=>"Minimum amount of evil to be stuck in jail?,int|20",
                "showforum"=>"Show forum in jail?,bool|1", 
                "Courthouse settings,title",
                "eventid"=>"Account number of village events NPC,int|0",            
                "turnwit"=>"How many turns to be a witness,int|3", 
                "turnbar"=>"How many turns to be a barrister,int|5",
                "bardk"=>"How many DKs above jailed to be a barrister,int|3",            
                "minlvl"=>"Minimum level to participate in trials,int|4",
			),
		"prefs"=>array(
			"Jail preferences,title",
                "injail"=>"Is player in jail?,bool|0",
                "wantedlevel"=>"What is players wanted level?,int|0",
                "playerloc" => "Where did they log off?, viewonly",
                "village" => "Village of the jail they're in|",
            "Court preferences,title",
                "barrister"=>"ID of barrister,int|0",            
                "wenttocourt"=>"Went to court today?,bool|0",
                "witness1"=>"ID of first witness,int|0", 
                "witness2"=>"ID of second witness,int|0", 
                "suicideattempts"=>"Suicide attempts?,int|0",
                "towncries"=>"How many towncries left?,int|1",
			),	            
		);
	return $info;
}

function jail_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("footer-hof");    
	module_addhook("village-desc");
	module_addhook("changesetting");
	module_addeventhook("forest", "return 100;");
	return true;
}

function jail_uninstall(){
	return true;
}

function jail_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "changesetting":
   			if ($args['setting'] == "villagename") {
    		if ($args['old'] == legacy_get_module_setting("jailloc")) {
       		legacy_set_module_setting("jailloc", $args['new']);
       }
    }
    break;
	case "village":
        if(legacy_get_module_pref("injail","jail")) redirect("runmodule.php?module=jail");
	    	if (legacy_get_module_setting("oneloc","jail")){
                if ($session['user']['location'] == legacy_get_module_setting("jailloc","jail")){
                    tlschema($args['schemas']['tavernnav']);
                    legacy_addnav($args['tavernnav']);
                    tlschema();
                    legacy_addnav("The Jail","runmodule.php?module=jail");
                }
            }    else{ 
				legacy_addnav($args['tavernnav']);
				legacy_addnav(array("%s Jail",$session['user']['location']),"runmodule.php?module=jail");
			}
    break;
    case "village-desc":    
		if(legacy_get_module_pref("wantedlevel","jail")>1) output("  You tread lightly in the village, avoiding eye contact with anyone that may have seen your face on a wanted poster.  ");
	break;
    case "newday":
        if(legacy_get_module_pref("injail","jail")){
        legacy_blocknav("news.php");
        legacy_blocknav("village.php");
        if ($session['user']['restorepage'] != "runmodule.php?module=jail&op=wakeup"){
            legacy_addnav("To your cell","runmodule.php?module=jail&op=wakeup");
        }
            legacy_set_module_pref("injail",0,"jail");
            legacy_set_module_pref("wantedlevel",0,"jail");    
            $evil=legacy_get_module_pref("alignment","alignment");
            if($evil< (legacy_get_module_setting("minevil","jail"))){
                if($evil<0) {$newevil=legacy_num($evil)*(-1);}
				else{$newevil=$evil;}
                $evil=legacy_num($evil)+(round(legacy_num($newevil)*((legacy_get_module_setting("evilremoved","jail"))*(0.01))));
                legacy_set_module_pref("alignment",$evil,"alignment");
            }
        }
        legacy_set_module_pref("barrister",0,"jail"); 
        legacy_set_module_pref("witness2",0,"jail");
        legacy_set_module_pref("witness1",0,"jail");
        legacy_set_module_pref("towncries",legacy_get_module_setting("maxtowncries","jail"),"jail");      
        legacy_set_module_pref("suicideattempts",0,"jail");
        legacy_set_module_pref("wenttocourt",0,"jail");
	break;
    case "footer-hof":
  		legacy_addnav("Wanted List");
		legacy_addnav("Most Wanted","runmodule.php?module=jail&op=hof");  
    break;
    
   } 
return $args;
}

function jail_runevent($type){
	global $session;
    $wanted = legacy_get_module_pref("wantedlevel","jail");
	$evil = legacy_get_module_pref("alignment","alignment");
	
	if ($wanted>0 and legacy_get_module_setting('usewanted') == 1){
		output("You encounter the sheriff who recognizes you from the wanted posters he was placing around the forest!  Looks like today is not you're lucky day.  You're going to jail.");
		$user = $session['user']['name'];
		legacy_addnews("The sheriff arrested %s in the forest!",$user);
		legacy_set_module_pref("injail",1,"jail");
		legacy_addnav("To jail","runmodule.php?module=jail");
	}
	else if ($evil<legacy_get_module_setting("minevil","jail") and legacy_get_module_setting('useevil') == 1){
		output("The sheriff can smell your evil from miles away, and has finally caught up to you.  Looks like today is not you're lucky day.  You're going to jail.");
		$user = $session['user']['name'];
				legacy_set_module_pref("injail",1,"jail");
		legacy_addnews("The sheriff arrested %s in the forest!",$user);
		legacy_addnav("To jail","runmodule.php?module=jail");
	}
	else{
		output("You encounter the sheriff who is searching through the forest for evil doers.  You smile as he passes you by.");
	}
	
}

function injailnav(){
    global $session;
    $barrister=legacy_get_module_pref("barrister","jail");
    $witness1=legacy_get_module_pref("witness1","jail");
    $witness2=legacy_get_module_pref("witness2","jail");
    $towncries=legacy_get_module_pref("towncries","jail");
    $injail=legacy_get_module_pref("injail","jail");
    $wenttocourt=legacy_get_module_pref("wenttocourt","jail");
    
    modulehook ("injail");
     
    if($witness1>0 && $witness2>0 && $barrister>0 && $wenttocourt==0) legacy_addnav("Get a court Date","runmodule.php?module=jail&op=courtdate"); 
    if($towncries>0) legacy_addnav("Use your town cry","runmodule.php?module=jail&op=towncry"); 
    if($injail==0) legacy_addnav("Take your things and go","runmodule.php?module=jail");
    legacy_addnav("Twiddle your thumbs","runmodule.php?module=jail&op=twiddle"); 
    legacy_addnav("Go to Sleep","runmodule.php?module=jail&op=sleep"); 
    legacy_addnav("Pay Bond","runmodule.php?module=jail&op=paybond"); 
    legacy_addnav("Attempt suicide","runmodule.php?module=jail&op=suicide"); 
    legacy_addnav("Ask for some soup - 1 gem","runmodule.php?module=jail&op=soup"); 
    if ((legacy_get_module_setting("showforum","jail")) && (is_module_active("forum"))){
        legacy_addnav("other");
        legacy_addnav("LotGD forum","runmodule.php?module=forum");
    }
	if ($session['user']['superuser'] &~ SU_DOESNT_GIVE_GROTTO){
        legacy_addnav("Superuser");
        legacy_addnav("Newday","newday.php");
    } 
}
        
function jail_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		$module=httpget("module");
		if ($module == "jail") include("modules/jail/jail.php");
	}
}
?> 