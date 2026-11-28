<?php

function donation_getmoduleinfo(){
	$info = array(
			"name"=>"Donation Bar",
			"version"=>"1.9",
			"author"=>"Billie Kennedy, Danilo Stern-Sapad, Nicholas Moline, Excalibur",
			"category"=>"Administrative",
			"download"=>"http://orpgs.com/modules.php?name=Downloads&d_op=viewdownload&cid=6",
			"vertxtloc"=>"http://www.orpgs.com/downloads",
			"description"=>"Displays a Donation total with bar and Current total of donations just below the paypal links.",
			"settings"=>array(
						"General Settings,title",
						"donatetext"=>"Text to display explaining donations,text",
						"need"=>"Amount Needed,int|100",
                        "show_current"=>"Show how much you already have for the month?,bool|0",
                        "goalmet"=>"Monthly goal met? (1=yes) ,viewonly|",
						"color_bar"=>"What color do you want for the bar?,text|blue",
						"bg_bar"=>"What color for the remainder of the goal?,text|white",
						"use_precent"=>"Use a percentage instead of dollar ammounts?,bool|1",
						"show_goal"=>"Show the Montly Goal?,bool|1",
						"Rewards,title",
						"globalheal"=>"Give a discount to all players for healing once goal is reached?,bool|1",
						"This discount applies to all players reguardless if they donated or not.,note",
						"maxhealdiscount"=>"What is the maximum Healing Discount in percent?,int|10",
						"Set this to 0 for no maximum discount,note",
						"globalturns"=>"Give extra forest fights once goal is reached?,bool|1",
						"Additional turns are given to all players reguardless if they donated or not.,note",
						"maxturns"=>"What are the maximum number of turns given?,int|2",
						"Set this to 0 for no maximum turns,note",
						"global_buff"=>"Give a buff to all players?,bool|1",
						"buffdef"=>"What is the defensive value of the buff to give players?,float|1.0",
						"buffturns"=>"How many turns should the buff apply?,int|50",
						"buffname"=>"What is the buff name?,text|Gift of the Gods",
						"buffcolor"=>"What is the buff name with color?,text|`\$Gift of the Gods",
						"buffwearoff"=>"Text for the wearoff message of the buff.,text|Your boon from the Gods wears off.",
						"buffmessage"=>"Text for the round message of the buff.,text|The Gods shield you from your foe.",
			),
		);
	return $info;
}

function donation_install(){
	module_addhook("everyfooter");
	module_addhook("healmultiply");
	module_addhook("newday");
	return true;
}

function donation_uninstall(){
	return true;
}

