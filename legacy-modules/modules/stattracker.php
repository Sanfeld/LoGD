<?php

// This is a basic stat tracking module that will let you your # of fight,
// % of flawless fights, and some other stats over your range of dks. This is
// something that I had been doing by hand on and off for a while, to see how
// my choice of dks points spending had been going, at which point, I got
// fed up, and decided to make the computer do it for me.

// I appoligize ahead of time for how ugly this code is, but it is what it is,
// number crunching.

// Version tracking:
// 1.0 basic funtionality, required additional modulehooks that were not in
//     the core.
// 1.1 JT made changes to allow for forest fight accounting without the
//     additional modulehooks followed by some cleanup of the code by me.
//    - changed many of the:
//          $foo=get_module_pref("foo");
//          $foo=unserialize($foo)
//      to:
//          $foo=unserialize(get_module_pref("foo"));
//      which has the effect of making the code more compact (i.e. harder to
//      read), but *slightly* faster.
//    - added a note that the first line of the table may be inaccurate.
//    - removed $numffwin, as it was never used
//1.2 revised some of the initialization routines.
//1.3 added the ability to block viewing of stats by players
//1.4 added a check to make sure that the dk "in progress" is actually the dk in progress
//1.5 revised the accounting to remove the dkstart term, which is unnecessary if the number of entries is tracked.
//1.6 added pagination (code borrowed from Deimos' Haberdashery
//1.7 reversed the order of display of the stats because of the pagination
//    most recent accomplishments should come first, and be easiest to see


function stattracker_getmoduleinfo(){
	$info = array(
		"name"=>"Stat Tracker",
		"version"=>"1.7",
		"author"=>"Dan Norton",
		"category"=>"Stat Display",
		"download"=>"core_module",
		"prefs"=>array(
			"Bio Stats Preferences,title",
			"numff"=>"Forest fight tallies that are kept,viewonly|none",
			"numflawless"=>"Flawless forest fight tallies that are kept,viewonly|none",
			"numpvp"=>"PvP tallies that are kept,viewonly|none",
			"numpvpwin"=>"Won PvP tallies that are kept,viewonly|none",
			"basehp"=>"Base HP after DK tallies that are kept,viewonly|none",
			"baseatk"=>"Base Atk after DK tallies that are kept,viewonly|none",
			"basedef"=>"Base def after DK tallies that are kept,viewonly|none",
			"dkspeed"=>"DK speed tallies that are kept,viewonly|none",
			"numentries"=>"Number of entries in the array-1,int|0",
			"initialized"=>"Have the arrays been initialized?,bool|0",
		),
		"settings"=>array(
			"Stat Tracker - Preferences,title",
			"visible"=>"Can the players see their own stats?,bool|1",
			"perpage"=>"DKs to show per page in Stattracker, int|25",
		),
	);
	return $info;
}

function stattracker_install(){
	module_addhook("bioinfo");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("dragonkill");
	module_addhook("newday");
	return true;
}

function stattracker_uninstall(){
	return true;
}

function stattracker_initialize(){
	global $session;
	$numflawless[0]=0;
	legacy_set_module_pref("numflawless",serialize($numflawless));
	legacy_set_module_pref("numff",serialize($numflawless));
	legacy_set_module_pref("numflawless",serialize($numflawless));
	legacy_set_module_pref("numpvp",serialize($numflawless));
	legacy_set_module_pref("numpvpwin",serialize($numflawless));
	$basehp[0] = legacy_num($session['user']['maxhitpoints']) -
		(10 * legacy_num($session['user']['level']));
	legacy_set_module_pref("basehp",serialize($basehp));
	$baseatk[0] = legacy_num($session['user']['attack']) -
		legacy_num($session['user']['level']) - legacy_num($session['user']['weapondmg']);
	legacy_set_module_pref("baseatk",serialize($baseatk));
	$basedef[0] = legacy_num($session['user']['defense']) -
		legacy_num($session['user']['level']) - legacy_num($session['user']['armordef']);
	legacy_set_module_pref("basedef",serialize($basedef));
	legacy_set_module_pref("dkspeed",serialize($numflawless));
	legacy_set_module_pref("initialized",1);
}

