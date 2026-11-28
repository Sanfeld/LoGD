<?php
function musicshop_award(){
	global $session;
	musicshop_musicheader ();
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['award']=1;
	$choice=$allprefs['choice'];
	$musicitem=legacy_translate_inline(array("","lute","fiddle","bagpipes","flute","kettledrums","lute","fiddle","bagpipe","flute","kettledrum","festival piece","madrigal","dirge","symphony","sonata"));
	if ($choice<=5){
		output("`QYou go into the village square and take out your `&%s`Q.",$musicitem[$choice]);
		output("You begin playing the instrument and a small crowd gathers.");
		output("Before you know it, your fingers are flying across the instrument and the crowd `@'Ooooos'`Q and `@'ahhhhs'`Q.");
		output("`n`n`%Amleine`Q watches with a big smile.`n`n");
		output("You finish the performance and stand to take a bow.");
		output("The adrenaline courses through you.");
		output("It feels like the applause never ends!`n`n");	
		output("You put the `&%s`Q down and take another bow.",$musicitem[$choice]);
		output("Yes, you truly have mastered the `&%s`Q.`n`n",$musicitem[$choice]);
		if ($choice==1){
			//I know 10 forest fights sounds like a lot, but remember, they are level 15 and ready to fight the dragon.  10 Forest Fights are kinda useless for most activities.
			output("The energy is exhilarating.");
			output("`n`n`bYou `@Gain 10 extra turns`Q, `&an attack`Q, and `&a defense`Q.");
			output("`b`n`n`%Amleine`Q hugs you, congratulates you, and gives you a `b`%L`4ute `%P`4erformance `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(10);
			$session['user']['defense']++;
			$session['user']['attack']++;
			$allprefs['plute']=2;
			legacy_addnews("%s`% demonstrated mastery in `^Playing the Lute`%!!",$session['user']['name']);
			debuglog("received 10 turns, 1 defense, and 1 attack for mastering the lute.");
		}elseif ($choice==2){
			output("An old man comes up to you crying.");
			output("He introduces himself.");
			output("`n`n`#'My name is `2Grand Master Fiddler Vanderick`#, perhaps you've heard of me.");
			output("I was once recognized as the best `!fiddle`# player to walk the earth.");
			output("Today, I think that I have heard a performance better than any I have performed myself.'");
			output("`n`n`QYou bow low to such a wonderful compliment and then shake his hand.");
			output("With this touch, you feel a pulse of energy sweep across your body.");
			output("Some of his powers have entered into you, and you feel changed.`n`n");
			output("The energy is exhilarating.");
			output("`n`n`bYou `#Gain the `!Fiddle Mastery`# Buff`Q.");
			output("`b`n`n`%Amleine`Q hugs you, congratulates you, and gives you a `b`%F`4iddle `%P`4erformance `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			apply_buff('fiddlemaster',array(
				"name"=>"`!Fiddle Mastery",
				"rounds"=>25,
				"wearoff"=>"`!The magic from the old Fiddler fades.",
				"atkmod"=>1.5,
				"defmod"=>1.5,
				"regen"=>5,
				"roundmsg"=>"The magic from the old Fiddler surges from you.",
			));
			$allprefs['pfiddle']=2;
			legacy_addnews("%s`% demonstrated mastery in `#Playing the Fiddle`%!!",$session['user']['name']);
			debuglog("received a powerful buff for mastering the fiddle.");
		}elseif ($choice==3){
			$gold=e_rand(5000,10000);
			$gems=e_rand(5,15);
			output("You look at the crowd and notice that everyone is `@S`\$c`@o`\$t`@t`\$i`@s`\$h`Q!!");
			output("They all empty their `^gold`Q and `%gem`Q belts at your feet.");
			output("The energy is exhilarating.");
			output("`n`n `b You gather up `^%s Gold`Q and `%%s Gems`Q!",$gold,$gems);
			output("`b`n`n`%Amleine`Q hugs you, congratulates you, and gives you a `b`%B`4agpipe `%P`4erformance `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
			$allprefs['pbagpipes']=2;
			legacy_addnews("%s`% demonstrated mastery in `@Playing the Bagpipes`%!!",$session['user']['name']);
			debuglog("received $gold and $gems for mastering the bagpipes.");
		}elseif ($choice==4){
			output("`QYou know that this meant a lot to `%Amleine`Q.");
			output("After all, the `&Flute`Q is her favorite instrument.");
			output("She looks at you and closes her `@brilliant green`Q eyes and she starts to cast a spell.");
			output("The energies start to envelope your whole body.");
			output("You know that you're unstoppable.`n`n");
			output("The energy is exhilarating.");
			output("`n`n`bYou `#Gain `%Amleine's Blessing`Q.");
			output("`b`n`n`%Amleine`Q hugs you, congratulates you, and gives you a `b`%F`4lute `%P`4erformance `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			apply_buff('amleine',array(
				"name"=>"`%Amleine's Blessing",
				"rounds"=>8,
				"wearoff"=>"`%Although the power of the blessing fades, the inspiration doesn't.",
				"invulnerable"=>1,
				"roundmsg"=>"`@You are protected by `%Amleine's Blessing`@ from all harm.",
			));
			$allprefs['pflute']=2;
			legacy_addnews("%s`% demonstrated mastery in `#Playing the Flute`%!!",$session['user']['name']);
			debuglog("received 8 turns of invulnerability for mastering the flute.");
		}elseif ($choice==5){
			output("`QEveryone knows that drummers are the best!");
			output("They are SOOO dreamy!`n`n");
			output("The energy from your performance is exhilarating.");
			output("`n`n`bYou `&Gain 5 Charm`Q, `@2 Extra Turns`Q, and `&2 defense points`Q.");
			output("`b`n`n`%Amleine`Q hugs you, congratulates you, and gives you a `b`%K`4ettledrum `%P`4erformance `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['charm']= legacy_num($session['user']['charm']) + legacy_num(5);
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(2);
			$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(2);
			$allprefs['pkettledrums']=2;
			legacy_addnews("%s`% demonstrated mastery in `%Playing the Kettledrums`%!!",$session['user']['name']);
			debuglog("received 5 charm, 2 turns, and 2 defense for mastering the kettledrums.");
		}
	}elseif ($choice<=10){
		output("`QYou meet Seth in the Village square and hand him your hand made `&%s`Q.",$musicitem[$choice]);
		output("He stops to look over it for a couple of minutes.`n`nHe gives the`&");
		if ($choice==6) output("lute`Q an experimental strum");
		if ($choice==7) output("fiddle`Q an experimental strum");
		if ($choice==8) output("bagpipes`Q an experimental blow");
		if ($choice==9) output("flute`Q an experimental blow");
		if ($choice==10) output("kettledrum`Q an experimental beat");
		output("and looks at you with a smile.");
		output("`n`n`4'I think I'm ready to perform!'`n`n");
		output("`QYou stand next to `%Amleine`Q and watch the performance.");
		output("Seth plays flawlessly, in fact, you can't remember him ever performing so well before.");
		output("`n`nHe finishes the performance to a vivid round of applause and comes over to shake your hand.");
		output("`n`n`4'This is the most amazing `&%s`4 I have ever played.",$musicitem[$choice]);
		output("Thank you for letting me use your instrument.'");
		if ($choice==6){
			output("`Q He hands back your lute and smiles as he walks away.`n`n");
			output("`%'He's never given such a wonderful compliment to anyone before.");
			output("He really must like that lute.'`n`n");
			output("`%Amleine's`Q words uplift you, and you decide it's time to show that `@Green Dragon`Q who's in charge.");
			output("`n`nYou collect the `^gold`Q from the audience and find that you've made `^2000 gold`Q!!`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%L`4ute `%C`4raftwork `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			apply_buff('lutemaker',array(
				"name"=>"`!Lute Maker Power",
				"rounds"=>5,
				"wearoff"=>"`!The sounds of the Lute fade.",
				"atkmod"=>2,
				"roundmsg"=>"You hit with more power than ever imagined.",
			));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(2000);
			$allprefs['mlute']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Making Lutes`%!!",$session['user']['name']);
			debuglog("received a buff and 2000 gold for mastering lute making.");
		}
		if ($choice==7){
			output("`QHe offers to buy the instrument from you.`n`n");
			output("Since you don't have much use for a fiddle, you sell it to Seth for `^500 gold`Q and `%5 gems`Q.`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%F`4iddle `%C`4raftwork `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(500);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(5);
			$allprefs['mfiddle']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Making Fiddles`%!!",$session['user']['name']);
			debuglog("received 500 gold and 5 gems for mastering fiddle making.");
		}
		if ($choice==8){
			output("`Q He hands back your `@bagpipes`Q and hands you a bottle from his sac.");
			output("`n`n`4'This is a wonderful augmentation potion.");
			output("You're bagpipes have made me remember how much I appreciate a good instrument.");
			output("And I give you this potion to show that I don't forget quality.'");
			output("`n`n`QYou toast to his health and down the magic potion.");
			if (legacy_get_module_setting("permhp")==1) {
				output("Suddenly, your `\$hitpoints increase`Q and your `\$maximum hitpoints improve by 4`Q.`n`n");
				$session['user']['maxhitpoints']= legacy_num($session['user']['maxhitpoints']) + legacy_num(4);
				debuglog("received 4 permanent hitpoints and a temporary hitpoint boost for mastering fiddle making.");
			}else{
				output("Suddenly, your `\$hitpoints increase`Q.`n`n");
				debuglog("received a temporary hitpoint boost for mastering fiddle making.");
			}
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%B`4agpipe `%C`4raftwork `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			if ($session['user']['hitpoints']<(legacy_num($session['user']['maxhitpoints'])+150)) {
				$session['user']['hitpoints']= legacy_num($session['user']['maxhitpoints'])+150;
			}else{
				$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(100);
			}
			$allprefs['mbagpipes']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Making Bagpipes`%!!",$session['user']['name']);
		}
		if ($choice==9){
			output("`QYou bask in the compliment and draw inner strength.");
			output("`n`nYou gain `&5 Attack Points`Q!!");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%F`4lute `%C`4raftwork `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num(5);
			$allprefs['mflute']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Making Flutes`%!!",$session['user']['name']);
			debuglog("received 5 attack points for mastering flute making.");
		}
		if ($choice==10){
			output("`QYou bask in the compliment and draw inner strength.");
			output("`n`nYou gain `&5 Defense Points`Q!!");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%K`4ettledrum `%C`4raftwork `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num(5);
			$allprefs['mkettledrums']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Making Kettledrums`%!!",$session['user']['name']);
			debuglog("received 5 defense points for mastering kettledrum making.");
		}
	}elseif ($choice>10){
		output("`QYou meet `%Amleine`Q in the village square.");
		output("To your surprise, you see");
		if ($choice==11) output("the local festival musicians gathered around fresh copies of your `@F`2estival `^M`6usic`Q.");
		if ($choice==12) output("the official court musicians formally gathered around fresh copies of your `%M`5adrigal `%M`5usic`Q.");
		if ($choice==13) output("several professional musicians preparing to play your `)Dirge `Q in a memorial ceremony for the warriors that died to establish the kingdom.");
		if ($choice==14) output("a professional orchestra gathered together to play your `3Symphony`Q.");
		if ($choice==15) output("a select quartet of the highest quality musicians ready to play your `\$S`4onata`Q.");
		output("`n`nYou sit in the audience next to `%Amleine`Q and listen to your composition.`n`n");
		if ($choice==11){
			output("Soon everyone in the square is dancing happily to your song.");
			output("It's some of the best festival music that has been played in quite a long time.");
			output("Each dancer comes by and leaves `^some gold`Q and `%a gem`Q at your feet.");
			output("`n`n  At the end of your composition, you find you've made `^2200 gold`Q and `%12 gems`Q!`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%F`4estival `%M`4usic `%C`4omposition `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(2200);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(12);
			$allprefs['festival']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Festival Music Composition`%!!",$session['user']['name']);
			debuglog("received 2200 gold and 22 gems for mastering festival music composition.");
		}
		if ($choice==12){
			output("Soon enough, the `&King`Q has come to enjoy your music.");
			output("It's the highest honor you can imagine!`n`n");
			output("Pride spreads through you and you feel much stronger because of it!");
			output("In fact, it's almost as if the musical notes will fight for you!`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%M`4adrigal `%M`4usic `%C`4omposition `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$dkb = round(legacy_num($session['user']['dragonkills'])*.1);
			apply_buff('musicalnotes', array(
				"startmsg"=>"`n`%The notes from the M`4adrigal `%M`4sic`% help you!",
				"name"=>"`%Music Power",
				"rounds"=>5,
				"wearoff"=>"The music fades.",
				"minioncount"=>5,
				"minbadguydamage"=>0,
				"maxbadguydamage"=>3+legacy_num($dkb),
				"effectmsg"=>"`%The note cuts like a knife for `\${damage}`) damage.",
				"effectnodmgmsg"=>"`%It isn't affected by this note.",
				"effectfailmsg"=>"`%It doesn't hear this note.",
			));
			$allprefs['madrigal']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Madrigal Music Composition`%!!",$session['user']['name']);
			debuglog("received a buff for mastering festival music composition.");
		}
		if ($choice==13){
			output("After the ceremony has finished, a lonely old widow dressed all in black comes to thank you for the music.");
			output("`n`n`)'It reminds me so much of the bravery and strength that my husband demonstrated when he died helping make this kingdom the great place that it is.");
			output("I want to give you a gift from our household as a thank you.'`n`n");
			output("`QYou collect `^1000 Gold `Qand `%5 Gems`Q from the old lady.");
			output("However, as you touch the treasure, one of the `\$g`^e`@m`#s `Qexudes a wonderful power and you gain `\$50 temporary hitpoints`Q!`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%D`4irge `%C`4omposition `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(1000);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(5);
			$session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(50);
			$allprefs['dirges']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Dirge Music Composition`%!!",$session['user']['name']);
			debuglog("received 1000 gold, 5 gems, and 50 hitpoints for mastering dirge music composition.");
		}
		if ($choice==14){
			output("The audience goes completely silent and not even a cough is heard.");
			output("It's a complete success!");
			output("`n`nThe conductor brings you on stage to take a bow and you bask in your success.`n`n");
			output("`%Amleine`Q brings you some magical flowers.");
			output("`n`nYou `&Gain 1 Attack`Q, `&1 Defense`Q, `\$1 Permanent Hitpoint`Q, `&1 charm, `^1000 Gold`Q and `%10 Gems`Q!!`n`n");	
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%S`4ymphony `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(1000);
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num(10);
			$session['user']['charm']++;
			$session['user']['maxhitpoints']++;
			$session['user']['defense']++;
			$session['user']['attack']++;
			$allprefs['symphonies']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Symphony Music Composition`%!!",$session['user']['name']);
			debuglog("received 1000 Gold, 10 gems, 1 permanent hitpoint, 1 charm, 1 defense, and 1 attack for mastering symphony music composition.");
		}
		if ($choice==15){
			output("The music soars and your heart beats with the rhythm.");
			output("The people love your music and `%Amleine`Q smiles at your amazing success.`n`n");
			output("A small child walks up to you and hands you her teddy bear.");
			output("`n`n`^'I love your song so much, I want to give you this bear.'");
			output("`n`n`QShe walks away with a smile and you stare at the bear.");
			output("An old man in the audience jumps up yelling `@'That's my Bobo! That's my Bobo!'`Q");
			output("His friendly assistant looks at you and offers you `^10,000 gold `Q for the bear.");
			output("You happily accept and watch the old man cradle the teddy bear.");
			output("`n`n`#'Okay,'`Q you think, `#'That was kinda weird.'`Q`n`n");
			output("`%Amleine`Q hugs you, congratulates you, and gives you a `b`%S`4onata `%C`4ertificate `%o`4f `%M`4astery`Q`b.`n`n");
			output("`c`b`\$C`^o`@n`#g`!r`%a`\$t`^u`@l`#a`!t`%i`\$o`^n`@s`#!`b`c");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(10000);				
			$allprefs['sonatas']=2;
			legacy_addnews("%s`% demonstrated mastery in `&Sonata Music Composition`%!!",$session['user']['name']);
			debuglog("received for mastering sonata music composition.");
		}
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	musicshop_mastercount();
}
?>