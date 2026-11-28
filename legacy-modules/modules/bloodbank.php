<?php
// addnews ready
// mail ready
// translator ready

// based (loosely, very loosely) on core module bank.php
// modularized for Esoterra by Shannon Brown => SaucyWench -at- gmail -dot- com
// 8th October 2004

require_once("common.php");
require_once("lib/systemmail.php");
require_once("lib/sanitize.php");
require_once("lib/http.php");
require_once("lib/villagenav.php");

function bloodbank_getmoduleinfo(){
	$info = array(
		"name"=>"Blood Bank",
		"version"=>"2.0",
		"author"=>"E Stevens, JT Traub, S Brown",
		"category"=>"Village",
		"download"=>"core_module",
		"settings"=>array(
			"allowdep"=>"Allow deposit?,bool|0",
			"allowtx"=>"Allow Transfer?,bool|0",
			"bankloc"=>"Where does the bank appear,location|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"giventoday"=>"Has the user given blood today?,bool|0",
		)
	);
	return $info;
}

function bloodbank_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	return true;
}

function bloodbank_uninstall(){
	return true;
}

function bloodbank_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		legacy_set_module_pref("giventoday",0,"bloodbank");
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == legacy_get_module_setting("bankloc")) {
				legacy_set_module_setting("bankloc", $args['new']);
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("bankloc")) {
			tlschema($args['schemas']['marketnav']);
			legacy_addnav($args['marketnav']);
			tlschema();
			legacy_addnav("B?The Blood Bank","runmodule.php?module=bloodbank");
		}
		break;
	}
	return $args;
}

