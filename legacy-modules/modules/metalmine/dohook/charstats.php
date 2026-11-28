<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$metal1=$allprefs['metal1'];
	$metal2=$allprefs['metal2'];
	$metal3=$allprefs['metal3'];
	if($metal1>0 || $metal2>0 || $metal3>0){
		$stat=legacy_get_module_pref("user_stat");
		if ($metal1==0) $metal1=legacy_translate_inline("`bNone`b");
		if ($metal2==0) $metal2=legacy_translate_inline("`bNone`b");
		if ($metal3==0) $metal3=legacy_translate_inline("`bNone`b");
		//if ($stat==1) setcharstat("Metal Mining", "`)Iron Ore", "`^$metal1");
		if ($stat==2) setcharstat("Materials", "`)Iron Ore", "`b`^$metal1`b");
		//if ($stat==1) setcharstat("Metal Mining", "`QCopper", "`^$metal2");
		if ($stat==2) setcharstat("Materials", "`QCopper", "`b`^$metal2`b");
		//if ($stat==1) setcharstat("Metal Mining", "`&Mithril", "`^$metal3");
		if ($stat==2) setcharstat("Materials", "`&Mithril", "`b`^$metal3`b");
	}
	if ($allprefs['inmine']==1){

if ($stat==1) setcharstat("Metal Mining", "`)Iron Ore", "`b`^$metal1`b");
if ($stat==1) setcharstat("Metal Mining", "`QCopper", "`b`^$metal2`b");
if ($stat==1) setcharstat("Metal Mining", "`&Mithril", "`b`^$metal3`b");


		$pickaxe=$allprefs['pickaxe'];
		$helmet=$allprefs['helmet'];
		$mineturns=legacy_num(legacy_get_module_setting("mineturnset"))-legacy_num($allprefs['usedmts']);
		if ($pickaxe==1) $type1="General ";
		if ($pickaxe==2) $type1="Standard ";
		if ($pickaxe==3) $type1="Quality ";
		if ($helmet==1) $type2="General ";
		if ($helmet==2) $type2="Standard ";
		if ($helmet==3) $type2="Quality ";
		if ($pickaxe==0) $pick="None";
		else $pick="Pickaxe";
		if ($helmet==0) $helm="None";
		else $helm="Helmet";
		if ($allprefs['canary']!="") $canary=$allprefs['canary'];
		else $canary="None";
		$pickaxestat=$type1.$pick;
		$helmetstat=$type2.$helm;
		if($helmet>0){
			if ($allprefs['oil']<250) $helmetstat=$type2.$helm." `@(Full Oil)";
			elseif ($allprefs['oil']<750) $helmetstat=$type2.$helm." `^(Medium Oil)";
			elseif ($allprefs['oil']<1000) $helmetstat=$type2.$helm." `\$(Low Oil)";
			else $helmetstat=$type2.$helm." `)(No Oil)";
		}
		///
		$lily=$allprefs['lily'];
		if ($lily == 1) {
			$lilyitem = "`4Rose Quartz Heart`0";
			} else
		if ($lily == 2) {
			$lilyitem = "`^Citrine Moonstone`0";
			} else
		if ($lily == 3) {
			$lilyitem = "`QAmber Star Gem`0";
			} else
		if ($lily == 4) {
			$lilyitem = "`@Four Leaf Clover`0";
			} else
		if ($lily == 5) {
			$lilyitem = "`!Blue Diamond`0";
			} else
		if ($lily == 6) {
			$lilyitem = "`5Violet's Horseshoe`0";
			} else {}
		$hasitem=$allprefs['return'];
		if ($hasitem == 0) {
			$haveitem = "`\$No`0";
			} else
		if ($hasitem == 1) {
			$haveitem = "`@Yes`0";
			} else {}
		///
		$toothy=$allprefs['toothy'];
		if ($toothy == 0) {
			$toothyquest = "`#Not Started`0";
			//$toothyquest = "0";
			} else
		if ($toothy == 1) {
			$toothyquest = "`^The Legend `@Revealed`0";
			//$toothyquest = "`^Begun`0";
			} else
		if ($toothy == 2) {
			$toothyquest = "`tFound Map`0";
			//$toothyquest = "2";
			} else 
		if ($toothy == 3) {
			$toothyquest = "`7Seeking Toothy`0";
			//$toothyquest = "3";
			} else 
		if ($toothy == 4) {
			$toothyquest = "`&Found Tooth`0";
			//$toothyquest = "4";
			} else
		if ($toothy == 5) {
			$toothyquest = "`)Seeking Pickaxe`0";
			//$toothyquest = "5";
			} else 
		if ($toothy == 6) {
			$toothyquest = "`GFound `)Pickaxe`0";
			//$toothyquest = "6";
			} else
		if ($toothy == 7) {
			$toothyquest = "`@Completed`0";
			//$toothyquest = "7";
			}
		
		addcharstat("Metal Mining");
		setcharstat("Metal Mining","Mine Turns","`b`^$mineturns`b");
		setcharstat("Metal Mining","Pickaxe","`b`^$pickaxestat`b");
		setcharstat("Metal Mining","Helmet","`b`^$helmetstat`b");
		setcharstat("Metal Mining","Canary","`b`^$canary`b");
		setcharstat("Metal Mining", "`)Iron Ore", "`b`^$metal1`b");
		setcharstat("Metal Mining", "`QCopper", "`b`^$metal2`b");
		setcharstat("Metal Mining", "`&Mithril", "`b`^$metal3`b");
		setcharstat("Metal Mining", "Seeking`n Lily Item", "`b$lilyitem`b");
		setcharstat("Metal Mining", "Have Item?", "`b$haveitem`b");
		setcharstat("Metal Mining", "Toothy`nQuest", "`b$toothyquest`b");
	}
?>