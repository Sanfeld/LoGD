<?php
			strip_buff('dragonfire');
			$d=legacy_get_module_pref("color");
			$colorname=array("","Red","Yellow","Blue","White","Black","Gold","Green");
			$colorcode=array("","`\$","`^","`!","`&","`)","`6","`@");
			$color=$colorname[$d];
			$colorn=$colorcode[$d];
			$gems=legacy_get_module_setting("gem".$d);
			$gold=legacy_get_module_setting("gold".$d);
			if ($gems>0 || $gold>0){
				output("`n`n`#You have killed a %s%s Dragon`#.  Since this is a more powerful dragon, you receive a bonus of",$colorn,$color);
				if ($gold>0) output("`^%s Gold`#",$gold);
				if ($gold>0 && $gems>0) output("and");
				if ($gems>0) output("`%%s Gem%s`#",$gems,legacy_translate_inline($gems>1?"s":""));
				output("for your amazing accomplishment.");
				$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($gold);
				$session['user']['gems']= legacy_num($session['user']['gems']) + legacy_num($gems);
			}
			if (legacy_get_module_pref("scale".$d)==0) {
				legacy_set_module_pref("scale".$d,1);
				output("`n`n`#You look around and then feel something warm in your pocket.  You pull out a %s%s`# colored dragon scale`#.  You decide that this could be useful.",$colorn,$color);
			}
			legacy_increment_module_pref("dks".$d,1);
			legacy_set_module_pref("color",0);
			
			///if $color = "Red" then add the item for the Red Dragon Scale, and so on for all colors of dragons
			///make sure to require once on itemhandler.php
			///would need to remove the items later when convert them in colordargons.php in the shop...
			///but how to know which ones to convert...if you don't have all seven??
?>