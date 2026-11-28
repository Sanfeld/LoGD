<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
$buy = $_POST['buy'];
if ($buy < 0) $buy = 0;
$sell = $_POST['sell'];
if ($sell < 0) $sell = 0;
$town = $session['user']['location'];
page_header("%s Trading Post",$town);
output("`@`c`bTrading Post`b`c`n");
$myname=$session['user']['name'];
$prefarray=array("","fox","fish","worms","bat","newt","dog","frog","wort","heads","wool","cloth","leather");
$textarray=array("","Fox Pelts","Fish Eyes","Worms","Bat Wings","Eye of Newt","Puppy Dog Tails","Frog Legs","Wort","Shrunken Heads","Wool","Cloth","Leather");
//check and display inventory
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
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
	$dailytrades=$allprefs['dailytrades'];
	if ($dailytrades=="") $dailytrades=0;
	output("`2You have in your `3backpack`2:`n");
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
	output("`7`nYou have `^%s`7 %s left.`n",$dailytrades,legacy_translate_inline($dailytrades<>1?"transactions":"transaction"));
	$room1 = legacy_get_module_setting("room1");
	$room2 = legacy_get_module_setting("room2");
	$inventory1=legacy_num($allprefs['fox'])+legacy_num($allprefs['fish'])+legacy_num($allprefs['worms'])+legacy_num($allprefs['bat'])+legacy_num($allprefs['newt'])+legacy_num($allprefs['dog'])+legacy_num($allprefs['frog'])+legacy_num($allprefs['wort'])+legacy_num($allprefs['heads']);
	$inventory2=legacy_num($allprefs['wool'])+legacy_num($allprefs['cloth'])+legacy_num($allprefs['leather']);
	$space1=(legacy_num($room1) - legacy_num($inventory1));
	$space2=(legacy_num($room2) - legacy_num($inventory2));

	if ($inventory1 < $room1) output("`n`2You have space left in your `3backpack`2 for %s more %s.`n(Your `3backpack`2 holds Fox Pelts to Shrunken Heads)`n`n",$space1,legacy_translate_inline($space1>1?"items":"item"));
	else output("`n`4You notice that your `3backpack`4 is full.`n(Your `3backpack`4 holds Fox Pelts to Shrunken Heads)`n`n");

	if ($inventory2 < $room2) output("`2You have space left in your `qsac`2 for %s more %s.`n(Your `qsac`2 holds Wool, Cloth, and Leather)`n`n",$space2,legacy_translate_inline($space2>1?"items":"item"));
	else output("`4You notice that your `qsac`4 is full.`n`4(Your `qsac`4 holds Wool, Cloth, and Leather)`n`n");

