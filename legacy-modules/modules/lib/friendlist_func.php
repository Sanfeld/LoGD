<?php
function friendlist_faq() {
	$c = legacy_translate_inline("Return to the Contents");
	output_notl("`#<strong><center><a href='petition.php?op=faq'>$c</a></center></strong>`0",true);
	legacy_addnav("","petition.php?op=faq");
	legacy_rawoutput("<hr>");
	output("`c`&`bQuestions about Friend Lists`b`c`n");
	output("`^1. Where is it?`n");
	output("`@Just click the link at the top of the mail page.`n`n");
	output("`^2. What is it for?`n");
	output("`@You can send requests to add someone to both of your lists.`nIf the other user accepts, you will be able to see their status, location, and whether or not they are logged in.`n`n");
	output("`^3. Anything else?`n");
	output("`@You can ignore players that harass you, to prevent them from sending you mail.`nYou can ignore Admin, however their mails will still come through.`n`n");
	if (legacy_get_module_setting('allowStat')) {
		output("`^4. Sure that's it?`n");
		output("`@Oh, I forgot!;) You can turn on a preference to see how many of your friends are online.");
	}
	legacy_rawoutput("<hr>");
	output_notl("`#<strong><center><a href='petition.php?op=faq'>$c</a></center></strong>`0",true);
}

function friendlist_search() {
	global $session;
	$n = httppost("n");
	legacy_rawoutput("<form action='runmodule.php?module=friendlist&op=search' method='POST'>");
	legacy_addnav("","runmodule.php?module=friendlist&op=search");
	if ($n!="") {
		$string="%";
		for ($x=0;$x<strlen($n);$x++){
			$string .= substr($n,$x,1)."%";
		}
		$sql = "SELECT name,dragonkills,acctid FROM ".db_prefix("accounts")." WHERE name LIKE '%$string%' AND acctid<>".$session['user']['acctid']." AND locked=0 ORDER BY level,dragonkills";
		$result = db_query($sql);
		if (db_num_rows($result)>0) {
			$ignored = explode('|',legacy_get_module_pref('ignored'));
			$friends = explode('|',legacy_get_module_pref('friends'));
			$request = explode('|',legacy_get_module_pref('request'));
			$iveignored = explode('|',legacy_get_module_pref('iveignored'));
			output("`@These users were found:`n");
			legacy_rawoutput("<table style='width:60%;text-align:center;' cellpadding='3' cellspacing='0' border='0'>");
			legacy_rawoutput("<tr class='trhead'><td>".legacy_translate_inline("Name")."</td><td>".legacy_translate_inline("Operations")."</td></tr>");
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
				output_notl($row['name']);
				legacy_rawoutput("</td><td>");
				if (in_array($row['acctid'],$ignored)) {
					$info = legacy_translate_inline("This user has ignored you.");
					$info .= " [<a href='runmodule.php?module=friendlist&op=ignore&ac=".$row['acctid']."' class='colDkGreen'>".legacy_translate_inline("Ignore")."</a>]";
					legacy_addnav("","runmodule.php?module=friendlist&op=ignore&ac=".$row['acctid']);
				} elseif (in_array($row['acctid'],$friends)) {
					$info = legacy_translate_inline("This user is already in your list.");
				} elseif (in_array($row['acctid'],$request)) {
					$info = legacy_translate_inline("This user has already requested to you.");
				} else {
					if (in_array($row['acctid'],$iveignored)) {
						$info = "[<a href='runmodule.php?module=friendlist&op=unignore&ac=".$row['acctid']."' class='colLtRed'>".legacy_translate_inline("Unignore")."</a>]";
						legacy_addnav("","runmodule.php?module=friendlist&op=unignore&ac=".$row['acctid']);
					} else {
						$info = "[<a href='runmodule.php?module=friendlist&op=ignore&ac=".$row['acctid']."' class='colDkGreen'>".legacy_translate_inline("Ignore")."</a>]";
						legacy_addnav("","runmodule.php?module=friendlist&op=ignore&ac=".$row['acctid']);
						$info .= " - [<a href='runmodule.php?module=friendlist&op=request&ac=".$row['acctid']."' class='colDkGreen'>".legacy_translate_inline("Request")."</a>]";
						legacy_addnav("","runmodule.php?module=friendlist&op=request&ac=".$row['acctid']);
					}
				}
				legacy_rawoutput("$info</td></tr>");
			}
			legacy_rawoutput("</table>");
		} else {
			output("`c`@`bA user was not found with that name.`b`c");
		}
		output_notl("`n");
	}
	output("`^`b`cFriend Search...`c`b");
	output("`nWho do you want to search for?");
	output("Name of user: ");
	legacy_rawoutput("<input name='n' maxlength='50' value=\"".htmlentities(stripslashes(httppost('n')))."\">");
	$apply = legacy_translate_inline("Search");
	legacy_rawoutput("<input type='submit' class='button' value='$apply'></form>");
}

