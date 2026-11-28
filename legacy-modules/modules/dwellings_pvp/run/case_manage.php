<?php
	$typeid = httpget('type');
	$gold_cost = legacy_get_module_objpref("dwellingtypes",$typeid,"cost-gold","dwellings_pvp");
	$gems_cost = legacy_get_module_objpref("dwellingtypes",$typeid,"cost-gems","dwellings_pvp");
	$gold_paid = legacy_get_module_objpref("dwellings",$dwid,"gold-paid","dwellings_pvp");
	$gems_paid = legacy_get_module_objpref("dwellings",$dwid,"gems-paid","dwellings_pvp");
	$days = legacy_get_module_objpref("dwellingtypes",$typeid,"guard-length","dwellings_pvp");
	legacy_addnav("Return to Management","runmodule.php?module=dwellings&op=manage&dwid=$dwid");
	switch (httpget("subop")){
		case "buy":
			$gold = abs(httppost('gold'));
			$gems = abs(httppost('gems'));
			$sub = httppost('submit');
			if (!$sub){
				output("`3You approach a desk that has a plaque mounted to the front of it, \"Dwellings Commission.\"");
				output("Picking up a pamphlet, you read about how you are able to purchase a Guard for your dwelling, that will detour people seeking to attack your residents.");
				output("This service costs `^%s `3gold and `%%s `3gems.`n`n",$gold_cost,$gems_cost);
				if ($gold_paid > 0 || $gems_paid > 0){
					output("Currently, you have paid:`n");
					if ($gold_paid > 0) output("`^%s `#Gold`n",$gold_paid);
					if ($gems_paid > 0) output("`^%s `#Gems`n",$gems_paid);
				}
				output("`n`3Would you like to make an installment?");
				legacy_rawoutput("<form action='runmodule.php?module=dwellings_pvp&op=manage&subop=buy&dwid=$dwid&type=$typeid' method='post'>");
				legacy_rawoutput("<input type='hidden' name='submit' value='1'>");
				if ($gold_paid < $gold_cost) legacy_rawoutput("Gold: <input type='text' name='gold'><br>");
				if ($gems_paid < $gems_cost) legacy_rawoutput("Gems: <input type='text' name='gems'><br>");
				legacy_rawoutput("<input type='submit' class='button' value='".legacy_translate_inline("Pay")."'></form>");
				if (!legacy_get_module_setting("refund")) output("`n`iNote: If you overpay, you will not be refunded, so count your gold and gems carefully.`i`0");
			}else{
				$fail = 0;
				if ($gold > $session['user']['gold'] || $gems > $session['user']['gems']) $fail = 1;
				if (!$fail){
					legacy_set_module_objpref("dwellings",$dwid,"gold-paid",legacy_num($gold_paid)+legacy_num($gold),"dwellings_pvp");
					legacy_set_module_objpref("dwellings",$dwid,"gems-paid",legacy_num($gems_paid)+legacy_num($gems),"dwellings_pvp");
					$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($gold);
					$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num($gems);
					if ((legacy_num($gold_paid)+legacy_num($gold)) >= $gold_cost && (legacy_num($gems_paid)+legacy_num($gems)) >= $gems_cost){
						output("`#Congratulations!");
						output("`3Your dwelling is now equipped with it's own personal guard.");
						output("This guard shall run out in `b%s`b days and you will be notified of it's dismissal.",$days);
						legacy_set_module_objpref("dwellings",$dwid,"run-out",$days,"dwellings_pvp");
						legacy_set_module_objpref("dwellings",$dwid,"bought",1,"dwellings_pvp");
						legacy_set_module_objpref("dwellings",$dwid,"gold-paid",0,"dwellings_pvp");
						legacy_set_module_objpref("dwellings",$dwid,"gems-paid",0,"dwellings_pvp");
						if (legacy_get_module_setting("refund")){
							if (legacy_num($gold_paid)+legacy_num($gold) > $gold_cost) $gold_ref = (legacy_num($gold_paid)+legacy_num($gold))-legacy_num($gold_cost);
							if (legacy_num($gems_paid)+legacy_num($gems) > $gems_cost) $gems_ref = (legacy_num($gems_paid)+legacy_num($gems))-legacy_num($gems_cost);
							if ($gold_ref > 0 || $gems_ref > 0){
								output("`n`n`3Due to you spending more than enough gold/gems for our services, we are to refund you `^%s `3gold and `%%s `3gems.",$gold_ref,$gems_ref);
								$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold_ref);
								$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems_ref);
							}
						}
					}else{
						output("`3Your current total is `^%s `3gold and `%%s `3gems.",legacy_num($gold_paid)+legacy_num($gold),legacy_num($gems_paid)+legacy_num($gems));
					}
				}else{
					output("We are sorry, but you either put in an incorrect value or didn't have the correct amount of resources.");
					legacy_addnav("Try Again","runmodule.php?module=dwellings_pvp&op=manage&subop=buy&dwid=$dwid&type=$type");
				}
			}
			legacy_addnav("","runmodule.php?module=dwellings_pvp&op=manage&subop=buy&dwid=$dwid&type=$typeid");
			break;
		case "renew": case "rehire":
			output("`#Congratulations!");
			output("`3Your dwelling is now equipped with it's own personal guard.");
			output("This guard shall run out in `b%s`b days and you will be notified of it's dismissal.",$days);
			if (httpget('subop') != "final"){
				$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num((legacy_num($gold_cost)-legacy_num($gold_paid)));
				$session['user']['gems']= legacy_num($session['user']['gems']) - legacy_num((legacy_num($gems_cost)-legacy_num($gems_paid)));
				legacy_set_module_objpref("dwellings",$dwid,"gold-paid",0,"dwellings_pvp");
				legacy_set_module_objpref("dwellings",$dwid,"gems-paid",0,"dwellings_pvp");
			}else{
				legacy_set_module_objpref("dwellings",$dwid,"gold-paid",legacy_num($gold_paid)-legacy_num($gold_cost),"dwellings_pvp");
				legacy_set_module_objpref("dwellings",$dwid,"gems-paid",legacy_num($gems_paid)-legacy_num($gems_cost),"dwellings_pvp");
			}
			legacy_set_module_objpref("dwellings",$dwid,"run-out",$days,"dwellings_pvp");
			legacy_set_module_objpref("dwellings",$dwid,"bought",1,"dwellings_pvp");
			break;
	}
?>