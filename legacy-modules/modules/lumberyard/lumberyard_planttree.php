<?php
function lumberyard_planttree(){
	global $session;
	$fullsize=legacy_get_module_setting("fullsize");
	$remainsize=legacy_get_module_setting("remainsize");
	$lumberturns=legacy_get_module_setting("lumberturns");
	$plantneed=legacy_get_module_setting("plantneed");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$usedlts=$allprefs['usedlts'];
	$remaining=legacy_num($plantneed)-legacy_num($remainsize);
	if ($session['user']['turns']<2){
		output("`c`n`b`QT`qhe `QL`qumber `QY`qard`b`c`n`n");
		output("`#'You look too tired to plant trees.");
		output("Why don't you come back when you're feeling a little more energetic?'`n`n");
		legacy_addnav("`@Back to the Forest","forest.php");
		legacy_addnav("Remind Me of the Rules","runmodule.php?module=lumberyard&op=rules");
		legacy_addnav("`@T`7he `@F`7oreman's `@O`7ffice","runmodule.php?module=lumberyard&op=office");
	}elseif ($usedlts>= $lumberturns) {
		output("`c`n`b`QT`qhe `QL`qumber `QY`qard`b`c`n`n");
		output("`#'Thank you for your enthusiasm, but I think you've spent enough time in the `b`QT`qhe `QL`qumber `QY`qard`b`#.'`n`n");
		output("'Please stop by to help tomorrow.'`n`n");
		legacy_addnav("`@Back to the Forest","forest.php");
		legacy_addnav("Remind Me of the Rules","runmodule.php?module=lumberyard&op=rules");
		legacy_addnav("`@T`7he `@F`7oreman's `@O`7ffice","runmodule.php?module=lumberyard&op=office");
		if ($remainsize<$plantneed) output("I think the yard should be ready once we've got `6 %s more trees`# planted.`n`n",$remaining);
	}elseif ($remainsize>=$fullsize){
		output("`c`n`b`$ Forest Too Full To Plant`b`c`n`n");
		output("`#'Thank you for your enthusiasm.");
		output("However, the forest doesn't need any new trees at this time.'`n`n");
		output("'You can plant more trees once we have a need.'");
		legacy_addnav("`@Back to the Forest","forest.php");
		legacy_addnav("Cut Trees","runmodule.php?module=lumberyard&op=work");
		legacy_addnav("Remind Me of the Rules","runmodule.php?module=lumberyard&op=rules");
		legacy_addnav("`@T`7he `@F`7oreman's `@O`7ffice","runmodule.php?module=lumberyard&op=office");
	}else{
		if ($remainsize>=$plantneed && legacy_get_module_setting("cutdown")==1){
			$allprefs['ccspiel']=0;
			legacy_set_module_setting("cutdown",0);
			legacy_set_module_setting("cccount",0);
			output("`n`c`b`QL`qumber `QY`qard `@Open!`b`c`n");
			output("`^A smiling foreman comes to greet you.");
			output("`#'Well, `b`QT`qhe `QL`qumber `QY`qard`b `#is back in business!'`n`n");
			output("'Are you ready to go work the yard?'`n`n");
			output("There are now %s trees in the forest available to be harvested!`n`n",$remainsize);
			legacy_addnav("Lumber Yard","runmodule.php?module=lumberyard&op=enter");
			legacy_addnav("`@No, Back to the Forest","forest.php");
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		}else{
			require_once("modules/lumberyard/lumberyard_func.php");
			lumberyard_planttrees();		
		}
	}
}
?>