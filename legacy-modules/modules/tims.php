<?php
/*
Tim Hortons Coffee Shop
File Name:        tims.php
Author:        Gordo (Bradinn) - based upon coding from modules by Chris Vorndran (Sichae)
Date:        Feb 27 2005
Version:2.0 

Tim Hortons is a module put together from Player requests, looking for a little
home town flavour in their modules. This version incorporates Tim Hortons popular
Roll Up
The Rim to Win contest. Various fixes in basic code as well as a new navigation
structure.
Thanks to Sichae for his help and suggestions for writing cleaner code.  

*/
require_once("lib/http.php");
require_once("lib/villagenav.php");
function tims_getmoduleinfo(){
        $info = array(
                "name"=>"Tim Hortons",
                "author"=>"Bradinn",
                "version"=>"2.0",
                //Note comments at top of code for credits and version information
                "category"=>"Village",
                "download"=>"http://www.waifsplace.ca/lotgd/mods/tims.zip",
                "vertxtloc"=>"http://www.waifsplace.ca",
                "settings"=>array(
                        "Tim Hortons Module Settings,title",
                                "allow"=>"Amount of visits to Tims allowed per day,int|2",
                                "timsloc"=>"Where does Tim Hortons appear,location|".getsetting("villagename",
LOCATION_FIELDS),
                                "hook"=>"Hook to a single city?,bool|0",
                                "(Select no to have Tim Hortons appear in all cities),note",
                        ),
                        "prefs"=>array(
                        "Tim Hortons Module Preferences,title",
                                "times"=>"How many times has a coffee or doughnuts been bought today,int|0",
                        )
                );
        return $info;
}
function tims_install(){
        module_addhook("village");
        module_addhook("changesetting");
        module_addhook("newday");
        return true;
}
function tims_uninstall(){
        return true;
}
function tims_dohook($hookname,$args){
        global $session;
        $times=legacy_get_module_pref("times");
        switch($hookname){
        case "changesetting":
    if ($args['setting'] == "villagename") {
    if ($args['old'] == legacy_get_module_setting("timsloc")) {
       legacy_set_module_setting("timsloc", $args['new']);
       }
    }
    break;
          case "village":
                        tlschema($args['schemas']['marketnav']);
                        legacy_addnav($args['marketnav']);
                        tlschema();
                        $timsloc = legacy_get_module_setting('timsloc');
                        $hook = legacy_get_module_setting('hook');
                        if
(legacy_get_module_setting('hook')==0||legacy_get_module_setting('timsloc')==$session['user']['location']&&legacy_get_module_setting('hook')==1)
{
                                legacy_addnav("Tim Hortons","runmodule.php?module=tims&op=enter");
        }
        break;
    case "newday":
            if ($times>0){
    output("`n`n`QYou feel the Caffeine of Tim Hortons coffee leave your body...`n");
                $times=legacy_get_module_pref("times");
        legacy_set_module_pref("times",0);
        break;
   }
}
return $args;
}
function tims_run(){
        global $session;
    $times = legacy_get_module_pref("times");
    $allow = legacy_get_module_setting("allow");
    $theygold = $session['user']['gold'];
    $theygems = $session['user']['gems'];
    $dbldblcost = 5*legacy_num($session['user']['level']);
    $blksugcost = 10*legacy_num($session['user']['level']);
        $icecapcost = 20*legacy_num($session['user']['level']);
        $lattecost = 5*legacy_num($session['user']['level']);
        $hafdozcost = 5*legacy_num($session['user']['level']);
        $dozdgncost = 10*legacy_num($session['user']['level']);
        $timbitcost = 20*legacy_num($session['user']['level']);

    $op = httpget("op");
    page_header("Coffee Shoppe");
    
    if($op=="enter" && $times<$allow){
                   output("`4You step through the glass doors of the shop, and immediately the warm intoxicating aromas fill your nose.");
                   output("`4 Warm soothing smell of coffee brewing in the vats, hot and fresh, and the warm baked goodness of doughnuts waft through the air.`n`n");
                output("`7In front of you is a large wooden counter, with large vats sitting over shimmering mystical flames.`n"); 
                output("`7Behind the counter, racks of doughnuts await, frosting glistening in the torchlight.`n`n"); 
                output("`4Behind the counter a number of buxom young elven girls are waiting on customers. You step up to the counter and a lovely young elf approaches.");
                output(" `4Her nametag reads Lynn `\$Sachen`4. She smiles a beaming smile at you.`n`n");
                output("`Q\"How may I help you today?\"`4 She looks positively radiant about the idea of bringing you something from the vast selection.");
                legacy_addnav("Browse Tim Hortons Menu","runmodule.php?module=tims&op=browse");
    }
    if ($op=="browse"){
                output("`4On the wall above the counter sits a large menu.");
                output(" `4You glance up, taking in the vast array of items that await your palate.");
                output(" `4Lynn `\$Sachen`4 watches you, waiting for your decision.");
                output(" `QWhat can I get you today? She asks you\"");
                if ($theygold >= $dbldblcost){
                legacy_addnav("Coffee");
            }else{}
                if ($theygold >= $dbldblcost){
                legacy_addnav(array("C?Extra Large Double Double (`^%s gold`0)",$dbldblcost),"runmodule.php?module=tims&op=dbldbl");
}else{}
                if ($theygold >= $blksugcost){
                legacy_addnav(array("S?Black/triple sugar (`^%s gold`0)",$blksugcost),"runmodule.php?module=tims&op=blksug");
            }else{}
                if ($theygold >= $icecapcost){                
                legacy_addnav(array("L?Ice Cap (`^%s gold`0)",$icecapcost),"runmodule.php?module=tims&op=icecap");
            }else{}
                if ($theygold >= $lattecost){
                legacy_addnav(array("T?Non dairy, Non Fat Latte (`^%s gold`0)",$lattecost),"runmodule.php?module=tims&op=latte");
            }else{}
                if ($theygold >= $halfdozcost){
                legacy_addnav("Donuts");
            }else{}	
                if ($theygold >= $halfdozcost){                            
                legacy_addnav(array("C?1/2 Doz. Donuts (`^%s gold`0)",$hafdozcost),"runmodule.php?module=tims&op=hafdoz");
            }else{}
                if ($theygold >= $dozdgncost){
                legacy_addnav(array("S?1 Dozen Doughnuts (`^%s gold`0)",$dozdgncost),"runmodule.php?module=tims&op=dozdgn");
            }else{}
                if ($theygold >= $timbitcost){
                legacy_addnav(array("L?Family pack of Timbits (`^%s gold`0)",$timbitcost),"runmodule.php?module=tims&op=timbit");
            }else{}
                legacy_addnav("Leave");
                villagenav();
                if ($theygold <= $dbldblcost){
	                output(" `4Lynn`\$Sachen,`4 realizing you don't have enough money, asks you to come back later.");
                legacy_addnav("Leave");
                villagenav();
            }else{}
        }elseif ($times>=$allow){
                output("I'm very sorry, but we must have enough coffee and donuts for everyone to have some.`n");
                output("\"`QPerhaps you should try back tomorrow...`4\"");
                villagenav();
        }
        if ($op=="dbldbl"){
                output("\"`&One Extra Large Double Double. Enjoy!`7\" `n`n");
                output("`n`nYou suck back your Extra Large Double Double with pleasure.");
                output("`7You feel ENERGIZED!`n");
                output("`7You feel like you could face a few `@extra`7 monsters in the `2forest`7!`n`n");
                output("`7You `@gain`7 THREE turns!");
                debuglog("gained turns from drinking a Tim Horton's coffee");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($dbldblcost);
        legacy_addnav("Roll up the rim","runmodule.php?module=tims&op=rollup");
        }
        if ($op=="blksug"){
                output("\"`&One Extra Large Black Coffee with triple sugar, this will keep you awake today! Enjoy!`7\" `n`n");
                output("`n`nYou suck back your Extra Large Black coffee with triple sugar and can feel your heart beating in your chest.");
                output("`7You feel totally buzzed on caffeine!`n");
                output("`7You feel like you could face a few `@extra`7 monsters in the `2forest`7! And with more strength!`n`n");
                output("`7You `@gain`7 FIVE turns, and some hit points!");        
                debuglog("gained bonus from coffee at Tim Hortons");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
                $session['user']['hitpoints']=(legacy_num($session['user']['hitpoints'])*1.15);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($blksugcost);
        legacy_addnav("Roll up the rim","runmodule.php?module=tims&op=rollup");
        }
        if ($op=="icecap"){
                output("\"`&One Tim Horton's Ice Cappucino, the perfect thing for a hot day of monster bashing! Enjoy!`7\" `n`n");
                output("`n`nSo deliciously cold......so wonderfully chocolatty. This is heaven in a glass!!!!");
                output("`7You feel like you could take on the world!`n");
                output("`7You feel so refreshed you could face a few `@extra`7 monsters in the `2forest`7! And with more strength than ever!`n`n");
                output("`7You `@gain`7 FIVE turns, and some hit points!");
                debuglog("gained bonus from coffee at Tim Horton's");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(7);
                $session['user']['hitpoints']=(legacy_num($session['user']['hitpoints'])*2.15);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($icecapcost);
        legacy_addnav("Roll up the rim","runmodule.php?module=tims&op=rollup");
           }
           if ($op=="latte"){
                output("\"`&One Non-Fat, Non-Dairy Latte coming up! I guess you can order whatever you want to.`7\" `n`n");
                output("`n`nYou sip your effeminate european coffee like a sandal wearing, tree-hugging, dope-smoking friend of Jeezus that you must be, ordering a drink like that......You should be ashamed.");
                debuglog("gained no bonus from eating at Tim Horton's");
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($lattecost);
        legacy_addnav("Roll up the rim","runmodule.php?module=tims&op=rollup");
        }
        if ($op=="hafdoz"){
                output("\"`&One Half Dozen Donuts...Enjoy!`7\" `n`n");
                output("`n`nYou nibble your way through your donuts with extreme pleasure.");
                output("`7You feel pleasantly sated`n");
                output("`7You feel like you could face a few `@extra`7 monsters in the `2forest`7!`n`n");
                output("`7You `@gain`7 THREE turns!");
                debuglog("gained bonus from eating at Tim Horton's");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(3);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($hafdozcost);
                $times=legacy_num(legacy_get_module_pref("times"))+1;
        legacy_set_module_pref("times",$times);
        villagenav();
        }
        if ($op=="dozdgn"){
                output("\"`&One dozen assorted donuts! Always fresh at Tim Hortons! Enjoy!`7\"`n`n");
            output("`n`nYou work your way through the fresh donuts with glee.");
                output("`7You are on a complete sugar high!`n");
                output("`7You feel like you could face a few `@extra`7 monsters in the `2forest`7! And with more strength!`n`n");
                output("`7You `@gain`7 FIVE turns, and some hit points!");                                        
                debuglog("gained bonus from eating at Tim Horton's");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
                $session['user']['hitpoints']=(legacy_num($session['user']['hitpoints'])*1.15);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($dozdgncost);
                $times=legacy_num(legacy_get_module_pref("times"))+1;
        legacy_set_module_pref("times",$times);
        villagenav();
        }
        if ($op=="timbit"){
                output("\"`&One Family pack of Tim Horton's Timbits! Enjoy!`7\" `n`n");
                output("`n`nYou don't know how you manage it, but you get them all down. The family pack always looks so small on the shelf, but OOOOHHHH so very good!!!!");
                output("`7You feel imbued with donut goodness!`n");
                output("`7You feel so well fed you could face a few `@extra`7 monsters in the `2forest`7! And with more strength than ever!`n`n");
                output("`7You `@gain`7 FIVE turns, and some hit points!");        
                debuglog("gained bonus from eating at Tim Horton's");
                $session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num(5);
                $session['user']['hitpoints']=(legacy_num($session['user']['hitpoints'])*2.15);
                $session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($timbitcost);
                $times=legacy_num(legacy_get_module_pref("times"))+1;
        legacy_set_module_pref("times",$times);
        villagenav();
        }
        if ($op=="rollup"){
                output("`4Once you finish your coffee, you carefully roll up the cup's rim, looking for those happy little words that tell you......`n`n");
                debuglog("rolled up the rim to win");
        $rollup=(e_rand(1,10));
            if ($rollup>=5){
                output("`&\"You are a WINNER!!!!!!!!!!!!!!!`7\" `n`n");
                output(" `4Congratulations, you are a winner in Tim Horton's \"Roll Up The Rim To Win\" Contest!");
                output(" `4You receive warm smiles from the counter girls.");
                debuglog("gained coffee buff from drinking Tim Hortons coffee");
        $times=legacy_num(legacy_get_module_pref("times"))+1;
        legacy_set_module_pref("times",$times);
        villagenav();        
                        apply_buff('Tims',
                                array(
                                        "name"=>"`^Tim Hortons coffee",
                                        "rounds"=>20,
                                        "wearoff"=>"The caffeine slowly disappates in your blood...",
                                        "atkmod"=>.8,
                                        "defmod"=>1.6,
                                        "roundmsg"=>"`^You can feel the caffeine from the coffee in your blood and it empowers you!",
                                                                        )
                                                );
    }elseif ($rollup<5){
                output("`&\"Sorry, you are not a winner. Better luck next time`7\" `n`n");
                debuglog("was not a winner in Roll up the rim to win");
        $times=legacy_num(legacy_get_module_pref("times"))+1;
        legacy_set_module_pref("times",$times);
        villagenav();
}
}
page_footer();
}
?>   