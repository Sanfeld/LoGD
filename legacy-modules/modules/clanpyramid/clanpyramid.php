<?php
global $session;
page_header("Forbidden Pyramid");
$op=httpget('op');
$u=&$session['user'];
$which=httpget('p');
$clanid=$u['clanid'];
$userid=$u['acctid'];
$square=legacy_get_module_pref("square");
///output($square);
$owned1=legacy_get_module_setting("owned1");
$owned2=legacy_get_module_setting("owned2");
$owned3=legacy_get_module_setting("owned3");
//time settings, if they're killed.
$time=date("Y-m-d H:i:s",strtotime("-600 seconds"));
$timeold = legacy_get_module_pref("time","clanpyramid",$userid);
if ($timeold>$time && $op<>"enter"){
	output("You have been killed.  This has cost you 1 clan point for your clan`n");
	$cw=legacy_num(legacy_get_module_objpref("clans",$clanid,"clanwins","clanpyramid"))-1;
	if ($cw<=0){
		$cw=0;
	}
	legacy_set_module_objpref("clans",$clanid,"clanwins",$cw,"clanpyramid");
	villagenav();
}else{
	if ($square==900){
		clanpyramid_take();
	}/*elseif($square==0){
		output("You have been killed and must now leave the pyramid");
		villagenav;
		page_footer();
	}*/
	legacy_clear_module_pref("time");
	if ($square<0){
		hidden_passage();
	}
	if ($op=="enter"){
	page_header("The Entrance");
	legacy_clear_module_pref("time");
	legacy_clear_module_pref("defender");
	if ($clanid==0){
		output("Sorry, you must be a member of a clan to explore the Pyramid");
		output_notl("`n");
	}else{
		output("You duck through the entrance to the Forbidden Pyramid, only to find there also appears to be two smaller pyramids, alongside it.  Some strange inscriptions appear next to the entrance.");//, which of the three will you end up in?");
		output_notl("`n`n");
		output("You see two entrances, one to your left, and one to your right.. The choice is yours.");
		output_notl("`n`n`c");
		output("`2Beware Ye Who Enters here,`n`nOnly those who know no fear,");
		output_notl("`n`n");
		output("May tread this hallowed ground,");
		output_notl("`n`n");
		output("Bravery and Courage we will reward,");
		output_notl("`n`n");
		output("Dangers soon to unfold,");
		output_notl("`n`n");
		output("Hidden within these walls.");
		output_notl("`n`n`n`n");
		output("Do ye Enter, or do ye Leave?");
		output_notl("`n`n");
		output("The choice be yours,");
		output_notl("`n`n");
		output("To earn reknown, or flee in fear,");
		output_notl("`n`n");
		output("Those who flee,");
		output_notl("`n`n");
		output("Cannot return,");
		output_notl("`n`n");
		output("Until another time decreed");
		output_notl("`c");
		switch (e_rand(1,3)){
			case 1:
			legacy_addnav("Tzeltalchs Pyramid","runmodule.php?module=clanpyramid&op=one");
			legacy_addnav("Chexralmins Pyramid","runmodule.php?module=clanpyramid&op=two");
			break;
			case 2:
			legacy_addnav("Tzeltalchs Pyramid","runmodule.php?module=clanpyramid&op=one");
			legacy_addnav("Prazlynx Pyramid","runmodule.php?module=clanpyramid&op=three");
			break;
			case 3:
			legacy_addnav("Chexralmins Pyramid","runmodule.php?module=clanpyramid&op=two");
			legacy_addnav("Prazlynx Pyramid","runmodule.php?module=clanpyramid&op=three");
			break;
		}
	}
	villagenav();
	page_footer();
}
if ($op=="one"){
	page_header("Pyramid Tzeltalchs");
	output("Pulling back the vine enshrouded cover stone to the pyramids entrance, you step inside, it takes your eye's a moment to adjust to the dim interior.  You realise in this gloom you can only see a few paces in front and behind you, you wish you had some form of illumination, but it appears this is not to be.");
	output_notl("`n`n");
	if ($owned1==$clanid){
		output("You may enter and defend");
		legacy_addnav("Enter Pyramid","runmodule.php?module=clanpyramid&op=defend&p=1");
	}elseif ($owned1<>$clanid){
		output("You have two choices, explore or leave.");
		legacy_addnav("What Will You Do?");
		legacy_addnav("Explore","runmodule.php?module=clanpyramid&op=move&move=entry1&p=1");
	}
	legacy_set_module_pref("square",901);
	if (legacy_get_module_pref("user_see")==1){
		output_notl("`n`n");
		legacy_rawoutput("<IMG SRC=\"modules/clanpyramid/images/Map_pyramid1.gif\"><BR>\n");
	}
	legacy_addnav("Warriors in Pyramid","runmodule.php?module=clanpyramid&op=listwarriors&p=1");
	villagenav();
	page_footer();
}
if ($op=="listwarriors"){
	clanpyramid_warriorslist();
	if ($square==901){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=one");
	}elseif ($square==222){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=move&move=return&wall=222&p=1");
	}elseif($square==1300){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=two");
	}elseif($square==1095){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=move&move=return&wall=1095&p=2");
	}elseif($square==2157){
		legacy_addnav("Back To Pyramid","runmodule.php?module=clanpyramid&op=move&move=return&wall=2157&p=3");
	}elseif($square=="P3"){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=move&move=entry&p=3");
	}elseif($square=="3001"){
		legacy_addnav("Back to Pyramid","runmodule.php?module=clanpyramid&op=three&p=3");
	}
}
if ($op=="two"){
	legacy_set_module_pref("square",1300);
	if ($owned2==$clanid){
		output("You may enter and defend");
		legacy_addnav("Enter Pyramid","runmodule.php?module=clanpyramid&op=defend&p=2");
	}elseif ($owned2<>$clanid){
		output("Stepping through the gateway, you are confronted with a set of 4 passageways, 2 of which are blocked.	Which entry will you choose?");
		legacy_addnav("What Will You Do?");
		$rand=(e_rand(1,6));
		switch ($rand){
			case 1:
			legacy_addnav("Passage 1","runmodule.php?module=clanpyramid&op=move&move=passage1&p=2");
			legacy_addnav("Passage 2","runmodule.php?module=clanpyramid&op=move&move=passage2&p=2");
			break;
			case 2:
			legacy_addnav("Passage 3","runmodule.php?module=clanpyramid&op=move&move=passage3&p=2");
			legacy_addnav("Passage 4","runmodule.php?module=clanpyramid&op=move&move=passage4&p=2");
			break;
			case 3:
			legacy_addnav("Passage 1","runmodule.php?module=clanpyramid&op=move&move=passage1&p=2");
			legacy_addnav("Passage 3","runmodule.php?module=clanpyramid&op=move&move=passage3&p=2");
			break;
			case 4:
			legacy_addnav("Passage 2","runmodule.php?module=clanpyramid&op=move&move=passage2&p=2");
			legacy_addnav("Passage 4","runmodule.php?module=clanpyramid&op=move&move=passage4&p=2");
			break;
			case 5:
			legacy_addnav("Passage 2","runmodule.php?module=clanpyramid&op=move&move=passage2&p=2");
			legacy_addnav("Passage 3","runmodule.php?module=clanpyramid&op=move&move=passage3&p=2");
			break;
			case 6:
			legacy_addnav("Passage 1","runmodule.php?module=clanpyramid&op=move&move=passage1&p=2");
			legacy_addnav("Passage 4","runmodule.php?module=clanpyramid&op=move&move=passage4&p=2");
			break;
		}
	}
	legacy_addnav("Warriors List","runmodule.php?module=clanpyramid&op=listwarriors&p=2");
	villagenav();
}
if ($op=="three"){
	if ($owned3==$clanid){
		output("You may enter and defend");
		legacy_addnav("Enter Pyramid","runmodule.php?module=clanpyramid&op=defend&p=3");
		legacy_set_module_pref("square","3001");
		legacy_addnav("Warriors List","runmodule.php?module=clanpyramid&op=listwarriors&p=3");
	}elseif ($owned3<>$clanid){
		output("You enter a shadowy realm, a dappled light, causes the shadows to dance, giving them a ghostly lifelike appearance, you shiver slightly and unsheathing your weapon continue on towards the entrance you can see in the distance.");
		output_notl("`n`n");
		output("Following a heavily overgrown pathway, you are suddenly confronted with a group of temple guards......");
		output_notl("`n`n");
		output("Before you have time to wonder what they are doing this far from the Pyramid itself, they are upon you");
		legacy_addnav("What Will You Do?");
		legacy_set_module_pref("square","3000");
		legacy_addnav("Fight","runmodule.php?module=clanpyramid&op=attack&f=1&p=3");
	}
	villagenav();
}
if ($op=="defend"){
	require_once("modules/clanpyramid/defend_func.php");
}
if ($op=="move"){
	if ($which==1){
		require_once("modules/clanpyramid/move_func.php");
	}elseif($which==2){
		require_once("modules/clanpyramid/move2_func.php");
	}elseif($which==3){
		require_once("modules/clanpyramid/move3_func.php");
	}
}
if ($op=="wall"){
	if ($which==1){
		require_once("modules/clanpyramid/walls_func.php");
		walls_hit();
	}elseif($which==2){
		require_once("modules/clanpyramid/walls2_func.php");
		walls2_hit();
	}elseif($which==3){
		require_once("modules/clanpyramid/walls3_func.php");
		walls3_hit();
	}
}
if ($op=="transport"){
	require_once("modules/clanpyramid/pyramid3.php");
	pyramid3_transport();
}
if ($op=="warriors"){
	$p=httpget('p');
	warriors_list($p);
}
if ($op=="warriorattack"){
	$p=httpget('p');
	warrior_attack($p);
}
if ($op=="giveup"){
	page_header("Leave the Pyramid");
	output("You have chosen to leave, you will not be able to return to any pyramid for 10 minutes");
	legacy_addnav("Leave","village.php?");
	$timenow = date("Y-m-d H:i:s");
	legacy_set_module_pref("time",$timenow);
	page_footer();
}
if ($op=="attack"){
	$fightnum=httpget('f');
	$wall=httpget('wall');
	$p=httpget('p');
	if (is_module_active("clanwarvault")){
		$clanatk = legacy_get_module_objpref("clans", $clanid, "att","clanwarvault");
		$clandef = legacy_get_module_objpref("clans", $clanid, "def","clanwarvault");
	}else{
		$clanatk = 500;
		$clandef = 500;
	}
	if ($fightnum==1){
		$level = legacy_num($u['level'])+1;
		$dk = round(legacy_num($u['dragonkills'])*.1);
		$minion=legacy_num($clanatk)*0.1;
		$badguy = array(
			"creaturename"=>"`tAngry `eTemple `tGuards",
			"creaturelevel"=>$level,
			"creatureweapon"=>"`TStaffs and `ERods",
			"creatureattack"=>round($u['attack']),
			"creaturedefense"=>round($u['defense'])-1,
			"creaturehealth"=>round(legacy_num($u['maxhitpoints'])*1.65),
			"diddamage"=>0,
			"type"=>"Guards");
			apply_buff('clanstrength', array(
			"startmsg"=>"`^Your clans strength comes to your aid!`n",
			"name"=>"`4Clan Attack",
			"rounds"=>20,
			"wearoff"=>"The Strength Fades.",
			"minioncount"=>$minion,
			"minbadguydamage"=>0,
			"maxbadguydamage"=>$clanatk,
			"effectmsg"=>"`RThe Strength of Your Clan empowers you. You inflict {damage} damage",
			"effectnodmgmsg"=>"`VYour attack is blocked.",
			"effectfailmsg"=>"`RYou grow weary.",
			));
		$u['badguy']=createstring($badguy);
	}elseif ($fightnum==2){
		$level = legacy_num($u['level'])+1;
		$dk = round(legacy_num($u['dragonkills'])*.1);
		if ($dk==0){
			$dk=1;
		}
		$minion=legacy_num($clanatk)*0.1;
		$rand = e_rand(1,4);
		switch ($rand){
			case 1:
			$creaturename = "`!Anubis`0";
			$creatureweapon = "`1Deaths Glare`0";
			break;
			case 2:
			$creaturename = "`RAm-Heh`0";
			$creatureweapon="`4Lake of Fire`0";
			break;
			case 3:
			$creaturename = "`vDenwen`0";
			$creatureweapon = "`4Fiery Destruction`0";
			break;
			case 4:
			$creaturename = "`)Kek and Kauket`0";
			$creatureweapon="`)Cloak of Darkness`0";
			 break;
		}
		$badguy = array(
		"creaturename"=>$creaturename,
		"creaturelevel"=>$level,
		"creatureweapon"=>$creatureweapon,
		"creatureattack"=>round($u['attack']),
		"creaturedefense"=>round($u['defense'])-1,
		"creaturehealth"=>round(legacy_num($u['maxhitpoints'])*2),
		"diddamage"=>0,
		"type"=>"Level Guardian");
		apply_buff('clanstrength', array(
		"startmsg"=>"`^Your clans strength comes to your aid!`n",
		"name"=>"`4Clan Attack",
		"rounds"=>20,
		"wearoff"=>"The Strength Fades.",
		"minioncount"=>$minion,
		"minbadguydamage"=>0,
		"maxbadguydamage"=>$clanatk,
		"effectmsg"=>"`RThe Strength of Your Clan empowers you. You inflict {damage} damage",
		"effectnodmgmsg"=>"`jYour attack is blocked.",
		"effectfailmsg"=>"`RYou grow weary.",
		));
		$u['badguy']=createstring($badguy);
	}elseif ($fightnum==3){
		$level = legacy_num($u['level'])+3;
		$dk = round(legacy_num($u['dragonkills'])*.1);
		$minion=legacy_num($clanatk)*0.1;
		$badguy = array(
			"creaturename"=>"`$ Nehebkau",
			"creaturelevel"=>$level,
			"creatureweapon"=>"`TStaffs and `ERods",
			"creatureattack"=>round($u['attack']),
			"creaturedefense"=>round($u['defense'])-1,
			"creaturehealth"=>round(legacy_num($u['maxhitpoints'])*2.5),
			"diddamage"=>0,
			"type"=>"Throne Guardian");
			apply_buff('clanstrength', array(
			"startmsg"=>"`^Your clans strength comes to your aid!`n",
			"name"=>"`4Clan Attack",
			"rounds"=>20,
			"wearoff"=>"The Strength Fades.",
			"minioncount"=>$minion,
			"minbadguydamage"=>0,
			"maxbadguydamage"=>$clanatk,
			"effectmsg"=>"`RThe Strength of Your Clan empowers you. You inflict {damage} damage",
			"effectnodmgmsg"=>"`jYour attack is blocked.",
			"effectfailmsg"=>"`RYou grow weary.",
			));
		$u['badguy']=createstring($badguy);
	}
	$op="fight";
        httpset("op", "fight");
	if ($wall==""){
		$wall=legacy_get_module_pref("square");
	}
	$store['p']=$p;
	$store['w']=$wall;
	$store['f']=$fightnum;
	$u['specialmisc']=serialize($store);
}
if ($op=="fight"){ $battle=true; }
	if ($battle){
		$store = unserialize($u['specialmisc']);
		$p=$store['p'];
		$wall=$store['w'];
		$fightnum=$store['f'];
		include("battle.php");
		if ($victory){
			if ($session['user']['hitpoints'] <= 0) {
				output("`n`n`^Your staunch your own wounds with a small bit of cloth, stopping your bloodloss before you are completely dead.");
				$session['user']['hitpoints'] = 1;
			}
			//output("`bFightnum: $fightnum wall: $wall pyramid: $p`b");
			if ($fightnum==1){
				output_notl("`n");
				output("`^You're surrounded by the dead bodies of many Guards.");
				$expbonus=legacy_num($u['dragonkills'])*4;
				$expgain =(legacy_num($u['level'])*e_rand(18,26)+legacy_num($expbonus));
				$u['experience']= legacy_num($u['experience']) + legacy_num($expgain);
				output("`@You gain `#%s experience`@.",$expgain);
				output_notl("`n`n");
				output("You continue on further down the path, knowing you shall reach the Pyramid soon.  Also knowing, you have reached the point of no return, after this there is no turning back.");
				legacy_addnav("Continue On");
				legacy_set_module_pref("square","P3");
				legacy_addnav("Pyramid Entrance","runmodule.php?module=clanpyramid&op=move&move=entry&p=3");
				legacy_addnav("Warriors List","runmodule.php?module=clanpyramid&op=listwarriors&p=3");
				villagenav();
			}elseif ($fightnum==2){
				output_notl("`n");
				output("The Guardian Falls at your feet, stepping swiftly over the body you move on");
				legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=return&wall=$wall&p=$p");
				$expbonus=legacy_num($u['dragonkills'])*4;
				$expgain =(legacy_num($u['level'])*e_rand(18,26)+legacy_num($expbonus));
				$u['experience']= legacy_num($u['experience']) + legacy_num($expgain);
			}elseif ($fightnum==3){
				output_notl("`n");
				output("The Great God Nehebkau falls at your feet.");
				legacy_addnav("Continue","runmodule.php?module=clanpyramid&op=move&move=thronec&p=$p");
				$expbonus=legacy_num($u['dragonkills'])*4;
				$expgain =(legacy_num($u['level'])*e_rand(18,26)+legacy_num($expbonus));
				$u['experience']= legacy_num($u['experience']) + legacy_num($expgain);
			}
			output("`@You gain `#%s experience`@.",$expgain);
			output_notl("`n`n");
			strip_buff('clanstrength');
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=south");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=south");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=east");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=east");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=north");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=north");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=west");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=west");
			$u['specialmisc']="";
		}elseif($defeat){
			if ($fightnum==1){
				output("You can feel the guards pick your lifeless body up and toss you bodily back through the entranceway");
				$exploss = round(legacy_num($u['experience'])*.05);
		 		$u['experience']= legacy_num($u['experience']) - legacy_num($exploss);
				output("You have lost %s experience",$exploss);
				output("You start to come too a bit more, until your body hits the hard surface of the village square");
				legacy_addnews("`GThe body of %s `Gwas seen being thrown from a Pyramids Entrance.",$u['name']);
				$time = date("Y-m-d H:i:s");
			}elseif ($fightnum==2){
				$u['hitpoints'] = 1;
				output("You can feel the guardian throw you bodily back from the Pyramid");
				$exploss = round(legacy_num($u['experience'])*.05);
				$u['experience']= legacy_num($u['experience']) - legacy_num($exploss);
				output("You have lost %s experience",$exploss);
				output("You start to come too a bit more, until your body hits the hard surface of the village square");
				legacy_addnews("%s `Gwas thrown bodily from a Pyramid.",$u['name']);
			}elseif ($fightnum==3){
				$u['hitpoints'] = 1;
				output("You can feel the God Nehebkau throw you bodily out of the Pyramid");
				$exploss = round(legacy_num($u['experience'])*.05);
				$u['experience']= legacy_num($u['experience']) - legacy_num($exploss);
				output("You have lost %s experience",$exploss);
				output("You start to come too a bit more, until your body hits the hard surface of the village square");
				legacy_addnews("%s `Gwas hurled from a Pyramid by a God.",$u['name']);
			}
			$u['hitpoints']=1;
			$time = date("Y-m-d H:i:s");
			legacy_set_module_pref("time",$time);
			$u['specialmisc']="";
			villagenav();
			strip_buff('clanstrength');
		}else{
			$store = unserialize($u['specialmisc']);
			$p=$store['p'];
			$wall=$store['w'];
			$fightnum=$store['f'];
			require_once("lib/fightnav.php");
			
			//output("`bFightnum: $fightnum wall: $wall pyramid: $p`b");
			fightnav(true,false,"runmodule.php?module=clanpyramid");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=south");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=south");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=east");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=east");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=north");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=north");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=wall&hit=west");
			legacy_blocknav("runmodule.php?module=clanpyramid&op=move&move=west");
		}
	}
}
if (legacy_get_module_pref("user_see")==0){
	if ($which==1){
		output_notl("`n`n");
		legacy_rawoutput("<IMG SRC=\"modules/clanpyramid/images/Map_pyramid1.gif\"><BR>\n");
	}elseif ($which==2){
		map_pyramid2($squarenew);
	}elseif ($which==3){
		output_notl("`n`n");
		legacy_rawoutput("<IMG SRC=\"modules/clanpyramid/images/Map_pyramid3.gif\"><BR>\n");
	}
}
page_footer();
?>
