<?php
	///Current Status Section Starts Here
		global $session, $playermount;
                $available = legacy_num(legacy_get_module_setting("allowance","cities")) + legacy_num(legacy_get_module_objpref("mounts",$playermount['mountid'],"extratravel","cities")) - legacy_num(legacy_get_module_pref("traveltoday","cities"));
			$dks = $session['user']['dragonkills'];
			$level = $session['user']['level'];
			$life = $session['user']['hitpoints'];
                        $maxhp = $session['user']['maxhitpoints'];
			$exp = $session['user']['experience'];
			$turnsrem = $session['user']['turns'];
			$charmscore = $session['user']['charm'];
                        $boozed = legacy_get_module_pref("drunkeness","drinks");
                 if ($boozed >= 80) {
                         $drunkword = "`4Condition: Crap-Faced`0";
}elseif ($boozed >= 60) {
                         $drunkword = "`2Condition: Stumbling`0";
}elseif ($boozed >= 40) {
                         $drunkword = "`@Condition: Sloshed`0";
}elseif ($boozed >= 20) {
                         $drunkword = "`1Condition: Tipsy`0";
}else{
                         $drunkword = "`^Condition: Sober`0";
}
                        $align = legacy_get_module_pref("alignment","alignment");
           if ($align < legacy_get_module_setting("evilalign","alignment")) {
                        $alignword = "`\$Evil";
   } elseif ($align > legacy_get_module_setting("goodalign","alignment")) {
                        $alignword = "`@Good";
   } else {
                        $alignword = "`6Neutral";
}
if ($align > legacy_get_module_setting("saintalign", "alignment")) {
$alignword = "`^Saint";
}else {}
			$goldleft = $session['user']['gold'];
			$gemsleft = $session['user']['gems'];
			$bankedgold = $session['user']['goldinbank'];
                        $charsex = $session['user']['sex'];
                        $chargender = array(0=>"`!Male`0",1=>"`%Female");
                        $spiritlist=array(-6=>"`)Rock Bottom",-2=>"`LVery Low",-1=>"`#Low","0"=>"`6Normal",1=>"`^High",2=>"`QVery High");
                        $spirits = legacy_translate_inline($spiritlist[$session['user']['spirits']]);
			$charrace = $session['user']['race'];
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
	legacy_rawoutput("<big>");
	legacy_rawoutput("<big>");
	legacy_rawoutput("<big>");
	output("`Q`b`cIndividual Statistics Book`b`c`0");
	output("`c`b____________________________________________________________`b`c");
	output("`\$`b`cCurrent Status Information`c`b`0");
	legacy_rawoutput("</big>");
	legacy_rawoutput("</big>");
	legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`%Dragon Kills: %s`b`0",$dks);
legacy_rawoutput("</td><td>");
output("`b`#Level: %s`b`0",$level);
legacy_rawoutput("</td><td>");
output("`b`@Hitpoints: %s`b`0",$life);
legacy_rawoutput("</td><td>");
output("`b`LMax HP: %s`b`0",$maxhp);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b%s %s`b`0",$chargender[(int)$charsex],$charrace);
legacy_rawoutput("</td><td>");
output("`b%s`b`0",$drunkword);
legacy_rawoutput("</td><td>");
output("`b`GTurns: %s`b`0",$turnsrem);
legacy_rawoutput("</td><td>");
output("`b`2Travels: %s`b`0",$available);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`L%s Spirits`b`0",$spirits);
legacy_rawoutput("</td><td>");
output("`b`vExperience: %s`b`0",$exp);
legacy_rawoutput("</td><td>");
output("`b`rCharm: %s`b`0",$charmscore);
legacy_rawoutput("</td><td>");
output("`b%s Alignment: `&%s `b`0",$alignword,$align);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`^Gold: %s`b`0",$goldleft);
legacy_rawoutput("</td><td>");
output("`b`%Gems: %s`b`0",$gemsleft);
legacy_rawoutput("</td><td>");
output("`b`2Gold In Bank: %s`b`0",$bankedgold);
legacy_rawoutput("</td><td>");
		require_once("modules/lib/itemhandler.php");   
		$inv = get_inventory_item((int)59);
		$tokens = $inv['quantity'];
          	if ($tokens == 0) {
           	$tokens = "0";
		}else{}
		output("`b`Q Valor `^Tokens: %s`b`0",$tokens);	
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - battle/tactical
$specialtz = array(
		""=>"`b`7No Specialty`b`0",
		"AR"=>"`b`6Specialty: Arcane Runes`b`0",
		"RY"=>"`b`^Specialty: Archer`b`0",
		"BC"=>"`b`@Specialty: Beast Calling`b`0",
		"BK"=>"`b`)Specialty: Black Knight`b`0",
		"CA"=>"`b`2Specialty: Castellan`b`0",
		"CM"=>"`b`6Specialty: Chicken Mage`b`0",
		"CH"=>"`b`6Specialty: Chronomancy`b`0",
		"CL"=>"`b`LSpecialty: Cleric Spells`b`0",
		"DP"=>"`b`)Specialty: Daemonic Powers`b`0",
		"DA"=>"`b`\$Specialty: Dark Arts`b`0",
		"DR"=>"`b`2Specialty: Druidic Powers`b`0",
		"EL"=>"`b`^Specialty: Elementalist Skills`b`0",
		"GE"=>"`b`2Specialty: Geomancy`b`0",
		"KU"=>"`b`5Specialty: Kujitai Skills`b`0",
		"LP"=>"`b`7Specialty: Lunarian Powers`b`0",
		"MP"=>"`b`%Specialty: Mystical Powers`b`0",
		"NI"=>"`b`3Specialty: Samurai Skills`b`0",
		"NM"=>"`b`LSpecialty: Night Mage`b`0",
		"NJ"=>"`b`4Specialty: Ninjitsu`b`0",
		"PL"=>"`b`#Specialty: Paladin Skills`b`0",
		"PS"=>"`b`@Specialty: Psionic Powers`b`0",
		"RS"=>"`b`@Specialty: Ranger Senses`b`0",
		"RH"=>"`b`\$Specialty: Rhetoric Skills`b`0",
		"SE"=>"`b`%Specialty: Seductive Skills`b`0",
		"SW"=>"`b`^Specialty: Swordsman Skills`b`0",
		"TA"=>"`b`7Specialty: Tactics Skills`b`0",
		"TS"=>"`b`^Specialty: Thieving Skills`b`0",
		"VN"=>"`b`7Specialty: Vengeance`b`0",
		"WS"=>"`b`\$Specialty: Warrior Skills`b`0",
		"WK"=>"`b`&Specialty: White Knight`b`0",
		"AW-EL"=>"`b`#Specialty: Elementalist`b`0",
                "AW-BM"=>"`b`)Specialty: Black Mage`b`0",
                "AW-WM"=>"`b`&Specialty: White Mage`b`0",
                "AW-BS"=>"`b`qSpecialty: Berserker`b`0",
                "AW-LG"=>"`b`\$Specialty: Last Guard`b`0",
		);
