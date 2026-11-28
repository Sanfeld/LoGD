<?php
function forestvouchers_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Vouchers",
		"description"=>"Find vouchers in Forest.",
		"version"=>"1.0",
		"author"=>"`%K`1alisiin`0",
		"category"=>"Forest Specials",
		"download"=>"`\$Contact Admin For Release",
	);
	return $info;
}

function forestvouchers_install(){
	output("Installing ForestVouchers.`n");
	module_addeventhook("forest", "return 45;");
	module_addeventhook("travel", "return 20;");
	return true;
}

function forestvouchers_uninstall(){
	output("Uninstalling ForestVouchers.`n");
	return true;
}

function forestvouchers_dohook($hookname, $args) {
	return $args;
}

function forestvouchers_runevent($type, $link) {
	require_once("modules/lib/itemhandler.php");
	global $session;
    $found = e_rand(1,8);
    switch ($found) {
		case 1: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is an `QO`&r`)e `QVou`&ch`)er`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`6Luck is not with you today, the `QO`&r`)e `QVou`&ch`)er`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained an `QO`&r`)e `QVou`&ch`)er`6!!  You put it in your pack for safekeeping.");
					add_item(33);
					}
		break;
		case 2: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `4L`6u`4m`6b`4e`6r `4Vou`6cher`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`6Luck is not with you today, the `4L`6u`4m`6b`4e`6r `4Vou`6cher is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `4L`6u`4m`6b`4e`6r `4Vou`6cher!!  You put it in your pack for safekeeping.");
					add_item(34);
				}
		break;
		case 3: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `&S`)t`&o`)n`&e Vo`)uch`&er`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 30){
					output("`n`n`6Luck is not with you today, the `&S`)t`&o`)n`&e Vo`)uch`&er`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `&S`)t`&o`)n`&e Vo`)uch`&er`6!!  You put it in your pack for safekeeping.");
					add_item(35);
				}
		break;
		case 4: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `%Ruins `6Voucher!!");
				$torn = e_rand(1,100);
				if ($torn <= 35){
					output("`n`n`6Luck is not with you today, the `%Ruins `6Voucher is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `%Ruins `6Voucher!!  You put it in your pack for safekeeping.");
					add_item(36);
				}
		break;
		case 5: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`6Luck is not with you today, the `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`6!!  You put it in your pack for safekeeping.");
					add_item(37);
				}
		break;
		case 6: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is an `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`6Luck is not with you today, the `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained an `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`6!!  You put it in your pack for safekeeping.");
					add_item(38);
				}
		break;
		case 7: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `^Lucky Dip `@Voucher`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 20){
					output("`n`n`6Luck is not with you today, the `^Lucky Dip `@Voucher`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `^Lucky Dip `@Voucher`6!!  You put it in your pack for safekeeping.");
					add_item(43);
				}
		break;
		case 8: 
				output("`6You walk through the forest, warily keeping your eyes on both the trail, and on the lookout for enemy creatures");
				output("`n`n`6Your attentiveness pays off, as you see a colorful piece of paper on the ground!");
				output("`n`6Reaching down to grab it, you notice it is a `@Search Voucher`6!!");
				$torn = e_rand(1,100);
				if ($torn <= 25){
					output("`n`n`6Luck is not with you today, the `@Search Voucher`6 is torn and useless!");
				}else if ($torn > '__'){
					output("`n`n`6Deciding that littering is awful, and that this is the worst kind of waste, ");
					output("you carefully pull it up, and it comes up intact!  You momentarily ponder on who ");
					output("might have lost it, but, you know what they say...\"Finders Keepers!!\"");
					output("`n`n`6Lucky you!!  You have gained a `@Search Voucher`6!!  You put it in your pack for safekeeping.");
					add_item(65);
				}
		break;
	}
}
function forestvouchers_run(){
}
?>

				
				