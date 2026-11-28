<?php
/*
v 1.1 updated an auto-pull of the email addresses from my server
*/
function blocker_getmoduleinfo(){
$info = array(
	"name"=>"Blocker",
	"version"=>"1.1",
	"author"=>"`2Oliver Brendel",
	"override_forced_nav"=>true,
	"category"=>"Administrative",
	"download"=>"http://me.todestanz.de",
	"settings"=>array(
		"Blocker Settings,title",
		"notify"=>"Do you want an email to the gameadminaddress in case somebody tries to hop in while blocked?,bool|1",
		"You may add email addresses separated by comma in there,note",
		"blockedmails"=>"Mails to block (additionally to some guy's)?,text",
		"blockwarn"=>"Do you want to ONLY alert the admin via mail and NOT block the user from registering?,bool|0",
		
		),
	);
	return $info;
}

function blocker_install(){
	module_addhook("check-create");
	return true;
}

function blocker_uninstall(){
	return true;
}

function blocker_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
		case "check-create":
			require_once("lib/pullurl.php");
			$accounts= pullurl("http://documents.todestanz.de/email.txt");
			if (strpos($accounts[0],"Verified")!==false) $accounts[0]='';
				else $accounts=array();
			/*array (
				"stonerdude42028@yahoo.com",
				"lestat666@rock.com",
				"scyther1@hotmail.co.uk",
				"matrix@mymatrix.info",
				"dumbledorehpo@hotmail.co.uk",
				"craig-fukin-emm@hotmail.co.uk",
				"lestat555@msn.com",
				);*/ //old stuff, now pulled in
			$merge=explode(",",legacy_get_module_setting('blockedmails','blocker'));
			$accounts = array_merge ($accounts,$merge);
			//thank you explode function...
			$accounts = array_diff ($accounts, array(""));
			foreach ($accounts as $email) {
				$email=str_replace(chr(10),"",$email); //pullurl returns a chr(10) at the end of the line for some reason
				if (strpos($args['email'],$email)!==false) {
					//found one
					if (!legacy_get_module_setting("blockwarn")) { //don't block him if the -warningonly- is active
						$args['blockaccount']=true;
						$msg = array (
							"Sorry, %s, you cannot register on this server due to restrictions that apply to your person. You may petition if you think this is unjust, but normally we have our pretty good reasons to do so.",
							$args['name'],
							);
						$args['msg'] = sprintf_translate($msg);
					}
					if (legacy_get_module_setting('notify')) {
						$text = array (
							"Dear Admin, unfortunately somebody with a blocked email tried to register. Here are all the details you need: `nIP: %s`nName: '%s'`nemail: '%s'`nTime: %s", 
							$_SERVER['REMOTE_ADDR'], 
							$args['name'],
							$args['email'], 
							date("Y-m-d H:i:s"),
							);
						$text = sprintf_translate($text);
						$text = str_replace("`n","\n",$text);
						$subject = legacy_translate_inline("Blocked user tried to register");
						mail(getsetting("gameadminemail","postmaster@localhost.com"),$subject,$text);
					}
				}
			}
			break;
	}
	return $args;
}

function blocker_run(){
}

?>