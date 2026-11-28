<?php
function ruinworld2_pterirocks(){
	global $session;
	$id = httpget('id');
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`#`c`bPterodactyl Cliff`c`b`n`3");
	if ($id>=5){
		output("You can't find anymore rocks to throw.");
	}else{
		$allprefs['pterothrow']=1;
		$id=$allprefs['pterothrow'];
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		legacy_addnav("Throw More Rocks","runmodule.php?module=ruinworld2&op=pterirocks&id=$id");
		output("You grab a rock and throw it as high as you can!`n`nThe rock goes");
		$rand=1;
		if ($session['user']['attack']>10) $rand++;
		if ($session['user']['attack']>15) $rand++;
		if ($session['user']['attack']>20) $rand++;
		if ($session['user']['attack']>25) $rand++;
		$upper=20;
		if ($allprefs['pterocliffg']==1) $upper=18;
		switch(e_rand($rand,$upper)){
			case 1: case 2: case 3: case 4: case 5:	case 6: case 7:
				output("up and rapidly comes down! (You know... Newton's First Law of Motion...)`n`n");
				$rand=1;
				if ($session['user']['defense']>10) $rand++;
				if ($session['user']['defense']>15) $rand++;
				if ($session['user']['defense']>20) $rand++;
				if ($session['user']['defense']>25) $rand++;
				switch(e_rand($rand,10)){
					case 1: case 2: case 3: case 4: case 5:
						output("And hits you on the head. You lose");
						if ($session['user']['hitpoints']<=50) {
							output("`\$all of your hitpoints except 1`3.");
							$session['user']['hitpoints']=1;
						}else{
							output("`\$50 hitpoints`3.");
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(50);
						}
					break;
					case 6: case 7: case 8:
						output("And hits you on the shoulder. You lose");
						if ($session['user']['hitpoints']<=20) {
							output("`\$all of your hitpoints except 1`3.");
							$session['user']['hitpoints']=1;
						}else{
							output("`\$20 hitpoints`3.");
							$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(20);
						}
					break;
					case 9: case 10:
						output("And hits you on the toe.");
						if ($session['user']['hitpoints']<=1) output("Luckily, it doesn't hurt you.");
						else{
							output("You lose `\$one hitpoint`3.");
							$session['user']['hitpoints']--;
						}
					break;
				}
			break;
			case 8: case 9: case 10: case 11: case 12: case 13: case 14: 
				output("up and up!!!");
				output("`n`nThen the rock starts to come down and down and down!");
				output("You move away just in time to avoid getting hit by the rock.");
			break;
			case 15: case 16:
				output("up and up and up!!");
				output("`n`nIt dislodges the carcass of a dead bird.  The bones fall to the ground next ot you.");
			break;
			case 17: case 18:
				output("up and up and up!");
				output("`n`nIt hits the nest and disldoges a stick... the stick falls down and lands next to you.");
				output("`n`nYou smell the stick and realize there's tar on it.");
				if ($allprefs['haslight']==0){
					$allprefs['haslight']=1;
					legacy_set_module_pref('allprefs',serialize($allprefs));
					output("After thinking it through for a moment, you realize that this could make a great torch.`n`n");
				}else{
					output("You probably have no use for the stick.`n`n");
				}
			break;
			case 19:
				output("up and up and up and up!!!");
				output("`n`nIt hits the nest and dislodges a bag! You hold out your hand to catch it...");
				output("`n`nYou've found `^55 gold pieces!");
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(55);
				$allprefs['pterocliffg']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
			break;
			case 20:
				output("up and up and up and up!!!");
				output("`n`nIt hits the nest and dislodges something shiny! You hold out your hand to catch it...");
				output("`n`nYou catch a `%gem`3!");
				$session['user']['gems']++;
				$allprefs['pterocliffg']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
			break;		
		}
	}
	legacy_addnav("Climb the Cliff","runmodule.php?module=ruinworld2&op=ptericliff");
	legacy_addnav("Leave","runmodule.php?module=ruinworld2&op=pteriretreat");
}
?>