<?php	
	legacy_addnav("Options");
	legacy_addnav("Add Book","runmodule.php?module=library&op=tell&su=1");
	$act = httpget('act');
	$author = httppost('author');
	switch ($act){
		case "val":
			$val = httppost('val');
			if (httppost('validate')){
				$sql = "UPDATE ".db_prefix("librarybooks")."
						SET validate=1 
						WHERE bookid IN ('".join("','",array_keys($val))."')";
				output("`c`b`#Books (%s) have been Validated.`b`c`0`n",count($val));
			}elseif (httppost('unvalidate')){
				$sql = "UPDATE ".db_prefix("librarybooks")."
						SET validate=0 
						WHERE bookid IN ('".join("','",array_keys($val))."')";
				output("`c`b`#Books (%s) have been Unvalidated.`b`c`0`n",count($val));
			}
			db_query($sql);
			break;
		case "delete":
			$sql = "DELETE FROM ".db_prefix("librarybooks")." 
					WHERE bookid=$id";
			db_query($sql);
			output("Book has been Deleted.`n`n");
			break;	
		case "edit":
			$sql = "UPDATE ".db_prefix("librarybooks")." 
					SET title='$title', 
					author='$author',
					content='$content' 
					WHERE bookid=$id";
			db_query($sql);
			output("Book has been edited.`n`n");
			break;
		case "edit-do":	
			$sql = "SELECT * FROM ".db_prefix("librarybooks")." WHERE bookid=$id";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			legacy_rawoutput("<form action='runmodule.php?module=library&op=su-val&act=edit&id=$id' method='POST'>");
			output("`^Title:");
			legacy_rawoutput("<input id='input' name='title' value='".$row['title']."' width=5><br>");
			output("`^Author:");
			legacy_rawoutput("<input id='input' name='author' value='".$row['author']."' width=5>");
			output_notl("`n`n");
			output("`^Content.`n");
			legacy_rawoutput("<textarea name='content' rows='10' cols='60' class='input'>".stripslashes(htmlentities($row['content']))."</textarea>");
			legacy_rawoutput("<input type='submit' class='button' value='".legacy_translate_inline("Submit")."'></form>");
			legacy_rawoutput("</form>");	
			legacy_addnav("Return to Validating","runmodule.php?module=library&op=su-val");
			legacy_addnav("","runmodule.php?module=library&op=su-val&act=edit&id=$id");
			break;
		case "add":
			require_once("modules/library/lib.php");
			library_add_book($author,$title,$content);
			break;
		}
	if ($act != "edit-do"){
		page_header("Library Book Validation");
		legacy_rawoutput("<form action='runmodule.php?module=library&op=su-val&act=val' method='post'>");
		output("`c`#You may wish to delete the books, that do not have either a Title or a Content Body.`c`n");
		$sql = "SELECT *  FROM ".db_prefix("librarybooks")." ORDER BY bookid ASC";
		$result = db_query($sql);
		$vque = legacy_translate_inline("Ops");
		$delete = legacy_translate_inline("delete");
		$edit = legacy_translate_inline("edit");
		$status = legacy_translate_inline("Status");
		$title = legacy_translate_inline("Title");
		$validate = legacy_translate_inline("Validation");
		$author = legacy_translate_inline("Author");
		$length = legacy_translate_inline("Length");
		$text = legacy_translate_inline("Content");
		legacy_rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999' width='90%'>");
		legacy_rawoutput("<tr class='trhead'><td>$vque</td><td>$title</td><td>$validate</td><td>$status</td><td>$author</td><td>$length</td>");
		if (legacy_get_module_setting("showcon")) legacy_rawoutput("<td>$text</td>");
		legacy_rawoutput("</tr>");
		if (db_num_rows($result)>0){
			$i = 0;
			while($row = db_fetch_assoc($result)){
				$i++;
				legacy_rawoutput("<tr class='".(legacy_num($i)%2?"trdark":"trlight")."'><td style='text-align:center;'>");
				legacy_rawoutput("[ <a href='runmodule.php?module=library&op=su-val&act=edit-do&id={$row['bookid']}'>");
				output_notl($edit);
				legacy_rawoutput("</a> | ");
				legacy_addnav("","runmodule.php?module=library&op=su-val&act=edit-do&id={$row['bookid']}");
				legacy_rawoutput("<a href='runmodule.php?module=library&op=su-val&act=delete&id={$row['bookid']}'>");
				output_notl($delete);
				legacy_rawoutput("</a>]<br>");
				legacy_addnav("","runmodule.php?module=library&op=su-val&act=delete&id={$row['bookid']}");
				legacy_rawoutput("</td><td style='text-align:center;'>");
				output_notl("%s",stripslashes($row['title']));
				legacy_rawoutput("</td><td style='text-align:center;'>");
				legacy_rawoutput("<input type='checkbox' name='val[".$row['bookid']."]'/>");
				legacy_rawoutput("</td><td style='text-align:center;'>");
				$cond = legacy_translate_inline($row['validate']==1?"`b`@Validated`b`0":"`b`\$Pending`b`0");
				output_notl($cond);
				legacy_rawoutput("</td><td style='text-align:center;'>");
				output_notl("`&%s`0",$row['author']);
				legacy_rawoutput("</td><td style='text-align:center;'>");
				output_notl("%s Characters",strlen($row['content']));
				legacy_rawoutput("</td>");
				if (legacy_get_module_setting("showcon")){
					legacy_rawoutput("<td style='text-align:center;'>");
					output_notl("`c`@%s`c`0",stripslashes($row['content']));
					legacy_rawoutput("</td>");
				}
				legacy_rawoutput("</tr>");
			}
		}
		legacy_rawoutput("</table>");
		legacy_rawoutput("<br /><div style='text-align:center;'>");
		legacy_rawoutput("<input type='submit' name='validate' class='button' value='".legacy_translate_inline("Validate")."'>");
		legacy_rawoutput("<input type='submit' name='unvalidate' class='button' value='".legacy_translate_inline("Unvalidate")."'></form>");
		legacy_addnav("","runmodule.php?module=library&op=su-val&act=val");
	}
?>