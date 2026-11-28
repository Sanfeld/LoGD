<?php
    global $session;
    $op = httpget('op');
    checkday();
   
    $jaillocation = legacy_translate_inline("`7The Jail");    
    $sheriffname=legacy_get_module_setting("sheriffname","jail");
    $bardk=legacy_get_module_setting("bardk","jail");
    $turnwit=legacy_get_module_setting("turnwit","jail");
    $turnbar=legacy_get_module_setting("turnbar","jail");
    $minlvl=legacy_get_module_setting("minlvl","jail");
    $baillvl=legacy_get_module_setting("baillvl","jail");
    $baildk=legacy_get_module_setting("baildk","jail");

    if ($session['user']['location'] == $jaillocation) {
        page_header(array("The jail of %s", legacy_get_module_pref("playerloc", "jail")));
    } else {
        page_header(array("The jail of %s", $session['user']['location']));
    }

    if ($session['user']['location'] == $jaillocation) {
        $session['user']['location'] = legacy_get_module_pref("playerloc", "jail");
        legacy_set_module_pref("playerloc", "", "jail");
    }
    
if ($op==""){
    $injail=legacy_get_module_pref("injail","jail");
    legacy_set_module_pref("village", $session['user']['location']);    
	if($session['user']['alive']==0) redirect("shades.php");
    if($injail == 1){
        $session['user']['restorepage'] = "runmodule.php?module=jail&op=wakeup";
        output("`7You are in your jail cell, there is nothing to do.`n`n");
        require_once("lib/commentary.php");
        addcommentary();        
        viewcommentary("jail","Whine about being in jail",20,"whines"); 
        injailnav();
    }else{ 
        output(" `2You wonder into the jail and spot %s sitting at his desk.`n",$sheriffname); 
        legacy_addnav("Talk to the sheriff","runmodule.php?module=jail&op=talk"); 
        legacy_addnav("Represent someone","runmodule.php?module=jail&op=represent"); 
        legacy_addnav("Return to village","village.php"); 
        require_once("lib/commentary.php");
        addcommentary();
        viewcommentary("jail","Taunt those in jail",20,"taunts"); 
    }
} 
    
else if ($op=="paybond"){ 

    $bondtotal = legacy_num($baillvl)*legacy_num($session['user']['level']);
	if($session['user']['dragonkills']>0) $bondtotal=legacy_num($bondtotal) *(legacy_num($session['user']['dragonkills'])*legacy_num($baildk));
	
    if($bondtotal>(legacy_get_module_setting("maxbond","jail"))) $bondtotal=legacy_get_module_setting("maxbond","jail"); 
    output("%s says you can post bail for `^%s gold`n ",$sheriff,$bondtotal); 
    if ($session['user']['gold']>=$bondtotal) legacy_addnav("Pay it","runmodule.php?module=jail&op=postbail"); 
    legacy_addnav("Forget it","runmodule.php?module=jail"); 
} 

else if ($op=="sleep"){ 
            legacy_set_module_pref("playerloc", $session['user']['location'], "jail");
            if ($session['user']['loggedin']){
                $session['user']['restorepage'] = "runmodule.php?module=jail&op=wakeup";
                  $sql = "UPDATE " . db_prefix("accounts") . " SET loggedin=0, location='".legacy_translate_inline("`7The Jail")."', restorepage='{$session['user']['restorepage']}' WHERE acctid = ".$session['user']['acctid'];
                db_query($sql);
                invalidatedatacache("charlisthomepage");
                invalidatedatacache("list.php-warsonline");
            }
            $session=array();
            redirect("index.php");
}

else if ($op=="wakeup"){
    $session['user']['alive'] = 1;
    $session['user']['location'] = legacy_get_module_pref("village","jail");
    if(legacy_get_module_pref("injail","jail")==0){
        output("You survived the night in jail with only a few mental scars.  %s pulls out his heavy set of keys and unlocks your cell door to let you out.",$sheriffname);
        legacy_addnav("Take your things and go","village.php");
    }else{
        injailnav();
        output("Just as you were getting into a good sleep, the big hairy guy next to you asks if you want to talk about feelings.  That new day can't come fast enough.");  
    }
}
        
