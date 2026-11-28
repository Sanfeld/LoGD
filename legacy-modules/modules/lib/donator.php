<?php
/**
 * Stand-in for the old "lib/donator.php" that many DragonPrime modules
 * require but that is not part of this collection or of NB-Core.
 *
 * donator_test() answers 1 when the current player has donated (has
 * donation points), 0 otherwise. Modules use it to give donators a better
 * outcome in an event.
 */
if (!function_exists('donator_test')) {
    function donator_test($user = false)
    {
        global $session;
        $points = 0;
        if ($user === false || (int) $user === (int) ($session['user']['acctid'] ?? 0)) {
            $points = (int) ($session['user']['donation'] ?? 0);
        } else {
            $row = db_fetch_assoc(db_query('SELECT donation FROM ' . db_prefix('accounts') . ' WHERE acctid=' . (int) $user));
            $points = (int) ($row['donation'] ?? 0);
        }
        return $points > 0 ? 1 : 0;
    }
}
