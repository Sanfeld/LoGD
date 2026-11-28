<?php 

function multichecker_getmoduleinfo(){
$info = array(
	"name"=>"Multichecker",
	"version"=>"1.0",
	"author"=>"`2Oliver Brendel",
	"override_forced_nav"=>true,
	"category"=>"Multichecker",
	"download"=>"http://dragonprime.net/dls/multichecker.zip",
	);
	return $info;
}

function multichecker_install(){
	if (!is_module_active('multichecker')){
		output_notl("`n`c`b`QMulti-Checker Module - Installed`0`b`c");
	}else{
		output_notl("`n`c`b`QMulti-Checker Module - Updated`0`b`c");
	}
	module_addhook("superuser");
	return true;
}

function multichecker_uninstall(){
	output_notl("`n`c`b`QMultichecker Module - Uninstalled`0`b`c");
	return true;
}

function multichecker_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
		case "superuser":
			if ($session['user']['superuser'] & SU_MEGAUSER) { //only access for megausers
				legacy_addnav("Mechanics");
				legacy_addnav("Multichecker","runmodule.php?module=multichecker&op=selfID");
			}
			break;
	}
	return $args;
}

function multichecker_run(){
	global $session;
	$op = httpget('op');
	require_once("./lib/superusernav.php");
	superusernav();
	page_header("Multichecker");
	legacy_addnav("Check by IP","runmodule.php?module=multichecker&op=IP");
	legacy_addnav("Check for self-referral by IP","runmodule.php?module=multichecker&op=selfIP");	
	legacy_addnav("Check by Cookie ID","runmodule.php?module=multichecker&op=ID");
	legacy_addnav("Check for self-referral by ID","runmodule.php?module=multichecker&op=selfID");		

	switch ($op) {
		case "IP":
			$sql="SELECT a.login as UserA, a.acctid as AcctidA,b.login as UserB,b.acctid as AcctidB,
				a.lastip as IP, b.referer as referer, a.emailaddress as emailA, b.emailaddress as emailB
				FROM  ".db_prefix("accounts")."  AS b
				LEFT JOIN  ".db_prefix("accounts")." AS a
				ON b.lastip = a.lastip WHERE b.login <> a.login
				ORDER BY a.acctid";
			output("Note: AOL proxys have always the same IP, AOL users are therefore treated as multis.");
			output_notl("`n`n");
			output("University and other nets who have one proxy IP will also appear here, please check them carefully.");
			break;
		case "ID":
			$sql="SELECT a.login as UserA, a.acctid as AcctidA,b.login as UserB,b.acctid as AcctidB,
				a.uniqueid as IP, b.referer as referer,	a.emailaddress as emailA, b.emailaddress as emailB
				FROM  ".db_prefix("accounts")."  AS b
				LEFT JOIN  ".db_prefix("accounts")." AS a
				ON b.uniqueid = a.uniqueid WHERE b.login <> a.login
				ORDER BY a.acctid";
			output("Note: The ID is the cookie ID stored on the users machine.");
			output(" If he uses another browser, you won't be able to track him down.");
			output(" This check should be used WITH the IP check, because here you won't have to care for proxies like AOL, University nets and the like.");
			break;
		case "selfIP":
			$sql="SELECT a.login as UserA, a.acctid as AcctidA,b.login as UserB,b.acctid as AcctidB,
				a.lastip as IP, b.referer as referer, a.emailaddress as emailA, b.emailaddress as emailB
				FROM  ".db_prefix("accounts")."  AS b
				LEFT JOIN  ".db_prefix("accounts")." AS a
				ON b.lastip = a.lastip WHERE b.login <> a.login 
				AND b.referer=a.acctid 
				ORDER BY a.acctid";
			output("Note: AOL proxys have always the same IP, AOL users are therefore treated as multis.");
			output_notl("`n`n");
			output("University and other nets who have one proxy IP will also appear here, please check them carefully.");
			break;
		case "selfID":
			$sql="SELECT a.login as UserA, a.acctid as AcctidA,b.login as UserB,b.acctid as AcctidB,
				a.uniqueid as IP, b.referer as referer,	a.emailaddress as emailA, b.emailaddress as emailB
				FROM  ".db_prefix("accounts")."  AS b
				LEFT JOIN  ".db_prefix("accounts")." AS a
				ON b.uniqueid = a.uniqueid WHERE b.login <> a.login
				AND b.referer=a.acctid
				ORDER BY a.acctid";
			output("Note: The ID is the cookie ID stored on the users machine.");
			output(" If he uses another browser, you won't be able to track him down.");
			output(" This check should be used WITH the IP check, because here you won't have to care for proxies like AOL, University nets and the like.");
			break;
	}
	if (empty($sql)) {
		// No check chosen yet: just show the menu.
		page_footer();
		return;
	}
	$result=db_query($sql);
	$i=0;
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='0'>");
	legacy_rawoutput("<tr class='trhead'><td>". legacy_translate_inline("Name A")."</td><td>".legacy_translate_inline("Acctid")."</td><td>". legacy_translate_inline("Name B")."</td><td>".legacy_translate_inline("Acctid")."</td><td>".legacy_translate_inline("Referer")."</td><td>".legacy_translate_inline("IP/ID")."</td><td>".legacy_translate_inline("Email A")."</td><td>".legacy_translate_inline("Email B")."</td></tr>");
	$old=array();
	while ($row=db_fetch_assoc($result)) {
		if (!in_array($row['AcctidB'],$old)) {
			$i++;
			legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>");
			output_notl($row['UserA']);
			legacy_rawoutput("</td><td>");
			if ($row['AcctidA']==$row['referer']) output_notl("`\$");
			output_notl($row['AcctidA']);
			legacy_rawoutput("</td><td>");
			if ($row['AcctidA']==$row['referer']) output_notl("`\$");
			output_notl($row['UserB']);
			legacy_rawoutput("</td><td>");
			if ($row['AcctidA']==$row['referer']) output_notl("`\$");
			output_notl($row['AcctidB']);
			legacy_rawoutput("</td><td>");
			if ($row['AcctidA']==$row['referer']) output_notl("`\$");
			output_notl($row['referer']);
			legacy_rawoutput("</td><td>");
			output_notl($row['IP']);
			legacy_rawoutput("</td><td>");
			output_notl($row['emailA']);
			legacy_rawoutput("</td><td>");
			output_notl($row['emailB']);
			legacy_rawoutput("</td></tr>");
			array_push($old,$row['AcctidA']);
			array_push($old,$row['AcctidB']);
		}
	}
	legacy_rawoutput("</table>");
	page_footer();

}
?>