else if ($op=="represent"){ 
    legacy_addnav("Be a witness","runmodule.php?module=jail&op=witness"); 
    legacy_addnav("Be the Barrister","runmodule.php?module=jail&op=barrister"); 
    legacy_addnav("Forget it","runmodule.php?module=jail"); 
    output("The defendant will need a barrister to state his case, and also 2 witnesses to go on the stand.`n The barrister must have %s dragonkills more than the defendant, and all witnesses must be of level %s or greater.",legacy_get_module_setting("bardk","jail"),legacy_get_module_setting("minlvl","jail")); 
} 

else if ($op=="witness"){ 
output("Who will you defend?`n"); 
legacy_addnav("Back to jail","runmodule.php?module=jail"); 
$name=legacy_translate_inline("Name");
$level=legacy_translate_inline("Level");
    output("<table border='0' cellpadding='3' cellspacing='0'><tr class='trhead'><td style=\"width:350px\">$name</td><td style=\"width:150px\">$level</td><td>&nbsp;</td></tr>",true); 
    $accounts = db_prefix("accounts");
$module_userprefs = db_prefix("module_userprefs");
$sql = "SELECT $accounts.name AS name,$accounts.level AS level,$accounts.login AS login,$accounts.acctid AS acctid, $module_userprefs.userid FROM $module_userprefs INNER JOIN $accounts ON $accounts.acctid = $module_userprefs.userid WHERE $module_userprefs.setting = 'injail' AND $module_userprefs.value > 0 ORDER BY $accounts.level DESC";
    $result = db_query($sql) or die(db_error(LINK)); 
    for ($i=0;$i<db_num_rows($result);$i++){    
        $row2 = db_fetch_assoc($result);    
        output("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>",true); 
        output("<a href=\"mail.php?op=write&to=".rawurlencode($row2['login'])."\" target=\"_blank\" onClick=\"".popup("mail.php?op=write&to=".rawurlencode($row2['login'])."").";return false;\"><img src='images/newscroll.GIF' width='16' height='16' alt='Write Mail' border='0'></a>",true); 
        output("".$row2['name']."</a></td><td>`^".$row2['level']."`7</td><td>[<a href='runmodule.php?module=jail&op=witrep&player=".rawurlencode($row2['acctid'])."'>Represent</a> ]</td></tr>",true);
        legacy_addnav("","bio.php?char=".rawurlencode($row2['login']).""); 
        legacy_addnav("","runmodule.php?module=jail&op=witrep&player=".rawurlencode($row2['acctid']).""); 
    } 
    output("</table>",true); 
}
else if($op=="hof"){ 
global $session;
$op = httpget('op');
require_once("common.php");
require_once("lib/http.php");
require_once("lib/villagenav.php");
page_header("Most Wanted");
$accounts = db_prefix("accounts");
$module_userprefs = db_prefix("module_userprefs");
$sql = "SELECT $accounts.name AS name,$accounts.acctid AS acctid, $module_userprefs.userid FROM $module_userprefs INNER JOIN $accounts ON $accounts.acctid = $module_userprefs.userid WHERE $module_userprefs.setting = 'wantedlevel' AND $module_userprefs.value > 0 ORDER BY $module_userprefs.value DESC";
$result = db_query($sql) or die(db_error(LINK));
$playern=legacy_translate_inline("Player Name");
$wantedl=legacy_translate_inline("Wanted Level");
output("<center><table><tr><td>$playern</td><td align=right>$wantedl</td></tr>",true); 
for($i=1;$i<11;$i++){
    $row = db_fetch_assoc($result);
    $wantedlevel=legacy_get_module_pref("wantedlevel","jail",$row['acctid']);
    if ($wantedlevel>0) $status=legacy_translate_inline("`@Purse Snatcher");
    if ($wantedlevel>2) $status=legacy_translate_inline("`#Bank Robber");
    if ($wantedlevel>5) $status=legacy_translate_inline("`QCon Artist");
    if ($wantedlevel>10) $status=legacy_translate_inline("`*Serial Killer");
    if ($wantedlevel>20) $status=legacy_translate_inline("`&Politician");
    if ($wantedlevel>35) $status=legacy_translate_inline("`%Terrorist");
        
    if($wantedlevel>0) output("<tr><td>" . $row['name'] . " </td><td align=right>$status</td></tr>",true);
}
output("</center></table>",true); 
legacy_addnav("Back to HoF","hof.php");
villagenav();
page_footer();
}
 
