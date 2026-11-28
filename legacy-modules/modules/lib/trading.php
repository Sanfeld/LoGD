<?php
global $session;
$op = httpget('op');
$buy = $_POST['buy'];
if ($buy < 0) $buy = 0;
$sell = $_POST['sell'];
if ($sell < 0) $sell = 0;
$town = $session['user']['location'];
page_header("$town Trading Post");
output("`@`c`bTrading Post`b`c`n");
$myname=$session['user']['name'];
//check and display inventory
	output("`2You have in your pack.`n");
	$fox=legacy_get_module_pref('fox');
	output("`1Fox Pelts - %s`n",$fox);
	$inventory=legacy_get_module_pref('fox');
	$fish=legacy_get_module_pref('fish');
	output("`!Fish Eyes - %s`n",$fish);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('fish')));
	$worms=legacy_get_module_pref('worms');
	output("`1Worms - %s`n",$worms);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('worms')));
	$bat=legacy_get_module_pref('bat');
	output("`!Bat Wings - %s`n",$bat);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('bat')));
	$newt=legacy_get_module_pref('newt');
	output("`1Eye of Newt - %s`n",$newt);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('newt')));
	$dog=legacy_get_module_pref('dog');
	output("`!Puppy Dog Tails - %s`n",$dog);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('dog')));
	$frog=legacy_get_module_pref('frog');
	output("`1Frog Legs - %s`n",$frog);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('frog')));
	$wort=legacy_get_module_pref('wort');
	output("`!Wort - %s`n",$wort);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('wort')));
	$heads=legacy_get_module_pref('heads');
	output("`1Shrunken Heads - %s`n",$heads);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('heads')));
	$wool=legacy_get_module_pref('wool');
	output("`!Wool - %s`n",$wool);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('wool')));
	$cloth=legacy_get_module_pref('cloth');
	output("`1Cloth - %s`n",$cloth);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('cloth')));
	$leather=legacy_get_module_pref('leather');
	output("`!Leather - %s`n",$leather);
	$inventory= legacy_num($inventory) + legacy_num(legacy_num(legacy_get_module_pref('leather')));
	output("`7You have %s transactions left.`n",legacy_get_module_pref('dailytrades'));
	$space=(50 - legacy_num($inventory));
	if ($space == 1){
		$items = "item";
	}else{
		$items = "items";
	}
  	if ($inventory < 50) output("`2You have space left for %s more %s.`n`n",$space,$items);
	if ($inventory > 49) output("`4You notice that your Pack is full.`n`n");