$favor = $session['user']['deathpower'];
$baseatk = $session['user']['attack'];
$basedef = $session['user']['defense'];
$pengkill = legacy_get_module_pref("penk","penguin");
$pvpleft = $session['user']['playerfights'];
$plyrkill = legacy_get_module_pref("count","pktrack");
$plyrdkkill = legacy_get_module_pref("count","pkdktrack");
$mkills = legacy_get_module_pref("kills","monsterkills");
$mdkkills = legacy_get_module_pref("dkkills","monsterkills");
$fless = legacy_get_module_pref("flawless","flawlesscap");
$dkfless = legacy_get_module_pref("dkflawless","flawlesscap");
if ($mkills != 0) {
$totflwless = round ((legacy_num($fless)/legacy_num($mkills)) * 10000);
} else{}
$totflwlesspct = legacy_num($totflwless) / 100;
if ($mdkkills !=0) {
$totdkflwless = round ((legacy_num($dkfless)/legacy_num($mdkkills)) * 10000);
$totdkflwlesspct = legacy_num($totdkflwless) / 100;
} else {}
$resurr = $session['user']['resurrections'];
$totresurr = legacy_num(legacy_get_module_pref("totalres","restrack")) + legacy_num($session['user']['resurrections']);
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
	legacy_rawoutput("<big>");
	legacy_rawoutput("<big>");
	legacy_rawoutput("<big>");
	output("`^`b`cBattle/Tactical Information`c`b`0");
	legacy_rawoutput("</big>");
	legacy_rawoutput("</big>");
	legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`4Attack: %s`b`0",$baseatk);
legacy_rawoutput("</td><td>");
output("`b`3Defense: %s`b`0",$basedef);
legacy_rawoutput("</td><td>");
output("%s`0",$specialtz[$session['user']['specialty']]);
legacy_rawoutput("</td><td>");
output("`b`\$Favor: %s`b`0",$favor);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`QPenguin Kills: %s`b`0",$pengkill);
legacy_rawoutput("</td><td>");
output("`b`7Total Player Kills: %s`b`0",$plyrkill);
legacy_rawoutput("</td><td>");
output("`b`LPlayer Kills This DK: %s`b`0",$plyrdkkill);
legacy_rawoutput("</td><td>");
output("`b`\$PvP Fights Left: %s`b`0",$pvpleft);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`%Total Monster Kills: %s`b`0",$mkills);
legacy_rawoutput("</td><td>");
output("`b`%Monster Kills This DK: %s`b`0",$mdkkills);
legacy_rawoutput("</td><td>");
output("`b`^Total Resurrections: %s`b`0",$totresurr);
legacy_rawoutput("</td><td>");
output("`b`^Resurrections This DK: %s`b`0",$resurr);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`#Total Flawless Fights: %s`b`0",$fless);
legacy_rawoutput("</td><td>");
output("`b`#Overall Flawless Rate: %s%%`b`0",$totflwlesspct);
legacy_rawoutput("</td><td>");
output("`b`RFlawless Fights This DK: %s`b`0",$dkfless);
legacy_rawoutput("</td><td>");
output("`b`RFlawless Rate This DK: %s%%`b`0",$totdkflwlesspct);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - combat gear/forging
			$sword = $session['user']['weapon'];
			$sworddmg = $session['user']['weapondmg'];
			$armorname = $session['user']['armor'];
			$defarmor = $session['user']['armordef'];
                        $wpnforge = legacy_get_module_pref("level","clanforge");
                        $armforge = legacy_get_module_pref("levela","clanforge");
                        $fortuneforge = legacy_get_module_pref("fortune","clanforge");
                        $secweap = legacy_get_module_pref("weapon","secondweapon");
                        $secammo = legacy_get_module_pref("ammo","secondweapon");
                        $swskill = legacy_get_module_pref("weaponskill","secondweapon");
                        $redcrys = legacy_get_module_pref("red","zeratul");
                        $bluecrys = legacy_get_module_pref("blue","zeratul");
                        $greencrys = legacy_get_module_pref("green","zeratul");
                        $whitecrys = legacy_get_module_pref("white","zeratul");
                        $blackcrys = legacy_get_module_pref("black","zeratul");
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
	output("`c`b`QCombat Gear/Forging Info`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`\$Weapon: %s (%s)`b`0",$sword,$sworddmg);