else if($op=="witrep"){ 
    $player=httpget('player'); 
        $sql="SELECT name,login,level FROM ".db_prefix("accounts")." WHERE acctid =".$player; 
        $result = db_query($sql) or die(db_error(LINK)); 
        $row = db_fetch_assoc($result);
        $playername=$row['name'];
        $personid=$session['user']['acctid'];        
        if(httpget('action') == "yes"){ 
            if(legacy_get_module_pref("barrister","jail",$player)==$personid  || legacy_get_module_pref("witness1","jail",$player)==$personid  || legacy_get_module_pref("witness2","jail",$player)==$personid){ 
                output("You must really be good if you think you can run the whole show on your own!  You're already part of this case."); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            } 
            else if ($session['user']['level']<$minlvl){ 
                output("You will need some more experience in this village before your opinion matters in a court trial."); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            }else if((legacy_get_module_pref("witness2","jail",$player))>0){ 
                output("This person already has enough witnesses."); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            }else if($session['user']['turns']<$turnwit){ 
                output("You do not have enough turns to be a witness."); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            }else if ((legacy_get_module_pref("witness1","jail",$player))>0){ 
            	require_once("lib/systemmail.php");
                legacy_set_module_pref("witness2",$personid,"jail",$player); 
                $session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($turnwit); 
                systemmail($player,"`^Witness 2 spot filled`0","".$session['user']['name']." has agreed to be a witness in your court case.",$session['user']['acctid']); 
                legacy_addnews("".$session['user']['name']." will be a witness for %s in court!",$playername); 
                output("`n`n`7You decide to be the second witness for %s.",$playername); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            }else{ 
            	require_once("lib/systemmail.php");
                legacy_set_module_pref("witness1",$personid,"jail",$player); 
                $session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($turnwit); 
                systemmail($player,"`^Witness 1 spot filled`0","".$session['user']['name']." has agreed to be a witness in your court case.",$session['user']['acctid']); 
                legacy_addnews("".$session['user']['name']." will be a witness for %s in court!",$playername); 
                output("`n`n`7You decide to be a witness for %s.",$playername); 
                legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            } 
    }else if(httpget('action') == "no"){ 
            output("`n`n`7 You decide that it's not worth it to be a witness for %s.  So you thank %s `7and leave the office.",$playername,$sheriffname); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
    }else{ 
            output("`n`n%s`7 tells you that it will take %s turns to make the court date for %s.`n`n  Would you like to be scheduled to appear as a witness?`n`n",$sheriffname,$turnwit,$playername); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            output("<a href=\"runmodule.php?module=jail&op=witrep&player=$player&action=yes\">`^Yes</a> `^/ <a href=\"runmodule.php?module=jail&op=witrep&player=$player&action=no\">`^No</a>", true); 
            legacy_addnav("", "runmodule.php?module=jail&op=witrep&player=$player&action=yes"); 
            legacy_addnav("", "runmodule.php?module=jail&op=witrep&player=$player&action=no"); 

        }
} 
else if ($op=="barrister"){ 
    output("Who will you defend?`n"); 
    legacy_addnav("Back to jail","runmodule.php?module=jail"); 
    $name=legacy_translate_inline("Name");
    $level=legacy_translate_inline("Level");
    $write=legacy_translate_inline("Write mail");
    $repr=legacy_translate_inline("Represent");
    output("<table border='0' cellpadding='3' cellspacing='0'><tr class='trhead'><td style=\"width:350px\">$name</td><td style=\"width:150px\">$level</td><td>&nbsp;</td></tr>",true); 
    $killsneeded=legacy_num($session['user']['dragonkills']) -legacy_num($bardk); 
    $accounts = db_prefix("accounts");
    $module_userprefs = db_prefix("module_userprefs");
    $sql = "SELECT $accounts.name AS name,$accounts.level AS level,$accounts.login AS login,$accounts.acctid AS acctid, $module_userprefs.userid FROM $module_userprefs INNER JOIN $accounts ON $accounts.acctid = $module_userprefs.userid WHERE $module_userprefs.setting = 'injail' AND $module_userprefs.value > 0 AND $accounts.dragonkills < $killsneeded ORDER BY $accounts.level DESC";
    $result = db_query($sql) or die(db_error(LINK)); 
    for ($i=0;$i<db_num_rows($result);$i++){ 
        $row = db_fetch_assoc($result); 
        output("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>",true); 
        output("<a href=\"mail.php?op=write&to=".rawurlencode($row['login'])."\" target=\"_blank\" onClick=\"".popup("mail.php?op=write&to=".rawurlencode($row['login'])."").";return false;\"><img src='images/newscroll.GIF' width='16' height='16' alt='$write' border='0'></a>",true); 
        output("".$row['name']."</a></td><td>`^".$row['level']."`7</td><td>[<a href='runmodule.php?module=jail&op=barrep&player=".rawurlencode($row['acctid'])."'>$repr</a> ]</td></tr>",true);    legacy_addnav("","bio.php?char=".rawurlencode($row['login']).""); 
        legacy_addnav("","runmodule.php?module=jail&op=barrep&player=".rawurlencode($row['acctid']).""); 
    } 
    output("</table>",true); 
} 
else if($op=="barrep"){ 
    $player=httpget('player'); 
    $sql="SELECT acctid, name,login,level FROM ".db_prefix("accounts")." WHERE acctid =".$player; 
    $result = db_query($sql) or die(db_error(LINK)); 
    $row = db_fetch_assoc($result);
    $playername = $row['name'];
    $personid=$session['user']['acctid'];    
    if(httpget('action') == "yes"){ 
        if(legacy_get_module_pref("barrister","jail",$player)==$personid  || legacy_get_module_pref("witness1","jail",$player)==$personid  || legacy_get_module_pref("witness2","jail",$player)==$personid){ 
            output("You must really be good if you think you can run the whole show on your own!  You're already part of this case."); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        } 
        else if (legacy_get_module_pref("barrister","jail",$player)>0){ 
            output("This person already has a barrister."); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        }
        else if($session['user']['turns']<$turnbar){ 
            output("You do not have enough turns to take this case."); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        }
        else{ 
            legacy_set_module_pref("barrister",$personid,"jail",$player); 
            $session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num($turnbar); 
            $newtitle="Barrister";
            require_once("lib/names.php");
            $newname = change_player_title($newtitle);
            $session['user']['title'] = $newtitle;
            $session['user']['name'] = $newname;
            require_once("lib/systemmail.php");
            $repre=legacy_translate_inline("Representation");
            systemmail($player,"`^$repre`0","".$session['user']['name']." has agreed to take your case.",$session['user']['acctid']); 
            legacy_addnews("".$session['user']['name']." will represent %s in court!",$playername); 
            output("`n`n`7You decide to represent %s`7.",$playername); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        } 
    }else if(httpget('action') == "no"){ 
        output("You decide that it's not worth it to represent %s, so you thank %s`7 and leave the office.",$playername,$sheriffname); 
        legacy_addnav("Back to jail","runmodule.php?module=jail"); 
    }else{ 
        output("`n`n%s`7 tells you that it will take %s turns to make the court date for %s.`n`n   Would you like to take the case?`n`n",$sheriffname,$turnbar,$playername); 
        legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        output("<a href=\"runmodule.php?module=jail&op=barrep&player=$player&action=yes\">`^Yes</a> `^/ <a href=\"runmodule.php?module=jail&op=barrep&player=$player&action=no\">`^No</a>",true); 
        legacy_addnav("", "runmodule.php?module=jail&op=barrep&player=$player&action=yes"); 
        legacy_addnav("", "runmodule.php?module=jail&op=barrep&player=$player&action=no"); 
    } 
} 
 

