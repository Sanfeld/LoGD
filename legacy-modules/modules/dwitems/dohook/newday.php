<?php
if($session['user']['location']==legacy_get_module_setting("logoutlocation","dwellings")){
	debug("Slept Inside Dwelling");
	$dwid = legacy_get_module_pref("dwelling_saver","dwellings");
	if($dwid!=""){
		$dwitems = db_prefix("dwitems");
		$dwellingsitems = db_prefix("dwellingsitems");
		$sql = "SELECT $dwitems.name AS name, $dwitems.amount AS amount, $dwitems.chance AS chance, $dwitems.type AS type, $dwitems.newdaytext AS newdaytext, $dwellingsitems.quantity AS quantity FROM $dwitems INNER JOIN $dwellingsitems ON $dwitems.itemID = $dwellingsitems.itemID WHERE $dwellingsitems.dwid=$dwid";
		$result = db_query($sql);
		$maxchance = legacy_get_module_setting("maxchance","dwitems");
		while($row = db_fetch_assoc($result)){
			debug($row['name']);
			$quantity=$row['quantity'];
			if($quantity > 1 && $quantity > (legacy_num($row['chance']) / 100 * legacy_num($maxchance))){
				$quantity = floor(legacy_num($row['chance']) / 100 * legacy_num($maxchance));
			}
			if(e_rand(1,$row['chance'])<=$quantity){
				if($row['type']!=7){
					output("`n%s`n",$row['newdaytext']);
					switch($row['type']){
						case 0:
							$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num($row['amount']);
							break;
						case 1:
							$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($row['amount']);
							break;
						case 2:
							$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($row['amount']);
							break;
						case 3:
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($row['amount']);
							break;
						case 4:
							$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num($row['amount']);
							break;
						case 5:
							$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($row['amount']);
							break;
						case 6:
							$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($row['amount']);
							break;
					}
				}else{
					if($row['newdaytext']=="")
					require_once("modules/dwitems/items/" . preg_replace("/\s/", "_", $row['name']) . "_newday.php");
					else
					output("`n%s`n",$row['newdaytext']);
				}
			}
		}
	}
}
?>
