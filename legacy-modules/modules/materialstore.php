<?php
//Date:  February 19, 2007
function materialstore_getmoduleinfo(){
	$info = array(
		"name"=>"Material Store",
		"version"=>"5.0",
		"author"=>"DaveS, idea by Kalisiin",
		"category"=>"Materials",
		"download"=>"",
		"settings"=>array(
			"Material Store,title",
			///"matshoploc"=>"Where does the Material Store appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"storename"=>"What is the name of the store?,text|Hank's Building Yard",
			"owner"=>"Who is the store owner?,text|Hank",
			"clear"=>"Clear out stock of material if it reaches greater than:,int|12",
			"Lumber Yard,title",
			"wooddk"=>"Dks needed to purchase Wood:,int|0",
			"woodmin"=>"Minimum level to purchase Wood:,range,1,15,1|3",
			"woodmax"=>"Maximum level to purchase Wood:,range,1,15,1|12",
			"woodbuy"=>"How many squares can a player buy each dk?:,int|2",
			"woodprice"=>"Multiplier of lumber price for purchase at the store:,floatrange,2.0,10.0,0.5|2.5",
			"woodavail"=>"How many squares are available in the store:,int|8",
			"woodperc"=>"Percent of wood from Lumberyard that becomes available at the Material Store:,range,1,100,1|25",
			"Note: Only need if using V5.21+ of Lumberyard,note",
			"woodperc2"=>"Chance that 1-3 squares of wood become available if nothing comes from the Lumberyard:,range,1,100,1|20",
			"Quarry,title",
			"stonedk"=>"Dks needed to purchase Stone:,int|0",
			"stonemin"=>"Minimum level to purchase Stone:,range,1,15,1|3",
			"stonemax"=>"Maximum level to purchase Stone:,range,1,15,1|12",
			"stonebuy"=>"How many stones can a player buy each dk?:,int|2",
			"stoneprice"=>"Multiplier of Quarry price for purchase at the store:,floatrange,2.0,10.0,0.5|4",
			"stoneavail"=>"How much stone is available in the store:,int|8",
			"stoneperc"=>"Percent of stone from Quarry that becomes available at the Material Store:,range,1,100,1|25",
			"Note: Only need if using V5.22+ of Quarry,note",
			"stoneperc2"=>"Chance that 1-3 blocks of stone become available if nothing comes from the Quarry:,range,1,100,1|20",
			"Metal Mine,title",
			"metaldk"=>"Dks needed to purchase Metal:,int|0",
			"metalmin"=>"Minimum level to purchase Metal:,range,1,15,1|1",
			"metalmax"=>"Maximum level to purchase Metal:,range,1,15,1|12",
			"metalbuy"=>"How much total metal can a player buy each dk (Total in 100 gram increments):,int|3",
			"metalprice"=>"Multiplier of Metal price for purchase at the store:,floatrange,2.0,10.0,0.5|3.5",
			"metalavail1"=>"How many 100 gram units are available in the store of Iron Ore:,int|6",
			"metalavail2"=>"How many 100 gram units are available in the store of Copper:,int|6",
			"metalavail3"=>"How many 100 gram units are available in the store of Mithril:,int|6",
			"metalperc"=>"Percent of metal from Metal Mine that becomes available at the Material Store:,range,1,100,1|25",
			"Note: Only need if using V5.21+ of Metal Mine,note",
			"metalperc2"=>"Chance that 1-2 units of each material becomes available if nothing comes from the Metal Mine:,range,1,100,1|20",
		),
		"prefs"=>array(
			"Material Store,title",
			"woodbuy"=>"How much lumber was purchased this dk:,int|0",
			"stonebuy"=>"How much stone was purchased this dk:,int|0",
			"metalbuy"=>"How much metal was purchased this dk:,int|0",
		),
	);
	return $info;
}

function materialstore_install(){
	module_addhook("changesetting");
	module_addhook("newday-runonce");
	///module_addhook("village");
        module_addhook("dwellings");
	module_addhook("dragonkill");
	return true;
}

function materialstore_uninstall(){
	return true;
}

function materialstore_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "changesetting":
		//if ($args['setting'] == "villagename") {
			//if ($args['old'] == get_module_setting("matshoploc")) {
				//set_module_setting("colorshoploc", $args['new']);
			//}
		//}
	break;
	case "village":
		if ($session['user']['location'] == legacy_get_module_setting("matshoploc")){
			if (is_module_active("lumberyard") || is_module_active("quarry") || is_module_active("metalmine")){
				tlschema($args['schemas']['marketnav']);
				legacy_addnav($args['marketnav']);
				tlschema();
				legacy_addnav(array("%s",legacy_get_module_setting("storename")),"runmodule.php?module=materialstore&op=enter");
			}
		}
	break;
