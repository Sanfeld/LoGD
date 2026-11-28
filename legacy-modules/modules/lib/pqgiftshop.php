<?php
global $session;
$op = httpget('op');
$gift=httpget('op2');
$price=httpget('price');
$name=httpget('name');
$whom=$_POST['whom'];
$whom = stripslashes(rawurldecode($whom));
        $newname="%";
        for ($x=0;$x<strlen($whom);$x++){
            $newname.=substr($whom,$x,1)."%";
        }
        $whom = addslashes($newname);
$mess=$_POST['mess'];
page_header(legacy_get_module_setting('gsowner')."'s Ol' Gifte Shoppe");
output("`c`b`&Ye Ol' Gifte Shoppe`0`b`c`n`n");
if ($op==""){
output("You walk into the gift shop and see many unique items for sale.`n");
output("%s is behind the counter, %s smiles politely at you.`n",legacy_get_module_setting('gsowner'),legacy_get_module_setting('gsheshe'));
output("You see a sign on the wall that says \"Free Delivery and gift wrapping.\"`n");
output("This shop specializes in gifts for your %s, things you can afford...`n`n",legacy_get_module_setting('special'));
for ($i=1;$i<13;$i= legacy_num($i) + legacy_num(1)){
	$currentgift = "gift".$i;
	$currentprice = "gift".$i."price";
	if ($session['user']['gold'] >= legacy_get_module_setting($currentprice)){
		$linkcode="<a href=\"runmodule.php?module=".$shope."&op=send&op2=".legacy_get_module_setting($currentgift)."&price=". legacy_get_module_setting($currentprice)."\"><span style=\"color: rgb(0, 204, 204);\">`3".legacy_get_module_setting($currentgift)." - ".legacy_get_module_setting($currentprice)." gold</span></a><br>";
		output("%s",$linkcode,true);
		legacy_addnav("","runmodule.php?module=".$shope."&op=send&op2=".legacy_get_module_setting($currentgift)."&price=". legacy_get_module_setting($currentprice));
	}
}
///addnav("Back to Village","village.php");
legacy_addnav("Return To Hamlet","runmodule.php?module=dwellings");
}
if ($op == "send"){
	output("To whom would you like to send your gift to?`n");
		$linkcode="<form action='runmodule.php?module=".$shope."&op=send2&op2=$gift&price=$price' method='POST'>";
		output("%s",$linkcode,true);
		$linkcode="<p><input type=\"text\" name=\"whom\" size=\"37\"></p>";
		output("%s",$linkcode,true);
		$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
		output("%s",$linkcode,true);
		$linkcode="</form>";
		output("%s",$linkcode,true);
		legacy_addnav("","runmodule.php?module=".$shope."&op=send2&op2=$gift&price=$price");
		legacy_addnav("Go Back","runmodule.php?module=".$shope);
}
if ($op=="send2"){
	$sql = "SELECT login,name,level,acctid FROM ".db_prefix("accounts")." WHERE name LIKE '".$whom."' and acctid <> '".$session['user']['acctid']."' ORDER BY level,login LIMIT 100";
	$result = db_query($sql);
		        if (db_num_rows($result) < 1) output("No on matching that name found.");
				output("Choose who to send your gift to:`n");
		        $linkcode="<table cellpadding='3' cellspacing='0' border='0'>";
				output("%s",$linkcode,true);
		        $linkcode="<tr class='trhead'><td>Name</td><td>Level</td></tr>";
				output("%s",$linkcode,true);
		          for ($i=0;$i<db_num_rows($result);$i++){
			      $row = db_fetch_assoc($result);
			      $linkcode="<tr class='".(legacy_num($i)%2?"trlight":"trdark")."'><td><a href='runmodule.php?module=".$shope."&op=send3&op2=$gift&price=$price&name=".HTMLEntities($row['acctid'])."'>";
			      output("%s",$linkcode,true);
			      output_notl($row['name']);
			      $linkcode="</a></td><td>";
			      output("%s",$linkcode,true);
			      output_notl($row['level']);
			      $linkcode="</td></tr>";
			      output("%s",$linkcode,true);
			      legacy_addnav("","runmodule.php?module=".$shope."&op=send3&op2=$gift&price=$price&name=".HTMLEntities($row['acctid']));
		          }
		          $linkcode="</table>";
		          output("%s",$linkcode,true);
		          output("`n");
		          legacy_addnav("Go Back","runmodule.php?module=".$shope);
}

if ($op=="send3"){
	if (strchr(strtolower($gift),"card")){
		output("Write a message in the Card.`n");
	}else{
		output("Fill in the Note Card that goes with the gift.`n");
	}
	output("Leave blank for no note.");
	$linkcode="<form action='runmodule.php?module=".$shope."&op=send4&op2=$gift&price=$price&name=$name' method='POST'>";
	output("%s",$linkcode,true);
	$linkcode="<p><input type=\"text\" name=\"mess\" size=\"37\"></p>";
	output("%s",$linkcode,true);
	$linkcode="<p><input type=\"submit\" value=\"Submit\" name=\"B1\"><input type=\"reset\" value=\"Reset\" name=\"B2\"></p>";
	output("%s",$linkcode,true);
	$linkcode="</form>";
	output("%s",$linkcode,true);
	legacy_addnav("","runmodule.php?module=".$shope."&op=send4&op2=$gift&price=$price&name=$name");
	legacy_addnav("Go Back","runmodule.php?module=".$shope);
}

if ($op=="send4"){
	$session['user']['gold']= legacy_num($session['user']['gold']) - legacy_num($price);
	$mailmessage=$session['user']['name'];
	$mailmessage.="`7 has sent you a gift.  When you open it you see it is a `6";
	$mailmessage.=$gift;
	$mailmessage.="`7 from ".legacy_get_module_setting('gsowner')."'s Ye Old Gifte Shope.`n`n";
	if ($mess <> ""){
		if (strchr(strtolower($gift),"card")){
			$mailmessage.="Inside the card it says \"";
		}else{
			$mailmessage.="The attached note says \"";
		}
	$mailmessage.=$mess;
	$mailmessage.=".\"";
	}
	require_once("lib/systemmail.php");
	systemmail($name,"`2You have recieved a gift!`2",$mailmessage);
	output("You gift of a %s has been sent!",$gift);
	legacy_addnav("Continue","runmodule.php?module=".$shope);
}
page_footer();
?>