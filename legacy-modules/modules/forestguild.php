<?php
//Idea from an unreleased module, "Magic Town," by Siegfried
function forestguild_getmoduleinfo() {
	$info = array(
		"name"=>"Forest Guild",
		"author"=>"`%K`1alisiin`0, idea from Magic Town by Siegfried",
		"version"=>"1.1.0",
		"category"=>"Not Releasable",
		"download"=>"Not Released Publicly",
			"settings"=>array(
			"Forest Guild Settings,title",
			"mstrname"=>"What's the name of the Guild Mistress?|`^S`Gabriana`0",	
			"maxlevel"=>"MAX level to see Guild Mistress,range,1,15|6",
			"maxdk"=>"MAX number of times can see Guild Mistress per DK cycle,range,1,5|3",
			"potion" => "Does Guild Mistress give healing potion to defeated player?, bool|1",
			"Charm Guild,title",
			"maxchm"=>"MAX Charm Gain,int|7",
			"chmname"=>"What's the name of the Charm Master?|Spindrifter",
			"chmcost"=>"How many turns does this guild cost?, int|5",
			"Battle Guild,title",
			"maxatk"=>"MAX Attack Gain,int|3",
			"attkname"=>"What's the name of the Battle Master?|Thor",
			"attkcost"=>"How many gems does this guild cost?, int|3",
			"Defense Guild,title",
			"maxdef"=>"MAX Defense Gain,int|3",
			"defname"=>"What's the name of the Defense Master?|Miyagi",
			"defcost"=>"How much favor does this guild cost?, int|25",
			"Apothcary,title",
			"maxhtp"=>"MAX HP Boost per DK of user,int|2",
			"hpname"=>"What's the name of the Apothecary Master?|Baldur",
			"hpcost"=>"How much gold does this guild cost, int|500",
			"Well of Wisdom,title",
			"maxexp"=>"MAX EXP Gain,int|5000",
			"expname"=>"What's the name of the Keeper of the Well of Wisdom?|Mimir",
			"expcost"=>"How many turns does this guild cost?, int|5",
			"`^Note: Do NOT change the name of this guild's Master - Flavor,note",
			"The Chapel,title",
			"maxfvr"=>"MAX Favor Gain,int|100",
			"fvrname"=>"What's the name of the Favor Master?|Castor",
			"fvrcost"=>"How much gold does this guild cost?, int|500",
			"Afterlife Guild,title",
			"maxdth"=>"MAX Grave Fights Gain,range,4,7|6",
			"`^Note: The amount you can get is double what you set here,note",
			"dthname"=>"What's the name of the Afterlife Master?|Hel",
			"dthcost"=>"How much favor does this guild cost?, int|75",
			"Stamina Guild,title",
			"maxtrn"=>"MAX Turns Gain,int|15",
			"trnname"=>"What's the name of the Stamina Master?|Pollux",
			"trncost"=>"How much favor does this guild cost?, int|40",
			"Gold Mining Guild,title",
			"maxgld"=>"MAX Gold Found per DK of user,int|50",
			"gldname"=>"What's the name of the Gold Mining Master?|Aesir",
			"`^Note: There is no cost setting for this guild - it costs all available PVP fights,note",
			"Gem Mining Guild,title",
			"maxgems"=>"MAX Gems Found per 100 DK of user,range,5,15|10",
			"`^Note: if player has fewer than 100 DK - the mechanics interpret as being 100 DK,note",
			"gmsname"=>"What's the name of the Gem Mining Master?|Andvari",
			"gmscost"=>"How much gold does this guild cost?, int|2500",
			"`^Note: Do NOT change the name of this guild's Master - Flavor,note",
			"PVP Guild,title",
			"maxpvp"=>"MAX PVP Gain,int|4",
			"pvpname"=>"What's the name of the PVP Master?|Loki",
			"pvpcost"=>"How many torments or bragging turns does this guild cost?, int|10",
			"`^Note: Do NOT change the name of this guild's Master - Flavor,note",
			"Travel Guild,title",
			"maxtrvl"=>"MAX Travel Gain,int|9",
			"trvlname"=>"What's the name of the Travel Master?|Meili",
			"trvlcost"=>"How mmany torments or bragging turns does this guild cost?, int|5",
			"Valor Guild,title",
			"maxvlr"=>"MAX Valor Token,int|12",
			"vlrname"=>"What's the name of the Valor Master?|Kaminari",
			"vlrcost"=>"How mmany gems does this guild cost?, int|5",
			"`^Note: Do NOT change the name of this guild's Master - Flavor,note",
			"Ethics Guild,title",
			"maxalin"=>"MAX Alignment Gain,int|25",
			"alinname"=>"What's the name of the Ethics Master?|Verdandi",
			"alincost"=>"How many turns does this guild cost?, int|3",
			"Tactics Guild,title",
			"maxspc"=>"MAX Number of Specialty Levels,int|12",
			"spcname"=>"What's the name of the Tactics Master?|Sif",
			"spccost"=>"How many gems does this guild cost?, int|3",
			"Fensalir,title",
			"boonname"=>"What's the name of the Boon Master?|Freyja",
			"`^Note: There is no cost setting for this guild - it costs all available PVP fights,note",
			"`^Note: Do NOT change the name of Fensalir's Master - Flavor,note",
			),
		"prefs"=>array(
			"chmtdy" => "Has the player seen the charm guild today?, bool|0",
			"chmuse"=>"How many times can they visit the charm guild?,int|0",
			"attktdy" => "Has the player seen the battle guild today?, bool|0",
			"attkuse"=>"How many times can they visit the battle guild?,int|0",
			"attkgaind"=>"How many attack points were gained?,int|0",		
			"deftdy" => "Has the player seen the defense guild today?, bool|0",
			"defdus"=>"How many times can they visit the defense guild?,int|0",
			"defgaind"=>"How many defense points were gained?,int|0",		
			"hptdy" => "Has the player seen the apothecary today?, bool|0",
			"hpuses"=>"How many times can they visit the apothecary?,int|0",
			"exptdy" => "Has the player seen the well of wisdom today?, bool|0",
			"expuses"=>"How many times can they visit the well of wisdom?,int|0",
			"fvrtdy" => "Has the player seen the chapel today?, bool|0",
			"fvruses"=>"How many times can they visit chapel?,int|0",
			"dthtdy" => "Has the player seen the afterlife guild today?, bool|0",
			"dthuses"=>"How many times can they visit the afterlife guild?,int|0",
			"trntdy" => "Has the player seen the stamina guild today?, bool|0",
			"trnuses"=>"How many times can they visit the stamina guild?,int|0",
			"gldtdy" => "Has the player seen the gold mining guild today?, bool|0",
			"glduses"=>"How many times can they visit the gold mining guild?,int|0",
			"gmstdy" => "Has the player seen the gem mining guild today?, bool|0",
			"gmsuses"=>"How many times can they visit the gem mining guild?,int|0",
			"pvptdy" => "Has the player seen the pvp guild today?, bool|0",
			"pvpuses"=>"How many times can they visit the pvp guild?,int|0",
			"trvltdy" => "Has the player seen the travel guild today?, bool|0",
			"trvluses"=>"How many times can they visit the travel guild?,int|0",
			"vlrtdy" => "Has the player seen the valor guild today?, bool|0",
			"vlruses"=>"How many times can they visit the valor guild?,int|0",
			"alintdy" => "Has the player seen the ethics guild today?, bool|0",
			"alinuses"=>"How many times can they visit the ethics guild?,int|0",
			"spctdy" => "Has the player seen the tactics guild today?, bool|0",
			"spcuses"=>"How many times can they visit the tactics guild?,int|0",
			"boontdy" => "Has the player seen Fensalir today?, bool|0",
			"boonuses"=>"How many times can they visit Fensalir?,int|0",
			"mstftdy" => "Has the player fought the guild master today?, bool|0",
			"mstftdk" => "How many times has the player fought the guild mistress this DK cycle?,int|0",
			"`^Note: Do not touch the prefs in this area - they control navigation,note",
			"seenbefore" => "Has the player been to the Forest Guild yet today today?, bool|0",
			"inahouse" => "Are they in a guild?, bool|0",
			"ordrsvc" => "Are they ordering service?, bool|0",
			"booned" => "Are they ordering boon right now?, bool|0",
			"granted" => "Is their wish granted right now?, bool|0",
			"enteronce" => "Did they enter once already?, bool|0",
			"gonehiking"=>"Has Travel Master gone hiking?, bool|0",
			"valrlife"=>"Has player EVER entered The Valor Guild in lifetime?, bool|0",
			"`^Note: Do not touch the prefs in this area - they control navigation,note",
			),
		);
	return $info;
}
function forestguild_install(){
	global $session;
	debug("Adding Hooks");
	module_addhook("forest");
	module_addhook("newday");
	module_addhook("dragonkill");
	return true;
}
function forestguild_uninstall() {
	output("Uninstalling this module.`n");
	return true;
}
function forestguild_dohook($hookname, $args){
	global $session;	
		switch($hookname) {
			
		case "forest":	
		legacy_set_module_pref("inahouse",0);
		legacy_set_module_pref("seenbefore",0);
		legacy_set_module_pref("ordrsvc",0);
		legacy_set_module_pref("booned",0);		
		legacy_set_module_pref("enteronce",0);
		legacy_addnav("G?`t The `GForest `tGuild`0","runmodule.php?module=forestguild");
		return $args;
		break;
		
		case "dragonkill":
		legacy_set_module_pref("mstftdk",0);
		return $args;
		break;
		
		case "newday":
		//if ($session['user']['experience'] < 1) {	
			//increment_module_pref("mstftdk",-3);
			//$fought = get_module_pref("mstftdk");
			//if ($fought < 0) {
				//$fought = ($fought * -1);
				//increment_module_pref("mstftdk",$fought);
				//} else {}
			//} else {}
		//$fought = get_module_pref("mstftdk");	
		$defgaind = legacy_get_module_pref("defgaind");
		$attkgand = legacy_get_module_pref("attkgaind");
		$atkloss = legacy_get_module_pref("attkgaind");
		output("`n`QYou lost any Defense or Attack Points you gained yesterday at `tThe`G Forest`t Guild`Q, perahps you should visit again today!`n");
		$session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($atkloss);
		legacy_set_module_pref("attkgaind",0);
		$defloss = legacy_get_module_pref("defgaind");
		$session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($defloss);
		legacy_set_module_pref("defgaind",0);
		legacy_set_module_pref("chmtdy",0);
		legacy_set_module_pref("attktdy",0);
		legacy_set_module_pref("deftdy",0);
		legacy_set_module_pref("hptdy",0);
		legacy_set_module_pref("exptdy",0);
		legacy_set_module_pref("fvrtdy",0);
		legacy_set_module_pref("dthtdy",0);
		legacy_set_module_pref("trntdy",0);
		legacy_set_module_pref("gldtdy",0);
		legacy_set_module_pref("gmstdy",0);
		legacy_set_module_pref("pvptdy",0);
		legacy_set_module_pref("trvltdy",0);
		legacy_set_module_pref("vlrtdy",0);
		legacy_set_module_pref("alintdy",0);
		legacy_set_module_pref("spctdy",0);
		legacy_set_module_pref("boontdy",0);
		legacy_set_module_pref("mstftdy",0);
			if (legacy_get_module_pref("chmuse") >=1) {
				legacy_increment_module_pref("chmuse",-1);
					} else {}
			if (legacy_get_module_pref("attkuse") >=1) {
				legacy_increment_module_pref("attkuse",-1);
					} else {}
			if (legacy_get_module_pref("defdus") >=1) {
				legacy_increment_module_pref("defdus",-1);
					} else {}
			if (legacy_get_module_pref("hpuses") >=1) {
				legacy_increment_module_pref("hpuses",-1);
					} else {}
			if (legacy_get_module_pref("expuses") >=1) {
				legacy_increment_module_pref("expuses",-1);
					} else {}
			if (legacy_get_module_pref("fvruses") >=1) {
				legacy_increment_module_pref("fvruses",-1);
					} else {}
			if (legacy_get_module_pref("dthuses") >=1) {
				legacy_increment_module_pref("dthuses",-1);
					} else {}
			if (legacy_get_module_pref("trnuses") >=1) {
				legacy_increment_module_pref("trnuses",-1);
					} else {}
			if (legacy_get_module_pref("glduses") >=1) {
				legacy_increment_module_pref("glduses",-1);
					} else {}
			if (legacy_get_module_pref("gmsuses") >=1) {
				legacy_increment_module_pref("gmsuses",-1);
					} else {}
			if (legacy_get_module_pref("pvpuses") >=1) {
				legacy_increment_module_pref("pvpuses",-1);
					} else {}
			if (legacy_get_module_pref("trvluses") >=1) {
				legacy_increment_module_pref("trvluses",-1);
					} else {}
			if (legacy_get_module_pref("vlruses") >=1) {
				legacy_increment_module_pref("vlruses",-1);
					} else {}
			if (legacy_get_module_pref("alinuses") >=1) {
				legacy_increment_module_pref("alinuses",-1);
					} else {}
			if (legacy_get_module_pref("spcuses") >=1) {
				legacy_increment_module_pref("spcuses",-1);
					} else {}
			if (legacy_get_module_pref("boonuses") >=1) {
				legacy_increment_module_pref("boonuses",-1);
					} else {}
		return $args;
		break;
	}}