legacy_rawoutput("</td><td>");
if ($session['user']['hashorse']) {
output("`b`&Mount: %s`b`0",$playermount['mountname'],true);
} else {
output("`b`&Mount: None`b`0");
}
legacy_rawoutput('</td><td>');
output("`b`3Armor: %s (%s)`b`0",$armorname,$defarmor);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`QWeapon Forge Level: %s`b`0",$wpnforge);
legacy_rawoutput("</td><td>");
output("`b`^Fortune: %s`b`0",$fortuneforge);
legacy_rawoutput("</td><td>");
output("`b`#Armor Forge Level: %s`b `0",$armforge);
legacy_rawoutput('</td></tr>');
if ($secweap <> ""){
if ($secweap == "Bow"){
legacy_rawoutput("<td>");
output("`b`@Secondary Weapon: %s`b`0",$secweap);
legacy_rawoutput("</td><td>");
output("`b`&Skill: %s`b`0",$swskill);
legacy_rawoutput("</td><td>");
output("`b`@Ammo: %s Arrows`b `0",$secammo);
legacy_rawoutput('</td></tr>');
} else if ($secweap == "Crossbow"){
legacy_rawoutput("<td>");
output("`b`@Secondary Weapon: %s`b`0",$secweap);
legacy_rawoutput("</td><td>");
output("`b`&Skill: %s`b`0",$swskill);
legacy_rawoutput("</td><td>");
output("`b`@Ammo: %s Bolts`b `0",$secammo);
legacy_rawoutput('</td></tr>');
} else if ($secweap == "Sling"){
legacy_rawoutput("<td>");
output("`b`@Secondary Weapon: %s`b`0",$secweap);
legacy_rawoutput("</td><td>");
output("`b`&Skill: %s`b`0",$swskill);
legacy_rawoutput("</td><td>");
output("`b`@Ammo: %s Stones`b `0",$secammo);
legacy_rawoutput('</td></tr>');
} else {}
}
legacy_rawoutput('</table>');
///next area starts here - quests
          $tournpoints = legacy_get_module_pref("points","tournament");
          $tournrecord= legacy_get_module_setting("recordscore","tournament");
          $plyrhi = legacy_get_module_pref("plyrtournhi","restrack");
          $trnleader = legacy_get_module_setting("leader","tournament");
          $currhi = legacy_get_module_pref("points","tournament","$trnleader");
          $qwest = legacy_get_module_pref("questpoints","quester");
          $questlevel = legacy_get_module_pref("questlevel","quester");
          $levelname = legacy_get_module_pref("levelname","quester");
          $levelloc = legacy_get_module_pref("levelloc","quester");
          $levelcomp = legacy_get_module_pref("completed","quester");
          $artlist=array("0"=>"`^Initiate of Archaeology",1=>"`^Student of Archaeology",2=>"`@Graduate Student of Archaeology",3=>"`#Teaching Assistant of Archaeology",4=>"`!Assistant Professor of Archaeology",5=>"`%Associate Professor of Archaeology",6>"`\$Professor of Archaeology",7=>"`&Senior Professor of Archaeology",8=>"`QDirector of Archaeology",9=>"`6Dean of Archaeology",10=>"`5World Renowned Archaeologist");
           $archtitle = legacy_translate_inline($artlist[legacy_get_module_pref("artfinder","jonescave")]);
           $nextitem=array("0"=>"`@A`4ncient `@Q`4uill `@o`4f `@E`4vad",1=>"`&N`)armyan's `&S`)undial",2=>"`%Amleine's Lost Flute of the Ancients",3=>"`\$Uraal's `^Helm",4=>"`\$A`7bacus `\$o`7f `\$S`7h`&y`\$l`7l`&e`^",5=>"`&Sacred Parchment of Dr. Mit",6=>"`b`^Gold Coins`b of `@H`7annos`^",7=>"`@Salve of Hara",8=>"`0C`0rystal `7of `&Lakinne",9=>"`2Magic Beans of Giantdom");
$treasure = legacy_translate_inline($nextitem[legacy_get_module_pref("treasurenum","jonescave")]);
	$vamptitle = array("0"=>"`&Strigoi Seeker",1=>"`^Ghoul Vanquisher",2=>"`@Cadaver Exorciser",3=>"`#Revenant Slayer",4=>"`LDefiler Abolisher",5=>"`6Bane of Strigoi",6=>"`3Feared by Undead",7=>"`QVampire Hunter",8=>"`!Nosferatu Slayer",9=>"`\$Lich Slayer",10=>"`%Slayer of the Damned",11=>"`^Destroyer of Elder Vampires");
         $vampquest = legacy_translate_inline($vamptitle[legacy_get_module_pref("completednum","strigoitower")]);
