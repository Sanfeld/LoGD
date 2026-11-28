<?php
require_once("modules/prankstore/prankstore_func.php");
global $session;
$op = httpget("op");
$op2 = httpget("op2");
$op3 = httpget("op3");
$op4 = httpget("op4");
$storename=legacy_get_module_setting("storename");
page_header("%s",legacy_color_sanitize($storename));
$owner=legacy_get_module_setting("owner");
$sex=legacy_get_module_setting("sex");
$hisher=legacy_translate_inline($sex?"his":"her");
if ($op=="enter") {
	output("`c`b%s`b`c`n",$storename);
	if (legacy_get_module_pref("pranker")==0){
		output("You walk up to a store and look at the door.  It's painted with over a hundred different colors as if it was covered with the discarded paints of a kindergarten class.");
		output("A sign on the door says `^'Wet Paint'`0 and you tempt fate by running your finger across the door. Nope, no wet paint here. Either the sign is very old or someone's trying to be funny.");
		legacy_addnav("Enter the Store","runmodule.php?module=prankstore&op=door&op2=5");
	}elseif (legacy_get_module_pref("pranker")==19){
		output("You approach the door with a bit of apprehension, knowing that %s`0 can be quite the trickster.",$owner);
		output("What would you like to do?");
		legacy_addnav("Ring the Bell","runmodule.php?module=prankstore&op=door&op2=1");
		legacy_addnav("Turn the Doorknob","runmodule.php?module=prankstore&op=door&op2=2");
		legacy_addnav("Push Open the Door","runmodule.php?module=prankstore&op=door&op2=3");
		legacy_addnav("Crawl Through the Doggie Door","runmodule.php?module=prankstore&op=door&op2=4");
	}elseif (legacy_get_module_pref("pranker")==20){
		output("You roll your eyes at all the little tricks to getting into the store and walk in without a problem.");
		legacy_addnav("Enter","runmodule.php?module=prankstore&op=shop");
	}else{
		output("You remember that you've already purchased a prank today.  You'll have to wait until the newday before you can buy another one.");
	}
}