//build first time navigation
if ($op==""){
	require_once("modules/trading/trading_build.php");
	trading_build();
}
//cancelled buy or sell navigation
if ($op=="trade" || $op=="" || $op=="buy3" || $op=="sell3"){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_set_module_pref('shop',$town);
	if ($allprefs['dailytrades'] > 0){
		if (legacy_get_module_setting("changeprice")>0){
			$foxprice=$allprefs['foxprice'];
			$fishprice=$allprefs['fishprice'];
			$wormsprice=$allprefs['wormsprice'];
			$batprice=$allprefs['batprice'];
			$newtprice=$allprefs['newtprice'];
			$dogprice=$allprefs['dogprice'];
			$frogprice=$allprefs['frogprice'];
			$wortprice=$allprefs['wortprice'];
			$headsprice=$allprefs['headsprice'];
			$woolprice=$allprefs['woolprice'];
			$clothprice=$allprefs['clothprice'];
			$leatherprice=$allprefs['leatherprice'];
			$foxavail=$allprefs['foxavail'];
			$fishavail=$allprefs['fishavail'];
			$wormsavail=$allprefs['wormsavail'];
			$batavail=$allprefs['batavail'];
			$newtavail=$allprefs['newtavail'];
			$dogavail=$allprefs['dogavail'];
			$frogavail=$allprefs['frogavail'];
			$wortavail=$allprefs['wortavail'];
			$headsavail=$allprefs['headsavail'];
			$woolavail=$allprefs['woolavail'];
			$clothavail=$allprefs['clothavail'];
			$leatheravail=$allprefs['leatheravail'];
		}else{
			$foxprice=legacy_get_module_setting('foxprice');
			$fishprice=legacy_get_module_setting('fishprice');
			$wormsprice=legacy_get_module_setting('wormsprice');
			$batprice=legacy_get_module_setting('batprice');
			$newtprice=legacy_get_module_setting('newtprice');
			$dogprice=legacy_get_module_setting('dogprice');
			$frogprice=legacy_get_module_setting('frogprice');
			$wortprice=legacy_get_module_setting('wortprice');
			$headsprice=legacy_get_module_setting('headsprice');
			$woolprice=legacy_get_module_setting('woolprice');
			$clothprice=legacy_get_module_setting('clothprice');
			$leatherprice=legacy_get_module_setting('leatherprice');
			$foxavail=legacy_get_module_setting("foxavail");
			$fishavail=legacy_get_module_setting('fishavail');
			$wormsavail=legacy_get_module_setting('wormsavail');
			$batavail=legacy_get_module_setting('batavail');
			$newtavail=legacy_get_module_setting('newtavail');
			$dogavail=legacy_get_module_setting('dogavail');
			$frogavail=legacy_get_module_setting('frogavail');
			$wortavail=legacy_get_module_setting('wortavail');
			$headsavail=legacy_get_module_setting('headsavail');
			$woolavail=legacy_get_module_setting('woolavail');
			$clothavail=legacy_get_module_setting('clothavail');
			$leatheravail=legacy_get_module_setting('leatheravail');
		}
		if ($op=="") output("`5There's a pretty Teenage girl behind the counter, she says \"`6May I help you?`5\"`n");
		if ($op=="trade") output("`5The teenage girl says \"`6Is there anything else I can do for you?`5\"`n");
		if ($foxavail > 1) legacy_addnav(array("`!Fox Pelts `^(%s gold)",$foxprice),"runmodule.php?module=trading&op=1&op2=$foxprice");
		if ($fishavail > 3) legacy_addnav(array("`!Fish Eyes `^(%s gold)",$fishprice),"runmodule.php?module=trading&op=2&op2=$fishprice");
		if ($wormsavail > 5) legacy_addnav(array("`!Worms `^(%s gold)",$wormsprice),"runmodule.php?module=trading&op=3&op2=$wormsprice");
		if ($batavail > 8) legacy_addnav(array("`!Bat Wings `^(%s gold)",$batprice),"runmodule.php?module=trading&op=4&op2=$batprice");
		if ($newtavail > 10) legacy_addnav(array("`!Eye of Newt `^(%s gold)",$newtprice),"runmodule.php?module=trading&op=5&op2=$newtprice");
		if ($dogavail > 12) legacy_addnav(array("`!Puppy Dog Tails `^(%s gold)",$dogprice),"runmodule.php?module=trading&op=6&op2=$dogprice");
		if ($frogavail > 14) legacy_addnav(array("`!Frog Legs `^(%s gold)",$frogprice),"runmodule.php?module=trading&op=7&op2=$frogprice");
		if ($wortavail > 15) legacy_addnav(array("`!Wort `^(%s gold)",$wortprice),"runmodule.php?module=trading&op=8&op2=$wortprice");
		if ($headsavail > 16) legacy_addnav(array("`!Shrunken Heads `^(%s gold)",$headsprice),"runmodule.php?module=trading&op=9&op2=$headsprice");
		if ($woolavail > 17) legacy_addnav(array("`!Wool `5(%s gems)",$woolprice),"runmodule.php?module=trading&op=10&op2=$woolprice");
		if ($clothavail > 19) legacy_addnav(array("`!Cloth `5(%s gems)",$clothprice),"runmodule.php?module=trading&op=11&op2=$clothprice");
		if ($leatheravail > 21) legacy_addnav(array("`!Leather `5(%s gems)",$leatherprice),"runmodule.php?module=trading&op=12&op2=$leatherprice");
	}else output("`4You Cannot Trade anymore today.`n");
}

