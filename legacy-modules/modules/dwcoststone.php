<?php
function dwcoststone_getmoduleinfo(){
	$info = array(
		"name"=>"Dwellings Cost Stone",
		"version"=>"5.01",
		"download"=>"",
        "author"=>"Sixf00t4, DaveS Upgrade",
		"category"=>"Dwellings",
		"description"=>"Allows dwellings to cost stone",
		"requires"=>array(
		   "dwellings"=>"20051118|By Sixf00t4, available on DragonPrime",
		   "quarry"=>"5.0|By DaveS, available on DragonPrime",
		), 
		"prefs-dwellings"=>array(
			"Dwelling Cost Stone,title",
			"stonespent"=>"How much stone have they spent on this dwelling?,int|0",
		),	
		"prefs-dwellingtypes"=>array(
			"Dwelling Type Prefs,title",
			"stonecost"=>"How much stone does it cost to buy this type of dwelling?,int|5",
		),
	);
		return $info;
}
function dwcoststone_install(){
	module_addhook("dwellings-pay-costs"); 
	module_addhook("dwellings-pay-input");
	module_addhook("dwellings-buy-setup");
	module_addhook("dwellings-buy-valuecheck");	
	return true;
}
function dwcoststone_uninstall() {
	return true;
}
function dwcoststone_dohook($hookname,$args) {
	global $session;
	switch ($hookname) {
		case "dwellings-buy-valuecheck":
			$typeid= legacy_get_module_setting("typeid",$args['type']);
			$paidstone = abs((int)httppost('paidstone'));
			if ($paidstone < 0) $paidstone = 0;
			$allprefs=unserialize(legacy_get_module_pref('allprefs','quarry'));
			$stoneavailable = $allprefs['blocks'];
			if($stoneavailable<$paidstone){
				$args['allowpay']=0;
				legacy_blocknav("runmodule.php?module=dwellings&op=build&type=".$args['type']."&dwid=".$args['dwid']."");
				output("`nYou do not have that much stone.");
			}elseif($paidstone>(legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"stonecost"))-legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"stonespent")))){
				$args['allowpay']=0;
				legacy_blocknav("runmodule.php?module=dwellings&op=build&type=".$args['type']."&dwid=".$args['dwid']."");
				output("`nYou have tried to spend more stone than you need to.");
			}
		break;
		case "dwellings-buy-setup":
			$typeid= legacy_get_module_setting("typeid",$args['type']);
			$paidstone = abs((int)httppost('paidstone'));
			if ($paidstone < 0) $paidstone = 0;
			$stonespent=legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"stonespent"))+legacy_num($paidstone);				
			legacy_set_module_objpref("dwellings",$args['dwid'],"stonespent",$stonespent);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','quarry'));
			$allprefs['blocks']=legacy_num($allprefs['blocks'])-legacy_num($paidstone);
			legacy_set_module_pref('allprefs',serialize($allprefs),'quarry');
			if($stonespent<legacy_get_module_objpref("dwellingtypes",$typeid,"stonecost")){
				$args['finished']=0;			
			}
		break;
		case "dwellings-pay-costs":
			$typeid=legacy_get_module_setting("typeid",$args['type']);
			$coststone=legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"stonecost")) - legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"stonespent"));
			if($coststone) output("%s Stone`n",$coststone);
		break;
		case "dwellings-pay-input":
			$typeid= legacy_get_module_setting("typeid",$args['type']);
			$coststone=legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"stonecost")) - legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"stonespent"));
			$stone = legacy_translate_inline("Stone");
			if($coststone) legacy_rawoutput("$stone: <input id='input' name='paidstone' width=5><br>");		
		break;		
	}
	return $args;
}
?>