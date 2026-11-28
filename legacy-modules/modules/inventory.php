<?php
// translator ready
// addnews ready
// mail ready

function inventory_getmoduleinfo(){
	$info = array(
		"name"=>"Inventory Basic System",
		"version"=>"2.0",
		"author"=>"Christian Rutsch",
		"category"=>"Inventory",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1033",
//		"override_forced_nav"=>true,
		"settings"=>array(
			"Inventory - Selling items, title",
				"sellgold"=>"how much gold does selling an item return? (percent), int|66",
				"sellgems"=>"how much gems does selling an item return? (percent), int|66",
			"Inventory - Carrying items, title",
				"limit"=>"How many items canbe carried by user?, range, 0,1000,1|0",
				"Note: Setting this to 0 will allow the user to carry a limitless amount of items, note",
				"weight"=>"Maximum weiht users can carry?, range,0,1000,1|0",
				"Note: Setting this to 0 will allow the user to carry a limitless weight of items, note",
				"droppable"=>"Items are droppable?, bool|1",
			"Inventory - Setup,title",
				"withcharstats"=>"Enable the charstat popup for the inventory,bool|0",
				"Please understand that this function is still in an early beta phase and not fully working!,note",
		),
	);
	return $info;
}
function inventory_install(){
	require_once("modules/inventory/install.php");
	return true;
}

function inventory_uninstall(){
	require_once("modules/inventory/uninstall.php");
	return true;
}

function inventory_dohook($hookname,$args){
	require("modules/inventory/dohook/hook_$hookname.php");
	return $args;
}

function inventory_run(){
	require_once("modules/lib/itemhandler.php");
	defined("HOOK_NEWDAY") || define("HOOK_NEWDAY", 1);
	defined("HOOK_FOREST") || define("HOOK_FOREST", 2);
	defined("HOOK_VILLAGE") || define("HOOK_VILLAGE", 4);
	defined("HOOK_SHADES") || define("HOOK_SHADES", 8);
	defined("HOOK_FIGHTNAV") || define("HOOK_FIGHTNAV", 16);
	defined("HOOK_TRAIN") || define("HOOK_TRAIN", 32);
	defined("HOOK_INVENTORY") || define("HOOK_INVENTORY", 64);

	$op=httpget('op');
	require_once("modules/inventory/run/case_$op.php");
}

function inventory_showformitem($keyout, $val, $info) {
	legacy_rawoutput("<select name='$keyout'>");
	require_once("lib/sanitize.php");
	$sql = "SELECT itemid, name, class FROM ".db_prefix("item")." ORDER BY class ASC";
	$result = db_query($sql);
	$class = "";
	while ($row=db_fetch_assoc($result)) {
		if ($class != $row['class']) {
			legacy_rawoutput("<option value=''>=== {$row['class']} ===</option>");
			$class = $row['class'];
		}
		$name = legacy_full_sanitize($row['name']);
		if ($val == $row['itemid']) {
			$selected = "selected";
		} else {
			$selected = "";
		}
		legacy_rawoutput("<option value='{$row['itemid']}' $selected>{$row['itemid']} - $name</option>");
	}
	legacy_rawoutput("</select>");
}
?>