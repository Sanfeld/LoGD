<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
$enter= httpget('enter');
$storename=legacy_get_module_setting("storename");
$header = legacy_color_sanitize($storename);
$owner= legacy_get_module_setting("owner");
$sex=legacy_get_module_setting("ownersex");
$dks=$session['user']['dragonkills'];
//page_header("Dragon Lore");
page_header("%s",$header);
$name=array("","`\$Red","`^Yellow","`!Blue","`&White","`)Black","`6Gold","`@Green");
$colorcode=array("","red","yellow","blue","white","black","gold","green");

///changed line below from 7 to 8 to see if it makes the count correct next time.
for ($i=1;$i<=8;$i++) {
	$count = legacy_num($count) + legacy_num( legacy_num(legacy_get_module_pref("scale".$j)));
	$j=legacy_num($i)+1;
}
$gemcost=legacy_get_module_setting("gemcost");
if ($op=="enter"){
	$dragweap=legacy_get_module_pref("dragweap");
	$dragarmor=legacy_get_module_pref("dragarm");
	output("`c`b%s`b`0`c`n",$storename);
	if ($enter==0){
		output("`@You enter a dimly lit shop full of dragon artifacts. You instantly realize that they are all authentic.");
		output("Sitting in the back of the room is a %sman smoking a pipe making beautiful smokey dragons that dance in the air.",legacy_translate_inline($sex>0?"wo":""));
		output("Slowly you approach. %se looks up and introduces %sself to you.",legacy_translate_inline($sex>0?"Sh":"H"),legacy_translate_inline($sex>0?"her":"him"));
		output("`n`n`%'Welcome,'`@ %she says. `%'My name is %s`%.",legacy_translate_inline($sex>0?"S":""),$owner);
	}
	output("`%%sHow can I help you?'`n`n`@",legacy_translate_inline($enter>0?"'":""));
	legacy_addnav("Ask About Dragons","runmodule.php?module=colordragons&op=dragons&op2=dnavs");
	output("You realize there are many things that you could learn here.  Will you ask about the Dragons? Or peraps you should ask about dragon scales.`n`n");
	legacy_addnav("Ask About Dragon Scales","runmodule.php?module=colordragons&op=scales");
	if ($dragweap==2 || $dragarmor==2) legacy_addnav(array("Ask About Your %s",legacy_translate_inline($dragweap=2?"Weapon":"Armor")),"runmodule.php?module=colordragons&op=showscales");
	elseif ($dragweap==3 || $dragarmor==3) legacy_addnav(array("Pick Up Your %s",legacy_translate_inline($dragweap=2?"Weapon":"Armor")),"runmodule.php?module=colordragons&op=showscales");
	elseif ($count>=4){
		output("Suddenly, you realize that this may be a good opportunity to show %s`@ all of your scales.`n`n",$owner);
		legacy_addnav("Show Dragon Scales","runmodule.php?module=colordragons&op=showscales");
	}
	legacy_addnav("Other");
}
if ($op=="showscales"){
	$dragweap=legacy_get_module_pref("dragweap");
	$dragarmor=legacy_get_module_pref("dragarm");
	$weapon=$session['user']['weapon'];
	$armor=$session['user']['armor'];
	$weaponatk=$session['user']['weapondmg'];
	$armordef=$session['user']['armordef'];
	$swordatk=legacy_get_module_setting("swordatk");
	$swordturns=legacy_get_module_setting("swordturns");
	$carmordef=legacy_get_module_setting("armordef");
	$carmortravel=legacy_get_module_setting("armortrav");
	$minlevel=legacy_get_module_setting("minlevel");
	output("`c`b%s`b`0`c`n",$storename);
	if (($dragweap==2 || $dragarmor==2) ||(($dragweap==3 || $dragarmor==3) && $session['user']['level']<$minlevel)){
		output("`%'Yes, I know you're anxious to get your %s, but if you keep asking me about it I will not have the time to complete it.  As I mentioned earlier, the spells needed to make the %s require my full attention.'",legacy_translate_inline($dragweap=2?"weapon":"armor"),legacy_translate_inline($dragweap=2?"weapon":"armor"));
		output("`n`n'In other words, quit bothering me! I will send you a letter when the weapon is ready for you to pick up.'");
	}elseif ($dragweap==3 || $dragarmor==3){
		output("`%'I'm very happy to see that you've returned.  I have something very special for you.'");
		legacy_addnav("Continue","runmodule.php?module=colordragons&enter=1&op=pickup");
		legacy_blocknav("runmodule.php?module=colordragons&enter=1&op=enter");
		legacy_blocknav("village.php");
	}elseif (($dragweap==1 && ($weapon!="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword" || $weaponatk!=$swordatk))||$dragweap==0){
		output("`@You take out your `^%s`@ dragon scales and show them to %s.",$count,$owner);
		output("`n`n`%'Yes, these are amazing.");
		if ($weapon=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword") output("I notice that your sword's magical powers have been corrupted.  I can make a new one for you.");
		if ($gemcost>0) {
			output("Now, if you can just show me that you've brought %s gem%s then I can make you the most amazing weapon you've ever seen... a `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`%.'",$gemcost,legacy_translate_inline($gemcost>1?"s":""));
			if ($session['user']['gems']<$gemcost) legacy_addnav("No, I don't have the `%Gems","runmodule.php?module=colordragons&op=enter");
			else legacy_addnav(array("Give Gem%s",legacy_translate_inline($gemcost>1?"s":"")),"runmodule.php?module=colordragons&op=gems");
		}else{
			output("Of course, the magic required to turn your dragon scales into a sword takes some time to weave.  I will have your `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`% ready soon.'");
			legacy_addnav("Give the Scales","runmodule.php?module=colordragons&op=convert");
		}
	}elseif ($dragarmor==1 && ($armor!="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail" || $armordef!=$carmordef)||$dragarmor==0){
		if ($count<5) {
			output("`%'Although I can convert four dragon scales into a `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`%, I need at least five dragon scales to make `\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail`%.");
			output("Please come by when you obtain one more dragon scale.'");
		}else{
			output("`@You take out your `^%s`@ dragon scales and show them to %s.",$count,$owner);
			output("`n`n`%'Yes, these are amazing.");
			if ($armor=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail") output("I notice that your armor's magical powers have been corrupted.  I can make a new set of armor for you.");
			if ($gemcost>0) {
				output("Now, if you can just show me that you've brought %s gem%s then I can make you the most amazing armor you've ever seen... `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Scale Mail`%.'",$gemcost,legacy_translate_inline($gemcost>1?"s":""));
				if ($session['user']['gems']<$gemcost) legacy_addnav("No, I don't have the `%Gems","runmodule.php?module=colordragons&op=enter");
				else legacy_addnav("Give the Gems","runmodule.php?module=colordragons&op=gems");
			}else{
				output("Of course, the magic required to turn your dragon scales into armor takes some time to weave.  I will have your `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Scale Mail`% ready soon.'");
				legacy_addnav("Give the Scales","runmodule.php?module=colordragons&op=convert");
			}
		}
	}else output("`%'I see that you carry a `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`% and wear `\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail`%.  There is not much more I can for you at this time.'");
	legacy_addnav("Return to the Storefront","runmodule.php?module=colordragons&enter=1&op=enter");
}
if ($op=="gems"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`@You hand over the `%%s gem%s`@ to %s.",$gemcost,legacy_translate_inline($gemcost>1?"s":""),$owner);
	if ($gemcost>1) output("%se counts them out.",legacy_translate_inline($sex>0?"Sh":"H"));
	output("`n`n`%'Now, I will take your dragon scales and get to work making your magic artifact.'");
	legacy_addnav("Give the Scales","runmodule.php?module=colordragons&op=convert");
	legacy_blocknav("village.php");
	$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gemcost);
}
if ($op=="convert"){
	$minlevel=legacy_get_module_setting("minlevel");
	$dragweap=legacy_get_module_pref("dragweap");
	$weapon=$session['user']['weapon'];
	$weaponatk=$session['user']['weapondmg'];
	$swordatk=legacy_get_module_setting("swordatk");
	output("`c`b%s`b`0`c`n",$storename);
	output("`@You hand over all your dragon scales to %s.",$owner);
	output("%se looks them over carefully and smiles at you.",legacy_translate_inline($sex>0?"Sh":"H"));
	output("`n`n`%'Yes, these are excellent and will make the most amazing");
	//reset all the dragon scales to zero
	for ($i=0;$i<=6;$i++) {
		$j=legacy_num($i)+1;
		legacy_set_module_pref("scale".$j,0);
	}
	if (($dragweap==1 && ($weapon!="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword" || $weaponatk!=$swordatk))||$dragweap==0){
		output(" weapon you will ever wield.  However, such a weapon is not easy to wield.");
		if ($session['user']['level']>=$minlevel) output("You will be able to pick up the weapon up tomorrow.  However, you must be over level `^%s`% to pick it up so if you kill the dragon before you come back you will have to wait to wield it. I will send you a letter as confirmation when your weapon is ready for pickup.'",$minlevel); 
		else output("I will have the weapon finished at the beginning of one of the next days, but you will need to be at least level `^%s`% before you can pick it up. I will send you a letter confirming when the weapon is ready.'",$minlevel);
		legacy_set_module_pref("dragweap",2);
	}else{
		output(" armor you will ever wear.  However, such armor is not easy to wear comfortably.");
		if ($session['user']['level']>=$minlevel) output("You will be able to pick up the armor up tomorrow.  However, you must be over level `^%s`% to pick it up so if you kill the dragon before you come back you will have to wait to wear it. I will send you a letter as confirmation when your armor is ready for pickup.'",$minlevel); 
		else output("I will have the armor finished at the beginning of one of the next days, but you will need to be at least level `^%s`% before you can pick it up. I will send you a letter confirming when the armor is ready.'",$minlevel);
		legacy_set_module_pref("dragarm",2);
	}
}
if ($op=="pickup"){
	output("`c`b%s`b`0`c`n",$storename);
	if(legacy_get_module_pref("dragweap")==3){
		$swordturns=legacy_get_module_setting("swordturns");
		$swordatk=legacy_get_module_setting("swordatk");
		if ($swordturns>0){
			output("`%'Here is your sword.  I must warn you of a couple things though.  The `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`% is very finely balanced such that it functions as a sword yet still contains magic.");
			output("If at anytime your sword is modified in any way, it will lose its magical power.  In other words, if the name of the weapon changes or the attack of it is ever different than it is now, you will lose the gift that it gives you.");
			output("Why does it matter? Because, in addition to having an attack of `^%s`%, it will give you `^%s `@additional turn%s`% every newday.'",$swordatk,$swordturns,legacy_translate_inline($swordturns>1?"s":""));
		}else output("`%'Here is your sword; an attack of `^%s`%. I doubt you will ever find a weapon that will serve you better.'",$swordatk);
		output("`n`n'The weapon has no value to any store owner because I have magically tied the sword to you.  At the most, a vendor will give you `^one gold`%  for the weapon if you ever try to sell it.'");
		$session['user']['weapon']="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword";
		$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($session['user']['weapondmg']);
		$session['user']['weaponvalue']=1;
		$session['user']['weapondmg'] =$swordatk;
		$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num($swordatk);
		legacy_set_module_pref("dragweap",1);
	}else{
		$armortrav=legacy_get_module_setting("armortrav");
		$armordef=legacy_get_module_setting("armordef");
		if ($armortrav>0 && is_module_active("cities")){
			output("`%'Here is your armor.  I must warn you of a couple things though.  `\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail`% is very finely balanced such that it functions as armor yet still contains magic.");
			output("If at anytime your armor is modified in any way, it will lose its magical power.  In other words, if the name of the armor changes or the defense of it is ever different than it is now, you will lose the gift that it gives you.");
			output("Why does it matter? Because, in addition to having a defense of `^%s`%, it will give you `^%s `@additional travel turn%s`% every newday.'",$armordef,$armortrav,legacy_translate_inline($armortrav>1?"s":""));
		}else output("`%'Here is your armor; a defense of `^%s`%. I doubt you will ever find another suit of armor that will serve you better.'",$armordef);
		output("`n`n'The armor has no value to any store owner because I have magically tied it to you.  At the most, a vendor will give you `^one gold`%  for the armor if you ever try to sell it.'");
		$session['user']['armor']="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail";
		$session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($session['user']['armordef']);
		$session['user']['armorvalue']=1;
		$session['user']['armordef'] =$armordef;
		$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num($armordef);
		legacy_set_module_pref("dragarm",1);
	}
	legacy_addnav("Return to the Storefront","runmodule.php?module=colordragons&enter=1&op=enter");
}
if ($op=="scales"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'Dragon scales are one of the most precious resources in the kingdom.  They are stronger than any material in existence. Of course, obtaining one is no small task.");
	output("You see, dragons don't give their scales away, even if you ask nicely.'`n`n");
	output("'You will collect a dragon scale every time you kill a dragon of a color you have never defeated before.");
	output("Once you have collected at least 4 different colored scales you should come back and show them to me.'`n`n");
	output("'Not only do dragon scales have amazing hardness, they also have inherent magical powers.");
	if (($session['user']['weapon']=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword"&&legacy_get_module_pref("dragweap")==1&&$session['user']['weapondmg']==legacy_get_module_setting("swordatk")) && ($session['user']['armor']=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail"&&$session['user']['armordef']==legacy_get_module_setting("armordef")&&legacy_get_module_pref("dragarm")==1)){
		output("However, I notice that you have a %s`% and wear %s`%.  There's not much more I can do with dragon scales for you at this time.'",$session['user']['weapon'],$session['user']['armor']);
	}else{
		if ($gemcost>0) output("Bring me %s gem%s when you have the dragon scales",$gemcost,legacy_translate_inline($gemcost>1?"s":""));
		else output("Bring the dragon scales to me when you've collected enough of them"); 
		output(" and I will be able to create an amazing magical artifact for you.'");
		output("`n`n'I know you have questions like `#'What kind of artifact' `% and `#'What magical powers do they have'`% and the like, but you will have to wait for those answers.'");
	}
	legacy_addnav("Return to the Storefront","runmodule.php?module=colordragons&enter=1&op=enter");
}
if ($op2=="dnavs"){
	if ($dks>legacy_get_module_setting("drag1")) legacy_addnav("Dragons");
	legacy_addnav("`\$Red Dragons","runmodule.php?module=colordragons&op=red&op2=dnavs");
	for ($i=1;$i<=6;$i++) {
		$j=legacy_num($i)+1;
		$dname=$name[$j];
		$color=$colorcode[$j];
		if ($dks>=legacy_get_module_setting("drag".$j)) legacy_addnav(array("%s Dragons",$dname),"runmodule.php?module=colordragons&op=$color&op2=dnavs");
	}
	legacy_addnav("Other");
	legacy_addnav("Return to the Storefront","runmodule.php?module=colordragons&enter=1&op=enter");
}
if ($op=="dragons"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'There are many species of dragons that live in this kingdom; each with their own color and each having different powers.");
	if ($dks<legacy_get_module_setting("drag7")) output("I can only tell you about the dragons that you are worthy of fighting.  When you have showed greater power, come back I will tell you about other dragons.");
	output("Which would you like to learn more about today?'");
}
if ($op=="red"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'The youngest species of dragons is the `\$Red Dragon`%. Although they are young, they should not be confused for weak.'`n`n");
	output("'The `\$Red Dragons`% are found mainly in mountainous regions, usually in volcanic areas with deep caves. Although `\$Red Dragons`% find such terrain comforting, you will need");
	output("to reach deep for the strength to persevere into their lair.'`n`n");
	output("'I am sure you have already guessed the primary weapon of the `\$Red Dragon`% is it's breath weapon; a cone of `\$Fire`%.");
	if (legacy_get_module_setting("breathchance")<50) output("Although it is rare to encounter a dragon old enough to breath fire,");
	else output ("Firebreathing dragons are becoming more common in this region so");
	output ("great caution should be taken when encountering any dragon.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=red&op2=dnavs");
}
if ($op=="yellow"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'Few warriors go against `^Yellow Dragons`% without being full prepared.  Even fewers survive an encounter with one.'");
	output("`n`n'`^Yellow Dragons`%  are more adventurous than the younger `\$Red Dragons`% and can be found in a wider range of terrains. Although they favor areas close to the open plains,");
	output("`^Yellow Dragons`% have been seen ranging into the deep forest if food is sparse.'");
	output("`n`n'The `^toxic gas`% that they use as their breath weapon can cause paralysis almost instantly.  Beware of the `^Yellow Dragon`%.  I don't want that to be the last warning you ever hear.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=yellow&op2=dnavs");
}
if ($op=="blue"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'The best advice that you will ever receive about `!Blue Dragons`% is to never attack one while dressed in metal.");
	output("The `!Blue Dragon's`% breath weapon is the most erratic and unpredictable of all dragons for they harness electricity to breath `!lighting bolts`%.'");
	output("`n`n'You will find these dangerous creatures in the deepest deserts.  They thrive in the desolate places of the Earth. This has made them very dangerous.");
	output("`!Blue Dragons`% have no fear and will fight to the death rather than surrender.'");
	output("`n`n'Because hunting can be difficult in the desert, these dragons have great endurance and can fly for many hours without tiring.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=blue&op2=dnavs");
}
if ($op=="white"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'Dress warmly.  Too many dragonslayers learn this as their last lesson. `&White Dragons`% are creatures of the cold.  You will rarely encounter one of them in the warmer climates.'");
	output("`n`n'What breath weapon compliments a creature of the cold better than a `&Cone of Ice`%? The ice pierces armor as easily as a sliver pierces the unprotected flesh.'");
	output("`n`n'I once held an ice crystal from a `&White Dragon`% in my hand.'`@ %se shows you his palm and you see a deep scar. `%'I show you that to teach you one thing.  Ice does more than cut. It also burns.'",legacy_translate_inline($sex>0?"Sh":"H"),$owner);
	legacy_blocknav("runmodule.php?module=colordragons&op=white&op2=dnavs");
}
if ($op=="black"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'Are you ready to travel to the fetid swamps of the land? Ah, I see you are.  Then you will likely encounter a `)Black Dragon`%.  They make their lairs in the dangerous depths of the wetlands.'");
	output("`n`n'Even more concerning than the difficulty of reaching their lair is the evil disposition of the `)Black Dragons`%. Do you think you will receive mercy? There is no honor in the heart of the `)Black Dragon`%.");
	output("Instead you will find an `)acid`% more powerful than any that the greatest of alchemists can produce.  Very few corpses are found after a `)Black Dragon`% attacks.  Instead, there is armor in a pile of goo.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=black&op2=dnavs");
}
if ($op=="gold"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`%'Although no dragon is more evil than the `)Black Dragon`%, there is a dragon in opposition to it.  The `6Gold Dragon`% is recognized as one of the greatest defenders of peace and justice.");
	output("`%However, do not become confused.  The `6Gold Dragon`% does not necessarily believe that the laws of man represent all that is good.  Although a `6Gold Dragon`% will not attack without provocation, that does not mean it will not defend itself when needed.'");
	output("`n`n'`6Gold Dragons`% have the widest range of all dragons and can be found almost anywhere.  In addition, their breath weapon is `\$Fire`%, but do not be deceived. Not only does the fire of a `6Gold Dragon`% burn, but it doesn't stop until the dragon consumes its meal.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=gold&op2=dnavs");
}
if ($op=="green"){
	output("`c`b%s`b`0`c`n",$storename);
	output("`@Before %s`@ begins to speak you see %s begin to shiver.  After a couple of minutes, %she regains his composure.",$owner,legacy_translate_inline($sex>0?"her":"him"),legacy_translate_inline($sex>0?"s":""));
	output("`n`n`%'I'm sorry. There are some things that are not talked about lightly.  The most dangerous dragon you will ever encounter is the `@Green Dragon`%.");
	$sql = "SELECT name,acctid FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='colordragons' and setting='dks7' and value ='1'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$rows=db_num_rows($result);
	$kill = $row['name'];
	$acctid = $row['acctid'];
	if ($rows==0) output("In fact, there has never been a warrior that has successsfully killed a `@Green Dragon`%.'");
	elseif ($rows==1){
		if ($acctid=$session['user']['acctid']) output("In fact, there is only one warrior to have successfully killed a `@Green Dragon`%.'`@ %se looks at you with a bit of awe. `%'That person, of course, is you.'",legacy_translate_inline($sex>0?"Sh":"H"));
		else output("In fact, %s`% is the only warrior to have ever killed a `@Green Dragon`% and lived to tell about it.'",$kill);
	
	}
	elseif ($rows<=10) output("To date, there have only been %s warriors to have killed a `@Green Dragon`% and lived to tell about it.'",$rows);
	else output("Only the greatest of warriors can claim to have a `@Green Dragon Scale`% in their trophy case.'");
	output("`n`n'`@Green Dragons`% are masters of the forest. Their breath weapon is `\$Fire`%. If you are wise, you will not tempt fate and seek to fight a `@Green Dragon`% without all your resources gathered around you.'");
	output("`n`n'I cannot speak any more of `@Green Dragons`%.  It is up to you to discover your fate when you encounter one.'");
	legacy_blocknav("runmodule.php?module=colordragons&op=green&op2=dnavs");
}
//Bio Information starts here
if ($op=="dragonbio"){
	$userid = httpget("user");
	$strike = false;
	page_header("Dragon Kills");
	$j=0;
	for ($i=0;$i<=6;$i++) {
		$j=legacy_num($i)+1;
		$scales = legacy_num($scales) + legacy_num( legacy_num(legacy_get_module_pref("scale".$j,"colordragons",$userid)));
	}
	$dragname=array("","`\$Red","`^Yellow","`!Blue","`&White","`)Black","`6Gold","`@Green");
	$scalesarray=array("","`\$~Red","`^~Yellow","`!~Blue","`&~White","`)~Black","`6~Gold","`@~Green");
	if ($userid==$session['user']['acctid'] || legacy_get_module_setting("dragonbio")==1){
		$color= legacy_translate_inline("Color Dragon");
		$number = legacy_translate_inline("Number of Kills");
		output("`n`b`c`0Dragon Kill Record`c`b`n");
		legacy_rawoutput("<table border='0' cellpadding='1' cellspacing='1' align='center' bgcolor='#999999'>");
		legacy_rawoutput("<tr class='trhead'><td>$color</td><td>$number</td></tr>");
		for ($i=8;$i>=2;$i--) {
			$j=legacy_num($i)-1;
			$number = legacy_get_module_pref("dks".$j,"colordragons",$userid);
			if ($number>0) {
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
				output_notl("%s`0",$dragname[$j]);
				legacy_rawoutput("</td><td>");
				output_notl("`c`b`Q%s`c`b`0",$number);
				legacy_rawoutput("</td></tr>");
				$total= legacy_num($total) + legacy_num($number);
			}
		}
		$totalkills= legacy_translate_inline("Total Kills");
		legacy_rawoutput("<tr class='trhilight'><td>");
		output_notl("`%%s`0",$totalkills);
		legacy_rawoutput("</td><td>");
		output_notl("`c`b`Q%s`c`b`0",$total);
		legacy_rawoutput("</td></tr>");
		legacy_rawoutput("</table>");
	}
	if ($userid==$session['user']['acctid']){
		if ($scales==0) output ("`n`n`cYou currently do not have any Dragon Scales`c");
		else{
			output("`n`n`cYou have the following Dragon Scale%s:`c",legacy_translate_inline($scales>0?"s":""));
			output_notl("`n`c");
			for ($i=8;$i>=2;$i--) {
				$j=legacy_num($i)-1;
				$scalec=$scalesarray[$j];
				if (legacy_get_module_pref("scale".$j)==1) output("%s~`0`n",$scalec);
			}
			output_notl("`c`n");
		}
	}
	$return = httpget('return');
	$return = cmd_sanitize($return);
	$return = substr($return,legacy_num(strrpos($return,"/"))+1);
	tlschema("nav");
	legacy_addnav("Return whence you came",$return);
	tlschema();
	legacy_blocknav("village.php");
}
//Hof Starts here
if ($op == "hof") {
  include("modules/colordragons/colordragons_hof.php");
}
villagenav();
page_footer();
?>