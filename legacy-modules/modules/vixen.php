<?php
////idea add more setting for locations of specialty shops...then wrap each line item grouping so that those items ONLY will show up
///this could allow for Vixen to have shops in several towns, specializing in specific things, instead of one huge shop with everything...less scrolling
////You would also need additional items in the village dohook for the navigations to those shops.
require_once("lib/http.php");
function vixen_getmoduleinfo(){
	$info = array(
		"name"=>"The Valiant Vixen",
		"author"=>"`%K`!alisiin, fixed by Iori.",
		"version"=>"1.0",
		"category"=>"Not Releasable",
		"settings" => array(
			"avail" => "List of available items,viewonly|",
			"id" => "ID of Token item,int|59",
			"quick" => "ID of Quick Shot item,int|53",
			"trailmix" => "ID of Trail Mix item,int|20",
			"vixenloc"=>"Where does the Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"vixenname" => "Name of main shopkeeper|Calindra",
			"guildloc"=>"Where does the Guild Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"guildname" => "Name of Guild shopkeeper|Kendra",
			"armoryloc"=>"Where does the Armory Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"armoryname" => "Name of Armory shopkeeper|Alexandra",
			"voucherloc"=>"Where does the Voucher Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"vouchername" => "Name of Voucher shopkeeper|Faydra",
			"potionloc"=>"Where does the Potion Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"potionname" => "Name of Potion shopkeeper|Leondra",
		),
	);
	return $info;
}
function vixen_install(){
	output("Installing Valorous Vixen.`n");
	module_addhook("village");
	module_addhook("newday-runonce");
        module_addhook("dragonkill");
}
function vixen_uninstall(){
	output("Uninstalling Valorous Vixen.`n");
	return true;
}
function vixen_dohook($hookname, $args){
        global $session;
	switch($hookname){
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("vixenloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`^T`Qh`^e `QV`^a`Ql`^i`Qa`^n`Qt `^V`Qi`^x`Qe`^n`0","runmodule.php?module=vixen&op=enter");
			}
			if ($session['user']['location'] == legacy_get_module_setting("guildloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`^V`Qi`^x`Qe`^n'`Qs `GGuild `tShop`0","runmodule.php?module=vixen&op=enter");
			}
			if ($session['user']['location'] == legacy_get_module_setting("armoryloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`^V`Qi`^x`Qe`^n'`Qs `^A`Qr`^m`Qo`^r`Qy`0","runmodule.php?module=vixen&op=enter");
			}
			if ($session['user']['location'] == legacy_get_module_setting("voucherloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`^V`Qi`^x`Qe`^n'`Qs `^V`Qo`^u`Qc`^h`Qe`^r`Qs`0","runmodule.php?module=vixen&op=enter");
			}
			if ($session['user']['location'] == legacy_get_module_setting("potionloc")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav("`^V`Qi`^x`Qe`^n'`Qs `^P`Qo`^t`Qi`^o`Qn `^S`Qh`^o`Qp`0","runmodule.php?module=vixen&op=enter");
			}
		break;
		case "newday-runonce":
			$avail = array();
			$availarray = array("water"=>65,"prot"=>65,"fury"=>65,"pvpv"=>60,"mtick"=>85,"carv"=>85,"snow"=>85,"jell"=>85,"cane"=>85,"prun"=>85,"sand"=>85,"burnt"=>80,"elix"=>75,"bread"=>80,"red"=>85,"dew"=>90,"herbs"=>85,"trail"=>90,"tonic"=>80,"draft"=>80,"shot"=>80,"star"=>80,"aeth"=>75,"throw"=>65,"darts"=>65,"lift"=>70,"taeth"=>60,"tooth"=>85,"skel"=>60,"appl"=>85,"dip"=>85,"jewel"=>70,"ore"=>75,"wood"=>75,"stone"=>75,"ruin"=>65,"fish"=>75,"blade"=>80,"plate"=>80,"rapi"=>70,"elem"=>70,"scim"=>60,"adam"=>60,"katan"=>50,"cross"=>50,"felix"=>65,"search"=>80,"house"=>75,"armpass"=>75,"jail"=>70,"heidi"=>70,"merick"=>70,"hofpas"=>65,"dockpas"=>65,"wak"=>60,"chmc"=>85,"btlc"=>85,"defc"=>85,"apotc"=>85,"wisdc"=>85,"fvrc"=>85,"dthc"=>85,"stamc"=>85,"gldmc"=>85,"gmsmc"=>85,"pvpc"=>85,"trvlc"=>85,"vlrc"=>85,"ethc"=>85,"tactc"=>85,"fensc"=>50,"mbc"=>75,"mr"=>80,"spank"=>80);
			foreach ($availarray as $item => $rarity) {
				$avail[$item] = (e_rand(0,100) <= $rarity ? 1 : 0);
			}
			legacy_set_module_setting("avail",serialize($avail));
		break;
                case"dragonkill":
	         require_once("modules/lib/itemhandler.php");                
                $reward = e_rand(2,6);
                $tok = legacy_get_module_setting("id");
                add_item((int)$tok,(int)$reward);
                output("Scattered on the ground beside you are  %s `QValor `^Tokens,`2 that you remember grabbing from among the bones of the Dragon's previous victims.",$reward);
                break; 
	}
	return $args;
}
function vixen_run(){
	require_once("lib/villagenav.php");
	require_once("modules/lib/itemhandler.php");
	global $session;
	page_header("The Valiant Vixen");
	$id = legacy_get_module_setting("id");
	$inv = get_inventory_item((int)$id);//insert token ID here
        $tokens = $inv['quantity']; //This is how many tokens the player has
	$op = httpget("op");
	switch ($op){
		case"enter":
			$avail = unserialize(legacy_get_module_setting("avail"));
	$invwak = get_inventory_item((int)75);
$invwaks = $invwak['quantity'];//this is how many wormhole assistance kits
        $invjew = get_inventory_item((int)44);
$invjewel = $invjew['quantity'];//this is how many jewel vouchers
        $invpvp = get_inventory_item((int)49);
$invpvpv = $invpvp['quantity'];//this is how many PVP vouchers
        $invwlif = get_inventory_item((int)13);
$invwlife = $invwlif['quantity'];//this is how many water of life
        $invprot = get_inventory_item((int)22);
$invprotect = $invprot['quantity'];//this is how many potion of protection
	$invfury = get_inventory_item((int)23);
$invfruit = $invfury['quantity'];//this is how many fruit of fury
	$invred = get_inventory_item((int)12);
$invredbull = $invred['quantity'];//this is how many red bull
	$invtrail = get_inventory_item((int)20);
$invmix = $invtrail['quantity'];//this is how many trail mix
	$invtonic = get_inventory_item((int)25);
$invtorm = $invtonic['quantity'];//this is how many torment tonic
	$invburnt = get_inventory_item((int)24);
$invoffer = $invburnt['quantity'];//this is how many burnt offering
	$invtick = get_inventory_item((int)46);
$invmeal = $invtick['quantity'];//this is how many meal tickets
	$invshot = get_inventory_item((int)53);
$invquick = $invshot['quantity'];//this is how many quick shots
	$invtooth = get_inventory_item((int)39);
$invteeth = $invtooth['quantity'];//this is how many sweet teeth
	$invlift = get_inventory_item((int)54);
$invfizz = $invlift['quantity'];//this is how many fizzy lifts
	$invskel = get_inventory_item((int)45);
$invkey = $invskel['quantity'];//this is how many skeleton keys
	$invappl = get_inventory_item((int)38);
$invapples = $invappl['quantity'];//this is how many apple vouchers
	$invdip = get_inventory_item((int)43);
$invlucky = $invdip['quantity'];//this is how many lucky dip vouchers
	$invfelix = get_inventory_item((int)3);
$invfelic = $invfelix['quantity'];//this is how many Felix Felicitas
$vixenname = legacy_get_module_setting("vixenname");
$guildname = legacy_get_module_setting("guildname");
$armoryname= legacy_get_module_setting("armoryname");
$vouchername= legacy_get_module_setting("vouchername");
$potionname= legacy_get_module_setting("potionname");
			if ($session['user']['location'] == legacy_get_module_setting("vixenloc")){
			output("`2You walk into the store and are greeted by a stunningly beautiful woman, with the ");
			output("unmistakable air of the fierce warrior about her.`nHello, I am `2%s`2, The Valiant Vixen!  ",$vixenname);
			output("`2Welcome to my shop!  Here, you may purchase items available nowhere else...but I only accept payment in `QValor `^Tokens.`n");
                 if($tokens <= 2){
			output("`2You approach the counter.  You need to obtain some `QValor `^Tokens, `2%s informs you.",$vixenname);
                        output("`n`2Try looking in the Forest.  Meanwhile, feel free to look at our offerings!");
			}else{
				output("`2You approach the counter.  Currently, you have `&%s `QValor `^Tokens,`2 %s  ",$tokens,$vixenname);
				output("`2informs you.  I have the following items available today.`n");
		}}
			if ($session['user']['location'] == legacy_get_module_setting("guildloc")){
			output("`2You walk into the store and are greeted by a stunningly beautiful woman, with the ");
			output("unmistakable air of the fierce warrior about her.`nHello, I am `2%s`2, The Valiant Vixen!  ",$guildname);
			output("`2Welcome to my shop!  Here, you may purchase items available nowhere else...but I only accept payment in `QValor `^Tokens.`n");
                 if($tokens <= 2){
			output("`2You approach the counter.  You need to obtain some `QValor `^Tokens, `2%s informs you.",$guildname);
                        output("`n`2Try looking in the Forest.  Meanwhile, feel free to look at our offerings!");
			}else{
				output("`2You approach the counter.  Currently, you have `&%s `QValor `^Tokens,`2 %s  ",$tokens,$guildname);
				output("`2informs you.  I have the following items available today.`n");
		}}
			if ($session['user']['location'] == legacy_get_module_setting("armoryloc")){
			output("`2You walk into the store and are greeted by a stunningly beautiful woman, with the ");
			output("unmistakable air of the fierce warrior about her.`nHello, I am `2%s`2, The Valiant Vixen!  ",$armoryname);
			output("`2Welcome to my shop!  Here, you may purchase items available nowhere else...but I only accept payment in `QValor `^Tokens.`n");
                 if($tokens <= 2){
			output("`2You approach the counter.  You need to obtain some `QValor `^Tokens, `2%s informs you.",$armoryname);
                        output("`n`2Try looking in the Forest.  Meanwhile, feel free to look at our offerings!");
			}else{
				output("`2You approach the counter.  Currently, you have `&%s `QValor `^Tokens,`2 %s  ",$tokens,$armoryname);
				output("`2informs you.  I have the following items available today.`n");
		}}
			if ($session['user']['location'] == legacy_get_module_setting("potionloc")){
			output("`2You walk into the store and are greeted by a stunningly beautiful woman, with the ");
			output("unmistakable air of the fierce warrior about her.`nHello, I am `2%s`2, The Valiant Vixen!  ",$potionname);
			output("`2Welcome to my shop!  Here, you may purchase items available nowhere else...but I only accept payment in `QValor `^Tokens.`n");
                 if($tokens <= 2){
			output("`2You approach the counter.  You need to obtain some `QValor `^Tokens, `2%s informs you.",$potionname);
                        output("`n`2Try looking in the Forest.  Meanwhile, feel free to look at our offerings!");
			}else{
				output("`2You approach the counter.  Currently, you have `&%s `QValor `^Tokens,`2 %s  ",$tokens,$potionname);
				output("`2informs you.  I have the following items available today.`n");
		}}
			if ($session['user']['location'] == legacy_get_module_setting("voucherloc")){
			output("`2You walk into the store and are greeted by a stunningly beautiful woman, with the ");
			output("unmistakable air of the fierce warrior about her.`nHello, I am `2%s`2, The Valiant Vixen!  ",$vouchername);
			output("`2Welcome to my shop!  Here, you may purchase items available nowhere else...but I only accept payment in `QValor `^Tokens.`n");
                 if($tokens <= 2){
			output("`2You approach the counter.  You need to obtain some `QValor `^Tokens, `2%s informs you.",$vouchername);
                        output("`n`2Try looking in the Forest.  Meanwhile, feel free to look at our offerings!");
			}else{
				output("`2You approach the counter.  Currently, you have `&%s `QValor `^Tokens,`2 %s  ",$tokens,$vouchername);
				output("`2informs you.  I have the following items available today.");
		}}
			legacy_rawoutput("<h4></h4><table border='1' align='center'><tr><th>Vixen's Products</th><th> Tokens</th><th>Effect</th><th>Availability</th></tr><tr>");
			if ($session['user']['location'] == legacy_get_module_setting("potionloc")){
			legacy_rawoutput("<td>");
			output("`\$Red Bull`0");
			legacy_rawoutput("</td><td>");
			output("`^3 Tokens`0");
			legacy_rawoutput("</td><td>");
			output("Gives you wiiiiings!!");
			legacy_rawoutput("</td><td>");
			if ($avail['red'] && $invredbull <= 4) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=12&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=12&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`#Moon Dew`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Restores Specialty Skills Points');
			legacy_rawoutput('</td><td>');
			if ($avail['dew']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=14&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=14&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`#Ae`&ther`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Regeneration of Mana Points');
			legacy_rawoutput('</td><td>');
			if ($avail['aeth']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=57&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=57&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QTorment Tonic`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Extra Torments/Bragging Rights');
			legacy_rawoutput('</td><td>');
			if ($avail['tonic'] && $invtorm <= 4) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=25&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=25&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$Draft `qof Living `\$Death`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Restores your Soul');
			legacy_rawoutput('</td><td>');
			if ($avail['draft']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=26&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=26&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`!Elixir of Intelligence`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Random EXP Effect');
			legacy_rawoutput('</td><td>');
			if ($avail['elix']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=31&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=31&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`^Star Mist`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Grants skills outside Specialty.');
			legacy_rawoutput('</td><td>');
			if ($avail['star']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=55&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=55&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$Qu`Qick `^Shot`0");
			legacy_rawoutput('</td><td>');
			output('`^7 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('A quick pick-me-up, results vary.');
			legacy_rawoutput('</td><td>');
			if ($avail['shot'] && $invquick <= 4) {
				if ($tokens >= 7) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=53&cost=7");
					output("<a href='runmodule.php?module=vixen&op=buy&item=53&cost=7'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`@F`^i`@zz`^y L`@i`^f`@t`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Battle-ready Healing Potion.');
			legacy_rawoutput('</td><td>');
			if ($avail['lift'] && $invfizz <= 4) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=54&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=54&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`VTurbo `#Ae`&ther`0");
			legacy_rawoutput('</td><td>');
			output('`^10 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Full Mana Regeneration');
			legacy_rawoutput('</td><td>');
			if ($avail['taeth']) {
				if ($tokens >= 10) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=58&cost=10");
					output("<a href='runmodule.php?module=vixen&op=buy&item=58&cost=10'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
       		legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`!Water of Life`0");
			legacy_rawoutput('</td><td>');
			output('`^12 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Adds To Max HP');
			legacy_rawoutput('</td><td>');
			if ($avail['water'] && $invwlife < 1) {
				if ($tokens >= 12) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=13&cost=12");
					output("<a href='runmodule.php?module=vixen&op=buy&item=13&cost=12'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
         		legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`3Potion of Protection`0");
			legacy_rawoutput('</td><td>');
			output('`^12 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Increase Defense Points');
			legacy_rawoutput('</td><td>');
			if ($avail['prot'] && $invprotect < 1) {
				if ($tokens >= 12) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=22&cost=12");
					output("<a href='runmodule.php?module=vixen&op=buy&item=22&cost=12'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
         		legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$Fruit of Fury`0");
			legacy_rawoutput('</td><td>');
			output('`^12 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Increase Attack Points');
			legacy_rawoutput('</td><td>');
			if ($avail['fury'] && $invfruit < 1) {
				if ($tokens >= 12) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=23&cost=12");
					output("<a href='runmodule.php?module=vixen&op=buy&item=23&cost=12'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
         		legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`^Felix Felicitas`0");
			legacy_rawoutput('</td><td>');
			output('`^12 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Increased Good Luck');
			legacy_rawoutput('</td><td>');
			if ($avail['felix'] && $invfelic < 1) {
				if ($tokens >= 12) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=3&cost=12");
					output("<a href='runmodule.php?module=vixen&op=buy&item=3&cost=12'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			} else {}
			if ($session['user']['location'] == legacy_get_module_setting("vixenloc")){
			legacy_rawoutput('<td>');
			output("`2Herbs`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Increase Specialty Uses');
			legacy_rawoutput('</td><td>');
			if ($avail['herbs']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=16&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=16&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QT`&r`qa`&i`2l `&M`Qi`&x`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Gives energy for extra Travels');
			legacy_rawoutput('</td><td>');
			if ($avail['trail'] && $invmix <= 4) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=20&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=20&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QCarving Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Carve Another Pumpkin');
			legacy_rawoutput('</td><td>');
			if ($avail['carv']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=47&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=47&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Build Another Snowman');
			legacy_rawoutput('</td><td>');
			if ($avail['snow']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=48&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=48&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Decorate another Easter Egg');
			legacy_rawoutput('</td><td>');
			if ($avail['jell']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=108&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=108&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
						legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Create another Christmas Ornament');
			legacy_rawoutput('</td><td>');
			if ($avail['cane']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=109&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=109&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
						legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`tFine-Grain Sand`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Build Another Sandcastle');
			legacy_rawoutput('</td><td>');
			if ($avail['sand']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=111&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=111&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
						legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`GPruning `)Shears`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Trim Another Bonsai Tree');
			legacy_rawoutput('</td><td>');
			if ($avail['prun']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=110&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=110&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`qBurnt Offering`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Gives Favor');
			legacy_rawoutput('</td><td>');
			if ($avail['burnt'] && $invoffer <= 4) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=24&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=24&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QMeal `\$Ticket`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output("Get Fed Again At Witch's Kitchen");
			legacy_rawoutput('</td><td>');
			if ($avail['mtick'] && $invmeal <= 4) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=46&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=46&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%K`!ujitai `%T`!hrowing `%S`!tars`0");
			legacy_rawoutput('</td><td>');
			output('`^5 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon of Kujitai Warriors.');
			legacy_rawoutput('</td><td>');
			if ($avail['throw']) {
				if ($tokens >= 5) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=27&cost=5");
					output("<a href='runmodule.php?module=vixen&op=buy&item=27&cost=5'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$De`4a`\$th `4D`\$ar`4t`\$s`0");
			legacy_rawoutput('</td><td>');
			output('`^5 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon of Minions of Darkness.');
			legacy_rawoutput('</td><td>');
			if ($avail['darts']) {
				if ($tokens >= 5) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=30&cost=5");
					output("<a href='runmodule.php?module=vixen&op=buy&item=30&cost=5'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%Sweet `&Tooth`0");
			legacy_rawoutput('</td><td>');
			output('`^7 Tokens`0');
			legacy_rawoutput('</td><td>');
			output("Additional treats at Mystie's");
			legacy_rawoutput('</td><td>');
			if ($avail['tooth'] && $invteeth <= 4) {
				if ($tokens >= 7) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=39&cost=7");
					output("<a href='runmodule.php?module=vixen&op=buy&item=39&cost=7'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Bob for more Apples');
			legacy_rawoutput('</td><td>');
			if ($avail['appl'] && $invapples <= 4) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=38&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=38&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`&Skeleton `^Key`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Additional Chest openings');
			legacy_rawoutput('</td><td>');
			if ($avail['skel'] && $invkey <= 4) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=45&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=45&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`!Master Rematch`0");
			legacy_rawoutput('</td><td>');
			output('`^10 Tokens `0');
			legacy_rawoutput('</td><td>');
			output('Allows you a rematch with your Master at Blusprings ');
			legacy_rawoutput('</td><td>');
			if ($avail['mr']) {
				if ($tokens >= 10) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=99&cost=10");
					output("<a href='runmodule.php?module=vixen&op=buy&item=99&cost=10'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QWorm`^hole `@Assistance `#Kit `0");
			legacy_rawoutput('</td><td>');
			output('`^50 Tokens `0');
			legacy_rawoutput('</td><td>');
			output('For use on The Tardis');
			legacy_rawoutput('</td><td>');
			if ($avail['wak'] && $invwaks < 1) {		
				if ($tokens >= 50) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=75&cost=50");
					output("<a href='runmodule.php?module=vixen&op=buy&item=75&cost=50'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			} else {}
			if ($session['user']['location'] == legacy_get_module_setting("voucherloc")){
			legacy_rawoutput('<td>');
			output("`#Old House Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to The Old House');
			legacy_rawoutput('</td><td>');
			if ($avail['house']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=66&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=66&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`4Armor Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^3 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to Pegasus Armor.');
			legacy_rawoutput('</td><td>');
			if ($avail['armpass']) {
				if ($tokens >= 3) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=68&cost=3");
					output("<a href='runmodule.php?module=vixen&op=buy&item=68&cost=3'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`7Jail Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to The Jail.');
			legacy_rawoutput('</td><td>');
			if ($avail['jail']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=67&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=67&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%Heidi Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to Heidis Place.');
			legacy_rawoutput('</td><td>');
			if ($avail['heidi']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=69&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=69&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`6Stables Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^4 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to Mericks Stables.');
			legacy_rawoutput('</td><td>');
			if ($avail['merick']) {
				if ($tokens >= 4) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=70&cost=4");
					output("<a href='runmodule.php?module=vixen&op=buy&item=70&cost=4'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QHOF Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^5 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to the HOF.');
			legacy_rawoutput('</td><td>');
			if ($avail['hofpas']) {
				if ($tokens >= 5) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=71&cost=5");
					output("<a href='runmodule.php?module=vixen&op=buy&item=71&cost=5'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`1Docks Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^5 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search Access to the Docks.');
			legacy_rawoutput('</td><td>');
			if ($avail['dockpas']) {
				if ($tokens >= 5) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=72&cost=5");
					output("<a href='runmodule.php?module=vixen&op=buy&item=72&cost=5'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
						legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`tSpanking `6Voucher`0");
			legacy_rawoutput('</td><td>');
			output('`^5 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Additional Visit to Wraiths');
			legacy_rawoutput('</td><td>');
			if ($avail['spank']) {
				if ($tokens >= 5) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=104&cost=5");
					output("<a href='runmodule.php?module=vixen&op=buy&item=104&cost=5'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`@Search Voucher`0");
			legacy_rawoutput('</td><td>');
			output('`^6 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Allows More Dragon Egg Searches.');
			legacy_rawoutput('</td><td>');
			if ($avail['search']) {
				if ($tokens >= 6) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=65&cost=6");
					output("<a href='runmodule.php?module=vixen&op=buy&item=65&cost=6'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$PVP Voucher`0");
			legacy_rawoutput('</td><td>');
			output('`^7 Tokens`0');
			legacy_rawoutput('</td><td>');
			output("One Extra PVP Round");
			legacy_rawoutput('</td><td>');
			if ($avail['pvpv'] && $invpvpv < 1) {
				if ($tokens >= 7) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=49&cost=7");
					output("<a href='runmodule.php?module=vixen&op=buy&item=49&cost=7'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}

			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`^Lucky Dip `@Voucher`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Additional Lucky Dip chances');
			legacy_rawoutput('</td><td>');
			if ($avail['dip'] && $invlucky <= 4) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=43&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=43&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QO`&r`)e `QVou`&ch`)er`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Resets metal-mining turns');
			legacy_rawoutput('</td><td>');
			if ($avail['ore']) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=33&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=33&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`4L`6u`4m`6b`4e`6r `4Vou`6cher`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Resets Lumberyard turns');
			legacy_rawoutput('</td><td>');
			if ($avail['wood']) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=34&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=34&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`&S`)t`&o`)n`&e Vo`)uch`&er`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Resets Quarry turns');
			legacy_rawoutput('</td><td>');
			if ($avail['stone']) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=35&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=35&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%Ruins `6Voucher");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Search the Lost Ruins again.');
			legacy_rawoutput('</td><td>');
			if ($avail['ruin']) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=36&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=36&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`0");
			legacy_rawoutput('</td><td>');
			output('`^8 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('One Ice-Fishing Equipment Rental');
			legacy_rawoutput('</td><td>');
			if ($avail['fish']) {
				if ($tokens >= 8) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=37&cost=8");
					output("<a href='runmodule.php?module=vixen&op=buy&item=37&cost=8'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
         		legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%Jewel `^Voucher`0");
			legacy_rawoutput('</td><td>');
			output('`^10 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Additional Jewel purchases');
			legacy_rawoutput('</td><td>');
			if ($avail['jewel'] && $invjewel < 1) {
				if ($tokens >= 10) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=44&cost=10");
					output("<a href='runmodule.php?module=vixen&op=buy&item=44&cost=10'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			} else {}
			if ($session['user']['location'] == legacy_get_module_setting("guildloc")){
			legacy_rawoutput('<td>');
			output("`RCharm Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `RCharm Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['chmc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=79&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=79&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`4Battle Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `4Battle Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['btlc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=81&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=81&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`3Defense Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `3Defense Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['defc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=82&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=82&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`@Apothecary Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `@Apothecary`0');
			legacy_rawoutput('</td><td>');
			if ($avail['apotc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=83&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=83&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`VWisdom Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `VWell of Wisdom`0');
			legacy_rawoutput('</td><td>');
			if ($avail['wisdc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=84&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=84&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$Favor Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to The Chapel`0');
			legacy_rawoutput('</td><td>');
			if ($avail['fvrc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=87&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=87&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`7Death Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `7Afterlife Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['dthc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=88&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=88&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`GStamina Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `GStamina Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['stamc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=89&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=89&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`^Gold Mining Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `^Gold Mining Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['gldmc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=90&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=90&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`%Gem Mining Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `%Gem Mining Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['gmsmc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=91&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=91&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`EPVP Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `EPVP Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['pvpc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=92&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=92&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`2Travel Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `2Travel Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['trvlc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=93&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=93&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QValor Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `QValor Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['vlrc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=94&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=94&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`&Ethics Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `Ethics Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['ethc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=95&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=95&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}			
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`LTactics Certificate`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('2-5 Extra Visits to the `Tactics Guild`0');
			legacy_rawoutput('</td><td>');
			if ($avail['tactc']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=96&cost=25");
					output("<a href='runmodule.php?module=vixen&op=buy&item=96&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput("<td>");
			output("`^M`Gistress `QBattle `tCertificate`0");
			legacy_rawoutput("</td><td>");
			output("`^35 Tokens`0");
			legacy_rawoutput("</td><td>");
			output("Same-day rematch with Guildmistress");
			legacy_rawoutput("</td><td>");
			if ($avail['mbc']) {
				if ($tokens >= 35) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=102&cost=35");
					output("<a href='runmodule.php?module=vixen&op=buy&item=102&cost=35'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}				
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`#Fensalir Pass`0");
			legacy_rawoutput('</td><td>');
			output('`^65 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Four Extra Visits to the legendary `#Fensalir`0');
			legacy_rawoutput('</td><td>');
			if ($avail['fensc']) {
				if ($tokens >= 65) {
					legacy_addnav("","runmodule.php?module=vixen&op=buy&item=97&cost=65");
					output("<a href='runmodule.php?module=vixen&op=buy&item=97&cost=65'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}	
			}	else {}
			if ($session['user']['location'] == legacy_get_module_setting("armoryloc")){
			legacy_rawoutput('<td>');
			output("`VDual `!Kujitai Blades`0");
			legacy_rawoutput('</td><td>');
			output('`^15 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon Value 25');
			legacy_rawoutput('</td><td>');
			if ($avail['blade']) {
				if ($tokens >= 15) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&weapon=1&cost=15");
					output("<a href='runmodule.php?module=vixen&op=equip&weapon=1&cost=15'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`1Prometheus `%Plate`0");
			legacy_rawoutput('</td><td>');
			output('`^15 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Armor Value 25');
			legacy_rawoutput('</td><td>');
			if ($avail['plate']) {
				if ($tokens >= 15) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&armor=1&cost=15");
					output("<a href='runmodule.php?module=vixen&op=equip&armor=1&cost=15'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`^Golden Rapier`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon Value 50');
			legacy_rawoutput('</td><td>');
			if ($avail['rapi']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&weapon=2&cost=25");
					output("<a href='runmodule.php?module=vixen&op=equip&weapon=2&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`\$Ele`Qmen`2tal `#Shi`&eld`0");
			legacy_rawoutput('</td><td>');
			output('`^25 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Armor Value 50');
			legacy_rawoutput('</td><td>');
			if ($avail['elem']) {
				if ($tokens >= 25) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&armor=2&cost=25");
					output("<a href='runmodule.php?module=vixen&op=equip&armor=2&cost=25'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`#Scimitar `&of `VSpirit`0");
			legacy_rawoutput('</td><td>');
			output('`^40 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon Value 100');
			legacy_rawoutput('</td><td>');
			if ($avail['scim']) {
				if ($tokens >= 40) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&weapon=3&cost=40");
					output("<a href='runmodule.php?module=vixen&op=equip&weapon=3&cost=40'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`QAda`6mant `4Armor`0");
			legacy_rawoutput('</td><td>');
			output('`^40 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Armor Value 100');
			legacy_rawoutput('</td><td>');
			if ($avail['adam']) {
				if ($tokens >= 40) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&armor=3&cost=40");
					output("<a href='runmodule.php?module=vixen&op=equip&armor=3&cost=40'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`!Kujitai Katana`0");
			legacy_rawoutput('</td><td>');
			output('`^75 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Weapon Value 200');
			legacy_rawoutput('</td><td>');
			if ($avail['katan']) {
				if ($tokens >= 75) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&weapon=4&cost=75");
					output("<a href='runmodule.php?module=vixen&op=equip&weapon=4&cost=75'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			legacy_rawoutput('<td>');
			output("`!Kujitai Cross`0");
			legacy_rawoutput('</td><td>');
			output('`^75 Tokens`0');
			legacy_rawoutput('</td><td>');
			output('Armor Value 200');
			legacy_rawoutput('</td><td>');
			if ($avail['cross']) {
				if ($tokens >= 75) {
					legacy_addnav("","runmodule.php?module=vixen&op=equip&armor=4&cost=75");
					output("<a href='runmodule.php?module=vixen&op=equip&armor=4&cost=75'>Buy</a>",true);
				} else {
					output('Cannot Afford');
				}
			}else{
				output('Sold Out');
			}
			legacy_rawoutput('</td></tr>');
			}else{}
			legacy_rawoutput('</table>');
		break;
		case "buy":
			$item = httpget("item");
			$cost = httpget("cost");
			if (add_item((int)$item)) {
				remove_item((int)$id, (int)$cost);
				$disp = get_item_by_id($item);
				output("Vixen gives you %s `&and you pay her %s `QValor `^Tokens.`&`n", $disp['name'], $cost);
				output("`&You have purchased %s!!`n", $disp['name']);
				output("`&Thanks for your business, %s! `&Use it in good health!", $session['user']['name']);
			}
			legacy_addnav("C?Back to the Counter","runmodule.php?module=vixen&op=enter");
		break;
		case "equip":
			$cost = httpget("cost");
			$weapon = httpget("weapon");
			if ($weapon) {
				restore_buff_fields();
				$oldweapon = $session['user']['weapon'];
				$oldvalue = legacy_num($session['user']['weaponvalue'])*0.75;
				output("`&I will give you `^%s gold `&for your %s",$oldvalue, $oldweapon);
				$session['user']['attack'] = legacy_num($session['user']['attack']) - legacy_num( $session['user']['weapondmg']);
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($oldvalue);
				switch ($weapon) {
					case 1:
						$newweapon = "`VDual `!Kujitai Blades`0";
						$session['user']['weaponvalue'] = 15000;
						$session['user']['weapondmg'] = 25;
					break;
					case 2:
						$newweapon = "`^Golden Rapier`0";
						$session['user']['weaponvalue'] = 25000;
						$session['user']['weapondmg'] = 50;
					break;
					case 3:
						$newweapon = "`#Scimitar `&of `VSpirit`0";
						$session['user']['weaponvalue'] = 40000;
						$session['user']['weapondmg'] = 100;
					break;
					case 4:
						$newweapon = "`!Kujitai Katana`0";
						$session['user']['weaponvalue'] = 75000;
						$session['user']['weapondmg'] = 200;
					break;
				}
				output("`&Here it your new %s! `&Use it well, Warrior!!", $newweapon);
				$session['user']['weapon'] = $newweapon;
				output("`&Vixen gives you %s `&and you pay her %s `QValor `^Tokens.`n", $newweapon, $cost);
				output("`&You have purchased %s!!`n", $newweapon);
				$session['user']['attack'] = legacy_num($session['user']['attack']) + legacy_num( $session['user']['weapondmg']);
				calculate_buff_fields();
			} else {
				$armor = (int)httpget("armor");
				restore_buff_fields();
				$oldarmr = $session['user']['armor'];
				$oldvalue = legacy_num($session['user']['armorvalue'])*0.75;
				output("`&I will give you `^%s gold `&for your %s",$oldvalue, $oldarmr);
				$session['user']['defense'] = legacy_num($session['user']['defense']) - legacy_num( $session['user']['armordef']);
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($oldvalue);
				switch ($armor) {
					case 1:
						$newarmr = "`1Prometheus `%Plate`0";
						$session['user']['armorvalue'] = 15000;
						$session['user']['armordef'] = 25;
					break;
					case 2:
						$newarmr = "`\$Ele`Qmen`2tal `#Shi`&eld`0";
						$session['user']['armorvalue'] = 25000;
						$session['user']['armordef'] = 50;
					break;
					case 3:
						$newarmr = "`QAda`6mant `4Armor`0";
						$session['user']['armorvalue'] = 40000;
						$session['user']['armordef'] = 100;
					break;
					case 4:
						$newarmr = "`!Kujitai Cross`0";
						$session['user']['armorvalue'] = 75000;
						$session['user']['armordef'] = 200;
					break;
				}
				output("`&Here it your new %s! `&Use it well, Warrior!!", $newarmr);
				output("`&Vixen gives you %s `&and you pay her %s `QValor `^Tokens.`n",$newarmr, $cost);
				output("`&You have purchased %s!!`n", $newarmr);
				$session['user']['armor'] = $newarmr;
				$session['user']['defense'] = legacy_num($session['user']['defense']) + legacy_num( $session['user']['armordef']);
				calculate_buff_fields();
			}
			remove_item((int)$id, (int)$cost);
			output("`&Thanks for your business, %s! Use it well, Warrior!",$session['user']['name']);
			legacy_addnav("C?Back to the Counter","runmodule.php?module=vixen&op=enter");
		break;
	}
	villagenav();
	page_footer();
}
?>