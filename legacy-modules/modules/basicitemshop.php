<?php

function basicitemshop_getmoduleinfo(){
	$info = array(
		"name"=>"Basic Item Shop",
		"version"=>"1.10",
		"author"=>"Christian Rutsch",
		"category"=>"Inventory",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1033",
		"settings"=>array(
			"Basic Item Shop, title",
				"every"=>"Shop appears in every city, bool|1",
				"location"=>"If not it appears in, location|".getsetting("villagename", LOCATION_FIELDS),
		),
	);
	return $info;
}
function basicitemshop_install(){
	///module_addhook("village");
        module_addhook("gardens");
	return true;
}

function basicitemshop_uninstall(){
	return true;
}

function basicitemshop_dohook($hookname,$args){
	global $session;
	switch($hookname) {
		case "village":
			if (legacy_get_module_setting("every") || $session['user']['location'] == legacy_get_module_setting("location")) {
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`QThe Traveler's Shack", "runmodule.php?module=basicitemshop");
			}
			break;
                case "gardens":
                        legacy_addnav("Garden Bazaar");
                        legacy_addnav("`QThe Traveler's Shack", "runmodule.php?module=basicitemshop");
                break;
	}
	return $args;
}

function basicitemshop_run(){
	require_once("modules/lib/itemhandler.php");
	require_once("lib/villagenav.php");
	global $session;

	$op = httpget('op');
	page_header("The Traveler's Shack");
output("The clerk eyes you with interest as you walk thru the door of the shop.`n");
	switch ($op) {
		case "":
			break;
		case "buy":
			$id = (int)httpget('id');
			if (!$id) {
				shopnav("runmodule.php?module=basicitemshop&op=buy", "Loot");
				shopnav("runmodule.php?module=basicitemshop&op=buy", "Feed");
				shopnav("runmodule.php?module=basicitemshop&op=buy", "Stats Book");
			} else {
				$item = get_item($id);
				output("`@\"`6When you could give me `^%s pieces of gold`6 and `%%s Gems`6 I might consider giving away this precious item!", $item['gold'], $item['gems']);
				output("And don't try this haggling-thing with your seven starving children!`@\"");
				legacy_rawoutput("<form action='runmodule.php?module=basicitemshop&op=buy2&id=$id' method='post'>");
				legacy_rawoutput("<input type='hidden' name='gold' value='{$item['gold']}'>");
				legacy_rawoutput("<input type='hidden' name='gems' value='{$item['gems']}'>");
				legacy_rawoutput("<select name='quantity' size='1'>");
				if ($item['gold'] > 0)
					$max=floor(legacy_num($session['user']['gold'])/legacy_num($item['gold']));
				if($item['gems'] > 0)
					$max = min($max,floor(legacy_num($session['user']['gems'])/legacy_num($item['gems'])));
				if($max>14){
					$gold=$item['gold'];$gems=$item['gems']?(", ".($item['gems'])." Gems"):'';
					legacy_rawoutput("<option value=1>1 Piece ($gold Gold $gems)</option>");
					for($c=9;$c;$c--){
						$v=ceil(legacy_num($max)/legacy_num($c));$gold=legacy_num($item['gold'])*legacy_num($v);$gems=$item['gems']?(", ".(legacy_num($item['gems'])*legacy_num($v))." Gems"):'';
						legacy_rawoutput("<option value='$v'>$v Piece ($gold Gold $gems)</option>");
					}
				} else{
					for($c=1;$c<=$max;$c++){
						$gold=legacy_num($item['gold'])*legacy_num($c);$gems=$item['gems']?(", ".(legacy_num($item['gems'])*legacy_num($c))." Gems"):'';
						legacy_rawoutput("<option value=$c>$c Piece ($gold Gold $gems)</option>");
					}
				}
				legacy_rawoutput("</select><input type=submit value='OK!'><form>");
				legacy_addnav("", "runmodule.php?module=basicitemshop&op=buy2&id=$id");
			}
			break;
		case "buy2":
			$quantity = httppost('quantity');
			$gold = httppost('gold');
			$gems = httppost('gems');
			$id = (int)httpget('id');
			// We have to add the items first. To see how many we could really add...
			if (($sold = add_item($id, $quantity)) !== false) {
				$totalgold = legacy_num($gold) * legacy_num($sold);
				$totalgems = legacy_num($gems) * legacy_num($sold);
				if ($session['user']['gold'] >= $totalgold && $session['user']['gems'] >= $totalgems) {
					if($sold == $quantity) {
						output("`2You give `^%s pieces of gold`2 and `%%s gems`2 to the clerk and you now own a new item.", $totalgold, $totalgems);
						debuglog("spent $totalgold gold and $totalgems gems for buying $quantity items (ID: $id)");
						$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $totalgold);
						$session['user']['gems'] = legacy_num($session['user']['gems']) - legacy_num( $totalgems);
					} else {
						output("`2The loiterer takes a look at you.");
						output("`@\"Hey Kiddie, you cannot carry more than %s additional of these things.", $sold);
						output("But these %s you can have.\"`2", $sold);
						output("You give `^%s pieces of gold`2 and `%%s gems`2 to the clerk and you are now own a new item.", $totalgold, $totalgems);
						debuglog("spent $totalgold gold and $totalgems gems for buying $quantity items (ID: $id)");
						$session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num( $totalgold);
						$session['user']['gems'] = legacy_num($session['user']['gems']) - legacy_num( $totalgems);
					}
				} else {
					output("`2The clerk looks at you with disgust. `n`n");
					output("`@\"`6You are not trying to fool me, are you?!");
					output("Come bnack, when you are rich enough to afford such valuable items!`6\"");
					output("`n`n`2Disappointed, that you did not have the smallest chance to haggle, you leave.");
					// ... then we remove them again, because they didn't have enough money for them.
					remove_item($id, $sold);
					debuglog("'s items where removed because they didn't have enough money/gems to pay for them.");
				}
			} else { // Could not add any item
				// The item might not have been added due to the following reasons:
				// 1. The Item is unique for the server and a player currently owns this item.
				// 2. The item is unique for the player and the player already owns this item.
				// 3. The total weight and/or total amount of items is already reached and this
				//    item simply won't fit in the backpack.
				output("`2The clerk takes a look at you.");
				output("`@\"Hey Kiddie, you cannot carry any more of these items.\"`2");
				output("Having said this, he turns away to serve another well-valued customer.");
			}
			break;
		case "sell":
			$id = (int)httpget('id');
			if (!$id && httpget('id') != 'all') {
				shopnav("runmodule.php?module=basicitemshop&op=sell", "Loot", true, $session['user']['acctid'], true);
                                shopnav("runmodule.php?module=basicitemshop&op=sell", "Feed", true, $session['user']['acctid'], true);
                                shopnav("runmodule.php?module=basicitemshop&op=sell", "Vouchers", true, $session['user']['acctid'], true);
				output("`2The clerk takes a look at your belongings to check what he might be interested in and then says: `n`n");
				if(navcount()==0) {
					output("`@\"`6I don't see anything I might want to buy from you.`@\"");
				} else if(navcount()==1) {
					output("`@\"`6This one item I'd want to have...`@\"");
				} else {
					output("`@\"`6Ahhh! A lot of precious items you have there. Come Closer!`@\"");
				}
			} else {
				if (httpget('id') == 'all') {
					$inventory = get_inventory($session['user']['acctid'], 0, "Loot");
					while ($item = db_fetch_assoc($inventory)) {
						if ($item['sellable'] == false) continue;
						$quantity = legacy_num($quantity) + legacy_num( $item['quantity']);
						$goldvalue = legacy_num($goldvalue) + legacy_num( legacy_num($item['sellvaluegold']) * legacy_num($item['quantity']));
						$gemvalue = legacy_num($gemvalue) + legacy_num( legacy_num($item['sellvaluegems']) * legacy_num($item['quantity']));
					}
					$goldvalue = floor(legacy_num($goldvalue)*0.9);
					$gemvalue = floor(legacy_num($gemvalue)*0.9);
					output("`@\"`6That's pretty much, don't you think? Hmm.");
					output("Well, sorting these things will take a bit of time.");
					output("But I am willing to guve you `^%s pieces of gold`6 and `%%s gems`6 for this stuff.", $goldvalue, $gemvalue);
					output("And that's a pretty fair price, dont you think?`@\"");
					legacy_addnav("Accept", "runmodule.php?module=basicitemshop&op=sellall&gold=$goldvalue&gems=$gemvalue&quantity=$quantity");
					legacy_addnav("Reject", "runmodule.php?module=basicitemshop");
				} else {
					$item = get_inventory_item($id);
					output("`@\"`6Doesn't look that new. Hmm.");
					output("And here, look at these stains.");
					output("Giving more than `^%s pieces of gold`6 and `%%s gems`6 for this junk would be ridiculous.", $item['sellvaluegold'], $item['sellvaluegems']);
					output("And that's a pretty fair price, dont you think?`@\"");
					$ok = legacy_translate_inline("OK!");
					if ($item['quantity'] > 1) {
						output("`n`nHow many pieces do you want to sell? ");
						legacy_rawoutput("<form action='runmodule.php?module=basicitemshop&op=sell2&id=$id' method=post>");
						legacy_rawoutput("<select name='quantity'>");
						for($i=1;$i<=$item['quantity'];$i++) {
							legacy_rawoutput("<option value='$i'>$i</option>");
						}
						legacy_rawoutput("</select><input type='submit' value='$ok'><form>");
					} else {
						legacy_rawoutput("<form action='runmodule.php?module=basicitemshop&op=sell2&id=$id' method=post>");
						legacy_rawoutput("<input type='hidden' name='quantity' value=1>");
						legacy_rawoutput("</select><input type='submit' value='$ok'><form>");
					}
					legacy_addnav("", "runmodule.php?module=basicitemshop&op=sell2&id=$id");
				}
			}
			break;
		case "sell2":
			$inventory = db_prefix("inventory");
			$id = (int)httpget('id');
			$quantity = httppost('quantity');

			$sql = "SELECT * FROM $inventory WHERE userid = {$session['user']['acctid']} AND itemid = $id LIMIT $quantity";
			$result = db_query($sql);
			while ($row = db_fetch_assoc($result)) {
				$totalgold = legacy_num($totalgold) + legacy_num( $row['sellvaluegold']);
				$totalgems = legacy_num($totalgems) + legacy_num( $row['sellvaluegems']);
			}

			$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $totalgold);
			$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $totalgems);
			debuglog("received $totalgold gold and $totalgems gems for selling $quantity items (ID: $id)");
			output("`2The clerk gives you `^%s pieces of gold`2 and `%%s gems`2 for ", $totalgold, $totalgems);
			if($quantity==1)
				output("your `@one item`2.");
			else
				output("your `@%s items`2. ", $quantity);
			remove_item($id, $quantity);
			break;
		case "sellall":
			$gold = httpget('gold');
			$gems = httpget('gems');
			$quantity = httpget('quantity');
			output("`2The clerk gives you `^%s pieces of gold`2 and `%%s gems`2 for your  ", $gold, $gems);
			if($quantity==1)
				output("your `@one item`2.");
			else
				output("your `@%s items`2. ", $quantity);

			$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
			$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gems);

			$sql = "SELECT itemid FROM ".db_prefix('item')." WHERE class = 'Loot' AND sellable = 1";
			$result = db_query($sql);
			$items = "(";
			while ($row = db_fetch_assoc($result)) {
				if ($items[strlen($items)-1] != "," && $counter) $items .= ",";
				$items .= $row['itemid'];
				$counter = true;
			}
			$items .= ")";
			$sql = "DELETE FROM ".db_prefix("inventory")." WHERE userid = {$session['user']['acctid']} AND itemid IN $items";
			db_query($sql);
			invalidatedatacache("inventory-user-{$session['user']['acctid']}");
			debuglog("gained $gold gold and $gems gems for selling $quantity Loot-Items at once");
			break;
	}
	legacy_addnav("Options");
	if ($op != "sell") legacy_addnav("Sell Something", "runmodule.php?module=basicitemshop&op=sell");
	if ($op != "buy") legacy_addnav("Buy Something", "runmodule.php?module=basicitemshop&op=buy");
	legacy_addnav("Back");
        legacy_addnav("Return to the Gardens","gardens.php");
	///villagenav();
	page_footer();
}

?>