function stattracker_dohook($hookname,$args){
	global $session;

	$initialized=legacy_get_module_pref("initialized");
	if (!$initialized && $session['loggedin'])
		stattracker_initialize();

	switch($hookname) {
	case "bioinfo":
		global $session;
		$visible=legacy_get_module_setting("visible","stattracker");
		//check to see if the bio is the player's own, and if the
		//arrays have been initialized
		if (legacy_get_module_pref("initialized","stattracker",$args['acctid']) &&
			(($session['user']['acctid']==$args['acctid'] && $visible) ||
			($session['user']['superuser'] & SU_EDIT_USERS))) {
			$char = $args['login'];
			$id = $args['acctid'];

			legacy_addnav("Statistical Analysis");
			// Since we're only doing stats for ourself, there is no reason to
			// pass in the char here.

			$perpage = legacy_get_module_setting("perpage");
			$arrayrow=legacy_get_module_pref("numentries");
			$sql = "SELECT name,dragonkills FROM " . db_prefix("accounts") . " WHERE acctid=$id";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$dragonkills=$row['dragonkills'];
			
			if($perpage<$arrayrow){
				$pagestop=legacy_num($dragonkills)-legacy_num($perpage)+2;
			}else{
				$pagestop=legacy_num($dragonkills)-legacy_num($arrayrow);
			}
			$pagestart=legacy_num($dragonkills)+1;
			legacy_addnav("View Statistical Analysis","runmodule.php?module=stattracker&op=viewstats&pagestart=$pagestart&pagestop=$pagestop&page=0&char=$char&id=$id&ret=".urlencode($args['return_link']));
		}
		break;
	case "battle-victory":
		$arrayrow=legacy_get_module_pref("numentries");
		if ($args['type'] == 'pvp'){
			$numpvp=unserialize(legacy_get_module_pref("numpvp"));
			$numpvpwin=unserialize(legacy_get_module_pref("numpvpwin"));
			$numpvp[$arrayrow]++;
			$numpvpwin[$arrayrow]++;
			legacy_set_module_pref("numpvp",serialize($numpvp));
			legacy_set_module_pref("numpvpwin",serialize($numpvpwin));
		} elseif ($args['type'] == 'forest' || $args['type'] == 'travel') {
			if ($args['diddamage'] != 1) {
				// Flawless
				$numflawless=unserialize(legacy_get_module_pref("numflawless"));
				$numflawless[$arrayrow]++;
				legacy_set_module_pref("numflawless",serialize($numflawless));
			}
			$numff=unserialize(legacy_get_module_pref("numff"));
			$numff[$arrayrow]++;
			legacy_set_module_pref("numff",serialize($numff));
		}
		break;
	case "battle-defeat":
		$arrayrow=legacy_get_module_pref("numentries");
		if ($args['type'] == 'pvp'){
			$numpvp=unserialize(legacy_get_module_pref("numpvp"));
			$numpvp[$arrayrow]++;
			legacy_set_module_pref("numpvp",serialize($numpvp));
		} elseif ($args['type'] == 'forest' || $args['type'] == 'travel') {
			$numff=unserialize(legacy_get_module_pref("numff"));
			$numff[$arrayrow]++;
			legacy_set_module_pref("numff",serialize($numff));
		}
		break;
	case "dragonkill":
		// this person has dk'd so update dkspeed, and initialize
		// the next dk's arrays.
		$arrayrow=legacy_get_module_pref("numentries");
		legacy_set_module_pref("numentries",legacy_num($arrayrow)+1);
		$dkspeed=unserialize(legacy_get_module_pref("dkspeed"));
		$dkspeed[$arrayrow]=$session['user']['dragonage'];
		legacy_set_module_pref("dkspeed",serialize($dkspeed));
		$numpvp=unserialize(legacy_get_module_pref("numpvp"));
		$numpvp[legacy_num($arrayrow)+1]=0;
		legacy_set_module_pref("numpvp",serialize($numpvp));
		$numpvpwin=unserialize(legacy_get_module_pref("numpvpwin"));
		$numpvpwin[legacy_num($arrayrow)+1]=0;
		legacy_set_module_pref("numpvpwin",serialize($numpvpwin));
		$numff=unserialize(legacy_get_module_pref("numff"));
		$numff[legacy_num($arrayrow)+1]=0;
		legacy_set_module_pref("numff",serialize($numff));
		break;
	case "newday":
		$numff=unserialize(legacy_get_module_pref("numff"));
		if($session['user']['age']==1&&$initialized){
			//this person just dk'd, so get the new stats
			$arrayrow=legacy_get_module_pref("numentries");
			$basedef=unserialize(legacy_get_module_pref("basedef"));
			$basedef[$arrayrow] = legacy_num($session['user']['defense']) -
				legacy_num($session['user']['level']) - legacy_num($session['user']['armordef']);
			legacy_set_module_pref("basedef",serialize($basedef));
			$baseatk=unserialize(legacy_get_module_pref("baseatk"));
			$baseatk[$arrayrow] = legacy_num($session['user']['attack']) -
				legacy_num($session['user']['level']) - legacy_num($session['user']['weapondmg']);
			legacy_set_module_pref("baseatk",serialize($baseatk));
			$basehp=unserialize(legacy_get_module_pref("basehp"));
			$basehp[$arrayrow] = legacy_num($session['user']['maxhitpoints']) - 10;
			legacy_set_module_pref("basehp",serialize($basehp));
		}
		break;
	}
	return $args;
}

