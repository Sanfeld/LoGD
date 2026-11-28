<?php

	$script = $args['script'];
	$lglevel = legacy_get_module_pref("lglevel");
	$aura = legacy_get_module_pref("auraactive");
	$ragepower = legacy_get_module_pref("ragepower","rage");
	$maxpower = legacy_num(legacy_get_module_setting("max","rage"))/100;
	$percent = floor(legacy_num($ragepower)/legacy_num($maxpower));
	legacy_addnav("$ccode$name (Cooldown: `#Ready$ccode)`0","");

		
//Shield Bash; l=6
	if ($lglevel >= 2) {
		if ($lglevel < 12) {
			$percent2 = floor(10/legacy_num($maxpower));
			if($ragepower >= 10) 
				legacy_addnav(array(" $ccode&#149; Weak Shield Bash (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Shield Bash (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 28) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Shield Bash (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Shield Bash (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 42) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Strong Shield Bash (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Shield Bash (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 60) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Mighty Shield Bash (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Shield Bash (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Almighty Shield Bash (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=6&m=5", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Shield Bash (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Riposte; l=7
	if ($lglevel >= 8) {
		if ($lglevel < 18) {
			$percent2 = floor(10/legacy_num($maxpower));
			if($ragepower >= 10) 
				legacy_addnav(array(" $ccode&#149; Weak Riposte (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Riposte (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 32) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Riposte (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Riposte (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 46) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Strong Riposte (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Riposte (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 66) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Mighty Riposte (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Riposte (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Almighty Riposte (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=7&m=5", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Riposte (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Defensive Stance; l=8
	if ($lglevel >= 6) {
		if ($lglevel < 16) {
			$percent2 = floor(10/legacy_num($maxpower));
			if($ragepower >= 10) 
				legacy_addnav(array(" $ccode&#149; Weak Defensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=8&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Weak Defensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 30) {
			$percent2 = floor(20/legacy_num($maxpower));
			if($ragepower >= 20) 
				legacy_addnav(array(" $ccode&#149; Defensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=8&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Defensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 44) {
			$percent2 = floor(30/legacy_num($maxpower));
			if($ragepower >= 30) 
				legacy_addnav(array(" $ccode&#149; Strong Defensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=8&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Strong Defensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 62) {
			$percent2 = floor(40/legacy_num($maxpower));
			if($ragepower >= 40) 
				legacy_addnav(array(" $ccode&#149; Mighty Defensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=8&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Mighty Defensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(50/legacy_num($maxpower));
			if($ragepower >= 50) 
				legacy_addnav(array(" $ccode&#149; Almighty Defensive Stance (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=8&m=5", true);
			else
				legacy_addnav(array(" $ccode2&#149; Almighty Defensive Stance (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Last Stand; l=9
	if ($lglevel >= 40) {
		if ($lglevel < 56) {
			$percent2 = floor(35/legacy_num($maxpower));
			if($ragepower >= 35) 
				legacy_addnav(array(" $ccode&#149; Last Stand (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=9&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Last Stand (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 72) {
			$percent2 = floor(60/legacy_num($maxpower));
			if($ragepower >= 60) 
				legacy_addnav(array(" $ccode&#149; Very Last Stand (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=9&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Very Last Stand (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = floor(85/legacy_num($maxpower));
			if($ragepower >= 85) 
				legacy_addnav(array(" $ccode&#149; Absolutely Last Stand (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=9&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Absolutely Last Stand (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}
	if ($lglevel >= 24) {
		if ($lglevel < 48) {
			$costmult = .75;
		}
		elseif ($lglevel < 72) {
			$costmult = .5;
		}
		else {
			$costmult = .25;
		}
	}
	else $costmult = 1;
	if (has_buff("lgaura")) {
		$namearray = array("","Protection","Regeneration","Command","Deflection");
		$name = $namearray[$aura];
		$cost = $session['bufflist']['lgaura']['cost'];
		$percent = round(legacy_num($cost)/legacy_num($maxpower),2);
		legacy_addnav(array($ccode."Aura: `b%s`b (`\$%s%% per Rd$ccode)`0",$name,$percent),"");
	}
	else {
		legacy_addnav($ccode."Aura: `bNot Active`b (`\$0% per Rd$ccode)`0","");
	}
//Protection Aura; l=1
		if ($lglevel < 12) {
			$percent2 = round(3*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*3) && $aura != 1) 
				legacy_addnav(array(" $ccode&#149; Protection Aura I (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protection Aura I (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 26) {
			$percent2 = round(5*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*5) && $aura != 1) 
				legacy_addnav(array(" $ccode&#149; Protection Aura II (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protection Aura II (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 48) {
			$percent2 = round(7*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*7) && $aura != 1) 
				legacy_addnav(array(" $ccode&#149; Protection Aura III (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protection Aura III (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = round(10*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*10) && $aura != 1) 
				legacy_addnav(array(" $ccode&#149; Protection Aura IV (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=1&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Protection Aura IV (`\$%s%%$ccode2)`0",$percent2),"", true);
		}

//Regeneration Aura; l=2
	if ($lglevel >= 4) {
		if ($lglevel < 14) {
			$percent2 = round(3*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*3) && $aura != 2) 
				legacy_addnav(array(" $ccode&#149; Regeneration Aura I (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regeneration Aura I (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 28) {
			$percent2 = round(5*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*5) && $aura != 2) 
				legacy_addnav(array(" $ccode&#149; Regeneration Aura II (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regeneration Aura II (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 50) {
			$percent2 = round(7*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*7) && $aura != 2) 
				legacy_addnav(array(" $ccode&#149; Regeneration Aura III (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regeneration Aura III (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = round(10*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*10) && $aura != 2) 
				legacy_addnav(array(" $ccode&#149; Regeneration Aura IV (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=2&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Regeneration Aura IV (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}
	
//Command Aura; l=3
	if ($lglevel >= 10) {
		if ($lglevel < 22) {
			$percent2 = round(4*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*4) && $aura != 3) 
				legacy_addnav(array(" $ccode&#149; Command Aura I (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Command Aura I (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 38) {
			$percent2 = round(6*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*6) && $aura != 3) 
				legacy_addnav(array(" $ccode&#149; Command Aura II (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Command Aura II (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 54) {
			$percent2 = round(9*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*9) && $aura != 3) 
				legacy_addnav(array(" $ccode&#149; Command Aura III (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Command Aura III (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = round(12*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*12) && $aura != 3) 
				legacy_addnav(array(" $ccode&#149; Command Aura IV (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=3&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Command Aura IV (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}

//Deflection Aura; l=4
	if ($lglevel >= 36) {
		if ($lglevel < 46) {
			$percent2 = round(6*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*6) && $aura != 4) 
				legacy_addnav(array(" $ccode&#149; Deflection Aura I (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=1", true);
			else
				legacy_addnav(array(" $ccode2&#149; Deflection Aura I (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 58) {
			$percent2 = round(8*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*8) && $aura != 4) 
				legacy_addnav(array(" $ccode&#149; Deflection Aura II (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=2", true);
			else
				legacy_addnav(array(" $ccode2&#149; Deflection Aura II (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		elseif ($lglevel < 68) {
			$percent2 = round(11*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*11) && $aura != 4) 
				legacy_addnav(array(" $ccode&#149; Deflection Aura III (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=3", true);
			else
				legacy_addnav(array(" $ccode2&#149; Deflection Aura III (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
		else {
			$percent2 = round(15*legacy_num($costmult)/legacy_num($maxpower),2);
			if($ragepower >= floor(legacy_num($costmult)*15) && $aura != 4) 
				legacy_addnav(array(" $ccode&#149; Deflection Aura IV (`\$%s%%$ccode)`0",$percent2),$script."op=fight&skill=$spec&l=4&m=4", true);
			else
				legacy_addnav(array(" $ccode2&#149; Deflection Aura IV (`\$%s%%$ccode2)`0",$percent2),"", true);
		}
	}
	
//Deactivate Aura; l=5
	if ($aura != 0) {
		legacy_addnav(" $ccode&#149; Deactivate Aura`0",$script."op=fight&skill=$spec&l=5&m=1", true);
	}
	else {
		legacy_addnav(" $ccode2&#149; Deactivate Aura`0","", true);
	}

?>