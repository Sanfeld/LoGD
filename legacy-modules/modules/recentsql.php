<?php
function recentsql_getmoduleinfo(){
	$info = array(
		"name"=>"Recent SQL/PHP history",
		"author"=>"Eric Stevens",
		"version"=>"1.0",
		"category"=>"Administrative",
		"download"=>"core_module",
		"settings"=>array(
			"max_history"=>"Max number of items to keep in recent history,int|10",
		),
		"prefs"=>array(
			"recentSQL"=>"Recent SQL,viewonly|",
			"recentPHP"=>"Recent PHP,viewonly|",
			"favoriteSQL"=>"Favorite SQL,viewonly|",
			"favirotePHP"=>"Favorite PHP,viewonly|",
		),
	);
	return $info;
}

function recentsql_install(){
	module_addhook("rawsql-execsql");
	module_addhook("rawsql-execphp");
	module_addhook("footer-rawsql");
	module_addhook("rawsql-modphp");
	module_addhook("rawsql-modsql");
	return true;
}

function recentsql_uninstall(){
	return true;
}

function recentsql_dohook($hookname,$args){
	$op = httpget("op");
	if ($op=="") $op="sql";
	$type = "recent".strtoupper($op);
	
	switch($hookname){
	case "rawsql-execsql":
	case "rawsql-execphp":
		$recent = unserialize(legacy_get_module_pref($type));
		if (!is_array($recent)) $recent = array();
		array_push($recent,$args[$op]);
		$recent = array_unique($recent); //remove duplicates while keeping the most recently executed one highest on the list
		while (count($recent) > legacy_get_module_setting("max_history")){
			array_shift($recent);
		}
		legacy_set_module_pref($type,serialize($recent));
		break;
	case "footer-rawsql":
		$recent = unserialize(legacy_get_module_pref($type));
		if (!is_array($recent)) $recent = array();
		$submit = legacy_translate_inline("Load");
		legacy_rawoutput("<form action='rawsql.php?op=$op' method='post'>");
		legacy_addnav("","rawsql.php?op=$op");
		output("Recent %s:",$op);
		legacy_rawoutput("<select name='recentID'>");
		reset($recent);
		$output = "";
		while (list($key,$val)=each($recent)){
			$output = "<option value='$key'>".
			          htmlentities(substr($val,0,70)).
			          "</option>".
			          $output;
		}
		legacy_rawoutput("$output</select><input type='submit' class='button' value='$submit'>");
		legacy_rawoutput("</form>");
		
		//form to save favorites
		legacy_rawoutput("<form action='rawsql.php?op=$op&subop=addFavorite' method='POST'>");
		legacy_addnav("","rawsql.php?op=$op&subop=addFavorite");
		legacy_rawoutput("<input type='radio' name='action' value='add' checked>");
		output("Add the most recently executed statement to a favorite`n");
		legacy_rawoutput("<input type='radio' name='action' value='remove'>");
		output("Remove the favorite`n");
		output("named: ");
		legacy_rawoutput("<input name='favoritename'>");
		$submit = legacy_translate_inline("Save");
		legacy_rawoutput("<input type='submit' class='button' value='$submit'>");
		legacy_rawoutput("</form>");
		
		//store saved favorites if found.
		$fav = httppost("favoritename");
		if ($fav > ""){
			$favorites = unserialize(legacy_get_module_pref("favorite".strtoupper($op)));
			if (!is_array($favorites)) $favorites = array();
			$recent = unserialize(legacy_get_module_pref($type));
			if (!is_array($recent)) $recent = array();
			$statement = array_pop($recent);
			$action = httppost("action");
			if ($action == "remove"){
				if (array_key_exists($fav,$favorites)){
					unset($favorites[$fav]);
				}
			}else{
				$favorites[$fav] = $statement;
			}
			legacy_set_module_pref("favorite".strtoupper($op),serialize($favorites));
		}
		
		//add favorites
		$types = array("sql","php");
		while (list($k,$op) = each($types)){
			legacy_addnav(strtoupper($op)." Favorites");
			$favorites = @unserialize(legacy_get_module_pref("favorite".strtoupper($op)));
			if (!is_array($favorites)) $favorites = array();
			reset($favorites);
			while (list($key,$val)=each($favorites)){
				legacy_addnav($key,"rawsql.php?op=$op&favorite=".rawurlencode($key));
			}
		}		
		
		break;
	case "rawsql-modphp":
	case "rawsql-modsql":
		$id = httppost("recentID");
		if ($id > ""){
			$recent = unserialize(legacy_get_module_pref($type));
			if (!is_array($recent)) $recent = array();
			if (array_key_exists($id,$recent)){
				$args[$op] = $recent[$id];
			}
		}
		
		$fav = httpget("favorite");
		if ($fav > ""){
			$favorites = unserialize(legacy_get_module_pref("favorite".strtoupper($op)));
			if (array_key_exists($fav,$favorites)){
				$args[$op] = $favorites[$fav];
			}
		}
		break;
	}
	return $args;
}
?>
