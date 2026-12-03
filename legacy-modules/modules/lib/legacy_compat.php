<?php
/**
 * PHP 5 functions that old LoGD modules still call, re-created for PHP 8.
 *
 * Loaded before every request (php.ini auto_prepend_file chain, see the
 * module installer). Every function is defined only when PHP itself does not
 * have it, so this file is a no-op for code that never calls them.
 *
 *   each()                      the old array iterator ("while (list($k,$v) = each($a))")
 *   ereg(), eregi(),
 *   ereg_replace(), eregi_replace(),
 *   split(), spliti()           POSIX regex, mapped to PCRE
 *   mysql_*()                   the few raw MySQL calls, mapped to the game's db_*() layer
 *   legacy_postparse()          the old postparse(), SQL text for old editors
 */

if (!function_exists('each')) {
    function each(&$array)
    {
        if (!is_array($array)) {
            return false;
        }
        $key = key($array);
        if ($key === null) {
            return false;
        }
        $value = current($array);
        next($array);

        return [1 => $value, 'value' => $value, 0 => $key, 'key' => $key];
    }
}

if (!function_exists('lotgd_legacy_posix_to_pcre')) {
    function lotgd_legacy_posix_to_pcre($pattern, bool $caseless = false): string
    {
        return '/' . str_replace('/', '\/', (string) $pattern) . '/' . ($caseless ? 'i' : '');
    }
}

if (!function_exists('ereg')) {
    function ereg($pattern, $string, &$regs = null)
    {
        $found = preg_match(lotgd_legacy_posix_to_pcre($pattern), (string) $string, $regs);
        return $found ? max(1, strlen($regs[0] ?? '')) : false;
    }
}

if (!function_exists('eregi')) {
    function eregi($pattern, $string, &$regs = null)
    {
        $found = preg_match(lotgd_legacy_posix_to_pcre($pattern, true), (string) $string, $regs);
        return $found ? max(1, strlen($regs[0] ?? '')) : false;
    }
}

if (!function_exists('ereg_replace')) {
    function ereg_replace($pattern, $replacement, $string)
    {
        return preg_replace(lotgd_legacy_posix_to_pcre($pattern), str_replace('\\\\', '\\', (string) $replacement), (string) $string);
    }
}

if (!function_exists('eregi_replace')) {
    function eregi_replace($pattern, $replacement, $string)
    {
        return preg_replace(lotgd_legacy_posix_to_pcre($pattern, true), str_replace('\\\\', '\\', (string) $replacement), (string) $string);
    }
}

if (!function_exists('split')) {
    function split($pattern, $string, $limit = -1)
    {
        return preg_split(lotgd_legacy_posix_to_pcre($pattern), (string) $string, (int) $limit);
    }
}

