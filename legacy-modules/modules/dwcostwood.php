<?php
function dwcostwood_getmoduleinfo(){
	$info = array(
		"name"=>"Dwellings Cost Wood",
		"version"=>"5.01	",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=162",
		"author"=>"Sixf00t4, DaveS Upgrade",
		"category"=>"Dwellings",
		"description"=>"Allows dwellings to cost wood",
		"requires"=>array(
		   "dwellings"=>"20051118|By Sixf00t4, available on DragonPrime",
		   "lumberyard"=>"5.0|By DaveS, available on DragonPrime",
		), 
		"prefs-dwellings"=>array(
			"Dwelling Cost Wood,title",
			"woodspent"=>"How much wood have they spent on this dwelling?,int|0",
		),	
		"prefs-dwellingtypes"=>array(
			"Dwelling Type Prefs,title",
			"woodcost"=>"How much wood does it cost to buy this type of dwelling?,int|5",
		),
	);
		return $info;
}
function dwcostwood_install(){
	module_addhook("dwellings-pay-costs"); 
	module_addhook("dwellings-pay-input");
	module_addhook("dwellings-buy-setup");
	module_addhook("dwellings-buy-valuecheck");	
	return true;
}
function dwcostwood_uninstall() {
	return true;
}
function dwcostwood_dohook($hookname,$args) {
	global $session;
	switch ($hookname) {
		case "dwellings-buy-valuecheck":
			$typeid= legacy_get_module_setting("typeid",$args['type']);
			$paidwood = abs((int)httppost('paidwood'));
			if ($paidwood < 0) $paidwood = 0;
			$allprefs=unserialize(legacy_get_module_pref('allprefs','lumberyard'));
			$woodavailable = $allprefs['squares'];
			if($woodavailable < $paidwood){
				$args['allowpay'] = 0;
				legacy_blocknav("runmodule.php?module=dwellings&op=build&type=".$args['type']."&dwid=".$args['dwid']."");
				output("`nYou do not have that much wood.");
			}elseif($paidwood > (legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"woodcost"))-legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"woodspent")))){
				$args['allowpay'] = 0;
				legacy_blocknav("runmodule.php?module=dwellings&op=build&type=".$args['type']."&dwid=".$args['dwid']."");
				output("`nYou have tried to spend more wood than you need to.");
			}
		break;
		case "dwellings-buy-setup":
			$typeid= legacy_get_module_setting("typeid",$args['type']);
			$paidwood = abs((int)httppost('paidwood'));
			if ($paidwood < 0) $paidwood = 0;
			$woodspent = legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"woodspent"))+legacy_num($paidwood);				
			legacy_set_module_objpref("dwellings",$args['dwid'],"woodspent",$woodspent);
			$allprefs=unserialize(legacy_get_module_pref('allprefs','lumberyard'));
			$allprefs['squares']=legacy_num($allprefs['squares'])-legacy_num($paidwood);
			legacy_set_module_pref('allprefs',serialize($allprefs),'lumberyard');	
			if($woodspent != legacy_get_module_objpref("dwellingtypes",$typeid,"woodcost")){
				$args['finished'] = 0;			
			}
		break;
		case "dwellings-pay-costs":
			$typeid = legacy_get_module_setting("typeid",$args['type']);
			$costwood = legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"woodcost")) - legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"woodspent"));
			if($costwood) output("`q%s Wood`n`0",$costwood);
		break;
		case "dwellings-pay-input":
			$typeid = legacy_get_module_setting("typeid",$args['type']);
			$costwood = legacy_num(legacy_get_module_objpref("dwellingtypes",$typeid,"woodcost")) - legacy_num(legacy_get_module_objpref("dwellings",$args['dwid'],"woodspent"));
			$wood = legacy_translate_inline("Wood");
			if($costwood) legacy_rawoutput("$wood: <input id='input' name='paidwood' width=5><br>");		
		break;		
	}
	return $args;
}
?>