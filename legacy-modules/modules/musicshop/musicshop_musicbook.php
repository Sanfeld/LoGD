<?php
function musicshop_musicbook(){
	//taken from XChrisX's questbook.php starting here
	$return = httpget('return');
	$return = cmd_sanitize($return);
	$return = substr($return,legacy_num(strrpos($return,"/"))+1);
	tlschema("nav");
	legacy_addnav("Return whence you came",$return);
	tlschema();
	$userid = httpget("user");
	$strike = false;
	//taken from xChrisX's questbook.php ending here
	page_header("Musical Records");
	legacy_rawoutput("<big>");
	output("`b`c`%L`4ist `%o`4f `%M`4usical `%A`4ccomplisments`c`b`n");
	$allprefsu=unserialize(legacy_get_module_pref('allprefs','musicshop',$userid));
	if ($allprefsu['masterful']>9) output("`5`b`cThe Ultimate Supreme Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==9) output("`6`b`cThird Level Supreme Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==8) output("`Q`b`cSecond Level Supreme Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==7) output("`&`b`cFirst Level Supreme Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==6) output("`\$`b`cThird Level Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==5) output("`%`b`cSecond Level Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==4) output("`!`b`cFirst Level Grandmaster of Music`b`c`n");
	elseif ($allprefsu['masterful']==3) output("`#`b`cThird Level Master of Music`b`c`n");
	elseif ($allprefsu['masterful']==2) output("`@`b`cSecond Level Master of Music`b`c`n");
	elseif ($allprefsu['masterful']==1) output("`^`b`cFirst Level Master of Music`b`c`n");
	legacy_rawoutput("</big>");
	if ($allprefsu['plute']==2) output("`b`c`^-Lute Performance-`b`c`n");	
	if ($allprefsu['pfiddle']==2) output("`b`c`!-Fiddle Performance-`b`c`n");			
	if ($allprefsu['pbagpipes']==2) output("`b`c`@-`\$B`@a`\$g`@p`\$i`@p`\$e`@s `\$P`@e`\$r`@f`\$o`@r`\$m`@a`\$n`@c`\$e `@Performance-`b`c`n");		
	if ($allprefsu['pflute']==2) output("`b`c`#-Flute Performance-`b`c`n");		
	if ($allprefsu['pkettledrums']==2) output("`b`c`%-Kettledrum Performance-`b`c`n");		
	if ($allprefsu['mlute']==2) output("`b`c`^-Lute Making-`b`c`n");		
	if ($allprefsu['mfiddle']==2) output("`b`c`!-Fiddle Making-`b`c`n");		
	if ($allprefsu['mbagpipes']==2) output("`b`c`@-`\$B`@a`\$g`@p`\$i`@p`\$e`@s `\$P`@e`\$r`@f`\$o`@r`\$m`@a`\$n`@c`\$e `@Making-`b`c`n");		
	if ($allprefsu['mflute']==2) output("`b`c`#-Flute Making-`b`c`n");		
	if ($allprefsu['mkettledrums']==2) output("`b`c`%-Kettledrum Making-`b`c`n");	
	if ($allprefsu['festival']==2) output("`b`c`@-F`2estival `^M`6usic `@C`2omposition-`b`c`n");	
	if ($allprefsu['madrigal']==2) output("`b`c`%-M`5adrigal `%M`5usic `%C`5omposition-`b`c`n");		
	if ($allprefsu['dirges']==2) output("`b`c`)-Dirge Composition-`b`c`n");	
	if ($allprefsu['symphonies']==2) output("`b`c`3-Symphony Composition-`b`c`n");	
	if ($allprefsu['sonatas']==2) output("`b`c`\$-S`4onata `\$C`4omposition-`b`c`n");
}
?>