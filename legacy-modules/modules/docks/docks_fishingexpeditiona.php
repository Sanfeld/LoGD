<?php
function docks_fishingexpeditiona(){
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	$op4 = httpget('op4');
	page_header("Fishing Expedition");
	output("`c`b`^Fishing Expedition`7`b`c");
	$misc= array ('leave','gauge','fish','gold','walkaway','damagepay','bodysearch');
	if (in_array($op2,$misc)){
		require_once("modules/docks/docks_fishmisc.php");
		docks_fishmisc($op2);
	}
	if ($session['user']['hitpoints'] <= 0) redirect("shades.php");
	$upqtemp = legacy_get_module_pref('pqtemp');
	if ($op2 == "" || $op2=="gauge") {
		if ($op3=="payturn") $session['user']['turns']--;
		if (legacy_get_module_pref("fishmap")==0){
			$randommaze=e_rand(1,4);
			legacy_set_module_pref("fishmap",$randommaze);
			legacy_set_module_pref("wind1",e_rand(1,30));
			legacy_set_module_pref("wind2",e_rand(1,30));
			legacy_set_module_pref("wind3",e_rand(1,30));
			legacy_set_module_pref("wind4",e_rand(1,30));
			legacy_set_module_pref("depth1",e_rand(50,125));
			legacy_set_module_pref("depth2",e_rand(50,125));
			legacy_set_module_pref("depth3",e_rand(50,125));
			legacy_set_module_pref("depth4",e_rand(50,125));
			legacy_set_module_pref("temp1",e_rand(60,90));
			legacy_set_module_pref("temp2",e_rand(60,90));
			legacy_set_module_pref("temp3",e_rand(60,90));
			legacy_set_module_pref("temp4",e_rand(60,90));
		}
		legacy_addnav("Options");
		legacy_addnav("Return to the Docks","runmodule.php?module=docks&op=docks&op2=enter");
		if (legacy_get_module_pref("fishingtoday")<5){
			$ft=5-legacy_num(legacy_get_module_pref("fishingtoday"));
			if ($op2==""){
				output("`n`7You settle in and discuss where you'd like to go fishing. Go ahead and try to catch some fish!");
				output("There are four locations you can go fishing at and each has a different wind speed, depth, and water temperature.`n");
			}
			output("`n`cYou have `^%s`7 fishing %s left.`c",$ft,legacy_translate_inline($ft>0?"turns":"turn"));
			legacy_addnav("Spot 1");
			legacy_addnav("`!1: Go Fishing","runmodule.php?module=docks&op=fishingexpeditiona&op2=fish&op3=1");
			legacy_addnav("`!1: Check Gauges","runmodule.php?module=docks&op=fishingexpeditiona&op2=gauge&op3=1");
			legacy_addnav("Spot 2");
			legacy_addnav("`@2. Go Fishing","runmodule.php?module=docks&op=fishingexpeditiona&op2=fish&op3=2");
			legacy_addnav("`@2. Check Gauges","runmodule.php?module=docks&op=fishingexpeditiona&op2=gauge&op3=2");
			legacy_addnav("Spot 3");
			legacy_addnav("`#3.Go Fishing","runmodule.php?module=docks&op=fishingexpeditiona&op2=fish&op3=3");
			legacy_addnav("`#3. Check Gauges","runmodule.php?module=docks&op=fishingexpeditiona&op2=gauge&op3=3");
			legacy_addnav("Spot 4");
			legacy_addnav("`\$4. Go Fishing","runmodule.php?module=docks&op=fishingexpeditiona&op2=fish&op3=4");
			legacy_addnav("`\$4. Check Gauges","runmodule.php?module=docks&op=fishingexpeditiona&op2=gauge&op3=4");
		}else{
			output("It's time to head back to the docks because you're out of fishing turns.");
		}
	}
}
?>