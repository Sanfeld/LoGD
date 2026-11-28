<?php
/*
Details:
 * This allows users to buy death door potions, to exit the underworld
History Log:
 * Version 1.0
  o Seems Stable
 * Version 1.1:
  o Didn't show the cost correctly
 * Version 1.2:
  o Now uses the 'potionshop' module
 * Version 1.3:
  o Debugged and Restrictions added by DaveS
 * Version 1.31:
  o More Debugging and Modifications
 * Version 1.32:
  o More Debugging
*/

function deathdoorpotion_getmoduleinfo(){
	$info = array(
		"name"=>"Death Door Potions",
		"version"=>"1.32",
		"author"=>"`@CortalUX, DaveS Modifications",
		"category"=>"Potions",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=345",
		"settings"=>array(
			"Death Door Potions - Settings,title",
			"cleardk"=>"Clear Death's Door Potions with each DK?,bool|1",
			"mindk"=>"Minimum DKs needed before purchasing a Death's Door Potion?,int|0",
			"expire"=>"Have the Death's Door Potion expire at the system newday?,bool|1",
			"limithold"=>"How many Death's Door Potions can a player hold at one time?,int|2",
			"limituse"=>"How many Death's Door potions can a player use per system newday?,int|1",
			"limitusedk"=>"How many Death's Door potions can a player use per dk?,int|3",
			"Note: Players may complain if the potions expire but they can hold x number of potions and they can only use y per day!,note", 
			"pCost"=>"Cost of Death Door potions?,int|1000",
		),
		"prefs"=>array(
			"Potions - Preferences,title",
			"detPot"=>"How many Death Door Potions does the player have?,int|0",
			"usedtoday"=>"How many times have they Used the Death Door Potion today?,int|0",
			"useddk"=>"How many times have they used the Death Door Potion this dk?,int|0",
			"favor"=>"Favor before using potion:,int|0",
		),
		"requires"=>array(
			"potionshop"=>"1.0|`@CortalUX, http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=341",
		),
	);
	return $info;
}

function deathdoorpotion_install(){
	if (!is_module_active('deathdoorpotion')) {
		output("`n`Q`b`cInstalling Death Door Potions Module.`c`b`n");
	}else{
		output("`n`Q`b`cUpdating Death Door Potions Module.`c`b`n");
	}
	module_addhook("newday-runonce");
	module_addhook("backpack");
	module_addhook("charstats");
	module_addhook("potionshop-list");
	module_addhook("newday");
	module_addhook("dragonkill");
	return true;
}

function deathdoorpotion_uninstall(){
	output("`n`Q`b`cUninstalling Death Door Potions Module.`c`b`n");
	return true;
}

function deathdoorpotion_dohook($hookname,$args){
	global $session,$SCRIPT_NAME;
	switch($hookname){
		case "dragonkill":
			legacy_set_module_pref("useddk",0);
			legacy_set_module_pref("usedtoday",0);
			if (legacy_get_module_setting("cleardk")==1) legacy_set_module_pref("detPot",0);
		break;
		case "backpack":
			if (legacy_get_module_pref('check_show','potionshop') && legacy_get_module_pref('detPot')>0) {
				output("`n`^You have `@%s`^ Death Door Potions...`n",legacy_get_module_pref('detPot'));
			}
		break;
		case "charstats":
			$potion="";
			if (legacy_get_module_pref('detPot')>0) {
				$op = httpget('op');
				$x = legacy_get_module_pref('detPot');
				$y = 0;
				while ($x>0) {
					$x--;
					$y++;
					if ($session['user']['alive']==true || $op=="search" || $op=="fight" || $op=="run" || legacy_get_module_pref("usedtoday")>=legacy_get_module_setting("limituse") || legacy_get_module_pref("useddk")>=legacy_get_module_setting("limitusedk")) {
						if (legacy_get_module_pref("usedtoday")>=legacy_get_module_setting("limituse")) $c = legacy_translate_inline("Death Door Potion use Exceeded for Today");
						elseif (legacy_get_module_pref("useddk")>=legacy_get_module_setting("limitusedk")) $c = legacy_translate_inline("Death Door Potion use Exceeded for this DK");
						else $c = legacy_translate_inline("Death Door Potions cannot be used here");
						$potion .="<style='cursor: help;display:compact;' onMouseover=\"ddrivetip('$c', 'ffdf7b')\"; onMouseout=\"hideddrivetip()\">";
						$potion .="<img src=\"./modules/potionimages/deathpotionclear.gif\" title=\"$c\" alt=\"$c\" style=\"width: 14px; height: 20px;\">";
					} else {
						$c = legacy_translate_inline("Drink the Death Door Potion...");
						$potion.="<a style='border:0;' border='0' onMouseover=\"ddrivetip('$c', '94f394')\"; onMouseout=\"hideddrivetip()\" style='border:0;' href=\"runmodule.php?module=deathdoorpotion&op=use\"><img src=\"./modules/potionimages/deathpotion.gif\" style='border:0;' title=\"$c\" alt=\"$c\" style=\"width: 14px; height: 20px;\"></a>";
						legacy_addnav("","runmodule.php?module=deathdoorpotion&op=use");
					}
					if ($y>=5) {
						$y=0;
						$potion.="\n<br/>";
					}
				}
			}
			addcharstat("`3Click and use Items`0");
			if ($potion!="") addcharstat("Death Door Potions", $potion);
		break;
		case "potionshop-list":
			if (legacy_get_module_pref("detPot")<legacy_get_module_setting("limithold") && legacy_get_module_pref("useddk")<legacy_get_module_setting("limitusedk") && $session['user']['dragonkills']>=legacy_get_module_setting("mindk")){
				$price = legacy_get_module_setting('pCost');
				if ($price<=0) $price = 1;
				$det=array();
				$det['gold']=$price;
				$det['name']=legacy_translate_inline("Death's Door Potions");
				$det['link']="runmodule.php?module=deathdoorpotion&op=shop";
				$det['avail']=legacy_translate_inline("In Stock");
				$det['nav']=legacy_translate_inline("Buy a `\$Death's Door`0 Potion");
				if (legacy_get_module_setting("expire")==1) $det['effects']=legacy_translate_inline("Opens a door from death to the realm of the living but expires if not used today.");
				else $det['effects']=legacy_translate_inline("Opens a door from death, to the realm of the living.");
				$args[]=$det;
			}
		break;
		case "newday":
			if (httpget('dpotion')=='true'){
				legacy_addnews("`&%s`& has been resurrected with a `%Death's Door Potion`&.",$session['user']['name']);
				$session['user']['deathpower']=legacy_get_module_pref("favor");
				legacy_clear_module_pref("favor");
			}
		break;
		case "newday-runonce":
			$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='usedtoday' and modulename='deathdoorpotion'";
			db_query($sql);
			if (legacy_get_module_setting("expire")==1){
				$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='detPot' and modulename='deathdoorpotion'";
				db_query($sql);
			}
		break;
	}
	return $args;
}