function bloodbank_run(){
	global $session;
	$op = httpget("op");
	$allowdep=legacy_get_module_setting("allowdep");
	$allowtx=legacy_get_module_setting("allowtx");
	$giventoday=legacy_get_module_pref("giventoday");
	page_header("Vladimir's Blood Bank");
	output("`^`c`bThe Blood Bank`b`c");
	$op = httpget('op');
	if ($op==""){
		checkday();
		output("`7You cautiously enter the darkened doorway, to find a vampire standing behind a counter.`n`n");
		output("`7\"`&Greetings, %s,`7\" Vladimir says with a bloody smile.",$session['user']['sex']?"Madam":"Sir");
		if ($session['user']['goldinbank']>=0){
			output("`7\"`&You have %s gold invested with us at present. ",$session['user']['goldinbank']);
		}else{
			output("`7\"`&You have a `4debt`& of `^%s gold`7 to us at present. ",abs($session['user']['goldinbank']));
		}
		output("How may I assist you today?`7\"");
	}elseif($op=="give" && $giventoday==0){
		output("`7You inform Vladimir that you'd like to give blood.");
		output("`7If it were possible for a vampire to give a warm smile, it would be the expression on Vladimir's face as you make the offer.`n`n");
		output("`7He calls his assistant, who takes you into a side room and asks you to get comfortable on the bed.");
		output("`7Your apprehension eases as you realize it isn't nearly as bad as you expected.");
		output("`7Once the collection is complete, you are given an orange juice and a cookie, and asked to stay in the waiting area for half an hour.`n`n");
		output("`7You feel really good about yourself!");
		apply_buff('bloodbank',array("name"=>"Generosity","rounds"=>20,"defmod"=>1.02));
		legacy_set_module_pref("giventoday",1);
	}elseif($op=="give" && $giventoday==1){
		output("`7You inform Vladimir that you'd like to give blood again.");
		output("Vladimir smiles, but says he'd rather not have you faint in his bank.`n`n");
		output("Perhaps you'll give blood another time.");
	}elseif($op=="transfer" && $allowtx){
		output("`7`bTransfer Money`b:`n");
		if ($session['user']['goldinbank']>=0){
			output("`7Vladimir tells you, \"`&You understand of course, you may only transfer `^%s`& gold for each level that the recipient has achieved.",getsetting("transferperlevel",25));
			$maxout = legacy_num($session['user']['level'])*legacy_num(getsetting("maxtransferout",25));
			output("And we ask that you transfer no more than `^%s`& gold each day.`7\"`n",$maxout);
			if ($session['user']['amountouttoday'] > 0) {
				output("`7He checks the book in front of him for a moment, \"`&It looks as though you've already transferred `^%s`& gold today.`7\"`n",$session['user']['amountouttoday']);
			}
			output_notl("`n");
			$preview = legacy_translate_inline("Preview Transfer");
			legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=transfer2' method='POST'>");
			output("Transfer how much: ");
			legacy_rawoutput("<input name='amount' id='amount' width='5'>");
			output_notl("`n");
			output("To: ");
			legacy_rawoutput("<input name='to'>");
			output(" (partial names are ok, you will be asked to confirm the transaction before it occurs).`n");
			legacy_rawoutput("<input type='submit' class='button' value='$preview'></form>");
			legacy_rawoutput("<script language='javascript'>document.getElementById('amount').focus();</script>");
			legacy_addnav("","runmodule.php?module=bloodbank&op=transfer2");
		}else{
			output("`7\"`7I'm sorry, I can't allow you to transfer to someone who is already in our debt, you understand.`7\"");
		}
	}elseif($op=="transfer2" && $allowtx){
		output("`7`bConfirm Transfer`b:`n");
		$string="%";
		$to = httppost('to');
		for ($x=0;$x<strlen($to);$x++){
			$string .= substr($to,$x,1)."%";
		}
		$sql = "SELECT name,login FROM " . db_prefix("accounts") . " WHERE name LIKE '".addslashes($string)."' AND locked=0 ORDER by login='$to' DESC, name='$to' DESC, login";
		$result = db_query($sql);
		$amt = abs((int)httppost('amount'));
		if (db_num_rows($result)==1){
			$row = db_fetch_assoc($result);
			$msg = legacy_translate_inline("Complete Transfer");
			legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=transfer3' method='POST'>");
			output("`7Transfer `^%s`7 to `&%s`7.",$amt,$row['name']);
			legacy_rawoutput("<input type='hidden' name='to' value='".HTMLEntities($row['login'])."'><input type='hidden' name='amount' value='$amt'><input type='submit' class='button' value='$msg'></form>",true);
			legacy_addnav("","runmodule.php?module=bloodbank&op=transfer3");
		}elseif(db_num_rows($result)>100){
			output("`7Vladimir smiles at you, and suggests that a search that broad would take all day, and that perhaps you could narrow it down for him a little.`n`n");
			$msg = legacy_translate_inline("Preview Transfer");
			legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=transfer2' method='POST'>");
			output("Transfer how much: ");
			legacy_rawoutput("<input name='amount' id='amount' width='5' value='$amt'><br>");
			output("To: ");
			legacy_rawoutput("<input name='to' value='$to'>");
			output(" (partial names are ok, you will be asked to confirm the transaction before it occurs).`n");
			legacy_rawoutput("<input type='submit' class='button' value='$msg'></form>");
			legacy_rawoutput("<script language='javascript'>document.getElementById('amount').focus();</script>",true);
			legacy_addnav("","runmodule.php?module=bloodbank&op=transfer2");
		}elseif(db_num_rows($result)>1){
			legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=transfer3' method='POST'>");
			output("`7Transfer `^%s`7 to ",$amt);
			legacy_rawoutput("<select name='to' class='input'>");
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				legacy_rawoutput("<option value=\"".HTMLEntities($row['login'])."\">".legacy_full_sanitize($row['name'])."</option>");
			}
			$msg = legacy_translate_inline("Complete Transfer");
			legacy_rawoutput("</select><input type='hidden' name='amount' value='$amt'><input type='submit' class='button' value='$msg'></form>");
			legacy_addnav("","runmodule.php?module=bloodbank&op=transfer3");
		}else{
			output("`7Vladimir's eyes dance with merriment above his sharp fangs, \"`&Perhaps you'd care to try someone who's one of our customers, since I can't seem to find that name in my records.`7\"");
		}
	}elseif($op=="transfer3" && $allowtx){
		$amt = abs((int)httppost('amount'));
		$to = httppost('to');
		output("`7`bTransfer Completion`b`n");
		if (legacy_num($session['user']['gold'])+legacy_num($session['user']['goldinbank'])<$amt){
			output("`7Vladimir regards you with a smile, \"`&How can you transfer `^%s`& gold when our bank holds only  `^%s`& for you?`7\"",$amt,legacy_num($session['user']['gold'])+legacy_num($session['user']['goldinbank']));
		}else{
			$sql = "SELECT name,acctid,level,transferredtoday FROM " . db_prefix("accounts") . " WHERE login='$to'";
			$result = db_query($sql);
			if (db_num_rows($result)==1){
				$row = db_fetch_assoc($result);
				$maxout = legacy_num($session['user']['level'])*legacy_num(getsetting("maxtransferout",25));
				$maxtfer = legacy_num($row['level'])*legacy_num(getsetting("transferperlevel",25));
				if (legacy_num($session['user']['amountouttoday'])+legacy_num($amt) > $maxout) {
					output("`7Vladimir regards you with a smile, \"`&Perhaps I did not explain clearly? We ask our customers to transfer no more than `^%s`& gold total per day.`7\"",$maxout);
				}else if ($maxtfer<$amt){
					output("`7Vladimir regards you with a smile, \"`&Perhaps I did not explain clearly? `&%s`& may only receive up to `^%s`& gold per day.`7\"",$row['name'],$maxtfer);
				}else if($row['transferredtoday']>=getsetting("transferreceive",3)){
					output("`7Vladimir regards you with a smile, \"`&Perhaps I did not explain clearly? `&%s`& has received too many transfers today, perhaps you will try tomorrow.`7\"",$row['name']);
				}else if($amt<(int)$session['user']['level']){
					output("`7Vladimir regards you with a smile, \"`&Perhaps I did not explain clearly? \"`&We ask all our customers to transfer at least as much as their level.`7\"");
				}else if($row['acctid']==$session['user']['acctid']){
					output("`7Vladimir regards you with a smile, \"`&I'd just as soon not transfer money from yourself to yourself. It's rather a silly waste of my time, wouldn't you agree?`7\"");
				}else{
					debuglog("transferred $amt gold to", $row['acctid']);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($amt);
					if ($session['user']['gold']<0){
						//withdraw in case they don't have enough on hand.
						$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) + legacy_num($session['user']['gold']);
						$session['user']['gold']=0;
					}
					$session['user']['amountouttoday']= legacy_num($session['user']['amountouttoday']) + legacy_num( $amt);
					$sql = "UPDATE ". db_prefix("accounts") . " SET goldinbank=goldinbank+$amt,transferredtoday=transferredtoday+1 WHERE acctid='{$row['acctid']}'";
					db_query($sql);
					output("`7Vladimir smiles, \"`&The transfer has been completed!`7\"");
					$subj = array("`^You have received a money transfer!`0");
					$body = array("`&%s`7 has transferred `^%s`7 gold to your bank account!",$session['user']['name'],$amt);
					systemmail($row['acctid'],$subj,$body);
				}
			}else{
				output("`7Vladimir looks up from his book and apologizes, \"`&I am sorry, I don't believe I caught that. Could you tell me again what you would like to transfer?`7\"");
			}
		}
	}elseif($op=="deposit" && $allowdep){
		output("`0");
		legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=depositfinish' method='POST'>");
		$balance = legacy_translate_inline("`7Vladimir says, \"`&You have a balance of `^%s`& gold in the bank.`7\"`n");
		$debt = legacy_translate_inline("`7Vladimir says, \"`&You have a `\$debt`& of `^%s`& gold to the bank.`7\"`n");
		output_notl($session['user']['goldinbank']>=0?$balance:$debt,abs($session['user']['goldinbank']));
		output("`7Searching through all your pockets and pouches, you calculate that you currently have `^%s`7 gold on hand.`n`n", $session['user']['gold']);
		$dep = legacy_translate_inline("`^Deposit how much?");
		$pay = legacy_translate_inline("`^Pay off how much?");
		output_notl($session['user']['goldinbank']>=0?$dep:$pay);
		$dep = legacy_translate_inline("Deposit");
		legacy_rawoutput(" <input id='input' name='amount' width=5 > <input type='submit' class='button' value='$dep'>");
		output("`n`iEnter 0 or nothing to deposit it all`i");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
		legacy_addnav("","runmodule.php?module=bloodbank&op=depositfinish");
	}elseif($op=="depositfinish" && $allowdep){
		$amount = abs((int)httppost('amount'));
		if ($amount==0){
			$amount=$session['user']['gold'];
		}
		$notenough = legacy_translate_inline("`\$ERROR: Not enough gold in hand to deposit.`n`n`^You plunk your `&%s`^ gold on the counter and declare that you would like to deposit all `&%s`^ gold of it.`n`n`7Vladimir smiles at you and suggests you recount your money.");
		$depositdebt = legacy_translate_inline("`7Vladimir records your deposit of `^%s `7gold in the book before him. \"`&Thank you, `&%s`&.  You now have a debt of `\$%s`& gold to the bank and `^%s`& gold in hand.`7\"");
		$depositbalance= legacy_translate_inline("`7Vladimir records your deposit of `^%s `7gold in the book before him. \"`&Thank you, `&%s`&.  You now have a balance of `^%s`& gold in the bank and `^%s`& gold in hand.`7\"");
		if ($amount>$session['user']['gold']){
			output_notl($notenough,$session['user']['gold'],$amount);
		}else{
			debuglog("deposited " . $amount . " gold in the bank");
			$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) + legacy_num($amount);
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($amount);
			output_notl($session['user']['goldinbank']>=0?$depositbalance:$depositdebt,$amount,$session['user']['name'], abs($session['user']['goldinbank']),$session['user']['gold']);
		}
	}elseif($op=="borrow"){
		$maxborrow = legacy_num($session['user']['level'])*legacy_num(getsetting("borrowperlevel",20));
		$borrow = legacy_translate_inline("Borrow");
		$balance = legacy_translate_inline("`7Vladimir scans through the book before him, \"`&You have a balance of `^%s`& gold in the bank.`7\"`n");
		$debt = legacy_translate_inline("`7Vladimir scans through the book before him, \"`&You have a `\$debt`& of `^%s`& gold to the bank.`7\"`n");
		legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=withdrawfinish' method='POST'>");
		output_notl($session['user']['goldinbank']>=0?$balance:$debt,abs($session['user']['goldinbank']));
		output("`7\"`&How much would you like to borrow `&%s`&?  At your level, you may borrow up to a total of `^%s`& from the bank.`7\"`n`n",$session['user']['name'], $maxborrow);
		legacy_rawoutput(" <input id='input' name='amount' width=5 > <input type='hidden' name='borrow' value='x'><input type='submit' class='button' value='$borrow'>");
		output("`n(Money will be withdrawn until you have none left, the remainder will be borrowed)");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=bloodbank&op=withdrawfinish");
	}elseif($op=="withdraw"){
		$withdraw = legacy_translate_inline("Withdraw");
		$balance = legacy_translate_inline("`7Vladimir scans through the book before him, \"`&You have a balance of `^%s`& gold in the bank.`7\"`n");
		$debt = legacy_translate_inline("`7Vladimir scans through the book before him, \"`&You have a `\$debt`& of `^%s`& gold in the bank.`7\"`n");
		legacy_rawoutput("<form action='runmodule.php?module=bloodbank&op=withdrawfinish' method='POST'>");
		output_notl($session['user']['goldinbank']>=0?$balance:$debt,abs($session['user']['goldinbank']));
		output("`7\"`&How much would you like to withdraw `&%s`&?\"`n`n",$session['user']['name']);
		legacy_rawoutput("<input id='input' name='amount' width=5 > <input type='submit' class='button' value='$withdraw'>");
		output("`n`iEnter 0 or nothing to withdraw it all`i");
		legacy_rawoutput("</form>");
		legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>");
		legacy_addnav("","runmodule.php?module=bloodbank&op=withdrawfinish");
	}elseif($op=="withdrawfinish"){
		$amount=abs((int)httppost('amount'));
		if ($amount==0){
			$amount=abs($session['user']['goldinbank']);
		}
		if ($amount>$session['user']['goldinbank'] && httppost('borrow')=="") {
			output("`\$ERROR: Not enough gold in the bank to withdraw.`^`n`n");
			output("`7Having been informed that you have `^%s`7 gold in your account, you declare that you would like to withdraw all `^%s`7 of it.`n`n", $session['user']['goldinbank'], $amount);
			output("Vladimir smiles at you and suggests you rethink your request. You realize your mistake and think you should try again.");
		}else if($amount>$session['user']['goldinbank']){
			$lefttoborrow = $amount;
			$didwithdraw = 0;
			$maxborrow = legacy_num($session['user']['level'])*legacy_num(getsetting("borrowperlevel",20));
			if ($lefttoborrow<=legacy_num($session['user']['goldinbank'])+legacy_num($maxborrow)){
				if ($session['user']['goldinbank']>0){
					output("`7You withdraw your remaining `^%s`7 gold.", $session['user']['goldinbank']);
					$lefttoborrow= legacy_num($lefttoborrow) - legacy_num($session['user']['goldinbank']);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($session['user']['goldinbank']);
					$session['user']['goldinbank']=0;
					debuglog("withdrew $amount gold from the bank");
					$didwithdraw = 1;
				}
				if (legacy_num($lefttoborrow)-legacy_num($session['user']['goldinbank']) > $maxborrow){
					if ($didwithdraw) {
						output("`7Additionally, you ask to borrow `^%s`7 gold.", $leftoborrow);
					} else {
						output("`7You ask to borrow `^%s`7 gold.", $lefttoborrow);
					}
					output("Vladimir looks up your account and informs you that you may only borrow up to `^%s`7 gold.", $maxborrow);
				}else{
					if ($didwithdraw) {
						output("`7Additionally, you borrow `^%s`7 gold.", $lefttoborrow);
					} else {
						output("`7You borrow `^%s`7 gold.", $lefttoborrow);
					}
					$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) - legacy_num($lefttoborrow);
					$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($lefttoborrow);
					debuglog("borrows $lefttoborrow gold from the bank");
					output("`7Vladimir records your withdrawal of `^%s `7gold in the book before him. \"`&Thank you, `&%s`&.  You now have a debt of `\$%s`& gold to the bank and `^%s`& gold in hand.`7\"", $amount,$session['user']['name'], abs($session['user']['goldinbank']),$session['user']['gold']);
				}
			}else{
				output("`7Considering the `^%s`7 gold in your account, you ask to borrow `^%s`7. Vladimir looks up your account and informs you that you may only borrow up to `^%s`7 gold at your level.", $session['user']['goldinbank'], legacy_num($lefttoborrow)-legacy_num($session['user']['goldinbank']), $maxborrow);
			}
		}else{
			$session['user']['goldinbank']= legacy_num($session['user']['goldinbank']) - legacy_num($amount);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($amount);
			debuglog("withdrew $amount gold from the bank");
			output("`7Vladimir records your withdrawal of `^%s `7gold in the book before him. \"`&Thank you, `&%s`&.  You now have a balance of `^%s`& gold in the bank and `^%s`& gold in hand.`7\"", $amount,$session['user']['name'], abs($session['user']['goldinbank']),$session['user']['gold']);
		}
	}
	villagenav();
	legacy_addnav("Money");
	if ($session['user']['goldinbank']>=0){
		legacy_addnav("W?Withdraw","runmodule.php?module=bloodbank&op=withdraw");
		if ($allowdep)
			legacy_addnav("D?Deposit","runmodule.php?module=bloodbank&op=deposit");
		if (getsetting("borrowperlevel",20))
			legacy_addnav("L?Take out a Loan","runmodule.php?module=bloodbank&op=borrow");
	}else{
		if ($allowdep)
			legacy_addnav("D?Pay off Debt","runmodule.php?module=bloodbank&op=deposit");
		if (getsetting("borrowperlevel",20))
			legacy_addnav("L?Borrow More","runmodule.php?module=bloodbank&op=borrow");
	}
	if ($allowtx){
		if ($session['user']['level']>=getsetting("mintransferlev",3) ||
				$session['user']['dragonkills']>0){
			legacy_addnav("M?Transfer Money","runmodule.php?module=bloodbank&op=transfer");
		}
	}
	legacy_addnav("Give Blood","runmodule.php?module=bloodbank&op=give");
	page_footer();
}

?>
