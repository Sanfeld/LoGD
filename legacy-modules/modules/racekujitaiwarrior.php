<?php
function racekujitaiwarrior_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Kujitai",
		"version"=>"1.2",
		"author"=>"`4Thanatos (Cyclops), Modified by Kalisiin",
		"category"=>"Races",
		"settings"=>array(
			"Kujitai Race Settings,title",
			"turnsup"=>"Extra Turns's,int|0",
			"pvpup"=>"Extra PVP's,int|0",
      "buffname"=>"Buff Name,text|`@Kujitai Training`0",
      "hpup" =>"Hitpoint Bonus:,int|100",
      "atkmod"=>"Attack Bonus(mult) :,int|2",
      "defmod"=>"Defense Bonus(mult):,int|1.2",
      "badguydmgmod"=>"BadGuyDamageMod(mult):,float|.8",
      "goldmod"=>"GoldMod(mult):,float|1.4",
      "lifetap"=>"LifeTap:,int|0",
      "dmgshield"=>"DamageShield:,int|0", 
      "startloc"=>"Starting Village:,location|".getsetting("villagename", LOCATION_FIELDS),
      "minedeathchance"=>"Chance for Kujitai to die in the mine,range,0,100,1|0",
      "dk_req"=>"How many DKs do you need before the race is available?,int|0",
      "racename"=>"Race Name :,hidden|Kujitai",
      "Skill Settings,title",
      "levels"=>"Max Amount of Levels?(0 to disable),int|50",
      "levelatkinc"=>"each level increases atk buff by X:,float|.03",
      "leveldefinc"=>"each level increases def buff by X:,float|.01",
      "levelturninc"=>"each level increases turns by X:,int|1",
      "levelpvpinc"=>"each level increases PVP by X:,int|1",
      "levelhpinc"=>"each level increases hp(cur) by X:,int|40",
      "levelltinc"=>"each level increases lifetap by X:,float|0",
      "leveldsinc"=>"each level increases damage shield by X:,float|0",
      "goldmodlvl"=>"Gold Mod increase by X:,float|.01",
      "cre_req"=>"Victories Required to level up the race(0 to disable),int|130",
		),
		"prefs"=>array(
		  "level"=>"race lvl:,int|0",
		  "cre"  =>"Battle Victory points,int|0",
      "race_on"=>"Can user become race?,bool|1",
    ),
	);
	return $info;
}
function racekujitaiwarrior_install(){
    module_addhook("chooserace");
    module_addhook("setrace");
    module_addhook("creatureencounter");
    module_addhook("charstats");
    module_addhook("raceminedeath");
	  module_addhook("racenames");
	  module_addhook("newday");
	  module_addhook("pvpwin");
	  module_addhook("battle-victory");
    return true;
}
function racekujitaiwarrior_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Kujitai'";
	db_query($sql);
	if ($session['user']['race'] == 'Kujitai')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}
