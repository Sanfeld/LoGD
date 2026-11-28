<?php
/*
Mount Upgrade
File: mountupgrade.php
Author:  Red Yates aka Deimos
Date:    8/11/2005
Version: 1.2 (8/15/2005)

Allows a mount to upgrade to another mount after defined requirements are met.

Version 1.1:
Added support for prize mounts. Mounts which upgrade from the prizemount are considered prizemounts.
Prizemounts will constantly approach their goal if they are upgradable, every time they are had.
Non-prizemount progress will be put on hold while a prizemount is had.

Version 1.2:
Added ability for mount to "upgrade" to nothing.

*/

function mountupgrade_getmoduleinfo(){
	$info=array(
		"name"=>"Mount Upgrade",
		"version"=>"1.2",
		"author"=>"`\$Red Yates",
		"category"=>"Mounts",
		"download"=>"core_module",
		"prefs"=>array(
			"Mount Upgrade Preferences,title",
			"upgrade"=>"Mount is ready to upgrade,bool|0",
			"upgradetext"=>"Text to output when upgrading,text|",
			"metdks"=>"Dragon kills earned towards upgrade,int|0",
			"metlevels"=>"Levels earned towards upgrade,int|0",
			"metdays"=>"Days earned towards upgrade,int|0",
			"metffs"=>"Forest fights earned towards upgrade,int|0",
			"prizemount"=>"Id of mount for saved stats,int|0",
			"savedks"=>"Dragon kills saved for inactive mount,int|0",
			"savelevels"=>"Levels saved for inactive mount,int|0",
			"savedays"=>"Days saved for inactive mount,int|0",
			"saveffs"=>"Forest fights saved for inactive mount,int|0",
		),
		"prefs-mounts"=>array(
			"Mount Upgrade Mount Preferences,title",
			"upgradeto"=>"Mount to which this one upgrades,mount|",
			"lose"=>"Upgrade to nothing,bool|0",
			"Upgrade to nothing overrides the standard upgrade preference,note",
			"upgradetext"=>"Text to output when upgrading,text|Your mount has been upgraded!",
			"reqdks"=>"Required DKs to upgrade,int|0",
			"reqlevels"=>"Required levels to upgrade,int|0",
			"reqdays"=>"Required days to upgrade,int|0",
			"reqffs"=>"Required forest fights to upgrade,int|0",
		),
	);
	return $info;
}

function mountupgrade_install(){
	module_addhook("pre-newday");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("showformextensions");
	module_addhook("boughtmount");
	module_addhook("soldmount");
	module_addhook("gainprizemount");
	module_addhook("loseprizemount");
	return true;
}

function mountupgrade_uninstall(){
	return true;
}

