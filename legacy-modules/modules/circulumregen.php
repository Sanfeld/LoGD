<?php
function circulumregen_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Regen Buff Reward",
		"description"=>"This gives players the opportunity to acquire an upgradable permanent regen buff.",
		"version"=>"1.0",
		"author"=>"`#Iori, based on Circulum Vitae - Additional Turns by `4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"settings"=>array(
			"Circulum Vitae Regen - Settings,title",
				"name"=>"Display name of regen buff?,| ",
				"regen"=>"Additional regen factor each time this reward is chosen?,float|0.5",
				"This value will be multiplied with the player's level,note",
				"train"=>"Allow buff into master fights?,bool|1",
				"pvp"=>"Allow buff into PvPs?,bool|0",
				"maxstack"=>"How many times can this be stacked?,range,1,50,1|5",
			),
		"prefs"=>array(
		    "Circulum Vitae Attack - User prefs,title",
				"stack"=>"Number of CVs the player has chosen this benefit?,int|0",
				"regenval"=>",hidden|0",
			),
		);
    return $info;
}

function circulumregen_install() {
	module_addhook("circulum-items");
	module_addhook("circulum-chosen");
	module_addhook("newday");
	return true;
}

function circulumregen_uninstall() {
  return true;
}

function circulumregen_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-items":
				$isactive=(legacy_get_module_pref('stack')>=legacy_get_module_setting('maxstack')?0:1);
				$args[]=array(
					'modulename'=>'circulumregen',
					'nav'=>legacy_translate_inline('Restoration Blessing'),
					'description'=>
						sprintf_translate("`tYou can select to have permanent restoration after your rebirth. This is permanent and can be improved upon up to %s times! You have already chosen this %s times.",
							legacy_get_module_setting('maxstack'),
							legacy_get_module_pref('stack')
							),
					'active'=>$isactive,
					);
				break;
			case "circulum-chosen":
				if ($args['chosen']==='circulumregen') {
					legacy_increment_module_pref('stack',1);
				}
				break;
			case "newday":
					if (legacy_get_module_pref('stack')>0) {
						//Need to convert the regen setting to a pref for dynamic buffs
						legacy_set_module_pref("regenval",legacy_get_module_setting("regen"));
						$regenval = legacy_get_module_pref("regenval");
						output("`n`n`@For having chosen restoration in the `1H`!idden `1C`!ave`@, you gain a regeneration buff!`n`n");
						$train = legacy_get_module_setting("train");
						$pvp = legacy_get_module_setting("pvp");
						$name = legacy_get_module_setting("name");
						apply_buff('circulumregen',array(
							"name"=>$name,
							"effectmsg"=>"`i`&You recover `@{damage} `&hitpoints from the blessing.`0`i",
							"rounds"=>-1,
							"regen"=>"round(<circulumregen|stack>*<circulumregen|regenval>*<level>)",
							"allowintrain"=>$train,
							"allowinpvp"=>$pvp,
							"schema"=>"module-circulumregen",
						));
					}
				break;
		}
	return $args;
}
?>