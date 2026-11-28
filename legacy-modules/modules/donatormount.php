<?php
function donatormount_getmoduleinfo(){
	$info=array(
	"author"=>"`4Kara Abbott",
	"name"=>"Donator Only Mounts",
	"version"=>"1.0",
	"category"=>"Mounts",
	"description"=>"Donator Mounts",
	"download"=>"",
	"prefs-mounts"=>array(
	"Donation Mount Prefs,title",
	"donator"=>"Does a Player need to have donated for this mount?,bool|",
	),
	);
	return $info;
}
function donatormount_install(){
	module_addhook("stables-nav");
	return true;
}
function donatormount_uninstall(){
	return true;
}
function donatormount_dohook($hookname,$args){
	global $session;
	$u=&$session['user'];
	$op=httpget('op');
	switch($hookname){
		case "stables-nav":
			$sql="SELECT mountid FROM ".db_prefix("mounts")." WHERE mountactive=1";
			$result=db_query($sql);
			while($row=db_fetch_assoc($result)) {
				$id=$row['mountid'];
				$available=legacy_get_module_objpref("mounts",$id,"donator","donatormount");
				if ($available==1){
					if ($u['acctid']<11){
					}else{
						
						
						///$month=date("Y-m");
						///$startdate = $month."-01 00:00:00";
						///$enddate = date("Y-m-d H:i:s",strtotime("+1 month",strtotime($startdate)));
						
						
$startdate = date("Y-m-d H:i:s",strtotime("-1 month"));
$enddate = date("Y-m-d");

						
						///output("enddate: $enddate and startdate: $startdate");

						
						
						
						$uid=$u['acctid'];
						$sql = "SELECT * FROM " .db_prefix("paylog"). " WHERE acctid = ".$uid. " ORDER BY processdate DESC LIMIT 1";
						$result=db_query($sql);
						$countrow=db_num_rows($result);
						if (db_num_rows($result)==0){
							//blocknavs
							///output("blocknav 1");
							legacy_blocknav("stables.php?op=examine&id=$id");
                            legacy_blocknav("helstables.php?op=examine&id=$id");
                            legacy_blocknav("valstables.php?op=examine&id=$id");
						}else{
							$row=db_fetch_assoc($result);
							$d=$row['processdate'];
							if ($d>=$startdate && $d<=$enddate){
							}else{
							//blocknavs
							///output("blocknav 2");
							legacy_blocknav("stables.php?op=examine&id=$id");
                            legacy_blocknav("helstables.php?op=examine&id=$id");
                            legacy_blocknav("valstables.php?op=examine&id=$id");
						}
					}
				}
			}
			break;
	}
	return $args;
}
}
?>