function racekujitaiwarrior_dohook($hookname,$args){
	global $session,$resline;
	$module="racekujitaiwarrior";
	$city = legacy_get_module_setting("startloc");
	$race = legacy_get_module_setting("racename");
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "battle-victory":
		if ($session['user']['race']==$race&&
        legacy_get_module_setting("levels")>legacy_get_module_pref("level")){   
			   $cre=legacy_get_module_pref("cre");
			   $cre++;
			   legacy_set_module_pref("cre",$cre);
			   if($cre==legacy_get_module_setting("cre_req")){
            legacy_set_module_pref("cre",0);
            $lvl=legacy_get_module_pref("level");
            $lvl++;
            legacy_set_module_pref("level",$lvl);
            output(array("`7Your %s `7Skill has increased.",$race));
         }
    }	     
  break;
	case "pvpwin":
		if ($session['user']['race']==$race&&
        legacy_get_module_setting("levels")>legacy_get_module_pref("level")){   
			   $cre=legacy_get_module_pref("cre");
			   $cre++;
			   legacy_set_module_pref("cre",$cre);
			   if($cre==legacy_get_module_setting("cre_req")){
            legacy_set_module_pref("cre",0);
            $lvl=legacy_get_module_pref("level");
            $lvl++;
            legacy_set_module_pref("level",$lvl);
            output(array("`7Your %s `7Skill has increased.",$race));
         }
    }
    break;
	case "raceminedeath":
		if ($session['user']['race']==$race){
			$args['chance'] = legacy_get_module_setting("minedeathchance");
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
		  $lvl=legacy_get_module_pref("level");
			addcharstat("`#Personal Info`0");
			addcharstat("`%K`!ujitai`n `!Race Skill","`b`!Level: $lvl`b`0");
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racekujitaiwarrior_checkcity();
			$goldmodlvl=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("goldmodlvl"));
			$goldmod=legacy_num(legacy_get_module_setting("goldmod"))+legacy_num($goldmodlvl);
			$args['creaturegold']=round(legacy_num($args['creaturegold'])*legacy_num($goldmod),0);
		}
		break;
	case "chooserace":
	  $dk_req=legacy_num(legacy_get_module_setting("dk_req"))-1;
	  if(legacy_get_module_pref("race_on")&&
       $session['user']['dragonkills']>$dk_req){
		output("<a href='newday.php?setrace=$race$resline'>`0On the island of %s</a>, the `5Kujitai`0 have always lived secluded lives, immersed in thier combat and defense training.`n`n", $city, true);
		legacy_addnav("`5Kujitai`0","newday.php?setrace=$race$resline");
		legacy_addnav("","newday.php?setrace=$race$resline");
		}
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			legacy_set_module_pref("level",0);
			legacy_set_module_pref("cre",0);
			output("`3As a Kujitai, you are a master of combat and defense.`n");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
					legacy_set_module_setting("newest-$city",
							$session['user']['acctid'],"cities");
				}
				legacy_set_module_pref("homecity",$city,"cities");
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
			}
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racekujitaiwarrior_checkcity($module);
			racekujitaiwarrior_applystats($module);
		}
		break;
  }
  	return $args;
}
function racekujitaiwarrior_applystats($module){
  global $session;
  $lvlatkmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("levelatkinc"));
  $lvldefmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("leveldefinc"));
  $lvlturnmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("levelturninc"));
  $lvlpvpmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("levelpvpinc"));
  $lvlhpmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("levelhpinc"));
  $lvlltmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("levelltinc"));
  $lvldsmod=legacy_num(legacy_get_module_pref("level"))*legacy_num(legacy_get_module_setting("leveldsinc"));
  $race['name']        =legacy_get_module_setting("racename"    ,$module);
  $race['buffname']    =legacy_get_module_setting("buffname"    ,$module);
  $race['turns']       =legacy_get_module_setting("turnsup"     ,$module);
  $race['pvp']         =legacy_get_module_setting("pvpup"       ,$module);
  $race['atk']         =legacy_get_module_setting("atkmod"      ,$module);
  $race['def']         =legacy_get_module_setting("defmod"      ,$module);
  $race['hp']          =legacy_get_module_setting("hpup"        ,$module);
  $race['badguydmgmod']=legacy_get_module_setting("badguydmgmod",$module);
  $race['lifetap']     =legacy_get_module_setting("lifetap"     ,$module);
  $race['dmgshield']   =legacy_get_module_setting("dmgshield"   ,$module);
  if($race['hp']>1) {$race['hp'] = legacy_num($race['hp']) + legacy_num($lvlhpmod);}
  if($race['atk']>1){$race['atk']= legacy_num($race['atk']) + legacy_num($lvlatkmod);}
  if($race['def']>1){$race['def']= legacy_num($race['def']) + legacy_num($lvldefmod);}
  $race['turns']= legacy_num($race['turns']) + legacy_num($lvlturnmod);
  $race['pvp']= legacy_num($race['pvp']) + legacy_num($lvlpvpmod);
  if($race['lifetap']>0){$race['lifetap']= legacy_num($race['lifetap']) + legacy_num($lvlltmod);}
  if($race['dmgshield']>0){$race['dmgshield']= legacy_num($race['dmgshield']) + legacy_num($lvldsmod);}
  output(array("`n`n`7Because you are a %s you gain the following :",$race['name']));  
  if($race['hp']>0){
    $session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($race['hp']);
    output(array("`nYou gain %s hitpoints!",$race['hp']));}
  if($race['turns']>0){
    $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($race['turns']);
    output(array("`nYou gain %s turns!",$race['turns']));}
  if($race['pvp']>0){
    $session['user']['playerfights']= legacy_num($session['user']['playerfights']) + legacy_num($race['pvp']);
    output(array("`nYou gain %s PvP's!",$race['pvp']));}
  output(array("`n%s `7- race buff!`n",$race['buffname']));
  apply_buff("racialbenefit",array(
				"name"        =>$race['buffname'],
				"atkmod"      =>$race['atk'],
				"defmod"      =>$race['def'],
				"badguydmgmod"=>$race['badguydmgmod'],
				"dmgshield"   =>$race['dmgshield'],
				"lifetap"     =>$race['lifetap'],
				"allowinpvp"  =>1,
				"allowintrain"=>1,
				"rounds"      =>-1,
				"schema"      =>"module-".$module,)
	);
}
function racekujitaiwarrior_checkcity(){
  global $session;
  $module="racekujitaiwarrior";
  $race=legacy_get_module_setting("racename",$module);
  if (is_module_active($module)) {$city = legacy_get_module_setting("startloc", $module);} 
  else {$city = getsetting("villagename", LOCATION_FIELDS);}
	if ($session['user']['race']==$race && is_module_active("cities")){
		if (legacy_get_module_pref("homecity","cities")!=$city){
			legacy_set_module_pref("homecity",$city,"cities");
		}
	}
  return true;
}
?>

