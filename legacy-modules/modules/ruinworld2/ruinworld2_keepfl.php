<?php
function ruinworld2_keepfl(){
	global $session;
	output("`#`c`bFlowers`c`b`n`3");
	output("How can you pass up the opportunity of keeping this amazing flower?`n`n");
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
	switch(e_rand(1,6)){
		case 1:
			output("The flower makes you feel stronger!");
			apply_buff('dinoflower',array(
				"name"=>"`5Exotic Flower",
				"rounds"=>15,
				"wearoff"=>"Your pretty flower dies.",
				"atkmod"=>1.3,
				"defmod"=>1.4,
				"roundmsg"=>"`4You sniff your flower and gather strength from it.",
			));
		break;
		case 2:
			output("The flower looks up at you and smiles.`n`n");
			output("`@'I think I can help you!'");
			output("`n`n`3Not only did you find a talking flower, but you found one that will fight by your side!");
			apply_buff('dinoflower',array(
				"name"=>"`5Exotic Flower",
				"rounds"=>10,
				"wearoff"=>"Your pretty flower dies.",
				"minioncount"=>1,
				"minbadguydamage"=>1,
				"maxbadguydamage"=>legacy_num($session['user']['level'])+3,
				"effectmsg"=>"`5Your opponent takes `^{damage} `5damage from the flower!`0",
				"startmsg"=>"`4Your flower starts fighting by your side!",
			));
		break;
		case 3:
			output("You pick the flower and start sneezing. Oh no! You're allergic to it!");
			apply_buff('dinoflower',array(
				"name"=>"`5Flower Allergy",
				"rounds"=>25,
				"wearoff"=>"Your sneezing finally stops.",
				"atkmod"=>.97,
				"defmod"=>.96,
				"roundmsg"=>"`4You sneeze in the middle of the fight and lose some of your concentration.",
				"startmsg"=>"`4You're allergic to the flower!",
			));
		break;
		case 4:
			output("As soon as you try to pick it, it slaps your hand!! It causes you to lose");
			if ($session['user']['hitpoints']<=20) {
				output("`\$all of your hitpoints except 1`3.");
				$session['user']['hitpoints']=1;
			}else{
				output("`\$20 hitpoints`3.");
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num(20);
			}
			output("`n`nThese are some tough flowers!");
		break;
		case 5:
			output("You take the flower and eventually sell it for `^200 gold`3!");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(200);
		break;
		case 6:
			output("You put the flower in your hair.");
			if ($session['user']['sex']==0){
				require_once("lib/titles.php");
				require_once("lib/names.php");
				$newtitle = "`%Pretty`^Boy`0";
				$newname = change_player_title($newtitle);
				$session['user']['title'] = $newtitle;
				$session['user']['name'] = $newname;
				output("You really look like a `%Pretty `^Boy`3!!`n`n");
			}
			output("Your `&charm`3 increases by `&2`3!");
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(2);
		break;
	}
}
?>