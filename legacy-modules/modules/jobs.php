<?php
//dkmin added
function jobs_getmoduleinfo(){
	$info = array(
		"name"=>"Jobs Plus",
		"version"=>"5.12",
		"author"=>"Lonny Luberts and Hex, Plus by DaveS",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1137",
		"category"=>"Village",
		"settings"=>array(
			"Jobs Module Settings,title",
			"dkmin"=>"Minimum dks needed to play this module?,int|0",
			"requireapp"=>"Require application approval by staff before receiving a job?,bool|1",
			"woodapprove"=>"Require Custom furniture names to be approved by Staff?,bool|1",
			"industrialpark"=>"Make everything appear in one Industrial park?,bool|1",
			"indusloc"=>"Where is the Industrial Park located?,location|".getsetting("villagename", LOCATION_FIELDS),
			"If the Industrial Park is not utilized you need to pick each location below,note",
			"farmloc"=>"Where does the Farm appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"millloc"=>"Where does the Mill appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"textileloc"=>"Where does the Textile Mill appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"breweryloc"=>"Where does the Brewery appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"foundryloc"=>"Where does the Foundry appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"woodloc"=>"Where does the Wood Shop appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"jobserviceloc"=>"Where does the Job Services appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"marketloc"=>"Where does the Market appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"woodloc"=>"Where does the Wood Shop appear:,location|".getsetting("villagename", LOCATION_FIELDS),
			"farm"=>"Unused Farm shifts:,int|0",
			"mill"=>"Unused Mill shifts:,int|0",
			"textile"=>"Unused Textile Mill shifts:,int|0",
			"brewery"=>"Unused Brewery shifts:,int|0",
			"foundry"=>"Unused Foundry shifts:,int|0",
			"pp"=>"Entries per page in HoF:,int|40",
			"Vacation/Firing,title",
			"fire"=>"How should firing be based?,enum,0,Real Time Missed,1,Not Working X Gamedays|,0",
			"Gamedays are defined as days that the player has logged on and not gone to work,note",
			"xdays"=>"How many missed gamedays before getting fired?,int|5",
			"vacation"=>"Allow players to request vacation time?,bool|1",
			"Note: Vacations are applied  for  at Job Services. Managers CANNOT get vacation.,note",
			"Pay Scale,title",
			"farmpay1"=>"Pay for first day of work at Farm:,int|50",
			"millpay1"=>"Pay for first day of work at Mill:,int|80",
			"textpay1"=>"Pay for first day of work at Textile Mill:,int|110",
			"brewpay1"=>"Pay for first day of work at Brewery:,int|150",
			"founpay1"=>"Pay for first day of work at Foundry:,int|170",
			"woodpay1"=>"Pay for first day of work at Wood Shop:,int|190",
			"farmincpay"=>"Percentage pay increase for each ff worked at the Farm:,int|30",
			"millincpay"=>"Percentage pay increase for each ff worked at the Mill:,int|26",
			"textincpay"=>"Percentage pay increase for each ff worked at the Textile Mill:,int|22",
			"brewincpay"=>"Percentage pay increase for each ff worked at the Brewery:,int|18",
			"founincpay"=>"Percentage pay increase for each ff worked at the Foundry:,int|14",
			"woodincpay"=>"Percentage pay increase for each ff worked at the Wood Shop:,int|10",
			"mfarmpay"=>"Additional pay per turn for working as the manager at the Farm:,int|25",
			"mmillpay"=>"Additional pay per turn for working as the manager at the Mill:,int|40",
			"mtextpay"=>"Additional pay per turn for working as the manager at the Textile:,int|60",
			"mbrewpay"=>"Additional pay per turn for working as the manager at the Brewery:,int|75",
			"mfounpay"=>"Additional pay per turn for working as the manager at the Foundry:,int|95",
			"mwoodpay"=>"Additional pay per turn for working as the manager at the Wood Shop:,int|110",
			"Inventory,title",
			"milk"=>"Milk Quantity:,int|0",
			"egg"=>"Egg Quantity:,int|0",
			"pork"=>"Pork Quantity:,int|0",
			"beef"=>"Beef Quantity:,int|0",
			"chicken"=>"Chicken Quantity:,int|0",
			"bread"=>"Bread Quantity:,int|0",
			"cloth"=>"Cloth Quantity:,int|0",
			"leather"=>"Leather Quantity:,int|0",
			"ale"=>"Ale Quantity:,int|0",
			"breastplate"=>"Breastplate Quantity:,int|0",
			"longsword"=>"LongSword Quantity:,int|0",
			"chainmail"=>"Chainmail Quantity:,int|0",
			"duallongsword"=>"Dual Longsword Quantity:,int|0",
			"fullarmor"=>"Full Armor Quantity:,int|0",
			"duallongsworddaggers"=>"Dual Longsword with daggers Quantity:,int|0",
			"Custom Furniture Production,title",
			"cust1"=>"How many turns does it take to make the 1st custom chair?,int|10",
			"cwood1"=>"How much wood does it take to make the 1st custom chair?,int|1",
			"cstone1"=>"How much stone does it take to make the 1st custom chair?,int|0",
			"cust2"=>"How many turns does it take to make the 2nd custom chair?,int|13",
			"cwood2"=>"How much wood does it take to make the 2nd custom chair?,int|1",
			"cstone2"=>"How much stone does it take to make the 2nd custom chair?,int|0",
			"cust3"=>"How many turns does it take to make the 1st custom table?,int|15",
			"cwood3"=>"How much wood does it take to make the 1st custom table?,int|1",
			"cstone3"=>"How much stone does it take to make the 1st custom table?,int|1",
			"cust4"=>"How many turns does it take to make the 2nd custom table?,int|18",
			"cwood4"=>"How much wood does it take to make the 2nd custom table?,int|1",
			"cstone4"=>"How much stone does it take to make the 2nd custom table?,int|1",
			"cust5"=>"How many turns does it take to make the 1st custom bed?,int|20",
			"cwood5"=>"How much wood does it take to make the 1st custom bed?,int|2",
			"cstone5"=>"How much stone does it take to make the 1st custom bed?,int|1",
			"cust6"=>"How many turns does it take to make the 2nd custom bed?,int|25",
			"cwood6"=>"How much wood does it take to make the 2nd custom bed?,int|2",
			"cstone6"=>"How much stone does it take to make the 2nd custom bed?,int|1",
			"Custom Furniture Payment,title",
			"cgold1"=>"How much bonus gold for completing Custom Chair 1?,int|275",
			"cgems1"=>"How many bonus gems for completing Custom Chair 1?,int|0",
			"cgold2"=>"How much bonus gold for completing Custom Chair 2?,int|425",
			"cgems2"=>"How many bonus gems for completing Custom Chair 2?,int|1",
			"cgold3"=>"How much bonus gold for completing Custom Table 1?,int|350",
			"cgems3"=>"How many bonus gems for completing Custom Table 1?,int|1",
			"cgold4"=>"How much bonus gold for completing Custom Table 2?,int|425",
			"cgems4"=>"How many bonus gems for completing Custom Table 2?,int|2",
			"cgold5"=>"How much bonus gold for completing Custom Bed 1?,int|400",
			"cgems5"=>"How many bonus gems for completing Custom Bed 1?,int|2",
			"cgold6"=>"How much bonus gold for completing Custom Bed 2?,int|475",
			"cgems6"=>"How many bonus gems for completing Custom Bed 2?,int|3",
		),
		"prefs"=>array(
			"Jobs Module User Preferences,title",
			"user_stat"=>" Would you like a YoM informing you when a worker at your shop does something wrong?,bool|1",
			"user_furnyomsell"=>"Would you like a YoM when Your Custom Furniture is purchased?,bool|1",
			"super"=>"Allow player to process Job Applications/Furniture Names if superuser?,bool|0",
			"email"=>"Receive YoM when a Job Application/Furniture Name is pending?,bool|0",
			"Allprefs,title",
			"allprefs"=>"Preferences for Jobs,textarea|",
		),
		"requires"=>array(
			"furniture" => "Furniture Store by DaveS",
		),
	);
	return $info;
}

