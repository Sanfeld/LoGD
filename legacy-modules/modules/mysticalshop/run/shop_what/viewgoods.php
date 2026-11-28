<?php
$subop = httpget('subop');
$type = httpget("type");
$cangift = legacy_get_module_setting("givegift");
$userdk = $session['user']['dragonkills'];
//pages
$perpage = legacy_get_module_setting("shownum");
if ($subop=="") $subop=1;
$min = (legacy_num($subop)-1)*legacy_num($perpage);
//pages display
$limit = "LIMIT $min,$perpage";
$magic_table = db_prefix( 'magicitems' );
$sql = 'SELECT COUNT(id) AS c FROM '.$magic_table
	.' WHERE '.$userdk.'>=dk AND category='.$cat
	.' ORDER BY category';
$result = db_query_cached( $sql, 'modules-mysticalshop-viewgoods-'.$cat.'-'.$userdk, 3600 );
$row = db_fetch_assoc($result);
$total = $row['c'];
legacy_addnav("Pages");
for($i = 0; $i < $total; $i= legacy_num($i) + legacy_num( $perpage)) {
	$pnum = (legacy_num($i)/legacy_num($perpage)+1);
	$min = (legacy_num($i)+1);
	$max = min(legacy_num($i)+legacy_num($perpage),$total);
	legacy_addnav( array( 'Page %s (%s-%s)', $pnum, $min, $max ), $from.'op=shop&what=viewgoods&cat='.$cat.'&subop='.$pnum );
}
//
$sql = 'SELECT * FROM '.$magic_table
	.' WHERE '.$userdk.'>=dk AND category='.$cat
	.' ORDER BY category DESC '.$limit;
$ops = legacy_translate_inline("Choices");
$name = legacy_translate_inline("Item Name");
$cost = legacy_translate_inline("Item Cost");
$gift = legacy_translate_inline("Gift");
//$itemid = $row['id'];
$sell = legacy_translate_inline("Sell First");
$buy = legacy_translate_inline("Examine");
$quantity = legacy_translate_inline("Quantity");
$viewbuy = legacy_translate_inline("Examine or Buy");
$result = db_query_cached( $sql, 'modules-mysticalshop-viewgoods-'.$cat.'-'.$userdk.'-page-'.$min.'-'.$perpage, 3600 );
$count = db_num_rows($result);
if ($count == 0){
	output("`6No Items on record yet.`0");
}else{
	legacy_rawoutput( '<table cellspacing="1" cellpadding="2" width="100%">' );
	legacy_rawoutput("<tr class=\"trhead\"><td>$ops</td><td>$name</td><td>$cost</td><td>$quantity</td></tr>");
	$i = false;
	while($row = db_fetch_assoc($result)){
		$rare = $row['rare'];
		$rarenum = $row['rarenum'];
		if ($rare == 0){ $instock = legacy_translate_inline( '`3Many' ); }
		else if ($rarenum<1) { $instock = legacy_translate_inline( '`$Sold Out' ); }
		else {$instock = $rarenum; }

		$item_categories = array( 'ring', 'amulet', 'weapon', 'armor', 'cloak', 'helm', 'glove', 'boot', 'misc' );
		$category = $item_categories[$cat];
		$sellid = legacy_get_module_pref( $category.'id' );

		$class = $i ? 'trlight' : 'trdark';
		legacy_rawoutput( '<tr class="'.$class.'">' );
		//if player owns an item, then they have to sell first
		if( $category == 'boot' )
		  $category = 'boots';
		if( legacy_get_module_pref( $category ) )
		{
			legacy_rawoutput( '<td>[<a href="'.htmlentities( $from.'op=shop&what=preview&id=' ).$row['id'].'">'.$buy.'</a>] [<a href="'.htmlentities( $from.'op=shop&what=sell&id='.$sellid.'&cat=' ).$cat.'">'.$sell.'</a>]' );
			legacy_addnav( '', $from.'op=shop&what=preview&id='.$row['id'] );
			legacy_addnav( '', $from.'op=shop&what=sell&id='.$sellid.'&cat='.$cat );
		//otherwise...	
		}else{
			legacy_rawoutput( '<td>[<a href="'.htmlentities( $from.'op=shop&what=preview&id=' ).$row['id'].'">'.$viewbuy.'</a>]' );
			legacy_addnav( '', $from.'op=shop&what=preview&id='.$row['id'] );
		}
		if ($cangift == 1){
			legacy_rawoutput( ' [<a href="'.htmlentities( $from.'op=gift&what=search&id='.$row['id'].'&cat=' ).$cat.'">'.$gift.'</a>]</td>' );
			legacy_addnav( '', $from.'op=gift&what=search&id='.$row['id'].'&cat='.$cat );
		}else{
			legacy_rawoutput("</td>");
		}
		legacy_rawoutput("<td>");
		output_notl("`&%s`0", $row['name']);
		legacy_rawoutput("</td><td>");
		$gem = legacy_translate_inline( 'Gem' );
		$gem_pl = legacy_translate_inline( 'Gems' );
		output( "`^%s Gold`0 and `%%s %s`0", $row['gold'], $row['gems'], abs( $row['gems'] ) != 1 ? $gem_pl : $gem );
		legacy_rawoutput("</td><td>");
		output("`Q%s`0",$instock);
		legacy_rawoutput("</td>");
		legacy_rawoutput("</tr>");
		if (legacy_get_module_setting("displaydesc")){
			if ($row['description']>""){
				legacy_rawoutput( '<tr class="'.$class.'"><td colspan="5">' );
				output("`i`3Description: %s`0`i", $row['description']);
				legacy_rawoutput("</td></tr>");
			}else{
				legacy_rawoutput( '<tr class="'.$class.'"><td colspan="5">');
				output("`i`3No description available`0`i");
				legacy_rawoutput("</td></tr>");
			}
		}
		$i = !$i;
	}
}
legacy_rawoutput("</table>");
legacy_addnav( 'Merchandise' );
legacy_addnav( 'Overview of Goods', $from."op=shop&what=enter");
?>