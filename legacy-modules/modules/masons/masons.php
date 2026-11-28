<?php
	global $session;
	require_once("modules/masons/masons_func.php");
	
	$op = httpget('op');
	page_header("Secret Order of Masons");
	output("`n`c`b`&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons`n`n`c`b");
	legacy_rawoutput("<big>");
	legacy_rawoutput("<big>");
	output("`b`c`&T`)he `&F`)irst `&R`)ule `&O`)f `&T`)he `&M`)asons `&I`)s `&T`)hat `&Y`)ou `&D`)o `&N`)ot `&S`)peak `&O`)f `&T`)he `&M`)asons!`b`c`n`n");
	legacy_rawoutput("</big>");
	legacy_rawoutput("</big>");
	$dragonkills=$session['user']['dragonkills'];
	$golddues=legacy_get_module_setting("dues");
	$dkban=legacy_get_module_setting("dkban");
	$dismisstime=legacy_get_module_setting("dismisstime");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$dksincego=$allprefs['dksincego'];

if ($op=="superon") {
	output("`^`b`cSuperuser Notice`b`c`n");
	output("`^You now have access to `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons`^.");
	output("Please forward any problems to me on dragonprime.");
	output("`n`nThanks,`n`nDaveS");
	legacy_set_module_pref("supermember",1);
	legacy_addnav("Order Lounge");
	legacy_addnav("`^Return to The Order","runmodule.php?module=masons&op=enter");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
}
if ($op=="superoff") {
	output("`^`b`cSuperuser Notice`b`c`n");   
	output("`^In order to access `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons`^ you will need to be invited through the quarry as all players must.");
	output("However, you can still access the `&M`)asons `&O`)rder`^ by adjusting the user preferences in the Grotto.");
	output("`n`nPlease forward any problems to me on dragonprime.");
	output("`n`nThanks,`n`nDaveS");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
}
if ($op=="superuserwarning") {
	require_once("modules/masons/masons_suwarning.php");
	masons_suwarning();
}
if ($op=="warningsharing" || $op=="nonspecwarning") {
	masons_masonnav1();
	legacy_addnav("Masons To Discipline");
	legacy_addnav("Search Again","runmodule.php?module=masons&op=superuserwarning");
	$id = legacy_get_module_setting("disciplineid");
	$name = legacy_get_module_setting("disciplinename");	
	output("`^A warning letter has been sent to %s`^.",legacy_get_module_setting("disciplinename"));
	$subj = sprintf("`\$Warning Letter `&From `&T`)he `&M`)asons");
	if ($op=="warningsharing"){
		$body = sprintf("`&Dear %s`&,`n`nYou are receiving this letter as a `\$Warning`& that you are suspected of sharing secrets about `&T`)he `&O`)rder`&. If this behavior is found to be true, you will be dismissed.  This is the only warning you will receive.`n`nSincerely,`n`n `&N`)armyan`&",$name);
		debuglog("sent a Masons Order warning letter to $name for sharing Mason Information.");
		debuglog($session['user']['name'] . "`0 sent a Masons Order warning letter to $name`0 for sharing Mason Information.");	
	}else{
		$body = sprintf("`&Dear %s`&,`n`nYou are receiving this letter as a `\$Warning`& that you are suspected of violating one of the rules of `&T`)he `&O`)rder`&. If this behavior is found to be true, you will be dismissed.  This is the only warning you will receive.`n`nSincerely,`n`n `&N`)armyan`&",$name);
		debuglog("sent a non-specific Masons Order letter to $name for sharing information.");
		debuglog($session['user']['name'] . "`0 sent a Masons Order warning letter to $name`0 for non-specific Mason violation.", $id);
	}
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
}
if ($op=="dismisssharing" || $op=="nonspecdismiss") {
	masons_masonnav1();
	legacy_addnav("Masons To Discipline");
	legacy_addnav("Search Again","runmodule.php?module=masons&op=superuserwarning");
	$id = legacy_get_module_setting("disciplineid");
	$name = legacy_get_module_setting("disciplinename");
	output("`^A dismissal letter has been sent to %s`^.",legacy_get_module_setting("disciplinename"));
	$subj = sprintf("`\$Dismissal Notice`& from `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons");
	//If banning is allowed this adds one to the number of times dismissed
	$allprefs=unserialize(legacy_get_module_pref('allprefs','masons',$id));
	if ($dismisstime>0){
		$allprefs['dismisscount']=legacy_num($allprefs['dismisscount'])+1;
		legacy_set_module_pref('allprefs',serialize($allprefs),'masons',$id);
	}
	$allprefs=unserialize(legacy_get_module_pref('allprefs','masons',$id));
	//If banning is allowed and player has exceeded the allowed dismissals, triggers the banning
	if ($dismisstime>0 && $allprefs['dismisscount']>=$dismisstime){
		$allprefs['permaban']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs),'masons',$id);
	}
	$allprefs=unserialize(legacy_get_module_pref('allprefs','masons',$id));
	if ($op=="dismisssharing"){
		//This sends a letter that informs player of PERMANENT ban
		if (($dismisstime>0)&&($dkban==0)) $body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the first rule of `&T`)he `&O`)rder`& by sharing information about us.  We have removed your tattoo and revoked your membership.`n`n This ban is permanent. You will `\$NEVER`& be invited back into `&T`)he `&O`)rder`&. `n`n  My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name']);
		//This sends a letter that informs player of Ban for a setting number of dks
		if ($dismisstime>0 && $dkban>0 && $allprefs['dismisscount']>=$dismisstime) $body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the first rule of `&T`)he `&O`)rder`& by sharing information about us.  We have removed your tattoo and revoked your membership. `n`n This ban will be in effect until you have completed %s `@Dragon Kills`&. After you have completed them, you may one day get invited back into`&T`)he `&O`)rder`&. My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name'],$dkban);
		//This sends a letter that informs the player of a simple dismissal
		if ($dismisstime==0||($dismisstime>0 && $dkban>0  && $allprefs['dismisscount']<$dismisstime)) $body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the first rule of `&T`)he `&O`)rder`& by sharing information about us.  We have removed your tattoo and revoked your membership.  Perhaps you can join again some other day. My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name']);
		debuglog("dismissed $name from Masons Order for sharing information.");
		debuglog($session['user']['name'] . "`0 dismissed $name`0 from the Masons Order for sharing Information");
	}else{
		//This sends a letter that informs player of PERMANENT ban
		if (($dismisstime>0)&&($dkban==0))$body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the rules of `&T`)he `&O`)rder`&.  We have removed your tattoo and revoked your membership. `n`n This ban is permanent. You will `\$NEVER`& be invited back into `&T`)he `&O`)rder`&. `n`n  My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name']);
		//This sends a letter that informs player of Ban for a setting number of dks
		if (($dismisstime>0)&&($dkban>0) && ($allprefs['dismisscount']>=$dismisstime))$body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the rules of `&T`)he `&O`)rder`&.  We have removed your tattoo and revoked your membership.  `n`n This ban will be in effect until you have completed %s `@Dragon Kills`&. After you have completed them, you may one day get invited back into`&T`)he `&O`)rder`&. My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name'],$dkban);
		//This sends a letter that informs the player of a simple dismissal
		if ($dismisstime==0 || ($dismisstime>0 && $dkban>0 && $allprefs['dismisscount']<$dismisstime))$body = sprintf("`n`&D`)ear `^%s`&,`n`nYou have violated the rules of `&T`)he `&O`)rder`&.  We have removed your tattoo and revoked your membership.  Perhaps you can join again some other day. My decision is non-negotiable.`n`nSincerely,`n`n`&N`)armyan`n",$session['user']['name']);
		debuglog("dismissed $name from Masons Order for non-specific reason.");
		debuglog($session['user']['name'] . "`0 dismissed $name`0 from the Masons Order for a non-specific violation", $id);
	}
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$allprefs['masonmember']=0;
	$allprefs['tatpain']=0;
	$allprefs['benefit']=0;
	$allprefs['donated']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs),'masons',$id);
	legacy_set_module_pref("masonnumber",0,"masons",$id);
	if (legacy_get_module_setting("newestid")==$id) legacy_set_module_setting("newestmember","Nobody");
}
if ($op=="enter") {
	require_once("modules/masons/masons_enter.php");
	masons_enter();
}

