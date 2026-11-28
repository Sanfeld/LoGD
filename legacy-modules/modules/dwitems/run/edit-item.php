<?php
$id = httpget("id");
$save = httpget("save");
if(httpget("save") == "1"){
	$name = httppost("name");
	$type = httppost("type");
	$amount = httppost("amount");
	$chance = httppost("chance");
	$goldcost = httppost("goldcost");
	$gemcost = httppost("gemcost");
	$mindk = httppost("mindk");
	$newdaytext = httppost("newdaytext");
	$dwellingtext = httppost("dwellingtext");
	$dwellingtextplural = httppost("dwellingtextplural");

	if($chance > 0 && $type >=0 && $type <=7){
		if($goldcost == "")
		$goldcost = 0;
		if($gemcost == "")
		$gemcost = 0;
		$sql = "UPDATE " .db_prefix("dwitems") . " SET itemid='$id', name='$name', type='$type', amount='$amount', chance='$chance', goldcost='$goldcost', gemcost='$gemcost', mindk='$mindk' , newdaytext='$newdaytext', dwellingtext='$dwellingtext', dwellingtextplural='$dwellingtextplural' WHERE itemid=$id";
		db_query($sql);
		output("Your item was succesfully saved to the database.`n`n`n");
	}else
		output("Your item could not be saved, one of your inputs was flawed. Please try again.`n`n`n");
}else{
	$sql = "SELECT * FROM " . db_prefix("dwitems") . " WHERE itemid=$id";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$name = $row['name'];
	$type = $row['type'];
	$amount = $row['amount'];
	$chance = $row['chance'];
	$mindk = $row['mindk'];
	$goldcost = $row['goldcost'];
	$gemcost = $row['gemcost'];
	$newdaytext = $row['newdaytext'];
	$dwellingtext = $row['dwellingtext'];
	$dwellingtextplural = $row['dwellingtextplural'];


	$tname = legacy_translate_inline("Name (50 characters max)");
	$ttype = legacy_translate_inline("Type");
	$tchance = legacy_translate_inline("Reciprocal of the possibility that one item has an effect on newday (1 in x chance).");
	$tamount = legacy_translate_inline("Amount of X added at newday (Can be negative. Leave empty for script items)");
	$tnewdaytext = legacy_translate_inline("Text shown on newday if item has an effect (200 characters max) (For script items: Leave empty if a script shall be executed at newday)");
	$tdwellingtext = legacy_translate_inline("Text shown inside dwelling (200 characters max) (For script items: Leave empty if a script shall be executed on entrance)");
	$tgoldcost = legacy_translate_inline("Gold to pay for this item");
	$tgemcost = legacy_translate_inline("Gems to pay for this item");
	$tmindk = legacy_translate_inline("Minimum dragonkills required for purchasing this item");
	$tdwellingtextplural = legacy_translate_inline("Text shown inside dwelling if more than one item of this type is there. Use \%s for the number of items. (200 characters max)");
	$tsave = legacy_translate_inline("Save");

	legacy_rawoutput("<form action='runmodule.php?module=dwitems&op=edit-item&id=$id&save=1' method='POST'>");
	legacy_rawoutput("<br>$tname<br>");
	legacy_rawoutput("<input id='input' name='name' width='2' maxlength='50' value='$name'>");
	legacy_rawoutput("<br>$ttype<br>");
	legacy_rawoutput("<select name='type' class='input'>");
	if($type=="0") legacy_rawoutput("<option value='0' selected>Charm</option>");
	else legacy_rawoutput("<option value='0'>Charm</option>");
	if($type=="1") legacy_rawoutput("<option value='1' selected>Gold</option>");
	else legacy_rawoutput("<option value='1'>Gold</option>");
	if($type=="2") legacy_rawoutput("<option value='2' selected>Gem</option>");
	else legacy_rawoutput("<option value='2'>Gem</option>");
	if($type=="3") legacy_rawoutput("<option value='3' selected>HP</option>");
	else legacy_rawoutput("<option value='3'>HP</option>");
	if($type=="4") legacy_rawoutput("<option value='4' selected>MaxHP</option>");
	else legacy_rawoutput("<option value='4'>MaxHP</option>");
	if($type=="5") legacy_rawoutput("<option value='5' selected>Favor</option>");
	else legacy_rawoutput("<option value='5'>Favor</option>");
	if($type=="6") legacy_rawoutput("<option value='6' selected>Turn</option>");
	else legacy_rawoutput("<option value='6'>Turn</option>");
	if($type=="7") legacy_rawoutput("<option value='7' selected>Script</option>");
	else legacy_rawoutput("<option value='7'>Script</option>");
	legacy_rawoutput("</select>");
	legacy_rawoutput("<br>$tamount<br>");
	legacy_rawoutput("<input id='input' name='amount' width='2' maxlength='5' value='$amount'>");
	legacy_rawoutput("<br>$tchance<br>");
	legacy_rawoutput("<input id='input' name='chance' width='2' maxlength='5' value='$chance'>");
	legacy_rawoutput("<br>$tgoldcost<br>");
	legacy_rawoutput("<input id='input' name='goldcost' width='2' maxlength='5' value='$goldcost'>");
	legacy_rawoutput("<br>$tgemcost<br>");
	legacy_rawoutput("<input id='input' name='gemcost' width='2' maxlength='5' value='$gemcost'>");
	legacy_rawoutput("<br>$tmindk<br>");
	legacy_rawoutput("<input id='input' name='mindk' width='2' maxlength='5'> value='$mindk'>");
	legacy_rawoutput("<br>$tnewdaytext<br>");
	legacy_rawoutput("<textarea name='newdaytext' class='input' cols='50' rows='4'>$newdaytext</textarea>");
	legacy_rawoutput("<br>$tdwellingtext<br>");
	legacy_rawoutput("<textarea name='dwellingtext' class='input' cols='50' rows='4'>$dwellingtext</textarea>");
	legacy_rawoutput("<br>$tdwellingtextplural<br>");
	legacy_rawoutput("<textarea name='dwellingtextplural' class='input' cols='50' rows='4'>$dwellingtextplural</textarea>");
	legacy_rawoutput("<br><input type='submit' class='button' value='$tsave'>");
	legacy_rawoutput("</form>");
	
	legacy_addnav("","runmodule.php?module=dwitems&op=edit-item&id=$id&save=1");
}
legacy_addnav("Back to the Editor", "runmodule.php?module=dwitems&op=editor");
?>