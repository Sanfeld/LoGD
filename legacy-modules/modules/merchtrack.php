<?php
function merchtrack_getmoduleinfo(){
	$info = array(
		"name"=>"Merchandise Points Tracking",
		"author"=>"`!K`%alisiin`0",
		"version"=>"1.0",
		"category"=>"Not Releasable",
		"download"=>"`\$Not Released`0",
		"prefs"=>array(
			"Merchandise Points Tracking Prefs,title",
			"count"=>"Amount of Points,int|0",
                        "Donation Dates Tracking Prefs,title",
                        "donatemonth"=>"What month was their last donation?,enum,0,None,1,January,2,February,3,March,4,April,5,May,6,June,7,July,8,August,9,September,10,October,11,November,12,December|0",
                        "donateday"=>"What day of the month was their last donation?,int|0",
                        "donateyear"=>"What year was their last donation?,int|0",
                        "lockmonth"=>"What month does their Premium Feature Access End?,enum,0,None,1,January,2,February,3,March,4,April,5,May,6,June,7,July,8,August,9,September,10,October,11,November,12,December|0",
                        "lockday"=>"What day of the month was their last donation?,int|0",
                        "lockyear"=>"What year was their last donation?,int|0",
		),
		);
	return $info;
}
function merchtrack_install(){
	module_addhook("charstats");
        module_addhook("newday");
	return true;
	}
function merchtrack_uninstall(){
	return true;
}
function merchtrack_dohook($hookname,$args){
	global $session;
	$count = legacy_get_module_pref("count");
	switch ($hookname){
		case "charstats":
		addcharstat("`&Donation Points`0");
		addcharstat("`b`%Merchandise Points:`b`0","`b`%".$count."`b`0");
		break;
/////this is the Donator Date section!!!
////do not make any changes to program except in this section!!
                case "newday":
                if($session['user']['acctid']<11){
                }else{
                         require_once("modules/lib/donator.php");
                        $donator=donator_test();
                                         if ($donator == 1){
                                         $sql = "SELECT substring(processdate,1,7) AS month, sum(amount)-sum(txfee) AS profit FROM ".db_prefix('paylog')." GROUP BY month DESC LIMIT 1";
                                         $result = db_query($sql);
                                                   while ($row = db_fetch_assoc($result)){
                                                   $month = $row['month'];
                                                   }
                                         $sql = "SELECT substring(processdate,1,7) AS year, sum(amount)-sum(txfee) AS profit FROM ".db_prefix('paylog')." GROUP BY year DESC LIMIT 1";
                                         $result = db_query($sql);
                                                   while ($row = db_fetch_assoc($result)){
                                                   $year = $row['year'];
                                                   }
                                         $sql = "SELECT substring(processdate,1,7) AS day, sum(amount)-sum(txfee) AS profit FROM ".db_prefix('paylog')." GROUP BY day DESC LIMIT 1";
                                        $result = db_query($sql);
                                                  while ($row = db_fetch_assoc($result)){
                                                  $day = $row['day'];
                                                  }
                                    }else{}
                       }
///the above OUGHT to give me a return on month, day, and year of donation!!!
///it SHOULD run only if donator =1 and acct # greater than 10 (non-Admin)
///Now, we need to process this!!
                                if($donator!=1){
                                }else{
////this processes only if valid donator returned...
                                  legacy_set_module_pref("donatemonth",$month);
                                  legacy_set_module_pref("donateyear",$year);
                                  legacy_set_module_pref("donateday",$day);
                                  $month = legacy_num($month) + legacy_num(1);
                                                if($month == 13){
                                                $month == 1;
                                                $year = legacy_num($year) + legacy_num(1);
                                                }else{}
///this bit handles end-of year transition Dec-Jan....does not execute unless Dec.
                                   legacy_set_module_pref("lockmonth",$month);
                                   legacy_set_module_pref("lockyear",$year);
                                   legacy_set_module_pref("lockday",$day);
                                   }
///This should have set the prefs, so that info can now be retrieved in newday file...
///We only call for the output in valid donator line, not in Admin or other lines.
///all we wanted here was to set these prefs up so that they can be called on.
                       break;
//////this is the end of the Donator Date section!!
		}
	return $args;
}
?>