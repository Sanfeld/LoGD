<?php 
	$dwid = httpget("dwid");
	page_header("Customizing your ale");
	
	$sql = "SELECT alerounds, aleattack, aledefense FROM " . db_prefix("dwinns") . " WHERE dwid='$dwid'";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	
	$alerounds = $row['alerounds'];
	$aleattack = $row['aleattack'];
	$aledefense = $row['aledefense'];
	if($alerounds=="")
		$alerounds=0;
	if($aleattack=="")
		$aleattack=0;
	if($aledefense=="")
		$aledefense=0;
	
	legacy_addnav(array("Back to the %s",legacy_get_module_setting("dwname","dwinns")),"runmodule.php?module=dwellings&op=enter&dwid=$dwid");
	legacy_addnav("","runmodule.php?module=dwinns&op=confirm-alechange&dwid=$dwid");
	
	output("`2A little more hops, a different brand of yeast and of course the kind of stuff you always add to the ale but never tell about change not only flavor, but also the properties of the stuff you try to sell to unsuspecting customers. ");
	output("`2Here you can tweak your ale to make it special and stand out from all the others. Hopefully no one will be able to taste the acid ... oops, almost gave a trade secret away.`n`n");
	output("`2Each attribute of your ale can have from 0 to %s points.`n",legacy_get_module_setting("maxalepointseach"));
	output("`2You should have at least one point in each attribute. Setting 0 rounds will create a buff with only 1 round duration, while 0 on defense or attack will have a negative effect on the player.`n");
	output("`2You can distribute %s points in total.`n`n",legacy_get_module_setting("maxalepoints"));
	
	$irounds = legacy_translate_inline("Rounds:");
	$iattack = legacy_translate_inline("Attack:");
	$idefense = legacy_translate_inline("Defense:");
	$isubmit = legacy_translate_inline("Submit");
	
	legacy_rawoutput("<form action='runmodule.php?module=dwinns&op=confirm-alechange&dwid=$dwid' method='POST'>");
	legacy_rawoutput("<br>$irounds<br>");
	legacy_rawoutput("<input id='input' name='rounds' width='2' maxlength='2' value='$alerounds'>");
	legacy_rawoutput("<br>$iattack<br>");
	legacy_rawoutput("<input id='input' name='attack' width='2' maxlength='2' value='$aleattack'>");
	legacy_rawoutput("<br>$idefense<br>");
	legacy_rawoutput("<input id='input' name='defense' width='2' maxlength='2' value='$aledefense'>");
	legacy_rawoutput("<input type='submit' class='button' value='$isubmit'>");
	legacy_rawoutput("</form>");
?>