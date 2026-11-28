<?php

/* 
 * Originally created for RPG Forums Online's version of LotGD - http://rpgforumsonline.game-host.org/lotgd/
 *
 * Upon finding the vial, there are various options:
 * Quaff it - randomly (a) loose HP or (b) gain HP
 * Pick it up - depending upon DKs, either (a) gain some charm points or (b) no effect
 * Kick it away - randomly either (a) loose a forest fight, (b) no effect, (c) find gold and loose one charm point or (d) find gem
 * Examine it - (a) if Dwarf, you gain 20 HP
 *		    (b) if Elf, you loose a charm point
 *              (c) if Human, randomly either (c1) gain 100 experience or (c2) no effect, otherwise 
 *		    (d) If Troll, randomly either (d1) gain one forest fight or (d2) gain two forest fights or (d3) gain two forest fights and loose one charm point
 *              (e) no effect
 * Leave it alone - no effect
 */

/*
 * Based on the original ideas of R4000, Sichae and Ville Valtokari.
 */

function findvial_getmoduleinfo(){
	$info = array(
		"name"=>"Find Vial",
		"version"=>"1.4",
		"author"=>"Ozental Gimwald, Enhanced by `%K`!alisiin",
		"category"=>"Forest Specials",
		"download"=>"http://rpgforumsonline.game-host.org/lotgd/ozental_mods/findvial.zip",
	);
	return $info;
}

function findvial_install(){
	module_addeventhook("travel", "return 100;");
	module_addeventhook("forest", "return 100;");
	return true;
}

function findvial_uninstall(){
	return true;
}

function findvial_dohook($hookname,$args){
	return $args;
}