if ($op=="door"){
	output("`c`b%s`b`c`n",$storename);
	$chance=e_rand(1,(6*legacy_num($op2)));
	//spray with water to lose 1 charm
	if ($op2==1){
		output("You get hit in the face with a spray of water.");
		if ($chance==1) prankstore_water();
		else output("Luckily, nobody notices.");
		output("`n`nYou push the door open to enter the store.");
	//Turn the nob to lose 10% of hp
	}elseif($op2==2){
		output("You reach for the door knob and feel an electric charge shoot through your arm.");
		if ($chance==1) prankstore_shock();
		else output("You jerk your hand back quick enough to avoid getting hurt.");
		output("`n`nYou push the door open to enter the store.");
	//Push the door to lose 250 gold
	}elseif($op2==3){
		output("You decide to just open the door and feel a bellows blow a huge puff of air");
		if ($chance==1) prankstore_bellows();
		else output("that hits your hand.  It tickles, but doesn't do anything else to you.");
		output("`n`nYou push the door open to enter the store.");
	//Crawl through the window to lose 1 gem
	}elseif($op2==4){
		output("Thinking that the safest way to enter this wacky store is through the doggie door, you start to crawl in.");
		if ($chance==1) prankstore_doggiedoor();
		output("Now this is a noble way to enter a store!");
		output("`n`nYou enter the store with grace.");
	//First time through one of those 4 happens
	}elseif($op2==5){
		switch(e_rand(1,10)){
			case 1: case 2: case 3: case 4:
				output("You ring the bell to be let in and you're blasted by a stream of water.`n`n");
				prankstore_water();
				output("`n`nYou push the door open to enter the store.");
			break;
			case 5: case 6: case 7:
				output("You reach for the door knob and feel an electric charge shoot through your arm.");
				prankstore_shock();
				output("`n`nYou push the door open to enter the store.");
			break;
			case 8: case 9:
				output("You open the door and feel a bellows blow a huge puff of air");
				prankstore_bellows();
				output("`n`nYou push the door open to enter the store.");
			break;
			case 10:
				output("Thinking that the safest way to enter this wacky store is through the doggie door, you start to crawl in.");
				prankstore_doggiedoor();
				output("Now this is a noble way to enter a store!");
				output("`n`nYou enter the store with grace.");
			break;
		}
	}
	legacy_set_module_pref("pranker",20);
	legacy_addnav("Continue","runmodule.php?module=prankstore&op=shop");
}
if ($op=="shop"){
	output("`c`b%s`b`c`n",$storename);
	for ($i = 1; $i < 19; $i++){
		$res=legacy_get_module_setting("result".$i);
		if (legacy_get_module_setting($res."prank".$i)>"" || legacy_get_module_setting("result".$i)==0) $total++;
		if (legacy_get_module_setting("prankon".$i)>"0"|| legacy_get_module_setting("result".$i)==0) $used++;
	}
	legacy_addnav("Refresh","runmodule.php?module=prankstore&op=shop");
	if ($total==0){
		output("The shopkeeper looks at you with sadness. `#'I'm sorry.  I'm expecting to receive a shipment of quality pranks but it hasn't arrived yet.  Please check back later.'");
	}elseif($used>=$total){
		output("The shopkeeper looks at you and throws %s hands up. `#'Well, I've already sold my last quality prank for the day.  Please stop by early tomorrow and you can get a crack at the pranks first thing.'",$hisher);
	}else{
		output("The shopkeeper looks at you with a calm serenity. `#'Well, what can I help you with today? Pick carefully, because I don't offer refunds. Some pranks are more rare than others and therefore may not be available everyday. Pranks last a day and you can only purchase one prank per day.'`n`n");
		output("'Each prank can only be pulled once per day, and once I've run out of pranks then that's it.'`n`n`0");
		for ($i = 1; $i < 4; $i++){
			$yomres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usedyom++;
			if (legacy_get_module_setting($yomres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $yomprank++;
		}
		if ($usedyom<$yomprank){
			output("`b`c`^Send a YoM to EVERYONE`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("Message");
			legacy_rawoutput("<center/></td></tr>");
			for ($i = 1; $i < 4; $i++){
				$mesres=legacy_get_module_setting("result".$i);
				if (legacy_get_module_setting($mesres."prank".$i)>"" && legacy_get_module_setting("prankon".$i)==0 && $mesres>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_rawoutput("</a></center></td><td>");
					if ($i==1) $mail=legacy_translate_inline("You're weaker than");
					elseif ($i==2) $mail=legacy_translate_inline("Your mother is so old that");
					else $mail=legacy_translate_inline("You are dumber than");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("%s %s.",$mail,legacy_get_module_setting($mesres."prank".$i));
					legacy_rawoutput("</a></td></tr>"); 
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
				}
			}
			legacy_rawoutput("</table>");
			output_notl("`n`n");
		}
		for ($i = 4; $i < 7; $i++){
			$newsres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usednews++;
			if (legacy_get_module_setting($newsres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $newsprank++;
		}
		if ($usednews<$newsprank){
			output("`b`c`^Report in the News`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("News");
			legacy_rawoutput("</center></td></tr>");
			for ($i = 4; $i < 7; $i++){
				$tonewsres=legacy_get_module_setting("result".$i);
				if (legacy_get_module_setting($tonewsres."prank".$i)<>"" && legacy_get_module_setting("prankon".$i)==0 && $tonewsres>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_rawoutput("</a></center></td><td>");
					if ($i==4) $report=legacy_translate_inline("You have a horrible disease: ");
					elseif ($i==5) $report=legacy_translate_inline("You were seen");
					else $report=legacy_translate_inline("You were seen");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("%s %s.",$report,legacy_get_module_setting($tonewsres."prank".$i));
					legacy_rawoutput("</a></td></tr>"); 
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
				}
			}
			legacy_rawoutput("</table>");
			output_notl("`n`n");
		}
		for ($i = 7; $i < 10; $i++){
			$scrollres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usedscroll++;
			if (legacy_get_module_setting($scrollres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $scrollprank++;
		}
		if ($usedscroll<$scrollprank){
			output("`b`c`^Scroll in the Village`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("Scrolling Message");
			legacy_rawoutput("</center></td></tr>");
			for ($i = 7; $i < 10; $i++){
				$scrores=legacy_get_module_setting("result".$i);
				//output("Prank: %s . prankon: %s . Result: %s`n",get_module_setting($scrores."prank".$i),get_module_setting("prankon".$i),$scrores);
				if (legacy_get_module_setting($scrores."prank".$i)>"" && legacy_get_module_setting("prankon".$i)==0 && $scrores>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_rawoutput("</a></center></td><td>");
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
					if ($i==7) $scrolling=legacy_translate_inline("You have");
					elseif ($i==8) $scrolling=legacy_translate_inline("You were seen");
					else $scrolling=legacy_translate_inline("You");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$scroll");
					output("%s %s.",$scrolling,legacy_get_module_setting($scrores."prank".$i));
					legacy_rawoutput("</a></td></tr>");
				}
			}
			legacy_rawoutput("</table>");
			output_notl("`n`n");
		}
		for ($i = 10; $i < 13; $i++){
			$weaponres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usedweapon++;
			if (legacy_get_module_setting($weaponres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $weaponprank++;
		}
		if ($usedweapon<$weaponprank){
			output("`b`c`^Change Their Weapon for a Day To:`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("Weapon");
			legacy_rawoutput("</center></td></tr>");
			for ($i = 10; $i < 13; $i++){
				$weapres=legacy_get_module_setting("result".$i);
				if (legacy_get_module_setting($weapres."prank".$i)>"" && legacy_get_module_setting("prankon".$i)==0 && $weapres>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
					legacy_rawoutput("</a></center></td><td>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("%s",legacy_get_module_setting($weapres."prank".$i));
					legacy_rawoutput("</a></td></tr>"); 
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
				}
			}
			legacy_rawoutput("</table>");
			output_notl("`n`n");
		}
		for ($i = 13; $i < 16; $i++){
			$vitalres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usedvital++;
			if (legacy_get_module_setting($vitalres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $vitalprank++;
		}
		if ($usedvital<$vitalprank){
			output("`b`c`^Give Fake Vital Information`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("Vital");
			legacy_rawoutput("</center></td></tr>");
			for ($i = 13; $i < 16; $i++){
				$vitpres=legacy_get_module_setting("result".$i);
				if (legacy_get_module_setting($vitpres."prank".$i)>"" && legacy_get_module_setting("prankon".$i)==0 && $vitpres>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_rawoutput("</a></center></td><td>");
					if ($i==13) $vitaldisp=legacy_translate_inline("Bowel Movement:");
					elseif ($i==14) $vitaldisp=legacy_translate_inline("Back Hair:");
					else $vitaldisp=legacy_translate_inline("Potency:");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
					output("%s %s",$vitaldisp,legacy_get_module_setting($vitpres."prank".$i));
					legacy_rawoutput("</a></td></tr>"); 
				}
			}
			legacy_rawoutput("</table>");
			output_notl("`n`n");
		}
		for ($i = 16; $i < 19; $i++){
			$titleres=legacy_get_module_setting("result".$i);
			if (legacy_get_module_setting("prankon".$i)<>0 || legacy_get_module_setting("result".$i)==0) $usedtitle++;
			if (legacy_get_module_setting($titleres."prank".$i)<>"" || legacy_get_module_setting("result".$i)==0) $titleprank++;
		}
		if ($usedtitle<$titleprank){
			output("`b`c`^Change Their Title for a Day To:`b`c");
			legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
			legacy_rawoutput("<tr class='trhead'><td><center>");
			output("Gold");
			legacy_rawoutput("</center></td><td><center>");
			output("Weapon");
			legacy_rawoutput("</center></td></tr>");
			for ($i = 16; $i < 19; $i++){
				$titleres=legacy_get_module_setting("result".$i);
				if (legacy_get_module_setting($titleres."prank".$i)>"" && legacy_get_module_setting("prankon".$i)==0 && $titleres>0){
					legacy_rawoutput("<tr class='trlight'><td><center>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("`^%s",legacy_get_module_setting("cost".$i));
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
					legacy_rawoutput("</a></center></td><td>");
					legacy_rawoutput("<a href='runmodule.php?module=prankstore&op=buy&op2=$i'>");
					output("%s",legacy_get_module_setting($titleres."prank".$i));
					legacy_rawoutput("</a></td></tr>"); 
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$i");
				}
			}
			legacy_rawoutput("</table>");
			output("`i`b`c`\$WARNING:`^`b If a player has a customized title you will NOT be able to change that.  There are no refunds.`i`c");
			output_notl("`n`n");
		}
	}
}
if ($op=="buy"){
	output("`c`b%s`b`c`n",$storename);
	$cost=legacy_get_module_setting("cost".$op2);
	if ($op3==""){
		if ($session['user']['gold']<$cost){
			output("`#'Whoa there %s.  You don't have enough gold to play that prank.  Maybe you should pick a prank within your means.'",legacy_translate_inline($session['user']['sex']?"cowgirl":"cowboy"));
			legacy_addnav("Store Front","runmodule.php?module=prankstore&op=shop");
		}elseif (legacy_get_module_setting("prankon".$op2)>0){
			output("`#'Whoops.  It looks like someone already purchased that prank while you were staring at the paint drying.  Try a different prank.'");
			legacy_addnav("Store Front","runmodule.php?module=prankstore&op=shop");
		}else{
			output("%s`0 takes `^%s gold`0 from you. `#'Well, now you just have to pick who you're going to pull this prank on!'`n`n",$owner,$cost);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
			$op3=1;
		}
	}
	if ($op3==1){
		$who = httpget('who');
		if ($who==""){
			legacy_blocknav("village.php");
			$subop = httpget('subop');
			if ($subop!="search"){
				output("`#'Who would you like to pull this prank on?'");
				$search = legacy_translate_inline("Search");
				legacy_rawoutput("<form action='runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
				legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&subop=search");
				legacy_rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
			}else{
				legacy_addnav("Search Again","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1");
				$search = "%";
				$name = httppost('name');
				for ($i=0;$i<strlen($name);$i++){
					$search.=substr($name,$i,1)."%";
				}
				$sql = "SELECT name,acctid FROM " . db_prefix("accounts") . " WHERE (locked=0 AND name LIKE '$search') ORDER BY level DESC";
				$result = db_query($sql);
				$max = db_num_rows($result);
				if ($max==0){
					output("`#'Actually, I don't know of anyone with that name.  You should try someone else.'");
					$search = legacy_translate_inline("Search");
					legacy_rawoutput("<form action='runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
					legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&subop=search");
					legacy_rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
				}else{
					output("`#'Okay, this is the list of people I've come up with that you can pick from.'`n`n");
					if ($max > 100) {
						output("`#'The only problem is that there are too many names to pick from. I'll let you choose from the first couple.'`n`n");
						$max = 100;
					}
					legacy_rawoutput("<table cellpadding='3' cellspacing='0' align='center' border='0'>");
					legacy_rawoutput("<tr class='trhead'><td><center>".legacy_translate_inline("Name")."</center></td></tr>");
					for ($i=0;$i<$max;$i++){
						$row = db_fetch_assoc($result);
						$id=$row['acctid'];
						legacy_rawoutput("<tr><td><a href='runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&who=".rawurlencode($row['acctid'])."'>");
						output_notl("%s", $row['name']);
						legacy_rawoutput("</a></td></tr>");
						legacy_addnav("","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1&who=".rawurlencode($row['acctid']));
					}
					legacy_rawoutput("</table>");
					output("`n`i`^`bNote:`b Title Changes will only work on players who do not have a customized title.  Please purchase with care as there are no refunds.`i");
				}
			}
		}else{
			$sql = "SELECT name,weapon,title,login,ctitle FROM " . db_prefix("accounts") . " WHERE acctid='$who'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$name = $row['name'];
			$weapon= $row['weapon'];
			$title= $row['title'];
			$ctitle= $row['ctitle'];
			if ($who==$session['user']['acctid']){
				legacy_blocknav("village.php");
				output("`#'Yeah, that's hilarious.  PicK yourself to pull the prank on. Ha ha.  That's a knee-slapper.  I've never heard THAT one before.'");
				output("`n`n'NOT! Try someone else.'");
				legacy_addnav("Search Again","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1");
			}elseif ($op2>=16 && $ctitle>""){
				output("`#'Like I said, you can't change someone's title who has a customized title.  You'll have to pick someone else.'");
				legacy_addnav("Search Again","runmodule.php?module=prankstore&op=buy&op2=$op2&op3=1");
				legacy_blocknav("village.php");
			}else{
				if (legacy_get_module_setting("prankon".$op2)>0){
					output("`#'Well, this is bad news.  Unfortunately, someone's already picked that prank while you were picking your victim.  I'll give you your money back and you can pick something else.'");
					$cost=legacy_get_module_setting("cost".$op2);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
					legacy_addnav("Store Front","runmodule.php?module=prankstore&op=shop");
				}elseif ($op2>9 && $op2<13 && $weapon==legacy_get_module_setting ("weap","penguin")){

/////`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword"){

					output("`#'I'm sorry, but you can't pull that prank on this player. The weapon they carry is too powerful to rename through one of my simple prank spells.");
					output("I'm going to give you a refund on your purchase.  Please pick a different prank or person.'");
					$cost=legacy_get_module_setting("cost".$op2);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
					legacy_addnav("Store Front","runmodule.php?module=prankstore&op=shop");
				}elseif ($op2>9 && $op2<13 && ($who==legacy_get_module_setting("prankon10") || $who==legacy_get_module_setting("prankon11") || $who==legacy_get_module_setting("prankon12"))){
					output("`#'I'm sorry, but a person can only have that prank pulled on them once a day, and %s`# has already had that done to them today.  Please try another prank.",$name);
					output("`n`n`0You get a refund on your money.");
					$cost=legacy_get_module_setting("cost".$op2);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
					legacy_addnav("Store Front","runmodule.php?module=prankstore&op=shop");
				}else{
					legacy_set_module_setting("prankon".$op2,$who);
					legacy_increment_module_pref("totalpranks",1);
					legacy_blocknav("runmodule.php?module=prankstore&op=leave&op2=$op2");
					if ($op2<=3){
						require_once("lib/systemmail.php");
						$sql = "SELECT acctid FROM " . db_prefix("accounts");
						$result = db_query($sql);
						$staff= legacy_get_module_setting("frwhosend");
						for ($i=0;$i<db_num_rows($result);$i++){
							$row = db_fetch_assoc($result);
							$id = $row['acctid'];
							if ($op2==1){
								$res1=legacy_get_module_setting("result1");
								$body=sprintf("`#This just in:`n`n`^%s`# is weaker than %s`#!!`n`n`n`n`)(You may turn off these notices in your Preferences)",$name,legacy_get_module_setting($res1."prank1"));
								$subj = sprintf("`^Exciting News Flash!");
							}elseif ($op2==2){
								$res2=legacy_get_module_setting("result2");
								$body=sprintf("`#This just in:`n`n`^%s's`# mother is so old that %s`#!!`n`n`n`n`)(You may turn off these notices in your Preferences)",$name,legacy_get_module_setting($res2."prank2"));
								$subj = sprintf("`^New Record Set!");
							}else{
								$res3=legacy_get_module_setting("result3");
								$body=sprintf("`#This just in:`n`n`^%s`# is dumber than %s`#!!`n`n`n`n`)(You may turn off these notices in your Preferences)",$name,legacy_get_module_setting($res3."prank3"));
								$subj = sprintf("`^Breaking News!");							
							}
							if (legacy_get_module_pref("user_prank","prankstore",$id)==0) systemmail($id,$subj,$body);
						}
						output("`#'Your message has been sent to everyone in the kingdom. Nicely done!");
					}elseif($op2<=6){
						if ($op2==4){
							$res4=legacy_get_module_setting("result4");
							legacy_addnews("`n`n`n`b%s`^ has a horrible disease: `% %s!`b`n`n`n",$name,legacy_get_module_setting($res4."prank4"));
						}elseif ($op2==5){
							$res5=legacy_get_module_setting("result5");
							legacy_addnews("`n`n`n`b%s`^ was seen %s!`b`n`n`n",$name,legacy_get_module_setting($res5."prank5"));
						}else{
							$res6=legacy_get_module_setting("result6");
							legacy_addnews("`n`n`n`b%s`^ was seen %s!`b`n`n`n",$name,legacy_get_module_setting($res6."prank6"));
						}
						output("`#'Go ahead and check the news... I think you'll like this one!");
					}elseif($op2<=9){
						output("`#'Yes, that's a popular one.  Go ahead and check the village square.  I think you'll be pleasantly suprised by the results.");
					}elseif($op2<=12){
						for ($i = 10; $i < 13; $i++){
							if ($i==$op2){
								$weaponnote=legacy_get_module_setting("result".$i);
								$weaponprank=legacy_get_module_setting($weaponnote."prank".$i);
								legacy_set_module_setting("weapon".$i,$weapon);
								output("`#'You should see them running around wielding a `^%s`#! It's quite a laugh!",$weaponprank);
							}
						}
						$sql = "UPDATE " . db_prefix("accounts") . " SET weapon='$weaponprank' WHERE acctid='$who'";
						db_query($sql);
					}elseif($op2<=15){
						output("`#'I think that's my favorite prank.  Let's just hope they notice before the new day comes!");
					}else{
						for ($i = 16; $i < 19; $i++){
							if ($i==$op2){
								$titlenote=legacy_get_module_setting("result".$i);
								$newtitle=legacy_get_module_setting($titlenote."prank".$i);
								legacy_set_module_setting("title".$i,$title);
								output("`#'I hope this works. You have changed `^%s`^'s`# title to `^%s`#.  Remember, it only works if they don't have a custom title!",$name,$newtitle);
							}
						}
						//From Lonny's Code from Lonny's Castle
						require_once("lib/names.php");
						require_once("lib/titles.php");
						//output("`nHere's the Saved title: %s`n",$newtitle);
						$newname = str_replace($title,$newtitle,$row['name']);
						$newtitle = str_replace($title,$newtitle,$row['title']);
						//output("`nHere's the str replace newname: %s`n",$newname);
						//output("`nHere's the str replace newtitle: %s`n",$newtitle);
						$sql2 = ("UPDATE ".db_prefix("accounts")." SET title=\"$newtitle\" WHERE login = '".$row['login']."'");
						db_query($sql2);
						if ($row['ctitle'] == ""){
							$sql2 = ("UPDATE ".db_prefix("accounts")." SET name=\"$newname\" WHERE login = '".$row['login']."'");
							db_query($sql2);
						}
					}
					output("Just a reminder, you can't pull any more pranks today.'");
					legacy_addnews("`^Someone just made a purchase from the Prankatorium.");
					legacy_set_module_pref("pranker",$op2);
				}
			}
		}
		legacy_addnav("Leave","runmodule.php?module=prankstore&op=leave&op2=$op2");
	}
}
if ($op=="leave"){
	output("`c`b%s`b`c`n",$storename);
	output("`#'No problem. Why don't you stop by when you're ready to purchase something.'`0 You get your money back.");
	legacy_addnav("Back to Storefront","runmodule.php?module=prankstore&op=shop");
	$cost=legacy_get_module_setting("cost".$op2);
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
}
if ($op == "hof") {
	page_header("Hall of Fame");
	$pp = 40;
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'prankstore' AND setting = 'totalpranks' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$sql = "SELECT prefs.value, users.name FROM ".db_prefix("module_userprefs")." AS prefs , ".db_prefix("accounts")." AS users WHERE acctid = userid AND modulename = 'prankstore' AND setting = 'totalpranks' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$totalpranks = legacy_translate_inline("Pranks Pulled");
	$none = legacy_translate_inline("No Pranks PUlled");
	output("`b`c`@Most Mischievous Pranksters`c`b`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$totalpranks</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		for($i = $pageoffset; $i < $cond && $count; $i++) {
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				legacy_rawoutput("<tr class='trhilight'><td>");
			}else{
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
			}
			$j=legacy_num($i)+1;
			output_notl("$j.");
			legacy_rawoutput("</td><td>");
			output_notl("`&%s`0",$row['name']);
			legacy_rawoutput("</td><td>");
			output_notl("`c`b`Q%s`c`b`0",$row['value']);
			legacy_rawoutput("</td></tr>");
        }
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=prankstore&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Return");
	legacy_addnav("Back to HoF", "hof.php");
}
villagenav();
page_footer();
?>