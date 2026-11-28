<?php
	page_header("Employment Services");
	$op3 = httpget('op3');
	if ($op!="hof") output("`c`b`&Job Services`0`b`c`n");
	global $session;
if ($op == ""){
	output("You step into the dimly lit Job Services Office.`n`n");
	output("At the desk you see a haggard wrinkled old woman.  She looks up at you then goes back");
	output("to what she was doing without so much as even acknowledging that you are there.  On the");
	output("wall you see a poster labeled 'Top Employees'.  You can check your job");
	output("experience, apply for jobs, and check status on Job Applications.`n`n`n");
	output("`&`c`bTop Employees:`c`b`n");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$new_array1 = array();
	$new_array2 = array();
	$new_array3 = array();
	$new_array4 = array();
	$new_array5 = array();
	$new_array6 = array();
	while($row = db_fetch_assoc($res)){
		$array = unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
		if ($array['job']==1) $new_array1[$row['name']] = $array['jobexp'];
		if ($array['job']==2) $new_array2[$row['name']] = $array['jobexp'];
		if ($array['job']==3) $new_array3[$row['name']] = $array['jobexp'];
		if ($array['job']==4) $new_array4[$row['name']] = $array['jobexp'];
		if ($array['job']==5) $new_array5[$row['name']] = $array['jobexp'];
		if ($array['job']==6) $new_array6[$row['name']] = $array['jobexp'];
	}
	$a=0;
	arsort($new_array1);
	foreach($new_array1 AS $name => $value){
		$a=legacy_num($a)+1;
		if ($a==1) output("`Q`c`bFarm: `^%s`0`c`b`n",$name);
	}
	$b=0;
	arsort($new_array2);
	foreach($new_array2 AS $name => $value){
		$b=legacy_num($b)+1;
		if ($b==1) output("`^`c`bMill: `^%s`0`c`b`n",$name);
	}
	$c=0;
	arsort($new_array3);
	foreach($new_array3 AS $name => $value){
		$c=legacy_num($c)+1;
		if ($c==1) output("`\$`c`bTextile Mill: `^%s`0`c`b`n",$name);
	}
	$d=0;
	arsort($new_array4);
	foreach($new_array4 AS $name => $value){
		$d=legacy_num($d)+1;
		if ($d==1) output("`6`c`bBrewery: `^%s`0`c`b`n",$name);
	}
	$e=0;
	arsort($new_array5);
	foreach($new_array5 AS $name => $value){
		$e=legacy_num($e)+1;
		if ($e==1) output("`c`b`)Foundry: `^%s`0`c`b`n",$name);
	}
	$f=0;
	arsort($new_array6);
	foreach($new_array6 AS $name => $value){
		$f=legacy_num($f)+1;
		if ($f==1) output("`c`b`qWood Shop: `^%s`0`c`b`n",$name);
	}
	if ($a==0 && $b==0 && $c==0 && $d==0 && $f==0) output ("`c`^No Work Completed Yet`c");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_addnav("Check your Experience","runmodule.php?module=jobs&place=jobservice&op=exp");
	if (legacy_get_module_setting("vacation")==1 && $allprefs['job']>0) legacy_addnav("Request Vacation","runmodule.php?module=jobs&place=jobservice&op=vacation");
	if ($allprefs['vacation']>0) legacy_addnav("Return from Vacation Early","runmodule.php?module=jobs&place=jobservice&op=return");
	if ($allprefs['jobapp'] == 0) legacy_addnav("Apply for a Job","runmodule.php?module=jobs&place=jobservice&op=apply");
	else legacy_addnav("Application Status","runmodule.php?module=jobs&place=jobservice&op=status");
	legacy_addnav("Help","runmodule.php?module=jobs&place=jobservice&op=help");
}
if ($op == "return"){
	output("Welcome back to work. You may want to go put some shifts in at your job.");
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$allprefs['vacation']=0;
	$allprefs['dayssince']=0;
	$allprefs['lastworked']=date("Y-m-d H:i:s");
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
if ($op == "vacation"){
	require_once("lib/showform.php");
	$shifts = httppost('shifts');
	if ($shifts==0){
		output("If you are already on vacation, you will need to re-apply if you want more time off.`n`n");
		output("Please apply for the number of REAL LIFE days you will be away.");
		legacy_rawoutput("<form action='runmodule.php?module=jobs&place=jobservice&op=vacation' method='post'>");
		$stuff = array(
			"shifts"=>"How many REAL LIFE days do you need to take vacation?,range,1,30,1|1",
		);
		$b = array(
			"shifts"=>1,
		);
		showform($stuff,$b,true);
		$b = legacy_translate_inline("Vacation");
		legacy_rawoutput("<input type='submit' class='button' value='$b'></form>");
		legacy_addnav("","runmodule.php?module=jobs&place=jobservice&op=vacation");
	}else{
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$allprefs['vacation']=legacy_num($shifts)*legacy_num(getsetting("daysperday",4));
		legacy_set_module_pref('allprefs',serialize($allprefs));
		output("You are now approved for `^%s`0 Real-Life %s of vacation.  If you need a further extension, please re-apply for more time off.",$shifts,legacy_translate_inline($shifts>1?"Days":"Day"));
	}
	legacy_addnav("Return to Job Services","runmodule.php?module=jobs&place=jobservice");
}
if ($op == "exp"){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`7You walk up to the old woman to ask her to evaluate your job experience.  She grumbles ");
	output("something under her breath that you can't quite make out.  She looks up at you and says ");
	if ($allprefs['jobexp']==0) output("\"`7Gee, let's see... you have exactly ZERO experience.\"");
	else output("\"%s`7, you have `^%s`7 job experience.\"`n",$session['user']['name'],$allprefs['jobexp']);
	legacy_addnav("Continue","runmodule.php?module=jobs&place=jobservice");
}
if ($op == "apply"){
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$job=$allprefs['job'];
	$jobexp=$allprefs['jobexp'];
	output("You walk up to the old woman and ask to apply for a job.  She gives you a quick glance");
	output("and looks back down at what she is working on and mumbles"); 
	if ($job==1 && $jobexp<250) output("\"You already have a job at the farm but you don't have enough experience to get a different job. Come back after you've worked a little.\"`n");
	else{
		output("\"You are experienced enough to work at the following places.  What application would you like to fill out?\"`n");
		if ($job <> 1) legacy_addnav("Farm","runmodule.php?module=jobs&place=jobservice&op=app&op3=farm");
		if ($jobexp > 249 && $job <> 2) legacy_addnav("Mill","runmodule.php?module=jobs&place=jobservice&op=app&op3=mill");
		if ($jobexp > 750 && $job <> 3) legacy_addnav("Textile Mill","runmodule.php?module=jobs&place=jobservice&op=app&op3=textile");
		if ($jobexp > 1500 && $job <> 4) legacy_addnav("Brewery","runmodule.php?module=jobs&place=jobservice&op=app&op3=brew");
		if ($jobexp > 2500 && $job <> 5) legacy_addnav("Foundry","runmodule.php?module=jobs&place=jobservice&op=app&op3=found");
		if ($jobexp > 4500 && $job <> 6) legacy_addnav("Wood Shop","runmodule.php?module=jobs&place=jobservice&op=app&op3=wood");
		$jobm7=0;
		$jobm8=0;
		$jobm9=0;
		$jobm10=0;
		$jobm11=0;
		$jobm12=0;
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsm=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsm['job']==7) $jobm7=1;
			if ($allprefsm['job']==8) $jobm8=1;
			if ($allprefsm['job']==9) $jobm9=1;
			if ($allprefsm['job']==10) $jobm10=1;
			if ($allprefsm['job']==11) $jobm11=1;
			if ($allprefsm['job']==12) $jobm12=1;
		}
			require_once("modules/lib/donator.php");
	$donator=donator_test();
if ($donator==true){
		if ($jobm7==0 && $jobexp > 7500 && $job <> 7) legacy_addnav("Farm Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=farmman");
		if ($jobm8==0 && $jobexp > 10000 && $job <> 8) legacy_addnav("Mill Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=millman");
		if ($jobm9==0 && $jobexp > 15000 && $job <> 9) legacy_addnav("Textile Mill Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=textileman");
		if ($jobm10==0 && $jobexp > 20000 && $job <> 10) legacy_addnav("Brewery Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=brewman");
		if ($jobm11==0 && $jobexp > 25000 && $job <> 11) legacy_addnav("Foundry Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=foundman");
		if ($jobm12==0 && $jobexp > 30000 && $job <> 12) legacy_addnav("Wood Shop Management","runmodule.php?module=jobs&place=jobservice&op=app&op3=woodman");
	}
        }
	legacy_addnav("Continue","runmodule.php?module=jobs&place=jobservice");
}
if ($op == "app"){
	if ($op3=="farm"){
		$position=legacy_translate_inline("Farm Hand");
		$jobname=legacy_translate_inline("Farm");
		$jobapp=1;
	}
	if ($op3=="mill"){
		$position=legacy_translate_inline("Mill Worker");
		$jobname=legacy_translate_inline("Mill");
		$jobapp=2;
	}
	if ($op3=="textile"){
		$position=legacy_translate_inline("Textile Mill Worker");
		$jobname=legacy_translate_inline("Textile Mill");
		$jobapp=3;
	}
	if ($op3=="brew"){
		$position=legacy_translate_inline("Brewery Worker");
		$jobname=legacy_translate_inline("Brewery");
		$jobapp=4;
	}
	if ($op3=="found"){
		$position=legacy_translate_inline("Foundry Worker");
		$jobname=legacy_translate_inline("Foundry");
		$jobapp=5;
	}
	if ($op3=="wood"){
		$position=legacy_translate_inline("Wood Shop Worker");
		$jobname=legacy_translate_inline("Wood Shop");
		$jobapp=6;
	}
	if ($op3=="farmman"){
		$position=legacy_translate_inline("Farm Manager");
		$jobname=legacy_translate_inline("Farm as a Manager");
		$jobapp=7;
	}
	if ($op3=="millman"){
		$position=legacy_translate_inline("Mill Manager");
		$jobname=legacy_translate_inline("Mill as a Manager");
		$jobapp=8;
	}
	if ($op3=="textileman"){
		$position=legacy_translate_inline("Textile Manager");
		$jobname=legacy_translate_inline("Textile Mill as a Manager");
		$jobapp=9;
	}
	if ($op3=="brewman"){
		$position=legacy_translate_inline("Brewery Manager");
		$jobname=legacy_translate_inline("Brewery as a Manager");
		$jobapp=10;
	}
	if ($op3=="foundman"){
		$position=legacy_translate_inline("Foundry Manager");
		$jobname=legacy_translate_inline("Foundry as a Manager");
		$jobapp=11;
	}
	if ($op3=="woodman"){
		$position=legacy_translate_inline("Wood Shop Manager");
		$jobname=legacy_translate_inline("Wood Shop as a Manager");
		$jobapp=12;
	}
	if ($op2 == ""){
		output("<big><big><big><span style=\"font-weight: bold;\">Job Application<br></span><small><small><small>",true);
		output("`n`7Name: %s`7`n",$session['user']['name']);
		output("`7Postion Applied for: %s`n",$position);
		output("<form action='runmodule.php?module=jobs&place=jobservice&op=app&op2=applied&op3=$op3' method='POST'>",true);
		job_submit();
		legacy_addnav("","runmodule.php?module=jobs&place=jobservice&op=app&op2=applied&op3=$op3");
	}
	if ($op2 == "applied"){
		$allprefs=unserialize(legacy_get_module_pref('allprefs'));
		$allprefs['jobapp']=$jobapp;
		if (legacy_get_module_setting("requireapp")==1){
			$mailmessage=$session['user']['name'];
			$mailmessage.=" has applied for a job at the ".$jobname.". ";
			if ($C1 == "ON") $mailmessage.=" They are currently employed. ";
			else$mailmessage.=" They are not currently employed. ";
			if ($C3 == "ON") $mailmessage.=" They say that they are currently wanted for crimes against society. ";
			else $mailmessage.=" They say that they are currently not wanted for any crimes. ";
			$mailmessage.=" They comment: ";
			$mailmessage.=$T1;
			$allprefs['reason']=$mailmessage;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$sql = "SELECT acctid,value FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='jobs' and setting='email' and value ='1'";
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				require_once("lib/systemmail.php");
				if ($row['value'] == 1 && legacy_get_module_pref("super","jobs",$row['acctid'])==1) systemmail($row['acctid'],"`2Job Application`2",$mailmessage);
			}
			output("Job application sent to Human Resources.");
		}else{
			output("Your application has been reviewed.  Congratulations! You now have a job at the %s.",$jobname);
			$allprefs['job']=$jobapp;
			$allprefs['jobapp']=0;
			$allprefs['jobworked']=0;
			$allprefs['dayssince']=0;
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			legacy_set_module_pref('allprefs',serialize($allprefs));
			legacy_addnews("%s got a job at the %s.",$session['user']['name'],$jobname);
		}
		legacy_addnav("Continue","runmodule.php?module=jobs&place=jobservice");
	}
}
if ($op == "status"){
	output("You nervously approach the old woman at the desk and ask the status of your job application.");
	output("  The old woman looks up at you with an angry glare and says \"Listen if you had gotten the");
	output(" job you would know!  I suggest a little patience, as mine is wearing thin with you!\"`n");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=jobservice");
}
if ($op == "help"){
	output("You pick up a piece of paper that says 'Help with Jobs'.`n`n");
	output("`c`b`&Job Help`0`b`c`n");
	output("`@1. You get paid by the shift for work that you do.`n");
	output("`22. You may work up to 5 shifts a day.`n");
	output("`@3. For each shift, you gain job experience.`n");
	output("`24. Job experience is needed to get a better job.`n");
	output("`@5. Low level jobs (farm,mill) pay poorly.`n");
	output("`26. The better the job, the better the pay, the better the benefits.`n");
	output("`@7. As working builds muscle and character you gain experience while working.`n");
	output("`28. The top employee gets a special bonus each day that he/she puts in a solid day's work.`n");
	output("`@9. The products at the market come as a direct result of working.`n");
	output("`210. The products that you produce while working provide bonuses for those who consume them.`n");
	output("`@11. You must apply for a job first before you can work.`n");
	output("`212. You will get a letter telling you when you have gotten your job.`n");
	output("`@13. If you do not work for too many days you will be fired from your job.`n");
	output("`214. If you are fired or quit your job, you loose work experience.`n");
	output("`@15. You will not be hired if you are a wanted criminal.`n");
	output("`216. You may quit your job at any time.`n");
	output("`@17. Getting a new job will automatically terminate your previous employment.`n");
	output("`218. After getting your job, you should immediately put in at least one shift.`n");
	if (legacy_get_module_setting("vacation")==1) output("`@19. If you will be away for a prolonged period of time, please apply for vacation to avoid losing your job. Management may NOT take a vacation.`n");
	legacy_addnav("Continue","runmodule.php?module=jobs&place=jobservice");
}
if (legacy_get_module_setting("industrialpark")==1) legacy_addnav("Return to Industrial Park","runmodule.php?module=jobs&place=industrialpark");

