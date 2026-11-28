<?php
page_header("The Textile Mill");
output("`c`b`&The Textile Mill`0`b`c`n");
$allprefs=unserialize(legacy_get_module_pref('allprefs'));
if (legacy_get_module_setting("fire")==0 && $allprefs['lastworked'] < date("Y-m-d H:i:s",strtotime("-432000 seconds")) && $allprefs['job']==3){
	output("You have been fired for not showing up to work for too long!`n`n");
	if(legacy_get_module_setting("vacation")==1) output("Next time you should apply for vacation at the Job Services Office if you will be gone for a long time!`n`n"); 
	$allprefs['job']=0;
	$allprefs['jobexp']=500;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$row = db_fetch_assoc($res);
	for ($i=0;$i<db_num_rows($res);$i++){
		$res = db_query($sql);
		$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
		if ($allprefsj['job']==9 &&  legacy_get_module_pref("user_stat","jobs",$row['acctid'])==1){
			require_once("lib/systemmail.php");
			$subj = sprintf("`2Delinquent Employee %s `2at the Textile Mill",$session['user']['name']);
			$body = sprintf("`&Dear %s`&,`n`nAs the manager of the Textile Mill, I thought you should know that %s`& has been fired for failure to show up to work.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']);
			systemmail($row['acctid'],$subj,$body);
		}
	}
}
if ($op == ""){
	output("This is a textile mill. At a textile mill, fabric and leather is produced for use by the villagers to make clothing.`n`n");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	$new_array = array();
	while($row = db_fetch_assoc($res)){
		$array = unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
		if ($array['job']==3) $new_array[$row['name']] = $array['jobexp'];
	}
	$n=0;
	arsort($new_array);
	foreach($new_array AS $name => $value){
		$n=legacy_num($n)+1;
		if ($n==1) output("`7`cOn a Plaque it says:`n`bOur Top Employee: %s`0`c`b`n",$name);
	}
}
if ($allprefs['jobapp'] == 3) output("You wonder if you will get the job here that you applied for.`n");
else{
	if ($allprefs['job'] < 3 && $allprefs['jobapp'] <> 3 && $op == ""){
		output("You see a sign on the outside of the textile mill that says 'Help Wanted'.  You realize that a job");
		output("would be a great way to earn some gold.  Good hard work can cleanse the soul.`n`n");
		legacy_addnav("Apply for a Job","runmodule.php?module=jobs&place=textile&op=apply");
	}elseif ($allprefs['job'] == 3){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the textile mill.  As you are employed here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) legacy_addnav("Work","runmodule.php?module=jobs&place=textile&op=work");
		}elseif ($allprefs['jobworked']==1) output("You have already worked today, come back again tommorow.`n");
		legacy_addnav("Quit your job","runmodule.php?module=jobs&place=textile&op=quit");
	}elseif ($allprefs['job'] == 9){
		if ($allprefs['jobworked']==0 && $op == ""){
			output("You come back to the textile mill.  As you are management here it would be good to work at least one shift if you intend to keep your job.`n");
			if ($session['user']['turns'] > 0) legacy_addnav("Work","runmodule.php?module=jobs&place=textile&op=work");
		}elseif ($allprefs['jobworked']==1) output("You have already worked today, come back again tommorow.`n");
		legacy_addnav("Quit your job","runmodule.php?module=jobs&place=textile&op=quit");
	}elseif ($allprefs['job'] > 3) output("You have fond memories of many a hard day working on the textile mill.  Hard work like that helped to build character and make you the successful person you are today.`n");
}
if ($op == "quit"){
	output("Are you sure you want to quit your job?");
	legacy_addnav("Yes","runmodule.php?module=jobs&place=textile&op=yesquit");
	legacy_addnav("No","runmodule.php?module=jobs&place=textile");
	legacy_blocknav("runmodule.php?module=jobs&place=industrialpark");
	legacy_blocknav("runmodule.php?module=jobs&place=textile&op=quit");
	legacy_blocknav("village.php");
}
if ($op == "yesquit"){
	output("Your letter of resignation has been submitted, you no longer work here.");
	if ($allprefs['job']==3) {
		legacy_addnews("%s`7 quit their job at the textile mill today.",$session['user']['name']);
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==9){
				$name = $row['name'];
				$id = $row['acctid'];
				if (legacy_get_module_pref("user_stat","jobs",$id)==1) {
					require_once("lib/systemmail.php");
					$subj = sprintf("`2Employee %s `2Quit the Textile Mill",$session['user']['name']);
					$body = sprintf("`&Dear %s`&,`n`nAs the manager at the Textile Mill, I thought you should know that %s`& has quit the Textile Mill.`n`nSincerely,`nThe Foreman",$name,$session['user']['name']);
					systemmail($id,$subj,$body);
				}
			}
		}
	}else legacy_addnews("%s`7 quit their job as textile mill manager today.",$session['user']['name']);
	$allprefs['job']=0;
	legacy_set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	legacy_blocknav("runmodule.php?module=jobs&place=brewery&op=quit");
}
if ($op == "apply"){
	output("<big><big><big><span style=\"font-weight: bold;\">Job Application<br></span><small><small><small>",true);
	output("`n`7Name: %s`7.`n",$session['user']['name']);
	output("`7Postion Applied for: Textile Mill Worker`n");
	output("<form action='runmodule.php?module=jobs&place=textile&op=applied' method='POST'>",true);
	output("<script language='JavaScript'>document.getElementById('bet').focus();</script>",true); 
	output("<p>Are you currently Employed? <input type=\"checkbox\" name=\"C1\" value=\"ON\">yes",true);
	output("<input type=\"checkbox\" name=\"C2\" value=\"ON\">no</p>",true);
	output("<p>Are you currently wanted for any crimes? <input type=\"checkbox\" name=\"C3\" value=\"ON\">yes",true);
	output("<input type=\"checkbox\" name=\"C4\" value=\"ON\">no</p>",true);
	output("<p>Please give a short reason why you would be qualified for this job: <input type=\"text\" name=\"T1\" size=\"37\"></p>",true);
	output("<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>",true);
	output("</form>",true);
	legacy_addnav("","runmodule.php?module=jobs&place=textile&op=applied");
}
if ($op == "applied"){
	if ($allprefs['jobexp']>750){
		if (legacy_get_module_setting("requireapp")==1){
			$allprefs['jobapp']=3;
			$mailmessage=$session['user']['name'];
			$mailmessage.=" has applied for a job at the textile mill. ";
			if ($C1 == "ON") $mailmessage.=" They are currently employed. ";
			else $mailmessage.=" They are not currently employed. ";
			if ($C3 == "ON") $mailmessage.=" They say that they are currently wanted for crimes against society. ";
			else $mailmessage.=" They say that they are currently not wanted for any crimes. ";
			$mailmessage.=" They comment: ";
			$mailmessage.=$T1;
			$allprefs['reason']=$mailmessage;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			$sql = "SELECT acctid,value FROM ".db_prefix('module_userprefs')." LEFT JOIN ".db_prefix('accounts')." ON (acctid = userid) WHERE modulename='jobs' and setting='email' and value ='1'";
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				require_once("lib/systemmail.php");
				if ($row['value'] == 1 && legacy_get_module_pref("super","jobs",$row['acctid'])==1) systemmail($row['acctid'],"`2Job Application`2",$mailmessage);  
			}
			output("Job application sent to Human Resources.");
		}else{
			output("Your application has been reviewed.  Congratulations! You now have a job at the Textile Mill.");
			$allprefs['job']=3;
			$allprefs['jobapp']=0;
			$allprefs['dayssince']=0;
			$allprefs['jobworked']=0;
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			legacy_addnews("%s got a job at the Textile Mill.",$session['user']['name']);
			legacy_addnav("Back to the Textile Mill","runmodule.php?module=jobs&place=textile");
		}
	}else{
		output("`7The lady looks at your application and shakes her head.  She says \"I am sorry ");
		output("%s`7 but you do not have enough job experience to work here.  I ",$session['user']['name']);
		output("suggest you work at the mill for a while and get more work experience.  We only ");
		output("hire very experienced workers here.\"  You feel a little dejected but think maybe a little more ");
		output("job experience would be good.`n");
	}
}
if ($op == "work"){
	require_once("lib/showform.php");
	$shifts = httppost('shifts');
	if  ($allprefs['vacation']>0){
		output("The foreman looks at the vacation log and notices that you're not supposed to be here.");
		output("`n`n`6'You need to go to Job Services and let them know that you're back from vacation if you want to work today.'");
	}elseif (legacy_get_module_pref('drunkeness','drinks')>65 && ($allprefs['job']==3 || $allprefs['job']==9)){
		$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num(3);
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
			if ($allprefsj['job']==9){
				$name = $row['name'];
				$id = $row['acctid'];
			}
		}
		output("`6The Foreman stops you...... \"How dare you show up to work in this condition!\"");
		if ($name <> "" &&  legacy_get_module_pref("user_stat","jobs",$id)==1 && $allprefs['job']==3) {
			require_once("lib/systemmail.php");
			output("\"Go sober up! I'm sending a letter to Manager %s`6 about this.\"",$name);
			$subj = sprintf("Drunken Employee seen at the Textile Mill");
			$body = sprintf("`&Dear %s`&,`n`nAs a manager at the Textile Mill, I thought you should know that %s came to work drunk.  Please let them know that this is not appropriate.`n`nThank you,`nThe Foreman",$name,$session['user']['name']);
			systemmail($id,$subj,$body);
		}elseif ($allprefs['job']==9){
			output("\"You're the manager! You're supposed to be the model employee! You're fired!\"");
			$allprefs['jobexp']=7000;
			$allprefs['job']=0;
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			legacy_addnews("%s`7 was fired from their job as textile mill manager today because of showing up to work drunk.",$session['user']['name']);
		}else output("\"Go sober up!\"");
	}else{
		if ($shifts < 1){
			legacy_rawoutput("<form action='runmodule.php?module=jobs&place=textile&op=work' method='post'>");
			$stuff = array(
				"shifts"=>"How many shifts (turns) would you like to work?,range,1,5,1|1",
			);
			$b = array(
				"shifts"=>1,
			);
			showform($stuff,$b,true);
			$b = legacy_translate_inline("Work");
			legacy_rawoutput("<input type='submit' class='button' value='$b'></form>");
			legacy_addnav("","runmodule.php?module=jobs&place=textile&op=work");
		}elseif ($shifts > $session['user']['turns']){
			output("You can only work %s shifts!",$session['user']['turns']);
			legacy_addnav("Continue","runmodule.php?module=jobs&place=textile&op=work");   
		}else{
			output("You put your time in and work for %s %s.`n",$shifts,legacy_translate_inline($shifts>1?"shifts":"shift"));
			if ($allprefs['job']==3){
				for ($i=1;$i<legacy_num($shifts)+1;$i++){
					output("`nShift %s: ",$i);
					$a=1;
					if (legacy_get_module_pref('drunkeness','drinks')>32 && e_rand(1,2)==2) $a=9;
					switch(e_rand($a,9)){
						case 1:
							output("You make cloth.");
						break;
						case 2:
							output("You clean the machinery.");
						break;
						case 3:
							output("You sweep the floor.");
						break;
						case 4:
							output("You fix machinery.");
						break;
						case 5:
							output("You make leather.");
						break;
						case 6:
							output("You bundle cloth.");
						break;
						case 7:
							output("You bundle leather.");
						break;
						case 8:
							output("You load cloth and leather onto wagons.");
						break;
						case 9:
							output("You slack off for a while.");
							$allprefs['jobexp']=legacy_num($allprefs['jobexp'])-2;
							legacy_set_module_pref('allprefs',serialize($allprefs));
							$allprefs=unserialize(legacy_get_module_pref('allprefs'));
						break;
					}
				}
			}
			if ($shifts == 1) output("`n`n`)You hardly worked at all.");
			if ($shifts == 2) output("`n`n`0You worked for a little while, you will never be the top employee that way.");
			if ($shifts == 3) output("`n`n`&You worked a decent amount of time, keep up the good work.");
			if ($shifts == 4) output("`n`n`^You worked for quite a while!  You are a hard worker, keep it up!");
			if ($shifts == 5) output("`n`n`@You are a workhorse!  Keep it up and you will be moving on up!");
			$textincpay=legacy_get_module_setting("textincpay","jobs");
			//make the increase pay variable into a percentage
			$textincpay1= legacy_num($textincpay)/100 +1;
			//make the multiplier a variable based on the number of shifts
			$textpay1= legacy_get_module_setting("textpay1","jobs");
			$textpay2= legacy_num($textpay1)*legacy_num($textincpay1);
			$textpay3= legacy_num($textpay1)*legacy_num($textincpay1)*legacy_num($textincpay1);
			$textpay4= legacy_num($textpay1)*legacy_num($textincpay1)*legacy_num($textincpay1)*legacy_num($textincpay1);
			$textpay5= legacy_num($textpay1)*legacy_num($textincpay1)*legacy_num($textincpay1)*legacy_num($textincpay1)*legacy_num($textincpay1);
			//calculate the pay based on the number of shifts worked
			if ($shifts == 1) $paid = round($textpay1);
			if ($shifts == 2) $paid = round(legacy_num($textpay1) + legacy_num($textpay2));
			if ($shifts == 3) $paid = round(legacy_num($textpay1) + legacy_num($textpay2) + legacy_num($textpay3));
			if ($shifts == 4) $paid = round(legacy_num($textpay1) + legacy_num($textpay2) + legacy_num($textpay3) + legacy_num($textpay4));
			if ($shifts == 5) $paid = round(legacy_num($textpay1) + legacy_num($textpay2) + legacy_num($textpay3) + legacy_num($textpay4) + legacy_num($textpay5));
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($paid);
			//Pay manager
			if ($allprefs['job'] == 9){
				$mpay=legacy_get_module_setting("mtextpay");
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num(round(legacy_num($shifts)*legacy_num($mpay)));
				$paid= legacy_num($paid) + legacy_num(round(legacy_num($shifts)*legacy_num($mpay)));
			}
			output("`n`n`2You are paid `^%s gold`2 for working today.`n",$paid);
			$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($shifts);
			$experience=((e_rand(60,125)*legacy_num($shifts))+legacy_num($session['user']['level']))/5;
			if ($allprefs['job']>5) $experience= legacy_num($experience) + legacy_num(((e_rand(130,180)*legacy_num($shifts))+legacy_num($session['user']['level']))/5);
			$allprefs['jobexp']=legacy_num($allprefs['jobexp'])+legacy_num($experience)+legacy_num($shifts)*3;
			$allprefs['jobworked']=1;
			if (is_module_active('odor')) legacy_increment_module_pref('odor',1,'odor');
			if (is_module_active('usechow')) legacy_increment_module_pref('hunger',$shifts,'usechow');
			$allprefs['lastworked']=date("Y-m-d H:i:s");
			legacy_set_module_pref('allprefs',serialize($allprefs));
			$allprefs=unserialize(legacy_get_module_pref('allprefs'));
			legacy_increment_module_setting('textile',$shifts);
			if ($shifts>3){
				$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
				$res = db_query($sql);
				$new_array = array();
				while($row = db_fetch_assoc($res)){
					$array = unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
					if ($array['job']==3) $new_array[$row['name']] = $array['jobexp'];
				}
				$n=0;
				arsort($new_array);
				foreach($new_array AS $name => $value){
					$n=legacy_num($n)+1;
					if ($n==1 && $session['user']['name']==$name){
						output("`n`6You are the Top Employee! For working as hard as you did today you have `4Textile Miller's Maddness`6!");
						apply_buff('texmillmad',array("name"=>"`4Textile Miller's Maddness","rounds"=>20,"wearoff"=>"`4Your textile miller's maddness fades.","atkmod"=>1.25,"roundmsg"=>"`4You've got textile millers maddness going, your attack is amazing!.","activate"=>"offense"));
					}
				}
			}
		}
	}
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsm=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsm['job']==9) output("`n`c`n`b`#Manager:`^`b %s`c",$row['name']);
}
$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
$res = db_query($sql);
$n=0;
for ($i=0;$i<db_num_rows($res);$i++){
	$row = db_fetch_assoc($res);
	$allprefsj=unserialize(legacy_get_module_pref('allprefs','jobs',$row['acctid']));
	if ($allprefsj['job']==3){
		$n=legacy_num($n)+1;
		if ($n==1) output("`c`n`b`2Current Employees`b`n`c`2");
		if ($n>0) output("`c- `^%s `2-`n`c",$row['name']);
	}
}
if (legacy_get_module_setting("industrialpark")==1) legacy_addnav("Return to Industrial Park","runmodule.php?module=jobs&place=industrialpark");
villagenav();
page_footer();
?>