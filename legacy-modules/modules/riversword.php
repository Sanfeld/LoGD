<?php
//1.1 Fixed attack adjustment, specialinc reset upon return to forest (thank you Kalisiin)
//1.2 Changed so that chances of good outcome decreases as player's number of DK's increases (idea and coding by Kalisiin)
function riversword_getmoduleinfo(){
	$info = array(
	"name"=>"River Sword",
	"author"=>"`4Kara Abbott",
	"version"=>"1.2",
	"category"=>"Forest Specials",
	"description"=>"Find a Sword in the River after DK",
	"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1389",
	"settings"=>array(
	"RiverSword Settings,title",
	"minimum"=>"Minimum dragonkills to find a sword?,int|1",
	"maximumdk"=>"Maximum dragonkills to find sword?,int|99", 
	"Dragons killed today effects the chance of this event occuring,note",
	"today"=>"Number of dragons killed today,viewonly",
	"chance"=>"chance of this special happening,range,0,100|25",
	"maximum"=>"Maximum Level able to find a sword?,int|7",
	"The amount entered will adjust their current weapon up or down by this amount ie current weapon value 15 adjust 3 will make the River Sword 12 or 18 randomly,note",
	"value"=>"Adjust current weapon by?,int|3",
	),
	"prefs"=>array(
	"RiverSword Preferences,title",
	"seen"=>"Seen this special today?,bool|",
	),
	);
	return $info;
}
function riversword_chance(){
	global $session;
        $u=&$session['user'];
	$chance = legacy_get_module_setting("chance","riversword");
	if (legacy_get_module_pref('seen','riversword',$session['user']['acctid'])==1) return 0;
	if (legacy_get_module_setting('maximum','riversword')<$u['level']) return 0;
	if (legacy_get_module_setting('minimum','riversword')>$u['dragonkills']) return 0;
	if (legacy_get_module_setting('maximumdk','riversword')<$u['dragonkills']) return 0;	
	if (legacy_get_module_setting('today','riversword')==0) return 0;
	if ($u['weapon']== legacy_get_module_setting('weap','penguin')) return 0;
  else return $chance;
}
function riversword_install(){
	module_addeventhook("forest","require_once(\"modules/riversword.php\"); return riversword_chance();");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("dragonkilltext");
	return true;
}
function riversword_uninstall(){
	return true;
}
function riversword_dohook($hookname,$args){
	switch ($hookname){
		case "newday":
			legacy_clear_module_pref("seen");
		break;
		case "newday-runonce":
			$sql = "UPDATE ".db_prefix("module_settings")." SET value=0 WHERE modulename = 'riversword' AND setting='today'";
			$res = db_query($sql);
		break;
		case "dragonkilltext":
			legacy_set_module_setting("today",(legacy_num(legacy_get_module_setting("today","riversword"))+1),"riversword");
	}
	return $args;
}
function riversword_runevent(){
	global $session;
	$op=httpget('op');
	page_header("The River");
	$session['user']['specialinc']="module:riversword";
	if ($op=="" || $op=="search"){
		output("Wandering past the river looking for some dangerous creature to kill, something glints beneath its surface.  Stopping to take a closer look you peer into the riverbed.");
		output_notl("`n`n");
		output("It looks like a sword!!");
		output_notl("`n`n");
		output("It's a long way down though, maybe, just maybe, if you use your current weapon, it should reach and you can drag this one to shore.  Then you'll have TWO weapons to pick from.");
		legacy_addnav("Try to Reach the Weapon","runmodule.php?module=riversword&op=reach");
		legacy_addnav("Forget It","runmodule.php?module=riversword&op=forget");
	}
	page_footer();
}
function riversword_run(){
	global $session;
	$op=httpget('op');
	$u=&$session['user'];
	$adjust=legacy_get_module_setting("value");
	$rotten = legacy_num(legacy_get_module_setting('maximumdk','riversword'))-legacy_num($u['dragonkills']) +3;
	page_header("The River");
	if ($op=="forget"){
		output("You decide it's not worth risking your perfectly good weapon, and continue on.");
	}elseif($op=="reach"){
		output("Drawing your sword you lean over and ever so carefully try to reach the sword you can see below the surface.");
		$outcome = e_rand(1,$rotten);
		if($outcome == 1){
			output("Suddenly you sneeze and drop your weapon.  Watching it hit the bottom you know there's no way you can reach it now, you can't swim.");
			output_notl("`n`n");
			output("You kick a nearby rock which brings tears to your eyes and a shattering pain through your foot.  Maybe you broke something");
			$hp=legacy_num($u['hitpoints'])*0.5;
			$u['hitpoints']= legacy_num($u['hitpoints']) - legacy_num($hp);
			$u['weapon']="fists";
			$u['attack']= legacy_num($u['attack']) - legacy_num($u['weapondmg']);
			$u['weapondmg']=0;
			$u['weaponvalue']=0;
			legacy_addnews("%s `2was too greedy for their own good in the forest",$u['name']);
	}elseif($outcome!=1){
			output("Slowly you drag the new sword closer to the edge of the river, it's within reach....");
			output_notl("`n`n");
			output("Placing your current weapon carefully beside you, you reach down and grab the sword.  Ecstatically you jump and dance around having secured this new prize, when in the excitement, you accidentally kick your current weapon.");
			output_notl("`n`n");
			output("With a look of horror, you watch your (now old) weapon slide beneath the surface, falling to your belly, you frantically grasp at it.  Only to find your hand being slapped ferociously by a water sprite.  Apparently you just stole their treasure and they're not happy with you.");
			output_notl("`n`n");
			output("You console yourself with having a new weapon anyway and decide to take a look at it.  It appears to be alright, a little rusty in places, but you're sure you can fix that");
			output_notl("`n`n");
			output("Pulling out your whetstone, you start to work on the blade.");
			$rand=e_rand(1,2);
			if ($rand==1){
				output("  Unfortunately some parts of the blade are a little too rusty and a piece chips off");
				$u['attack']= legacy_num($u['attack']) - legacy_num($adjust);
				if ($u['attack']<0){
				    $u['attack']=0;
				}
				$u['weapon']="Rusty River Sword";
				$u['weapondmg']= legacy_num($u['weapondmg']) - legacy_num($adjust);
				if ($u['weapondmg']<0){
					$u['weapondmg']=0;
				}
			}else{
				output(" You manage to clean the blade up and its a pretty good weapon.  Better than your other one");
				$u['weapon']="River Sword";
				$u['weapondmg']= legacy_num($u['weapondmg']) + legacy_num($adjust);
				$u['attack']= legacy_num($u['attack']) + legacy_num($adjust);
			}
			output("Hefting your new Sword you head back to the forest");
			legacy_addnews("%s `2has found a new sword in the forest",$u['name']);
			legacy_set_module_setting("today",legacy_num(legacy_get_module_setting("today","riversword"))-1,"riversword");
		}
	}
	legacy_addnav("Return to the Forest","forest.php");
	legacy_set_module_pref("seen",1);
	$u['specialinc']="";
	page_footer();
}
?>