if(legacy_get_module_pref("completednum","strigoitower") > 11){
$vampquest = legacy_translate_inline($vamptitle[11]);
}else{}
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`b`c`2Quests Information`c`b`0");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`^Your Current Tournament Points: %s`b`0",$tournpoints);
legacy_rawoutput("</td><td>");
output("`b`^Your Record Tournament Points: %s`b`0",$plyrhi);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`#Current Tournament High Score: %s`b`0",$currhi);
legacy_rawoutput("</td><td>");
output("`b`#Realm Record Tournament Score: %s`b`0",$tournrecord);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b%s`b`0",$archtitle);
legacy_rawoutput("</td><td>");
output("`bSeeking: %s`b`0",$treasure);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`\$Strigoi Quest Title: %s`b`0",$vampquest);
legacy_rawoutput("</td><td>");
output("`b`QCedrik Quest Points: %s`b`0",$qwest);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`QSeeking For Cedrik: %s`b`0",$levelname);
legacy_rawoutput("</td><td>");
if ($questlevel != 0) {
if ($levelcomp == 1) {
$levelloc = "`@Have Item";
} else {}
}
output("`b`QSearch Location: %s`b`0",$levelloc);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - colored dragons
$reddrag = legacy_get_module_pref("dks1","colordragons");
$yelldrag = legacy_get_module_pref("dks2","colordragons");
$bluedrag = legacy_get_module_pref("dks3","colordragons");
$whtdrag = legacy_get_module_pref("dks4","colordragons");
$blkdrag = legacy_get_module_pref("dks5","colordragons");
$golddrag = legacy_get_module_pref("dks6","colordragons");
$grndrag = legacy_get_module_pref("dks7","colordragons");
$redscale = legacy_get_module_pref("scale1","colordragons");
$yellscale = legacy_get_module_pref("scale2","colordragons");
$bluescale = legacy_get_module_pref("scale3","colordragons");
$whtscale = legacy_get_module_pref("scale4","colordragons");
$blkscale = legacy_get_module_pref("scale5","colordragons");
$goldscale = legacy_get_module_pref("scale6","colordragons");
$grnscale = legacy_get_module_pref("scale7","colordragons");
$totaldrag = (legacy_num($reddrag) + legacy_num($yelldrag) + legacy_num($bluedrag) + legacy_num($whtdrag) + legacy_num($blkdrag) + legacy_num($golddrag) + legacy_num($grndrag));
$totalscale = (legacy_num($redscale) + legacy_num($yellscale) + legacy_num($bluescale) + legacy_num($whtscale) + legacy_num($blkscale) + legacy_num($goldscale) + legacy_num($grnscale));
if ($redscale == 1) {
$redscale = "`@Yes";
} else {
$redscale = "`\$No";
}
if ($yellscale == 1) {
$yellscale = "`@Yes";
} else {
$yellscale = "`\$No";
}
if ($bluescale == 1) {
$bluescale = "`@Yes";
} else {
$bluescale = "`\$No";
}
if ($whtscale == 1) {
$whtscale = "`@Yes";
} else {
$whtscale = "`\$No";
}
if ($blkscale == 1) {
$blkscale = "`@Yes";
} else {
$blkscale = "`\$No";
}
if ($goldscale == 1) {
$goldscale = "`@Yes";
} else {
$goldscale = "`\$No";
}
if ($grnscale == 1) {
$grnscale = "`@Yes";
} else {
$grnscale = "`\$No";
}
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`b`c`\$C`^o`Ll`&o`)r`6e`@d `7Dragons`c`b`0");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`\$Red Dragons: `^%s`b`0",$reddrag);
legacy_rawoutput("</td><td>");
output("`b`^Yellow Dragons: %s`b`0",$yelldrag);
legacy_rawoutput("</td><td>");
output("`b`LBlue Dragons: `^%s`b`0",$bluedrag);
legacy_rawoutput("</td><td>");
output("`b`&White Dragons: `^%s`b`0",$whtdrag);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`\$Red Scale: `^%s`b`0",$redscale);
legacy_rawoutput("</td><td>");
output("`b`^Yellow Scale: %s`b`0",$yellscale);
legacy_rawoutput("</td><td>");
output("`b`LBlue Scale: `^%s`b`0",$bluescale);
legacy_rawoutput("</td><td>");
output("`b`&White Scale: `^%s`b`0",$whtscale);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`)Black Dragons: `^%s`b`0",$blkdrag);
legacy_rawoutput("</td><td>");
output("`b`6Gold Dragons: `^%s`b`0",$golddrag);
legacy_rawoutput("</td><td>");
output("`b`2Green Dragons: `^%s`b`0",$grndrag);
legacy_rawoutput("</td><td>");
output("`b`%Total Dragons: `^%s`b`0",$totaldrag);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`)Black Scale: `^%s`b`0",$blkscale);
legacy_rawoutput("</td><td>");
output("`b`6Gold Scale: `^%s`b`0",$goldscale);
legacy_rawoutput("</td><td>");
output("`b`2Green Scale: `^%s`b`0",$grnscale);
legacy_rawoutput("</td><td>");
output("`b`%Total Scales: `^%s`b`0",$totalscale);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here Music
	$userid = httpget("user");
	$allprefsu=unserialize(legacy_get_module_pref('allprefs','musicshop',$userid));
	if ($allprefsu['plute']==2) $plute = "`@Completed";	
	if ($allprefsu['pfiddle']==2) $pfiddle = "`@Completed";		
	if ($allprefsu['pbagpipes']==2) $pbagp = "`@Completed";		
	if ($allprefsu['pflute']==2) $pflute = "`@Completed";		
	if ($allprefsu['pkettledrums']==2) $pkett = "`@Completed";		
	if ($allprefsu['mlute']==2) $mlute = "`@Completed";		
	if ($allprefsu['mfiddle']==2) $mfiddle = "`@Completed";		
	if ($allprefsu['mbagpipes']==2) $mbagp = "`@Completed";		
	if ($allprefsu['mflute']==2) $mflute = "`@Completed";		
	if ($allprefsu['mkettledrums']==2) $mkett = "`@Completed";	
	if ($allprefsu['festival']==2) $festiv = "`@Completed";
	if ($allprefsu['madrigal']==2) $madrig = "`@Completed";		
	if ($allprefsu['dirges']==2) $dirges = "`@Completed";	
	if ($allprefsu['symphonies']==2) $symph = "`@Completed";	
	if ($allprefsu['sonatas']==2) $sonata = "`@Completed";
		if ($allprefsu['plute']==1) $plute = "`^Studying";	
		if ($allprefsu['pfiddle']==1) $pfiddle = "`^Studying";		
		if ($allprefsu['pbagpipes']==1) $pbagp = "`^Studying";		
		if ($allprefsu['pflute']==1) $pflute = "`^Studying";		
		if ($allprefsu['pkettledrums']==1) $pkett = "`^Studying";		
		if ($allprefsu['mlute']==1) $mlute = "`^Studying";		
		if ($allprefsu['mfiddle']==1) $mfiddle = "`^Studying";		
		if ($allprefsu['mbagpipes']==1) $mbagp = "`^Studying";		
		if ($allprefsu['mflute']==1) $mflute = "`^Studying";		
		if ($allprefsu['mkettledrums']==1) $mkett = "`^Studying";	
		if ($allprefsu['festival']==1) $festiv = "`^Studying";
		if ($allprefsu['madrigal']==1) $madrig = "`^Studying";		
		if ($allprefsu['dirges']==1) $dirges = "`^Studying";	
		if ($allprefsu['symphonies']==1) $symph = "`^Studying";	
		if ($allprefsu['sonatas']==1) $sonata = "`^Studying";
			if ($allprefsu['plute']==0) $plute = "`\$Not Yet Studied";	
			if ($allprefsu['pfiddle']==0) $pfiddle = "`\$Not Yet Studied";		
			if ($allprefsu['pbagpipes']==0) $pbagp = "`\$Not Yet Studied";		
			if ($allprefsu['pflute']==0) $pflute = "`\$Not Yet Studied";		
			if ($allprefsu['pkettledrums']==0) $pkett = "`\$Not Yet Studied";		
			if ($allprefsu['mlute']==0) $mlute = "`\$Not Yet Studied";		
			if ($allprefsu['mfiddle']==0) $mfiddle = "`\$Not Yet Studied";		
			if ($allprefsu['mbagpipes']==0) $mbagp = "`\$Not Yet Studied";		
			if ($allprefsu['mflute']==0) $mflute = "`\$Not Yet Studied";		
			if ($allprefsu['mkettledrums']==0) $mkett = "`\$Not Yet Studied";	
			if ($allprefsu['festival']==0) $festiv = "`\$Not Yet Studied";
			if ($allprefsu['madrigal']==0) $madrig = "`\$Not Yet Studied";		
			if ($allprefsu['dirges']==0) $dirges = "`\$Not Yet Studied";	
			if ($allprefsu['symphonies']==0) $symph = "`\$Not Yet Studied";	
			if ($allprefsu['sonatas']==0) $sonata = "`\$Not Yet Studied";
