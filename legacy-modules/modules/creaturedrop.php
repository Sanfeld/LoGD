<?php

function creaturedrop_getmoduleinfo() {
	$info = array(
		"name"=>"Creature Item Drop",
		"author"=>"Iori",
		"version"=>"1.0",
		"category"=>"Inventory",
		"download"=>"here",
		"requires"=>array(
			"inventory"=>"Inventory Basic System, by XChrisX",
		),
		"prefs-creatures"=>array(
			"Creature Item Drop,title",
			"drop"=>"Which item can this creature drop?,item|",
			"chance"=>"Percentage chance the item will be dropped upon victory?,range,0,100,1|0",
			"dk"=>"How many Dragonkills must the player have before this item can be dropped by this creature?,int|0",
		),
	);
	return $info;
}

function creaturedrop_install() {
	module_addhook("showformextensions");
	module_addhook("battle-victory");
	return true;
}

function creaturedrop_uninstall() {
	return true;
}

function creaturedrop_dohook($hookname,$args) {
	global $session;
	require_once("modules/lib/itemhandler.php");
	if ($hookname == "battle-victory") {
		$chance = legacy_get_module_objpref("creatures",$args['creatureid'],"chance");
		$dk = legacy_get_module_objpref("creatures",$args['creatureid'],"dk");
		if ($session['user']['dragonkills'] >= $dk && ($args['type'] == 'forest' || $args['type'] == 'travel') && e_rand(1,100) <= $chance) {
			$drop = legacy_get_module_objpref("creatures",$args['creatureid'],"drop");
			debug($drop['name']);
			if ((int)$drop != "0" && $drop != "None") {
				add_item_by_id($drop);
				$itemname = get_item_by_id($drop);
				output("`^Searching the lifeless body of `4%s`^ you find a `7%s`^.`n",$args['creaturename'],$itemname['name']);
			}
		}
	} elseif ($hookname == "showformextensions") {
		$args['item'] = "creaturedrop_showform";
	}
	return $args;
}

function creaturedrop_showform($keyout, $val, $info) {
	$sql = "SELECT itemid,name FROM ".db_prefix("items")." ORDER BY itemid";
	$result = db_query($sql);
	legacy_rawoutput("<select name='$keyout'><option value='0'>".legacy_translate_inline("None")."</option>");
	while ($row = db_fetch_assoc($result)) {
		$itemid = $row['itemid'];
		$name = legacy_color_sanitize($row['name']);
		if ($val == $itemid) {
			legacy_rawoutput("<option value='$itemid' selected>".htmlentities("$name", ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."</option>");
		} else {
			legacy_rawoutput("<option value='$itemid'>".htmlentities("$name", ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."</option>");
		}
	}
	legacy_rawoutput("</select>");
}

function creaturedrop_run() {
}
?>