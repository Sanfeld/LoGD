<?php
require_once("lib/villagenav.php");
///require_once("lib/buffs.php");///this may be needed later if I decide to have Felix affect this
require_once("modules/lib/itemhandler.php");
function tardis_getmoduleinfo(){
	$info = array(
		"name"=>"The Tardis",
		"version"=>"1.0",
		"author"=>"`%K`1alisiin",
		"category"=>"Not Releasable",
		"download"=>"Unreleased",
		"settings"=>array(
			"The Tardis Settings,title",
			"id" => "ID of Tardis Token item,int|74",
			"costs" =>"How many Tardis Tokens does The Tardis cost?,int|1",
			"factor"=>"Factor by how much per DK,int|1",
			"villagepercent"=>"How often will The Tardis appear in the village square?,range,0,100,1|20",
		),
		"prefs"=>array(
			"xloss"=>"How many EXP points did player lose?,int|0",
			),
	);
	return $info;
}
function tardis_install(){
	module_addhook("village");
	module_addhook("village-desc");
	return true;
}
function tardis_uninstall(){
	return true;
}
function tardis_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "village-desc":
		if (e_rand(1, 100) <= legacy_get_module_setting("villagepercent")) {
			$args['showtardis'] = 1;
		}
	case "village":
		if (!array_key_exists("showtardis",$args)) $args['showtardis'] = false;
		if ($args['showtardis']) {
			$factor = legacy_get_module_setting("factor");
			output("`n`QA strange-looking booth has appeared in the town square!`@");
			output("<a href=\"runmodule.php?module=tardis&op=examine\">[check it out]`n</a>",true);
legacy_addnav("", "runmodule.php?module=tardis&op=examine");
			}
		break;
	}
	return $args;
}
function tardis_run(){
	global $session;
	$op = httpget('op');
	$factor = legacy_get_module_setting("factor");
	$kills = ($session['user']['dragonkills']);
	$luck = e_rand(-20,20);
	$cost = ((legacy_num($factor) * legacy_num($kills)) + legacy_num($luck));
		if ($cost < 6){
			$cost = 6;
			}else{}
		if ($cost > 52){
			$cost = 52;
			}else{}
	page_header("Mysterious Booth");
		switch ($op)
	{
		case "examine": 
			output("`QYou approach the booth, which appears to be made of glass, looks like a cubicle about 7 feet tall, three feet wide, and three feet deep, with a sliding door in front.`n`n As you get closer, a green laser light pierces out of the box, and runs down the length of your body from head to toe....you don't feel any pain, and breathe a sigh of relief when you realize you have just been scanned.`n`n");
			output("As the scanning beam fades, a screen lights up on the outside of the booth, and a drawer opens just below the screen.`n`n");
	    	output("The screen reads: Please deposit %s gems to use the Tardis, or insert Tardis Token in slot.`n`n",$cost);		
		 	   if ($session['user']['gems'] >= $cost)
				{
				legacy_addnav(array("Insert %s Gems", $cost), "runmodule.php?module=tardis&op=gems");
				} else if ($session['user']['gems'] < $cost)
				        { output("You do not have enough gems.`n");
				        }
			$id = legacy_get_module_setting("id");  
			$inv = get_inventory_item((int)$id);
			$costs = legacy_get_module_setting("costs");  
			$tokens = $inv['quantity'];			
				if ($tokens >= $costs)
				{
				legacy_addnav(array("Insert Token"), "runmodule.php?module=tardis&op=token");
				} else 
				      {output("You currently do not have any Tardis Tokens.`n");///leave this since the setting will be 1 Token - otherwise it would be "do not have enough tokens."
				      }
				legacy_addnav(array("Forget It"), "runmodule.php?module=tardis&op=leave");
		break;	
		case "gems":
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
				output("`QYou deposit your gems in the drawer, which closes automatically, and the sliding door on the front opens.`n`n");
				output("A voice says 'Enter, please' so you do just that, and the door closes.`n");
				legacy_addnav(array("Activate The Tardis"), "runmodule.php?module=tardis&op=ride");
				break;
		case "token":
		$id = legacy_get_module_setting("id");
		$costs = legacy_get_module_setting("costs");
		remove_item((int)$id, (int)$costs);
		output("`QYou deposit your token in the slot, and the gem drawer closes automatically, and the sliding door on the front opens.`n`n");
		output("A voice says 'Enter, please' so you do just that, and the door closes.`n");
		legacy_addnav(array("Activate The Tardis"), "runmodule.php?module=tardis&op=ride");
		break;
		case "leave":
		output("`QYou decide not to trust this strange device...`n`n  As you turn away, you see a faint shimmer, and, when you turn back, the mysterious cubicle is no longer there!!`n`n");
		output("Shaking your head in puzzlement, you decide to just go about your business and forget about the mysterious cubicle.`n");
		villagenav();
		break;
		case "ride":
		output("`QThe voice says, 'Hang on tight, it gets bumpy from here!!'`n`n`n");
		output("The next thing you know, the town around you has disappeared, and The Tardis is surrounded by a mysterious mist...`n`n");
		output("The Tardis is shaking and bumping terrifically, and you hang on for dear life to the strap hanging down from the ceiling...`n`n");
		if(e_rand(1,100) == 1){
				output("`c`b`\$ OH NO!`b`c`n`n`n");
				output("Suddenly the mysterious mist surrounding The Tardis disappears, replaced by blackness, and you realize you are in danger...");
				$wak = get_inventory_item((int)75);
				if($wak < 1) {
					$session['user']['alive']=false;
					$session['user']['hitpoints']=0;
					output("When the darkness lifts, you are no longer in The Tardis.  Confused for a moment, you look around and see yourself surrounded by all manner of travelers and adventurers who have met their end, in many different ways.`n`n  You despair as you realize you had been sucked into a wormhole and phased out of existence!`n`n");
					output("`^Your spirit has been ripped from your body!`n");
					$session['user']['gold'] = 0;
					if (legacy_get_module_pref("alignment","alignment")<legacy_get_module_setting("saintalign","alignment")){
						output("`^You find yourself in Helheim!`n");					
						legacy_addnav("Daily News","news.php");
						} else if (legacy_get_module_pref("alignment","alignment")>=legacy_get_module_setting("goodalign","alignment")){
									output("`^You find yourself in Valhalla!`n");					
									legacy_addnav("Dsily News","news.php");
									}
				} else if($wak > 0){
						output("`QThe voice yells out, 'Hang on tight, we're going in!!'...`n`nThen, all of a sudden, you feel the Tardis give a sharp jolt, and the blackness clears, and is replaced by the mysterious mist.`n`n'That was a close one', says the voice.  You realize that the jolty you felt was your Wormhole Assistance Kit deploying, and that you narrowly escaped being sucked into a wormhole!!`n`n");
						remove_item(75);
						$exploss = round(legacy_num($session['user']['experience'])*0.10);
						legacy_set_module_pref("xloss",$exploss);
						$session['user']['experience'] = legacy_num($session['user']['experience']) - legacy_num($exploss);
						legacy_addnav(array("Continue"), "runmodule.php?module=tardis&op=success");
				}	
				}else {
						$exploss = round(legacy_num($session['user']['experience'])*0.03);
						legacy_set_module_pref("xloss",$exploss);
						$session['user']['experience'] = legacy_num($session['user']['experience']) - legacy_num($exploss);
						legacy_addnav(array("Continue"), "runmodule.php?module=tardis&op=success");
				}
		break;
		case "success":	
		$exloss=legacy_get_module_pref("xloss");
		output("`@Success!!  You have arrived in a new day!!`n`n");
		output("`@The ride WAS, however, a harrowing experience, and it has cost you %s Experience Points!",$exloss);
		$session['user']['lasthit'] = "0000-00-00 00:00";
		$session['user']['restorepage'] = "village.php";
		legacy_addnav("Step Into New Day", "village.php");
		$session['user']['specialinc'] = "";///unsure if this line is actually needed but it doesn't hurt...
		break;				
		}
	page_footer();
	}
?>