//buy or sell
if ($op==1 || $op==2 || $op==3 || $op==4 || $op==5 || $op==6 || $op==7 || $op==8 || $op==9 || $op==10 || $op==11 || $op==12){
	$price=$op2;
	$pref=$prefarray[$op];
	$text=$textarray[$op];
	$sellop=legacy_num($op)+12;
	$buyop=legacy_num($op)+24;
	$available=$allprefs[$pref];
	if ($available>0){
		if ($op>=10) $currency=legacy_translate_inline("`%gems");
		else $currency=legacy_translate_inline("`^gold");
		if ($op==5 || $op==8 || $op==10 || $op==11 || $op==12) $is=legacy_translate_inline("is");
		else $is=legacy_translate_inline("are");
		output("`3%s %s going for `^%s %s`3. Would you like to buy or sell?`n",$text,$is,$price,$currency);
		legacy_addnav(array("%s",$text));
		legacy_addnav("`2Buy","runmodule.php?module=trading&op=$buyop&op2=$op2");
		legacy_addnav("`4Sell","runmodule.php?module=trading&op=$sellop&op2=$op2");
	}else redirect("runmodule.php?module=trading&op=$buyop&op2=$op2");
	if (($op>9 && $inventory2 >= $room2) || ($op<=9 && $inventory1 >= $room1)) redirect("runmodule.php?module=trading&op=$sellop&op2=$op2");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
	
//buy products
if ($op=="buy3"){
	output("%s",$allprefs["message"]);
}
//Buy Gold based: 25-33
if ($op==25 || $op==26  || $op==27 || $op==28 || $op==29 || $op==30 || $op==31 || $op==32 || $op==33){
	if ($inventory1>=$room1){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}elseif ($session['user']['gold'] < $op2){
		output("`!You don't have enough `^gold`! to even buy one of those!`n");
	}else{
		$pref=$prefarray[legacy_num($op)-24];
		$text=$textarray[legacy_num($op)-24];
		//Confirm sale of Gold Based: 37-45
		$tobuy=legacy_num($op)+12;
		if ($op==29 || $op==32) $many=legacy_translate_inline("much");
		else $is=legacy_translate_inline("many");
		output("`%How %s %s would you like to buy at `^%s gold`% each?`n",$many,$text,$op2);
		$linkcode="<form action='runmodule.php?module=trading&op=$tobuy&op2=$op2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
		$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
		legacy_addnav("","runmodule.php?module=trading&op=$tobuy&op2=$op2");
	}
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Process Gold Based: 37-45
if ($op==37 || $op==38 || $op==39 || $op==40 || $op==41 || $op==42 || $op==43 || $op==44 || $op==45){
	if ($buy > (legacy_num($room1) - legacy_num($inventory1))) $buy = legacy_num($room1) - legacy_num($inventory1);
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num($op2))){
		$allprefs['message']="You can't afford that.";
	}else{
		$pref=$prefarray[legacy_num($op)-36];
		$text=$textarray[legacy_num($op)-36];
		$allprefs['message']="`!The girl takes your gold and hands you $buy $text.";
		$cost=(legacy_num($buy) * legacy_num($allprefs[$pref.'price']));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		$allprefs[$pref]=legacy_num($allprefs[$pref]) + legacy_num($buy);
		$allprefs['dailytrades']=legacy_num($allprefs['dailytrades'])-1;
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=buy3");
}
//Buy Gem based: 34-36
if ($op==34 || $op==35 || $op==36){
	if ($inventory2>=$room2){
		output("`!You cannot carry any more in your sac.  You need to sell something first.`n");
	}elseif ($session['user']['gems'] < $op2){
		output("`!You don't have enough `%gems`! to even buy one of those!`n");
	}else{
		$pref=$prefarray[legacy_num($op)-24];
		$text=$textarray[legacy_num($op)-24];
		//Confirm sale of Gem Based: 46-48
		$tobuy=legacy_num($op)+12;
		output("`%How much %s would you like to buy at %s gems each?`n",$text,$op2);
		$linkcode="<form action='runmodule.php?module=trading&op=$tobuy&op2=$op2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
		$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
		legacy_addnav("","runmodule.php?module=trading&op=$tobuy&op2=$op2");
	}
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Process Gem Based: 46-48
if ($op==46 || $op==47 || $op==48){
	if ($buy > (legacy_num($room2) - legacy_num($inventory2))) $buy = legacy_num($room2) - legacy_num($inventory2);
	if ($buy < 0) $buy = 0;
	$text=$textarray[legacy_num($op)-36];
	if ($session['user']['gems'] < (legacy_num($buy) * legacy_num($op2))){
		$allprefs['message']="You can't afford that.";
	}elseif ($buy==0){
		$allprefs['message']="`!The girl looks at you suspiciously, then takes your invisible $text and hands you some invisible gems.";
		$allprefs['dailytrades']=legacy_num($allprefs['dailytrades'])-1;
	}else{
		$pref=$prefarray[legacy_num($op)-36];
		$allprefs['message']="`!The girl takes your gems and hands you $buy $text.";
		$cost=(legacy_num($buy) * legacy_num($allprefs[$pref.'price']));
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
		$allprefs[$pref]=legacy_num($allprefs[$pref]) + legacy_num($buy);
		$allprefs['dailytrades']=legacy_num($allprefs['dailytrades'])-1;
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=buy3");
}

//sell
if ($op=="sell3"){
	output("%s",$allprefs["message"]);
}
//Sell
if ($op==13 || $op==14 || $op==15 || $op==16 || $op==17 || $op==18 || $op==19 || $op==20 || $op==21 || $op==22 || $op==23 || $op==24){
	$pref=$prefarray[legacy_num($op)-12];
	$text=$textarray[legacy_num($op)-12];
	$number=$allprefs[$pref];
	$tosell=legacy_num($op)+36;
	output("You have %s %s to sell.`n`n",$number,$text);
	output("`%How many %s would you like to sell?`n",$text); 
	$linkcode="<form action='runmodule.php?module=trading&op=$tosell&op2=$op2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
	output("%s",$linkcode,true);
	$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
	output("%s",$linkcode,true);
	legacy_addnav("","runmodule.php?module=trading&op=$tosell&op2=$op2");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Sell Processing
if ($op==49 || $op==50 || $op==51 || $op==52 || $op==53 || $op==54 || $op==55 || $op==56 || $op==57 || $op==58 || $op==59 || $op==60){
	$pref=$prefarray[legacy_num($op)-48];
	if ($allprefs[$pref] < $sell){
		$allprefs['message']="`%You don't have that many!`n";
	}else{
		$text=$textarray[legacy_num($op)-48];
		$cost=(legacy_num($sell) * legacy_num($allprefs[$pref.'price']));
		if ($op<=57) $currency=legacy_translate_inline("gold");
		else $currency=legacy_translate_inline("gems");
		$allprefs['message']="`!The girl takes your $sell $text and hands you $cost $currency.`n";
		$session['user'][$currency]= legacy_num($session['user'][$currency]) + legacy_num($cost);
		$allprefs[$pref]= legacy_num($allprefs[$pref]) - legacy_num($sell);
		$allprefs['dailytrades']=legacy_num($allprefs['dailytrades'])-1;
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=sell3");
}
villagenav();
//I cannot make you keep this line here but would appreciate it left in.
output_notl("`n`n`n`n");
legacy_rawoutput("<div style=\"text-align: left;\"><small><a href=\"http://www.pqcomp.com\" target=\"_blank\">Trading by Lonny @ http://www.pqcomp.com</a><br>"); 
page_footer();
?>