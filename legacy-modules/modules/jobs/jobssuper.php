<?php
$mailmessage=$_POST['mailmessage'];
$op3 = httpget('op3');
page_header("Jobs");
output("`c`b`&Job Applications`0`b`c`n`n");
if ($op == ""){
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	output("<table border='0' cellpadding='5' cellspacing='0'>",true);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$array = unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
		$jobapp=$array['jobapp'];
		if ($jobapp>0){
			$j++;
			output("<tr class='".(legacy_num($j)%2?"trlight":"trdark")."'>",true);
			output("<td>",true);
			$acctid=$row['acctid'];
			$reason=$array['reason'];
			$process=legacy_translate_inline("`@Process`& ->`0");
			output("`^<a href=\"runmodule.php?module=jobs&place=super&op=process&op2=$acctid&op3=$jobapp\">$process $reason</a>",true);
			output("</tr>",true);
			legacy_addnav("","runmodule.php?module=jobs&place=super&op=process&op2=$acctid&op3=$jobapp");
		}
	}
	output("</table>",true);
}
if ($op == "process"){
	$acctid=$op2;
	legacy_addnav("`@Approve","runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3");
	legacy_addnav("`\$Deny","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		if ($row['acctid'] == $acctid){
			output("`^<a href=\"runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3\">`@Approve</a> `0or",true);
			legacy_addnav("","runmodule.php?module=jobs&place=super&op=approve&op2=$acctid&op3=$op3");
			output("`^<a href=\"runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3\">`\$Deny</a>`0 Job application for ".$row['name']."`7?",true);
			legacy_addnav("","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid&op3=$op3");	
		}
	}
}

if ($op == "approve"){
	$acctid=$op2;
	$sql = "SELECT acctid,name,login FROM ".db_prefix("accounts")." WHERE acctid=".$acctid;
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$name=$row['name'];
	$login=$row['login'];
	$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
	$job=$allprefs['jobapp'];
	$filled=0;
	if ($op3 > 6){
		$sql2 = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res2 = db_query($sql);
		$row2 = db_fetch_assoc($res2);
		for ($i=0;$i<db_num_rows($res2);$i++){
			$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row2['acctid']));
			if ($allprefsj['job']==$op3) $filled=1;
		}
	}
	if ($filled== 0){
		$mailmessage="`7Congratulations ";
		$mailmessage.=$name;
		$mailmessage.="`7!  You may start your job at ";
		if ($job==1 or $job==7) $mailmessage.="the farm ";
		if ($job==2 or $job==8) $mailmessage.="the mill ";
		if ($job==3 or $job==9) $mailmessage.="the textile mill ";
		if ($job==4 or $job==10) $mailmessage.="the brewery ";
		if ($job==5 or $job==11) $mailmessage.="the foundry ";
		if ($job==6 or $job==12) $mailmessage.="the wood shop ";
		$mailmessage.="immediately.";
		$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
		$allprefs['job']=$job;
		$allprefs['jobapp']=0;
		$allprefs['jobworked']=0;
		$allprefs['lastworked']=date("Y-m-d H:i:s");
		legacy_set_module_pref('allprefs',serialize($allprefs),'jobs',$acctid);
		require_once("lib/systemmail.php");
		systemmail($acctid,"`2Job Application Approved`2",$mailmessage);
		$news="`7";
		$news.=$name;
		$news.="`7 got a job at ";
		if ($job==1 or $job==7) $news.="the farm.";
		if ($job==2 or $job==8) $news.="the mill.";
		if ($job==3 or $job==9) $news.="the textile mill.";
		if ($job==4 or $job==10) $news.="the brewery.";
		if ($job==5 or $job==11) $news.="the foundry.";
		if ($job==6 or $job==12) $news.="the wood shop.";
		legacy_addnews("%s",$news);
		output("Job application for %s approved.`n",$name);
	}else{
		output("Management Job already filled!");
		$op = "deny";
		$op3="filled";
		$op2=$acctid;
	}
}
if ($op == "deny"){
	$acctid=$op2;
	if ($op3=="filled") $mailmessage=legacy_translate_inline("The management position for that facility is already filled.");
	if ($mailmessage==""){
		output("Please give a reason.`n");
		output("<form action='runmodule.php?module=jobs&place=super&op=deny&op2=$acctid' method='POST'><input name='mailmessage' id='mailmessage'><input type='submit' class='button' value='submit'></form>",true); 
		output("<script language='JavaScript'>document.getElementById('mailmessage').focus();</script>",true); 
		legacy_addnav("","runmodule.php?module=jobs&place=super&op=deny&op2=$acctid");
	}else{
		$sql = "SELECT acctid,name,login FROM ".db_prefix("accounts")." WHERE acctid=".$acctid;
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$name=$row['name'];
		$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$acctid));
		$allprefs['jobapp']=0;
		legacy_set_module_pref('allprefs',serialize($allprefs),'jobs',$acctid);
		require_once("lib/systemmail.php");
		systemmail($acctid,"`2Job Application Denied`2",$mailmessage);
		output("Job application for %s denied.`n",$name);
	}
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
$countapps=0;
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsc=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsc['jobapp']>0) $countapps=legacy_num($countapps)+1;
}
if ($countapps>0) legacy_addnav(array("Process More Job Applications `^(%s)",$countapps),"runmodule.php?module=jobs&place=super");
legacy_addnav("Return the the Grotto","superuser.php");
page_footer();
?>