///value variables above, table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr><th>Performance</th><th>Instrument Making</th><th>Composition</th></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
$allprefs=unserialize(legacy_get_module_pref('allprefs','musicshop',$userid));
		if ($allprefs['masterful']>9) $musiclev = "`5`bThe Ultimate Supreme Grandmaster of Music`b";
		elseif ($allprefs['masterful']==9) $musiclev = "`6Third Level Supreme Grandmaster of Music";
		elseif ($allprefs['masterful']==8) $musiclev = "`QSecond Level Supreme Grandmaster of Music";
		elseif ($allprefs['masterful']==7) $musiclev = "`&First Level Supreme Grandmaster of Music";
		elseif ($allprefs['masterful']==6) $musiclev = "`\$Third Level Grandmaster of Music";
		elseif ($allprefs['masterful']==5) $musiclev = "`%Second Level Grandmaster of Music";
		elseif ($allprefs['masterful']==4) $musiclev = "`LFirst Level Grandmaster of Music";
		elseif ($allprefs['masterful']==3) $musiclev = "`#Third Level Master of Music";
		elseif ($allprefs['masterful']==2) $musiclev = "`@Second Level Master of Music";
		elseif ($allprefs['masterful']==1) $musiclev = "`^First Level Master of Music";
		elseif ($allprefs['masterful']==0) $musiclev = "`2Apprentice";
		else {}
output("`c`b`rMusical Studies - %s`b`c",$musiclev);
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`#Flute: %s`b`0",$pflute);
legacy_rawoutput("</td><td>");
output("`b`#Flute: %s`b`0",$mflute);
legacy_rawoutput("</td><td>");
output("`b`@F`2estival `^M`6usic: %s`b`0",$festiv);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`LFiddle: %s`b`0",$pfiddle);
legacy_rawoutput("</td><td>");
output("`b`LFiddle: %s`b`0",$mfiddle);
legacy_rawoutput("</td><td>");
output("`b`%M`5adrigal `%M`5usic: %s`b`0",$madrig);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`^Lute: %s`b`0",$plute);
legacy_rawoutput("</td><td>");
output("`b`^Lute: %s`b`0",$mlute);
legacy_rawoutput("</td><td>");
output("`b`\$S`4onatas: %s`b`0",$sonata);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`%Kettledrums: %s`b`0",$pkett);
legacy_rawoutput("</td><td>");
output("`b`%Kettledrums: %s`b`0",$mkett);
legacy_rawoutput("</td><td>");
output("`b`#S`3ymphonies: %s`b`0",$symph);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`\$B`@a`\$g`@p`\$i`@p`\$e`@s: %s`b`0",$pbagp);
legacy_rawoutput("</td><td>");
output("`b`\$B`@a`\$g`@p`\$i`@p`\$e`@s: %s`b`0",$mbagp);
legacy_rawoutput("</td><td>");
output("`b`)Dirges: %s`b`0",$dirges);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');	
///next area starts here - potions
                        $monkhood = legacy_get_module_pref("monkhood","witchgarden");
                        $venom = legacy_get_module_pref("venom","witchgarden");
                        $hemlock = legacy_get_module_pref("hemlock","witchgarden");
                        $mandrake = legacy_get_module_pref("mandrake","witchgarden");
                        $scale = legacy_get_module_pref("scale","witchgarden");
