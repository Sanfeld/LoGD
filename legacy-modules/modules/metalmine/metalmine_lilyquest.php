<?php
function metalmine_lilyquest(){
	global $session;
	$allprefs=unserialize(legacy_get_module_pref('allprefs'));
	output("`n`c`b`&Lily's `)Office`0`c`b`n");
	$lily=$allprefs['lily'];
	$items=legacy_translate_inline(array("","`4Rose Quartz Heart`0","`^Citrine Moonstone`0","`QAmber Star Gem`0","`@Four Leaf Clover`0","`!Blue Diamond`0","`5Violet's Horseshoe`0"));
	if ($lily==0){
		$allprefs['lily']=1;
		output("You ask `&Lily`0 if she needs anything from the mine.");
		output("`n`n`&'I'm glad you asked.  I am a collector of peculiar items that are rarely found in the mine.");
		output("Currently, I'm looking for a %s`&. If you find one, please come and see me.  I may have something worth trading for.'",$items[1]);
	}elseif ($allprefs['return']==1){
		output("You happily pull out %s that you found in the mine and show it to `&Lily`0.",legacy_translate_inline($lily<>6?"the":""),$items[$lily]);
		output("`n`n`&Lily`0 looks at you with excitement. `&'I can't believe you found it!'");
		output("`0`n`nShe takes %s %s from you and gives you",legacy_translate_inline($lily<>6?"the":""),$items[$lily]);
require_once("modules/lib/itemhandler.php");
		switch(e_rand(1,21)){
			case 1:
				output("`@F`^i`@zz`^y L`@i`^f`@t`0");
				add_item(54);
			break;
			
			case 2:
				output("`&Skeleton `^Key`0");
				add_item(45);				
			break;
			
			case 3: case 4:
				output("`1Elixir of Intelligence`0");
				add_item(31);
			break;
			
			case 5:
				output("`^Star Mist`0");
				add_item(55);				
			break;
			
			case 6: case 7:
				output("`QT`&r`qa`&i`2l `&M`Qi`&x`0");
				add_item(20);
			break;
			
			case 8:
				output("`\$Qu`Qick `^Shot`0");
				add_item(53);	
			break;
			
			case 9: case 10:
				output("`2Herbs`0");
				add_item(16);
			break;
			
			case 11:
				output("`#Ae`&ther");
				add_item(57);	
			break;
			
			case 12: case 13:
				output("`#Moon Dew`0");
				add_item(14);
			break;
			
			case 14:
				output("`QO`&r`)e `QVou`&ch`)er`0");
				add_item(33);
				output("`n`2\"Don't tell anyone I gave you that!\" says Lily.`0");	
			break;
			
                        case 15: case 16:
				output("`QTorment Tonic`0");
				add_item(25);
                        break;
                        
			case 17:
				output("`qBurnt Offering`0");
				add_item(24);	
			break;
                        
                        case 18:case 19:
				output("`\$Red Bull`0");
				add_item(12);
                        break;
                        
                        case 20:
				output("`&S`)t`&o`)n`&e Vo`)uch`&er`0");
				add_item(35);
                        break;
                        
                        case 21:
				output("`4L`6u`4m`6b`4e`6r `4Vou`6cher`0");
				add_item(34);
                        break;
                        
		}
		$allprefs['return']=0;
		$allprefs['lily']=legacy_num($allprefs['lily'])+1;
		if ($allprefs['lily']>=7) $allprefs['lily']=1;
		output("`n`n`&'By the way, if you find %s %s`& in the mine, come back and see me. I may have something else for you.'",legacy_translate_inline($allprefs['lily']<>6?"a":""),$items[$allprefs['lily']]);
	}else{
		output("You ask `&Lily`0 about what she wanted you to get her from the mine.");
		output("`n`n`&'Please bring me %s %s`&.  Thank you for trying to find it for me!'`0 she says.",legacy_translate_inline($lily<>6?"a":""),$items[$lily]);
	}
	legacy_set_module_pref('allprefs',serialize($allprefs));
	legacy_addnav("Lily's Office");
	legacy_addnav("Discuss Selling Metal","runmodule.php?module=metalmine&op=priceguide");
	legacy_addnav("Discuss Trading Metal","runmodule.php?module=metalmine&op=trade");
	legacy_addnav("Leave Lily's Office","runmodule.php?module=metalmine&op=enter");
}
?>