<?php

function madmonk_getmoduleinfo(){
	$info = array(
			"name"=>"The Mad Monk",
			"author"=>"ges",
			"version"=>"1.0",
			"category"=>"Forest Specials",
			"download"=>"http://dragonprime.net/users/ges/madmonk.zip",
			"settings"=>array(
					"Mad Monk's Scrolls Settings,title",
					"aug"=>"Allow users to receive knowledge outside their specialty,bool|1",
					"rdm"=>"Is each scroll in a bundle for the same specialty,bool|1",
					"mxs"=>"Maximum number of scrolls to find,int|3",
					"atk"=>"Multiplier of attacker's attack to get Creature Attack,floatrange,0,2,.02|1.3",
					"def"=>"Multiplier of attacker's defense to get Creature Defense,floatrange,0,2,.02|1.3",
					"hp"=>"Multiplier of attacker's max HP to get Creature Hitpoints,floatrange,0,2,.02|1.2",
					), 
		);
	return $info;
}
function madmonk_install(){
	module_addeventhook("forest","return 100;");
	return true;
	}
function madmonk_uninstall(){
	return true;
}

function madmonk_runevent($type){
	global $session;
	require_once("lib/increment_specialty.php");
	$op = "";
	$op = httpget('op');

	$atk = legacy_get_module_setting("atk");
	$def = legacy_get_module_setting("def");
	$hp = legacy_get_module_setting("hp");
	$aug = legacy_get_module_setting("aug");
	$mxs = legacy_get_module_setting("mxs");
	$rdm = legacy_get_module_setting("rdm");

	$session['user']['specialinc'] = "module:madmonk";
		if ($op == "" || $op == "search")
			{
			output("`) You come across a small stone tower, cracked and aged. The oak door is weathered and hanging off its hinges.");
			output(" `n`n Curious, you enter and find a elderly, but obviously powerful figure in a simple brown robe, doing something with some items in a small brown chest.");
			output(" `n`nHe appears to be muttering to himself in a strange language, and seems oblivious to your presence..");
			output(" `n`nDo you want to approach him, or withdraw?");
			legacy_addnav("The old tower");
			legacy_addnav("Approach","forest.php?op=approach");
			legacy_addnav("Leave","forest.php?op=withdraw");
			$battle = false;

			}
		elseif ($op == "approach")
			{
			output("The monk hears you appoach and whirls around, with madness in his eyes!`n");
			$badguy = array(
				"creaturename"=>"Mad Monk",
				"creatureweapon"=>"skills brought on by years of meditiation, training and practise",
				"creaturelevel"=>$session['user']['level'],
				"creatureattack"=>round(legacy_num($session['user']['attack'])*legacy_num($atk)),
				"creaturedefense"=>round(legacy_num($session['user']['defense'])*legacy_num($def)),
				"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*legacy_num($hp)), 
				"diddamage"=>0,);
			$session['user']['badguy'] = createstring($badguy);
			$op = "fight";
			httpset('op',$op);
			}
		elseif ($op == "withdraw")
			{
			$session['user']['specialinc'] = "";
			output("You carefully consider what terrible powers this strange man might posess, and you consider that a wise person once told you that \"Discretion is an important part of valour\". Logically, you know that Cowardice plays an pivotal role is discretion.");
			output("`n`nYou therefor valiantly leave before he notices you, and run (very quickly) back to the forest.");
			$battle = false;
			}
		
		if ($op == "fight")
			{
			switch (e_rand(1,5))
				{
				case 1:
					legacy_rawoutput("<big>");
					output("`c`i`@You shall not steal the treasure!`i`c");
					legacy_rawoutput("</big>");
					break;
				case 2:
					legacy_rawoutput("<big>");
					output("`c`i`@Death to the heretic!`i`c");
					legacy_rawoutput("</big>");
					break;
				case 3:
					legacy_rawoutput("<big>");
					output("`c`i`@Thief! You are unworthy to even be in my presence!`i`c");
					legacy_rawoutput("</big>");
					break;
				case 4:
					legacy_rawoutput("<big>");
					output("`c`i`@How dare you defile my monastary!?!`i`c");
					legacy_rawoutput("</big>");
					break;
				case 5:
					legacy_rawoutput("<big>");
					output("`c`i`@Just you wait 'til Foilee hears of this!`i`c");
					legacy_rawoutput("</big>");
					break;
				}		
			$battle = true;
			}

		if ($battle)
			{
			include("battle.php");

			if ($victory)
				{
				$session['user']['specialinc'] = "";
				$expgain = round(legacy_num($session['user']['experience'])*.1);
				$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
				output("`n`c`b`)You gained `^$expgain `)experience from the battle.`b`c`n");
				output("`i`@The Mad Monk `i`) screams, turns and runs for the door. He grabs a sack that of valuables from the chest on his way past.");
				output(" As he runs out, you see a couple of papers fall out of the sack, and roll underneath a table.");
				output(" `n`nThe first page is a hastily scribbled note that says:`n");
				output(" `i`@To my darling Foilwench,`n");
				output(" `@Here's the latest batch for you. Hopefully you can flog them to some clueless adventurers.`n");
				output(" `@All my love,`n");
				output(" `@   Pootles.`i`n");
				output(" `)`n`nExcitedly, you scan the rest of the documents and discover that they are the scrolls of ancient wisdom!");
				
				if ($session['user']['specialty'] == "") 
					{
					output("Unfortunately, the language is so ancient that you can't read it!");
					$session['user']['specialinc']="";
					return;
					}

				$skills = modulehook("specialtynames");
				if (legacy_get_module_setting("aug") == "0")
					{
					    $scrollcount = rand(1,$mxs);
					    $c = $colors[$session['user']['specialty']];
					    if (!$c) $c = "`7";
					    for($i=1;$i<=$scrollcount;$i++)
						{
						    increment_specialty("`3");
						}
					    debuglog("found $scrollcount scrolls of ancient wisdom in their own specialty.");
					}
				else	{
					    $specialities = modulehook("specialtynames");
					    $oldspecialty = $session['user']['specialty'];

					    $scrollcount = rand(1,$mxs);
					    debuglog("found $scrollcount scrolls of ancient wisdom by defeating the Mad Monk.");

					    for($i=1;$i<=$scrollcount;$i++)
						{
						   if($i==1 || $rdm==false) 
							{
							$skillindex = rand(0,count($specialities)-1);
						        
							$skillkeyarr = array_keys($specialities);
							$skillkey = $skillkeyarr[$skillindex];
						        $c = $colors[$skillkey];
						        if (!$c) { $c = "`7"; }

						        $session['user']['specialty'] = $skillkey;
						        output("$c");
 							}
						    increment_specialty("");											    

						    debuglog("found a scroll of ancient wisdom in $skillkey.");
						}


					    $session['user']['specialty'] = $oldspecialty;
					};

				}
			elseif($defeat)
				{
				$session['user']['specialinc'] = "";
				$exploss = round(legacy_num($session['user']['experience'])*.1);
				output("`c`n`n`)`bThe monk strikes down one final blow and knocks you out cold.");
				output(" You lose `^$exploss `)experience.`b`c`0");
				$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
				$session['user']['alive'] = false;
				$session['user']['hitpoints'] = 0;
				debuglog("lost $exploss experience to the Mad Monk.");
				legacy_addnews("%s entered a strange monastary, and did not return.",$session['user']['name']);
				legacy_addnav("Return");
				legacy_addnav("Return to the Shades","shades.php");
				}
			else
				{
				fightnav(true,true);
				}
			}
		}

?>