else if ($op=="courtdate"){ 
    $barrister=legacy_get_module_pref("barrister","jail");
    $sql="SELECT name FROM ".db_prefix("accounts")." WHERE acctid = $barrister"; 
    $result = db_query($sql) or die(db_error(LINK)); 
    $row = db_fetch_assoc($result); 
    $barristername=$row['name']; 
    output("`&You put on your finest attire for your trial.  When you get there, %s `&prepares you for the trial, and lets you know what to say and what not to say.",$playername); 
    legacy_addnav("First witness","runmodule.php?module=jail&op=firstwit"); 
} 


else if ($op=="firstwit"){
    $witness1=legacy_get_module_pref("witness1","jail");
    $sql="SELECT name FROM ".db_prefix("accounts")." WHERE acctid =$witness1"; 
    $result = db_query($sql) or die(db_error(LINK)); 
    $row = db_fetch_assoc($result); 
    $witness1name=$row['name']; 
    output("%s `&Takes the stand.  Many questions are asked about the events leading up to your capture.  You are unsure how well it went.`n",$witness1name); 
    legacy_addnav("First witness","runmodule.php?module=jail&op=secwit"); 
} 
else if ($op=="secwit"){
    $witness2=legacy_get_module_pref("witness2","jail");
    $sql="SELECT name FROM ".db_prefix("accounts")." WHERE acctid =$witness2"; 
    $result = db_query($sql) or die(db_error(LINK)); 
    $row = db_fetch_assoc($result); 
    $witness2name=$row['name']; 
    output("%s `&Takes the stand and tells of all the good things you have done for the village.  Mention is also made as to how much you have given to the chapel.`n",$witness2name); 
    legacy_addnav("Wait for a verdict","runmodule.php?module=jail&op=verdict"); 
} 

