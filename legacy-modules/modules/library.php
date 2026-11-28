<?php

function library_getmoduleinfo(){
	$info = array(
		"name"=>"The Library",
		"author"=>"Chris Vorndran<br>Original Idea: `QCleodelia",
		"version"=>"2.75",
		"category"=>"Library",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=37",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Places a Library in a village, in which users can submit their own books, or books can hook into the village.",
			"settings"=>array(
				"Library General Settings,title",
					"allow"=>"Allow users to send in their own books?,bool|1",
					"dk"=>"How many DKs does one need before they can submit a book?,int|25",
					"pp"=>"Display how many books per page?,int|10",
					"max"=>"Max amount of characters in a story,int|10000",
					"showcon"=>"Show content during validation,bool|1",
				"Library Card Settings,title",
					"ca"=>"Are Library Cards needed,bool|0",
					"caco"=>"Cost of Library Card,int|500",
				"Library Location Settings,title",
					"looa"=>"Library exists in all cities?,bool|0",
					"libraryloc"=>"Location of Library,location|".getsetting("villagename", LOCATION_FIELDS),
					"loungeloc"=>"Location of the Library's Main Lounge,location|".getsetting("villagename", LOCATION_FIELDS),
			),
			"prefs"=>array(
				"Library Preferences,title",
				"card"=>"Does this user have a library card,bool|0",
				"libaccess"=>"Has access to Library Validation?,bool|0",
			),
		);
	return $info;
}
function library_install(){
	$library_books = array(
		'bookid'=>array('name'=>'bookid', 'type'=>'int(11) unsigned',	'extra'=>'not null auto_increment'),
		'authid'=>array('name'=>'authid', 'type'=>'int(11) unsigned', 'extra'=>'not null'),
		'title'=>array('name'=>'title', 'type'=>'varchar(255)', 'default'=>'', 'extra'=>'not null'),
		'content'=>array('name'=>'content', 'type'=>'text', 'default'=>'', 'extra'=>'not null'),
		'validated'=>array('name'=>'validated', 'type'=>'tinyint(4) unsigned', 'extra'=>'not null'),
		'key-PRIMARY'=>array('name'=>'PRIMARY', 'type'=>'primary key',	'unique'=>'1', 'columns'=>'bookid'),
		'index-bookid'=>array('name'=>'bookid', 'type'=>'index', 'columns'=>'bookid'),
		'index-authid'=>array('name'=>'authid', 'type'=>'index', 'columns'=>'authid')
	);
	require_once("lib/tabledescriptor.php");
	synctable(db_prefix('librarybooks'), $library_books, true);
	module_addhook("moderate");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("superuser");
	module_addhook("header-superuser");
	module_addhook("delete_character");
	return true;
}
function library_uninstall(){
	$sql = "DROP TABLE `".db_prefix("librarybooks")."`";
	db_query($sql);
	return true;
}
function library_dohook($hookname,$args){
	global $session;
	$module = httpget('module');
	switch ($hookname){
		case "village":
			if ($session['user']['location'] == legacy_get_module_setting("libraryloc") && !legacy_get_module_setting("looa")){
				tlschema($args['schemas']['tavernnav']);
				legacy_addnav($args['tavernnav']);
				tlschema();
				legacy_addnav(array("%s Public Library",legacy_get_module_setting("libraryloc")),"runmodule.php?module=library&op=enter");	
			}elseif (legacy_get_module_setting("looa")){
				tlschema($args['schemas']['tavernnav']);
				legacy_addnav($args['tavernnav']);
				tlschema();
				legacy_addnav(array("%s Public Library",$session['user']['location']),"runmodule.php?module=library&op=enter");
			}
			break;
		case "delete_character":
			$id = $args['acctid'];
			$sql = "DELETE FROM ".db_prefix("librarybooks")." WHERE authid=$id";
			db_query($sql);
			break;
		case "moderate":
			$args['clibrary'] = 'The Library';
			break;
		case "superuser":
			if (legacy_get_module_pref("libaccess") && legacy_get_module_setting("allow")){
				legacy_addnav("Validations");
				legacy_addnav("Library Book Validation","runmodule.php?module=library&op=libval&validate=1");
			}
			break;
		case "header-superuser":
			if (legacy_get_module_pref("libaccess") && legacy_get_module_setting("allow")) {
				$sql = "SELECT count(bookid) as counter FROM ".db_prefix("librarybooks")." WHERE validated=0";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				if ($row['counter'] > 0) output("`c`b`\$There are `v%s`\$ books to validate!`b`c`0",$row['counter']);
				}
			break;
		case "changesetting":
			if ($args['setting'] == "villagename") {
				if ($args['old'] == legacy_get_module_setting("libraryloc")) {
				   legacy_set_module_setting("libraryloc", $args['new']);
				}
			}
			break;
		}
	return $args;
}
function library_run(){
	global $session;
	$op = httpget('op');
	$id = httpget('id');
	$title = addslashes(httppost('title'));
	$content = addslashes(httppost('content'));
	$page = httpget('page');
	if (!legacy_get_module_setting("looa")){
		page_header(array("%s Public Library",legacy_get_module_setting("libraryloc")));
	}else{
		page_header(array("%s Public Library",$session['user']['location']));
	}

	switch ($op){
		case "enter":
			output("`2You walk silently into the book filled room.");
			output("The smell of old parchment fills the air.");
			output("Lining the walls are huge shelves filled with ancient looking books.");
			output("You just know the knowledge inside them would help you on your travels.");
			output("Off to the left, an elegant woman stands; obviously the Librarian.");
			output("She peers over her glasses and smiles at you, \"`^May I help ye today?`2\"");
			legacy_addnav("Branches");
			legacy_addnav("Help Desk","runmodule.php?module=library&op=desk");
			if ($session['user']['location'] == legacy_get_module_setting("loungeloc")) legacy_addnav("Lounge","runmodule.php?module=library&op=lounge");
			if (!legacy_get_module_setting("ca") || legacy_get_module_pref("card")){
				legacy_addnav("Shelves","runmodule.php?module=library&op=shelves");
			}else{
				output("`n`nIt seems that you do not have a library card...");
				output("Perhaps you should purchase one?");
			}
			break;
		case "lounge":
			output("`2You wander into a vast cafe, people crowding around the counter.");
			output("In the corner, you see a couple of chairs huddles around a fire.");
			output("Upon hearing the crackling of the fire, you decide to speak amongst your friends.`n`n");
			require_once("lib/commentary.php");
			addcommentary();
			viewcommentary("clibrary","Softly people whisper to each other",15,"speaks softly");
			legacy_addnav("Move About");
			if (!legacy_get_module_setting("ca") || legacy_get_module_pref("card")) legacy_addnav("Shelves","runmodule.php?module=library&op=shelves");
			legacy_addnav("Return to Main Hall","runmodule.php?module=library&op=enter");
			break;
		case "shelves":
			output("`2Around you, thousands upon thousands of books stand.");
			output("Inside of them, infinite knowledge lie...");
			output("Do ye wish to indulge in the learning process?");
			legacy_addnav("Book Shelf");
			modulehook("library");
			if (legacy_get_module_setting("allow")) legacy_addnav("Player Written Novels","runmodule.php?module=library&op=player");
			legacy_addnav("Branches");
			legacy_addnav("Lounge","runmodule.php?module=library&op=lounge");
			legacy_addnav("Return to Main Hall","runmodule.php?module=library&op=enter");
			break;
		case "player":
		if ($id != ""){
			$sql = "SELECT l.title AS title, l.content AS content, a.name AS name,a.acctid AS acctid FROM ".db_prefix("librarybooks")." AS l INNER JOIN ".db_prefix("accounts")." AS a ON authid=acctid WHERE bookid=$id";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			require_once("lib/sanitize.php");
			page_header(array("%s by %s",stripslashes(legacy_color_sanitize($row['title'])),legacy_color_sanitize($row['name'])));
			output("`c`b%s`0 by %s.`b`c`0",stripslashes($row['title']),$row['name']);
			require_once("lib/nltoappon.php");
			output("`n`n`c%s`c`0",nltoappon(stripslashes($row['content'])));
			legacy_addnav(array("More books from %s",$row['name']),"runmodule.php?module=library&op=player&author=".$row['acctid']);
			if (legacy_get_module_setting("allow")) legacy_addnav("Return to Player Written Novels","runmodule.php?module=library&op=player");			
		}else{
			output("`2Looking around the Library, you find a bunch of novels written by some fellow warriors.");
			output("You glance over all of the titles, and smile.");
			output("\"`^Would you care to read one?`2\"`n`n");
			$pp = legacy_get_module_setting("pp");
			$pageoffset = (int)$page;
			$author=(int) httpget('author');
			if ($pageoffset > 0) $pageoffset--;
			$pageoffset = legacy_num($pageoffset) * legacy_num( $pp);
			$from = legacy_num($pageoffset)+1;
			$limit = "LIMIT $pageoffset,$pp";
			if ($author!=0) {
				$authorstring="AND authid=$author";
				$limit='';
			}	else $authorstring='';
			$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("librarybooks") . " WHERE validated=1";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$total = $row['c'];
			$count = db_num_rows($result);
			if (legacy_num($from) + legacy_num($pp) < $total){
				$cond = legacy_num($pageoffset) + legacy_num($pp);
			}else{
				$cond = $total;
			}
			$sql = "SELECT ".db_prefix("librarybooks").".title, ".db_prefix("librarybooks").".validated, ".db_prefix("librarybooks").".bookid, ".db_prefix("accounts").".name  FROM ".db_prefix("librarybooks")." , ".db_prefix("accounts"). " WHERE authid = acctid AND validated=1 $authorstring ORDER BY bookid ASC $limit";
			$result = db_query($sql);
			$title = legacy_translate_inline("Title");
			$author = legacy_translate_inline("Author");
				legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
				legacy_rawoutput("<tr class='trhead'><td>$title</td><td>$author</tr>");
				if (db_num_rows($result)>0){
				//	for($i = $pageoffset; $i < $cond && $count; $i++) {
					//	$row = db_fetch_assoc($result);
					$i=0;
					while ($row=db_fetch_assoc($result)) {
						$i++;
						legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td>");
						legacy_rawoutput("<a href='runmodule.php?module=library&op=player&id={$row['bookid']}'>");
						output_notl("%s",stripslashes($row['title']));
						legacy_rawoutput("</a>");
						legacy_addnav("","runmodule.php?module=library&op=player&id={$row['bookid']}");
						legacy_rawoutput("</td><td>");
						output_notl("`&%s`0",$row['name']);
						legacy_rawoutput("</td></tr>");
					}
				}
				legacy_rawoutput("</table>");
				$sql="SELECT b.authid AS acctid, a.name AS name, count(b.bookid) AS counter FROM ".db_prefix('accounts')." as a INNER JOIN ".db_prefix('librarybooks')." AS b ON a.acctid=b.authid WHERE validated=1 GROUP BY b.authid";
				$result=db_query($sql);
				legacy_addnav("Authors");
				while ($row=db_fetch_assoc($result)) {
					legacy_addnav(array("%s (%s books)",$row['name'],$row['counter']),"runmodule.php?module=library&op=player&author=".$row['acctid']);
				}
				if ($total>$pp){
					legacy_addnav("Pages");
					for ($p=0;$p<$total;$p= legacy_num($p) + legacy_num($pp)){
						legacy_addnav(array("Page %s (%s-%s)", (legacy_num($p)/legacy_num($pp)+1), (legacy_num($p)+1), min(legacy_num($p)+legacy_num($pp),$total)), "runmodule.php?module=library&op=player&page=".(legacy_num($p)/legacy_num($pp)+1));
					}
				}

			}
			legacy_addnav("Leave");
			legacy_addnav("Return to the Shelves","runmodule.php?module=library&op=shelves");
			break;
		case "buy":
			output("`2The Librarian approaches you and smiles.");
			output("\"`^So, ye wish to purchase a library card...?`2\"");
			output("She smiles once more, and pulls out the right forms.");
			if ($session['user']['gold'] >= legacy_get_module_setting("caco")){
				output("`2She pushes the forms closer, to which you sign your name: %s`2.",$session['user']['name']);
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num(legacy_num(legacy_get_module_setting("caco")));
				legacy_set_module_pref("card",1);
			}else{
				output("`2She withdraws the forms and shakes her head...");
				output("\"`^I am sorry %s`^, but you do not have the correct amount of %s gold for this transaction...`2\"",$session['user']['name'],legacy_get_module_setting('caco'));
				output("She shuffles around the papers and walks off.");
			}
			legacy_addnav("Return to Main Hall","runmodule.php?module=library&op=enter");
			break;
		case "desk":
			output("`2You walk over to the Librarian, as she sits behind her desk.");
			output("She looks up at you and smiles.");
			legacy_addnav("Help Topics");
			if ($session['user']['dragonkills'] >= legacy_get_module_setting("dk") && legacy_get_module_setting("allow")){
				output("`n`n\"`^Wow, you are quite the talented warrior.");
				output("I am sure that you have some stories to tell... and I would be more than honored to take them down.");
				output("Would you care to share?`2\"");
				legacy_addnav("Storytelling","runmodule.php?module=library&op=tell");
				}
			if (legacy_get_module_setting("ca") && !legacy_get_module_pref("card")) legacy_addnav("Purchase Library Card","runmodule.php?module=library&op=buy");
				legacy_addnav("Move About");
				if (!legacy_get_module_setting("ca") || legacy_get_module_pref("card")) legacy_addnav("Shelves","runmodule.php?module=library&op=shelves");
				legacy_addnav("Return to Main Hall","runmodule.php?module=library&op=enter");
				break;
		case "tell":
			if ($title == "" && $content == ""){
				if (!httpget('su'))
					legacy_rawoutput("<form action='runmodule.php?module=library&op=tell' method='POST'>");
				else{
					legacy_rawoutput("<form action='runmodule.php?module=library&op=libval&act=add' method='POST'>");
	                output("`^Author ID:");
	                legacy_rawoutput("<input id='input' name='id' width=5>");
					output_notl("`n`n");
					require_once("lib/superusernav.php");
					superusernav();
					legacy_addnav("~");
				}
                output("`^What is the title of your story:");
                legacy_rawoutput("<input id='input' name='title' width=5>");
				output_notl("`n`n");
				output("`^Here, you can write in your content.");
				output("I highly suggest, that you confirm your spelling and grammar before hand.");
				output("Since we hold true to copyrights, and will not be able to edit your story.`n");
                legacy_rawoutput("<textarea name=\"content\" rows=\"10\" cols=\"60\" class=\"input\"></textarea>");
                legacy_rawoutput("<input type='submit' class='button' value='".legacy_translate_inline("Submit")."'></form>");
                legacy_rawoutput("</form>");
			}elseif ($content != "" && strlen($content) >= legacy_get_module_setting("max")){
				output("Please do not go beyond %s characters. Thank you.",legacy_get_module_setting("max"));
			}else{
				debug("Length of Content " . strlen($content));
				$sql = "INSERT INTO ".db_prefix("librarybooks")." (authid, title, content) VALUES ('".$session['user']['acctid']."', '".$title."', '".$content."')";
				db_query($sql);
				output("`^Thank you very much, for telling me your story.");
				output("I shall have another librarian validate it.");
				output("If it is seen good enough, you will see it in the Library.");
				output("If not, then it will be deleted. Sorry.");
			}
			if (!httpget('su'))
				legacy_addnav("","runmodule.php?module=library&op=tell");
			else
				legacy_addnav("","runmodule.php?module=library&op=libval&act=add");
			legacy_addnav("Return to Main Hall","runmodule.php?module=library&op=enter");
			break;
		case "libval":
			require("modules/library/case_libval.php");
		break;
	case "edit":
		$sql = "SELECT authid, title, content FROM ".db_prefix("librarybooks")." WHERE bookid=$id";
		$res = db_query($sql);
		$row = db_fetch_assoc($res);
		legacy_rawoutput("<form action='runmodule.php?module=library&op=libval&act=edit&id=$id' method='POST'>");
        output("`^Title:");
        legacy_rawoutput("<input id='input' name='title' value='".$row['title']."' width=5>");
		output_notl("`n`n");
        output("`^Author ID:");
        legacy_rawoutput("<input id='input' name='id' value='".$row['authid']."' width=5>");
		output_notl("`n`n");
		output("`^Content.`n");
        legacy_rawoutput("<textarea name='content' rows='10' cols='60' class='input'>".htmlentities($row['content'])."</textarea>");
        legacy_rawoutput("<input type='submit' class='button' value='".legacy_translate_inline("Submit")."'></form>");
        legacy_rawoutput("</form>");
		legacy_addnav("Return to Validating","runmodule.php?module=library&op=libval");
		legacy_addnav("","runmodule.php?module=library&op=libval&act=edit&id=$id");
		break;
	}
	if ($op != "libval"){
		legacy_addnav("Leave");
		villagenav();
	}
page_footer();
}
?>