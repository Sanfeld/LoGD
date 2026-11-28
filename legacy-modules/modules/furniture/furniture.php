<?php
global $session;
$loc=httpget('loc');

//Inside the Dwelling: Using the furniture
if ($loc=="inside"){
	$op = httpget('op');
	$op2=httpget('op2');
	$dwid = httpget('dwid');
	$acctid=httpget('acctid');
	if ($op=="furniture"){
		$sql = "SELECT name,ownerid,type,location FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
		$result = db_query($sql);
		$row = db_fetch_assoc($result); 
		$ownerid=$row['ownerid'];
		$location=$row['location'];
		$type = $row['type'];
		$ctype = legacy_translate_inline(legacy_get_module_setting("dwname",$row['type']));
		if($row['name']=="") $name = legacy_translate_inline("Unnamed");
		else $name = $row['name'];
		$sql2 = "SELECT name,sex FROM ".db_prefix("accounts")." WHERE acctid='$ownerid'";
		$result2 = db_query($sql2);
		$row2 = db_fetch_assoc($result2);  
		$ownname=$row2['name'];
		$ownsex=$row2['sex'];
		page_header("%s",legacy_sanitize($name));
		if ($op2=="chair") {
			$furnt=legacy_get_module_objpref("dwellings",$dwid,"chair");
			if ($furnt==1) $furn="Basic Chair";
			if ($furnt>1) $furn=legacy_get_module_objpref("dwellings",$dwid,"custchair");
		}
		if ($op2=="table") {
			$furnt=legacy_get_module_objpref("dwellings",$dwid,"table");
			if ($furnt==1) $furn="Basic Table";
			if ($furnt>1) $furn=legacy_get_module_objpref("dwellings",$dwid,"custtable");
		}
		if ($op2=="bed") {
			$furnt=legacy_get_module_objpref("dwellings",$dwid,"bed");
			if ($furnt==1) $furn="Basic Bed";
			if ($furnt>1) $furn=legacy_get_module_objpref("dwellings",$dwid,"custbed");
		}
		if ($furnt==1) {
			$low=5;
			$high=26;
		}
		if ($furnt==2){
			$low=3;
			$high=28;
		}
		if ($furnt==3){
			$low=1;
			$high=30;
		}
		$rand=e_rand(1,200);
		
		if ($op2=='chair'){
			output("`n`@You sit down in the `2%s`@ and reflect on what is happening in the world.`n`n",$furn);
			if (legacy_get_module_pref("usedchair")>=1){
				legacy_increment_module_pref("usedchair",1);
				if ($session['user']['turns']>0 && $rand<=100 && $rand>1){
					output("You `\$lose`@ one turn resting in the chair.");
					$session['user']['turns']--;
				}elseif ($rand==1){
					output("You feel a huge surge of energy from the chair.  You realize you sat on a nail that was sticking out!");
					output("`n`nYou `bGain 3 Turns`b but you `\$lose all your hitpoints except 1`@.");
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
					$session['user']['hitpoints']=1;
				}elseif($rand>185){
					output("You sit awkwardly on the chair and hear a cracking sound.");
					legacy_set_module_objpref("dwellings",$dwid,"chairstress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"chairstress"))+1);
					$chairstress=legacy_get_module_objpref("dwellings",$dwid,"chairstress");
					$finalstress=legacy_num(legacy_get_module_setting("chairstress","furniture"))+legacy_num($furnt)-1;
					if ($chairstress>=$finalstress){
						output("`n`nOh no! You've broken the chair!");
						legacy_set_module_objpref("dwellings",$dwid,"chair",0);
						legacy_set_module_objpref("dwellings",$dwid,"chairstress",0);
						if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
						else{
							require_once("lib/systemmail.php");
							output("It's not even your chair! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s chair!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
							$subj = sprintf("`&Broken Chair Report");
							$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Chair`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
							systemmail($ownerid,$subj,$body);
						}
					}
				}else output("You get up from the chair a little refreshed, but not much.");
			}else{
				legacy_set_module_pref("usedchair",1);
				switch(e_rand($low,$high)){
					case 1: 
						output("You wiggle around in the chair and hear a clinking sound.  You've found a little bag of gold!");
						output("`n`nYou count out `^15 gold pieces`@! Yay!");
						$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(15);
					break;
					case 2: case 3: case 4: case 5:
						output("You wiggle around in the chair and hear a clinking sound.  It looks like someone dropped a gold piece!");
						$session['user']['gold']++;
					break;
					case 6: 
						output("You sit awkwardly on the chair and hear a cracking sound.");
						legacy_set_module_objpref("dwellings",$dwid,"chairstress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"chairstress"))+1);
						$chairstress=legacy_get_module_objpref("dwellings",$dwid,"chairstress");
						$finalstress=legacy_num(legacy_get_module_setting("chairstress","furniture"))+legacy_num($furnt)-1;
						if ($chairstress>=$finalstress){
							output("`n`nOh no! You've broken the chair!");
							legacy_set_module_objpref("dwellings",$dwid,"chair",0);
							legacy_set_module_objpref("dwellings",$dwid,"chairstress",0);
							if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
							else{
								require_once("lib/systemmail.php");
								output("It's not even your chair! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s chair!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
								$subj = sprintf("`&Broken Chair Report");
								$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Chair`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
								systemmail($ownerid,$subj,$body);
							}
						}
					break;
					case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: 
						output("You sit comfortably in the chair.`n`nThat was nice.");
					break;
					case 18: case 19: case 20: case 21: case 22: case 23: case 24: case 25: 
						output("You sit comfortably in the chair.`n`nThat was nice.");
						output("`n`nYou gain a turn!");
						$session['user']['turns']++;
					break;
					case 26: case 27:
						output("You get a nice groove in the chair and pleasure spreads through your whole body.");
						output("`n`nYou gain two turns!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					break;
					case 28: case 29: case 30:
						output("You get a nice groove in the chair and pleasure spreads through your whole body.");
						output("`n`nYou gain two turns!`n`nIn addition, you appear more charming because of the smile on your face. You also gain `&one charm`@!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
						$session['user']['charm']++;
					break;
				}
			}
		}
		if ($op2=="table"){
			output("`n`@You sit down in the `2%s`@ and decide to have a snack.`n`n",$furn);
			if (legacy_get_module_pref("usedtable")>=1){
				legacy_increment_module_pref("usedtable",1);
				if ($session['user']['turns']>0 && $rand<=100 && $rand>1){
					output("You `\$lose`@ one turn trying to find some food because you can't find any.");
					$session['user']['turns']--;
				}elseif ($rand==1){
					output("You find some `6dried bananas`@.  What a great source of potassium!");
					output("`n`nYou `bGain 4 Turns`b but you accidentally ate a bad banana.  That will haunt you for a little while.");
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(4);
					apply_buff('badbanana',array("name"=>"Bad Banana","rounds"=>10,"wearoff"=>"`4The bad banana leaves your system.","atkmod"=>.95,"defmod"=>.95));
				}elseif($rand>187){
					output("You sit awkwardly at the table and hear a cracking sound.");
					legacy_set_module_objpref("dwellings",$dwid,"tablestress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"tablestress"))+1);
					$tablestress=legacy_get_module_objpref("dwellings",$dwid,"tablestress");
					$finalstress=legacy_num(legacy_get_module_setting("tablestress","furniture"))+legacy_num($furnt)-1;
					if ($tablestress>=$finalstress){
						output("`n`nOh no! You've broken the table!");
						legacy_set_module_objpref("dwellings",$dwid,"table",0);
						legacy_set_module_objpref("dwellings",$dwid,"tablestress",0);
						if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
						else{
							require_once("lib/systemmail.php");
							output("It's not even your table! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s table!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
							$subj = sprintf("`&Broken Table Report");
							$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Table`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
							systemmail($ownerid,$subj,$body);
						}
					}
				}else output("You leave the table a little refreshed, but not much.");
			}else{
				legacy_set_module_pref("usedtable",1);
				switch(e_rand($low,$high)){
					case 1: 
						output("You feel the table wobble and realize there's something under one of the legs.  You find a little bag of gold that's causing it to wobble!");
						output("`n`nYou count out `^25 gold pieces`@! Yay!");
						$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(25);
					break;
					case 2: case 3: case 4: case 5:
						output("The table is kind of wobbly.");
						if ($session['user']['gold']>0){
							$session['user']['gold']--;
							output("You stabilize it with a gold piece.`n`nYou `\$lose `^one gold`@.");
						}else output("There's not much you can do to improve it.  Oh well.");
					break;
					case 6: 
						output("You sit awkwardly at the table and hear a cracking sound.");
						legacy_set_module_objpref("dwellings",$dwid,"tablestress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"tablestress"))+1);
						$tablestress=legacy_get_module_objpref("dwellings",$dwid,"tablestress");
						$finalstress=legacy_num(legacy_get_module_setting("tablestress","furniture"))+legacy_num($furnt)-1;
						if ($tablestress>=$finalstress){
							output("`n`nOh no! You've broken the table!");
							legacy_set_module_objpref("dwellings",$dwid,"table",0);
							legacy_set_module_objpref("dwellings",$dwid,"tablestress",0);
							if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
							else{
								require_once("lib/systemmail.php");
								output("It's not even your table! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s table!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
								$subj = sprintf("`&Broken Table Report");
								$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Table`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
								systemmail($ownerid,$subj,$body);
							}
						}
					break;
					case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: 
						output("You sit comfortably in the table and have an `4apple`@.`n`nThat was nice. You gain a hitpoint.");
						$session['user']['hitpoints']++;
					break;
					case 18: case 19: case 20: case 21: case 22: case 23: case 24: case 25: 
						output("You sit comfortably at the table and have a nice `Qorange`@.`n`n");
						output("You gain a turn!");
						$session['user']['turns']++;
					break;
					case 26: case 27:
						output("You sit at the table and have an amazing `6pear`@.  Pleasure spreads through your whole body.");
						output("`n`nYou gain two turns!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					break;
					case 28: case 29: case 30:
						output("You sit down for a piece of `^grapefruit`@.  That's the power fruit, you know? Pleasure spreads through your whole body.");
						output("`n`nYou gain two turns!`n`nIn addition, you appear more charming because of the smile on your face. You gain `&one charm`@!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
						$session['user']['charm']++;
					break;
				}
			}
		}
		if ($op2=="bed"){
			output("`n`@You decide to jump up and down on the `2%s`@.`n`n",$furn);
			if (legacy_get_module_pref("usedbed")>=1){
				legacy_increment_module_pref("usedbed",1);
				if ($session['user']['turns']>0 && $rand<=100 && $rand>1){
					output("You jump up and down for a little while but realize that you've made a mess. You `\$lose`@ one turn making the bed.");
					$session['user']['turns']--;
				}elseif ($rand==1){
					output("You tuck and do a full flip! How cool is that??? However, you fail to stick the landing and twist your ankle.");
					output("`n`nYou `bGain 5 Turns`b but you `4lose all your hitpoints except 1`@.");
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
					$session['user']['hitpoints']=1;
				}elseif($rand>190){
					output("You jump up and down on the bed and hear a cracking sound.");
					legacy_set_module_objpref("dwellings",$dwid,"bedstress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"bedstress"))+1);
					$bedstress=legacy_get_module_objpref("dwellings",$dwid,"bedstress");
					$finalstress=legacy_num(legacy_get_module_setting("bedstress","furniture"))+legacy_num($furnt)-1;
					if ($bedstress>=$finalstress){
						output("`n`nOh no! You've broken the bed!");
						legacy_set_module_objpref("dwellings",$dwid,"bed",0);
						legacy_set_module_objpref("dwellings",$dwid,"bedstress",0);
						if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
						else{
							require_once("lib/systemmail.php");
							output("It's not even your bed! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s bed!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
							$subj = sprintf("`&Broken Bed Report");
							$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Bed`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
							systemmail($ownerid,$subj,$body);
						}
					}
				}else output("You feel a little refreshed after your workout, but not much.");
			}else{
				legacy_set_module_pref("usedbed",1);
				switch(e_rand($low,$high)){
					case 1: 
						output("You jump up and down for a little while and get bored. Instead, you decide to look under the bed.  You find a secret stash of gold!");
						output("`n`nYou count out `^50 gold pieces`@! Yay!");
						$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(50);
					break;
					case 2: case 3: case 4: case 5:
						output("The bed is kind of wobbly.");
						if ($session['user']['gold']>=5){
							$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(5);
							output("You stabilize it with 5 gold pieces.`n`nYou `\$lose `^five gold`@.");
						}else output("There's not much you can do to improve it.  Oh well.");
					break;
					case 6: 
						output("You jump up and down on the bed and hear a cracking sound.");
						legacy_set_module_objpref("dwellings",$dwid,"bedstress",legacy_num(legacy_get_module_objpref("dwellings",$dwid,"bedstress"))+1);
						$bedstress=legacy_get_module_objpref("dwellings",$dwid,"bedstress");
						$finalstress=legacy_num(legacy_get_module_setting("bedstress","furniture"))+legacy_num($furnt)-1;
						if ($bedstress>=$finalstress){
							output("`n`nOh no! You've broken the bed!");
							legacy_set_module_objpref("dwellings",$dwid,"bed",0);
							legacy_set_module_objpref("dwellings",$dwid,"bedstress",0);
							if ($ownerid==$session['user']['acctid']) output("It looks like you'll have to get a new one now.");
							else{
								require_once("lib/systemmail.php");
								output("It's not even your bed! You better feel guilty now, because %s`@ is going to find out through YoM that you broke %s bed!",$ownname,legacy_translate_inline($ownsex?"her":"his"));
								$subj = sprintf("`&Broken Bed Report");
								$body = sprintf("`c`&Maintenance Report`c`n`^Dwelling Name: `@%s`n`^Dwelling Type: %s`n`^Location: `0%s`n`^Report: `6Broken Bed`n`nThis is a note from your Maintenance Department from your dwelling.  We have received a report that `&%s`6 broke your %s`6.  You will need to purchase a new one to replace it.",$name,$ctype,$location,$session['user']['name'],$furn);
								systemmail($ownerid,$subj,$body);
							}
						}
					break;
					case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: 
						output("You practice jumping and find you're getting better at it.  This is great fun!");
					break;
					case 18: case 19: case 20: case 21: case 22: case 23: case 24: case 25: 
						output("You practice jumping and find you're getting better at it.  This is great fun!");
						output("`n`nYou gain a turn!");
						$session['user']['turns']++;
					break;
					case 26: case 27:
						output("You jump on the bed and jump off, sticking your landing perfectly.  If someone had been watching, they'd be applauding you right now!");
						legacy_addnews("`#Everyone should applaud %s`# for sticking a perfect landing after jumping off the bed.",$session['user']['name']);
						output("`n`nYou gain two turns!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
					break;
					case 28: case 29: case 30:
						output("You jump up and down and up and down.  It's like a workout! You feel your muscles bulge!");
						output("`n`nYou gain two turns!`n`nIn addition, you appear more charming because you're more physically fit now. You gain `&one charm`@!");
						$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
						$session['user']['charm']++;
					break;
				}
			}
		}
		legacy_addnav("Continue","runmodule.php?module=dwellings&op=enter&dwid=$dwid");
	}
}
//Inside the store: Purchasing the furniture
if ($loc=="store"){
	$op = httpget('op');
	$op2 = httpget('op2');
	$subop = httpget('subop');
	$dwid = httpget('dwid');
	$acctid = httpget('acctid');
	$type = httpget('type');
	$dname = httpget('dname');
	$gold=httpget('gold');
	$gems=httpget('gems');
	$storename=legacy_get_module_setting("storename");
	$header = legacy_color_sanitize($storename);
	page_header("%s %s",$session['user']['location'],$header);
	legacy_addnav("Return to Hamlet","runmodule.php?module=dwellings");
	$dks=$session['user']['dragonkills'];
	
	$id1=legacy_get_module_setting("modulename1");
	$id2=legacy_get_module_setting("modulename2");
	$id3=legacy_get_module_setting("modulename3");
	$id4=legacy_get_module_setting("modulename4");
	$id5=legacy_get_module_setting("modulename5");
	$id6=legacy_get_module_setting("modulename6");
	$id7=legacy_get_module_setting("modulename7");
	$id8=legacy_get_module_setting("modulename8");
	$c1=legacy_get_module_setting("chair1");
	$c2=legacy_get_module_setting("chair2");
	$c3=legacy_get_module_setting("chair3");
	$c4=legacy_get_module_setting("chair4");
	$c5=legacy_get_module_setting("chair5");
	$c6=legacy_get_module_setting("chair6");
	$c7=legacy_get_module_setting("chair7");
	$c8=legacy_get_module_setting("chair8");
	$t1=legacy_get_module_setting("table1");
	$t2=legacy_get_module_setting("table2");
	$t3=legacy_get_module_setting("table3");
	$t4=legacy_get_module_setting("table4");
	$t5=legacy_get_module_setting("table5");
	$t6=legacy_get_module_setting("table6");
	$t7=legacy_get_module_setting("table7");
	$t8=legacy_get_module_setting("table8");
	$b1=legacy_get_module_setting("bed1");
	$b2=legacy_get_module_setting("bed2");
	$b3=legacy_get_module_setting("bed3");
	$b4=legacy_get_module_setting("bed4");
	$b5=legacy_get_module_setting("bed5");
	$b6=legacy_get_module_setting("bed6");
	$b7=legacy_get_module_setting("bed7");
	$b8=legacy_get_module_setting("bed8");
	
	output("`c`b%s %s`b`c`n",$session['user']['location'],$storename);
	if ($op=="enter"){
		$owner=legacy_get_module_setting("owner");
		$nothing=0;
		if ($C1==0 && $C2==0 && $C3==0 && $C4==0 && $C5==0 && $C6==0 && $C7==0 && $C8==0 && $t1==0 && $t2==0 && $t3==0 && $t4==0 && $t5==0 && $t6==0 && $t7==0 && $t8==0 && $b1==0 && $b2==0 && $b3==0 && $b4==0 && $b5==0 && $b6==0 && $b7==0 && $b8==0) $nothing=1;
	
		output("`3You enter a store with furniture all over the place. The store owner walks over and makes formal introductions.");
		output("`n`n`%'My name is %s`%.  Welcome to the furniture store. Very simply, my furniture is for use in your dwellings.'",$owner);
		if ($nothing==1) output("`n`n'Sadly, none of the dwellings can use my furniture right now.'");
		else{
			output("`n`n'Certain dwellings can support certain types of furniture. Here's the breakdown:'");
			$fname=legacy_translate_inline("`bDwelling Type`b");
			$chairs=legacy_translate_inline("`bChairs`b");
			$tables=legacy_translate_inline("`bTables`b");
			$beds=legacy_translate_inline("`bBeds`b");
			output_notl("`c");
			legacy_rawoutput("<table border=0 cellpadding=0 cellspacing=1 bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'>");
			legacy_rawoutput("<td align=center style=\"width:125px\">");
			output_notl($fname);
			legacy_rawoutput("</td><td align=center style=\"width:75px\"><center>");
			output_notl($chairs);
			legacy_rawoutput("</center></td><td align=center style=\"width:75px\"><center>");
			output_notl($tables);
			legacy_rawoutput("</center></td><td align=center style=\"width:75px\"><center>");
			output_notl($beds);
			legacy_rawoutput("</center></td></tr>");
			$sql1="select module from ".db_prefix("dwellingtypes")."";
			$result1 = db_query($sql1);
			for ($i = 0; $i < db_num_rows($result1); $i++){
				$row1 = db_fetch_assoc($result1);
				$module=$row1['module'];
				for ($h = 0; $h < 8; $h++){
					if (legacy_get_module_setting("modulename".$h)==$module && is_module_active($module)){
						$name = strtoupper(legacy_get_module_setting("dwnameplural",$module));
						if (legacy_get_module_setting("chair".$h)>0) $chairs=legacy_translate_inline("`&Yes");
						else $chairs=legacy_translate_inline("No");
						if (legacy_get_module_setting("table".$h)>0) $tables=legacy_translate_inline("`&Yes");
						else $tables=legacy_translate_inline("No");
						if (legacy_get_module_setting("bed".$h)>0) $beds=legacy_translate_inline("`&Yes");
						else $beds=legacy_translate_inline("No");
						legacy_rawoutput("<tr class='trdark'><td>");
						output_notl("%s",$name);
						legacy_rawoutput("</center></td><td><center>");
						output_notl("%s",$chairs);
						legacy_rawoutput("</center></td><td><center>");
						output_notl("%s",$tables);
						legacy_rawoutput("</center></td><td><center>");
						output_notl("%s",$beds);
						legacy_rawoutput("</center></td></tr>");
					}
				}
			}
			if ($id8==1){
				$name = "All Other Dwellings";
				if ($c8>0) $chairs=legacy_translate_inline("`&Yes");
				else $chairs=legacy_translate_inline("No");
				if ($t8>0) $tables=legacy_translate_inline("`&Yes");
				else $tables=legacy_translate_inline("No");
				if ($b8>0) $beds=legacy_translate_inline("`&Yes");
				else $beds=legacy_translate_inline("No");
				legacy_rawoutput("<tr class='trdark'><td>");
				output_notl("%s",$name);
				legacy_rawoutput("</center></td><td><center>");
				output_notl("%s",$chairs);
				legacy_rawoutput("</center></td><td><center>");
				output_notl("%s",$tables);
				legacy_rawoutput("</center></td><td><center>");
				output_notl("%s",$beds);
				legacy_rawoutput("</center></td></tr>");
			}
			legacy_rawoutput("</table>");
			output_notl("`c");
			output_notl("`n`n");
			$ownerid = $session['user']['acctid'];
			//thanks to Chris Vorndran for help with the next line
			$sql = "SELECT name,type,dwid FROM ".db_prefix("dwellings")." WHERE status=1  AND location='".$session['user']['location']."' AND ownerid='".$session['user']['acctid']."'ORDER BY type";
			$result = db_query($sql);
			$name = legacy_translate_inline("Name");
			$type = legacy_translate_inline("Type");
			if (db_num_rows($result)>0){
				output("`%'You have the following dwelling%s in this village:'`n`n",legacy_translate_inline(db_num_rows($result)>1?"s":""));
				output_notl("`c");
				legacy_rawoutput("<table border=0 cellpadding=0 cellspacing=1 bgcolor='#999999'>");
				legacy_rawoutput("<tr class='trhead'>");
				legacy_rawoutput("<td align=center style=\"width:150px\">");
				legacy_rawoutput("$name</td>");
				legacy_rawoutput("<td align=center style=\"width:100px\">");
				legacy_rawoutput("$type</td>");
				for ($i = 0; $i < db_num_rows($result); $i++){ 
					$row = db_fetch_assoc($result);
					$ctype = legacy_translate_inline(legacy_get_module_setting("dwname",$row['type']));
					$name = legacy_color_sanitize($row['name']);
					$dwid = $row['dwid'];
					if($name == "") $name = legacy_translate_inline("Unnamed");
					legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");			
					output_notl("<a href='runmodule.php?module=furniture&loc=store&op=review&dwid=$dwid&dname=$name'>$name</a>",true);
					legacy_addnav("","runmodule.php?module=furniture&loc=store&op=review&dwid=$dwid&dname=$name");
					legacy_rawoutput("</td><td align=center>");
					output_notl("<a href='runmodule.php?module=furniture&loc=store&op=review&dwid=$dwid&dname=$name'>$ctype</a>",true);
					legacy_addnav("","runmodule.php?module=furniture&loc=store&op=review&dwid=$dwid&dname=$name");
					legacy_rawoutput("</td></tr>");
					legacy_addnav("Name / Type");
					legacy_addnav(array("%s`^ / %s",$name,$ctype),"runmodule.php?module=furniture&loc=store&op=review&dwid=$dwid&dname=$name");
				}
				legacy_rawoutput("</table>");
				output_notl("`c");
				output("`n`%'If you'd like to choose some furniture, please pick your dwelling for the furniture.'");
				if ($dks<legacy_get_module_setting("dktable") || $dks<legacy_get_module_setting("dkbed") || legacy_get_module_setting("perdk")==1) {
					output("`n`n`^*Note:");
					if ($dks<legacy_get_module_setting("dktable") || $dks<legacy_get_module_setting("dkbed")) {
						output("You will not be able to purchase all types of furniture until you have excelled at killing the `@Green Dragon`^.");
						if (legacy_get_module_setting("perdk")==1) output("In Addition:");
					}
					if (legacy_get_module_setting("perdk")==1) output("You may only purchase one of each type of furniture per dragon kill, so choose wisely.");
				}
			}else{
				output("`%'You don't seem to have any dwellings in this city that are completed.  Please feel free to stop by when you've completed a dwelling here.'");
			}
		}
	}
	if ($op=="review"){
		legacy_addnav("Store Entrance","runmodule.php?module=furniture&loc=store&op=enter");
		$sql = "SELECT name,type FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$name = $row['name'];
		if($name == "") $name = legacy_translate_inline("Unnamed");
		$type = $row['type'];
		$ctype = legacy_translate_inline(legacy_get_module_setting("dwname",$row['type']));
		for ($i = 0; $i < 8; $i++){
			$j=legacy_num($i)+1;
			if ($type==legacy_get_module_setting("modulename".$j)) $a=$j;
		}
		$c="c".$a;
		$t="t".$a;
		$b="b".$a;
		$perdk=legacy_get_module_setting("perdk");
		if ($$c==0 && $$t==0 && $$b==0) output("`%'As I mentioned earlier, a %s`% can't support any furniture.'`n`n",$ctype);
		else {
			if (legacy_get_module_objpref("dwellings",$dwid,"chair")>0 || legacy_get_module_objpref("dwellings",$dwid,"table")>0 || legacy_get_module_objpref("dwellings",$dwid,"bed")>0){
				output("`#You recall what furnishings are already in your %s`#:`n`n",$ctype);
				if (legacy_get_module_objpref("dwellings",$dwid,"chair")==1) output("`cBasic Chair`c");
				if (legacy_get_module_objpref("dwellings",$dwid,"chair")==2) output("`cGeneral Chair: `&%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custchair"));
				if (legacy_get_module_objpref("dwellings",$dwid,"chair")==3) output("`cHeirloom Chair: `%%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custchair"));
				if (legacy_get_module_objpref("dwellings",$dwid,"table")==1) output("`cBasic Table`c");
				if (legacy_get_module_objpref("dwellings",$dwid,"table")==2) output("`cGeneral Table: `&%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custtable"));
				if (legacy_get_module_objpref("dwellings",$dwid,"table")==3) output("`cHeirloom Table: `%%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custtable"));
				if (legacy_get_module_objpref("dwellings",$dwid,"bed")==1) output("`cBasic Bed`c");
				if (legacy_get_module_objpref("dwellings",$dwid,"bed")==2) output("`cGeneral Bed: `&%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custbed"));
				if (legacy_get_module_objpref("dwellings",$dwid,"bed")==3) output("`cHeirloom Bed: `%%s`#`c",legacy_get_module_objpref("dwellings",$dwid,"custbed"));
				output_notl("`n");
			}
			if ($perdk==1 && legacy_get_module_pref("buychair")==1 && legacy_get_module_pref("buytable")==1 && legacy_get_module_pref("buybed")==1) output("You've already purchased all the furniture this dragon kill`n`n");
			else{
				//Basic Furniture
				if ($$c==1 || $$t==1|| $$b==1){
					output("`#You look over the furniture for your %s %s`#.  Here's what's available:`n`n",$name,$ctype);
					output_notl("`c");
					$fname=legacy_translate_inline("`bFurniture`b");
					$gold=legacy_translate_inline("`bGold Cost`b");
					$gems=legacy_translate_inline("`bGem Cost`b");
					legacy_rawoutput("<table border='0' cellpadding='0'>");
					legacy_rawoutput("<tr class='trhead'><td>");
					output_notl($fname);
					legacy_rawoutput("</td><td><center>");
					output_notl($gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl($gems);
					legacy_rawoutput("</center></td></tr>");
				}
				if ($perdk==1 && legacy_get_module_pref("buychair")==1) output("You've already purchased a chair this dragon kill.");
				elseif ($$c==1){
					$gold=legacy_get_module_setting("bchairgo");
					$gems=legacy_get_module_setting("bchairge");
					legacy_rawoutput("<tr class='trlight'><td>");
					legacy_rawoutput("<a href='runmodule.php?module=furniture&loc=store&op=buy&op2=1&gold=$gold&gems=$gems&dwid=$dwid'>");
					legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=1&gold=$gold&gems=$gems&dwid=$dwid");
					legacy_addnav("Basic Furniture");
					legacy_addnav("Basic Chair","runmodule.php?module=furniture&loc=store&op=buy&op2=1&gold=$gold&gems=$gems&dwid=$dwid");
					output("Basic Chair");
					legacy_rawoutput("</a>");
					legacy_rawoutput("</td><td><center>");
					output_notl("`^%s",$gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl("`%%s",$gems);
					legacy_rawoutput("</center></td></tr>");
				}
				if ($perdk==1 && legacy_get_module_pref("buytable")==1) output("You've already purchased a table this dragon kill.");
				elseif ($$t==1 && $dks>=legacy_get_module_setting("dktable")){
					$gold=legacy_get_module_setting("btablego");
					$gems=legacy_get_module_setting("btablege");
					legacy_rawoutput("<tr class='trdark'><td>");
					legacy_rawoutput("<a href='runmodule.php?module=furniture&loc=store&op=buy&op2=2&gold=$gold&gems=$gems&dwid=$dwid'>");
					legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=2&gold=$gold&gems=$gems&dwid=$dwid");
					legacy_addnav("Basic Furniture");
					legacy_addnav("Basic Table","runmodule.php?module=furniture&loc=store&op=buy&op2=2&gold=$gold&gems=$gems&dwid=$dwid");
					output("Basic Table");
					legacy_rawoutput("</a>");
					legacy_rawoutput("</td><td><center>");
					output_notl("`^%s",$gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl("`%%s",$gems);
					legacy_rawoutput("</center></td></tr>");
				}
				if ($perdk==1 && legacy_get_module_pref("buybed")==1) output("You've already purchased a bed this dragon kill.");
				elseif ($$b==1 && $dks>=legacy_get_module_setting("dkbed")){
					$gold=legacy_get_module_setting("bbedgo");
					$gems=legacy_get_module_setting("bbedge");
					legacy_rawoutput("<tr class='trlight'><td>");
					legacy_rawoutput("<a href='runmodule.php?module=furniture&loc=store&op=buy&op2=3&gold=$gold&gems=$gems&dwid=$dwid'>");
					legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=3&gold=$gold&gems=$gems&dwid=$dwid");
					legacy_addnav("Basic Furniture");
					legacy_addnav("Basic Bed","runmodule.php?module=furniture&loc=store&op=buy&op2=3&gold=$gold&gems=$gems&dwid=$dwid");
					output("Basic Bed");
					legacy_rawoutput("</a>");
					legacy_rawoutput("</td><td><center>");
					output_notl("`^%s",$gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl("`%%s",$gems);
					legacy_rawoutput("</center></td></tr>");
				}
				if ($$c==1 || $$t==1 || $$b==1){
					legacy_rawoutput("</table>");
					output_notl("`c`n");
				}
				//Furniture Count
				$genchair=0;
				$heirchair=0;
				$gentable=0;
				$heirtable=0;
				$genbed=0;
				$heirbed=0;
				$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
				$res = db_query($sql);
				for ($i=0;$i<db_num_rows($res);$i++){
					$row = db_fetch_assoc($res);			
					$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
					if ($allprefs['cust1']==1) $genchair=legacy_num($genchair)+1;
					if ($allprefs['cust2']==1) $heirchair=legacy_num($heirchair)+1;
					if ($allprefs['cust3']==1) $gentable=legacy_num($gentable)+1;
					if ($allprefs['cust4']==1) $heirtable=legacy_num($heirtable)+1;
					if ($allprefs['cust5']==1) $genbed=legacy_num($genbed)+1;
					if ($allprefs['cust6']==1) $heirbed=legacy_num($heirbed)+1;
				}
				//General Furniture Heading
				if ((($perdk==1 && (legacy_get_module_pref("buychair")==0 || legacy_get_module_pref("buytable")==0 || legacy_get_module_pref("buybed")==0)) ||$perdk==0)&&(($genchair>0 && $$c==1)||($gentable>0 && $$t==1 && $dks>=legacy_get_module_setting("dktable"))||($genbed>0 && $$b==1 && $dks>=legacy_get_module_setting("dkbed")))) {
					output_notl("`c");
					$fname=legacy_translate_inline("`bGeneral Furniture`b");
					$gold=legacy_translate_inline("`bGold Cost`b");
					$gems=legacy_translate_inline("`bGem Cost`b");
					legacy_rawoutput("<table border='0' cellpadding='0'>");
					legacy_rawoutput("<tr class='trhead'><td>");
					output_notl($fname);
					legacy_rawoutput("</td><td><center>");
					output_notl($gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl($gems);
					legacy_rawoutput("</center></td></tr>");
				}
				//General Chair
				if ($$c==1 && $genchair>0 && (($perdk==1 && legacy_get_module_pref("buychair")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custchairgo1"))*e_rand(100,103)/100);
						$gems=legacy_num(legacy_get_module_setting("custchairge1"))+e_rand(0,1);
						$fname=$allprefs['name1'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trlight'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=4&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							output("`0Chair:");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=4&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							legacy_addnav("General Furniture");
							legacy_addnav(array("Chair: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=4&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}
				}
				//General Table
				if ($$t==1 && $gentable>0 && $dks>=legacy_get_module_setting("dktable") && (($perdk==1 && legacy_get_module_pref("buytable")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custtablego1"))*e_rand(100,105)/100);
						$gems=legacy_num(legacy_get_module_setting("custtablege1"))+e_rand(0,2);
						$fname=$allprefs['name3'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trdark'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=6&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							output("`0Table:");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=6&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_addnav("General Furniture");
							legacy_addnav(array("Table: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=6&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}
				}
				//General Bed
				if ($$b==1 && $genbed>0 && $dks>=legacy_get_module_setting("dkbed") && (($perdk==1 && legacy_get_module_pref("buybed")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custbedgo1"))*e_rand(100,110)/100);
						$gems=legacy_num(legacy_get_module_setting("custbedge1"))+e_rand(0,2);
						$fname=$allprefs['name5'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trlight'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=8&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							output("`0Bed:");
							legacy_addnav("General Furniture");
							legacy_addnav(array("Bed: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=8&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=8&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}
				}
				if ((($perdk==1 && (legacy_get_module_pref("buychair")==0 || legacy_get_module_pref("buytable")==0 || legacy_get_module_pref("buybed")==0)) ||$perdk==0)&&(($genchair>0 && $$c==1)||($gentable>0 && $$t==1 && $dks>=legacy_get_module_setting("dktable"))||($genbed>0 && $$b==1 && $dks>=legacy_get_module_setting("dkbed")))) {
					legacy_rawoutput("</table>");
					output_notl("`c`n");
				}
				//Heirloom Heading
				if ((($perdk==1 && (legacy_get_module_pref("buychair")==0 || legacy_get_module_pref("buytable")==0 || legacy_get_module_pref("buybed")==0)) ||$perdk==0)&&(($heirchair>0 && $$c==1)||($heirtable>0 && $$t==1 && $dks>=legacy_get_module_setting("dktable"))||($heirbed>0 && $$b==1 && $dks>=legacy_get_module_setting("dkbed")))){
					output_notl("`c");
					$fname=legacy_translate_inline("`bHeirloom Furniture`b");
					$gold=legacy_translate_inline("`bGold Cost`b");
					$gems=legacy_translate_inline("`bGem Cost`b");
					legacy_rawoutput("<table border='0' cellpadding='0'>");
					legacy_rawoutput("<tr class='trhead'><td>");
					output_notl($fname);
					legacy_rawoutput("</td><td><center>");
					output_notl($gold);
					legacy_rawoutput("</center></td><td><center>");
					output_notl($gems);
					legacy_rawoutput("</center></td></tr>");
				}
				//Heirloom Chair
				if (($$c==1 && $heirchair>0) && (($perdk==1 && legacy_get_module_pref("buychair")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custchairgo2"))*e_rand(100,110)/100);
						$gems=legacy_num(legacy_get_module_setting("custchairge2"))+e_rand(0,1);
						$fname=$allprefs['name2'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trlight'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=5&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							legacy_addnav("Heirloom Furniture");
							legacy_addnav(array("Chair: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=5&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							output("`0Chair:");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=5&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}
				}
				//Heirloom Table
				if (($$t==1 && $heirtable>0 && $dks>=legacy_get_module_setting("dktable")) && (($perdk==1 && legacy_get_module_pref("buybed")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custtablego2"))*e_rand(100,115)/100);
						$gems=legacy_num(legacy_get_module_setting("custtablege2"))+e_rand(0,2);
						$fname=$allprefs['name4'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trdark'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=7&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							legacy_addnav("Heirloom Furniture");
							legacy_addnav(array("Table: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=7&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							output("`0Table:");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=7&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}
				}
				//Heirloom Bed
				if (($$b==1 && $heirbed>0 && $dks>=legacy_get_module_setting("dkbed")) && (($perdk==1 && legacy_get_module_pref("buybed")==0)||$perdk==0)){
					$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
					$res = db_query($sql);
					for ($i=0;$i<db_num_rows($res);$i++){
						$row = db_fetch_assoc($res);
						$acctid=$row['acctid'];
						$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
						$gold=round(legacy_num(legacy_get_module_setting("custbedgo2"))*e_rand(100,120)/100);
						$gems=legacy_num(legacy_get_module_setting("custbedge2"))+e_rand(0,3);
						$fname=$allprefs['name6'];
						if ($fname>""){
							legacy_rawoutput("<tr class='trlight'><td>");
							legacy_rawoutput("<a href=\"runmodule.php?module=furniture&loc=store&op=buy&op2=9&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid\">",true);
							legacy_addnav("Heirloom Furniture");
							legacy_addnav(array("Bed: %s", $fname),"runmodule.php?module=furniture&loc=store&op=buy&op2=9&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							output("`0Bed:");
							output_notl($fname);
							legacy_rawoutput("</a>");
							legacy_addnav("","runmodule.php?module=furniture&loc=store&op=buy&op2=9&gold=$gold&gems=$gems&dwid=$dwid&acctid=$acctid");
							legacy_rawoutput("</td><td><center>");
							output_notl("`^%s",$gold);
							legacy_rawoutput("</center></td><td><center>");
							output_notl("`%%s",$gems);
							legacy_rawoutput("</center></td></tr>");
						}
					}			
				}
				if ((($perdk==1 && (legacy_get_module_pref("buychair")==0 || legacy_get_module_pref("buytable")==0 || legacy_get_module_pref("buybed")==0)) ||$perdk==0)&&(($heirchair>0 && $$c==1)||($heirtable>0 && $$t==1 && $dks>=legacy_get_module_setting("dktable"))||($heirbed>0 && $$b==1 && $dks>=legacy_get_module_setting("dkbed")))){
					legacy_rawoutput("</table>");
					output_notl("`c`n");		
				}
			}
		}
	}
	if ($op=="buy"){
		$sql = "SELECT name,type FROM ".db_prefix("dwellings")." WHERE dwid=$dwid";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$name = $row['name'];
		if($name == "") $name = legacy_translate_inline("Unnamed");
		$type = $row['type'];
		$ctype = legacy_translate_inline(legacy_get_module_setting("dwname",$row['type']));
		if($op2==1 || $op2==2 || $op2==3) {
			if($op2==1) $item="chair";
			if($op2==2) $item="table";
			if($op2==3) $item="bed";
			$quality=1;
		}else{
			if ($op2==4) $item="that General Chair";
			if ($op2==5) $item="that General Table";
			if ($op2==6) $item="that General Bed";
			if ($op2==7) $item="that Heirloom-Quality Chair";
			if ($op2==8) $item="that Heirloom-Quality Table";
			if ($op2==9) $item="that Heirloom-Quality Bed";
			$quality="quality";
		}
		if (legacy_get_module_objpref("dwellings",$dwid,$item)==$quality) output("`%'Well, it seems like you've had a basic %s`% delivered to your %s`% already. Perhaps you'd like to look at some other furniture?",$item,$ctype);
		elseif ($session['user']['gold']>=$gold && $session['user']['gems']>=$gems){
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gems);	
			if ($op2>3){
				//make $quality correlate with general (2) or heirloom (3) for the buyer's dwelling preference
				if ($op2==4 || $op2==6 || $op2==8) $quality=2;
				if ($op2==5 || $op2==7 || $op2==9) $quality=3;
				//make $furnitem correlate with the type of furniture to set the buyer's dwelling preference 
				if($op2==4 || $op2==5){
					$furnitem="chair";
					legacy_set_module_pref("buychair",1);
				}
				if($op2==6 || $op2==7){ 
					$furnitem="table";
					legacy_set_module_pref("buytable",1);
				}
				if($op2==8 || $op2==9){
					$furnitem="bed";
					legacy_set_module_pref("buybed",1);
				}
				//make op2 correlate with the custom item number from the Wood Shop Module
				$op2=legacy_num($op2)-3;
				//This is the customized name of the piece of furniture that was sold
				$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
				$item=$allprefs['name'.$op2];
				//Set the buyer's dwelling furniture type to the purchased type
				legacy_set_module_objpref("dwellings",$dwid,$furnitem,$quality);
				//Set the buyer's dwelling furniture name to the purchased type
				legacy_set_module_objpref("dwellings",$dwid,"cust".$furnitem,$item);
				$storename=legacy_get_module_setting("storename");
				if (legacy_get_module_pref("user_stat","jobs",$acctid)==1){
					require_once("lib/systemmail.php");
					$subj = sprintf("Successful Furniture Sale");
					$body = sprintf("`&`cCongratulations!!`c`n%s`6 recently purchased your `&%s`6 from the %s`6.",$session['user']['name'],$item,$storename);
					systemmail($acctid,$subj,$body);
				}
				//Reset the seller's furniture type to 0 and clear the furniture name that was sold to 0 in the Wood shop Module
				$allprefs['cust'.$op2]=0;
				$allprefs['name'.$op2]="";
				legacy_set_module_pref('allprefs',serialize($allprefs),'jobs',$acctid);
			}else{
				legacy_set_module_objpref("dwellings",$dwid,$item,$quality);
				if ($op2==1) legacy_set_module_pref("buychair",1);
				if ($op2==2) legacy_set_module_pref("buytable",1);
				if ($op2==3) legacy_set_module_pref("buybed",1);
			}
			output("`%'That sounds like an excellent addition to your %s`%.  I will have my people deliver your brand new `&%s`% to you right away. If you have any other needs, please feel free to peruse our showroom once again.'",$ctype,$item);
		}else output("`%'Unfortunately, you don't have enough money on hand to purchase a %s`%.  Please come back when you have more funds.'",$item);
		legacy_addnav("Store Entrance","runmodule.php?module=furniture&loc=store&op=enter");
	}
}
page_footer();

?>