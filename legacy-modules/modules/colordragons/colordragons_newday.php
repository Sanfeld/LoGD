<?php
		$dragweap=legacy_get_module_pref("dragweap");
		$dragarmor=legacy_get_module_pref("dragarm");
		$weapon=$session['user']['weapon'];
		$armor=$session['user']['armor'];
		$weaponatk=$session['user']['weapondmg'];
		$armordef=$session['user']['armordef'];
		$swordatk=legacy_get_module_setting("swordatk");
		$swordturns=legacy_get_module_setting("swordturns");
		$carmordef=legacy_get_module_setting("armordef");
		$carmortravel=legacy_get_module_setting("armortrav");
		//This checks to clear the dragon weapon if they aren't still using the chromatic sword
		if ($dragweap==1 && ($weapon!="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword" || $weaponatk!=$swordatk)) legacy_set_module_pref("dragweap",0);
		//This gives the extra turns from the sword
		if ($dragweap==1 && $weapon=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword" && $weaponatk==$swordatk && $swordturns>0){
			output("`n`2Your %s`2 gives you `^%s`2 extra turn%s for the day.`n",$weapon,$swordturns,legacy_translate_inline($swordturns>1?"s":""));
			$session['user']['turns']= legacy_num($session['user']['turns']) + legacy_num($swordturns);
		}
		//This checks to clear the dragon armor if they aren't still using the chromatic armor
		if ($dragarmor==1 && ($armor!="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail" || $armordef!=$carmordef)) legacy_set_module_pref("dragarm",0);
		//This gives the extra travel turns for the armor
		if ($dragarmor==1 && $armor=="`\$C`^h`!r`&o`)m`6a`@t`\$i`^c `0Scale Mail" && $armordef==$carmordef && is_module_active("cities")){
			output("`n`2Your %s`2 gives you `^%s`2 extra travel turn%s for the day.`n",$armor,$carmortravel,legacy_translate_inline($carmortravel>1?"s":""));
			legacy_increment_module_pref("traveltoday",-1,"cities");
		}
		//The weapon/armor was completed!
		if (($dragweap==2 || $dragarmor==2) && $session['user']['level']>=legacy_get_module_setting("minlevel")){
			require_once("lib/systemmail.php");
			$storename=legacy_get_module_setting("storename");
			$storeloc=legacy_get_module_setting("storeloc");
			$subj = sprintf("`@Notice from the %s`@ Store Mage",$storename);
			if ($dragweap==2) {
				$body = sprintf("`@Your `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Sword`@ is ready.  Please stop by at the %s Store`@ in `^%s`@ to pick it up.",$storename,$storeloc);
				legacy_set_module_pref("dragweap",3);
			}
			if ($dragarmor==2) {
				$body = sprintf("`@Your `\$C`^h`!r`&o`)m`6a`@t`\$i`^c`0 Scale Mail`@ is ready.  Please stop by at the %s`@ in `^%s`@ to pick it up.",$storename,$storeloc);
				legacy_set_module_pref("dragarm",3);
			}
			systemmail($session['user']['acctid'],$subj,$body);
		}
?>