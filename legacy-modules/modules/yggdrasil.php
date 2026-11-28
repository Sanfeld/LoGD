<?php





function yggdrasil_getmoduleinfo(){


	$info = array(


		"name"=>"Yggdrasil - The Tree Of Life",


		"author"=>"Chris Vorndran,(Ramius Crystals) Kalisiin Modifications",


		"version"=>"1.01",


		"category"=>"Valhalla Specials",


		"download"=>"Contact Admin For Release",


		"description"=>"Gem Dump. Gem is traded for favor.",


		"settings"=>array(


			"Yggdrasil - General Settings,title",


				"take"=>"Take Torments/Turns in exchange for favor?,bool|0",


				"amnt"=>"How many torments/turns?<br> `iif above statement is true`i,int|1",


				"max"=>"How many gems can be given daily?,int|3",


				"incevil"=>"Alignment improvement for Evil players that use the tree:,int|5",


				"incneut"=>"Alignment improvement for Neutral players that use the tree:,int|2",


				"range"=>"Which two numbers will the favor be chosen out of?,int|5-20",


				"Make sure that the above values is set up in a `^`ix-x`i`0 formula.,note",


				"where"=>"Where does it exist?,location|".getsetting("villagename",LOCATION_FIELDS),


		),


		"prefs"=>array(


			"Yggdrasil Prefs,title",


				"times"=>"How many times has this been used?,int|0",


		),


		"requires"=>array(


			"valhalla"=>"by Sixf00t4",


		),


	);


	return $info;


}


function yggdrasil_install(){


	module_addhook("newday");


	module_addhook("village");


	module_addhook("changesetting");


	return true;


}


function yggdrasil_uninstall(){


	return true;


}


function yggdrasil_dohook($hookname,$args){


	global $session;


	switch($hookname){


		case "village":


			if ($session['user']['location'] == legacy_get_module_setting("where")){


				tlschema($args['schemas']['fightnav']);


				legacy_addnav($args['fightnav']);


				tlschema();


				legacy_addnav("Yggdrasil, The Tree of Life","runmodule.php?module=yggdrasil&op=enter");


			}


			break;


		case "changesetting":


			if ($args['setting'] == "villagename"){


				if ($args['old'] == legacy_get_module_setting("where")){


					legacy_set_module_setting("where",$args['new']);


				}


			}


			break;


		case "newday":


			legacy_set_module_pref("times",0);


			break;


		}


	return $args;


}


