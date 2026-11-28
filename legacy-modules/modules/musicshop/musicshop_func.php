<?php
function musicshop_musicheader(){
	legacy_addnav("V?Return to the Village","village.php");
	page_header("Music Shoppe");
	output("`n`c`b`%Amleine's `%M`4usic `%S`4hop`n`n`c`b");
}
function musicshop_musicnavs(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$choice=$allprefs['choice'];
	legacy_addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	if ($allprefs['nummastered']>0) legacy_addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
	if ($choice>0 && $choice<=5) legacy_addnav("Practice","runmodule.php?module=musicshop&op=practiceplay");
	if ($choice>5 && $choice<=10) legacy_addnav("Build","runmodule.php?module=musicshop&op=startbuild");
	if ($choice>10) legacy_addnav("Compose","runmodule.php?module=musicshop&op=startcompose");
}
function musicshop_goodanimal(){
	global $session;
	output("`n`n `%Amleine`Q comes around the counter and gives you a hug. It seems to be a little therapeutic for her to be able to share this story with you.");
	output("It makes you feel good to be able to give something back to her.`n`nYou gain `@3 extra turns`Q!`n`n");
	$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
	legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
}
function musicshop_badanimal(){
	global $session;
	output("`%'Oh, no, I said it was something else.'`n`n'It's not really too important. But thanks for listening!'`n`n");
	output("`QYou feel a little guilty for not giving `%Amleine`Q your full attention.`n`nYou lose `&One Charm`Q because of your guilt.`n`n");
	$session['user']['charm']--;
	legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
}
function musicshop_rightrace(){
	global $session;
	$goldlesson=legacy_num(legacy_get_module_setting("goldlevel"))*legacy_num($session['user']['level']);
	output("For some reason, my music doesn't seem to win them over like it does the other races.'`n`n `%Amleine`Q smiles and looks at you with appreciation for listening.");
	output("`n`n`%'Today's lesson is free! In fact, I'm going to give you enough money for a lesson, but I'll let you decide how you want to spend it.'");
	output("`n`n`QYou gain `^%s Gold`Q and also an `@Extra Turn`Q!`n`n",$goldlesson);
	$session['user']['turns']++;
	$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($goldlesson);
	legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
}
function musicshop_wrongrace(){
	global $session;
	output("`%'Oh, no, I have no hatred for them. It was the other race.'`n`n'It's not really too important. But thanks for listening!'`n`n`QYou feel a very guilty for not giving `%Amleine`Q your full attention.`n`n");
	if ($session['user']['turns']>=2) {
		output("You `@Lose Two Turns`Q because of your guilt.`n`n");
		$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(2);
	}elseif ($session['user']['turns']==1) {
		output("You `@lose One Turn`Q and `&Two Charm`Q because of your guilt.`n`n");
		$session['user']['turns']--;
		$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
	}elseif ($session['user']['turns']=0) {	
		output("You `&Lose Three Charm`Q because of your guilt.`n`n");
		$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(3);
	}			
	legacy_addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
}
function musicshop_firstlesson(){
	global $session;
	output("`Qand soon complete your first lesson!`n`n`%Amleine `Qcompliments you on your skills and mentions that you have a lot of potential.");
	output("`n`n`%'I hope to see you when you've reached your next level!'`n`n`QYour excitement over your first lesson gives you the energy for `@one more turn`Q!");
	output("`n`nYou leave the shop with excited prospects of future lessons.");
	$session['user']['turns']++;
}
function musicshop_levelstudy(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($session['user']['level']==1) $allprefs['level1']=1;
	elseif ($session['user']['level']==2) $allprefs['level2']=1;
	elseif ($session['user']['level']==3) $allprefs['level3']=1;
	elseif ($session['user']['level']==4) $allprefs['level4']=1;
	elseif ($session['user']['level']==5) $allprefs['level5']=1;
	elseif ($session['user']['level']==6) $allprefs['level6']=1;
	elseif ($session['user']['level']==7) $allprefs['level7']=1;
	elseif ($session['user']['level']==8) $allprefs['level8']=1;
	elseif ($session['user']['level']==9) $allprefs['level9']=1;
	elseif ($session['user']['level']==10) $allprefs['level10']=1;
	elseif ($session['user']['level']==11) $allprefs['level11']=1;
	elseif ($session['user']['level']==12) $allprefs['level12']=1;
	elseif ($session['user']['level']==13) $allprefs['level13']=1;
	elseif ($session['user']['level']==14) $allprefs['level14']=1;
	elseif ($session['user']['level']==15) $allprefs['level15']=1;
	$allprefs['musicvisit']=legacy_num($allprefs['musicvisit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
function musicshop_lute(){
	output("`%'The history of the `^Lute`% is ancient, going back far beyond written history that currently exists.");
	output("Through the crusades and trade, it was spread throughout Europe, and it was adopted as an instrument by the Europeans.");
	output("Frets were added and eventually the strings were doubled.'`n`n");
	//information thanks to http://home.earthlink.net/~guitarandlute/lute.html
}
function musicshop_fiddle(){
	output("`%'Primitive bowed instruments of many types exist around the world and some are still widely used, but the modern `!Fiddle`% first appeared in Italy in the early 16th century.");
	output("The modern classical violin has a longer neck and fingerboard, and a greater neck angle than the original baroque design, in order to provide more volume.'`n`n");
	//information thanks to http://www.hobgoblin-usa.com/faqfiddle.htm
}
function musicshop_bagpipes(){
	output("`%'`\$B`@a`\$g`@p`\$i`@p`\$e`@s`% existed in many forms in many places around the world.");
	output("In each country the basic instrument was the same, a bag with a chanter and one or more drones.");
	output("Some of these were mouth blown while others used a bellows attachment to supply the air.");
	output("The bag provided a sustained tone while the musician took a breath and allowed several tones to be played at once.'`n`n");
	//information thanks to http://www.visitdunkeld.com/bagpipe-history.htm
}
function musicshop_flute (){
	output("`%'The `#'flute family'`% is the oldest in the category of woodwind instruments.");
	output("Throughout history the size of the tube along the flutes length has evolved in respect to its bore shape.");
	output("In the Renaissance the `#flute`% was a simple cylindrical wooden tube with embouchure hole and finger holes, stopped at the end above the embouchure hole.");
	output("To achieve a greater range, the bore of the baroque flute was modified to a slightly tapered conical shape with the larger radius at the embouchure hole and the smaller radius at the bell end.'`n`n");
	//information thanks to http://community.middlebury.edu/%7Ebeyer/s/history.html
}
function musicshop_kettledrums(){
	output("`%'Historically, `#Kettledrums`% have been used throughout many Islamic and Middle Eastern nations; carved images of these instruments from Mesopotamia date back to at least the 4000 B.C., while instructions for building them have been found on ancient Babylonian tablets.");
	output("They have also played a significant role in European music since the 13th century.");
	output("First brought to the west by soldiers during the Crusades, kettle drums were traditionally associated with military bands and campaigns.");
	output("These and other instruments were used to mark time, to signal attack and strike fear in one's opponents.'`n`n");
	//information thanks to http://www.si.umich.edu/chico/instrument/pages/ktldrm_gnrl.html	
}
function musicshop_earlylesson(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$choice=$allprefs['choice'];
	$musicstudy=legacy_translate_inline(array("","play the lute","play the fiddle","play bagpipes","play the flute","play kettledrums","make a lute","make a fiddle","make bagpipes","make a flute","make kettledrums","compose festival music","compose madrigal music","compose dirges","compose symphonies","compose sonatas"));
	switch(e_rand(1,35)){
		case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: case 18: case 19:
			output("`QYou thank `%Amleine`Q for her help and sing some of the music that you learned as you leave the shop.`n`n");
		break;
		case 20: case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29: case 30: 
			output("`QYour confidence increases. When you leave the shop, people notice that you're walking with a little more pride.`n`nYou `&Gain One Charm Point`Q.");
			$session['user']['charm']++;
		break;
		case 31: case 32: case 33:
			output("`QThis was exhilarating. You learned things that opened your mind and awareness of the world.");
			output("`n`nYou `@Gain One Extra Turn`Q!`n`nIn fact, `%Amleine`Q is so impressed that she starts calling you `%'Maestro'`Q and offers to change that to your official title.");
			output("`n`nWould you like that to be your new title?");
			$session['user']['turns']++;
			legacy_addnav("Maestro Title","runmodule.php?module=musicshop&op=maestro");
		break;	
		case 34:
			output("`%Amleine`Q looks at you with a bit of disappointment.`n`n`%'This really wasn't your best lesson, you know that?");
			output("I think that you need to practice a little more.'`n`n`QYou decide to `@stay a turn`Q in order to try to figure out what you were doing wrong.");
			$session['user']['turns']--;
		break;	
		case 35:
			output("`%Amleine`Q looks at you with disbelief.");
			output("`n`n`%'You think you're going to learn how to `&%s`% without trying?",$musicstudy[$choice]);
			output("No.  You won't. I'm sorry, but you're wasting my time. Come back when you've gained a level and some maturity.'");
			output("`n`n`QYou feel very guilty for your poor performance today. Unfortunately, you don't get credit for this visit. You will have to work even harder to master your lessons after this mistake.");	
			$allprefs['musicvisit']=legacy_num($allprefs['musicvisit'])-1;
			legacy_set_module_pref('allprefs',serialize($allprefs));
		break;
	}
}
function musicshop_midlesson(){
	global $session;
	$goldlesson=legacy_num(legacy_get_module_setting("goldlevel"))*legacy_num($session['user']['level']);
	switch(e_rand(1,35)){
		case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: case 18: case 19:
			output("`%'Well, you are exceeding my expectations. I have to admit, I wasn't sure you could accomplish so much in so little time.");
			output("You're doing wonderfully!'`n`n`QYou leave the office with a smile and a positive outlook.`n`n");
		break;
		case 20: case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29:
			output("She starts to clap. She smiles and looks at you.`n`n`%'Yes, you're getting better than I had ever dreamed.'`n`n`QThe music grows inside you and you leave with a happy song in your heart.");
			apply_buff('happysong',array(
				"name"=>"`%Happy Song",
				"rounds"=>5,
				"wearoff"=>"`%The song starts to fade",
				"atkmod"=>1.03,
				"roundmsg"=>"You slash and sing 'It's a beautiful day in the neighborhood...'",
			));
		break;
		case 30: case 31:
			output("`%'With such talent, I have a feeling you'll go far!'`n`n`QYou `@Gain One Extra Turn`Q and `&One Extra Charm`Q!");
			$session['user']['turns']++;
			$session['user']['charm']++;
		break;	
		case 32: case 33: case 34:
			output("`%Amleine`Q looks at you and grimaces.`n`n`%'Good Lord what was that muck? Ugh.  I can't even look at you.'`n`n");
			output("`QHer disappointment makes you feel uncomfortable with yourself. You `&Lose one Charm`Q.");
			$session['user']['charm']--;
		break;	
		case 35:
			output("`%Amleine`Q looks at you... you can't tell what she's thinking. She lifts her hands as if to strike you but instead starts a slow clap, smiling all the while.");
			output("`n`n`%'This lesson was amazing... worthy of someone much more advanced than I would have ever predicted.");
			output("I can't imagine charging you for such a performance. In fact, I think you deserve your money back plus that much more as a gift of my appreciation for your performance.'");
			output("`n`n Amleine `Qgives you `^%s gold `Qfor your amazing performance.",legacy_num($goldlesson)*2);
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(legacy_num($goldlesson)*2);
		break;
	}
}
function musicshop_latelesson(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$musicitem=legacy_translate_inline(array("","lute","fiddle","bagpipes","flute","kettledrums","lute","fiddle","bagpipe","flute","kettledrum","festival piece","madrigal","dirge","symphony","sonata"));
	$choice=$allprefs['choice'];
	switch(e_rand(1,35)){
		case 1: case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10: case 11: case 12: case 13: case 14: case 15: case 16: case 17: case 18: case 19:
			output("`%'You are well on the way to mastering the %s. In fact, soon I will not be able to teach you any more.'",$musicitem[$choice]);
			output("`n`n`QThis is turning out to be a very good experience for you. You finish the lesson, smile, and head out of the `%M`4usic `%S`4hop`Q.`n`n");
		break;
		case 20: case 21: case 22: case 23: case 24: case 25: case 26: case 27: case 28: case 29:
			output("`%'You're doing a great job. Keep up the good work.'`n`n`QYou smile and gather your instrument and get ready to leave the store.");
			output("However, you notice a colorful little gem stuck to the bottom of your shoe. You smile and toss it in your pouch.`n`nHow cool! You `%found a gem`Q!");
			$session['user']['gems']++;
		break;
		case 30: case 31: case 32:
			output("`%'Unbelievably well done, my friend. Just spectacular.'");
			output("`Q`n`nYou feel quite happy about today's lesson, and decide that there are some extra monsters in the forest that should meet your `w`Q.`n`nYou `@Gain 2 Extra Turns`Q!`n`n");
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
		break;	
		case 33: case 34:
			output("`%Amleine`Q looks at you and shakes her head sadly.`n`n`%'No, that's not really going to impress anyone. Honestly.  You should just hang your head and shame and practice a little more.'`n`n");
			if ($session['user']['turns']>=1) {
				output("`QHer disappointment makes you feel uncomfortable with yourself. You `&Lose one Charm`Q and decide you should spend `@an extra turn`Q practicing some more.");
				$session['user']['charm']--;
				$session['user']['turns']--;
			}else{
				output("`QHer disappointment makes you feel uncomfortable with yourself. You `&Lose Two Charm`Q and end up practicing some more.");
				$session['user']['charm']= legacy_num($session['user']['charm']) - legacy_num(2);
			}
		break;	
		case 35:
			output("`%Amleine `Qstops you in the middle of your performance.`n`n`%'Who ARE you? This really isn't up to your normal level of excellence.");
			output("Perhaps today just isn't your day.'`n`n`QYou leave the store realizing that today just isn't your day.`n`nIn fact, this has a damper on the rest of your day.`n`n");
			apply_buff('badday',array(
				"name"=>"`%Bad Day",
				"rounds"=>100,
				"wearoff"=>"`%The dissonance dissolves and you feel the sadness lift.",
				"atkmod"=>.97,
				"defmod"=>.97,
				"roundmsg"=>"Nothing is going right today.  It's just a bad day...",
			));
		break;	
	}
}
function musicshop_mastercheck(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if ($allprefs['plute']==1) $allprefs['plute']=2;	
	if ($allprefs['pfiddle']==1) $allprefs['pfiddle']=2;		
	if ($allprefs['pbagpipes']==1) $allprefs['pbagpipes']=2;		
	if ($allprefs['pflute']==1) $allprefs['pflute']=2;			
	if ($allprefs['pkettledrums']==1) $allprefs['pkettledrums']=2;
	if ($allprefs['mflute']==1) $allprefs['mflute']=2;			
	if ($allprefs['mfiddle']==1) $allprefs['mfiddle']=2;
	if ($allprefs['mbagpipes']==1) $allprefs['mbagpipes']=2;	
	if ($allprefs['mflute']==1) $allprefs['mflute']=2;	
	if ($allprefs['mkettledrums']==1) $allprefs['mkettledrums']=2;		
	if ($allprefs['festival']==1) $allprefs['festival']=2;
	if ($allprefs['madrigal']==1) $allprefs['madrigal']=2;
	if ($allprefs['dirges']==1) $allprefs['dirges']=2;
	if ($allprefs['symphonies']==1) $allprefs['symphonies']=2;
	if ($allprefs['sonatas']==1) $allprefs['sonatas']=2;
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
function musicshop_mastercount(){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$num=0;
	if ($allprefs['plute']==2) $num++;
	if ($allprefs['pfiddle']==2) $num++;
	if ($allprefs['pbagpipes']==2) $num++;
	if ($allprefs['pflute']==2) $num++;
	if ($allprefs['pkettledrums']==2) $num++;
	if ($allprefs['mlute']==2) $num++;
	if ($allprefs['mfiddle']==2) $num++;
	if ($allprefs['mbagpipes']==2) $num++;
	if ($allprefs['mflute']==2) $num++;
	if ($allprefs['mkettledrums']==2) $num++;
	if ($allprefs['festival']==2) $num++;
	if ($allprefs['madrigal']==2) $num++;
	if ($allprefs['dirges']==2) $num++;
	if ($allprefs['symphonies']==2) $num++;
	if ($allprefs['sonatas']==2) $num++;
	$allprefs['nummastered']=$num;
	legacy_set_module_pref('allprefs',serialize($allprefs));
}

?>