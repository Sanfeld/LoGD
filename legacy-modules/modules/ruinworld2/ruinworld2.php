<?php
	global $session,$playermount;
	$op = httpget('op');
	$op2= httpget('op2');
	$op3= httpget('op3');
	$id = httpget('id');
	$cost = httpget('cost');
	$page = httpget('page');
	$skill = httpget('skill');
	page_header("Paleozene World");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$dkstart=$allprefs['dkstart'];
if ($op=="enter"){
	$allprefsl=unserialize(legacy_get_module_pref('allprefs','lostruins',$session['user']['acctid']));
	$allprefsl['ruin2found']=0;
	legacy_set_module_pref('allprefs',serialize($allprefsl),'lostruins',$session['user']['acctid']);
	redirect("runmodule.php?module=ruinworld2&op=enter1");
}
if ($op=="enter1"){
	output("`#`c`bPaleozene World`c`b`n`3");
	output("You step into a very disorienting mist.");
	if ($allprefs['first']==0){
		output("`n`nYour head starts to ache and you rub your eyes. When you open them the mist obscures your vision.");
		output("Then, you notice that the air is much more humid than what you're used to.");
		output("The mist lifts slowly and you start to notice that the trees are different here. They appear much more tropical.");
		output("It seems like you've stepped into a different world. You hesitate and turn around to make sure you can get out, but there's nothing behind you.");
	}else{
		output("You recognize where you are and turn to try to secure your exit but as the mist fades, so does your exit.");
	}
	$session['user']['specialinc']="module:ruinworld2";
	$allprefs['encountered']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=continue");	
	legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=leave");
}
if ($op=="c"){
	//Random encounters start here:
	$rand=e_rand(1,120);
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if (($rand==119 || $rand==118) && $allprefs['haslight']==0){
		output("`#`c`bPaleozene World`c`b`n`3");
		output("You step in something nasty with a stick poking out of it.");
		output("`n`nYou smell the stick and realize there's tar on it.");
		output("After thinking it through for a moment, you realize that this could make a great torch!`n`n");
		$allprefs['haslight']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=$op2");
	}elseif ($rand==120 && $allprefs['random']<=legacy_get_module_setting("random")){
		output("`#`c`bPaleozene World`c`b`n`3");
		output("Suddenly you're attacked by a dinosaur!!");
		$allprefs['rdinofight']=1;
		$allprefs['random']= legacy_num($allprefs['random']) + legacy_num(1);
		$allprefs['randop2']=$op2;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		legacy_addnav("Fight Dinosaur","runmodule.php?module=ruinworld2&op=attack");
	}else{
		if ($op2=="continue"){
			output("`#`c`bPaleozene World`c`b`n`3");
			if ($allprefs['first']==0){
				output("It takes a little while for you to figure out what's going on here... You've stepped into a world that time forgot.");
				output("`n`nYou hear a huge piercing cry from a creature flying over head.  You look up, ready to face the `@Green Dragon`3 but are perplexed by a much stranger creature.");
				output("You recall stories that your mother used to tell you of huge reptiles from millions of years ago and you realize that the flying creature is a pterodactyl.");
				output("You've stepped into the Land of Dinosaurs!");
				output("`n`nYou wander around a little and take note of some of the surroundings.");
				$allprefs['first']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			}
			output("There appears to be a large cave off to your right.");
			output("Over to your left you see a wide open plain with a huge bed of flowers.");
			output("Down a hill in front of you there is a small village.");
			output("You could also chase after a pterodactyl.");
			if (legacy_get_module_setting("usepics")==1) legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/start.gif></td></tr></table></center><br>"); 
			legacy_addnav("Explore");
			legacy_addnav("The Cave","runmodule.php?module=ruinworld2&op=c&op2=cave");
			legacy_addnav("Open Plain","runmodule.php?module=ruinworld2&op=c&op2=plain");
			legacy_addnav("Down the Hill","runmodule.php?module=ruinworld2&op=c&op2=hill");
			if ($dkstart>=legacy_get_module_setting("pterodk"))legacy_addnav("Find the Pterodactyl","runmodule.php?module=ruinworld2&op=c&op2=pterodactyl");
			if ($allprefs['cavevisit']==1 && $allprefs['plain']==1 && $allprefs['village']==1){
				output("`n`nYou look around and notice a hazy area where you first came to this world.");
				legacy_addnav("Try to Leave","runmodule.php?module=ruinworld2&op=exit&op2=try");
			}
			modulehook ("ruinworld2-continue"); 
		}
		if ($op2=="pterodactyl"){
			output("`#`c`bPterodactyl Hunt`c`b`n`3");
			if ($allprefs['pteroday']==1){
				output("You decide that it's not a good idea to try to track down the pterodactyl more than once in a day.");
			}else{
				$allprefs['pteroday']=1;
				$allprefs['pterodactyl']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
				if ($session['user']['turns']<3){
					output("You start after the pterodactyl but realize that you'll need about `@3 turns`3 to track it down.");
					output("Since you don't have enough turns right now, you might as well head back.");	
				}else{
					output("As soon as you catch site of how far away the pterodactyl is, you calculate that it will probably take about `@3 turns`3 to track it down.");
					output("`n`nAre you ready to go after it?");
					legacy_addnav("Pterodactyl Hunt","runmodule.php?module=ruinworld2&op=c&op2=pterihunt1");
				}
			}
			legacy_addnav("Go Back","runmodule.php?module=ruinworld2&op=c&op2=continue");
		}
		if ($op2=="pterihunt1"){
			output("`#`c`bPterodactyl Hunt`c`b`n`3");
			$session['user']['turns']--;
			output("You start to cautionsly track the pterodactyl. Although the terrain is a little more overgrown than what you're used to in the forest, you find yourself doing a rather admirable job at tracking down the great reptile.");
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=pterihunt2");
		}
		if ($op2=="pterihunt2"){
			output("`#`c`bPterodactyl Hunt`c`b`n`3");
			$session['user']['turns']--;
			output("Soon enough you're coming up to a steep cliff. You look up and notice a nest high above you.");
			output("`n`nWhat will you do?");
			if ($allprefs['pterothrow']<5) legacy_addnav("Throw Rocks at the Nest","runmodule.php?module=ruinworld2&op=pterirocks");
			legacy_addnav("Climb the Cliff","runmodule.php?module=ruinworld2&op=ptericliff");
			legacy_addnav("Leave","runmodule.php?module=ruinworld2&op=pteriretreat");
		}
		if ($op2=="hill"){
			output("`#`c`bHabilis Village`c`b`n`3");
			$allprefs['village']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			output("You enter a small village.  There is a nervous activity here with people on their guard.  It looks like a small market is open.");
			if ($dkstart==0) output("`n`nIt seems like there may be more stalls to visit, but the villagers block you from going to them all.  Perhaps after you've killed the dragon a couple more times you'll be able to look for more to buy.");
			$mystic=e_rand(1,3);
			legacy_addnav("The Market");
			legacy_addnav("General Items Stall","runmodule.php?module=ruinworld2&op=generalstall");
			if ($dkstart>=legacy_get_module_setting("healerstall")) legacy_addnav("Healing Stall","runmodule.php?module=ruinworld2&op=healingstall");
			if ($dkstart>=legacy_get_module_setting("foodstall")) legacy_addnav("Food Stall","runmodule.php?module=ruinworld2&op=foodstall");
			if ($dkstart>=legacy_get_module_setting("weaponstall")) legacy_addnav("Weapons Stall","runmodule.php?module=ruinworld2&op=weaponstall");
			if ($allprefs['mystic']==0 && $mystic==1 && $dkstart>=legacy_get_module_setting("mysticstall")) legacy_addnav("Mystic Stall","runmodule.php?module=ruinworld2&op=mysticstall");
			modulehook ("ruinworld2-hill"); 
			legacy_addnav("Other");
			legacy_addnav("Leave the Village","runmodule.php?module=ruinworld2&op=c&op2=continue");
		}
		if ($op2=="plain"){
			output("`#`c`bThe Plain`c`b`n`3");
			$allprefs['plain']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			output("You travel down to the plain to look around. You're a bit nervous and on guard with every step.");
			output("`n`nYou get down and look around.  There is an amazing patch of flowers; more exotic and beautiful than any you've ever seen before.");
			legacy_addnav("Pick Flowers","runmodule.php?module=ruinworld2&op=c&op2=pickfl");
			if ($allprefs['shaman']==0){
				output("`n`nYou're slightly distracted as you stare at the flowers when suddenly an old shaman taps you on your shoulder.");
				legacy_addnav("Talk to the Old Shaman","runmodule.php?module=ruinworld2&op=c&op2=talksham");
				legacy_addnav("Attack the Old Shaman","runmodule.php?module=ruinworld2&op=c&op2=attsham");
			}
			modulehook ("ruinworld2-plain"); 
			legacy_addnav("Leave the Plain","runmodule.php?module=ruinworld2&op=c&op2=continue");
		}
		if ($op2=="talksham"){
			output("`#`c`bThe Shaman`c`b`n`3");
			if ($session['user']['turns']>0){
				output("Since the Shaman does not speak your language, you spend a turn trying to figure a communication system.");
				$session['user']['turns']--;
			}
			output("You start communicating with simple hand gestures and you're soon understanding most things that the Shaman is trying to tell you.");
			output("`n`n`@'I knew you come. Help you?'");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="shamlight"){
			output("`#`c`bThe Shaman`c`b`n`3");
			output("`@'Light is good.'");
			$randlight=e_rand(1,10);
			if ($randlight==10){
				output("`n`n`3A bit confused, you ask for more information.  The Shaman, getting a little frustrated, tears a bit of cloth off his robe and breaks his staff in half.`n`n");
				output("He hands you the make-shift torch and you nod thankfully to him.");
				$allprefs['haslight']=1;
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			}
			legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=shamlight");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="shamdino"){
			output("`#`c`bThe Shaman`c`b`n`3");
			output("`@'Three types of dinosaurs:'");
			output("`n`n'Pterodactyls fly.  Speed makes difficult to defeat in battle.'");
			output("`n`n'Raptors eat meat.  Aggressive and strong.'");
			output("`n`n'Triceratops eat plants.  Tough armor, slow, but strong.'");
			legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=shamdino");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="shamleave"){
			output("`#`c`bThe Shaman`c`b`n`3");
			output("`@'I do not know.'");
			legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=shamleave");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="shampeople"){
			output("`#`c`bThe Shaman`c`b`n`3");
			output("`@'My people called Habilis. We live in small village down hill. Perhaps you visit and trade.'");
			legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=shampeople");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="shamflowers"){
			output("`#`c`bThe Shaman`c`b`n`3");
			output("`@'Flowers beautiful. Strong medicine.  Some offer blessings.  Some are dangerous.'");
			legacy_blocknav("runmodule.php?module=ruinworld2&op=c&op2=shamflowers");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_shamannavs();
		}
		if ($op2=="attsham"){
			$allprefs['shaman']=2;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			redirect("runmodule.php?module=ruinworld2&op=attack");
		}
		if ($op2=="pickfl"){
			output("`#`c`bFlowers`c`b`n`3");
			output("You decide to pick some of the flowers.  You have the choice of keeping a flower for yourself or bringing it home and giving it to anyone you would like to.");
			legacy_addnav("Keep Flower","runmodule.php?module=ruinworld2&op=c&op2=keepfl");
			legacy_addnav("Send Flower","runmodule.php?module=ruinworld2&op=sendfl");
			legacy_addnav("Leave the Plain","runmodule.php?module=ruinworld2&op=c&op2=continue");
		}
		if ($op2=="keepfl"){
			require_once("modules/ruinworld2/ruinworld2_keepfl.php");
			ruinworld2_keepfl();
		}
		if ($op2=="cave"){
			output("`#`c`bThe Cave`c`b`n`3");
			if ($op3=="abandon") output("You abandon the egg.`n`n");
			if ($allprefs['dinoegg']==1){
				$allprefs['dinoegg']=2;
				legacy_set_module_pref('allprefs',serialize($allprefs));
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
				output("You make it to the cave entrance with the egg. You'll have to decide what you would like to do.");
				output("`n`nIf you would like to keep this egg, it will grow into a dinosaur and will replace your current mount.");
				output("Otherwise, if you abandon the egg it will probably be eaten by a predator.  Of course, you don't know for sure what kind of dinosaur egg this is.");
				output("`n`nWhat would you like to do?");
				legacy_addnav("Raise the Egg","runmodule.php?module=ruinworld2&op=raiseegg");
				legacy_addnav("Abandon the Egg","runmodule.php?module=ruinworld2&op=c&op2=cave&op3=abandon");
			}else{
				if ($allprefs['cavevisit']==0){
					$allprefs['cavevisit']=1;
					legacy_set_module_pref('allprefs',serialize($allprefs));
					$allprefs=unserialize(legacy_get_module_pref('allprefs'));
					output("Never one to pass up a cave full of untold danger, you decide to venture into the cave.");
					output("`n`nThe first thing you notice is some strange cave paintings.");
					output("The cave gets dark very quickly. It's probably best not to venture into the cave without some source of light.`n`n");	
				}
				output("Each moment you spend standing in the cave entrance makes you more nervous.`n`n");
				require_once("lib/commentary.php");
				addcommentary();
				viewcommentary("lostcave","Scrawl on the Cave",20,"writes");
				legacy_addnav("Examine the Drawings","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings");
				legacy_addnav("Go Deeper Into the Cave","runmodule.php?module=ruinworld2&op=cavedeep1");
				legacy_addnav("Exit the Cave","runmodule.php?module=ruinworld2&op=c&op2=continue");
				modulehook ("ruinworld2-cave"); 
			}
		}
		if ($op2=="cavedrawings"){
			output("`#`c`bThe Cave`c`b`n`3");
			if (legacy_get_module_setting("usepics")==1){
				legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave1.gif></td></tr></table></center><br>"); 
			}
			output("Clearly the drawings tell some type of story.`n`n");
			if (legacy_get_module_setting("usepics")==0){
				output("The first one shows a battle.  A warrior carries a spear and seems to be attacking a dinosaur.");
			}
			legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings2");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
			legacy_addnav("Exit the Cave","runmodule.php?module=ruinworld2&op=c&op2=continue");
		}
		if ($op2=="cavedrawings2"){
			output("`#`c`bThe Cave`c`b`n`3");
			if (legacy_get_module_setting("usepics")==1){
				legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave2.gif></td></tr></table></center><br>"); 
			}else{
				output("The second shows the warrior successfully killing the dinosaur.");
			}
			legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings3");
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
		if ($op2=="cavedrawings3"){
			output("`#`c`bThe Cave`c`b`n`3");
			if (legacy_get_module_setting("usepics")==1) {
				legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave3.gif></td></tr></table></center><br>"); 
			}else{
				output("The third shows the warrior kneeling before a set of eggs.");
			}
			legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings4");
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings2");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
		if ($op2=="cavedrawings4"){
			output("`#`c`bThe Cave`c`b`n`3");
			if (legacy_get_module_setting("usepics")==1){
				legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave4.gif></td></tr></table></center><br>"); 
				legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings5");
			}else{
				output("The final pictures shows the warrior apparently carrying the egg and fleeing.");
				legacy_addnav("Back to the Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
			}
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings3");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
		if ($op2=="cavedrawings5"){
			output("`#`c`bThe Cave`c`b`n`3");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave5.gif></td></tr></table></center><br>"); 
			legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings6");
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings4");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
		if ($op2=="cavedrawings6"){
			output("`#`c`bThe Cave`c`b`n`3");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave6.gif></td></tr></table></center><br>"); 
			legacy_addnav("Next Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings7");
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings5");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
		if ($op2=="cavedrawings7"){
			output("`#`c`bThe Cave`c`b`n`3");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/ruinworld2/ruinworld2img/cave7.gif></td></tr></table></center><br>"); 
			legacy_addnav("First Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings");
			legacy_addnav("Previous Picture","runmodule.php?module=ruinworld2&op=c&op2=cavedrawings6");
			legacy_addnav("Cave Entrance","runmodule.php?module=ruinworld2&op=c&op2=cave");
		}
	}
}
if ($op=="pterirocks"){
	require_once("modules/ruinworld2/ruinworld2_pterirocks.php");
	ruinworld2_pterirocks();
}
if ($op=="ptericliff"){
	output("`#`c`bPterodactyl Cliff`c`b`n`3");
	$session['user']['turns']--;
	output("You start climbing up the cliff, making sure you don't fall.  It takes some time but you do well.");
	output("`n`nFinally, you're close to the nest.");
	$ptero=e_rand(1,4);
	if ($allprefs['pterofight']==0){
		output("You look around one last time for the pterodactyl");
		if ($ptero==1){
			output("and suddenly you see it flying right at you!!");
			legacy_addnav("Pterodactyl Fight","runmodule.php?module=ruinworld2&op=attack");
			$allprefs['pterofight']=2;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		}else{
			output("but don't see it.");
			legacy_addnav("Search the Nest","runmodule.php?module=ruinworld2&op=searchnest");
		}
	}else{
		output("`n`nNow's your chance to see if there's anything of value in it.");
		legacy_addnav("Search the Nest","runmodule.php?module=ruinworld2&op=searchnest");
	}
}
if ($op=="pteriretreat"){
	require_once("modules/ruinworld2/ruinworld2_pteriretreat.php");
	ruinworld2_pteriretreat();
}
if ($op=="mysticstall"){
	output("`#`c`bThe Mystic`c`b`n`3");
	output("You enter a tent and your eyes adjust to the darkness.  A very old woman motions for you to sit down at a chair by her.");
	legacy_addnav("Sit by the Mystic","runmodule.php?module=ruinworld2&op=mystic1");
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
if ($op=="mystic1"){
	output("`#`c`bThe Mystic`c`b`n`3");
	output("You hesitate but decide to find out what she wants.");
	output("`n`nShe grabs your hand before you have a chance to react and holds it tightly.");
	output("She squeezes and you feel a sharp pain that surprises you.  Her grip is a steel vice and you feel her fingernails piercing your flesh.");
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=mystic2");
}
if ($op=="mystic2"){
	output("`#`c`bThe Mystic`c`b`n`3");
	output("You give her a pleading look for release but she ignores you.  You have to close your eyes due to the pain.  As soon as you do, bright lights flash before you.");
	output("`n`nImages appear in your mind and you realize that you're looking into the future. You see choices you will make and mistakes you will avoid.");
	output("`n`nYou open your eyes to find yourself standing back in the village center.  The mystic tent is gone. Your wrist feels normal.  You have learned from the images you saw in the Mystic Tent.`n`n");
	$allprefs['mystic']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$expbonus=legacy_num($session['user']['dragonkills'])*4;
	$expgain =(legacy_num($session['user']['level'])*25+legacy_num($expbonus));
	output("`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
	$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
}
if ($op=="foodstall"){
	output("`#`c`bFood Stall`c`b`n`3");
	output("You enter a stall that seems to be selling poached eggs.  This seems a little peculiar, but smells rather delicious.`n`n");
	if ($allprefs['buyfood']==0){
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_gemtrade ();
		output("A young girl looks at you expectantly and you negotiate that a serving of egg will cost you `%one gem`3.");
		legacy_addnav("Purchase Poached Egg","runmodule.php?module=ruinworld2&op=stallpegg");
	}else output("The young girl makes it clear that you should only take one egg a day.  It seems she's worried about the cholesterol in your diet or something like that. Either way, it's best that you not purchase another one today.");	
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
if ($op=="stallpegg"){
	require_once("modules/ruinworld2/ruinworld2_stallpegg.php");
	ruinworld2_stallpegg();
}
if ($op=="generalstall"){
	output("`#`c`bGeneral Stall`c`b`n`3");
	output("An old woman motions for you to come in and look around at the items she has for sale.");
	output("You look around at the primitive tools and items.  You don't see much that would be of any use to you.");
	if ($allprefs['haslight']==0 && $allprefs['cavevisit']==1){
		output("`n`nSuddenly, you notice what looks like a torch.  This may be useful in the cave.`n`n");
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_gemtrade ();
		output("The old woman negotiates a price and it seems like the torch will cost you `%two gems`3.");
		legacy_addnav("Purchase the Torch","runmodule.php?module=ruinworld2&op=gentorch");
	}
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
if ($op=="gentorch"){
	output("`#`c`bGeneral Stall`c`b`n`3");
	if ($session['user']['gems']>=2){
		$allprefs['haslight']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(2);
		output("You hand over `%two gems`3 and take the torch. The old woman seems happy with the transaction.");
		legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
	}else{
		output("You don't seem to have enough gems to purchase the torch.");
		legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
	}
}
if ($op=="weaponstall"){
	output("`#`c`bWeapon Stall`c`b`n`3");
	if ($allprefs['buyweapon']==0){
		output("You enter the little weapon stall and don't really expect much from such a primitive culture.");
		output("`n`nHowever, you're soon surprised by the quality of the weapons available.");
		output("A rather huge looking weaponsmith starts showing you what he has for sale.  Although you can't understand what he's saying, you can tell he's proud of his handiwork.");
		output("`n`nYou pick up a rather hefty looking club spiked with the fangs of a sabertooth tiger.");
		output("After comparing it to your weapon, you realize that the `QSabertooth Club`3 is a slightly better weapon than yours.");
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_gemtrade();
		output("`n`nThe weaponsmith indicates that for `%3 gems`3 more, he will trade you the `QSabertooth Club`3 for your %s`3.",$session['user']['weapon']);
		legacy_addnav("Exchange Weapons","runmodule.php?module=ruinworld2&op=weapexch");
	}else output("The weaponsmith does not seem to have anything better than your %s`3 available.",$session['user']['weapon']);
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
if ($op=="weapexch"){
	output("`#`c`bWeapon Stall`c`b`n`3");
	if ($session['user']['gems']>=3){
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(3);
		$allprefs['buyweapon']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("You hand over your %s`3 and pick up the `QSabertooth Club`3.  You smile and give him `%3 gems`3.`n`n",$session['user']['weapon']);
		output("This was a good deal!");
		legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
		$session['user']['weapon']="`QSabertooth Club`0";
		$session['user']['weapondmg']++;
		$session['user']['attack']++;
	}else{
		output("You don't seem to have enough gems for the exchange.");
		legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
	}
}
if ($op=="healingstall"){
	output("`#`c`bShaman Healer`c`b`n`3");
	if ($allprefs['shaman']>0){
		output("A young apprentice healer looks up at you and sees murder in your eyes.  Somehow he knows that you've");
		if ($allprefs['shaman']==1) output("killed");
		else output("fought with");
		output("the Ancient Shaman.");
		output("`n`nHe starts yelling loudly at you and you decide it would be best to leave before he makes more of a scene.");	
	}else{
		if ($allprefs['buyelixir']==0){
			output("You look around and notice what appears to be healing elixir.");
			output("A young shaman looks up at you expectantly hoping to trade with you for one of the elixirs. Although you don't speak the same language, you're able to communicate with hand gestures.");
			output("You discover that the Village Shaman is in the plains gathering some flowers for the healing elixirs.`n`n");
			output("The elixirs on display are held in very flimsy bamboo containers and are not likely to travel well.  You'd have to drink it down right away for it to be of any use.`n`n");
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_gemtrade ();
			output("The young shaman negotiates a price and it seems like an elixir will cost you `%one gem`3.");
			legacy_addnav("Purchase Elixir","runmodule.php?module=ruinworld2&op=elixir");
		}else output("The young shaman makes it clear that you should only take one elixir a day. It's best that you not purchase another one today.");	
	}
	legacy_addnav("Back to the Village","runmodule.php?module=ruinworld2&op=c&op2=hill");
}
if ($op=="elixir"){
	require_once("modules/ruinworld2/ruinworld2_elixir.php");
	ruinworld2_elixir();
}
if ($op=="cavedeep1"){
	require_once("modules/ruinworld2/ruinworld2_cavedeep1.php");
	ruinworld2_cavedeep1();
}
if ($op=="cleft"){
	require_once("modules/ruinworld2/ruinworld2_cleft.php");
	ruinworld2_cleft();
}
if ($op=="cright"){
	output("`#`c`bThe Cave`c`b`n`3");
	if ($allprefs['killdino']==0) output("As you walk through the cave you hear the growling get louder.");
	else output("You wander through the cave.");
	legacy_addnav("Go Back to the Fork","runmodule.php?module=ruinworld2&op=cavedeep1");
	legacy_addnav("Continue Deeper into the Cave","runmodule.php?module=ruinworld2&op=cdeep2");
}
if ($op=="cdeep2"){
	output("`#`c`bThe Cave`c`b`n`3");
	if ($allprefs['killdino']==0){
		output("Your light falls on the snout of a sleeping dinosaur.`n`n");
		$case=5;
		if ($allprefs['dinoegg']>=1) $case=4;
		switch(e_rand(1,$case)){
			case 1: case 2: case 3: case 4:
				output("Suddenly, the dinosaur awakens!");
				legacy_addnav("Run Away","runmodule.php?module=ruinworld2&op=runaway");
				legacy_addnav("Kill the Dinosaur","runmodule.php?module=ruinworld2&op=dinofight");
			break;
			case 5:
				output("You see a beautiful dinosaur egg.  Would you like to take it?");
				legacy_addnav("Take the Egg","runmodule.php?module=ruinworld2&op=eggsteal");
				legacy_addnav("Leave the Cave","runmodule.php?module=ruinworld2&op=cright");
				legacy_addnav("Kill the Dinosaur","runmodule.php?module=ruinworld2&op=dinofight");
			break;
		}
	}else{
		output("You look around at the corpse of the dead dinosaur.  There's nothing here of any value.");
		legacy_addnav("Leave the Cave","runmodule.php?module=ruinworld2&op=cright");
	}
}
if ($op=="eggsteal"){
	output("`#`c`bThe Cave`c`b`n`3");
	output("You cautiously try to grab one of the eggs as the dinosaur sleeps...");
	switch(e_rand(1,5)){
		case 1: case 2: case 3: case 4:
			output("Suddenly, the dinosaur awakens before you can grab an egg!");
			legacy_addnav("Run Away","runmodule.php?module=ruinworld2&op=runaway");
		break;
		case 5:
			output("And somehow you're able to grab it without disturbing the dinosaur!");
			$allprefs['dinoegg']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Quietly Leave","runmodule.php?module=ruinworld2&op=cright");
		break;
	}
	legacy_addnav("Kill the Dinosaur","runmodule.php?module=ruinworld2&op=dinofight");
}
if ($op=="raiseegg"){
	output("`#`c`bThe Cave`c`b`n`3");
	//fix mount id to egg id
	$i=e_rand(1,3);
	if ($i==1) $dino="Pterodactyl";
	elseif ($i==2) $dino="Raptor";
	else $dino="Triceratops";
	$allprefs['whichdino']=$i;
	$dino=legacy_get_module_setting('dbabyid'.$i);
	//Modified from Lonny Luberts' Garland's Stable
	$sql = "SELECT * FROM ".db_prefix("mounts")." where mountid=$dino";
	$result = db_query($sql);
	$mount = db_fetch_assoc($result);
	if ($session['user']['hashorse']>0) output("You give one last hug to your %s and leave it in the cave.`n`nYou turn to look at the egg.",$playermount['mountname']);
	output("You give a gentle hug to your egg and it hatches!`n`n");
	output("You look down and realize that it's a `@%s`3.",$mount['mountname']);
	$session['user']['hashorse']=$mount['mountid'];
	$allprefs['deggage'.$i]=e_rand(1,5);
	$session['bufflist']['mount']=unserialize($mount['mountbuff']);
	//end Lonny's code
	$allprefs['dinoegg']=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
}
if ($op=="sendfl"){
	require_once("modules/ruinworld2/ruinworld2_sendfl.php");
	ruinworld2_sendfl();
}
if ($op=="runaway"){
	require_once("modules/ruinworld2/ruinworld2_runaway.php");
	ruinworld2_runaway();
}
if ($op=="shamandefeat"){
	output("`#`c`bThe Plain`c`b`n`3");
	output("You have killed the shaman.");
	if (is_module_active('alignment')){
		legacy_increment_module_pref("alignment",-3,"alignment");
		output("Upon reflection you realize your rash actions have made your more `\$evil`3.");
	}
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
}
if ($op=="dinodefeat"){
	output("`#`c`bThe Cave`c`b`n`3");
	if ($allprefs['dinoegg']==0){
		output("You succeed in killing the dinosaur.  You have a chance to look around and you see several dinosaur eggs.");
		output("Would you like to take one?");
		legacy_addnav("Grab Egg","runmodule.php?module=ruinworld2&op=egg");
	}else{
		output("The dinosaur has been defeated. All the remaining eggs in the cave have been destroyed during the battle.  There's not much here to see.");
	}
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=cright");
}
if ($op=="pteridrops"){
	output("`#`c`bPterodactyl Flight`c`b`n`3");
	output("`i`&The Pterodactyl tries to pick you up and fly away...`i`n`n");
	output("`3You're unable to break free and soon you find yourself high above the clouds in the talons of a very upset pterodactyl.");
	output("`n`nIn a move of desperation (stupidity?) you bite the talon!");
	output("You find yourself falling to the ground at a rapidly accelerating rate.");
	output("`n`nFor some reason you wonder if two unladened African Swallows would be able to rescue you... but then you notice the ground rapidly coming to meet you.");
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=pteridrops2");
}
if ($op=="pteridrops2"){
	output("`#`c`bFalling`c`b`n`3");
	if ($id==0) output("You're still falling...");
	if ($id==1) output("Nope... still falling...");
	if ($id==2) output("Seriously... it's a long way down... you're still falling...");
	$id=legacy_num($id)+1;
	if ($id>=3) legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=pteridrops3");
	else legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=pteridrops2&id=$id");
}
if ($op=="pteridrops3"){
	require_once("modules/ruinworld2/ruinworld2_pteridrops3.php");
	ruinworld2_pteridrops3();
}
if ($op=="searchnest"){
	require_once("modules/ruinworld2/ruinworld2_searchnest.php");
	ruinworld2_searchnest();
}
if ($op=="pouchgold"){
	output("`#`c`bPterodactyl Nest`c`b`n`3");
	$chance=e_rand(1,4);
	if ($allprefs['pterofight']==0 && $chance==4){
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_ptero();
		output("You're not even able to grab the gold before the fight starts!");
	}else{
		$pgold=legacy_get_module_setting("pterogold");
		$gold=round(e_rand(legacy_num($pgold)/2,$pgold));
		output("You gather up `^%s gold`3 before you have to leave the nest.",$gold);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
		$allprefs['pteronest']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave the Nest","runmodule.php?module=ruinworld2&op=exit");
	}
}
if ($op=="pouchgems"){
	output("`#`c`bPterodactyl Nest`c`b`n`3");
	$chance=e_rand(1,4);
	if ($allprefs['pterofight']==0 && $chance==4){
		require_once("modules/ruinworld2/ruinworld2_func.php");
		ruinworld2_ptero();
		output("You're not even able to grab the gems before the fight starts!");
	}else{
		$pgem=legacy_get_module_setting("pterogem");
		$gem=round(e_rand(legacy_num($pgem)/2,$pgem));
		if ($gem==0) $gem=1;
		output("You gather up `%%s %s`3 before you have to leave the nest.",$gem,legacy_translate_inline($gem>1?"gems":"gem"));
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gem);
		$allprefs['pteronest']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		legacy_addnav("Leave the Nest","runmodule.php?module=ruinworld2&op=exit");
	}
}
if ($op=="pterodactylegg"){
	require_once("modules/ruinworld2/ruinworld2_pterodactylegg.php");
	ruinworld2_pterodactylegg();
}
if ($op=="poachedegg"){
	output("`#`c`bPoached Pterodactyl Egg`c`b`n`3");
	output("You get to the bottom of the mountain and find your egg cooking up quite nicely.");
	output("`n`nWould you like some?");
	legacy_addnav("Yes, Please","runmodule.php?module=ruinworld2&op=poacheggyes");
	legacy_addnav("No Thank You","runmodule.php?module=ruinworld2&op=poacheggno");
}
if ($op=="poacheggyes"){
	require_once("modules/ruinworld2/ruinworld2_poacheggyes.php");
	ruinworld2_poacheggyes();
}
if ($op=="poacheggno"){
	output("`#`c`bPoached Pterodactyl Egg`c`b`n`3");
	output("Since you're not into the whole 'poached egg' scene, you decide there's probably something more interesting to do around here.");
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
}
if ($op=="egg"){
	output("`#`c`bThe Cave`c`b`n`3");
	output("You decide to take an egg with you.  You look around and find one that looks healthy.");
	$allprefs['dinoegg']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=cright");
}
if ($op=="exit"){
	output("`#`c`bPaleozene World`c`b`n`3");
	if ($op2=="try"){
		if ($session['user']['turns']>=1){
			output("You `@spend a turn`3 trying to find an exit.");
			$session['user']['turns']--;
		}
		output("After searching around for a while, you find a suspicious area that may hold an exit.`n`n");
	}
	output("You turn to leave and suddenly you're enveloped in a thick mist. You take another step and realize that your back in the `@forest`3.");
	$session['user']['specialinc']="";
	legacy_addnav("To the Forest","forest.php");
}
if ($op=="dinofight"){
	$allprefs['killdino']=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=ruinworld2&op=attack");	
}
if ($op=="attack") {
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['rdinofight']==1){
		$targetlevel=$session['user']['level'];
		$sql = "SELECT * FROM " . db_prefix("creatures") . " WHERE creaturelevel = $targetlevel AND forest=1 ORDER BY rand(".e_rand().") LIMIT 1";
		$result = db_query($sql);
		$badguy = db_fetch_assoc($result);
		$badguy = modulehook("buffbadguy", $badguy);
		$randmonster=e_rand(1,4);
		if ($randmonster==1){
			$badguy['creaturename']="Tyranosaurus Rex";
			$badguy['creatureweapon']="Huge Claws";
		}elseif ($randmonster==2){
			$badguy['creaturename']="Apatosaurus";
			$badguy['creatureweapon']="huge whipping tail";
		}elseif ($randmonster==3){
			$badguy['creaturename']="Stegosaurus";
			$badguy['creatureweapon']="a spiked tail";
		}elseif ($randmonster==4){
			$badguy['creaturename']="Iguanodon";
			$badguy['creatureweapon']="sharp claws";
		}
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($allprefs['killdino']==2){
		$level=legacy_num($session['user']['level'])+1;
		$hitpoints=$session['user']['maxhitpoints'];
		$badguy = array(
			"creaturename"=>"Mother Dinosaur",
			"creatureweapon"=>"Razor Sharp Claws",
			"creaturelevel"=>$level,
			"creatureattack"=>(legacy_num($session['user']['attack'])+e_rand(1,3))*legacy_num(legacy_get_module_setting("dlatt")),
			"creaturedefense"=>(legacy_num($session['user']['defense'])+e_rand(1,3))*legacy_num(legacy_get_module_setting("dldef")),
			"creaturehealth"=>round(legacy_num($hitpoints)*legacy_num(legacy_get_module_setting("dlhp"))),
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($allprefs['shaman']==2){
		$level=legacy_num($session['user']['level'])+1;
		$hitpoints=$session['user']['maxhitpoints'];
		$badguy = array(
			"creaturename"=>"Ancient Shaman",
			"creatureweapon"=>"Shaman's Club",
			"creaturelevel"=>$level,
			"creatureattack"=>legacy_num($session['user']['attack'])+e_rand(1,3),
			"creaturedefense"=>legacy_num($session['user']['defense'])+e_rand(1,3),
			"creaturehealth"=>$hitpoints,
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}elseif ($allprefs['pterofight']==2){
		$level=legacy_num($session['user']['level'])-1;
		if ($level==0) $level=1;
		$hitpoints=round(legacy_num($session['user']['maxhitpoints'])*.95);
		$badguy = array(
			"creaturename"=>"Pterodactyl",
			"creatureweapon"=>"Sharp Talons",
			"creaturelevel"=>$level,
			"creatureattack"=>legacy_num($session['user']['attack'])-e_rand(1,3),
			"creaturedefense"=>legacy_num($session['user']['defense'])-e_rand(1,3),
			"creaturehealth"=>$hitpoints,
			"diddamage"=>0);
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
	}
}
if ($op=="fight") {
	$battle=true;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['pterofight']==2){
		legacy_blocknav("runmodule.php?module=ruinworld2&op=fight&auto=five");
		legacy_blocknav("runmodule.php?module=ruinworld2&op=fight&auto=ten");
		legacy_blocknav("runmodule.php?module=ruinworld2&op=fight&auto=full");
		$swoop=e_rand(1,20);
		if ($swoop==20){
			$allprefs['pterofight']=0;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			redirect("runmodule.php?module=ruinworld2&op=pteridrops");
		}elseif ($swoop>10){
			output("`i`&The Pterodactyl tries to pick you up and fly away...`i`n`n");
			if ($swoop>17) output("`band it successfully grabs you! You struggle to get away and you're able to break the grip of its talons.`b");
			else output("`bbut it can't grab a hold of you.`b");
		}
	}
}
if ($battle){       
	include("battle.php");
	if ($victory){
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		if ($allprefs['rdinofight']==1){
			$expbonus=legacy_num($session['user']['dragonkills'])*2;
			$expgain =(legacy_num($session['user']['level'])*15+legacy_num($expbonus));
			output("`n`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
			$allprefs['rdinofight']=0;
			$op2=$allprefs['randop2'];
			$allprefs['randop2']="";
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=c&op2=$op2");
		}
		if ($allprefs['shaman']==2){
			$expbonus=legacy_num($session['user']['dragonkills'])*3;
			$expgain =(legacy_num($session['user']['level'])*25+legacy_num($expbonus));
			$allprefs['shaman']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			output("`n`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=shamandefeat");		
		}
		if ($allprefs['killdino']==2){
			$expbonus=legacy_num($session['user']['dragonkills'])*4;
			$expgain =(legacy_num($session['user']['level'])*34+legacy_num($expbonus));
			output("`n`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
			$allprefs['killdino']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=dinodefeat");
		}
		if ($allprefs['pterofight']==2){
			$expbonus=legacy_num($session['user']['dragonkills'])*2;
			$expgain =(legacy_num($session['user']['level'])*19+legacy_num($expbonus));
			output("`n`@`bYou've gained `#%s experience`@.`b`n`n",$expgain);
			$allprefs['pterofight']=1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
		}
		$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
	}elseif($defeat){
		require_once("lib/taunt.php");
		$taunt = select_taunt_array();
		if ($allprefs['rdinofight']==1){
			$allprefs['rdinofight']=0;
			$allprefs['randop2']="";
			$exploss = round(legacy_num($session['user']['experience'])*.1);
			output("`b`4You lose `#%s experience`4.`b`n`n",$exploss);
			output("`^You lose all your gold.`n`n");
			output("The dinosaur enjoys your remains.");
			legacy_addnews("%s `@was eaten by a dinosaur.`n%s",$session['user']['name'],$taunt);
		}
		if ($allprefs['killdino']==2){
			$allprefs['killdino']=0;
			$exploss = round(legacy_num($session['user']['experience'])*.1);
			output("`b`4You lose `#%s experience`4.`b`n`n",$exploss);
			output("`^You lose all your gold.`n`n");
			output("The dinosaur enjoys your remains and sleeps comfortably.");
			legacy_addnews("%s `@was eaten by a Dinosaur.`n%s",$session['user']['name'],$taunt);
		}
		if ($allprefs['shaman']==2){
			$allprefs['shaman']=3;
			$exploss = round(legacy_num($session['user']['experience'])*.15);
			output("`b`4You lose `#%s experience`4.`b`n`n",$exploss);
			output("`^You lose all your gold.`n`n");
			output("The Shaman looks down at you and sadness sweeps over him.");
			legacy_addnews("%s `@was killed by an Ancient Shaman.`n%s",$session['user']['name'],$taunt);
		}
		if ($allprefs['pterofight']==2){
			$allprefs['pterofight']=0;
			$exploss = round(legacy_num($session['user']['experience'])*.08);
			output("`b`4You lose `#%s experience`4.`b`n`n",$exploss);
			output("`^You lose all your gold.`n`n");
			output("The pterodactyl picks up your body to feed to its hungry babies.");
			legacy_addnews("%s `@was killed by a Pterodactyl.`n%s",$session['user']['name'],$taunt);
		}
		legacy_addnav("Daily news","news.php");
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$session['user']['specialinc']="";
		$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
		$session['user']['alive'] = false;
		$session['user']['hitpoints'] = 0;
		$session['user']['gold']=0;
	}else{
		require_once("lib/fightnav.php");
		fightnav(true,false,"runmodule.php?module=ruinworld2");
	}
}
page_footer();
?>