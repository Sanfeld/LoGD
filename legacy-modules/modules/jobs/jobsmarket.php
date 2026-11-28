<?php
	page_header("Market");
	output("`c`b`&Market`0`b`c`n");
	$gold=$session['user']['gold'];
	$gems=$session['user']['gems'];
if ($op == ""){
	output("The market sells the items that are created in the factories.`n");
	//fill the inventory
	for ($i=0;$i<1000;$i++){
		if (legacy_get_module_setting('farm') > 10 and legacy_get_module_setting('milk') < $i){
			legacy_increment_module_setting('farm',-10);
			legacy_increment_module_setting('milk',+1);
		}
		if (legacy_get_module_setting('farm') > 10 and legacy_get_module_setting('eggs') < $i){
			legacy_increment_module_setting('farm',-10);
			legacy_increment_module_setting('eggs',+1);
		}
		if (legacy_get_module_setting('farm') > 10 and legacy_get_module_setting('pork') < $i){
			legacy_increment_module_setting('farm',-10);
			legacy_increment_module_setting('pork',+1);
		}
		if (legacy_get_module_setting('farm') > 10 and legacy_get_module_setting('beef') < $i){
			legacy_increment_module_setting('farm',-10);
			legacy_increment_module_setting('beef',+1);
		}
		if (legacy_get_module_setting('farm') > 10 and legacy_get_module_setting('chicken') < $i){
			legacy_increment_module_setting('farm',-10);
			legacy_increment_module_setting('chicken',+1);
		}
		if (legacy_get_module_setting('farm') < 10) $i=1000;
	}
	for ($i=0;$i<1000;$i++){
		if (legacy_get_module_setting('mill') > 15 and legacy_get_module_setting('bread') < $i){
			legacy_increment_module_setting('mill',-15);
			legacy_increment_module_setting('bread',+1);
		}
		if (legacy_get_module_setting('mill')<15) $i=1000;
	}
		for ($i=0;$i<1000;$i++){
		if (legacy_get_module_setting('textile') > 20 and legacy_get_module_setting('cloth') < $i){
			legacy_increment_module_setting('textile',-20);
			legacy_increment_module_setting('cloth',+1);
		}
		if (legacy_get_module_setting('textile') > 20 and legacy_get_module_setting('leather') < $i){
			legacy_increment_module_setting('textile',-25);
			legacy_increment_module_setting('leather',+1);
		}
		if (legacy_get_module_setting('textile')<25) $i=1000;
	}
		for ($i=0;$i<1000;$i++){
		if (legacy_get_module_setting('brewery') > 30 and legacy_get_module_setting('ale') < $i){
			legacy_increment_module_setting('brewery',-30);
			legacy_increment_module_setting('ale',+1);
		}
		if (legacy_get_module_setting('brewery')<30) $i=1000;
	}
		for ($i=0;$i<1000;$i++){
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('breastplate') < $i){
			legacy_increment_module_setting('foundry',-60);
			legacy_increment_module_setting('breastplate',+1);
		}
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('longsword') < $i){
			legacy_increment_module_setting('foundry',-60);
			legacy_increment_module_setting('longsword',+1);
		}
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('chainmail') < $i){
			legacy_increment_module_setting('foundry',-65);
			legacy_increment_module_setting('chainmail',+1);
		}
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('duallongsword') < $i){
			legacy_increment_module_setting('foundry',-65);
			legacy_increment_module_setting('duallongsword',+1);
		}
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('fullarmor') < $i){
			legacy_increment_module_setting('foundry',-70);
			legacy_increment_module_setting('fullarmor',+1);
		}
		if (legacy_get_module_setting('foundry') > 60 and legacy_get_module_setting('duallongsworddaggers') < $i){
			legacy_increment_module_setting('foundry',-70);
			legacy_increment_module_setting('duallongsworddaggers',+1);
		}
		if (legacy_get_module_setting('foundry')<70) $i=1000;
	}
	//now list and sell items
	output("`nFinished products are brought here for you to peruse.`n`n");
	$item=legacy_translate_inline("Item");
	$available=legacy_translate_inline("# Available");
	$cost=legacy_translate_inline("Cost");
	$notes=legacy_translate_inline("Notes");
	//table heading
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>");
	output_notl($item);
	legacy_rawoutput("</td><td><center>");
	output_notl($available);
	legacy_rawoutput("</td><td><center>");
	output_notl($cost);
	legacy_rawoutput("</td><td><center>");
	output_notl($notes);
	legacy_rawoutput("</center></td></tr>");
	$count=0;
	//Milk
	if (legacy_get_module_setting("milk")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Milk");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("milk"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^50 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//Eggs
	if (legacy_get_module_setting("milk")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Eggs");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("eggs"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^50 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//Pork
	if (legacy_get_module_setting("pork")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Pork");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("pork"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^75 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//Beef
	if (legacy_get_module_setting("beef")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Beef");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("beef"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^75 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//chicken
	if (legacy_get_module_setting("chicken")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Chicken");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("chicken"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^75 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//bread
	if (legacy_get_module_setting("bread")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Bread");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("bread"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^100 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//ale
	if (legacy_get_module_setting("ale")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Ale");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("ale"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^300 Gold");
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//cloth
	if (legacy_get_module_setting("cloth")>0){
		if (is_module_active("trading")) $gems=3;
		else $gems=1;
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Cloth");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("cloth"));
		legacy_rawoutput("</td><td align='center'>");
		output("`%%s Gems",$gems);
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//leather
	if (legacy_get_module_setting("leather")>0){
		if (is_module_active("trading")) $gems=4;
		else $gems=2;
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Leather");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("leather"));
		legacy_rawoutput("</td><td align='center'>");
		output("`%%s Gems",$gems);
		legacy_rawoutput("</td><td align='center'>");
		legacy_rawoutput("</td></tr>");
	}
	//breastplate Armor
	if (legacy_get_module_setting("breastplate")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Breastplate Armor");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("breastplate"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^14,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Defense 16");
		legacy_rawoutput("</td></tr>");
	}
	//Chainmail Armor
	if (legacy_get_module_setting("chainmail")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Chainmail Armor");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("chainmail"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^16,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Defense 17");
		legacy_rawoutput("</td></tr>");
	}
	//Full Armor
	if (legacy_get_module_setting("fullarmor")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Full Armor");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("fullarmor"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^18,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Defense 18");
		legacy_rawoutput("</td></tr>");
	}
	//Long Sword
	if (legacy_get_module_setting("longsword")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Long Sword");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("longsword"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^14,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Attack 16");
		legacy_rawoutput("</td></tr>");
	}
	//Dual Long Sword
	if (legacy_get_module_setting("duallongsword")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Dual Long Sword");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("duallongsword"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^16,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Attack 17");
		legacy_rawoutput("</td></tr>");
	}
	//Dual Long Sword + Daggers
	if (legacy_get_module_setting("duallongsworddaggers")>0){
		$count++;
		legacy_rawoutput("<tr class='".(legacy_num($count)%2?"trdark":"trlight")."'><td>");
		output("`2Dual Long Sword with 2 more small blades");
		legacy_rawoutput("</td><td align='center'>");
		output_notl("%s",legacy_get_module_setting("duallongsworddaggers"));
		legacy_rawoutput("</td><td align='center'>");
		output("`^18,000 Gold");
		legacy_rawoutput("</td><td align='center' style=\"width:100px\">");
		output("Attack 18");
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	if (legacy_get_module_setting('milk') > 0 and $gold > 49) legacy_addnav("Milk 50 Gold","runmodule.php?module=jobs&place=market&op=buymilk");
	if (legacy_get_module_setting('eggs') > 0 and $gold > 49) legacy_addnav("Eggs 50 Gold","runmodule.php?module=jobs&place=market&op=buyeggs");
	if (legacy_get_module_setting('pork') > 0 and $gold > 74) legacy_addnav("Pork 75 Gold","runmodule.php?module=jobs&place=market&op=buypork");
	if (legacy_get_module_setting('beef') > 0 and $gold > 74) legacy_addnav("Beef 75 Gold","runmodule.php?module=jobs&place=market&op=buybeef");
	if (legacy_get_module_setting('chicken') > 0 and $gold > 74) legacy_addnav("Chicken 75 Gold","runmodule.php?module=jobs&place=market&op=buychicken");
	if (legacy_get_module_setting('bread') > 0 and $gold > 99) legacy_addnav("Bread 100 Gold","runmodule.php?module=jobs&place=market&op=buybread");
	if (legacy_get_module_setting('ale') > 0 and $gold > 299) legacy_addnav("Ale 300 Gold","runmodule.php?module=jobs&place=market&op=buyale");
	if (is_module_active("trading") && legacy_get_module_setting('cloth')>0 && $gems > 2) legacy_addnav("Cloth 3 Gems","runmodule.php?module=jobs&place=market&op=buycloth");
	elseif (legacy_get_module_setting('cloth')>0 && $gems >= 1) legacy_addnav("Cloth 1 Gem","runmodule.php?module=jobs&place=market&op=buycloth");
	if (is_module_active("trading") && legacy_get_module_setting('leather')>0 && $gems > 3) legacy_addnav("Leather 4 Gems","runmodule.php?module=jobs&place=market&op=buyleather");
	elseif (legacy_get_module_setting('leather')>0 && $gems >= 2) legacy_addnav("Leather 2 Gems","runmodule.php?module=jobs&place=market&op=buyleather");
	if (legacy_get_module_setting('breastplate') > 0 and $gold > 13999) legacy_addnav("Breastplate 14000 Gold","runmodule.php?module=jobs&place=market&op=buybreastplate");
	if (legacy_get_module_setting('chainmail') > 0 and $gold > 15999) legacy_addnav("Chainmail 16000 Gold","runmodule.php?module=jobs&place=market&op=buychainmail");
	if (legacy_get_module_setting('fullarmor') > 0 and $gold > 17999) legacy_addnav("Full Armor 18000 Gold","runmodule.php?module=jobs&place=market&op=buyfullarmor");
	if (legacy_get_module_setting('longsword') > 0 and $gold > 13999) legacy_addnav("Long Sword 14000 Gold","runmodule.php?module=jobs&place=market&op=buylongsword");
	if (legacy_get_module_setting('duallongsword') > 0 and $gold > 15999) legacy_addnav("Dual Long Sword 16000 Gold","runmodule.php?module=jobs&place=market&op=buyduallongsword");
	if (legacy_get_module_setting('duallongsworddaggers') > 0 and $gold > 17999) legacy_addnav("Dual Sword with Daggers 18000 Gold","runmodule.php?module=jobs&place=market&op=buyduallongsworddaggers");
}
if ($op == "buymilk"){
	if ($session['bufflist']['calcboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(50);
		if (is_module_active('usechow')) legacy_increment_module_pref('hunger',- 3,'usechow');
		if (is_module_active('bladder')) legacy_increment_module_pref('bladder',1,'bladder');
		output("Milk, it does a body good!  You get a Calcium Boost!");
		apply_buff('calcboost',array("name"=>"`4Calcium Boost","rounds"=>10,"wearoff"=>"`4Your Calcium Boost fades.","defmod"=>1.25,"roundmsg"=>"`4You've got a Calcuim Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('milk',- 1);
	}else output("You have had enough milk.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyeggs"){
	if ($session['bufflist']['eggboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(50);
		if (is_module_active('usechow')) legacy_increment_module_pref('hunger',- 5,'usechow');
		output("Eggs are high in protein!  You get an Egg Boost!");
		apply_buff('eggboost',array("name"=>"`4Egg Boost","rounds"=>10,"wearoff"=>"`4Your Egg Boost fades.","defmod"=>1.25,"roundmsg"=>"`4You've got a Egg Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('eggs',-1);
	}else output("You have had enough eggs.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buypork"){
	if ($session['bufflist']['protboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(75);
		if (is_module_active('usechow')) legacy_increment_module_pref('hunger',- 8,'usechow');
		output("Meat is high in protien!  You get an Protien Boost!");
		apply_buff('protboost',array("name"=>"`4Protien Boost","rounds"=>10,"wearoff"=>"`4Your Protien Boost fades.","atkmod"=>1.25,"roundmsg"=>"`4You've got a Protien Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('pork',-1);
	}else output("You have had enough meat.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buybeef"){
	if ($session['bufflist']['protboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(75);
		if (is_module_active('usechow')) legacy_set_module_pref('hunger', legacy_num(legacy_get_module_pref('hunger','usechow')) - 8,'usechow');
		output("Meat is high in protien!  You get an Protien Boost!");
		apply_buff('protboost',array("name"=>"`4Protien Boost","rounds"=>10,"wearoff"=>"`4Your Protien Boost fades.","atkmod"=>1.25,"roundmsg"=>"`4You've got a Protien Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('beef',-1);
	}else output("You have had enough meat.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buychicken"){
	if ($session['bufflist']['protboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(75);
		if (is_module_active('usechow')) legacy_set_module_pref('hunger', legacy_num(legacy_get_module_pref('hunger','usechow')) - 8,'usechow');
		output("Meat is high in protien!  You get an Protien Boost!");
		apply_buff('protboost',array("name"=>"`4Protien Boost","rounds"=>10,"wearoff"=>"`4Your Protien Boost fades.","atkmod"=>1.25,"roundmsg"=>"`4You've got a Protien Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('chicken',-1);
	}else output("You have had enough meat.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buybread"){
	if ($session['bufflist']['breadboost']==""){
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(75);
		if (is_module_active('usechow')) legacy_set_module_pref('hunger', legacy_num(legacy_get_module_pref('hunger','usechow')) - 6,'usechow');
		output("Bread is good for you!  You get an Bread Boost!");
		apply_buff('breadboost',array("name"=>"`4Bread Boost","rounds"=>10,"wearoff"=>"`4Your Bread Boost fades.","atkmod"=>1.25,"roundmsg"=>"`4You've got a Bread Boost!.","activate"=>"offense"));
		legacy_increment_module_setting('bread',-1);
	}else output("You have had enough bread.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buycloth"){
	if (is_module_active("trading")){
		$allprefs=unserialize(legacy_get_module_pref('allprefs','trading'));
		$inventory2=legacy_num($allprefs['wool'])+legacy_num($allprefs['cloth'])+legacy_num($allprefs['leather']);
		if ($inventory2 < legacy_get_module_setting("room2","trading")){
			output("You hand over your 3 gems and receive a bundle of cloth.");
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(3);
			$allprefs['cloth']=legacy_num($allprefs['cloth'])+1;
			legacy_set_module_pref('allprefs',serialize($allprefs),'trading');
			legacy_increment_module_setting('cloth',-1);
		}else output("You don't have enough space in your pack to carry that.");
	}else{
		output("You hand over a gem and receive a bundle of cloth.`@`n`n");
		$session['user']['gems']--;
		switch(e_rand(1,10)){
			case 1:
			case 2:
				output("You look Mahvelous! You `&Gain 2 Charm`@!");
				$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);
			break;
			case 3:
			case 4:
				output("You look Good! You `&Gain 1 Charm`@!");
				$session['user']['charm']++;
			break;
			case 5:
			case 6:
			case 7:
			case 8:
			case 9:
				output("You turn around and sell the cloth to a man on the street for `%2 gems`@... Instant Profit!!");
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(2);
			break;
			case 10:
				output("You walk around, proud as a peacock with your new cloth.  Unfortunately, it clashes with your %s`@.",$session['user']['armor']);
				output("`n`nYou `&Lose 1 Charm`@!");
				$session['user']['charm']--;
			break;
		}
	}
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyleather"){
	if (is_module_active("trading")){
		$allprefs=unserialize(legacy_get_module_pref('allprefs','trading'));
		$inventory2=legacy_num($allprefs['wool'])+legacy_num($allprefs['cloth'])+legacy_num($allprefs['leather']);
		if ($inventory2 < legacy_get_module_setting("room2","trading")){
			output("You hand over your 4 gems and receive a bundle of leather.");
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(4);
			$allprefs['leather']=legacy_num($allprefs['leather'])+1;
			legacy_set_module_pref('allprefs',serialize($allprefs),'trading');
			legacy_increment_module_setting('leather',-1);
		}else{
			output("You don't have enough space in your pack to carry that.");
		}
	}else{
		output("You hand over two gems and receive a bundle of leather.`@`n`n");
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(2);
		switch(e_rand(1,10)){
			case 1:
				if ($session['user']['turns']>2){
					output("You use the leather to reinforce your %s`@.  You spend 2 turns improving your armor.",$session['user']['armor']);
					$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(2);
					$session['user']['armordef']++;
					$session['user']['defense']++;
				}else{
					output("You use the leather to improve your shoes.  You gain a turn!");
					$session['user']['turns']++;
				}
			break;
			case 2:
				output("You use the leather to make your shoes much more durable.  You gain 2 turns!");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
			break;
			case 3:
				output("You use the leather to make your shoes extremely durable.  You gain 3 turns!");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
			break;
			case 4:
				output("You use the leather to make your shoes really super duper extremely durable.  You gain 4 turns!");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(4);
			break;
			case 5:
			case 6:
				output("You turn around and sell the leather to a man on the street for `%4 gems`@... Instant Profit!!");
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(4);
			break;
			case 7:
			case 8:
			case 9:
				output("You turn around and sell the leather to a man on the street for `%3 gems`@... Instant Profit!!");
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(3);
			break;
			case 10:
				output("You walk around, proud as a peacock with your new leather.  Unfortunately, it clashes with your %s`@.",$session['user']['armor']);
				output("`n`nYou `&Lose 2 Charm`@!");
				$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
			break;
		}
	}
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyale"){
	if (is_module_active("drinks")) $drunk = round(legacy_num(legacy_get_module_pref('drunkeness','drinks'))/10-.5,0);
	else $drunk=e_rand(8,9);
	if ($drunk>8 && is_module_active("drinks")==0){
		legacy_increment_module_setting('ale',- 1);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(300);
		output("You spill the drink.  That's alcohol abuse!");
		apply_buff('buzz',array("name"=>"Alcohol Abuse","rounds"=>2,"atkmod"=>.99,"roundmsg"=>"You regret abusing that alcohol.","activate"=>"offense"));
	}elseif ($drunk > 8) output("`1You have already had too much!");
	else{
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(300);
		if (is_module_active('bladder')) legacy_increment_module_pref('bladder',3,'bladder');
		legacy_increment_module_setting('ale',- 1);
		legacy_increment_module_pref('drunkeness',33,'drinks');
		if (is_module_active("drinks")) $drunk = round(legacy_num(legacy_get_module_pref('drunkeness','drinks'))/10);
		output("`1You chug down the ale!`n");
		switch(e_rand(1,3)){
			case 1: case 2:
				output("`1You feel healthy!");
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(round(legacy_num($session['user']['maxhitpoints'])*.1,0));
			break;
			case 3:
				output("`&You feel vigorous!");
				$session['user']['turns']++;
		}
		apply_buff('buzz',array("name"=>"`#Buzz","rounds"=>10,"wearoff"=>"Your buzz fades.","atkmod"=>1.25,"roundmsg"=>"You've got a nice buzz going.","activate"=>"offense"));
		$drunkenness = array(
			-1=>"stone cold sober",
			0=>"quite sober",
			1=>"barely buzzed",
			2=>"pleasantly buzzed",
			3=>"almost drunk",
			4=>"barely drunk",
			5=>"solidly drunk",
			6=>"sloshed",
			7=>"hammered",
			8=>"really hammered",
			9=>"almost unconscious"
		);
		if (is_module_active("drinks")) output("`n`n`1You now feel ".$drunkenness[$drunk]."`n`n");
	}
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");		
}
if ($op == "buybreastplate"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(14000);
	legacy_increment_module_setting('breastplate',-1);
	output("The lady takes your %s and tosses it in a pile of discarded armor.",$session['user']['armor']);
	$session['user']['armor']="Foundry Breastplate";
	$session['user']['armorvalue']=14000;
	$session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($session['user']['armordef']);
	$session['user']['armordef'] = 16;
	$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(16);
	output("You try on your new breastplate, it fits well, and feels very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buychainmail"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(16000);
	legacy_increment_module_setting('chainmail',-1);
	output("The lady takes your %s and tosses it in a pile of discarded armor.",$session['user']['armor']);
	$session['user']['armor']="Foundry Chainmail";
	$session['user']['armorvalue']=16000;
	$session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($session['user']['armordef']);
	$session['user']['armordef'] = 17;
	$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(17);
	output("You try on your new Chainmail, it fits well, and feels very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyfullarmor"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(18000);
	legacy_increment_module_setting('fullarmor',-1);
	output("The lady takes your %s and tosses it in a pile of discarded armor.",$session['user']['armor']);
	$session['user']['armor']="Foundry Full Armor";
	$session['user']['armorvalue']=18000;
	$session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($session['user']['armordef']);
	$session['user']['armordef'] = 18;
	$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(18);
	output("You try on your new Full Armor, it fits well, and feels very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buylongsword"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(14000);
	legacy_increment_module_setting('longsword',-1);
	output("The lady takes your %s and tosses it in a pile of discarded weapons.",$session['user']['weapon']);
	$session['user']['weapon']="Foundry LongSword";
	$session['user']['weaponvalue']=17;
	$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($session['user']['weapondmg']);
	$session['user']['weapondmg'] = 16;
	$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(16);
	output("You try out your new longsword, it feels well balanced, and very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyduallongsword"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(16000);
	legacy_increment_module_setting('duallongsword',-1);
	output("The lady takes your %s and tosses it in a pile of discarded weapons.",$session['user']['weapon']);
	$session['user']['weapon']="Foundry Dual LongSword";
	$session['user']['weaponvalue']=16000;
	$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($session['user']['weapondmg']);
	$session['user']['weapondmg'] = 17;
	$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(17);
	output("You try out your new  dual longsword, it feels well balanced, and very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
if ($op == "buyduallongsworddaggers"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(18000);
	legacy_increment_module_setting('duallongsworddaggers',-1);
	output("The lady takes your %s and tosses it in a pile of discarded weapons.",$session['user']['weapon']);
	$session['user']['weapon']="Foundry Dual LongSword with Daggers";
	$session['user']['weaponvalue']=18000;
	$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($session['user']['weapondmg']);
	$session['user']['weapondmg'] = 18;
	$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(18);
	output("You try out your new  dual longsword with daggers, it feels well balanced, and very sturdy.");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=market");
}
legacy_addnav("Leave");
if (legacy_get_module_setting("industrialpark")==1) legacy_addnav("Return to Industrial Park","runmodule.php?module=jobs&place=industrialpark");
villagenav();
page_footer();
?>