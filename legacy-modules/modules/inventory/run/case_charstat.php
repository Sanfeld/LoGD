<?php
	global $session;
	require_once("lib/sanitize.php");
	defined("OVERRIDE_FORCED_NAV") || define("OVERRIDE_FORCED_NAV", true);
	$item = db_prefix("item");
	$inventory = db_prefix("inventory");
	$op2 = httpget('op2');
	$id = httpget('id');
	switch($op2) {
		case "show":
			$sql = "SELECT $item.name, $item.description FROM $item WHERE itemid=$id;";
			$row = db_fetch_assoc(db_query($sql));
			output("`vDescription of %s`v:`n",$row['name']);
			output_notl("%s`0`n`n",$row['description']);
			break;
		case "equip":
			$thing = get_item((int)$id);
			$sql = "SELECT $inventory.itemid FROM $inventory INNER JOIN $item ON $inventory.itemid = $item.itemid WHERE $item.equipwhere = '".$thing['equipwhere']."' AND $inventory.equipped = 1";
			$result = db_query($sql);
			while ($row = db_fetch_assoc($result)) $wh[] = $row['itemid'];
			if (is_array($wh) && count($wh)) {
				modulehook("unequip-item", array("ids"=>$wh));
				$sql = "UPDATE $inventory SET equipped = 0 WHERE itemid IN (".join(",",$wh).")";
				db_query($sql);
			}
			modulehook("equip-item", array("id"=>$id));
			$sql = "UPDATE $inventory SET equipped = 1 WHERE itemid = $id AND userid = {$session['user']['acctid']} LIMIT 1";
			$result = db_query($sql);
			break;
		case "unequip":
			modulehook("unequip-item", array("ids"=>array($id)));
			$sql = "UPDATE $inventory SET equipped = 0 WHERE itemid = $id AND userid = {$session['user']['acctid']}";
			$result = db_query($sql);
			break;
		case "drop":
			$id = httpget('id');
			$invid = httpget('invid');
			remove_item((int)$id, 1, false, $invid);
			break;
		case "dropall":
			$id = httpget('id');
			$qty = httpget('qty');
			remove_item((int)$id, $qty);
			break;
		case "activate":
			$id = httpget('id');
			$acitem = get_inventory_item((int)$id);
			require_once("lib/buffs.php");
			if ($acitem['buffid'] > 0)
				apply_buff($acitem['name'], get_buff($acitem['buffid']));
			if ($acitem['charges'] > 1)
				uncharge_item((int)$id, 1);
			else
				remove_item((int)$id);
			if ($acitem['execvalue'] > "") {
				if ($acitem['exectext'] > "") {
					output($acitem['exectext'], $acitem['name']);
				} else {
					output("You activate %s!", $acitem['name']);
				}
				require_once("modules/lib/itemeffects.php");
				output_notl("`n`n%s", get_effect($acitem));
			}
			break;
	}
	popup_header("Your Inventory ");
	output("You are currently wearing the following items:`n`n");
	$layout = array(
//		"Weapons,title",
//			"righthand",
//			"lefthand",
//		"Armor,title",
//			"head",
//			"body",
//			"arms",
//			"legs",
//			"feet",
		"Miscellaneous,title",
//			"ring1",
//			"ring2",
//			"ring3",
//			"neck",
//			"belt",
//		"Unequippables,title",
			"Unequippables",
	);
	$sql = "SELECT $item.*,
					MAX($inventory.equipped) AS equipped,
					COUNT($inventory.equipped) AS quantity,
					$inventory.sellvaluegold AS sellvaluegold,
					$inventory.sellvaluegems AS sellvaluegems,
					$inventory.invid AS invid
				FROM $item
				INNER JOIN $inventory ON $inventory.itemid = $item.itemid
				WHERE  $inventory.userid = {$session['user']['acctid']}
				GROUP BY $inventory.itemid
				ORDER BY $item.equipwhere ASC, $item.class ASC, $item.name ASC";
	/*$item.equippable = 0 AND*/
	$result = db_query($sql);
	$inventory = array();
	while($row = db_fetch_assoc($result)) {
		if ($row['equippable'] == false)
			$inventory['Unequippables'][] = $row;
		else
			$inventory[$row['equipwhere']][] = $row;
	}
	inventory_showform($layout, $inventory);
	popup_footer();

