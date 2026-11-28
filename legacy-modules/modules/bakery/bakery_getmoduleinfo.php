<?php
    $info = array(
        "name"=>"Hara's Bakery",
        "version"=>"5.01",
        "author"=>"DaveS",
        "category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=176",
        "settings"=>array(
			"Bakery,title",
            "eclair"=>"Cost for an Eclair, int|160",
            "danish"=>"Cost for a Danish, int|200",
            "croissant"=>"Cost for a Croissant, int|175",
            "tart"=>"Cost for a Tart, int|215",
            "strudel"=>"Cost for a Strudel, int|230",
            "dayold"=>"Cost for a Day Old Pastry, int|40",
            "cakecost"=>"Cost for Cake with a File, int|2000",
            "bakeryloc"=>"Where does the bakery appear,location|".getsetting("villagename", LOCATION_FIELDS),
        ),
        "prefs"=>array(
			"Bakery,title",
            "allprefs"=>"Preferences for Fruit Orchard,viewonly|",
        )
    );
?>