function yggdrasil_run(){


	global $session;


	$op = httpget('op');


	$max = legacy_get_module_setting("max");


	$times = legacy_get_module_pref("times");


	page_header("Yggdrasil The Tree Of Life");


	legacy_addnav("Options");	


	switch($op){


		case "enter":

if(legacy_get_module_pref("times","ramcry") != 0){
output("Odin dismisses you...\"You have already sold your soul to Ramius today...did you think I could not see the stain on your soul?\"");
legacy_addnav("Continue","runmodule.php?module=yggdrasil&op=exchange&d=no");
break;
}else{}


			if ($session['user']['gems'] >= 1){


				output("`)You see Yggdrasil, the Tree of Life, in front of you.");


				output("You begin to concentrate.");


				output("A flash of inspiration comes over you, and you approach the base of Yggdrasil.");


				output("A voice comes to you, apparently from nowhere...`n`n");


				if ($times < $max){


					output("\"`#Will you offer up a gem in homage to Odin?`)\"");


					legacy_addnav("Offer Gem","runmodule.php?module=yggdrasil&op=exchange");


				}else{


					output("You have already shown your devotion, noble warrior.");





				}


			}else{


				output("You have nothing to offer.");


				output("Noticing that you have no gems, you understand why you are unable to approach Yggdrasil.");


			}


			break;


		case "exchange":


			$d = httpget('d');


			switch($d){


				case "yes":


					$range = explode("-",legacy_get_module_setting("range"));


					$favor = e_rand($range[0],$range[1]);


					debug("Bottom ".$range[0]." Top ".$range[1]." Rand ".$favor);


					output("You place a gem from your pouch at the base of Yggdrasil, and praise Odin.");


					output("Instantly, you feel more power surging into you.");


					output("`n`nYou have gained `\$%s `0favor with `&Odin`0!",$favor);


					if (legacy_get_module_setting("take")){


						if ($session['user']['alive']){


							$session['user']['turns']= legacy_num($session['user']['turns']) - legacy_num(legacy_num(legacy_get_module_setting("amnt")));


							$turns = legacy_translate_inline(legacy_get_module_setting("amnt")==1?"Forest Fight":"Forest Fights");


						}else{


							$session['user']['gravefights']= legacy_num($session['user']['gravefights']) - legacy_num(legacy_num(legacy_get_module_setting("amnt")));


							$turns = legacy_translate_inline(legacy_get_module_setting("amnt")==1?"Gravefight":"Gravefights");


						}


						output("`n`nBut, you have lost `^%s `)%s!",


								legacy_get_module_setting("amnt"),


								$turns


							);


					}


					$chance=0;
					if (legacy_get_module_pref("alignment","alignment")<legacy_get_module_setting("evilalign","alignment")){


						output("`n`n`0Your gift impresses `&Odin`0. `&'I did not expect one with such a dark soul to try to approach me!'");


						
						$chance=e_rand(0,1);

if(legacy_num(legacy_get_module_pref("alignment","alignment")) + legacy_num(legacy_get_module_setting("incevil")) < -333){
						legacy_set_module_pref("alignment", legacy_num(legacy_get_module_pref ("alignment","alignment")) + legacy_num(legacy_get_module_setting ("incevil")),"alignment");		



				/////increment_module_pref("alignment","alignment", get_module_setting("incevil"));
output("`n`n`0Your alignment improves because of your good deed!");

}else{}


					}elseif (legacy_get_module_pref("alignment","alignment")<legacy_get_module_setting("goodalign","alignment")){


						output("`n`n`0Your gift impresses `&Odin`0. `&'I usually don't receive gifts from those whose souls are in balance.  I appreciate your gesture.'");


												$chance=e_rand(0,3);

if(legacy_num(legacy_get_module_pref("alignment","alignment")) + legacy_num(legacy_get_module_setting("incneut")) < 333){
						legacy_set_module_pref("alignment", legacy_num(legacy_get_module_pref ("alignment","alignment")) + legacy_num(legacy_get_module_setting ("incneut")),"alignment");




						///increment_module_pref("alignment","alignment", get_module_setting("incneut"));
output("`n`n`0Your alignment increases because of your good deed.");

}else{}


					}


					$session['user']['gems']--;


					if ($chance==1){


						output("You feel a bit of pride at your decision when suddenly you feel the presence of `\$Ramius`0!");


						output("`n`n`\$'Foolish mortal! How dare you betray me by giving to `&Odin`\$! I take back the favor!'");


						output("`n`n`0You don't gain any favor from your gift.");


						$favor=0;


					}


					$session['user']['deathpower']= legacy_num($session['user']['deathpower']) + legacy_num($favor);


					debuglog("traded 1 gem for $favor favor");


					legacy_increment_module_pref("times",1);


					break;


				case "no":


					output("`)You turn around, and begin to walk away.");


					output("`#Odin `)is quite displeased with you, and spits at your shadow.");


					break;


				default:


					output("You approach Yggdrasil warily.");


					output("You are inspired to place a gem at the base of Yggdrasil");


					output("as an offering to Odin.");


					legacy_addnav("Give Gem","runmodule.php?module=yggdrasil&op=exchange&d=yes");


					legacy_addnav("Don't Give Gem","runmodule.php?module=yggdrasil&op=exchange&d=no");


					break;


				}


			break;


		}


legacy_addnav("Leave");


if ($session['user']['alive']){


	villagenav();


}else{


legacy_addnav("Return to Valhalla","runmodule.php?module=valhalla&op=enter");





}


page_footer();


}


?>