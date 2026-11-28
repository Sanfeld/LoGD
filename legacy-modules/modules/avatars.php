<?php 
function avatars_getmoduleinfo(){
	$info = array(
		"name"=>"Avatars",
		"version"=>"20050426",
		"author"=>"A. Rauch (anpera) - Updated by Sixf00t4",
		"category"=>"General",
		"download"=>"http://dragonprime.net/users/sixf00t4/avatars.zip",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
		"settings"=>array(
			"Avatars Settings,title",
			"maxwidth"=>"Max. width of Avatars (Pixel),range,20,600,20|200",
			"maxheight"=>"Max. height of Avatars (Pixel),range,20,600,20|200",
		),
		"prefs"=>array(
			"Avatars User Preferences,title",
			"user_avatar"=>"URL of your avatar|",
            "user_showavatar"=>"Display the avatars of others?,bool|1",
		),
	);
	return $info;
}

function avatars_install(){
	debug("Installing Avatars Module.");

	module_addhook("bioinfo");
	module_addhook("footer-prefs");
	return true;
}

function avatars_uninstall(){
	debug("Uninstalled Avatars.");
	return true;
}

function avatars_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "bioinfo":
if (legacy_get_module_pref("user_showavatar")==1){
			$avatar = legacy_get_module_pref("user_avatar","avatars",$args['acctid']);
			$avatar = stripslashes(preg_replace("'[\"\'\\><@?*&#; ]'","",$avatar));
			if ($avatar>"" && strpos($avatar,".gif")<1 && strpos($avatar,".GIF")<1 && strpos($avatar,".jpg")<1 && strpos($avatar,".JPG")<1 && strpos($avatar,".png")<1 && strpos($avatar,".PNG")<1){
				require_once("lib/systemmail.php");
				legacy_set_module_pref("user_avatar","","avatars",$args['acctid']);
				$subj = array("`\$Avatar deleted!`0");
				$body = array("`QThe URL of your avatar was corrupt or was no picture and has been deleted automatically. Please check the following URL and enter a new URL in your preferences:`n`\$%s",$avatar);
				systemmail($args['acctid'],$subj,$body);
			}else if ($avatar>""){
				$maxwidth = legacy_get_module_setting("maxwidth");
				$maxheight = legacy_get_module_setting("maxheight");
				$pic_size = @getimagesize($avatar); // GD2 required here - else size always is recognized as 0
				$pic_width = $pic_size[0];
				$pic_height = $pic_size[1];
				// we could check here if the file is a jpeg picture but without GD2 (and for gifs) this always would be true
				/*
				if ($pic_size[0]==0 || $pic_size[1]==0){
					// file not readable so ...
					$avatar="";
				}
				*/
				legacy_rawoutput("<table><tr><td valign='top'>");
				output("`^Avatar:`0`n");
				if ($session['user']['superuser'] & SU_EDIT_USERS) {
					$ret = httpget('ret');
					$del = legacy_translate_inline("Del");
					$conf = legacy_translate_inline("Are you sure you wish to delete this avatar?");
					legacy_rawoutput("[ <a href='runmodule.php?module=avatars&act=del&who={$args['acctid']}&ret=$ret' onClick=\"return confirm('$conf');\">$del</a> ]");
					legacy_addnav("","runmodule.php?module=avatars&act=del&who={$args['acctid']}&ret=$ret");
				}
				legacy_rawoutput("</td><td valign='top'><img src=\"$avatar \" ");
				if ($pic_width > $maxwidth) legacy_rawoutput(" width=\"$maxwidth\" ");
				if ($pic_height > $maxheight) output(" height=\"$maxheight\" ");
				legacy_rawoutput("alt=\"".preg_replace("'[`].'","",$args['name'])."\"></td></tr></table>");
			}
			// else do nothing and do it quick
		}
		break;
		case "footer-prefs":
			legacy_addnav("Bio","bio.php?char=".rawurlencode($session['user']['login'])."&ret=pprefs.php");
		break;
	}
return $args;
}

function avatars_run(){
	global $session;
	$act = httpget('act');
	$who = httpget('who');
	$ret = httpget('ret');
	if ($act=="del" && ($session['user']['superuser'] & SU_EDIT_USERS)){
		page_header("Avatar deleted");
		require_once("lib/systemmail.php");
		legacy_set_module_pref("user_avatar","","avatars",$who);
		$subj = array("`\$Avatar deleted!`0");
		$body = array("`QThe URL of your avatar was deleted by an admin. If you want to discuss it, please use the Petition link.");
		systemmail($who,$subj,$body);
		$sql = "SELECT login FROM " . db_prefix("accounts") . " WHERE acctid=$who";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$row['login'] = rawurlencode($row['login']);
		legacy_addnav("Return to bio","bio.php?char={$row['login']}&ret=$ret");
		if ($ret==""){
			tlschema("nav");
			legacy_addnav("Return to the warrior list","list.php");
			tlschema();
		}else{
			$return = cmd_sanitize($ret);
			$return = substr($return,legacy_num(strrpos($return,"/"))+1);
			tlschema("nav");
			legacy_addnav("Return whence you came",$return);
			tlschema();
		}
		output("`\$Avatar of %s deleted.",$row['login']);
		page_footer();
	}else{
		// let them suffer if they get here
	}
}
?>