//build first time navigation
if ($op==""){
	if (legacy_get_module_pref('dailytrades') > 0 and legacy_get_module_pref('shop')<>$town){
		$foxgold = e_rand(1,5);
		legacy_set_module_pref('foxprice',$foxgold);
		$fishgold = e_rand(5,10);
		legacy_set_module_pref('fishprice',$fishgold);
		$wormsgold = e_rand(3,8);
		legacy_set_module_pref('wormsprice',$wormsgold);
		$batgold = e_rand(8,13);
		legacy_set_module_pref('batprice',$batgold);
		$newtgold = e_rand(10,15);
		legacy_set_module_pref('newtprice',$newtgold);
		$doggold = e_rand(15,20);
		legacy_set_module_pref('dogprice',$doggold);
		$froggold = e_rand(13,18);
		legacy_set_module_pref('frogprice',$froggold);
		$headsgold = e_rand(100,200);
		legacy_set_module_pref('headsprice',$headsgold);
		$wortgold = e_rand(20,60);
		legacy_set_module_pref('wortprice',$wortgold);
		$woolgem = e_rand(3,4);
		legacy_set_module_pref('woolprice',$woolgem);
		$clothgem = e_rand(3,4);
		legacy_set_module_pref('clothprice',$clothgem);
		$leathergem = e_rand(4,6);
		legacy_set_module_pref('leatherprice',$leathergem);
		$foxavail = e_rand(1,20);
		legacy_set_module_pref('foxavail',$foxavail);
		$fishavail = e_rand(1,20);
		legacy_set_module_pref('fishavail',$fishavail);
		$wormsavail = e_rand(1,20);
		legacy_set_module_pref('wormsavail',$wormsavail);
		$batavail = e_rand(1,20);
		legacy_set_module_pref('batavail',$batavail);
		$newtavail = e_rand(1,20);
		legacy_set_module_pref('newtavail',$newtavail);
		$dogavail = e_rand(1,20);
		legacy_set_module_pref('dogavail',$dogavail);
		$frogavail = e_rand(1,20);
		legacy_set_module_pref('frogavail',$frogavail);
		$wortavail = e_rand(1,20);
		legacy_set_module_pref('wortavail',$wortavail);
		$headsavail = e_rand(1,20);
		legacy_set_module_pref('headsavail',$headsavail);
		$woolavail = e_rand(1,24);
		legacy_set_module_pref('woolavail',$woolavail);
		$clothavail = e_rand(1,24);
		legacy_set_module_pref('clothavail',$clothavail);
		$leatheravail = e_rand(1,24);
		legacy_set_module_pref('leatheravail',$leatheravail);
		if ($town <> legacy_get_module_pref('shop')) legacy_set_module_pref('shop',$town);
	}
}
//cancelled buy or sell navigation
if ($op=="trade" or (legacy_get_module_pref('shop')==$town and $op=="")){
	legacy_set_module_pref('shop',$town);
	if (legacy_get_module_pref('dailytrades') > 0){
		if ($op=="") output("`5There's a pretty Teenage girl behind the counter, she says \"`6May I help you?`5\"`n");
		if ($op=="trade") output("`5The teenage girl says \"`6Is there anything else I can do for you?`5\"`n");
		$foxgold=legacy_get_module_pref('foxprice');
		$fishgold=legacy_get_module_pref('fishprice');
		$wormsgold=legacy_get_module_pref('wormsprice');
		$batgold=legacy_get_module_pref('batprice');
		$newtgold=legacy_get_module_pref('newtprice');
		$doggold=legacy_get_module_pref('dogprice');
		$froggold=legacy_get_module_pref('frogprice');
		$wortgold=legacy_get_module_pref('wortprice');
		$headsgold=legacy_get_module_pref('headsprice');
		$woolgem=legacy_get_module_pref('woolprice');
		$clothgem=legacy_get_module_pref('clothprice');
		$leathergem=legacy_get_module_pref('leatherprice');
		if (legacy_get_module_pref('foxavail') > 1) legacy_addnav(array("`!Fox Pelts `^(%s gold)",$foxgold),"runmodule.php?module=trading&op=fox");
		if (legacy_get_module_pref('fishavail') > 3) legacy_addnav(array("`!Fish Eyes `^(%s gold)",$fishgold),"runmodule.php?module=trading&op=fish");
		if (legacy_get_module_pref('wormsavail') > 5) legacy_addnav(array("`!Worms `^(%s gold)",$wormsgold),"runmodule.php?module=trading&op=worms");
		if (legacy_get_module_pref('batavail') > 8) legacy_addnav(array("`!Bat Wings `^(%s gold)",$batgold),"runmodule.php?module=trading&op=bat");
		if (legacy_get_module_pref('newtavail') > 10) legacy_addnav(array("`!Eye of Newt `^(%s gold)",$newtgold),"runmodule.php?module=trading&op=newt");
		if (legacy_get_module_pref('dogavail') > 12) legacy_addnav(array("`!Puppy Dog Tails `^(%s gold)",$doggold),"runmodule.php?module=trading&op=dog");
		if (legacy_get_module_pref('frogavail') > 14) legacy_addnav(array("`!Frog Legs `^(%s gold)",$froggold),"runmodule.php?module=trading&op=frog");
		if (legacy_get_module_pref('wortavail') > 15) legacy_addnav(array("`!Wort `^(%s gold)",$wortgold),"runmodule.php?module=trading&op=wort");
		if (legacy_get_module_pref('wortavail') > 16) legacy_addnav(array("`!Shrunken Heads `^(%s gold)",$headsgold),"runmodule.php?module=trading&op=heads");
		if (legacy_get_module_pref('woolavail') > 17) legacy_addnav(array("`!Wool `5(%s gems)",$woolgem),"runmodule.php?module=trading&op=wool");
		if (legacy_get_module_pref('clothavail') > 19) legacy_addnav(array("`!Cloth `5(%s gems)",$clothgem),"runmodule.php?module=trading&op=cloth");
		if (legacy_get_module_pref('leatheravail') > 21) legacy_addnav(array("`!Leather `5(%s gems)",$leathergem),"runmodule.php?module=trading&op=leather");
	}else{
		output("`4You Cannot Trade anymore today.`n");
	}
	villagenav();
}

