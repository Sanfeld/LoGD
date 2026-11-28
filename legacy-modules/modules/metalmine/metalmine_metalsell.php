<?php
function metalmine_metalsell(){
	global $session;
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	$marray=legacy_translate_inline(array("","`)Iron Ore`0","`QCopper`0","`&Mithril`0"));
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`n`c`b`&Lily's `)Office`0`c`b`n");
	$sell = httppost('sell');
	$max = floor(legacy_num($allprefs['metal'.$op2])/1000);
	$maximumsell=legacy_get_module_setting("maximumsell");
	if ($maximumsell>0){
		$left=legacy_num($maximumsell)-legacy_num($allprefs['metalsold']);
		if ($max>$left) $max=$left;
	}
	if ($sell < 0) $sell = 0;
	if ($sell >= $max) $sell = $max;
	if ($max < $sell) {
		output("`&Lily`0 looks at you bewildered.");
		output("`&'You know you don't have that much %s!'`n`n",$marray[$op2]);
	}else{
		$cost=legacy_num($sell) * legacy_num($op3);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		$inc=1000*legacy_num($sell);
		$allprefs['metal'.$op2]=legacy_num($allprefs['metal'.$op2])-legacy_num($inc);
		$allprefs['metalsold']=legacy_num($allprefs['metalsold'])+legacy_num($inc);
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_increment_module_setting("metalsold".$op2,$inc);
		output("`&Lily gives you `b`^%s gold`&`b in return for`& %s kilograms`0 of %s.",$cost,$sell,$marray[$op2]);
	}
	legacy_addnav("Lily's Office");
	legacy_addnav("Sell More Metal","runmodule.php?module=metalmine&op=priceguide");
	legacy_addnav("Discuss Trading Metal","runmodule.php?module=metalmine&op=trade");
	legacy_addnav("Lily's Quests","runmodule.php?module=metalmine&op=lilyquest");
	legacy_addnav("Leave Lily's Office","runmodule.php?module=metalmine&op=enter");
}
?>