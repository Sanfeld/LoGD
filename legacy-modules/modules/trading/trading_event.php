<?php
global $session;
$op = httpget('op');
page_header("Robbers");
output("`@`c`bA Band of Robbers`b`c`n");
output("You are being robbed, by a band of robbers!");
if ($op==""){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['today']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$badguy = array(
		"creaturename"=>"`@Band of Robbers`0",
		"creaturelevel"=>$session['user']['level'],
		"creatureweapon"=>"Swords",
		"creatureattack"=>legacy_num($session['user']['attack'])+e_rand(-1,3),
		"creaturedefense"=>legacy_num($session['user']['defense'])+e_rand(-1,3),
		"creaturehealth"=>legacy_num($session['user']['hitpoints'])*legacy_num(legacy_get_module_setting('robberhp')),
		"diddamage"=>0,
		"type"=>"bandrobbers");
	$session['user']['specialinc']="module:trading";
	$session['user']['badguy']=createstring($badguy);
	output("What would you like to do?");
	legacy_addnav("Fight","forest.php?op=fight");
	legacy_addnav("Run","forest.php?op=fight");
	legacy_addnav("Give them what they want","forest.php?op=give");
}
if ($op=="fight") {
	$battle=true;		   
	if ($battle){
		include("battle.php");
		$session['user']['specialinc']="module:trading";
		if ($victory){
			output("`@`b`nYou have beaten `^%s!`b`n`n",$badguy['creaturename']);
			$reward=0;
			if (is_module_active("alignment")){
				if (legacy_get_module_pref("alignment","alignment")>legacy_get_module_setting("goodalign","alignment")){
					output("`^You hope that your thrashing has taught those bad guys a lesson.");
					output("Since you're a `@Good`^ person, you decide not to ransack the corpses.`n");
					$reward=1;
				}
			}
			if ($reward==0){
				output("`#You search through the corpses looking for anything valuable.`n`nYou find:`n");
				$allprefs=unserialize(legacy_get_module_pref('allprefs'));
				$inventory1=legacy_num($allprefs['fox'])+legacy_num($allprefs['fish'])+legacy_num($allprefs['worms'])+legacy_num($allprefs['bat'])+legacy_num($allprefs['newt'])+legacy_num($allprefs['dog'])+legacy_num($allprefs['frog'])+legacy_num($allprefs['wort'])+legacy_num($allprefs['heads']);
				$inventory2=legacy_num($allprefs['wool'])+legacy_num($allprefs['cloth'])+legacy_num($allprefs['leather']);
				if ($inventory1<legacy_get_module_setting("room1")){
					$goldarray=array("","fox","fish","worms","bat","newt","dog","frog","wort","heads","wool","cloth","leather");
					$goldtextarray=array("","Fox Pelts","Fish Eyes","Worms","Bat Wings","Eye of Newt","Puppy Dog Tails","Frog Legs","Wort","Shrunken Heads");
					$gaingold=e_rand(1,legacy_num(legacy_get_module_setting("room1"))-legacy_num($inventory1));
					if ($gaingold>15) $gaingold=15;
					$gaingoldtype=e_rand(1,9);
					$goldstuff=$goldtextarray[$gaingoldtype];
					$goldpref=$goldarray[$gaingoldtype];
					$allprefs[$goldpref]=legacy_num($allprefs[$goldpref])+legacy_num($gaingold);
					$search="`^$gaingold `@$goldstuff`n";
				}
				if ($inventory2<legacy_get_module_setting("room2")){
					$gemarray=array("","wool","cloth","leather");
					$gemtextarray=array("","Wool","Cloth","Leather");
					$gaingem=ceil(e_rand(1,legacy_num(legacy_get_module_setting("room2"))-legacy_num($inventory2))/3);
					if ($gaingem>3) $gaingem=3;
					$gaingemtype=e_rand(1,3);
					$gemstuff=$gemtextarray[$gaingemtype];
					$gempref=$gemarray[$gaingemtype];
					$allprefs[$gempref]=legacy_num($allprefs[$gempref])+legacy_num($gaingem);
					$search.="`^$gaingem `%$gemstuff`n";
				}
				legacy_set_module_pref('allprefs',serialize($allprefs));
				if ($search==""){
					$gold=e_rand(100,200);
					$search="`^$gold gold`n`%1 gem`n";
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
					$session['user']['gems']++;
				}
				output("%s`n",$search);
			}
			$expbonus=legacy_num($session['user']['dragonkills'])*4;
			$expgain =(legacy_num($session['user']['level'])*40+legacy_num($expbonus));
			$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
			output("`@You gain `#%s `@experience.`n",$expgain);
			$badguy=array();
			$session['user']['badguy']="";
			$session['user']['specialinc']="";
		}elseif ($defeat){
			output("As you hit the ground `^%s take your stuff.",$badguy['creaturename']);
			legacy_addnews("`% %s`5 has been slain when %s fought %s.",$session['user']['name'],legacy_translate_inline($session['user']['sex']?"she":"he"),$badguy['creaturename']);
			$badguy=array();
			$session['user']['badguy']="";  
			$session['user']['hitpoints']=0;
			legacy_addnav("Continue","forest.php?op=lost");
		}else{
			fightnav(true,false);
		}
	}
}
if ($op=="lost" or $op=="give"){
	$name = $session['user']['name'];
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$inventory1=legacy_num($allprefs['wool'])+legacy_num($allprefs['cloth'])+legacy_num($allprefs['leather']);
	$inventory2=legacy_num($allprefs['fox'])+legacy_num($allprefs['fish'])+legacy_num($allprefs['worms'])+legacy_num($allprefs['bat'])+legacy_num($allprefs['newt'])+legacy_num($allprefs['dog'])+legacy_num($allprefs['frog'])+legacy_num($allprefs['wort'])+legacy_num($allprefs['heads']);
	legacy_addnews("%s was robbed in the forest by a band of robbers!",$name);
	output("They have taken:`n`n`c");
	$number2 = e_rand(1,3);
	$number1 = e_rand(1,3);
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if (($number1 > 1 && $inventory1 > 0) || ($number2 > 1 && $inventory2 > 0)){
		if ($number1 > 1 && $inventory1 > 0){
			$robbed1 = ceil(e_rand(1,$inventory1)/2);
			$number = e_rand(1,4);
			// rob expensive stuff first
			if ($number > 3){
				if ($allprefs['leather'] > 0){
					$steall = e_rand(1,$robbed1);
					if ($steall > $allprefs['leather']) $steall=$allprefs['leather'];
					$allprefs['leather']=legacy_num($allprefs['leather']) - legacy_num($steall);
					$robbed1= legacy_num($robbed1) - legacy_num($steall);
					if ($steall > 0) $news="$steall Leather`n";
					output("`4%s - Leather`n",$steall);
				}
				if ($allprefs['cloth'] > 0 && $robbed1>0){
					$stealc = e_rand(1,$robbed1);
					if ($stealc > $allprefs['cloth']) $stealc=$allprefs['cloth'];
					$allprefs['cloth']=legacy_num($allprefs['cloth']) - legacy_num($stealc);
					$robbed1= legacy_num($robbed1) - legacy_num($stealc);
					if ($stealc > 0) $news.="$stealc Cloth`n";
					output("`4%s - Cloth`n",$stealc);
				}
				if ($allprefs['wool'] > 0 && $robbed1>0){
					$stealw = e_rand(1,$robbed1);
					if ($stealw > $allprefs['wool']) $stealw=$allprefs['wool'];
					$allprefs['wool']=legacy_num($allprefs['wool']) - legacy_num($stealw);
					$robbed1= legacy_num($robbed1) - legacy_num($stealw);
					if ($stealw > 0) $news.="$stealw Wool`n";
					output("`4%s - Wool`n",$stealw);
				}
			}else{
				if ($allprefs['wool'] > 0){
					$stealw = e_rand(1,$robbed1);
					if ($stealw > $allprefs['wool']) $stealw=$allprefs['wool'];
					$allprefs['wool']=legacy_num($allprefs['wool']) - legacy_num($stealw);
					$robbed1= legacy_num($robbed1) - legacy_num($stealw);
					if ($stealw > 0) $news.="$stealw Wool`n";
					output("`4%s - Wool`n",$stealw);
				}
				if ($allprefs['cloth'] > 0 && $robbed1>0){
					$stealc = e_rand(1,$robbed1);
					if ($stealc > $allprefs['cloth']) $stealc=$allprefs['cloth'];
					$allprefs['cloth']=legacy_num($allprefs['cloth']) - legacy_num($stealc);
					$robbed1= legacy_num($robbed1) - legacy_num($stealc);
					if ($stealc > 0) $news.="$stealc Cloth`n";
					output("`4%s - Cloth`n",$stealc);
				}
				if ($allprefs['leather'] > 0 && $robbed1>0){
					$steall = e_rand(1,$robbed1);
					if ($steall > $allprefs['leather']) $steall=$allprefs['leather'];
					$allprefs['leather']=legacy_num($allprefs['leather']) - legacy_num($steall);
					$robbed1= legacy_num($robbed1) - legacy_num($steall);
					if ($steall > 0) $news.="$steall Leather`n";
					output("`4%s - Leather`n",$steall);
				}
			}
		}
		if ($number2 > 1 && $inventory2 > 0){
			$robbed2 = e_rand(1,$inventory2);
			$number = e_rand(1,4);
			if ($number > 3){
				if ($allprefs['heads'] > 0){
					$stealh = e_rand(1,$robbed2);
					if ($stealh > $allprefs['heads']) $stealh=$allprefs['heads'];
					$allprefs['heads']=legacy_num($allprefs['heads']) - legacy_num($stealh);
					$robbed2= legacy_num($robbed2) - legacy_num($stealh);
					if ($stealh > 0) $news.="$stealh Shrunken Heads`n";
					output("`4%s - Shrunken Heads`n",$stealh);
				}
				if ($allprefs['wort'] > 0 && $robbed2>0){
					$stealwo = e_rand(1,$robbed2);
					if ($stealwo > $allprefs['wort']) $stealwo=$allprefs['wort'];
					$allprefs['wort']=legacy_num($allprefs['wort']) - legacy_num($stealwo);
					$robbed2= legacy_num($robbed2) - legacy_num($stealwo);
					if ($stealwo > 0) $news.="$stealwo Wort`n";
					output("`4%s - Wort`n",$stealwo);
				}
				if ($allprefs['frog'] > 0 && $robbed2>0){
					$stealfr = e_rand(1,$robbed2);
					if ($stealfr > $allprefs['frog']) $stealfr=$allprefs['frog'];
					$allprefs['frog']=legacy_num($allprefs['frog']) - legacy_num($stealfr);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfr);
					if ($stealfr > 0) $news.="$stealfr Frog Legs`n";
					output("`4%s - Frog Legs`n",$stealfr);
				}
				if ($allprefs['dog'] > 0 && $robbed2>0){
					$stealdo = e_rand(1,$robbed2);
					if ($stealdo > $allprefs['dog']) $stealdo=$allprefs['dog'];
					$allprefs['dog']=legacy_num($allprefs['dog']) - legacy_num($stealdo);
					$robbed2= legacy_num($robbed2) - legacy_num($stealdo);
					if ($stealdo > 0) $news.="$stealdo Puppy Dog Tails`n";
					output("`4%s - Puppy Dog Tails`n",$stealdo);
				}
				if ($allprefs['newt'] > 0 && $robbed2>0){
					$stealne = e_rand(1,$robbed2);
					if ($stealne > $allprefs['newt']) $stealne=$allprefs['newt'];
					$allprefs['newt']=legacy_num($allprefs['newt']) - legacy_num($stealne);
					$robbed2= legacy_num($robbed2) - legacy_num($stealne);
					if ($stealne > 0) $news.="$stealne Eye of Newt`n";
					output("`4%s - Eye of Newt`n",$stealne);
				}
				if ($allprefs['bat'] > 0 && $robbed2>0){
					$stealba = e_rand(1,$robbed2);
					if ($stealba > $allprefs['bat']) $stealba=$allprefs['bat'];
					$allprefs['bat']=legacy_num($allprefs['bat']) - legacy_num($stealba);
					$robbed2= legacy_num($robbed2) - legacy_num($stealba);
					if ($stealba > 0) $news.="$stealba Bat Wings`n";
					output("`4%s - Bat Wings`n",$stealba);
				}
				if ($allprefs['worms'] > 0 && $robbed2>0){
					$stealworm = e_rand(1,$robbed2);
					if ($stealworm > $allprefs['worms']) $stealworm=$allprefs['worms'];
					$allprefs['worms']=legacy_num($allprefs['worms']) - legacy_num($stealworm);
					$robbed2= legacy_num($robbed2) - legacy_num($stealworm);
					if ($stealworm > 0) $news.="$stealworm Worms`n";
					output("`4%s - Worms`n",$stealworm);
				}
				if ($allprefs['fish'] > 0 && $robbed2>0){
					$stealfish = e_rand(1,$robbed2);
					if ($stealfish > $allprefs['fish']) $stealfish=$allprefs['fish'];
					$allprefs['fish']=legacy_num($allprefs['fish']) - legacy_num($stealfish);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfish);
					if ($stealfish > 0) $news.="$stealfish Fish Eyes`n";
					output("`4%s - Fish Eyes`n",$stealfish);
				}
				if ($allprefs['fox'] > 0 && $robbed2>0){
					$stealfox = e_rand(1,$robbed2);
					if ($stealfox > $allprefs['fox']) $stealfox=$allprefs['fox'];
					$allprefs['fox']=legacy_num($allprefs['fox']) - legacy_num($stealfox);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfox);
					if ($stealfox > 0) $news.="$stealfox Fox Pelts`n";
					output("`4%s - Fox Pelts`n",$stealfox);
				}
				// end rob expensive stuff
			}else{
				// rob cheap things first
				if ($allprefs['fox'] > 0 && $robbed2>0){
					$stealfox = e_rand(1,$robbed2);
					if ($stealfox > $allprefs['fox']) $stealfox=$allprefs['fox'];
					$allprefs['fox']=legacy_num($allprefs['fox']) - legacy_num($stealfox);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfox);
					if ($stealfox > 0) $news.="$stealfox Fox Pelts`n";
					output("`4%s - Fox Pelts`n",$stealfox);
				}
				if ($allprefs['fish'] > 0 && $robbed2>0){
					$stealfish = e_rand(1,$robbed2);
					if ($stealfish > $allprefs['fish']) $stealfish=$allprefs['fish'];
					$allprefs['fish']=legacy_num($allprefs['fish']) - legacy_num($stealfish);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfish);
					if ($stealfish > 0) $news.="$stealfish Fish Eyes`n";
					output("`4%s - Fish Eyes`n",$stealfish);
				}
				if ($allprefs['worms'] > 0 && $robbed2>0){
					$stealworm = e_rand(1,$robbed2);
					if ($stealworm > $allprefs['worms']) $stealworm=$allprefs['worms'];
					$allprefs['worms']=legacy_num($allprefs['worms']) - legacy_num($stealworm);
					$robbed2= legacy_num($robbed2) - legacy_num($stealworm);
					if ($stealworm > 0) $news.="$stealworm Worms`n";
					output("`4%s - Worms`n",$stealworm);
				}	
				if ($allprefs['bat'] > 0 && $robbed2>0){
					$stealba = e_rand(1,$robbed2);
					if ($stealba > $allprefs['bat']) $stealba=$allprefs['bat'];
					$allprefs['bat']=legacy_num($allprefs['bat']) - legacy_num($stealba);
					$robbed2= legacy_num($robbed2) - legacy_num($stealba);
					if ($stealba > 0) $news.="$stealba Bat Wings`n";
					output("`4%s - Bat Wings`n",$stealba);
				}
				if ($allprefs['newt'] > 0 && $robbed2>0){
					$stealne = e_rand(1,$robbed2);
					if ($stealne > $allprefs['newt']) $stealne=$allprefs['newt'];
					$allprefs['newt']=legacy_num($allprefs['newt']) - legacy_num($stealne);
					$robbed2= legacy_num($robbed2) - legacy_num($stealne);
					if ($stealne > 0) $news.="$stealne Eye of Newt`n";
					output("`4%s - Eye of Newt`n",$stealne);
				}
				if ($allprefs['dog'] > 0 && $robbed2>0){
					$stealdo = e_rand(1,$robbed2);
					if ($stealdo > $allprefs['dog']) $stealdo=$allprefs['dog'];
					$allprefs['dog']=legacy_num($allprefs['dog']) - legacy_num($stealdo);
					$robbed2= legacy_num($robbed2) - legacy_num($stealdo);
					if ($stealdo > 0) $news.="$stealdo Puppy Dog Tails`n";
					output("`4%s - Puppy Dog Tails`n",$stealdo);
				}
				if ($allprefs['frog'] > 0 && $robbed2>0){
					$stealfr = e_rand(1,$robbed2);
					if ($stealfr > $allprefs['frog']) $stealfr=$allprefs['frog'];
					$allprefs['frog']=legacy_num($allprefs['frog']) - legacy_num($stealfr);
					$robbed2= legacy_num($robbed2) - legacy_num($stealfr);
					if ($stealfr > 0) $news.="$stealfr Frog Legs`n";
					output("`4%s - Frog Legs`n",$stealfr);
				}
				if ($allprefs['wort'] > 0 && $robbed2>0){
					$stealwo = e_rand(1,$robbed2);
					if ($stealwo > $allprefs['wort']) $stealwo=$allprefs['wort'];
					$allprefs['wort']=legacy_num($allprefs['wort']) - legacy_num($stealwo);
					$robbed2= legacy_num($robbed2) - legacy_num($stealwo);
					if ($stealwo > 0) $news.="$stealwo Wort`n";
					output("`4%s - Wort`n",$stealwo);
				}
				if ($allprefs['heads'] > 0){
					$stealh = e_rand(1,$robbed2);
					if ($stealh > $allprefs['heads']) $stealh=$allprefs['heads'];
					$allprefs['heads']=legacy_num($allprefs['heads']) - legacy_num($stealh);
					$robbed2= legacy_num($robbed2) - legacy_num($stealh);
					if ($stealh > 0) $news.="$stealh Shrunken Heads`n";
					output("`4%s - Shrunken Heads`n",$stealh);
				}
			}
		}
		//end rob cheap things first
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		legacy_addnews("`7A Band of Robbers stole the following from %s`7:`n`n`c`%%s`c",$name,$news);
		$fox=$allprefs['fox'];
		if ($fox=="") $fox=0;
		$fish=$allprefs['fish'];
		if ($fish=="") $fish=0;
		$worms=$allprefs['worms'];
		if ($worms=="") $worms=0;
		$bat=$allprefs['bat'];
		if ($bat=="") $bat=0;
		$newt=$allprefs['newt'];
		if ($newt=="") $newt=0;
		$dog=$allprefs['dog'];
		if ($dog=="") $dog=0;
		$frog=$allprefs['frog'];
		if ($frog=="") $frog=0;
		$wort=$allprefs['wort'];
		if ($wort=="") $wort=0;
		$heads=$allprefs['heads'];
		if ($heads=="") $heads=0;
		$wool=$allprefs['wool'];
		if ($wool=="") $wool=0;
		$cloth=$allprefs['cloth'];
		if ($cloth=="") $cloth=0;	
		$leather=$allprefs['leather'];
		if ($leather=="") $leather=0;
		output("`c`n`n`2You have in your `3backpack`2:`n");
		output("`1Fox Pelts - %s`n",$fox);
		output("`!Fish Eyes - %s`n",$fish);
		output("`1Worms - %s`n",$worms);
		output("`!Bat Wings - %s`n",$bat);
		output("`1Eye of Newt - %s`n",$newt);
		output("`!Puppy Dog Tails - %s`n",$dog);
		output("`1Frog Legs - %s`n",$frog);
		output("`!Wort - %s`n",$wort);
		output("`1Shrunken Heads - %s`n",$heads);
		output("`n`2You have in your `qsac`2:`n");
		output("`!Wool - %s`n",$wool);
		output("`1Cloth - %s`n",$cloth);
		output("`!Leather - %s`n",$leather);
	}else{
		$gold = $session['user']['gold'];
		$robbed = e_rand(1,$gold);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($robbed);
		output("`4%s - `^gold`n",$robbed);
		if ($robbed > 0) legacy_addnews("%s lost %s gold to the robbers!",$name,$robbed);
		$gems = $session['user']['gems'];
		$robbed = ceil(e_rand(1,$gems)/20);
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($robbed);
		output("`4%s - `%gems`n",$robbed);
		if ($robbed > 0) legacy_addnews("%s lost %s gems to the robbers!",$name,$robbed);
		output_notl("`c");
	}
	if ($session['user']['hitpoints'] <= 0) {
		$session['user']['alive'] = false;
		legacy_addnav("Shades","shades.php");
	}
	$session['user']['specialinc']="";
}
?>