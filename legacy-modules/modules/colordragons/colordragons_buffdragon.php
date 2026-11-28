<?php
		$dks=$session['user']['dragonkills'];
		$dragdk1=legacy_get_module_setting("drag2");
		$dragdk2=legacy_get_module_setting("drag3");
		$dragdk3=legacy_get_module_setting("drag4");
		$dragdk4=legacy_get_module_setting("drag5");
		$dragdk5=legacy_get_module_setting("drag6");
		$dragdk6=legacy_get_module_setting("drag7");
		//set up the random chance based on dks
		$low=1;
		$high=18;
		if ($dks>$dragdk1) $high=36;
		if ($dks>$dragdk2) $high=50;
		if ($dks>$dragdk3) $high=64;
		if ($dks>$dragdk4) $high=77;
		if ($dks>$dragdk5){
			$low=18;
			$high=89;
		}
		if ($dks>$dragdk6){
			$low=36;
			$high=100;
		}
		//This will pick the dragon
		$chance=e_rand($low,$high);
		if ($chance<=18) $d=1;
		elseif ($chance<=36) $d=2;
		elseif ($chance<=50) $d=3;
		elseif ($chance<=64) $d=4;
		elseif ($chance<=77) $d=5;
		elseif ($chance<=89) $d=6;
		else $d=7;
		//If the player hasn't killed the dragon yet, keep the dragon color the same as it was last encounter!
		if (legacy_get_module_pref("color")==0) legacy_set_module_pref("color",$d);
		else $d=legacy_get_module_pref("color");
		//Checking for and setting up the dragon breath buff
		if(e_rand(1, 100)<= legacy_get_module_setting("breathchance".$d)){
			$brname=array("","`\$Fire`0","`^Toxic Gas`0","`!Lightning`0","`&Cone of Ice`0","`)Acid`0","`6Fire`0","`@Fire`0");
			$breath=$brname[$d];
			$breathbase=legacy_get_module_setting("breathbase".$d);
			$breathbydk=legacy_get_module_setting("breathbydk".$d);
			$maxbreathdamage=round(legacy_num($breathbase) + legacy_num($breathbydk)*legacy_num($session['user']['dragonkills']));
			apply_buff('dragon', array(
				"startmsg"=>"`^The Dragon breathes ".$breath."`^ down upon you!",
				"name"=>$breath,
				"rounds"=>25,
				"wearoff"=>"The dragon's breath appears to be exhausted. It must be getting weak now.",
				"minioncount"=>1,
				"mingoodguydamage"=>0,
				"maxgoodguydamage"=>$maxbreathdamage,
				"effectmsg"=>"`7You are engulfed in `4Dragon's ".$breath."`7 and take`4 {damage} `7damage.`0",
				"effectnodmgmsg"=>"`7You are engulfed in `4Dragon's ".$breath."`7 and but take no damage.`0",
				"effectfailmsg"=>"`7Miraculously, the `4Dragon's ".$breath."`7 misses you.`0",
				"schema"=>"module-colordragon",
			));
			debug("DEBUG: Max $maxbreathdamage damage of dragon breath.");
		}

		$dopplegangeratk=legacy_num(legacy_get_module_setting("attackratio".$d))*legacy_num($session['user']['attack']);
		$dopplegangerdef=legacy_num(legacy_get_module_setting("defenseratio".$d))*legacy_num($session['user']['defense']);
		$dopplegangerhealth=legacy_num(legacy_get_module_setting("hpratio".$d))*legacy_num($session['user']['maxhitpoints']);

		$attack=(legacy_num($args['creatureattack'])+legacy_num($dopplegangeratk))/2;
		$defense=(legacy_num($args['creaturedefense'])+legacy_num($dopplegangerdef))/2;
		$health=(legacy_num($args['creaturehealth'])+legacy_num($dopplegangerhealth))/2;
		
		$args['creatureattack']=round(e_rand(legacy_num($attack)*.95,legacy_num($attack)*1.05));
		$args['creaturedefense']=round(e_rand(legacy_num($defense)*.95,legacy_num($defense)*1.05));
		$args['creaturehealth']=round(e_rand(legacy_num($health)*.95,legacy_num($health)*1.05));

		//name the dragon a color
		$colorname=array("","Red","Yellow","Blue","White","Black","Gold","Green");
		$colorcode=array("","`\$","`^","`!","`&","`)","`6","`@");
		$color=$colorname[$d];
		$colorn=$colorcode[$d];
		$args['creaturename']=$colorn."The ".$color." Dragon`0";	
		$args['creatureaiscript']="require_once('modules/colordragons/colorai.php');";

?>