<?php
function forestprefs_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Preferences",
		"version"=>"1.1",
		"author"=>"`4Thanatos",
		"category"=>"Administrative",
		"settings"=>array(
			"Forest Settings,title",
			//"max_flawless"=>"Maximum Flawless Fights in a day?,int|10",
			"expmult" =>"Multiply Experience by?,float|1",
			"goldmult"=>"Multiply Gold by?,float|1",
			"creaturehp"=>"Creature Hitpoints(mult):,float|1",
      "creatureatk"=>"Creature Attack(mult):,float|1",
			"creaturedef"=>"Creature Defense(mult):,float|1",
			
			"hpmod" =>"Hp Bonus?(Hp Bonous x playermaxhp),float|0",
			"atkmod"=>"Atk Bonus?(Atk Bonous x playeratk),float|0",
			"defmod"=>"Def Bonus?(Def Bonous x playerdef),float|0",
			"addturns"=>"additional Turns?,int|0",
			"prot"=>"Farmy Protection enabled?,bool|1",
			"autotrain"=>"AutoTrain enabled?,bool|0",
			"levellimit"=>"Maximum level that can be gained(this is just for those that have modified thier game to have more levels otherwise leave it at its default),int|15"
			),
			/*
		"prefs"=>array(
		  "flawlessfights"=>"Flawless Fights today:,int|0",
    ),*/
	);
	return $info;
}
function forestprefs_install(){
    //module_addhook("newday-runonce"); 
    module_addhook("newday"); 
    module_addhook("creatureencounter");
    module_addhook("village");
    module_addhook("battle-victory");
    return true;
}
function forestprefs_uninstall(){
	return true;
}
function forestprefs_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "village":
	  if(legacy_get_module_setting("autotrain")){legacy_blocknav("train.php");}
	break;
	case "newday":
	  $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(legacy_num(legacy_get_module_setting("addturns")));
	/*
	case "newday-runonce":
	  set_module_pref("flawlessfights",0);
  break;
  */
  break;
  case "creatureencounter":
      $prot=legacy_get_module_setting("prot");
      if($session['user']['dragonkills']>0){$prot=0;}
      if(!$prot){
      $args['creaturegold']   =round(legacy_num($args['creaturegold'])*legacy_num(legacy_get_module_setting("goldmult")));
			$args['creatureexp']    =round(legacy_num($args['creatureexp'])*legacy_num(legacy_get_module_setting("expmult")));
      $args['creaturehealth'] =round(legacy_num($args['creaturehealth'])*legacy_num(legacy_get_module_setting("creaturehp")));
			$args['creatureattack'] =round(legacy_num($args['creatureattack'])*legacy_num(legacy_get_module_setting("creatureatk")));
			$args['creaturedefense']=round(legacy_num($args['creaturedefense'])*legacy_num(legacy_get_module_setting("creaturedef")));
			$args['creaturehealth'] = legacy_num($args['creaturehealth']) + legacy_num(round(legacy_num(legacy_get_module_setting("hpmod")) *legacy_num($session['user']['maxhitpoints'])));
      $args['creatureattack'] = legacy_num($args['creatureattack']) + legacy_num(round(legacy_num(legacy_get_module_setting("atkmod"))*legacy_num($session['user']['attack'])));
      $args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num(round(legacy_num(legacy_get_module_setting("defmod"))*legacy_num($session['user']['defense'])));
      }else{
      $args['creaturehealth'] =round(legacy_num($args['creaturehealth'])*.5);
			$args['creatureattack'] =round(legacy_num($args['creatureattack'])*.7);
			$args['creaturedefense']=round(legacy_num($args['creaturedefense'])*.7);
      }
  break;
  case "battle-victory":
    $level = $session['user']['level'];
    if(legacy_get_module_setting("autotrain")&&legacy_get_module_setting("levellimit")>$level){
    require_once("lib/increment_specialty.php");
    require_once("lib/experience.php");
	  $dks = $session['user']['dragonkills'];
    $reqexp=exp_for_next_level($level,$dks);
    if(legacy_num($session['user']['experience'])+legacy_num($args['creatureexp'])>=$reqexp){
      $session['user']['level']++;
      $session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num(10);
			$session['user']['soulpoints']= legacy_num($session['user']['soulpoints']) + legacy_num(5);
			$session['user']['attack']++;
			$session['user']['defense']++;
			output("`#You advance to level `^%s`#!`n",$session['user']['level']);
			output("Your maximum hitpoints are now `^%s`#!`n",$session['user']['maxhitpoints']);
			output("You gain an attack point!`n");
			output("You gain a defense point!`n");
			modulehook("training-victory");
			increment_specialty("`^");
    }
    }
  break;
  }
  return $args;
}

?>
