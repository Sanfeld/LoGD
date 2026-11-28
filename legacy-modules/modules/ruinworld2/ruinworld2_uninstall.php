<?php
	//Modified from Lonny Luberts' Garland's Stable
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Baby Pterodactyl'";
	db_query($sql);
	output("Baby Pterodactyl Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Young Pterodactyl'";
	db_query($sql);
	output("Young Pterodactyl Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Pterodactyl'";
	db_query($sql);
	output("Pterodactyl Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Baby Raptor'";
	db_query($sql);
	output("Baby Raptor Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Young Raptor'";
	db_query($sql);
	output("Young Raptor Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Raptor'";
	db_query($sql);
	output("Raptor Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Baby Triceratops'";
	db_query($sql);
	output("Baby Triceratops Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Young Triceratops'";
	db_query($sql);
	output("Young Triceratops Mount deleted.`n");
	$sql = "DELETE FROM ".db_prefix("mounts")." where mountname='Triceratops'";
	db_query($sql);
	output("Triceratops Mount deleted.`n");
	//end Lonny's code
?>