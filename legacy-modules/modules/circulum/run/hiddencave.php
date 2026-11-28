<?php
page_header("The Secret Cave");
output("`c`t~~~ `3T`!he `3S`!ecret `3C`!ave `t~~~`c`n`n");
legacy_addnav("Leave...");
legacy_addnav("Leave the cave","forest.php");
legacy_addnav("Actions");
$subop=httpget('subop');
switch ($subop) {
	case "confirm":
		$module=httpget('item');
		modulehook("circulum-chosen",array("chosen"=>$module));
		//execute here the module and what it needs to do after it was selected, there is a hook alter in the reset also
		output("`%The old man starts to chant something you don't understand and forms quick hand symbols, too fast for your eye, even though you thought you already are almost godlike...`n`n");
		output("Your mind wents blank and you close your eyes... sleep, thicker and blacker than any you experienced conquers you... is forcing himself into your head.`n`n");
		output("`c`\$You are reborn`c`n`n`%");
		require_once("modules/circulum/func/circulum_reset.php");
		$name=$session['user']['name'];
		circulum_do_reset();
		//give a new day
		$sql = "UPDATE ".db_prefix('accounts')." SET lasthit='0000-00-00 00:00:00' WHERE acctid='{$session['user']['acctid']}'";
		db_query($sql);
		legacy_blocknav("forest.php");
		require_once("lib/debuglog.php");
		debuglog($name." has chosen the benefit of module $module");
		legacy_addnav("");
		legacy_addnav("It is a new day!","newday.php?continue=village");
		legacy_addnews("%s`\$ was reborn!`0",$name);
		break;
		
	case "view":
		output("`%You decide to let the old man go on and ask him to show what he has.`n`n");
		
		output("`i`@(Note: You will lose everything: gems, gold, mount, companion. You will keep selected things like your clan, your rank there, your marriage, title, donation points,any items you have.)`i`%`n`n");
		output("`i`@You will lose your Dwellings, and any gold or gems in their coffers.  However, you will keep your Secret Chest, if you have found one, and you will keep you Prime Real Estate home in `i`%");
		output("`i`@Kujita, you also keep any add-ons to that home, and any Items stored there, but of course, until you again attain 50 DK, you will not be able to access those things in Kujita.`i`%");
		output("`i`@You will also lose your armor and weapon forging skill - otherwise you would not be able to forge again for a while.  But you do get a super-neat permanent benefit...`i`%`n`n");
		// translate it suing the ingame translator if you want to add something or leave out something in your game
		
		$args=modulehook('circulum-items',array());
		//if not set to active, you may put different prerequisites into the description, i.e. you might want to make some stackable and some not, it's up to you to determine in your module. view the example module delivered with this package to see how you work with this hook.
		legacy_addnav("Choose wisely...");
		if ($args===array()) {
			output("`%\"`3Sorry, I have nothing to offer right now. May the gods offer you something soon!`%\"");
		} else {
			foreach ($args as $gift) {
				output("`0`c`@~~~~~~~~~~~~~~~~~~~~~~~~`0`c`4");
				output_notl($gift['description']);
				output("`0`c`@~~~~~~~~~~~~~~~~~~~~~~~~`0`c`4");
				if ($gift['active']) {
					legacy_addnav($gift['nav'],"runmodule.php?module=circulum&op=hiddencave&subop=confirm&item=".$gift['modulename']);
					} else {
						legacy_addnav($gift['nav'],""); //display inactive nav
					}
			}
		}
		break;
	
	default:
		output("`%You stroll through the forest as you come up to a hidden cave. You are almost sure there was no cave before... but how... well... you decide to take a look.`n");
		output("As you enter, you can see sealing symbols written in an ancient languages all over the place. This must be what hides this cave, but how were you now able to find it?`n");
		output("`n`nAs you ponder about that, suddenly a white-haired old man steps out of the dark: `n\"`3Hello there... I greet you, my name is nothing of your concern, let me just welcome you to the `3S`!ecret `3C`!ave`3 only few know about.`n`nWhat you are going to see here might be strange, and not really understandable.`n`n");
		output("You can here exchange, at the cost of almost everything you know of, you are or you have, things that are truly unique. They cannot be bought with any wealth *coughcough*or donation points *coughcough*. Do you wish to see the benefits you might enjoy for giving up everything?`%\"`n`n");
		legacy_addnav("`\$Let's see it","runmodule.php?module=circulum&op=hiddencave&op=hiddencave&subop=view");
		break;

}
page_footer();

?>