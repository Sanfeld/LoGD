<?php
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	if(legacy_get_module_pref("user_stat")>0){
		$names=array("","`\$Apple","`QOrange","`6Pear","`QApricot","`^Banana","`QPeach","`5Plum","`qFig","`^Mango","`\$Cherry","`QTangerine","`^Grapefruit","`^Lemon","`@Avocado","`2Lime","`\$Pomegranate","`qKiwi","`4Cranberry","`^Star Fruit","`@Dragon`\$fruit");
		$tree=$allprefs['tree'];
		if($tree>0) {
			if (legacy_get_module_pref("user_stat")==2){
				$fruitpic=".gif";
				$fruitimg=$tree.$fruitpic;
				$fruit="<img src=\"./modules/orchard/orchardimg/$fruitimg\" title=\"\" alt=\"\" style=\"width: 30px; height: 30px;\">";
				setcharstat("Extra Info", "Tree", "`b".$fruit."`b");
			}else{
				setcharstat("Extra Info", "Tree", "`@" . "`b".$names[$tree]."`b");				
			}
		}
	}
?>