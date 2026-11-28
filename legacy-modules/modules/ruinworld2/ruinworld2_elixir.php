<?php
function ruinworld2_elixir(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bShaman Healer`c`b`n`3");
	if ($session['user']['gems']>0){
		$allprefs['buyelixir']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$session['user']['gems']--;
		switch(e_rand(1,6)){
			case 1: case 2:
				if ($session['user']['hitpoints']<$session['user']['maxhitpoints']){
					$session['user']['hitpoints']=$session['user']['maxhitpoints'];
					output("You drink the elixir and it `@heals you back to full`3!");
				}else output("You drink the elixir but nothing happens.");
			break;
			case 3:
				if (legacy_get_module_setting("permhp")==1){
					$session['user']['maxhitpoints']++;
					$session['user']['hitpoints']=$session['user']['maxhitpoints'];
					output("You drink the elixir and you `@gain on permanent hitpoint`3 and it `@heals you back to full`3!");
				}else output("You drink the elixir but nothing happens.");
			break;
			case 4:
				if ($session['user']['hitpoints']>1){
					$session['user']['hitpoints']=1;
					output("You drink the elixir. Something goes wrong and you `\$lose all your hitpoints except 1`3!");
				}else output("You drink the elixir but nothing happens.");
			break;
			case 5:
				if ($session['user']['hitpoints']<(legacy_num($session['user']['maxhitpoints'])*1.5)){
					$session['user']['hitpoints']=round(legacy_num($session['user']['maxhitpoints'])*1.5);
					output("You drink the elixir and you feel invigorated`3!");
				}else output("You drink the elixir but nothing happens.");
			break;
			case 6;
				if ($session['user']['level']<5) $heal=5;
				else $heal=$session['user']['level'];
				apply_buff('exlixir',array(
					"startmsg"=>"`n`3The Healing Elixir makes you feel better!",
					"name"=>"`3Healing Elixir",
					"rounds"=>10,
					"regen"=>$heal,
					"effectmsg"=>"`!You heal for ".$heal." hitpoints!",
				));
				output("You drink the elixir and feel a strength flow through you.  You know that in your next encounter the elixir will help you in your battle.");
			break;
		}
	}else output("It seems like you're a little short on gems.  Perhaps if you can find one you can come back for an elixir.");	
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
?>