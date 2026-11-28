<?php
function prefsreset_getmoduleinfo() {
   $info = array(
       "name"=>"Circulum Vitae - Prefs Reset",
      "description"=>"This resets the player's Prefs in selected modules.",
      "version"=>"1.01",
      "author"=>"`!K`%alisiin`#, debugged by Iori.",
      "category"=>"Circulum Vitae",
      "download"=>"Contact Admin",
   );
   return $info;
}

function prefsreset_install() {
   module_addhook("circulum-moduleprefs");
   return true;
}

function prefsreset_uninstall() {
   return true;
}

function prefsreset_dohook($hookname,$args) {
   global $session;
   switch($hookname) {
      case "circulum-moduleprefs":
         $args[] = "quarry";
         $args[] = "lumberyard";
         $args[] = "metalmine";
         $args[] = "secondweapon";
         $args[] = "clanforge";
         $args[] = "academy";
         $args[] = "runes";
         $args[] = "mysticalshop";
         $args[] = "petshop";
         $args[] = "fairydragon";
         $args[] = "alignment";
         $args[] = "orchard";
         $args[] = "hiddenchest";
         $args[] = "jeweler";
         $args[] = "deathdoorpotion";
         $args[] = "dartpotion";
         $args[] = "movepotion";
         $args[] = "oceanquest";
         $args[] = "furniture";
         $args[] = "dwitems";
         $args[] = "bankgems";
         $args[] = "icefishing";
         $args[] = "houses";
         $args[] = "mana";
         $args[] = "specialtyblackmage";
         $args[] = "specialtywhitemage";
         $args[] = "rage";
         $args[] = "specialtylastguard";
         $args[] = "temporal";
         $args[] = "restrack";
         $args[] = "rainbowquest";
         $args[] = "strigoitower";
         $args[] = "trading";
         $args[] = "witchgarden";
         $args[] = "specialtydrunkenmaster";
         $args[] = "specialtyberserker";
         $args[] = "signetsale";
         $args[] = "signetd1";
         $args[] = "signetd2";
         $args[] = "signetd3";
         $args[] = "signetd4";
         $args[] = "signetd5";
         $args[] = "pktrack";
         $args[] = "pkdktrack";
         $args[] = "petra";
         $args[] = "mausoleums";
         $args[] = "penguin";
         $args[] = "notionpotion";
         $args[] = "musicshop";
         $args[] = "monsterkills";
         $args[] = "miniboss";
         $args[] = "masons";
         $args[] = "marriagepotion";
         $args[] = "magicarena";
         $args[] = "keepfavor";
         $args[] = "jonescave";
         $args[] = "jobs";
         $args[] = "healpotions";
         $args[] = "haberdasher";
         $args[] = "dragonpoints";
         $args[] = "dkspent_sitepoints";
         $args[] = "dkspent_savepoints";
         $args[] = "chest";
         $args[] = "arena";
         $args[] = "battlearena";
         $args[] = "abc";
      break;
   }
   return $args;
}
?>