function inventory_showform($layout,$row){
	global $session;
 	static $showform_id=0;
 	static $title_id=0;
 	$showform_id++;
 	$formSections = array();
	if ($showform_id==1){
		$startIndex = (int)httppost("showFormTabIndex");
		if ($startIndex == 0){
			$startIndex = 1;
		}
		if (isset($session['user']['prefs']['tabconfig']) && $session['user']['prefs']['tabconfig'] == 0) {
		} else {
		 	legacy_rawoutput("
		 	<script language='JavaScript'>
		 	function prepare_form(id){
		 		var theTable;
		 		var theDivs='';
		 		var x=0;
		 		var weight='';
		 		for (x in formSections[id]){
		 			theTable = document.getElementById('showFormTable'+x);
		 			if (x != $startIndex ){
			 			theTable.style.visibility='hidden';
			 			theTable.style.display='none';
			 			weight='';
			 		}else{
			 			theTable.style.visibility='visible';
			 			theTable.style.display='inline';
			 			weight='color: yellow;';
			 		}
			 		theDivs += \"<div id='showFormButton\"+x+\"' class='trhead' style='\"+weight+\"float: left; cursor: pointer; cursor: hand; padding: 5px; border: 1px solid #000000;' onClick='showFormTabClick(\"+id+\",\"+x+\");'>\"+formSections[id][x]+\"</div>\";
		 		}
		 		theDivs += \"<div style='display: block;'>&nbsp;</div>\";
				theDivs += \"<input type='hidden' name='showFormTabIndex' value='$startIndex' id='showFormTabIndex'>\";
		 		document.getElementById('showFormSection'+id).innerHTML = theDivs;
		 	}
		 	function showFormTabClick(formid,sectionid){
		 		var theTable;
		 		var theButton;
		 		for (x in formSections[formid]){
		 			theTable = document.getElementById('showFormTable'+x);
		 			theButton = document.getElementById('showFormButton'+x);
		 			if (x == sectionid){
		 				theTable.style.visibility='visible';
		 				theTable.style.display='inline';
		 				theButton.style.fontWeight='normal';
		 				theButton.style.color='yellow';
						document.getElementById('showFormTabIndex').value = sectionid;
		 			}else{
		 				theTable.style.visibility='hidden';
		 				theTable.style.display='none';
		 				theButton.style.fontWeight='normal';
		 				theButton.style.color='';
		 			}
		 		}
		 	}
		 	formSections = new Array();
			</script>");
		}
	}

 	legacy_rawoutput("<table width='100%' cellpadding='0' cellspacing='0'><tr><td>");
	legacy_rawoutput("<div id='showFormSection$showform_id'></div>");
	legacy_rawoutput("</td></tr><tr><td>&nbsp;</td></tr><tr><td>");
	$i = 0;
	$wheres = legacy_translate(array("righthand"=>"Right Hand","lefthand"=>"Left Hand","head"=>"Your Head","body"=>"Upper Body","arms"=>"Your Arms","legs"=>"Lower Body","feet"=>"Your Feet","ring1"=>"First Ring","ring2"=>"Second Ring","ring3"=>"Third Ring","neck"=>"Around your Neck","belt"=>"Around your Waist"));
	$equip = legacy_translate_inline("Equip");
	$unequip = legacy_translate_inline("Unequip");
	$activate = legacy_translate_inline("Activate");
	$drop = legacy_translate_inline("Drop");
	$dropall = legacy_translate_inline("All");
	while(list($key,$val)=each($layout)){
		if (is_array($val)) {
			$v = $val[0];
			$info = split(",", $v);
			$val[0] = $info[0];
			$info[0] = $val;
		} else {
			$info = split(",",$val);
		}
		if (is_array($info[0])) {
			$info[0] = call_user_func_array("sprintf_translate", $info[0]);
		} else {
			$info[0] = legacy_translate($info[0]);
		}
		if (isset($info[1])) $info[1] = trim($info[1]);
		else $info[1] = "";

		if ($info[1]=="title"){
		 	$title_id++;
		 	$formSections[$title_id] = $info[0];
		 	legacy_rawoutput("<table id='showFormTable$title_id' cellpadding='2' cellspacing='0'>");
			legacy_rawoutput("<tr><td colspan='2' class='trhead'>",true);
			output_notl("`b%s`b", $info[0], true);
			legacy_rawoutput("</td></tr>",true);
			$i=0;
		} else {
			if (isset($row[$val])) {
				$item = $row[$val];
//				rawoutput("<tr class='".($i%2?'trlight':'trdark')."'><td valign='top'>");
//				output_notl("%s ->", $wheres[$info[0]],true);
//				rawoutput("</td><td valign='top'>");
				legacy_rawoutput("<table border=0 cellpadding=1 cellspacing=0>");
				$class = "";
				while(list($itskey, $itsval) = each($item)) {
					if ($itsval['class'] != $class) {
						legacy_rawoutput("<tr class='trhead'><td colspan=5>");
						$tl_class = legacy_translate_inline($itsval['class']);
						output_notl("`b`^%s`b", $tl_class);
						legacy_rawoutput("</td></tr>");
					}
					$colcount = 1;
					if ($itsval['equipped'] && $itsval['equippable']) $colcount++;
					if ($itsval['equippable'] == 1) $colcount++;
					if ($itsval['activationhook'] & 64) $colcount++;
					if ($itsval['droppable'] == true) $colcount++;
					legacy_rawoutput("<tr><td colspan='".(5-legacy_num($colcount))."'>");
					output_notl("%s`7%s`7 (%s)", $itsval['equipped']?"`^*":"", $itsval['name'], $itsval['quantity']);
					if ($itsval['equipped'] && $itsval['equippable']) {
						legacy_rawoutput("<td>");
						legacy_rawoutput("[&nbsp;<a href='runmodule.php?module=inventory&op=charstat&op2=unequip&id={$itsval['itemid']}'>$unequip</a>&nbsp;]");
						legacy_addnav("", "runmodule.php?module=inventory&op=charstat&op2=unequip&id={$itsval['itemid']}");
						legacy_rawoutput("</td>");
					} else if ($itsval['equippable'] == 1) {
						legacy_rawoutput("<td>");
						legacy_rawoutput("[&nbsp;<a href='runmodule.php?module=inventory&op=charstat&op2=equip&id={$itsval['itemid']}'>$equip</a>&nbsp;]");
						legacy_addnav("", "runmodule.php?module=inventory&op=charstat&op2=equip&id={$itsval['itemid']}");
						legacy_rawoutput("</td>");
					}
					if ($itsval['activationhook'] & 64) {
						legacy_rawoutput("<td>");
						legacy_rawoutput("[&nbsp;<a href='runmodule.php?module=inventory&op=charstat&op2=activate&id={$itsval['itemid']}'>$activate</a>&nbsp;]");
						legacy_addnav("", "runmodule.php?module=inventory&op=charstat&op2=activate&id={$itsval['itemid']}");
						legacy_rawoutput("</td>");
					}
					if ($itsval['droppable'] == true) {
						legacy_rawoutput("<td>");
						legacy_rawoutput("[&nbsp;<a href='runmodule.php?module=inventory&op=charstat&op2=drop&id={$itsval['itemid']}&invid={$itsval['invid']}'>$drop</a>&nbsp;|&nbsp;<a href='runmodule.php?module=inventory&op=charstat&op2=dropall&id={$itsval['itemid']}&qty={$itsval['quantity']}'>$dropall</a>&nbsp;]");
						legacy_addnav("", "runmodule.php?module=inventory&op=charstat&op2=drop&id={$itsval['itemid']}&invid={$itsval['invid']}");
						legacy_addnav("", "runmodule.php?module=inventory&op=charstat&op2=dropall&id={$itsval['itemid']}&qty={$itsval['quantity']}");
						legacy_rawoutput("</td>");
					}
					legacy_rawoutput("<td nowrap>");
					output("(Gold value: %s, Gem Value: %s)", max($itsval['gold'],$itsval['sellvaluegold']), max($itsval['gems'], $itsval['sellvaluegems']));
					legacy_rawoutput("</td></tr>");
					legacy_rawoutput("<tr><td colspan='5'>");
					$tl_desc = legacy_translate_inline($itsval['description']);
					output_notl("`i%s`i", $tl_desc, true);
					legacy_rawoutput("</tr></td>");
					$class = $itsval['class'];
				}
				$i++;
			}
		}
		legacy_rawoutput("</td></tr>",true);
	}
	legacy_rawoutput("</table><br>",true);
	if (isset($session['user']['prefs']['tabconfig']) && $session['user']['prefs']['tabconfig'] == 0) {
	} else {
		legacy_rawoutput("<script language='JavaScript'>");
		legacy_rawoutput("formSections[$showform_id] = new Array();");
		reset($formSections);
		while (list($key,$val)=each($formSections)){
			legacy_rawoutput("formSections[$showform_id][$key] = '".addslashes($val)."';");
		}
		legacy_rawoutput("
		prepare_form($showform_id);
		</script>");
	}
	legacy_rawoutput("</td></tr></table>");
}
?>