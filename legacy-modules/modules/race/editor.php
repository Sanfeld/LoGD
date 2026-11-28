<?php
legacy_rawoutput("<table width='100%' border='0' cellpadding='0' cellspacing='0'>");
	legacy_rawoutput("<tr class='trhead'><td>");
		legacy_rawoutput("<table width='100%' border='0' cellpadding='2' cellspacing='2'>");
			legacy_rawoutput("<tr class='trhead'><td>");
				output("`bRaces`b");
			legacy_rawoutput("</td></tr>");
		legacy_rawoutput("</table>");
	legacy_rawoutput("</td></tr>");
	legacy_rawoutput("<tr class='trlight'><td>");
		legacy_rawoutput("<table width='100%' border='0' cellpadding='2' cellspacing='2'>");
			legacy_rawoutput("<tr class='trhead'>");
				legacy_rawoutput("<td>");
					output("Options");
				legacy_rawoutput("</td><td>");
					output("Formal Name");
				legacy_rawoutput("</td><td>");
					output("Location");
				legacy_rawoutput("</td><td>");
					output("Dragon Kills");
				legacy_rawoutput("</td>");
			legacy_rawoutput("</tr>");
		$result = db_query("SELECT * FROM " .
			db_prefix("races"));
		for ($i=0; $i<db_num_rows($result); $i++) 
		{
			$race = db_fetch_assoc($result);
			legacy_rawoutput("<tr class='trlight'>");
				legacy_rawoutput("<td>");
					legacy_rawoutput("<a href='runmodule.php?module=race&op=edit&race={$race['basename']}'>[ Edit ]</a>");
						legacy_addnav("","runmodule.php?module=race&op=edit&race={$race['basename']}");
					legacy_rawoutput("<a href='runmodule.php?module=race&op=del&race={$race['basename']}'>[ Delete ]</a>");
						legacy_addnav("","runmodule.php?module=race&op=del&race={$race['basename']}");
				legacy_rawoutput("</td><td>");
					output($race['formalname']);
				legacy_rawoutput("</td><td>");
					output($race['location']);
				legacy_rawoutput("</td><td>");
					output($race['dragonkills']);
				legacy_rawoutput("</td>");
			legacy_rawoutput("</tr>");
		}
		legacy_rawoutput("</table>");
	legacy_rawoutput("</td></tr>");
legacy_rawoutput("</table>");
?>