<?php
function drinks_dohook_private($hookname,$args) {
	global $session;

	switch($hookname) {
	case "dragonkill":
		legacy_set_module_pref("drunkeness",0);
		break;
	case "ale":
		require_once("modules/drinks/misc_functions.php");
		$texts = drinks_gettexts();
		$drinktext = modulehook("drinks-text",$texts);
		
		$drunk = legacy_get_module_pref("drunkeness");
		$drunklist = array(
				-1=>"stone cold sober",
				0=>"quite sober",
				1=>"barely buzzed",
				2=>"pleasantly buzzed",
				3=>"almost drunk",
				4=>"barely drunk",
				5=>"solidly drunk",
				6=>"sloshed",
				7=>"hammered",
				8=>"really hammered",
				9=>"almost unconscious",
				10=>"about to pass out");
		$drunklist = legacy_translate_inline($drunklist);
		$drunk = round(legacy_num($drunk)/10-.5, 0);
		if ($drunk > 10) $drunk = 10;
		$hard = "";
		if (legacy_get_module_pref('harddrinks')>=legacy_get_module_setting('hardlimit')) {
			tlschema($drinktexts['schemas']['toomany']);
			output_notl("`n`n");
			output($drinktexts['toomany']);
			output_notl("`n");
			$hard = "AND harddrink=0";
		}
		output("`n`n`7You now feel %s.`n`n", $drunklist[$drunk]);
		$sql = "SELECT * FROM " . db_prefix("drinks") . " WHERE active=1 $hard ORDER BY costperlevel";
		$result = db_query($sql);
		// The drinks are also shown as buttons on the page itself: in the
		// phone menu they sat in a folded "Drinks" section, easy to miss.
		$menu = array();
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			$row['allowdrink'] = 1;
			$row = modulehook("drinks-check", $row);
			if ($row['allowdrink']) {
				$drinkcost = legacy_num($row['costperlevel'])*legacy_num($session['user']['level']);
				$link = "runmodule.php?module=drinks&act=buy&id={$row['drinkid']}";
				// No hotkeys on drinks.  Too easy for them to interfere
				// with and modify stock navs randomly.
				legacy_addnav(array(" ?%s`^- %s`0", $row['name'], $drinkcost), $link);
				$menu[] = array($row['name'], $drinkcost, $link);
			}
		}
		if (count($menu) > 0) {
			legacy_rawoutput("<div class='drinks-menu'><div class='drinks-menu-title'>" . htmlspecialchars(legacy_translate_inline("On tap"), ENT_QUOTES, 'UTF-8') . "</div><div class='drinks-menu-buttons'>");
			foreach ($menu as $m) {
				legacy_rawoutput("<a class='button drinks-menu-drink' href='" . htmlspecialchars(appendcount($m[2]), ENT_QUOTES, 'UTF-8') . "'>"
					. appoencode(full_sanitize((string) $m[0]) . "`0") . " <span class='drinks-menu-price'>· " . (int) $m[1] . " " . htmlspecialchars(legacy_translate_inline("gold"), ENT_QUOTES, 'UTF-8') . "</span></a>");
			}
			legacy_rawoutput("</div></div>");
		}
		break;
	case "newday":
		legacy_set_module_pref("harddrinks", 0);
		$drunk = legacy_get_module_pref("drunkeness");
		if ($drunk > 66) {
			output("`n`&Coming off of a hangover, you `\$lose 1`& forest fight today.`n");
			$args['turnstoday'] .= ", Hangover: -1";
			$session['user']['turns']--;
			// Sanity check
			if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
		}
		legacy_set_module_pref("drunkeness",0);
		break;
	case "header-graveyard":
		legacy_set_module_pref("drunkeness",0);
		break;
	case "soberup":
		$soberval = $args['soberval'];
		$sobermsg = $args['sobermsg'];
		$drunk = legacy_get_module_pref("drunkeness");
		if ($drunk > 0) {
			$drunk = round(legacy_num($drunk) * legacy_num($soberval), 0);
			legacy_set_module_pref("drunkeness", $drunk);
			if ($sobermsg) {
				if ($args['schema']) tlschema($args['schema']);
				output($sobermsg);
				if ($args['schema']) tlschema();
			}
		}
		break;
	case "commentary":
		require_once("modules/drinks/drunkenize.php");
		$drunk = legacy_get_module_pref("drunkeness");
		if ($drunk > 50) {
			$args['commenttalk'] = "drunkenly {$args['commenttalk']}";
		}
		$commentline = $args['commentline'];
		if (substr($commentline, 0, 1) != ":" &&
				substr($commentline, 0, 2) != "::" &&
				substr($commentline, 0, 3) != "/me" &&
				$drunk > 0) {
			$args['commentline'] = drinks_drunkenize($commentline, $drunk);
		}
		break;
	case "superuser":
		if (($session['user']['superuser'] & SU_EDIT_USERS) || legacy_get_module_pref("canedit")) {
			legacy_addnav("Module Configurations");
			// Stick the admin=true on so that when we call runmodule it'll
			// work to let us edit drinks even when the module is deactivated.
			legacy_addnav("Drinks Editor","runmodule.php?module=drinks&act=editor&admin=true");
		}
		break;
	}//end select
	return $args;
}//end function
?>