function friendlist_accept() {
	global $session;
	$ignored = explode('|',legacy_get_module_pref('ignored'));
	$friends = explode('|',legacy_get_module_pref('friends'));
	$request = explode('|',legacy_get_module_pref('request'));
	$ac = (int)httpget('ac');
	if (in_array($ac,$ignored)) {
		$info = legacy_translate_inline("This user has ignored you.");
	} elseif (in_array($ac,$friends)) {
		$info = legacy_translate_inline("This user is already in your list.");
	} elseif (in_array($ac,$request)) {
		$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
		$result = db_query($sql);
		if (db_num_rows($result)>0) {
			$row=db_fetch_assoc($result);
			$friends[]=$ac;
			$info = legacy_translate_inline("%s`Q has been added to your list.");
			$info = str_replace('%s',$row['name'],$info);
			require_once("lib/systemmail.php");
			$t = legacy_translate_inline("`\$Friend Request Accepted");
			$mailmessage=array(legacy_translate_inline("%s`0`@ has accepted your Friend Request."),$session['user']['name']);
			systemmail($ac,$t,$mailmessage);
			$friends = implode("|", $friends);
			legacy_set_module_pref('friends',$friends);
			$friends = explode('|',legacy_get_module_pref('friends','friendlist',$ac));
			$friends[]=$session['user']['acctid'];
			$friends = implode("|", $friends);
			legacy_set_module_pref('friends',$friends,'friendlist',$ac);
			$request = array_diff($request, array($ac));
			$request = implode("|", $request);
			legacy_set_module_pref('request',$request);
		} else {
			$info = legacy_translate_inline("That user no longer exists...");
		}
	}
	output_notl($info);
}

function friendlist_deny() {
	global $session;
	$ignored = explode('|',legacy_get_module_pref('ignored'));
	$friends = explode('|',legacy_get_module_pref('friends'));
	$request = explode('|',legacy_get_module_pref('request'));
	$ac = (int)httpget('ac');
	$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
	$result = db_query($sql);
	$friends[]=$ac;
	if (in_array($ac,$friends)) {
		$info = legacy_translate_inline("That user has been removed.");
		require_once("lib/systemmail.php");
		$t = legacy_translate_inline("`\$Friend List Removal");
		$mailmessage=array(legacy_translate_inline("%s`0`@ has deleted you from %s Friend List."),$session['user']['name'],($session['user']['sex']?legacy_translate_inline("her"):legacy_translate_inline("his")));
	} else {
		$info = legacy_translate_inline("That user has been denied.");
		require_once("lib/systemmail.php");
		$t = legacy_translate_inline("`\$Friend Request Denied");
		$mailmessage=array(legacy_translate_inline("%s`0`@ has denied you your Friend Request."),$session['user']['name']);
	}
	if (db_num_rows($result)>0) {
		systemmail($ac,$t,$mailmessage);
		$row=db_fetch_assoc($result);
		$info = str_replace('That user',$row['name'],$info);
	}
	$friends = array_diff($friends, array($ac));
	$friends = implode("|", $friends);
	legacy_set_module_pref('friends',$friends);
	$act = $session['user']['acctid'];
	$friends = explode('|',legacy_get_module_pref('friends','friendlist',$ac));
	$friends = array_diff($friends, array($act));
	$friends = implode("|", $friends);
	legacy_set_module_pref('friends',$friends,'friendlist',$ac);
	output_notl($info);
}

