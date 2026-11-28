<?php
function guildvouchers_getmoduleinfo(){
	$info = array(
		"name"=>"Guild Vouchers",
		"description"=>"Find Forest Guild Certificates in Forest.",
		"version"=>"1.0",
		"author"=>"`%K`1alisiin`0",
		"category"=>"Not Releasable",
		"download"=>"Not Released Publicly",
	);
	return $info;
}

function guildvouchers_install(){
	output("Installing Guild Vouchers.`n");
	module_addeventhook("forest", "return 45;");
	module_addeventhook("travel", "return 20;");
	return true;
}

function guildvouchers_uninstall(){
	output("Uninstalling Guild Vouchers.`n");
	return true;
}

function guildvouchers_dohook($hookname, $args) {
	return $args;
}

function guildvouchers_runevent($type, $link) {
	require_once("modules/lib/itemhandler.php");
	global $session;
    $found = e_rand(1,32);
    switch ($found) {
		case 1: case 18:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `RCharm Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`@Luck is not with you today, the `RCharm Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `RCharm Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(79);
					}
		break;
		case 2: case 19:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `4Battle Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`@Luck is not with you today, the `4Battle Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `4Battle Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(81);
				}
		break;
		case 3: case 20:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `3Defense Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`@Luck is not with you today, the `3Defense Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `3Defense Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(82);
				}
		break;
		case 4: case 21:
				output("`QYou walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`QYour attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`QReaching down to grab it, you notice it is an `@Apothecary Pass`Q!!");
				$torn = e_rand(1,100);
				if ($torn <= 35){
					output("`n`n`QLuck is not with you today, the `@Apothecary Pass`Q is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`QDeciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`QLucky you!!  You have gained an `@Apothecary Pass`Q!!  You put it in your pack for safekeeping.");
					add_item(83);
				}
		break;
		case 5: case 22:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `VWisdom Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `VWisdom Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `VWisdom Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(84);
				}
		break;
		case 6: case 23:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `\$Favor Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `\$Favor Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `\$Favor Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(87);
				}
		break;
		case 7: case 24:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `7Death Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 20){
					output("`n`n`@Luck is not with you today, the `7Death Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `7Death Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(88);
				}
		break;
		case 8: case 25:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `GStamina Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `GStamina Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `GStamina Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(89);
				}
		break;
		case 9: case 26:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `^Gold Mining Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `^Gold Mining Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `^Gold Mining Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(90);
				}
		break;
		case 10: case 27:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `%Gem Mining Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `%Gem Mining Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `%Gem Mining Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(91);
				}
		break;
		case 11: case 28:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `EPVP Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `EPVP Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `EPVP Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(92);
				}
		break;
		case 12: case 29:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `2Travel Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `2Travel Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `2Travel Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(93);
				}
		break;
		case 13: case 30:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `QValor Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `QValor Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `QValor Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(94);
				}
		break;
		case 14: case 31:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is an `&Ethics Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `&Ethics Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained an `&Ethics Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(95);
				}
		break;
		case 15: case 32:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `LTactics Certificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`@Luck is not with you today, the `LTactics Certificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `LTactics Certificate`@!!  You put it in your pack for safekeeping.");
					add_item(96);
				}
		break;
		case 16:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `#Fensalir Pass`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 35){
					output("`n`n`@Luck is not with you today, the `#Fensalir Pass`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `#Fensalir Pass`@!!  You put it in your pack for safekeeping.");
					add_item(97);
				}
		break;		
		case 17:
				output("`@You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`@Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`@Reaching down to grab it, you notice it is a `^M`Gistress `QBattle `tCertificate`@!!");
				$torn = e_rand(1,100);
				if ($torn <= 35){
					output("`n`n`@Luck is not with you today, the `^M`Gistress `QBattle `tCertificate`@ is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`@Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`@Lucky you!!  You have gained a `^M`Gistress `QBattle `tCertificate`@!!  You put it in your pack for safekeeping.");
					add_item(102);
				}
		break;	
	}
}
function guildvouchers_run(){
}
?>

				
				