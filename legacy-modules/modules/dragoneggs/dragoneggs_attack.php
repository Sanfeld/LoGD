<?php
function dragoneggs_attack(){
	global $session;
	$op = httpget("op");
	$op2 = httpget("op2");
	$op3 = httpget("op3");
	$monster=legacy_get_module_pref("monster");
	if ($monster==1){
		//Fire Hound
		$level=max(1,legacy_num($session['user']['level'])-1);
		$sql = "SELECT * FROM " . db_prefix("creatures") . " WHERE creaturelevel = $level AND forest=1 ORDER BY rand(".e_rand().") LIMIT 1";
		$result = db_query($sql);
		$badguy = db_fetch_assoc($result);
		$badguy = modulehook("buffbadguy", $badguy);
		$name=legacy_translate_inline("`4Fire Hound");
		$weapon=legacy_translate_inline("Blistering Bites");
		$attack=$badguy['creatureattack'];
		$defense=$badguy['creaturedefense'];
		$health=$badguy['creaturehealth'];
	}elseif ($monster==2){
		//Wraith
		$name=legacy_translate_inline("`&Wraith");
		$weapon=legacy_translate_inline("Soul Sucking Power");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])+1;
		$defense=legacy_num($session['user']['defense'])*1.1;
		$health=round(legacy_num($session['user']['maxhitpoints'])*.92);
	}elseif ($monster==3){
		//Rat
		$name=legacy_translate_inline("`qRat");
		$weapon=legacy_translate_inline("Rabid Fangs");
		$level=max(1,legacy_num($session['user']['level'])-1);
		$attack=legacy_num($session['user']['attack'])*.9;
		$defense=legacy_num($session['user']['defense'])*.9;
		$health=round(legacy_num($session['user']['maxhitpoints'])*.9);
	}elseif ($monster==4){
		//Heat Vampire
		$name=legacy_translate_inline("`QHeat Vampire");
		$weapon=legacy_translate_inline("Blood Rage");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])*1.2;
		$defense=legacy_num($session['user']['defense'])*1.3;
		$health=round(legacy_num($session['user']['maxhitpoints'])*1.04);
	}elseif ($monster==5){
		//Rhthithc
		$name=legacy_translate_inline("`\$Rhthithc");
		$weapon=legacy_translate_inline("Biting Mandibles");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])*1.3;
		$defense=legacy_num($session['user']['defense'])*1.2;
		$health=round(legacy_num($session['user']['maxhitpoints'])*1.1);
	}elseif ($monster==6){
		//Zombie
		$name=legacy_translate_inline("`\$Zombie");
		$weapon=legacy_translate_inline("Undead Fingernails");
		$level=max(1,legacy_num($session['user']['level'])-1);
		$attack=legacy_num($session['user']['attack'])*1.5;
		$defense=legacy_num($session['user']['defense'])*.9;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(90,110)/100);
	}elseif ($monster==7){
		//Green Slime
		$name=legacy_translate_inline("`@Green Slime");
		$weapon=legacy_translate_inline("`@Green Sliminess");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])*1.3;
		$defense=legacy_num($session['user']['defense'])*1.4;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(90,110)/100);
	}elseif ($monster==8){
		//Lumberjack
		$name=legacy_translate_inline("`\$Burly Lumberjack");
		$weapon=legacy_translate_inline("Razor Sharp Axe");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])*1.2;
		$defense=legacy_num($session['user']['defense'])*1.2;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(115,120)/100);
	}elseif ($monster==9){
		//Rat Thing
		$name=legacy_translate_inline("`\$Rat-Thing");
		$weapon=legacy_translate_inline("Dripping Fangs");
		$level=legacy_num($session['user']['level'])+2;
		$attack=legacy_num($session['user']['attack'])+2;
		$defense=legacy_num($session['user']['defense'])+2;
		$health=round(legacy_num($session['user']['maxhitpoints'])*.5);
	}elseif ($monster==10){
		//Gastropian
		$name=legacy_translate_inline("`\$Gastropian");
		$weapon=legacy_translate_inline("Stomach Acid");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])*1.2;
		$defense=$session['user']['defense'];
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(80,120)/100);
	}elseif ($monster==11){
		//Stalagaryth
		$level=legacy_num($session['user']['level'])+1;
		$sql = "SELECT * FROM " . db_prefix("creatures") . " WHERE creaturelevel = $level AND forest=1 ORDER BY rand(".e_rand().") LIMIT 1";
		$result = db_query($sql);
		$badguy = db_fetch_assoc($result);
		$badguy = modulehook("buffbadguy", $badguy);
		$name=legacy_translate_inline("Stalagaryth");
		$weapon=legacy_translate_inline("Rock-like fists");
		$attack=$badguy['creatureattack'];
		$defense=$badguy['creaturedefense'];
		$health=$badguy['creaturehealth'];
	}elseif ($monster==12){
		//Swamgrythph
		$level=legacy_num($session['user']['level'])+1;
		$name=legacy_translate_inline("`\$Swamgrythph");
		$weapon=legacy_translate_inline("Seaweed");
		$attack==max(1,legacy_num($session['user']['attack'])-3);
		$defense=max(1,legacy_num($session['user']['defense'])-3);
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(130,180)/100);
	}elseif ($monster==13){
		//Sheldon Boy
		$level=legacy_num($session['user']['level'])+1;
		$name=legacy_translate_inline("`QSheldon Boy");
		$weapon=legacy_translate_inline("Sheldon Sword");
		$level=$session['user']['level'];
		$attack=legacy_num($session['user']['attack'])+3;
		$defense=legacy_num($session['user']['defense'])+3;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(100,150)/100);
	}elseif ($monster==14){
		//Blupe
		$name=legacy_translate_inline("`!Blupe");
		$weapon=legacy_translate_inline("Suffocating bluping");
		$level=legacy_num($session['user']['level'])+1;
		$attack=$session['user']['attack'];
		$defense=$session['user']['defense'];
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(90,110)/100);
	}elseif ($monster==15){
		//Book Gorilla-Man
		$name=legacy_translate_inline("Book Gorilla-Man");
		$weapon=legacy_translate_inline("Books From the Shelves");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])+3;
		$defense=max(1,legacy_num($session['user']['defense'])-1);
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(90,110)/100);
	}elseif ($monster==16){
		//Dragon Sympathist
		$level=legacy_num($session['user']['level'])+1;
		$sql = "SELECT * FROM " . db_prefix("creatures") . " WHERE creaturelevel = $level AND forest=1 ORDER BY rand(".e_rand().") LIMIT 1";
		$result = db_query($sql);
		$badguy = db_fetch_assoc($result);
		$badguy = modulehook("buffbadguy", $badguy);
		$name=legacy_translate_inline("Dragon Sympathist");
		$weapon=legacy_translate_inline("Poisoned Dagger");
		$attack=$badguy['creatureattack'];
		$defense=$badguy['creaturedefense'];
		$health=$badguy['creaturehealth'];
	}elseif ($monster==17){
		//Crazed Inmate
		$name=legacy_translate_inline("Crazed Inmate");
		$weapon=legacy_translate_inline("Shiv");
		$level=legacy_num($session['user']['level'])+1;
		$attack=legacy_num($session['user']['attack'])+3;
		$defense=legacy_num($session['user']['defense'])+3;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(90,110)/100);
	}elseif ($monster==18){
		//Robber
		$name=legacy_translate_inline("Robber");
		$weapon=legacy_translate_inline("Very Nice Weapon");
		$level=$session['user']['level'];
		$attack=legacy_num($session['user']['attack'])+3;
		$defense=legacy_num($session['user']['defense'])+3;
		$health=round(legacy_num($session['user']['maxhitpoints'])*e_rand(120,130)/100);
	}elseif ($monster==19){
		//Bear
		$name=legacy_translate_inline("Great Big Bear");
		$weapon=legacy_translate_inline("its Claws");
		$level=legacy_num($session['user']['level'])+1;
		$attack=round(legacy_num($session['user']['attack'])*.85);
		$defense=round(legacy_num($session['user']['defense'])*1.3);
		$health=round(legacy_num($session['user']['maxhitpoints'])*0.98);
	}elseif ($monster==20 || $monster==21){
		//Newsboy
		$name=legacy_translate_inline("Newsboy");
		$weapon=legacy_translate_inline("Annoying Persistence");
		$level=$session['user']['level'];
		$attack=round(legacy_num($session['user']['attack'])*.85);
		$defense=round(legacy_num($session['user']['defense'])*.9);
		if ($monster==20) $health=$session['user']['maxhitpoints'];
		else $health=$session['user']['hitpoints'];
	}
	$badguy = array(
		"creaturename"=>$name,
		"creaturelevel"=>$level,
		"creatureweapon"=>$weapon,
		"creatureattack"=>$attack,
		"creaturedefense"=>$defense,
		"creaturehealth"=>$health,
		"type"=>"dragoneggs",
	);
	$session['user']['badguy']=createstring($badguy);
}
?>