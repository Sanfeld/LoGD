<?php
function musicshop_amleine(){
	musicshop_musicheader ();
	legacy_blocknav ("village.php");
	$animal=e_rand(1,10);
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['animal']=$animal;
	$anichoice=legacy_translate_inline(array("","penguin","dog","cat","frog","platypus","hummingbird","duck","scorpion","monkey","horse"));
	$allprefs['amleine']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`%'Well, since you asked, I'd be more than happy to share my story with you.'");
	output("`n`n'Essentially, I was born to an elven family that was outcast for their interests in helping humans.");
	output("Although most elves do not struggle with helping other races, the community my parents lived in was particularly xenophobic.");
	output("In fact, it was considered a personal offense to all members of the community to give shelter to any non-elf that requested assistance.");
	output("It was because of the closed nature of our village that I, too, developed my own insensitivities to the fights and pains of those that have been oppressed.");
	output("When my parents wanted to help an injured dwarf that wandered by our home, I decided to take my own course of action.");
	output("I failed to uphold the values that my family had tried to instill in me and I reported my parents to the city elders.'");
	output("`n`n'\"Helping a dwarf!?!?\" cried the townselves, \"What would possess any decent elf to do such an ignorant act?\"'");
	output("`n`n'My parents were dismissed from the village, but I was given the opportunity to stay. And I stayed for what may have been years with a dark heart growing inside me.");
	output("I would have been lost to the world had it not been	the sounds of a human bard that came before my window playing a flute.");
	output("It was five simple notes that changed my life. I will never forget them.'`n`n`%Amleine`Q picks up the flute and begins to play you one of the most elegant songs...");
	output("and somehow, the song consists of only five notes. She puts the flute down and continues her tale.`n`n`%'He told me his name was `2Transic`% and he introduced me to his art, changing me forever.");
	output("It was as if someone opened the floodgates to clean out the stagnant cesspool that had become my heart. I was alive again; maybe for the first time actually.'");
	output("`n`n'So I gathered my pet %s and left the elven city to pursue a world more accepting of the good in sharing with others.",$anichoice[$animal]);
	output("Eventually, I mastered the flute and even surpassed `2Transic`% in skills. It was during my first performance of 'Evening Primrose Dance', a very complicated flute piece, that the ultimate change occurred.");
	output("My eyes shifted from the `qoak brown`% of my youth to the `@bright green`% that you see today.'`n`n'From that day forward, I was reborn as a Master Bard.'`n`n");
	legacy_addnav("Amleine's Story Continues","runmodule.php?module=musicshop&op=continues");
}
?>