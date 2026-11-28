<?php
function musicshop_story(){
	musicshop_musicheader ();
	legacy_blocknav ("village.php");
	$race=e_rand(11,20);
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['race']=$race;
	$racechoice=legacy_translate_inline(array("","Dwarf","Imp","Dark Elf","Felyne","Drow","Troll","Human","Storm Giant","Halfling","Gnome"));
	$allprefs['bellstory']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`%'As you recall, `2Transic`% became my teacher and guide in the world of music.");
	output("And this is the world that saved me from shunning light and happiness. It's no surprise that we eventually fell in love.'");
	output("`n`n'Our wedding was simple and small; few family members came. Rather a collection of fellow musicians witnessed our union.");
	output("I won't lie to you, there has never been such wondrous joy in the air like the music that was played at our wedding.");
	output("It was a moment when I let all the dark thoughts in my past wash away forever and I embraced the two greatest loves of my life; `2Transic`% and Music.'");
	output("`n`n'Those bells that adorn my door? They topped our cake, held on a wonderful little trellis. The wind would blow across the cake and the bells would ring.");
	output("We would kiss. I was never happier in my life.'`n`n`QShe pauses for a second, smiling, immersed in memory.");
	output("`n`n`%'Of course, our wedding was something held only in the highest scorn from the members of my home community.");
	output("It never crossed my mind to care. I should have known better.'`n`n'Little did I realize that the governing body of my hometown had been infiltrated by a %s of pure evil.",$racechoice[legacy_num($race)-10]);
	output("I know, it doesn't make sense to me how it could happen either, but it did. He stirred the people against my marriage and it became a rallying point for their hatred.");
	output("Soon enough, they attacked my home and burned it to the ground. `2Transic`% and I were pursued across the countryside until we were able to take a stand.");
	output("We would have been killed instantly if it hadn't been for the help of a band of outcast elves.");
	output("Together we fought off the evil attack, but both `2Transic`% and I received grave wounds from an archer's arrows.");
	output("`2Transic`% died just an arm's length away from me, and my hand held his til the last.'`n`n'I would have died too, had it not been for the bells that I wore covered under my shirt.");
	output("The second bell deflected the arrow just enough to save my life.'`n`n'When I was recovering, I finally had a chance to thank the outcast elves that had saved my life.");
	output("It was then that I learned the truth.`n`n'Those elves that saved my life and desperately tried to save the life of my husband... were my parents.'`n`n");
	legacy_addnav("Amleine's Story Continues","runmodule.php?module=musicshop&op=continue2");	
}
?>