function donation_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "everyfooter":
	
		if (!isset($args['paypal'])) {
			
			$args['paypal'] = array();
				
		} elseif (!is_array($args['paypal'])) {
						
			$args['paypal'] = array($args['paypal']);
		}
        $needed = '';
        $text = '&nbsp;&nbsp;';
        $currency = '';
        
        if(legacy_get_module_setting('show_goal')){
        
            $needed = legacy_get_module_setting('need');
			$text = legacy_translate_inline("Donation Goal: ");
			$currency = legacy_translate_inline("$");
		}
		
		$roundpercent = get_percent();
        $nonpercent = 100 - legacy_num($roundpercent);
        $have = get_have();
        		
		$color = legacy_get_module_setting('color_bar');
		$bgcolor = legacy_get_module_setting('bg_bar');
		
		$display = "";	
		
		$display .= "<div><table align='center'><tr><td align='center'><font size='-2'>".legacy_get_module_setting('donatetext')."</font><br /></td></tr></table><p><table align='center'><tr><td align='center'><b>".$text."<br />".$currency.$needed."</b></td></tr></table><table align='center' style='border: solid 1px #000000;' bgcolor='".$bgcolor."' cellpadding='0' cellspacing='0' width='70' height='5'>
			<tr><td width='$roundpercent' bgcolor='$color'></td><td width='$nonpercent'></td></tr></table></div>";
		array_push($args['paypal'], $display);
		
		if(legacy_get_module_setting('use_precent')){
			$text = legacy_translate_inline("Monthly Goal:");
			array_push($args['paypal'],"<div><table align='center'><tr><td align='center'><b>".$text."<br />".$roundpercent."%</b></td></tr></table></div>");
		}
		
		if(legacy_get_module_setting('show_current')){
			$text = legacy_translate_inline("Current Donations: ");
			$currency = legacy_translate_inline("$");
			array_push($args['paypal'],"<div><table align='center'><tr><td align='center'><b>".$text."<br />".$currency.$have."</b></td></tr></table></div>");
		}	
	break;
	
	case "healmultiply":
	
		if (legacy_get_module_setting('globalheal')){
		
			$havepercent = legacy_num(get_percent())- 100;
			if (legacy_get_module_setting('maxhealdiscount') && $havepercent >= legacy_get_module_setting('maxhealdiscount')){
				$discount = legacy_get_module_setting('maxhealdiscount');
			}else{
				$discount = $havepercent;
			}
			
			if ($discount > 0) {
				output("`2Due to donations made, the gods grant you `^%s percent discount`2 on the healing costs.", $discount);
				$discount = round(1 - (legacy_num($discount)/100));
				$args['alterpct'] = legacy_num($args['alterpct']) * legacy_num( $discount);
			}
		}
	break;
         
	case "newday":
	
		if (legacy_get_module_setting('globalturns')){
			
         		$havepercent = get_percent();
			$bonus = floor((legacy_num($havepercent)-100)/10); // one for every 10%...
			$buff = legacy_get_module_setting('global_buff');

	if ($havepercent >=100){
legacy_set_module_setting('goalmet',1);
}else if ($havepercent < 100){
legacy_set_module_setting('goalmet',0);
}



			if ($havepercent >=100 && $buff){
				$buffname = legacy_get_module_setting('buffname');
				$buffdef = legacy_get_module_setting('buffdef');
				$buffturns = legacy_get_module_setting('buffturns');
				$buffcolor = legacy_get_module_setting('buffcolor');
				$buffmessage = legacy_get_module_setting('buffmessage');
				$buffwearoff = legacy_get_module_setting('buffwearoff');
				
				
				apply_buff($buffname,
					array(
						"name"=> $buffcolor,
						"rounds"=> $buffturns,
						"wearoff"=> $buffwearoff,
						"defmod"=> $buffdef,
						"roundmsg"=> $buffmessage,
						"schema"=>"modules-donation",
						)
					);
				output("`n`n`\$Due to meeting or exceeding the donation goal, the Gods grant you a boon to protect you today.`n`n");
			}
				
			if (legacy_get_module_setting('maxturns') && $bonus >= legacy_get_module_setting('maxturns')){
				$bonus = legacy_get_module_setting('maxturns');
			}
				
			if ($bonus > 0) {
				$turnstoday = legacy_translate_inline("Donation Bonus: ");
				$turnstoday .=$bonus; 
				output("`2Due to donations made, the gods grant you `^%s additional`2 forest fights.`n",$bonus);
				$session['user']['turns'] = legacy_num($session['user']['turns']) + legacy_num( $bonus);
			}
		}
         break;
        
	}
	
	return $args;
}

function donation_run(){
}

function get_percent(){

	$sql = "SELECT substring(processdate,1,7) AS month, sum(amount)-sum(txfee) AS profit FROM ".db_prefix('paylog')." GROUP BY month DESC LIMIT 1";
	$result = db_query($sql);

	$needed = legacy_get_module_setting("need");
	while ($row = db_fetch_assoc($result)){
		$have = $row['profit'];
		$month = $row['month'];
	}
		
	if ($month != date("Y-m")) $have = 0;

	if ($have == 0) {
        $percent = 0;
        $roundpercent = 0;



} else {
        $percent = legacy_num($have) / legacy_num($needed) * 100;
        $roundpercent = ceil($percent);
}
    return $roundpercent;
}

function get_have(){
	$sql = "SELECT substring(processdate,1,7) AS month, sum(amount)-sum(txfee) AS profit FROM ".db_prefix('paylog')." GROUP BY month DESC LIMIT 1";
	$result = db_query($sql);


	while ($row = db_fetch_assoc($result)){
		$have = $row['profit'];
		$month = $row['month'];
	}
		
	if ($month != date("Y-m")) $have = 0;
	
	return $have;
}
?>