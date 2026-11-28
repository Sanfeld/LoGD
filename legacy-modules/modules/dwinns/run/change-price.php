<?php 
	$dwid = httpget("dwid");
	$change = httpget("change");
	page_header("Changing room price");
	
	$sql = "SELECT stars, price FROM " . db_prefix("dwinns") . " WHERE dwid='$dwid'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$stars = $row['stars'];
	$price = $row['price'];
	
	$sql = "SELECT name FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
	$result = db_query($sql);
	$row = db_fetch_assoc($result); 
	if($row['name']==""){
		$name = legacy_translate_inline("Unnamed");
	}else 
		$name = $row['name'];
	
	$basisprice = legacy_get_module_setting("basisprice","dwinns");
	$starprice = legacy_num($basisprice) + legacy_num( (legacy_num($basisprice) / 2) * legacy_num($stars)); 
	$minprice = legacy_num($starprice) - legacy_num(3 * legacy_num($stars));
	$maxprice = legacy_num($starprice) + legacy_num(3 * legacy_num($stars));
	$newprice = legacy_num($price) + legacy_num($change);
	
	output("`2You changed your room price from %s to %s.`n`n",$price,$newprice);
	
	$sql = "UPDATE " . db_prefix("dwinns") . " SET price='$newprice' WHERE dwid='$dwid'";
	db_query($sql);
	
	$price = $newprice;
	
	output("`2The current price of renting a room in %s`2 is at `6%s gold`2 per night per level. ",$name,$price);
	output("`2The minimum price for a night can be down to `6%s gold`2 or up to `6%s gold`2.`n`n",$minprice,$maxprice);
	output("`2`nDo you wish to change the price of the rent again?");
	
	if(legacy_num($price)+25<=$maxprice)
		legacy_addnav("Yes, increase price by 25 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=25");
	if(legacy_num($price)+5<=$maxprice)
		legacy_addnav("Yes, increase price by 5 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=5");
	if(legacy_num($price)+1<=$maxprice)
		legacy_addnav("Yes, increase price by 1 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=1");
	
	legacy_addnav(array("Back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
	
	if(legacy_num($price)-1>=$minprice){
		legacy_addnav("Yes, lower price by 1 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=-1");
		if(legacy_num($price)-5>=$minprice){
			legacy_addnav("Yes, lower price by 5 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=-5");
			if(legacy_num($price)-25>=$minprice)
				legacy_addnav("Yes, lower price by 25 gold","runmodule.php?module=dwinns&op=change-price&dwid=$dwid&change=-25");
		}
	}
?>