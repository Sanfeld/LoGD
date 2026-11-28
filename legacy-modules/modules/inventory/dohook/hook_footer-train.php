<?php
	if (httpget('op') == '') {
		require_once("modules/lib/itemhandler.php");
		display_item_nav("train", "train.php");
	}
?>