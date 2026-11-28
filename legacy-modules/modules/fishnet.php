<?php
// translator ready
// addnews ready
// mail ready

require_once("lib/http.php");

function fishnet_getmoduleinfo(){
	$info = array(
		"name"=>"Atlantis Fishnet",
		"author"=>"Kristen Fox, Eric Stevens",
		"version"=>"1.0",
		"category"=>"Village",

		"settings"=>array(
			"Village Fishnet Settings,title",
			"victim"=>"Who is in the fishnet?|",
		),
	);
	return $info;
}

function fishnet_install(){
	module_addhook("village-desc");
	module_addhook("dragonkill");
	module_addhook("namechange");
	return true;
}

function fishnet_uninstall(){
	debug("Uninstalling module.");
	return true;
}

function fishnet_dohook($hookname, $args) {
	global $REQUEST_URI;
	global $session;
	$fishnet = legacy_get_module_setting("victim");
	$city = getsetting("villagename", LOCATION_FIELDS);

	switch($hookname){
	case "village-desc":
		if ($session['user']['location']!="Harlingen") break;
		$op = httpget("op");
		if ($op == "fishnet") {
			// Get rid of the op=fishnet bit from the URI
			$REQUEST_URI = preg_replace("/[&?]?op=fishnet/","",$REQUEST_URI);
			$_SERVER['REQUEST_URI'] = preg_replace("/[&?]?op=fishnet/","",$_SERVER['REQUEST_URI']);
			if ($fishnet == 0) {
				output("`n`^You head over to examine the lavish maritime exhibit, and wondering how strong such a gossamer-looking fishnet could possibly be, you reach out to run your hand along the threads and suddenly find you are entangled!`0`n`n");
				modulehook("fishnetenter");
			} elseif ($fishnet != $session['user']['acctid']) {
				$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$fishnet'";
				$result = db_query_cached($sql, "fishnet");
				$row = db_fetch_assoc($result);
				output("`n`^You head over to examine the elaborate nautical display, and out of compassion, you help %s`^ out of the fishnet.  ",$row['name']);
				output("Wondering how such a gossamer-looking fishnet could possibly trap anyone, you run your own hands along the threads and discover that YOU are now entangled!`0`n`n");
				modulehook("fishnetenter");
			}
			legacy_set_module_setting("victim", $session['user']['acctid']);
			invalidatedatacache("fishnet");
		} else {
			$examine = legacy_translate_inline("Examine Nautical Display");
			if ($fishnet == 0) {
				output("`n`@Nearby you see an elaborate Nautical Display featuring a delicate fishnet, elaborately jeweled seashells, and more.`n`n");
				legacy_rawoutput(" [<a href='village.php?op=fishnet'>$examine</a>]");
				output_notl("`0`n");
				legacy_addnav("", "village.php?op=fishnet");
			} elseif ($fishnet == $session['user']['acctid']) {
				output("`n`@You are now entangled in the fishnet!  All around you, people gape and stare, wondering if you are supposed to be a part of the exhibit. Nearby, artists are drawing caricatures of you featuring gills and a fishy tail.`0`n`n");
			} else {
				$sql = "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$fishnet'";
				$result = db_query_cached($sql, "fishnet");
				$row = db_fetch_assoc($result);
				output("`n`@Nearby is an elaborate display of maritime paraphernalia which includes a delicate fishnet in which `&%s`@ seems to have become entangled!  ",$row['name']);
				output_notl(" [");
				legacy_rawoutput("<a href='village.php?op=fishnet'>$examine</a>");
				output_notl("]`0`n");
				legacy_addnav("", "village.php?op=fishnet");
			}
		}
		break;
	case "dragonkill":
	case "namechange":
		if ($fishnet == $session['user']['acctid']) {
			invalidatedatacache("fishnet");
		}
		break;
	}
	return $args;
}

?>
