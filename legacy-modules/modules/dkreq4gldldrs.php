<?php 
function dkreq4gldldrs_getmoduleinfo(){
	$info = array(
		"name" => "Dragon kill requirement for guild leaders",
		"version" => "20050510",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
		"author" => "Sixf00t4",
		"category" => "Clan",
		"download" => "http://dragonprime.net/users/sixf00t4/dkreq4gldldrs.zip",
	
"settings"=>array(
			"Dragon Kill for Guild Creation Settings,title",
			"dkreq"=>"Dragonkills required to create new guild?,int|3",
         ),

);
	return $info;
}

function dkreq4gldldrs_install(){
	module_addhook("footer-clan");
	return true;
}

function dkreq4gldldrs_uninstall(){
	return true;
}

function dkreq4gldldrs_dohook($hookname, $args){
global $session;
	switch($hookname){
        case 'footer-clan':
            if (legacy_get_module_setting('dkreq') > $session['user']['dragonkills']){	
                legacy_blocknav("clan.php?op=new");
                legacy_addnav("Clan Options");
                legacy_addnav("`b`^Apply for a new Clan`b","runmodule.php?module=dkreq4gldldrs");
            break;
            }
        }
return $args;
}

function dkreq4gldldrs_run(){
global $session;
$op = httpget('op');
if ($op==""){
page_header("Guild Creation");
output("You still got farmboy written all over you.  What kind of a leader would you be if you can't even tell members how to slay a dragon?");
legacy_addnav("Back to Clans","clan.php");
page_footer();
}
}
?>