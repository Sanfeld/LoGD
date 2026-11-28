<?php

function raceLycan_getmoduleinfo(
	)
{
	$info = array(
		"name"=>"Race - Lycan",
		"author"=>"Lord Zeus & Twisted & Perelda.",
		"version"=>"1.0",
		"category"=>"Races",
		"settings"=>array(
			"Race Lycan - General Configuration,title",
				"minedeathchance"=>"Chance for race lycan to die in the mines:,range,0,100,1|25",
				"mindk"=>"Required dragon kills before player may obtain race lycan:,int|50",
				"atk-divider"		=>"Attack is divided by this value to give buff?,int|4",
			"Race Lycan - Alignment Configuration,title",
				"alignment-loss"=>"Alignment player will lose on new day:,int|1",
				"Alignment module must be installed and active before players alignment will be effected.,note",
		)
	);
	return $info;
}

function raceLycan_install(
	)
{
	if (!is_module_installed('racevamp') && !is_module_active('racevamp')) {
		output('`$`bWarning`b`0`n');
		output('`$You must install Race - Vamp module before you may use the Race - Lycan module.`0');
		return false;
	} else {
		module_addhook(
			'chooserace');
        module_addhook(
			'setrace');
        module_addhook(
			'charstats');
		module_addhook(
			'newday');
        module_addhook(
			'raceminedeath');
		 return true;
	}
}

function raceLycan_uninstall(
	)
{
	global $session;
	$vname = getsetting('villagename',
		LOCATION_FIELDS);
	$gname = legacy_get_module_setting(
		'villagename');
	db_query('UPDATE ' .
		db_prefix('accounts') . ' ' .
	'SET location=\'' .
		$vname. '\' ' .
	'WHERE location=\'' .
		$gname. '\''
	);
	if ($session['user']['location'] == $gname) {
		$session['user']['location'] = $vname;
	}
	db_query('UPDATE  ' .
		db_prefix('accounts') . ' ' .
	'SET race=\'' .
		RACE_UNKNOWN. '\' ' .
	'WHERE race=\'Lycan\''
	);
	if ($session['user']['race'] == 'Lycan')  {
		$session['user']['race'] = RACE_UNKNOWN;
	}
	return true;
}

function raceLycan_dohook(
	$hookname,
	$args
	)
{
	global $session;
	global $resline;
	$race = 'Lycan';
	if (is_module_active('racevamp')) {
		$city = legacy_get_module_setting('villagename',
			'racevamp');
	} else {
		$city = getsetting('villagename',
			LOCATION_FIELDS); 
	}
	switch ($hookname)
	{
		case 'chooserace':
			if ($session['user']['dragonkills'] < legacy_get_module_setting('mindk'))
			break;
				output('<a href="newday.php?setrace=' .$race.$resline. '">' .
				"The outcast of Lycan's</a>Darkness, `5Watching your prey from the Darkness. `^Lycan`0 `5Hiding in the Darkness watching your prey waiting for the moment to come out and attack.Bein half Vampire and half Werewolf you are  outstandingly strong and feared by everyone.`n`n",true);
				legacy_addnav('Lycan`0',
					'newday.php?setrace=' .$race.$resline);
				legacy_addnav('',
					'newday.php?setrace=' .$race.$resline);
			break;
		case 'setrace':
			if ($session['user']['race'] == $race) {
				output("`#Growing up you remember only being a Vampire. One night, while you were out hunting you were attacked by a dark shadow, only to be bitten while fighting it off. Time went by, and much to your horror, you discovered at the first full moon since being bitten, that you had changed. You now know what you have become and realise just how amazingly strong and powerful you are. You gain extra attack. Your alignment reduces!");
				if (is_module_active('cities')) { 
					if ($session['user']['dragonkills']==0 && $session['user']['age']==0) {
						legacy_set_module_setting('newest-' .$city,
							$session['user']['acctid'],
								'cities');
					}
					legacy_set_module_pref('homecity',
					$city,
						'cities');
						
					$session['user']['location'] = $city;
				}
			}
			break;
		case 'charstats':
			if ($session['user']['race'] == $race) {
				addcharstat('Vital Info');
				addcharstat('Race','Lycan');
			}
			break;
		case 'newday':
			if (is_module_active("alignment")) {
				$alignment = legacy_get_module_pref("alignment","alignment");
				$loss = legacy_get_module_setting("alignment-loss");
				legacy_set_module_pref("alignment",
					legacy_num($alignment) - legacy_num($loss),
						"alignment");
			}							
			if ($session['user']['race'] == $race) { 
				raceLycan_checkcity();
				$attack = $session['user']['attack'];
				$atk_divider = legacy_get_module_setting(
					'atk-divider');
				if ($attack > $atk_divider) {
					$divided = legacy_num($attack)/legacy_num($atk_divider);
				} else {
					$attack = legacy_num($atk_divider)+4;
					$divided = legacy_num($attack)/legacy_num($atk_divider);
				}
				apply_buff('racialbenefit',
					array(
						"name"=>"`@Wrath`0",
						"atkmod"=>"(<attack>?(4+((4+floor($divided))/<attack>)):0)",
						"allowintrain"=>4,
						"allowinpvp"=>4,
						"rounds"=>-4,
					)
				);
			}
			break;
		case 'raceminedeath':
			if ($session['user']['race'] == $race) {
				$args['chance'] = legacy_get_module_setting(
					'minedeathchance');
				$args['racesave'] = 'your strength helps you escape unhurt.`n';
			}
			break;
		default :
	}
	return $args;
}

function RaceLycan_checkcity(
	)
{
	global $session;
	$race = 'Lycan';
	if (is_module_active('racevamp')) {
		$city = legacy_get_module_setting('villagename',
			'racevamp');
	} else {
		$city = getsetting('villagename',
			LOCATION_FIELDS);
	}
	if ($session['user']['race'] == $race && is_module_active('cities')) {
		if (legacy_get_module_pref('homecity','cities') != $city) {
			legacy_set_module_pref('homecity',
				$city,
					'cities');
		}
	}
	return true;
}

function raceLycan_run(
	)
{

}

?>