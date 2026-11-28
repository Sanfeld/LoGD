<?php
function robbank_getmoduleinfo(){
	$info = array(
		"name"=>"Rob the Bank",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a>",
		"version"=>"20050909",
		"category"=>"Bank",
		"download"=>"http://dragonprime.net/users/sixf00t4/robbank.zip",
		"description"=>"Lets people rob the bank - recommended with jail module.",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
		"settings"=>array(
			"Bank robbing Settings,title",
				"robchance"=>"Chance out of 100 they will have the option to rob bank,in|25",
				"maxrobs"=>"How many times a day can they rob the bank? (0 for infinite),int|1",
                "mindk"=>"Minimum DK to be robbed?,int|0",
				"minlevel"=>"Minimum level to be robbed?,int|3",
				"mingold"=>"minimum gold in victims account to be robbed?,int|50",
				"robpercent"=>"Max percent of gold to take from each player robbed?,int|10",
				"maxgoldrobbed"=>"Max gold a player can lose?,int|10000",

			"bank guard settings,title",
				"runactive"=>"Can they run away from guard?,bool|1",				
				"runchance"=>"Chance out of 100 they'll be able to run?,int|10",
				"guardname"=>"Guard name,text|Old man McGee",
				"guardweapon"=>"Guard weapon,text|wrinkly old fists",
				"guardatk"=>"Multiplier of player's attack for guard attack,floatrange,.5,5,.1|1",
				"guarddef"=>"Multiplier of player's defense for guard def,floatrange,.5,5,.1|1",
				"guardhp"=>"Multiplier of player's maxHP for guard hp,floatrange,.5,5,.1|2",
   				"xploss"=>"XP loss per level on defeat,int|100",
            
            "Other module settings,title",
   				"tojail"=>"Guard sends player to jail instead of underworld?,bool|1",
				"robevil"=>"How much evil added if bank robbed?,int|20",                 
				"bounty"=>"How much bounty per level added?,int|1000",                 
		),
		"prefs"=>array(
			"Rob Bank Preferences,title",
				"robbedbank"=>"Attempts to rob bank today?,int|0",
				"mailonrob"=>"Receive mail when bank is robbed?,bool|1",
                ),
	);
	return $info;
}
function robbank_install(){
	module_addhook("newday");
	module_addhook("footer-bank");
	return true;
	}
function robbank_uninstall(){
	return true;
}
function robbank_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "newday":
			legacy_set_module_pref("robbedbank",0,"robbank");
		break;
		
		case "footer-bank":
		$maxrobs=legacy_get_module_setting("maxrobs","robbank");
		$robbedbank=legacy_get_module_pref("robbedbank","robbank");
		$robchance=legacy_get_module_setting("robchance","robbank");
		if( ($maxrobs==0) || ($maxrobs > $robbedbank) ){
			if ( (e_rand(1,100)) <= $robchance ){
				legacy_addnav("`$ Rob the bank`0","runmodule.php?module=robbank");
			}
        }
		break;	
	}
	return $args;
}
function robbank_run(){
	global $session;
	$op = httpget('op'); 
    page_header("Rob the Bank");
	
if ($op == "") {
            output("Bags upon bags of shiny gold lay on the floor.  Doing some quick calculations, you think you can at least make out with one of them.  You just have to make it past the guard.");
			legacy_addnav("Go for it","runmodule.php?module=robbank&op=rob");
			legacy_addnav("Not today","bank.php");
}
        
if ($op == "rob") {
			output("You wait for the guard to turn his back and snatch a bag of gold!  Now you just gotta figure a way out of the bank!");
            legacy_set_module_pref("wantedlevel",+1,"jail");
			legacy_addnav("Fight the guard","runmodule.php?module=robbank&op=fightguard");
			if ((legacy_get_module_setting("runactive"))>0){
				legacy_addnav("Run for it","runmodule.php?module=robbank&op=run");
			}
}
	
if ($op == "run") {
			if (e_rand(1,100)<=(legacy_get_module_setting("runchance"))){
				output("`#That was almost too easy!`0  You easily ran past the guard and everyone in the bank without even a scratch!  After you get to a safe place, you count your newly acquired fundage.");
			legacy_addnav("Count it already!","runmodule.php?module=robbank&op=count");
			}else{
				output("You tried to run, but the guard is ready for you.  There's only one way you're getting that gold, and that's through him!`n");
				legacy_addnav("Fight the guard!","runmodule.php?module=robbank&op=fightguard");
			}	
}
		
if ($op == "count") {

	require_once("lib/systemmail.php");
            
    $mindk=legacy_get_module_setting("mindk");
	$minlvl=legacy_get_module_setting("minlevel");
    $playername=$session['user']['name'];
	$mingold=legacy_get_module_setting("mingold");
    $robpercent=legacy_get_module_setting("robpercent");                 
	$mailonrob=legacy_get_module_setting("mailonrob");
	$maxgoldrobbed=legacy_get_module_setting("maxgoldrobbed");
    $accntid=$session['user']['acctid'];	
	$xploss=legacy_get_module_setting("xploss");	
	
            $sql = "SELECT acctid,goldinbank FROM " . db_prefix("accounts") . " where goldinbank>$mingold and dragonkills>$mindk and level>$minlvl and acctid!=$accntid";
            $result = db_query($sql);
            for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
                $victim=$row['acctid'];
                $robper=((e_rand(0,$robpercent))*(0.01));  
               	$takengold=round(($row['goldinbank'])*($robper));
				if ($takengold > $maxgoldrobbed) $takengold = $maxgoldrobbed;
				$totalgold=legacy_num($takengold)+legacy_num($totalgold);
                $sql2 = "UPDATE " . db_prefix("accounts") . "  SET goldinbank=goldinbank-$takengold WHERE acctid = $victim";
				db_query($sql2);
                $mailmessage = "`^$playername robbed the bank and has taken $takengold of your gold.";
                systemmail($victim,"`2The bank was robbed!",$mailmessage);
            }
            legacy_addnews("`%$playername`5 robbed the bank and got away with $totalgold gold!");
            $session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($totalgold);
			legacy_set_module_pref("robbedbank",+1,"robbank");
            if (is_module_active('dag')){
				$bounty=(legacy_get_module_setting("bounty"))*($session['user']['level']);
                $setdate = time();
                $sql = "INSERT INTO ". db_prefix("bounty") . " (amount, target, setter, setdate) VALUES ($bounty,$accntid,0,'".date("Y-m-d H:i:s",$setdate)."')";
                db_query($sql);
			}
            if (is_module_active('alignment')){
				$robevil=legacy_get_module_setting("robevil");
                legacy_set_module_pref('alignment',legacy_num(legacy_get_module_pref('alignment','alignment')) - legacy_num($robevil),'alignment');
			}               
            output("You did quite well for yourself!  You collected $totalgold gold from robbing the bank.  Account holders are now aware it was you though, and they may seek revenge!");
            legacy_addnav("Back to the village","village.php");          
}
                
