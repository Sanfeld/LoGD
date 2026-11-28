<?php

	$script = $args['script'];
	$bslevel = legacy_get_module_pref("bslevel");
	$ragepower = legacy_get_module_pref("ragepower","rage");
	$maxpower = legacy_num(legacy_get_module_setting("max","rage"))/100;
	$percent = floor(legacy_num($ragepower)/legacy_num($maxpower));
	legacy_addnav("$ccode$name (Cooldown: `#Ready$ccode)`0","");

		
//Berserk; l=1
	if ($bslevel < 16) {
		$percent2 = floor(10/legacy_num($maxpower));
		if($ragepower >= 10) 
			legacy_addnav(array(" $ccode&#149; Weak Berserk (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=1", true);
		else
			legacy_addnav(array(" $ccode2&#149; Weak Berserk (`\$%s%%$ccode2)`0",$percent2),"", true);
	}
	elseif ($bslevel < 36) {
		$percent2 = floor(20/legacy_num($maxpower));
		if($ragepower >= 20) 
			legacy_addnav(array(" $ccode&#149; Berserk (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=2", true);
		else
			legacy_addnav(array(" $ccode2&#149; Berserk (`\$%s%%$ccode2)`0",$percent2),"", true);
	}
	elseif ($bslevel < 54) {
		$percent2 = floor(30/legacy_num($maxpower));
		if($ragepower >= 30) 
			legacy_addnav(array(" $ccode&#149; Strong Berserk (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=3", true);
		else
			legacy_addnav(array(" $ccode2&#149; Strong Berserk (`\$%s%%$ccode2)`0",$percent2),"", true);
	}
	elseif ($bslevel < 68) {
		$percent2 = floor(40/legacy_num($maxpower));
		if($ragepower >= 40) 
			legacy_addnav(array(" $ccode&#149; Mighty Berserk (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=4", true);
		else
			legacy_addnav(array(" $ccode2&#149; Mighty Berserk (`\$%s%%$ccode2)`0",$percent2),"", true);
	}
	else {
		$percent2 = floor(50/legacy_num($maxpower));
		if($ragepower >= 50) 
			legacy_addnav(array(" $ccode&#149; Almighty Berserk (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=5", true);
		else
			legacy_addnav(array(" $ccode2&#149; Almighty Berserk (`\$%s%%$ccode2)`0",$percent2),"", true);
	}


//Dual Wield; l=2
	if ($bslevel >= 2) {
		if ($bslevel < 18) {
			$percent2 = floor(10/legacy_num($maxpower));
			if($ragepower >= 10) 
				legacy_addnav(array(" $ccode&#149; Weak Dual Wield (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Dual Wield (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 38) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Dual Wield (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Dual Wield (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 56) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Strong Dual Wield (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Dual Wield (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 72) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Mighty Dual Wield (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Dual Wield (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Almighty Dual Wield (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=5", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Dual Wield (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Offensive Stance; l=3
	if ($bslevel >= 4) {
		if ($bslevel < 22) {
			$percent2 = floor(10/legacy_num($maxpower));
			if($ragepower >= 10) 
				legacy_addnav(array(" $ccode&#149; Weak Offensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Offensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 40) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Offensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Offensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 58) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Strong Offensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Offensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 72) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Mighty Offensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Offensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Almighty Offensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=5", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Offensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Strength; l=4
	if ($bslevel >= 6) {
		if ($bslevel < 26) {
			$percent2 = floor(15/legacy_num($maxpower));
			if($ragepower >= 15) 
				legacy_addnav(array(" $ccode&#149; Increased Strength (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Increased Strength (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 42) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Inhuman Strength (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Inhuman Strength (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 60) {
			$percent2 = floor(45/legacy_num($maxpower));
			if($ragepower >= 45) 
				legacy_addnav(array(" $ccode&#149; Epic Strength (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Epic Strength (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(60/legacy_num($maxpower));
			if($ragepower >= 60) 
				legacy_addnav(array(" $ccode&#149; Almighty Strength (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Strength (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Whirlwind; l=5
	if ($bslevel >= 14) {
		if ($bslevel < 30) {
			$percent2 = floor(15/legacy_num($maxpower));
			if($ragepower >= 15) 
				legacy_addnav(array(" $ccode&#149; Weak Whirlwind (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=5&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Whirlwind (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 46) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Whirlwind (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=5&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Whirlwind (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 66) {
			$percent2 = floor(45/legacy_num($maxpower));
			if($ragepower >= 45) 
				legacy_addnav(array(" $ccode&#149; Strong Whirlwind (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=5&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Whirlwind (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(60/legacy_num($maxpower));
			if($ragepower >= 60) 
				legacy_addnav(array(" $ccode&#149; Mighty Whirlwind (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=5&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Whirlwind (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}
	
//Ignore Pain; l=6
	if ($bslevel >= 12) {
		if ($bslevel < 28) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Ignore Light Wounds (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Ignore Light Wounds (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 44) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Ignore Minor Wounds (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Ignore Minor Wounds (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 62) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Ignore Major Wounds (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Ignore Major Wounds (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Ignore Critical Wounds (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Ignore Critical Wounds (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}
	
//Crushing Blow; l=7
	if ($bslevel >= 32) {
		if ($bslevel < 50) {
			$percent2 = floor(35/legacy_num($maxpower));
			if($ragepower >= 35) 
				legacy_addnav(array(" $ccode&#149; Crushing Blow (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Crushing Blow (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($bslevel < 72) {
			$percent2 = floor(60/legacy_num($maxpower));
			if($ragepower >= 60) 
				legacy_addnav(array(" $ccode&#149; Destructive Blow (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Destructive Blow (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(85/legacy_num($maxpower));
			if($ragepower >= 85) 
				legacy_addnav(array(" $ccode&#149; Devastating Blow (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Devastating Blow (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}


?>