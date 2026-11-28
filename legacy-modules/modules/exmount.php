<?php
function exmount_getmoduleinfo(){
	$info = array(
		"name"=>"Extra Mount Effects",
		"author" => "Iori",
		"version" => "1.0",
		"download" => "here",
		"category"=>"Mounts",
		"settings" => array(
			"Misc Settings,title",
			"boolrand"=>"`&Allow randomisation of resource rewards/penalties?,bool|0",
			"drunkmount"=>"`&ID of mount that affects drunkeness (while mount buff is present)?,int|0",
			"drunk"=>"`&Affect drunkeness by how much after each battle?,int|0",
			"goldmount"=>"`^ID of mount that affects player's gold (while mount buff is present)?,int|0",
			"gold"=>"`^Multiplier for gold after each battle?,float|1",
			"expmount"=>"`#ID of mount that affects player's experience gain (while mount buff is present)?,int|0",
			"exp"=>"`#Multiplier for experience gain after battle?,float|1",
			"golddropmount"=>"`^ID of mount that may find a bag of gold after battle (while mount buff is present)?,int|0",
			"golddrop"=>"`^Maximum amount of gold that can be found (will be multiplied by player's level),int|0",
			"golddropchance"=>"`^Percentage chance for mount to find a bag of gold after battle?,range,1,100,1|1",
			"gemdropmount"=>"`%ID of mount that may find a gem after battle (while mount buff is present)?,int|0",
			"gemdropchance"=>"`%Percentage chance for mount to find a gem after battle?,range,1,100,1|1",
			"First Mount - Settings,title",
			"mountid1"=>"`1ID of mount 1,int|0",
			"mountweapon1"=>"`1Name of mount 1's custom weapon,|",
			"boolweapon1"=>"`1Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor1"=>"`1Name of mount 1's custom armor,|",
			"boolarmor1"=>"`1Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle1"=>"`1Custom Title for owners of mount 1,|",
			"booltitle1"=>"`1Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm1"=>"`1Mount 1's charm bonus upon new day?,int|0",
			"mountgold1"=>"`1Mount 1's gold bonus upon new day?,int|0",
			"mountgem1"=>"`1Mount 1's gem bonus upon new day?,int|0",
			"mountfavor1"=>"`1Mount 1's favor bonus upon new day?,int|0",
			"mounttorment1"=>"`1Mount 1's torment bonus upon new day?,int|0",
			"mountpvp1"=>"`1Mount 1's player fights bonus upon new day?,int|0",
			"mounthitpoints1"=>"`1Mount 1's temporary hitpoints bonus upon new day?,int|0",
			"`1Negative numbers also possible,note",
			"Second Mount - Settings,title",
			"mountid2"=>"`@ID of mount 2,int|0",
			"mountweapon2"=>"`@Name of mount 2's custom weapon,|",
			"boolweapon2"=>"`@Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor2"=>"`@Name of mount 2's custom armor,|",
			"boolarmor2"=>"`@Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle2"=>"`@Custom Title for owners of mount 2,|",
			"booltitle2"=>"`@Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm2"=>"`@Mount 2's charm bonus upon new day?,int|0",
			"mountgold2"=>"`@Mount 2's gold bonus upon new day?,int|0",
			"mountgem2"=>"`@Mount 2's gem bonus upon new day?,int|0",
			"mountfavor2"=>"`@Mount 2's favor bonus upon new day?,int|0",
			"mounttorment2"=>"`@Mount 2's torment bonus upon new day?,int|0",
			"mountpvp2"=>"`@Mount 2's player fights bonus upon new day?,int|0",
			"mounthitpoints2"=>"`@Mount 2's temporary hitpoints bonus upon new day?,int|0",
			"`@Negative numbers also possible,note",
			"Third Mount - Settings,title",
			"mountid3"=>"`#ID of mount 3,int|0",
			"mountweapon3"=>"`#Name of mount 3's custom weapon,|",
			"boolweapon3"=>"`#Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor3"=>"`#Name of mount 3's custom armor,|",
			"boolarmor3"=>"`#Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle3"=>"`#Custom Title for owners of mount 3,|",
			"booltitle3"=>"`#Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm3"=>"`#Mount 3's charm bonus upon new day?,int|0",
			"mountgold3"=>"`#Mount 3's gold bonus upon new day?,int|0",
			"mountgem3"=>"`#Mount 3's gem bonus upon new day?,int|0",
			"mountfavor3"=>"`#Mount 3's favor bonus upon new day?,int|0",
			"mounttorment3"=>"`#Mount 3's torment bonus upon new day?,int|0",
			"mountpvp3"=>"`#Mount 3's player fights bonus upon new day?,int|0",
			"mounthitpoints3"=>"`#Mount 3's temporary hitpoints bonus upon new day?,int|0",
			"`#Negative numbers also possible,note",
			"Fourth Mount - Settings,title",
			"mountid4"=>"`\$ID of mount 4,int|0",
			"mountweapon4"=>"`\$Name of mount 4's custom weapon,|",
			"boolweapon4"=>"`\$Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor4"=>"`\$Name of mount 4's custom armor,|",
			"boolarmor4"=>"`\$Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle4"=>"`\$Custom Title for owners of mount 4,|",
			"booltitle4"=>"`\$Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm4"=>"`\$Mount 4's charm bonus upon new day?,int|0",
			"mountgold4"=>"`\$Mount 4's gold bonus upon new day?,int|0",
			"mountgem4"=>"`\$Mount 4's gem bonus upon new day?,int|0",
			"mountfavor4"=>"`\$Mount 4's favor bonus upon new day?,int|0",
			"mounttorment4"=>"`\$Mount 4's torment bonus upon new day?,int|0",
			"mountpvp4"=>"`\$Mount 4's player fights bonus upon new day?,int|0",
			"mounthitpoints4"=>"`\$Mount 4's temporary hitpoints bonus upon new day?,int|0",
			"`\$Negative numbers also possible,note",
			"Fifth Mount - Settings,title",
			"mountid5"=>"`%ID of mount 5,int|0",
			"mountweapon5"=>"`%Name of mount 5's custom weapon,|",
			"boolweapon5"=>"`%Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor5"=>"`%Name of mount 5's custom armor,|",
			"boolarmor5"=>"`%Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle5"=>"`%Custom Title for owners of mount 5,|",
			"booltitle5"=>"`%Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm5"=>"`%Mount 5's charm bonus upon new day?,int|0",
			"mountgold5"=>"`%Mount 5's gold bonus upon new day?,int|0",
			"mountgem5"=>"`%Mount 5's gem bonus upon new day?,int|0",
			"mountfavor5"=>"`%Mount 5's favor bonus upon new day?,int|0",
			"mounttorment5"=>"`%Mount 5's torment bonus upon new day?,int|0",
			"mountpvp5"=>"`%Mount 5's player fights bonus upon new day?,int|0",
			"mounthitpoints5"=>"`%Mount 5's temporary hitpoints bonus upon new day?,int|0",
			"`%Negative numbers also possible,note",
			"Sixth Mount - Settings,title",
			"mountid6"=>"`^ID of mount 6,int|0",
			"mountweapon6"=>"`^Name of mount 6's custom weapon,|",
			"boolweapon6"=>"`^Replace or prefixate or suffixate existing weapon?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mountarmor6"=>"`^Name of mount 5's custom armor,|",
			"boolarmor6"=>"`^Replace or prefixate or suffixate existing armor?,enum,0,Replace,1,Add as prefix,2,Add as suffix|0",
			"mounttitle6"=>"`^Custom Title for owners of mount 6,|",
			"booltitle6"=>"`^Prepend or replace existing title?,enum,0,Prepend,1,Replace title|0",
			"mountcharm6"=>"`^Mount 6's charm bonus upon new day?,int|0",
			"mountgold6"=>"`^Mount 6's gold bonus upon new day?,int|0",
			"mountgem6"=>"`^Mount 6's gem bonus upon new day?,int|0",
			"mountfavor6"=>"`^Mount 6's favor bonus upon new day?,int|0",
			"mounttorment6"=>"`^Mount 6's torment bonus upon new day?,int|0",
			"mountpvp6"=>"`^Mount 6's player fights bonus upon new day?,int|0",
			"mounthitpoints6"=>"`^Mount 6's temporary hitpoints bonus upon new day?,int|0",
			"`^Negative numbers also possible,note",
		),
   	);
	return $info;
}

