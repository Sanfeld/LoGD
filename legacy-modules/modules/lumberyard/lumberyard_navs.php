<?php
function lumberyard_navs(){
	legacy_addnav("`@To the Forest","forest.php");
	legacy_addnav("Cut Trees","runmodule.php?module=lumberyard&op=work");
	legacy_addnav("Plant Trees","runmodule.php?module=lumberyard&op=planttree");
	legacy_addnav("Remind Me of the Rules","runmodule.php?module=lumberyard&op=rules");
	legacy_addnav("`@T`7he `@F`7oreman's `@O`7ffice","runmodule.php?module=lumberyard&op=office");
}
?>