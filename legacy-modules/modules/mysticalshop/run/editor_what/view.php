<?php
$mode = httpget( 'mode' );
if( $mode == 'delete' && is_numeric( $id ) )
{
	require_once( './modules/mysticalshop/run/editor_what/delete.php' );
	mysticalshop_delete_item( $id );
}

$edit = legacy_translate_inline("Edit");
$del = legacy_translate_inline("Delete");
$give = legacy_translate_inline("Preview");
$delconfirm = legacy_translate_inline("Are you sure you wish to delete this item?");
$sql = 'SELECT * FROM '.db_prefix( 'magicitems' ).' WHERE id>=0 AND category='.$cat.' ORDER BY gold';
$result = db_query_cached( $sql, 'modules-mysticalshop-view-'.$cat, 3600 );
$count = db_num_rows($result);
if ($count == 0){
	if( $cat != 100 )
		output( '`6No items in %s department on record yet.`0', $names[$cat] );
	else
		output( '`6No items on record yet.`0' );
}else{
	$ops = legacy_translate_inline( 'Operations' );
	$itemid = legacy_translate_inline("Item ID");
	$name = legacy_translate_inline("Name");
	$goldc = legacy_translate_inline("Cost Gold");
	$gemc = legacy_translate_inline("Cost Gems");
	$cate = legacy_translate_inline("Category");
	legacy_rawoutput( '<table cellspacing="2" cellpadding="2" width="100%">' );
	legacy_rawoutput( '<tr class="trhead"><td>'.$ops.'</td><td>'.$itemid.'</td><td>'.$name.'</td><td>'.$goldc.'</td><td>'.$gemc.'</td><td>'.$cate.'</td></tr>' );
	$i = false;
	while($row = db_fetch_assoc($result)){
		$id = $row['id'];
		$cat = $row['category'];
		$class = $i ? 'trlight' : 'trdark';
		legacy_rawoutput( '<tr class="'.$class.'"><td>[<a href="'.htmlentities( $fromeditor.'edit&id='.$id.'&cat=' ).$cat.'">'.$edit.'</a>|<a href="'.htmlentities( $fromeditor.'view&mode=delete&id='.$id.'&cat=' ).$cat.'" onClick="return confirm(\''.$delconfirm.'\');">'.$del.'</a>|<a href="'.htmlentities( $fromeditor.'preview&id='.$id.'&cat=' ).$cat.'">'.$give.'</a>]</td>' );
		legacy_addnav( '', $fromeditor.'edit&id='.$id.'&cat='.$cat );
		legacy_addnav( '', $fromeditor.'view&mode=delete&id='.$id.'&cat='.$cat );
		legacy_addnav( '', $fromeditor.'preview&id='.$id.'&cat='.$cat );
		legacy_rawoutput( '<td>'.$id.'</td><td>' );
		output_notl( '%s`0', $row['name'] );
		legacy_rawoutput( '</td><td>'.$row['gold'].'</td><td>'.$row['gems'].'</td><td>' );
		output_notl( '%s`0', $names[$cat] );
		legacy_rawoutput( '</td></tr>');
		legacy_rawoutput( '<tr class="'.$class.'"><td colspan="6">' );
		output_notl( '%s`0', $row['description'] );
		legacy_rawoutput("</td></tr>");
		$i = !$i;
	}
	legacy_rawoutput("</table>");
}
?>