function findvial_runevent($type,$link)
{
	global $session;
	$from = $link;
	$op = httpget('op');
	$session['user']['specialinc'] = "module:findvial";
	if ($op=="")
		{
		output("`2From the corner of your eye, you see a glowing bottle by the side of the road.`n`n");
		output("What will you do now?`0");
		legacy_addnav("Quaff it",$from."op=quaff");
		legacy_addnav("Pick it up",$from."op=pickup");
		legacy_addnav("Kick it away",$from."op=kick");
		legacy_addnav("Examine it further",$from."op=examine");
		legacy_addnav("Leave it alone",$from."op=leave");
		}

	elseif ($op=="quaff")
		{
		$rand = e_rand(1,18);
		switch ($rand)
			{
			case 1:
				output("`4You uncork the vial and quaff the potion.`n");
				output("You become a little light headed and fall to the ground.`n`n");
				output("Before you have a chance to reach the Healers Hut, the potion begins to burn your throat.`n");
				output("You lose some hitpoints!`n`n`0");
				$hp = $session['user']['hitpoints'];
				$hp = round(legacy_num($hp)*0.50, 0);
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hp);
				if ($session['user']['hitpoints'] < 0)
					$session['user']['hitpoints'] = 1;
				$session['user']['specialinc'] = "";
				break;

			case 2:
				output("`4You uncork the vial and quaff the potion.`n");
				output("A strange sensation fills your body.`n`n");
				output("You feel as if you have grown a few inches taller and your muscles appear a little bigger.`n");
				output("You gained some hitpoints!`n`n`0");
				$hp = $session['user']['hitpoints'];
				$hp = round(legacy_num($hp)*0.40, 0);
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($hp);
				$session['user']['specialinc'] = "";
				break;
			case 3:
				output("`4You uncork the vial and quaff the potion.`n");
				output("A burning sensation fills your body.`n`n");
				output("You feel your muscles bulge as you gain strength!`n");
				output("You gained 1 Attack Point!`n`n`0");
				$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(1);
				break;
			case 4:
				output("`4You uncork the vial and quaff the potion.`n");
				output("The potion is cold going down, and you begin to feel sick and dizzy.`n`n");
				output("You begin to feel very lethargic and weak.`n");
				output("You lost 1 Attack Point!`n`n`0");
				$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num(1);
				break;			
			case 5:
				output("`4You uncork the vial and quaff the potion.`n");
				output("A warm sensation fills your body.`n`n");
				output("You feel your body grow lighter, and feel much quicker on your feet!`n");
				output("You gained 1 Defense Point!`n`n`0");
				$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(1);
				break;
			case 6:
				output("`4You uncork the vial and quaff the potion.`n");
				output("A strange sensation fills your body.`n`n");
				output("You feel as if your body has become heavier and more clumsy.`n");
				output("You lost 1 Defense Point!`n`n`0");
		    $session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num(1);
				break;
			case 7:
				output("`4You uncork the vial and quaff the potion.`n");
				output("The potion is warm and bubbly.`n`n");
				output("You're are amazed as you realize this is a Love Potion!`n");
				output("You gained 2 Charm Points!`n`n`0");
        $session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);
				break;
			case 8:
				output("`4You uncork the vial and quaff the potion.`n");
				output("You nearly choke on the horrible taste of this potion - it tastes like rotten eggs!!`n`n");
				output("You feel sick to your stomach and need to make a trip into the bushes.`n");
				output("You lost 2 Charm Points.`n`n`0");
				$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
				break;
			case 9:
				output("`4You uncork the vial and quaff the potion.`n");
				output("The potion tastes a little spicy...`n`n");
				output("You feel much more awake and alert!`n");
				output("You gained 2 Forest Fights!`n`n`0");
				$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
				break;
			case 10:
				output("`4You uncork the vial and quaff the potion.`n");
				output("The potion is warm and a little salty...`n`n");
				output("You feel suddenly very tired, and feel yourself collapse to the ground!`n");
				output("When you wake, you notice the sun has moved in the sky, and realize that you have lost time equivalent to 2 Forest Fights.");
				$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(2);
				break;
			case 11:
			output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion inside is incredibly sweet, and, as you drink, you begin to feel revitalized!");
			apply_buff('buffname',array(
			"name"=>"`2Herbal Lift",
			"rounds"=>20,
			"wearoff"=>"The taste of the mysterious potion has faded",
			"regen"=>10,
			"effectmsg"=>"`#You feel revitalized as the sweet taste of the potion replenishes some of your life force!",
			"effectnodmg"=>"",
			"schema"=>"module-findvial",
			)
		);
			break;
			case 12:
			output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion has a bitter taste and you nearly spit it out.  You begin to tingle all over your body.");
			apply_buff('buffname',array(
			"name"=>"`&Reflection",
			"rounds"=>20,
			"wearoff"=>"The tingling sensation in your body has faded",
			"defmod"=>1.25,
			"damageshield"=>1.0,
			"effectmsg"=>"`%You feel a shock course through your body as the aura surrounding you deflects {damage} damage back to {badguy}!",
			"effectnodmg"=>"",
			"schema"=>"module-findvial",
			)
		);
		  break;
			case 13:
			output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion burns as it goes down, you cough and nearly choke on it.  You feel a fire in your belly.");
			apply_buff('buffname',array(
			"name"=>"`QBerzerk",
			"rounds"=>20,
			"wearoff"=>"The burning in your belly has faded",
			"atkmod"=>1.25,
			"roundmsg"=>"`\$The burning in your belly causes you to fight harder!",
			"schema"=>"module-findvial",
			)
		);
			break;
			case 14:
			output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion is gelatinous and slimy!  You're almost positive there is something ALIVE inside it!  Sickened, you feel nauseous!");
			apply_buff('buffnausea',array(
			"name"=>"`GNausea",
			"rounds"=>20,
			"wearoff"=>"The nausea has faded, you regain your strength.",
			"atkmod"=>0.8,
			"roundmsg"=>"`4The nauseous feeling in your gut causes you to not be able to fight as hard!",
			"schema"=>"module-findvial",
			)
		);
			break;
			case 15:
      output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion is icy cold!  A shock wave goes through your body!  You feel invincible!  Your reflexes have been quickened by the potion!");
			apply_buff('buffname',array(
			"name"=>"`^Rapid Reflexes",
			"rounds"=>20,
			"wearoff"=>"The feeling of invincibility fades.",
			"defmod"=>1.25,
			"roundmsg"=>"`QYour lightning reflexes help minimize the damage {badguy} can do to you!",
			"schema"=>"module-findvial",
			)
		);
			break;
			case 16:
			output("`4You uncork the vial and quaff the potion.`n");
			output ("The potion has almost no taste.  Your body begins to feel heavy, you become tired and yawn!  You feel woozy and weak");
			apply_buff('buffleth',array(
			"name"=>"`)Lethargy",
			"rounds"=>20,
			"wearoff"=>"The wooziness fades, and you regain your strength.",
			"defmod"=>0.8,
			"roundmsg"=>"`)Your lethargy causes your reflexes to slow down. {badguy} seems to be hitting you harder!",
			"schema"=>"module-findvial",
			)
		);
			break;	
                        case 17:
                        output("`4You uncork the vial and quaff the contents.`n");
                        output("`4The potion has a rather flat taste to it.  Gagging, you realize it is a STOOPID POTION, and try to spit it out, but it's too late for that!!`n`n");
                        $exploss = round(legacy_num($session ['user']['experience'])*.035);
                        $session['user']['experience'] = legacy_num($session['user']['experience']) - legacy_num($exploss);
                        output("You lost %s experience points!!",$exploss);
                        break;
                        case 18:
                        output("`4You uncork the vial and quaff the contents.`n");
                        output("`4The potion has a minty flavor to it.  You savor the taste, realizing it is an intelligence potion.  You begin to understand things that once mystified you.`n`n");
                        $expgain = round(legacy_num($session ['user']['experience'])*.035); 
                        $session['user']['experience'] = legacy_num($session['user']['experience']) + legacy_num($expgain);     
                        output("You gained %s experience points!!",$expgain);  
                        break;                                      
			}
		}

	elseif ($op=="pickup")
		{
		output("`2You poddle over to the side of the road and look around to see if anyone is watching.`n");
		output("`2Seeing no one nearby, you reach down and pick it up.`n");
		output("`2After picking it up, you give it a quick shake and then remove the cork from top of the bottle.`n");
		output("`2You take a sniff of the potion inside, which you decide smells a little like honey.`n");
		output("`2You feel the urge to quaff it, so without hesitation, you do so.`n`n`0");
				
		$dk = $session['user']['dragonkills'];
		if ($dk == 0) $dk = 1;
		$dkchance = max(5,(ceil(legacy_num($dk) / 5)));
		if (e_rand(0,$dkchance) <= 1)
			{
			output("`^The potion has a deeply soothing effect. You feel charmed!`0");
			/* Add 2 to charm */
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);			
			$session['user']['specialinc'] = "";
			}
		else
			{
			output("`^The potion appears to have no effect on you.`0");
			$session['user']['specialinc'] = "";
			}
		}

	elseif ($op=="kick")
		{
		$rand = e_rand(1,6);
		switch ($rand)
			{
			case 1: case 2: case 3:
				output("`2You kick the bottle away and it breaks into a thousand pieces.`n`n");
				output("In a flash of light a fairy appears, picks up the broken glass and snarls at you.`n`n");
				output("The hateful look makes you feel ashamed.`n`n");
				output("`^You lose one forest fight for littering.`n`n`0");
				if ($session['user']['turns']>0) $session['user']['turns']--;
				$session['user']['specialinc']="";
				break;

			case 4:
				output("`2You kick the bottle away and it bounces along the ground.`n`n");
				output("For some reason, the glass does not shatter.`n`n");
				output("`^Perhaps you should have picked up the vial after all.`n`n`0");
				$session['user']['specialinc']="";
				break;

			case 5:
				$gold = e_rand(legacy_num($session['user']['level'])*10, legacy_num($session['user']['level'])*40);
				output("`2You kick the bottle away and it breaks into a thousand pieces, making it unusable.`n`n");
				output("`^Luckily, below the vial was a small pile gold coins.`n`n");
				output("`^Upon closer examination, you count that there are %s gold coins!`n`n", $gold);
				$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold);
				debuglog("Found $gold gold in the findvial module");
				output("`^However, for bad karma in breaking the vial, you lose one forest fight.`n`n`0");
				if ($session['user']['turns']>0) $session['user']['turns']--;
				$session['user']['specialinc']="";
				break;

			case 6:
				output("`2You kick the bottle away and it breaks into a thousand pieces, making it unusable.`n`n");
				output("`^Luckily, below the vial was a gem, which you promptly pick up.`n`n");
				$session['user']['gems']++;
				break;
			}
		}

	elseif ($op=="examine")
		{
		if ($session['user']['race']== 'Dwarf')
			{
			output("`2You pick up the vial and examine it closely.");
			output("`2There are some strange markings on the side of the vial.`n`n`0");
			output("`2Luckily for you, the markings appear to be dwarven, and being a Dwarf yourself, you understand their meaning.`0");
			output("`2As a result, you realise that this is a health potion and you quaff the potion.`n`n`0");
			output("You gained 20 hitpoints!`n`n`0");
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(20);
			$session['user']['specialinc'] = "";
			}
		elseif ($session['user']['race']== 'Elf')
			{
			output("`2You pick up the vial and examine it closely.");
			output("`2There are some strange symbols on the side of the vial, which appear to be an ancient form of dwarven.`n`n`0");
			output("`2Unluckily for you, as you are an Elf and very non-Dwarf like, you do not understand the meaning of the symbols.`0");
			output("`2As a result, you are aggrevated by your lack of knowledge.`n`n`0");
			output("You loose one charm point!`n`n`0");
			$session['user']['charm']--;
			if ($session['user']['charm'] < 0)
				$session['user']['charm'] = 0;
			$session['user']['specialinc'] = "";
			}
		elseif ($session['user']['race']== 'Human')
			{
			output("`2You pick up the vial and examine it closely.");
			output("`2There are some strange symbols on the side of the vial, which appear to be an ancient form of dwarven.`n`n`0");
			output("`2Being human, you do not understand the meaning of the symbols.`n`n`0");

			$rand = e_rand(1,2);
			switch ($rand)
				{
				case 1:
					output("`2As a result, you are glad you did not quaff the potion.`n`n`0");
					output("You gain 100 experience points!`n`n`0");
					$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num(100);
					$session['user']['specialinc']="";
					break;
				case 2:
					output("`2As a result, you place the vial back onto the ground and prepare to continue your journey.`n`n`0");
					$session['user']['specialinc']="";
					break;
				}
			}
		elseif ($session['user']['race']== 'Troll')
			{
			output("`2You pick up the vial and examine it closely.");
			output("`2There are some strange symbols on the side of the vial, which appear to be an ancient form of dwarven.`n`n`0");
			output("`2Being a troll, you do not really understand the meaning of the symbols.`0");
			output("`2However, being a somewhat dense troll, you uncork the vial and quaff the potion.`n`n`0");

			$rand = e_rand(1,3);
			switch ($rand)
				{
				case 1:
					output("`2Luckily for you, the potion was blessed by the Old Ones.`n`n`0");
					output("You gain one forest fight!`n`n`0");
					$session['user']['turns']++;
					$session['user']['specialinc']="";
					break;
				case 2:
					output("`2Luckily for you, the potion was blessed by the Gods.`n`n`0");
					output("You gain two forest fights!`n`n`0");
					/* Add 2 to turns */
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					$session['user']['specialinc']="";
					break;
				case 3:
					output("`2Luckily for you, the potion was blessed by the greatest of the Gods.`n`n`0");
					output("You gain two forest fights!`n`n`0");
					output("`2But Gods can always be spiteful too and with their blessing, they added a curse.`n`n`0");
					output("You loose one charm point!`n`n`0");
					/* Add 2 to turns */
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					$session['user']['charm']--;
						if ($session['user']['charm'] < 0)
						$session['user']['charm'] = 0;
					$session['user']['specialinc']="";
					break;
				}
			}
		else
			{
			output("`2You pick up the vial and examine it closely.");
			output("`2There are some strange markings on the side of the vial but you do not understand their meaning.`0");
			output("`2As a result, you place the vial back onto the ground where you found it and prepare to continue your journey.`n`n`0");
			$session['user']['specialinc'] = "";
			}
		}

	elseif ($op=="leave")
		{
		output("`2You decide to leave the vial where it is and continue on your way.`0");
		$session['user']['specialinc'] = "";
		}
}

function findpotion_run(){
}
?>
