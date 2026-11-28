<?php
function ribbon_getmoduleinfo(){
	$info = array(
		"name"=>"Ribbons",
		"author"=>"<a href=\"http://dragonprime.net/index.php?action=profile;u=18301\">Edward</a> ",
		"version"=>"1.0",
		"category"=>"General",
		"download"=>"",
		"prefs"=>array(
			"Ribbon Preferences,title",
				"award"=>"What ribbon does this user have,enum,0,None,1,Red,2,Orange,3,Yellow,4,Blue,5,Indigo,6,Violet,7,Green,8,Pink/dark pink|0",
				"`^Note: order to give ribbons - Purple 25DK - Pink 50DK - Teal 100DK - Blue 250DK - Green 500DK - Orange 750DK - Red 1000DK,note",
				"reason"=>"What is the reason for the ribbon,text",
				"donrib"=>"Does this user have a donator ribbon,enum,0,No,18,Yes - bronze,17,Yes - silver,14,Yes - Gold",
				"`^Note: Reason for Ribbons Bronze = Donated This Month - Silver = Repeat Donor - Gold = Regular Donor,note",
				"donrea"=>"And why is that,text",
			),
		);
	return $info;
}
function ribbon_install(){
	module_addhook("bioinfo");
	return true;
}
function ribbon_uninstall(){
	return true;
}
function ribbon_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "bioinfo":
			$award = legacy_get_module_pref("award",false,$args['acctid']);
			output("`^Ribbon:");
			if($award != 0){
				$reason = legacy_get_module_pref("reason",false,$args['acctid']);
				legacy_rawoutput("<img src='modules/ribbons/ribbon_". $award .".GIF'/>");
				output("`n`^Reason for Ribbon: `@%s`0", $reason);
			}else{
				output("`@None`^");
			}
			output("`n");
			$donrib = legacy_get_module_pref("donrib",false,$args['acctid']);
			output("`^Donator Ribbon:");
			if($donrib != 0){
				$donrea = legacy_get_module_pref("donrea",false,$args['acctid']);
				legacy_rawoutput("<img src='modules/ribbons/ribbon_". $donrib .".GIF'/>");
				output("`n`^Reason for Donator Ribbon: `@%s`0`n", $donrea);
			}else{
				output("`@None`^");
			}
		break;
		}
    return $args;
}
function ribbon_run(){
}
?>