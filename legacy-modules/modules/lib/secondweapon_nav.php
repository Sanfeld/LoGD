<?php
		if (legacy_get_module_setting('bowshoploc') == $session['user']['location']){
			///tlschema($args['schemas']['marketnav']);
    		///addnav($args['marketnav']);
    		///tlschema();
                        legacy_addnav("Towne Emporium");
			legacy_addnav(array("%s's Bow Shop", legacy_get_module_setting('bowshopowner')),"runmodule.php?module=secondweapon&owner=".legacy_get_module_setting('bowshopowner')."&weap=Bow&ammo=arrow&heshe=".legacy_get_module_setting('bowshopsex'));
		}
		if (legacy_get_module_setting('crossbowshoploc') == $session['user']['location']){
			///tlschema($args['schemas']['marketnav']);
    		///addnav($args['marketnav']);
    		///tlschema();
                        legacy_addnav("Towne Emporium");
			legacy_addnav(array("%s's Crossbows", legacy_get_module_setting('crossbowshopowner')),"runmodule.php?module=secondweapon&owner=".legacy_get_module_setting('crossbowshopowner')."&weap=Crossbow&ammo=bolt&heshe=".legacy_get_module_setting('crossbowshopsex'));
		}
		if (legacy_get_module_setting('slingshoploc') == $session['user']['location']){
			///tlschema($args['schemas']['marketnav']);
    		///addnav($args['marketnav']);
    		///tlschema();
                        legacy_addnav("Towne Emporium");
			legacy_addnav(array("%s's Sling Shop", legacy_get_module_setting('slingshopowner')),"runmodule.php?module=secondweapon&owner=".legacy_get_module_setting('slingshopowner')."&weap=Sling&ammo=stone&heshe=".legacy_get_module_setting('slingshopsex'));
		}
		if (legacy_get_module_setting('trainloc') == $session['user']['location']){
			///tlschema($args['schemas']['marketnav']);
    		///addnav($args['marketnav']);
    		///tlschema();
                        legacy_addnav("Towne Emporium");
			legacy_addnav(array("%s's Weapon Training", legacy_get_module_setting('trainowner')),"runmodule.php?module=secondweapon&mode=train&owner=".legacy_get_module_setting('trainowner')."&heshe=".legacy_get_module_setting('trainsex'));
		}
?>