else if ($op=="verdict"){ 

$witness1=legacy_get_module_pref("witness1","jail");
$witness2=legacy_get_module_pref("witness2","jail");
$barrister=legacy_get_module_pref("barrister","jail");
legacy_set_module_pref("wenttocourt",1,"jail");

    output("you are returned to your cell to await the court's decision.  Nothing to do but sit around and wait for a message.`n"); 
    $chance=10; 
    if(legacy_get_module_pref("aligment","alignment")<10) $chance=9; 
    if(legacy_get_module_pref("aligment","alignment")<-50) $chance=8; 
    if(legacy_get_module_pref("aligment","alignment")<-125) $chance=6; 
    if(legacy_get_module_pref("aligment","alignment")<-250) $chance=3; 
    if(legacy_get_module_pref("aligment","alignment")<-300) $chance=1; 
    if(legacy_get_module_pref("aligment","alignment")<-301) $chance=0;
    $randchance=e_rand((legacy_num($session['user']['level'])*1.9),(legacy_num($session['user']['level'])*10)); 
    $chance=legacy_num($chance)*legacy_num($session['user']['level']); 
    if($chance>$randchance){ 
    	require_once("lib/systemmail.php");
        systemmail($session['user']['acctid'],"`^The Verdict is in!`0","The court has decided that you are menace to society, and are not releasing you until the next day."); 
        systemmail($witness1,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is a menace to society, and will not be released until the next day."); 
        systemmail($witness2,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is a menace to society, and will not be released until the next day."); 
        systemmail($barrister,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is a menace to society, and will not be released until the next day."); 
        injailnav();
        legacy_addnews("%s `#has been sentenced to the rest of the day in jail!",$name);
        
    }else{ 
    	require_once("lib/systemmail.php");
        systemmail($session['user']['acctid'],"`^The Verdict is in!`0","The court has decided that you are innocent!"); 
        systemmail($witness1,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is free to go!"); 
        systemmail($witness2,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is free to go!"); 
        systemmail($barrister,"`^The Verdict is in!`0","The court has decided that ".$session['user']['name']." is free to go!"); 
        legacy_addnews("".$session['user']['name']." `#has been proven innocent!"); 
        legacy_addnav("Continue","runmodule.php?module=jail&op=verdictleave"); 
    } 
} 

else if ($op=="verdictleave"){ 
    legacy_set_module_pref("witness1",0,"jail"); 
    legacy_set_module_pref("witness2",0,"jail");
    legacy_set_module_pref("barrister",0,"jail");
    legacy_set_module_pref("injail",0,"jail");
    legacy_addnav("Return to the village","village.php"); 
    output("You are free to go.  You gather your belongings and head out to the village.  You should be sure you compensate your barrister, and maybe even your witnesses.  This wouldn't be possible without them."); 
} 

else if ($op=="towncry"){
  output("A young man wearing a feather in his hat comes to you and asks you where you would like him to announce your inprisonment.  He will do his best alert the people in that village");
		$vloc = array();
		$vname = getsetting("villagename", LOCATION_FIELDS);
		$vloc[$vname] = "village";
		$vloc = modulehook("validlocation", $vloc);
		ksort($vloc);
		reset($vloc);
		foreach($vloc as $loc=>$val) {
			legacy_addnav(array("%s", $loc), "runmodule.php?module=jail&op=towncry2&area=".htmlentities($val)."");
		}
   
}
else if ($op=="towncry2"){
	$area = httpget("area");
    $playerloca = legacy_translate_inline($session['user']['location']);
    
    if(legacy_get_module_setting("eventid","jail")>0){
        $eventid=legacy_get_module_setting("eventid","jail");
		$sql ="INSERT INTO ".db_prefix("commentary")." (postdate,section,author,comment) VALUES (now(),'$area',$eventid,\"::`#A young man on a unicycle comes in yelling, ".$session['user']['name']."`# needs legal representation in the $playerloca jail!\")";
    }else{
        $acctid=$session['user']['acctid'];
        $sql ="INSERT INTO ".db_prefix("commentary")." (postdate,section,author,comment) VALUES (now(),'$area',$acctid,\":: has sent a town crier in hopes someone will come to $playerloca with legal representation.\")"; 
    }    
    db_query($sql); 
    legacy_set_module_pref("towncries",legacy_num(legacy_get_module_pref("towncries","jail"))-1,"jail"); 
    output("The crier heads off on his unicycle to seek legal representation for you in %s.  Now all you can do is sit and hope someone is will to help.",$village); 
    injailnav();     
    }
    
    
if ($op=="postbail"){ 
    $bondtotal = legacy_num($baillvl)*legacy_num($session['user']['level']);
	if($session['user']['dragonkills']>0) $bondtotal=legacy_num($bondtotal) *(legacy_num($session['user']['dragonkills'])*legacy_num($baildk)); 
    $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($bondtotal); 
    output("%s let's you out of the cell.  He isn't happy about it.  You're on a steady watch from now on.",$sheriffname); 
    legacy_set_module_pref("injail",0,"jail");
    legacy_set_module_pref("wantedlevel",-1,"jail");
    $align=legacy_get_module_pref("alignment","alignment");
    $align=legacy_num($align)-legacy_num($align)*(legacy_num(legacy_get_module_setting("bailevil","jail"))*0.01);
    legacy_set_module_pref("alignement",$align,"jail");
    legacy_addnav("Continue","village.php"); 
} 
if ($op=="soup"){ 
    if ($session['user']['gems']==0){ 
        output("Since you do not have a gem to give to the guard, he sits the warm, hearty, full bowl of your favorite soup, just out of reach from your cell.`n"); 
        legacy_addnav("Back to your cell","runmodule.php?module=jail"); 
    } 
    else{ 
        output("The guard takes your gem, and hands you a warm bowl of soup.  You feel much better.`n"); 
        legacy_addnav("Back to your cell","runmodule.php?module=jail"); 
        $session['user']['gems']--; 
        $session['user']['hitpoints']= legacy_num($session['user']['hitpoints']) + legacy_num(5); 
    }
} 

if ($op=="suicide"){ 
    if(legacy_get_module_pref("suicideattempts","jail")>0){ 
        output("You have tried to kill yourself once already today.  You must really be desperate.`n"); 
        legacy_addnews("".$session['user']['name']." `7is suicidal!");
		$newtitle = legacy_translate_inline("Suicidal");	
		require_once("lib/names.php");
		$newname = change_player_title($newtitle);
		$session['user']['title'] = $newtitle;
		$session['user']['name'] = $newname;
        legacy_addnav("Back to your cell","runmodule.php?module=jail"); 
    } 
    else{ 
        output("Climbing on a small stool, you take your sheets and tie them around a pipe in the ceiling.  You tie the sheet like a noose around you neck and kick out the stool from beneath you.`n"); 
        switch(e_rand(1,10)){ 
            case 1: 
            case 2: 
                output("The pipe was not strong enough to support your weight.  It breaks in half soaking you in water.  The guard rushes over and does not look very happy.  You are going to have to pay to repair that.`n"); 
                legacy_addnav("Back to your cell","runmodule.php?module=jail"); 
                $session['user']['gold']=0; 
                $session['user']['goldinbank']=0; 
                legacy_set_module_pref("suicideattempts",+1,"jail"); 
            break; 
            case 3: 
            case 4: 
            case 5: 
                output("Just as you kick out the chair, the guard walks by and is quick to save you from death.  Is this life really so cruel?`n"); 
                legacy_addnav("Back to your cell","runmodule.php?module=jail"); 
                legacy_set_module_pref("suicideattempts",+1,"jail");
            break; 
            case 6: 
                output("After about 2 minutes of not being able to breath, you heart ceases to pump.  Congratulations.  You are now dead.`n"); 
                legacy_addnews("".$session['user']['name']." `7committed suicide in the jail!"); 
                legacy_addnav("To the shades","shades.php"); 
                $session['user']['hitpoints']=0; 
                $session['user']['alive']=0; 
            break; 
            case 7: 
            case 8: 
            case 9: 
            case 10: 
                output("`3`c`bOuch!`b`c  `n"); 
                output("`2You didn't tie that rope tight enough.  You fall right to the ground and bust your head off the toilet.`n"); 
                $session['user']['hitpoints']=1; 
                legacy_addnav("Back to cell","runmodule.php?module=jail"); 
            break; 
        }
    }
} 

if($op=="bailafriend"){ 
    legacy_addnav("Back to jail","runmodule.php?module=jail"); 
    output("`n`n%s`7 pulls out his log book to show you who he has currently in a cell.`n`n",$sheriffname);
    $name=legacy_translate_inline("Name");
    $level=legacy_translate_inline("Level");
    $bail=legacy_translate_inline("Bail out");
    $write=legacy_translate_inline("Write mail");
    output("<table border='0' cellpadding='3' cellspacing='0'><tr class='trhead'><td style=\"width:350px\">$name</td><td style=\"width:150px\">$level</td><td>&nbsp;</td></tr>",true); 
    $accounts = db_prefix("accounts");
$module_userprefs = db_prefix("module_userprefs");
    $sql = "SELECT $accounts.name AS name,$accounts.level AS level,$accounts.login AS login,$accounts.acctid AS acctid, $module_userprefs.userid FROM $module_userprefs INNER JOIN $accounts ON $accounts.acctid = $module_userprefs.userid WHERE $module_userprefs.setting = 'injail' AND $module_userprefs.value > 0 order by $accounts.level DESC";
    $result = db_query($sql) or die(db_error(LINK)); 
    for ($i=0;$i<db_num_rows($result);$i++){ 
        $row = db_fetch_assoc($result); 
        output("<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td>",true); 
        output("<a href=\"mail.php?op=write&to=".rawurlencode($row['login'])."\" target=\"_blank\" onClick=\"".popup("mail.php?op=write&to=".rawurlencode($row['login'])."").";return false;\"><img src='images/newscroll.GIF' width='16' height='16' alt='$write' border='0'></a>",true); 
        output("".$row['name']."</a></td><td>`^".$row['level']."`7</td><td>[<a href='runmodule.php?module=jail&op=bailout&player=".rawurlencode($row['acctid'])."'>$bail</a> ]</td></tr>",true);    legacy_addnav("","bio.php?char=".rawurlencode($row['login']).""); 
        legacy_addnav("","runmodule.php?module=jail&op=bailout&player=".rawurlencode($row['acctid']).""); 
    } 
    output("</table>",true); 
} 

if($op=="bailout"){ 
$player=httpget('player'); 
$sql="SELECT name,level,dragonkills FROM ".db_prefix("accounts")." WHERE acctid =".$player; 
$result = db_query($sql) or die(db_error(LINK)); 
$row = db_fetch_assoc($result);
$playername=$row['name'];
    $baillvl=legacy_get_module_setting("baillvl","jail");
    $baildk=legacy_get_module_setting("baildk","jail"); 
$cost = (legacy_num($row['level']) *legacy_num($baillvl) );
if($row['dragonkills']>0) $cost=legacy_num($cost) * (legacy_num($row['dragonkills'])*legacy_num($baildk)); 
    if(httpget('action') == "yes"){ 
        if($session['user']['gold'] >= $cost){ 
        	require_once("lib/systemmail.php");
            output("`n`n`7You decide to help ".$row['name']."`7 get out of jail.   So you hand over the `^%s gold`7 and %s yells to the back for the guard to bring up ".$row['name']."",$cost,$sheriffname); 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            legacy_set_module_pref("injail",0,"jail",$player);
            legacy_set_module_pref("wantedlevel",-1,"jail",$player);
            $align=legacy_get_module_pref("alignment","alignment",$player);
            $align=legacy_num($align)-legacy_num($align)*(legacy_num(legacy_get_module_setting("bailevil","jail"))*0.01);
            legacy_set_module_pref("alignement",$align,"jail",$player);            
            $session['user']['gold'] = legacy_num($session['user']['gold']) - legacy_num($cost); 
            systemmail($player,"`^lucky you!`0","".$session['user']['name']." has bailed you out of jail!",$player); 
            legacy_addnews("%s has bailed %s out of jail!",$session['user']['name'],$playername); 
        }else{ 
            legacy_addnav("Back to jail","runmodule.php?module=jail"); 
            output("`n`n`7You decide to help %s, but %s tells you that you don't have enough money.  %s will have to rot in their cell until the next day.",$playername,$sheriffname,$playername); 
        } 
    }else if(httpget('action') == "no"){ 
        output("`7You decide that it's not worth it to get %s out of jail, so you thank %s and leave the office.",$playername,$sheriffname); 
        legacy_addnav("Back to jail","runmodule.php?module=jail"); 
    }else{
        output("%s`7 tells you that it will take about `^%s gold`7 to get %s out of jail.`n`n   Would you like to bailout %s?`n`n",$sheriffname,$cost,$playername,$playername); 
        legacy_addnav("Back to jail","runmodule.php?module=jail"); 
        $yes=legacy_translate_inline("Yes");
        $no=legacy_translate_inline("No");
        output("<a href=\"runmodule.php?module=jail&op=bailout&player=$player&action=yes\">`^$yes</a> `^/ <a href=\"runmodule.php?module=jail&op=bailout&player=$player&action=no\">`^$no</a>", true); 
        legacy_addnav("", "runmodule.php?module=jail&op=bailout&player=$player&action=yes"); 
        legacy_addnav("", "runmodule.php?module=jail&op=bailout&player=$player&action=no"); 
    }  
} 

else if ($op=="talk"){

    $minevil=legacy_get_module_setting("minevil","jail"); 
    output(" `2You walk over to %s's desk and try to start up a conversation.`n",$sheriffname); 
    if (legacy_get_module_pref("wantedlevel","jail") > 0 and legacy_get_module_setting('usewanted') == 1){ 
        output(" `2After a few moments %s recognizes you from a wanted poster.`n",$sheriffname); 
        output(" `2He draws his club and starts to walk toward you.`n"); 
        output(" `2What do you do?`n"); 
        legacy_addnav("Sheriff"); 
        legacy_addnav("Flee","runmodule.php?module=jail&op=flee"); 
        legacy_addnav("Give up","runmodule.php?module=jail&op=giveup"); 
    } 
    else if ((legacy_get_module_pref("alignment","alignment"))<$minevil and legacy_get_module_setting('useevil','jail') == 1){ 
            output(" `2After a few moments %s recognizes you from complaints in the village.`n",$sheriffname); 
            output(" `2He draws his sword and starts to walk toward you.`n"); 
            output(" `2What do you do?`n"); 
            legacy_addnav("Sheriff"); 
            legacy_addnav("Flee","runmodule.php?module=jail&op=flee"); 
            legacy_addnav("Give up","runmodule.php?module=jail&op=giveup"); 
    }
    else {
    modulehook ("sheriff-jail");    
        output("The sheriff looks busy studying some new wanted poseters he just got in. He looks up for a moment, smiles, and goes back to his work."); 
        legacy_addnav("Bail out a friend","runmodule.php?module=jail&op=bailafriend"); 
        legacy_addnav("Return to Village","village.php");
    } 
} 

if ($op=="giveup"){ 
    output("You know you have been caught and do not feel the strenght the run from the law."); 
    output("  The sheriff grabs you and takes you to your cell."); 
    legacy_addnews("%s`5 has given themselves up at the jail house.",$session['user']['name']); 
    legacy_set_module_pref("injail",1,"jail");
    legacy_addnav("Go to your cell","runmodule.php?module=jail"); 
} 

if ($op=="flee"){ 
    $number = e_rand(1,10); 
    if ($number > 8){ 
        output("`2Knowing the sheriff is onto you, you make a run for it.`n"); 
        output("%s does manage to hit you once before you flee.`n",$sheriffname); 
        $session['user']['hitpoints']=1; 
        output("`2After a few minutes you look back and do not see the sheriff anymore. You have escaped!`n"); 
        legacy_addnav("Return to village","village.php"); 
    }else{ 
        output("`2Knowing the sheriff is onto you, you make a run for it.`n"); 
        output("`2As you turn the sheriff grabs your shoulder.`n"); 
        legacy_addnav("Give up","runmodule.php?module=jail&op=giveup"); 
    } 
} 

else if ($op == "twiddle"){ 
    output("`7You twiddle your thumbs for a while.`n"); 
    output("`7You are in your jail cell, there is nothing to do.`n`n");
        require_once("lib/commentary.php");
    addcommentary();    
    viewcommentary("jail","Whine about being in jail",20,"whines"); 
    injailnav();
} 
page_footer(); 
?>