function deathdoorpotion_run(){
	global $session;
	$op = httpget('op');
	switch ($op) {
		case "use":
			page_header("You swig a potion..");
			legacy_increment_module_pref('detPot',-1);
			legacy_increment_module_pref("useddk",1);
			legacy_increment_module_pref("usedtoday",1);
			legacy_set_module_pref("favor",$session['user']['deathpower']);
			output("`@The ethereal potion seems yet more real down here... how so, you do not know.. drinking it, light burns you, and your flesh solidifies...");
			$session['user']['restorepage']="news.php?c=1";
			legacy_addnav("Follow the Light","newday.php?dpotion=true&resurrection=true");
			debuglog("resurrected using a Death's Door Potion.");
		break;
		case "shop":
			page_header("Magical Potion Shoppe");
			output("`^`b`cDeath Door Potions`c`b`n");
			$price = legacy_get_module_setting('pCost');
			if ($price<=0) $price = 1;
			$limit=legacy_get_module_setting("limituse");
			$limitdk=legacy_get_module_setting("limitusedk");
			$limithold=legacy_get_module_setting("limithold");
			if ($session['user']['gold']>=$price) {
				if (legacy_get_module_pref("detPot")>=$limithold){
					output("`3\"`&Oh, you already have %s Death's Door %s.  That's all you can carry.`3\"",$limithold,legacy_translate_inline($limithold>1?"Potions":"Potion"));
				}elseif (legacy_get_module_pref("useddk")>=$limitdk){
					output("`3\"`&Oh, you've already used %s Death's Door %s.  That's all you can use until you kill the dragon. There's no point in wasting your money.`3\"",$limitdk,legacy_translate_inline($limitdk>1?"Potions":"Potion"));
				}else{
					legacy_increment_module_pref("detPot",1);
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($price);
					$usedtoday=legacy_get_module_pref("usedtoday");
					$useddk=legacy_get_module_pref("useddk");
					output("`@\"`3You can only use %s Death's Door %s per day. So far %s today.`@\"`n`n",$limit,legacy_translate_inline($limit>1?"Potions":"Potion"),legacy_translate_inline($usedtoday>0?"you've used $usedtoday":"you haven't used any"));
					output("`@\"`3You can only use %s Death's Door %s per dragon kill. So far %s this dk.`@\"`n`n",$limitdk,legacy_translate_inline($limitdk>1?"Potions":"Potion"),legacy_translate_inline($useddk>0?"you've used $useddk":"you haven't used any"));
					output("`@\"`3You can only carry %s Death's Door %s at a time.`@\"`n`n",$limithold,legacy_translate_inline($limithold>1?"Potions":"Potion"));
					output("`@Handing `^%s gold`@ to `#CortalUX`@, he hands you an Ethereal looking Death's Door Potion... as you place it in your %s`@ it seems somewhat Ethereal...",$price,$session['user']['armor']);
					if (legacy_get_module_setting("expire")==1) output("`n`n`3\"One last warning, the potion expires at the next newday.`3\"");
				}
			} else {
				output("%s stares at you.`n`3\"`&Ye do not have enough gold!`3\"","`#CortalUX`@");
			}
			modulehook("potionshop-navs");
		break;
	}
	page_footer();
}
?>