<?php
function circulum_dwdestroyer_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Dwellings Destroyer",
		"description"=>"Gets rid of the dwellings a character may have at the choosing of Circulum.",
		"version"=>"1.0",
		"author"=>"`!K`%alisiin `#, based heavily on Circulum Vitae - Dwellings Coffer Emptier by `#Dilbert166`0",
		"category"=>"Circulum Vitae",
		"download"=>""
		);
    return $info;
}

function circulum_dwdestroyer_install() {
	module_addhook("circulum-chosen");
	return true;
}

function circulum_dwdestroyer_uninstall() {
  return true;
}

function circulum_dwdestroyer_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-chosen":
				$dw=db_prefix("dwellings");
				$sql="update $dw set gold = 0, gems = 0 where ownerid = " .$session['user']['acctid'];
				db_query($sql);
				$sql="delete from $dw  where ownerid = " .$session['user']['acctid'];
				db_query($sql);
				///these two lines reset the clan forge levels, too, otherwise they would not be able to forge weapons if forge level too high.
				legacy_set_module_pref("level","clanforge",0);
				legacy_set_module_pref("levela","clanforge",0);
				break;
			}
	return $args;
}
?>