function exmount_install(){
	module_addhook("pre-newday");
	module_addhook("newday");
	module_addhook("creatureencounter");
	module_addhook("battle-victory");
	module_addhook("boughtmount");
	module_addhook("soldmount");
	return true;
}

function exmount_uninstall(){
	return true;
}
function exmount_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "pre-newday":
			require_once("lib/names.php");
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid1')) {
				if (legacy_get_module_setting('mountweapon1') != '' && legacy_get_module_setting('boolweapon1') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon1'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor1') != '' && legacy_get_module_setting('boolarmor1') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor1'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle1') != '' && ereg(legacy_get_module_setting('mounttitle1'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle1') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle1'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle1') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid2')) {
				if (legacy_get_module_setting('mountweapon2') != '' && legacy_get_module_setting('boolweapon2') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon2'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor2') != '' && legacy_get_module_setting('boolarmor2') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor2'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle2') != '' && ereg(legacy_get_module_setting('mounttitle2'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle2') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle2'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle2') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid3')) {
				if (legacy_get_module_setting('mountweapon3') != '' && legacy_get_module_setting('boolweapon3') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon3'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor3') != '' && legacy_get_module_setting('boolarmor3') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor3'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle3') != '' && ereg(legacy_get_module_setting('mounttitle3'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle3') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle3'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle3') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid4')) {
				if (legacy_get_module_setting('mountweapon4') != '' && legacy_get_module_setting('boolweapon4') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon4'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor4') != '' && legacy_get_module_setting('boolarmor4') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor4'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle4') != '' && ereg(legacy_get_module_setting('mounttitle4'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle4') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle4'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle4') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid5')) {
				if (legacy_get_module_setting('mountweapon5') != '' && legacy_get_module_setting('boolweapon5') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon5'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor5') != '' && legacy_get_module_setting('boolarmor5') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor5'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle5') != '' && ereg(legacy_get_module_setting('mounttitle5'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle5') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle5'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle5') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid6')) {
				if (legacy_get_module_setting('mountweapon6') != '' && legacy_get_module_setting('boolweapon6') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon6'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor6') != '' && legacy_get_module_setting('boolarmor6') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor6'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle6') != '' && ereg(legacy_get_module_setting('mounttitle6'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle6') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle6'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle6') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			break;
		case "newday":
			require_once("lib/names.php");
			if ($session['user']['hashorse'] == legacy_get_module_setting('mountid1')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon1') != '' && !ereg(legacy_get_module_setting('mountweapon1'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon1') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon1');
					} elseif (legacy_get_module_setting('boolweapon1') == 1) {
						$oldweapon1 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon1') .$oldweapon1;
					} else {
						$oldweapon1 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon1 .legacy_get_module_setting('mountweapon1');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor1') != '' && !ereg(legacy_get_module_setting('mountarmor1'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor1') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor1');
					} elseif (legacy_get_module_setting('boolarmor1') == 1) {
						$oldarmor1 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor1') .$oldarmor1;
					} else {
						$oldarmor1 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor1 .legacy_get_module_setting('mountarmor1');
					}
				}
}else{}
                		if (legacy_get_module_setting('mounttitle1') != '') {
					$mounttitle1 = legacy_get_module_setting('mounttitle1');
					if (legacy_get_module_setting('booltitle1') == 0) {
						if (!ereg($mounttitle1,$session['user']['title'])) {
							$newtitle = $mounttitle1 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle1) {
							$newtitle = $mounttitle1;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm1 = legacy_get_module_setting('mountcharm1');
					} else {
						$charm1 = e_rand(0,legacy_get_module_setting('mountcharm1'));
					}
					if ($charm1 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm1 charm from mount upon newday.");
					} elseif ($charm1 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm1 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm1);
				}
				if (legacy_get_module_setting('mountgold1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold1 = legacy_get_module_setting('mountgold1');
					} else {
						$gold1 = e_rand(0,legacy_get_module_setting('mountgold1'));
					}
					if ($gold1 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold1 Gold %s`!! You briefly wonder where they came from...`n",($gold1 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold1 gold from mount upon newday.");
					} elseif ($gold1 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold1) <= 0) {
							 $gold1 = -($session['user']['gold']);
						}
						$gold1pos = -($gold1);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold1pos gold %s `1have gone missing.`n",($gold1 > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold1 gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold1);
				}
				if (legacy_get_module_setting('mountgem1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem1 = legacy_get_module_setting('mountgem1');
					} else {
						$gem1 = e_rand(0,legacy_get_module_setting('mountgem1'));
					}
					if ($gem1 > 0) {
						if ($gem1 > 1) {
							$gem1pl = "gems";
						} else {
							$gem1pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem1 $gem1pl `&hidden on its body!`n");
						debuglog("received $gem1 gem from mount upon newday.");
					} elseif ($gem1 < 0 && $session['user']['gems'] > 0) {
						if ($gem1 < -1) {
							$gem1pl = "gems";
						} else {
							$gem1pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem1) <= 0) {
							 $gem1 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem1 $gem1pl`7.`n");
						debuglog("lost $gem1 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem1);
				}
				if (legacy_get_module_setting('mountfavor1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor1 = legacy_get_module_setting('mountfavor1');
					} else {
						$favor1 = e_rand(0,legacy_get_module_setting('mountfavor1'));
					}
					if ($favor1 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor1 favor from mount upon newday.");
					} elseif ($favor1 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor1 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor1);
				}
				if (legacy_get_module_setting('mountpvp1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp1 = legacy_get_module_setting('mountpvp1');
					} else {
						$pvp1 = e_rand(0,legacy_get_module_setting('mountpvp1'));
					}
					if ($pvp1 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp1 extra player fights from mount upon newday.");
					} elseif ($pvp1 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp1 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp1);
				}
				if (legacy_get_module_setting('mounthitpoints1') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp1 = legacy_get_module_setting('mounthitpoints1');
					} else {
						$hp1 = e_rand(0,legacy_get_module_setting('mounthitpoints1'));
					}
					if ($hp1 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp1 temporary hitpoints from mount upon newday.");
					} elseif ($hp1 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp1 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp1);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment1') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment1 = legacy_get_module_setting('mounttorment1');
					} else {
						$torment1 = e_rand(0,legacy_get_module_setting('mounttorment1'));
					}
					if ($torment1 > 0) {
						debuglog("received $torment1 torments from mount upon newday.");
					} elseif ($torment1 < 0) {
						debuglog("lost $torment1 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment1);
				}
			} elseif ($session['user']['hashorse'] == legacy_get_module_setting('mountid2')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon2') != '' && !ereg(legacy_get_module_setting('mountweapon2'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon2') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon2');
					} elseif (legacy_get_module_setting('boolweapon2') == 1) {
						$oldweapon2 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon2') .$oldweapon2;
					} else {
						$oldweapon2 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon2 .legacy_get_module_setting('mountweapon2');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor2') != '' && !ereg(legacy_get_module_setting('mountarmor2'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor2') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor2');
					} elseif (legacy_get_module_setting('boolarmor2') == 1) {
						$oldarmor2 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor2') .$oldarmor2;
					} else {
						$oldarmor2 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor2 .legacy_get_module_setting('mountarmor2');
					}
				}
}else{}
				if (legacy_get_module_setting('mounttitle2') != '') {
					$mounttitle2 = legacy_get_module_setting('mounttitle2');
					if (legacy_get_module_setting('booltitle2') == 0) {
						if (!ereg($mounttitle2,$session['user']['title'])) {
							$newtitle = $mounttitle2 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle2) {
							$newtitle = $mounttitle2;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm2 = legacy_get_module_setting('mountcharm2');
					} else {
						$charm2 = e_rand(0,legacy_get_module_setting('mountcharm2'));
					}
					if ($charm2 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm2 charm from mount upon newday.");
					} elseif ($charm2 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm2 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm2);
				}
				if (legacy_get_module_setting('mountgold2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold2 = legacy_get_module_setting('mountgold2');
					} else {
						$gold2 = e_rand(0,legacy_get_module_setting('mountgold2'));
					}
					if ($gold2 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold2 Gold %s`!! You briefly wonder where they came from...`n",($gold2 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold2 gold from mount upon newday.");
					} elseif ($gold2 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold2) <= 0) {
							$gold2 = -($session['user']['gold']);
						}
						$gold2pos = -($gold2);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold2pos gold %s `1have gone missing.`n",($gold2 > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold2pos gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold2);
				}
				if (legacy_get_module_setting('mountgem2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem2 = legacy_get_module_setting('mountgem2');
					} else {
						$gem2 = e_rand(0,legacy_get_module_setting('mountgem2'));
					}
					if ($gem2 > 0) {
						if ($gem2 > 1) {
							$gem2pl = "gems";
						} else {
							$gem2pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem2 $gem2pl `&hidden on its body!`n");
						debuglog("received $gem2 gem from mount upon newday.");
					} elseif ($gem2 < 0 && $session['user']['gems'] > 0) {
						if ($gem2 < -1) {
							$gem2pl = "gems";
						} else {
							$gem2pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem2) <= 0) {
							 $gem2 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem2 $gem2pl`7.`n");
						debuglog("lost $gem2 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem2);
				}
				if (legacy_get_module_setting('mountfavor2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor2 = legacy_get_module_setting('mountfavor2');
					} else {
						$favor2 = e_rand(0,legacy_get_module_setting('mountfavor2'));
					}
					if ($favor2 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor2 favor from mount upon newday.");
					} elseif ($favor2 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor2 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor2);
				}
				if (legacy_get_module_setting('mountpvp2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp2 = legacy_get_module_setting('mountpvp2');
					} else {
						$pvp2 = e_rand(0,legacy_get_module_setting('mountpvp2'));
					}
					if ($pvp2 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp2 extra player fights from mount upon newday.");
					} elseif ($pvp2 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp2 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp2);
				}
				if (legacy_get_module_setting('mounthitpoints2') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp2 = legacy_get_module_setting('mounthitpoints2');
					} else {
						$hp2 = e_rand(0,legacy_get_module_setting('mounthitpoints2'));
					}
					if ($hp2 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp2 temporary hitpoints from mount upon newday.");
					} elseif ($hp2 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp2 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp2);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment2') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment2 = legacy_get_module_setting('mounttorment2');
					} else {
						$torment2 = e_rand(0,legacy_get_module_setting('mounttorment2'));
					}
					if ($torment2 > 0) {
						debuglog("received $torment2 torments from mount upon newday.");
					} elseif ($torment2 < 0) {
						debuglog("lost $torment2 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment2);
				}
			} elseif ($session['user']['hashorse'] == legacy_get_module_setting('mountid3')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon3') != '' && !ereg(legacy_get_module_setting('mountweapon3'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon3') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon3');
					} elseif (legacy_get_module_setting('boolweapon3') == 1) {
						$oldweapon3 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon3') .$oldweapon3;
					} else {
						$oldweapon3 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon3 .legacy_get_module_setting('mountweapon3');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor3') != '' && !ereg(legacy_get_module_setting('mountarmor3'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor3') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor3');
					} elseif (legacy_get_module_setting('boolarmor3') == 1) {
						$oldarmor3 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor3') .$oldarmor3;
					} else {
						$oldarmor3 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor3 .legacy_get_module_setting('mountarmor3');
					}
				}
}else{}
				if (legacy_get_module_setting('mounttitle3') != '') {
					$mounttitle3 = legacy_get_module_setting('mounttitle3');
					if (legacy_get_module_setting('booltitle3') == 0) {
						if (!ereg($mounttitle3,$session['user']['title'])) {
							$newtitle = $mounttitle3 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle3) {
							$newtitle = $mounttitle3;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm3 = legacy_get_module_setting('mountcharm3');
					} else {
						$charm3 = e_rand(0,legacy_get_module_setting('mountcharm3'));
					}
					if ($charm3 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm3 charm from mount upon newday.");
					} elseif ($charm3 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm3 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm3);
				}
				if (legacy_get_module_setting('mountgold3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold3 = legacy_get_module_setting('mountgold3');
					} else {
						$gold3 = e_rand(0,legacy_get_module_setting('mountgold3'));
					}
					if ($gold3 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold3 Gold %s`!! You briefly wonder where they came from...`n",($gold3 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold3 gold from mount upon newday.");
					} elseif ($gold3 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold3) <= 0) {
							 $gold3 = -($session['user']['gold']);
						}
						$gold3pos = -($gold3);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold3pos gold %s `1have gone missing.`n",($gold3pos > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold3pos gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold3);
				}
				if (legacy_get_module_setting('mountgem3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem3 = legacy_get_module_setting('mountgem3');
					} else {
						$gem3 = e_rand(0,legacy_get_module_setting('mountgem3'));
					}
					if ($gem3 > 0) {
						if ($gem3 > 1) {
							$gem3pl = "gems";
						} else {
							$gem3pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem3 $gem3pl `&hidden on its body!`n");
						debuglog("received $gem3 gem from mount upon newday.");
					} elseif ($gem3 < 0 && $session['user']['gems'] > 0) {
						if ($gem3 < -1) {
							$gem3pl = "gems";
						} else {
							$gem3pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem3) <= 0) {
							 $gem3 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem3 $gem3pl`7.`n");
						debuglog("lost $gem3 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem3);
				}
				if (legacy_get_module_setting('mountfavor3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor3 = legacy_get_module_setting('mountfavor3');
					} else {
						$favor3 = e_rand(0,legacy_get_module_setting('mountfavor3'));
					}
					if ($favor3 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor3 favor from mount upon newday.");
					} elseif ($favor3 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor3 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor3);
				}
				if (legacy_get_module_setting('mountpvp3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp3 = legacy_get_module_setting('mountpvp3');
					} else {
						$pvp3 = e_rand(0,legacy_get_module_setting('mountpvp3'));
					}
					if ($pvp3 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp3 extra player fights from mount upon newday.");
					} elseif ($pvp3 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp3 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp3);
				}
				if (legacy_get_module_setting('mounthitpoints3') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp3 = legacy_get_module_setting('mounthitpoints3');
					} else {
						$hp3 = e_rand(0,legacy_get_module_setting('mounthitpoints3'));
					}
					if ($hp3 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp3 temporary hitpoints from mount upon newday.");
					} elseif ($hp3 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp3 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp3);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment3') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment3 = legacy_get_module_setting('mounttorment3');
					} else {
						$torment3 = e_rand(0,legacy_get_module_setting('mounttorment3'));
					}
					if ($torment3 > 0) {
						debuglog("received $torment3 torments from mount upon newday.");
					} elseif ($torment3 < 0) {
						debuglog("lost $torment3 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment3);
				}
			} elseif ($session['user']['hashorse'] == legacy_get_module_setting('mountid4')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon4') != '' && !ereg(legacy_get_module_setting('mountweapon4'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon4') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon4');
					} elseif (legacy_get_module_setting('boolweapon4') == 1) {
						$oldweapon4 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon4') .$oldweapon4;
					} else {
						$oldweapon4 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon4 .legacy_get_module_setting('mountweapon4');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor4') != '' && !ereg(legacy_get_module_setting('mountarmor4'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor4') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor4');
					} elseif (legacy_get_module_setting('boolarmor4') == 1) {
						$oldarmor4 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor4') .$oldarmor4;
					} else {
						$oldarmor4 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor4 .legacy_get_module_setting('mountarmor4');
					}
				}
}else{}
				if (legacy_get_module_setting('mounttitle4') != '') {
					$mounttitle4 = legacy_get_module_setting('mounttitle4');
					if (legacy_get_module_setting('booltitle4') == 0) {
						if (!ereg($mounttitle4,$session['user']['title'])) {
							$newtitle = $mounttitle4 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle4) {
							$newtitle = $mounttitle4;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm4 = legacy_get_module_setting('mountcharm4');
					} else {
						$charm4 = e_rand(0,legacy_get_module_setting('mountcharm4'));
					}
					if ($charm4 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm4 charm from mount upon newday.");
					} elseif ($charm4 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm4 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm4);
				}
				if (legacy_get_module_setting('mountgold4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold4 = legacy_get_module_setting('mountgold4');
					} else {
						$gold4 = e_rand(0,legacy_get_module_setting('mountgold4'));
					}
					if ($gold4 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold4 Gold %s`!! You briefly wonder where they came from...`n",($gold4 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold4 gold from mount upon newday.");
					} elseif ($gold4 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold4) <= 0) {
							 $gold4 = -($session['user']['gold']);
						}
						$gold4pos = -($gold4);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold4pos gold %s `1have gone missing.`n",($gold4pos > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold4pos gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold4);
				}
				if (legacy_get_module_setting('mountgem4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem4 = legacy_get_module_setting('mountgem4');
					} else {
						$gem4 = e_rand(0,legacy_get_module_setting('mountgem4'));
					}
					if ($gem4 > 0) {
						if ($gem4 > 1) {
							$gem4pl = "gems";
						} else {
							$gem4pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem4 $gem4pl `&hidden on its body!`n");
						debuglog("received $gem4 gem from mount upon newday.");
					} elseif ($gem4 < 0 && $session['user']['gems'] > 0) {
						if ($gem4 < -1) {
							$gem4pl = "gems";
						} else {
							$gem4pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem4) <= 0) {
							 $gem4 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem4 $gem4pl`7.`n");
						debuglog("lost $gem4 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem4);
				}
				if (legacy_get_module_setting('mountfavor4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor4 = legacy_get_module_setting('mountfavor4');
					} else {
						$favor4 = e_rand(0,legacy_get_module_setting('mountfavor4'));
					}
					if ($favor4 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor4 favor from mount upon newday.");
					} elseif ($favor4 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor4 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor4);
				}
				if (legacy_get_module_setting('mountpvp4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp4 = legacy_get_module_setting('mountpvp4');
					} else {
						$pvp4 = e_rand(0,legacy_get_module_setting('mountpvp4'));
					}
					if ($pvp4 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp4 extra player fights from mount upon newday.");
					} elseif ($pvp4 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp4 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp4);
				}
				if (legacy_get_module_setting('mounthitpoints4') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp4 = legacy_get_module_setting('mounthitpoints4');
					} else {
						$hp4 = e_rand(0,legacy_get_module_setting('mounthitpoints4'));
					}
					if ($hp4 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp4 temporary hitpoints from mount upon newday.");
					} elseif ($hp4 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp4 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp4);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment4') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment4 = legacy_get_module_setting('mounttorment4');
					} else {
						$torment4 = e_rand(0,legacy_get_module_setting('mounttorment4'));
					}
					if ($torment4 > 0) {
						debuglog("received $torment4 torments from mount upon newday.");
					} elseif ($torment4 < 0) {
						debuglog("lost $torment4 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment4);
				}

			} elseif ($session['user']['hashorse'] == legacy_get_module_setting('mountid5')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon5') != '' && !ereg(legacy_get_module_setting('mountweapon5'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon5') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon5');
					} elseif (legacy_get_module_setting('boolweapon5') == 1) {
						$oldweapon5 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon5') .$oldweapon5;
					} else {
						$oldweapon5 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon5 .legacy_get_module_setting('mountweapon5');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor5') != '' && !ereg(legacy_get_module_setting('mountarmor5'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor5') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor5');
					} elseif (legacy_get_module_setting('boolarmor5') == 1) {
						$oldarmor5 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor5') .$oldarmor5;
					} else {
						$oldarmor5 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor5 .legacy_get_module_setting('mountarmor5');
					}
				}
}else{}
				if (legacy_get_module_setting('mounttitle5') != '') {
					$mounttitle5 = legacy_get_module_setting('mounttitle5');
					if (legacy_get_module_setting('booltitle5') == 0) {
						if (!ereg($mounttitle5,$session['user']['title'])) {
							$newtitle = $mounttitle5 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle5) {
							$newtitle = $mounttitle5;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm5 = legacy_get_module_setting('mountcharm5');
					} else {
						$charm5 = e_rand(0,legacy_get_module_setting('mountcharm5'));
					}
					if ($charm5 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm5 charm from mount upon newday.");
					} elseif ($charm5 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm5 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm5);
				}
				if (legacy_get_module_setting('mountgold5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold5 = legacy_get_module_setting('mountgold5');
					} else {
						$gold5 = e_rand(0,legacy_get_module_setting('mountgold5'));
					}
					if ($gold5 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold5 Gold %s`!! You briefly wonder where they came from...`n",($gold5 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold5 gold from mount upon newday.");
					} elseif ($gold5 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold5) <= 0) {
							 $gold5 = -($session['user']['gold']);
						}
						$gold5pos = -($gold5);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold5pos gold %s `1have gone missing.`n",($gold5pos > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold5pos gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold5);
				}
				if (legacy_get_module_setting('mountgem5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem5 = legacy_get_module_setting('mountgem5');
					} else {
						$gem5 = e_rand(0,legacy_get_module_setting('mountgem5'));
					}
					if ($gem5 > 0) {
						if ($gem5 > 1) {
							$gem5pl = "gems";
						} else {
							$gem5pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem5 $gem5pl `&hidden on its body!`n");
						debuglog("received $gem5 gem from mount upon newday.");
					} elseif ($gem5 < 0 && $session['user']['gems'] > 0) {
						if ($gem5 < -1) {
							$gem5pl = "gems";
						} else {
							$gem5pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem5) <= 0) {
							 $gem5 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem5 $gem5pl`7.`n");
						debuglog("lost $gem5 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem5);
				}
				if (legacy_get_module_setting('mountfavor5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor5 = legacy_get_module_setting('mountfavor5');
					} else {
						$favor5 = e_rand(0,legacy_get_module_setting('mountfavor5'));
					}
					if ($favor5 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor5 favor from mount upon newday.");
					} elseif ($favor5 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor5 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor5);
				}
				if (legacy_get_module_setting('mountpvp5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp5 = legacy_get_module_setting('mountpvp5');
					} else {
						$pvp5 = e_rand(0,legacy_get_module_setting('mountpvp5'));
					}
					if ($pvp5 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp5 extra player fights from mount upon newday.");
					} elseif ($pvp5 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp5 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp5);
				}
				if (legacy_get_module_setting('mounthitpoints5') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp5 = legacy_get_module_setting('mounthitpoints5');
					} else {
						$hp5 = e_rand(0,legacy_get_module_setting('mounthitpoints5'));
					}
					if ($hp5 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp5 temporary hitpoints from mount upon newday.");
					} elseif ($hp5 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp5 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp5);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment5') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment5 = legacy_get_module_setting('mounttorment5');
					} else {
						$torment5 = e_rand(0,legacy_get_module_setting('mounttorment5'));
					}
					if ($torment5 > 0) {
						debuglog("received $torment5 torments from mount upon newday.");
					} elseif ($torment5 < 0) {
						debuglog("lost $torment5 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment5);
				}

			} elseif ($session['user']['hashorse'] == legacy_get_module_setting('mountid6')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
if ($session['user']['weapon'] != legacy_get_module_setting ("weap","penguin")){
				if (legacy_get_module_setting('mountweapon6') != '' && !ereg(legacy_get_module_setting('mountweapon6'),$session['user']['weapon'])) {
					if (legacy_get_module_setting('boolweapon6') == 0) {
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon6');
					} elseif (legacy_get_module_setting('boolweapon6') == 1) {
						$oldweapon6 = $session['user']['weapon'];
						$session['user']['weapon'] = legacy_get_module_setting('mountweapon6') .$oldweapon6;
					} else {
						$oldweapon6 = $session['user']['weapon'];
						$session['user']['weapon'] = $oldweapon6 .legacy_get_module_setting('mountweapon6');
					}
				}
}else{}
if ($session['user']['armor'] != legacy_get_module_setting ("armr","penguin")){
				if (legacy_get_module_setting('mountarmor6') != '' && !ereg(legacy_get_module_setting('mountarmor6'),$session['user']['armor'])) {
					if (legacy_get_module_setting('boolarmor6') == 0) {
						$session['user']['armor'] = legacy_get_module_setting('mountarmor6');
					} elseif (legacy_get_module_setting('boolarmor6') == 1) {
						$oldarmor6 = $session['user']['armor'];
						$session['user']['armor'] = legacy_get_module_setting('mountarmor6') .$oldarmor6;
					} else {
						$oldarmor6 = $session['user']['armor'];
						$session['user']['armor'] = $oldarmor6 .legacy_get_module_setting('mountarmor6');
					}
				}
}else{}
				if (legacy_get_module_setting('mounttitle6') != '') {
					$mounttitle6 = legacy_get_module_setting('mounttitle6');
					if (legacy_get_module_setting('booltitle6') == 0) {
						if (!ereg($mounttitle6,$session['user']['title'])) {
							$newtitle = $mounttitle6 .$session['user']['title'];
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}else {
						if ($session['user']['title'] != $mounttitle6) {
							$newtitle = $mounttitle6;
							$newname = change_player_title($newtitle);
							$session['user']['title'] = $newtitle;
							$session['user']['name'] = $newname;
							output("`n`^Upon spending the night with $lcmountname`^, you wake up to the realisation that you are now known as `0%s`^!`n",$session['user']['name']);
						}
					}
				}
				if (legacy_get_module_setting('mountcharm6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$charm6 = legacy_get_module_setting('mountcharm6');
					} else {
						$charm6 = e_rand(0,legacy_get_module_setting('mountcharm6'));
					}
					if ($charm6 > 0) {
						output("`n`#Spending the night under the stars with $lcmountname`# has been a positive bonding experience, and therefore, you feel `&better`# about yourself!`n");
						debuglog("received $charm6 charm from mount upon newday.");
					} elseif ($charm6 < 0) {
						output("`n`3Spending all night trying to quieten $lcmountname`3, you wake up to find yourself with bags under your eyes. You feel `)uglier`3!`n");
						debuglog("lost $charm6 charm from mount upon newday.");
					}
					$session['user']['charm'] = legacy_num($session['user']['charm']) + legacy_num( $charm6);
				}
				if (legacy_get_module_setting('mountgold6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gold6 = legacy_get_module_setting('mountgold6');
					} else {
						$gold6 = e_rand(0,legacy_get_module_setting('mountgold6'));
					}
					if ($gold6 > 0) {
						output("`n`!Upon waking up to the gentle nudging of $lcmountname`!, you find deposited on your lap `^$gold6 Gold %s`!! You briefly wonder where they came from...`n",($gold6 > 1 ? 'pieces' : 'piece'));
						debuglog("received $gold6 gold from mount upon newday.");
					} elseif ($gold6 < 0 && $session['user']['gold'] > 0) {
						if (legacy_num($session['user']['gold']) - legacy_num($gold6) <= 0) {
							 $gold6 = -($session['user']['gold']);
						}
						$gold6pos = -($gold6);
						output("`n`1Upon waking up from a fitful sleep, you notice your wallet has been opened, and coins scattered everywhere. Upon further inspection, you find $lcmountname`1 surreptitiously feasting on your coins. You immediately rein $lcmountname`1 in, but not before finding that `^$gold6pos gold %s `1have gone missing.`n",($gold6pos > 1 ? 'coins' : 'coin'));
						debuglog("lost $gold6pos gold from mount upon newday.");
					}
					$session['user']['gold'] = legacy_num($session['user']['gold']) + legacy_num( $gold6);
				}
				if (legacy_get_module_setting('mountgem6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$gem6 = legacy_get_module_setting('mountgem6');
					} else {
						$gem6 = e_rand(0,legacy_get_module_setting('mountgem6'));
					}
					if ($gem6 > 0) {
						if ($gem6 > 1) {
							$gem6pl = "gems";
						} else {
							$gem6pl = "gem";
						}
						output("`n`&Bathed in the rays of dawn, $lcmountname`& `%sp`&a`%rkl`&e`%s `&brilliantly. Upon further examination of the critter, you discover `%$gem6 $gem6pl `&hidden on its body!`n");
						debuglog("received $gem6 gem from mount upon newday.");
					} elseif ($gem6 < 0 && $session['user']['gems'] > 0) {
						if ($gem6 < -1) {
							$gem6pl = "gems";
						} else {
							$gem6pl = "gem";
						}
						if (legacy_num($session['user']['gems']) - legacy_num($gem6) <= 0) {
							 $gem6 = -($session['user']['gem']);
						}
						output("`n`7Waking up to crunching noises, you notice $lcmountname`7 busily chewing on what looks distinctly like the remains of your gems. Worried, you quickly check your pouch, and notice that you are missing `%$gem6 $gem6pl`7.`n");
						debuglog("lost $gem6 gem from mount upon newday.");
					}
					$session['user']['gems'] = legacy_num($session['user']['gems']) + legacy_num( $gem6);
				}
				if (legacy_get_module_setting('mountfavor6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$favor6 = legacy_get_module_setting('mountfavor6');
					} else {
						$favor6 = e_rand(0,legacy_get_module_setting('mountfavor6'));
					}
					if ($favor6 > 0) {
						output("`n`\$You wake up feeling oddly reassured, knowing that $lcmountname`\$ has put you in better standing in the eyes of Ramius.`n");
					debuglog("received $favor6 favor from mount upon newday.");
					} elseif ($favor6 < 0) {
						output("`n`4Waking up with a horrible sense of foreboding, you find yourself less favourable with `\$Ramius`4.");
					debuglog("lost $favor6 favor from mount upon newday.");
					}
					$session['user']['deathpower'] = legacy_num($session['user']['deathpower']) + legacy_num( $favor6);
				}
				if (legacy_get_module_setting('mountpvp6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$pvp6 = legacy_get_module_setting('mountpvp6');
					} else {
						$pvp6 = e_rand(0,legacy_get_module_setting('mountpvp6'));
					}
					if ($pvp6 > 0) {
						output("`n`^Waking up to the primal growls of $lcmountname`^, you feel yourself itching to pick fights with other adventurers today.`n");
					debuglog("received $pvp6 extra player fights from mount upon newday.");
					} elseif ($pvp6 < 0) {
						output("`n`6Bathed in the serenity of $lcmountname`6, you feel peace-loving, and is therefore less inclined to show agression towards fellow adventurers.`n");
					debuglog("lost $pvp6 player fights from mount upon newday.");
					}
					$session['user']['playerfights'] = legacy_num($session['user']['playerfights']) + legacy_num( $pvp6);
				}
				if (legacy_get_module_setting('mounthitpoints6') != 0) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$hp6 = legacy_get_module_setting('mounthitpoints6');
					} else {
						$hp6 = e_rand(0,legacy_get_module_setting('mounthitpoints6'));
					}
					if ($hp6 > 0) {
						output("`n`@Curled up all night in the embrace of $lcmountname`@, you slept exceptionally soundly, and find yourself stronger today!`n");
					debuglog("received $hp6 temporary hitpoints from mount upon newday.");
					} elseif ($hp6 < 0) {
						output("`n`2Waking up with a terrible headache, you can't help but think that you caught something from $lcmountname`2. You start the day at a below-par state of well-being.`n");
					debuglog("lost $hp6 temporary hitpoints from mount upon newday.");
					}
					$session['user']['hitpoints'] = legacy_num($session['user']['hitpoints']) + legacy_num( $hp6);
					if ($session['user']['hitpoints'] < 1) {
						$session['user']['hitpoints'] = 1;
					}
				}
				if (legacy_get_module_setting('mounttorment6') != 0 && $session['user']['spirits'] > -6) {
					if (legacy_get_module_setting('boolrand') == 0) {
						$torment6 = legacy_get_module_setting('mounttorment6');
					} else {
						$torment6 = e_rand(0,legacy_get_module_setting('mounttorment6'));
					}
					if ($torment6 > 0) {
						debuglog("received $torment6 torments from mount upon newday.");
					} elseif ($torment6 < 0) {
						debuglog("lost $torment6 torments from mount upon newday.");
					}
					$session['user']['gravefights'] = legacy_num($session['user']['gravefights']) + legacy_num( $torment6);
				}
			}
			break;

		case "creatureencounter":
			if (has_buff('mount')) {
				if ($session['user']['hashorse'] == legacy_get_module_setting('goldmount')) {
				$args['creaturegold'] = round(legacy_num($args['creaturegold']) * legacy_num(legacy_get_module_setting('gold')),0);
				}
				if ($session['user']['hashorse'] == legacy_get_module_setting('expmount')) {
		            $args['creatureexp'] = round(legacy_num($args['creatureexp']) * legacy_num(legacy_get_module_setting('exp')),0);
				}
			}
			break;
	
		case "battle-victory":
			if (has_buff('mount')) {
				require_once("lib/mountname.php");
				list($mountname, $lcmountname) = getmountname();
				if ($session['user']['hashorse'] == legacy_get_module_setting('drunkmount') && is_module_active('drinks')) {
					$newdrunk = legacy_num(legacy_get_module_pref('drunkeness','drinks')) + legacy_num(legacy_get_module_setting('drunk'));
					if ($newdrunk > 100) {
						$newdrunk = 100;
					}
					legacy_set_module_pref('drunkeness',$newdrunk,'drinks');
				}
				if ($session['user']['hashorse'] == legacy_get_module_setting('gemdropmount')) {
					if ($args['type'] = 'forest' && $session['user']['level'] < 15 && e_rand(1,100) <= legacy_get_module_setting('gemdropchance')) {
						output("`i`#$mountname`# finds a `%GEM`#!`i`n`0");
						$session['user']['gems']++;
						debuglog("found a gem when slaying a monster due to mount.");
					}
				}
				if  ($session['user']['hashorse'] == legacy_get_module_setting('golddropmount')) {
					if ($args['type'] = 'forest' && $session['user']['level'] < 15 && e_rand(1,100) <= legacy_get_module_setting('golddropchance')) {
						if (legacy_get_module_setting('boolrand') == 0) {
							$golddrop = legacy_num(legacy_get_module_setting('golddrop')) * legacy_num($session['user']['level']);
						} else {
							$golddrop = e_rand(1,legacy_get_module_setting('golddrop')) * legacy_num($session['user']['level']);
						}
						output("`i`#$mountname`# finds a bag of `^$golddrop Gold`#!`i`n`0");
						$session['user']['gold']= legacy_num($session['user']['gold']) + legacy_num($golddrop);
						debuglog("found $golddrop gold when slaying a monster due to mount.");
					}
				}
			}
			break;
		
		case "soldmount":
			require_once("lib/names.php");
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid1')) {
				if (legacy_get_module_setting('mountweapon1') != '' && legacy_get_module_setting('boolweapon1') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon1'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor1') != '' && legacy_get_module_setting('boolarmor1') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor1'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle1') != '' && ereg(legacy_get_module_setting('mounttitle1'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle1') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle1'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle1') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid2')) {
				if (legacy_get_module_setting('mountweapon2') != '' && legacy_get_module_setting('boolweapon2') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon2'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor2') != '' && legacy_get_module_setting('boolarmor2') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor2'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle2') != '' && ereg(legacy_get_module_setting('mounttitle2'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle2') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle2'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle2') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid3')) {
				if (legacy_get_module_setting('mountweapon3') != '' && legacy_get_module_setting('boolweapon3') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon3'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor3') != '' && legacy_get_module_setting('boolarmor3') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor3'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle3') != '' && ereg(legacy_get_module_setting('mounttitle3'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle3') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle3'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle3') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid4')) {
				if (legacy_get_module_setting('mountweapon4') != '' && legacy_get_module_setting('boolweapon4') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon4'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor4') != '' && legacy_get_module_setting('boolarmor4') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor4'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle4') != '' && ereg(legacy_get_module_setting('mounttitle4'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle4') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle4'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle4') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid5')) {
				if (legacy_get_module_setting('mountweapon5') != '' && legacy_get_module_setting('boolweapon5') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon5'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor5') != '' && legacy_get_module_setting('boolarmor5') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor5'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle5') != '' && ereg(legacy_get_module_setting('mounttitle5'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle5') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle5'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle5') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid6')) {
				if (legacy_get_module_setting('mountweapon6') != '' && legacy_get_module_setting('boolweapon6') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon6'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor6') != '' && legacy_get_module_setting('boolarmor6') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor6'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle6') != '' && ereg(legacy_get_module_setting('mounttitle6'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle6') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle6'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle6') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			break;
		
		case "boughtmount":
			require_once("lib/names.php");
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid1')) {
				if (legacy_get_module_setting('mountweapon1') != '' && legacy_get_module_setting('boolweapon1') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon1'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor1') != '' && legacy_get_module_setting('boolarmor1') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor1'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle1') != '' && ereg(legacy_get_module_setting('mounttitle1'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle1') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle1'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle1') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid2')) {
				if (legacy_get_module_setting('mountweapon2') != '' && legacy_get_module_setting('boolweapon2') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon2'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor2') != '' && legacy_get_module_setting('boolarmor2') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor2'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle2') != '' && ereg(legacy_get_module_setting('mounttitle2'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle2') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle2'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle2') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid3')) {
				if (legacy_get_module_setting('mountweapon3') != '' && legacy_get_module_setting('boolweapon3') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon3'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor3') != '' && legacy_get_module_setting('boolarmor3') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor3'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle3') != '' && ereg(legacy_get_module_setting('mounttitle3'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle3') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle3'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle3') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid4')) {
				if (legacy_get_module_setting('mountweapon4') != '' && legacy_get_module_setting('boolweapon4') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon4'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor4') != '' && legacy_get_module_setting('boolarmor4') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor4'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle4') != '' && ereg(legacy_get_module_setting('mounttitle4'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle4') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle4'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle4') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid5')) {
				if (legacy_get_module_setting('mountweapon5') != '' && legacy_get_module_setting('boolweapon5') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon5'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor5') != '' && legacy_get_module_setting('boolarmor5') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor5'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle5') != '' && ereg(legacy_get_module_setting('mounttitle5'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle5') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle5'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle5') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			if ($session['user']['hashorse'] != legacy_get_module_setting('mountid6')) {
				if (legacy_get_module_setting('mountweapon6') != '' && legacy_get_module_setting('boolweapon6') >= 1) {
					$session['user']['weapon'] = str_replace(legacy_get_module_setting('mountweapon6'),'',$session['user']['weapon']);
				}
				if (legacy_get_module_setting('mountarmor6') != '' && legacy_get_module_setting('boolarmor6') >= 1) {
					$session['user']['armor'] = str_replace(legacy_get_module_setting('mountarmor6'),'',$session['user']['armor']);
				}
				if (legacy_get_module_setting('mounttitle6') != '' && ereg(legacy_get_module_setting('mounttitle6'),$session['user']['title'])) {
					if (legacy_get_module_setting('booltitle6') == 0) {
						$newtitle = str_replace(legacy_get_module_setting('mounttitle6'),'',$session['user']['title']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					} elseif (legacy_get_module_setting('booltitle6') == 1) {
						require_once("lib/titles.php");
						$newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
						$newname = change_player_title($newtitle);
						$session['user']['title'] = $newtitle;
						$session['user']['name'] = $newname;
					}
				}
			}
			break;
	}
return $args;
}
function exmount_run(){
}
?>