function jobs_install(){
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("village");
	module_addhook("superuser");
	module_addhook("footer-hof");
	return true;
}

function jobs_uninstall(){
	return true;
}

function jobs_dohook($hookname,$args){
	global $session;
	require("modules/jobs/dohook/$hookname.php");
	return $args;
}

function jobs_run(){
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$place = httpget('place');
	$shifts = $_POST['shifts'];
	$C1 = $_POST['C1'];
	$C2 = $_POST['C2'];
	$C3 = $_POST['C3'];
	$C4 = $_POST['C4'];
	$T1 = $_POST['T1'];
	if ($place == "industrialpark") include("modules/jobs/jobsindustrialpark.php");
	if ($place == "farm") include("modules/jobs/jobsfarm.php");	
	if ($place == "mill") include("modules/jobs/jobsmill.php");
	if ($place == "textile") include("modules/jobs/jobstextile.php");
	if ($place == "brewery") include("modules/jobs/jobsbrewery.php");
	if ($place == "foundry") include("modules/jobs/jobsfoundry.php");
	if ($place == "wood") include("modules/jobs/jobswood.php");
	if ($place == "jobservice") include("modules/jobs/jobsjobservice.php");
	if ($place == "market") include("modules/jobs/jobsmarket.php");
	if ($place == "super") include("modules/jobs/jobssuper.php");
	if ($place == "supername") include("modules/jobs/jobssupername.php");
}
?>