//buy or sell
if ($op=="fox"){
	$foxgold=legacy_get_module_pref('foxprice');
	output("`3Fox Pelts are going for %s gold, would you like to buy or sell?`n",$foxgold);
	legacy_addnav("Fox Pelts");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=foxbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=foxsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="fish"){
	$fishgold=legacy_get_module_pref('fishprice');
	output("`3Fish Eyes are going for %s gold, would you like to buy or sell?`n",$fishgold);
	legacy_addnav("Fish Eyes");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=fishbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=fishsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="worms"){
	$wormsgold=legacy_get_module_pref('wormsprice');
	output("`3Worms are going for %s gold, would you like to buy or sell?`n",$wormsgold);
	legacy_addnav("Worms");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=wormsbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=wormssell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="bat"){
	$batgold=legacy_get_module_pref('batprice');
	output("`3Bat Wings are going for %s gold, would you like to buy or sell?`n",$batgold);
	legacy_addnav("Bat Wings");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=batbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=batsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="newt"){
	$newtgold=legacy_get_module_pref('newtprice');
	output("`3Eye of Newt is going for %s gold, would you like to buy or sell?`n",$newtgold);
	legacy_addnav("Eye of Newt");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=newtbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=newtsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="dog"){
	$doggold=legacy_get_module_pref('dogprice');
	output("`3Puppy Dog Tails are going for %s gold, would you like to buy or sell?`n",$doggold);
	legacy_addnav("Puppy Dog Tails");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=dogbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=dogsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="frog"){
	$froggold=legacy_get_module_pref('frogprice');
	output("`3Frog Legs are going for %s gold, would you like to buy or sell?`n",$froggold);
	legacy_addnav("Frog Legs");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=frogbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=frogsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="wort"){
	$wortgold=legacy_get_module_pref('wortprice');
	output("`3Wort is going for %s gold, would you like to buy or sell?`n",$wortgold);
	legacy_addnav("Wort");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=wortbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=wortsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="heads"){
	$headsgold=legacy_get_module_pref('headsprice');
	output("`3Shrunken Heads are going for %s gold, would you like to buy or sell?`n",$headsgold);
	legacy_addnav("Shrunken Heads");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=headsbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=headssell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="wool"){
	$woolgem=legacy_get_module_pref('woolprice');
	output("`3Wool is going for %s gems, would you like to buy or sell?`n",$woolgem);
	legacy_addnav("Wool");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=woolbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=woolsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
    }
