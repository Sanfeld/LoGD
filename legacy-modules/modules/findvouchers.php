<?php
function findvouchers_getmoduleinfo(){
	$info = array(
		"name"=>"Find Vouchers",
		"author"=>"Christian Rutsch (Find Loot)`n Modified by `%K`!alisiin",
		"version"=>"1.01",
		"category"=>"Inventory",
		"download"=>"`\$Contact Admin For Release",
		"settings"=>array(
			"Find Loot - Settings,title",
			"wkchance"=>"Chance to find voucher after a forest fight, range, 0, 100, 1|12",
			"tvchance"=>"Chance to find voucher after a travel fight, range, 0, 100, 1|15",
		),
	);
	return $info;
}
function findvouchers_install(){
	module_addhook("battle-victory");
	debug("Please use the item-editor to create some items with the category 'Vouchers' in order to use this mod properly.");
	module_addhook("hw-preserve");
	return true;
	}
function findvouchers_uninstall(){
	return true;
}
function findvouchers_dohook($hookname,$args){
	global $session;
	require_once("modules/lib/itemhandler.php");

	switch ($hookname){
		case "battle-victory":
			$chance = e_rand(1,100);
			if (($args['type'] == 'forest' && $chance<=legacy_get_module_setting("wkchance")) || ($args['type'] == 'travel' && $chance<=legacy_get_module_setting("tvchance"))) {
				$voucher = get_random_item("Vouchers");
				// get_random_item() Will return false, when no matching item is found
				// and return a proper item-array, when one is found.
				if ($voucher != false) {
					// Important: When handing over the itemid, make sure to hand it as real INT,
					// otherwise the function will search for an item named "1"
					if (add_item((int)$voucher['itemid']))
						output("`^Searching the lifeless body of `4%s`^ you find a `7%s`^.`n", $args['creaturename'], $voucher['name']);
				}
			}
			break;
		case "hw-preserve":
			$sql = "DELETE FROM ".db_prefix('inventory')." WHERE itemid IN (SELECT itemid FROM ".db_prefix('item')." WHERE class = 'Vouchers') AND userid = {$session['user']['acctid']}";
			db_query($sql);
			break;
	}
	return $args;
}
?>