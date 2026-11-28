<?php
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	$id = httpget('id');
	$ap = httpget('ap');
	page_header("The Doppleganger");
if ($op=="enter"){
	require_once("modules/doppleganger/doppleganger_enter.php");
	doppleganger_enter();
}
if ($op=="choose"){
	require_once("modules/doppleganger/doppleganger_choose.php");
	doppleganger_choose();
}
if ($op=="decline"){
	output("`c`b`@The Doppleganger`b`c`n");
	output("`#'It is within your rights to decline a battle cry. I understand.'");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['approve'.$op2]=4;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("News","news.php");
	villagenav();
}
if ($op=="fwin"){
	require_once("modules/doppleganger/doppleganger_fwin.php");
	doppleganger_fwin();
}
if ($op=="changewin"){
	output("`c`b`@The Doppleganger`b`c`n");
	output("`#'On your next day you will be able to choose a new phrase.'");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['approve'.$op2]=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$session['user']['specialinc']="";
	legacy_addnav("To the Forest","forest.php");

}
if ($op=="exit"){
	$session['user']['specialinc']="";
	redirect("forest.php");
}
if ($op=="super1"){
	require_once("modules/doppleganger/doppleganger_super1.php");
	doppleganger_super1();
}
if ($op=="attack") {
	if ($id==0){
		$name=legacy_get_module_setting("name");
		$weapon=legacy_get_module_setting("weapon");
	}else{
		$allprefs=unserialize(legacy_get_module_pref('allprefs','doppleganger',$id));
		$name=$allprefs['name'];
		$weapon=$allprefs['weapon'];
	}
	$level=legacy_num($session['user']['level'])+1;
	if ($level>15) $targetlevel=15;
	$hitpoints=$session['user']['maxhitpoints'];
	$badguy = array(
		"creaturename"=>$name,
		"creatureweapon"=>$weapon,
		"creaturelevel"=>$level,
		"creatureattack"=>legacy_num($session['user']['attack'])*legacy_num(legacy_get_module_setting("dgatt")),
		"creaturedefense"=>legacy_num($session['user']['defense'])*legacy_num(legacy_get_module_setting("dgdef")),
		"creaturehealth"=>round(legacy_num($hitpoints)*legacy_num(legacy_get_module_setting("dghp"))),
		"diddamage"=>0
	);
	$session['user']['badguy']=createstring($badguy);
	$op="fight";
}
if ($op=="fight") {
	$battle=true;
	legacy_blocknav("runmodule.php?module=doppleganger&op=fight&auto=ten");
	legacy_blocknav("runmodule.php?module=doppleganger&op=fight&auto=full");
	$speak=e_rand(1,3);
	legacy_rawoutput("<big>");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$id=$allprefs['dgid'];
	$allprefsd=unserialize(legacy_get_module_pref('allprefs','doppleganger',$id));
	if ($speak==1 && $allprefsd['approve1']==1) output("`c`@The Doppleganger cries out `b'%s`@'`c`b`n",$allprefsd['phrase1']);
	if ($speak==2 && $allprefsd['approve2']==1) output("`c`@The Doppleganger gives a battle cry: `b'%s`@'`c`b`n",$allprefsd['phrase2']);
	if ($speak==3 && $allprefsd['approve3']==1) output("`c`@The Doppleganger attacks and yells `b'%s`@'`c`b`n",$allprefsd['phrase3']);
	legacy_rawoutput("</big>");
}
if ($battle){       
	include("battle.php");
	if ($victory){
	        if ($session['user']['hitpoints'] < 1) {
                $session['user']['alive'] = true;
		$session['user']['hitpoints'] = 1;
		output("You almost lost...somehow, you manage to hang in there!!");
                } else {}
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$sex=$allprefs['dgsex'];
		$name=$allprefs['dgname'];
		legacy_addnews("%s `@defeated %s`@ in the forest... or was it something else?",$session['user']['name'],$name);
		output("`n`@Before you are able to strike your final blow, the Doppleganger raises %s hand.",legacy_translate_inline($sex?"her":"his"));
		if ($allprefs['dgid']!=$session['user']['acctid'] && legacy_get_module_setting("dopyom")==1 && legacy_get_module_pref("user_stat","doppleganger",$allprefs['dgid'])==1){
			require_once("lib/systemmail.php");
			$subj = sprintf("`@%s `@Doppleganger Defeat",$name);
			$body = sprintf("`#I am writing to inform you that I have been defeated by `^%s`# while fighting in your guise. Perhaps your name does not inspire the fear I thought it would.`n`nSigned,`n`nThe Doppleganger",$session['user']['name']);
			systemmail($allprefs['dgid'],$subj,$body);
		}
		legacy_addnav("Continue","runmodule.php?module=doppleganger&op=fwin");
	}elseif($defeat){
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$name=$allprefs['dgname'];
		if ($allprefs['dgid']!=$session['user']['acctid'] && legacy_get_module_setting("dopyom")==1 && legacy_get_module_pref("user_stat","doppleganger",$allprefs['dgid'])==1){
			require_once("lib/systemmail.php");
			$subj = sprintf("`@%s `@Doppleganger Success",$name);
			$body = sprintf("`#I am writing to inform you that I have defeated `^%s`# while fighting in your guise.  Your name has been glorified once again.  Gloating may be in order.`n`nSigned,`n`nThe Doppleganger",$session['user']['name']);
			systemmail($allprefs['dgid'],$subj,$body);
		}
		require_once("lib/taunt.php");
		$taunt = select_taunt_array();
		$session['user']['gold']=0;
		$exploss = round(legacy_num($session['user']['experience'])*legacy_num(legacy_get_module_setting("perexpl"))/100);
		$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($exploss);
		$rand=e_rand(1,2);
		$session['user']['specialinc']="";
		output("`b`4You lose `#%s experience`4.`b`n`n",$exploss);
		output("`^The Doppleganger takes all of your gold.`n`n");
		output("`#'You fought bravely, but");
		if (($rand==1 && legacy_get_module_setting("death")==2) || legacy_get_module_setting("death")==1){
			output("it's time for you to sleep a deep sleep.'");
			legacy_addnews("%s `@was killed by %s`@... or was it something else?`n%s",$session['user']['name'],$name,$taunt);
			legacy_addnav("Daily news","news.php");
			$session['user']['alive'] = false;
			$session['user']['hitpoints'] = 0;
		}else{
			output("you were not strong enough to win this battle.  This victory is mine, but I will let you learn from the lessons I have taught you.'");
			legacy_addnews("%s `@was defeated in battle by %s`@... or was it something else?`n%s",$session['user']['name'],$name,$taunt);		
			$session['user']['hitpoints'] = 1;
			legacy_addnav("Return to the Forest","forest.php");
		}
	}else{
		require_once("lib/fightnav.php");
		fightnav(true,false,"runmodule.php?module=doppleganger");
	}
}
page_footer();
?>