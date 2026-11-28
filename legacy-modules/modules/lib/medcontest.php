<?php
global $session;
$mode = httpget('mode');
$op = httpget('op');
if ($mode == "super"){
page_header("Medallion Contest");
if ($op == ""){
legacy_addnav("Reset Contest","runmodule.php?module=medcontest&mode=super&op=reset");
}
if ($op == "reset"){
	medcontest_reset();
}
legacy_addnav("Return to the Grotto","superuser.php");
legacy_addnav("Return to the Mundane","village.php");
page_footer();
}else{
	page_header("Contest Corner");
	output("`c`b`&Turn in Medallions`0`b`c`n`n");
	output("`2Medallion Hunt!  The person who finds the most medallions in the alotted time period wins!`n");
	output("While playing you can carry up to 5 medallions on your person.  Turn medallions in here for points.`n`n");
	if ($op == ""){
		$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid = '".legacy_get_module_setting('medconthighid')."'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		output("Alltime high score: %s by %s`n`n",legacy_get_module_setting('medconthigh'),$row['name']);
		$sql = "SELECT value FROM ".db_prefix("module_userprefs")." WHERE modulename = 'medcontest' and setting = 'medhunt' and value > 0 ORDER BY value+0 DESC";
		$result = db_query($sql);
		$totalpot=db_num_rows($result)*2;
		$secondplace=round(legacy_num($totalpot)*.15);
		$thirdplace=round(legacy_num($totalpot)*.10);
		$firstplace=legacy_num($totalpot)-legacy_num($secondplace);
		$firstplace=legacy_num($firstplace)-legacy_num($thirdplace);
		output("`3Current Pot: %s gems.`n",$totalpot);
		output("`#First Place: %s gems.`n",$firstplace);
		output("`3Second Place: %s gems.`n",$secondplace);
		output("`#Third Place: %s gems.`n`n",$thirdplace);
		$sql = "SELECT userid,value FROM ".db_prefix("module_userprefs")." WHERE modulename = 'medcontest' and setting = 'medpoints' ORDER BY value+0 DESC";
		$result = db_query($sql);
	if (legacy_get_module_pref('medhunt')){
		output("You currently have %s points!`n`n",legacy_get_module_pref('medpoints'));
		output("Current Scores: `n");
		for ($i=0;$i<db_num_rows($result);$i++){
	    $row = db_fetch_assoc($result);
	    	$sql2="SELECT name FROM ".db_prefix("accounts")." WHERE acctid ='".$row['userid']."'";
    		$result2 = db_query($sql2);
    		$row2 = db_fetch_assoc($result2);
			output("%s `7- %s `n",$row2['name'],$row['value']);
			}
		output("`n");
		if (legacy_get_module_pref('medallion')>0) legacy_addnav("Turn in Medallions","runmodule.php?module=medcontest&op=turnin");
	}else{
		output("It costs 2 gems to enter the contest.  The winner gets all of the gems collected from");
		output("contestants.  So if there are 50 contestants the prize will be 100 gems.  `n");
		if ($session['user']['gems'] > 1 and $op == ""){
			legacy_addnav("Enter the Contest","runmodule.php?module=medcontest&op=enter");	
		}else{
			output("Too bad you don't have enough gems to enter.`n");	
		}
	}
	}
	if ($op == "turnin"){
		legacy_set_module_pref('medpoints', (legacy_num(legacy_get_module_pref('medpoints')) + legacy_num(legacy_get_module_pref('medallion'))));
		legacy_set_module_pref('medallion', 0);
		if (legacy_get_module_setting('medconthigh') < legacy_get_module_pref('medpoints')){
		    legacy_set_module_setting('medconthigh', legacy_get_module_pref('medpoints'));
		    legacy_set_module_setting('medconthighid', $session['user']['acctid']);
		}
		output("Your medallions have been turned in!");
		legacy_addnav("Continue","runmodule.php?module=medcontest");
	}
	if ($op == "enter"){
		$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num(2);
		legacy_set_module_pref('medhunt',true);
		legacy_set_module_pref('medfind',e_rand(round(legacy_num(legacy_get_module_setting('medallionmax')) * .75),legacy_get_module_setting('medallionmax')));
		output("`n`4Lonny hands you a potion... you down it without hesitation as you trust Lonny Implicitly.");
		output("`n`4Lonny tells you that this magic potion will give you the perception you need to see the medallions that are hidden everywhere.");
		output("`n`4You have been entered into the contest!  Get out there and start collecting medallions!");
		legacy_addnav("Continue","runmodule.php?module=medcontest");
	}
	legacy_addnav("Back to the Village","village.php");
	//I cannot make you keep this line here but would appreciate it left in.
	legacy_rawoutput("<div style=\"text-align: left;\"><a href=\"http://www.pqcomp.com\" target=\"_blank\">Medallion Contest by Lonny @ http://www.pqcomp.com</a><br>");
	page_footer();
	}
?>