if ($op=="reviewdues"){
	masons_masonnav1();
	output("`&The T`)reasurer`& reviews the current policy regarding dues for `&T`)he `&O`)rder`&.`n`n");
	output("`7'Dues are to be paid every `b`&%s days`b`7.'`n`n",legacy_get_module_setting("duetime"));
	if ($allprefs['duestime']==0) output("'Today is the `b`&last day`b left in this cycle. New dues will be assessed tomorrow.'`n`n");
	elseif ($allprefs['duestime']==1) output("'There is currently `b`& one day`7`b left in this cycle until new dues will be assessed.'`n`n");
	else output("'There are currently `b`&%s days`7`b left in this cycle until new dues will be assessed.'`n`n",$allprefs['duestime']);
	if ($allprefs['duespaid']<$golddues) output("`7'The dues are `^%s gold`7 and you still owe `^%s gold`7.  Benefits cannot be accessed until you have paid all of your dues.'",$golddues,legacy_num($golddues)-legacy_num($allprefs['duespaid']));
	else output("`7'Your current dues are paid in full.'`n`n");
}
if ($op=="duestopay"){
	masons_masonnav1();
	output("`&The T`)reasurer`& takes you to his office to review your dues.");
	output("`n`n`7'The dues are `^%s gold`7 and you still owe `^%s gold`7.",$golddues,legacy_num($golddues)-legacy_num($allprefs['duespaid']));
	output("Benefits cannot be accessed until you have paid all of your dues.'");
	output("`n`n'How much would you like to contribute to your dues today?'");
	output("<form action='runmodule.php?module=masons&op=payoffdues' method='POST'><input name='duesp' id='duesp'><input type='submit' class='button' value='Pay Dues'></form>",true);
	legacy_addnav("","runmodule.php?module=masons&op=payoffdues");
}
if ($op=="payoffdues"){
	require_once("modules/masons/masons_payoffdues.php");
	masons_payoffdues();
}
if ($op=="chair") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `@'Relaxation Lounge'`&.`n`n");
	output("By using a special massage chair, you `@Gain 2 Extra Turns`&.`n`n");
	$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
	debuglog("gained 2 extra turns as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="wealth") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&O`)rder `&C`)offers`&.`n`n");
	$gold=e_rand(400,600);
	output("The `&T`)reasurer`& hands you `^%s Gold`&.`n`n",$gold);
	$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
	debuglog("gained $gold gold as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="health") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&O`)rder `&A`)pothecary`&.`n`n");
	$hitpoints=e_rand(20,30);
	output("The `&A`)pothecary`& hands you a delicious elixir that gives you `\$%s Hitpoints`&.`n`n",$hitpoints);
	$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num($hitpoints);
	debuglog("gained $hitpoints hps as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="sparkle") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&O`)rder `&G`)emologist`&.`n`n");
	$gems=e_rand(1,2);
	output("Thanks to the work of several of the best `&M`)asons `&in the `@Q`3uarry `&you receive ");
	if ($gems==1) output(" `%1 Gem.`n`n");
	if ($gems==2) output(" `%2 Gems.`n`n");
	$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
	debuglog("gained $gems gems as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="occult") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&L`)ibrary`&.`n`n");
	$favor=e_rand(30,40);
	output("With some study of the books in the `&L`)ibrary`&, you read a spell that gives you`\$ %s Favor`&.`n`n",$favor);
	$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favor);
	debuglog("gained $favor favor as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="charisma") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&O`)rder `&C`)osmetologist`&.`n`n");
	$charm=e_rand(1,2);
	output("You apply a thick white cream all over your face.");
	output("You improve your `bCharm by %s`b.`n`n",$charm);
	$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num($charm);
	debuglog("gained $charm charm as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="travel") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	output("`&You are guided to the `&E`)xperimental `&L`)ab`&.`n`n");
	$travel=e_rand(2,3);
	output("You are given one of `&T`)he `&O`)rder's`& newest discoveries.");
	output("It's a `#salve`& that you apply to your legs.");
	output("`n`nYou apply the salve and gain `#%s Extra Travels`& for the day.`n`n",$travel);
	legacy_increment_module_pref("traveltoday",-legacy_num($travel),"cities");
	debuglog("gained $travel travel as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="purehealth") {
	$upotion = legacy_get_module_pref('potion', 'potions');
	output("`&You are guided to the `&W`)ine `&R`)oom`&.`n`n");
	if ($upotion>=5){
		output("You look at `&T`)he `&O`)rder's`& Special Select Bottles.");
		output("They work well as `@Healing `!Potions`&, but you don't have any room to carry one.");
		output("`n`n The `&W`)inesmith`& shrugs and tells you that this won't count as a use of one of your benefits for today.`n`n");
		masons_masonnav1();
	}else{
		$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("You are given one of `&T`)he `&O`)rder's`& Special Select Bottles.");
		output("This will work for a `@Healing `!Potion`&.`n`n");
		legacy_increment_module_pref('potion',1,'potions');
		masons_masonbenefit1();
		debuglog("gained a healing potion as a Mason Benefit.");
  }
}
if ($op=="goodevil"){
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	require_once("modules/masons/masons_goodevil.php");
	masons_goodevil();
}
if ($op=="alignevil") {
	$alignment=legacy_get_module_pref("alignment","alignment");
	if ($alignment<=legacy_get_module_setting("evilalign","alignment")) output("`&You walk down to the 'K`)itten `&P`)oking`&' room and get busy.`n`n  After an adequate amount of poking, you feel ");
	elseif(($alignment>legacy_get_module_setting("evilalign","alignment"))&&($alignment<legacy_get_module_setting("goodalign","alignment"))) output("`&You run over to the orphanage, snag some candy, and run back to `&T`)he `&O`)rder`&.`n`n  Yes, this definately makes you ");
	elseif($alignment>=legacy_get_module_setting("goodalign","alignment")) output("`&With a twinkle in your eye, you go outside, steal the blind man's pencils, and even drop some `Qslugs`& in so he thinks the pleasant 'plinking' sound is `^gold`& being dropped in. `n`n My, you really are ");
	output("`\$More Evil`&! Bwa ha ha ha!`n`n");
	legacy_increment_module_pref("alignment",-3,"alignment");
	debuglog("worsened alignment as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="aligngood") {
	$alignment=legacy_get_module_pref("alignment","alignment");
	if ($alignment<=legacy_get_module_setting("evilalign","alignment")) output("`&You walk down to the 'K`)itten `&C`)uddling`&' room and get busy. `n`n The kittens purr and purr with your love!  You are a ");
	elseif(($alignment>legacy_get_module_setting("evilalign","alignment"))&&($alignment<legacy_get_module_setting("goodalign","alignment"))) output("`&After a stop at the `&C`)andy `&S`)toreroom`&, you take the candy over to see the smiling faces of the orphans.  `n`nYes, this definately makes you a ");
	elseif($alignment>=legacy_get_module_setting("goodalign","alignment")) output("`&Some intensive labor in the P`)encil `&F`)actory`&, you produce a very impressive %s pencils!`n`n You are a ",e_rand(10,100));
	output("`@Better Person`&! Awwwww!`n`n");
	legacy_increment_module_pref("alignment",3,"alignment");
	debuglog("improved alignment as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="alignnothing"){
	output("`&Yeah, you like the way you are.");
	output("Why mess with perfection?");
	output("`n`nJust so you know, this counts for a use of a benefit for today.`n`n");
	masons_masonbenefit1();
	debuglog("did nothing for their alignment as a Mason Benefit.");
}
if ($op=="afterlife"){
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$gravefights=e_rand(3,4);
	output("`&You enter a dark room with a large mirror. In front of the mirror is a strange incantation. You read the incantation out loud and suddenly `\$Ramius`& appears in the mirror.");
	output("`n`n`\$'Hello, `&M`)ason`\$. Your `&O`)rder`\$ has pleased me, and therefore I grant you `b%s Extra Torments`b if you decide to visit me today.'",$gravefights);
	output("`n`n`&The mirror fades back to your reflection and you leave the room.`n`n");
	$session['user']['gravefights']= legacy_num($session['user']['gravefights']) + legacy_num($gravefights);
	debuglog("gained $gravefights torments as a Mason Benefit.");
	masons_masonbenefit1();
}
if ($op=="dexterity"){
	if ($allprefs['defenseboost']==0){
		$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
		$allprefs['defenseboost']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("`&You walk over to the `&G`)ymnasium`& and meet G`)irard `&T`)hibault`&, one of the greatest fencing masters in the land.");
		output("`n`nHe looks at your `w and shows you a couple of tricks for defending yourself against attacks.`n`nYou gain `bOne Defense`b.");
		$session['user']['defense']++;
		debuglog("gained one defense as a Mason Benefit.");
		masons_masonbenefit1();
	}else{
		output("`&You walk over to the `&G`)ymnasium`& and chat with G`)irard `&T`)hibault`&.`n`n`7'Unfortunately I cannot teach you any more right now.");
		output("You would require much more intensive study to learn anything more from me. Perhaps you should stop by after you kill the `@Green Dragon`7.'`n`n`&You won't be charged a benefit for your visit.`n`n");
		masons_masonnav1();
	}
}
if ($op=="strength"){
	if ($allprefs['attackboost']==0){
		$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
		$allprefs['attackboost']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("`&You walk over to the `&G`)ymnasium`& and meet `&R`)idolfe `&C`)apo `&F`)erro`&, one of the greatest fencing masters in the land.");
		output("`n`nHe looks at your `w and shows you a couple of tricks for attacking with more efficiency.`n`nYou gain `bOne Attack`b.");
		$session['user']['attack']++;
		debuglog("gained one attack as a Mason Benefit.");
		masons_masonbenefit1();
	}else{
		output("`&You walk over to the `&G`)ymnasium`& and chat with `&R`)idolfe `&C`)apo `&F`)erro`&.`n`n`7'Unfortunately I cannot teach you any more right now.");
		output("You would require much more intensive study to learn anything more from me. Perhaps you should stop by after you kill the `@Green Dragon`7.'`n`n`&You won't be charged a benefit for your visit.`n`n");
		masons_masonnav1();
	}
}
if ($op=="exercise"){
	if ($allprefs['expboost']==0){
		$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
		$allprefs['expboost']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		$expbonus=legacy_num($session['user']['dragonkills'])*e_rand(4,6);
		$expgain =((legacy_num($session['user']['level'])*e_rand(7,14))+legacy_num($expbonus));
		output("`&In the `&B`)ack `&Y`)ard `&is a training facility. You have a great workout and gain `#%s Experience`&.`n`n",$expbonus);
		$session['user']['experience']= legacy_num($session['user']['experience']) + legacy_num($expgain);
		debuglog("gained $expgain exp as a Mason Benefit.");
		masons_masonbenefit1();
	}else{
		output("`&When you arrive in the `&B`)ack `&Y`)ard`&, you take one look at the exercise equipment and decide there is no way you can tolerate another workout today.");
		output("`n`nYou'll be able to come back tomorrow.`n`n");
		output("`&You won't be charged a benefit for your visit.`n`n");
		masons_masonnav1();
	}
}
if ($op=="artistry") {
	if ($allprefs['incspecialty']==0){
		$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
		$allprefs['incspecialty']=1;
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("`&The resident `&M`)agical `&F`)airy`& taps you on the head with her `QWand`&. The magic surges through you, and you feel your magical art grow inside.`n`n`QYou Advance in your Specialty`&.");
		require_once("lib/increment_specialty.php");
		increment_specialty("`Q");
		output("`n");
		masons_masonbenefit1();
		debuglog("gained incremented specialty as a Mason Benefit.");
	}else{
		output("`&The `&F`)airy `&looks at you and whacks you with her `QWand`&.`n`nNothing happens.`n`nShe hits you again.`n`nAnd again.");
		output("`n`nAnd again.`n`nShe looks at you and shrugs.`n`n`7'Oh yeah, this only works once a dragon kill.");
		output("Well, you won't be charged a benefit for your visit.'`n`n`&You give a weak smile, rub your head, and go on your merry way.`n`n");
		masons_masonnav1();
	}
}
if ($op=="newweapon") {
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	require_once("modules/masons/masons_newweapon.php");
	masons_newweapon();
}
if ($op=="newarmor"){
	$allprefs['benefit']=legacy_num($allprefs['benefit'])+1;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	require_once("modules/masons/masons_newarmor.php");
	masons_newarmor();
}
if ($op=="givemason") {
	require_once("modules/masons/masons_givemason.php");
	masons_givemason();
}
if ($op=="givenonmason") {
	require_once("modules/masons/masons_givenonmason.php");
	masons_givenonmason();
}
if ($op=="givepeace") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `@Spell of Energy`& on %s`&.",$name);
	output("`n`n%s`& receives `@1 Extra Turn`&.`n`n",$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `@1 Extra Turn`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  Please enjoy them.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET turns=turns+1 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 1 ff to $name as a Mason gift.");
}
if ($op=="givewealth") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `^Spell of Wealth`& on %s`&.`n`n%s`& receives `^400 Extra Gold`&.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `^400 Extra Gold`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  Please enjoy it.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET gold=gold+400 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 400 gold to $name as a Mason gift.");
}
if ($op=="givehealth") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `\$Spell of Health`& on %s`&.`n`n%s`& receives `\$20 Extra Temporary Hitpoints`&.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `\$20 Extra Temporary Hitpoints`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  Please enjoy them.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET hitpoints=hitpoints+20 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 20 temporary hitpoints to $name as a Mason gift.");
}
if ($op=="givesparkle") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `%Sparkly Spell`& on %s`&.`n`n%s`& receives `%One Gem`&.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `5One Gem`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  Please enjoy it.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET gems=gems+1 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave one gem to $name as a Mason gift.");
}
if ($op=="giveoccult") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `\$Spell of the Occult`& on %s`&.`n`n%s`& receives `\$30 Favor`&.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `\$30 Favor`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  We hope you don't need it.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET deathpower=deathpower+30 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 30 favor to $name as a Mason gift.");
}
if ($op=="givecharisma") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `bSpell of Charisma`b on %s`&.`n`n%s`& receives `bOne Charm`b.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `bOne Charm`b through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  You look Marvelous!`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET charm=charm+1 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 1 charm to $name as a Mason gift.");
}
if ($op=="givetravel") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `QSpell of Swiftness`& on %s`&.`n`n%s`& receives `QTwo Extra Travels`&.`n`n",$name,$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `QTwo Extra Travels`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  We hope you don't need it.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	legacy_increment_module_pref("traveltoday",-2,"cities",$id);
	debuglog("gave 2 extra travels to $name as a Mason gift.");
}
if ($op=="givepurehealth") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `@Spell `!of `@Pure `!Health`& on %s`&.`n`n",$name);
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	require_once("lib/systemmail.php");
	if (legacy_get_module_pref("potion","potions",$id) < 5) {
		output("%s`& receives a `@Healing `!Potion`&.`n`n",$name);
		$body = sprintf("`&Dear %s`&,`n`nYou have received a free `@Healing `!Potion`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  We hope you don't need it.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
		systemmail($id,$subj,$body);
		legacy_increment_module_pref("potion",1,"potions",$id);
		debuglog("gave a healing potion to $name as a Mason gift.");
	}else{
		output("%s`& already has `b`@5 Healing Potions`b`& so is unable to receive the benefit of this spell.",$name);
		output("`n`n The `&M`)agic `&U`)ser`& apologizes, but tells you that he has done everything that was required of him.`n`n");
		$body = sprintf("`&Dear %s`&,`n`nOne of our `&M`)asons`& tried to send you a free `@Healing `!Potion`& as an anonymous gift. However, you already are carrying as many potions as you could hold, so we are unable to deliver it. We hope you never need to use any of them.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
		systemmail($id,$subj,$body);
	}
	masons_giftmasons();
	masons_masonbenefit1();
}
if ($op=="giveafterlife") {
	$name = $allprefs['gifttoname'];
	output("`&You are guided to the `&M`)ason `&S`)pell `&R`)oom`&.`n`n");
	output("The resident `&M`)agic `&U`)ser`& casts a `\$Spell of Deference to Ramius`& on %s`&.",$name);
	output("`n`n%s`& receives `\$3 Torments`&.`n`n",$name);
	masons_giftmasons();
	masons_masonbenefit1();
	$id = $allprefs['gifttoid'];
	$subj = sprintf("`&A Special Gift from T`)he `&M`)asons");
	$body = sprintf("`&Dear %s`&,`n`nYou have received `\$3 Extra Torments`& through an anonymous gift from one of the members of `&T`)he `&O`)rder`&.  We hope you don't need them.`n`nSincerely,`n`n `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons",$name);
	require_once("lib/systemmail.php");
	systemmail($id,$subj,$body);
	$sql = "UPDATE ". db_prefix("accounts") . " SET gravefights=gravefights+3 WHERE acctid='$id'";
	db_query($sql);
	debuglog("gave 3 torments to $name as a Mason gift.");
}
if ($op=="givedexterity") {
	require_once("modules/masons/masons_givedexterity.php");
	masons_givedexterity();
}
if ($op=="givestrength") {
	require_once("modules/masons/masons_givestrength.php");
	masons_givestrength();
}
if ($op=="accept") {
	output("`&You barely hesitate before you stand up proudly to accept the offer.`n`nA slow smile comes across `&N`)armyan`&'s face and she takes your hand and walks you down a series of long corridors.");
	output("Soon you are lost in the maze of hallways. `&N`)armyan`& opens a door and before you know what's happening, you find yourself sitting on a chair with your legs and hands bound.");
	output("`n`n`7'Unfortunately, one of the most painful costs of membership is the tattoo you noticed on my hand earlier. Unlike other tattoos, the ink we use is a little, how can I explain this?");
	output("Well, it's a little more `4painful`7 than usual.'`n`n`&A strange man with a VERY mean looking needle starts to jab deep into your hand. The pain is unbearable, and before you can scream, you lose consciousness.`n`n");
	legacy_addnav("`&T`)he `&T`)attoo","runmodule.php?module=masons&op=tattoo");
}
if ($op=="tattoo") {
	//adopted from Shannon Brown's Petra's Tattoo parlor
	output("`&After what may have been minutes or hours, you wake to find yourself lying on a luxurious bed. Disoriented and alarmed, you sit up and notice that `&N`)armyan `&is close by.");
	output("`n`n`7'The tattoo will take quite a while to heal. And for the next %s days when you wake, it will remind you of the price our `&O`)rder`7 requires for membership.",$allprefs['tatpain']);
	output("I offer no apologies for this. I suffered through the same, as did all other members. You will wear this mark with pride as it will remind you that you are one of the elite.");
	output("Another cost is that all `^your gold on hand`7 has been	accepted as a `^'donation'`7 to the `&O`)rder `&T`)attoo `&A`)rtist`7.'`n`n`7");
	output("`&You look down at your hand and notice the same tattoo on your hand that you saw on `&N`)armyan`&.`n`n`c`b`&S`)o`&M`b`c`n");
	output("`&She pauses and presses her hand firmly against your tattoo, sending a wave of`\$ unbearable pain`& through you. Before you lose consciousness once again, you hear `&N`)armyan`& whisper into your ear...");
	output("`n`n`7'Welcome to `&T`)he `&S`)ecret `&O`)rder `&o`)f `&M`)asons`7.'`n`n`&The `\$pain`& reduces your `\$hitpoints to one`&.");
	output("You will not have the strength to return to the forest today and you `@Lose all your Turns`&.`n`nWill this be worth it?");
	legacy_increment_module_setting("masonnum",1);
	legacy_set_module_pref("masonnumber",legacy_get_module_setting("masonnum"));
	$allprefs['tatpain']=legacy_num(legacy_get_module_setting("healnumber"))+ e_rand(0,5);
	$allprefs['masonmember']=1;
	$allprefs['duespaid']=0;
	$allprefs['duestime']=legacy_get_module_setting("duetime");
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$session['user']['hitpoints']=1;
	$session['user']['turns']=0;
	$session['user']['gold']=0;
	legacy_addnav("`&T`)he `&P`)arlor","runmodule.php?module=masons&op=rules");
	debuglog("received a tattoo to the Masons and became a member of the order.");
}
if ($op=="rules") {
	require_once("modules/masons/masons_rules.php");
	masons_rules();
}
if ($op=="office") {
	output("`&You go back to `&N`)armyan's`& office.");
	output("She looks up at you and smiles.`n`n`7'Welcome back.");
	output("How can I help you today?'`n`n ");
	legacy_addnav("Order Issues");
	legacy_addnav("`&Discuss Benefits","runmodule.php?module=masons&op=benefits");
	legacy_addnav("`&Review Rules","runmodule.php?module=masons&op=rules");
	legacy_addnav("`&View Membership List","runmodule.php?module=masons&op=memberlist");
	legacy_addnav("`&Return To The Lounge","runmodule.php?module=masons&op=enter");
	legacy_addnav("Quit The Order");
	legacy_addnav("Quit","runmodule.php?module=masons&op=quit");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
}
if ($op=="benefits") {
	require_once("modules/masons/masons_benefits.php");
	masons_benefits();
}
if ($op=="donate") {
	legacy_addnav("The Order");
	legacy_addnav("`&Top Donors List","runmodule.php?module=masons&op=donorlist");
	legacy_addnav("`&Narmyan's Office","runmodule.php?module=masons&op=office");
	legacy_addnav("`&The Lounge","runmodule.php?module=masons&op=enter");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
	output("`&You go to the `&T`)reasurer`& to offer a donation.");
	output("`n`nHe takes out a ledger and looks at you happily.");
	output("`n`n`7'Although we can't offer any special gifts for donating, it does help maintain the fiscal strength of `&T`)he `&O`)rder`7.'");
	output("`n`n'How much will you be able to donate today?'");
	output("<form action='runmodule.php?module=masons&op=donategold' method='POST'><input name='donate' id='donate'><input type='submit' class='button' value='donate'></form>",true);
	legacy_addnav("","runmodule.php?module=masons&op=donategold");
}
if ($op=="donategold"){
	legacy_addnav("The Order");
	legacy_addnav("`&Donate More","runmodule.php?module=masons&op=donate");
	legacy_addnav("`&Top Donors List","runmodule.php?module=masons&op=donorlist");
	legacy_addnav("`&Narmyan's Office","runmodule.php?module=masons&op=office");
	legacy_addnav("`&The Lounge","runmodule.php?module=masons&op=enter");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
	$donate = httppost('donate');
	$max = $session['user']['gold'];
	if ($donate < 0) $donate = 0;
	if ($donate >= $max) $donate = ($max);
	if ($max < $donate) {
		output("`&The `&T`)reasurer `&looks at you bewildered.");
		output("`7'You know, you don't have that much gold!'`n`n");
	}else{
		$allprefs['donated']=legacy_num($allprefs['donated'])+legacy_num($donate);
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("`&The `&T`)reasurer `&happily accepts your donation of`^ %s gold`& and records the amount for the T`)op `&D`)onors `&L`)ist`&.",$donate);
		output("`n`n`7'So far you've donated `^%s gold`7 to `&T`)he `&O`)rder`7.",$allprefs['donated']);
		output("Thank you very much!'");
		$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($donate);
		debuglog("donated $donate gold to the Masons Order.");
	 }
}
if ($op=="donorlist") {
	require_once("modules/masons/masons_donorlist.php");
	masons_donorlist();
}
if ($op=="quit") {
	output("`&N`)armyan`& looks at you with a bit of concern.`n`n");
	output("`7'Very few members decide that they would rather not participate in our `&O`)rder`7.");
	output("I understand if you do not wish to remain with us, but I want you to consider your decision carefully.");
	output("We do not penalize members for leaving and you may find membership granted to you again in the future if you continue to show the qualities that we value.");
	output("There are no refunds of dues unfortunately and your	tattoo will be removed.'");
	output("`n`n'I would like to give you one more chance to reconsider.'");
	output("`n`n'Are you sure you want to quit?'");
	legacy_addnav("Yes, I want to Leave","runmodule.php?module=masons&op=quitforgood");
	legacy_addnav("No, Let me return to the Lounge","runmodule.php?module=masons&op=enter");
}
if ($op=="quitforgood") {
	output("`&You explain that you're really not into this kinda thing.");
	output("You're sorry, you've made a mistake.`n`n");
	output("`&N`)armyan`& doesn't seem too disappointed.");
	output("`n`n`7'Well, some people aren't really worthy to be here anyways.");
	output("You	just go on your merry way.");
	output("Perhaps if you ever get another chance, you'll reconsider.'");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
	$allprefs['offermember']=0;
	$allprefs['masonmember']=0;
	$allprefs['tatpain']=0;
	$allprefs['benefit']=0;
	$allprefs['donated']=0;
	$allprefs['duespaid']=0;
	$allprefs['duestime']=legacy_get_module_setting("duetime");
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_set_module_pref("masonnumber",0);
	if (legacy_get_module_setting("newestid")==$session['user']['acctid']) legacy_set_module_setting("newestmember","Nobody");
	debuglog("voluntarily quit the Masons Order.");
}
if ($op=="memberlist") {
	require_once("modules/masons/masons_memberlist.php");
	masons_memberlist();
}
if ($op=="decline") {
	output("`&You explain that you're really not into this kinda thing.");
	output("You're sorry, you've made a mistake.`n`n");
	output("`&N`)armyan`& doesn't seem too disappointed.");
	output("`n`n`7'Well, some people aren't really worthy to be here anyways.");
	output("You just go on your merry way.");
	output("Perhaps if you ever get another chance, you'll reconsider.'");
	legacy_addnav("Village");
	legacy_addnav("Return to Village","village.php");
	$allprefs['offermember']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	debuglog("declined membership into the Masons Order.");
}
page_footer();
?>