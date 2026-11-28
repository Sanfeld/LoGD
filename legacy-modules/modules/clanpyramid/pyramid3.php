<?php
function pyramid3_rand(){
global $session;
output("You have located a transport portal");
legacy_addnav("Transport","runmodule.php?module=clanpyramid&op=transport");
legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=south&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=south&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=east&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=east&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=north&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=north&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=west&p=3");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=west&p=3");
}
function pyramid3_transport(){
	global $session;
	switch(e_rand(1,14)){
		case 1:
		case 2:
		//sends to pyramid 1
		legacy_set_module_pref("square",135);
		legacy_set_module_pref("pyramid",1);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=1");
		output("You disappear from one spot and appear in another pyramid");
		break;
		case 3:
		case 4:
		case 13:
		//sends to pyramid 2
		legacy_set_module_pref("square",1156);
		legacy_set_module_pref("pyramid",2);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=2");
		output("You disappear from one spot and appear in another pyramid");
		break;
		case 5:
		case 10:
		case 14:
		//inside pyramid 3
		legacy_set_module_pref("square",2001);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=3");
		output("You return to the Main entrance");
		break;
		case 6:
		case 11:
		case 12:
		//inside pyramid 3
		legacy_set_module_pref("square",2169);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=3");
		output("You return to the secondary entrance");
		break;
		case 7:
		//send to throne pyramid 3
		legacy_set_module_pref("square",2085);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=thronec&p=3");
		output("hmmmm you found a good transport portal");
		break;
		case 8:
		//send to near throne pyramid 2
		legacy_set_module_pref("square",1124);
		legacy_set_module_pref("pyramid",2);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=2");
		output("Wow back to Chexralmins Pyramid..pssst, go north if its not yours");
		break;
		case 9:
		//send to near throne pyramid 3
		legacy_set_module_pref("square",2111);
		legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=transport&p=3");
		output("Well, that was lucky, almost all the way to the throne now");
		break;
	}
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=south");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=south");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=east");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=east");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=north");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=north");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=west");
	legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=west");
}
?>
	

			
