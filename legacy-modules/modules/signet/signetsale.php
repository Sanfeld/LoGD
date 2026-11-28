<?php
global $session, $REQUEST_URI;
$op = httpget('op');
$page = httpget('page');
page_header("Unique Map Sales");
if ($op != 'hof' && $op != 'hof2' && $op != 'signetnotes') legacy_addnav("Return To Gardens","gardens.php");
 ///villagenav();
if (is_module_active("mapmaker") && legacy_get_module_setting("mapmaker")==1) legacy_addnav("Look at Other Maps","runmodule.php?module=mapmaker");
if (is_module_active("cartographer") && legacy_get_module_setting("mapmaker")==1) legacy_addnav("Look at Other Maps","runmodule.php?module=cartographer");
$allprefs=unserialize(legacy_get_module_pref('allprefs'));
$allprefsd1=unserialize(legacy_get_module_pref('allprefs','signetd1'));
$allprefsd2=unserialize(legacy_get_module_pref('allprefs','signetd2'));
$allprefsd3=unserialize(legacy_get_module_pref('allprefs','signetd3'));
$allprefsd4=unserialize(legacy_get_module_pref('allprefs','signetd4'));
$allprefsd5=unserialize(legacy_get_module_pref('allprefs','signetd5'));
$current=0;
if ($allprefs['sigmap1']==0){
	$current=1;
	$map=$allprefs['sigmap1'];
	$costturn=legacy_get_module_setting("costturn1");
	$paidturn=$allprefs['paidturn1'];
	$costgold=legacy_get_module_setting("costgold1");
	$paidgold=$allprefs['paidgold1'];
	$costgem=legacy_get_module_setting("costgem1");
	$paidgem=$allprefs['paidgem1'];
}elseif ($allprefs['sigmap2']==0 && $allprefsd1["airsignet"]==1){
	$current=2;
	$map=$allprefs['sigmap2'];
	$costturn=legacy_get_module_setting("costturn2");
	$paidturn=$allprefs['paidturn2'];
	$costgold=legacy_get_module_setting("costgold2");
	$paidgold=$allprefs['paidgold2'];
	$costgem=legacy_get_module_setting("costgem2");
	$paidgem=$allprefs['paidgem2'];
}elseif ($allprefs['sigmap3']==0 && $allprefsd2["earthsignet"]==1){
	$current=3;
	$map=$allprefs['sigmap3'];
	$costturn=legacy_get_module_setting("costturn3");
	$paidturn=$allprefs['paidturn3'];
	$costgold=legacy_get_module_setting("costgold3");
	$paidgold=$allprefs['paidgold3'];
	$costgem=legacy_get_module_setting("costgem3");
	$paidgem=$allprefs['paidgem3'];
}elseif ($allprefs['sigmap4']==0 && $allprefsd3["watersignet"]==1){
	$current=4;
	$map=$allprefs['sigmap4'];
	$costturn=legacy_get_module_setting("costturn4");
	$paidturn=$allprefs['paidturn4'];	
	$costgold=legacy_get_module_setting("costgold4");
	$paidgold=$allprefs['paidgold4'];
	$costgem=legacy_get_module_setting("costgem4");
	$paidgem=$allprefs['paidgem4'];
}elseif ($allprefs['sigmap5']==0 && $allprefsd4["firesignet"]==1){
	$current=5;
	$map=$allprefs['sigmap5'];
	$costturn=legacy_get_module_setting("costturn5");
	$paidturn=$allprefs['paidturn5'];
	$costgold=legacy_get_module_setting("costgold5");
	$paidgold=$allprefs['paidgold5'];
	$costgem=legacy_get_module_setting("costgem5");
	$paidgem=$allprefs['paidgem5'];
}
$dks=$session['user']['dragonkills'];
$dksincewin=legacy_get_module_setting("dksincewin");
if ($allprefs['completednum']==0) $dksincewin=0;
$cn=legacy_num(legacy_get_module_setting("dkfinal"))*legacy_num($allprefs['completednum'])+legacy_num($dksincewin);
//I know this next line is a hack but it works if you don't want players to replay the series
if ($dksincewin<0) $cn=1000000;
if ($costturn<0) $costturn=0;
$topayturn=legacy_num($costturn)-legacy_num($paidturn);
if ($costgold<0) $costgold=0;
$topaygold=legacy_num($costgold)-legacy_num($paidgold);
if ($costgem<0) $costgem=0;
$topaygem=legacy_num($costgem)-legacy_num($paidgem);
$dungeonnames=array("","Aria Dungeon","Aarde Temple","Wasser's Castle","Fiamma's Castle","Mierscri's Lair");

