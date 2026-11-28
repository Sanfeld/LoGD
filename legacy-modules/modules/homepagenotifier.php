<?php 

function homepagenotifier_getmoduleinfo(){
$info = array(
	"name"=>"Homepagenotifier",
	"description"=>"You can enter text that is displayed on your homepage with stats",
	"version"=>"1.0",
	"author"=>"`2Oliver Brendel",
	"override_forced_nav"=>true,
	"category"=>"Administrative",
	"download"=>"http://dragonprime.net/dls/homepagenotifier.zip",
	"settings"=>array(
		"Homepage notifier Module - Settings,title",
		"If you leave this empty there won't be a text,note",
		"Please use a ` n at the end of the line to make a line break in the text (colours and html allowed too),note",
		"hometext"=>"Text you want to have on your homepage,text",
		"showstats"=>"Show stats like player with most dks etc on the page?,bool|1",
		),

	);
	return $info;
}

function homepagenotifier_install(){
	if (!is_module_active('homepagenotifier')){
		output_notl("`n`c`b`QNotifier Module - Installed`0`b`c");
	}else{
		output_notl("`n`c`b`QNotifier Module - Updated`0`b`c");
	}
	module_addhook_priority("index",100);
	return true;
}

function homepagenotifier_uninstall(){
	output_notl("`n`c`b`QNotifier Module - Uninstalled`0`b`c");
	return true;
}

function homepagenotifier_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
		case "index":
			$text=legacy_get_module_setting("hometext");
			$show=legacy_get_module_setting("showstats");
			if ($show) {
				$accounts=db_prefix("accounts");
				$where="(locked=0 AND (superuser & ".SU_HIDE_FROM_LEADERBOARD.") = 0)";
				$sql="SELECT name FROM $accounts where $where order by dragonkills DESC limit 1";
				$result=db_query_cached($sql,"homepage_notifier_stats_dk");
				$row=db_fetch_assoc($result);
				output("`QThe warrior who hast slain the most dragons: `&%s`0",$row['name']);
	///$sql="SELECT name FROM $accounts where $where order by gold DESC limit 1";
       ///$result=db_query_cached($sql,"homepage_notifier_stats_gold");		                    
      ///$row=db_fetch_assoc($result);
      ///output("`QThe warrior with most cash on hand is: `&%s`0`n",$row['name']);
      ///$sql="SELECT name FROM $accounts where $where order by gems desc limit 1";
    ///$result=db_query_cached($sql,"homepage_notifier_stats_gems");
    ///$row=db_fetch_assoc($result);
   ///output("`QThe warrior with most gems at hand is: `&%s`0",$row['name']);
$lastwin5 = legacy_get_module_setting("lastwin5","game_fivesix");
$lastpot5 = legacy_get_module_setting("lastpot5","game_fivesix");
if ($lastpot5 >=1){
output ("`n`@At the Dark Horse Inn, %s `@won the last jackpot, worth `^%s gold`n",$lastwin5,$lastpot5);
}else{
output ("`n`n");
}
///This is for Christmastime only
$ornament = legacy_get_module_setting("winner","ornament");
		if ($ornament>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$ornament'";
			$result = db_query_cached($sql, "ornamentwinner");
			$row = db_fetch_assoc($result);
			output("`n`QThe `@Ch`\$ri`@st`\$mas `@Or`&nam`\$ent `Qon display in Glorfindal was made by `&%s`^",$row['name']);
		}
///end of Christmastime section
$topiary = legacy_get_module_setting("winner","topiary");
		if($topiary>0) {
		$sql = "SELECT name FROM ". db_prefix("accounts") .
			" WHERE acctid='$topiary'";
			$result = db_query_cached($sql, "topiarywinner");
			$row = db_fetch_assoc($result);
			$shape = legacy_get_module_setting("treetype","topiary");
			output("`n`QThe Bonsai tree at Jipang, in the shape of a %s, was created by `&%s`^", $shape, $row['name']);
			}
$pumpkin = legacy_get_module_setting("winner","pumpkin");
		if($pumpkin>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$pumpkin'";
			$result = db_query_cached($sql, "pumpkinwinner");
			$row = db_fetch_assoc($result);
			output("`n`QThe Pumpkin on display at Xanterra was created by `&%s`^",$row['name']);
		}
$snowman = legacy_get_module_setting("winner","snowbuild");
		if ($snowman>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$snowman'";
			$result = db_query_cached($sql, "snowmanwinner");
			$row = db_fetch_assoc($result);
			output("`n`QThe Snowman at Aurora Borealis was built by `&%s`^",$row['name']);
		}
$sandcast = legacy_get_module_setting("winner","beach_sandcastle");
		if ($sandcast>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$sandcast'";
			$result = db_query_cached($sql, "beach_sandcastlewinner");
			$row = db_fetch_assoc($result);
			output("`n`QThe Sandcastle at Kujita Beach was built by `&%s`^",$row['name']);
}
///This is for Eastertime only 
		$easteregg= legacy_get_module_setting("winner","eggcontest");
		if ($easteregg>0){
			$sql = "SELECT name FROM ". db_prefix("accounts") .
				" WHERE acctid='$easteregg'";
			$result = db_query_cached($sql, "eastereggwinner");
			$row = db_fetch_assoc($result);
			output("`n`QThe `rEa`vst`1er `&Egg`Q at Illyria was decorated by `&%s`^`n`n",$row['name']);
		}
////end of Eastertime section
				output_notl("`n");
			}
			if ($text!='') {

				output_notl($text,true);
			}
			break;
	}
	return $args;
}

function homepagenotifier_run(){
}

?>