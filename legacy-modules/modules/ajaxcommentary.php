<?php
function ajaxcommentary_getmoduleinfo() {
	$info = array(
		"name"		=>	"AJAX Commentary",
		"version"	=>	"1.11",
		"author"	=>	"<a href='http://www.capslog.info/lotgd'>`!Nicholas Moline`0</a>",
		"category"	=>	"Commentary",
		"download"=>"http://www.capslog.info/lotgd/ajaxcommentary.zip",
		"vertxtloc"=>"http://www.capslog.info/lotgd/",
		"prefs"		=>	array(
			"Live Chat,title",
			"user_useajax"	=>	"Would you like to use the Live Chat System (if you use a screen reader select No)?,bool|1",
		),
		
	);
	return $info;
}

function ajaxcommentary_install() {
	module_addhook("viewcommentaryheader");
	module_addhook("viewcommentaryfooter");
	module_addhook("commentarytalkline");
	return true;
}

function ajaxcommentary_uninstall() {
	return true;
}

function ajaxcommentary_dohook($hookname,$args) {
	global $session;
	global $lastcommentaryid;
	if (legacy_get_module_pref("user_useajax") == 1 && !strstr( $_SERVER['REQUEST_URI'], "/moderate.php" ) && !isset($_REQUEST['comscroll'])) {
		switch($hookname) {
			case "viewcommentaryheader":
				legacy_rawoutput('<script type="text/javascript" src="/js/prototype.js"></script>');
				legacy_rawoutput('<script type="text/javascript">
<!--
	var lastcommentid = 0;
	var commentarytimerid;
	var pagetimecounterstart = new Date();
	function resetupdatetimer() {
		pagetimecounterstart = new Date();
		dofetchmorecommentary();
	}
	
	function fetchmorecommentary () {
		var pagetimecounterend = new Date();
		if (((pagetimecounterend.getTime() - pagetimecounterstart.getTime()) / 1000 / 60) < 5) {
			dofetchmorecommentary();
		} else {
			$("commentarydisplaydiv").innerHTML += "<br /><center><a href=\"javascript:resetupdatetimer();\">Live Update stoped due to inactivity, click here to reactivate it</a></center><br />";
			clearTimeout(commentarytimerid);
		}
	}
	
	function dofetchmorecommentary () {
		var request = new Ajax.Request(
			"/ajaxcommentary.php",
			{
				method: "get",
				parameters: "lastid="+lastcommentid+"&acctid=' . urlencode($session['user']['acctid']) . '&section='.urlencode($args['section']).'&talkline='.urlencode($args['talkline']).'",
				onSuccess: addNewCommentary,
				onFailure: addCommentaryFail
			});
	}
	
	function addNewCommentary(request) {
		clearTimeout(commentarytimerid);
		commentarytimerid  = setTimeout("fetchmorecommentary()", 1000);
		var jsonData = eval("("+request.responseText+")");
		$("commentarydisplaydiv").innerHTML = jsonData.commentary.newcommentary;
		if (jsonData.commentary.replaceform == 1) {
			$("commentaryformcontainer").style.display = "none";
		} else {
			$("commentaryformcontainer").style.display = "";
		}
		lastcommentid = jsonData.commentary.lastid;
	}
	
	function addCommentaryFail(request) {
		clearTimeout(commentarytimerid);
		commentarytimerid  = setTimeout("fetchmorecommentary()", 15000);
	}

// -->
</script>');
				break;
			case "viewcommentary":
				
				break;
			case "viewcommentaryfooter":
				legacy_rawoutput('
<script type="text/javascript">
<!--
	lastcommentid 		= ' . $session['lastcommentid'] . ';
	commentarytimerid	= setTimeout("fetchmorecommentary()", 5000);
//-->
</script>');
				break;
			case "commentarytalkline":
				legacy_rawoutput('<script type="text/javascript">
<!--
	function ajaxpostcomment () {
		s = $("commentary").value;
		postcontents = "lastid="+lastcommentid+"&mode=addcomment&insertcommentary="+window.escape(s)+"&section='.urlencode($args['section']).'&talkline='.urlencode($args['talkline']).'&schema='.urlencode($args['schema']).'"
		var request = new Ajax.Request(
			"/ajaxcommentary.php",
			{
				method: "post",
				postBody: postcontents,
				onSuccess: ajaxpostsuccess,
				onFailure: ajaxpostfail
			});
		return false;
	}
	
	function ajaxpostsuccess(request) {
		pagetimecounterstart = new Date();
		$("commentary").value="";
		$("previewtext").innerHTML = "<br />";
		addNewCommentary(request);
	}
	
	function ajaxpostfail(request) {
		//AJAX Post failed, so submit the form manually
		$("commentaryform").submit();
	}

// -->
</script>');
				$args['formline'] = $args['formline'] . ' onsubmit="ajaxpostcomment();return false;"';
				break;
		}
	}
	return $args;
}

function ajaxcommentary_run() {

}
?>