function stattracker_run(){
	global $session;
	$char=httpget("char");
	$id = httpget("id");
	$op=httpget("op");

	//pagination code shamelessly borrowed and modified from Deimos' Haberdashery
	$page=httpget("page");
	$perpage = legacy_get_module_setting("perpage");
	$page = (int)$page;
	//if (!$page) $page = 1;
	$pageoffset = $page;
	if ($pageoffset>0) $pageoffset--;
	$pageoffset= legacy_num($pageoffset) * legacy_num($perpage);
	$from = legacy_num($pageoffset)+1;
	$limit=" LIMIT $pageoffset,$perpage ";
	
	switch($op){
	case "viewstats":
		//get the arrays and information
		$arrayrow=legacy_get_module_pref("numentries", "stattracker", $id);
		$sql = "SELECT name,dragonkills FROM " . db_prefix("accounts") . " WHERE acctid=$id";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$dragonkills=$row['dragonkills'];

		$numpvp=unserialize(legacy_get_module_pref("numpvp", "stattracker", $id));
		$numpvpwin=unserialize(legacy_get_module_pref("numpvpwin", "stattracker", $id));
		$numff=unserialize(legacy_get_module_pref("numff", "stattracker", $id));
		$numflawless=unserialize(legacy_get_module_pref("numflawless", "stattracker", $id));
		$dkspeed=unserialize(legacy_get_module_pref("dkspeed", "stattracker", $id));
		$basedef=unserialize(legacy_get_module_pref("basedef", "stattracker", $id));
		$baseatk=unserialize(legacy_get_module_pref("baseatk", "stattracker", $id));
		$basehp=unserialize(legacy_get_module_pref("basehp", "stattracker", $id));

		//output the table
		page_header("Statistical Analysis");
		$dkheader=legacy_translate_inline("Dragon Kill #");
		$atkheader=legacy_translate_inline("Base Attack");
		$defheader=legacy_translate_inline("Base Defense");
		$hpheader=legacy_translate_inline("Base Hit Points");
		$ffheader=legacy_translate_inline("Number of Forest Fights");
		$flawlessheader=legacy_translate_inline("Percent of Forest Fights that were Flawless");
		$pvpheader=legacy_translate_inline("Number of Initiated PvPs");
		$pvpwinheader=legacy_translate_inline("Percent of Initiated PvPs Won");
		$dkspeedheader=legacy_translate_inline("Number of Days to DK");
		legacy_rawoutput("<center>");
		legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
		legacy_rawoutput("<tr class='trhead'><td>$dkheader</td><td>$atkheader</td><td>$defheader</td><td>$hpheader</td><td>$ffheader</td><td>$flawlessheader</td><td>$pvpheader</td><td>$pvpwinheader</td><td>$dkspeedheader</td>");

		$offset=legacy_num($dragonkills)-legacy_num($arrayrow)+1;
		$pagestart=httpget("pagestart");
		$pagestart = (int)$pagestart-legacy_num($offset);
		$pagestop=httpget("pagestop");
		$pagestop = (int)$pagestop-legacy_num($offset);

		for ($i=$pagestart; $i>=$pagestop; $i--) {
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'>");
			legacy_rawoutput("<td>");
			output_notl("`^%s`0",legacy_num($dragonkills)-legacy_num($arrayrow)+legacy_num($i)+1);
			legacy_rawoutput("</td><td>");
			output_notl("%s",$baseatk[$i]);
			legacy_rawoutput("</td><td>");
			output_notl("%s",$basedef[$i]);
			legacy_rawoutput("</td><td>");
			output_notl("%s",$basehp[$i]);
			legacy_rawoutput("</td><td>");
			output_notl("%s",$numff[$i]);
			legacy_rawoutput("</td><td>");
			$flawless = 0;
			if (isset($numflawless[$i]) && $numflawless[$i])
				$flawless = $numflawless[$i];
			if($numff[$i]!=0)
				output_notl("%.2f%%",legacy_num($flawless)/legacy_num($numff[$i])*100);
			else
				output("N/A");
			legacy_rawoutput("</td><td>");
			output_notl("%s",$numpvp[$i]);
			legacy_rawoutput("</td><td>");
			if($numpvp[$i]!=0)
				output("%.2f%%",legacy_num($numpvpwin[$i])/legacy_num($numpvp[$i])*100);
			else
				output("N/A");
			legacy_rawoutput("</td><td nowrap>");
			if (isset($dkspeed[$i]) && $dkspeed[$i])
				output_notl("%s",$dkspeed[$i]);
			// added this check in case the table got screwed up previously,
			// so that it will only output "In progress" for the dk in
			// progress.
			elseif ($i==$arrayrow)
				output("In progress");
			else
				output("N/A");
			legacy_rawoutput("</td></tr>");
		}
		legacy_rawoutput("</table>");
		legacy_rawoutput("</center>");
		output("`n`cNote: the statistics for the first achieved tracked dragon kill may be inaccurate, due to limited data.`c`n");
		$ret = urlencode(httpget("ret"));
		legacy_addnav("Return to viewing character","bio.php?char=$char&ret=$ret");
		
		if ($arrayrow>$perpage){
			// only show multipage navs if multiple pages are used.
			legacy_addnav("Pages");
			for ($pnum=0;(legacy_num($pnum)*legacy_num($perpage))<=$arrayrow;$pnum= legacy_num($pnum) + legacy_num(1)){
				$pagestart=legacy_num($dragonkills)-($pnum)*legacy_num($perpage)+1;
				$pagestop=legacy_num($pagestart)-legacy_num($perpage)+1;
				if($pagestop<(legacy_num($dragonkills)-legacy_num($arrayrow)+1)){
					$pagestop=legacy_num($dragonkills)-legacy_num($arrayrow)+1;
				}
				if ($pnum == $page){
					legacy_addnav(array("`b`#Page %s`0 (%s-%s)`b", ($pnum), $pagestop, $pagestart), "runmodule.php?module=stattracker&op=viewstats&pagestart=$pagestart&pagestop=$pagestop&page=$pnum&char=$char&id=$id&ret=$ret");
				} else {
					legacy_addnav(array("Page %s (%s-%s)", ($pnum), $pagestop, $pagestart), "runmodule.php?module=stattracker&op=viewstats&pagestart=$pagestart&pagestop=$pagestop&page=$pnum&char=$char&id=$id&ret=$ret");
				}
			}
		}

		
		page_footer();
		break;
	}
}
?>
