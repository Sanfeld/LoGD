<?php

function alignment_getmoduleinfo(){
	$info = array(
		"name"=>"Alignment Core",
		"author"=>"Chris Vorndran<br/>`6Original Script by: `QWebPixie",
		"version"=>"1.82",
		"category"=>"Stat Display",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=64",
		"vertxtloc">"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display the alignment of a character (Evil, Neutral, Good). Certain events in the LotGD universe will affect this alignment.",
		"settings"=>array(
			"Alignment Settings,title",

"saintalign"=>"What number is Saint Alignment,int|99",

				"evilalign"=>"What number is evil alignment,int|33",
				"Any number under the evil number will make the user show up evil. You can use negative numbers.,note",
				"goodalign"=>"What number is good alignment,int|66",

                                "Any number above the saint number will make the user show up Saintly,note",

				"Any number between the good number and saint number will make the user show up good,note",
				"Any number between evil and good number the user shows up neutral,note",
				"display-num"=>"Display a number alongside of the Alignment statement?,bool|1",
			"Maximum/Minimum Settings,title",
				"reset"=>"Reset user's alignment if it goes over/under the maximum/minimum (see below),bool|0",
				"max-num"=>"What is the maximum alignment?,int|100",
				"min-num"=>"What is the minimum alignment?,int|-100",
			"Other Settings,title",
				"shead"=>"What Stat heading does this go under,text|Vital Info",
				"pvp"=>"Does PVP affect Alignment,bool|1",
				"Whether to remove or add is based on a comparison of the warrior's alignment.,note",
				"How much to remove or add is based from the character's level divided by two.,note",
				"In the neutral case it is a 50/50 chance either way. Level is divided by 3 for amount to change.,note",
		),
		"prefs-mounts"=>array(
			"Mount Alignment Settings,title",
			"Please note that this change happens at newday.,note",
			"al"=>"How much does having this mount affect a person's alignment?,int|0",
			"0 This value to disable. You may also set negative numbers.,note",
		),
		"prefs-creatures"=>array(
			"Creature Alignment Settings,title",
			"al"=>"How much does slaying this creature affect a person's alignment?,int|0",
			"0 This value to disable. You may also set negative numbers.,note",
		),
		"prefs"=>array(
		    "Alignment user preferences,title",
			"alignment"=>"Current alignment number,text|none",
		),
	);
	return $info;
}

function alignment_install(){
	module_addhook("biostat");
	module_addhook("charstats");
	module_addhook("newday");
	module_addhook("battle-victory");
    return true;
}

function alignment_uninstall(){
    return true;
}

function alignment_dohook($hookname,$args){
	global $session,$badguy;
	$title = legacy_translate_inline("Alignment");
	$area = legacy_get_module_setting("shead");
        ////line below if fuckup
        $saint = legacy_translate_inline("`^Saint`0");
	$good = legacy_translate_inline("`@Good`0");
	$evil = legacy_translate_inline("`\$Evil`0");
	$neutral = legacy_translate_inline("`6Neutral`0");
	$evilalign = legacy_get_module_setting('evilalign','alignment');
	$goodalign = legacy_get_module_setting('goodalign','alignment');
        ///line below if fuckup
        $saintalign = legacy_get_module_setting('saintalign','alignment');
    switch($hookname){
		case "newday":
			$id = $session['user']['hashorse'];
			if ($id){
				$al = legacy_get_module_objpref("mounts",$id,"al");
				if ($al != ""){
					require_once("modules/alignment/func.php");
					align($al);
				}
			}
			if (legacy_get_module_setting("reset")){
				$max_num = legacy_get_module_setting("max-num");
				$min_num = legacy_get_module_setting("min-num");
				require_once("modules/alignment/func.php");
				$align = get_align();
				if ($align > $max_num){
					set_align($max_num);
				}elseif ($align < $min_num){
					set_align($min_num);
				}
				if ($align == "none"){
set_align(round((legacy_num($max_num) + legacy_num($min_num))/2));
				$align = get_align();
}
			}
			break;
		case "charstats":
			$val = legacy_get_module_pref("alignment");
			$extra = "";
			if (legacy_get_module_setting("display-num")) $extra = "`b$val`b";
			



                        ////////line below if fuckup
if ($val >= $saintalign){
				$color = sprintf("`b%s`b %s",$saint,$extra);
                        }
                       ///////line below if fuckup
if ($val > $goodalign && $val <$saintalign){
				$color = sprintf("`b%s`b %s",$good,$extra);

         		}
			if ($val <= $evilalign){
				$color = sprintf("`b%s`b %s",$evil,$extra);
			}
			if ($val > $evilalign && $val < $goodalign){
				$color = sprintf("`b%s`b %s",$neutral,$extra);
			}
			setcharstat($area,$title,$color);
			break;		
		case "biostat":
			require_once("modules/alignment/func.php");
			$useralign = get_align($args['acctid']);



			/////////line below if fuckup
if ($useralign >= $saintalign) output("`^Alignment: %s`n",$saint);

			/////////line below if fuckup
if ($useralign >= $goodalign && $useralign < $saintalign) output("`^Alignment: %s`n",$good);
			///if ($useralign >= $goodalign) output("`^Alignment: %s`n",$good);
			if ($useralign <= $evilalign) output("`^Alignment: %s`n",$evil);
			if ($useralign > $evilalign && $useralign < $goodalign) output("`^Alignment: %s`n", $neutral);
			break;
		case "battle-victory":
			if ($args['type'] == "pvp" && legacy_get_module_setting("pvp")){
				$ual = legacy_get_module_pref("alignment");
				$al = legacy_get_module_pref("alignment","alignment",$badguy['creatureid']);
				if ($al > $goodalign && $ual < $evilalign){
					$new = round(legacy_num($session['user']['level'])/2);
					output("`n`bYou have smote a good person, and as your are evil... it makes you more evil.`b`0`n");
					require_once("modules/alignment/func.php");
					align("-$new");
				}elseif($al < $evilalign && $ual > $goodalign){
					$new = round(legacy_num($session['user']['level'])/2);
					output("`n`bYou have destroyed an evil person, and as you are good... it makes you more good.`b`0`n");
					require_once("modules/alignment/func.php");
					align("+$new");
				}else{
					switch (e_rand(1,2)){
						case 1:
							$new = round(legacy_num($session['user']['level'])/3);
							output("`n`bYou have destroyed a person... strangely, it makes you more good.`b`0`n");
							require_once("modules/alignment/func.php");
							align("+$new");
							break;
						case 2:
							$new = round(legacy_num($session['user']['level'])/3);
							output("`n`bYou have destroyed a person... strangely, it makes you more evil.`b`0`n");
							require_once("modules/alignment/func.php");
							align("-$new");
							break;
						}
					}
			}
			if ($args['type'] == 'forest' || $args['type'] == 'travel'){
				$id = $badguy['creatureid'];
				$al = legacy_get_module_objpref("creatures",$id,"al");
				if ($al != ""){
					require_once("modules/alignment/func.php");
					align($al);
				}
			}
			break;
	}
	return $args;
}
?>