function mountupgrade_dohook($hookname, $args){
	global $session;
	if (is_module_active("prizemount")){
		$prizemount=legacy_get_module_setting("mountid","prizemount");
		if ($prizemount){
			$prizemounts=array($prizemount => 1);
			while($prizemount){
				$prizemount=legacy_get_module_objpref("mounts",$prizemount,"upgradeto","mountupgrade");
				if ($prizemount) $prizemounts[$prizemount]=1;
			}
		}
	}
	$upgradeto=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"upgradeto");
	if (legacy_get_module_objpref("mounts",$session['user']['hashorse'],"lose"))
		$upgradeto=-1;
	$upgradetext=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"upgradetext");
	$reqdks=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"reqdks");
	$reqlevels=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"reqlevels");
	$reqdays=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"reqdays");
	$reqffs=legacy_get_module_objpref("mounts",$session['user']['hashorse'],"reqffs");
	$upgrade=legacy_get_module_pref("upgrade");
	$metdks=legacy_get_module_pref("metdks");
	$metlevels=legacy_get_module_pref("metlevels");
	$metdays=legacy_get_module_pref("metdays");
	$metffs=legacy_get_module_pref("metffs");
	switch($hookname){
	case "pre-newday":
		if ($upgradeto && $metdks>=$reqdks &&
				$metlevels>=$reqlevels && $metdays>=$reqdays &&
				$metffs>=$reqdks){
			legacy_set_module_pref("upgrade",1);
			legacy_set_module_pref("upgradetext",$upgradetext);
			legacy_set_module_pref("metdks",0);
			legacy_set_module_pref("metlevels",0);
			legacy_set_module_pref("metdays",0);
			legacy_set_module_pref("metffs",0);
			global $playermount;
			$debugmount1=$playermount['mountname'];
			if ($upgradeto==-1){
				 strip_buff("mount");
				$session['user']['hashorse']=0;
				debuglog("upgraded their $debugmount1 to nothing.");
			}else{
				$session['user']['hashorse']=$upgradeto;
				$playermount=getmount($session['user']['hashorse']);
				$debugmount2=$playermount['mountname'];
				debuglog("upgraded their $debugmount1 to $debugmount2.");
			}
		}
		break;
	case "newday":
		if ($upgrade){
			output("`n`^%s`0`n",legacy_translate_inline(legacy_get_module_pref("upgradetext")));
			$mount=getmount($session['user']['hashorse']);
			apply_buff("mount",unserialize($mount['mountbuff']));
			legacy_set_module_pref("upgrade",0);
		}
		if ($upgradeto && $reqdays) legacy_set_module_pref("metdays",legacy_num($metdays)+1);
		break;
	case "dragonkill":
		if ($upgradeto){
			if ($reqdks) legacy_set_module_pref("metdks",legacy_num($metdks)+1);
			if ($reqlevels) legacy_set_module_pref("metlevels",legacy_num($metlevels)+1);
		}
		break;
	case "battle-victory":
		if ($upgradeto){
			if ($reqffs &&
					($args['type']=="forest" || $args['type']=="travel")) {
				legacy_set_module_pref("metffs",legacy_num($metffs)+1);
			}
			if ($reqlevels && $args['type']=="train") {
				legacy_set_module_pref("metlevels",legacy_num($metlevels)+1);
			}
		}
		break;
	case "battle-defeat":
		if ($upgradeto && $reqffs &&
				($args['type']=="forest" || $args['type']=="travel")) {
			legacy_set_module_pref("metffs",legacy_num($metffs)+1);
		}
		break;
	case "showformextensions":
		$args['mount']="mountupgrade_showform";
		break;
	case "boughtmount":
	case "soldmount":
		legacy_set_module_pref("upgrade",0);
		legacy_set_module_pref("upgradetext","");
		legacy_set_module_pref("metdks",0);
		legacy_set_module_pref("metlevels",0);
		legacy_set_module_pref("metdays",0);
		legacy_set_module_pref("metffs",0);
		break;
	case "gainprizemount":
		$oldmount=legacy_get_module_pref("prizemount");
		$prizemount=legacy_get_module_pref("mountid","prizemount");
		if ($prizemount!=$oldmount){
			while($prizemount){
				$prizemount=legacy_get_module_objpref("mounts",$prizemount,"upgradeto","mountupgrade");
				if ($prizemount==$oldmount){
					$args['prizemount']=$prizemount;
					break;
				}
			}
		}
		if ($upgradeto){
			legacy_set_module_pref("savedks",$metdks);
			legacy_set_module_pref("savelevels",$metlevels);
			legacy_set_module_pref("savedays",$metdays);
			legacy_set_module_pref("saveffs",$metffs);
		}
		break;
	case "loseprizemount":
		legacy_set_module_pref("metdks",legacy_get_module_pref("savedks"));
		legacy_set_module_pref("metlevels",legacy_get_module_pref("savelevels"));
		legacy_set_module_pref("metdays",legacy_get_module_pref("savedays"));
		legacy_set_module_pref("metffs",legacy_get_module_pref("saveffs"));
		if ($upgradeto){
			legacy_set_module_pref("prizemount",$session['user']['hashorse']);
			legacy_set_module_pref("savedks",$metdks);
			legacy_set_module_pref("savelevels",$metlevels);
			legacy_set_module_pref("savedays",$metdays);
			legacy_set_module_pref("saveffs",$metffs);
		}
		break;
	}
	return $args;
}

function mountupgrade_showform($keyout, $val, $info){
	$sql = "SELECT mountid,mountname,mountcategory FROM ".db_prefix("mounts")." ORDER BY mountcategory";
	$result = db_query($sql);
	legacy_rawoutput("<select name='$keyout'><option value='0'>".legacy_translate_inline("None")."</option>");
	while ($row = db_fetch_assoc($result)){
		$mountid=$row['mountid'];
		$mountcategory=$row['mountcategory'];
		$mountname=legacy_color_sanitize($row['mountname']);
		if ($val==$mountid){
			legacy_rawoutput("<option value='$mountid' selected>".htmlentities("$mountcategory: $mountname")."</option>");
		}else{
			legacy_rawoutput("<option value='$mountid'>".htmlentities("$mountcategory: $mountname")."</option>");
		}
	}
	legacy_rawoutput("</select>");
}

function mountupgrade_run(){
}

?>
