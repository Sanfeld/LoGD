<?php
function manualpayment_getmoduleinfo(){
	$info = array(
		"name"=>"Manual Payment Entry",
		"version"=>"1.0",
		"author"=>"`2Oliver Brendel",
		"category"=>"Administrative",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1159",
	);
	return $info;
}

function manualpayment_install(){
	module_addhook("header-paylog");
	module_addhook("header-superuser");
	return true;
}

function manualpayment_uninstall(){
	return true;
}

function manualpayment_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "header-paylog":
		if (SU_EDIT_PAYLOG & $session['user']['superuser']) {
			legacy_addnav("Manual Entry");
			legacy_addnav("Enter Manual Payment","runmodule.php?module=manualpayment");
		}
		break;
	case "header-superuser":
		if (($session['user']['superuser'] & SU_EDIT_PAYLOG) != SU_EDIT_PAYLOG) break;
		$month = date("Y-m");
		$startdate = $month."-01 00:00:00";
		$enddate = date("Y-m-d H:i:s",strtotime("+1 month",strtotime($startdate)));
		$sql = "SELECT count(payid) as counter FROM ".db_prefix('paylog')." WHERE processdate>='$startdate' AND processdate < '$enddate' AND processed!=1";
		$result=db_query($sql);
		$row=db_fetch_assoc($result);
		if ($row['counter']>0) output("`c`b`\$There are `^%s`\$ unprocessed payments!`b`c`n`n",$row['counter']);
		break;
	}
	return $args;
}

function manualpayment_run(){
	global $session;
	check_su_access(SU_EDIT_PAYLOG); //check again Superuser Access
	$op=httpget('op');
	page_header ('Manual Payment');
	legacy_addnav("Navigation");
	legacy_addnav("Return to the paylog","paylog.php");
	legacy_addnav("Actions");
	legacy_addnav("Refresh main form","runmodule.php?module=manualpayment");
	switch($op) {
		case "write":
			$amount=httppost('amount');
			$fee=httppost('fee');
			$acctid=httppost('acctid');
			$name=httppost('name');
			$processed=httppost('processed');
			if ($processed!=1) $processed=0;
			if ($processed==0) $acctid='';
			$info=array(
				"txn_type"=>legacy_translate_inline("manual_entry"),
				"txn-id"=>legacy_translate_inline("Manual Entry")." ".date("Y-m-d H:i:s")." ".$session['user']['login'],
				"mc_gross"=>$amount,
				"mc_currency"=>httppost('currency'),
				"mc_fee"=>$fee,
				"memo"=>$name,
				"payment_date"=>date("Y-m-d H:i:s"),
				"item-number"=>legacy_translate_inline("Manual Payment"),
				"payment_status"=>"completed",
				);				
			$sendinfo=addslashes(serialize($info));	
			$sql="INSERT INTO ".db_prefix('paylog')." VALUES ";
			$sql.="(0,'$sendinfo','No response as this is a manual entry via module manualpayment.php','{$info['txn-id']}','$amount','$name','$acctid','$processed',0,'$fee','".date("Y-m-d H:i:s")."');";
			$result=db_query($sql);
			if ($result==1)
				output("`7The Entry has been generated.");
				else
				output("`\$There has been an error while processing the entry!");
				
			break;
		default:
			$paycurrency=getsetting('paypalcurrency','USD');
			output("`c`b`^Manual Payment`c`b");
			output_notl("`n`n");
			output("`7Enter here the payment you have manually received, make sure to calculate fees correctly!`n`n");
			legacy_rawoutput("<form action='runmodule.php?module=manualpayment&op=write' method='post'>");
			legacy_addnav("","runmodule.php?module=manualpayment&op=write");
			output("Player Acctid:`n");
			legacy_rawoutput("<input type='input' class='input' length=20 name='acctid'><br>");
			output("Player Name:`n");
			legacy_rawoutput("<input type='input' class='input' length=20 name='name'><br>");
			output("Currency:`n");
			legacy_rawoutput("<input type='input' class='input' length=20 name='currency' value='$paycurrency'><br>");
			output("Amount:`n");
			legacy_rawoutput("<input type='input' class='input' maxlength=12 length=20 name='amount'><br>");
			output("Fee/Tax:`n");
			legacy_rawoutput("<input type='input' class='input' length=20 name='fee'><br>");
			output("Processed (points credited):");
			legacy_rawoutput("<input type='checkbox' name='processed' value='1'><br><br>");
			$submit=legacy_translate_inline("Submit");
			legacy_rawoutput("<input type='submit' value='$submit'><br>");
			legacy_rawoutput("</form>");
			output("`n`iNotes:`n`\$Never leave the name empty!`i");
			output("`nIf you want to give a player points, leave out the acctid and use only the name. Else the paylog won't give out points, even if you set 'processed' to 'false'!`i");
			
			break;		
			
	}
	page_footer();
	
}


?>