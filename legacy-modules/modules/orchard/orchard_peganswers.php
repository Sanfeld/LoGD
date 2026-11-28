<?php
function orchard_peganswers(){
	switch(e_rand(1,3)){
		case 1:
			output("`5\"`@What was the name of the province that my people came from?`5\"");
			legacy_addnav("Parantray","runmodule.php?module=orchard&op=1");
			legacy_addnav("Ofrenhaven","runmodule.php?module=orchard&op=2");
			legacy_addnav("Gravenstaff","runmodule.php?module=orchard&op=3");
			legacy_addnav("Ordenmarn","runmodule.php?module=orchard&op=4");
			legacy_addnav("Priselton","runmodule.php?module=orchard&op=5");
			legacy_addnav("Havermark","runmodule.php?module=orchard&op=6");
			legacy_addnav("Traktrin","runmodule.php?module=orchard&op=7");
			legacy_addnav("Garensow","runmodule.php?module=orchard&op=8");
			legacy_addnav("Rikenham","runmodule.php?module=orchard&op=9");
			legacy_addnav("Schantiln","runmodule.php?module=orchard&op=10");
		break;
		case 2:
			output("`5\"`@What was the first scultpure I made out of glass?`5\"");
			legacy_addnav("Duck","runmodule.php?module=orchard&op=1");
			legacy_addnav("Butterfly","runmodule.php?module=orchard&op=2");
			legacy_addnav("Wagon","runmodule.php?module=orchard&op=3");
			legacy_addnav("Helmet","runmodule.php?module=orchard&op=4");
			legacy_addnav("Unicorn","runmodule.php?module=orchard&op=5");
			legacy_addnav("Tree","runmodule.php?module=orchard&op=6");
			legacy_addnav("Flower","runmodule.php?module=orchard&op=7");
			legacy_addnav("Penguin","runmodule.php?module=orchard&op=8");
			legacy_addnav("Frog","runmodule.php?module=orchard&op=9");
			legacy_addnav("Turtle","runmodule.php?module=orchard&op=10");
		break;
		case 3:
			output("`5\"`@How many months did it take me to master my first suit of armor?`5\"");
			legacy_addnav("36","runmodule.php?module=orchard&op=1");
			legacy_addnav("37","runmodule.php?module=orchard&op=2");
			legacy_addnav("38","runmodule.php?module=orchard&op=3");
			legacy_addnav("39","runmodule.php?module=orchard&op=4");
			legacy_addnav("40","runmodule.php?module=orchard&op=5");
			legacy_addnav("41","runmodule.php?module=orchard&op=6");
			legacy_addnav("42","runmodule.php?module=orchard&op=7");
			legacy_addnav("43","runmodule.php?module=orchard&op=8");
			legacy_addnav("44","runmodule.php?module=orchard&op=9");
			legacy_addnav("45","runmodule.php?module=orchard&op=10");
		break;
	}
}
?>