if ($op == "fightguard") {
            $guardatk = legacy_get_module_setting("guardatk");
            $guarddef = legacy_get_module_setting("guarddef");
            $guardhp = legacy_get_module_setting("guardhp");  
            $guardname = legacy_get_module_setting("guardname");        
            $guardweapon = legacy_get_module_setting("guardweapon");        
 
            $badguy = array(
				"creaturename"=>$guardname,
				"creatureweapon"=>$guardweapon,
				"creaturelevel"=>15,
				"creatureattack"=>round(legacy_num($session['user']['attack'])*legacy_num($guardatk)),
				"creaturedefense"=>round(legacy_num($session['user']['defense'])*legacy_num($guarddef)),
				"creaturehealth"=>round(legacy_num($session['user']['maxhitpoints'])*legacy_num($guardhp)), 
				"diddamage"=>0,
            );
			$session['user']['badguy'] = createstring($badguy);
			$op = "fight";
}
if ($op == "fight"){
			$battle = true;
 }           
if ($battle){

    $playername=$session['user']['name'];
	
		include("battle.php");
		$session['user']['specialinc'] = "module:robbank";
			if ($victory){
            output("The guard is slain!  Quick, run away before anyone else is able to catch you!");
            legacy_addnav("Run and hide!","runmodule.php?module=robbank&op=count");
			$session['user']['specialinc']="";            
            }elseif($defeat){
				if(legacy_get_module_setting("tojail","robbank")){
					output("%s grabs the stolen bag of gold before delivering you straight to jail.",$guardname);
					legacy_addnews("$playername was caught and sent to jail for trying to rob the bank!");
					legacy_addnav("To your cell","runmodule.php?module=jail");
                                        $session['user']['hitpoints'] = 1;
					$session['user']['specialinc']="";
					legacy_set_module_pref("injail",1,"jail");
				}else{
					output("%s grabs the stolen bag of gold before delivering the final blow to relinquish you of the burden of life.",$guardname);
					$session['user']['experience']= legacy_num($session['user']['experience']) - legacy_num($xploss);
					$session['user']['alive'] = false;
					$session['user']['hitpoints'] = 0;
					legacy_addnews("$playername was caught and killed when trying to rob the bank!");
					legacy_addnav("To the shades","shades.php");
					$session['user']['specialinc']="";
				}
			}else{
            require_once("lib/fightnav.php");
            fightnav((bool)legacy_get_module_setting("allowspecial"),false,"runmodule.php?module=robbank");
			}
        }    

	page_footer();
}
?>
