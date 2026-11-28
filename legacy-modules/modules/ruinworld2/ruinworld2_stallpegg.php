<?php
function ruinworld2_stallpegg(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bFood Stall`c`b`n`3");
	if ($session['user']['gems']>0){
		$allprefs['buyfood']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));	
		$session['user']['gems']--;
		switch(e_rand(1,6)){
			case 1:
			case 2:
				output("You enjoy the egg and feel invigorated.`n`nYou `@gain 2 forest fights`3!");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
			break;
			case 3:
				output("You find the egg electrifies you!`n`nYou `@gain 3 forest fights`3!");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
			break;
			case 4:
				if ($session['user']['turns']<=0) output("Yup, it tastes like chicken egg.  You don't find too much more interesting about it.");
				else{
					output("Ewww! It tastes horrible! You `4spend a turn`3 spitting it out!");
					$session['user']['turns']--;
				}
			break;
			case 5:
				output("Yup, it tastes like chicken egg.  You don't find too much more interesting about it.");
			break;
			case 6;
				output("You start choking on the egg.  It's horrible!! You look at the girl who gave you the egg and she seems apologetic.");
				output("`n`nShe gives you back your `%gem`3 and gives you an `%extra one`3 for your troubles!");
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(2);
			break;
		}
	}else output("It seems like you're a little short on gems.  Perhaps if you can find one you can come back for some food.");	
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
?>