<?php
function ruinworld2_pterodactylegg(){
	global $session;
	output("`#`c`bPterodactyl Nest`c`b`n`3");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$chance=e_rand(1,4);
	if ($allprefs['pterofight']==0 && $chance==4){
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_ptero();
		output("You're not even able to grab the egg before the fight starts!");
	}else{
		$allprefs['pteronest']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		switch(e_rand(1,3)){
			case 1: 
				output("You grab the egg and leave.  Suddenly, you're enveloped in a thick fog!");
				$pgold=round(legacy_num(legacy_get_module_setting("pterogold"))/2);
				if ($pgold<=0) $pgold=100;
				output("`n`nWhen you make it home, you're able to sell the egg for `^%s gold`3!",$pgold);
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($pgold);
				$session['user']['specialinc']="";
				legacy_addnav("To the Forest","forest.php");
				legacy_addnews("%s `3sold a pterodactyl egg for`^ %s gold`3!",$session['user']['name'],$pgold);
			break;
			case 2:
				output("You grab the egg and leave.  Suddenly, you're enveloped in a thick fog!");
				$pgem=round(legacy_num(legacy_get_module_setting("pterogem"))/2);
				if ($pgem<=0) $pgem=1;
				output("`n`nWhen you make it home, you're able to sell the egg for `%%s gem%s`3!",$pgem,legacy_translate_inline($pgem>1?"s":""));
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($pgem);
				$session['user']['specialinc']="";
				legacy_addnav("To the Forest","forest.php");
				legacy_addnews("%s `3sold a pterodactyl egg for `%%s gem%s`3!",$session['user']['name'],$pgem,legacy_translate_inline($pgem>1?"s":""));
			break;
			case 3: 
				output("You grab the egg and leave. However, you lose your balance carrying it!");
				output("You drop the egg and watch it fall to the ground below.  It splits open and lands on top of a hot spring.");
				legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=poachedegg");
			break;
		}
	}
}
?>