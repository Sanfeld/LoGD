<?php
// translator ready
// addnews ready

/* Gypsy Race */
/* ver 1.1 */
/* Based on code for Gypsy city by Zeus and Owlmoons
/* Edited by Lightbringer for http://lotgd.xen23.net */
/* concept by Lightbringer */

function racegypsy_getmoduleinfo(){
        $info = array(
                "name"=>"Race - Gypsy",
                "version"=>"1.1",
                "author"=>"Lightbringer based on Lord Zeus & Owlmoons gypsy race edited by killinmachine",
                "category"=>"Races",
                "download"=>"Contact an Admin",
                "requires"=>array(
      "racepirate"=>"Race - Pirate",
   ),
                "settings"=>array(
                        "Gypsy Race Settings,title",
                        "minedeathchance"=>"Percent chance for Gypsy to die in the mine,range,0,100,1|90",
                        "gemchance"=>"Percent chance for Gypsy to find a gem on battle victory,range,0,100,1|1",
                        "gemmessage"=>"Message to display when finding a gem|`&You notice a `%gem`&!",
                        "mindk"=>"How many DKs do you need before the race is available?,int|50",
                ),
        );
        return $info;
}

function racegypsy_install(){
        // The Gypsies share the city with pirates, so..
        if (!is_module_installed("racepirate")) {
                output("The Gypsies only choose to live with Pirates.   You must install that race module.");
                return false;
        }

        module_addhook("chooserace");
        module_addhook("setrace");
        module_addhook("newday");
        module_addhook("raceminedeath");
        module_addhook("battle-victory");
        module_addhook("creatureencounter");
        module_addhook("pvpadjust");
        return true;
}

function racegypsy_uninstall(){
        global $session;
        // Force anyone who was a Gypsy to rechoose race
        $sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Gypsy'";
        db_query($sql);
        if ($session['user']['race'] == 'Gypsy')
                $session['user']['race'] = RACE_UNKNOWN;
        return true;
}

function racegypsy_dohook($hookname,$args){
        //yeah, the $resline thing is a hack.  Sorry, not sure of a better way
        //to handle this.
        // It could be passed as a hook arg?
        /*That is the original comment by the original author..If it is possible otherwise,
        let me know and I will adjust accordingly */
        global $session,$resline;
        $sex=$session['user']['sex'];
        if (is_module_active("racepirate")) {
                $city = legacy_get_module_setting("villagename", "racepirate");
        } else {
                $city = getsetting("villagename", LOCATION_FIELDS);
        }
        $race = "Gypsy";
        switch($hookname){
        case "pvpadjust":
                if ($args['race'] == $race) {
                        $args['creaturedefense']= legacy_num($args['creaturedefense']) + legacy_num((4+floor(legacy_num($args['creaturelevel'])/4)));
                        $args['creaturehealth']= legacy_num($args['creaturehealth']) - legacy_num( round(legacy_num($args['creaturehealth'])*.30, 0));
                }
                break;
               
        case "raceminedeath":
                if ($session['user']['race'] == $race) {
                        $args['chance'] = legacy_get_module_setting("minedeathchance");
                        $args['racesave'] = "Lucky for you, your gypsy skills save you from a horrible demise.`n";
                        $args['schema']="module-racegypsy";
                }
                break;
        case "chooserace":
                if ($session['user']['dragonkills'] < legacy_get_module_setting("mindk"))
                        break;
                if ($sex) {
                output("<a href='newday.php?setrace=Gypsy$resline'>In the city of Harlingen there live the Gypsies, a special people, with unique talents unheard of they live in tent like structures.`n`n",$city, true);
                legacy_addnav("`4Gypsy`0","newday.php?setrace=$race$resline");
                legacy_addnav("","newday.php?setrace=$race$resline");
                break;
                } else break;
        case "setrace":
                if ($session['user']['race']==$race){ // it helps if you capitalize correctly
                        output("`^As a Gypsy, you love to travel and rarely stay anywhere too very long. You love to dance and love the bards and have a keen insight into music and the arts. You are also very good at foretelling events as you know that history not learned is history repeated.  You are a natural healer and are wise to the animals and plants.  Because of this you are in good health and know medicianl majicks and secrets!`n");
                        output("You gain extra defense!`n");
                        output("You have a need for glittering gems and gold.`n");
                        output("You might gain extra golds and gems from forest fights!");
                        if (is_module_active("cities")) {
                                if ($session['user']['dragonkills']==0 &&
                                                $session['user']['age']==0){
                                        //new serf, set them to wandering around this city.
                                        legacy_set_module_setting("newest-$city",
                                                        $session['user']['acctid'],"cities");
                                }
                                legacy_set_module_pref("homecity",$city,"cities");
                                $session['user']['location']=$city;
                        }
                }
                break;
        case "battle-victory":
                if ($session['user']['race'] != $race) break;
                if ($args['type'] != "forest") break;
                if ($session['user']['level'] < 10 &&
                                e_rand(1,100) <= legacy_get_module_setting("gemchance"))
                                {
                        output(legacy_get_module_setting("gemmessage")."`n`0");
                        $session['user']['gems']++;
                        debuglog("found a gem when slaying a monster, for being a Gypsy.");
                }
                break;

        case "creatureencounter":
                if ($session['user']['race']==$race){
                        //get those folks who haven't manually chosen a race
                        racegypsy_checkcity();
            
                }
                break;
        case "newday":
                if ($session['user']['race']==$race){
                        racegypsy_checkcity();
                        apply_buff("racialbenefit",array(
                                "name"=>"`@Gypsy Healing`0",
                                "defmod"=>"(<defense>?(1+((4+floor(<level>/4))/<defense>)):0)",
                                "badguydmgmod"=>1.15,
                                "allowinpvp"=>1,
                                "rounds"=>-1,
                                "schema"=>"module-racegypsy",
                                )
                        );
                }
                break;
        }

        return $args;
}

function racegypsy_checkcity(){
        global $session;
        $race="Gypsy";
        if (is_module_active("racepirate")) {
                $city = legacy_get_module_setting("villagename", "racepirate");
        } else {
                $city = getsetting("villagename", LOCATION_FIELDS);
        }

        if ($session['user']['race']==$race && is_module_active("cities")){
                //if they're this race and their home city isn't right, set it up.
                if (legacy_get_module_pref("homecity","cities")!=$city){ //home city is wrong
                        legacy_set_module_pref("homecity",$city,"cities");
                }
        }
        return true;
}

function racegypsy_run(){
}
?>