if($monkhood < 1){
$monkhood = "0";
}else{}
if($venom < 1){
$venom = "0";
}else{}
if($hemlock < 1){
$hemlock = "0";
}else{}
if($mandrake < 1){
$mandrake = "0";
}else{}
if($scale < 1){
$scale = "0";
}else{}
///Ingredients variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`LPotions Ingredients`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`^Basilisk Venom: %s`b`0",$venom);
legacy_rawoutput("</td><td>");
output("`b`@Monkhood: %s`b",$monkhood);
legacy_rawoutput('</td><td>');
output("`b`@Mandrake: %s `b`0",$mandrake);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`^Obsidian Dragon Scale: %s`b`0",$scale);
legacy_rawoutput("</td><td>");
output("`0");
legacy_rawoutput('</td><td>');
output("`b`@Hemlock: %s `b`0",$hemlock);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///Ingredients table ends here
///Brewed Potions variables begin here
$vires = legacy_get_module_pref("Vires","magicarena");
$level1 = legacy_get_module_pref("level1","magicarena");
$made1 = legacy_get_module_pref("made1","magicarena");
$valdevires = legacy_get_module_pref("ValdeVires","magicarena");
$level2 = legacy_get_module_pref("level2","magicarena");
$made2 = legacy_get_module_pref("made2","magicarena");
$tutaminis = legacy_get_module_pref("Tutaminis","magicarena");
$level3 = legacy_get_module_pref("level3","magicarena");
$made3 = legacy_get_module_pref("made3","magicarena");
$navitas = legacy_get_module_pref("Navitas","magicarena");
$level4 = legacy_get_module_pref("level4","magicarena");
$made4 = legacy_get_module_pref("made4","magicarena");
$confutonavitas = legacy_get_module_pref("ConfutoNavitas","magicarena");
$level5 = legacy_get_module_pref("level5","magicarena");
$made5 = legacy_get_module_pref("made5","magicarena");
$navi = legacy_get_module_pref("Navi","magicarena");
$level6 = legacy_get_module_pref("level6","magicarena");
$made6 = legacy_get_module_pref("made6","magicarena");
$diligo = legacy_get_module_pref("Diligo","magicarena");
$level7 = legacy_get_module_pref("level7","magicarena");
$made7 = legacy_get_module_pref("made7","magicarena");
$abominor = legacy_get_module_pref("Abominor","magicarena");
$level8 = legacy_get_module_pref("level8","magicarena");
$made8 = legacy_get_module_pref("made8","magicarena");
$fragilitas = legacy_get_module_pref("Fragilitas","magicarena");
$level9 = legacy_get_module_pref("level9","magicarena");
$made9 = legacy_get_module_pref("made9","magicarena");
$parumnex = legacy_get_module_pref("ParumNex","magicarena");
$level10 = legacy_get_module_pref("level10","magicarena");
$made10 = legacy_get_module_pref("made10","magicarena");
$propinquusutnex = legacy_get_module_pref("PropinquusutNex","magicarena");
$level11 = legacy_get_module_pref("level11","magicarena");
$made11 = legacy_get_module_pref("made11","magicarena");
$levoutsublimitas = legacy_get_module_pref("LevoutSublimitas","magicarena");
$level12 = legacy_get_module_pref("level12","magicarena");
$made12 = legacy_get_module_pref("made12","magicarena");
$umbra = legacy_get_module_pref("Umbra","magicarena");
$level13 = legacy_get_module_pref("level13","magicarena");
$made13 = legacy_get_module_pref("made13","magicarena");
$flammaofabyssus = legacy_get_module_pref("FlammaofAbyssus","magicarena");
$level14 = legacy_get_module_pref("level14","magicarena");
$made14 = legacy_get_module_pref("made14","magicarena");
///Potion Brewing variables end here
///Potion Brewing Table begins here
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr><th>Potion Name</th><th># Avail</th><th>Brew Lvl</th><th># Made</th><th>Effect</th></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`LPotions Brewed`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
if ($vires != 0) {
legacy_rawoutput("<td>");
output("`%`bVires`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$vires);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level1);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made1);
legacy_rawoutput("</td><td>");
output("`%`bStrength`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($valdevires != 0) {
legacy_rawoutput("<td>");
output("`#`bValde Vires`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$valdevires);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level2);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made2);
legacy_rawoutput("</td><td>");
output("`#`bSuper Strength`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($tutaminis != 0) {
legacy_rawoutput("<td>");
output("`%`bTutaminis`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$tutaminis);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level3);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made3);
legacy_rawoutput("</td><td>");
output("`%`bDefense`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($navitas != 0) {
legacy_rawoutput("<td>");
output("`#`bNavitas`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$navitas);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level4);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made4);
legacy_rawoutput("</td><td>");
output("`#`bEnergy`b`0");
legacy_rawoutput('</td></tr>');
} else {}
if ($confutonavitas != 0) {
legacy_rawoutput("<td>");
output("`%`bConfuto Navitas`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$confutonavitas);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level5);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made5);
legacy_rawoutput("</td><td>");
output("`%`bSupreme Energy`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($navi != 0) {
legacy_rawoutput("<td>");
output("`#`bNavi`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$navi);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level6);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made6);
legacy_rawoutput("</td><td>");
output("`#`bFlying`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($diligo != 0) {
legacy_rawoutput("<td>");
output("`%`bDiligo`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$diligo);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level7);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made7);
legacy_rawoutput("</td><td>");
output("`%`bLove`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($abominor != 0) {
legacy_rawoutput("<td>");
output("`#`bAbominor`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$abominor);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level8);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made8);
legacy_rawoutput("</td><td>");
output("`#`bHate`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($fragilitas != 0) {
legacy_rawoutput("<td>");
output("`%`bFragilitas`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$fragilitas);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level9);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made9);
legacy_rawoutput("</td><td>");
output("`%`bWeakness`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($parumnex != 0) {
legacy_rawoutput("<td>");
output("`#`bParum Nex`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$parumnex);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level10);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made10);
legacy_rawoutput("</td><td>");
output("`#`bLittle Death`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($propinquusutnex != 0) {
legacy_rawoutput("<td>");
output("`%`bPropinquus ut Nex`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$propinquusutnex);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level11);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made11);
legacy_rawoutput("</td><td>");
output("`%`bCloser To Death`b");
legacy_rawoutput('</td></tr>');
} else {}
 if ($levoutsublimitas != 0) {
 legacy_rawoutput("<td>");
output("`#`bLevo ut Sublimitas`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$levoutsublimitas);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level12);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made12);
legacy_rawoutput("</td><td>");
output("`#`bLift to the Heights`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($umbra != 0) {
legacy_rawoutput("<td>");
output("`%`bUmbra`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$umbra);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level13);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made13);
legacy_rawoutput("</td><td>");
output("`%`bShadows`b");
legacy_rawoutput('</td></tr>');
} else {}
if ($flammaofabyssus != 0) {
legacy_rawoutput("<td>");
output("`#`bFlamma of Abyssus`b`0");
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$flammaofabyssus);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$level14);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c",$made14);
legacy_rawoutput("</td><td>");
output("`#`bFlames of Hell`b");
legacy_rawoutput('</td></tr>');
} else {}
legacy_rawoutput('</table>');
///next area starts here - materials/donation points

                        $donorpoint = $session['user']['donation'];
                        $spentdonor = $session['user']['donationspent'];
                        $donoravail = (legacy_num($donorpoint) - legacy_num($spentdonor));
$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
$squares=$allprefs['squares'];
$planted=$allprefs['planthof'];
$allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
$blocks=$allprefs2['blocks'];
$allprefs3=unserialize(legacy_get_module_pref('allprefs',"metalmine",$session['user']['acctid']));
$ironore=$allprefs3['metal1'];
$copper=$allprefs3['metal2'];
$mithril=$allprefs3['metal3'];
///materials/donation points variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`b`c`EBuilding Materials/Donation Points`c`b`0");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`)Iron Ore: %s Grams`b`0",$ironore);
legacy_rawoutput("</td><td>");
output("`b`QCopper: %s Grams`b`0",$copper);
legacy_rawoutput("</td><td>");
output("`b`&Mithril: %s Grams`b`0",$mithril);
legacy_rawoutput("</td><td>");
output("`b`3Site Points Earned: %s`b`0",$donorpoint);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`EWood: %s`b`0",$squares);
legacy_rawoutput("</td><td>");
output("`b`7Stone: %s`b`0",$blocks);
legacy_rawoutput("</td><td>");
output("`b`2Trees Planted: `t%s`b`0",$planted);
legacy_rawoutput("</td><td>");
output("`b`#Site Points Available: %s`b`0",$donoravail);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - dycedarg-squire info
if (legacy_get_module_pref("active","academy")) {
           $class = array(0=>"Squire",1=>"Knight",2=>"Warlord");
           $title = legacy_translate_inline($class[legacy_get_module_pref("class","academy")]);
           $ptitles = legacy_get_module_pref("pclass","academy");
     if ($ptitles == 0){
            $ptitle = "`#Paladin";
     }elseif ($ptitles == 1){
            $ptitle = "`&Templar";
     }elseif ($ptitles == 2){
            $ptitle = "`QBerserker";
     }elseif ($ptitles == 3){
            $ptitle = "`LNinja";
     }else{
            $ptitle = "`^None";
} 
           $sqname = legacy_get_module_pref("name","academy");
           $sqlevel = legacy_get_module_pref("level","academy");
           $sqmin = legacy_get_module_setting("mindmg","academy");
           $sqmax = legacy_get_module_setting("maxdmg","academy");
     if ($title == "Squire"){
           $lowdmg = legacy_num($sqmin) + legacy_num(legacy_get_module_pref("level","academy"));
           $highdmg = legacy_num($sqmax) + legacy_num(legacy_get_module_pref("level","academy"));
}elseif ($title == "Knight"){
           $boostk = (legacy_num(legacy_get_module_setting("boost-knight","academy"))/100);
           $lowdmg = legacy_num($sqmin) + legacy_num(legacy_get_module_pref("level","academy"));
           $highdmg = round(legacy_num($sqmax) + legacy_num(legacy_get_module_pref("level","academy"))*legacy_num($boostk));
}elseif ($title == "Warlord"){
           $boostw = (legacy_num(legacy_get_module_setting("boost-warlord","academy"))/100);
           $lowdmg = legacy_num($sqmin) + legacy_num(legacy_get_module_pref("level","academy"));          
           $highdmg = round(legacy_num($sqmax) + legacy_num(legacy_get_module_pref("level","academy"))*legacy_num($boostw));
}else{}

           $accurate = legacy_get_module_pref("acc","academy");
///dycedarg-squire variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr></tr><tr>");
if ($class <= 2) {
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`2%s Information`c`b`0",$title);
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
} else {
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`2%s Information`c`b`0",$ptitle);
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
}
legacy_rawoutput("<td>");
output("`b`^%s `^the %s`b`0",$sqname,$title);
legacy_rawoutput("</td><td>");
output("`b`^Discipline: %s`^`b`0",$ptitle);
legacy_rawoutput("</td><td>");
$isdead = legacy_get_module_pref("dead","academy");
if ($isdead == 0) {
	$sqalive = "`b`@Alive`b";
} else if ($isdead == 1) {
	$sqalive ="`b`\$Dead`b";
} else {}
output("%s`0",$sqalive);
legacy_rawoutput('</td></tr>');
     if ($ptitles == 2){
$lowdmg = round(legacy_num($lowdmg) * 0);
$highdmg = round(legacy_num($highdmg) * (legacy_num(legacy_get_module_setting("boost-berserker","academy"))/100));
    }elseif ($ptitles == 3){
$lowdmg = round(legacy_num($lowdmg) * (legacy_num(legacy_get_module_setting("boost-ninja","academy"))/100));
$highdmg = round(legacy_num($highdmg) * (legacy_num(legacy_get_module_setting("boost-ninja","academy"))/100));
    }else{}
legacy_rawoutput("<td>");
output("`b`^Damage: %s - %s`b`0",$lowdmg,$highdmg);
legacy_rawoutput("</td><td>");
output("`b`^Accuracy: %s`b`0",$accurate);
legacy_rawoutput("</td><td>");
output("`b`^Level: %s`b`0",$sqlevel);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
}
///next area starts here - runes info
				$name1 = legacy_get_module_setting("first","runes");
				$name2 = legacy_get_module_setting("second","runes");
				$name3 = legacy_get_module_setting("third","runes");
				$name4 = legacy_get_module_setting("fourth","runes");
	$amntone = legacy_get_module_pref("amnt1","runes");
	$amnttwo = legacy_get_module_pref("amnt2","runes");
	$amntthree = legacy_get_module_pref("amnt3","runes");
	$amntfour = legacy_get_module_pref("amnt4","runes");
///runes variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`b`c`2Runes Owned`c`b`0");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`c`b`#%s`b`c`0",$name1);
legacy_rawoutput("</td><td>");
output("`c`b`@%s`b`c`0",$name2);
legacy_rawoutput("</td><td>");
output("`c`b`%%s`b`c`0",$name3);
legacy_rawoutput("</td><td>");
output("`c`b`L%s`b`c`0",$name4);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`c`b`^%s`b`c`0",$amntone);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c`0",$amnttwo);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c`0",$amntthree);
legacy_rawoutput("</td><td>");
output("`c`b`^%s`b`c`0",$amntfour);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - holy equipment
        $eqamu = legacy_get_module_pref("amuletname","mysticalshop");
	$eqring = legacy_get_module_pref("ringname","mysticalshop");
	$eqcloak = legacy_get_module_pref("cloakname","mysticalshop");
	$eqglove = legacy_get_module_pref("glovename","mysticalshop");
	$eqboot = legacy_get_module_pref("bootname","mysticalshop");
	$eqhelm = legacy_get_module_pref("helmname","mysticalshop");
	$eqmisc = legacy_get_module_pref("miscname","mysticalshop");
	$hatsize = legacy_get_module_pref("hatsize","haberdasher");
	$hatgold = legacy_get_module_pref("hatgold","haberdasher");
///holy equipment variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`!Holy Equipment/Haberdashery`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`&Helmet:`0 %s`b`0",$eqhelm);
legacy_rawoutput("</td><td>");
output("`b`6Amulet: `0%s`b`0",$eqamu);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`tCloak: `0%s`b`0",$eqcloak);
legacy_rawoutput("</td><td>");
output("`b`^Ring: `0%s`b`0",$eqring);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`7Gloves: `0%s`b`0",$eqglove);
legacy_rawoutput("</td><td>");
output("`b`EBoots: `0%s`b`0",$eqboot);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`LAccessory: `0%s`b`0",$eqmisc);
legacy_rawoutput("</td><td>");
if ($hatsize > 0) {
output("`b`GHat Size: %s `#- `^Value %s gold`b`0",$hatsize,$hatgold);
} else {
output ("`0");
}
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - ice fishing
$totalfish = legacy_get_module_pref("fishtotal","icefishing");
$redfish = legacy_get_module_pref("redtotal","icefishing");
$orangefish = legacy_get_module_pref("orangetotal","icefishing");
$yellowfish = legacy_get_module_pref("yellowtotal","icefishing");
$greenfish = legacy_get_module_pref("greentotal","icefishing");
$bluefish = legacy_get_module_pref("bluetotal","icefishing");
$purplefish = legacy_get_module_pref("purpletotal","icefishing");
$pinkfish = legacy_get_module_pref("pinktotal","icefishing");
$silverfish = legacy_get_module_pref("silvertotal","icefishing");
$whitefish = legacy_get_module_pref("whitetotal","icefishing");
$trophies = legacy_get_module_pref("rainbow","icefishing");
$spent = legacy_get_module_pref("rainbowspent","icefishing");
$trophiesavail = (legacy_num($trophies) - legacy_num($spent));
///ice fishing variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`&Ice `LFishing `#Information`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`\$Red Fish: `^ %s`b`0",$redfish);
legacy_rawoutput("</td><td>");
output("`b`QOrange Fish:`^ %s`b`0",$orangefish);
legacy_rawoutput("</td><td>");
output("`b`^Yellow Fish: %s`b`0",$yellowfish);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`2Green Fish: `^ %s`b`0",$greenfish);
legacy_rawoutput("</td><td>");
output("`b`LBlue Fish:`^ %s`b`0",$bluefish);
legacy_rawoutput("</td><td>");
output("`b`%Purple Fish: `^%s`b`0",$purplefish);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`RPink Fish: `^ %s`b`0",$pinkfish);
legacy_rawoutput("</td><td>");
output("`b`)Silver Fish:`^ %s`b`0",$silverfish);
legacy_rawoutput("</td><td>");
output("`b`&White Fish: `^%s`b`0",$whitefish);
legacy_rawoutput('</td></tr>');
legacy_rawoutput("<td>");
output("`b`VTotal Fish: `^ %s`b`0",$totalfish);
legacy_rawoutput("</td><td>");
output("`b`3Trophies Earned:`^ %s`b`0",$trophies);
legacy_rawoutput("</td><td>");
output("`b`#Trophies Available: `^%s`b`0",$trophiesavail);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
///next area starts here - pet info
                 $haspet = legacy_get_module_pref("haspet","petshop");
           if ($haspet == 1){
$pettype = legacy_get_module_pref("petname","petshop");
$petname = legacy_get_module_pref("customname","petshop");
$petsex = legacy_get_module_pref("petgender","petshop");
$petgender = array(0=>"`b`#Male`0`b",1=>"`b`RFemale`b");
$petuses = legacy_get_module_pref("petturns","petshop");
///pet variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`%Pet Information`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`&Name: `0 %s`b`0",$petname);
legacy_rawoutput("</td><td>");
output("%s`0",$petgender[(int)$petsex]);
legacy_rawoutput("</td><td>");
output("`b%s`b`0",$pettype);
legacy_rawoutput("</td><td>");
output("`b`@Turns: %s`b`0",$petuses);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
}
///next area starts here - fairy dragon info
                 $hasfd = legacy_get_module_pref("foundfairydragon","fairydragon");
           if ($hasfd == 1){
$fdage = legacy_get_module_pref("fairydragonage","fairydragon");
$fdspan = legacy_get_module_pref("fairydragonlifespan","fairydragon");
$fdhalf = round(legacy_num($fdspan)/2);
$fdold = abs(legacy_num($fdspan)-2);
$fdperm = legacy_get_module_pref("fdperm","fairydragon");
$fdname = legacy_get_module_pref("fairyname","fairydragon");
$fdsex = legacy_get_module_pref("fdsex","fairydragon");
$fdfights = legacy_get_module_pref("fduses","fairydragon");
$fdexp = legacy_get_module_pref("fairydragonexp","fairydragon");
///fairy dragon variables end here, table begins
legacy_rawoutput("<h4></h4><table border='1' align='center'><tr>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
legacy_rawoutput("<big>");
output("`c`b`@Fairy Dragon Information`b`c");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("</big>");
legacy_rawoutput("<td>");
output("`b`&Name: `0 %s`b`0",$fdname);
legacy_rawoutput("</td><td>");
output("%s`0",legacy_translate_inline($fdsex?"`b`%Female`b`0":"`b`!Male`b`0"));
legacy_rawoutput("</td><td>");
if ($fdperm == 1) {
output("`b`6Immortal`b");
}else if ($fdage == 0){
output("`b`@Newborn`b");
}else if ($fdage < $fdhalf){
output("`b`@Age: %s Days`b",$fdage);
}else if ($fdage < $fdold){
output("`b`^Age: %s Days`b",$fdage);
}else if ($fdage >= $fdold){
output("`b`\$Age: %s Days`b",$fdage);
}
legacy_rawoutput("</td><td>");
output("`b`@Turns: %s`b`0",$fdfights);
legacy_rawoutput("</td><td>");
output("`b`#Experience: %s`b`0",$fdexp);
legacy_rawoutput('</td></tr>');
legacy_rawoutput('</table>');
}
add_item(11);
?>