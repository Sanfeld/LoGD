<?php
function dwestates_getmoduleinfo(){
    $info = array(
        "name"=>"Estate Dwellings",
		"version"=>"20060210",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=162",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
        "author"=>"<a href='http://www.joshuadhall.com' target=_new>Sixf00t4</a>",
        "category"=>"Dwellings",
        "description"=>"Gives estates as a dwelling option for players",
        "requires"=>array(
	       "dwellings"=>"20060105|By Sixf00t4, available on DragonPrime",
        ), 
        "settings"=>array(
            "estates Settings,title",
                "dwname"=>"What is the display name for this type?,text|`^estate",
                "dwnameplural"=>"What is the plural display name for this type?,text|`^estates",
                ""=>"<i>Enter display names in lowercase</i>,note",
                "globallimit"=>"How many are allowed globally? (0 = infinite),int|0",
                "goldcost"=>"What is the cost in gold?,int|100000",
                "gemcost"=>"What is the cost in gems?,int|100",
                "turncost"=>"How many turns does it cost to build?,int|35",
                "maxkeys"=>"What is max number of keys available per estate?,int|25",
                "ownersleep"=>"Enable sleeping for owner?,bool|0",
                "othersleep"=>"Enable sleeping for others?,bool|0",
                "maxsleep"=>"What is the max number of sleepers?,int|20",
                "dkreq"=>"How many DKs before they can see this type?,int|100",
				"typeid" => "What is the type number in the db?,viewonly|0",
			"Coffer Settings,title",
                "enablecof"=>"Enable coffers?,bool|1",
                "maxgold"=>"What is the max storage of gold? - 0 to disable,int|300000",
                "maxgems"=>"What is the max storage of gems? - 0 to disable,int|300",
				"goldxfer"=>"What is the amount limit for each coffer transaction of gold?(per level),int|2500",
                "gemsxfer"=>"What is the amount limit for each coffer transaction of gem?,int|25",
		),
        "prefs-city"=>array(
            "showdwestates"=>"Allow estates here?,bool|1",
            "loclimitdwestates"=>"How many total estatess are allowed here? (0 = infinite),int|0",
            "userloclimitdwestates"=>"How many estates are allowed per person here? (0 = infinite),int|1",
			),		
    );        
    return $info;
}

function dwestates_install(){
    module_addhook("dwellings");
    module_addhook("dwellings-list-type");
    if (!is_module_active('dwestates')){
        $sql = "SELECT module FROM ".db_prefix("dwellingtypes")." WHERE module='dwestates'";
        $res = db_query($sql);
        if(db_num_rows($res)==0){
            $sql = "INSERT INTO ".db_prefix("dwellingtypes")." (module) VALUES ('dwestates')";
            db_query($sql);
        }
    }
    $sql = "SELECT typeid FROM ".db_prefix("dwellingtypes")." WHERE module='dwestates'";
    $result = db_query($sql);
    $row = db_fetch_assoc($result);
    legacy_set_module_setting("typeid",$row['typeid'],"dwestates");
    return true;
}

function dwestates_uninstall() {
    $sql = "DELETE FROM ".db_prefix("dwellingtypes")." WHERE module='dwestates'";
    db_query($sql);  
	return true;
}

function dwestates_dohook($hookname,$args) {
	global $session;
	switch ($hookname) { 
        case "dwellings-list-type":
            legacy_addnav("Show Only Types");
            legacy_addnav(array("%s",ucfirst(legacy_translate_inline(legacy_get_module_setting("dwnameplural","dwestates")))),"runmodule.php?module=dwellings&op=list&showonly=dwestates&ref={$args['ref']}&sortby={$args['sortby']}&order={$args['order']}");
			break;
        case "dwellings":
            if(legacy_get_module_objpref("city",$args['cityid'],"showdwestates")){
				output("  High on the far hills, you see waving flags of the glorious %s`0 of the rich and fabulous.",legacy_translate_inline(legacy_get_module_setting("dwnameplural")));
				if($args['allowbuy']==1 && $session['user']['dragonkills']>=legacy_get_module_setting("dkreq")){
					$cityid=$args['cityid'];
					legacy_addnav("Options");
					legacy_addnav(array("Establish a %s",ucfirst(legacy_translate_inline(legacy_get_module_setting("dwname","dwestates")))),"runmodule.php?module=dwellings&op=buy&type=dwestates&subop=presetup&cityid=$cityid");
				}
			}
			break;
	}
	return $args;
}

function dwestates_run(){}
?>