<?php
//1.5 includes SU_MEGAUSER toggle in grotto so module can remain active and installed
function incentivenewday_getmoduleinfo() {
	$info = array(
		"name"=>"Newday Button - Incentive",
		"author"=>"`\$Inach`0, Server-Wide by `QHunterD",
		"version"=>"1.5h",
		"category"=>"Administrative",
		"download"=>"",
    "settings"=>array(
			"Incentive Newday Button,title",
			"`c`&Do NOT Modify`c,note",
			"on"=>"Module ON?,bool|0",
      ),
	);
	return $info;
}

function incentivenewday_install() {
	module_addhook("shades");
	module_addhook("village");
	module_addhook("valhalla");
  module_addhook("superuser");
	return true;
}

function incentivenewday_uninstall() {
	return true;
}

function incentivenewday_dohook($hookname,$args) {
	global $session;
	$op = httpget('op');
	switch($hookname) {
		case "valhalla":
                                 $on = legacy_get_module_setting("on");
        if ($on == 1){
         legacy_addnav("Other");
                                legacy_addnav("`^Newday - `4Limited Time ONLY","newday.php");
                                }
        break;

		case "shades":
 				$on = legacy_get_module_setting("on");
        if ($on == 1){
         legacy_addnav("Other");
				legacy_addnav("`^Newday - `4Limited Time ONLY","newday.php");
				}
        break;
		case "village":
				$on = legacy_get_module_setting("on");
        if ($on == 1){
        legacy_addnav("Other");
				legacy_addnav("`^Newday - `4Limited Time ONLY","newday.php");
				}
        break;
    case "superuser":
        $on = legacy_get_module_setting("on");
        if ($session['user']['superuser'] & SU_MEGAUSER){
        if ($on == 1){
        legacy_addnav("Toggle Newday");
        legacy_addnav("Disable Newday","runmodule.php?module=incentivenewday&op=off");
        }else{
        if ($on == 0){
        legacy_addnav("Toggle Newday");
        legacy_addnav("Enable Newday","runmodule.php?module=incentivenewday&op=on");
         }
      }
      } 
      break;
    }
	return $args;
}

function incentivenewday_run() {
global $session;
$op = httpget('op');
switch($op){
      case "on";
      legacy_set_module_setting("on",1);
      redirect("superuser.php");
      break;
      case "off";
      legacy_set_module_setting("on",0);
      redirect("superuser.php");
      break;
      page_footer();
}
}
?>