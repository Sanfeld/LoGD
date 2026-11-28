<?php
	page_header("The Industrial Park");
	output("`c`b`&The Industrial Park`c`n`b");
	output("You find yourself standing in the nexus of busy workers.  You see many types of buildings; each with their own benefit to the community.");
	output("`n`nVillagers new to the area seem to be entering the 'Job Services' building. Other villagers are leaving the Industrial Market carrying all different types of goods that they recently purchased.");
	output("`n`nYou see other villagers rushing to their jobs at the Farm, the Mill, the Textile Mill, the Brewery, the Foundry, and the Wood Shop.");
	output("`n`nWhat will you do today?");
	legacy_addnav("The Market");
	legacy_addnav("Industrial Market","runmodule.php?module=jobs&place=market");
	legacy_addnav("Human Resources Department");
	legacy_addnav("Job Services","runmodule.php?module=jobs&place=jobservice");
	legacy_addnav("Jobs");
	legacy_addnav("Farm","runmodule.php?module=jobs&place=farm");
	legacy_addnav("Mill","runmodule.php?module=jobs&place=mill");
	legacy_addnav("Textile Mill","runmodule.php?module=jobs&place=textile");
	legacy_addnav("Brewery","runmodule.php?module=jobs&place=brewery");
	legacy_addnav("Foundry","runmodule.php?module=jobs&place=foundry");
	legacy_addnav("Wood Shop","runmodule.php?module=jobs&place=wood");
	legacy_addnav("Other");
	villagenav();
	page_footer();
?>