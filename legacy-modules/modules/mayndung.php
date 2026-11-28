<?php
function mayndung_getmoduleinfo(){
	$info = array(
		"name"=>"Maynerd's Dungeon",
		"version"=>"0.3",
		"author"=>"Alan Thomson",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/users/Atom/mayndung.txt",
		"vertxtloc"=>"http://dragonprime.net/users/Atom/",
	);
	return $info;
}

function mayndung_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function mayndung_uninstall(){
	return true;
}

function mayndung_dohook($hookname,$args){
	return $args;
}

function mayndung_runevent($type)
{
	global $session;
	// This event only shows up in the forest.
	$from = "forest.php?";
	$session['user']['specialinc'] = "";

	$op = httpget('op');
	if ($op == "" || $op == "search") {
	$session['user']['specialinc'] = "module:mayndung";
		output("`n`3While searching through the forest, you trip a wire - setting off a trap.");
		output("When you come to, you find yourself in a dark dungeon. A leather clad gimp capers in a corner while a dark figure warms a poker on a fire.`n`n");
		output("`3The figure turns and introduces himself as Dungeon Master Maynerd.");
		output("He welcomes you to his torture chamber and grins as he wheels up a tray of blades and pointy things.");
		output("He asks:`n`n");
		output("`3\"`7Now, will you lie still?. `3\"`n`n");

		legacy_addnav("Do you");
		legacy_addnav("Accept your fate?", $from . "op=1");
		legacy_addnav("Struggle?", $from . "op=2");
		legacy_addnav("Fight?", $from . "op=3");
		legacy_addnav("Lie back and enjoy it?", $from . "op=4");
		
		} if ($op == '1') {
		output("`7The weird dungeon dweller tortures you, but he allows you to live since you didn't fight him.`n"); 
		if ($session['user']['hitpoints'] >
					(legacy_num($session['user']['hitpoints'])*.1))
				$session['user']['hitpoints'] =
					round(legacy_num($session['user']['hitpoints'])*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;{
			output("Before you are freed, Maynerd gives you a potion.  You drink it up and ");
			switch(e_rand(1,10)){
				case 1:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .1;
				output("it restores 10% of your health.`n");
				break;
				case 2:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .2;
				output("it restores 20% of your health.`n");
				break;
				case 3:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .3;
				output("it restores 30% of your health.`n");
				break;
				case 4:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .4;
				output("it restores 40% of your health.`n");
				break;
				case 5:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .5;
				output("it restores 50% of your health.`n");
				break;
				case 6:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .6;
				output("it restores 60% of your health.`n");
				break;
				case 7:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .7;
				output("it restores 70% of your health.`n");
				break;
				case 8:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .8;
				output("it restores 80% of your health.`n");
				break;
				case 9:
				$session['user']['hitpoints'] = legacy_num($session['user']['maxhitpoints']) * .9;
				output("it restores 90% of your health.`n");
				break;
				case 10:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				output("it restores all of your health.`n");
				break;
			}
			$session['user']['hitpoints'] = round($session['user']['hitpoints']);
			}
			} if ($op == '2') {
			output("`7Your attempts to struggle simply annoy the strange figure and he doubles his efforts.`n`n"); 
			output("`%He steals your gold!`n");
			output("`%You lose most of your hitpoints!`n");
		if ($session['user']['hitpoints'] >
					(legacy_num($session['user']['hitpoints'])*.1))
				$session['user']['hitpoints'] =
					round(legacy_num($session['user']['hitpoints'])*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;
		$loot = $session['user']['gold'];
		$session['user']['gold'] = 0;
		$sql = "SELECT acctid,name,goldinbank,gold,login FROM ".db_prefix("accounts");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
			if ($row['goldinbank'] < 1 and $row['gold'] < 1){
				$num++;
			}
			}
			} {if ($op == '3') {
		output("`7You manage to free yourself to fight.`n");
		legacy_addnav("Fight!","forest.php?op=fight");
		}
		if ($op == "fight"){
		$battle=true;                               
	}
	if ($battle){
		include_once("battle.php");                              
		if ($victory){
			$wonfight++;
			legacy_set_module_pref('wonfight', $wonfight);
			output("You have beaten `^%s.",$badguy['creaturename']);
			if ($badguy['creaturename']=="`\$Redrick the Gimp`0") legacy_addnav("Continue","forest.php?op=fight2");
			if ($badguy['creaturename']=="`\$Dungeon Master Maynerd`0") legacy_addnav("Continue","forest.php?op=win");
			$badguy=array();
			$session['user']['badguy']="";
		}elseif ($defeat){
			output("As your escape attempt fails `^%s takes your gold.",$badguy['creaturename']);
			legacy_addnews("`% %s`5 has been beaten when ".($session['user']['sex']?"she":"he")." attempted to escape Maynerd's dungeon.",$session['user']['name']);
			$session['user']['hitpoints']=1;
			legacy_addnav("Continue","forest.php?op=lose");
		}else{
			require_once("lib/fightnav.php");
			fightnav(true,false);
		}
		$session['user']['specialinc']="";
	}
	
			if ($op == "fight1"){
		$badguy = array(        "creaturename"=>"`\$Redrick the Gimp`0"
                                ,"creaturelevel"=>1
                                ,"creatureweapon"=>"Wild salivating jerks"
                                ,"creatureattack"=>2
                                ,"creaturedefense"=>3
                                ,"creaturehealth"=>2
                                ,"creaturegold"=>0
                                ,"diddamage"=>0);

    $userlevel=$session['user']['level'];
    $userattack=e_rand(2,$session['user']['atack'])+6;
    $userhealth=e_rand(50,130)+legacy_num($session['user']['level']);
    $userdefense=e_rand(2,$session['user']['defense'])+6;
    $badguy['creaturelevel']= legacy_num($badguy['creaturelevel']) + legacy_num($userlevel);
    $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num($userattack);
    $badguy['creaturehealth']=$userhealth;
    $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num($userdefense);
    $badguy['creaturegold']=0;
    $session['user']['badguy']=createstring($badguy);
    $op="fight";
	}
	if ($op == "fight2"){
		$badguy = array(        "creaturename"=>"`\$Dungeon Master Maynerd`0"
                                ,"creaturelevel"=>2
                                ,"creatureweapon"=>"Heated metal rod"
                                ,"creatureattack"=>3
                                ,"creaturedefense"=>4
                                ,"creaturehealth"=>2
                                ,"creaturegold"=>0
                                ,"diddamage"=>0);

		$userlevel=$session['user']['level'];
    $userattack=e_rand(2,$session['user']['atack'])+8;
    $userhealth=e_rand(60,140)+legacy_num($session['user']['level']);
    $userdefense=e_rand(2,$session['user']['defense'])+8;
    $badguy['creaturelevel']= legacy_num($badguy['creaturelevel']) + legacy_num($userlevel);
    $badguy['creatureattack']= legacy_num($badguy['creatureattack']) + legacy_num($userattack);
    $badguy['creaturehealth']=$userhealth;
    $badguy['creaturedefense']= legacy_num($badguy['creaturedefense']) + legacy_num($userdefense);
    $badguy['creaturegold']=0;
    $session['user']['badguy']=createstring($badguy);
    $op="fight";
	}
	
	if ($op == "win"){
		output("You have defeated the weirdos!");
		legacy_addnews("The weird dungeon dwellers were defeated in the Forest by %s`7!",$session['user']['name']);
		output("You decide to leave before anything else occurs.");
		legacy_addnav("Continue","forest.php");
	}
	
	if ($op == "lose"){
		if ($session['user']['hitpoints'] < 1) $session['user']['hitpoints'] = 1;
		$loot = $session['user']['gold'];
		$session['user']['gold'] = 0;
		$sql = "SELECT acctid,name,goldinbank,gold,login FROM ".db_prefix("accounts");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
			if ($row['goldinbank'] < 1 and $row['gold'] < 1){
				$num++;
			}
			}
			}
			} if ($op == '4') {
		output("`3You settle in to enjoy a professional's work.");
		output("after an invigorating session, you are weak but happy. You arrange another meeting.`n`n");
		output("`%You lose a forest fight!`n");
			output("`%You lose most of your hitpoints!`n");
			if ($session['user']['turns']>0)
				$session['user']['turns']--;
			if ($session['user']['hitpoints'] >
					(legacy_num($session['user']['hitpoints'])*.1))
				$session['user']['hitpoints'] =
					round(legacy_num($session['user']['hitpoints'])*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;
		}
		
}
function mayndung_run(){
}
?>