case "dwellings":
			if (is_module_active("lumberyard") || is_module_active("quarry") || is_module_active("metalmine")){
legacy_addnav("Home Supply Shops");				legacy_addnav(array("%s",legacy_get_module_setting("storename")),"runmodule.php?module=materialstore&op=enter");
			}
	break;
	case "newday-runonce":
		//Metalmine materials
		if (is_module_active("metalmine")){
			$sql1 = "SELECT version FROM " . db_prefix("modules") . " WHERE modulename='metalmine'";
			$res1 = db_query($sql1);
			$row1 = db_fetch_assoc($res1);
			$info1 = $row1['version'];
			$noclear1=0;
			$noclear2=0;
			$noclear3=0;
			//Iron Ore
			//We need to check to see if they have the most up-to-date version of the materials modules
			if ($info1>=5.21 && legacy_get_module_setting("metalsold1","metalmine")>=10000){
				$noclear1=1;
				legacy_increment_module_setting("metalavail1",ceil(legacy_num(legacy_get_module_setting("metalsold1","metalmine"))*legacy_num(legacy_get_module_setting("metalperc"))/1000));
				legacy_set_module_setting("metalsold1",0,"metalmine");
			}elseif (($info1>=5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2")) || ($info1<5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2"))) legacy_increment_module_setting("metalavail1",e_rand(1,2));
			if (legacy_get_module_setting("metalavail1")>legacy_get_module_setting("clear") && $noclear1==0) legacy_set_module_setting("metalavail1",0);
			//Copper
			if ($info1>=5.21 && legacy_get_module_setting("metalsold2","metalmine")>=10000){
				$noclear2=1;
				legacy_increment_module_setting("metalavail2",ceil(legacy_num(legacy_get_module_setting("metalsold2","metalmine"))*legacy_num(legacy_get_module_setting("metalperc"))/1000));
				legacy_set_module_setting("metalsold2",0,"metalmine");
			}elseif (($info1>=5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2")) || ($info1<5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2"))) legacy_increment_module_setting("metalavail2",e_rand(1,2));
			if (legacy_get_module_setting("metalavail2")>legacy_get_module_setting("clear") && $noclear2==0) legacy_set_module_setting("metalavail2",0);
			//Mithril
			if ($info1>=5.21 && legacy_get_module_setting("metalsold3","metalmine")>=10000){
				$noclear3=1;
				legacy_increment_module_setting("metalavail3",ceil(legacy_num(legacy_get_module_setting("metalsold3","metalmine"))*legacy_num(legacy_get_module_setting("metalperc"))/1000));
				legacy_set_module_setting("metalsold3",0,"metalmine");
			}elseif (($info1>=5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2")) || ($info1<5.21 && e_rand(1,100)<=legacy_get_module_setting("metalperc2"))) legacy_increment_module_setting("metalavail3",e_rand(1,2));
			if (legacy_get_module_setting("metalavail3")>legacy_get_module_setting("clear") && $noclear3==0) legacy_set_module_setting("metalavail3",0);
		}
		//Lumberyard materials
		if (is_module_active("lumberyard")){
			$sql2 = "SELECT version FROM " . db_prefix("modules") . " WHERE modulename='lumberyard'";
			$res2 = db_query($sql2);
			$row2 = db_fetch_assoc($res2);
			$info2 = $row2['version'];
			$noclear4=0;
			if ($info2>=5.21 && legacy_get_module_setting("woodsold","lumberyard")>=25){
				$noclear4=1;
				legacy_increment_module_setting("woodavail",ceil(legacy_num(legacy_get_module_setting("woodsold","lumberyard"))*legacy_num(legacy_get_module_setting("woodperc"))/100));
				legacy_set_module_setting("woodsold",0,"lumberyard");
			}elseif (($info1>=5.21 && e_rand(1,100)<=legacy_get_module_setting("woodperc2")) || ($info2<5.21 && e_rand(1,100)<legacy_get_module_setting("woodperc2"))) legacy_increment_module_setting("woodavail",e_rand(1,3));
			if (legacy_get_module_setting("woodavail")>legacy_get_module_setting("clear") && $noclear4==0) legacy_set_module_setting("woodavail",0);
		}
		//Quarry Materials
		if (is_module_active("quarry")){
			$sql3 = "SELECT version FROM " . db_prefix("modules") . " WHERE modulename='quarry'";
			$res3 = db_query($sql3);
			$row3 = db_fetch_assoc($res3);
			$info3 = $row3['version'];
			$noclear5=0;
			if ($info3>=5.22 && legacy_get_module_setting("stonesold","quarry")>=25){
				if (legacy_get_module_setting("stoneavail")==0) $noclear5=1;
				legacy_increment_module_setting("stoneavail",ceil(legacy_num(legacy_get_module_setting("stonesold","quarry"))*legacy_num(legacy_get_module_setting("stoneperc"))/100));
				legacy_set_module_setting("stonesold",0,"quarry");
			}elseif (($info1>=5.22 && e_rand(1,100)<=legacy_get_module_setting("stoneperc2")) || ($info3<5.22 && e_rand(1,100)<legacy_get_module_setting("stoneperc2"))) legacy_increment_module_setting("stoneavail",e_rand(1,3));
			if (legacy_get_module_setting("stoneavail")>legacy_get_module_setting("clear") && $noclear5==0) legacy_set_module_setting("stoneavail",0);
		}
	break;
	case "dragonkill":
		legacy_clear_module_pref("woodbuy");
		legacy_clear_module_pref("metalbuy");
		legacy_clear_module_pref("stonebuy");
	break;
	}
	return $args;
}
function materialstore_run(){
	include("modules/materialstore/materialstore.php");
}
?>