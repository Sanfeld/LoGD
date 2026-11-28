<?php
/* Mayors House  29April2005
   Author: Robert of Maddrio dot com
   Converted from 097 for use with v1.0
   This WILL expand in future updates
*/
require_once("lib/commentary.php");
require_once("lib/villagenav.php");
//tlschema("mayor");

function mayor_getmoduleinfo(){
	$info = array(
	"name"=>"Mayors House",
	"version"=>"1.2",
	"author"=>"`2Robert",
	"category"=>"Not Releasable",
	"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=803",
	"settings"=>array(
		"Mayors House - Settings,title",
		"where"=>"Where is the Mayors House located?,location|".getsetting("villagename", LOCATION_FIELDS),
		"clerk"=>"What Race is the town clerk?,|Troll",
		"clerkname"=>"What is the town clerk name?,|Teddy",
		"forumurl"=>"URL for this games LotGD forum?,|http://www.mywebsite.com/forum",
		"notice1"=>"Have a town notice to post?,| none at the moment - all is well",
		"notice2"=>"Have a second notice to post?,| none at the moment - all is well",
		"staff"=>"Main Admin for this game?,|Admin Robert ",
		"staff1"=>" Admin for this game?,|Admin:  ",
		"staff2"=>" Moderators for this game?,|Moderators:  ",
		),
	);
	return $info;
}

function mayor_install(){
	if (!is_module_active('mayor')){
		output("`^ Installing module Mayor's House `n");
	}else{
		output("`^ Up Dating module Mayor's House`n");
	}
	///module_addhook("village");
	module_addhook("moderate");
        module_addhook("gardens");
    return true;
}
function mayor_uninstall(){
	output("`n`Q Uninstalling Mayor's House Module.`n");
	return true;
}

function mayor_dohook($hookname,$args){
	switch($hookname){
	case "newday-runonce":
		$key = array_rand($vloc);
		legacy_set_module_setting('place',$key);
		break;
	case "village":
		$where = legacy_get_module_setting('where');
		tlschema($args['schemas']['fightnav']);
		legacy_addnav($args['fightnav']);
		tlschema();
		legacy_addnav("Mayor's House","runmodule.php?module=mayor");
		break;
        case "gardens":
                legacy_addnav("Orchards and Orchids");
		legacy_addnav("`b`%K`!alisiin's `%C`!ottage`b","runmodule.php?module=mayor");
		break;
	case "moderate":
		$args['mayor'] = 'Mayors House';
		break;
    }
return $args;
}

