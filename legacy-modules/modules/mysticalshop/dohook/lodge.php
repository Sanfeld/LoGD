<?php

if (legacy_get_module_setting("shopappear") == 1 && legacy_get_module_pref("pass") == 0){
	$pts = legacy_get_module_setting( 'pointsreq' );
	if( $pts == 0 )
		$pts = legacy_translate_inline( 'Free' );
	elseif( $pts == 1 )
		$pts = legacy_translate_inline( '1 Point' );
	else
		$pts = sprintf_translate( '%s Points', $pts );
	legacy_addnav( array( 'Get Pass to %s`0 (%s)', legacy_get_module_setting( 'shopname' ), $pts ), $from.'op=lodge&what=buypass' );
}
?>