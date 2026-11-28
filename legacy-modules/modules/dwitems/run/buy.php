<?php
$itemid = httpget("id");
$sql = "SELECT name FROM " . db_prefix("dwitems") . " WHERE itemid='$itemid'";
$result = db_query($sql);
$row = db_fetch_assoc($result);
output("`@Maeher`Q nods and asks `#\"`3To which of your dwellings do you want your new %s to be delivered?`#\"`n`n", $row['name']);
$sql = "SELECT name, dwid FROM " . db_prefix("dwellings") . " WHERE ownerid=" . $session['user']['acctid']. " AND type!='dwinns'";
$result = db_query($sql);
if(db_num_rows($result)<=0){
	output("`QWaiting for an answer that doesn't come `@Maeher`Q begins to chuckle.`n");
	output("`#\"`3So... you don't have a dwelling?`#\"`Q he grins. `#\"`I would suggest you should come back when you've got one. I'll be more than happy to take your money then.`#\"");
}elseif(db_num_rows($result)==1){
	$row = db_fetch_assoc($result);
	$dwid = $row['dwid'];
	$name = $row['name'];
	if($name=="")
		$name = legacy_translate_inline("Unnamed");
	$tconfirm = legacy_translate_inline("Confirm");
	output("`QBefore your answer passes through your lips he continues `#\"`3Oh, I see you only got one.`#\"`n`n");
	output("`#\"`3So, we will deliver it to your dwelling `5%s`3, right?`#\"",$name);
	legacy_rawoutput("<form action='runmodule.php?module=dwitems&op=buy2' method='POST'>");
	legacy_rawoutput("<input type='hidden' name='id' value='$itemid'>");
	legacy_rawoutput("<input type='hidden' name='dwid' value='$dwid'>");
	legacy_rawoutput("<input type='submit' class='button' value='$tconfirm'></form>");
	legacy_addnav("","runmodule.php?module=dwitems&op=buy2");
}else{
	legacy_rawoutput("<form action='runmodule.php?module=dwitems&op=buy2' method='POST'>");
	output("`QSend it to ");
	legacy_rawoutput("<select name='dwid' class='input'>");
	$number=db_num_rows($result);
	for ($i=0;$i<$number;$i++){
		$row = db_fetch_assoc($result);
		if($row['name']=="")
			$name = legacy_translate_inline("Unnamed");
		else{
			require_once("lib/sanitize.php");
			$name = legacy_full_sanitize($row['name']);
		}
		legacy_rawoutput("<option value='".$row['dwid']."'>".$name."</option>");
	}
	$tsubmit = legacy_translate_inline("Submit");
	legacy_rawoutput("</select>");
	legacy_rawoutput("<input type='hidden' name='id' value='$itemid'>");
	legacy_rawoutput("<input type='submit' class='button' value='$tsubmit'></form>",true);
	legacy_addnav("","runmodule.php?module=dwitems&op=buy2");	
}
legacy_addnav("Back to the store","runmodule.php?module=dwitems&op=shop");
legacy_addnav("Return To Hamlet","runmodule.php?module=dwellings");
?>