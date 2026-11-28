<?php
//simple example module on how to use the circulum vitae 

function circulum_atk_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Attack Rewards",
		"description"=>"This gives players the opportunity to start with more attack.",
		"version"=>"1.0",
		"author"=>"`#Iori, based on Circulum Vitae - Additional Turns by `4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"settings"=>array(
			"Circulum Vitae Attack - Settings,title",
				"atk"=>"How many additional attack points should be awarded each time?,int|2",
				"maxstack"=>"How many times can this be stacked?,range,1,50,1|5",
			),
		"prefs"=>array(
		    "Circulum Vitae Attack - User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit,int|0",
			),
		);
    return $info;
}

function circulum_atk_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("newday");
	return true;
}

function circulum_atk_uninstall() {
  return true;
}

function circulum_atk_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(legacy_get_module_pref('stack')>=legacy_get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulum_atk',
					'nav'=>legacy_translate_inline('Additional Attack'),
					'description'=>
						sprintf_translate("`tYou can select to have `\$%s`t bonus attack after your rebirth. This is permanent and can be stacked up to %s times! You have chosen this already %s times.",
							legacy_get_module_setting('atk'),
							legacy_get_module_setting('maxstack'),
							legacy_get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulum_atk') {
					legacy_increment_module_pref('stack',1);
				}
				break;
			case "newday":
				if ($session['user']['age']==1) {
					if (legacy_get_module_pref('stack')>0) {
						$atk=((int)legacy_get_module_pref("stack"))*((int)legacy_get_module_setting("atk"));
						output("`n`n`@For having chosen bonus attack points in the `1H`!idden `1C`!ave`@, you gain `\$%s`@ extra attack!`n`n",$atk);
						$session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num($atk);
					}
				}
				break;
		}
	return $args;
}
?>