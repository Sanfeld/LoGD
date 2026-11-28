<?php
function dwpalaces_getmoduleinfo(){
    $info = array(
        "name"=>"Palace Dwellings",
		"version"=>"20060210",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=162",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
        "author"=>"<a href='http://www.joshuadhall.com' target=_new>Sixf00t4</a>",
        "category"=>"Dwellings",
        "description"=>"Gives palaces as a dwelling option for players",
        "requires"=>array(
	       "dwellings"=>"20060105|By Sixf00t4, available on DragonPrime",
        ), 
        "settings"=>array(
            "palaces Settings,title",
                "dwname"=>"What is the display name for this type?,text|`7palace",
                "dwnameplural"=>"What is the plural display name for this type?,text|`7palaces",
                ""=>"<i>Enter display names in lowercase</i>,note",
                "globallimit"=>"How many are allowed globally? (0 = infinite),int|0",
                "goldcost"=>"What is the cost in gold?,int|100000",
                "gemcost"=>"What is the cost in gems?,int|100",
                "turncost"=>"How many turns does it cost to build?,int|35",
                "maxkeys"=>"What is max number of keys available per palace?,int|15",
                "ownersleep"=>"Enable sleeping for owner?,bool|0",
                "othersleep"=>"Enable sleeping for others?,bool|0",
                "maxsleep"=>"What is the max number of sleepers?,int|8",
                "dkreq"=>"How many DKs before they can see this type?,int|15",
				"typeid" => "What is the type number in the db?,viewonly|0",
			"Coffer Settings,title",
                "enablecof"=>"Enable coffers?,bool|1",
                "maxgold"=>"What is the max storage of gold? - 0 to disable,int|50000",
                "maxgems"=>"What is the max storage of gems? - 0 to disable,int|25",
				"goldxfer"=>"What is the amount limit for each coffer transaction of gold?(per level),int|800",
                "gemsxfer"=>"What is the amount limit for each coffer transaction of gem?,int|2",
		),
        "prefs-city"=>array(
            "showdwpalaces"=>"Allow palaces here?,bool|1",
            "loclimitdwpalaces"=>"How many total palacess are allowed here? (0 = infinite),int|0",
            "userloclimitdwpalaces"=>"How many palaces are allowed per person here? (0 = infinite),int|1",
			),		
    );        
    return $info;
}

function dwpalaces_install(){
    module_addhook("dwellings");
    module_addhook("dwellings-list-type");
    if (!is_module_active('dwpalaces')){
        $sql = "SELECT module FROM ".db_prefix("dwellingtypes")." WHERE module='dwpalaces'";
        $res = db_query($sql);
        if(db_num_rows($res)==0){
            $sql = "INSERT INTO ".db_prefix("dwellingtypes")." (module) VALUES ('dwpalaces')";
            db_query($sql);
        }
    }
    $sql = "SELECT typeid FROM ".db_prefix("dwellingtypes")." WHERE module='dwpalaces'";
    $result = db_query($sql);
    $row = db_fetch_assoc($result);
    legacy_set_module_setting("typeid",$row['typeid'],"dwpalaces");
    return true;
}

function dwpalaces_uninstall() {
    $sql = "DELETE FROM ".db_prefix("dwellingtypes")." WHERE module='dwpalaces'";
    db_query($sql);  
	return true;
}

function dwpalaces_dohook($hookname,$args) {
	global $session;
	switch ($hookname) { 
        case "dwellings-list-type":
            legacy_addnav("Show Only Types");
            legacy_addnav(array("%s",ucfirst(legacy_translate_inline(legacy_get_module_setting("dwnameplural","dwpalaces")))),"runmodule.php?module=dwellings&op=list&showonly=dwpalaces&ref={$args['ref']}&sortby={$args['sortby']}&order={$args['order']}");
			break;
        case "dwellings":
            if(legacy_get_module_objpref("city",$args['cityid'],"showdwpalaces")){
				output("  High on the far hills, you see waving flags of the glorious %s`0 of the rich and fabulous.",legacy_translate_inline(legacy_get_module_setting("dwnameplural")));
				if($args['allowbuy']==1 && $session['user']['dragonkills']>=legacy_get_module_setting("dkreq")){
					$cityid=$args['cityid'];
					legacy_addnav("Options");
					legacy_addnav(array("Establish a %s",ucfirst(legacy_translate_inline(legacy_get_module_setting("dwname","dwpalaces")))),"runmodule.php?module=dwellings&op=buy&type=dwpalaces&subop=presetup&cityid=$cityid");
				}
			}
			break;
	}
	return $args;
}

function dwpalaces_run(){}
?>