if (!function_exists('spliti')) {
    function spliti($pattern, $string, $limit = -1)
    {
        return preg_split(lotgd_legacy_posix_to_pcre($pattern, true), (string) $string, (int) $limit);
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($sql, $link = null)
    {
        return db_query($sql);
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result)
    {
        $row = db_fetch_assoc($result);
        return $row ?: false;
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result, $type = null)
    {
        $row = db_fetch_assoc($result);
        if (!$row) {
            return false;
        }
        // MYSQL_BOTH: the named keys plus the numeric ones.
        return $row + array_values($row);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result)
    {
        return db_num_rows($result);
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($string, $link = null)
    {
        return db_real_escape_string((string) $string);
    }
}

if (!function_exists('mysql_escape_string')) {
    function mysql_escape_string($string)
    {
        return db_real_escape_string((string) $string);
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id($link = null)
    {
        return db_insert_id();
    }
}

if (!function_exists('mysql_affected_rows')) {
    function mysql_affected_rows($link = null)
    {
        return db_affected_rows();
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link = null)
    {
        return db_error();
    }
}

if (!function_exists('mysql_num_fields')) {
    function mysql_num_fields($result)
    {
        if ($result instanceof \mysqli_result) {
            return $result->field_count;
        }
        if (is_object($result) && method_exists($result, 'columnCount')) {
            return $result->columnCount();
        }
        return 0;
    }
}

if (!function_exists('mysql_field_name')) {
    function mysql_field_name($result, $index)
    {
        if ($result instanceof \mysqli_result) {
            $field = $result->fetch_field_direct((int) $index);
            return $field ? $field->name : false;
        }
        if (is_object($result) && method_exists($result, 'getColumnName')) {
            return $result->getColumnName((int) $index);
        }
        return false;
    }
}

// LoGD 1.1 translator helper some modules call; NB-Core renders translator
// buttons itself, so there is nothing left to collect.
if (!function_exists('tlbutton_clear')) {
    function tlbutton_clear()
    {
        return '';
    }
}

/**
 * PHP 8 throws a TypeError for arithmetic on a non-numeric string ("" + 1),
 * where PHP 5/7 quietly used 0. Old modules do that all the time with
 * module prefs and form fields that were never set. The module fixer wraps
 * such values in legacy_num(), which gives PHP 7's answer:
 * "" -> 0, "12" -> 12, "1.5" -> 1.5, "5 apples" -> 5.
 */
if (!function_exists('legacy_num')) {
    function legacy_num($value)
    {
        if (is_int($value) || is_float($value)) {
            return $value;
        }
        if (is_numeric($value)) {
            return $value + 0;
        }
        if (is_bool($value) || $value === null) {
            return (int) $value;
        }
        if (is_string($value)) {
            $float = (float) $value;
            return $float == (int) $float ? (int) $float : $float;
        }
        // arrays (array + array is a union) and objects stay as they are
        return $value;
    }
}

/*
 * Module settings and prefs with the old, looser arguments.
 *
 * NB-Core typed its module API: a module name of false/"" or a user id of
 * false/"" is no longer accepted the way LoGD 1.x accepted it, and
 * increment_module_pref() fails on a pref that holds "". The module fixer
 * renames old modules' calls to these legacy_ versions, which normalise the
 * arguments and then call NB-Core's functions.
 */
if (!function_exists('legacy_module_name')) {
    function legacy_module_name($module)
    {
        return ($module === false || $module === null || $module === '') ? null : (string) $module;
    }

    function legacy_user_id($user)
    {
        return ($user === false || $user === null || $user === '') ? null : (int) $user;
    }

    function legacy_get_module_pref($name, $module = null, $user = null)
    {
        return get_module_pref((string) $name, legacy_module_name($module), legacy_user_id($user)) ?? '';
    }

    function legacy_set_module_pref($name, $value, $module = null, $user = null)
    {
        set_module_pref((string) $name, $value, legacy_module_name($module), legacy_user_id($user));
    }

    function legacy_increment_module_pref($name, $value = 1, $module = null, $user = null)
    {
        $module = legacy_module_name($module);
        $user = legacy_user_id($user);
        if (!is_numeric(get_module_pref((string) $name, $module, $user))) {
            set_module_pref((string) $name, 0, $module, $user);
        }
        increment_module_pref((string) $name, legacy_num($value), $module, $user);
    }

    function legacy_clear_module_pref($name, $module = null, $user = null)
    {
        clear_module_pref((string) $name, legacy_module_name($module), legacy_user_id($user));
    }

    function legacy_get_all_module_prefs($module = null, $user = null)
    {
        return get_all_module_prefs(legacy_module_name($module), legacy_user_id($user));
    }

    function legacy_get_module_setting($name, $module = null)
    {
        return get_module_setting((string) $name, legacy_module_name($module)) ?? '';
    }

    function legacy_set_module_setting($name, $value, $module = null)
    {
        set_module_setting((string) $name, $value, legacy_module_name($module));
    }

    function legacy_increment_module_setting($name, $value = 1, $module = null)
    {
        $module = legacy_module_name($module);
        if (!is_numeric(get_module_setting((string) $name, $module))) {
            set_module_setting((string) $name, 0, $module);
        }
        increment_module_setting((string) $name, legacy_num($value), $module);
    }

    function legacy_get_all_module_settings($module = null)
    {
        return get_all_module_settings(legacy_module_name($module));
    }

    function legacy_get_module_objpref($type, $objid, $name, $module = null)
    {
        return get_module_objpref((string) $type, $objid, (string) $name, legacy_module_name($module)) ?? '';
    }

    function legacy_set_module_objpref($type, $objid, $name, $value, $module = null)
    {
        set_module_objpref((string) $type, $objid, (string) $name, $value, legacy_module_name($module));
    }

    function legacy_increment_module_objpref($type, $objid, $name, $value = 1, $module = null)
    {
        $module = legacy_module_name($module);
        if (!is_numeric(get_module_objpref((string) $type, $objid, (string) $name, $module))) {
            set_module_objpref((string) $type, $objid, (string) $name, 0, $module);
        }
        increment_module_objpref((string) $type, $objid, (string) $name, legacy_num($value), $module);
    }
}

/*
 * Text functions whose NB-Core versions refuse null (a pref that was never
 * set, a missing array key). PHP 7 quietly treated null as "". The module
 * fixer renames old modules' calls to these, which pass "" instead of null
 * as the text and leave every other argument alone.
 */
if (!function_exists('legacy_translate_inline')) {
    function legacy_text($value)
    {
        return $value ?? '';
    }

    function legacy_translate_inline($in, ...$rest) { return translate_inline($in ?? '', ...$rest); }
    function legacy_translate($in, ...$rest) { return translate($in ?? '', ...$rest); }
    function legacy_translate_mail($in, ...$rest) { return translate_mail($in ?? '', ...$rest); }
    function legacy_rawoutput($in, ...$rest) { return rawoutput((string) ($in ?? ''), ...$rest); }
    function legacy_appoencode($in, ...$rest) { return appoencode((string) ($in ?? ''), ...$rest); }
    function legacy_addnews($in, ...$rest) { return addnews((string) ($in ?? ''), ...$rest); }
    function legacy_soap($in, ...$rest) { return soap((string) ($in ?? ''), ...$rest); }
    function legacy_blocknav($in, ...$rest) { return blocknav((string) ($in ?? ''), ...$rest); }
    function legacy_addnav($in, ...$rest) { return addnav($in ?? '', ...$rest); }
    function legacy_addnav_notl($in, ...$rest) { return addnav_notl($in ?? '', ...$rest); }
    function legacy_sanitize($in) { return sanitize($in ?? ''); }
    function legacy_color_sanitize($in) { return color_sanitize($in ?? ''); }
    function legacy_full_sanitize($in) { return full_sanitize($in ?? ''); }
}

/*
 * Old game helpers that NB-Core keeps in lib/*.php but only loads on demand.
 * Old modules often call them without a require_once (miniboss calls
 * exp_for_next_level() from the village, for example), which is a fatal
 * "undefined function" in PHP 8. These files only declare small wrapper
 * functions, so they are loaded up front when the game's lib folder is there.
 */
(static function (): void {
    $lib = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'lib' . DIRECTORY_SEPARATOR;
    if (!is_dir($lib)) {
        return;
    }
    $files = [
        'experience'          => 'exp_for_next_level',
        'partner'             => 'get_partner',
        'systemmail'          => 'systemmail',
        'events'              => 'handle_event',
        'tabledescriptor'     => 'synctable',
        'increment_specialty' => 'increment_specialty',
        'names'               => 'get_player_basename',
        'taunt'               => 'select_taunt_array',
        'pullurl'             => 'pullurl',
        'pvplist'             => 'pvplist',
        'pvpsupport'          => 'setup_target',
        'nltoappon'           => 'nltoappon',
        'charcleanup'         => 'char_cleanup',
        'superusernav'        => 'superusernav',
        'gamelog'             => 'gamelog',
        'safeescape'          => 'safeescape',
        'showform'            => 'showform',
        'lookup_user'         => 'lookup_user',
        'forest'              => 'forest',
        'titles'              => 'get_dk_title',
        'mountname'           => 'getmountname',
        'spell'               => 'spell',
        'substitute'          => 'substitute_array',
    ];
    foreach ($files as $file => $sentinel) {
        if (!function_exists($sentinel) && is_file($lib . $file . '.php')) {
            require_once $lib . $file . '.php';
        }
    }
})();

if (!function_exists('legacy_postparse')) {
    /**
     * The old postparse(): the posted form as ready-made SQL text,
     * [ "col='val',...", "col,...", "'val',..." ], for old editors that build
     * "UPDATE x SET $sql" and "INSERT INTO x ($keys) VALUES ($vals)".
     *
     * NB-Core's postparse() returns lists for prepared queries instead, so
     * those editors got an empty SET clause (MariaDB error 1064 near WHERE).
     * Values are escaped for the database; only plain column names are used.
     *
     * @param array|false  $verify Allowed fields (keys), or false for all
     * @param string|false $subval Only this posted sub-array
     */
    function legacy_postparse($verify = false, $subval = false): array
    {
        [$columns, , $values] = \Lotgd\Http::postParse($verify, $subval);
        $set = [];
        $keys = [];
        $vals = [];
        foreach ($columns as $i => $column) {
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $column)) {
                continue;
            }
            $value = "'" . \Lotgd\MySQL\Database::escape((string) ($values[$i] ?? '')) . "'";
            $set[] = $column . '=' . $value;
            $keys[] = $column;
            $vals[] = $value;
        }

        return [implode(',', $set), implode(',', $keys), implode(',', $vals)];
    }
}