function friendlist_list() {
	global $session;
	$friends = explode('|',legacy_get_module_pref('friends'));
	$request = explode('|',legacy_get_module_pref('request'));
	$ignored = explode('|',legacy_get_module_pref('ignored'));
	$iveignored = explode('|',legacy_get_module_pref('iveignored'));
	output("`b`@Friends:`b`n");
	legacy_rawoutput("<table style='width:60%;text-align:center;' cellpadding='3' cellspacing='0' border='0'>");
	legacy_rawoutput("<tr class='trhead'><td>".legacy_translate_inline("Name")."</td><td>".legacy_translate_inline("Logged In")."</td><td>".legacy_translate_inline("Location")."</td><td>".legacy_translate_inline("Alive")."</td><td>".legacy_translate_inline("Operations")."</td></tr>");
	$last = date("Y-m-d H:i:s", strtotime("-".getsetting("LOGINTIMEOUT", 900)." sec"));
	$x=0;
	foreach ($friends as $ac) {
		if ($ac!='') {
			$sql = "SELECT name,login,laston,alive,loggedin,location FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
			$result = db_query($sql);
		}
		if ($ac!='' && db_num_rows($result)>0) {
			$x++;
			$row = db_fetch_assoc($result);
			legacy_rawoutput("<tr class='".(legacy_num($x)%2?"trlight":"trdark")."'>");
			legacy_rawoutput("<td><a href='mail.php?op=write&to=".rawurlencode($row['login'])."'>".legacy_appoencode("`&".$row['name'],false)."</a></td>");
			legacy_addnav("","mail.php?op=write&to=".rawurlencode($row['login']));
			$loggedin=$row['loggedin'];
			if ($row['laston']<$last) {
				$loggedin=false;
			}
			$loggedin = legacy_translate_inline($loggedin?"`^Yes`0":"`%No`0");
			legacy_rawoutput("<td>".legacy_appoencode($loggedin,false)."</td>");
			legacy_rawoutput("<td><span class='colLtYellow'>".htmlentities($row['location'])."</span></td>");
			$alive = legacy_translate_inline($row['alive']?"`@Yes`0":"`\$No`0");
			legacy_rawoutput("<td>".legacy_appoencode($alive,false)."</td>");
			$ops = "[<a href='runmodule.php?module=friendlist&op=deny&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Remove")."</a>] - [<a href='runmodule.php?module=friendlist&op=ignore&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Ignore")."</a>]";
			legacy_addnav("","runmodule.php?module=friendlist&op=deny&ac=$ac");
			legacy_addnav("","runmodule.php?module=friendlist&op=ignore&ac=$ac");
			legacy_rawoutput("<td>$ops</td></tr>");
		} else {
			$friends = array_diff($friends, array($ac));
		}	
	}
	if ($x==0) {
		legacy_rawoutput("<tr class='trlight'><td colspan='5'>");
		output("`^You have no friends");
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	$friends = implode("|", $friends);
	legacy_set_module_pref('friends',$friends);
	output("`n`b`@Friend Requests:`b`n");
	legacy_rawoutput("<table style='width:60%;text-align:center;' cellpadding='3' cellspacing='0' border='0'>");
	legacy_rawoutput("<tr class='trhead'><td>".legacy_translate_inline("Name")."</td><td>".legacy_translate_inline("Operations")."</td></tr>");
	$x=0;
	foreach ($request as $ac) {
		if ($ac!='') {
			$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
			$result = db_query($sql);
		}
		if ($ac!='' && db_num_rows($result)>0) {
			$x++;
			$row = db_fetch_assoc($result);
			legacy_rawoutput("<tr class='".(legacy_num($x)%2?"trlight":"trdark")."'>");
			legacy_rawoutput("<td>".legacy_appoencode($row['name'],false)."</td>");
			$ops = "[<a href='runmodule.php?module=friendlist&op=accept&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Accept")."</a>] - [<a href='runmodule.php?module=friendlist&op=deny&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Deny")."</a>] - [<a href='runmodule.php?module=friendlist&op=ignore&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Ignore")."</a>]";
			legacy_addnav("","runmodule.php?module=friendlist&op=accept&ac=$ac");
			legacy_addnav("","runmodule.php?module=friendlist&op=deny&ac=$ac");
			legacy_addnav("","runmodule.php?module=friendlist&op=ignore&ac=$ac");
			legacy_rawoutput("<td>$ops</td></tr>");
		} else {
			$request = array_diff($request, array($ac));
		}	
	}
	if ($x==0) {
		legacy_rawoutput("<tr class='trlight'><td colspan='2'>");
		output("`^You have no requests");
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	$request = implode("|", $request);
	legacy_set_module_pref('request',$request);
	output("`n`b`@Ignored You:`b`n");
	legacy_rawoutput("<table style='width:60%;text-align:center;' cellpadding='3' cellspacing='0' border='0'>");
	legacy_rawoutput("<tr class='trhead'><td>".legacy_translate_inline("Name")."</td><td>".legacy_translate_inline("Operations")."</td></tr>");
	$x=0;
	foreach ($ignored as $ac) {
		if ($ac!='') {
			$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
			$result = db_query($sql);
		}
		if ($ac!='' && db_num_rows($result)>0) {
			$x++;
			$row = db_fetch_assoc($result);
			legacy_rawoutput("<tr class='".(legacy_num($x)%2?"trlight":"trdark")."'>");
			legacy_rawoutput("<td>".legacy_appoencode($row['name'],false)."</td>");
			if (!in_array($ac,$iveignored)) {
				$ops = "[<a href='runmodule.php?module=friendlist&op=ignore&ac=$ac' class='colDkGreen'>".legacy_translate_inline("Ignore")."</a>]";
				legacy_addnav("","runmodule.php?module=friendlist&op=ignore&ac=$ac");
			} else {
				$ops = legacy_appoencode("`i[".legacy_translate_inline("Nothing")."]`i",false);
			}
			legacy_rawoutput("<td>$ops</td></tr>");
		} else {
			$ignored = array_diff($ignored, array($ac));
		}	
	}
	if ($x==0) {
		legacy_rawoutput("<tr class='trlight'><td colspan='2'>");
		output("`^No one has ignored you");
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	$ignored = implode("|", $ignored);
	legacy_set_module_pref('ignored',$ignored);
	output("`n`b`@You've Ignored:`b`n");
	legacy_rawoutput("<table style='width:60%;text-align:center;' cellpadding='3' cellspacing='0' border='0'>");
	legacy_rawoutput("<tr class='trhead'><td>".legacy_translate_inline("Name")."</td><td>".legacy_translate_inline("Operations")."</td></tr>");
	$x=0;
	foreach ($iveignored as $ac) {
		if ($ac!='') {
			$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
			$result = db_query($sql);
		}
		if ($ac!='' && db_num_rows($result)>0) {
			$x++;
			$row = db_fetch_assoc($result);
			legacy_rawoutput("<tr class='".(legacy_num($x)%2?"trlight":"trdark")."'>");
			legacy_rawoutput("<td>".legacy_appoencode($row['name'],false)."</td>");
			$ops = "[<a href='runmodule.php?module=friendlist&op=unignore&ac=$ac' class='colLtRed'>".legacy_translate_inline("Unignore")."</a>]";
			legacy_addnav("","runmodule.php?module=friendlist&op=unignore&ac=$ac");
			legacy_rawoutput("<td>$ops</td></tr>");
		} else {
			$iveignored = array_diff($iveignored, array($ac));
		}	
	}
	if ($x==0) {
		legacy_rawoutput("<tr class='trlight'><td colspan='2'>");
		output("`^You've haven't ignored anyone");
		legacy_rawoutput("</td></tr>");
	}
	legacy_rawoutput("</table>");
	$iveignored = implode("|", $iveignored);
	legacy_set_module_pref('iveignored',$iveignored);
}

function friendlist_ignore() {
	global $session;
	$iveignored = explode('|',legacy_get_module_pref('iveignored'));
	$friends = explode('|',legacy_get_module_pref('friends'));
	$request = explode('|',legacy_get_module_pref('request'));
	$ac = (int)httpget('ac');
	$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
	$result = db_query($sql);
	if (db_num_rows($result)>0&&in_array($ac,$friends)) {
		$row=db_fetch_assoc($result);
		require_once("lib/systemmail.php");
		$t = legacy_translate_inline("`\$Friend List Ignore");
		$mailmessage=array(legacy_translate_inline("%s`0`@ has added you to %s ignore list."),$session['user']['name'],($session['user']['sex']?legacy_translate_inline("her"):legacy_translate_inline("his")));
		systemmail($ac,$t,$mailmessage);
		$friends = array_diff($friends, array($ac));
	}
	$friends = implode("|", $friends);
	legacy_set_module_pref('friends',$friends);
	$ignored = explode('|',legacy_get_module_pref('ignored','friendlist',$ac));
	$ignored[]=$session['user']['acctid'];
	$ignored = implode("|", $ignored);
	legacy_set_module_pref('ignored',$ignored,'friendlist',$ac);
	$act = $session['user']['acctid'];
	$friends = explode('|',legacy_get_module_pref('friends','friendlist',$ac));
	$friends = array_diff($friends, array($act));
	$friends = implode("|", $friends);
	legacy_set_module_pref('friends',$friends,'friendlist',$ac);
	if (in_array($ac,$request)) {
		$request = array_diff($request, array($ac));
		$request = implode("|", $request);
		legacy_set_module_pref('request',$request);
	}
	$iveignored[]=$ac;
	$iveignored = implode("|", $iveignored);
	legacy_set_module_pref('iveignored',$iveignored);
	legacy_rawoutput(legacy_translate_inline("You have ignored that user, they can no longer YoM you"));
}

function friendlist_unignore() {
	global $session;
	$ac = (int)httpget('ac');
	$ignored = explode('|',legacy_get_module_pref('ignored','friendlist',$ac));
	$iveignored = explode('|',legacy_get_module_pref('iveignored'));
	if (in_array($ac,$iveignored)) {
		$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
		$result = db_query($sql);
		if (db_num_rows($result)>0) {
			$row=db_fetch_assoc($result);
			$friends[]=$ac;
			$info = legacy_translate_inline("%s`Q has been removed from your list.");
			$info = str_replace('%s',$row['name'],$info);
			require_once("lib/systemmail.php");
			$t = legacy_translate_inline("`\$Ignore List Removal");
			$mailmessage=array(legacy_translate_inline("%s`0`@ has removed you from %s ignore list."),$session['user']['name'],($session['user']['sex']?legacy_translate_inline("her"):legacy_translate_inline("his")));
			systemmail($ac,$t,$mailmessage);
		} else {
			$info = legacy_translate_inline("That user no longer exists...");
		}
	}
	$ignored = array_diff($ignored, array($session['user']['acctid']));
	$ignored = implode("|", $ignored);
	legacy_set_module_pref('ignored',$ignored,'friendlist',$ac);
	if (in_array($ac,$iveignored)) {
		$iveignored = array_diff($iveignored, array($ac));
		$iveignored = implode("|", $iveignored);
		legacy_set_module_pref('iveignored',$iveignored);
	}
	output_notl($info);
}

function friendlist_request() {
	global $session;
	$ac = (int)httpget('ac');
	$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid=$ac AND locked=0";
	$result = db_query($sql);
	if (db_num_rows($result)>0) {
		$row=db_fetch_assoc($result);
		$friends[]=$ac;
		$info = legacy_translate_inline("You have successfully sent your request to %s`Q.");
		$info = str_replace('%s',$row['name'],$info);
		require_once("lib/systemmail.php");
		$t = legacy_translate_inline("`\$Friend Request Sent");
		$mailmessage=array(legacy_translate_inline("%s`0`@ has sent you a Friend Request.`nIf this user has been spamming you with this, ignore them from your search function."),$session['user']['name']);
		systemmail($ac,$t,$mailmessage);
	} else {
		$info = legacy_translate_inline("That user no longer exists...");
	}
	$request = explode('|',legacy_get_module_pref('request','friendlist',$ac));
	$request[]=$session['user']['acctid'];
	$request = implode("|", $request);
	legacy_set_module_pref('request',$request,'friendlist',$ac);
	output_notl($info);
}
// Missing from the original module: the "ignoreexplain" page it links to.
function friendlist_ignoreexplain() {
	output("`^Ignoring a player hides their mail from you and stops them from adding you as a friend.");
	output("`n`nYou can stop ignoring someone at any time from your friend list.");
}
