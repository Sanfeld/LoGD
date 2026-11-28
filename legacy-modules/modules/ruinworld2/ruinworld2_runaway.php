<?php
function ruinworld2_runaway(){
	global $session;
	output("`#`c`bThe Cave`c`b`n`3");
	output("You decide that you will run away.  How brave is that?`n`n");
	switch(e_rand(1,4)){
		case 1:
			output("The dinosaur thinks it is particularily cowardly and gets a bite out of you before you can escape.");
			output("`n`nYou're badly wounded!`n`n");
			$exploss = round(legacy_num($session['user']['experience'])*.05);
			$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
			$session['user']['hitpoints']=1;
			$session['user']['gold']= legacy_num($session['user']['gold']) * legacy_num(.5);
			output("`b`^ You lose `#%s experience`^`b.`n`n",$exploss);
			output("`@You must drop `^1/2 your gold`@ to get away.  By the time you get a chance to rest you notice that you've only got `\$1 hitpoint left`@.");
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=cright");
		break;
		case 2:
			output("A band of minstrels sees you retreat and decides to follow you around.");
			output("`n`n`%Brave Sir %s `%ran away,`n",$session['user']['name']);
			output("Bravely ran away, away.`n");
			output("When danger reared its ugly head,`n %s `%bravely turned tail and fled.`n",$session['user']['name']);
			output("Yes, brave Sir %s `%turned about`n",$session['user']['name']);
			output("And gallantly, chickened out.`n Bravely taking to feet,`n");
			output("%s `%beat a very brave retreat,`n",$session['user']['name']);
			output("Bravest of the brave, Sir %s`%.`n`n",$session['user']['name']);
			output("`^I think those minstrels will be following you around for a while.`n`n");
			apply_buff('robinminstrels',array(
				"name"=>"`5(Not so)`% Helpful Minstrels",
				"rounds"=>10,
				"wearoff"=>"`%Suspicous that the minstrels were mocking you, you send them away.",
				"atkmod"=>.95,
				"roundmsg"=>"`5The Minstrels sing`% 'When danger reared its ugly head, you bravely turned your tail and fled!'",
			));
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=cright");
		break;
		case 3:
			output("You get away without harm.");
			legacy_addnav("Continue","runmodule.php?module=ruinworld2&op=cright");
		break;
		case 4:
			output("You get ready to run away but realize you won't make it.  You might as well try to take a stand.");
			legacy_addnav("Dinosaur Fight","runmodule.php?module=ruinworld2&op=dinofight");	
		break;
	}
}
?>