if ($op=="cloth"){
	$clothgem=legacy_get_module_pref('clothprice');
	output("`3Cloth is going for %s gems, would you like to buy or sell?`n",$clothgem);
	legacy_addnav("Cloth");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=clothbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=clothsell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
if ($op=="leather"){
	$leathergem=legacy_get_module_pref('leatherprice');
	output("`3Leather is going for %s gems, would you like to buy or sell?`n",$leathergem);
	legacy_addnav("Leather");
	legacy_addnav("`2Buy","runmodule.php?module=trading&op=leatherbuy");
	legacy_addnav("`4Sell","runmodule.php?module=trading&op=leathersell");
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav();
}
    
//buy products
if ($op=="buy3"){
	output_notl(legacy_get_module_pref('message'));
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="foxbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Fox Pelts would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=foxbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=foxbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="foxbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('foxprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Fox Pelts.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('foxprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('fox', (legacy_num(legacy_get_module_pref('fox')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="fishbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Fish Eyes would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=fishbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=fishbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="fishbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('fishprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Fish Eyes.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('fishprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('fish', (legacy_num(legacy_get_module_pref('fish')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="wormsbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Worms would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=wormsbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=wormsbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="wormsbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('wormsprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Worms.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('wormsprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('worms', (legacy_num(legacy_get_module_pref('worms')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="batbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Bat Wings would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=batbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=batbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="batbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('batprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Bat Wings.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('batprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('bat', (legacy_num(legacy_get_module_pref('bat')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="newtbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Eye of Newt would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=newtbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=newtbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="newtbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('newtprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Eye of Newt.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('newtprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('newt', (legacy_num(legacy_get_module_pref('newt')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="dogbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Puppy Dog Tails would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=dogbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=dogbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="dogbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('dogprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Puppy Dog Tails.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('dogprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('dog', (legacy_num(legacy_get_module_pref('dog')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="frogbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Frog Legs would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=frogbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=frogbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="frogbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('frogprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Frog Legs.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('frogprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('frog', (legacy_num(legacy_get_module_pref('frog')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="headsbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Shrunken Heads would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=headsbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=headsbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="headsbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('headsprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Shrunken Heads.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('headsprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('heads', (legacy_num(legacy_get_module_pref('heads')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="wortbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Wort would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=wortbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=wortbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="wortbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('wortprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Wort.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('wortprice')));
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cost);
		legacy_set_module_pref('wort', (legacy_num(legacy_get_module_pref('wort')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="woolbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Wool would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=woolbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=woolbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="woolbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gems'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('woolprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Wool.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('woolprice')));
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
		legacy_set_module_pref('wool', (legacy_num(legacy_get_module_pref('wool')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="clothbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Cloth would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=clothbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=clothbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="clothbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gems'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('clothprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Cloth.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('clothprice')));
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
		legacy_set_module_pref('cloth', (legacy_num(legacy_get_module_pref('cloth')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
if ($op=="leatherbuy"){
	if ($inventory>49){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}else{
		output("`%How many Leather would you like to buy?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=leatherbuy2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=leatherbuy2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="leatherbuy2"){
	if ($buy > (50 - legacy_num($inventory))) $buy = (50 - legacy_num($inventory));
	if ($buy < 0) $buy = 0;
	if ($session['user']['gems'] < (legacy_num($buy) * legacy_num(legacy_get_module_pref('leatherprice')))){
		legacy_set_module_pref('message',"You can't afford that!");
	}else{
		legacy_set_module_pref('message',"`!The man takes your money and hands you $buy Leather.");
		$cost=(legacy_num($buy) * legacy_num(legacy_get_module_pref('leatherprice')));
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cost);
		legacy_set_module_pref('leather', (legacy_num(legacy_get_module_pref('leather')) + legacy_num($buy)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=buy3");
}
    
//sell
if ($op=="sell3"){
	output_notl(legacy_get_module_pref('message'));
	legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="foxsell"){
	if (legacy_get_module_pref('fox')<1){
		output("`!You don't have any Fox Pelts to sell.`n");
	}else{
		output("You have $fox fox to sell.`n");
	    output("`%How many Fox Pelts would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=foxsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
	    output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
	    output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=foxsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="foxsell2"){
	if (legacy_get_module_pref('fox') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('foxprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell fox and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('fox', (legacy_num(legacy_get_module_pref('fox')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="fishsell"){
	if (legacy_get_module_pref('fish')<1){
		output("`!You don't have any Fish Eyes to sell.`n");
	}else{
		output("You have $fish Fish Eyes to sell.`n");
		output("`%How many Fish Eyes would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=fishsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true); 
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=fishsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="fishsell2"){
	if (legacy_get_module_pref('fish') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('fishprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Fish Eyes and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('fish', (legacy_num(legacy_get_module_pref('fish')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="wormssell"){
	if (legacy_get_module_pref('worms')<1){
		output("`!You don't have any worms to sell.`n");
	}else{
		output("You have $worms worms to sell.`n");
		output("`%How many Worms would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=wormssell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=wormssell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="wormssell2"){
	if (legacy_get_module_pref('worms') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('wormsprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Worms and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('worms', (legacy_num(legacy_get_module_pref('worms')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="batsell"){
	if (legacy_get_module_pref('bat')<1){
		output("`!You don't have any Bat Wings to sell.`n");
	}else{
		output("You have $bat Bat Wings to sell.`n");
		output("`%How many Bat Wings would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=batsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=batsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="batsell2"){
	if (legacy_get_module_pref('bat') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('batprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Bat Wings and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('bat', (legacy_num(legacy_get_module_pref('bat')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3"); 
}
if ($op=="newtsell"){
	if (legacy_get_module_pref('newt')<1){
		output("`!You don't have any Eye of Newt to sell.`n");
	}else{
		output("You have $newt Eye of Newt to sell.`n");
		output("`%How many Eye of Newt would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=newtsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=newtsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="newtsell2"){
	if (legacy_get_module_pref('newt') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('newtprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Eye of Newt and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('newt', (legacy_num(legacy_get_module_pref('newt')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="dogsell"){
	if (legacy_get_module_pref('dog')<1){
		output("`!You don't have any Puppy Dog Tails to sell.`n");
	}else{
		output("You have $dog Puppy Dog Tails to sell.`n");
		output("`%How many Puppy Dog Tails would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=dogsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=dogsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="dogsell2"){
	if (legacy_get_module_pref('dog') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('dogprice')));
		legacy_set_module_pref('message',"`!The man takes your $dog Puppy Dog Tails and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('dog', (legacy_num(legacy_get_module_pref('dog')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="frogsell"){
	if (legacy_get_module_pref('frog')<1){
		output("`!You don't have any Frog Legs to sell.`n");
	}else{
		output("You have $frog Frog Legs to sell.`n");
		output("`%How many Frog Legs would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=frogsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=frogsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="frogsell2"){
	if (legacy_get_module_pref('frog') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('frogprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Frog Legs and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('frog', (legacy_num(legacy_get_module_pref('frog')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="headssell"){
	if (legacy_get_module_pref('heads')<1){
		output("`!You don't have any Shrunken Heads to sell.`n");
	}else{
		output("You have $heads Shrunken Heads to sell.`n");
		output("`%How many Shrunken Heads would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=headssell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=headssell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="headssell2"){
	if (legacy_get_module_pref('heads') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('headsprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Shrunken Heads and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('heads', (legacy_num(legacy_get_module_pref('heads')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="wortsell"){
	if (legacy_get_module_pref('wort')<1){
		output("`!You don't have any Wort to sell.`n");
	}else{
		output("You have $wort Wort to sell.`n");
		output("`%How many Wort would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=wortsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true); 
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=wortsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="wortsell2"){
	if (legacy_get_module_pref('wort') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('wortprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Wort and hands you $cost gold.`n");
		$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($cost);
		legacy_set_module_pref('wort', (legacy_num(legacy_get_module_pref('wort')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="woolsell"){
	if (legacy_get_module_pref('wool')<1){
		output("`!You don't have any Wool to sell.`n");
	}else{
		output("You have $wool Wool to sell.`n");
		output("`%How many Wool would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=woolsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=woolsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="woolsell2"){
	if (legacy_get_module_pref('wool') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('woolprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Wool and hands you $cost gems.`n");
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($cost);
		legacy_set_module_pref('wool', (legacy_num(legacy_get_module_pref('wool')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="clothsell"){
	if (legacy_get_module_pref('cloth')<1){
		output("`!You don't have any Cloth to sell.`n");
	}else{
		output("You have $cloth Cloth to sell.`n");
		output("`%How many Cloth would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=clothsell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=clothsell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="clothsell2"){
	if (legacy_get_module_pref('cloth') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('clothprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell Cloth and hands you $cost gems.`n");
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($cost);
		legacy_set_module_pref('cloth', (legacy_num(legacy_get_module_pref('cloth')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op=="leathersell"){
	if (legacy_get_module_pref('leather')<1){
		output("`!You don't have any Leather to sell.`n");
	}else{
		output("You have $leather Leather to sell.`n");
		output("`%How many Leather would you like to sell?`n"); 
	    $linkcode="<form action='runmodule.php?module=trading&op=leathersell2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
		output("%s",$linkcode,true);
	    $linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
	    legacy_addnav("","runmodule.php?module=trading&op=leathersell2");
    }
    legacy_addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
	villagenav(); 
}
if ($op=="leathersell2"){
	if (legacy_get_module_pref('leather') < $sell){
		output("`%You don't have that many!`n");
	}else{
		$cost=(legacy_num($sell) * legacy_num(legacy_get_module_pref('leatherprice')));
		legacy_set_module_pref('message',"`!The man takes your $sell leather and hands you $cost gems.`n");
		$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($cost);
		legacy_set_module_pref('leather', (legacy_num(legacy_get_module_pref('leather')) - legacy_num($sell)));
		legacy_set_module_pref('dailytrades', (legacy_num(legacy_get_module_pref('dailytrades')) - 1));
	}
	redirect("runmodule.php?module=trading&op=sell3");
} 
//I cannot make you keep this line here but would appreciate it left in.
legacy_rawoutput("<div style=\"text-align: left;\"><a href=\"http://www.pqcomp.com\" target=\"_blank\">Trading by Lonny @ http://www.pqcomp.com</a><br>"); 
page_footer();
?>