if ($op=="enter"){
	//Player is in process of purchasing their map
	if (($current==1 && $allprefs['dkopen1']==1) || ($current==2 && $allprefs['dkopen2']==1) ||($current==3 && $allprefs['dkopen3']==1) ||($current==4 && $allprefs['dkopen4']==1) ||($current==5 && $allprefs['dkopen5']==1)){
		redirect("runmodule.php?module=signetsale&op=sales");
	//Player completed last map but not enough dks to get the next map
	}elseif (($current==2 && $allprefs['dkopen2']==0 && $dks<(legacy_num(legacy_get_module_setting("dk2"))+legacy_num($cn))) ||($current==3 && $allprefs['dkopen3']==0 && $dks<(legacy_num(legacy_get_module_setting("dk3"))+legacy_num($cn))) ||($current==4 && $allprefs['dkopen4']==0 && $dks<(legacy_num(legacy_get_module_setting("dk4"))+legacy_num($cn))) ||($current==5 && $allprefs['dkopen5']==0 && ($dks<legacy_num(legacy_get_module_setting("dk5"))+legacy_num($cn)))){
		output("`#'I see you've completed `&%s`#. Unfortunately, I do not think you have the strength to complete the next map.'`n`n",$dungeonnames[legacy_num($current)-1]);
		output("`#'Please check back after you've killed the `@Green Dragon`# again.'");
	//Player completed last map and now for first time strong enough to get the next map
	}elseif (($current==2 && $allprefs['dkopen2']==0 && $dks>=(legacy_num(legacy_get_module_setting("dk2"))+legacy_num($cn))) ||($current==3 && $allprefs['dkopen3']==0 && $dks>=(legacy_num(legacy_get_module_setting("dk3"))+legacy_num($cn))) ||($current==4 && $allprefs['dkopen4']==0 && $dks>=(legacy_num(legacy_get_module_setting("dk4"))+legacy_num($cn))) ||($current==5 && $allprefs['dkopen5']==0 && $dks>=(legacy_num(legacy_get_module_setting("dk5"))+legacy_num($cn)))){
		output("`#'Congratulations on completing `&%s`#.  I see you've grown a bit since we last met.  Very well, I think I may have another map that will suit your fancy.'",$dungeonnames[legacy_num($current)-1]);
		legacy_addnav("Continue","runmodule.php?module=signetsale&op=sales");
		if ($current==2){
			$allprefs['dkopen2']=1;
			legacy_set_module_pref("hoftemp",1900+legacy_num($allprefs['completednum']));
		}elseif ($current==3){
			$allprefs['dkopen3']=1;
			legacy_set_module_pref("hoftemp",2900+legacy_num($allprefs['completednum']));
		}elseif ($current==4){
			$allprefs['dkopen4']=1;
			legacy_set_module_pref("hoftemp",3900+legacy_num($allprefs['completednum']));
		}elseif ($current==5){
			$allprefs['dkopen5']=1;
			legacy_set_module_pref("hoftemp",4900+legacy_num($allprefs['completednum']));
		}
	//Player coming back but still not enough dks to get the first map
	}elseif($allprefs['nodkopen']==1 && $dks<legacy_num(legacy_get_module_setting("dk1"))+legacy_num($cn)){
		output("`#'Listen, I don't need you coming around here belittling my products and wasting my time.  I have nothing to offer you right now.");
		output("Come back when you've shown the world that you've got some real talent.'");
	//Player coming back and now for first time strong enough to get the first map
	}elseif($allprefs['nodkopen']==1 && $dks>=legacy_num(legacy_get_module_setting("dk1"))+legacy_num($cn)){
		output("`#'Ah, I see you've grown a bit since the last time I saw you.");
		output("Well, perhaps I have something a great warrior such as yourself may be interested in.`n`n");
		output("'You see, I have some maps... very unique maps.  They will lead you to new adventures that perhaps you have never dreamed of.'");
		output("`n`n`0You notice that there's a change in the man's voice. This isn't talk of the drivel that's on display.  There may actually be something to his offer.");
		output("`#'Come around to the back of my cart and we can talk more privately.'");
		legacy_set_module_pref("hoftemp",900+legacy_num($allprefs['completednum']));
		$allprefs['dkopen1']=1;
		$allprefs['nodkopen']=0;
		legacy_addnav("Continue","runmodule.php?module=signetsale&op=newsales");
	//These statements are needed if all the dungeons haven't been installed/written yet
	}elseif($allprefs['incomplete']==1){
		if ($allprefs['sigmap5']==1){
			if (is_module_active("signetd5")){
				output("`#'Ah, welcome back.  I'm sorry about the delay.  It appears that `&Mierscri's Lair`# is located in %s.",legacy_get_module_setting("finalmaploc","signetd5"));
				output("`n`n`#Once you've finished it, please come back and visit.'");
				$allprefs['incomplete']=0;
			}else output("`#'I'm sorry, `&Mierscri's Lair`# is not quite ready for you to explore.  Please come back soon.'");
		}elseif ($allprefs['sigmap4']==1){
			if (is_module_active("signetd4")){
				output("`#'Ah, welcome back.  I'm sorry about the delay.  It appears that `&Fiamma's Castle`# is located in %s.",legacy_get_module_setting("firemaploc","signetd4"));
				output("`n`n`#Once you've finished it, please come back and visit.'");
				$allprefs['incomplete']=0;
			}else output("`#'I'm sorry, `&Fiamma's Castle`# is not quite ready for you to explore.  Please come back soon.'");
		}elseif ($allprefs['sigmap3']==1){
			if (is_module_active("signetd3")){
				output("`#'Ah, welcome back.  I'm sorry about the delay.  It appears that `&Wasser's Castle`# is located in %s.",legacy_get_module_setting("watermaploc","signetd3"));
				output("`n`n`#Once you've finished it, please come back and visit.'");
				$allprefs['incomplete']=0;
			}else output("`#'I'm sorry, `&Wasser's Castle`# is not quite ready for you to explore.  Please come back soon.'");
		}elseif ($allprefs['sigmap2']==1){
			if (is_module_active("signetd2")){
				output("`#'Ah, welcome back.  I'm sorry about the delay.  It appears that `&Aarde Temple`# is located in %s.",legacy_get_module_setting("earthmaploc","signetd2"));
				output("`n`n`#Once you've finished it, please come back and visit.'");
				$allprefs['incomplete']=0;
			}else output("`#'I'm sorry, `&Aarde Temple`# is not quite ready for you to explore.  Please come back soon.'");
		}
	//Player hasn't completed their current dungeon 
	}elseif($current==0 && $allprefs['sigmap5']==0){
		output("`#'I'm sorry, but you'll have to complete the dungeon for the last map I gave you before we can talk about another of these precious maps.'`0");
	}elseif($current==0 && $allprefs['sigmap5']==1){
		output("`#'Hey, don't you think you should be out trying to finish that final map I sold to you?'");
	//First visit to the Mapmaker Shop (already checked to see if they have enough DKs at the mapshop nav)
	}elseif($allprefs['nodkopen']==0 && (is_module_active("mapmaker")||is_module_active("cartographer")) && legacy_get_module_setting("mapmaker")==1){
		output("You lean up to the counter and whisper `@'special maps'`0.");
		output("`n`nThe mapmaker takes little notice of your whispering and continues to organize the shop.");
		output("`n`n`@'Psssssst... SPECIAL Maps...'");
		output("`0The mapmaker looks up at you and looks at you as if you're a 3 headed snake trying to share a dead rat.`n`n");
		output("`#'Listen,'`0 says the mapmaker, `#'I may have something more unique...  maps that could lead you to new adventures that perhaps you have never dreamed of.");
		output("However, the price isn't cheap and I don't offer these maps to just anyone.'");
		output("`n`n`#'Come around to the back of my store and we can talk more privately.'");
		legacy_addnav("Continue","runmodule.php?module=signetsale&op=newsales");	
	//First visit to the Antiquities Shop 
	}elseif ($allprefs['nodkopen']==0){
		output("`c`b`^Antiquities For Sale`c`b`0");
		output("`nYou walk up to the shabby little cart and take a look at the so-called `^'Antiquities'`0 available for sale.");
		output("`n`nYou give a quiet snicker as you peruse the selection of great artifacts:");
		output("A `Q'tooth'`0 (which seems rather more like a river-polished piece of granite) supposedly from `@Grand Cthuton`0; the most evil dragon the land has ever known.");
		output("`n`n`#'Special price for that... it has magical powers I tell you.  Only `^10 gold`#.'");
		output("`n`n`0You pick up a piece of wood in the shape of the letter `q'Y'`0 and your curiosity gets the best of you.  You look up at the old man.");
		output("`n`n`#'That's the sling that slayed Grogron the Awful Two Headed Giant.  Selling fast for only `^7 gold`#.'");
		output("`n`n`0It's pretty much all junk and the little snicker that escapes from your lips does not go unnoticed.");
		//Enough Dks to get the first map
		if ($dks>=legacy_num(legacy_get_module_setting("dk1"))+legacy_num($cn) && $current==1){
			output("`n`n`#'Ah... a discriminating connoisseur.  I understand.  Well, perhaps I have something a great warrior such as yourself may be interested in.");
			output("You see, I have some maps... very unique maps.  They will lead you to new adventures that perhaps you have never dreamed of.'");
			output("`n`n`0You notice that there's a change in the man's voice. This isn't talk of the drivel that's on display.  There may actually be something to his offer.");
			output("`#'Come around to the back of my cart and we can talk more privately.'");
			legacy_addnav("Continue","runmodule.php?module=signetsale&op=newsales");
		// Not enough dks to get the first map
		}elseif ($dks<legacy_num(legacy_get_module_setting("dk1"))+legacy_num($cn) && $current==1){
			output("`#'Listen, that's all I have available for a small fish like you.  Perhaps when you've grown a little stronger I'll have something worth your time.'");
			output("`n`n'Good day to you, sir.'");
			output("`n`n`0You don't find anything worth purchasing quite yet.  After you've killed the `@Green Dragon`0 a couple of times you may find something worthwhile here.");
			$allprefs['nodkopen']=1;
		}
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
//First visit to the shop and Reviewing the price of the first map
if ($op=="newsales"){
	$allprefs['dkopen1']=1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`c`b`^Elemental Signet Maps`b`c`0");
	output("`n'`#Okay, here's the deal.  I have five very unique maps for sale. But I cannot even begin to tell you how much work they were to obtain.");
	output("As I'm sure you can understand, my price, therefore, is proportionally shocking.");
	output("However, I do offer a guaranty.  If my maps aren't satisfying to you, I offer a full apology.  Your payment, however, is not refundable.'");
	output("`n`n'Let's see what I have available for someone of your prowess.'");
	output("`n`n`0After shuffling through some papers, the vendor holds up a rather shaggy-looking map.");
	output("`n`n`#'Yes, this one may interest you.  It's a map to a very ancient dungeon.  Unfortunately, the individual that made it wasn't able to finish mapping out all the details.'");
	output("`n`n'I'm pretty sure it's full of danger and traps and treasure and all that.'");
	//I don't recommend setting all the prices to zero, but if they are...
	if ($costturn==0 && $costgold==0 && $costgem==0) {
		output("`n`n'In fact, on second thought, this thing looks like a death trap.  I'd feel better just giving it to you.'");
		legacy_addnav("Free Map","runmodule.php?module=signetsale&op=getmap");
	}else{
		output("`n`n'Here's my price:'`c`n");
		if ($topayturn>=1) {
			output("`@%s %s working for me`n",$topayturn,legacy_translate_inline($topayturn>1?"turns":"turn"));
			legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
		}
		if ($topaygold>=1) {
			output("`^%s gold`n",$topaygold);
			legacy_addnav("Pay gold","runmodule.php?module=signetsale&op=paygold");	
		}
		if ($topaygem>=1) {
			output("`%%s %s`n",$topaygem,legacy_translate_inline($topaygem>1?"gems":"gem"));
			legacy_addnav("Pay gems","runmodule.php?module=signetsale&op=paygems");
		}
		output_notl("`c");
	}
}
if ($op=="sales"){
	if ($topayturn<=0 && $topaygold<=0 && $topaygem<=0){
		legacy_addnav("Collect Your Map","runmodule.php?module=signetsale&op=getmap");
		output("`#'Well, it seems like you've paid me in full.  If you're ready, I can get you your map.'");
	}else{
		$dungeonnames=array("","Aria Dungeon","Aarde Temple","Wasser's Castle","Fiamma's Castle","Mierscri's Lair");
		output("`#'Would you like to pay for the map to `&%s`#? This is what it will cost you:'`c`n",$dungeonnames[$current]);
		if ($topayturn>=1) {
			output("`@%s %s working for me`n",$topayturn,legacy_translate_inline($topayturn>1?"turns":"turn"));
			legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
		}
		if ($topaygold>=1) {
			output("`^%s gold`n",$topaygold);
			legacy_addnav("Pay gold","runmodule.php?module=signetsale&op=paygold");	
		}
		if ($topaygem>=1) {
			output("`%%s %s`n",$topaygem,legacy_translate_inline($topaygem>1?"gems":"gem"));
			legacy_addnav("Pay gems","runmodule.php?module=signetsale&op=paygems");
		}
		output_notl("`c");
	}
}
if ($op=="payturn"){
	output("`#'You have to work `@%s %s`# for me for the map. How many turns would you like to work for me today?'",$topayturn,legacy_translate_inline($topayturn>1?"turns":"turn"));
	output("<form action='runmodule.php?module=signetsale&op=payoffturn' method='POST'><input name='turnp' id='turnp'><input type='submit' class='button' value='Spend Turns'></form>",true);
	legacy_addnav("","runmodule.php?module=signetsale&op=payoffturn");
	if ($topaygold>0) legacy_addnav("Pay Gold","runmodule.php?module=signetsale&op=paygold");
	if ($topaygem>0) legacy_addnav("Pay Gems","runmodule.php?module=signetsale&op=paygems");
}
if ($op=="payoffturn"){
	$turn = httppost('turnp');
	$max = $session['user']['turns'];
	if ($turn < 0) $turn = 0;
	if ($turn >= $max) $turn = $max;
	if ($turn>$topayturn) {
		output("`#'Actually, I don't expect you to work that hard for the map.");
		output("You only need to work");
		if ($turn>=1) output("`@%s %s`#.'`n`n",$topayturn,legacy_translate_inline($topayturn>1?"turns":"turn"));
		$turn=$topayturn;
	}
	if ($turn>=$topayturn) {
		output("`0Before you know it you're arranging items for sale and doing what you believe are menial tasks.");
		output("`n`nSoon enough,`@%s`0 %s passed and the work is done.`n`n`#",$turn,legacy_translate_inline($turn>1?"turns have":"turn has"));
		signetsale_work();
		output("You've fulfilled that part of our bargain.'");
	}elseif ($turn==0){
		output("`#'Umm, well, thanks for nothing.'`n`n");
		output("'Perhaps you would actually like to do some work instead of wasting my time?");
	}else{
		output("`0Before you know it you're arranging items for sale and doing what you believe are menial tasks.");
		output("`n`nSoon enough, `@%s`0 %s passed and the work is done.`n`n`#",$turn,legacy_translate_inline($turn>1?"turns have":"turn has"));
	}
	$allprefs['paidturn'.$current]=legacy_num($allprefs['paidturn'.$current])+legacy_num($turn);
	$paidturn=$allprefs['paidturn'.$current];
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_set_module_pref("hoftemp",(legacy_num($current)*1000)+legacy_num($allprefs['completednum']));
	$topayturn=legacy_num($costturn)-legacy_num($paidturn);
	$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($turn);
	if ($topayturn>0){
		output("'You still have to work `@%s more %s `#before you've fulfilled your obligation of working for me.'",$topayturn,legacy_translate_inline($topayturn>1?"turns":"turn"));
		legacy_addnav("Spend More Turns","runmodule.php?module=signetsale&op=payturn");
	}
	if ($topaygold>0) legacy_addnav("Pay Gold","runmodule.php?module=signetsale&op=paygold");
	if ($topaygem>0) legacy_addnav("Pay Gems","runmodule.php?module=signetsale&op=paygems");
	if ($topayturn<=0 && $topaygold<=0 && $topaygem<=0) legacy_addnav("Collect Your Map","runmodule.php?module=signetsale&op=getmap");
}
if ($op=="paygold"){
	output("`#'You will have to pay `^%s gold`# for the map. How much would you like to give me?'",$topaygold);
	output("<form action='runmodule.php?module=signetsale&op=payoffgold' method='POST'><input name='goldp' id='goldp'><input type='submit' class='button' value='Pay Gold'></form>",true);
	legacy_addnav("","runmodule.php?module=signetsale&op=payoffgold");
	if ($topayturn>0) legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
	if ($topaygem>0) legacy_addnav("Pay Gems","runmodule.php?module=signetsale&op=paygems");
}
if ($op=="payoffgold"){
	$gold = httppost('goldp');
	$max = $session['user']['gold'];
	if ($gold < 0) $gold = 0;
	if ($gold >= $max) $gold = $max;
	if ($gold>$topaygold) {
		output("`#'Actually, I don't expect you to pay that much for the map. You only need to pay `^%s gold`#.'`n`n",$topaygold);
		$gold=$topaygold;
	}
	if ($gold>=$topaygold) output("`0You hand over `^%s gold`0 and he counts it out carefully.`n`n`#'Looks like that's enough `^gold`# to make me happy.'",$gold);
	elseif ($gold==0) output("`#'Umm, well, thanks for nothing.'`n`n'Maybe you should actually give me some gold instead of wasting my time.'`n`n");
	else output("`0You hand over the `^%s gold`0 and he counts it out carefully.`n`n",$gold);
	$allprefs['paidgold'.$current]=legacy_num($allprefs['paidgold'.$current])+legacy_num($gold);
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_set_module_pref("hoftemp",(legacy_num($current)*1000)+legacy_num($allprefs['completednum']));
	$paidgold=$allprefs['paidgold'.$current];
	$topaygold=legacy_num($costgold)-legacy_num($paidgold);
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
	if ($topaygold>0){
		output("`#'You will need `^%s gold`# more before you're paid in full for gold.'",$topaygold);
		legacy_addnav("Pay More Gold","runmodule.php?module=signetsale&op=paygold");
	}
	if ($topayturn>0) legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
	if ($topaygem>0) legacy_addnav("Pay Gems","runmodule.php?module=signetsale&op=paygems");
	if ($topayturn<=0 && $topaygold<=0 && $topaygem<=0) legacy_addnav("Collect Your Map","runmodule.php?module=signetsale&op=getmap");
}
if ($op=="paygems"){
	output("`#'You will have to pay `%%s %s`# for the map. How much would you like to give me?'",$topaygem,legacy_translate_inline($topaygem>1?"gems":"gem"));
	output("<form action='runmodule.php?module=signetsale&op=payoffgems' method='POST'><input name='gemp' id='gemp'><input type='submit' class='button' value='Pay Gems'></form>",true);
	legacy_addnav("","runmodule.php?module=signetsale&op=payoffgems");
	if ($topayturn>0) legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
	if ($topaygold>0) legacy_addnav("Pay Gold","runmodule.php?module=signetsale&op=paygold");
}
if ($op=="payoffgems"){
	$gem = httppost('gemp');
	$max = $session['user']['gems'];
	if ($gem < 0) $gem = 0;
	if ($gem >= $max) $gem = $max;
	if ($gem>$topaygem) {
		output("`#'Actually, I don't expect you to pay that much for the map. You only need to pay `%%s %s`#.'`n`n",$topaygem,legacy_translate_inline($topaygem>1?"gems":"gem"));
		$gem=$topaygem;
	}
	if ($gem>=$topaygem) output("`0You hand over`% %s %s`0 and he counts %s carefully.`n`n`#'Looks like that's enough `%gems`# to make me happy.'",$gem,legacy_translate_inline($gem>1?"gems":"gem"),legacy_translate_inline($gem>1?"them out":"it"));
	elseif ($gem==0) output("`#'Umm, well, thanks for nothing.'`n`n'Maybe you should actually give me some gems instead of wasting my time.`n`n");
	else output("`0You hand over`% %s %s`0 and he counts them out carefully.`n`n",$gem,legacy_translate_inline($gem>1?"gems":"gem"));
	$allprefs['paidgem'.$current]=legacy_num($allprefs['paidgem'.$current])+legacy_num($gem);
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_set_module_pref("hoftemp",(legacy_num($current)*1000)+legacy_num($allprefs['completednum']));
	$paidgem=$allprefs['paidgem'.$current];
	$topaygem=legacy_num($costgem)-legacy_num($paidgem);
	$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gem);
	if ($topaygem>0){
		output("`#'You will need`% %s %s `# more before you're paid in full for gems.'",$topaygem,legacy_translate_inline($topaygem>1?"gems":"gem"));
		legacy_addnav("Pay More Gems","runmodule.php?module=signetsale&op=paygems");
	}
	if ($topaygold>0) legacy_addnav("Pay Gold","runmodule.php?module=signetsale&op=paygold");
	if ($topayturn>0) legacy_addnav("Spend Turns","runmodule.php?module=signetsale&op=payturn");
	if ($topayturn<=0 && $topaygold<=0 && $topaygem<=0) legacy_addnav("Collect Your Map","runmodule.php?module=signetsale&op=getmap");
}
if ($op=="getmap"){
	output("`0You happily take the precious map from the mapmaker.");
	output("`n`nAfter some careful study of the map, you discover that the entrance to the `&%s`0 is located in",$dungeonnames[$current]);
	if ($current==1){
		output("`&%s`0.",legacy_get_module_setting("airmaploc","signetd1"));
		output("`n`n`#'Like I said, you've been warned... Do not go there unprepared.  Once you've finished exploring `&%s`#, you can come back and see what else I have to offer you.'",$dungeonnames[$current]);
		output("`n`n`0Almost as an afterthought, the vendor gives you another piece of paper. `#'Maybe this will answer some questions about what these maps are all about.'");
		output("`n`n`0You take the fragile scroll and look at it briefly.");
		output("`n`n`^Would you like to read the scroll?  If you don't want to right now, it will be available in your Bio for review.");
		if (legacy_get_module_setting("usepics")==1) {
			output("`n`n`0You decide to take a quick look at the map:`n`n");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/signetimg/d1.gif></td></tr></table></center><br>"); 
		}
		legacy_addnav("Read Scroll 1","runmodule.php?module=signetsale&op=scroll1b");
		$allprefs['scroll1']=1;
		$allprefs['sigmap1']=1;
		legacy_set_module_pref("hoftemp",1100+legacy_num($allprefs['completednum']));
	}elseif (is_module_active("signetd2") && $current==2){
		output("`&%s`0.",legacy_get_module_setting("earthmaploc","signetd2"));
		if (legacy_get_module_setting("usepics")==1){
			output("`n`n`0You decide to take a quick look at the map:`n`n");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/signetimg/d2.gif></td></tr></table></center><br>"); 
		}
		$allprefs['sigmap2']=1;
		legacy_set_module_pref("hoftemp",2100+legacy_num($allprefs['completednum']));
	}elseif (is_module_active("signetd3") && $current==3){
		output("`&%s`0.",legacy_get_module_setting("watermaploc","signetd3"));
		if (legacy_get_module_setting("usepics")==1){
			output("`n`n`0You decide to take a quick look at the map:`n`n");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/signetimg/d3.gif></td></tr></table></center><br>"); 
		}
		$allprefs['sigmap3']=1;
		legacy_set_module_pref("hoftemp",3100+legacy_num($allprefs['completednum']));
	}elseif (is_module_active("signetd4") && $current==4){
		output("`&%s`0.",legacy_get_module_setting("firemaploc","signetd4"));
		if (legacy_get_module_setting("usepics")==1){
			output("`n`n`0You decide to take a quick look at the map:`n`n");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/signetimg/d4.gif></td></tr></table></center><br>"); 
		}
		$allprefs['sigmap4']=1;
		legacy_set_module_pref("hoftemp",4100+legacy_num($allprefs['completednum']));
	}elseif (is_module_active("signetd5") && $current==5){
		output("`&%s`0.",legacy_get_module_setting("finalmaploc","signetd5"));
		output("`n`n`#'This is the last map I have to offer you from my collection of rare maps.  It's been my pleasure doing business with you.");
		output("I wish you the best of luck accomplishing this last map.  From what I recall, this is a very dangerous place to visit.'`n`n");
		output("'Good Luck!'");
		if (legacy_get_module_setting("usepics")==1){
			output("`n`n`0You decide to take a quick look at the map:`n`n");
			legacy_rawoutput("<br><center><table><tr><td align=center><img src=modules/signetimg/d5.gif></td></tr></table></center><br>"); 
		}
		$allprefs['sigmap5']=1;
		legacy_set_module_pref("hoftemp",5100+legacy_num($allprefs['completednum']));
	}else{
	//If the next of the remaining modules haven't been written/installed, this message will default
		if ($current==2) $allprefs['sigmap2']=1;
		elseif ($current==3) $allprefs['sigmap3']=1;
		elseif ($current==4) $allprefs['sigmap4']=1;
		elseif ($current==5) $allprefs['sigmap5']=1;
		$allprefs['incomplete']=1;
		output("...  Actually, after careful examination of the map, you can't find the entrance!");
		output("You look over at the vendor with an evil scowl.`n`n");
		output("`#'I'm sorry, I don't think it's ready for you to explore yet.  Please check back and see if I can tell you where it is in the future.'");
		output("`n`n`0Unfortunately, there's not much you can do at this time.  If you are looking forward to finding the next dungeon, please send a note to the ruler of the land.");
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
if ($op=="scroll1b"){
	output("`c`b`^The Aria Dungeon`0`c`b`n");
	output("The Aria Dungeon was once the center of a small community of dwarves.  About 15 years ago, a band of orcs invaded the community and defeated the dwarves.");
	output("`n`nIt is said that only the leader of the dwarves, Kilmor, and a few others escaped from the Orcs.");
}
//Bio Information starts here
if ($op=="signetnotes"){
	$userid = httpget("user");
	$strike = false;
	$allprefs=unserialize(legacy_get_module_pref('allprefs','signetsale',$userid));
	$allprefsd1=unserialize(legacy_get_module_pref('allprefs','signetd1',$userid));
	$allprefsd2=unserialize(legacy_get_module_pref('allprefs','signetd2',$userid));
	$allprefsd3=unserialize(legacy_get_module_pref('allprefs','signetd3',$userid));
	$allprefsd4=unserialize(legacy_get_module_pref('allprefs','signetd4',$userid));
	$allprefsd5=unserialize(legacy_get_module_pref('allprefs','signetd5',$userid));
	page_header("Signet Elementals");
	legacy_rawoutput("<big>");
	if ($allprefs['completednum']>0){
		output("`cSignet Recognition Title: ");
		if ($allprefs['completednum']>10) output("`^`bGreat Mage of the Signets`b");
		elseif ($allprefs['completednum']==10) output("`%Power Signet Mage");
		elseif ($allprefs['completednum']==9) output("`\$Fire Signet Mage");
		elseif ($allprefs['completednum']==8) output("`!Water Signet Mage");
		elseif ($allprefs['completednum']==7) output("`QEarth Signet Mage");
		elseif ($allprefs['completednum']==6) output("`3Air Signet Mage");
		elseif ($allprefs['completednum']==5) output("`6Dark Lord's Bane");
		elseif ($allprefs['completednum']==4) output("`1Nemesis of Mierscri");
		elseif ($allprefs['completednum']==3) output("`#Supreme Vanquisher");
		elseif ($allprefs['completednum']==2) output("`@Grand Vanquisher");
		else output("`^Vanquisher");
		output_notl("`n`c");
	}
	if ($allprefsd1['airsignet']==1) output("`c`^`bSignet Markings`c `n`c`3~ Air Signet ~`b`c");
	if ($allprefsd2['earthsignet']==1) output("`b`n`c`Q~ Earth Signet ~`c`b");
	if ($allprefsd3['watersignet']==1) output("`b`n`c`!~ Water Signet ~`c`b");
	if ($allprefsd4['firesignet']==1) output("`b`n`c`\$~ Fire Signet ~`c`b");
	if ($allprefsd5['powersignet']==1) output("`b`n`c`%~ Power Signet ~`c`b");
	legacy_rawoutput("</big>");
	if ($userid==$session['user']['acctid'] && $allprefs['scroll1']==1 && $allprefsd1['airsignet']==0 && $allprefs['completednum']==0) output("`c`b`&Scrolls of the `3E`Ql`!e`\$m`3e`Qn`!t`\$a`3l`& Signets`b`c");
	if ($userid==$session['user']['acctid'] && $allprefs['scroll1']==1) legacy_addnav("Scroll 1","runmodule.php?module=signetsale&op=scroll1&user=$userid");			
	modulehook("scrolls-signetsale");
	$return = httpget('return');
	$return = cmd_sanitize($return);
	$return = substr($return,legacy_num(strrpos($return,"/"))+1);
	tlschema("nav");
	legacy_addnav("Return whence you came",$return);
	tlschema();
	legacy_blocknav("runmodule.php?module=mapmaker");
	legacy_blocknav("runmodule.php?module=cartographer");
}
if ($op=="scroll1"){
	$userid = httpget("user");
	output("`c`b`^The Aria Dungeon`0`c`b`n");
	output("The Aria Dungeon was once the center of a small community of dwarves.  About 15 years ago, a band of orcs invaded the community and defeated the dwarves.");
	output("`n`nIt is said that only the leader of the dwarves, Kilmor, and a few others escaped from the Orcs.");
	legacy_addnav("Return to Signets","runmodule.php?module=signetsale&op=signetnotes&user=$userid");
	legacy_blocknav("runmodule.php?module=mapmaker");
	legacy_blocknav("runmodule.php?module=cartographer");
}
if ($op == "hof") {
	page_header("Hall of Fame");
	$pp = legacy_get_module_setting("frpp","signetd5");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'signetd5' AND setting = 'frhofnum' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$none = legacy_translate_inline("Mierscri is Undefeated!");
	output("`b`c`@Vanquishers of the Dark Lord Mierscri`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td></tr>");
	if (legacy_get_module_setting("dksincewin")==-1){
		$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'signetd5' AND setting = 'frhofnum' AND value > 0 ORDER BY (value+0) DESC $limit";
		$result = db_query($sql);
		if (db_num_rows($result)==0){
			output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
		}else{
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
			legacy_rawoutput("</td></tr>");
			}
		}
	}else{
		$names=legacy_translate_inline(array("`)DarkSlayer","`&Vanquisher","`@Grand Vanquisher","`#Supreme Vanquisher","`1Nemesis","`6Bane of Evil","`3Air Mage","`QEarth Mage","`!Water Mage","`\$Fire Mage","`%Power Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage","`^Signet Mage"));
		$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'signetsale' AND setting = 'completednum' AND value > 0 ORDER BY (value+0) DESC $limit";
		$result = db_query($sql);
		if (db_num_rows($result)==0){
			output_notl("<tr class='trlight'><td colspan='3' align='center'>`&$none`0</td></tr>",true);
		}else{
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
				output_notl("`@%s`0",$names[$row['value']]);
				legacy_rawoutput("</td></tr>");
			}
		}
	}
	legacy_rawoutput("</table>");
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=signetsale&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	if (is_module_active("mapmaker")){
		if(legacy_get_module_setting("mapmaker")==1) legacy_blocknav("runmodule.php?module=mapmaker");
	}
	if (is_module_active("cartographer")){
		if(legacy_get_module_setting("mapmaker")==1) legacy_blocknav("runmodule.php?module=cartographer");
	}
	villagenav();
}
if ($op == "hof2") {
	page_header("Hall of Fame");
	$pp = legacy_get_module_setting("pp");
	$pageoffset = (int)$page;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
	$limit = "LIMIT $pageoffset,$pp";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'signetsale' AND setting = 'hoftemp' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	$count = db_num_rows($result);
	if ((legacy_num($pageoffset) + legacy_num($pp)) < $total){
		$cond = legacy_num($pageoffset) + legacy_num($pp);
	}else{
		$cond = $total;
	}
	if ($total>$pp){
		legacy_addnav("Pages");
		for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
			legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=signetsale&op=hof&page=".(legacy_num($p)/legacy_num($pp)+1));
		}
	}
	$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("module_userprefs").".userid, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'signetsale' AND setting = 'hoftemp' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$temple1 = legacy_translate_inline("`b`c`3~ Aria Dungeon ~`c`b`0");
	$temple2 = legacy_translate_inline("`b`c`Q~ Aarde Temple ~`c`b`0");
	$temple3 = legacy_translate_inline("`b`c`!~ Wasser's Castle ~`c`b`0");
	$temple4 = legacy_translate_inline("`b`c`\$~ Fiamma's Fortress ~`c`b`0");
	$temple5 = legacy_translate_inline("`b`c`%~ Dark Lair ~`c`b`0");
	$none = legacy_translate_inline("No Signet Heroes Yet");
	output("`b`c`@Status of the Quest for the Elemental Signets`c`b`n`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>");
	output($rank);
	legacy_rawoutput("</td><td>");
	output($name);
	legacy_rawoutput("</td><td>");
	output($temple1);
	legacy_rawoutput("</td><td>");
	output($temple2);
	legacy_rawoutput("</td><td>");
	output($temple3);
	legacy_rawoutput("</td><td>");
	output($temple4);
	legacy_rawoutput("</td><td>");
	output($temple5);
	legacy_rawoutput("</td></tr>");
	if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='7' align='center'>`&$none`0</td></tr>",true);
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
			$allprefss=unserialize(legacy_get_module_pref('allprefs','signetsale',$row['userid']));
			$allprefsd1=unserialize(legacy_get_module_pref('allprefs','signetd1',$row['userid']));
			if ($allprefsd1['complete']>0) $text1 = legacy_translate_inline("`b`c`@~ Completed ~`c`b`0");
			elseif ($allprefsd1["airsignet"]>0) $text1 = legacy_translate_inline("`b`c`!~ Has Signet ~`c`b`0");
			elseif ($allprefss['sigmap1']>0) $text1 = legacy_translate_inline("`c`^~ Has Map ~`c`0");
			elseif ($allprefss['paidgold1']>0||$allprefss['paidgem1']>0||$allprefss['paidturn1']>0) $text1 = legacy_translate_inline("`c`\$~ Financing ~`c`0");
			elseif ($allprefss['dkopen1']>0) $text1 = legacy_translate_inline("`c`&~ Started ~`c`0");
			else $text1 = legacy_translate_inline("`c`)Not Started`c`0");
			output_notl($text1);
			legacy_rawoutput("</td><td>");
			$allprefsd2=unserialize(legacy_get_module_pref('allprefs','signetd2',$row['userid']));
			if ($allprefsd2['complete']>0) $text2 = legacy_translate_inline("`b`c`@~ Completed ~`c`b`0");
			elseif ($allprefsd2["earthsignet"]>0) $text2 = legacy_translate_inline("`b`c`!~ Has Signet ~`c`b`0");
			elseif ($allprefss['sigmap2']>0) $text2 = legacy_translate_inline("`c`^~ Has Map ~`c`0");
			elseif ($allprefss['paidgold2']>0||$allprefss['paidgem2']>0||$allprefss['paidturn2']>0) $text2 = legacy_translate_inline("`c`\$~ Financing ~`c`0");
			elseif ($allprefss['dkopen2']>0) $text2 = legacy_translate_inline("`c`&~ Started ~`c`0");
			else $text2 = legacy_translate_inline("`c`)Not Started`c`0");
			output_notl($text2);
			legacy_rawoutput("</td><td>");
			$allprefsd3=unserialize(legacy_get_module_pref('allprefs','signetd3',$row['userid']));
			if ($allprefsd3['complete']>0) $text3 = legacy_translate_inline("`b`c`@~ Completed ~`c`b`0");
			elseif ($allprefsd3["watersignet"]>0) $text3 = legacy_translate_inline("`b`c`!~ Has Signet ~`c`b`0");
			elseif ($allprefss['sigmap3']>0) $text3 = legacy_translate_inline("`c`^~ Has Map ~`c`b`0");
			elseif ($allprefss['paidgold3']>0||$allprefss['paidgem3']>0||$allprefss['paidturn3']>0) $text3 = legacy_translate_inline("`c`\$~ Financing ~`c`0");
			elseif ($allprefss['dkopen3']>0) $text3 = legacy_translate_inline("`c`&~ Started ~`c`0");
			else $text3 = legacy_translate_inline("`c`)Not Started`c`0");
			output_notl($text3);
			legacy_rawoutput("</td><td>");
			$allprefsd4=unserialize(legacy_get_module_pref('allprefs','signetd4',$row['userid']));
			if ($allprefsd4['complete']>0) $text4 = legacy_translate_inline("`b`c`@~ Completed ~`c`b`0");
			elseif ($allprefsd4["firesignet"]>0) $text4 = legacy_translate_inline("`b`c`!~ Has Signet ~`c`b`0");
			elseif ($allprefss['sigmap4']>0) $text4 = legacy_translate_inline("`c`^~ Has Map ~`c`0");
			elseif ($allprefss['paidgold4']>0||$allprefss['paidgem4']>0||$allprefss['paidturn4']>0) $text4 = legacy_translate_inline("`c`\$~ Financing ~`c`0");
			elseif ($allprefss['dkopen4']>0) $text4 = legacy_translate_inline("`c`&~ Started ~`c`0");
			else $text4 = legacy_translate_inline("`c`)Not Started`c`0");
			output_notl($text4);
			legacy_rawoutput("</td><td>");
			$allprefsd5=unserialize(legacy_get_module_pref('allprefs','signetd5',$row['userid']));
			if ($allprefsd5["powersignet"]>0) $text5 = legacy_translate_inline("`b`c`@~ Completed ~`c`b`0");
			elseif ($allprefss['sigmap5']>0) $text5 = legacy_translate_inline("`c`^~ Has Map ~`c`0");
			elseif ($allprefss['paidgold5']>0||$allprefss['paidgem5']>0||$allprefss['paidturn5']>0) $text5 = legacy_translate_inline("`c`\$~ Financing ~`c`0");
			elseif ($allprefss['dkopen5']>0) $text5 = legacy_translate_inline("`c`&~ Started ~`c`0");
			else $text5 = legacy_translate_inline("`c`)Not Started`c`0");
			output_notl($text5);
			legacy_rawoutput("</td></tr>");
		}
	}
	legacy_rawoutput("</table>");
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	if (is_module_active("mapmaker")){
		if(legacy_get_module_setting("mapmaker")==1) legacy_blocknav("runmodule.php?module=mapmaker");
	}
	if (is_module_active("cartographer")){
		if(legacy_get_module_setting("mapmaker")==1) legacy_blocknav("runmodule.php?module=cartographer");
	}
	villagenav();
}
page_footer();

function signetsale_work(){
	global $session;
	switch(e_rand(1,5)){
		case 1:
			output("'Well, you've certainly done a really mediocre job.");
		break;
		case 2:
			output("'Your organizational skills are pretty impressive.  Good Job!");
		break;
		case 3:
			output("'I think you've made more of a mess than there was before you started.  Very disappointing.");
		break;
		case 4:
			output("'Hold on for a second.  Let me think.  Oh yeah, I DID know a monkey with more talent than you have.");
		break;
		case 5:
			output("'Wonderful!  Keep up the good work.");
		break;
	}
}
?>