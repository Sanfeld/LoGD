<?php
			global $badguy,$session;
			if (!isset($badguy['spawned'])) {
			  $badguy['spawned'] = true;
			  $clones=floor(legacy_num($session['user']['dragonkills'])/20);
			  if ($clones > 0) {
				$badguy2 = $badguy;
				$badguy2['creatureattack']= legacy_num($badguy2['creatureattack']) * legacy_num(.75);
				$badguy2['creaturedefense']= legacy_num($badguy2['creaturedefense']) * legacy_num(.75);
				$badguy2['istarget']=0;
			  $badguy2['creaturename'].='\'s Mate';
				for ($i=0; $i<$clones; $i++) {
				  $badguy2['creaturehealth']= e_rand(legacy_num($badguy['creaturehealth'])*.75,$badguy2['creaturehealth']);
				  battle_spawn($badguy2);
				}
				output('%s calls for help! %s mate%s join the fight!`n',$badguy['creaturename'],$clones,($clones>1?"s":""));
			  }
			}
?>