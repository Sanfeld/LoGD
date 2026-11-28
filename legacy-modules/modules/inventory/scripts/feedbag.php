<?php
global $playermount;
	$buffz = unserialize($playermount['mountbuff']);
		apply_buff('mount',$buffz);
	$mounttype = $playermount['mountname'];
		output("You offer the feed bag to your %s`0...",$mounttype);
		output("Your %s `0greedily eats all the food in the bag!",$mounttype);
		output("Your %s `0regains full energy!",$mounttype);
?>