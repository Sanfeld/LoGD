<?php
function metalmine_pickaxe(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_addnav("General Store");
	output("`n`c`b`&General `)Store`0`c`b`n");
	$pick=$allprefs['pickaxe'];
	$pickaxe1=legacy_get_module_setting("pickaxe1");
	$pickaxe2=legacy_get_module_setting("pickaxe2");
	$pickaxe3=legacy_get_module_setting("pickaxe3");
	if ($pick==1) $type=legacy_translate_inline("general");
	elseif ($pick==2) $type=legacy_translate_inline("standard");
	else $type=legacy_translate_inline("quality");
	output("`Q'I have 3 main types of Pickaxes.  You got your Basic run-o-the-mill pick-axe.  That costs `^%s gold`Q.",$pickaxe1);
	output("You get your mid-range pickaxe, the Standard Pickaxe, for `^%s gold`Q.",$pickaxe2);
	output("Finally, your quality pickaxe will set you back `^%s gold`Q.'",$pickaxe3);
	output("`n`n`0You take a look at the pickaxes.");
	if  ($pick>0) {
		output("Currently you have a `#%s pickaxe`0.",$type);
		if ($pick<3) output("You could upgrade to a better one if you'd like.");
		else output("Grober says `Q'I'm sorry, we don't have anything better than the pickaxe you already have.'`0");
	}
	else output("You're not sure what the difference is, but you know you need one to do any mining.");
	if ($pick<3){
		legacy_addnav("Purchase");
		if ($pick==0) legacy_addnav("`b`GPurchase a `tBasic `)Pickaxe`b","runmodule.php?module=metalmine&op=purchase&op2=pickaxe&op3=1");
		if ($pick<=1) legacy_addnav("`b`GPurchase a `^Standard `)Pickaxe`b","runmodule.php?module=metalmine&op=purchase&op2=pickaxe&op3=2");
		if ($pick<=2) legacy_addnav("`b`GPurchase a `@Quality `)Pickaxe`b","runmodule.php?module=metalmine&op=purchase&op2=pickaxe&op3=3");
		legacy_addnav("Other");
	}
	legacy_blocknav("runmodule.php?module=metalmine&op=pickaxe");
	metalmine_storenavs();
}
?>