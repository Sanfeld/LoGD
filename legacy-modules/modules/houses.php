<?php 
require_once "common.php";
function houses_getmoduleinfo(){
        $info = array(
        "name"=>"Houses",
        "author"=>"`b`&Ka`6laza`&ar`b`6, minor fixes by `%K`!alisiin`0",
        "version"=>"1.0",
        "category"=>"Not Releasable",
        "download" => "http://dragonprime.net/index.php?module=Downloads;catd=11",
        "description"=>"Houses",
        "settings"=>array(
        "Houses Settings,title",
        "houseloc"=>"Where do the Houses appear,location|".getsetting("villagename", LOCATION_FIELDS),
        "The base cost will multiply *3 5 and 15 respectively for purchases - for all available set the base dk to 0,note",
        "hw"=>"Base wood to buy house,int|5",
        "hs"=>"Base stone to buy house,int|2",
        "hdk"=>"Base dk limit,int|5",
        "cg"=>"Gold Cost for closet,int|1000",
        "cge"=>"Gem Cost for closet,int|5",
        "cabg"=>"Gold Cost for cabinet,int|1000",
        "cabge"=>"Gem Cost for cabinet,int|5",
        "lardg"=>"Gold Cost for larder,int|1000",
        "lardge"=>"Gem Cost for larder,int|5",
        "nightg"=>"Gold Cost for nightstand,int|1000",
        "nightge"=>"Gem Cost for nightstand,int|5",
        "boxg"=>"Gold Cost for strongbox,int|1000",
	"boxge"=>"Gem Cost for strongbox,int|5",
	"armg"=>"Gold Cost for armoire,int|1000",
	"armge"=>"Gem Cost for armoire,int|5",
        ),
        "prefs"=>array(
				"Houses Prefs,title",
				"own"=>"house owned and type,enum,0,none,1,Farmhouse,2,Townhouse,3,Manor,4,Castle,|0",
				"houseid"=>"house visiting id,int",
				"House Gold/Gems,title",
				"gold"=>"Amount of gold in this users house,int|0",
				"gems"=>"Amount of gems in this users house,int|0",
				"These are for coding purposes only,note",
				"Closet,title",
				"closet"=>"Does this user have a closet?,bool|0",
				"closweap" => "Weapon in closet, int|Fists",
				"closweapdam" => "Weapon in closet damage, int|",
				"closweapval" =>"Weapon in closet value, int|",
				"closarm" => "Armor in closet, int|t-shirt",
				"closarmdef" => "Armor in closet defense, int|",
				"closarmval" =>"Armor in closet value, int|",
				"weaponcloset"=>"Weapon added to closet, int|Fists",
				"weaponclosetdamage"=>"Weapon added to closet damage, int|",
				"weaponclosetvalue"=>"Value of weapon added to closet, int|",
				"armorcloset"=>"Armor added to closet, int|t-shirt",
				"armorclosetdefense"=>"Armor added to closet defense, int|",
				"armorclosetvalue"=>"Value of armor added to closet, int|",
				"Cabinet,title",
				"cabinet"=>"Does this user have a cabinet?,bool|0",
				"cabitem3"=>"How many `^Felix Felicitas`0 are stored in Cabinet, int|",
				"cabitem12"=>"How many `\$Red Bull`0 are stored in Cabinet, int|",
				"cabitem13"=>"How many `!Water of Life`0 are stored in Cabinet, int|",
				"cabitem14"=>"How many `#Moon Dew`0 are stored in Cabinet, int|",
				"cabitem25"=>"How many `QTorment Tonic`0 are stored in Cabinet, int|",
				"cabitem26"=>"How many `\$Draft `qof Living `\$Death`0 are stored in Cabinet, int|",
				"cabitem31"=>"How many `!Elixir of Intelligence`0 are stored in Cabinet, int|",
				"cabitem53"=>"How many `\$Qu`Qick `^Shot`0 are stored in Cabinet, int|",
				"cabitem54"=>"How many `@F`^i`@zz`^y L`@i`^f`@t`0 are stored in Cabinet, int|",
				"cabitem55"=>"How many `^Star Mist`0 are stored in Cabinet, int|",
				"cabitem57"=>"How many `#Ae`&ther`0 are stored in Cabinet, int|",
				"cabitem58"=>"How many `vTurbo `#Ae`&ther`0 are stored in Cabinet, int|",
				"cabitemtot"=>"How many total items are stored in Cabinet, int|",
				"Larder,title",
				"larder"=>"Does this user have a larder?,bool|0",
				"larditem16"=>"How many `2Herbs`0 are stored in Larder, int|",
				"larditem17"=>"How many `%Pet Food`0 are stored in Larder, int|",
				"larditem18"=>"How many `QFeed Bag`0 are stored in Larder, int|",
				"larditem19"=>"How many `2Fairy Dragon Food`0 are stored in Larder, int|",
				"larditem20"=>"How many `QT`&r`qa`&i`2l `&M`Qi`&x`0 are stored in Larder, int|",
				"larditem22"=>"How many `3Potion of Protection`0 are stored in Larder, int|",
				"larditem23"=>"How many `\$Fruit of Fury`0 are stored in Larder, int|",
				"larditemtot"=>"How many total items are stored in Larder, int|",
				"Nightstand,title",
				"nightstand"=>"Does this user have a nightstand?,bool|0",
				"nightitem33"=>"How many `QO`&r`)e `QVou`&ch`)er`0 are stored in Nightstand, int|",
				"nightitem34"=>"How many `4L`6u`4m`6b`4e`6r `4Vou`6cher`0 are stored in Nightstand, int|",
				"nightitem35"=>"How many `&S`)t`&o`)n`&e Vo`)uch`&er`0 are stored in Nightstand, int|",
				"nightitem36"=>"How many `%Ruins `6Voucher`0 are stored in Nightstand, int|",
				"nightitem37"=>"How many `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`0 are stored in Nightstand, int|",
				"nightitem38"=>"How many `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`0 are stored in Nightstand, int|",
				"nightitem43"=>"How many `^Lucky Dip `@Voucher`0 are stored in Nightstand, int|",
				"nightitem44"=>"How many `%Jewel `^Voucher`0 are stored in Nightstand, int|",
				"nightitem49"=>"How many `\$PVP Voucher`0 are stored in Nightstand, int|",
				"nightitem50"=>"How many `qBread `4Voucher`0 are stored in Nightstand, int|",
				"nightitem65"=>"How many `@Search Voucher`0 are stored in Nightstand, int|",
				"nightitem66"=>"How many `#Old House Pass`0 are stored in Nightstand, int|",
				"nightitem67"=>"How many `7Jail Pass`0 are stored in Nightstand, int|",
				"nightitem68"=>"How many `4Armor Pass`0 are stored in Nightstand, int|",
				"nightitem69"=>"How many `%Heidi Pass`0 are stored in Nightstand, int|",
				"nightitem70"=>"How many `6Stables Pass`0 are stored in Nightstand, int|",
				"nightitem71"=>"How many `QHOF Pass`0 are stored in Nightstand, int|",
				"nightitem72"=>"How many `LDocks Pass`0 are stored in Nightstand, int|",
				"nightitem99"=>"How many `!Master Rematch`0 are stored in Nightstand, int|",
				"nightitem104"=>"How many `tSpanking `6Voucher`0 are stored in Nightstand, int|",
				"nightitemtot"=>"How many total items are stored in Nightstand, int|",
				"Strongbox,title",
				"strongbox"=>"Does this user have a strongbox?,bool|0",
				"boxitem79"=>"How many `RCharm Certificate`0 are stored in Strongbox, int|",
				"boxitem81"=>"How many `4Battle Certificate`0 are stored in Strongbox, int|",
				"boxitem82"=>"How many `3Defense Certificate`0 are stored in Strongbox, int|",
				"boxitem83"=>"How many `@Apothecary Pass`0 are stored in Strongbox, int|",
				"boxitem84"=>"How many `VWisdom Certificate`0 are stored in Strongbox, int|",
				"boxitem87"=>"How many `\$Favor Certificate`0 are stored in Strongbox, int|",
				"boxitem88"=>"How many `7Death Certificate`0 are stored in Strongbox, int|",
				"boxitem89"=>"How many `GStamina Certificate`0 are stored in Strongbox, int|",
				"boxitem90"=>"How many `^Gold Mining Certificate`0 are stored in Strongbox, int|",
				"boxitem91"=>"How many `%Gem Mining Certificate`0 are stored in Strongbox, int|",
				"boxitem92"=>"How many `EPVP Certificate`0 are stored in Strongbox, int|",
				"boxitem93"=>"How many `2Travel Certificate`0 are stored in Strongbox, int|",
				"boxitem94"=>"How many `QValor Certificate`0 are stored in Strongbox, int|",
				"boxitem95"=>"How many `&Ethics Certificate`0 are stored in Strongbox, int|",
				"boxitem96"=>"How many `LTactics Certificate`0 are stored in Strongbox, int|",
				"boxitem97"=>"How many `#Fensalir Pass`0 are stored in Strongbox, int|",
				"boxitem102"=>"How many `^M`Gistress `QBattle `tCertificate`0 are stored in Strongbox, int|",
				"boxitemtot"=>"How many total items are stored in Strongbox, int|",
				"Armoire,title",
				"armoire"=>"Does this user have a armoire?,bool|0",
				"armitem15"=>"How many `@Mistletoe Arrow`0`0 are stored in Armoire, int|",
				"armitem27"=>"How many `%K`!ujitai `%T`!hrowing `%S`!tars`0 are stored in Armoire, int|",
				"armitem30"=>"How many `\$De`4a`\$th `4D`\$ar`4t`\$s`0 are stored in Armoire, int|",
				"armitem39"=>"How many `%Sweet `&Tooth`0 are stored in Armoire, int|",
				"armitem45"=>"How many `&Skeleton `^Key`0 are stored in Armoire, int|",
				"armitem46"=>"How many `QMeal `\$Ticket`0 are stored in Armoire, int|",
				"armitem47"=>"How many `QCarving Certificate`0 are stored in Armoire, int|",
				"armitem48"=>"How many `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`0 are stored in Armoire, int|",
				"armitem74"=>"How many `6Tardis Token`0 are stored in Armoire, int|",
				"armitem108"=>"How many `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`0 are stored in Armoire, int|",
				"armitem109"=>"How many `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`0 are stored in Armoire, int|",
				"armitem110"=>"How many `GPruning `7Shears`0 are stored in Armoire, int|",
				"armitem111"=>"How many `tFine-Grain Sand`0 are stored in Armoire, int|",
				"armitemtot"=>"How many total items are stored in Armoire, int|",
		),
		);
        return $info;
}
function houses_install(){
	module_addhook("biostat");
	module_addhook("village");
	module_addhook("changesetting");
	return true;
}
function houses_uninstall(){
	return true;
}
function houses_dohook($hookname,$args){
	global $session;
  switch($hookname){
	  case "biostat":
  	  $char = httpget('char');
      $sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE login='$char'";
      $res = db_query($sql);
      $row = db_fetch_assoc($res);
      $id = $row['acctid'];
      $house = legacy_get_module_pref("own","houses",$id);
      if($house>0){
	      if ($house==1){
		      $house1="farmhouse";
	      }elseif ($house==2){
		      $house1="townhouse";
	      }elseif ($house==3){
		      $house1="manor";
	      }elseif ($house==4){
		      $house1="castle";
	      }
	  	  output("%s `^is the proud owner of a $house1`n",$args['name']);
      }
      break;
     case "changesetting":
     	if ($args['setting'] == "villagename") {
				if ($args['old'] == legacy_get_module_setting("houseloc")) {
				legacy_set_module_setting("houseloc", $args['new']);
				}
			}
     break;
     case "village":
     if ($session['user']['location'] == legacy_get_module_setting("houseloc")){
			tlschema($args['schemas']['marketnav']);
		    legacy_addnav($args['marketnav']);
			tlschema();
     legacy_addnav("Real Estate","runmodule.php?module=houses&op=office");
}
     if (legacy_get_module_pref("own")<>0){
	   	if ($session['user']['location'] == legacy_get_module_setting("houseloc")){
				tlschema($args['schemas']['fightnav']);
		    legacy_addnav($args['fightnav']);
				tlschema();
                    legacy_addnav("`#My House","runmodule.php?module=houses&op=house");
	     	
}
     	}
     break;
		}
    return $args;
}
function houses_run(){
	global $session;
	page_header("Houses");
	$op=httpget('op');
	$ht=legacy_get_module_pref("own");
	$dk=$session['user']['dragonkills'];
	$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
	$w=$allprefs['squares'];
    $allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
	$s=$allprefs2['blocks'];
	$gold=legacy_get_module_pref("gold");
	$gems=legacy_get_module_pref("gems");
	$id=$session['user']['acctid'];
	$hw=legacy_get_module_setting("hw");
	$hs=legacy_get_module_setting("hs");
	$hdk=legacy_get_module_setting("hdk");
	$cg=legacy_get_module_setting("cg");
	$cge=legacy_get_module_setting("cge");
	$cabg=legacy_get_module_setting("cabg");
	$cabge=legacy_get_module_setting("cabge");
	$lardg=legacy_get_module_setting("lardg");
	$lardge=legacy_get_module_setting("lardge");
	$nightg=legacy_get_module_setting("nightg");
	$nightge=legacy_get_module_setting("nightge");
	$boxg=legacy_get_module_setting("boxg");
	$boxge=legacy_get_module_setting("boxge");
	$armg=legacy_get_module_setting("armg");
	$armge=legacy_get_module_setting("armge");
	if ($ht==1) $house="Farmhouse";if($ht==2) $house="Townhouse";if($ht==3) $house="Manor";if($ht==4) $house="Castle";if ($ht==5) $house="`$ W`2illow`$ T`@ree";
	if ($op=="office"){
		output("Welcome to the Estates, would you like to purchase a House, or perhaps upgrade the one you already have?");
		output(" We have the following available:");
		output_notl("`n`n");
		output("`qFarmhouses - %s squares of wood, %s blocks of stone (%s dragon kills)",$hw,$hs,$hdk);
		output_notl("`n`n");
		output("`4Townhouses - %s squares of wood and %s blocks of stone (Limit %s dragonkills)",(legacy_num($hw)*3),(legacy_num($hs)*3),(legacy_num($hdk)+20));
		output_notl("`n`n");
		output("`6Manors - %s squares of wood and %s blocks of stone (%s dragon kills)",(legacy_num($hw)*5),(legacy_num($hs)*5),(legacy_num($hdk)+35));
		output_notl("`n`n");
		output("`&Castles - %s squares of wood and %s blocks of stone (Limit %s dragonkills)",(legacy_num($hw)*15),(legacy_num($hs)*15),(legacy_num($hdk)+50));
		output_notl("`n`n`0");
		if ($ht<1){
			if ($dk>=$hdk){
				legacy_addnav("Build Farmhouse","runmodule.php?module=houses&op=farmhouse");
			}
			if ($dk>=(legacy_num($hdk)+20)){
				legacy_addnav("Build Townhouse","runmodule.php?module=houses&op=townhouse");
			}
			if ($dk>=(legacy_num($hdk)+35)){
				legacy_addnav("Build Manor","runmodule.php?module=houses&op=manor");
			}
			if ($dk>=(legacy_num($hdk)+50)){
				legacy_addnav("Build Castle","runmodule.php?module=houses&op=castle");
			}
		}else{
			legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
			legacy_addnav("Upgrades");
			if (legacy_get_module_pref("closet")==0){
				output("`^Closets - %s gold and %s gems",$cg,$cge);
				legacy_addnav("Buy Closet","runmodule.php?module=houses&op=bclos");
			}
			if (legacy_get_module_pref("cabinet")==0){
				output("`tCabinets - %s gold and %s gems",$cabg,$cabge);
				legacy_addnav("Buy Cabinet","runmodule.php?module=houses&op=bcab");
			}
			if (legacy_get_module_pref("larder")==0){
				output("`GLarders - %s gold and %s gems",$lardg,$lardge);
				legacy_addnav("Buy Larder","runmodule.php?module=houses&op=blard");
			}
			if (legacy_get_module_pref("nightstand")==0){
				output("`ENightstands - %s gold and %s gems",$nightg,$nightge);
				legacy_addnav("Buy Nightstand","runmodule.php?module=houses&op=bnight");
			}
			if (legacy_get_module_pref("strongbox")==0){
				output("`7Strongboxes - %s gold and %s gems",$boxg,$boxge);
				legacy_addnav("Buy Strongbox","runmodule.php?module=houses&op=bstrong");
			}
			if (legacy_get_module_pref("armoire")==0){
				output("`tArmoires - %s gold and %s gems",$armg,$aemge);
				legacy_addnav("Buy Armoire","runmodule.php?module=houses&op=barm");
			}
			output("`n`n`QOr perhaps you'd like to demolish your current house?  To build a new one!");
			legacy_addnav("Demolish","runmodule.php?module=houses&op=sell");

		}
		modulehook("estate");
		legacy_addnav("Village");
		villagenav();
	}
	if ($op=="sell"){
		output("Are you sure you wish to demolish your current house?`n`nYou will loose any add-on's to the house eg. your closet.");
		legacy_addnav("Demolish","runmodule.php?module=houses&op=sell1");
		legacy_addnav("Don't","runmodule.php?module=houses&op=office");
	}
	if ($op=="sell1"){
		output("You have demolished your house.  Any Closet, Larder, Medicine Cabinet, or Nightstand you have has been placed into Storage.  Until you build a new house, you will not be able to access them.");
		output("Once a new House is built, the Items will be installed in your new home.");
		legacy_set_module_pref("own",0);
		/*set_module_pref("closet",0);
		clear_module_pref("closweap");
    clear_module_pref("closweapdam");
    clear_module_pref("closweapval");
    clear_module_pref("weaponcloset");
    clear_module_pref("weaponclosetdamage");
    clear_module_pref("weaponclosetvalue");
    clear_module_pref("closarm");
    clear_module_pref("closarmdef");
    clear_module_pref("closarmval");
    clear_module_pref("armorcloset");
    clear_module_pref("armorclosetdefense");
    clear_module_pref("armorclosetvalue");*/
    ////above was commented out so that you keep your closet and closet weapons when upgrading your house
    ////Just because you demolish a house does not mean you demolish the contents, too!!
    //////if other "closets" have been added, you'd need to clear their prefs and contents as well
    legacy_addnav("Office","runmodule.php?module=houses&op=office");
  }
	if ($op=="bclos"){
		if ($session['user']['gold']<$cg && $session['user']['gems']<$cge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$cg && $session['user']['gems']>=$cge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$cg && $session['user']['gems']<$cge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cge);
			output("You have purchased a closet, it has been installed in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("closet",1);
		}
		villagenav();
	}
	if ($op=="bcab"){
		if ($session['user']['gold']<$cabg && $session['user']['gems']<$cabge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$cabg && $session['user']['gems']>=$cabge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$cabg && $session['user']['gems']<$cabge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($cabg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($cabge);
			output("You have purchased a cabinet, it has been installed in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("cabinet",1);
		}
		villagenav();
	}
	if ($op=="blard"){
		if ($session['user']['gold']<$lardg && $session['user']['gems']<$lardge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$lardg && $session['user']['gems']>=$lardge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$lardg && $session['user']['gems']<$lardge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($lardg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($lardge);
			output("You have purchased a larder, it has been installed in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("larder",1);
		}
		villagenav();
	}
	if ($op=="bnight"){
		if ($session['user']['gold']<$nightg && $session['user']['gems']<$nightge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$nightg && $session['user']['gems']>=$nightge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$nightg && $session['user']['gems']<$nightge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($nightg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($nightge);
			output("You have purchased a nightstand, it has been installed in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("nightstand",1);
		}
		villagenav();
	}
	if ($op=="bstrong"){
		if ($session['user']['gold']<$boxg && $session['user']['gems']<$boxge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$boxg && $session['user']['gems']>=$boxge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$boxg && $session['user']['gems']<$boxge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($boxg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($boxge);
			output("You have purchased a strongbox, you should place it in the trunk in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("strongbox",1);
		}
		villagenav();
	}
	if ($op=="barm"){
		if ($session['user']['gold']<$armg && $session['user']['gems']<$armge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$armg && $session['user']['gems']>=$armge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			legacy_addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$armg && $session['user']['gems']<$armge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($armg);
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($armge);
			output("You have purchased an armoire, it has been installed in your %s",$house);
			legacy_addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			legacy_set_module_pref("armoire",1);
		}
		villagenav();
	}
	if ($op=="farmhouse"){
		$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
		$w=$allprefs['squares'];
   		$allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
		$s=$allprefs2['blocks'];
		$hw=legacy_get_module_setting("hw");
		$hs=legacy_get_module_setting("hs");
		if ($w<$hw && $s<$hs){
			output("You do not have the necessary wood or stone to build a farmhouse");
		}elseif ($w>=$hw && $s<$hs){
			output("You do not have the necessary stone to build a farmhouse");
		}elseif ($w<$hw && $s>=$hs){
			output("You do not have the necessary wood to build a farmhouse");
		}else{
			output("You have built a farmhouse!");
			legacy_addnav("Your Farmhouse","runmodule.php?module=houses&op=house");
			legacy_set_module_pref("own",1);
			$allprefs['squares']=legacy_num($allprefs['squares'])-legacy_num($hw);
            		$allprefs2['blocks']=legacy_num($allprefs2['blocks'])-legacy_num($hs);
                        legacy_set_module_pref('allprefs',serialize($allprefs),'lumberyard');
                        legacy_set_module_pref('allprefs',serialize($allprefs2),'quarry');
		}
		villagenav();
	}
	if ($op=="townhouse"){
		$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
		$w=$allprefs['squares'];
   		$allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
		$s=$allprefs2['blocks'];
		$hw=legacy_get_module_setting("hw");
		$hs=legacy_get_module_setting("hs");
		if ($w<(legacy_num($hw)*3) && $s<(legacy_num($hs)*3)){
			output("You do not have the necessary wood or stone to build a townhouse");
		}elseif ($w>=(legacy_num($hw)*3) && $s<(legacy_num($hs)*3)){
			output("You do not have the necessary stone to build a townhouse");
		}elseif ($w<(legacy_num($hw)*3) && $s>=(legacy_num($hs)*3)){
			output("You do not have the necessary wood to build a townhouse");
		}else{
			output("You have built a townhouse!");
			legacy_addnav("Your Townhouse","runmodule.php?module=houses&op=house");
			legacy_set_module_pref("own",2);
			$allprefs['squares']=legacy_num($allprefs['squares'])-legacy_num($hw);
            $allprefs2['blocks']=legacy_num($allprefs2['blocks'])-legacy_num($hs);
                        legacy_set_module_pref('allprefs',serialize($allprefs),'lumberyard');
                        legacy_set_module_pref('allprefs',serialize($allprefs2),'quarry');
		}
		villagenav();
	}
	if ($op=="manor"){
		$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
		$w=$allprefs['squares'];
   		$allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
		$s=$allprefs2['blocks'];
		$hw=legacy_get_module_setting("hw");
		$hs=legacy_get_module_setting("hs");
		if ($w<(legacy_num($hw)*5) && $s<(legacy_num($hs)*5)){
			output("You do not have the necessary wood or stone to build a manor");
		}elseif ($w>=(legacy_num($hw)*5) && $s<(legacy_num($hs)*5)){
			output("You do not have the necessary stone to build a manor");
		}elseif ($w<(legacy_num($hw)*5) && $s>=(legacy_num($hs)*5)){
			output("You do not have the necessary wood to build a manor");
		}else{
			output("You have built a manor!");
			legacy_addnav("Your Manor","runmodule.php?module=houses&op=house");
			legacy_set_module_pref("own",3);
            $allprefs['squares']=legacy_num($allprefs['squares'])-legacy_num($hw);
            $allprefs2['blocks']=legacy_num($allprefs2['blocks'])-legacy_num($hs);
                        legacy_set_module_pref('allprefs',serialize($allprefs),'lumberyard');
                        legacy_set_module_pref('allprefs',serialize($allprefs2),'quarry');
		}
		villagenav();
	}
	if ($op=="castle"){
		$allprefs=unserialize(legacy_get_module_pref('allprefs',"lumberyard",$session['user']['acctid']));
		$w=$allprefs['squares'];
   		$allprefs2=unserialize(legacy_get_module_pref('allprefs',"quarry",$session['user']['acctid']));
		$s=$allprefs2['blocks'];
		$hw=legacy_get_module_setting("hw");
		$hs=legacy_get_module_setting("hs");
		if ($w<(legacy_num($hw)*15) && $s<(legacy_num($hs)*15)){
			output("You do not have the necessary wood or stone to build a castle");
		}elseif ($w>=(legacy_num($hw)*15) && $s<(legacy_num($hs)*15)){
			output("You do not have the necessary stone to build a castle");
		}elseif ($w<(legacy_num($hw)*15) && $s>=(legacy_num($hs)*15)){
			output("You do not have the necessary wood to build a castle");
		}else{
			output("You have built a castle!");
			legacy_addnav("Your Castle","runmodule.php?module=houses&op=house");
			legacy_set_module_pref("own",4);
            $allprefs['squares']=legacy_num($allprefs['squares'])-legacy_num($hw);
            $allprefs2['blocks']=legacy_num($allprefs2['blocks'])-legacy_num($hs);
                        legacy_set_module_pref('allprefs',serialize($allprefs),'lumberyard');
                        legacy_set_module_pref('allprefs',serialize($allprefs2),'quarry');
		}
		villagenav();
	}
	if ($op=="house"){
		output("Welcome to your $house`n`n`");
		output("`^Gold in chest $gold`n`n`2Gems in chest $gems");
		legacy_addnav(" Bedroom ");
		legacy_addnav("Your Bedroom","runmodule.php?module=houses&op=bedroom");
		legacy_addnav(" Your Trunk ");
		legacy_addnav("Deposit Gold","runmodule.php?module=houses&op=dgold");
		legacy_addnav("Deposit Gems","runmodule.php?module=houses&op=dgems");
		legacy_addnav("Withdraw Gold","runmodule.php?module=houses&op=wgold");
		legacy_addnav("Withdraw Gems","runmodule.php?module=houses&op=wgems");
		if (legacy_get_module_pref("strongbox")==1){
		legacy_addnav("Your Strongbox","runmodule.php?module=houses&op=strongbox");
		}
		if (legacy_get_module_pref("closet")==1){
			legacy_addnav(" Weapons Closet ");
			legacy_addnav("Your Closet","runmodule.php?module=houses&op=closet");
		}
		if (legacy_get_module_pref("larder")==1){
			legacy_addnav(" Larder ");
			legacy_addnav("Your Larder","runmodule.php?module=houses&op=larder");
		}
		/////here you would need navs for the other kinds of closets owned
		modulehook("houses");
		legacy_addnav("Village");
		villagenav();
	}
	if ($op=="dgold"){
		page_header("Deposit Gold");
    output("`^You have `6%s gold `^on hand.`n`n", $session['user']['gold']);
    if ($session ['user']['gold']<=0){
	    output("You don't have any gold to deposit!");
		}else{
    	output("Deposit how much?");
      legacy_rawoutput("<form action='runmodule.php?module=houses&op=dgfin' method='POST'>");
      legacy_rawoutput(" <input id='input' name='depgoldamount' width=5 > <input type='submit' class='button' value='deposit gold'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      legacy_rawoutput("</form>");
      legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		legacy_addnav("","runmodule.php?module=houses&op=dgfin");
		}
		legacy_addnav("Nevermind then","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgems"){
		page_header("Deposit Gems");
    output("`2You have `@%s gems `2on hand.`n`n", $session['user']['gems']);
    if ($session ['user']['gems']<=0){
	    output("You don't have any gems to deposit!");
		}else{
    	output("Deposit how much?");
      legacy_rawoutput("<form action='runmodule.php?module=houses&op=dgefin' method='POST'>");
      legacy_rawoutput(" <input id='input' name='depgemamount' width=5 > <input type='submit' class='button' value='deposit gems'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      legacy_rawoutput("</form>");
      legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		legacy_addnav("","runmodule.php?module=houses&op=dgefin");
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgfin"){
		page_header("Deposit Gold");
    $dga = abs((int)httppost('depgoldamount'));
    if ($dga==0){
			$dga=$session['user']['gold'];
		}
		if ($dga>$session['user']['gold']){
			output("You try to toss  $dga gold into your trunk and realize you don't have that much on hand!");
			legacy_addnav("Try again","runmodule.php?module=house&op=dgold");
		}else{
			output("`@You deposit  $dga gold into the trunk.");
			$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($dga);
			legacy_set_module_pref("gold",legacy_num(legacy_get_module_pref("gold"))+legacy_num($dga));
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgefin"){
		page_header("Deposit Gems");
    $dga = abs((int)httppost('depgemamount'));
    if ($dga==0){
			$dga=$session['user']['gems'];
		}
		if ($dga>$session['user']['gems']){
			output("You try to toss $dga gems into your trunk and realize you don't have that many on hand!");
			legacy_addnav("Try again","runmodule.php?module=house&op=dgold");
		}else{
			output("`@You deposit  $dga gems into the trunk.");
			$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($dga);
			legacy_set_module_pref("gems",legacy_num(legacy_get_module_pref("gems"))+legacy_num($dga));
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgold"){
		page_header("Withdraw Gold");
    output("`^You have `6%s gold `^in your trunk.`n`n", $gold);
    if ($gold<=0){
	    output("You don't have any gold to withdraw!");
		}else{
    	output("Withdraw how much?");
      legacy_rawoutput("<form action='runmodule.php?module=houses&op=wgfin' method='POST'>");
      legacy_rawoutput(" <input id='input' name='wgoldamount' width=5 > <input type='submit' class='button' value='withdraw gold'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      legacy_rawoutput("</form>");
      legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		legacy_addnav("","runmodule.php?module=houses&op=wgfin");
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgems"){
		page_header("Withdraw Gems");
    output("`2You have `@%s gems `2in your trunk.`n`n", $gems);
    if ($gems<=0){
	    output("You don't have any gems to withdraw!");
		}else{
    	output("Withdraw how much?");
      legacy_rawoutput("<form action='runmodule.php?module=houses&op=wgefin' method='POST'>");
      legacy_rawoutput(" <input id='input' name='wgemamount' width=5 > <input type='submit' class='button' value='withdraw gems'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      legacy_rawoutput("</form>");
      legacy_rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		legacy_addnav("","runmodule.php?module=houses&op=wgefin");
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgfin"){
		page_header("Withdraw Gold");
    $dga = abs((int)httppost('wgoldamount'));
    if ($dga==0){
			$dga=$gold;
		}
		if ($dga>$gold){
			output("You try to grab $dga gold from your trunk, realizing you don't have that much in there!");
			legacy_addnav("Try again","runmodule.php?module=house&op=wgold");
		}else{
			output("`@You withdraw $dga gold from the trunk.");
			$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($dga);
			legacy_set_module_pref("gold",legacy_num(legacy_get_module_pref("gold"))-legacy_num($dga));
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgefin"){
		page_header("Withdraw Gems");
    $dga = abs((int)httppost('wgemamount'));
    if ($dga==0){
			$dga=$gems;
		}
		if ($dga>$gems){
			output("You try to grab $dga gems from your trunk, realizing you don't have that much in there!");
			legacy_addnav("Try again","runmodule.php?module=house&op=wgems");
		}else{
			output("`@You withdraw $dga gems from the trunk.");
			$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($dga);
			legacy_set_module_pref("gems",legacy_num(legacy_get_module_pref("gems"))-legacy_num($dga));
		}
		legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="bedroom"){
		legacy_addnav(" Logout ");
		legacy_addnav("Go to sleep","runmodule.php?module=houses&op=sleep");
		if (legacy_get_module_pref("cabinet")==1){
		legacy_addnav(" Medicine Cabinet ");
		legacy_addnav("`b`GMedicine Cabinet`b","runmodule.php?module=houses&op=cabinet");
		}
		if (legacy_get_module_pref("nightstand")==1){
		legacy_addnav(" Furniture ");
		legacy_addnav("`b`ENightstand`b","runmodule.php?module=houses&op=nightstand");
		}
		if (legacy_get_module_pref("armoire")==1){
		legacy_addnav("Your Armoire","runmodule.php?module=houses&op=armoire");
		}
		//if ($ht<=1){
			//output("Your $house is small and as such only one person may reside here");

		//}else{
			output("As the owner of a $house both you may logout safely here");
			//output("`n`n `b`&Spouses sleeping in houses and possibly shared houses to come`b");
		//}
		//addnav(" Logout ");
		//addnav("Go to sleep","runmodule.php?module=houses&op=sleep");
legacy_addnav(" Back To House ");
legacy_addnav("Your $house","runmodule.php?module=houses&op=house");
legacy_addnav(" Back To Town ");                
villagenav();
	}
	if ($op=="sleep"){
		$session['user']['location'] = "house";
		if ($session['user']['loggedin']){
    	$session['user']['restorepage'] = "runmodule.php?module=houses&op=login";
    	$sql = "UPDATE " . db_prefix("accounts") . " SET loggedin=0, location='".legacy_translate_inline("$house")."', restorepage='{$session['user']['restorepage']}' WHERE acctid = ".$session['user']['acctid'];
    	db_query($sql);
    	invalidatedatacache("charlisthomepage");
    	invalidatedatacache("list.php-warsonline");
		}
		$session=array();
    redirect("index.php");
  }
  if ($op=="login"){
	  checkday();
	  $session['user']['alive'] = 1;
  	$session['user']['location'] = legacy_get_module_setting("houseloc");
		redirect("runmodule.php?module=houses&op=house");
	}
	if ($op=="closet"){
        page_header("Closet");
        output("`^`bPlacing weapons and armor in closet will cause them to lose 5 percent of their respective value, only use closet when needed!!`b"); 
        $weapon=legacy_get_module_pref(stripslashes("closweap"));
        $weapdam=legacy_get_module_pref(stripslashes("closweapdam"));
        $weapval=legacy_get_module_pref(stripslashes("closweapval"));
        $armor=legacy_get_module_pref(stripslashes("closarm"));
        $armdef=legacy_get_module_pref(stripslashes("closarmdef"));
        $armval=legacy_get_module_pref(stripslashes("closarmval"));
        output_notl("`n");
        output_notl("`n");
        output("`^Weapon Name:   `@%s`0",$weapon);
        output_notl("`n");
        output("`^Weapon Damage: `@%s`0",$weapdam);
        output_notl("`n");
        output("`^Weapon Value:  `@%s`0",$weapval);
        output_notl("`n");
        output("`^Armor Name:    `@%s`0",$armor);
        output_notl("`n");
        output("`^Armor Damage:  `@%s`0",$armdef);
        output_notl("`n");
        output("`^Armor Value:   `@%s`0",$armval);
        legacy_addnav("Switch Weapon", "runmodule.php?module=houses&op=weapon");
        legacy_addnav("Switch Armor", "runmodule.php?module=houses&op=armor");
        legacy_addnav("Switch Both", "runmodule.php?module=houses&op=waboth");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        villagenav();
        page_footer();
}
if ($op=="weapon"){
        page_header("Switch Weapon");
        $weapon=$session['user']['weapon'];
        $weapondamage=$session['user']['weapondmg'];
        $weaponvalue=$session['user']['weaponvalue'];
        $session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($weapondamage);
        legacy_set_module_pref("weaponcloset",stripslashes($weapon));
if ($weapondamage >=10){
$weapondamage=(round(legacy_num($weapondamage)*0.95));
}else{
}
        legacy_set_module_pref("weaponclosetdamage",stripslashes($weapondamage));
        legacy_set_module_pref("weaponclosetvalue",stripslashes($weaponvalue));
        $weap=legacy_get_module_pref(stripslashes("closweap"));
        $weapdam=legacy_get_module_pref(stripslashes("closweapdam"));
        $weapval=legacy_get_module_pref(stripslashes("closweapval"));
        $session['user']['weapon']=$weap;
        $session['user']['weapondmg']=$weapdam;
        $session['user']['weaponvalue']=$weapval;
        $session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num($weapdam);
        $weaponcloset=legacy_get_module_pref(stripslashes("weaponcloset"));        
       $weaponclosetdamage=legacy_get_module_pref(stripslashes("weaponclosetdamage"));
        $weaponclosetvalue=legacy_get_module_pref(stripslashes("weaponclosetvalue"));
        legacy_set_module_pref("closweap",stripslashes($weaponcloset));
        legacy_set_module_pref("closweapdam",stripslashes($weaponclosetdamage));
        legacy_set_module_pref("closweapval",stripslashes($weaponclosetvalue));
        legacy_clear_module_pref("weaponcloset");
    		legacy_clear_module_pref("weaponclosetdamage");
    		legacy_clear_module_pref("weaponclosetvalue");
        legacy_addnav("You've Switched Your Weapon");
        legacy_addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
if ($op=="armor"){
        page_header("Switch Armor");
        $armor=$session['user']['armor'];
        $armordefense=$session['user']['armordef'];
        $armorvalue=$session['user']['armorvalue'];
        $session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($armordefense);
        legacy_set_module_pref("armorcloset",stripslashes($armor));
if ($armordefense >=10){
$armordefense=(round(legacy_num($armordefense)*0.95));
}else{
}
        legacy_set_module_pref("armorclosetdefense",stripslashes($armordefense));
        legacy_set_module_pref("armorclosetvalue",stripslashes($armorvalue));
        $arm=legacy_get_module_pref(stripslashes("closarm"));
        $armdef=legacy_get_module_pref(stripslashes("closarmdef"));
        $armval=legacy_get_module_pref(stripslashes("closarmval"));
        $session['user']['armor']=$arm;
        $session['user']['armordef']=$armdef;
        $session['user']['armorvalue']=$armval;
        $session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num($armdef);
        $armorcloset=legacy_get_module_pref(stripslashes("armorcloset"));
        $armorclosetdefense=legacy_get_module_pref(stripslashes("armorclosetdefense"));
        $armorclosetvalue=legacy_get_module_pref(stripslashes("armorclosetvalue"));
        legacy_set_module_pref("closarm",stripslashes($armorcloset));
        legacy_set_module_pref("closarmdef",stripslashes($armorclosetdefense));
        legacy_set_module_pref("closarmval",stripslashes($armorclosetvalue));
        legacy_clear_module_pref("armorcloset");
    		legacy_clear_module_pref("armorclosetdefense");
    		legacy_clear_module_pref("armorclosetvalue");
        legacy_addnav("You've Switched Your Armor");
        legacy_addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
if($op=="waboth"){
        page_header("Switch Weapon and Armor");
        $weapon=$session['user']['weapon'];
        $weapondamage=$session['user']['weapondmg'];
        $weaponvalue=$session['user']['weaponvalue'];
        $session['user']['attack']= legacy_num($session['user']['attack']) - legacy_num($weapondamage);
        legacy_set_module_pref("weaponcloset",stripslashes($weapon));
if ($weapondamage >=10){
$weapondamage=(round(legacy_num($weapondamage)*0.95));
}else{
}
        legacy_set_module_pref("weaponclosetdamage",stripslashes($weapondamage));
        legacy_set_module_pref("weaponclosetvalue",stripslashes($weaponvalue));
        $weap=legacy_get_module_pref(stripslashes("closweap"));
        $weapdam=legacy_get_module_pref(stripslashes("closweapdam"));
        $weapval=legacy_get_module_pref(stripslashes("closweapval"));
        $session['user']['weapon']=$weap;
        $session['user']['weapondmg']=$weapdam;
        $session['user']['weaponvalue']=$weapval;
        $session['user']['attack']= legacy_num($session['user']['attack']) + legacy_num($weapdam);
        $weaponcloset=legacy_get_module_pref(stripslashes("weaponcloset"));
       $weaponclosetdamage=legacy_get_module_pref(stripslashes("weaponclosetdamage"));
        $weaponclosetvalue=legacy_get_module_pref(stripslashes("weaponclosetvalue"));
        legacy_set_module_pref("closweap",stripslashes($weaponcloset));
        legacy_set_module_pref("closweapdam",stripslashes($weaponclosetdamage));
        legacy_set_module_pref("closweapval",stripslashes($weaponclosetvalue));
        legacy_set_module_pref("weaponcloset",stripslashes('randomtext'));
        legacy_set_module_pref("weaponclosetdamage",stripslashes('randomtext'));
        legacy_set_module_pref("weaponclosetvalue",stripslashes('randomtext'));
        $armor=$session['user']['armor'];
        $armordefense=$session['user']['armordef'];
        $armorvalue=$session['user']['armorvalue'];
        $session['user']['defense']= legacy_num($session['user']['defense']) - legacy_num($armordefense);
        legacy_set_module_pref("armorcloset",stripslashes($armor));
if ($armordefense >=10){
$armordefense=(round(legacy_num($armordefense)*0.95));
}else{
}
        legacy_set_module_pref("armorclosetdefense",stripslashes($armordefense));
        legacy_set_module_pref("armorclosetvalue",stripslashes($armorvalue));
        $arm=legacy_get_module_pref(stripslashes("closarm"));
        $armdef=legacy_get_module_pref(stripslashes("closarmdef"));
        $armval=legacy_get_module_pref(stripslashes("closarmval"));
        $session['user']['armor']=$arm;
        $session['user']['armordef']=$armdef;
        $session['user']['armorvalue']=$armval;
        $session['user']['defense']= legacy_num($session['user']['defense']) + legacy_num($armdef);
        $armorcloset=legacy_get_module_pref(stripslashes("armorcloset"));
        $armorclosetdefense=legacy_get_module_pref(stripslashes("armorclosetdefense"));
        $armorclosetvalue=legacy_get_module_pref(stripslashes("armorclosetvalue"));
        legacy_set_module_pref("closarm",stripslashes($armorcloset));
        legacy_set_module_pref("closarmdef",stripslashes($armorclosetdefense));
        legacy_set_module_pref("closarmval",stripslashes($armorclosetvalue));
        legacy_set_module_pref("armorcloset",stripslashes('randomtext'));
        legacy_set_module_pref("armorclosetdefense",stripslashes('randomtext'));
        legacy_set_module_pref("armorclosetvalue",stripslashes('randomtext'));
        legacy_addnav("You've Switched Your Weapon and Armor");
        legacy_addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
	if ($op=="cabinet"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        ///these lines below show what the player actually has in physical possession, not what is in the cabinet
	$hasit3 = get_inventory_item((int)3);
	$item3 = $hasit3['quantity'];
	$hasit12 = get_inventory_item((int)12);
	$item12 = $hasit12['quantity'];
	$hasit13 = get_inventory_item((int)13);
	$item13 = $hasit13['quantity'];
	$hasit14 = get_inventory_item((int)14);
	$item14 = $hasit14['quantity'];
	$hasit25 = get_inventory_item((int)25);
	$item25 = $hasit25['quantity'];
	$hasit26 = get_inventory_item((int)26);
	$item26 = $hasit26['quantity'];
	$hasit31 = get_inventory_item((int)31);
	$item31 = $hasit31['quantity'];
	$hasit53 = get_inventory_item((int)53);
	$item53 = $hasit53['quantity'];
	$hasit54 = get_inventory_item((int)54);
	$item54 = $hasit54['quantity'];
	$hasit55 = get_inventory_item((int)55);
	$item55 = $hasit55['quantity'];
	$hasit57 = get_inventory_item((int)57);
	$item57 = $hasit57['quantity'];
	$hasit58 = get_inventory_item((int)58);
	$item58 = $hasit58['quantity'];
	///this is where we get values for what is stored
	$stored3 = legacy_get_module_pref("cabitem3");
	$stored12 = legacy_get_module_pref("cabitem12");
	$stored13 = legacy_get_module_pref("cabitem13");
	$stored14 = legacy_get_module_pref("cabitem14");
	$stored25 = legacy_get_module_pref("cabitem25");
	$stored26 = legacy_get_module_pref("cabitem26");
	$stored31 = legacy_get_module_pref("cabitem31");
	$stored53 = legacy_get_module_pref("cabitem53");
	$stored54 = legacy_get_module_pref("cabitem54");
	$stored55 = legacy_get_module_pref("cabitem55");
	$stored57 = legacy_get_module_pref("cabitem57");
	$stored58 = legacy_get_module_pref("cabitem58");
	$storedtot = legacy_get_module_pref("cabitemtot");
	legacy_rawoutput("<big>");
	if ($storedtot != 0) {
	legacy_addnav(" Take Items ");
	} else {}
	if ($stored3 > 0) {
	output("`2You have %s `^Felix Felicitas`2 stored`n",$stored3);
	if ($item3 < 1) {
	legacy_addnav("`b`^Felix Felicitas`b" , "runmodule.php?module=houses&op=take3");
	} else {}
	} else {}
	if ($stored12 > 0) {
	output("`2You have %s `\$Red Bull`2 stored`n",$stored12);
	legacy_addnav("`b`\$Red Bull`b" , "runmodule.php?module=houses&op=take12");
	} else {}
	if ($stored13 > 0) {
	output("`2You have %s `!Water of Life`2 stored`n",$stored13);
	if ($item13 < 1) {
	legacy_addnav("`b`!Water of Life`b" , "runmodule.php?module=houses&op=take13");
	} else {}
	} else {}
	if ($stored14 > 0) {
	output("`2You have %s `#Moon Dew`2 stored`n",$stored14);
	legacy_addnav("`b`#Moon Dew`b" , "runmodule.php?module=houses&op=take14");
	} else {}
	if ($stored25 > 0) {
	output("`2You have %s `QTorment Tonic`2 stored`n",$stored25);
	legacy_addnav("`b`QTorment Tonic`b" , "runmodule.php?module=houses&op=take25");
	} else {}
	if ($stored26 > 0) {
	output("`2You have %s `\$Draft `qof Living `\$Death`2 stored`n",$stored26);
	legacy_addnav("`b`\$Draft `qof Living `\$Death`b" , "runmodule.php?module=houses&op=take26");
	} else {}
	if ($stored31 > 0) {
	output("`2You have %s `!Elixir of Intelligence`2 stored`n",$stored31);
	legacy_addnav("`b`!Elixir of Intelligence`b" , "runmodule.php?module=houses&op=take31");
	} else {}
	if ($stored53 > 0) {
	output("`2You have %s `\$Qu`Qick `^Shot`2 stored`n",$stored53);
	legacy_addnav("`b`\$Qu`Qick `^Shot`b" , "runmodule.php?module=houses&op=take53");
	} else {}
	if ($stored54 > 0) {
	output("`2You have %s `@F`^i`@zz`^y L`@i`^f`@t`2 stored`n",$stored54);
	legacy_addnav("`b`@F`^i`@zz`^y L`@i`^f`@t`b" , "runmodule.php?module=houses&op=take54");
	} else {}
	if ($stored55 > 0) {
	output("`2You have %s `^Star Mist`2 stored`n",$stored55);
	legacy_addnav("`b`^Star Mist`b" , "runmodule.php?module=houses&op=take55");
	} else {}
	if ($stored57 > 0) {
	output("`2You have %s `#Ae`&ther`2 stored`n",$stored57);
	legacy_addnav("`b`#Ae`&ther`b" , "runmodule.php?module=houses&op=take57");
	} else {}
	if ($stored58 > 0) {
	output("`2You have %s `vTurbo `#Ae`&ther`2 stored`n",$stored58);
	legacy_addnav("`b`vTurbo `#Ae`&ther`b" , "runmodule.php?module=houses&op=take58");
	} else {}
	if ($storedtot = 0) {
	output("You have no items stored in your medicine cabinet");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Deposit Items ");
	legacy_addnav("`b`@Deposit Items`b", "runmodule.php?module=houses&op=cabdeposit");
	legacy_addnav(" Back To Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
}
if ($op=="take3"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored3 = legacy_get_module_pref("cabitem3");
        $newamt3 = (legacy_num($stored3) -1);
        output("`2You take one `^Felix Felicitas`2 from the medicine cabinet.");
        add_item(3);
        legacy_set_module_pref("cabitem3",$newamt3);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `^Felix Felicitas`2 left in the medicine cabinet.",$newamt3);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take12"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored12 = legacy_get_module_pref("cabitem12");
        $newamt12 = (legacy_num($stored12) -1);
        output("`2You take one `\$Red Bull`2 from the medicine cabinet.");
        add_item(12);
        legacy_set_module_pref("cabitem12",$newamt12);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Red Bull`2 left in the medicine cabinet.",$newamt12);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take13"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored13 = legacy_get_module_pref("cabitem13");
        $newamt13 = (legacy_num($stored13) -1);
        output("`2You take one `!Water of Life`2 from the medicine cabinet.");
        add_item(13);
        legacy_set_module_pref("cabitem13",$newamt13);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `!Water of Life`2 left in the medicine cabinet.",$newamt13);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take14"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored14 = legacy_get_module_pref("cabitem14");
        $newamt14 = (legacy_num($stored14) -1);
        output("`2You take one `#Moon Dew`2 from the medicine cabinet.");
        add_item(14);
        legacy_set_module_pref("cabitem14",$newamt14);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `#Moon Dew`2 left in the medicine cabinet.",$newamt14);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take25"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored25 = legacy_get_module_pref("cabitem25");
        $newamt25 = (legacy_num($stored25) -1);
        output("`2You take one `QTorment Tonic`2 from the medicine cabinet.");
        add_item(25);
        legacy_set_module_pref("cabitem25",$newamt25);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `QTorment Tonic`2 left in the medicine cabinet.",$newamt25);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take26"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored26 = legacy_get_module_pref("cabitem26");
        $newamt26 = (legacy_num($stored26) -1);
        output("`2You take one `\$Draft `qof Living `\$Death`2 from the medicine cabinet.");
        add_item(26);
        legacy_set_module_pref("cabitem26",$newamt26);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Draft `qof Living `\$Death`2 left in the medicine cabinet.",$newamt26);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take31"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored31 = legacy_get_module_pref("cabitem31");
        $newamt31 = (legacy_num($stored31) -1);
        output("`2You take one `!Elixir of Intelligence`2 from the medicine cabinet.");
        add_item(31);
        legacy_set_module_pref("cabitem31",$newamt31);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `!Elixir of Intelligence`2 left in the medicine cabinet.",$newamt31);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take53"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored53 = legacy_get_module_pref("cabitem53");
        $newamt53 = (legacy_num($stored53) -1);
        output("`2You take one `\$Qu`Qick `^Shot`2 from the medicine cabinet.");
        add_item(53);
        legacy_set_module_pref("cabitem53",$newamt53);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Qu`Qick `^Shot`2 left in the medicine cabinet.",$newamt53);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take54"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored54 = legacy_get_module_pref("cabitem54");
        $newamt54 = (legacy_num($stored54) -1);
        output("`2You take one `@F`^i`@zz`^y L`@i`^f`@t`2 from the medicine cabinet.");
        add_item(54);
        legacy_set_module_pref("cabitem54",$newamt54);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `@F`^i`@zz`^y L`@i`^f`@t`2 left in the medicine cabinet.",$newamt54);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take55"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored55 = legacy_get_module_pref("cabitem55");
        $newamt55 = (legacy_num($stored55) -1);
        output("`2You take one `^Star Mist`2 from the medicine cabinet.");
        add_item(55);
        legacy_set_module_pref("cabitem55",$newamt55);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `^Star Mist`2 left in the medicine cabinet.",$newamt55);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take57"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored57 = legacy_get_module_pref("cabitem57");
        $newamt57 = (legacy_num($stored57) -1);
        output("`2You take one `#Ae`&ther`2 from the medicine cabinet.");
        add_item(57);
        legacy_set_module_pref("cabitem57",$newamt57);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `#Ae`&ther`2 left in the medicine cabinet.",$newamt57);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="take58"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored58 = legacy_get_module_pref("cabitem58");
        $newamt58 = (legacy_num($stored58) -1);
        output("`2You take one `vTurbo `#Ae`&ther`2 from the medicine cabinet.");
        add_item(58);
        legacy_set_module_pref("cabitem58",$newamt58);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `vTurbo `#Ae`&ther`2 left in the medicine cabinet.",$newamt58);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="cabdeposit"){
	require_once("modules/lib/itemhandler.php");
	$hasit3 = get_inventory_item((int)3);
	$item3 = $hasit3['quantity'];
	$hasit12 = get_inventory_item((int)12);
	$item12 = $hasit12['quantity'];
	$hasit13 = get_inventory_item((int)13);
	$item13 = $hasit13['quantity'];
	$hasit14 = get_inventory_item((int)14);
	$item14 = $hasit14['quantity'];
	$hasit25 = get_inventory_item((int)25);
	$item25 = $hasit25['quantity'];
	$hasit26 = get_inventory_item((int)26);
	$item26 = $hasit26['quantity'];
	$hasit31 = get_inventory_item((int)31);
	$item31 = $hasit31['quantity'];
	$hasit53 = get_inventory_item((int)53);
	$item53 = $hasit53['quantity'];
	$hasit54 = get_inventory_item((int)54);
	$item54 = $hasit54['quantity'];
	$hasit55 = get_inventory_item((int)55);
	$item55 = $hasit55['quantity'];
	$hasit57 = get_inventory_item((int)57);
	$item57 = $hasit57['quantity'];
	$hasit58 = get_inventory_item((int)58);
	$item58 = $hasit58['quantity'];
	legacy_rawoutput("<big>");
	legacy_addnav(" Deposit What ");
	if ($item3 > 0) {
	output("`2You have %s `^Felix Felicitas`2 on hand`n",$item3);
	legacy_addnav("`b`^Felix Felicitas`b" , "runmodule.php?module=houses&op=dep3");
	} else {}
	if ($item12 > 0) {
	output("`2You have %s `\$Red Bull`2 on hand`n",$item12);
	legacy_addnav("`b`\$Red Bull`b" , "runmodule.php?module=houses&op=dep12");
	} else {}
	if ($item13 > 0) {
	output("`2You have %s `!Water of Life`2 on hand`n",$item13);
	legacy_addnav("`b`!Water of Life`b" , "runmodule.php?module=houses&op=dep13");
	} else {}
	if ($item14 > 0) {
	output("`2You have %s `#Moon Dew`2 on hand`n",$item14);
	legacy_addnav("`b`#Moon Dew`b" , "runmodule.php?module=houses&op=dep14");
	} else {}
	if ($item25 > 0) {
	output("`2You have %s `QTorment Tonic`2 on hand`n",$item25);
	legacy_addnav("`b`QTorment Tonic`b" , "runmodule.php?module=houses&op=dep25");
	} else {}
	if ($item26 > 0) {
	output("`2You have %s `\$Draft `qof Living `\$Death`2 on hand`n",$item26);
	legacy_addnav("`b`\$Draft `qof Living `\$Death`b" , "runmodule.php?module=houses&op=dep26");
	} else {}
	if ($item31 > 0) {
	output("`2You have %s `!Elixir of Intelligence`2 on hand`n",$item31);
	legacy_addnav("`b`!Elixir of Intelligence`b" , "runmodule.php?module=houses&op=dep31");
	} else {}
	if ($item53 > 0) {
	output("`2You have %s `\$Qu`Qick `^Shot`2 on hand`n",$item53);
	legacy_addnav("`b`\$Qu`Qick `^Shot`b" , "runmodule.php?module=houses&op=dep53");
	} else {}
	if ($item54 > 0) {
	output("`2You have %s `@F`^i`@zz`^y L`@i`^f`@t`2 on hand`n",$item54);
	legacy_addnav("`b`@F`^i`@zz`^y L`@i`^f`@t`b" , "runmodule.php?module=houses&op=dep54");
	} else {}
	if ($item55 > 0) {
	output("`2You have %s `^Star Mist`2 on hand`n",$item55);
	legacy_addnav("`b`^Star Mist`b" , "runmodule.php?module=houses&op=dep55");
	} else {}
	if ($item57 > 0) {
	output("`2You have %s `#Ae`&ther`2 on hand`n",$item57);
	legacy_addnav("`b`#Ae`&ther`b" , "runmodule.php?module=houses&op=dep57");
	} else {}
	if ($item58 > 0) {
	output("`2You have %s `vTurbo `#Ae`&ther`2 on hand`n",$item58);
	legacy_addnav("`b`vTurbo `#Ae`&ther`b" , "runmodule.php?module=houses&op=dep58");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
page_footer();
}
if ($op=="dep3"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored3 = legacy_get_module_pref("cabitem3");
        $newamt3 = (legacy_num($stored3) + 1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `^Felix Felicitas`2 into the medicine cabinet.");
        remove_item(3);
        legacy_set_module_pref("cabitem3",$newamt3);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `^Felix Felicitas`2 left in the medicine cabinet.",$newamt3);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep12"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored12 = legacy_get_module_pref("cabitem12");
        $newamt12 = (legacy_num($stored12) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `\$Red Bull`2 into the medicine cabinet.");
        remove_item(12);
        legacy_set_module_pref("cabitem12",$newamt12);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Red Bull`2 left in the medicine cabinet.",$newamt12);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep13"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored13 = legacy_get_module_pref("cabitem13");
        $newamt13 = (legacy_num($stored13) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `!Water of Life`2 into the medicine cabinet.");
        remove_item(13);
        legacy_set_module_pref("cabitem13",$newamt13);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `!Water of Life`2 left in the medicine cabinet.",$newamt13);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep14"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored14 = legacy_get_module_pref("cabitem14");
        $newamt14 = (legacy_num($stored14) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `#Moon Dew`2 into the medicine cabinet.");
        remove_item(14);
        legacy_set_module_pref("cabitem14",$newamt14);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `#Moon Dew`2 left in the medicine cabinet.",$newamt14);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep25"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored25 = legacy_get_module_pref("cabitem25");
        $newamt25 = (legacy_num($stored25) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `QTorment Tonic`2 into the medicine cabinet.");
        remove_item(25);
        legacy_set_module_pref("cabitem25",$newamt25);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `QTorment Tonic`2 left in the medicine cabinet.",$newamt25);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep26"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored26 = legacy_get_module_pref("cabitem26");
        $newamt26 = (legacy_num($stored26) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `\$Draft `qof Living `\$Death`2 into the medicine cabinet.");
        remove_item(26);
        legacy_set_module_pref("cabitem26",$newamt26);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Draft `qof Living `\$Death`2 left in the medicine cabinet.",$newamt26);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep31"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored31 = legacy_get_module_pref("cabitem31");
        $newamt31 = (legacy_num($stored31) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `!Elixir of Intelligence`2 into the medicine cabinet.");
        remove_item(31);
        legacy_set_module_pref("cabitem31",$newamt31);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `!Elixir of Intelligence`2 left in the medicine cabinet.",$newamt31);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep53"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored53 = legacy_get_module_pref("cabitem53");
        $newamt53 = (legacy_num($stored53) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `\$Qu`Qick `^Shot`2 into the medicine cabinet.");
        remove_item(53);
        legacy_set_module_pref("cabitem53",$newamt53);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `\$Qu`Qick `^Shot`2 left in the medicine cabinet.",$newamt53);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep54"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored54 = legacy_get_module_pref("cabitem54");
        $newamt54 = (legacy_num($stored54) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `@F`^i`@zz`^y L`@i`^f`@t`2 into the medicine cabinet.");
        remove_item(54);
        legacy_set_module_pref("cabitem54",$newamt54);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `@F`^i`@zz`^y L`@i`^f`@t`2 left in the medicine cabinet.",$newamt54);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep55"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored55 = legacy_get_module_pref("cabitem55");
        $newamt55 = (legacy_num($stored55) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `^Star Mist`2 into the medicine cabinet.");
        remove_item(55);
        legacy_set_module_pref("cabitem55",$newamt55);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `^Star Mist`2 left in the medicine cabinet.",$newamt55);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep57"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored57 = legacy_get_module_pref("cabitem57");
        $newamt57 = (legacy_num($stored57) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `#Ae`&ther`2 into the medicine cabinet.");
        remove_item(57);
        legacy_set_module_pref("cabitem57",$newamt57);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `#Ae`&ther`2 left in the medicine cabinet.",$newamt57);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="dep58"){
        page_header("Your Medicine Cabinet");
        require_once("modules/lib/itemhandler.php");
        $stored58 = legacy_get_module_pref("cabitem58");
        $newamt58 = (legacy_num($stored58) +1);
        $storedtot = legacy_get_module_pref("cabitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `vTurbo `#Ae`&ther`2 into the medicine cabinet.");
        remove_item(58);
        legacy_set_module_pref("cabitem58",$newamt58);
        legacy_set_module_pref("cabitemtot",$newtot);
        output("`2You have %s `vTurbo `#Ae`&ther`2 left in the medicine cabinet.",$newamt58);
        legacy_addnav("`b`tBack To Cabinet`b", "runmodule.php?module=houses&op=cabinet");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
if ($op=="larder"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $hasit16 = get_inventory_item((int)16);
	$item16 = $hasit16['quantity'];
	$hasit17 = get_inventory_item((int)17);
	$item17 = $hasit17['quantity'];
	$hasit18 = get_inventory_item((int)18);
	$item18 = $hasit18['quantity'];
	$hasit19 = get_inventory_item((int)19);
	$item19 = $hasit19['quantity'];
	$hasit20 = get_inventory_item((int)20);
	$item20 = $hasit20['quantity'];
	$hasit22 = get_inventory_item((int)22);
	$item22 = $hasit22['quantity'];
	$hasit23 = get_inventory_item((int)23);
	$item23 = $hasit23['quantity'];
	$stored16 = legacy_get_module_pref("larditem16");
	$stored17 = legacy_get_module_pref("larditem17");
	$stored18 = legacy_get_module_pref("larditem18");
	$stored19 = legacy_get_module_pref("larditem19");
	$stored20 = legacy_get_module_pref("larditem20");
	$stored22 = legacy_get_module_pref("larditem22");
	$stored23 = legacy_get_module_pref("larditem23");
	$storedtot = legacy_get_module_pref("larditemtot");
	legacy_rawoutput("<big>");
	if ($storedtot != 0) {
	legacy_addnav(" Take Items ");
	} else {}
	if ($stored16 > 0) {
	output("`2You have %s Herbs stored`n",$stored16);
	legacy_addnav("`b`2Herbs`b" , "runmodule.php?module=houses&op=take16");
	} else {}
	if ($stored17 > 0) {
	output("`2You have %s `%Pet Food`2 stored`n",$stored17);
	legacy_addnav("`b`%Pet Food`b" , "runmodule.php?module=houses&op=take17");
	} else {}
	if ($stored18 > 0) {
	output("`2You have %s `QFeed Bag`2 stored`n",$stored18);
	if ($item18 < 1) {
	legacy_addnav("`b`QFeed Bag`b" , "runmodule.php?module=houses&op=take18");
	} else {}
	} else {}
	if ($stored19 > 0) {
	output("`2You have %s Fairy Dragon Food stored`n",$stored19);
	legacy_addnav("`b`2Fairy Dragon Food`b" , "runmodule.php?module=houses&op=take19");
	} else {}
	if ($stored20 > 0) {
	output("`2You have %s `QT`&r`qa`&i`2l `&M`Qi`&x`2 stored`n",$stored20);
	legacy_addnav("`b`QT`&r`qa`&i`2l `&M`Qi`&x`b" , "runmodule.php?module=houses&op=take20");
	} else {}
	if ($stored22 > 0) {
	output("`2You have %s `3Potion of Protection`2 stored`n",$stored22);
	if ($item22 < 1) {
	legacy_addnav("`b`3Potion of Protection`b" , "runmodule.php?module=houses&op=take22");
	} else {}
	} else {}
	if ($stored23 > 0) {
	output("`2You have %s `\$Fruit of Fury`2 stored`n",$stored23);
	if ($item23 < 1) {
	legacy_addnav("`b`\$Fruit of Fury`b" , "runmodule.php?module=houses&op=take23");
	} else {}
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Deposit Items ");
	legacy_addnav("`b`@Deposit Items`b", "runmodule.php?module=houses&op=larddeposit");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
	}
	if ($op=="take16"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored16 = legacy_get_module_pref("larditem16");
        $newamt16 = (legacy_num($stored16) -1);
        output("`2You take one Herbs from the larder.");
        add_item(16);
        legacy_set_module_pref("larditem16",$newamt16);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s Herbs left in the larder.",$newamt16);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take17"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored17 = legacy_get_module_pref("larditem17");
        $newamt17 = (legacy_num($stored17) -1);
        output("`2You take one `%Pet Food`2 from the larder.");
        add_item(17);
        legacy_set_module_pref("larditem17",$newamt17);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `%Pet Food`2 left in the larder.",$newamt17);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take18"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored18 = legacy_get_module_pref("larditem18");
        $newamt18 = (legacy_num($stored18) -1);
        output("`2You take one `QFeed Bag`2 from the larder.");
        add_item(18);
        legacy_set_module_pref("larditem18",$newamt18);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `QFeed Bag`2 left in the larder.",$newamt18);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take19"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored19 = legacy_get_module_pref("larditem19");
        $newamt19 = (legacy_num($stored19) -1);
        output("`2You take one Fairy Dragon Food from the larder.");
        add_item(19);
        legacy_set_module_pref("larditem19",$newamt19);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s Fairy Dragon Food left in the larder.",$newamt19);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take20"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored20 = legacy_get_module_pref("larditem20");
        $newamt20 = (legacy_num($stored20) -1);
        output("`2You take one `QT`&r`qa`&i`2l `&M`Qi`&x`2 from the larder.");
        add_item(20);
        legacy_set_module_pref("larditem20",$newamt20);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `QT`&r`qa`&i`2l `&M`Qi`&x`2 left in the larder.",$newamt20);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take22"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored22 = legacy_get_module_pref("larditem22");
        $newamt22 = (legacy_num($stored22) -1);
        output("`2You take one `3Potion of Protection`2 from the larder.");
        add_item(22);
        legacy_set_module_pref("larditem22",$newamt22);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `3Potion of Protection`2 left in the larder.",$newamt22);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="take23"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored23 = legacy_get_module_pref("larditem23");
        $newamt23 = (legacy_num($stored23) -1);
        output("`2You take one `\$Fruit of Fury`2 from the larder.");
        add_item(23);
        legacy_set_module_pref("larditem23",$newamt23);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `\$Fruit of Fury`2 left in the larder.",$newamt23);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("`b`vBack To House`b", "runmodule.php?module=houses&op=house");
        page_footer();
        }
	if ($op=="larddeposit"){
	require_once("modules/lib/itemhandler.php");
	$hasit16 = get_inventory_item((int)16);
	$item16 = $hasit16['quantity'];
	$hasit17 = get_inventory_item((int)17);
	$item17 = $hasit17['quantity'];
	$hasit18 = get_inventory_item((int)18);
	$item18 = $hasit18['quantity'];
	$hasit19 = get_inventory_item((int)19);
	$item19 = $hasit19['quantity'];
	$hasit20 = get_inventory_item((int)20);
	$item20 = $hasit20['quantity'];
	$hasit22 = get_inventory_item((int)22);
	$item22 = $hasit22['quantity'];
	$hasit23 = get_inventory_item((int)23);
	$item23 = $hasit23['quantity'];
	legacy_rawoutput("<big>");
	legacy_addnav(" Place In Larder ");
	if ($item16 > 0) {
	output("`2You have %s Herbs on hand`n",$item16);
	legacy_addnav("`b`2Herbs`b" , "runmodule.php?module=houses&op=dep16");
	} else {}
	if ($item17 > 0) {
	output("`2You have %s `%Pet Food`2 on hand`n",$item17);
	legacy_addnav("`b`%Pet Food`b" , "runmodule.php?module=houses&op=dep17");
	} else {}
	if ($item18 > 0) {
	output("`2You have %s `QFeed Bag`2 on hand`n",$item18);
	legacy_addnav("`b`QFeed Bag`b" , "runmodule.php?module=houses&op=dep18");
	} else {}
	if ($item19 > 0) {
	output("`2You have %s Fairy Dragon Food on hand`n",$item19);
	legacy_addnav("`b`2Fairy Dragon Food`b" , "runmodule.php?module=houses&op=dep19");
	} else {}
	if ($item20 > 0) {
	output("`2You have %s `QT`&r`qa`&i`2l `&M`Qi`&x`2 on hand`n",$item20);
	legacy_addnav("`b`QT`&r`qa`&i`2l `&M`Qi`&x`b" , "runmodule.php?module=houses&op=dep20");
	} else {}
	if ($item22 > 0) {
	output("`2You have %s `3Potion of Protection`2 on hand`n",$item22);
	legacy_addnav("`b`3Potion of Protection`b" , "runmodule.php?module=houses&op=dep22");
	} else {}
	if ($item23 > 0) {
	output("`2You have %s `\$Fruit of Fury`2 on hand`n",$item23);
	legacy_addnav("`b`\$Fruit of Fury`b" , "runmodule.php?module=houses&op=dep23");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Larder ");
	legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
        }
        if ($op=="dep16"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored16 = legacy_get_module_pref("larditem16");
        $newamt16 = (legacy_num($stored16) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an Herbs into the larder.");
        remove_item(16);
        legacy_set_module_pref("larditem16",$newamt16);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s Herbs left in the larder.",$newamt16);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep17"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored17 = legacy_get_module_pref("larditem17");
        $newamt17 = (legacy_num($stored17) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `%Pet Food`2 into the larder.");
        remove_item(17);
        legacy_set_module_pref("larditem17",$newamt17);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `%Pet Food`2 left in the larder.",$newamt17);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep18"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored18 = legacy_get_module_pref("larditem18");
        $newamt18 = (legacy_num($stored18) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `QFeed Bag`2 into the larder.");
        remove_item(18);
        legacy_set_module_pref("larditem18",$newamt18);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `QFeed Bag`2 left in the larder.",$newamt18);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep19"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored19 = legacy_get_module_pref("larditem19");
        $newamt19 = (legacy_num($stored19) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a Fairy Dragon Food into the larder.");
        remove_item(19);
        legacy_set_module_pref("larditem19",$newamt19);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s Fairy Dragon Food left in the larder.",$newamt19);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep20"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored20 = legacy_get_module_pref("larditem20");
        $newamt20 = (legacy_num($stored20) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `QT`&r`qa`&i`2l `&M`Qi`&x`2 into the larder.");
        remove_item(20);
        legacy_set_module_pref("larditem20",$newamt20);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `QT`&r`qa`&i`2l `&M`Qi`&x`2 left in the larder.",$newamt20);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep22"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored22 = legacy_get_module_pref("larditem22");
        $newamt22 = (legacy_num($stored22) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `3Potion of Protection`2 into the larder.");
        remove_item(22);
        legacy_set_module_pref("larditem22",$newamt22);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `3Potion of Protection`2 left in the larder.",$newamt22);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
        if ($op=="dep23"){
        page_header("Your Larder");
        require_once("modules/lib/itemhandler.php");
        $stored23 = legacy_get_module_pref("larditem23");
        $newamt23 = (legacy_num($stored23) + 1);
        $storedtot = legacy_get_module_pref("larditemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `\$Fruit of Fury`2 into the larder.");
        remove_item(23);
        legacy_set_module_pref("larditem23",$newamt23);
        legacy_set_module_pref("larditemtot",$newtot);
        output("`2You have %s `\$Fruit of Fury`2 left in the larder.",$newamt23);
        legacy_addnav("`b`tBack To Larder`b", "runmodule.php?module=houses&op=larder");
        legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
        }
if ($op=="nightstand"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $hasit33 = get_inventory_item((int)33);
	$item33 = $hasit33['quantity'];
	$hasit34 = get_inventory_item((int)34);
	$item34 = $hasit34['quantity'];
	$hasit35 = get_inventory_item((int)35);
	$item35 = $hasit35['quantity'];
	$hasit36 = get_inventory_item((int)36);
	$item36 = $hasit36['quantity'];
	$hasit37 = get_inventory_item((int)37);
	$item37 = $hasit37['quantity'];
	$hasit38 = get_inventory_item((int)38);
	$item38 = $hasit38['quantity'];
	$hasit43 = get_inventory_item((int)43);
	$item43 = $hasit43['quantity'];
	$hasit44 = get_inventory_item((int)44);
	$item44 = $hasit44['quantity'];
	$hasit49 = get_inventory_item((int)49);
	$item49 = $hasit49['quantity'];
	$hasit50 = get_inventory_item((int)50);
	$item50 = $hasit50['quantity'];
	$hasit65 = get_inventory_item((int)65);
	$item65 = $hasit65['quantity'];
	$hasit66 = get_inventory_item((int)66);
	$item66 = $hasit66['quantity'];
	$hasit67 = get_inventory_item((int)67);
	$item67 = $hasit67['quantity'];
	$hasit68 = get_inventory_item((int)68);
	$item68 = $hasit68['quantity'];
	$hasit69 = get_inventory_item((int)69);
	$item69 = $hasit69['quantity'];
	$hasit70 = get_inventory_item((int)70);
	$item70 = $hasit70['quantity'];
	$hasit71 = get_inventory_item((int)71);
	$item71 = $hasit71['quantity'];
	$hasit72 = get_inventory_item((int)72);
	$item72 = $hasit72['quantity'];
	$hasit99 = get_inventory_item((int)99);
	$item99 = $hasit99['quantity'];
	$hasit104 = get_inventory_item((int)104);
	$item104 = $hasit104['quantity'];
	$stored33 = legacy_get_module_pref("nightitem33");
	$stored34 = legacy_get_module_pref("nightitem34");
	$stored35 = legacy_get_module_pref("nightitem35");
	$stored36 = legacy_get_module_pref("nightitem36");
	$stored37 = legacy_get_module_pref("nightitem37");
	$stored38 = legacy_get_module_pref("nightitem38");
	$stored43 = legacy_get_module_pref("nightitem43");
	$stored44 = legacy_get_module_pref("nightitem44");
	$stored49 = legacy_get_module_pref("nightitem49");
	$stored50 = legacy_get_module_pref("nightitem50");
	$stored65 = legacy_get_module_pref("nightitem65");
	$stored66 = legacy_get_module_pref("nightitem66");
	$stored67 = legacy_get_module_pref("nightitem67");
	$stored68 = legacy_get_module_pref("nightitem68");
	$stored69 = legacy_get_module_pref("nightitem69");
	$stored70 = legacy_get_module_pref("nightitem70");
	$stored71 = legacy_get_module_pref("nightitem71");
	$stored72 = legacy_get_module_pref("nightitem72");
	$stored99 = legacy_get_module_pref("nightitem99");
	$stored104 = legacy_get_module_pref("nightitem104");
	$storedtot = legacy_get_module_pref("nightitemtot");
	legacy_rawoutput("<big>");
	if ($storedtot != 0) {
	legacy_addnav(" Take Items ");
	} else {}
	if ($stored33 > 0) {
	output("`2You have %s `QO`&r`)e `QVou`&ch`)er`2 stored`n",$stored33);
	legacy_addnav("`b`QO`&r`)e `QVou`&ch`)er`b" , "runmodule.php?module=houses&op=take33");
	} else {}
	if ($stored34 > 0) {
	output("`2You have %s `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 stored`n",$stored34);
	legacy_addnav("`b`4L`6u`4m`6b`4e`6r `4Vou`6cher`b" , "runmodule.php?module=houses&op=take34");
	} else {}
	if ($stored35 > 0) {
	output("`2You have %s `&S`)t`&o`)n`&e Vo`)uch`&er`2 stored`n",$stored35);
	legacy_addnav("`b`&S`)t`&o`)n`&e Vo`)uch`&er`b" , "runmodule.php?module=houses&op=take35");
	} else {}
	if ($stored36 > 0) {
	output("`2You have %s `%Ruins `6Voucher`2 stored`n",$stored36);
	legacy_addnav("`b`%Ruins `6Voucher`b" , "runmodule.php?module=houses&op=take36");
	} else {}
	if ($stored37 > 0) {
	output("`2You have %s `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 stored`n",$stored37);
	legacy_addnav("`b`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`b" , "runmodule.php?module=houses&op=take37");
	} else {}
	if ($stored38 > 0) {
	output("`2You have %s `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 stored`n",$stored38);
	legacy_addnav("`b`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`b" , "runmodule.php?module=houses&op=take38");
	} else {}
	if ($stored43 > 0) {
	output("`2You have %s `^Lucky Dip `@Voucher`2 stored`n",$stored43);
	legacy_addnav("`b`^Lucky Dip `@Voucher`b" , "runmodule.php?module=houses&op=take43");
	} else {}
	if ($stored44 > 0) {
	output("`2You have %s `%Jewel `^Voucher`2 stored`n",$stored44);
	if ($item44 < 1) {
	legacy_addnav("`b`%Jewel `^Voucher`b" , "runmodule.php?module=houses&op=take44");
	} else {}
	} else {}
	if ($stored49 > 0) {
	output("`2You have %s `\$PVP Voucher`2 stored`n",$stored49);
	if ($item49 < 1) {
	legacy_addnav("`b`\$PVP Voucher`b" , "runmodule.php?module=houses&op=take49");
	} else {}
	} else {}
	if ($stored50 > 0) {
	output("`2You have %s `qBread `4Voucher`2 stored`n",$stored50);
	legacy_addnav("`b`qBread `4Voucher`b" , "runmodule.php?module=houses&op=take50");
	} else {}
	if ($stored65 > 0) {
	output("`2You have %s `@Search Voucher`2 stored`n",$stored65);
	legacy_addnav("`b`@Search Voucher`b" , "runmodule.php?module=houses&op=take65");
	} else {}
	if ($stored66 > 0) {
	output("`2You have %s `#Old House Pass`2 stored`n",$stored66);
	legacy_addnav("`b`#Old House Pass`b" , "runmodule.php?module=houses&op=take66");
	} else {}
	if ($stored67 > 0) {
	output("`2You have %s `7Jail Pass`2 stored`n",$stored67);
	legacy_addnav("`b`7Jail Pass`b" , "runmodule.php?module=houses&op=take67");
	} else {}
	if ($stored68 > 0) {
	output("`2You have %s `4Armor Pass`2 stored`n",$stored68);
	legacy_addnav("`b`4Armor Pass`b" , "runmodule.php?module=houses&op=take68");
	} else {}
	if ($stored69 > 0) {
	output("`2You have %s `%Heidi Pass`2 stored`n",$stored69);
	legacy_addnav("`b`%Heidi Pass`b" , "runmodule.php?module=houses&op=take69");
	} else {}
	if ($stored70 > 0) {
	output("`2You have %s `6Stables Pass`2 stored`n",$stored70);
	legacy_addnav("`b`6Stables Pass`b" , "runmodule.php?module=houses&op=take70");
	} else {}
	if ($stored71 > 0) {
	output("`2You have %s `QHOF Pass`2 stored`n",$stored71);
	legacy_addnav("`b`QHOF Pass`b" , "runmodule.php?module=houses&op=take71");
	} else {}
	if ($stored72 > 0) {
	output("`2You have %s `LDocks Pass`2 stored`n",$stored72);
	legacy_addnav("`b`LDocks Pass`b" , "runmodule.php?module=houses&op=take72");
	} else {}
	if ($stored99 > 0) {
	output("`2You have %s `!Master Rematch`2 stored`n",$stored99);
	legacy_addnav("`b`!Master Rematch`b" , "runmodule.php?module=houses&op=take99");
	} else {}
	if ($stored104 > 0) {
	output("`2You have %s `tSpanking `6Voucher`2 stored`n",$stored104);
	legacy_addnav("`b`tSpanking `6Voucher`b" , "runmodule.php?module=houses&op=take104");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Deposit Items ");
	legacy_addnav("`b`@Deposit Items`b", "runmodule.php?module=houses&op=nightdeposit");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
	}
	if ($op=="nightdeposit"){
	require_once("modules/lib/itemhandler.php");
        $hasit33 = get_inventory_item((int)33);
	$item33 = $hasit33['quantity'];
	$hasit34 = get_inventory_item((int)34);
	$item34 = $hasit34['quantity'];
	$hasit35 = get_inventory_item((int)35);
	$item35 = $hasit35['quantity'];
	$hasit36 = get_inventory_item((int)36);
	$item36 = $hasit36['quantity'];
	$hasit37 = get_inventory_item((int)37);
	$item37 = $hasit37['quantity'];
	$hasit38 = get_inventory_item((int)38);
	$item38 = $hasit38['quantity'];
	$hasit43 = get_inventory_item((int)43);
	$item43 = $hasit43['quantity'];
	$hasit44 = get_inventory_item((int)44);
	$item44 = $hasit44['quantity'];
	$hasit49 = get_inventory_item((int)49);
	$item49 = $hasit49['quantity'];
	$hasit50 = get_inventory_item((int)50);
	$item50 = $hasit50['quantity'];
	$hasit65 = get_inventory_item((int)65);
	$item65 = $hasit65['quantity'];
	$hasit66 = get_inventory_item((int)66);
	$item66 = $hasit66['quantity'];
	$hasit67 = get_inventory_item((int)67);
	$item67 = $hasit67['quantity'];
	$hasit68 = get_inventory_item((int)68);
	$item68 = $hasit68['quantity'];
	$hasit69 = get_inventory_item((int)69);
	$item69 = $hasit69['quantity'];
	$hasit70 = get_inventory_item((int)70);
	$item70 = $hasit70['quantity'];
	$hasit71 = get_inventory_item((int)71);
	$item71 = $hasit71['quantity'];
	$hasit72 = get_inventory_item((int)72);
	$item72 = $hasit72['quantity'];
	$hasit99 = get_inventory_item((int)99);
	$item99 = $hasit99['quantity'];
	$hasit104 = get_inventory_item((int)104);
	$item104 = $hasit104['quantity'];
	legacy_rawoutput("<big>");
	legacy_addnav(" Place In Nightstand ");
	if ($item33 > 0) {
	output("`2You have %s `QO`&r`)e `QVou`&ch`)er`2 on hand`n",$item33);
	legacy_addnav("`b`QO`&r`)e `QVou`&ch`)er`b" , "runmodule.php?module=houses&op=dep33");
	} else {}
	if ($item34 > 0) {
	output("`2You have %s `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 on hand`n",$item34);
	legacy_addnav("`b`4L`6u`4m`6b`4e`6r `4Vou`6cher`b" , "runmodule.php?module=houses&op=dep34");
	} else {}
	if ($item35 > 0) {
	output("`2You have %s `&S`)t`&o`)n`&e Vo`)uch`&er`2 on hand`n",$item35);
	legacy_addnav("`b`&S`)t`&o`)n`&e Vo`)uch`&er`b" , "runmodule.php?module=houses&op=dep35");
	} else {}
	if ($item36 > 0) {
	output("`2You have %s `%Ruins `6Voucher`2 on hand`n",$item36);
	legacy_addnav("`b`%Ruins `6Voucher`b" , "runmodule.php?module=houses&op=dep36");
	} else {}
	if ($item37 > 0) {
	output("`2You have %s `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 on hand`n",$item37);
	legacy_addnav("`b`#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`b" , "runmodule.php?module=houses&op=dep37");
	} else {}
	if ($item38 > 0) {
	output("`2You have %s `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 on hand`n",$item38);
	legacy_addnav("`b`@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`b" , "runmodule.php?module=houses&op=dep38");
	} else {}
	if ($item43 > 0) {
	output("`2You have %s `^Lucky Dip `@Voucher`2 on hand`n",$item43);
	legacy_addnav("`b`^Lucky Dip `@Voucher`b" , "runmodule.php?module=houses&op=dep43");
	} else {}
	if ($item44 > 0) {
	output("`2You have %s `%Jewel `^Voucher`2 on hand`n",$item44);
	legacy_addnav("`b`%Jewel `^Voucher`b" , "runmodule.php?module=houses&op=dep44");
	} else {}
	if ($item49 > 0) {
	output("`2You have %s `\$PVP Voucher`2 on hand`n",$item49);
	legacy_addnav("`b`\$PVP Voucher`b" , "runmodule.php?module=houses&op=dep49");
	} else {}
	if ($item50 > 0) {
	output("`2You have %s `qBread `4Voucher`2 on hand`n",$item50);
	legacy_addnav("`b`qBread `4Voucher`b" , "runmodule.php?module=houses&op=dep50");
	} else {}
	if ($item65 > 0) {
	output("`2You have %s `@Search Voucher`2 on hand`n",$item65);
	legacy_addnav("`b`@Search Voucher`b" , "runmodule.php?module=houses&op=dep65");
	} else {}
	if ($item66 > 0) {
	output("`2You have %s `#Old House Pass`2 on hand`n",$item66);
	legacy_addnav("`b`#Old House Pass`b" , "runmodule.php?module=houses&op=dep66");
	} else {}
	if ($item67 > 0) {
	output("`2You have %s `7Jail Pass`2 on hand`n",$item67);
	legacy_addnav("`b`7Jail Pass`b" , "runmodule.php?module=houses&op=dep67");
	} else {}
	if ($item68 > 0) {
	output("`2You have %s `4Armor Pass`2 on hand`n",$item68);
	legacy_addnav("`b`4Armor Pass`b" , "runmodule.php?module=houses&op=dep68");
	} else {}
	if ($item69 > 0) {
	output("`2You have %s `%Heidi Pass`2 on hand`n",$item69);
	legacy_addnav("`b`%Heidi Pass`b" , "runmodule.php?module=houses&op=dep69");
	} else {}
	if ($item70 > 0) {
	output("`2You have %s `6Stables Pass`2 on hand`n",$item70);
	legacy_addnav("`b`6Stables Pass`b" , "runmodule.php?module=houses&op=dep70");
	} else {}
	if ($item71 > 0) {
	output("`2You have %s `QHOF Pass`2 on hand`n",$item71);
	legacy_addnav("`b`QHOF Pass`b" , "runmodule.php?module=houses&op=dep71");
	} else {}
	if ($item72 > 0) {
	output("`2You have %s `LDocks Pass`2 on hand`n",$item72);
	legacy_addnav("`b`LDocks Pass`b" , "runmodule.php?module=houses&op=dep72");
	} else {}
	if ($item99 > 0) {
	output("`2You have %s `!Master Rematch`2 on hand`n",$item99);
	legacy_addnav("`b`!Master Rematch`b" , "runmodule.php?module=houses&op=dep99");
	} else {}
	if ($item104 > 0) {
	output("`2You have %s `tSpanking `6Voucher`2 on hand`n",$item104);
	legacy_addnav("`b`tSpanking `6Voucher`b" , "runmodule.php?module=houses&op=dep104");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Nightstand ");
	legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
        }
        if ($op=="dep33"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored33 = legacy_get_module_pref("nightitem33");
        $newamt33 = (legacy_num($stored33) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `QO`&r`)e `QVou`&ch`)er`2 into the nightstand.");
        remove_item(33);
        legacy_set_module_pref("nightitem33",$newamt33);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `QO`&r`)e `QVou`&ch`)er`2 left in the nightstand.",$newamt33);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep34"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored34 = legacy_get_module_pref("nightitem34");
        $newamt34 = (legacy_num($stored34) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 into the nightstand.");
        remove_item(34);
        legacy_set_module_pref("nightitem34",$newamt34);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 left in the nightstand.",$newamt34);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep35"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored35 = legacy_get_module_pref("nightitem35");
        $newamt35 = (legacy_num($stored35) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `&S`)t`&o`)n`&e Vo`)uch`&er`2 into the nightstand.");
        remove_item(35);
        legacy_set_module_pref("nightitem35",$newamt35);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `&S`)t`&o`)n`&e Vo`)uch`&er`2 left in the nightstand.",$newamt35);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep36"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored36 = legacy_get_module_pref("nightitem36");
        $newamt36 = (legacy_num($stored36) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `%Ruins `6Voucher`2 into the nightstand.");
        remove_item(36);
        legacy_set_module_pref("nightitem36",$newamt36);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Ruins `6Voucher`2 left in the nightstand.",$newamt36);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep37"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored37 = legacy_get_module_pref("nightitem37");
        $newamt37 = (legacy_num($stored37) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 into the nightstand.");
        remove_item(37);
        legacy_set_module_pref("nightitem37",$newamt37);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 left in the nightstand.",$newamt37);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep38"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored38 = legacy_get_module_pref("nightitem38");
        $newamt38 = (legacy_num($stored38) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 into the nightstand.");
        remove_item(38);
        legacy_set_module_pref("nightitem38",$newamt38);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 left in the nightstand.",$newamt38);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep43"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored43 = legacy_get_module_pref("nightitem43");
        $newamt43 = (legacy_num($stored43) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `^Lucky Dip `@Voucher`2 into the nightstand.");
        remove_item(43);
        legacy_set_module_pref("nightitem43",$newamt43);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `^Lucky Dip `@Voucher`2 left in the nightstand.",$newamt43);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep44"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored44 = legacy_get_module_pref("nightitem44");
        $newamt44 = (legacy_num($stored44) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `%Jewel `^Voucher`2 into the nightstand.");
        remove_item(44);
        legacy_set_module_pref("nightitem44",$newamt44);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Jewel `^Voucher`2 left in the nightstand.",$newamt44);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep49"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored49 = legacy_get_module_pref("nightitem49");
        $newamt49 = (legacy_num($stored49) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `\$PVP Voucher`2 into the nightstand.");
        remove_item(49);
        legacy_set_module_pref("nightitem49",$newamt49);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `\$PVP Voucher`2 left in the nightstand.",$newamt49);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep50"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored50 = legacy_get_module_pref("nightitem50");
        $newamt50 = (legacy_num($stored50) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a`q Bread `4Voucher`2 into the nightstand.");
        remove_item(50);
        legacy_set_module_pref("nightitem50",$newamt50);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `qBread `4Voucher`2 left in the nightstand.",$newamt50);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep65"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored65 = legacy_get_module_pref("nightitem65");
        $newamt65 = (legacy_num($stored65) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `@Search Voucher`2 into the nightstand.");
        remove_item(65);
        legacy_set_module_pref("nightitem65",$newamt65);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `@Search Voucher`2 left in the nightstand.",$newamt65);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep66"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored66 = legacy_get_module_pref("nightitem66");
        $newamt66 = (legacy_num($stored66) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `#Old House Pass`2 into the nightstand.");
        remove_item(66);
        legacy_set_module_pref("nightitem66",$newamt66);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `#Old House Pass`2 left in the nightstand.",$newamt66);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep67"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored67 = legacy_get_module_pref("nightitem67");
        $newamt67 = (legacy_num($stored67) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `7Jail Pass`2 into the nightstand.");
        remove_item(67);
        legacy_set_module_pref("nightitem67",$newamt67);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `7Jail Pass`2 left in the nightstand.",$newamt67);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep68"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored68 = legacy_get_module_pref("nightitem68");
        $newamt68 = (legacy_num($stored68) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put an `4Armor Pass`2 into the nightstand.");
        remove_item(68);
        legacy_set_module_pref("nightitem68",$newamt68);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `4Armor Pass`2 left in the nightstand.",$newamt68);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep69"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored69 = legacy_get_module_pref("nightitem69");
        $newamt69 = (legacy_num($stored69) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `%Heidi Pass`2 into the nightstand.");
        remove_item(69);
        legacy_set_module_pref("nightitem69",$newamt69);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Heidi Pass`2 left in the lardernightstand.",$newamt69);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep70"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored70 = legacy_get_module_pref("nightitem70");
        $newamt70 = (legacy_num($stored70) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `6Stables Pass`2 into the nightstand.");
        remove_item(70);
        legacy_set_module_pref("nightitem70",$newamt70);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `6Stables Pass`2 left in the nightstand.",$newamt70);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep71"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored71 = legacy_get_module_pref("nightitem71");
        $newamt71 = (legacy_num($stored71) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `QHOF Pass`2 into the nightstand.");
        remove_item(71);
        legacy_set_module_pref("nightitem71",$newamt71);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `QHOF Pass`2 left in the nightstand.",$newamt71);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep72"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored72 = legacy_get_module_pref("nightitem72");
        $newamt72 = (legacy_num($stored72) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `LDocks Pass`2 into the nightstand.");
        remove_item(72);
        legacy_set_module_pref("nightitem72",$newamt72);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `LDocks Pass`2 left in the nightstand.",$newamt72);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep99"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored99 = legacy_get_module_pref("nightitem99");
        $newamt99 = (legacy_num($stored99) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `!Master Rematch`2 into the nightstand.");
        remove_item(99);
        legacy_set_module_pref("nightitem99",$newamt99);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `!Master Rematch`2 left in the nightstand.",$newamt99);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="dep104"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $stored104 = legacy_get_module_pref("nightitem104");
        $newamt104 = (legacy_num($stored104) + 1);
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) +1);
        output("`2You put a `tSpanking `6Voucher`2 into the nightstand.");
        remove_item(104);
        legacy_set_module_pref("nightitem104",$newamt104);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `tSpanking `6Voucher`2 left in the nightstand.",$newamt104);
        legacy_addnav("`b`EBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take33"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored33 = legacy_get_module_pref("nightitem33");
        $newamt33 = (legacy_num($stored33) -1);
        output("`2You take one `QO`&r`)e `QVou`&ch`)er`2 from the nightstand.");
        add_item(33);
        legacy_set_module_pref("nightitem33",$newamt33);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `QO`&r`)e `QVou`&ch`)er`2 left in the nightstand.",$newamt33);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take34"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored34 = legacy_get_module_pref("nightitem34");
        $newamt34 = (legacy_num($stored34) -1);
        output("`2You take one `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 from the nightstand.");
        add_item(34);
        legacy_set_module_pref("nightitem34",$newamt34);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `4L`6u`4m`6b`4e`6r `4Vou`6cher`2 left in the nightstand.",$newamt34);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take35"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored35 = legacy_get_module_pref("nightitem35");
        $newamt35 = (legacy_num($stored35) -1);
        output("`2You take one `&S`)t`&o`)n`&e Vo`)uch`&er`2 from the nightstand.");
        add_item(35);
        legacy_set_module_pref("nightitem35",$newamt35);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `&S`)t`&o`)n`&e Vo`)uch`&er`2 left in the nightstand.",$newamt35);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take36"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored36 = legacy_get_module_pref("nightitem36");
        $newamt36 = (legacy_num($stored36) -1);
        output("`2You take one `%Ruins `6Voucher`2 from the nightstand.");
        add_item(36);
        legacy_set_module_pref("nightitem36",$newamt36);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Ruins `6Voucher`2 left in the nightstand.",$newamt36);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take37"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored37 = legacy_get_module_pref("nightitem37");
        $newamt37 = (legacy_num($stored37) -1);
        output("`2You take one `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 from the nightstand.");
        add_item(37);
        legacy_set_module_pref("nightitem37",$newamt37);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `#F`3i`#s`3h`#i`3n`#g V`3o`#u`3c`#h`3e`#r`2 left in the nightstand.",$newamt37);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take38"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored38 = legacy_get_module_pref("nightitem38");
        $newamt38 = (legacy_num($stored38) -1);
        output("`2You take one `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 from the nightstand.");
        add_item(38);
        legacy_set_module_pref("nightitem38",$newamt38);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `@A`\$pp`1l`&e `@Vo`\$uc`1he`&r`2 left in the nightstand.",$newamt38);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take43"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored43 = legacy_get_module_pref("nightitem43");
        $newamt43 = (legacy_num($stored43) -1);
        output("`2You take one `^Lucky Dip `@Voucher`2 from the nightstand.");
        add_item(43);
        legacy_set_module_pref("nightitem43",$newamt43);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `^Lucky Dip `@Voucher`2 left in the nightstand.",$newamt43);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take44"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored44 = legacy_get_module_pref("nightitem44");
        $newamt44 = (legacy_num($stored44) -1);
        output("`2You take one `%Jewel `^Voucher`2 from the nightstand.");
        add_item(44);
        legacy_set_module_pref("nightitem44",$newamt44);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Jewel `^Voucher`2 left in the nightstand.",$newamt44);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take49"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored49 = legacy_get_module_pref("nightitem49");
        $newamt49 = (legacy_num($stored49) -1);
        output("`2You take one `\$PVP Voucher`2 from the nightstand.");
        add_item(49);
        legacy_set_module_pref("nightitem49",$newamt49);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `\$PVP Voucher`2 left in the nightstand.",$newamt49);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take50"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored50 = legacy_get_module_pref("nightitem50");
        $newamt50 = (legacy_num($stored50) -1);
        output("`2You take one `qBread `4Voucher`2 from the nightstand.");
        add_item(50);
        legacy_set_module_pref("nightitem50",$newamt50);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `qBread `4Voucher`2 left in the nightstand.",$newamt50);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take65"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored65 = legacy_get_module_pref("nightitem65");
        $newamt65 = (legacy_num($stored65) -1);
        output("`2You take one `@Search Voucher`2 from the nightstand.");
        add_item(65);
        legacy_set_module_pref("nightitem65",$newamt65);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `@Search Voucher`2 left in the nightstand.",$newamt65);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take66"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored66 = legacy_get_module_pref("nightitem66");
        $newamt66 = (legacy_num($stored66) -1);
        output("`2You take one `#Old House Pass`2 from the nightstand.");
        add_item(66);
        legacy_set_module_pref("nightitem66",$newamt66);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `#Old House Pass`2 left in the nightstand.",$newamt66);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take67"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored67 = legacy_get_module_pref("nightitem67");
        $newamt67 = (legacy_num($stored67) -1);
        output("`2You take one `7Jail Pass`2 from the nightstand.");
        add_item(67);
        legacy_set_module_pref("nightitem67",$newamt67);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `7Jail Pass`2 left in the nightstand.",$newamt67);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take68"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored68 = legacy_get_module_pref("nightitem68");
        $newamt68 = (legacy_num($stored68) -1);
        output("`2You take one `4Armor Pass`2 from the nightstand.");
        add_item(68);
        legacy_set_module_pref("nightitem68",$newamt68);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `4Armor Pass`2 left in the nightstand.",$newamt68);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take69"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored69 = legacy_get_module_pref("nightitem69");
        $newamt69 = (legacy_num($stored69) -1);
        output("`2You take one `%Heidi Pass`2 from the nightstand.");
        add_item(69);
        legacy_set_module_pref("nightitem69",$newamt69);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `%Heidi Pass`2 left in the nightstand.",$newamt69);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take70"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored70 = legacy_get_module_pref("nightitem70");
        $newamt70 = (legacy_num($stored70) -1);
        output("`2You take one `6Stables Pass`2 from the nightstand.");
        add_item(70);
        legacy_set_module_pref("nightitem70",$newamt70);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `6Stables Pass`2 left in the nightstand.",$newamt70);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take71"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored71 = legacy_get_module_pref("nightitem71");
        $newamt71 = (legacy_num($stored71) -1);
        output("`2You take one `QHOF Pass`2 from the nightstand.");
        add_item(71);
        legacy_set_module_pref("nightitem71",$newamt71);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `QHOF Pass`2 left in the nightstand.",$newamt71);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take72"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored72 = legacy_get_module_pref("nightitem72");
        $newamt72 = (legacy_num($stored72) -1);
        output("`2You take one `LDocks Pass`2 from the nightstand.");
        add_item(72);
        legacy_set_module_pref("nightitem72",$newamt72);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `LDocks Pass`2 left in the nightstand.",$newamt72);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take99"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored99 = legacy_get_module_pref("nightitem99");
        $newamt99 = (legacy_num($stored99) -1);
        output("`2You take one `!Master Rematch`2 from the nightstand.");
        add_item(99);
        legacy_set_module_pref("nightitem99",$newamt99);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `!Master Rematch`2 left in the nightstand.",$newamt99);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="take104"){
        page_header("Your Nightstand");
        require_once("modules/lib/itemhandler.php");
        $storedtot = legacy_get_module_pref("nightitemtot");
        $newtot = (legacy_num($newtot) -1);
        $stored104 = legacy_get_module_pref("nightitem104");
        $newamt104 = (legacy_num($stored104) -1);
        output("`2You take one `tSpanking `6Voucher`2 from the nightstand.");
        add_item(104);
        legacy_set_module_pref("nightitem104",$newamt104);
        legacy_set_module_pref("nightitemtot",$newtot);
        output("`2You have %s `tSpanking `6Voucher`2 left in the nightstand.",$newamt104);
        legacy_addnav("`b`tBack To Nightstand`b", "runmodule.php?module=houses&op=nightstand");
        legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
        page_footer();
        }
        if ($op=="strongbox"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$hasit79 = get_inventory_item((int)79);
	$item79 = $hasit79['quantity'];
	$hasit81 = get_inventory_item((int)81);
	$item81 = $hasit81['quantity'];
	$hasit82 = get_inventory_item((int)82);
	$item82 = $hasit82['quantity'];
	$hasit83 = get_inventory_item((int)83);
	$item83 = $hasit83['quantity'];
	$hasit84 = get_inventory_item((int)84);
	$item84 = $hasit84['quantity'];
	$hasit87 = get_inventory_item((int)87);
	$item87 = $hasit87['quantity'];
	$hasit88 = get_inventory_item((int)88);
	$item88 = $hasit88['quantity'];
	$hasit89 = get_inventory_item((int)89);
	$item89 = $hasit89['quantity'];
	$hasit90 = get_inventory_item((int)90);
	$item90 = $hasit90['quantity'];
	$hasit91 = get_inventory_item((int)91);
	$item91 = $hasit91['quantity'];
	$hasit92 = get_inventory_item((int)92);
	$item92 = $hasit92['quantity'];
	$hasit93 = get_inventory_item((int)93);
	$item93 = $hasit93['quantity'];
	$hasit94 = get_inventory_item((int)94);
	$item94 = $hasit94['quantity'];
	$hasit95 = get_inventory_item((int)95);
	$item95 = $hasit95['quantity'];
	$hasit96 = get_inventory_item((int)96);
	$item96 = $hasit96['quantity'];
	$hasit97 = get_inventory_item((int)97);
	$item97 = $hasit97['quantity'];
	$hasit102 = get_inventory_item((int)102);
	$item102 = $hasit102['quantity'];
	$stored79 = legacy_get_module_pref("boxitem79");
	$stored81 = legacy_get_module_pref("boxitem81");
	$stored82 = legacy_get_module_pref("boxitem82");
	$stored83 = legacy_get_module_pref("boxitem83");
	$stored84 = legacy_get_module_pref("boxitem84");
	$stored87 = legacy_get_module_pref("boxitem87");
	$stored88 = legacy_get_module_pref("boxitem88");
	$stored89 = legacy_get_module_pref("boxitem89");
	$stored90 = legacy_get_module_pref("boxitem90");
	$stored91 = legacy_get_module_pref("boxitem91");
	$stored92 = legacy_get_module_pref("boxitem92");
	$stored93 = legacy_get_module_pref("boxitem93");
	$stored94 = legacy_get_module_pref("boxitem94");
	$stored95 = legacy_get_module_pref("boxitem95");
	$stored96 = legacy_get_module_pref("boxitem96");
	$stored97 = legacy_get_module_pref("boxitem97");
	$stored102 = legacy_get_module_pref("boxitem102");
	$storedtot = legacy_get_module_pref("boxitemtot");
	legacy_rawoutput("<big>");
	if ($storedtot != 0) {
	legacy_addnav(" Take Items ");
	} else {}
	if ($stored79 > 0) {
	output("`2You have %s `RCharm Certificate`2 stored`n",$stored79);
	legacy_addnav("`b`RCharm Certificate`b" , "runmodule.php?module=houses&op=take79");
	} else {}
	if ($stored81 > 0) {
	output("`2You have %s `4Battle Certificate`2 stored`n",$stored81);
	legacy_addnav("`b`4Battle Certificate`b" , "runmodule.php?module=houses&op=take81");
	} else {}
	if ($stored82 > 0) {
	output("`2You have %s `3Defense Certificate`2 stored`n",$stored82);
	legacy_addnav("`b`3Defense Certificate`b" , "runmodule.php?module=houses&op=take82");
	} else {}
	if ($stored83 > 0) {
	output("`2You have %s `@Apothecary Pass`2 stored`n",$stored83);
	legacy_addnav("`b`@Apothecary Pass`b" , "runmodule.php?module=houses&op=take83");
	} else {}
	if ($stored84 > 0) {
	output("`2You have %s `VWisdom Certificate`2 stored`n",$stored84);
	legacy_addnav("`b`VWisdom Certificate`b" , "runmodule.php?module=houses&op=take84");
	} else {}
	if ($stored87 > 0) {
	output("`2You have %s `\$Favor Certificate`2 stored`n",$stored87);
	legacy_addnav("`b`\$Favor Certificate`b" , "runmodule.php?module=houses&op=take87");
	} else {}
	if ($stored88 > 0) {
	output("`2You have %s `7Death Certificate`2 stored`n",$stored88);
	legacy_addnav("`b`7Death Certificate`b" , "runmodule.php?module=houses&op=take88");
	} else {}
	if ($stored89 > 0) {
	output("`2You have %s `GStamina Certificate`2 stored`n",$stored89);
	legacy_addnav("`b`GStamina Certificate`b" , "runmodule.php?module=houses&op=take89");
	} else {}
	if ($stored90 > 0) {
	output("`2You have %s `^Gold Mining Certificate`2 stored`n",$stored90);
	legacy_addnav("`b`^Gold Mining Certificate`b" , "runmodule.php?module=houses&op=take91");
	} else {}
	if ($stored91 > 0) {
	output("`2You have %s `%Gem Mining Certificate`2 stored`n",$stored91);
	legacy_addnav("`b`%Gem Mining Certificate`b" , "runmodule.php?module=houses&op=take91");
	} else {}
	if ($stored92 > 0) {
	output("`2You have %s `EPVP Certificate`2 stored`n",$stored92);
	legacy_addnav("`b`EPVP Certificate`b" , "runmodule.php?module=houses&op=take92");
	} else {}
	if ($stored93 > 0) {
	output("`2You have %s Travel Certificate stored`n",$stored93);
	legacy_addnav("`b`2Travel Certificate`b" , "runmodule.php?module=houses&op=take93");
	} else {}
	if ($stored94 > 0) {
	output("`2You have %s `QValor Certificate`2 stored`n",$stored94);
	legacy_addnav("`b`QValor Certificate`b" , "runmodule.php?module=houses&op=take94");
	} else {}
	if ($stored95 > 0) {
	output("`2You have %s `&Ethics Certificate`2 stored`n",$stored95);
	legacy_addnav("`b`&Ethics Certificate`b" , "runmodule.php?module=houses&op=take95");
	} else {}
	if ($stored96 > 0) {
	output("`2You have %s `LTactics Certificate`2 stored`n",$stored96);
	legacy_addnav("`b`LTactics Certificate`b" , "runmodule.php?module=houses&op=take96");
	} else {}
	if ($stored97 > 0) {
	output("`2You have %s `#Fensalir Pass`2 stored`n",$stored97);
	legacy_addnav("`b`#Fensalir Pass`b" , "runmodule.php?module=houses&op=take97");
	} else {}
	if ($stored102 > 0) {
	output("`2You have %s `^M`Gistress `QBattle `tCertificate`2 stored`n",$stored102);
	legacy_addnav("`b`^M`Gistress `QBattle `tCertificate`b" , "runmodule.php?module=houses&op=take102");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Deposit Items ");
	legacy_addnav("`b`@Deposit Items`b", "runmodule.php?module=houses&op=boxdeposit");
	legacy_addnav(" House ");
	legacy_addnav("`#My House","runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="boxdeposit"){
	require_once("modules/lib/itemhandler.php");
	$hasit79 = get_inventory_item((int)79);
	$item79 = $hasit79['quantity'];
	$hasit81 = get_inventory_item((int)81);
	$item81 = $hasit81['quantity'];
	$hasit82 = get_inventory_item((int)82);
	$item82 = $hasit82['quantity'];
	$hasit83 = get_inventory_item((int)83);
	$item83 = $hasit83['quantity'];
	$hasit84 = get_inventory_item((int)84);
	$item84 = $hasit84['quantity'];
	$hasit87 = get_inventory_item((int)87);
	$item87 = $hasit87['quantity'];
	$hasit88 = get_inventory_item((int)88);
	$item88 = $hasit88['quantity'];
	$hasit89 = get_inventory_item((int)89);
	$item89 = $hasit89['quantity'];
	$hasit90 = get_inventory_item((int)90);
	$item90 = $hasit90['quantity'];
	$hasit91 = get_inventory_item((int)91);
	$item91 = $hasit91['quantity'];
	$hasit92 = get_inventory_item((int)92);
	$item92 = $hasit92['quantity'];
	$hasit93 = get_inventory_item((int)93);
	$item93 = $hasit93['quantity'];
	$hasit94 = get_inventory_item((int)94);
	$item94 = $hasit94['quantity'];
	$hasit95 = get_inventory_item((int)95);
	$item95 = $hasit95['quantity'];
	$hasit96 = get_inventory_item((int)96);
	$item96 = $hasit96['quantity'];
	$hasit97 = get_inventory_item((int)97);
	$item97 = $hasit97['quantity'];
	$hasit102 = get_inventory_item((int)102);
	$item102 = $hasit102['quantity'];
	legacy_rawoutput("<big>");
	legacy_addnav(" Place In Strongbox ");
	if ($item79 > 0) {
	output("`2You have %s `RCharm Certificate`2 on hand`n",$item79);
	legacy_addnav("`b`RCharm Certificate`b" , "runmodule.php?module=houses&op=dep79");
	} else {}
	if ($item81 > 0) {
	output("`2You have %s `4Battle Certificate`2 on hand`n",$item81);
	legacy_addnav("`b`4Battle Certificate`b" , "runmodule.php?module=houses&op=dep81");
	} else {}
	if ($item82 > 0) {
	output("`2You have %s `3Defense Certificate`2 on hand`n",$item82);
	legacy_addnav("`b`&S`)t`&o`)n`&e Vo`)uch`&er`b" , "runmodule.php?module=houses&op=dep82");
	} else {}
	if ($item83 > 0) {
	output("`2You have %s `@Apothecary Pass`2 on hand`n",$item83);
	legacy_addnav("`b`@Apothecary Pass`b" , "runmodule.php?module=houses&op=dep83");
	} else {}
	if ($item84 > 0) {
	output("`2You have %s `VWisdom Certificate`2 on hand`n",$item84);
	legacy_addnav("`b`VWisdom Certificate`b" , "runmodule.php?module=houses&op=dep84");
	} else {}
	if ($item87 > 0) {
	output("`2You have %s `\$Favor Certificate`2 on hand`n",$item87);
	legacy_addnav("`b`\$Favor Certificate`b" , "runmodule.php?module=houses&op=dep87");
	} else {}
	if ($item88 > 0) {
	output("`2You have %s `7Death Certificate`2 on hand`n",$item88);
	legacy_addnav("`b`7Death Certificate`b" , "runmodule.php?module=houses&op=dep88");
	} else {}
	if ($item89 > 0) {
	output("`2You have %s `GStamina Certificate`2 on hand`n",$item89);
	legacy_addnav("`b`GStamina Certificate`b" , "runmodule.php?module=houses&op=dep89");
	} else {}
	if ($item90 > 0) {
	output("`2You have %s `^Gold Mining Certificate`2 on hand`n",$item90);
	legacy_addnav("`b`^Gold Mining Certificate`b" , "runmodule.php?module=houses&op=dep90");
	} else {}
	if ($item91 > 0) {
	output("`2You have %s `%Gem Mining Certificate`2 on hand`n",$item91);
	legacy_addnav("`b`%Gem Mining Certificate`b" , "runmodule.php?module=houses&op=dep91");
	} else {}
	if ($item92 > 0) {
	output("`2You have %s `EPVP Certificate`2 on hand`n",$item92);
	legacy_addnav("`b`EPVP Certificate`b" , "runmodule.php?module=houses&op=dep92");
	} else {}
	if ($item93 > 0) {
	output("`2You have %s Travel Certificate on hand`n",$item93);
	legacy_addnav("`b`2Travel Certificate`b" , "runmodule.php?module=houses&op=dep93");
	} else {}
	if ($item94 > 0) {
	output("`2You have %s `QValor Certificate`2 on hand`n",$item94);
	legacy_addnav("`b`QValor Certificate`b" , "runmodule.php?module=houses&op=dep94");
	} else {}
	if ($item95 > 0) {
	output("`2You have %s `&Ethics Certificate`2 on hand`n",$item95);
	legacy_addnav("`b`&Ethics Certificate`b" , "runmodule.php?module=houses&op=dep95");
	} else {}
	if ($item96 > 0) {
	output("`2You have %s `LTactics Certificate`2 on hand`n",$item96);
	legacy_addnav("`b`LTactics Certificate`b" , "runmodule.php?module=houses&op=dep96");
	} else {}
	if ($item97 > 0) {
	output("`2You have %s `#Fensalir Pass`2 on hand`n",$item97);
	legacy_addnav("`b`#Fensalir Pass`b" , "runmodule.php?module=houses&op=dep97");
	} else {}
	if ($item102 > 0) {
	output("`2You have %s `^M`Gistress `QBattle `tCertificate`2 on hand`n",$item102);
	legacy_addnav("`b`^M`Gistress `QBattle `tCertificate`b" , "runmodule.php?module=houses&op=dep102");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep79"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored79 = legacy_get_module_pref("boxitem79");
	$newamt79 = (legacy_num($stored79) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `RCharm Certificate`2 into the strongbox.");
	remove_item(79);
	legacy_set_module_pref("boxitem79",$newamt79);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `RCharm Certificate`2 left in the strongbox.",$newamt79);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep81"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored81 = legacy_get_module_pref("boxitem81");
	$newamt81 = (legacy_num($stored81) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `4Battle Certificate`2 into the strongbox.");
	remove_item(81);
	legacy_set_module_pref("boxitem81",$newamt81);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `4Battle Certificate`2 left in the strongbox.",$newamt81);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep82"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored82 = legacy_get_module_pref("boxitem82");
	$newamt82 = (legacy_num($stored82) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `3Defense Certificate`2 into the strongbox.");
	remove_item(82);
	legacy_set_module_pref("boxitem82",$newamt82);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `3Defense Certificate`2 left in the strongbox.",$newamt82);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep83"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored83 = legacy_get_module_pref("boxitem83");
	$newamt83 = (legacy_num($stored83) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put an `@Apothecary Pass`2 into the strongbox.");
	remove_item(83);
	legacy_set_module_pref("boxitem83",$newamt83);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `@Apothecary Pass`2 left in the strongbox.",$newamt83);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep84"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored84 = legacy_get_module_pref("boxitem84");
	$newamt84 = (legacy_num($stored84) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `VWisdom Certificate`2 into the strongbox.");
	remove_item(84);
	legacy_set_module_pref("boxitem84",$newamt84);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `VWisdom Certificate`2 left in the strongbox.",$newamt84);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep87"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored87 = legacy_get_module_pref("boxitem87");
	$newamt87 = (legacy_num($stored87) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `\$Favor Certificate`2 into the strongbox.");
	remove_item(87);
	legacy_set_module_pref("boxitem87",$newamt87);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `\$Favor Certificate`2 left in the strongbox.",$newamt87);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep88"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored88 = legacy_get_module_pref("boxitem88");
	$newamt88 = (legacy_num($stored88) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `7Death Certificate`2 into the strongbox.");
	remove_item(88);
	legacy_set_module_pref("boxitem88",$newamt88);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `7Death Certificate`2 left in the strongbox.",$newamt88);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep89"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored89 = legacy_get_module_pref("boxitem89");
	$newamt89 = (legacy_num($stored89) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `GStamina Certificate`2 into the strongbox.");
	remove_item(89);
	legacy_set_module_pref("boxitem89",$newamt89);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `GStamina Certificate`2 left in the strongbox.",$newamt89);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep90"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored90 = legacy_get_module_pref("boxitem90");
	$newamt90 = (legacy_num($stored90) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `^Gold Mining Certificate`2 into the strongbox.");
	remove_item(90);
	legacy_set_module_pref("boxitem90",$newamt90);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `^Gold Mining Certificate`2 left in the strongbox.",$newamt90);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep91"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored91 = legacy_get_module_pref("boxitem91");
	$newamt91 = (legacy_num($stored91) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `%Gem Mining Certificate`2 into the strongbox.");
	remove_item(91);
	legacy_set_module_pref("boxitem91",$newamt91);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `%Gem Mining Certificate`2 left in the strongbox.",$newamt91);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep92"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored92 = legacy_get_module_pref("boxitem92");
	$newamt92 = (legacy_num($stored92) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `EPVP Certificate`2 into the strongbox.");
	remove_item(92);
	legacy_set_module_pref("boxitem92",$newamt92);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `EPVP Certificate`2 left in the strongbox.",$newamt92);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep93"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored93 = legacy_get_module_pref("boxitem93");
	$newamt93 = (legacy_num($stored93) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a Travel Certificate into the strongbox.");
	remove_item(93);
	legacy_set_module_pref("boxitem93",$newamt93);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s Travel Certificate left in the strongbox.",$newamt93);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep94"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored94 = legacy_get_module_pref("boxitem94");
	$newamt94 = (legacy_num($stored94) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `QValor Certificate`2 into the strongbox.");
	remove_item(94);
	legacy_set_module_pref("boxitem94",$newamt94);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `QValor Certificate`2 left in the strongbox.",$newamt94);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep95"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored95 = legacy_get_module_pref("boxitem95");
	$newamt95 = (legacy_num($stored95) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put an `&Ethics Certificate`2 into the strongbox.");
	remove_item(95);
	legacy_set_module_pref("boxitem95",$newamt95);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `&Ethics Certificate`2 left in the strongbox.",$newamt95);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep96"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored96 = legacy_get_module_pref("boxitem96");
	$newamt96 = (legacy_num($stored96) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `LTactics Certificate`2 into the strongbox.");
	remove_item(96);
	legacy_set_module_pref("boxitem96",$newamt96);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `LTactics Certificate`2 left in the strongbox.",$newamt96);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep97"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored97 = legacy_get_module_pref("boxitem97");
	$newamt97 = (legacy_num($stored97) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `#Fensalir Pass`2 into the strongbox.");
	remove_item(97);
	legacy_set_module_pref("boxitem97",$newamt97);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `#Fensalir Pass`2 left in the strongbox.",$newamt97);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="dep102"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$stored102 = legacy_get_module_pref("boxitem102");
	$newamt102 = (legacy_num($stored102) + 1);
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `^M`Gistress `QBattle `tCertificate`2 into the strongbox.");
	remove_item(102);
	legacy_set_module_pref("boxitem102",$newamt102);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `^M`Gistress `QBattle `tCertificate`2 left in the strongbox.",$newamt102);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take79"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored79 = legacy_get_module_pref("boxitem79");
	$newamt79 = (legacy_num($stored79) -1);
	output("`2You take one `RCharm Certificate`2 from the strongbox.");
	add_item(79);
	legacy_set_module_pref("boxitem79",$newamt79);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `RCharm Certificate`2 left in the strongbox.",$newamt79);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take81"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored81 = legacy_get_module_pref("boxitem81");
	$newamt81 = (legacy_num($stored81) -1);
	output("`2You take one `4Battle Certificate`2 from the strongbox.");
	add_item(81);
	legacy_set_module_pref("boxitem81",$newamt81);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `4Battle Certificate`2 left in the strongbox.",$newamt81);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take82"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored82 = legacy_get_module_pref("boxitem82");
	$newamt82 = (legacy_num($stored82) -1);
	output("`2You take one `3Defense Certificate`2 from the strongbox.");
	add_item(82);
	legacy_set_module_pref("boxitem82",$newamt82);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `3Defense Certificate`2 left in the strongbox.",$newamt82);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take83"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored83 = legacy_get_module_pref("boxitem83");
	$newamt83 = (legacy_num($stored83) -1);
	output("`2You take one `@Apothecary Pass`2 from the strongbox.");
	add_item(83);
	legacy_set_module_pref("boxitem83",$newamt83);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `@Apothecary Pass`2 left in the strongbox.",$newamt83);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take84"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored84 = legacy_get_module_pref("boxitem84");
	$newamt84 = (legacy_num($stored84) -1);
	output("`2You take one `VWisdom Certificate`2 from the strongbox.");
	add_item(84);
	legacy_set_module_pref("boxitem84",$newamt84);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `VWisdom Certificate`2 left in the strongbox.",$newamt84);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take87"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored87 = legacy_get_module_pref("boxitem87");
	$newamt87 = (legacy_num($stored87) -1);
	output("`2You take one `\$Favor Certificate`2 from the strongbox.");
	add_item(87);
	legacy_set_module_pref("boxitem87",$newamt87);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `\$Favor Certificate`2 left in the strongbox.",$newamt87);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take88"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored88 = legacy_get_module_pref("boxitem88");
	$newamt88 = (legacy_num($stored88) -1);
	output("`2You take one `7Death Certificate`2 from the strongbox.");
	add_item(88);
	legacy_set_module_pref("boxitem88",$newamt88);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `7Death Certificate`2 left in the strongbox.",$newamt88);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take89"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored89 = legacy_get_module_pref("boxitem89");
	$newamt89 = (legacy_num($stored89) -1);
	output("`2You take one `GStamina Certificate`2 from the strongbox.");
	add_item(89);
	legacy_set_module_pref("boxitem89",$newamt89);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `GStamina Certificate`2 left in the strongbox.",$newamt89);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take90"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored90 = legacy_get_module_pref("boxitem90");
	$newamt90 = (legacy_num($stored90) -1);
	output("`2You take one `^Gold Mining Certificate`2 from the strongbox.");
	add_item(90);
	legacy_set_module_pref("boxitem90",$newamt90);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `^Gold Mining Certificate`2 left in the strongbox.",$newamt90);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take91"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored91 = legacy_get_module_pref("boxitem91");
	$newamt91 = (legacy_num($stored91) -1);
	output("`2You take one `%Gem Mining Certificate`2 from the strongbox.");
	add_item(91);
	legacy_set_module_pref("boxitem91",$newamt91);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `%Gem Mining Certificate`2 left in the strongbox.",$newamt91);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take92"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored92 = legacy_get_module_pref("boxitem92");
	$newamt92 = (legacy_num($stored92) -1);
	output("`2You take one `EPVP Certificate`2 from the strongbox.");
	add_item(92);
	legacy_set_module_pref("boxitem92",$newamt92);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `EPVP Certificate`2 left in the strongbox.",$newamt92);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take93"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored93 = legacy_get_module_pref("boxitem93");
	$newamt93 = (legacy_num($stored93) -1);
	output("`2You take one Travel Certificate from the strongbox.");
	add_item(93);
	legacy_set_module_pref("boxitem93",$newamt93);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s Travel Certificate left in the strongbox.",$newamt93);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take94"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored94 = legacy_get_module_pref("boxitem94");
	$newamt94 = (legacy_num($stored94) -1);
	output("`2You take one `QValor Certificate`2 from the strongbox.");
	add_item(94);
	legacy_set_module_pref("boxitem94",$newamt94);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `QValor Certificate`2 left in the strongbox.",$newamt94);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take95"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored95 = legacy_get_module_pref("boxitem95");
	$newamt95 = (legacy_num($stored95) -1);
	output("`2You take one `&Ethics Certificate`2 from the strongbox.");
	add_item(95);
	legacy_set_module_pref("boxitem95",$newamt95);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `&Ethics Certificate`2 left in the strongbox.",$newamt95);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take96"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored96 = legacy_get_module_pref("boxitem96");
	$newamt96 = (legacy_num($stored96) -1);
	output("`2You take one `LTactics Certificate`2 from the strongbox.");
	add_item(96);
	legacy_set_module_pref("boxitem96",$newamt96);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `LTactics Certificate`2 left in the strongbox.",$newamt96);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take97"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored97 = legacy_get_module_pref("boxitem97");
	$newamt97 = (legacy_num($stored97) -1);
	output("`2You take one `#Fensalir Pass`2 from the strongbox.");
	add_item(97);
	legacy_set_module_pref("boxitem97",$newamt97);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `#Fensalir Pass`2 left in the strongbox.",$newamt97);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="take102"){
	page_header("Your Strongbox");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("boxitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored102 = legacy_get_module_pref("boxitem102");
	$newamt102 = (legacy_num($stored102) -1);
	output("`2You take one `^M`Gistress `QBattle `tCertificate`2 from the strongbox.");
	add_item(102);
	legacy_set_module_pref("boxitem102",$newamt102);
	legacy_set_module_pref("boxitemtot",$newtot);
	output("`2You have %s `^M`Gistress `QBattle `tCertificate`2 left in the strongbox.",$newamt102);
	legacy_addnav(" Strongbox ");
	legacy_addnav("`b`7Back To Strongbox`b", "runmodule.php?module=houses&op=strongbox");
	legacy_addnav(" House ");
	legacy_addnav("Return to House", "runmodule.php?module=houses&op=house");
	page_footer();
	}
	if ($op=="armoire"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$hasit15 = get_inventory_item((int)15);
	$item15 = $hasit15['quantity'];
	$hasit27 = get_inventory_item((int)27);
	$item27 = $hasit27['quantity'];
	$hasit30 = get_inventory_item((int)30);
	$item30 = $hasit30['quantity'];
	$hasit39 = get_inventory_item((int)39);
	$item39 = $hasit39['quantity'];
	$hasit45 = get_inventory_item((int)45);
	$item45 = $hasit45['quantity'];
	$hasit46 = get_inventory_item((int)46);
	$item46 = $hasit46['quantity'];
	$hasit47 = get_inventory_item((int)47);
	$item47 = $hasit47['quantity'];
	$hasit48 = get_inventory_item((int)48);
	$item48 = $hasit48['quantity'];
	$hasit74 = get_inventory_item((int)74);
	$item74 = $hasit74['quantity'];
	$hasit108 = get_inventory_item((int)108);
	$item108 = $hasit108['quantity'];
	$hasit109 = get_inventory_item((int)109);
	$item109 = $hasit109['quantity'];
	$hasit110 = get_inventory_item((int)110);
	$item110 = $hasit110['quantity'];
	$hasit111 = get_inventory_item((int)111);
	$item111 = $hasit111['quantity'];
	$stored15 = legacy_get_module_pref("armitem15");
	$stored27 = legacy_get_module_pref("armitem27");
	$stored30 = legacy_get_module_pref("armitem30");
	$stored39 = legacy_get_module_pref("armitem39");
	$stored45 = legacy_get_module_pref("armitem45");
	$stored46 = legacy_get_module_pref("armitem46");
	$stored47 = legacy_get_module_pref("armitem47");
	$stored48 = legacy_get_module_pref("armitem48");
	$stored74 = legacy_get_module_pref("armitem74");
	$stored108 = legacy_get_module_pref("armitem108");
	$stored109 = legacy_get_module_pref("armitem109");
	$stored110 = legacy_get_module_pref("armitem110");
	$stored111 = legacy_get_module_pref("armitem111");
	$storedtot = legacy_get_module_pref("armitemtot");
	legacy_rawoutput("<big>");
	if ($storedtot != 0) {
	legacy_addnav(" Take Items ");
	} else {}
	if ($stored15 > 0) {
	output("`2You have %s `@Mistletoe Arrow`0`2 stored`n",$stored15);
	if ($item15 < 1) {
	legacy_addnav("`b`@Mistletoe Arrow`0`b" , "runmodule.php?module=houses&op=take15");
	} else {}
	} else {}
	if ($stored27 > 0) {
	output("`2You have %s `%K`!ujitai `%T`!hrowing `%S`!tars`2 stored`n",$stored27);
	legacy_addnav("`b`%K`!ujitai `%T`!hrowing `%S`!tars`b" , "runmodule.php?module=houses&op=take27");
	} else {}
	if ($stored30 > 0) {
	output("`2You have %s `\$De`4a`\$th `4D`\$ar`4t`\$s`2 stored`n",$stored30);
	legacy_addnav("`b`\$De`4a`\$th `4D`\$ar`4t`\$s`b" , "runmodule.php?module=houses&op=take30");
	} else {}
	if ($stored39 > 0) {
	output("`2You have %s `%Sweet `&Tooth`2 stored`n",$stored39);
	legacy_addnav("`b`%Sweet `&Tooth`b" , "runmodule.php?module=houses&op=take39");
	} else {}
	if ($stored45 > 0) {
	output("`2You have %s `&Skeleton `^Key`2 stored`n",$stored45);
	legacy_addnav("`b`&Skeleton `^Key`b" , "runmodule.php?module=houses&op=take45");
	} else {}
	if ($stored46 > 0) {
	output("`2You have %s `QMeal `\$Ticket`2 stored`n",$stored46);
	legacy_addnav("`b`QMeal `\$Ticket`b" , "runmodule.php?module=houses&op=take46");
	} else {}
	if ($stored47 > 0) {
	output("`2You have %s `QCarving Certificate`2 stored`n",$stored47);
	legacy_addnav("`b`QCarving Certificate`b" , "runmodule.php?module=houses&op=take47");
	} else {}
	if ($stored48 > 0) {
	output("`2You have %s `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 stored`n",$stored48);
	legacy_addnav("`b`1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`b" , "runmodule.php?module=houses&op=take48");
	} else {}
	if ($stored74 > 0) {
	output("`2You have %s `6Tardis Token`2 stored`n",$stored74);
	if ($item74 < 1) {
	legacy_addnav("`b`6Tardis Token`b" , "runmodule.php?module=houses&op=take74");
	} else {}
	} else {}
	if ($stored108 > 0) {
	output("`2You have %s `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 stored`n",$stored108);
	legacy_addnav("`b`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`b" , "runmodule.php?module=houses&op=take108");
	} else {}
	if ($stored109 > 0) {
	output("`2You have %s `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 stored`n",$stored109);
	legacy_addnav("`b`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`b" , "runmodule.php?module=houses&op=take109");
	} else {}
	if ($stored110 > 0) {
	output("`2You have %s `GPruning `7Shears`2 stored`n",$stored110);
	legacy_addnav("`b`GPruning `7Shears`b" , "runmodule.php?module=houses&op=take110");
	} else {}
	if ($stored111 > 0) {
	output("`2You have %s `tFine-Grain Sand`2 stored`n",$stored111);
	legacy_addnav("`b`tFine-Grain Sand`b" , "runmodule.php?module=houses&op=take111");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Deposit Items ");
	legacy_addnav("`b`@Deposit Items`b", "runmodule.php?module=houses&op=armdeposit");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="armdeposit"){
	require_once("modules/lib/itemhandler.php");
	$hasit15 = get_inventory_item((int)15);
	$item15 = $hasit15['quantity'];
	$hasit27 = get_inventory_item((int)27);
	$item27 = $hasit27['quantity'];
	$hasit30 = get_inventory_item((int)30);
	$item30 = $hasit30['quantity'];
	$hasit39 = get_inventory_item((int)39);
	$item39 = $hasit39['quantity'];
	$hasit45 = get_inventory_item((int)45);
	$item45 = $hasit45['quantity'];
	$hasit46 = get_inventory_item((int)46);
	$item46 = $hasit46['quantity'];
	$hasit47 = get_inventory_item((int)47);
	$item47 = $hasit47['quantity'];
	$hasit48 = get_inventory_item((int)48);
	$item48 = $hasit48['quantity'];
	$hasit74 = get_inventory_item((int)74);
	$item74 = $hasit74['quantity'];
	$hasit108 = get_inventory_item((int)108);
	$item108 = $hasit108['quantity'];
	$hasit109 = get_inventory_item((int)109);
	$item109 = $hasit109['quantity'];
	$hasit110 = get_inventory_item((int)110);
	$item110 = $hasit110['quantity'];
	$hasit111 = get_inventory_item((int)111);
	$item111 = $hasit111['quantity'];
	legacy_rawoutput("<big>");
	legacy_addnav(" Place In Armoire ");
	if ($item15 > 0) {
	output("`2You have %s `@Mistletoe Arrow`0`2 on hand`n",$item15);
	legacy_addnav("`b`@Mistletoe Arrow`0`b" , "runmodule.php?module=houses&op=dep15");
	} else {}
	if ($item27 > 0) {
	output("`2You have %s `%K`!ujitai `%T`!hrowing `%S`!tars`2 on hand`n",$item27);
	legacy_addnav("`b`%K`!ujitai `%T`!hrowing `%S`!tars`b" , "runmodule.php?module=houses&op=dep27");
	} else {}
	if ($item30 > 0) {
	output("`2You have %s `\$De`4a`\$th `4D`\$ar`4t`\$s`2 on hand`n",$item30);
	legacy_addnav("`b`\$De`4a`\$th `4D`\$ar`4t`\$s`b" , "runmodule.php?module=houses&op=dep30");
	} else {}
	if ($item39 > 0) {
	output("`2You have %s `%Sweet `&Tooth`2 on hand`n",$item39);
	legacy_addnav("`b`%Sweet `&Tooth`b" , "runmodule.php?module=houses&op=dep39");
	} else {}
	if ($item45 > 0) {
	output("`2You have %s `&Skeleton `^Key`2 on hand`n",$item45);
	legacy_addnav("`b`&Skeleton `^Key`b" , "runmodule.php?module=houses&op=dep45");
	} else {}
	if ($item46 > 0) {
	output("`2You have %s `QMeal `\$Ticket`2 on hand`n",$item46);
	legacy_addnav("`b`QMeal `\$Ticket`b" , "runmodule.php?module=houses&op=dep46");
	} else {}
	if ($item47 > 0) {
	output("`2You have %s `QCarving Certificate`2 on hand`n",$item47);
	legacy_addnav("`b`QCarving Certificate`b" , "runmodule.php?module=houses&op=dep47");
	} else {}
	if ($item48 > 0) {
	output("`2You have %s `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 on hand`n",$item48);
	legacy_addnav("`b`1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`b" , "runmodule.php?module=houses&op=dep48");
	} else {}
	if ($item74 > 0) {
	output("`2You have %s `6Tardis Token`2 on hand`n",$item74);
	legacy_addnav("`b`6Tardis Token`b" , "runmodule.php?module=houses&op=dep74");
	} else {}
	if ($item108 > 0) {
	output("`2You have %s `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 on hand`n",$item108);
	legacy_addnav("`b`@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`b" , "runmodule.php?module=houses&op=dep108");
	} else {}
	if ($item109 > 0) {
	output("`2You have %s `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 on hand`n",$item109);
	legacy_addnav("`b`\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`b" , "runmodule.php?module=houses&op=dep109");
	} else {}
	if ($item110 > 0) {
	output("`2You have %s `GPruning `7Shears`2 on hand`n",$item110);
	legacy_addnav("`b`GPruning `7Shears`b" , "runmodule.php?module=houses&op=dep110");
	} else {}
	if ($item111 > 0) {
	output("`2You have %s `tFine-Grain Sand`2 on hand`n",$item111);
	legacy_addnav("`b`tFine-Grain Sand`b" , "runmodule.php?module=houses&op=dep111");
	} else {}
	legacy_rawoutput("</big>");
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep15"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored15 = legacy_get_module_pref("armitem15");
	$newamt15 = (legacy_num($stored15) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `@Mistletoe Arrow`0`2 into the armoire.");
	remove_item(15);
	legacy_set_module_pref("armitem15",$newamt15);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `@Mistletoe Arrow`0`2 left in the armoire.",$newamt15);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep27"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored27 = legacy_get_module_pref("armitem27");
	$newamt27 = (legacy_num($stored27) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `%K`!ujitai `%T`!hrowing `%S`!tars`2 into the armoire.");
	remove_item(27);
	legacy_set_module_pref("armitem27",$newamt27);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `%K`!ujitai `%T`!hrowing `%S`!tars`2 left in the armoire.",$newamt27);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep30"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored30 = legacy_get_module_pref("armitem30");
	$newamt30 = (legacy_num($stored30) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `\$De`4a`\$th `4D`\$ar`4t`\$s`2 into the armoire.");
	remove_item(30);
	legacy_set_module_pref("armitem30",$newamt30);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `\$De`4a`\$th `4D`\$ar`4t`\$s`2 left in the armoire.",$newamt30);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep39"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored39 = legacy_get_module_pref("armitem39");
	$newamt39 = (legacy_num($stored39) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `%Sweet `&Tooth`2 into the armoire.");
	remove_item(39);
	legacy_set_module_pref("armitem39",$newamt39);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `%Sweet `&Tooth`2 left in the armoire.",$newamt39);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep45"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored45 = legacy_get_module_pref("armitem45");
	$newamt45 = (legacy_num($stored45) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `&Skeleton `^Key`2 into the armoire.");
	remove_item(45);
	legacy_set_module_pref("armitem45",$newamt45);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `&Skeleton `^Key`2 left in the armoire.",$newamt45);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep46"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored46 = legacy_get_module_pref("armitem46");
	$newamt46 = (legacy_num($stored46) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `QMeal `\$Ticket`2 into the armoire.");
	remove_item(46);
	legacy_set_module_pref("armitem46",$newamt46);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `QMeal `\$Ticket`2 left in the armoire.",$newamt46);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep47"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored47 = legacy_get_module_pref("armitem47");
	$newamt47 = (legacy_num($stored47) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `QCarving Certificate`2 into the armoire.");
	remove_item(47);
	legacy_set_module_pref("armitem47",$newamt47);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `QCarving Certificate`2 left in the armoire.",$newamt47);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep48"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored48 = legacy_get_module_pref("armitem48");
	$newamt48 = (legacy_num($stored48) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 into the armoire.");
	remove_item(48);
	legacy_set_module_pref("armitem48",$newamt48);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 left in the armoire.",$newamt48);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep74"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored74 = legacy_get_module_pref("armitem74");
	$newamt74 = (legacy_num($stored74) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `6Tardis Token`2 into the armoire.");
	remove_item(74);
	legacy_set_module_pref("armitem74",$newamt74);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `6Tardis Token`2 left in the armoire.",$newamt74);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep108"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored108 = legacy_get_module_pref("armitem108");
	$newamt108 = (legacy_num($stored108) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 into the armoire.");
	remove_item(108);
	legacy_set_module_pref("armitem108",$newamt108);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 left in the armoire.",$newamt108);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep109"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored109 = legacy_get_module_pref("armitem109");
	$newamt109 = (legacy_num($stored109) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 into the armoire.");
	remove_item(109);
	legacy_set_module_pref("armitem109",$newamt109);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 left in the armoire.",$newamt109);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep110"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored110 = legacy_get_module_pref("armitem110");
	$newamt110 = (legacy_num($stored110) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `GPruning `7Shears`2 into the armoire.");
	remove_item(110);
	legacy_set_module_pref("armitem110",$newamt110);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `GPruning `7Shears`2 left in the armoire.",$newamt110);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="dep111"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$stored111 = legacy_get_module_pref("armitem111");
	$newamt111 = (legacy_num($stored111) + 1);
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) +1);
	output("`2You put a `tFine-Grain Sand`2 into the armoire.");
	remove_item(111);
	legacy_set_module_pref("armitem111",$newamt111);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `tFine-Grain Sand`2 left in the armoire.",$newamt111);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take15"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored15 = legacy_get_module_pref("armitem15");
	$newamt15 = (legacy_num($stored15) -1);
	output("`2You take one `@Mistletoe Arrow`0`2 from the armoire.");
	add_item(15);
	legacy_set_module_pref("armitem15",$newamt15);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `@Mistletoe Arrow`0`2 left in the armoire.",$newamt15);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take27"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored27 = legacy_get_module_pref("armitem27");
	$newamt27 = (legacy_num($stored27) -1);
	output("`2You take one `%K`!ujitai `%T`!hrowing `%S`!tars`2 from the armoire.");
	add_item(27);
	legacy_set_module_pref("armitem27",$newamt27);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `%K`!ujitai `%T`!hrowing `%S`!tars`2 left in the armoire.",$newamt27);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take30"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored30 = legacy_get_module_pref("armitem30");
	$newamt30 = (legacy_num($stored30) -1);
	output("`2You take one `\$De`4a`\$th `4D`\$ar`4t`\$s`2 from the armoire.");
	add_item(30);
	legacy_set_module_pref("armitem30",$newamt30);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `\$De`4a`\$th `4D`\$ar`4t`\$s`2 left in the armoire.",$newamt30);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take39"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored39 = legacy_get_module_pref("armitem39");
	$newamt39 = (legacy_num($stored39) -1);
	output("`2You take one `%Sweet `&Tooth`2 from the armoire.");
	add_item(39);
	legacy_set_module_pref("armitem39",$newamt39);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `%Sweet `&Tooth`2 left in the armoire.",$newamt39);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take45"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored45 = legacy_get_module_pref("armitem45");
	$newamt45 = (legacy_num($stored45) -1);
	output("`2You take one `&Skeleton `^Key`2 from the armoire.");
	add_item(45);
	legacy_set_module_pref("armitem45",$newamt45);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `&Skeleton `^Key`2 left in the armoire.",$newamt45);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take46"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored46 = legacy_get_module_pref("armitem46");
	$newamt46 = (legacy_num($stored46) -1);
	output("`2You take one `QMeal `\$Ticket`2 from the armoire.");
	add_item(46);
	legacy_set_module_pref("armitem46",$newamt46);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `QMeal `\$Ticket`2 left in the armoire.",$newamt46);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take47"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored47 = legacy_get_module_pref("armitem47");
	$newamt47 = (legacy_num($stored47) -1);
	output("`2You take one `QCarving Certificate`2 from the armoire.");
	add_item(47);
	legacy_set_module_pref("armitem47",$newamt47);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `QCarving Certificate`2 left in the armoire.",$newamt47);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take48"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored48 = legacy_get_module_pref("armitem48");
	$newamt48 = (legacy_num($stored48) -1);
	output("`2You take one `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 from the armoire.");
	add_item(48);
	legacy_set_module_pref("armitem48",$newamt48);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `1P`#a`1c`#k`1i`#n`1g `#S`1n`#o`1w`2 left in the armoire.",$newamt48);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take74"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored74 = legacy_get_module_pref("armitem74");
	$newamt74 = (legacy_num($stored74) -1);
	output("`2You take one `6Tardis Token`2 from the armoire.");
	add_item(74);
	legacy_set_module_pref("armitem74",$newamt74);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `6Tardis Token`2 left in the armoire.",$newamt74);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take108"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored108 = legacy_get_module_pref("armitem108");
	$newamt108 = (legacy_num($stored108) -1);
	output("`2You take one `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 from the armoire.");
	add_item(108);
	legacy_set_module_pref("armitem108",$newamt108);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `@J`\$e`%l`^l`&y `QB`#e`Ra`Gn`2 left in the armoire.",$newamt108);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take109"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored109 = legacy_get_module_pref("armitem109");
	$newamt109 = (legacy_num($stored109) -1);
	output("`2You take one `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 from the armoire.");
	add_item(109);
	legacy_set_module_pref("armitem109",$newamt109);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `\$C`&a`\$n`&d`\$y `&C`\$a`&n`\$e`2 left in the armoire.",$newamt109);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take110"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored110 = legacy_get_module_pref("armitem110");
	$newamt110 = (legacy_num($stored110) -1);
	output("`2You take one `GPruning `7Shears`2 from the armoire.");
	add_item(110);
	legacy_set_module_pref("armitem110",$newamt110);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `GPruning `7Shears`2 left in the armoire.",$newamt110);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
	if ($op=="take111"){
	page_header("Your Armoire");
	require_once("modules/lib/itemhandler.php");
	$storedtot = legacy_get_module_pref("armitemtot");
	$newtot = (legacy_num($newtot) -1);
	$stored111 = legacy_get_module_pref("armitem111");
	$newamt111 = (legacy_num($stored111) -1);
	output("`2You take one `tFine-Grain Sand`2 from the armoire.");
	add_item(111);
	legacy_set_module_pref("armitem111",$newamt111);
	legacy_set_module_pref("armitemtot",$newtot);
	output("`2You have %s `tFine-Grain Sand`2 left in the armoire.",$newamt111);
	legacy_addnav(" Armoire ");
	legacy_addnav("`b`7Back To Armoire`b", "runmodule.php?module=houses&op=armoire");
	legacy_addnav(" Bedroom ");
	legacy_addnav("`b`vBack To Bedroom`b", "runmodule.php?module=houses&op=bedroom");
	page_footer();
	}
page_footer();
}
?>