<?php
//simple example module on how to use the circulum vitae 

function circulum_def_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Defense Rewards",
		"description"=>"This gives players the opportunity to start with more defense.",
		"version"=>"1.0",
		"author"=>"Iori, based on Circulum Vitae - Additional Turns by `4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"settings"=>array(
			"Circulum Vitae Defense - Settings,title",
				"def"=>"How many additional defense points should be awarded each time?,int|2",
				"maxstack"=>"How many times can this be stacked?,range,1,50,1|5",
			),
		"prefs"=>array(
		    "Circulum Vitae Defense - User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit,int|0",
			),
		);
    return $info;
}

function circulum_def_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("newday");
	return true;
}

function circulum_def_uninstall() {
  return true;
}

function circulum_def_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(legacy_get_module_pref('stack')>=legacy_get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulum_def',
					'nav'=>legacy_translate_inline('Additional Defense'),
					'description'=>
						sprintf_translate("`tYou can select to have `\$%s`t bonus defense after your rebirth. This is permanent and can be stacked up to %s times! You have chosen this already %s times.",
							legacy_get_module_setting('def'),
							legacy_get_module_setting('maxstack'),
							legacy_get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulum_def') {
					legacy_increment_module_pref('stack',1);
				}
				break;
			case "newday":
				if ($session['user']['age']==1) {
					if (legacy_get_module_pref('stack')>0) {
						$def=((int)legacy_get_module_pref("stack"))*((int)legacy_get_module_setting("def"));
						output("`n`n`@For having chosen bonus defense points in the `1H`!idden `1C`!ave`@, you gain `\$%s`@ extra defense!`n`n",$def);
						$session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num($def);
					}
				}
				break;
		}
	return $args;
}
?>