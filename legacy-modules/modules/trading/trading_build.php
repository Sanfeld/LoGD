<?php
function trading_build(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	$town = $session['user']['location'];
	$rand=e_rand(1,100);
	$changeprice=legacy_get_module_setting("changeprice");
	if ($changeprice==2) $chance=100;
	elseif ($changeprice==3) $chance=50;
	elseif ($changeprice==4) $chance=25;
	elseif ($chanceprice==5) $chance=10;
	else $chance=0;
	if (($rand<=$chance && $allprefs['dailytrades'] > 0 && $allprefs['shop']<>$town)|| $allprefs['foxprice']==""){
		$allprefs['foxprice']=e_rand(1,5);
		$allprefs['fishprice']=e_rand(5,10);
		$allprefs['wormsprice']=e_rand(3,8);
		$allprefs['batprice']=e_rand(8,13);
		$allprefs['newtprice']=e_rand(10,15);
		$allprefs['dogprice']=e_rand(15,20);
		$allprefs['frogprice']=e_rand(13,18);
		$allprefs['headsprice']=e_rand(100,200);
		$allprefs['wortprice']=e_rand(20,60);
		$allprefs['woolprice']=e_rand(3,4);
		$allprefs['clothprice']=e_rand(3,4);
		$allprefs['leatherprice']=e_rand(4,6);
		$allprefs['foxavail']=e_rand(1,20);
		$allprefs['fishavail']=e_rand(1,20);
		$allprefs['wormsavail']=e_rand(1,20);
		$allprefs['batavail']=e_rand(1,20);
		$allprefs['newtavail']=e_rand(1,20);
		$allprefs['dogavail']=e_rand(1,20);
		$allprefs['frogavail']=e_rand(1,20);
		$allprefs['wortavail']=e_rand(1,20);
		$allprefs['headsavail']=e_rand(1,20);
		$allprefs['woolavail']=e_rand(1,24);
		$allprefs['clothavail']=e_rand(1,24);
		$allprefs['leatheravail']=e_rand(1,24);
		if ($town <> $allprefs['shop']) $allprefs['shop']=$town;
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
}
?>