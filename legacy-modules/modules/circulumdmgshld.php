<?php
function circulumdmgshld_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Damage Shield Reward",
		"description"=>"This gives players the opportunity to acquire an upgradable permanent damage shield buff.",
		"version"=>"1.01",
		  "author"=>"`#Iori, based on Circulum Vitae - Additional Turns by `4Oliver Brendel`0, modified by `!K`%alisiin`# replacing to damageshield",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"settings"=>array(
			"Circulum Vitae Damage Shield - Settings,title",
				"name"=>"Display name of damage shield buff?,| ",
				"dmgshld"=>"Additional damage shield factor each time this reward is chosen?,float|0.5",
				"This value will be multiplied with the player's level,note",
				"train"=>"Allow buff into master fights?,bool|1",
				"pvp"=>"Allow buff into PvPs?,bool|0",
				"maxstack"=>"How many times can this be stacked?,range,1,50,1|5",
			),
		"prefs"=>array(
		    "Circulum Vitae Damage Shield - User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit?,int|0",
			),
		);
    return $info;
}

function circulumdmgshld_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("newday");
	return true;
}

function circulumdmgshld_uninstall() {
  return true;
}

function circulumdmgshld_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(legacy_get_module_pref('stack')>=legacy_get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulumdmgshld',
					'nav'=>legacy_translate_inline('Damage Shield Blessing'),
					'description'=>
						sprintf_translate("`tYou can select to have permanent damage shield after your rebirth. This is permanent and can be improved upon up to %s times! You have already chosen this %s times.",
							legacy_get_module_setting('maxstack'),
							legacy_get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulumdmgshld') {
					legacy_increment_module_pref('stack',1);
				}
				break;
			case "newday":
					if (legacy_get_module_pref('stack')>0) {
						output("`n`n`@For having chosen damage shield in the `1H`!idden `1C`!ave`@, you gain a damage shield buff!`n`n");
						$train = legacy_get_module_setting("train");
						$val = legacy_num(legacy_get_module_pref("stack")) * legacy_num(legacy_get_module_setting("dmgshld"));
						$pvp = legacy_get_module_setting("pvp");
						$name = legacy_get_module_setting("name");
						apply_buff('circulumdmgshld',array(
							"name"=>$name,
							"effectmsg"=>"`i`&You reflect `\${damage} `&damage back at {badguy}`& from the blessing.`0`i",
							"rounds"=>-1,
							"damageshield"=>$val,
							"allowintrain"=>$train,
							"allowinpvp"=>$pvp,
							"schema"=>"module-circulumdmgshld",
						));
					}
				break;
		}
	return $args;
}
?>