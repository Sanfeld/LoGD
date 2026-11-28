<?php
function apply_clan_buff_for_one() {
	global $session;
	strip_buff("clanbuff");
	strip_buff("clanbuff2");
	strip_buff("clanbuff3");
	if (legacy_get_module_setting("allowatk") && legacy_get_module_objpref("clans", $session['user']['clanid'],"atkactive"))
		$atkmod=1+legacy_num(legacy_get_module_setting("eatkbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel"))*legacy_num(legacy_get_module_setting("eatkinc"));
	else
		$atkmod=1;

	if (legacy_get_module_setting("allowdef") && legacy_get_module_objpref("clans", $session['user']['clanid'],"defactive"))
		$defmod=1+legacy_num(legacy_get_module_setting("edefbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel"))*legacy_num(legacy_get_module_setting("edefinc"));
	else
		$defmod=1;

	if (legacy_get_module_setting("allowdrain") && legacy_get_module_objpref("clans", $session['user']['clanid'],"drainactive"))
		$lifetap=legacy_num(legacy_get_module_setting("edrainbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel"))*legacy_num(legacy_get_module_setting("edraininc"));
	else
		$lifetap=0;

	$allowinpvp=legacy_get_module_setting("allowinpvp");
	$allowintrain=legacy_get_module_setting("allowintrain");

	if (legacy_get_module_setting("allowult") && legacy_get_module_objpref("clans", $session['user']['clanid'],"ultactive"))
		$rounds=-1;
	else
		$rounds=legacy_num(legacy_get_module_setting("eroundbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel"))*legacy_num(legacy_get_module_setting("eroundinc"));

	if (legacy_get_module_setting("allowthorn") && legacy_get_module_objpref("clans", $session['user']['clanid'],"thornactive"))
		$damageshield=legacy_num(legacy_get_module_setting("ethornbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel"))*legacy_num(legacy_get_module_setting("ethorninc"));
	else
		$damageshield=0;

	if (legacy_get_module_setting("allowregen") && legacy_get_module_objpref("clans", $session['user']['clanid'],"regenactive"))
		$regen=legacy_num(legacy_get_module_setting("eregenbase"))+legacy_num(legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel"))*legacy_num(legacy_get_module_setting("eregeninc"));
	else
		$regen=0;

	apply_buff("clanbuff",array(
		"name"=>"`^Clan Aura`0",
		"atkmod"=>$atkmod,
		"defmod"=>$defmod,
		"lifetap"=>$lifetap,
		"effectmsg"=>sprintf_translate("`6Your Clan Aura allows you to absorb `^{damage}`6 of the damage you dealt to {badguy}!"),
		"allowinpvp"=>$allowinpvp,
		"allowintrain"=>$allowintrain,
		"rounds"=>$rounds,
		"roundmsg"=>"Your Clan's Aura strengthens you!",
		"schema"=>"module-clanbuffs",
		)
	);
	apply_buff("clanbuff2",array(
		"damageshield"=>$damageshield,
		"effectmsg"=>sprintf_translate("`6Your Clan Aura allows you to reflect `^{damage}`6 of the damage you received {badguy}!"),
		"allowinpvp"=>$allowinpvp,
		"allowintrain"=>$allowintrain,
		"rounds"=>$rounds,
		"schema"=>"module-clanbuffs",
		)
	);
	apply_buff("clanbuff3",array(
		"regen"=>$regen."*<level>",
		"effectmsg"=>sprintf_translate("`6Your Clan Aura allows you to regenerate `^{damage}`6 damage!"),
		"allowinpvp"=>$allowinpvp,
		"allowintrain"=>$allowintrain,
		"rounds"=>$rounds,
		"schema"=>"module-clanbuffs",
		)
	);

}

function remake_costs() {
	$cost = array();
	
	$total=0;

	if (legacy_get_module_setting("allowatk")) {
	$cost['atk']['active']=legacy_get_module_setting("atkaprice");
	$cost['atk'][0]=0;
	$cost['atk'][1]=legacy_get_module_setting("atkbase");
	for ($i=2; $i<=legacy_get_module_setting("maxatk"); $i++)
		$cost['atk'][$i]=legacy_num($cost['atk'][legacy_num($i)-1])+legacy_num($i)*legacy_num(legacy_get_module_setting("atkinc"));
	$total= legacy_num($total) + legacy_num(legacy_num($cost['atk'][legacy_get_module_setting("maxatk")])+legacy_num($cost['atk']['active']));
	}

	if (legacy_get_module_setting("allowdef")) {
	$cost['def']['active']=legacy_get_module_setting("defaprice");
	$cost['def'][0]=0;
	$cost['def'][1]=legacy_get_module_setting("defbase");
	for ($i=2; $i<=legacy_get_module_setting("maxdef"); $i++)
		$cost['def'][$i]=legacy_num($cost['def'][legacy_num($i)-1])+legacy_num($i)*legacy_num(legacy_get_module_setting("definc"));
	$total= legacy_num($total) + legacy_num(legacy_num($cost['def'][legacy_get_module_setting("maxdef")])+legacy_num($cost['def']['active']));
	}

	if (legacy_get_module_setting("allowdrain")) {
	$cost['drain']['active']=legacy_get_module_setting("drainaprice");
	$cost['drain'][0]=0;
	$cost['drain'][1]=legacy_get_module_setting("drainbase");
	for ($i=2; $i<=legacy_get_module_setting("maxdrain"); $i++)
		$cost['drain'][$i]=legacy_num($cost['drain'][legacy_num($i)-1])+legacy_num($i)*legacy_num(legacy_get_module_setting("draininc"));
	$total= legacy_num($total) + legacy_num(legacy_num($cost['drain'][legacy_get_module_setting("maxdrain")])+legacy_num($cost['drain']['active']));
	}

	if (legacy_get_module_setting("allowthorn")) {
	$cost['thorn']['active']=legacy_get_module_setting("thornaprice");
	$cost['thorn'][0]=0;
	$cost['thorn'][1]=legacy_get_module_setting("thornbase");
	for ($i=2; $i<=legacy_get_module_setting("maxthorn"); $i++)
		$cost['thorn'][$i]=legacy_num($cost['thorn'][legacy_num($i)-1])+legacy_num($i)*legacy_num(legacy_get_module_setting("thorninc"));
	$total= legacy_num($total) + legacy_num(legacy_num($cost['thorn'][legacy_get_module_setting("maxthorn")])+legacy_num($cost['thorn']['active']));
	}

	if (legacy_get_module_setting("allowregen")) {
	$cost['regen']['active']=legacy_get_module_setting("regenaprice");
	$cost['regen'][0]=0;
	$cost['regen'][1]=legacy_get_module_setting("regenbase");
	for ($i=2; $i<=legacy_get_module_setting("maxregen"); $i++)
		$cost['regen'][$i]=legacy_num($cost['regen'][legacy_num($i)-1])+legacy_num($i)*+legacy_num(legacy_get_module_setting("regeninc"));
	$total= legacy_num($total) + legacy_num(legacy_num($cost['regen'][legacy_get_module_setting("maxregen")])+legacy_num($cost['regen']['active']));
	}

	$cost['round'][0]=0;
	$cost['round'][1]=legacy_get_module_setting("roundbase");
	for ($i=2; $i<=legacy_get_module_setting("maxround"); $i++)
		$cost['round'][$i]=legacy_num($cost['round'][legacy_num($i)-1])+legacy_num($i)*+legacy_num(legacy_get_module_setting("roundinc"));
	$total= legacy_num($total) + legacy_num($cost['round'][legacy_get_module_setting("maxround")]);


	if (legacy_get_module_setting("allowult")) {
		$cost['ult']['allow']=$total;
		$cost['ult']['active']=legacy_get_module_setting("ultaprice");
		$total= legacy_num($total) + legacy_num($cost['ult']['active']);
	}

	$cost['total']=$total;

	legacy_set_module_setting("costarray",serialize($cost));
	legacy_set_module_setting("remakecost",0);
}

function calculate_level() {
	global $session;
	$cost = unserialize(legacy_get_module_setting("costarray"));
	
	$total = 0;

	if (legacy_get_module_setting("allowatk") && legacy_get_module_objpref("clans", $session['user']['clanid'],"atkactive")) {
		$total= legacy_num($total) + legacy_num( $cost['atk']['active']);
		$total= legacy_num($total) + legacy_num( $cost['atk'][legacy_get_module_objpref("clans", $session['user']['clanid'],"atklevel")]);
	}

	if (legacy_get_module_setting("allowdef") && legacy_get_module_objpref("clans", $session['user']['clanid'],"defactive")) {
		$total= legacy_num($total) + legacy_num( $cost['def']['active']);
		$total= legacy_num($total) + legacy_num( $cost['def'][legacy_get_module_objpref("clans", $session['user']['clanid'],"deflevel")]);
	}

	if (legacy_get_module_setting("allowdrain") && legacy_get_module_objpref("clans", $session['user']['clanid'],"drainactive")) {
		$total= legacy_num($total) + legacy_num( $cost['drain']['active']);
		$total= legacy_num($total) + legacy_num( $cost['drain'][legacy_get_module_objpref("clans", $session['user']['clanid'],"drainlevel")]);
	}

	if (legacy_get_module_setting("allowthorn") && legacy_get_module_objpref("clans", $session['user']['clanid'],"thornactive")) {
		$total= legacy_num($total) + legacy_num( $cost['thorn']['active']);
		$total= legacy_num($total) + legacy_num( $cost['thorn'][legacy_get_module_objpref("clans", $session['user']['clanid'],"thornlevel")]);
	}

	if (legacy_get_module_setting("allowregen") && legacy_get_module_objpref("clans", $session['user']['clanid'],"regenactive")) {
		$total= legacy_num($total) + legacy_num( $cost['regen']['active']);
		$total= legacy_num($total) + legacy_num( $cost['regen'][legacy_get_module_objpref("clans", $session['user']['clanid'],"regenlevel")]);
	}

	$total= legacy_num($total) + legacy_num( $cost['round'][legacy_get_module_objpref("clans", $session['user']['clanid'],"roundlevel")]);

	if (legacy_get_module_setting("allowult") && legacy_get_module_objpref("clans", $session['user']['clanid'],"ultactive")) {
		$total= legacy_num($total) + legacy_num( $cost['ult']['active']);
	}

	if ($total == $cost['ult']['allow']) legacy_set_module_objpref("clans", $session['user']['clanid'],"ultready",1);
	$total = round(legacy_num($total)/legacy_num($cost['total'])*100,1);
	legacy_set_module_objpref("clans", $session['user']['clanid'],"totallevel",$total);
}

function apply_clan_buff() {
	global $session;
	$clanid=$session['user']['clanid'];
	$sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE clanid = $clanid AND clanrank>0";
	$result = db_query($sql);
	for ($i=0; $i<db_num_rows($result); $i++) {
		$row = db_fetch_assoc($result);
		legacy_set_module_pref("refreshbuff",1,"clanbuffs",$row['acctid']);
	}
}
?>