function forestguild_run() {
	require_once("lib/increment_specialty.php");
	require_once("modules/lib/itemhandler.php");
	require_once("lib/names.php");
	global $session;
	$op=httpget('op');
	$op2=httpget('op2');
	page_header("The Forest Guild");
	$chmtdy = legacy_get_module_pref("chmtdy");
	$chmuse = legacy_get_module_pref("chmuse");
	$chmname = legacy_get_module_setting("chmname");
	$attktdy = legacy_get_module_pref("attktdy");
	$attkuse = legacy_get_module_pref("attkuse");
	$attkname = legacy_get_module_setting("attkname");
	$deftdy = legacy_get_module_pref("deftdy");
	$defdus = legacy_get_module_pref("defdus");
	$defname = legacy_get_module_setting("defname");
	$hptdy = legacy_get_module_pref("hptdy");
	$hpuses = legacy_get_module_pref("hpuses");
	$hpname = legacy_get_module_setting("hpname");
	$exptdy = legacy_get_module_pref("exptdy");
	$expuses = legacy_get_module_pref("expuses");
	$expname = legacy_get_module_setting("expname");
	$fvrtdy = legacy_get_module_pref("fvrtdy");
	$fvruses = legacy_get_module_pref("fvruses");
	$fvrname = legacy_get_module_setting("fvrname");
	$dthtdy = legacy_get_module_pref("dthtdy");
	$dthuses = legacy_get_module_pref("dthuses");
	$dthname = legacy_get_module_setting("dthname");
	$trntdy = legacy_get_module_pref("trntdy");
	$trnuses = legacy_get_module_pref("trnuses");
	$trnname = legacy_get_module_setting("trnname");
	$gldtdy = legacy_get_module_pref("gldtdy");
	$glduses = legacy_get_module_pref("glduses");
	$gldname = legacy_get_module_setting("gldname");
	$gmstdy = legacy_get_module_pref("gmstdy");
	$gmsuses = legacy_get_module_pref("gmsuses");
	$gmsname = legacy_get_module_setting("gmsname");
	$pvptdy = legacy_get_module_pref("pvptdy");
	$pvpuses = legacy_get_module_pref("pvpuses");
	$pvpname = legacy_get_module_setting("pvpname");
	$trvltdy = legacy_get_module_pref("trvltdy");
	$trvluses = legacy_get_module_pref("trvluses");
	$trvlname = legacy_get_module_setting("trvlname");
	$vlrtdy = legacy_get_module_pref("vlrtdy");
	$vlruses = legacy_get_module_pref("vlruses");
	$vlrname = legacy_get_module_setting("vlrname");
	$alintdy = legacy_get_module_pref("alintdy");
	$alinuses = legacy_get_module_pref("alinuses");
	$alinname = legacy_get_module_setting("alinname");
	$spctdy = legacy_get_module_pref("spctdy");
	$spcuses = legacy_get_module_pref("spcuses");
	$spcname = legacy_get_module_setting("spcname");
	$boontdy = legacy_get_module_pref("boontdy");
	$boonuses = legacy_get_module_pref("boonuses");
	$boonname = legacy_get_module_setting("boonname");
	$potion = legacy_get_module_setting("potion");
	$maxdk = legacy_get_module_setting("maxdk");
	$maxlevel = legacy_get_module_setting("maxlevel");
	$mstftdy = legacy_get_module_pref("mstftdy");
	$mstftdk = legacy_get_module_pref("mstftdk");
	$mstrname = legacy_get_module_setting("mstrname");
	$seenbefore = legacy_get_module_pref("seenbefore");
	$inahouse = legacy_get_module_pref("inahouse");
	$ordrsvc = legacy_get_module_pref("ordrsvc");
	$booned = legacy_get_module_pref("booned");
	$granted = legacy_get_module_pref("granted");
	$enteronce = legacy_get_module_pref("enteronce");
	if ($op == "") {
		} else if ($op =="enter" or $op == "finish"){
		legacy_addnav(" Forest ");		
		legacy_addnav("`@Return to Forest", "forest.php");
		} else {
			legacy_addnav(" No Thanks ");		
			legacy_addnav("`@Return to Forest", "forest.php");
			}
	legacy_addnav(" Guildmistress ");
	legacy_addnav("`tTalk To $mstrname","runmodule.php?module=forestguild&op=guildmistress");
	if ($op == "") {
	legacy_addnav(" `^Chicken Out`0 ");		
	legacy_addnav("`@Return To Forest", "forest.php");
	}
	///This is a monster bitch of a boolean argument so that the dialogues work correctly, don't fuck with it - it works
	if ($booned == 0) {
		if ($ordrsvc == 1) {
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			} else if ($inahouse == 1) {
				} else if ($inahouse == 0 && $seenbefore == 1) {
					output("`t`c`bThe `GForest `tGuild`b`c");
					legacy_rawoutput("<big>");
					output("`nReturning to the main hall, you decide to pull out your schedule and see what else");
					output("you can do here today...`n");
					legacy_rawoutput("</big>");
					legacy_set_module_pref("inahouse",1);
						} else if ($inahouse == 0 && $seenbefore == 0) {
							$plyrname = get_player_basename();
							if ($plyrname == $mstrname) {
								$mstrname = "`%K`!alisiin";
								} else {}
							page_header("The Forest Guild");
							output("`t`c`bThe `GForest `tGuild`0`b`c");
							legacy_rawoutput("<big>");
							output("`nThis is the Forest Guild, an ancient school where many disciplines are studied.`n");
							output("Many of the great Kujitai Warriors have honed their skills here.`n`n");
							output("As you enter the Guild, you see many warriors, adventurers and scholars, all");
							output("intent on their studies, however, several of them take the time to welcome you. `n `n");
							output("The entrance hall is buzzing with activity.  The hall has the look about it of being");
							output("still in the forest...you realize it was intentionally built to appear that way.`n`n");
							output("As you enter you see %s `therself, sparring with a few of her students, ",$mstrname);
							output("quizzing a few others...and teaching various other useful skills to still others.`n");
							output("`nIt seems there is something here for everyone!!`n`n");
							output("Will you approach %s`t...Or do ye have no nerve??",$mstrname);
							legacy_rawoutput("<big>");
							legacy_set_module_pref("inahouse",1);
							legacy_set_module_pref("seenbefore",1);
							} else {}
		} ///This is the end of one grand royal bitch of a boolean argument.
		
		switch($op){
			
		case "enter":
		page_header("The Forest Guild");
		legacy_set_module_pref("ordrsvc",0);
		legacy_set_module_pref("enteronce",0);
		if ($boonuses >0  && $boontdy == 0){
			legacy_addnav( " Fensalir ");
			legacy_addnav("Visit `#$boonname","runmodule.php?module=forestguild&op=boon");
			} else{}
		legacy_addnav(" The Guilds ");
		if ($chmuse >0  && $chmtdy == 0){
			legacy_addnav("`RCharm Guild","runmodule.php?module=forestguild&op=chrm");
			} else{}
		if ($attkuse >0  && $attktdy == 0){
			legacy_addnav("`4Battle Guild","runmodule.php?module=forestguild&op=attk");
			} else{}
		if ($defdus >0  && $deftdy == 0){
			legacy_addnav("`3Defense Guild","runmodule.php?module=forestguild&op=dfend");
			} else{}
		if ($hpuses >0  && $hptdy == 0){
			legacy_addnav("`@Apothecary","runmodule.php?module=forestguild&op=life");
			} else{}
		if ($expuses >0  && $exptdy == 0){
			legacy_addnav("`VWell of Wisdom","runmodule.php?module=forestguild&op=expnc");
			} else{}
		if ($fvruses >0  && $fvrtdy == 0){
			legacy_addnav("`\$The Chapel","runmodule.php?module=forestguild&op=favr");
			} else{}
		if ($dthuses >0  && $dthtdy == 0){
			legacy_addnav("`7Afterlife Guild","runmodule.php?module=forestguild&op=deth");
			} else{}
		if ($trnuses >0  && $trntdy == 0){
			legacy_addnav("`GStamina Guild","runmodule.php?module=forestguild&op=energ");
			} else{}
		if ($glduses >0  && $gldtdy == 0){
			legacy_addnav("`^Gold Mining Guild","runmodule.php?module=forestguild&op=wealth");
			} else{}
		if ($gmsuses >0  && $gmstdy == 0){
			legacy_addnav("`%Gem Mining Guild","runmodule.php?module=forestguild&op=sparkly");
			} else{}
		if ($pvpuses >0  && $pvptdy == 0){
			legacy_addnav("`EPVP Guild","runmodule.php?module=forestguild&op=pkgld");
			} else{}
		if ($trvluses >0  && $trvltdy == 0){
			legacy_addnav("`2Travel Guild","runmodule.php?module=forestguild&op=trvl");
			} else{}
		if ($vlruses >0  && $vlrtdy == 0){
			legacy_addnav("`QValor Guild","runmodule.php?module=forestguild&op=valr");
			} else{}
		if ($alinuses >0  && $alintdy == 0){
			legacy_addnav("`&Ethics Guild","runmodule.php?module=forestguild&op=alngld");
			} else{}
		if ($spcuses >0  && $spctdy == 0){
			legacy_addnav("`LTactics Guild","runmodule.php?module=forestguild&op=spcgld");
			} else{}
		legacy_addnav(" Guildmistress ");
		$maxout = legacy_get_module_setting("maxlevel");
			if ($session['user']['level'] <= $maxout && $mstftdy == 0 && $mstftdk < $maxdk){
				legacy_addnav("`\$Fight $mstrname","runmodule.php?module=forestguild&op=guildguy");
				}
		break;
		
		case "chrm":	
		page_header("The Charm Guild");
		output("`c`b`RThe Charm Guild`b`c`0");	
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$chmname = legacy_get_module_setting("chmname");
		$chmcost = legacy_get_module_setting("chmcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		$plyrsex = $session['user']['sex'];
		if ($plyrsex == 0) {
			$gender = "male";
			} else if ($plyrsex == 1) {
				$gender = "female";
				} else {}
		if ($chmname == $plyrname) {
			$chmname = "`QE`2ndire";
			} else {}
		if ($trnname == $plyrname) {
			$trnname = "`QE`2ndire";
			} else {}
		legacy_set_module_pref("enteronce",1);
		if ($enteronce == 0 && $ordrsvc == 0) {
			$enteronce = legacy_get_module_pref("enteronce");
			legacy_rawoutput("<big>");
			output("`RYou enter The Charm Guild and are amazed at how many people are in the room!  This place is really popular!`n`nIn the");
			output("Chambers, there are beauty salon stations, wardrobes and changing rooms, and there are classes of both men and women ");	
			output("learning ettiquette.`n`nAmid all this bustle, you see a jovial-looking man with icy blue eyes and a kind smile.  His wispy ");
			output("silver hair flows to his shoulders, barely contained.  It adds a level of attractiveness to him that makes you realize ");
			output("immediately that you are in the presence of a true master!`n`nYou feel sure he can help you!`n`nYou approach, and he smiles ");
			output("warmly at you.  \"Hello, `R%s`R, I am`R %s`R, and I help ",$plyrname,$chmname);
			switch($gender){
			
			case "male":
			output("laddies like yourself to becme dashing and debonair!\"");
			legacy_rawoutput("</big>");
			break;
			
			case "female":
			output("lassies like yourself to become real ladies!\"");
			legacy_rawoutput("</big>");
			break;
			}
			legacy_rawoutput("<big>");
			output("`n`n`R It will take a litte time, however...in fact, `R%s`R turns, to be exact!`n`n",$chmcost);
			legacy_rawoutput("</big>");
			if ($session ['user']['turns'] >= $chmcost) {
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_rawoutput("<big>");
				output("`RWould you care to try?");
				legacy_rawoutput("</big>");
				}else {}
		} else {}
			if ($session ['user']['turns'] >= $chmcost) {
				legacy_set_module_pref("ordrsvc",1);
				switch($gender){
					
				case "female";
				legacy_addnav (" Actions ");
				legacy_addnav("`RLearn Charm","runmodule.php?module=forestguild&op=chrm&op2=yes");
				break;
					
				case "male":
				legacy_addnav (" Actions ");
				legacy_addnav("`RBecome A Gentleman","runmodule.php?module=forestguild&op=chrm&op2=yes");
				break;
				}
			} else if ($session ['user']['turns'] < $chmcost) {
				legacy_rawoutput("<big>");
				output("`n`RI see that you are a little short on time today.  Perhaps `R%s`R could help you out!!`n`n",$trnname);
					switch (e_rand(1,6)) {
						
					case 1:
					legacy_rawoutput("<big>");
					output("`R\"Hey, by the way, What kind of car does a Jedi Master drive? A small one ... a Toy-Yoda!!\"");
					legacy_rawoutput("</big>");
					break;
						
					case 2:
					legacy_rawoutput("<big>");
					output("`RAfter being in the presence of the master, you realize you no longer are wearing trousers. You ");
					output("realize then that he has charmed the pants off you...");
					legacy_rawoutput("</big>");
					break;
						
					case 3:
					legacy_rawoutput("<big>");
					output("`R\"Hey, by the way, Why was the Princess standing outside the photo shop?  Waiting for her prints ");
					output("(Prince) to come!\"");
					legacy_rawoutput("</big>");
					break;
						
					case 4:
					legacy_rawoutput("<big>");
					output("`RA group of bulls was standing on a hill top when a gust of wind blew over the adult bulls but not");
					output("the small ones.  Why??  Because wee bulls wobble...but they don't fall down!!");
					legacy_rawoutput("</big>");
					break;
						
					case 5:
					legacy_rawoutput("<big>");
					output("`R\"Hey, by the way, Why couldn't the bicycle make it up the hill?  Because it was two tired!!");
					legacy_rawoutput("</big>");
					break;
						
					case 6:
					legacy_rawoutput("<big>");
					output("`R\"I stopped at a monastery for lunch and tried their 'fish and chips' special. It was fantastic.`n");
					output("I went back to the kitchen to compliment the cook and asked the first person I saw, 'Are you the ");
					output("fish fryer (friar)?'  The response was 'No, I am the chip monk!!'\"");
					legacy_rawoutput("</big>");
					break;
					}
				legacy_addnav( " Forest Guild ");
				legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
				}		
				switch($op2){
								
				case "yes":
				$usedtoday++;
				legacy_set_module_pref("chmtdy",$usedtoday);
				$plyrsex = $session['user']['sex'];
				$maxchm = legacy_get_module_setting("maxchm");
				$chmgain=(e_rand(1,$maxchm));
				legacy_set_module_pref("ordrsvc",0);
				legacy_blocknav("forest.php");
				legacy_addnav(" Forest Guild ");
				legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
				legacy_blocknav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
				$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num($chmgain);
				$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($chmcost);
				$inahouse = legacy_get_module_pref("inahouse");
				legacy_blocknav ("runmodule.php?module=forestguild&op=chrm&op2=yes");
				if ($plyrsex == 1) {
					legacy_rawoutput("<big>");
					output("`RYou commit yourself to the lessons, and `R%s`R sends you to the group of other young ladies",$chmname);
					output(" who are learning comportment and etiquette.`n`nAfter that lesson, `R%s`R sets you up with ",$chmname);
					output("a beautician.  She does your hair, makeup and nails.`n`nThen another lady takes you to the wardrobes ");
					output("and fixes you up with a new outfit.`n`nWhen you are all done you look and feel fabulous!`n`nYou are ");
					output("glowing!`n`nYou curtsey demurely to `R%s`R, thanking him for his time.`n`nHe looks you over,",$chmname);
					output(" and nods approval.  \"Please come again, anytime, Miss `R%s`R!!\"`n`n",$plyrname);
					output("`RYou gain `R%s`R Charm!!",$chmgain);
					legacy_rawoutput("</big>");
					} else if ($plyrsex == 0) {
						legacy_rawoutput("<big>");
						output("`RYou commit yourself to the lessons and `R%s`R sends you to the group of other men who are ",$chmname);
						output("learning things like basic table manners and chivalry.`n`nAfter that lesson, `R%s`R sets you ",$chmname);
						output("up with a barber, who fixes up your hair and cleans your fingernails.`n`nThen a gentleman comes by ");
						output("and takes you to the wardrobes, and fixes you up with a spiffy new set of threads.`n`nWhen he is done,");
						output(" you feel a bit more confident, and you stand tall and proud.`n`nYou shake hands vigorously with ");
						output("`R%s`R, thanking him for his time.`n`n`R%s`R returns an equally firm and vigorous ",$chmname,$chmname);
						output("handshake.`n`n\"Please come again, `R%s`R!!\"",$plyrname);
						output("`RYou gain `R%s`R Charm!!",$chmgain);
						legacy_rawoutput("</big>");
					}
				break;
				}
		break;
	
		case "attk":
		page_header("The Battle Guild");
		output("`c`b`4The Battle Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");							
		$attkname = legacy_get_module_setting("attkname");
		$attkcost = legacy_get_module_setting("attkcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($attkname == $plyrname) {
			$attkname = "`QE`2ndire";
			} else {}
		if ($gmsname == $plyrname) {
			$gmsname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			legacy_rawoutput("<big>");
			output("`b`n`4 You enter the training room, and see the teacher practicing on a fight dummy.  ");	
			output("He seems to be a fierce warrior, and you are impressed.  You watch for a moment, and then he notices you.`n");
			output("\"Ah, did ya think a good warrior does not see all that is around him, and not just the enemy in front of him?`n");
			output("By the way, my name is %s`4.`b  `b`4`n`nSo, you come to learn the ways of battle, have you, %s`b`4`b??`n",$attkname,$plyrname);
			output("Do you care to cross swords with me?  The price of my lessons is %s `%gems.`4\"`b`n",$attkcost);
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['gems'] >= $attkcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");	
				legacy_addnav(" Actions ");
				legacy_addnav("`4Cross Swords With $attkname","runmodule.php?module=forestguild&op=attk&op2=yes");
				} else if ($session ['user']['gems'] < $attkcost) {
					legacy_rawoutput("<big>");
					output("`n`b`4\"A good warrior is prepared for anything.  I see you are not prepared to do battle ");
					output("today, %s`4.Come back when you are!!  Perhaps `4%s`4 could help!!\"`b`0",$plyrname,$gmsname);
					legacy_rawoutput("</big>");
					}
			switch($op2){
							
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("attktdy",$usedtoday);
			$maxatk = legacy_get_module_setting("maxatk");  
			$attkgain=(e_rand(1,$maxatk));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`n`b`4\"Now, %s`4, come at me if you dare!!  Let's see what you got!!\"`n`b",$plyrname);
			output("`n`b`4%s `4 begins to spar with you.  After a while, you manage to get in under his guard!`n`n",$attkname);
			output("\"So, I see you have learned something today, %s`4!!  `nUse your knowledge to rid our land of ",$plyrname);
			output("dragons!!\"`n`nYou gain %s Attack Points!`b`0",$attkgain);
			legacy_rawoutput("</big>");
			$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num($attkgain);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($attkcost);
			legacy_set_module_pref("attkgaind",$attkgain);
			legacy_blocknav ("runmodule.php?module=forestguild&op=attk&op2=yes");
			break;
			}
		break;
					
		case "dfend":
		page_header("The Defense Guild");
		output("`c`b`3The Defense Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$defname = legacy_get_module_setting("defname");
		$defcost = legacy_get_module_setting("defcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($defname == $plyrname) {
			$defname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			legacy_rawoutput("<big>");
			output("`n`3 You enter the training room, and see the teacher hard at work, dodging and deflecting projectiles ");	
			output("being launched at him by an automaton.  He seems to be very nimble, and you are impressed.  You watch");
			output(" for a moment, and then he notices you.`n`n");
			output("\"To be a great warrior, first learn to defend yourself!  It is no good to be a powerful warrior, if you");
			output("cannot fend off an attacker.  By the way, my name is %s`3.\"",$defname);
			output("`3`n`n\"So, you would like to learn the ways of defense, would you, %s`3??  ",$plyrname);
			output("The price of my lessons is %s `3favor.\"`0",$defcost);
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['deathpower'] >= $defcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");
				legacy_addnav("`3Spar with $defname","runmodule.php?module=forestguild&op=dfend&op2=yes");
				} else if ($session ['user']['deathpower'] < $defcost) {
					$curralin = legacy_get_module_pref("alignment", "alignment");
					$issaint = legacy_get_module_setting("saintalign", "alignment");
					if ($curralin >=$issaint){
						$diety = "`&Odin";
						} else if ($curralin < $issaint) { 
							$diety = "`\$Ramius";
							}
					legacy_rawoutput("<big>");
					output("`n`n`3\"You do not have enough favor with %s `3to save yourself should you fall in battle, ",$diety);
					output("%s`3!!`n`n`3You need to mend your relationship with him.  Come back when you have!!\"`n`0",$plyrname);
					legacy_rawoutput("</big>");
					}
			switch($op2){
								
			case "yes":					
			$usedtoday++;
			legacy_set_module_pref("deftdy",$usedtoday);
			$maxdef = legacy_get_module_setting("maxdef");
			$defgain=(e_rand(1,$maxdef));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`3\"Now, %s`3, guard yourself for true!!\"`n",$plyrname);
			output("`3%s `3 begins to spar with you. At first, he is easily able to get inside your guard.  He taunts ",$defname);
			output("you:`n`n\"You will never stand against the dragons that plague this land if you can't even stand ");
			output("against me!!\"`n`nAfter a while, you ward off most of his attempts to get inside your guard.  He seems ");
			output("satisfied with your progress.`n`n\"Now I think you may stand a chance against the fiercest of dragons!  ");
			output("A great performance, %s`3!!\"",$plyrname);
			output("`n`3You gain %s `3Defense Points!`0",$defgain);
			legacy_rawoutput("</big>");
			$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num($defgain);
			$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($defcost);
			legacy_set_module_pref("defgaind",$defgain);
			legacy_blocknav ("runmodule.php?module=forestguild&op=dfend&op2=yes");
			break;
			}
		break;
						
		case "life":
		page_header("The Apothecary");
		output("`c`b`@The Apothecary`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$hpname = legacy_get_module_setting("hpname");
		$hpcost = legacy_get_module_setting("hpcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($hpname == $plyrname) {
			$hpname = "`QE`2ndire";
			} else {}
		if ($gldname == $plyrname) {
			$gldname = "`%K`!alisiin";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0 && $session ['user']['gold'] >= $hpcost) {
			legacy_rawoutput("<big>");
			output("`@`nOn entering the Guild's Apothecary, you see a man with bright, inquisitve eyes busily stirring a boiling ");
			output("cauldron.  Smaller kettles are simmering elsewhere the room, and the man at the cauldron looks up as you enter.`n`n");
			output("\"Welcome, student!!  So you have come to learn the art of potion brewing, yes?  I am currently trying to brew an Elixir ");
			output("of Life, but something is not quite right with my formula...\"`n`n");
			output("\"Oh, I am sorry, never introduced myself, my name is %s`@.\"`n`n",$hpname);
			output("\"Would you care to try your hand at potion brewing then, %s`@?\"  `n`n\"I would appreciate the assistance",$plyrname);
			output(" of an able apprentice, but I still will have to ask you for `^%s gold`@ ",$hpcost);
			output("to cover the cost of the ingredients.\"`n");
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['gold'] >= $hpcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");
				legacy_addnav("`@Brew Potion","runmodule.php?module=forestguild&op=life&op2=yes");
				} else if ($session ['user']['gold'] < $hpcost) {
					legacy_rawoutput("<big>");
					output("`@`nOn entering the Guild's Apothecary, you see a man with bright, inquisitve eyes busily stirring a boiling ");
					output("cauldron.  Smaller kettles are simmering elsewhere the room, and the man at the cauldron looks up as you");
					output(" enter.`n`n\"I am sorry, %s`@, but I am not running a charity here.  The ingredients for these ",$plyrname);
					output("potions do not come cheaply.  I will need `^%s gold`@ to pay for the ingredients!\"`n`n",$hpcost);
					output("\"Please come back when you can pay for the ingredients!!  Maybe `@%s`@ could help!!\"",$gldname);
					legacy_rawoutput("<big>");
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("hptdy",$usedtoday);
			$initoutcome = rand (1,50);
				switch($initoutcome){
						
				case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10:
				$result = "okay";
				break;
						
				case 11: case 12: case 13: case 14: case 15: case 16: case 18: case 19: case 20:
				$result = "okay";
				break;
						
				case 17:
				$result = "bad";
				break;
						
				case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29: case 30:
				$result = "good";
				break;
						
				case 31: case 32: case 33: case 34: case 35: case 36: case 37: case 38: case 39: case 40:
				$result = "good";
				break;
						
				case 41: case 42: case 43: case 44: case 45: case 46: case 47: case 48: case 49: case 50:
				$result = "good";
				break;
						}
			$rareoutcome = rand (1,500);
				switch($rareoutcome){
						
				case 269:
				$result = "draught";
				break;
						
				case 137: case 374:
				$result = "elixir";
				break;
				}
						
			$gemgain = rand (2,5);
			$hploss = round(legacy_num($session['user']['hitpoints'])/2);
			$maxhtp = legacy_get_module_setting("maxhtp");
			$dkills = (legacy_num($session['user']['dragonkills'])+10);
			$hpvar = (legacy_num($dkills)*legacy_num($maxhtp));
			$htpgain = rand (1,$hpvar);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($hpcost);
				switch($result){
						
				case "elixir":
				$elixirgems = rand (3,8);
				$permhpgain = rand (2,4);
				$potiongain = rand (3,7);
				$quick = legacy_get_module_setting ("quick","vixen");
				add_item ((int)$quick,(int)$potiongain);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($elixirgems);
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num($permhpgain);
				legacy_rawoutput("<big>");
				output("`n`@You bring your potion to you lips, and you are neary overwhelmed by how good it smells!  ");
				output("You take a small sip...`n`n");
				output("Next thing you know you are glowing and full of energy!  %s `@is excited and not bothering ",$hpname);
				output("to conceal it.`n`n");
				output("\"Eureka!!  You have done it, %s`@!!  This is the Elixir of Life!!\"`n`n",$plyrname);
				output("\"I am sorry, %s `@but I am going to HAVE to keep the rest of your potion so that I can ",$plyrname);
				output("examine it!  However, in return, I am going to give you `%%s gems,`@ and ",$elixirgems);
				output("%s`@ vials of my `\$Qu`Qick `^Shot`@ potion!\"`n`n",$potiongain);
				output("You are glowing at %s`@'s praise.`n",$hpname);
				output("`n\"You definitely have a talent for potion making!!  Or maybe you were just lucky!  In either case, ");
				output("I have enjoyed today's lesson with you!  Please come back again, %s`@!!\"`n`n",$plyrname);
				output("Bidding %s `@a good day, you make your way back to the main hall of the Guild.`n`n",$hpname);
				output("You feel much stronger now, and you realize that it is because you have gained ");
				output("`b`i`^%s permanent hit points!!`i`b",$permhpgain);
				legacy_rawoutput("</big>");
				legacy_addnews("%s `2just brewed the Elixir Of Life in the Apothecary at `tThe `GForest `tGuild`2!!",$plyrname);
				break;
						
				case "draught":
				$hploss = round(legacy_num($session['user']['hitpoints'])/2);
				$elixirgems = rand(2,5);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($elixirgems);
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) - legacy_num($hploss);
				legacy_increment_module_pref("hpuses",4);
				legacy_rawoutput("<big>");
				output("`n`@You take a large swig of your potion...`n`n");
				output("The next thing you know, you are lying on the ground with %s `@over you...you have no idea ",$hpname);
				output("how you got down here.  You start to try to get up, but %s`@ stops you.`n`n",$hpname);
				output("\"Thankfully, you are still alive %s`@!   I am not sure where you went wrong, but that ",$plyrname);
				output("most definitely was NOT the Elixir of Life!!\"`n`n");
				output("\"Quite the opposite, you nearly produced a Draught of Death!  I must keep the rest");
				output("of your potion to examine it!\"`n`n");
				output("You are not quite sure how, but you manage to regain your feet.  You feel terrible!`n`n");
				output("\"You have much to learn to make the Elixir of life, %s`@, but you could possibly ",$plyrname);
				output("have an aptitude for making a Draught of Death!!  Or maybe you just were not paying attention to my");
				output(" instructions...I think you definitely need further lessons so you may see me an additional 3 times!");
				output("  And I won't count today's lesson, either...\"`n`n");
				output("You have lost %s `@hitpoints, but %s `@refunds the cost you paid for your ingredients,",$hploss,$hpname);
				output(" and also gives you `%%s gems `@for the remainder of your potion.  You also gain three ",$elixirgems);
				output("days of visits to the Apothecary.  Time for you to leave...");
				output("`n`nBidding %s `@a good day, you make your way back to the main hall of the Guild.`n`n",$hpname);
				legacy_rawoutput("</big>");
				legacy_addnews("%s `2nearly brewed a Draught Of Death in the Apothecary at `tThe `GForest `tGuild`2!!",$plyrname);
				break;
						
				case "bad":
				legacy_increment_module_pref("hpuses",1);
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($hpcost);
				legacy_rawoutput("<big>");
				output("`n`@You take a large slug of your potion...`n`n");
				output("You feel sick!  It tastes terrible and you desperately try to avoid grimacing, but %s `@",$hpname);
				output("can tell by your face that your potion doesn't taste very good.`n`n");
				output("%s `@examines your potion...`n`n  \"This was my fault, %s`@ - it would seem some of ",$hpname,$plyrname);
				output("the ingredients  I gave you were not fresh.  My apologies.  I am refunding your money, and I am not ");
				output("charging you a use for today's lesson and I am also giving you one extra day's lesson.\"`n`n");
				output("You do not gain any hit points, but you get your gold back, and you also gain an extra visit ");
				output("to the Apothecary.  Time to leave...`n`n");
				output("Bidding %s `@a good day, you make your way back to the main hall of the Guild.`n`n",$hpname);
				legacy_rawoutput("</big>");
				break;
						
				case "okay":
				$htpgain = round(legacy_num($htpgain)/2);
				if ($htpgain < 100) {
				$htpgain = rand (25,100);
				} else {}
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($htpgain);
				legacy_rawoutput("<big>");
				output("`n`@You take your potion, and gulp some down.  This is not bad, actually...`n`n");
				output("%s `@watches you intently...  `n`n\"Well`@, %s`@, not a bad effort, but this is not ",$hpname,$plyrname);
				output("the Elixir of Life.\"`n`n");
				output("Please come again, %s`@!  You show promise, perhaps with more lessons and practice, you ",$plyrname);
				output("could be a good apprentice...`n`n");
				output("You feel a little stronger, and realize you have gained %s `@hitpoints.`n`n",$htpgain);
				output("Bidding %s `@a good day, you make your way back to the main hall of the Guild.`n`n",$hpname);
				legacy_rawoutput("</big>");
				break;
						
				case "good":
				legacy_rawoutput("<big>");
				output("`n`@Ordinaily, you would be hesitant to drink down something you had no idea what the effect ");
				output("would be, but this smells pretty good, so, without a second thought, you take a large sip of your");
				output(" potion...`n`nThe potion goes down easy, and you suddenly feel strength flowing through your body.");
				output("`n`n%s`@ watches you intently...  `n`n\"Well, %s`@, not a bad effort...\"`n`n",$hpname,$plyrname);
				$greatness = rand(1,24);
					switch($greatness){
							
					case 12:
					if ($htpgain < 100) {
					$htpgain = rand (100,200);
					} else {}
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($htpgain);
					$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num(1);
					output("\"In fact, you almost succeeded in producing the Elixir of Life!\"`n`n");
					output("\"You definitely have a talent for this %s`@...or maybe you just got lucky.  In ",$plyrname);
					output("either case, I will enjoy further lessons with you!!\"`n`n");
					output("You have gained %s `@hitpoints, `b`iand also 1 permanent hitpoint!`i`b`n`n",$htpgain);
					legacy_addnews("%s `2almost brewed the Elixir Of Life in the Apothecary at `tThe `GForest `tGuild`2!!",$plyrname);
					break;
							
					case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 13:
					if ($htpgain < 100) {
					$htpgain = rand (100,200);
					} else {}
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($htpgain);
					output("\"You did not produce the Elixir of Life, but that seems a pretty good healing potion!");
					output("You definitely have a talent for this %s`@...or maybe you just got lucky.  In ",$plyrname);
					output("either case, I will enjoy further lessons with you!!\"`n`n");
					output("You have gained %s `@hitpoints!`n`n",$htpgain);
					break;
							
					case 14: case 15: case 16:case 17: case 18: case 19: case 20: case 21: case 22: case 23: case 24:
					if ($htpgain < 100) {
					$htpgain = rand (100,200);
					} else {}
					$htpgain = round(legacy_num($htpgain)*1.2);
					$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($htpgain);
					output("You did not produce the Elixir of Life, but that seems a pretty good healing potion!");
					output("\"You definitely have a talent for this %s`@...or maybe you just got lucky.  In ",$plyrname);
					output("either case, I will enjoy further lessons with you!!\"`n`n");
					output("You have gained %s `@hitpoints!`n`n",$htpgain);
					break;
					}
				output("Bidding %s `@a good day, you make your way back to the main hall of the Guild.`n`n",$hpname);
				legacy_rawoutput("</big>");
				break;
				}
			legacy_blocknav ("runmodule.php?module=forestguild&op=life&op2=yes");
			break;
			}
		break;

		case "expnc":
		page_header("The Well of Wisdom");
		output("`c`b`VThe Well of Wisdom`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$expname = legacy_get_module_setting("expname");
		$expcost = legacy_get_module_setting("expcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($expname == $plyrname) {
			$expname = "`%K`!alisiin";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			legacy_rawoutput("<big>");
			output("`V`nYou enter the strangest chambers you have ever seen.   It is cold and dark, and fog swirls in eddies in this room.");
			output("`nEven with the door open, the fog stays in the room, and the light from the hall does not penetrate this chamber.");
			output("`nYou are a bit ambivalent, but decide to enter the chamber anyway.   As you do, the door closes behind you and an old woman");
			output(" comes into sight...you could have sworn she was not there a minute ago...`n`n");
			output("\"Welcome, %s`V!!  Ahh, you seem surprised I know your name, do you?    I know many things!   I am the keeper of ",$plyrname);
			output("all the old mysteries.  ");
			legacy_rawoutput("</big>");
				switch($ordrsvc){
				
				case 0:			
				legacy_rawoutput("<big>");
				output("`&Odin `Vpaid with one of his eyes for my knowledge, but for you, the cost will be %s `Vturns!\"",$expcost);
				legacy_rawoutput("</big>");
				break;
				}
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['turns'] >= $expcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");				
				legacy_addnav("`VTalk To The Old Woman","runmodule.php?module=forestguild&op=expnc&op2=yes");
				
				} else if ($session ['user']['turns'] < $expcost) {
					legacy_rawoutput("<big>");
					output("`n`n`V\"It is a pity you do not have the time to spend with me today, %s`V...I would",$plyrname);
					output(" share my knowledge with you, if you had the time!  Please come back when you do!!\"");
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("exptdy",$usedtoday);
			$maxexp = legacy_get_module_setting("maxexp");
			$expgain=(e_rand(600,$maxexp));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`n`V\"By the way, brave soul, my name is %s`V...I know I did not tell you this before.  Follow me.\"",$expname);
			output("`n`nShe leads you back to a shimmering well.  In it, you see the eye of `&Odin`V.  She was not kidding!!`n`nIn");
			output(" the glowing light, %s `Vtells you of the old knowledge.  `nThis takes some time, but when she is ",$expname);
			output("finished, you feel much wiser.`n");
			legacy_rawoutput("</big>");
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($expcost);
			legacy_blocknav ("runmodule.php?module=forestguild&op=expnc&op2=yes");
			legacy_rawoutput("<big>");
			output("`n`V You gained %s Experience!`n",$expgain);
			output("`n You look all around you, and you can see %s `Vnowhere.  You wonder where she got to...",$expname);
			output("`n`n`V You shiver, and realize that for the first time since you began speaking with the old woman");
			output(" you can feel the cold in the swirling mist again...you remember the knowledge, and wonder what could have");
			output(" become of the old woman who gave it to you...  `n`nOh, well, time to leave...");
			legacy_rawoutput("<big>");
			break;
			}
		break;
						
		case "favr":
		page_header("The Chapel");
		output("`c`b`\$The Chapel`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;						
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
			if ($curralin >=$issaint){	
				$diety = "Odin";
				} else {
					$diety = "Ramius";
					}
		$fvrname = legacy_get_module_setting("fvrname");
		$fvrcost = legacy_get_module_setting("fvrcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($fvrname == $plyrname) {
			$fvrname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0 && $session ['user']['gold'] >= $fvrcost) {
			switch($diety){
				
			case "Odin":
			legacy_rawoutput("<big>");
			output("`\$`nAs there are two doors to enter the chamber of the Chapel, you ponder which one to take...`n`n");
			output("You go through the door your heart tells you to go through, and enter a chamber filled with white light and waterfalls.`n");
			output("`nYou can see symbols of the Hamingya around the room, and a replica of Yggdrasil is in the center of the room.");
			output("A wise-looking man with blond hair sits under the tree.  A strand of his hair covers part of his face, so that only one");
			output("eye is visible.`n`n\"Greetings, Saintly One, ");
			output("my name is %s`\$.`n`n  \"You seem surprised by my appearance, but this is how I appear to you.  To others, I appear",$fvrname);
			output(" much different.\"`n`n\"Because you are here and I am here, I assume you are here to pay homage to `&Odin`\$, yes??\"");
			output("`n`nWe can pray to `&Odin `\$together, my child, but first I must ask for a small donation of `^%s gold.",$fvrcost);
			legacy_rawoutput("</big>");
			break;
				
			case "Ramius":
			legacy_rawoutput("<big>");
			output("`\$`nAs there are two doors to enter the chamber of the Chapel, you ponder which one to take...`n`n");
			output("You go through the door your heart tells you to go through, and enter a chamber filled with an eerie, dim glow.`n");
			output("`nIt is cold here and you shiver.  You see a tall man with dark hair sitting on a large boulder, talking to a very large dog.");
			output("`n`nYou cautiously approach, and the dog picks up at your approach.`n`n");
			output("\"Welcome, %s`\$!  You seem surprised by my appearance but this is how I appear to you.  My name is %s",$plyrname,$fvrname);
			output("`\$.`n`nBecause you are here and I am here, I assume you are here to give homage to Ramius??`n");
			output("We can pray to Ramius together, my child, but first I must ask for a small donation of `^%s gold.\"",$fvrcost);
			legacy_rawoutput("</big>");
			break;
			}
		} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['gold'] >= $fvrcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");	
				legacy_addnav(" Actions ");
				legacy_addnav("`\$Pray With $fvrname","runmodule.php?module=forestguild&op=favr&op2=yes");
				} else if ($session ['user']['gold'] < $fvrcost) {
					legacy_rawoutput("<big>");
					output("`n`\$ You notice there are two doors going into The Chapel.  You try one, then the other.`n`");
					output("`n`\$ Both are locked.  A voice from the other side booms out:  `n\"You have not enough `^gold`\$ to offer...");
					output("come back when you have more `^gold`\$!!");
					legacy_rawoutput("</big>");
					}
			switch($op2){
								
			case "yes":
				switch($diety){
						
				case "Odin":
				$diety="`&Odin";
				break;
						
				case "Ramius":
				$diety="`\$Ramius";
				break;
				}
			$usedtoday++;
			legacy_set_module_pref("fvrtdy",$usedtoday);
			$maxfvr = legacy_get_module_setting("maxfvr");
			$fvrgain=(e_rand(40,$maxfvr));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($fvrgain);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($fvrcost);
			legacy_rawoutput("<big>");
			output("`n`\$%s `\$ begins to pray with you.  You feel as if %s `\$ can hear you...`n`",$fvrname,$diety);
			output("`n`\$You enter a place of peace and tranquility, and then you hear the voice of %s `\$ speaking ",$diety);
			output("to you...`n`nBlessings upon you, my child!  You have gained my favor!");
			output("`n`nYou have gained %s `\$favor with %s`\$.",$fvrgain,$diety);
			output("`n`nYou return to reality, and look around, but see %s `\$ nowhere around.  Oh well, time to leave...",$fvrname);
			legacy_rawoutput("</big>");
			legacy_blocknav ("runmodule.php?module=forestguild&op=favr&op2=yes");
			break;
			}
		break;
						
		case "deth":
		page_header("The Afterlife Guild");
		output("`c`b`7The Afterlife Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$dthname = legacy_get_module_setting("dthname");
		$dthcost = legacy_get_module_setting("dthcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
		if ($curralin >=$issaint){	
			$diety = "Odin";
			} else {
				$diety = "Ramius";
				}
		$plyrname = get_player_basename();
		if ($dthname == $plyrname) {
			$dthname = "`%K`!alisiin";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			switch($diety){
			
			case "Odin":
			legacy_rawoutput("<big>");
			output("`7`nYou open the door to the Afterlife Guild, and a gust of cold wind rushes out.  You are not sure you want to go in, ");
			output("nevertheless, you enter and close the door behind you.  The chamber is bleak and gray and cold.  A woman with blond hair");
			output(" is fighting what appears to be a creature made of cloud, or mist...you can't be sure.  She is completely engaged in her");
			output("battle - she does not give you notice.`n`nYou watch as she battles the cloud creature.  Suddenly, the creature dissipates,");
			output(" and she looks around at you with piercing blue eyes.  Her skin is almost as white as milk.  She smiles at you, obviously ");
			output("pleased that you are here.`n`n\"Ah...a live one to spar with, yes??\"`n`n\"I am %s `7and I am a Valkyrie.  I shall  ",$dthname);
			output("teach you the ways of battle in Valhalla!  Of course, this will cost you some of your favor with `&Odin`7...in fact, it will ");
			output("cost you %s `\$favor`7!\"`n`n",$dthcost);
			legacy_rawoutput("</big>");
			break;
			
			case "Ramius":
			legacy_rawoutput("<big>");
			output("`7`nYou open the door to the Afterlife Guild, and a gust of cold wind rushes out.  You are not sure you want to go in, ");
			output("nevertheless, you enter and close the door behind you.  The chamber is bleak and gray and cold.  A woman with black hair");
			output(" is fighting what appears to be a creature made of black mist.  She is completely engaged in her battle and does not appear");
			output("to notice your presence.`n`nYou watch as she battles the ethereal creature.  Suddenly, the creature dissipates, and she looks");
			output(" around at you with piercing green eyes.  Her skin is almost as white as milk.  She smiles at you, a scheming, slightly");
			output(" impish grin, but she is obviously pleased that you are here.`n`n\"Ah...a live one to spar with, yes??\"`n`n\"I am %s `7and ",$dthname);
			output("I am a Poe.  I shall teach you the ways of battle in the Underworld!  Of course, this will cost you some of your favor with ");
			output("`\$Ramius`7...in fact, it will cost you %s `\$favor`7!\"`n`n",$dthcost);
			legacy_rawoutput("</big>");
			break;
			
			} 
		} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['deathpower'] >= $dthcost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");				
				legacy_addnav("`7Take $dthname`7's Deal","runmodule.php?module=forestguild&op=deth&op2=yes");
				} else if ($session ['user']['deathpower'] < $dthcost) {
					switch($diety){
			
					case "Odin":
					legacy_rawoutput("<big>");
					output("`7\"You do not have enough `\$favor `7with `&Odin`7, %s`7, you have larger problems than battling",$plyrname);
					output(" in Valhalla!`n`&Odin`7 is not pleased with you!  You need to mend your relationship with him.  Come back");
					output(" when you have!!\"");
					legacy_rawoutput("</big>");
					break;
					
					case "Ramius":
					legacy_rawoutput("<big>");
					output("`7\"You do not have enough `\$favor `7with `\$Ramius`7, %s`7, you have larger problems than ",$plyrname);
					output("battling in the Underworld!`n`n`\$Ramius`7 is not pleased with you!  You need to mend your relationship ");
					output("with him.  Come back when you have!!");
					legacy_rawoutput("</big>");
					break;
					}
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("dthtdy",$usedtoday);
			$maxdth = legacy_get_module_setting("maxdth");
			$dthrwd = (legacy_num($maxdth) * 2);
			$dthgain=(e_rand(5,$dthrwd));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) + legacy_num($dthgain);
			$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($dthcost);
				switch($diety){
			
				case "Odin":
				legacy_rawoutput("<big>");
				output("%s `7directs you to pray with her to `&Odin`7.  You do as she has requested, and she turns",$dthname);
				output("into a white wolf with fangs and springs at you!  At first, you are no match for her.  `n`n\"No,");
				output("%s`7, you cannot fight me as you would a creature on the mortal plane of existence!!\"",$plyrname);
				output("`n`nShe changes into an ethereal form.  You realize that, while you are here you ARE in a place");
				output(" that has been removed from the mortal plane.  You adjust your tactics, and, with some effort, you");
				output(" defeat her, and she dissipates.`n`nThe room goes dark for a moment, and then the light comes back");
				output(" and %s`7 again appears before you as she was before the battle.  `n`n\"Very good, ",$dthname);
				output("%s`7!!  `&Odin`7 is pleased with your performance!\"`n`n",$plyrname);
				output("You gain %s`7 `#bragging turns`7!!`n`n",$dthgain);
				output("You thank %s`7 and bid her farewell.  Time to go back to the main hall...",$dthname);
				legacy_rawoutput("</big>");
				break;
						
				case"Ramius":
				legacy_rawoutput("<big>");
				output("%s `7directs you to pray with her to `\$Ramius`7.  You do as she has requested, and she turns",$dthname);
				output("into a black wolf with fangs and springs at you!  At first, you are no match for her.  `n`n\"No,");
				output("%s`7, you cannot fight me as you would a creature on the mortal plane of existence!!\"",$plyrname);
				output("`n`nShe changes into an ethereal form.  You realize that, while you are here you ARE in a place");
				output(" that has been removed from the mortal plane.  You adjust your tactics, and, with some effort, you");
				output(" defeat her, and she dissipates.`n`nThe room goes dark for a moment, and then the light comes back");
				output(" and %s`7 again appears before you as she was before the battle.  `n`n\"Very good, ",$dthname);
				output("%s`7!!  `\$Ramius`7 is pleased with your performance!\"`n`n",$plyrname);
				output("You gain %s`7 `\$torments`7!!`n`n",$dthgain);
				output("You thank %s`7 and bid her farewell.  Time to go back to the main hall...",$dthname);
				legacy_rawoutput("</big>");
				break;
				}
			legacy_blocknav ("runmodule.php?module=forestguild&op=deth&op2=yes");
			break;
			}
		break;

		case "energ":
		page_header("The Stamina Guild");
		output("`c`b`GThe Stamina Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$trnname = legacy_get_module_setting("trnname");
		$trncost = legacy_get_module_setting("trncost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
		if ($curralin >=$issaint){	
			$diety = "Odin";
			} else {
				$diety = "Ramius";
				}
		$plyrname = get_player_basename();
		if ($trnname == $plyrname) {
			$trnname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			switch($diety){
			
			case "Odin":
			legacy_rawoutput("<big>");
			output("`G`nYou enter the Stamina Guild.  A man with dark brown hair and a rugged appearance greets you.`n`n\"Welcome,",$plyrname);
			output(" %s`G!!  I am %s`G.  Have you come to me that you might learn the ways of immortality?\"`n`n",$plyrname,$trnname);
			output("\"No, I cannot grant you immortality, but I `iCAN`i put a little extra pep in your step!  My power to do this comes from ");
			output("`&Odin`G, so you will need to pray with me!  Oh, and you will need to use %s`G of your `\$favor`G with `&Odin`G for ",$trncost);
			output("this!\"");
			legacy_rawoutput("</big>");
			break;
			
			case "Ramius":
			legacy_rawoutput("<big>");
			output("`G`nYou enter the Stamina Guild.  A man with dark brown hair and a rugged appearance greets you.`n`n\"Welcome,",$plyrname);
			output(" %s`G!!  I am %s`G.  Have you come to me that you might learn the ways of immortality?\"`n`n",$plyrname,$trnname);
			output("\"No, I cannot grant you immortality, but I `iCAN`i put a little extra pep in your step!  My power to do this comes from ");
			output("`\$Ramius`G, so you will need to pray with me!  Oh, and you will need to use %s`G of your `\$favor`G with ",$trncost);
			output("`\$Ramius`G for this!\"");
			legacy_rawoutput("</big>");
			break;
			}
		} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['deathpower'] >= $trncost) {
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");
				legacy_addnav("`GPray With $trnname","runmodule.php?module=forestguild&op=energ&op2=yes");
				} else if ($session ['user']['deathpower'] < $trncost) {
					switch($diety){
			
					case "Odin":
					legacy_rawoutput("<big>");
					output("`n`n`G\"You do not have enough `\$favor `Gwith `&Odin`G, %s`G!  He is not pleased with you!",$plyrname);
					output("You need to mend your relationship with him.  Come back when you have!!\"");
					legacy_rawoutput("</big>");
					break;
					
					case "Ramius":
					legacy_rawoutput("<big>");
					output("`n`n`G\"You do not have enough `\$favor `Gwith `\$Ramius`G, %s`G!  He is not pleased with you!",$plyrname);
					output("You need to mend your relationship with him.  Come back when you have!!\"");
					legacy_rawoutput("</big>");
					break;
					}
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("trntdy",$usedtoday);
			$maxtrn = legacy_get_module_setting("maxtrn");
			$trngain=(e_rand(5,$maxtrn));
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($trngain);
			$session['user']['deathpower']= legacy_num($session['user']['deathpower']) - legacy_num($trncost);
				switch($diety){
			
				case "Odin":
				legacy_rawoutput("<big>");
				output("`G%s `Gdirects you to sit on the floor with him, and you do.`n`n\"Close your ",$trnname);
				output("eyes, %s`G, and pray with me to `&Odin`G!\"`n`nAfter you pray for a little while,",$plyrname);
				output(" %s`G gives you a final blessing.`n`nYou feel much stronger!!  You have ",$trnname);
				output("gained %s`G extra turns!!`n`nRising from the floor, you thank %s `Gfor his time.`n`n",$trngain,$trnname);
				output("\"Come see me again, %s`G, when next you feel like you need a little extra `iva-voom`i!!\"",$plyrname);
				output("`n`nTaking your leave, you return to the main hall.");
				legacy_rawoutput("</big>");
				break;
						
				case "Ramius":
				legacy_rawoutput("<big>");
				output("`G%s `Gdirects you to sit on the floor with him, and you do.`n`n\"Close your ",$trnname);
				output("eyes, %s`G, and pray with me to `\$Ramius`G!\"`n`nAfter you pray for a little while,",$plyrname);
				output(" %s`G gives you a final blessing.`n`nYou feel much stronger!!  You have ",$trnname);
				output("gained %s`G extra turns!!`n`nRising from the floor, you thank %s `Gfor his time.`n`n",$trngain,$trnname);
				output("\"Come see me again, %s`G, when next you feel like you need a little extra `iva-voom`i!!\"",$plyrname);
				output("`n`nTaking your leave, you return to the main hall.");
				legacy_rawoutput("</big>");
				break;
				}
			legacy_blocknav ("runmodule.php?module=forestguild&op=energ&op2=yes");
			break;
			}
		break;
						
		case "wealth":
		page_header("The Gold Mining Guild");
		output("`c`b`^The Gold Mining Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$gldname = legacy_get_module_setting("gldname");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($gldname == $plyrname) {
			$gldname = "`%K`!alisiin";
			} else {}
		if ($pvpname == $plyrname) {
			$pvpname = "`QE`2ndire";
			}
		if ($enteronce == 0 && $ordrsvc == 0 && $session ['user']['playerfights'] > 0) {
			legacy_rawoutput("<big>");
			output("`^You enter a very small room, and see a woman with fiery red hair sitting at a desk, her back to you.`nThere are a few ");
			output("pickaxes and miner's outfits strewn about the room, mostly piled in the corners.`n`nYou wonder how you could possibly ");
			output("learn about gold mining in such a tiny room.  You clear your throat to get the lady's attention.`n`n\"Oh, hello!  I did not ");
			output("see you, %s`^!  My name is %s`^ and I teach gold prospecting skills.  Have you come to learn?\"`n`n",$plyrname,$gldname);
			output("You ask her how one can learn about gold mining in such a small room.  She laughs, a tinkly little laugh.`n`n");
			output("\"This is merely my office.  I do not have a classroom here, because experience is the best teacher!  If you want to learn ");
			output("about gold mining you will need to come prospecting with me!  But I can't have you wasting time picking off sleeping warriors ");
			output("in the fields while we journey to the gold mine, so I will require that you surrender all your remaining`n`\$PVP fights`^, if ");
			output("you want to come with me!\"");
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		if ($session ['user']['playerfights'] > 0) {
			legacy_set_module_pref("ordrsvc",1);
			legacy_set_module_pref("enteronce",1);
			legacy_blocknav("runmodule.php?module=forestguild&op=enter");	
			legacy_addnav(" Actions ");
			legacy_addnav("`^Go Prospecting","runmodule.php?module=forestguild&op=wealth&op2=yes");
			} else if ($session ['user']['playerfights'] < 1) {
				legacy_rawoutput("<big>");
				output("`^You enter a very small room, and see a woman with fiery red hair sitting at a desk, her back to you.");
				output("`nThere are a few pickaxes and miner's outfits strewn about the room, mostly piled in the corners.`n`n");
				output("You wonder how you could possibly learn about gold mining in such a tiny room.  You clear your throat to");
				output(" get the lady's attention.`n`n%s `^ looks at you reproachfully. \"I do not work for free,",$gldname);
				output(" %s`^!!  Come see me when you have some `\$PVP fights`^!!  Perhaps %s `^could help",$plyrname,$pvpname);
				output("you out...\"");
				legacy_rawoutput("</big>");
				}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("gldtdy",$usedtoday);
			$maxgld = legacy_get_module_setting("maxgld");
			$dkills = $session['user']['dragonkills'];
			$gldvar = (e_rand(1,$maxgld));
			$gldgain = (legacy_num($gldvar) * legacy_num($dkills));
			if ($gldgain < 1000) {
				$gmsgain = rand (900,1300);
				} else
			if ($gemgain > 20000) {
				$gemgain = rand (17500,21500);
				} else {}
			$pfight = ($session['user']['playerfights']);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`^%s `^directs you to put on one of the prospector outfits, and you do.  She also puts one on, and ",$gldname);
			output("grabs two pickaxes, handing one to you.  You both leave `tThe `GForest `tGuild`^, and trek to the ");
			output("nearby gold mine.`n`nIn the mine, she teaches you basic technique, and then has you do your own mining while ");
			output("she watches, occasionally offering tips, advice and encouragement.  Finally, it is time to leave the mine.");
			output("`n`nYou gather up the gold you have mined, and %s`^ seems satisfied.`n`n\"You are pretty good at ",$gldname);
			output("this, %s`^!!\"`n`nYou trek back to `tThe `GForest `tGuild`^, and back to %s`^'s office.",$plyrname,$gldname);
			output("`n`nYou return the pickaxe and prospector outfit, and thank her for her time.`n`n You gained %s`^ ",$gldgain);
			output("gold...SCORE!!!!!");
			legacy_rawoutput("</big>");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gldgain);
			$session['user']['playerfights']= legacy_num($session['user']['playerfights']) - legacy_num($pfight);
			legacy_blocknav ("runmodule.php?module=forestguild&op=wealth&op2=yes");
			break;
			}
		break;
						
		case "sparkly":
		page_header("The Gem Mining Guild");
		output("`c`b`%The Gem Mining Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$gmsname = legacy_get_module_setting("gmsname");
		$gmscost = legacy_get_module_setting("gmscost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$exploss = round(legacy_num($session['user']['experience'])*.07);
		$plyrname = get_player_basename();
		if ($gmsname == $plyrname) {
			$gmsname = "`QE`2ndire";
			} else {}
		if ($gldname == $plyrname) {
			$gldname = "`%K`!alisiin";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0 && $session ['user']['gold'] > $gmscost) {
			legacy_rawoutput("<big>");
			output("`%You enter a very small room, and see a large, burly man sitting at a desk, facing you.  He greets you as you enter.`n`n");
			output("\"Welcome, %s`%!!  I am %s`%, and I teach the skill of gem mining.\"`n`n",$plyrname,$gmsname);
			output("\"Of course, experience is the best teacher.  That being said, it will take %s`% experience to go gem mining with me.",$exploss);
			output("\"`n`n\"By the way, I must occasionally replace equipment, so I will need to ask you for `^%s`^ gold`% as well.\"",$gmscost);
			legacy_rawoutput("</big>");
			} else {}		
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			if ($session ['user']['gold'] >= $gmscost) {				
				legacy_set_module_pref("ordrsvc",1);
				legacy_set_module_pref("enteronce",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_addnav(" Actions ");
				legacy_addnav("`%Go Gem Mining","runmodule.php?module=forestguild&op=sparkly&op2=yes");
				} else if ($session ['user']['gold'] < $gmscost) {
					legacy_rawoutput("<big>");
					output("`%You enter a very small room, and see a large, burly man sitting at a desk, facing you.`n`nYou ask him to ");
					output("take you gem mining, but he refuses.`n`n\"I am sorry, %s`%, but I cannot help you.  I must ",$plyrname);
					output("occasionally replace equipment, so I require payment of `^%s`^ gold`% to take anyone to the ",$gmscost);
					output("gem mine.  Come back when you have some `^gold!`% Perhaps `%%s`% coulld help you out...",$gldname);
					legacy_rawoutput("</big>");
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("gmstdy",$usedtoday);
			$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
			$maxgms = legacy_get_module_setting("maxgems");
			$dkills = $session['user']['dragonkills'];
			if ($dkills < 100) {
				$dkills = 100;
				} else {}
			$dkillfactr = (legacy_num($dkills) / 100);
			$gmsvar = rand (1,$maxgms);
			$gmsgain = round(legacy_num($gmsvar) * legacy_num($dkillfactr));
			if ($gmsgain < 3) {
				$gmsgain = 3;
				} else
			if ($gemgain > 40) {
				$gemgain = rand (38,43);
				} else {}
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`%%s `% takes you to `!Vessa's Gem Mine.`%`n`n\"How is it that we can just walk in here when this ",$gmsname);
			output("mine belongs to `!Vessa?`%,\" you ask him.`n`nHe laughs heartily.  \"Did ye not know `!Vessa`% is me sister?\"");
			output("`n`nOh.  That explains it...`n`nSheepishly, you follow %s`% into the gem mine, and he shows you ",$gmsname);
			output("basic gem mining techniques and then invites you to try your hand at it.`n`nAfter a while, %s`% ",$gmsname);
			output("says it is time to leave.  You gather up the gems you have found.  You return to `tThe `GForest `tGuild `%");
			output("with %s`%, and return to his office.`n`nYou pay him the `^%s `^gold `%he requested.`n`n ",$gmsname,$gmscost);
			output("He thanks you, and gives you the gems that you had mined. You gain `b%s `%gems!!`b",$gmsgain);
			if ($gmsgain >=20){
				output("  `%SCORE!!!!");
				} else {}
			legacy_rawoutput("</big>");
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gmsgain);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gmscost);
			legacy_blocknav ("runmodule.php?module=forestguild&op=sparkly&op2=yes");
			break;
			}
		break;
						
		case "pkgld":
		page_header("The PVP Guild");
		output("`c`b`EThe PVP Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$pvpname = legacy_get_module_setting("pvpname");
		$pvpcost = legacy_get_module_setting("pvpcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$gfight = $session['user']['gravefights'];
		$plyrname = get_player_basename();
		$plyrwpn = $session['user']['weapon'];
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");	
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
		legacy_set_module_pref("enteronce",1);
		if ($enteronce == 0 && $ordrsvc == 0) {
			$enteronce = legacy_get_module_pref("enteronce");
			legacy_rawoutput("<big>");
			output("`EYou enter the chambers of the PVP Guild with definite dread and trepidation...the room is dark, forbidding, yet, ");
			output("in a way, strangely inviting...`nAs you move deeper into the chamber, you hear the door slam behind you, and whip ");
			output("around.`n`nThere is a huge, terriifying wolf in front of the door!!  You are petrified, but grab your %s `E",$plyrwpn);
			output("- Just then the wolf stands on its hind legs, and, before your eyes, transmogrifies into a man...a dark-haired, ");
			output("mischevious looking man with a knowing smirk.`n`nHe laughs at your obvious fear.  \"I can't resist doing that, ");
			output("it's just so much FUN...I have struck terror into the hearts of the gods themselves!\"`n`nHe seems proud of this, ");
			output("and you realize you are dealing with a master of treachery...maybe that is what it takes to be a successful slayer ");
			output("of other warriors...`n`n\"Is that why you have come to me??  To learn to strike fear into the hearts of the gods??\"`n");
			output("`n");
			legacy_rawoutput("</big>");
			if ($curralin >=$issaint){
				legacy_rawoutput("<big>");
				output("`E\"By the way, I am `E%s`E, and if you care to strike a bargain with me, I shall teach you ",$pvpname);
				output("to strike fear into the hearts of men!!  And women!!  My price is %s `#bragging turns`E!  ",$pvpcost);
				if ($session ['user']['gravefights'] >= $pvpcost) {
				output("You have %s `#bragging turns`E remaining.\"`n`",$gfight);
				} else{}
				legacy_rawoutput("</big>");
				} else if ($curralin < $issaint){
					legacy_rawoutput("<big>");
					output("`E\"By the way, I am `E%s`E, and if you care to strike a bargain with me, I shall teach you ",$pvpname);
					output("to strike fear into the hearts of men!!  And women!!  My price is %s `\$torments`E!  ",$pvpcost);
					if ($session ['user']['gravefights'] >= $pvpcost) {
					output("You have %s `\$torments`E remaining.\"`n`",$gfight);
					} else{}
					legacy_rawoutput("</big>");
					}
			} else {}
		if ($session ['user']['gravefights'] >= $pvpcost) {
			legacy_set_module_pref("ordrsvc",1);
			legacy_set_module_pref("enteronce",1);
			legacy_blocknav("runmodule.php?module=forestguild&op=enter");
			legacy_addnav(" Actions ");
			legacy_addnav("`EStrike Bargain With `E$pvpname","runmodule.php?module=forestguild&op=pkgld&op2=yes");
			} else if ($session ['user']['gravefights'] < $pvpcost) {
				if ($curralin >=$issaint){
					legacy_rawoutput("<big>");
					output("`n`n`E%s`E looks at you firecely.  You do not even have the ability to stand in ",$pvpname);
					output(" `&Valhalla`E!!  ");
					legacy_rawoutput("</big>");
					} else if ($curralin < $issaint){
						legacy_rawoutput("<big>");
						output("`n`n`E%s`E looks at you firecely.  ",$pvpname);
						output("\"You do not even have the ability to stand in `\$the Underworld`E!!\"  ");
						legacy_rawoutput("</big>");
						}
					legacy_rawoutput("<big>");
					legacy_rawoutput("<big>");
					legacy_rawoutput("<big>");
					legacy_rawoutput("<big>");
					output("`E\"Begone!!\"");
					legacy_rawoutput("</big>");
					legacy_rawoutput("</big>");
					legacy_rawoutput("</big>");
					output("`E`n%s `Echanges back into the wolf and leaps at you.  You manage to sidestep",$pvpname);
					output(" his lunge, and rush out of the chamber.  You hear him laughing as you run helter-skelter back");
					output(" to the main hall.");
					legacy_rawoutput("<big>");
					legacy_blocknav("forest.php");
					}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("pvptdy",$usedtoday);
			if ($curralin >=$issaint){
				$pymnt = "`#bragging turns`E";
				} else if ($curralin < $issaint){
					$pymnt = "`\$torments`E";
					}
			legacy_rawoutput("<big>");
			output("`EYou agree, and ascribe to him the requisite number of %s.  He turns to leave the room ",$pymnt);
			output("without another word.`n`n\"HEY!!  What about my lesson?\"`n`n`E%s `Elaughs...",$pvpname);
			output("\"Your first lesson is to never trust a trickster!!\"`n`n");
			output("He heads for the door, but you, in your anger, quickly move to block his exit.`n`n");
			output("You draw your `E%s`E and demand that he give you what he has promised.`n`n",$plyrwpn);
			output("`E%s`E turns back into the wolf and lunges at you!`n`n",$pvpname);
			legacy_rawoutput("<big>");
			legacy_rawoutput("<big>");
			output("Looks like you are gonna have to fight to get what you just paid for!!");
			legacy_rawoutput("</big>");
			legacy_rawoutput("</big>");
			legacy_rawoutput("</big>");
			legacy_blocknav ("runmodule.php?module=forestguild&op=pkgld&op2=yes");
			legacy_blocknav("forest.php");
			legacy_blocknav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_addnav(" Actions ");
			legacy_addnav("`EFight $pvpname","runmodule.php?module=forestguild&op=lokifight");
			break;
			}		
		break;
					
		case "trvl":
		page_header("The Travel Guild");
		output("`c`b`2The Travel Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$trvlname = legacy_get_module_setting("trvlname");
		$trvlcost = legacy_get_module_setting("trvlcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($trvlname == $plyrname) {
			$trvlname = "`QE`2ndire";
			} else {}
		if ($dthname == $plyrname) {
			$dthname = "`%K`!alisiin";
			} else {}
		$gfight = $session['user']['gravefights'];
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
		$isgone = rand(1,20);
		if ($isgone != 14) {
			legacy_set_module_pref("gonehiking",0);
			} else if ($isgone = 14){
				legacy_set_module_pref("gonehiking",1);
				} else {}
		legacy_set_module_pref("enteronce",1);
		if ($enteronce == 0 && $ordrsvc == 0  && $session ['user']['gravefights'] >= $trvlcost) {
			$enteronce = legacy_get_module_pref("enteronce");
			$gonehiking = legacy_get_module_pref("gonehiking");
			if ($gonehiking == 1) {
				if ($curralin >=$issaint){
					legacy_rawoutput("<big>");
					output("`2A sign on the Travel Guild door says \"Gone Hiking\" - so you make your way out to the hiking trails");
					output(" around the grounds of `tThe `GForest `tGuild`2.  Happily, you find `2%s `2before he ",$trvlname);
					output("starts on the hiking trail...you might never have found him otherwise!!`n`nHe is wearing hiking boots ");
					output("and an outfit that looks like it was made of the stiffest serge...or maybe even burlap, and you ");
					output("wonder how he could be comfortable in clothes like that...`n`nYou call out to him, hoping to get his ");
					output("attention before he starts off, and he notices you.`n`n\"You've caught me just as I was heading out ");
					output("for my hiking, `2%s `2so I don't have time to pray with you today!\"`n`nYou look crestfallen",$plyrname);
					output("but `2%s `2 holds up a hand.  \"This is going to work out better for you, actually, because ",$trvlname);
					output("I am not going to charge you any `#bragging turns`2 for this...\"`n`n He lowers his pack and rummmages");
					output(" through it.  \"I have some wonderful `QT`&r`qa`&i`2l `&M`Qi`&x`2 for you!");
					legacy_rawoutput("</big>");			
					} else if ($curralin < $issaint){
						legacy_rawoutput("<big>");
						output("`2A sign on the Travel Guild door says \"Gone Hiking\" - so you make your way out to the hiking trails");
						output(" around the grounds of `tThe `GForest `tGuild`2.  Happily, you find `2%s `2before he ",$trvlname);
						output("starts on the hiking trail...you might never have found him otherwise!!`n`nHe is wearing hiking boots ");
						output("and an outfit that looks like it was made of the stiffest serge...or maybe even burlap, and you ");
						output("wonder how he could be comfortable in clothes like that...`n`nYou call out to him, hoping to get his ");
						output("attention before he starts off, and he notices you.`n`n\"You've caught me just as I was heading out ");
						output("for my hiking, `2%s `2so I don't have time to pray with you today!\"`n`nYou look crestfallen",$plyrname);
						output("but `2%s `2 holds up a hand.  \"This is going to work out better for you, actually, because ",$trvlname);
						output("I am not going to charge you any `\$tormentss`2 for this...\"`n`n He lowers his pack and rummages");
						output(" through it.  \"I have some wonderful `QT`&r`qa`&i`2l `&M`Qi`&x`2 for you!");
						legacy_rawoutput("</big>");	
						}
					}
					if ($gonehiking == 0) {
						if ($curralin >=$issaint){
						legacy_rawoutput("<big>");
						output("`2You enter The Travel Guild, and see a large, burly man sitting on a mat on the floor.`n`nHe looks up as you");
						output(" enter.  \"Hello, `2%s`2, my name is `2%s`2, and I can help you see more of the world.\"",$plyrname,$trvlname);
						output("`n`nHe invites you to sit on the mat with him.`n`n\"If you will pray to `&Odin`2 with me, he will grant you ");
						output("the energy for extra travelling!  I do have to give up an offering to `&Odin`2, so I will require you to ");
						output("offer me `2%s`# bragging turns`2.\"",$trvlcost);
						legacy_rawoutput("</big>");			
						} else if ($curralin < $issaint){
							legacy_rawoutput("<big>");
							output("`2You enter The Travel Guild, and see a large, burly man sitting on a mat on the floor.`n`nHe looks up as you");
							output(" enter.  \"Hello, `2%s`2, my name is `2%s`2, and I can help you see more of the world.\"",$plyrname,$trvlname);
							output("`n`nHe invites you to sit on the mat with him.`n`n\"If you will pray to `\$Ramius`2 with me, he will grant ");
							output("you the energy for extra travelling!  I do have to give up an offering to `\$Ramius`2, so I will require ");
							output("you to offer me `2%s`\$ torments`2.\"",$trvlcost);
							legacy_rawoutput("</big>");	
							}	
						}		
			} else {}
		if ($session ['user']['gravefights'] >= $trvlcost) {
		legacy_set_module_pref("ordrsvc",1);
		legacy_set_module_pref("enteronce",1);
		legacy_blocknav("runmodule.php?module=forestguild&op=enter");
		if ($gonehiking == 1) {
			legacy_addnav(" Actions ");
			legacy_addnav("`2Take The Trail Mix","runmodule.php?module=forestguild&op=trvl&op2=hiking");
			} else {
				legacy_addnav(" Actions ");
				legacy_addnav("`2Pray With `2$trvlname","runmodule.php?module=forestguild&op=trvl&op2=yes");
				} 
			}else if ($session ['user']['gravefights'] < $trvlcost) {
					if ($curralin >=$issaint){
						legacy_rawoutput("<big>");
						output("`2You enter The Travel Guild, and see a large, burly man sitting on a mat on the floor.`n`nHe looks up as you");
						output(" enter.  \"Hello, `2%s`2, my name is `2%s`2, and I can help you see more of the world.\"",$plyrname,$trvlname);
						output("`n`nHe invites you to sit on the mat with him.`n`n\"If you will pray to `&Odin`2 with me, he will grant you ");
						output("the energy for extra travelling!\"`n");
						output("`nRealizing that you have nothing to offer `&Odin`2, %s`2 refuses to pray with you.`n",$trvlname);
						output("`n`2\"You do not have the requisite number of `#bragging turns`2. I will not be able to help ");
						output("you right now.  Perhaps you should go see `2%s`2, and she could help you!\"`n`n",$dthname);
						output("Disappointed, you return to the main hall...");
						legacy_rawoutput("</big>");
						} else if ($curralin < $issaint){
							legacy_rawoutput("<big>");
							output("`2You enter The Travel Guild, and see a large, burly man sitting on a mat on the floor.`n`nHe looks up as you");
							output(" enter.  \"Hello, `2%s`2, my name is `2%s`2, and I can help you see more of the world.\"",$plyrname,$trvlname);
							output("`n`nHe invites you to sit on the mat with him.`n`n\"If you will pray to `&Odin`2 with me, he will grant you ");
							output("the energy for extra travelling!\"`n");
							output("`nRealizing that you have nothing to offer `\$Ramius`2, %s`2 refuses to pray with you.`n",$trvlname);
							output("`n`2\"You do not have the requisite number of `\$torments`2. I will not be able to help ");
							output("you right now.  Perhaps you should go see `2%s`2, and she could help you!\"`n`n",$dthname);
							output("Disappointed, you return to the main hall...");
							legacy_rawoutput("</big>");
							}
						}
			switch($op2){
								
			case "yes":
			$usedtoday++;
			legacy_set_module_pref("trvltdy",$usedtoday);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_blocknav ("runmodule.php?module=forestguild&op=trvl&op2=yes");
			legacy_blocknav ("runmodule.php?module=forestguild&op=trvl&op2=hiking");
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$maxtrvl = legacy_get_module_setting("maxtrvl");
			$trvlgain=(e_rand(3,$maxtrvl));
			legacy_increment_module_pref("traveltoday", -legacy_num($trvlgain), "cities");
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($trvlcost);
			legacy_rawoutput("<big>");
			output("`2%s`2 takes your hands in his and begins to pray.  You feel a new strength coursing",$trvlname);
			output("through your body.`n`nAfter some time, `2%s`2 releases your hands and opens his eyes.",$trvlname);
			output("\"All done, `2%s`2, you should be feeling much better now!\"`n",$plyrname);
			output("`n`2 You gained %s Travel Turns`n",$trvlgain);
			legacy_rawoutput("</big>");
			$curralin = legacy_get_module_pref("alignment", "alignment");							
			$gfight = $session['user']['gravefights'];
			if ($curralin >=$issaint){
				legacy_rawoutput("<big>");
				output("`n`2 You have %s `#bragging turns `2 remaining to you.`n`",$gfight);
				legacy_rawoutput("</big>");
				} else if ($curralin < $issaint){
					legacy_rawoutput("<big>");
					output("`n`2 You have %s `\$torments`2 remaining to you.`n`",$gfight);
					legacy_rawoutput("</big>");
					}	
			break;
						
			case "hiking":
			$usedtoday++;
			legacy_set_module_pref("trvltdy",$usedtoday);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_blocknav ("runmodule.php?module=forestguild&op=trvl&op2=yes");
			legacy_blocknav ("runmodule.php?module=forestguild&op=trvl&op2=hiking");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$tmxgain = rand(2,5);
			$tok = legacy_get_module_setting ("trailmix","vixen");
			add_item ((int)$tok,(int)$tmxgain);
			legacy_rawoutput("<big>");
			output("`2%s`2 hands you `2%s `QT`&r`qa`&i`2l `&M`Qi`&x`2es.`n`n\"See, I told you this ",$trvlname,$tmxgain);
			output("was going to work out better for you!  These `QT`&r`qa`&i`2l `&M`Qi`&x`2es will keep in your pack ");
			output("until you need them.  When you do, they will provide the extra energy for travelling that you need!\"");
			output("`n`n\"Take them in good health, %s`2!\"`n`n  He picks up his pack and sets off on the trail.",$plyrname);
			output("`n`nYou watch until he disappears around a bend, then you head back to the main hall of ");
			output("`tThe `GForest `tGuild`2.");
			legacy_rawoutput("</big>");		
			break;
			}
		break;
						
		case "valr":
		page_header("The Valor Guild");
		output("`c`b`QThe Valor Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$vlrname = legacy_get_module_setting("vlrname");
		$vlrcost = legacy_get_module_setting("vlrcost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$valrlife = legacy_get_module_pref("valrlife");
		$plyrname = get_player_basename();
		if ($vlrname == $plyrname) {
			$vlrname = "`%K`!alisiin";
			} else {}
		if ($gmsame == $plyrname) {
			$gmsname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			if ($valrlife == 0) {
				legacy_rawoutput("<big>");
				output("`QYou approach the chambers of The Valor Guild with trepidation, yet also with anticipation.  Rare is it that you ever");
				output(" heard of your teacher before you ever met them, but the Valor Guild is run by `Q%s`Q, whose name is ",$vlrname);
				output("already the stuff of legends!`n`n");
				legacy_rawoutput("</big>");	
				legacy_set_module_pref("valrlife",1);
				} else if  ($valrlife == 1) {}
			legacy_rawoutput("<big>");
			output("`QYou enter the chambers of The Valor Guild.  You are warmly welcoomed by the legendary `Q%s`Q.  She is a beautiful ",$vlrname);
			output("woman, with auburn hair, green eyes, and demure demeanor, but with an edge to it that says she does not suffer fools gladly.");
			output("`n`nLooking at the assorted weaponry about the room, you have a good idea what she does with folks like that!!`n`n");
			output("\"So, `Q%s`Q, you wish to learn the ways of Valor?  Valor is a way of life.  It has little to do with good `nand ",$plyrname);
			output("evil, at least as most people tend to view those concepts.  It is about adherence to a code of honor.  It is about `n");
			output("bravery...not just in battle, but in life!  We Kujitai are trained in the ways of audacity literally from birth!\"");
			output("`n`n\"I will teach you the way of the Kujitai...but I require payment of `%%s`% gems`Q!\"`n",$vlrcost);
			legacy_rawoutput("</big>");	
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		if ($session ['user']['gems'] >= $vlrcost) {
			legacy_set_module_pref("ordrsvc",1);
			legacy_set_module_pref("enteronce",1);
			legacy_blocknav("runmodule.php?module=forestguild&op=enter");
			legacy_addnav(" Actions ");
			legacy_addnav("`QLearn The Kujitai Way","runmodule.php?module=forestguild&op=valr&op2=yes");
			} else if ($session ['user']['gems'] < $vlrcost) {
				legacy_rawoutput("<big>");	
				output("`n`Q \"You do not have enough `%gems `Qto to study with me today!  ");
				output("`Q Perhaps you should see `Q%s`Q...maybe he could help you out!\"",$gmsname);
				legacy_rawoutput("</big>");	
				}
			switch($op2){
								
			case "yes":	
			$usedtoday++;
			legacy_set_module_pref("vlrtdy",$usedtoday);
			$activity = rand(1,4);
				switch($activity){
					
				case 1:
				legacy_rawoutput("<big>");
				output("`Q\"Today's lesson will be in combat,\" `Q%s`Q tells you.  She hands you a katana and takes ",$vlrname);
				output("up one herself.`n`nYou spar with her for a while...this is quite a workout!!  She is an accomplished ");
				output("swordswoman!`n`n");
				legacy_rawoutput("</big>");
				break;
						
				case 2:
				legacy_rawoutput("<big>");
				output("`Q\"Today's lesson will be in the antiquities,\" `Q%s`Q tells you.  She gets a few thick ",$vlrname);
				output("books off of a shelf, and puts them on a table and invites you to sit with her to study.  This is some");
				output("really fascinating stuff!!  You learn things you never thought possible!!`n`n");
				legacy_rawoutput("</big>");
				break;
						
				case 3:
				legacy_rawoutput("<big>");
				output("`Q\"Today, we will test what you have so far learned!\"`n`n`Q%s`Q checks your combat ",$vlrname);
				output("readiness, your grasp of the ancient wisdom, and asks you to tell her of your adventures in the rest");
				output(" of your life.  She seems fairly satisfied with your progress in learning the Kujitai Way.`n`n");
				legacy_rawoutput("</big>");
				break;
						
				case 4:
				legacy_rawoutput("<big>");
				output("`Q\"Today, we meditate, and we pay homage to the Quan-Yin, guardian, protector and mentor of the");
				output("Kujitai!\"`n`n`Q%s`Q guides you to a mat on the floor and sits across from you as you both ",$vlrname);
				output("meditate.  You feel the peace and guidance of the Quan-Yin fill you.`n`n");
				legacy_rawoutput("</big>");
				break;
				}
			$maxvlr = legacy_get_module_setting("maxvlr");
			$halfvlr = round(legacy_num($maxvlr) / 2);
			$tok = legacy_get_module_setting ("id","vixen");
			$vlrgain = rand($halfvlr,$maxvlr);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`QAfter your lesson, `Q%s`Q hands you some coins.`n`n\"You have made good progress today, ",$vlrname);
			output("`Q%s`Q, but you should know that the Kujitai Way is not a path to a door...but a road leading ",$plyrname);
			output("forever towards the horizon!  Please come again when you are ready for another lesson!`n`n");
			legacy_rawoutput("</big>");
			add_item ((int)$tok,(int)$vlrgain);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($vlrcost);
			legacy_blocknav ("runmodule.php?module=forestguild&op=valr&op2=yes");
			legacy_rawoutput("<big>");
			output("`n`@ You gained %s `QValor `^Tokens`n",$vlrgain);
			legacy_rawoutput("</big>");
			break;
			}
		break;
						
		case "alngld":
		page_header("The Ethics Guild");
		output("`c`b`&The Ethics Guild`b`c`0");
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$alinname = legacy_get_module_setting("alinname");
		$alincost = legacy_get_module_setting("alincost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		if ($alinname == $plyrname) {
			$alinname = "`%K`!alisiin";
			} else {}
		if ($trnname == $plyrname) {
			$trnname = "`QE`2ndire";
			} else {}
		$plyrrace = $session['user']['race'];
		$curralin = legacy_get_module_pref("alignment", "alignment");
		if ($enteronce == 0 && $ordrsvc == 0) {
			legacy_rawoutput("<big>");
			output("`&You enter the chambers of The Ethics Guild, and are greeted by a rather unremarkable looking woman...she is neither");
			output("beautiful nor ugly...and almost nothing stands out...she is the literal definition of a Plain Jane!  She is unknowable ");
			output("and unfathomable,");
			if ($curralin >=0) {
				output("`&but you suspect there is a good heart in there under all that plainness.`n`n");
				} else if ($curralin <0) {
					output("but you suspect she has a darker side that she keeps well hidden.`n`n");
					}
			output("`&\"Welcome, `&%s`&, I am `&%s`&, and I know what lurks in the hearts of men...and women!!  I can tell ",$plyrname,$alinname);
			output("you what is in yours!  The `&%s`& heart is like the soil of a garden...there is much more under the surface ",$plyrrace);
			output("than what you see above the surface.\"`n`n");
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		if ($session ['user']['turns'] >= $alincost) {
			legacy_set_module_pref("ordrsvc",1);
			legacy_set_module_pref("enteronce",1);
			if ($enteronce == 0) {
				legacy_rawoutput("<big>");
				output("`&\"Speaking of gardens, would you care to accompany me to the Gardens of the Guild?  It will take you ");
				output("`&%s`& turns...\"`n`nShe waits for your reply.",$alincost);
				legacy_rawoutput("</big>");
				} else {}
			legacy_blocknav("runmodule.php?module=forestguild&op=enter");
			legacy_addnav(" Actions ");
			legacy_addnav("`&Accompany $alinname","runmodule.php?module=forestguild&op=alngld&op2=yes");
			} else if ($session ['user']['turns'] < $alincost) {
				legacy_rawoutput("<big>");
				output("`&\"Speaking of gardens, I would ask you to accompany me to the Gardens, but I can see that you lack ");
				output("the energy for such a journey today.  Perhaps you should see `&%s`& - maybe he could help you!!\"",$trnname);
				legacy_rawoutput("</big>");
				}
			switch($op2){
								
			case "yes":	
			$usedtoday++;
			legacy_set_module_pref("alintdy",$usedtoday);
			$plyrwpn = $session['user']['weapon'];
			$maxalin = legacy_get_module_setting("maxalin");
			$alinrem = legacy_get_module_pref("alinuses");
			$alinleft = (legacy_num($alinrem) - 1);  
			$alingain=(e_rand(10,15));
			$curralin = legacy_get_module_pref("alignment", "alignment");
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			$gdncreatr = rand(1,5);
				switch($gdncreatr){
						
				case 1:
				$creat = "imps";
				break;
					
				case 2:
				$creat = "fairy dragons";
				break;
					
				case 3:
				$creat = "pixies";
				break;
						
				case 4:
				$creat = "sprites";
				break;
						
				case 5:
				$creat = "fairies";
				break;
				}
			legacy_blocknav("forest.php");
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			if ($curralin >=0){
				legacy_rawoutput("<big>");
				output("`& You go to the Gardens with `&%s`&.  When you arrive, you see a group of ",$alinname);
				output("orcs.  They are laughing as they stomp on the `&%s`& that live in the Gardens.  ",$creat);
				output("You draw your `&%s`&, and \"convince\" them to stop.  You have saved the ",$plyrwpn);
				output("`&%s`& of the Gardens!`n`n`&%s`& watches and takes note of your action.`n",$creat,$alinname);
				legacy_increment_module_pref("alignment", $alingain, "alignment");
				output("`n`& Your Alignment went up %s Points`n",$alingain);
				output("`& You feel `@good`&!`n`n");
				legacy_rawoutput("</big>");
				} else if ($curralin <0){
					legacy_rawoutput("<big>");
					output("`& You go to the Gardens with `&%s`&.  When you arrive, you see a group of ",$alinname);
					output("orcs.  They are laughing as they stomp on the `&%s`& that live in the Gardens.  ",$creat);
					output("You draw your `&%s`&, and join in.  What fun!!  You laugh as you squish the ",$plyrwpn);
					output("`&%s`& of the Gardens!",$creat);
					output("`n`n`&%s`& watches and takes note of your action.`n",$alinname);
					legacy_increment_module_pref("alignment", -legacy_num($alingain), "alignment");
					output("`& Your Alignment went down %s Points`n",$alingain);
					output("`& You feel `\$evil`&!`n`n");
					legacy_rawoutput("</big>");
					}
			$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($alincost);
			legacy_rawoutput("<big>");
			output("`&After your adventures in the Gardens, you accompany `&%s`& back to The Ethics Guild.  After a ",$alinname);
			output("couple of parting words, you take your leave and return to the main hall of the Guild.");
			legacy_rawoutput("</big>");
			legacy_blocknav ("runmodule.php?module=forestguild&op=alngld&op2=yes");
			break;
			}
		break;
						
		case "spcgld":
		page_header("The Tactics Guild");
		output("`c`b`LThe Tactics Guild`b`c`0");
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_set_module_pref("inahouse",0);
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$spcname = legacy_get_module_setting("spcname");
		$spccost = legacy_get_module_setting("spccost");
		$ordrsvc = legacy_get_module_pref("ordrsvc");
		$plyrname = get_player_basename();
		$plyrspc = $session['user']['specialty'];
		if ($plyrspc == "KU") {
			$plyrspc = "Kujitai Skills";
			}
		if ($plyrspc == "NJ") {
			$plyrspc = "Ninja Skills";
			}
		if ($plyrspc == "DR") {
			$plyrspc = "Druidic Powers";
			}
		if ($plyrspc == "RS") {
			$plyrspc = "Ranger Senses";
			}
		if ($plyrspc == "NI") {
			$plyrspc = "Samurai Skills";
			}
		if ($plyrspc == "SE") {
			$plyrspc = "Seductive Skills";
			}
		if ($plyrspc == "RH") {
			$plyrspc = "Rhetoric Skills";
			}
		if ($plyrspc == "RY") {
			$plyrspc = "Archer Skills";
			}
		if ($plyrspc == "PS") {
			$plyrspc = "Psionic Skills";
			}
		if ($plyrspc == "AR") {
			$plyrspc = "Arcane Runes";
			}
		if ($plyrspc == "BC") {
			$plyrspc = "the art of Beast Calling";
			}
		if ($plyrspc == "CH") {
			$plyrspc = "Chronomancy";
			}
		if ($plyrspc == "CL") {
			$plyrspc = "Cleric Spells";
			}
		if ($plyrspc == "DP") {
			$plyrspc = "Daemonic Powers";
			}
		if ($plyrspc == "EL") {
			$plyrspc = "Elementalist Skills";
			}
		if ($plyrspc == "GE") {
			$plyrspc = "Geomancy";
			}
		if ($plyrspc == "SW") {
			$plyrspc = "Swordsman Skills";
			}
		if ($plyrspc == "PL") {
			$plyrspc = "the way of the Paladin";
			}
		if ($plyrspc == "TA") {
			$plyrspc = "Tactical Skills";
			}
		if ($plyrspc == "VN") {
			$plyrspc = "the ways of Vengeance";
			}
		if ($plyrspc == "CM") {
			$plyrspc = "the way of the Chicken Mage";
			}
		if ($plyrspc == "DA") {
			$plyrspc = "Dark Arts";
			}
		if ($plyrspc == "MP") {
			$plyrspc = "Mystical Powers";
			}
		if ($plyrspc == "TS") {
			$plyrspc = "Theiving Skills";
			}
		if ($plyrspc == "CA") {
			$plyrspc = "the way of the Castellan";
			}
		if ($plyrspc == "LP") {
			$plyrspc = "Lunarian Powers";
			}
		if ($plyrspc == "WK") {
			$plyrspc = "the way of the White Knight";
			}
		if ($plyrspc == "BK") {
			$plyrspc = "the way of the Black Knight";
			}
		if ($plyrspc == "AW-EL") {
			$plyrspc = "the way of the Elementalist";
			}
		if ($plyrspc == "AW-BS") {
			$plyrspc = "Berzerker's Rage";
			}
		if ($plyrspc == "AW-LG") {
			$plyrspc = "Last Guard Skills";
			}
		if ($plyrspc == "AW-BM") {
			$plyrspc = "Black Mage Spells";
			}
		if ($plyrspc == "AW-WM") {
			$plyrspc = "White Mage Spells";
			}
		if ($plyrspc == "KU") {
			$plyrspc = "Kujitai Skills";
			}
		if ($plyrspc == "NM") {
			$plyrspc = "the way of the Night Mage";
			}
		if ($spcname == $plyrname) {
			$spcname = "`%K`!alisiin";
			} else {}
		if ($gmsname == $plyrname) {
			$gmsname = "`QE`2ndire";
			} else {}
		if ($enteronce == 0 && $ordrsvc == 0) {
			legacy_rawoutput("<big>");
			output("`LYou enter the chamber of The Tactics Guild, and are greeted by a wise old woman with kind eyes.  She greets you warmly.`n`n");
			output("\"Welcome, `L%s`L!  Have you come to learn about `L%s`L?  Well, you are in luck because I know all ",$plyrname,$plyrspc);
			output("about `L%s`L!  By the way, my name is `L%s`L.  I have studied all the disciplines, and I have much ",$plyrspc,$spcname);
			output("knowledge to impart...but at a price!  My cost is `%%s gems`L!!\"`n`n",$spccost);
			if ($session ['user']['gems'] >= $spccost) {
				output("`LWould you care to study with me?`n`n");
				}else {}
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" Forest Guild ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		if ($session ['user']['gems'] >= $spccost) {
			legacy_set_module_pref("ordrsvc",1);
			legacy_set_module_pref("enteronce",1);
			legacy_blocknav("runmodule.php?module=forestguild&op=enter");
			legacy_addnav(" Actions ");
			legacy_addnav("`LStudy With $spcname","runmodule.php?module=forestguild&op=spcgld&op2=yes");
			} else if ($session ['user']['gems'] < $spccost) {
				legacy_rawoutput("<big>");
				output("`L\"I am sorry, `L%s`L, but my time is valuable, and the scrolls of knowledge I possess do not come ",$plyrname);
				output("cheaply.  Please come back when you can afford to pay.  Perhaps `L%s`L could help you out...\"`n`n",$gmsname);
				output("Disappointed, you return to the main hall.");
				legacy_rawoutput("</big>");
				}
			switch($op2){
								
			case "yes":	
			$usedtoday++;
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($spccost);
			legacy_set_module_pref("spctdy",$usedtoday);
			legacy_blocknav("forest.php");
			legacy_blocknav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`L%s`L brings out a series of scrolls, and spreads them out on the table between you.`n`n",$spcname);
			output("\"So,`L %s`L, let us study together the intricacies of `L%s`L!!\"`n`nThe lesson is quite ",$plyrname,$plyrspc);
			output("intense and after a while, you begin to feel some of it has started to really sink in...");
			legacy_rawoutput("</big>");
			legacy_blocknav ("runmodule.php?module=forestguild&op=spcgld&op2=yes");
			legacy_addnav(" Actions ");
			legacy_addnav("`LConclude The Lesson","runmodule.php?module=forestguild&op=lesson");
			break;
			}
		break;

		case "boon":
		legacy_set_module_pref("inahouse",0);
		page_header("Fensalir");
		output("`c`b`#Fensalir`b`c`0");
		legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
		legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
		legacy_blocknav("runmodule.php?module=forestguild&op=attk");
		legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
		legacy_blocknav("runmodule.php?module=forestguild&op=life");
		legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
		legacy_blocknav("runmodule.php?module=forestguild&op=favr");
		legacy_blocknav("runmodule.php?module=forestguild&op=deth");
		legacy_blocknav("runmodule.php?module=forestguild&op=energ");
		legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
		legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
		legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
		legacy_blocknav("runmodule.php?module=forestguild&op=valr");
		legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
		legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
		legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
		$plyrname = get_player_basename();
		if ($boonname == $plyrname) {
			$boonname = "Frigg";
			} else {}
		$booned = legacy_get_module_pref("booned");
		if ($booned == 0) {
			legacy_rawoutput("<big>");			
			output("`n`# Welcome to Fensalir!  My name is %s`#.`n`",$boonname);
			output("`n`# I see your past and your future, but you must choose your own path...`n`");
			legacy_rawoutput("</big>");
			} else {}
		if ($session ['user']['playerfights'] < 1) {
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			legacy_blocknav("forest.php");
			legacy_rawoutput("<big>");
			output("`n`# I could aid you in your quest, but `");
			output("`# you have nothing I value!!`n`");
			output("`n`# Come back when you have some PVP fights available...`n`");
			output("`n`# My price will be ALL your remaining PVP fights.`n`");
			legacy_rawoutput("</big>");
			} else if ($session ['user']['playerfights'] > 0 && $ordrsvc == 0) {
				legacy_rawoutput("<big>");
				output("`n`# To aid you in your quest, I will grant you access to the Guild of your choice...`n`");
				output("`n`# I can make your dreams come true, but at a price!!`n`");
				output("`n`# I value peace and tranquility above all else, so the price will be ALL your remaining `\$PVP fights`#!`n`");
				legacy_rawoutput("</big>");
				legacy_set_module_pref("ordrsvc",1);
				legacy_blocknav("runmodule.php?module=forestguild&op=enter");
				legacy_set_module_pref("booned",1);	
				legacy_addnav(" Actions ");
				legacy_addnav("`#Surrender Your `\$PVP Fights","runmodule.php?module=forestguild&op=boon&op2=yes");
				}
			switch($op2){
								
			case "yes":	
			$usedtoday++;
			legacy_set_module_pref("boontdy",$usedtoday);
			legacy_set_module_pref("booned",1);
			$pfight = ($session['user']['playerfights']);
			$session['user']['playerfights']= legacy_num($session['user']['playerfights']) - legacy_num($pfight);
			if ($granted == 0) {
				legacy_rawoutput("<big>");
				output("`n`# Impressed with %s`#'s words, you think carefully about which Guild you want to attend.`n",$boonname);
				legacy_rawoutput("</big>");
				} else {}
			legacy_set_module_pref("granted",1);
			legacy_addnav(" Actions ");
			legacy_addnav("`#Make Your Choice","runmodule.php?module=forestguild&op=fensalir");	
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
			legacy_blocknav("runmodule.php?module=forestguild&op=boon&op2=yes");
			legacy_blocknav("forest.php");
			break;
			}	
		break;
		
		case "finish":
		page_header("The Forest Guild");
		legacy_set_module_pref("enteronce",0);
		legacy_set_module_pref("granted",0);
		if ($boonuses >0  && $boontdy == 0){
			legacy_addnav( " Fensalir ");
			legacy_addnav("Visit `#$boonname`0","runmodule.php?module=forestguild&op=boon");
			} else{}
		legacy_addnav(" The Guilds ");
		if ($chmuse >0  && $chmtdy == 0){
			legacy_addnav("`RCharm Guild","runmodule.php?module=forestguild&op=chrm");
			} else{}
		if ($attkuse >0  && $attktdy == 0){
			legacy_addnav("`4Battle Guild","runmodule.php?module=forestguild&op=attk");
			} else{}
		if ($defdus >0  && $deftdy == 0){
			legacy_addnav("`3Defense Guild","runmodule.php?module=forestguild&op=dfend");
			} else{}
		if ($hpuses >0  && $hptdy == 0){
			legacy_addnav("`@Apothecary","runmodule.php?module=forestguild&op=life");
			} else{}
		if ($expuses >0  && $exptdy == 0){
			legacy_addnav("`VWell of Wisdom","runmodule.php?module=forestguild&op=expnc");
			} else{}
		if ($fvruses >0  && $fvrtdy == 0){
			legacy_addnav("`\$The Chapel","runmodule.php?module=forestguild&op=favr");
			} else{}
		if ($dthuses >0  && $dthtdy == 0){
			legacy_addnav("`7Afterlife Guild","runmodule.php?module=forestguild&op=deth");
			} else{}
		if ($trnuses >0  && $trntdy == 0){
			legacy_addnav("`GStamina Guild","runmodule.php?module=forestguild&op=energ");
			} else{}
		if ($glduses >0  && $gldtdy == 0){
			legacy_addnav("`^Gold Mining Guild","runmodule.php?module=forestguild&op=wealth");
			} else{}
		if ($gmsuses >0  && $gmstdy == 0){
			legacy_addnav("`%Gem Mining Guild","runmodule.php?module=forestguild&op=sparkly");
			} else{}
		if ($pvpuses >0  && $pvptdy == 0){
			legacy_addnav("`EPVPGuild","runmodule.php?module=forestguild&op=pkgld");
			} else{}
		if ($trvluses >0  && $trvltdy == 0){
			legacy_addnav("`2Travel Guild","runmodule.php?module=forestguild&op=trvl");
			} else{}
		if ($vlruses >0  && $vlrtdy == 0){
			legacy_addnav("`QValor Guild","runmodule.php?module=forestguild&op=valr");
			} else{}
		if ($alinuses >0  && $alintdy == 0){
			legacy_addnav("`&Ethics Guild","runmodule.php?module=forestguild&op=alngld");
			} else{}
		if ($spcuses >0  && $spctdy == 0){
			legacy_addnav("`LTactics Guild","runmodule.php?module=forestguild&op=spcgld");
			} else{}
			legacy_addnav(" Guildmistress ");
			$maxout = legacy_get_module_setting("maxlevel");
		if ($session['user']['level'] <= $maxout && $mstftdy == 0 && $mstftdk < $maxdk){
			legacy_addnav("`\$Fight $mstrname","runmodule.php?module=forestguild&op=guildguy");
			}	
		break;

		case "guildmistress":
		page_header("The Guildmistress");
		output("`c`b`tThe `GGuildmistress`0 $mstrname`b`c`0");
		legacy_blocknav("forest.php");
		legacy_set_module_pref("inahouse",0);
		$mstrname = legacy_get_module_setting("mstrname");
		$plyrname = get_player_basename();
		if ($mstrname == $plyrname) {
			$mstrname = "`%K`!alisiin";
			} else {}
		$gvfghts = $session['user']['gravefights'];
		legacy_rawoutput("<big>");
		output("`t\"Welcome, `t%s`t!!  ",$plyrname);
		output("`t I am `t%s`t, Headmistress of this Guild.  Here you may acquire many skills if you work hard.  ",$mstrname);
		legacy_rawoutput("</big>");
		$maxout = legacy_get_module_setting("maxlevel");
		$mstftdy = legacy_get_module_pref("mstftdy");
		if ($session['user']['level'] <= $maxout && $mstftdy == 0){
			legacy_rawoutput("<big>");
			output("`n`tIf you wish access to the Guilds, you must first test your skills against me!");
			output("  you may do so up to %s `ttimes per `ndragon kill cycle.",$maxdk);
			output("  You may fight me until you reach past level %s`t.",$maxlevel);
			legacy_rawoutput("</big>");
			} else {}
		legacy_rawoutput("<big>");
		output("`t These are the Guilds you currently have access to...\"`n`n");
		legacy_rawoutput("</big>");
		if ($chmtdy == 1) {
			$chmleft = (legacy_num($chmuse) - 1);
			} else if ($chmtdy == 0) {
				$chmleft = $chmuse;
				}
		if ($chmleft != 0) {
			$chmdays = "notzero";
			} else {
				$chmdays ="iszero";
				}	
				switch ($chmdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `RCharm Guild`t for %s `tDay(s)!`n`",$chmleft);
				legacy_rawoutput("</big>");
				break;
				}		
		if ($attktdy == 1) {
			$attkleft = (legacy_num($attkuse) - 1);
			} else if ($attktdy == 0) {
				$attkleft = $attkuse;
				}
		if ($attkleft != 0) {
			$attkdays = "notzero";
			} else {
				$attkdays = "iszero";
				}
				switch ($attkdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `4Battle Guild`t for %s `tDay(s)!`n`",$attkleft);
				legacy_rawoutput("</big>");
				break;
					}
		if ($deftdy == 1) {
			$defleft = (legacy_num($defdus) - 1);
			} else if ($deftdy == 0) {
				$defleft = $defdus;
				}
		if ($defleft != 0) {
			$defdays = "notzero";
			} else {
				$defdays = "iszero";
				}
				switch ($defdays) {
				
				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `3Defense Guild`t for %s `tDay(s)!`n`",$defleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($hptdy == 1) {
			$hpleft = (legacy_num($hpuses) - 1);
			} else if ($hptdy == 0) {
				$hpleft = $hpuses;
				}
		if ($hpleft != 0) {
			$hpdays = "notzero";
			} else {
				$hpdays = "iszero";
				}
				switch ($hpdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `@Apothecary`t for %s `tDay(s)!`n`",$hpleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($exptdy == 1) {
			$expleft = (legacy_num($expuses) - 1);
			} else if ($exptdy == 0) {
				$expleft = $expuses;
				}
		if ($expleft != 0) {
			$expdays = "notzero";
			} else {
				$expdays = "iszero";
				}
				switch ($expdays) {
					
				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `VWell of Wisdom`t for %s `tDay(s)!`n`",$expleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($fvrtdy == 1) {
			$fvrleft = (legacy_num($fvruses) - 1);
			} else if ($fvrtdy == 0) {
				$fvrleft = $fvruses;
				}
		if ($fvrleft != 0) {
			$fvrdays = "notzero";
			} else {
				$fvrdays = "iszero";
					}
				switch ($fvrdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `\$Chapel`t for %s `tDay(s)!`n`",$fvrleft);
				legacy_rawoutput("</big>");
				break;
					}
		if ($dthtdy == 1) {
			$dthleft = (legacy_num($dthuses) - 1);
			} else if ($dthtdy == 0) {
				$dthleft = $dthuses;
				}
		if ($dthleft != 0) {
			$dthdays = "notzero";
			} else {
				$dthdays = "iszero";
				}
				switch ($dthdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `7Afterlife Guild`t for %s `tDay(s)!`n`",$dthleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($trntdy == 1) {
			$trnleft = (legacy_num($trnuses) - 1);
			} else if ($trntdy == 0) {
				$trnleft = $trnuses;
				}
		if ($trnleft != 0) {
			$trndays = "notzero";
			} else {
				$trndays = "iszero";
				}
				switch ($trndays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `GStamina Guild`t for %s `tDay(s)!`n`",$trnleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($gldtdy == 1) {
			$gldleft = (legacy_num($glduses) - 1);
			} else if ($gldtdy == 0) {
				$gldleft = $glduses;
				}
		if ($gldleft != 0) {
			$glddays = "notzero";
			} else {
				$glddays = "iszero";
				}
				switch ($glddays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `^Gold Mining Guild`t for %s `tDay(s)!`n`",$gldleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($gmstdy == 1) {
			$gmsleft = (legacy_num($gmsuses) - 1);
			} else if ($gmstdy == 0) {
				$gmsleft = $gmsuses;
				}
		if ($gmsleft != 0) {
			$gmsdays = "notzero";
			} else {
				$gmsdays = "iszero";
				}
				switch ($gmsdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `%Gem Mining Guild`t for %s `tDay(s)!`n`",$gmsleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($pvptdy == 1) {
			$pvpleft = (legacy_num($pvpuses) - 1);
			} else if ($pvptdy == 0) {
				$pvpleft = $pvpuses;
				}
		if ($pvpleft != 0) {
			$pvpdays = "notzero";
			} else {
				$pvpdays = "iszero";
				}
				switch ($pvpdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `EPVP Guild`t for %s `tDay(s)!`n`",$pvpleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($trvltdy == 1) {
			$trvlleft = (legacy_num($trvluses) - 1);
			} else if ($trvltdy == 0) {
				$trvlleft = $trvluses;
				}
		if ($trvlleft != 0) {
			$trvldays = "notzero";
			} else {
				$trvldays = "iszero";
				}
				switch ($trvldays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `2Travel Guild`t for %s `tDay(s)!`n`",$trvlleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($vlrtdy == 1) {
			$vlrleft = (legacy_num($vlruses) - 1);
			} else if ($vlrtdy == 0) {
				$vlrleft = $vlruses;
				}
		if ($vlrleft != 0) {
			$vlrdays = "notzero";
			} else {
				$vlrdays = "iszero";
				}
				switch ($vlrdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `QValor Guild`t for %s `tDay(s)!`n`",$vlrleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($alintdy == 1) {
			$alinleft = (legacy_num($alinuses) - 1);
			} else if ($alintdy == 0) {
				$alinleft = $alinuses;
				}
		if ($alinleft != 0) {
			$alindays = "notzero";
			} else {
				$alindays = "iszero";
				}
				switch ($alindays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `&Ethics Guild`t for %s `tDay(s)!`n`",$alinleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($spctdy == 1) {
			$spcleft = (legacy_num($spcuses) - 1);
			} else if ($spctdy == 0) {
				$spcleft = $spcuses;
				}
		if ($spcleft != 0) {
			$spcdays = "notzero";
			} else {
				$spcdays = "iszero";
				}
				switch ($spcdays) {

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You have access to the `LTactics Guild`t for %s `tDay(s)!`n`",$spcleft);
				legacy_rawoutput("</big>");
				break;
				}
		if ($boontdy == 1) {
			$boonleft = (legacy_num($boonuses) - 1);
			} else if ($boontdy == 0) {
				$boonleft = $boonuses;
				}
		if ($boonleft != 0) {
			$days = "notzero";
			} else {
				$days = "iszero";
				}
				switch ($days) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`n`t You currently do not have access to `#Fensalir!`n");
				legacy_rawoutput("</big>");
				break;

				case "notzero":
				legacy_rawoutput("<big>");
				output("`t You've gained access to `#Fensalir`t for %s `tDay(s)!`n`n",$boonleft);
				legacy_rawoutput("</big>");
				break;
				}
				switch ($chmdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `RCharm Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($attkdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `4Battle Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($defdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `3Defense Guild`n`",$defleft);
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($hpdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `@Apothecary!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($expdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `VWell of Wisdom!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($fvrdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `\$Chapel!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($dthdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `7Afterlife Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($trndays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `GStamina Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
				
				switch ($glddays) {
			
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `^Gold Mining Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($gmsdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `%Gem Mining Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($pvpdays) {
			
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `EPVP Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($trvldays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `2Travel Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($vlrdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `QValor Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($alindays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `&Ethics Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
					
				switch ($spcdays) {
				
				case "iszero":
				legacy_rawoutput("<big>");
				output("`t You currently do not have access to the `LTactics Guild!`n`");
				legacy_rawoutput("</big>");
				break;
				}
		$curralin = legacy_get_module_pref("alignment", "alignment");
		$issaint = legacy_get_module_setting("saintalign", "alignment");
		if ($curralin >=$issaint){
			legacy_rawoutput("<big>");
			output("`n`t By the way, `&Odin`t tells me that you have %s `#Bragging Turns`t available.`0`n",$gvfghts);
			legacy_rawoutput("</big>");
			} else if ($curralin < $issaint){
				legacy_rawoutput("<big>");
				output("`n`t By the way, `\$Ramius`t tells me that you have %s `\$torments`t available.`0`n",$gvfghts);
				legacy_rawoutput("</big>");
				}
		legacy_blocknav ("runmodule.php?module=forestguild&op=guildmistress");
		legacy_addnav(" `GForest `tGuild `0 ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
		break;
		
		case "guildvictory":
		legacy_set_module_pref("inahouse",0);
		legacy_rawoutput("<big>");
		output("`b%s `tlooks at you and smiles.`b`n",$mstrname);
		output("`b`i`tA great fight, student...`b`n");
		output(" `b`tHere is what I promised you...`b`i`0`n");
		legacy_rawoutput("</big>");
		$exppts = round(legacy_num($session['user']['experience'])*.01);
		if ($exppts < 800) {
			$exppts = rand(800,1200);
			} else {}
		$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($exppts);
		legacy_rawoutput("<big>");
		output("`n`b`tYou gained `#%s experience`t from the battle.`b`0",$exppts);
		legacy_rawoutput("</big>");
		$dkills = (legacy_num($session['user']['dragonkills'])+3);
		$goldrew = round((legacy_num($session['user']['experience'])*.0002) * legacy_num($dkills));
		if ($goldrew < 1000) {
			$goldrew = rand(1000,1500);
			} else {}
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldrew);
		legacy_rawoutput("<big>");
		output("`n`b`tYou gained `^%s gold`t from the battle.`b`0",$goldrew);
		legacy_rawoutput("</big>");
		$dkills = (legacy_num($session['user']['dragonkills'])+3);
		$gemrew = round((legacy_num($session['user']['experience'])*.0000008) * legacy_num($dkills));
		if ($gemrew < 3) {
			$gemrew = rand(3,6);
			} else {}
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gemrew);
		legacy_rawoutput("<big>");
		output("`n`b`tYou gained `&%s gems`t from the battle.`b`0",$gemrew);
		legacy_rawoutput("</big>");
		$tok = legacy_get_module_setting ("id","vixen");
		$vlrgaind = rand (2,5);
		add_item ((int)$tok,(int)$vlrgaind);
		legacy_rawoutput("<big>");
		output("`n`b`tYou also gained `&%s `QValor `^Tokens`t for winning the battle.`b`0",$vlrgaind);
		legacy_rawoutput("</big>");
			switch (e_rand(1,16)) {
													
			case 1:	
			legacy_rawoutput("<big>");								
			output("`n`b`@ You gain access to the `RCharm Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "chmuse";
			$prize = legacy_num($prize) + legacy_num(10);
			break;

			case 2:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `4Battle Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "attkuse";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 3:	
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `3Defense Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "defdus";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;

			case 4:
			legacy_rawoutput("<big>");
			output("`n`b`Q You gain access to the `@Apothecary`Q for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "hpuses";
			$prize = legacy_num($prize) + legacy_num(10);	
			break;

			case 5:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `VWell of Wisdom`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "expuses";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;

			case 6:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to `\$The Chapel`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "fvruses";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 7:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `7Afterlife Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "dthuses";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 8:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `GStamina Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "trnuses";
			$prize = legacy_num($prize) + legacy_num(10);				
			break;

			case 9:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `^Gold Mining Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "glduses";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 10:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `%Gem Mining Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "gmsuses";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;

			case 11:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `EPVP Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "pvpuses";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;

			case 12:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `2Travel Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "trvluses";
			$prize = legacy_num($prize) + legacy_num(10);				
			break;

			case 13:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `QValor Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "vlruses";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 14:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `&Ethics Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "alinuses";
			$prize = legacy_num($prize) + legacy_num(10);			
			break;

			case 15:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to the `LTactics Guild`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "spcuses";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;

			case 16:
			legacy_rawoutput("<big>");
			output("`n`b`@ You gain access to `#Fensalir`@ for 10 Days!`b`n`");
			legacy_rawoutput("</big>");
			$gained = "boonuses";
			$prize = legacy_num($prize) + legacy_num(10);		
			break;
			}
		legacy_increment_module_pref($gained,$prize);
		$op2 = "leave";	
		httpset('op2',$op2);
			switch ($op2) {
							
			case "leave":
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=enter");
			break;
			}
		legacy_addnav(" `GForest `tGuild `0 ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");	
		legacy_blocknav("forest.php");
		legacy_blocknav ("runmodule.php?module=forestguild&op=enter");	
		legacy_blocknav ("runmodule.php?module=forestguild&op=guildmistress");	
		break;
		
		case "guilddefeat":
		legacy_set_module_pref("inahouse",0);
		$exploss = round(legacy_num($session['user']['experience'])*.1);
		legacy_rawoutput("<big>");
		output("`n`b%s `tstrikes a final blow and knocks you out cold.",$mstrname);
		output(" `nYou lose `#%s `texperience.`b",$exploss);
		legacy_rawoutput("</big>");
		$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
		if ($potion == 1) {
			$ptnmax = (legacy_num($session['user']['maxhitpoints'])*.75);
			$ptnmin = (legacy_num($session['user']['maxhitpoints'])*.25);
			$ptngain = rand($ptnmin,$ptnmax);
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($ptngain);
			legacy_rawoutput("<big>");
			output("`n`b%s `trevives you and gives you a healing potion that restores some of your health.`b",$mstrname);
			output("`n`b`tThe potion restores %s `thitpoints!`b",$ptngain);
			legacy_rawoutput("</big>");
			} else {}
		legacy_addnav(" `GForest `tGuild `0 ");
		legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");	
		legacy_blocknav("forest.php");
		legacy_blocknav ("runmodule.php?module=forestguild&op=enter");	
		legacy_blocknav ("runmodule.php?module=forestguild&op=guildmistress");	
		break;
		}
			switch ($op) {
	
			case "fensalir":
			page_header("Fensalir");
			legacy_rawoutput("<big>");
			output("`n`# Having thought carefully about the path you are on, your choice becomes clear.`n`");
			output("`n`# %s `# waits for you to tell her your choice...`n`",$boonname);
			legacy_rawoutput("<big>");
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");
			legacy_addnav(" `#Choose A Guild`0 ");				
			legacy_addnav("`RCharm Guild","runmodule.php?module=forestguild&op=fenschm");				
			legacy_addnav("`4Battle Guild","runmodule.php?module=forestguild&op=fensattk");
			legacy_addnav("`3Defense Guild","runmodule.php?module=forestguild&op=fensdef");				
			legacy_addnav("`@Apothecary","runmodule.php?module=forestguild&op=fenslife");				
			legacy_addnav("`VWell of Wisdom","runmodule.php?module=forestguild&op=fensexp");
			legacy_addnav("`\$The Chapel","runmodule.php?module=forestguild&op=fensfvr");				
			legacy_addnav("`7Afterlife Guild","runmodule.php?module=forestguild&op=fensdth");				
			legacy_addnav("`GStamina Guild","runmodule.php?module=forestguild&op=fensenrg");				
			legacy_addnav("`^Gold Mining Guild","runmodule.php?module=forestguild&op=fensgld");				
			legacy_addnav("`%Gem Mining Guild","runmodule.php?module=forestguild&op=fensgms");
			legacy_addnav("`EPVP Guild","runmodule.php?module=forestguild&op=fenspvp");				
			legacy_addnav("`2Travel Guild","runmodule.php?module=forestguild&op=fenstrvl");				
			legacy_addnav("`QValor Guild","runmodule.php?module=forestguild&op=fensvlr");				
			legacy_addnav("`&Ethics Guild","runmodule.php?module=forestguild&op=fensalign");				
			legacy_addnav("`LTactics Guild","runmodule.php?module=forestguild&op=fensspc");				
			break;	

			case "fenschm":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");		
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `RCharm Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$chmuse = legacy_num($chmuse) + legacy_num($boonrewrd);
			legacy_set_module_pref("chmuse",$chmuse);
			legacy_addnav(" Forest Guild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			break;

			case "fensattk":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `4Battle Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$attkuse = legacy_num($attkuse) + legacy_num($boonrewrd);
			legacy_set_module_pref("attkuse",$attkuse);
			legacy_addnav(" Forest `tGuild ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			break;	

			case "fensdef":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `3Defense Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$defdus = legacy_num($defdus) + legacy_num($boonrewrd);
			legacy_set_module_pref("defdus",$defdus);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;		

			case "fenslife":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `@Apothecary`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$hpuses = legacy_num($hpuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("hpuses",$hpuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;	

			case "fensexp":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `VWell of Wisdom`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$expuses = legacy_num($expuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("expuses",$expuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;		

			case "fensfvr":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `\$The Chapel`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$fvruses = legacy_num($fvruses) + legacy_num($boonrewrd);
			legacy_set_module_pref("fvruses",$fvruses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;	

			case "fensdth":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `7Afterlife Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$dthuses = legacy_num($dthuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("dthuses",$dthuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;		

			case "fensenrg":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `GStamina Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$trnuses = legacy_num($trnuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("trnuses",$trnuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;			
			
			case "fensgld":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `^Gold Mining Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$glduses = legacy_num($glduses) + legacy_num($boonrewrd);
			legacy_set_module_pref("glduses",$glduses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;	

			case "fensgms":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `%Gem Mining Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$gmsuses = legacy_num($gmsuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("gmsuses",$gmsuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;		

			case "fenspvp":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `EPVP Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$pvpuses = legacy_num($pvpuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("pvpuses",$pvpuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;		

			case "fenstrvl":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `2Travel Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$trvluses = legacy_num($trvluses) + legacy_num($boonrewrd);
			legacy_set_module_pref("trvluses",$trvluses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;		

			case "fensvlr":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `QValor Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$vlruses = legacy_num($vlruses) + legacy_num($boonrewrd);
			legacy_set_module_pref("vlruses",$vlruses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");		
			break;			
			
			case "fensalign":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `&Ethics Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$alinuses = legacy_num($alinuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("alinuses",$alinuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;			
			
			case "fensspc":
			$boonrewrd = rand (5,10);
			legacy_blocknav("forest.php");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");					
			legacy_set_module_pref("booned",0);
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			legacy_rawoutput("<big>");
			output("`n`# `bBlessings on you, noble warrior!!");
			output("`nYou are allowed to visit the `LTactics Guild`# for %s more days!!`b`n`",$boonrewrd);
			output("`b`#%s `# bids you farewell:  \"May the peace and joy of Fensalir remain with you!\"`b",$boonname);
			legacy_rawoutput("</big>");
			$spcuses = legacy_num($spcuses) + legacy_num($boonrewrd);
			legacy_set_module_pref("spcuses",$spcuses);
			legacy_addnav(" Forest Guild  ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");			
			break;
			
			case "lokifight":
			page_header("The PVP Guild");
			output("`c`b`EThe PVP Guild`b`c`0");
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);
			$pvpcost = legacy_get_module_setting("pvpcost");
			$maxpvp = legacy_get_module_setting("maxpvp");
			$pvpgain=(e_rand(1,$maxpvp));
			$plyrname = get_player_basename();
			legacy_blocknav("forest.php");
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			legacy_rawoutput("<big>");
			output("`EJust before `E%s`E reaches you, he suddenly changes back into his original form.  Standing in front of you, he ",$pvpname);
			output("laughs again.`n`n\"You really were prepared to fight me for your prize, weren't you?\"`n`n");
			output("\"That won't actually be necessary, I was just having fun...but I admire your resolve, `E%s`E!!\"",$plyrname);
			output("`n`nHe looks at you with a grudging respect...\"Here is your prize!!\"`n`n");
			legacy_rawoutput("</big>");
			$session['user']['playerfights']= legacy_num($session['user']['playerfights']) + legacy_num($pvpgain);
			$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num($pvpcost);
			legacy_blocknav("runmodule.php?module=forestguild&op=pkgld&op2=yes");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");
			legacy_rawoutput("<big>");
			output("`n`E You gained %s PVP Fights`n",$pvpgain);
			legacy_rawoutput("</big>");
			$gfight = $session['user']['gravefights'];
			$curralin = legacy_get_module_pref("alignment", "alignment");
			$issaint = legacy_get_module_setting("saintalign", "alignment");
			if ($curralin >=$issaint){
				legacy_rawoutput("<big>");
				output("`n`E You have %s `#bragging turns`E remaining.`n`",$gfight);
				legacy_rawoutput("</big>");
				} else if ($curralin < $issaint){
					legacy_rawoutput("<big>");
					output("`n`E You have %s `\$torments`E remaining`n`",$gfight);
					legacy_rawoutput("</big>");
					}
			break;
			
			case "lesson":
			page_header("The Tactics Guild");
			output("`c`b`LThe Tactics Guild`b`c`0");
			legacy_blocknav("runmodule.php?module=forestguild&op=spcgld&op2=yes");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");
			legacy_blocknav("forest.php");
			legacy_addnav(" `GForest `tGuild `0 ");
			legacy_addnav("`^Back To Main Hall","runmodule.php?module=forestguild&op=finish");
			$maxspc = legacy_get_module_setting("maxspc");
			$halfspc = round(legacy_num($maxspc) / 2);
			$spcgain = (e_rand($halfspc,$maxspc));
			if ($spcgain >9) {
				$spcgain = 9;
				} else {}
			legacy_rawoutput("<big>");
			output("`L You feel MUCH smarter!!!  You thank %s for her help, and return to the main hall.`n",$spcname);
			legacy_rawoutput("</big>");
			legacy_set_module_pref("ordrsvc",0);
			legacy_set_module_pref("enteronce",0);

                        if ($session['user']['specialty'] == "KU") {
                        $c = "`5";
                        }
                        if ($session['user']['specialty'] == "NJ") {
                        $c = "`4";
                        }
                        if ($session['user']['specialty'] == "AW-BM") {
                        $c = "`4";
                        }
                        if ($session['user']['specialty'] == "DR") {
                        $c = "`2";
                        }
                        if ($session['user']['specialty'] == "GE") {
                        $c = "`2";
                        }
                        if ($session['user']['specialty'] == "CA") {
                        $c = "`2";
                        }
                        if ($session['user']['specialty'] == "RS") {
                        $c = "`@";
                        }
                        if ($session['user']['specialty'] == "PS") {
                        $c = "`@";
                        }
                        if ($session['user']['specialty'] == "BC") {
                        $c = "`@";
                        }
                        if ($session['user']['specialty'] == "RH") {
                        $c = "`\$";
                        }
                        if ($session['user']['specialty'] == "DA") {
                        $c = "`\$";
                        }
                        if ($session['user']['specialty'] == "AW-LG") {
                        $c = "`\$";
                        }
                        if ($session['user']['specialty'] == "AR") {
                        $c = "`6";
                        }
                        if ($session['user']['specialty'] == "CH") {
                        $c = "`6";
                        }
                        if ($session['user']['specialty'] == "CM") {
                        $c = "`6";
                        }
                        if ($session['user']['specialty'] == "RY") {
                        $c = "`^";
                        }
                        if ($session['user']['specialty'] == "EL") {
                        $c = "`^";
                        }
                        if ($session['user']['specialty'] == "SW") {
                        $c = "`^";
                        }
                        if ($session['user']['specialty'] == "TS") {
                        $c = "`^";
                        }
                        if ($session['user']['specialty'] == "SE") {
                        $c = "`%";
                        }
                        if ($session['user']['specialty'] == "MP") {
                        $c = "`%";
                        }
                        if ($session['user']['specialty'] == "CL") {
                        $c = "`L";
                        }
                        if ($session['user']['specialty'] == "NM") {
                        $c = "`L";
                        }
                        if ($session['user']['specialty'] == "PL") {
                        $c = "`#";
                        }
                        if ($session['user']['specialty'] == "AW-EL") {
                        $c = "`#";
                        }
                        if ($session['user']['specialty'] == "TA") {
                        $c = "`7";
                        }
                        if ($session['user']['specialty'] == "VN") {
                        $c = "`7";
                        }
                        if ($session['user']['specialty'] == "LP") {
                        $c = "`7";
                        }
                        if ($session['user']['specialty'] == "WK") {
                        $c = "`&";
                        }
                        if ($session['user']['specialty'] == "AW-WM") {
                        $c = "`&";
                        }
                        if ($session['user']['specialty'] == "NI"){
                        $c = "`3";
                        }
                        if ($session['user']['specialty'] == "BK"){
                        $c = "`)";
                        }
                        if ($session['user']['specialty'] == "AW-BS"){
                        $c = "`Q";
                        }
                        //$c = $colors[$session['user']['specialty']];
			//$c = $color[$session['user']['specialty']];
				if (!$c) {
					$c = "`7";
					} else{}
				for($i=1;$i<=$spcgain;$i++)
					{
					increment_specialty($c);
					}
			break;
				
			case "guildguy":
			legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
			legacy_blocknav("runmodule.php?module=forestguild&op=attk");
			legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
			legacy_blocknav("runmodule.php?module=forestguild&op=life");
			legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
			legacy_blocknav("runmodule.php?module=forestguild&op=favr");
			legacy_blocknav("runmodule.php?module=forestguild&op=deth");
			legacy_blocknav("runmodule.php?module=forestguild&op=energ");
			legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
			legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
			legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
			legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
			legacy_blocknav("runmodule.php?module=forestguild&op=valr");
			legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
			legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
			legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
			legacy_blocknav("runmodule.php?module=forestguild&op=guildguy");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
			legacy_blocknav("forest.php");
			legacy_addnav(" Fight ");
			legacy_addnav("`QFight $mstrname","runmodule.php?module=forestguild&op=fight");
			legacy_set_module_pref("mstftdy",1);
			page_header("Guildmistress Fight");
			output("`c`b`tGuildmistress Fight`b`c`0");
			$battle = false;
			$plyrname = get_player_basename();
			legacy_increment_module_pref("mstftdk",1);
			legacy_rawoutput("<big>");
			output("`n`t You enter the `iDojo`i at The `GForest `tGuild, intent on proving your abilities.`n");
			output("%s `tlooks you over, appraising you, then nods and then bows to you.`n`n",$mstrname);
			output("She rises to the balls of her feet, and gestures at you with her `%K`^ujitai `%K`^atana`t.`n");
			output("\"So, then, %s, `tyou seek to prove your mettle??\"",$plyrname);
			output("`n");
			output("%s `tissues her challenge: `i`@Draw your weapon, student!`t`n",$mstrname);
			legacy_rawoutput("</big>");
			$badguy = array(
				"creaturename"=>"$mstrname",
				"creatureweapon"=>legacy_translate_inline("Superior Skills"),
				"creaturelevel"=>legacy_num($session['user']['level'])+1,
				"creatureattack"=>round(legacy_num($session['user']['attack'])*1.7),
				"creaturedefense"=>round(legacy_num($session['user']['defense'])*1.65),
				"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*1.8), 
				"type"=>"train",
				);
			$session['user']['badguy']=createstring($badguy);
			$op = "fight";  
			break;
			
			case "fight":
			legacy_blocknav("runmodule.php?module=forestguild&op=chrm");
			legacy_blocknav("runmodule.php?module=forestguild&op=attk");
			legacy_blocknav("runmodule.php?module=forestguild&op=dfend");
			legacy_blocknav("runmodule.php?module=forestguild&op=life");
			legacy_blocknav("runmodule.php?module=forestguild&op=expnc");
			legacy_blocknav("runmodule.php?module=forestguild&op=favr");
			legacy_blocknav("runmodule.php?module=forestguild&op=deth");
			legacy_blocknav("runmodule.php?module=forestguild&op=energ");
			legacy_blocknav("runmodule.php?module=forestguild&op=wealth");
			legacy_blocknav("runmodule.php?module=forestguild&op=sparkly");
			legacy_blocknav("runmodule.php?module=forestguild&op=pkgld");
			legacy_blocknav("runmodule.php?module=forestguild&op=trvl");
			legacy_blocknav("runmodule.php?module=forestguild&op=valr");
			legacy_blocknav("runmodule.php?module=forestguild&op=alngld");
			legacy_blocknav("runmodule.php?module=forestguild&op=spcgld");
			legacy_blocknav("runmodule.php?module=forestguild&op=boon");	
			legacy_blocknav("runmodule.php?module=forestguild&op=guildguy");
			legacy_blocknav("runmodule.php?module=forestguild&op=guildmistress");;
			legacy_blocknav("forest.php");
			$battle = true;	
			$fight = true;	
				switch (e_rand(1,5)){					
									
				case 1:
				legacy_rawoutput("<big>");
				output("`c`i`@Is that your best?!`i`c");
				legacy_rawoutput("</big>");
				break;
				
				case 2:
				legacy_rawoutput("<big>");
				output("`c`i`@You can not defeat me!`i`c");
				legacy_rawoutput("</big>");
				break;
				
				case 3:
				legacy_rawoutput("<big>");
				output("`c`i`@You are clumsy...Guard yourself!`i`c");
				legacy_rawoutput("</big>");
				break;
				
				case 4:
				legacy_rawoutput("<big>");
				output("`c`i`@May thy blade chip and shatter!`i`c");
				legacy_rawoutput("</big>");
				break;
				
				case 5:
				legacy_rawoutput("<big>");
				output("`c`i`@You better pack a lunch...it will take you all day to beat me!`i`c");
				legacy_rawoutput("</big>");
				break;
					}	
				if ($battle){
					page_header("Guildmistress Fight");
					include("battle.php");
				if ($victory) {
					if ($session['user']['hitpoints'] < 1) {
					$session['user']['alive'] = true;
					$session['user']['hitpoints'] = 2;
					output("`LYou suspect that `^S`Gabriana`L pulled it at the last second, and allowed you a victory here.  A VERY worthy opponent!!");
					}else{}
					$op2 = "leave";	
					httpset('op2',$op2);
						switch ($op2) {
							
						case "leave":
						legacy_addnav(" Victory! ");
						legacy_addnav("`QCollect Reward","runmodule.php?module=forestguild&op=guildvictory");
						break;
						}
					} elseif ($defeat) {	
						$session['user']['alive'] = true;
						$session['user']['hitpoints'] = 1;
						legacy_addnav(" Defeat! ");
						legacy_addnav("`QConclude Battle","runmodule.php?module=forestguild&op=guilddefeat");
						} else {
							require_once("lib/fightnav.php");
							fightnav(true, false,"runmodule.php?module=forestguild&op=fight");
							}
					}
			}	
page_footer();
}
?>