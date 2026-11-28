<?php
function ruinworld2_shamannavs (){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_addnav("Questions");
	if ($allprefs['cavevisit']==1 && $allprefs['haslight']==0) legacy_addnav("A Light Source","runmodule.php?module=ruinworld2&op=c&op2=shamlight");
	legacy_addnav("Dinosaurs","runmodule.php?module=ruinworld2&op=c&op2=shamdino");
	legacy_addnav("How to Leave","runmodule.php?module=ruinworld2&op=c&op2=shamleave");
	legacy_addnav("People of the Land","runmodule.php?module=ruinworld2&op=c&op2=shampeople");
	legacy_addnav("The Flowers in the Plains","runmodule.php?module=ruinworld2&op=c&op2=shamflowers");
	legacy_addnav("Other");
	legacy_addnav("Attack the Old Shaman","runmodule.php?module=ruinworld2&op=c&op2=attsham");
	legacy_addnav("Pick Flowers","runmodule.php?module=ruinworld2&op=c&op2=pickfl");
	legacy_addnav("Leave the Plain","runmodule.php?module=ruinworld2&op=c&op2=continue");
}
function ruinworld2_gemtrade(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['gemtrade']==0){
		if ($session['user']['gold']>0) output("`3You pull out some `^gold`3 and show it. It's clear that your `^gold`3 is not useful currency here.`n`n");
		if ($session['user']['gems']>0) output("`3You show some of your `%gems`3. It seems like that is a currency that would be useful here.`n`n");
		$allprefs['gemtrade']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
}
function ruinworld2_ptero(){
	output("As you search, you're attack by the Pterodactyl!!");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['pterofight']=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Fight the Pterodactyl","runmodule.php?module=ruinworld2&op=attack");
}
?>