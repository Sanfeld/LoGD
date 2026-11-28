<?php
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$op3 = httpget('op3');
	$mybet=$_POST['mybet'];
	if ($mybet < 1) $mybet = httpget('mybet');
	page_header("Casino");
	output("`c`b`&Black Jack`0`b`c`n`n");
	if ($op==""){
	output("`@You stroll over the the BlackJack Table.`n`n");
	output("`2The dealer gives you a sideways glance.  He mumbles so low you have a hard time hearing.`n");
	output("`#\"The house limit is 500 gold... please place a bet if you would like to play, otherwise ");
	output("get away from my table.\"`n");
	$op="placebet";
	}
	if ($op=="placebet"){
	legacy_addnav("Play Something Else","runmodule.php?module=pqcasino");
	output("`@How much would you like to bet?`n"); 
	output("<form action='runmodule.php?module=blackjack&op=mybet' method='POST'><input name='mybet' id='mybet'><input type='submit' class='button' value='place your bet'></form>",true); 
	output("<script language='JavaScript'>document.getElementById('bet').focus();</script>",true); 
	legacy_addnav("","runmodule.php?module=blackjack&op=mybet");
	}
	
	if ($op=="mybet"){
		if ($mybet > $session['user']['gold']){
			output("`4You do not have %s gold.`n",$mybet);
			legacy_addnav("Continue","runmodule.php?module=blackjack&op=placebet");
		}elseif ($mybet < 1){
			output("`4You must place a bet to play!`n");
			legacy_addnav("Continue","runmodule.php?module=blackjack&op=placebet");
		}elseif ($mybet > 500){
			output("`4House limit is 500 gold, your bet is accepted as 500 gold.`n");
			$mybet=500;
			$op="shuffle"; 
		}else{
			$op="shuffle";
		}
	}
	
	if ($op=="shuffle"){
		$cards = array(
			"2ofdiamonds",
			"3ofdiamonds",
			"4ofdiamonds",
			"5ofdiamonds",
			"6ofdiamonds",
			"7ofdiamonds",
			"8ofdiamonds",
			"9ofdiamonds",
			"10ofdiamonds",
			"jackofdiamonds",
			"queenofdiamonds",
			"kingofdiamonds",
			"aceofdiamonds",
			"2ofclubs",
			"3ofclubs",
			"4ofclubs",
			"5ofclubs",
			"6ofclubs",
			"7ofclubs",
			"8ofclubs",
			"9ofclubs",
			"10ofclubs",
			"jackofclubs",
			"queenofclubs",
			"kingofclubs",
			"aceofclubs",
			"2ofhearts",
			"3ofhearts",
			"4ofhearts",
			"5ofhearts",
			"6ofhearts",
			"7ofhearts",
			"8ofhearts",
			"9ofhearts",
			"10ofhearts",
			"jackofhearts",
			"queenofhearts",
			"kingofhearts",
			"aceofhearts",
			"2ofspades",
			"3ofspades",
			"4ofspades",
			"5ofspades",
			"6ofspades",
			"7ofspades",
			"8ofspades",
			"9ofspades",
			"10ofspades",
			"jackofspades",
			"queenofspades",
			"kingofspades",
			"aceofspades",
		);
		srand ((double) microtime() * 10000000);
		for ($i=0;$i<sizeof($cards);$i++) {
	      $from=rand(0,sizeof($cards)-1);
	      $old=$cards[$i];
	      $cards[$i]=$cards[$from];
	      $cards[$from]=$old;
	}    
		legacy_set_module_pref('cards',implode(",", $cards));
		$op="deal";
	}
	if ($op=="deal"){	
		if ($mybet < 1) $mybet=1;
		output("`@`cStake: %s gold`c",$mybet);
		$cards=explode(",",legacy_get_module_pref('cards'));
		for ($i=1;$i<52;$i++){
		$cardvalue[$i] = substr($cards[$i],0,1);
		if ($cardvalue[$i]=="1") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="j") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="q") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="k") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="a") $cardvalue[$i]="11";
		}
		$usercard[1]=$cards[1];
		$dealercard[1]=$cards[2];
		$usercard[2]=$cards[3];
		$dealercard[2]=$cards[4];
		legacy_set_module_pref('dealt',4);
		$dealt=legacy_get_module_pref('dealt');
		output("`n`n`2Dealers Hand: ");
	    $mycard=$dealercard[1];
	    $alttext=str_replace("of"," of ",$dealercard[1]);
	    $mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 1 is ".$alttext."\">\n");
	    legacy_rawoutput("<IMG SRC=\"images/cardback.gif\" alt=\"Dealer Card 2 is not showing\">\n");
		output("`n`n`2Your Hand: ");
	    $mycard=$usercard[1];
	    $alttext=str_replace("of"," of ",$usercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 1 is ".$alttext."\">\n");
	    $mycard=$usercard[2];
	    $alttext=str_replace("of"," of ",$usercard[2]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 2 is ".$alttext."\">\n");
	    $ucardvalue=(intval($cardvalue[1]) + intval($cardvalue[3]));
		legacy_addnav("Hit","runmodule.php?module=blackjack&op=hit&op2=$dealt&mybet=$mybet");
		legacy_addnav("Stay","runmodule.php?module=blackjack&op=stand&op2=$dealt&op3=$ucardvalue&mybet=$mybet");
	}
	
	if ($op=="hit"){	
		$mybet=$mybet;
		output("`@`cStake: %s gold`c",$mybet);
		$ace=0;
		$dealt=(legacy_num($op2) + 1);
		legacy_set_module_pref('dealt',(legacy_num(legacy_get_module_pref('dealt')) + 1));
		$cards=explode(",",legacy_get_module_pref('cards'));
		for ($i=1;$i<52;$i++){
		$cardvalue[$i] = substr($cards[$i],0,1);
		if ($cardvalue[$i]=="1") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="j") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="q") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="k") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="a") $cardvalue[$i]="11";
		}
		$usercard[1]=$cards[1];
		$dealercard[1]=$cards[2];
		$usercard[2]=$cards[3];
		$dealercard[2]=$cards[4];
		output("`n`n`2Dealers Hand: ");
	    $mycard=$dealercard[1];
	    $alttext=str_replace("of"," of ",$dealercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 1 is ".$alttext."\">\n");
	    legacy_rawoutput("<IMG SRC=\"images/cardback.gif\" alt=\"Dealer Card 2 is not showing\">\n");
		output("`n`n`2Your Hand: ");
	    $mycard=$usercard[1];
	    $alttext=str_replace("of"," of ",$usercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 1 is ".$alttext."\">\n");
	    $mycard=$usercard[2];
	    $alttext=str_replace("of"," of ",$usercard[2]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 2 is ".$alttext."\">\n");
		$ucardvalue=(intval($cardvalue[1]) + intval($cardvalue[3]));
		if ($cardvalue[1] == "11") $ace++;
		if ($cardvalue[3] == "11") $ace++;
		for ($i=5;$i<legacy_num($dealt)+1;$i++){
			$j=legacy_num($i)-2;
			$usercard[$j]=$cards[$i];
			if ($cardvalue[$i] == "11") $ace++;
			$ucardvalue= legacy_num($ucardvalue) + legacy_num(intval($cardvalue[$i]));
			$mycard=$usercard[$j];
			$alttext=str_replace("of"," of ",$usercard[$j]);
			$mycard.=".gif";
	    	legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card ".$j." is ".$alttext."\">\n");
			for ($j = 0; $j < 4; $j++){
 				if ($ucardvalue > 21 and $ace > 0){
			      $ucardvalue= legacy_num($ucardvalue) - legacy_num(10);
			      $ace--;
			  }
			}
	    }
		if ($ucardvalue > 21){
			$op = "bust";
		}else{
			output("`n");
		}
		if ($op <> "bust"){
		legacy_addnav("Hit","runmodule.php?module=blackjack&op=hit&op2=$dealt&mybet=$mybet");
		legacy_addnav("Stay","runmodule.php?module=blackjack&op=stand&op2=$dealt&op3=$ucardvalue&mybet=$mybet");
	}
	}
	
	if ($op=="stand"){
		$mybet=$mybet;
		output("`@`cStake: %s gold`c",$mybet);
		$ucardvalue=$op3;
		$dealt=$op2;
		$ace=0;
		$cards=explode(",",legacy_get_module_pref('cards'));
		for ($i=1;$i<52;$i++){
		$cardvalue[$i] = substr($cards[$i],0,1);
		if ($cardvalue[$i]=="1") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="j") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="q") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="k") $cardvalue[$i]="10";
		if ($cardvalue[$i]=="a") $cardvalue[$i]="11";
		}
		$usercard[1]=$cards[1];
		$dealercard[1]=$cards[2];
		$usercard[2]=$cards[3];
		$dealercard[2]=$cards[4];
		output("`n`n`2Dealers Hand: ");
	    $mycard=$dealercard[1];
	    $alttext=str_replace("of"," of ",$dealercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 1 is ".$alttext."\">\n");
	    $mycard=$dealercard[2];
	    $alttext=str_replace("of"," of ",$dealercard[2]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 2 is ".$alttext."\">\n");
	    if ($cardvalue[2] == "11") $ace++;
		if ($cardvalue[4] == "11") $ace++;
	    $dcardvalue=(legacy_num($cardvalue[2]) + legacy_num($cardvalue[4]));
		$ddealt = legacy_num($dealt) + 1;
		for ($j = 0; $j < 4; $j++) {
 				if ($dcardvalue > 21 and $ace > 0){
			      $dcardvalue= legacy_num($dcardvalue) - legacy_num(10);
			      $ace--;
			  }
			}	
		if ($dcardvalue < $ucardvalue){
			$dealercard[3]=$cards[$ddealt];
			$mycard=$dealercard[3];
			$alttext=str_replace("of"," of ",$dealercard[3]);
			$mycard.=".gif";
	    	legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 3 is ".$alttext."\">\n");
	    	$dcardvalue = legacy_num($dcardvalue) + intval($cardvalue[$ddealt]);
	    	if ($cardvalue[$ddealt] == "11") $ace++;
	    	for ($j = 0; $j < 4; $j++) {
 				if ($dcardvalue > 21 and $ace > 0){
			      $dcardvalue= legacy_num($dcardvalue) - legacy_num(10);
			      $ace--;
			  }
			}
	    	$ddealt= legacy_num($ddealt) + legacy_num(1);
		}
		if ($dcardvalue < $ucardvalue){
			$dealercard[4]=$cards[$ddealt];
			$mycard=$dealercard[4];
			$alttext=str_replace("of"," of ",$dealercard[4]);
			$mycard.=".gif";
	    	legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 4 is ".$alttext."\">\n");
	    	$dcardvalue = legacy_num($dcardvalue) + intval($cardvalue[$ddealt]);
	    	if ($cardvalue[$ddealt] == "11") $ace++;
	    	for ($j = 0; $j < 4; $j++) {
 				if ($dcardvalue > 21 and $ace > 0){
			      $dcardvalue= legacy_num($dcardvalue) - legacy_num(10);
			      $ace--;
			  }
			}
	    	$ddealt= legacy_num($ddealt) + legacy_num(1);
		}
		if ($dcardvalue < $ucardvalue){
			$dealercard[5]=$cards[$ddealt];
			$mycard=$dealercard[5];
			$alttext=str_replace("of"," of ",$dealercard[5]);
			$mycard.=".gif";
	    	legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Dealer Card 5 is ".$alttext."\">\n");
	    	$dcardvalue = legacy_num($dcardvalue) + intval($cardvalue[$ddealt]);
	    	if ($cardvalue[$ddealt] == "11") $ace++;
	    	for ($j = 0; $j < 4; $j++) {
 				if ($dcardvalue > 21 and $ace > 0){
			      $dcardvalue= legacy_num($dcardvalue) - legacy_num(10);
			      $ace--;
			  }
			}
	    	$ddealt= legacy_num($ddealt) + legacy_num(1);
		}
		if ($dcardvalue > 21){
			$op = "win";
			output("`4Bust!");
		}
		output("`n`n`2Your Hand: ");
	    $ace=0;
		$mycard=$usercard[1];
		$alttext=str_replace("of"," of ",$usercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 1 is ".$alttext."\">\n");
	    $mycard=$usercard[2];
	    $alttext=str_replace("of"," of ",$usercard[1]);
		$mycard.=".gif";
	    legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card 2 is ".$alttext."\">\n");
		$ucardvalue=(intval($cardvalue[1]) + intval($cardvalue[3]));
		if ($cardvalue[1] == "11") $ace++;
		if ($cardvalue[3] == "11") $ace++;
		for ($i=5;$i<legacy_num($dealt)+1;$i++){
			$j=legacy_num($i)-2;
			$usercard[$j]=$cards[$i];
			if ($cardvalue[$i] == "11") $ace++;
			$ucardvalue= legacy_num($ucardvalue) + legacy_num(intval($cardvalue[$i]));
			$mycard=$usercard[$j];
			$alttext=str_replace("of"," of ",$usercard[$j]);
			$mycard.=".gif";
	    	legacy_rawoutput("<IMG SRC=\"images/$mycard\" alt=\"Your Card ".$j." is ".$alttext."\">\n");
			if ($ucardvalue > 21 and $ace > 0) $ucardvalue= legacy_num($ucardvalue) - legacy_num(10);
			if ($ucardvalue > 21 and $ace > 1) $ucardvalue= legacy_num($ucardvalue) - legacy_num(10);
			if ($ucardvalue > 21 and $ace > 2) $ucardvalue= legacy_num($ucardvalue) - legacy_num(10);
			if ($ucardvalue > 21 and $ace > 3) $ucardvalue= legacy_num($ucardvalue) - legacy_num(10);
			}
	    			
		if ($ucardvalue < $dcardvalue and $dcardvalue < 22) $op = "loose";
		if ($ucardvalue > $dcardvalue and $ucardvalue < 22 and $dcardvalue < 22) $op = "win";
		if ($ucardvalue == $dcardvalue and $dcardvalue < 22) $op = "push";
	}
	
	if ($op=="bust"){
		output("`4Bust!`n");
		$op = "loose";
	}
	if ($op=="push"){
		output("`n`2Push! Playing Again.`n");
		legacy_addnav("Continue","runmodule.php?module=blackjack&op=shuffle&mybet=$mybet");
	}
	if ($op=="loose"){
		output("`n`4You loose %s gold!`n",$mybet);
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($mybet);
		if ($session['user']['gold'] >= $mybet) legacy_addnav(array("Bet %s again",$mybet),"runmodule.php?module=blackjack&op=shuffle&mybet=$mybet");
		legacy_addnav("Change your Bet","runmodule.php?module=blackjack&op=placebet");
		legacy_addnav("Play Something Else","runmodule.php?module=pqcasino");
	}
	
	if ($op=="win"){
		output("`n`3You win %s gold!`n",$mybet);
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($mybet);
		if ($session['user']['gold'] >= $mybet) legacy_addnav(array("Bet %s again",$mybet),"runmodule.php?module=blackjack&op=shuffle&mybet=$mybet");
		legacy_addnav("Change your Bet","runmodule.php?module=blackjack&op=placebet");
		legacy_addnav("Play Something Else","runmodule.php?module=pqcasino");
	}
	//I cannot make you keep this line here but would appreciate it left in.
	legacy_rawoutput("<div style=\"text-align: left;\"><a href=\"http://www.pqcomp.com\" target=\"_blank\">Blackjack by Lonny @ http://www.pqcomp.com</a><br>");
	page_footer();
?>