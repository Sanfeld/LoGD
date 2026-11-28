<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
$op3 = httpget('op3');
require_once("lib/sanitize.php");
$storename=legacy_get_module_setting("storename");
$header = legacy_color_sanitize($storename);
page_header("%s",$header);
$dks=$session['user']['dragonkills'];

$owner=legacy_get_module_setting("owner");

output("`c`b`5%s`b`c`n",$storename);
legacy_addnav("Return To Hamlet","runmodule.php?module=dwellings");
///villagenav();

if ($op=="enter"){
	output("`5You find yourself in a supply store full of useful materials for building.");
	legacy_addnav("Materials");
	$able=0;
	if (is_module_active("lumberyard") && $dks>=legacy_get_module_setting("wooddk")){
		output("You see a stock of `&Lumber`5 that seems to have come from the lumberyard.");
		legacy_addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
		$able=1;
	}
	if (is_module_active("quarry") && $dks>=legacy_get_module_setting("stonedk")){
		output("In a corner of the store you see some nicely carved `&Stone`5 from the quarry.");
		legacy_addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
		$able=1;
	}
	if (is_module_active("metalmine") && $dks>=legacy_get_module_setting("metaldk")){
		output("Next to a scale are stockpiles of `)Iron Ore`5, `QCopper`5, and `&Mithril`5.");
		legacy_addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
		$able=1;
	}
	output("After looking around for a while you come up to the desk to ask %s`5 how business is going.`n`n`@",$owner);
	if ($able==0) output("'Listen whipper snapper.  You don't have enough dragon kills under your belt to shop here.  Now go away before I call the authorities,' `5says %s`5.",$owner);
	else output("'Bah.  Don't sweet talk me whipper snapper.  If you're here to buy something then buy it,' `5says %s with a gruff tone.",$owner);
}
if ($op=="discuss"){
	legacy_addnav("Return to Counter","runmodule.php?module=materialstore&op=enter");
	$lower=strtolower($op2);
	$max=legacy_num(legacy_get_module_setting($lower."buy"))-legacy_num(legacy_get_module_pref($lower."buy"));
	if ($op2=="Wood"){
		$module="lumberyard";
		$type=legacy_translate_inline("squares");
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("squarepay",$module));
	}elseif ($op2=="Stone"){
		$module="quarry";
		$type=legacy_translate_inline("blocks");
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("blockpay",$module));
	}else{
		$module="metalmine";
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("kilo",$module));
	}
	output("`5You ask about `&%s`5 from the`& %s`5.`n`n",$op2,$op3);
	if ($session['user']['level']<legacy_get_module_setting($lower."min")){
		output("`@%s`5 looks you over and tells you `@'I'm sorry, but you'll need to be a higher level before you can purchase `&%s`5 here.'",$owner,$op2);
	}elseif ($session['user']['level']>legacy_get_module_setting($lower."max")){
		output("`@%s`5 sizes you up and then tells you `@'I'm sorry, but you've got other things to do than shop here. You should be getting ready to kill the dragon.  Your level is too high.'",$op2);
	}elseif ($max<=0){
		output("`5The shopkeeper mentions that you've already purchased your maximum amount of `&%s`5 this dragon kill.",$op2);
	}else{
		$available=0;
		output("%s `5looks at you and gives you the rundown:`n`n",$owner);
		legacy_addnav("Purchase");
		if ($op2=="Wood" || $op2=="Stone"){
			$avail=legacy_get_module_setting($lower."avail");
			if ($avail>0)$available=1;
			else $avail=legacy_translate_inline("Zero");
			output("`@%s Available for Purchase: `^%s`n",$op2,$avail);
		}else{
			$avail1=legacy_get_module_setting("metalavail1");
			$avail2=legacy_get_module_setting("metalavail2");
			$avail3=legacy_get_module_setting("metalavail3");
			if ($avail1>0){
				$checked1="checked";
				$available++;
			}else $avail1=legacy_translate_inline("Zero");
			if ($avail2>0){
				if ($checked1!=="checked") $checked2="checked";
				else $checked2="";
				$available++;
			}else $avail2=legacy_translate_inline("Zero");
			if ($avail3>0){
				if ($checked1!=="checked" && $checked2!=="checked") $checked3="checked";
				else $checked3="";
				$available++;
			}else $avail3=legacy_translate_inline("Zero");
			output("`@100g of `)Iron Ore`@ Available for Purchase: `^%s`n",$avail1);
			output("`@100g of `QCopper`@ Available for Purchase: `^%s`n",$avail2);
			output("`@100g of `&Mithril`@ Available for Purchase: `^%s`n",$avail3);
		}
		if ($available>0){
			output("`n`@Maximum Amount of %s you may Purchase per DK: `^%s",$op2,legacy_get_module_setting($lower."buy"));
			output("`n`@Units of %s Purchased so far this DK: `^%s",$op2,legacy_get_module_pref($lower."buy"));
			output("<form action='runmodule.php?module=materialstore&op=purchase&op2=$op2' method='POST'>",true);
			if ($op2=="Wood" || $op2=="Stone"){
				output("`@Price: `^%s gold each`n`n",$price);
			}else{
				output("`@Price: `^%s gold each 100 grams`n`n",$price);
				//output("<p>",true);
				if ($avail1>0) output("<input type='radio' name='metal' value='1' $checked1>`)Iron Ore",true);
				if ($avail2>0) output("<input type='radio' name='metal' value='2' $checked2>`QCopper",true);
				if ($avail3>0) output("<input type='radio' name='metal' value='3' $checked3>`&Mithril",true);
				//output("</p>",true);
			}
			output("`n`n<input name='buy' id='buy'><input type='submit' class='button' value='Purchase'></form>",true);
			legacy_addnav("","runmodule.php?module=materialstore&op=purchase&op2=$op2");
		}else output("`5`nThe shopkeeper notices that the store is out of that particular material. `@'You'll have to pick something else,'`5 he says.");
	}
	legacy_addnav("Materials");
	if (is_module_active("lumberyard") && $op2!="Wood" && $dks>=legacy_get_module_setting("wooddk")){
		legacy_addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
	}
	if (is_module_active("quarry") && $op2!="Stone" && $dks>=legacy_get_module_setting("stonedk")){
		legacy_addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
	}
	if (is_module_active("metalmine") && $op2!="Metal" && $dks>=legacy_get_module_setting("metaldk")){
		legacy_addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
	}
}
if ($op=="purchase"){
	$value = httppost('metal');
	$buy = httppost('buy');
	$lower=strtolower($op2);
	legacy_addnav("Return to Counter","runmodule.php?module=materialstore&op=enter");
	legacy_addnav("Materials");
	if (is_module_active("lumberyard") && $dks>=legacy_get_module_setting("wooddk")){
		legacy_addnav("Discuss Wood","runmodule.php?module=materialstore&op=discuss&op2=Wood&op3=Lumberyard");
	}
	if (is_module_active("quarry") && $dks>=legacy_get_module_setting("stonedk")){
		legacy_addnav("Discuss Stone","runmodule.php?module=materialstore&op=discuss&op2=Stone&op3=Quarry");
	}
	if (is_module_active("metalmine") && $dks>=legacy_get_module_setting("metaldk")){
		legacy_addnav("Discuss Metal","runmodule.php?module=materialstore&op=discuss&op2=Metal&op3=Mine");
	}
	$spec="";
	$units="";
	if ($op2=="Wood"){
		$module="lumberyard";
		$type=legacy_translate_inline("squares");
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("squarepay",$module));
	}elseif ($op2=="Stone"){
		$module="quarry";
		$type=legacy_translate_inline("blocks");
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("blockpay",$module));
	}else{
		$module="metalmine";
		$type=legacy_translate_inline("units of 100 grams `5of");
		if ($value==1) $spec=legacy_translate_inline(" `)Iron Ore");
		elseif ($value==2) $spec=legacy_translate_inline("`QCopper");
		else $spec=legacy_translate_inline(" `&Mithril");
		$price=legacy_num(legacy_get_module_setting($lower."price"))*legacy_num(legacy_get_module_setting("kilo",$module));
		$units=legacy_translate_inline("grams");
	}
	$maxavail = legacy_get_module_setting($lower."avail".$value);
	$purchased = legacy_num(legacy_get_module_setting($lower."buy"))-legacy_num(legacy_get_module_pref($lower."buy"));
	if ($buy < 0) $buy = 0;
	if ($buy >= $maxavail) $buy = $maxavail;
	if ($buy >= $purchased) $buy = $purchased;
	if ($buy==0) output("%s`5 looks at you and gives you a rye grin, `@'Yeah, it's funny asking to buy nothing.  I'm laughing on the inside. Now quit wasting my time.'",$owner);
	else{
		output("You tell %s`5 that you would like to purchase `^%s %s %s`5 at `^%s gold`5 each; a total of `^%s gold`5.",$owner,$buy,$type,$spec,$price,legacy_num($price)*legacy_num($buy));
		if ($session['user']['gold']<legacy_num($price)*legacy_num($buy)) output("`n`nYou count out your gold and realize you're a little short. %s looks over and says `@'Sorry, I don't take credit.'",$owner);
		else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(legacy_num($price)*legacy_num($buy));
			legacy_increment_module_pref($lower."buy",$buy);
			legacy_increment_module_setting($lower."avail".$value,-legacy_num($buy));
			$allprefs=unserialize(legacy_get_module_pref('allprefs',$module));
			if ($lower=="wood"){
				$allprefs['squares']= legacy_num($allprefs['squares']) + legacy_num($buy);
				$total=$allprefs['squares'];
			}elseif ($lower=="stone"){
				$allprefs['blocks']= legacy_num($allprefs['blocks']) + legacy_num($buy);
				$total=$allprefs['blocks'];
			}else{
				$allprefs['metal'.$value]= legacy_num($allprefs['metal'.$value]) + legacy_num(legacy_num($buy)*100);
				$total=$allprefs['metal'.$value];
			}
			legacy_set_module_pref('allprefs',serialize($allprefs),$module);
			output("You hand over the gold and collect your purchase.");
			output("`n`nYou've purchased `^%s %s %s`5 and now have a total of `^%s %s%s`5.",$buy,$type,$spec,$total,$units,$spec);
		}
	}
}

page_footer();

?>