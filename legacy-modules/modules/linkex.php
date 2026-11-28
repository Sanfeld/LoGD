<?php
require_once("lib/sanitize.php");
				
function linkex_getmoduleinfo(){
	$info = array(
		"name"=>"Link Exchange",
		"version"=>"1.5",
		"author"=>"`!`bRolland`b`0",
		"category"=>"Administrative",
		"allowanonymous"=>true,
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1317",
		"settings"=>array(
		  "Link Exchange Nav Settings,title",
        "home"=>"Display Link Exchange nav on homepage?,bool|0",
        "homenav"=>"Display Link Exchange nav on the home page under what nav section header?,text|Other Info",
        "village"=>"Display Link Exchange nav in villages?,bool|0",
        "villagenav"=>"Display Link Exchange nav in villages village under what nav section header?,text|Other",
        "shades"=>"Display Link Exchange nav in shades?,bool|0",
        "shadesnav"=>"Display Link Exchange nav on the home page under what nav section header?,text|Other Info",
      "Link One,title",
        "show1"=>"Display link on Link Exchange page?,bool|0",
        "showb1"=>"Display banner with this link?,bool|0",
        "title1"=>"Wesite Name:,text|",
        "url1"=>"Website URL:,text|",
        "banner1"=>"Banner URL:,text|",
        "desc1"=>"Short description of site:,textarea|",
      "Link Two,title",
        "show2"=>"Display link on Link Exchange page?,bool|0",
        "showb2"=>"Display banner with this link?,bool|0",
        "title2"=>"Wesite Name:,text|",
        "url2"=>"Website URL:,text|",
        "banner2"=>"Banner URL:,text|",
        "desc2"=>"Short description of site:,textarea|",
      "Link Three,title",
        "show3"=>"Display link on Link Exchange page?,bool|0",
        "showb3"=>"Display banner with this link?,bool|0",
        "title3"=>"Wesite Name:,text|",
        "url3"=>"Website URL:,text|",
        "banner3"=>"Banner URL:,text|",
        "desc3"=>"Short description of site:,textarea|",
      "Link Four,title",
        "show4"=>"Display link on Link Exchange page?,bool|0",
        "showb4"=>"Display banner with this link?,bool|0",
        "title4"=>"Wesite Name:,text|",
        "url4"=>"Website URL:,text|",
        "banner4"=>"Banner URL:,text|",
        "desc4"=>"Short description of site:,textarea|",
      "Link Five,title",
        "show5"=>"Display link on Link Exchange page?,bool|0",
        "showb5"=>"Display banner with this link?,bool|0",
        "title5"=>"Wesite Name:,text|",
        "url5"=>"Website URL:,text|",
        "banner5"=>"Banner URL:,text|",
        "desc5"=>"Short description of site:,textarea|",
      "Link Six,title",
        "show6"=>"Display link on Link Exchange page?,bool|0",
        "showb6"=>"Display banner with this link?,bool|0",
        "title6"=>"Wesite Name:,text|",
        "url6"=>"Website URL:,text|",
        "banner6"=>"Banner URL:,text|",
        "desc6"=>"Short description of site:,textarea|",
      "Link Seven,title",
        "show7"=>"Display link on Link Exchange page?,bool|0",
        "showb7"=>"Display banner with this link?,bool|0",
        "title7"=>"Wesite Name:,text|",
        "url7"=>"Website URL:,text|",
        "banner7"=>"Banner URL:,text|",
        "desc7"=>"Short description of site:,textarea|",
      "Link Eight,title",
        "show8"=>"Display link on Link Exchange page?,bool|0",
        "showb8"=>"Display banner with this link?,bool|0",
        "title8"=>"Wesite Name:,text|",
        "url8"=>"Website URL:,text|",
        "banner8"=>"Banner URL:,text|",
        "desc8"=>"Short description of site:,textarea|",
      "Link Nine,title",
        "show9"=>"Display link on Link Exchange page?,bool|0",
        "showb9"=>"Display banner with this link?,bool|0",
        "title9"=>"Wesite Name:,text|",
        "url9"=>"Website URL:,text|",
        "banner9"=>"Banner URL:,text|",
        "desc9"=>"Short description of site:,textarea|",
      "Link Ten,title",
        "show10"=>"Display link on Link Exchange page?,bool|0",
        "showb10"=>"Display banner with this link?,bool|0",
        "title10"=>"Wesite Name:,text|",
        "url10"=>"Website URL:,text|",
        "banner10"=>"Banner URL:,text|",
        "desc10"=>"Short description of site:,textarea|",

		),
	);
	return $info;
}
function linkex_install(){
	module_addhook("footer-home");
	module_addhook("village");
	module_addhook("shades");
	return true;
}
function linkex_uninstall(){
	return true;
}
function linkex_dohook($hookname,$args){
$home=legacy_get_module_setting("home");
$village=legacy_get_module_setting("village");
$shades=legacy_get_module_setting("shades");
$homenav=legacy_get_module_setting("homenav");
$villagenav=legacy_get_module_setting("villagenav");
$shadesnav=legacy_get_module_setting("shadesnav");
	switch($hookname){		
		case "footer-home":
				if ($home == 1) {
			legacy_addnav("$homenav");
			legacy_addnav("Link Exchange","runmodule.php?module=linkex&op=home");
		}
		break;
		case "village":
				if ($village == 1) {
			legacy_addnav("$villagenav");
			legacy_addnav("Link Exchange","runmodule.php?module=linkex&op=village");
		}
		break;
		case "shades":
				if ($shades == 1) {
			legacy_addnav("$shadesnav");
			legacy_addnav("Link Exchange","runmodule.php?module=linkex&op=shades");
		}
		break;
	}
	return $args;
}
function linkex_run(){
page_header("Link Exchange");
$show1=legacy_get_module_setting("show1");
$showb1=legacy_get_module_setting("showb1");
$title1=legacy_get_module_setting("title1");
$url1=legacy_get_module_setting("url1");
$banner1=legacy_get_module_setting("banner1");
$desc1=legacy_get_module_setting("desc1");
$alt1 = legacy_color_sanitize(legacy_get_module_setting("title1"));
$show2=legacy_get_module_setting("show2");
$showb2=legacy_get_module_setting("showb2");
$title2=legacy_get_module_setting("title2");
$url2=legacy_get_module_setting("url2");
$banner2=legacy_get_module_setting("banner2");
$desc2=legacy_get_module_setting("desc2");
$alt2 = legacy_color_sanitize(legacy_get_module_setting("title2"));
$show3=legacy_get_module_setting("show3");
$showb3=legacy_get_module_setting("showb3");
$title3=legacy_get_module_setting("title3");
$url3=legacy_get_module_setting("url3");
$banner3=legacy_get_module_setting("banner3");
$desc3=legacy_get_module_setting("desc3");
$alt3 = legacy_color_sanitize(legacy_get_module_setting("title3"));
$show4=legacy_get_module_setting("show4");
$showb4=legacy_get_module_setting("showb4");
$title4=legacy_get_module_setting("title4");
$url4=legacy_get_module_setting("url4");
$banner4=legacy_get_module_setting("banner4");
$desc4=legacy_get_module_setting("desc4");
$alt4 = legacy_color_sanitize(legacy_get_module_setting("title4"));
$show5=legacy_get_module_setting("show5");
$showb5=legacy_get_module_setting("showb5");
$title5=legacy_get_module_setting("title5");
$url5=legacy_get_module_setting("url5");
$banner5=legacy_get_module_setting("banner5");
$desc5=legacy_get_module_setting("desc5");
$alt5 = legacy_color_sanitize(legacy_get_module_setting("title5"));
$show6=legacy_get_module_setting("show6");
$showb6=legacy_get_module_setting("showb6");
$title6=legacy_get_module_setting("title6");
$url6=legacy_get_module_setting("url6");
$banner6=legacy_get_module_setting("banner6");
$desc6=legacy_get_module_setting("desc6");
$alt6 = legacy_color_sanitize(legacy_get_module_setting("title6"));
$show7=legacy_get_module_setting("show7");
$showb7=legacy_get_module_setting("showb7");
$title7=legacy_get_module_setting("title7");
$url7=legacy_get_module_setting("url7");
$banner7=legacy_get_module_setting("banner7");
$desc7=legacy_get_module_setting("desc7");
$alt7 = legacy_color_sanitize(legacy_get_module_setting("title7"));
$show8=legacy_get_module_setting("show8");
$showb8=legacy_get_module_setting("showb8");
$title8=legacy_get_module_setting("title8");
$url8=legacy_get_module_setting("url8");
$banner8=legacy_get_module_setting("banner8");
$desc8=legacy_get_module_setting("desc8");
$alt8 = legacy_color_sanitize(legacy_get_module_setting("title8"));
$show9=legacy_get_module_setting("show9");
$showb9=legacy_get_module_setting("showb9");
$title9=legacy_get_module_setting("title9");
$url9=legacy_get_module_setting("url9");
$banner9=legacy_get_module_setting("banner9");
$desc9=legacy_get_module_setting("desc9");
$alt9 = legacy_color_sanitize(legacy_get_module_setting("title9"));
$show10=legacy_get_module_setting("show10");
$showb10=legacy_get_module_setting("showb10");
$title10=legacy_get_module_setting("title10");
$url10=legacy_get_module_setting("url10");
$banner10=legacy_get_module_setting("banner10");
$desc10=legacy_get_module_setting("desc10");
$alt10 = legacy_color_sanitize(legacy_get_module_setting("title10"));

$op=httpget('op');
  		if ($op=="home"){
legacy_addnav("Login Page","home.php");
}
  		if ($op=="village"){
villagenav();
}
  		if ($op=="shades"){
legacy_addnav("Return to the Shades","shades.php");
}

  		if ($show1 == 1){
output("<a href='$url1' target='_blank'><strong>$title1</strong></a>",true);
output("<br>`0  -  $desc1<br>`0",true);
  		if ($showb1 == 1){
legacy_rawoutput("<div><a href=\"$url1\" target=\"_blank\"><IMG SRC=\"$banner1\" align=\"left\" alt=\"$alt1\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show2 == 1){
output("<br><br><br><br><br><a href='$url2' target='_blank'><strong>$title2</strong></a>",true);
output("<br>`0  -  $desc2<br>`0",true);
  		if ($showb2 == 1){
legacy_rawoutput("<div><a href=\"$url2\" target=\"_blank\"><IMG SRC=\"$banner2\" align=\"left\" alt=\"$alt2\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show3 == 1){
output("<br><br><br><br><br><a href='$url3' target='_blank'><strong>$title3</strong></a>",true);
output("<br>`0  -  $desc3<br>`0",true);
  		if ($showb3 == 1){
legacy_rawoutput("<div><a href=\"$url3\" target=\"_blank\"><IMG SRC=\"$banner3\" align=\"left\" alt=\"$alt3\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show4 == 1){
output("<br><br><br><br><br><a href='$url4' target='_blank'><strong>$title4</strong></a>",true);
output("<br>`0  -  $desc4<br>`0",true);
  		if ($showb4 == 1){
legacy_rawoutput("<div><a href=\"$url4\" target=\"_blank\"><IMG SRC=\"$banner4\" align=\"left\" alt=\"$alt4\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show5 == 1){
output("<br><br><br><br><br><a href='$url5' target='_blank'><strong>$title5</strong></a>",true);
output("<br>`0  -  $desc5<br>",true);
  		if ($showb5 == 1){
legacy_rawoutput("<div><a href=\"$url5\" target=\"_blank\"><IMG SRC=\"$banner5\" align=\"left\" alt=\"$alt5\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show6 == 1){
output("<br><br><br><br><br><a href='$url6' target='_blank'><strong>$title6</strong></a>",true);
output("<br>`0  -  $desc6<br>`0",true);
  		if ($showb6 == 1){
legacy_rawoutput("<div><a href=\"$url6\" target=\"_blank\"><IMG SRC=\"$banner6\" align=\"left\" alt=\"$alt6\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show7 == 1){
output("<br><br><br><br><br><a href='$url7' target='_blank'><strong>$title7</strong></a>",true);
output("<br>`0  -  $desc7<br>`0",true);
  		if ($showb7 == 1){
legacy_rawoutput("<div><a href=\"$url7\" target=\"_blank\"><IMG SRC=\"$banner7\" align=\"left\" alt=\"$alt7\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show8 == 1){
output("<br><br><br><br><br><a href='$url8' target='_blank'><strong>$title8</strong></a>",true);
output("<br>`0  -  $desc8<br>`0",true);
  		if ($showb8 == 1){
legacy_rawoutput("<div><a href=\"$url8\" target=\"_blank\"><IMG SRC=\"$banner8\" align=\"left\" alt=\"$alt8\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show9 == 1){
output("<br><br><br><br><br><a href='$url9' target='_blank'><strong>$title9</strong></a>",true);
output("<br>`0  -  $desc9<br>`0",true);
  		if ($showb9 == 1){
legacy_rawoutput("<div><a href=\"$url9\" target=\"_blank\"><IMG SRC=\"$banner9\" align=\"left\" alt=\"$alt9\" border=\"0\"></a><br><br><br></div>");
}
}
  		if ($show10 == 1){
output("<br><br><br><br><br><a href='$url10' target='_blank'><strong>$title10</strong></a>",true);
output("<br>`0  -  $desc10<br>`0",true);
  		if ($showb10 == 1){
legacy_rawoutput("<div><a href=\"$url10\" target=\"_blank\"><IMG SRC=\"$banner10\" align=\"left\" alt=\"$alt10\" border=\"0\"></a></div>");
}
}
page_footer();
}
?>