if ($op == "hof") {
	page_header("Hall of Fame");
	$perpage =legacy_get_module_setting("pp");
	if ($perpage==0) $perpage=40;
    $jobarray = array(
		0=>legacy_translate_inline("Unemployed"),
		1=>legacy_translate_inline("Farm"),
		2=>legacy_translate_inline("Mill"),
		3=>legacy_translate_inline("Textile Mill"), 
		4=>legacy_translate_inline("Brewery"),
		5=>legacy_translate_inline("Foundry"),
		6=>legacy_translate_inline("Wood Shop"),
		7=>legacy_translate_inline("Farm Management"), 
		8=>legacy_translate_inline("Mill Management"),
		9=>legacy_translate_inline("Textile Mill Management"),
		10=>legacy_translate_inline("Brewery Management"), 
		11=>legacy_translate_inline("Foundry Management"),
		12=>legacy_translate_inline("Wood Shop Management")
	);
	$subop = httpget('subop');
	if ($subop=="") $subop=1;
	$min = ((legacy_num($subop)-1)*legacy_num($perpage));
	$max = legacy_num($perpage)*legacy_num($subop);
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$number=0;
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
		if ($allprefs['jobexp']>0) $number=legacy_num($number)+1;
	}
	$totalpages=ceil(legacy_num($number)/legacy_num($perpage));
	if ($totalpages>1){
		legacy_addnav("Pages");
		for($i = 0; $i < $totalpages; $i++) {
			$j=legacy_num($i)+1;
			$minpage = ((legacy_num($j)-1)*legacy_num($perpage))+1;
			$maxpage = legacy_num($perpage)*legacy_num($j);
			if ($maxpage>$number) $maxpage=$number;
			if ($maxpage==$minpage) legacy_addnav(array("Page %s (%s)", $j, $minpage), "runmodule.php?module=jobs&place=jobservice&op=hof&subop=$j");
			else legacy_addnav(array("Page %s (%s-%s)", $j, $minpage, $maxpage), "runmodule.php?module=jobs&place=jobservice&op=hof&subop=$j");
		}
	}
	$rank = legacy_translate_inline("Rank");
	$name = legacy_translate_inline("Name");
	$exp = legacy_translate_inline("Experience");
	$job = legacy_translate_inline("Job"); 
	$none = legacy_translate_inline("No Workers Yet");
	output("`b`c`@Hardest Workers in the Kingdom`c`b`n");
	legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	legacy_rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$exp</td><td>$job</td></tr>");
	$n=0;
	if ($number==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
	else{
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		//Thanks to Sichae for the next lines
		$new_array = array();
		while($row = db_fetch_assoc($res)){
			$array = unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			$new_array[$row['acctid']] = $array['jobexp'];
		}
		arsort($new_array);
		foreach($new_array AS $id => $value){
			if ($value>0){
			//End Sichae code
				$n=legacy_num($n)+1;
				if ($n>$min && $n<=$max){
					$sql = "SELECT acctid,name FROM ".db_prefix("accounts")." WHERE acctid='$id'";
					$res = db_query($sql);
					$row = db_fetch_assoc($res);
					$name = $row['name'];
					$allprefs=unserialize(legacy_get_module_pref('allprefs','jobs',$id));
					if ($name==$session['user']['name']) legacy_rawoutput("<tr class='trhilight'><td>");
					else legacy_rawoutput("<tr class='".(legacy_num($n)%2?"trdark":"trlight")."'><td>");
					output_notl("%s.",$n);
					legacy_rawoutput("</td><td>");
					output_notl("`&%s`0",$name);
					legacy_rawoutput("</td><td>");
					output_notl("`c`b`Q%s`c`b`0",$value);
					legacy_rawoutput("</td><td>"); 
					output_notl("`c`b`Q%s`c`b`0",$jobarray[$allprefs['job']]); 
					legacy_rawoutput("</td></tr>");
				}
			}
        }
	}
	legacy_rawoutput("</table>");
	legacy_addnav("Other");
	legacy_addnav("Back to HoF", "hof.php");
	legacy_blocknav("runmodule.php?module=jobs&place=industrialpark");
}
villagenav();
page_footer();

function job_submit(){
	output("<script language='JavaScript'>document.getElementById('bet').focus();</script>",true); 
	output("<p>Are you currently Employed? <input type=\"checkbox\" name=\"C1\" value=\"ON\">yes",true);
	output("<input type=\"checkbox\" name=\"C2\" value=\"ON\">no</p>",true);
	output("<p>Are you currently wanted for any crimes? <input type=\"checkbox\" name=\"C3\" value=\"ON\">yes",true);
	output("<input type=\"checkbox\" name=\"C4\" value=\"ON\">no</p>",true);
	output("<p>Please give a short reason why you would be qualified for this job: <input type=\"text\" name=\"T1\" size=\"37\"></p>",true);
	output("<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>",true);
	output("</form>",true);
}
?>