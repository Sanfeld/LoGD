<?php
function owncof_getmoduleinfo(){
    $info = array(
        "name"=>"Coffers only for Dwelling Owner",
        "version"=>"20051220",
        "author"=>"Sixf00t4",
        "category"=>"Dwellings",
        "description"=>"Allows coffers only to be accessible by the owner",
        "requires"=>array(
	       "dwellings"=>"20051110|By Sixf00t4, available on DragonPrime",
        ), 
	);
        return $info;
}

function owncof_install(){
    module_addhook("dwellings-inside"); 
    return true;
}

function owncof_uninstall() {
	return true;
}

function owncof_dohook($hookname,$args) {
	global $session;
    $sql="select ownerid from ".db_prefix("dwellings")." where dwid=".$args['dwid']."";
    $res=db_query($sql);
    $row=db_fetch_assoc($res);
    if($session['user']['acctid']!=$row['ownerid']){
        legacy_blocknav("runmodule.php?module=dwellings&op=coffers&dwid={$args['dwid']}");
    }
	return $args;
}

function owncof_run(){}
?>