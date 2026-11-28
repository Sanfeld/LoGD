<?php
	global $playermount,$session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['encountered']=0;
	$allprefs['buyelixir']=0;
	$allprefs['buyfood']=0;
	$allprefs['pteroday']=0;
	$i=$allprefs['whichdino'];
	if ($i==1) $dino=legacy_translate_inline("Pterodactyl");
	if ($i==2) $dino=legacy_translate_inline("Raptor");
	if ($i==3) $dino=legacy_translate_inline("Triceratops");
	//Modified from Lonny Luberts' Garland's Stable
	if ($allprefs['deggage'.$i] <> 0){
		if ($playermount['mountid'] == legacy_get_module_setting("dbabyid".$i) || $playermount['mountid'] == legacy_get_module_setting("djuvenileid".$i) || $playermount['mountid'] == legacy_get_module_setting("dadultid".$i)){
			$allprefs['deggage'.$i]= legacy_num($allprefs['deggage'.$i]) + legacy_num(1);
			legacy_increment_module_pref('deggage'.$i,1);
			output("`n`#Your %s ages another day.`n",$playermount['mountname']);
		}else{
			$allprefs['deggage'.$i]=0;
		}
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['deggage'.$i] > 25 && $session['user']['hashorse']==legacy_get_module_setting('dbabyid'.$i)){
		//let's make him a juvenile
		output("Your %s is maturing!`n",$dino);
		output("Your %s is now a Juvenile.`7`n",$dino);
		$session['user']['hashorse']=legacy_get_module_setting('djuvenileid'.$i);
		$sql = "SELECT * FROM ".db_prefix("mounts")." where mountid='".legacy_get_module_setting('djuvenileid'.$i)."'";
		$result = db_query($sql);
		$mount = db_fetch_assoc($result);
		$session['bufflist']['mount']=unserialize($mount['mountbuff']);
	}
	if ($allprefs['deggage'.$i] > 50 && $session['user']['hashorse']==legacy_get_module_setting('djuvenileid'.$i)){
		//let's make him adult
		//now we need to clear eggage
		output("Your %s is maturing!`n",$dino);
		output("Your %s has fully Matured!`7`n",$dino);
		$session['user']['hashorse']=legacy_get_module_setting('dadultid'.$i);
		$sql = "SELECT * FROM ".db_prefix("mounts")." where mountid='".legacy_get_module_setting('dadultid'.$i)."'";
		$result = db_query($sql);
		$mount = db_fetch_assoc($result);
		$session['bufflist']['mount']=unserialize($mount['mountbuff']);
		$playermount = getmount($mount['mountid']);
		$allprefs['deggage'.$i]=0;
		legacy_set_module_pref('allprefs',serialize($allprefs));
	}
	//End Lonny's Code
?>