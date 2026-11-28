<?php
function inventorysuperviewer_getmoduleinfo(){
	$info = array(
		"name"=>"Inventory Super Viewer",
		"author"=>"Aelia",
		"version"=>"1.0",
		"category"=>"Administrative",
	);
	return $info;
}
function inventorysuperviewer_install(){
	module_addhook("superuser");
	return true;
}
function inventorysuperviewer_uninstall(){
	return true;
}
function inventorysuperviewer_dohook($hookname, $args){
	global $session;
	switch($hookname) {
		case "superuser":
			if ($session['user']['superuser'] & SU_EDIT_EQUIPMENT) {
				legacy_addnav("Mechanics");
				legacy_addnav("Inventory Super Viewer", "runmodule.php?module=inventorysuperviewer&op=main");
			}
		break;
	}
	return $args;
}
function inventorysuperviewer_run() {
	page_header("Inventory Super Viewer");
	require_once("lib/superusernav.php");
	require_once("lib/sanitize.php");
	require_once("lib/showform.php");
	$inventory = db_prefix("inventory");
	$item = db_prefix("item");    
	$ac = db_prefix("accounts");
	$superusermask = SU_HIDE_FROM_LEADERBOARD;
	$standardwhere = "(locked=0 AND ($ac.superuser & $superusermask) = 0)";
	$op = httpget("op");
	switch($op) {
		case "main":
			$sql = "SELECT $item.*, COUNT($inventory.itemid) AS quantity
					FROM $inventory
					INNER JOIN $item ON $item.itemid = $inventory.itemid
					INNER JOIN $ac ON $inventory.userid = $ac.acctid
					WHERE {$standardwhere}
					GROUP BY $item.itemid
					ORDER BY
						$item.class ASC,
						$item.name ASC";
			$result = db_query($sql);
			$itemlist=array();
			$format=array();
			array_push($format, "Inventory,title");
			while($row = db_fetch_assoc($result)) {
				$varname = 'inventory'.$row['itemid'];
				$itemlist[$varname] = $row['class']." / ".legacy_sanitize($row['name']). " [ <a href='runmodule.php?module=inventorysuperviewer&op=item&id={$row['itemid']}'>View</a> ]";
				legacy_addnav("", "runmodule.php?module=inventorysuperviewer&op=item&id={$row['itemid']}");
				$format[$varname] = sprintf("%sx,viewonly", $row['quantity']);
			}
			showform($format,$itemlist,true);
			break;
		case "item":
			$id = httpget("id");
			$sql = "SELECT $inventory.userid as userid, COUNT($inventory.itemid) AS quantity, $ac.name AS fullname
					FROM $inventory
					INNER JOIN $item ON $item.itemid = $inventory.itemid
					INNER JOIN $ac ON $inventory.userid = $ac.acctid
					WHERE $item.itemid=$id
					AND {$standardwhere}
					GROUP BY $inventory.userid
					ORDER BY
						quantity DESC";
			$result = db_query($sql);
			$itemlist=array();
			$format=array();
			require_once("modules/lib/itemhandler.php");
			$item = get_item((int)$id);
			output("Owners of `b".$item['class']." / ".legacy_sanitize($item['name'])."`b`0");
			while($row = db_fetch_assoc($result)) {
				$varname = 'inventory'.$row['userid'];
				$itemlist[$varname] = $row['fullname'];
				$format[$varname] = sprintf("%sx,viewonly", $row['quantity']);
			}
			showform($format,$itemlist,true);
			legacy_addnav("Back to Main List", "runmodule.php?module=inventorysuperviewer&op=main");
			break;
	}
	superusernav();
	page_footer();
}
?>