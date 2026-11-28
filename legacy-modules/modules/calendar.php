<?php
// addnews ready
// translator ready
// mail ready

function calendar_getmoduleinfo(){
	$info = array(
		"name"=>"Calendar",
		"author"=>"JT Traub",
		"version"=>"1.0",
		"category"=>"General",
		"download"=>"core_module",
		"settings"=>array(
			"Calendar Settings,title",
			"monthsperyear"=>"How many months per year,range,1,15,1|13",
			"dayspermonth"=>"How many days per month,range,20,50,1|30",
			"daysperweek"=>"How many days in a week?,range,1,10,1|8",
			"curMonth"=>"What month are we in?,range,1,15,1|",
			"curMonthName"=>"What is the name of current month?,viewonly",
			"curDay"=>"What is the current day of the month?,range,1,50,1|",
			"curWkday"=>"What day of the week is it?|",
			"curWkdayName"=>"What is the name of current weekday?,viewonly",
			"curYear"=>"What is the current year?,int|",
		)
	);
	return $info;
}

function calendar_month($month)
{
	switch($month) {
	case 1: return "Estoran";
	case 2: return "Kodeturselv";
	case 3: return "Saliern";
	case 4: return "Berylin";
	case 5: return "Umbrolo";
	case 6: return "Melloch";
	case 7: return "Morbidan";
	case 8: return "Verdaege";
	case 9: return "Amontille";
	case 10: return "Gwyndri";
	case 11: return "Sithil";
	case 12: return "Pentiori";
	case 13: return "Ornessi";
	case 14: return "Cresnet";
	case 15: return "Fueshner";
	}
}

function calendar_weekday($weekday)
{
	switch($weekday) {
	case 1: return "Erstedaei";
	case 2: return "Kendaei";
	case 3: return "Deimsdaei";
	case 4: return "Jacepdaei";
	case 5: return "Verdaei";
	case 6: return "Komodaei";
	case 7: return "Samodaei";
	case 8: return "Hennudaei";
	case 9: return "Boiisdaei";
	case 10: return "Ghulsdaei";
	}
}

function calendar_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("village-desc");
	module_addhook("changesetting");

	if (!legacy_get_module_setting("curMonth", "calendar")) {
		$month = e_rand(1, 13);
		legacy_set_module_setting("curMonth", $month, "calendar");
		legacy_set_module_setting("curMonthName", calendar_month($month),"calendar");
		legacy_set_module_setting("curDay", e_rand(1, 30), "calendar");
		legacy_set_module_setting("curYear", e_rand(1, 3000), "calendar");
		$wkday = e_rand(1, 8);
		legacy_set_module_setting("curWkday", $wkday, "calendar");
		legacy_set_module_setting("curWkdayName",calendar_weekday($wkday),"calendar");
	}

	return true;
}

function calendar_uninstall(){
	return true;
}

function calendar_dohook($hookname,$args){

	switch($hookname){
	case "changesetting":
		if ($args['module'] != 'calendar') break;
		if ($args['setting'] == 'curWkday') {
			legacy_set_module_setting("curWkdayName", calendar_weekday($args['new']));
		} elseif ($args['setting'] == 'curMonth') {
			legacy_set_module_setting("curMonthName", calendar_month($args['new']));
		}
		break;
	case "newday-runonce":
		$day = legacy_get_module_setting("curDay");
		$month = legacy_get_module_setting("curMonth");
		$year = legacy_get_module_setting("curYear");
		$day++;
		if ($day > legacy_get_module_setting("dayspermonth")) {
			$day = 1;
			$month++;
			if ($month > legacy_get_module_setting("monthsperyear")) {
				$month = 1;
				$year++;
			}
		}
		legacy_set_module_setting("curDay", $day);
		legacy_set_module_setting("curMonth", $month);
		legacy_set_module_setting("curMonthName", calendar_month($month));
		legacy_set_module_setting("curYear", $year);
		$wkday = legacy_get_module_setting("curWkday");
		$wkday++;
		if ($wkday > legacy_get_module_setting("daysperweek")) $wkday = 1;
		legacy_set_module_setting("curWkday", $wkday);
		legacy_set_module_setting("curWkdayName", calendar_weekday($wkday));
		break;
	case "newday":
		output("`^Today is `#%s`^, `#%s %s`^ in the year `#%s`^.`n",
			legacy_get_module_setting("curWkdayName"), legacy_get_module_setting("curDay"),
			legacy_get_module_setting("curMonthName"), legacy_get_module_setting("curYear"));
		break;
	case "village-desc":
		if (array_key_exists('calendar', $args) && $args['calendar']) {
			tlschema($args['schemas']['calendar']);
			$msg = legacy_translate_inline($args['calendar']);
			tlschema();
		} else {
			$msg = legacy_translate_inline("`&A passerby remarks that today is `^%s`&, `^%s %s`& in the year `^%s`&.`n");
		}
		output_notl($msg, legacy_get_module_setting("curWkdayName"),
			legacy_get_module_setting("curDay"), legacy_get_module_setting("curMonthName"),
			legacy_get_module_setting("curYear"));
		break;
	}	
	
	return $args;
}
	
function calendar_runevent($type){
}

function calendar_run(){
}

?>
