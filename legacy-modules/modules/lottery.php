<?php
//addnews ready
// mail ready
// translator ready

function lottery_getmoduleinfo(){
	$info = array(
		"name"=>"Cedrik's Lottery",
		"version"=>"1.0",
		"author"=>"Eric Stevens",
		"category"=>"Inn",
		"download"=>"core_module",
		"settings"=>array(
			"Village Lottery Settings,title",
			"basepot"=>"How much gold is the base pot?,int|0",
			"ticketcost"=>"How much gold does a ticket cost?,int|100",
			"percentbleed"=>"Percentage to keep for injured forest creatures,range,1,100,1|50",
			"currentjackpot"=>"Current Jackpot,int|0",
			"roundnum"=>"Lottery Round Number,viewonly|0",
			"Past Round Data,title",
			"todaysnumbers"=>"Last numbers,viewonly|0000",
			"prize"=>"Last Jackpot,int|0",
			"howmany"=>"How many people was this prize split among?,int|0",
		),
		"prefs"=>array(
			"Village Lottery User Preferences,title",
			"pick"=>"Numbers chosen,|",
			"roundnum"=>"Round the numbers were chosen in,int|0",
		)
	);
	return $info;
}

function lottery_install(){
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("inn");
	return true;
}

function lottery_uninstall(){
	return true;
}

function lottery_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		$numbers = legacy_get_module_setting("todaysnumbers");
		$n = $numbers;
		output("`n`@Today's lottery numbers are `^%s-%s-%s-%s`0`n", $n[0], $n[1], $n[2], $n[3]);
		$roundnum = legacy_get_module_setting("roundnum");
		$pround = legacy_get_module_pref("roundnum");
		if ($roundnum > $pround){
			if (legacy_get_module_pref("pick")===$numbers){
				$prize = legacy_get_module_setting("prize");
				if ($prize>"" && $pround < $roundnum){
					legacy_rawoutput("<font size='+1'>");
					output("`\$You won today's lottery!`0`n");
					legacy_rawoutput("</font>");
					output("`\$The jackpot is `^^%s`\$ gold, money that has been deposited in to your bank account!`n", $prize);
					$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) + legacy_num($prize);
					debuglog("won $prize gold on lottery");
					legacy_addnews("`@%s`@ won `^%s`@ gold in the lottery!`0",$session['user']['name'],$prize);
				}
			}
			legacy_set_module_pref("pick","");
		}
		break;
	case "newday-runonce":
		$numbers = array();
		for ($i=0; $i<4; $i++){
			$numbers[$i] = e_rand(0,9);
		}
		sort($numbers);
		legacy_set_module_setting("todaysnumbers",join("",$numbers));
		$sql = "SELECT count(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename='lottery' AND setting='pick' AND value='".join("",$numbers)."'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['c']>0){
			//split the jackpot among winners.
			$prize = round(legacy_num(legacy_get_module_setting("currentjackpot")) / legacy_num($row['c']),0);
			legacy_set_module_setting("prize",$prize);
			legacy_set_module_setting("currentjackpot",legacy_get_module_setting("basepot"));
			legacy_set_module_setting("howmany",$row['c']);
		}else{
			//the jackpot rolls over.
			legacy_set_module_setting("prize",0);
			legacy_set_module_setting("howmany",0);
		}
		legacy_set_module_setting("roundnum",legacy_num(legacy_get_module_setting("roundnum"))+1);
		break;
	case "inn":
		legacy_addnav("Things to do");
		legacy_addnav("Cedrik's Lottery","runmodule.php?module=lottery&op=store");
		break;
	}
	return $args;
}

function lottery_run(){
	global $session;
	$op = httpget("op");
	$cost = legacy_get_module_setting("ticketcost");
	$numbers = legacy_get_module_setting("todaysnumbers");
	$n = $numbers;
	$prize = legacy_get_module_setting("prize");
	$prizecount = legacy_get_module_setting("howmany");
	$jackpot = (int)legacy_get_module_setting("currentjackpot");
	$bleed = (int)legacy_get_module_setting("percentbleed");
	$roundnum = (int)legacy_get_module_setting("roundnum");
	$msg="";
	if ($op=="buy"){
		$op="store";
		httpset("op", $op);
		if ($session['user']['gold']>=$cost){
			$lotto = httppost("lotto");
			if ($lotto) {
				sort($lotto);
				legacy_set_module_pref("pick",join("",$lotto));
				legacy_set_module_pref("roundnum",$roundnum);
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
				debuglog("spent $cost on a lottery ticket");
				$jackpot = legacy_num($jackpot) + legacy_num( round(legacy_num($cost) * (100-legacy_num($bleed)) / 100,0));
				legacy_set_module_setting("currentjackpot",$jackpot);
			} else {
				$msg = legacy_translate_inline("`\$You seem to have mumbled when you requested the lottery tickets.  Please restate your numbers.`0`n`n");
			}
		}else{
			$msg = legacy_translate_inline("`\$You do not have enough to buy a lottery ticket!`0`n`n");
		}
	}
	if ($op=="store"){
		require_once("lib/villagenav.php");
		page_header("Cedrik's Lottery");
		output("Today's lottery numbers are `^%s-%s-%s-%s`7.", $n[0], $n[1], $n[2], $n[3]);
		output("The jackpot is now up to `^%s`0 gold!`n`n", $jackpot);
		if ($prize>0) {
			if ($prizecount == 1) {
				output("The winner of the last jackpot got `^%s`0 gold!`n`n", $prize);
			}  else {
				output("The %s winners of the last jackpot each got `^%s`0 gold!`n`n", $prizecount, $prize);
			}
		} else {
			output("There were no recent jackpot winners!`n`n");
		}
		$pick = legacy_get_module_pref("pick");
		if ($pick>""){
			$n = $pick;
			output("You bought a lottery ticket for tomorrow's drawing; the numbers you chose are: `^%s-%s-%s-%s`7`n`n", $n[0], $n[1], $n[2], $n[3]);
		}else{
			output("%s", $msg);
			output("Lottery tickets cost `^%s`0 gold.", $cost);
			output("If you would like to buy one for tomorrow's drawing, please choose your numbers below and click \"Buy\".");
			legacy_rawoutput("<form action='runmodule.php?module=lottery&op=buy' method='POST'>",true);
			legacy_addnav("","runmodule.php?module=lottery&op=buy");
			for ($i = 0; $i < 4; $i++) {
				$j = legacy_num($i)+1;
				if ($j == 4) $k = "buy";
				else $k = legacy_num($j)+1;
				legacy_rawoutput("<select id='lotto$j' name='lotto[$i]' onChange='document.getElementById(\"lotto$k\").focus()'>");
				for($x = 0; $x < 10; $x++) {
					legacy_rawoutput("<option value='$x'>$x</option>");
				}
				legacy_rawoutput("</select>");
			}
			$b = legacy_translate_inline("Buy");
			legacy_rawoutput("<input type='submit' class='button' value='$b' id='lottobuy'>");
			legacy_rawoutput("</form>");
			legacy_rawoutput("<script language='JavaScript'>document.getElementById('lotto1').focus();</script>");
		}
		output("A drawing is held at the start of each game day.");
		output("If the numbers you chose match, in any order, you win the jackpot for the day!");
		output("If no one matches the jackpot on a particular day, the sum will roll over for the following game day.");
		output("A portion of the proceeds of the lottery go to help injured forest creatures.");
		legacy_addnav("Return");
		legacy_addnav("I?Return to the Inn","inn.php");
		villagenav();
		page_footer();
	}
}
?>
