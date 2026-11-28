<?php
//simple example module on how to use the circulum vitae 

function circulum_giveturns_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Additional Turns",
		"description"=>"This gives players the opportunity to start with more turns",
		"version"=>"1.0",
		"author"=>"`4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"http://lotgd-downloads.com",
		"settings"=>array(
			"Circulum Vitae GiveTurns - Preferences,title",
				"maxstack"=>"How many times can this be stacked?,range,1,10,1|5",
				"turns"=>"How many turns should he have more?,int|10",
			),
		"prefs"=>array(
		    "Circulum Vitae GiveTurns- User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit,int|0",
			),
		);
    return $info;
}

function circulum_giveturns_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("newday");
	return true;
}

function circulum_giveturns_uninstall() {
  return true;
}


function circulum_giveturns_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(legacy_get_module_pref('stack')>=legacy_get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulum_giveturns',
					'nav'=>legacy_translate_inline('Additional Turns'),
					'description'=>
						sprintf_translate("`tYou can select to have `\$%s`t more turns every new day after your rebirth. This is permanent and can be stacked up to %s times! You have chosen this already %s times.",
							legacy_get_module_setting('turns'),
							legacy_get_module_setting('maxstack'),
							legacy_get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulum_giveturns') {
					legacy_increment_module_pref('stack',1);
				}
				break;
			case "newday":
				if (legacy_get_module_pref('stack')>0) {
					$turns=((int)legacy_get_module_pref("stack"))*((int)legacy_get_module_setting("turns"));
					output("`n`n`@For having chosen the bonus turns in the `1H`!idden `1C`!ave`@, you get `\$%s`@ extra turns each day!`n`n",$turns);
					$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($turns);
				}
				break;
		}
	return $args;
}

function circulum_giveturns_run()	{
}

?>