function mayor_run(){
    global $session;
    $op = httpget('op');
    $from = "runmodule.php?module=mayor&";
    $clerkrace = legacy_get_module_setting("clerk");
    $clerkname = legacy_get_module_setting("clerkname");
    $forumurl = legacy_get_module_setting("forumurl");
    $notice1 = legacy_get_module_setting("notice1");
    $notice2 = legacy_get_module_setting("notice2");
    $staff = legacy_get_module_setting("staff");
    $staff1 = legacy_get_module_setting("staff1");
    $staff2 = legacy_get_module_setting("staff2");
    page_header("Mayors House");
    output("`c<font size='+1'>`3 Mayors House</font>`c`0",true);
    legacy_addnav(" Navigation ");
    legacy_addnav("(G) Return to Gardens","gardens.php");
    villagenav();
    legacy_addnav(" Game Info ");
    legacy_addnav("(S) Staff List",$from."op=staff");
    legacy_addnav(" Dragonkill Rewards ");
    legacy_addnav("(1) Available From Beginning",$from."op=firstlevel");
    legacy_addnav("(2) Available After 5 DK",$from."op=secondlevel");   
    legacy_addnav("(3) Available After 10 DK",$from."op=thirdlevel"); 		   
    legacy_addnav("(4) Available After 20 DK",$from."op=fourthlevel");    
    legacy_addnav("(5) Available After 25 DK",$from."op=fifthlevel");
    legacy_addnav("(6) Available After 50 DK",$from."op=sixthlevel");  
    legacy_addnav("(7) Available After 75 DK",$from."op=seventhlevel");
    legacy_addnav("(8) Available After 100 DK",$from."op=eighthlevel");
    legacy_addnav("(9) Available After 125 DK",$from."op=ninthlevel");
    legacy_addnav("(A) Available After 150 DK",$from."op=tenthlevel");
    legacy_addnav("(B) Available After 200 DK",$from."op=eleventhlevel");
    legacy_addnav("(C) Available After 300 DK",$from."op=twelfthlevel");
    legacy_addnav("(D) Available After 500 DK",$from."op=thirteenthlevel");
    legacy_addnav("(E) Available After 1000 DK",$from."op=fourteenthlevel");  
    
    legacy_addnav(" Game Info ");
    legacy_addnav("(T) Forest Guild Info",$from."op=forestguild");
    legacy_addnav("(I) Item System Info",$from."op=itemsystem");
    legacy_addnav("(Q) Signet Series Maps",$from."op=signets");
    legacy_addnav("(W) Clan Wars Info",$from."op=clanwar");
    legacy_addnav("(R) Dragon Eggs Research",$from."op=dragoneggs");
    legacy_addnav("(X) `\$C`^o`Ll`&o`)r`6e`@d `7Dragons",$from."op=colordragons");
    legacy_addnav("(Y) Donation Incentives",$from."op=incentives");
    legacy_addnav("(L) Changelog",$from."op=changes");
       
    
if ($op==""){
output("`n`n`2 You walk a path that leads up a small Hill, overlooking the village is the Mayors House. ");
output(" There is flowerbeds and topiary hedges along the way.`n`n");
output(" Upon entering the Mayor's House you find a place for towns people and Dragon Slayer's ");
output(" to tell of the trouble's they encounter within the Village or Forest `n`n");
output(" You notice the clerk behind the counter is a %s. `n",$clerkrace);
output(" %s the %s say's you also can make a *`q Petition for Help `2* elsewhere if public viewing is not best. ",$clerkname,$clerkrace);
output("  He also suggests that you read the `q MoTD `2 for the latest realm info.`n`n");
output("`q Town Notice: `#The forum for this LotGD is found at: %s `n`n",$forumurl);
output("`# Town Notice 1: `# %s `n`n `#Town Notice 2: %s",$notice1,$notice2);
//output("`# Town Notice 2: `# %s `n`n",$notice2);
addcommentary();
output("`n`b`^As you approach the clerk to report a game error...`b`n");
viewcommentary("mayor","`^Found a problem?`3",20,"reports");
}
if ($op=="staff"){ 
output("`n`^ You inquire about the Admin for this game, `n the clerk says the following are on staff here, `n`n`0 %s `n %s `n`0 %s ",$staff,$staff1,$staff2);
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="forestguild"){
legacy_rawoutput("<big>");
output("`b`c`t Info about The `GForest `tGuild`c`n`b");
legacy_rawoutput("</big>");
output("`b`t The Forest Guild is new, and is completely unique to this Realm, so a few words about how it all works...`n`n");
output("`t The Forest Guild is found in the Forest - of course - and is rather complex, but you can get many good things there.`n");
output("`t In order to make use of the Forest Guild, you must first obtain access to the various Guilds that make up The Forest Guild.  This can be accomplished in ");
output("`t several ways:`n`n");
output("`t You can purchase Certificates to the various Guilds from Vixen's Guild Shop, in Elemenia.`n");
output("`t You may be lucky enough to chance on some of these Certificates in your adventures as well.`n");
output("`t The best way to gain access is to stand against Guildmistress Sabriana in battle, and defeat her.  She will not fall easily.`n`n");
output("`t You can battle Sabriana once per gameday, up to three times per dragonkill cycle, and as long as you are Level 12 or below in your dragonkill cycle.");
output("`t You may battle her a second time in the same day, if you are lucky enough to obtain a `^M`Gistress `QBattle `tCertificate.`n");
output("`t Using the `^M`Gistress `QBattle `tCertificate - gains you another change to fight her in the same gameday, but it still counts against your three-per-DK ");
output("`t limit.  If you beat her, she will grant you access, for ten days, to a Guild of her choosing.  You also get `^gold, `Vgems, `#experience points, `tand ");
output("`QValor `^Tokens `t for beating the Guildmistress.`n`n");
output("`t The Guilds all specialize in different areas, and each demands its own form of payment for their services.  Some require `^gold `t in payment, others");
output("`t require `Vgems, `\$favor, `Qtorments/`#bragging turns, `@turns, `tand two of them require payment in the form of ALL your remaining `\$PVP fights. ");
output("`t Additionally, one of them, `%The Gem Mining Guild, `trequires payment in the form of `^gold `tAND `#experience points.`n`n");
output("`t Each Guild has it's own teacher, and each has several different possible outcomes, none of them really negative...the few negative outcomes are made up for ");
output("`t and in fact result in a net positive, and are very rare.  Usually, you get a good outcome here.`n`n");
output("`t The various Guilds are as follows: `RCharm, `4Battle, `3Defense, `@Apothecary, `VWisdom, `\$Chapel, `7Afterlife, `GStamina, `^Gold Mining, `%Gem Mining, ");
output("`EPVP, `2Travel, `QValor, `&Ethics, `LTactics.`t  Additionally, you may gain access to `#Fensalir.  `tThis is the place you MOST want access to, because");
output("`#Fensalir `tgrants access to other Guilds OF YOUR CHOICE, for a random number of days, from 5 to 10 days.  No, you can't choose more access to `#Fensalir!!  ");
output("`t  Nice try, though...`n`n  You may talk to Guildmistress at any time to find out how many uses you have with each Guild.  She will also tell you how many `\$torments `tor `#bragging turns`t you have available.`n");
output("`tOnce you have used a Guild for the day, the navigation for that Guild will disappear, so that you cannot visit again in that day.`n");
output("`tWhether or not you visit a Guild in a given day, the amount of days you have left with that Guild will decrease by one, as the Guild access is not number of visits, but rather number of days you have access.`n`n");
output("`tYou can become a teacher of one of the Guilds when you attain 500 dragonkills..if a slot is available.  As of this writing, many slots ");
output("`t are available.  You are requested to pick a Guild whose teacher is the same gender your character is - I do not want to rewrite a lot of code!!  ");
output("`t Also, there are five Guilds whose teachers cannot be replaced as they add flavor to the module.  Those are `VWell of Wisdom, `%Gem Mining Guild, ");
output("`EPVP Guild, `QValor Guild, `tand `#Fensalir.  `tAlso, if you are the teacher of a Guild, you and you alone will encounter a substitute teacher when you visit ");
output("`tthat Guild, as it looks a little silly to be talking to yourself.  All other players will see you.`n`n");
output("`t The Guilds are named, generally, for the area in which they specialize.  A note about `&Ethics...`tif you are `\$Evil`t this Guild WILL lower, rather than ");
output("`t raise...your alignment.  So that is basically it.  It took a lot of work to do the module, and there IS a planned expansion...more on that in Changelog.`b");
legacy_blocknav($from."op=forestguild");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="itemsystem"){
legacy_rawoutput("<big>");
output("`b`c`# Info about The Item System`c`n`n`b");
legacy_rawoutput("</big>");
output("`b`# The Item System is somewhat complicated, so this is basically how it works, and a list of the avialable items and what they do...`n`n");
output("`# The Item System has several components.  The first is your Backpack.  This is where you can see the items you currently have.  Many Items can");
output("`# be activated from your backpack.`n`n The second component is The Traveler's Shack.  It can be found in `RT`\$h`Ve `^G`Qa`&r`@d`Le`en`Gs`#.  There you can");
output("`# buy or sell extra provisions.  You can only buy food items, and the Stats Book is also available here.  I recommmend getting one!  You can also sell many");
output("`# items you have too many of or just don't need or want.  The Shack will not buy everything, only certain things.`n`nThe Stats Book is a most-useful Item, it");
output("`# gives you a wealth of information about your character.  Once you have this Item, you can use it as often as you like, you will not ever need to buy another.`n`n");
output("`# The third component is unique to this realm...`^T`Qh`^e `QV`^a`Ql`^i`Qa`^n`Qt `^V`Qi`^x`Qe`^n`#.  You can buy most Items available in the game from her shops.  ");
output("`# There are five `^V`Qi`^x`Qe`^n`# Shops in the Empire, each selling a different set of Items.  Her Guild Shop is in Elemenia, and sells Items useful for `tThe");
output("`# `GForest `tGuild`#.  Her Potion Shop is in Mageville.  You guessed it, she sells most of the Potions.  Her Voucher Shop is in Willow Grove, and it sells");
output("`# Vouchers and Search Passes.  Her Armory is in Zionith, and she sells weapons and armor better than those you can buy from MightyE and Pegasus.  Lastly, her");
output("`# main shop is in Brazoria, and she sells various and sundry other items...sort of an overflow.`n`n  `^V`Qi`^x`Qe`^n`#, like any other store, sometimes runs");
output("`# out of certain items.  If she is out of an Item you want, you will have to wait until another day, when she gets the item back in stock.  You cannot sell");
output("`# Items to Vixen, you can only buy them.  Also...you can only buy from her with an alternate currency known as `^Valor `QTokens`#.  She accepts no other form");
output("`# of payment.  You can obtain `^Valor `QTokens`# throughout the Empire...by doing valorous things!`n`n  A listing of all the various Items available in the");
output("`# Empire can be found using the link on the left for Items List.`b");
legacy_blocknav($from."op=itemsystem");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
legacy_addnav("(I) Items List",$from."op=itemslist");
}

if ($op=="itemslist"){
legacy_rawoutput("<big>");
output("`b`c`# List of Available Items in the Empire`c`b`n");
legacy_rawoutput("</big>");
output("`b`1Blue Crystal`t This item is given by `@Zeratul`t and is used at his shop.`n");
output("`\$Red Crystal`t This item is given by `@Zeratul`t and is used at his shop.`n");
output("`2Green Crystal`t This item is given by `@Zeratul`t and is used at his shop.`n");
output("`&White Crystal`t This item is given by `@Zeratul`t and is used at his shop.`n");
output("`)Black Crystal`t This item is given by `@Zeratul`t and is used at his shop.`n`n");
output("`%Pet Food`t This restores your pet's turns for the day.  Buy/Sell at The Traveler's Shack.`n");
output("`2Fairy Dragon Food`t This restores your fairy dragon's turns for the day.  Buy/Sell at The Traveler's Shack.`n");
output("`QFeed Bag`t This restores your mount's turns for the day.  You may only have one at a time.  Buy at The Traveler's Shack.`n`n");
output("`\$Red Bull`t Awards an extra turn or three.`n");
output("`!Water of Life`t Awards an extra permanent hitpoint.  Can carry only one at a time..`n");
output("`#Moon Dew`t Replenishes Specialty Uses.  Does not work with RAGE/MANA Specialties`n");
output("`2Herbs`t Increases your knowledge about your Specialty.`n");
output("`QT`&r`qa`&i`2l `&M`Qi`&x`t Awards an extra travel or three.`n");
output("`3Potion of Protection`t Awards an extra Defense Point.  Can only carry one at a time.`n");
output("`\$Fruit of Fury`t Awards an extra Attack Point.  Can only carry one at a time`n");
output("`qBurnt Offering`t Awards extra `\$Favor`t.`n");
output("`QTorment Tonic`t Awards an extra torment/bragging turn or three.`n");
output("`\$Draft `qof Living `\$Death`t Restores Soulpoints.  Use in Shades/Valhalla only!`n");
output("`%K`!ujitai `%T`!hrowing `%S`!tars`t Throwing Weapons used by `%K`!ujitai `%W`!arriors`t.  Battle use only.`n");
output("`\$De`4a`\$th `4D`\$ar`4t`\$s`t Throwing Weapons used by Minions of Darkness members`t.  Battle use only.`n");
output("`!Elixir of Intelligence`t Random EXP effects, both positive and negative.`n");
output("`%Sweet `&Tooth`t Awards an extra visits to Mystie's Sweets Shop.`n");
output("`&Skeleton `^Key`t Allows you to open more treasure chests at The Treasure Cave in Harlingen.`n");
output("`QMeal `\$Ticket`t Allows you to buy another meal at `@The `\$Witch's `QBrew`t.`n");
output("`QCarving Certificate`t Extra chances to carve pumpkins in Xanterra.`n");
output("`1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`t Extra chances to build snowmen in Aurora Borealis.`n");
output("`\$Qu`Qick `^Shot`t Random HP boost.  May not heal fully, or may heal beyond max HP.`n");
output("`@F`^i`@zz`^y L`@i`^f`@t`t Randon HP Boost up to max HP.  In-battle use only.  May not fully heal.`n");
output("`^Star Mist`t Gives knowledge of Skills outside of your Specialty.`n");
output("`#Ae`&ther`t Partial restoration of MANA Points.  Not useful with non-mana Specialties.`n");
output("`vTurbo `#Ae`&ther`t Full restoration of MANA Points.  Not useful with non-mana Specialties.`n");
output("`QValor `^Token`t Alternate currency for use in `^V`Qi`^x`Qe`^n`t Shops.  Cannot be bought.`n");
output("`6Tardis Token`t Activates The Tardis so that you do not have to pay `%Gems`t to use it.  Can only carry one at a time.`n");
output("`QWorm`^hole `@Assistance `#Kit`t Saves from death using Tardis.  Automatically deploys when needed.  Can only carry one at a time.`n");
output("`^Felix Felicitas`t Luck Potion.  Can only carry one at a time.  Gives a day of better luck.`n`n");
output("`#Old House Pass`t Allows Dragon Egg Research at Old House if you meet DK requirements.  Remains active for entire DK cycle.`n");
output("`7Jail Pass`t Allows Dragon Egg Research at Town Jail if you meet DK requirements.  Remains active for entire DK cycle.`n");
output("`4Armor Pass`t Allows Dragon Egg Research at Armor Shop if you meet DK requirements.  Remains active for entire DK cycle.`n");
output("`6Stables Pass`t Allows Dragon Egg Research at Merick's Stables if you meet DK requirements.  Remains active for entire DK cycle.`n");
output("`QHOF Pass`t Allows Dragon Egg Research at Hall Of Fame if you meet DK requirements.  Remains active for entire DK cycle.`n");
output("`1Docks Pass`t Allows Dragon Egg Research at The Docks if you meet DK requirements.  Remains active for entire DK cycle.`n`n");
output("`QO`&r`)e `QVou`&ch`)er`t Resets Metal Mining Turns.  Can also be used to effect an extra rescue turn.`n");
output("`4L`6u`4m`6b`4e`6r `4Vou`6cher`t Resets Lumberyard Turns.`n");
output("`&S`)t`&o`)n`&e Vo`)uch`&er`t Resets Quary Turns.  Can also be used to fight another Stone Giant when Quarry is under attack.`n");
output("`%Ruins `6Voucher`t Resets Ancient Ruins Exploration Turns.`n");
output("`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`t Fish again at Wholly Mackerel Ice Fishing.`n");
output("`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`t Bob for more apples at Sichae's Apple Bobbing in Nocturnem.`n");
output("`^Lucky Dip `@Voucher`t Resets Lucky Dip Turns.`n");
output("`qBread `4Voucher`t Purchase another item from Hara's Bakery.`n");
output("`@Search Voucher`t Awards additional Dragon Egg Research Turns.`n");
output("`tSpanking `6Voucher`t Visit Wrongful Wraith's again.`n");
output("`%Jewel `^Voucher`t Purchase more jewels at Jewels By Yara.  May only carry one at a time.  Shop open to cash donators only.`n");
output("`\$PVP Voucher`t Awards an extra `\$PVP Turn`t.  May only carry one at a time`n");
output("`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`t Will allow you to try decorating Easter Eggs again in Illyria.`n");
output("`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`t Will allow you to try making a Christmas Ornament again in Glorfindal.`n");
output("`tFine-Grain Sand Will allow you to try building Sandcastles again at Kujitai Beach in Kujita.  Access to Kujita requires 50DK.`n");
output("`GPruning `)Shears`t Will allow you to try trimming trees again at Miyagi's Topiary in Jipang.`n");
output("`!Master Rematch`t Fight your Bluspring's Master again in same day, if you lost previously.`n`n");
output("`^Statistics Book`t Shows many useful statistics on your character.  Reusable indefinitely.  Only need one of these.`n");
output("`RBirth Certificate`t Awarded to new women after using Dr. Paprika.  Just my own jab at the stupidity of the NC GOP.`n");
output("`#Birth Certificate`t Awarded to new men after using Dr. Paprika.  Just my own jab at the stupidity of the NC GOP.`n");
output("`Q**NOTE: Only one Birth Certificate held at a time.  One is swapped for the other on using Dr. Paprika subsequent times**`n");
output("`@Mistletoe Arrow`t May only have one at a time.  Only one use for this item.  Only obtainable as a battle drop by Loki.`n`n");
output("`RCharm Certificate`t Awards random number (2-5) days access to `RThe Charm Guild`t at The `GForest`t Guild.`n");
output("`4Battle Certificate`t Awards random number (2-5) days access to `4The Battle Guild`t at The `GForest`t Guild.`n");
output("`3Defense Certificate`t Awards random number (2-5) days access to `3The Defense Guild`t at The `GForest`t Guild.`n");
output("`@Apothecary Pass`t Awards random number (2-5) days access to `@The Apothecary`t at The `GForest`t Guild.`n");
output("`VWisdom Certificate`t Awards random number (2-5) days access to `VThe Well Of Wisdom`t at The `GForest`t Guild.`n");
output("`\$Favor Certificate`t Awards random number (2-5) days access to `\$The Chapel`t at The `GForest`t Guild.`n");
output("`7Death Certificate`t Awards random number (2-5) days access to `7The Afterlife Guild`t at The `GForest`t Guild.`n");
output("`GStamina Certificate`t Awards random number (2-5) days access to `GThe Stamina Guild`t at The `GForest`t Guild.`n");
output("`^Gold Mining Certificate`t Awards random number (2-5) days access to `^The Gold Mining Guild`t at The `GForest`t Guild.`n");
output("`%Gem Mining Certificate`t Awards random number (2-5) days access to `%The Gem Mining Guild`t at The `GForest`t Guild.`n");
output("`EPVP Certificate`t Awards random number (2-5) days access to `EThe PVP Guild`t at The `GForest`t Guild.`n");
output("`2Travel Certificate`t Awards random number (2-5) days access to `2The Travel Guild`t at The `GForest`t Guild.`n");
output("`QValor Certificate`t Awards random number (2-5) days access to `QThe Valor Guild`t at The `GForest`t Guild.`n");
output("`&Ethics Certificate`t Awards random number (2-5) days access to `&The Ethics Guild`t at The `GForest`t Guild.`n");
output("`LTactics Certificate`t Awards random number (2-5) days access to `LThe Tactics Guild`t at The `GForest`t Guild.`n");
output("`#Fensalir Pass`t Awards exactly 3 days access to `#Fensalir`t at The `GForest`t Guild.`n");
output("`^M`Gistress `QBattle `tCertificate`t Allows you to fight Guildmistress again in same day.  Still counts towards per-DK limit.`b`n`n");
legacy_blocknav($from."op=itemslist");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="signets"){ 
legacy_rawoutput("<big>");
output("`b`c`% Info about Signet Series Dungeons`c`n`b");
legacy_rawoutput("</big>");
output("`n`%`bThe Signet Series Dungeons are a side quest you may take up as you progress through higher levels of dragonkills.  Completing the Series pays a very handsome reward.  You will not be able to complete it before your 100th ");
output("dragonkill.`n`nThe Signet Series Dungeons are a set of five dungeons you may complete.  To complete each, you will need to acquire a map for the Dungeon first.  These maps do not come cheaply.  To acquire each will require you to");
output("first have the requisite number of dragonkills.  You will then need to pay the Cartographer `^gold, `Vgems, `%and spend `@turns `%working for him in his shop.`n`nThe Cartographer works at The Antiquities Cart in The Gardens.  Not");
output("only will you need the requisite number of dragonkills, and to pay the Cartographer's price for each map...you must also collect the Signet from the previous map before he will sell you the next map.  Following are the maps:`n`n");
output("Aria Dungeon:  This is the first map you can acquire.  You must first have 20 dragonkills.  In this Dungeon, you will need to locate and acquire the `3Air Signet.`%  When you are sold the first map, you will also be given a Scroll.  ");
output("There are six additional Scrolls you can find hidden in the Dungeons.  If you know your way through, you will not need the Scrolls...but they contain valuable information if you do not know your way through.`n`n");
output("Aarde Temple:  After you have acquired the `3Air Signet`% and achieved 25 dragonkills, you can acquire the second map.  Apart from the final map, this, in my opinion, is the most difficult map to complete.  Here, you will need ");
output("to locate and acquire the `EEarth Signet.`%  This Dungeon is in sections, and one-way transporters will transport you to the various sections.  In addition to the `EEarth Signet, `%you may encounter a `QHuge Vampire`% in this");
output("Dungeon.  Defeating him is not required to pass through, but you will recieve a nice reward if you can manage it.`n`n  Wasser's Castle: This, the third map in the series, cannot be acquired until you have achieved 50 dragonkills...and ");
output("of course completed Aarde Temple.  Here, you will need to acquire the `LWater Signet.`%  You will HAVE to fight a `LWater Elemental `%to get it.  The hardest part of this Dungeon is the 'tile room' - there is only one");
output("correct path through it...and the instructions on how to do that are hidden within the Castle.`n`nFiamma's Fortress:  This is the fourth Dungeon in the series.  You will have to have 75 dragonkills before you can obtain this map.  As ");
output("with the previous maps, you also will need to acquire the previous Signets before you can acquire this map.  Here, you are seeking the `\$Fire Signet`% and in order to get it, you will have to face Fiamma in battle.  Of course, ");
output("first you will have to find him, and that will not be easy.  There are many traps and secret passages and blocked paths.  You will need to find your way through.  Fiamma, himself, is not terribly difficult to beat...finding him ");
output("is the real challenge here!`n`nThe Dark Lair:  When you have acquired the four Signets, and have achieved at least 100 dragonkills (and you have paid the Cartographer's price) you can obtain this final map.  Here ");
output("you will encounter and do battle with Mierscri, the evil wizard who plots to take over the world.  Again, he is not terribly difficult (if, of course, you know his weakness...this is where the Scrolls will come in handy) - and ");
output("once again, finding him will be the hardest part of this Dungeon.  When you defeat him, you will be handsomely rewarded, far beyond everything you have paid up to this point to acquire the maps.  You will also be marked with ");
output("the Power Signet.  This is required for you to be able to repeat the series of Dungeons.  Once you have completed it for the first time...you will be able to attempt the Signet Series again...and again.  The only requirement from ");
output("that point (apart from coming up with the Cartographer's fees) will be that you must slay a dragon after deeating Mierscri...before you can attempt the Series again.`n`n`b");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`L`bKalisiin note:  I do know the way through these Dungeons ");
output("and later will post up a spoiler for those who are too frustrated trying to figure out the maps and the ways through.`b");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_blocknav($from."op=signets");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="clanwar"){ 
legacy_rawoutput("<big>");
output("`b`c`7 Info about Clan Wars and Clan Pyramids`c`n`b");
legacy_rawoutput("</big>");
output("`b`7 The Clan Pyramids award Clan Points to the Clan that takes them.  These Clan Points are used to determine the monthly Clan Wars winner. The Clan War automatically restarts every thirty days...and not always at");
output("`7 the beginning or end of a calendar month.  Your Clan is awarded points for taking the Pyramid from another Clan...and the more of your Clan's warriors that are in the Pyramid at the ");
output("`7time it is taken, the more points your Clan receives.  You also can 'defend' your Clan Pyramid...by being in there to try to stop another ");
output("`7Clan from taking it...you get 1 Clan Point for any 'kill' of another player you make in the Pyramid...and anyone can be 'killed' even if they ");
output("`7are PVP-Immune.  Also, Guardians in the Pyramids can 'kill' players and throw them out of Pyramids.`n`n");
output("`7 If you are 'killed' in a Pyramid...by another player or a Guardian, you do not die.  You are thrown out...with 1 hitpont left.  ");
output("`7If you are thrown from a Pyramid, 'killed' in a Pyramid, or leave in the middle of trying to take a Pyramid (except via the safe exits) - you ");
output("`7are 'locked out' on the Pyramids for one game hour (approximately ten minutes real time) - the navigation to get back in simply will not appear ");
output("`7for you until the lockout time is completed.`n`n");
output("`7At this time, the only reward for winning the Clan Wars is having your Clan's name 'up in lights' for the next 30 days (that is how long each");
output("`7Clan War runs for.)  However, if your Clan holds all three Pyramids at the same time, your Clan DOES get an EXP points bonus from forest fights!`n`n");
output("`7You can always check the current points scoreboard for the Clan Wars in the Hall of Fame, or from your own Clan Hall, click the link for ");
output("`7 'Clan Points'.  If we get a couple more powerful clans in the game fighting for the Pyramids, we may consider an award for winning Clan War, but");
output("`7 at this time with only two powerful active Clans it does not make much sense.`n`n");
output("`7You can also strengthen your Clan's walls in Pyramids, and increase the strength of your Clan's attack in Pyramids by purchasing Attack and Defense ");
output("`7 Points from your Clan War Vault, which your Clan Leader/Founder can access to buy points, all Clan members are able to contribute to the Clan ");
output("`7War Vault.`b");
legacy_blocknav($from."op=clanwar");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="dragoneggs"){ 
legacy_rawoutput("<big>");
output("`b`c`@ Info about Dragon Egg Research`c`n`b");
legacy_rawoutput("</big>");
output("`b`@ Dragon Egg Research may be undertaken by any player with at least one dragonkill.  You normally get four Searches per day.  You can get additional Searches if you are lucky enough ");
output("`@to find a Search Voucher, which, when activated, will give you additional Searches that day.  Search Vouchers may also be obtained through The Valiant Vixen, at Vixen's Vouchers.`n`n");
output("`@You also obtain a Dragon Egg Point for every dragonkill - this is why you must first have a dragonkill.  You may also spend dragon egg points at various locations in the game for some good stuff.`n");
output("`@There are 24 searchable locations throughout the realm.  Not every dragon egg search will be successful, or result in a good outcome.`n`nDifferent locations have different requirements to search them.`nColor codes ");
output("`@indicate the searchability of a specific location.  Those appearing in this color of Green are searchable immediately.`nThose appearing in `^Yellow`@ require a dragonkill level you have not yet achieved.`nThose appearing ");
output("`@in `LBlue`@ require a Search Pass.`nPasses may be obtained through the Hunter's Lodge for Lodge Points, purchased from The Valiant Vixen, or you may luck into finding a few of these Passes throughout the realm.`n");
output("`@Once activated, a Search Pass for a specific location will remain active for the remainder of that dragonkill cycle.`nLocations appearing in `QOrange`@ require a Lodge Pass AND a level of dragonkills you haven't ");
output("`@ - so don't waste a Pass!`nFinally, links appearing in `&White`@ are open to all players with at least one dragonkill for that gameday.  So take advantage of places you can't normally search on those ");
output("`@days.`n`nThere is additional information available about Dragon Egg Research using the 'Info' links in the Dragon Egg Points section of your stats bar on the right side of the screen.`n`n");
output("`@The following locations are available to search always, and with no pass required: Degolburg Square, The Healer's Hut, Ye Olde Bank, Blusprings`n");
output("`@The following locations require a Search Pass: The Old House, Town Jail, Pegasus Armor, Heidi's Place, Merick's Stables, Hall Of Fame, The Docks.  Some of these locatons also have DK requirements.`n`n");
output("`@Information about the locations of Dragon Egg Research are included in the 'Available at X Dragonkills' links.  Happy hunting!!`b");
legacy_blocknav($from."op=dragoneggs");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}


if ($op=="colordragons"){ 
legacy_rawoutput("<big>");
output("`b`c`L Info about `\$C`^o`Ll`&o`)r`6e`@d `7Dragons`c`n`b");
legacy_rawoutput("</big>");
output("`b`n`L There are seven different colors of Dragons you may encounter in your adventures.  Each Dragon has different ");
output("abilities and level of difficulty.  Each time you slay a Dragon of a color you do not currently possess a scale for, you will obtain one.  Dragons do not give up ");
output("their scales easily, in fact, you will have to kill a Dragon to get one.`n");
output("When you have at least four different colored scales, you can take them to the `@Dragon Lore Shop`L in Aurora Borealis, and have a nice weapon made from them.  If ");
output("you can manage five different-colored scales, you can have them made into a very nice armor.  More information about that is available directly from the `@Dragon ");
output("Lore Shop.`L`n`n Following is some info about each of the Dragons you may encounter: `n`n");
output("`\$Red Dragons `L - The youngest species of Dragons, do not mistake them for weak just because you will encounter them early in your adventures.  Their main weapon, ");
output("as you may have guessed, is `\$fire.`L  Though you rarely will encounter one old enough to breathe fire, you should nevertheless be cautious.`n`n");
output("`^Yellow Dragons `L - The next type you are likely to encounter, as you become more experienced, are `^Yellow Dragons.`L  Their main weapon is `%Toxic Gas.  `L Their");
output("gas attacks can cause paralysis, so, again, you should be very wary when encountering these creatures.`n`n");
output("`!Blue Dragons `L - These are the next type you are likely to encounter.  Their breath attack takes the form of `^lightning bolts.  `LTheir attacks are very ");
output("unpredictable, so you should be prepared for anything.`n`n");
output("`&White Dragons `L - The next type of Dragon you should know about are these creatures.  As you might have guessed, their main attack is `&I`#c`&e `#B`&r`#e`&a`#t`&h");
output(".  `LDo not take these creatures lightly, their attacks are very powerful.`n`n");
output("`)Black Dragons `L - These are among the more dangerous Dragons you will encounter.  Their main attack is `GAcid.  `LThis acid is so powerful that it can dissolve ");
output("absolutely any flesh.  Warriors who have encountered these creatures have sometimes never been found, only their badly-damaged armor left behind.`n`n");
output("`6Gold Dragons `L - These dragons also employ a `\$Fire Breath`L weapon, but do not make the mistake of underestimating this creature.  They are noormally old enough");
output(" to breathe fire, and their fire is a special kind...it continues to burn the target until the meal is consumed...it is the only thing that can put out these flames.");
output("`n`n`@Green Dragons `L - These are the strongest Dragons you will ever encounter.  They also employ a `\$Fire Breath`L weapon.  More about `@Green Dragons`L will ");
output("not be spoken here...some things you just will have to discover for yourself...but be warned to never encounter a `@Green Dragon `L at anything less than your full");
output("strength.`b");
legacy_blocknav($from."op=colordragons");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="incentives"){
legacy_rawoutput("<big>");
output("`b`c`r Info about Donation Incentives`c`n`b");
legacy_rawoutput("</big>");
output("`b`rThe first, most important thing you get from donating here is Lodge Points, which can be used to purchase a variety of items from the ");
output("JCP's Hunter Lodge.`n`nThe Lodge points also are needed for various other things, including building Dwellings, and buying certain Mounts.`n`n");
output("Many specialties become available to you at a certain dragonkill level AND accumulation of a certain amount of earned donation points.  ");
output("The specialties do not charge you for selecting the specialty...and what determines eligibility for these specialties is not on-hand, or");
output("available Lodge Points, but rather Total Earned Lodge Points.`n`nThe Mounts, on the other hand will require a certain amount to be AVAILABLE...and ");
output("will charge you some points, but not as many as you are required to have available to be eligible to purchase the Mount.");
output("There are certain shops that are open only to cash donators.  And these open with any donation...even an amount as small as a dollar...");
output("will open these areas to you for thirty days from when your donation is applied (so it is no problem if you donate towards the end of a ");
output("calendar month...you carry the benefits for a full thirty days.`n`nThe following shops and navigations are available only to cash donators:`n");
output("Sichae's Apple Shop, The Temporal Mistress, The Temple of Shadow and Light, Dianecht's Waterfall, Tim Horton's, Hikaru's Literature, ");
output("Jewels by Yara, Prime Real Estate, Turn Tavern, Name Change Department.`n`nAdditionally, cash donators are able to navigate to Olympia, the City of ");
output("the Gods.  Also, cash donators have access to full automatic fighting in the Forest, and the Banking Eagle in the Forest.  Cash donors also have ");
output("access to Cedrik's Potions and to being able to bribe Cedrik.  Certain Mounts are also available ONLY to cash donators, no matter how many Lodge ");
output("Points you have (there are ways to earn Lodge Points other than donating.)  One can play a full-featured game and never donate a dime, but these ");
output("features are extra, as a way of thanking our donors.`n`nAlso there are sitewide benefits when our donation goals are met in a given month where ");
output("everyone benefits.  The donation goal is set based on what it costs to run this site (bandwidth is unfortunately not free...)");
output("You also get a donator ribbon in your character's bio so that everyone knows what a wonderful person you are...and, of course, who to thank when the ");
output("sitewide benefits kick in!`n`nMore incentives may become available as I think up things or players come up with good suggestions.`b");
legacy_blocknav($from."op=incentives");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="vixen"){
legacy_rawoutput("<big>");
output("`b`c`2 Info about `QV`^a`Ql`^i`Qa`^n`Qt `^V`Qi`^x`Qe`^n `2 and `QValor `^Tokens `c`n`b");
legacy_rawoutput("</big>");
///output lines go here, then add nav above
output("");
legacy_blocknav($from."op=vixen");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="changes"){ 
output("`b`&Upcoming Changes`b`n");
output("`&Writeups on Valiant Vixen/Valor Tokens and JCP's Hunter Lodge`n");
output("`&Forest Guild expansion to include a Forging Guild.  `nPossible new Module: Vessa's Gem Mine.  This would tentatively work that you could spend a few turns ");
output("`&in Vessa's Gem Mine, mining for gems...but you do not get to keep them, they go to Vessa for sale in the shop.  However, a number of special items can be found ");
output("`&in the mine, those are yours to keep.  A number of these items could be 'spent' in a special shop for various items, similar to Vixen Shops.`n");
output("`&Possible new Module: Mumblety-Peg game for Pirate town.`n`n");
output("`b`QSeptember, 2017`b`n");
output("`QChanged the way dwelling coffers work.  No more deposit/withdrawal limits, since coffers are owner-only it seemed unnecessary to have these limits in place.`n");
output("`QAdded Medicine Cabinets to Houses \"Prime Real Estate\" in Kujita, allowing for Item Storage of some potion-type items.`n");
output("`QAdded Larders to Houses \"Prime Real Estate\" in Kujita, allowing for Item Storage of some food-type items.`n");
output("`QAdded Nightstands to Houses \"Prime Real Estate\" in Kujita, allowing for Item Storage of some voucher items.`n");
output("`QAdded Strongboxes to Houses \"Prime Real Estate\" in Kujita, allowing for Item Storage of Guild Certificates, mostly.`n");
output("`QAdded Armoires to Houses \"Prime Real Estate\" in Kujita, allowing for Item Storage of some miscellaneous items.  Now the ability to store most items is in place.`n`n");
output("`b`^August, 2017`b`n");
output("`^Tweaked the Statistics Book - added a few stats, moved a few categories, and made it generally more user-friendly.`n");
output("`^Minor change to navigations on Old House and Ice Palace so that you do not have to go back to town to explore more times.`n");
output("`^Fixed `#Moon Dew`^ item to work as originally intended.  It now does actually restore Skill uses instead of doing the same thing `2Herbs`^ does.`n");
output("`^Changed Stone Voucher function so that it resets quarry turns OR allows another Stone Giant fight if the Quarry is under attack by Stone Giants.`n");
output("`^Added a popup Notepad that players can keep personal/game notes in.`nAdded writeups on Dragon Egg Research, Item System, Colored Dragons, Signet Series, Clan Wars, Donation Incentives and Forest Guild.`nAdded items for turn-reset on Easter Egg, Christmas Ornament, Sandcastle and Topiary.`n`n");
output("`b`%July, 2017`b`n");
output("`%Fixed Abigail the Street Hawker to accommodate same-gender marriages.  Changed how Squire Info shows in right-side stats bar.  `nAdded info about Lily Quest ");
output("`%items to Mining Stats in right-side stats bar.  `nAdded the following shops:  Velle's Flower Shop, Amazon Temple, Dr. Paprika, and Aura's Gypsy Dance Hut.`n`n");
output("`b`#June, 2017`b`n");
output("`#Changed Door Arena such that you are no longer killed if you lose.  Now, you are knocked unconscious, and awake in The Forest with 1 hitpoint left, ");
output("`#minus all your on-hand gold, and half your remaining turns.  Also, you do lose 10 percent of your EXP points.`n");
output("`#Changed Monuments and Mausoleums to allow for deposit/withdrawal of torments/bragging turns whilst alive to accommodate new usage of these whilst alive.  ");
output("`#`nUpdated Wrongful Wraiths to allow for same-gender usage.  Split Valiant Vixen into five different shops, each specializing in a different class of items.  ");
output("`#Launched Forest Guild Module.`n`n");
output("`b`3May, 2017`b`n");
output("`3Clan Forge opened to non-donators; changed Clan Forge to single-attempt forging.  Changed price of Clan Forge - now based on achieved dragonkills.`n");
output("`3Moved some mounts off the donor-only list, making them available to all players.  Added DK level rewards info to Kalisiin's Cottage.`n`n");
output("`b`@April, 2017`b`n");
output("`@Added stats about Dwellings to the right-side stats bar.  Added info about Quarry location and capacity to Map of the Empire.`n`n");
output("`n`b`2March, 2017`b`n");
output("`2Moved Amleine's Music Shop, so that, instead of being in one specific city, it now appears in your Home City.");
legacy_blocknav($from."op=changes");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="firstlevel"){
output("`n`L The following things are available from the moment you arrive`n`");
output("`n`L Races: Dwarf, Lupine, Pirate, Elf, Human, Troll`n");
output("`n`L Mounts: Pony, Gelding, Stallion - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`L Specialties: Samurai Skills, Geomancy, Dark Arts, Mystical Powers, Thieving Skills`n");
output("`n`L Dragon Egg Research Locations: Degolburg Square, Healer's Hut, Ye Olde Bank, Bluspring's, Old House**, Town Jail**`n");
output("`n`L **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`L Can build Shacks in Hamlets");
output("`n`L Six of the Dag Durnik Quests are available from the beginning.  There are a total of eight eventually.");
output("`n`L The available quests are for Levels 5, 6, 7, 8, 9 and 11.");
output("`n`L The Docks become accessible after your first dragon kill.  At that time, Dragon Egg Search also becomes available for the above-named locations.");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="secondlevel"){
output("`n`2 The following things are available after you achieve 5 dragonkills`n");
output("`n`2 Races: Witch, Half-Elf, Amazon++, Barbarian++, Faerie, Felyne`n");
output("`2 ++ Amazon race restricted to female players, Barbarian race restricted to male players`n");
output("`n`2 Mounts: Koala, War Horse - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`2 Specialties: Ranger Senses*, Rhetoric*, Cleric*, Chicken Mage (only available at full moon)");
output("`n`2 ***starred Speciaties require you to have earned 50 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`2 Dragon Egg Research Locations: Boar's Head Inn, Mighty E's Weaponry, Hara's Bakery, Ze Gypsy Tent, Pegasus Armor**`n");
output("`n`2 **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`2 Can build Faerie Tree Dwellings in Hamlets");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="thirdlevel"){
output("`n`3 The following things are available after you achieve 10 dragonkills`n");
output("`n`3 Races: Drow, Halfling, Vulpine, Dark Elf, Dark Pixie`n");
output("`n`3 Mounts: Bar Fly, Kangaroo, Scorpion - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`3 Specialties: Archer, Beast Calling*, Swordsman");
output("`n`3 ***starred Speciaties require you to have earned 100 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`3 Dragon Egg Research Locations: Oliver's Jewelry, Petra's Tattoo Parlor, Paula's Gift Shoppe, Heidi's Place**`n");
output("`n`3 **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`3 Can build Farmhouses in Hamlets");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="fourthlevel"){
output("`n`# The following things are available after you achieve 20 dragonkills`n");
output("`n`# Races: Gypsy++, Viking, Vampire, Magician`n");
output("`# ++ Gypsy race is restricted to female players.`n");
output("`n`# Mounts: Reindeer, Giant Turkey - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`# Specialties: Psionic Skills*, Paladin*, Seductive Skills*");
output("`n`# ***starred Speciaties require you to have earned 200 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`# Dragon Egg Research Locations: The Gardens, Curious-Looking Rock, Merick's Stables**`n");
output("`n`# **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`# Aria Dungeon, the first of the Signet Series Maps is Available");
output("`n`# Quest for Level 10 from Dag Durnik, becomes available.");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="fifthlevel"){
output("`n`% The following things are available after you achieve 25 dragonkills`n");
output("`n`% Races: Angel, Demon, Elemental`n");
output("`n`% Mounts: Fluffy Dragon, Blue Dragon, Gargoyle - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`% Specialties: Arcane Runes*, Elementalist Skills*");
output("`n`% ***starred Speciaties require you to have earned 250 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`% Dragon Egg Research Locations: Old Church, Daily News, Hall Of Fame**`n");
output("`n`% **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`% Aarde Temple, the second of the Signet Series Maps is Available`n");
output("`n`% Can build Castles in Hamlets");
output("`n`% Can possibly obtain a Fairy Dragon as a second pet in the Forest.");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="sixthlevel"){
output("`n`6 The following things are available after you achieve 50 dragonkills`n");
output("`n`6 Races: Celestial`n");
output("`n`6 Mounts: Roc, Black Stallion, Salamander - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`6 Specialties: Night Mage, Last Guard*, Berzerker*, Chronomancy*");
output("`n`6 ***starred Speciaties require you to have earned 500 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`b`6 SPECIAL NOTE:  Last Guard and Berzerker Specialties use a different system, called RAGE.  They are not Specialties in the way you may be");
output("`6 accustomed to. They start off fairly weak and must be built up over several Dragonkill Cycles, and become very powerful over time.");
output("`6 I DO recommend trying them!! `b`n");
output("`n`6 Dragon Egg Research Locations: Outhouse, Dragon Egg Library, The Docks**`n");
output("`n`6 **Starred locations also require a Pass..See Dragon Eggs Research link for more information.`n");
output("`n`6 Wassers Castle, the third of the Signet Series Maps is Available`n");
output("`n`6 Can build Palaces in Hamlets`n");
output("`n`6 You can now visit the City of Kujita, and access to The Mystical Equipment Shop is granted`n");
output("`n`6 Equipment Available: Ring of Speed, Obsidian Dragon Amulet, Eagle-Eye Amulet, Cloak of Peace, Cloak of Chaos, Plumed Coronet, Dragonhide Gloves, Dragonhide Boots");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="seventhlevel"){
output("`n`Q The following things are available after you achieve 75 dragonkills`n");
output("`n`Q Races: Ninja, Lycan`n");
output("`n`Q Mounts: Black Unicorn, White Unicorn, Cerberus - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`Q Specialties: Ninja Skills*, Elementalist* White Knight (must be above 750 alignment), Black Knight (must be below -333 alignment)");
output("`n`Q ***starred Speciaties require you to have earned 750 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`b`Q SPECIAL NOTE:  Elementalist Specialty uses a different system, called MANA.  It is not a Specialty done in the way you may be");
output("`Q accustomed to. It starts off fairly weak and must be built up over several Dragonkill Cycles, and becomes very powerful over time.");
output("`Q `nI DO recommend trying it!! `b`n");
output("`n`Q Fiammas Fortress, the fourth of the Signet Series Maps is Available`n");
output("`n`Q Equipment Available: Phoenix Teardrop Ring, Elemental Dragon Amulet, The Amulet of Cantar, Unicorn-Fur Cloak, Helm of Hermonie, Dragon-Tooth Earrings");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="eighthlevel"){
output("`n`& The following things are available after you achieve 100 dragonkills`n");
output("`n`& Races: Druid, Titan`n");
output("`n`& Mounts: Red Dragon, Basilisk, Griffin - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`& Specialties: Druidic Powers*, Vengeance* (Highly recommended to try Druidic Powers!!)");
output("`n`& ***starred Speciaties require you to have earned 1000 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`& The Dark Lair, the fifth and final of the Signet Series Maps is Available`n");
output("`n`& Can build Estates in Hamlets`n");
output("`n`& Access to Prime Real Estate (in Kujita) is granted`n");
output("`n`& Equipment Available: Beaded Phoenix Feather, Cinderella Gown`n");
output("`n`& One Custom Item will be made for you, available at the Mystical Equipment Shop`n");
output("`n`& You may select a Custom Title");
output("`n`& The final Dag Durnik quest, for level 12, becomes available.");
output("`n`& You may find a special Treasure Chest in the Forest.");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="ninthlevel"){
output("`n`@ The following things are available after you achieve 125 dragonkills`n");
output("`n`@ Races: Ghoul`n");
output("`n`@ Mounts: Phoenix, Dark Phoenix, Wyvern - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`@ Specialties: Lunarian Powers, Tactics*");
output("`n`@ ***starred Speciaties require you to have earned 1250 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`@ Equipment Available: Spider Ring, Salamander Amulet, Eagle Feather Cloak, Owl Feather Cloak, Boots of Silence, White Unicorn-Hair Bracelet, Black Unicorn-Hair Bracelet`n");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="tenthlevel"){
output("`n`^ The following things are available after you achieve 150 dragonkills`n");
output("`n`^ Races: Samurai, Draconis`n");
output("`n`^ Mounts: Hydra, Gold Dragon, Pegasus - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`^ Specialties: Black Mage*, White Mage*");
output("`n`^ ***starred Speciaties require you to have earned 1500 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`b`^ SPECIAL NOTE:  Black Mage and White Mage Specialties use a different system, called MANA.  They are not Specialties in the way you may be");
output("`^ accustomed to. They start off fairly weak and must be built up over several Dragonkill Cycles, and become very powerful over time.");
output("`^ I DO recommend trying them!! `b`n");
output("`n`^ Equipment Available: Ring of Indigo Light, Apollo's Cloak of Lute, Helmet of Valkyrie, Gauntlets of Thunder`n");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="eleventhlevel"){
output("`n`\$ The following things are available after you achieve 200 dragonkills`n");
output("`n`\$ Races: Reaper, Kujitai`n");
output("`n`\$ Mounts: Fenrir, Crystal Dragon, Sleipnir - not all mounts are available every day (see Bestiary for additional Mount Requirements)`n");
output("`n`\$ Specialties: Castellan, Kujitai Skills*");
output("`n`\$ ***starred Speciaties require you to have earned 2000 Lodge Points, but does not charge you points for selecting them***`n");
output("`n`\$ Can build User-Controlled Inns`n");
output("`n`\$ Equipment Available: Paladin Ring, Goddess Necklace, God Pendant, Bracelet of Tranquility`n");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="twelfthlevel"){
output("`n`V The following things are available after you achieve 300 dragonkills`n");
output("`n`V Equipment Available: Thunderbolt Ring`n");
output("`n`V You may create a cocktail which Cedrik will serve at the bar, named in your honor`n");
output("`n`V A Doppelganger of your appearance shall be created and set loose in the Forest for other players to encounter");
output("`n`V You will be able to pick one phrase your Doppelganger will say to Warriors it challenges.`n");
output("`n`V You will be asked to become a Master at Blusprings.`n");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="thirteenthlevel"){
output("`n`G The following things are available after you achieve 500 dragonkills`n");
output("`n`G A second Custom Item will be made for you, available at the Mystical Equipment Shop`n");
output("`n`G You will be asked to become a Teacher at `tThe `GForest `tGuild`n");
output("`n`G You will be able to pick a second phrase your Doppelganger will say to Warriors it challenges.`n");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}

if ($op=="fourteenthlevel"){
output("`n`t The following things are available after you achieve 1000 dragonkills`n");
output("`n`t You will have the ability to Circulum (start over) - be careful, this cannot be undone, and you will lose much of what you had accumulated!");
output("`n`t You will keep some stuff, too...and there is a secret bonus to players who circulum (you can do this any time after 1000 DK)`n");
output("`n`t A third Custom Item will be made for you, available at the Mystical Equipment Shop`n");
output("`n`t You will be able to pick a third phrase your Doppelganger will say to Warriors it challenges.`n");
output("`n`t A Shopkeeper in town will be named for you`n");
output("`n`t There are no further rewards after 1000 DK, you are among the elite of the Empire, and that knowledge is reward enough!");
legacy_addnav(" Navigation ");
legacy_addnav("(F) Back To Front Office",$from."op=");
}


page_footer();
}
?>