<?php
// Rename calls of NB-Core's typed module API to the legacy_ wrappers (not definitions, not methods).
$root = $argv[1];
$names = array_flip(['translate_inline','translate','translate_mail','rawoutput','appoencode','addnews','soap','blocknav','addnav','addnav_notl','sanitize','color_sanitize','full_sanitize','get_module_pref','set_module_pref','increment_module_pref','clear_module_pref','get_all_module_prefs',
    'get_module_setting','set_module_setting','increment_module_setting','get_all_module_settings',
    'get_module_objpref','set_module_objpref','increment_module_objpref']);
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$total = 0;
foreach ($it as $f) {
    $f = (string) $f; if (substr($f, -4) !== '.php' || basename($f) === 'legacy_compat.php') continue;
    $toks = token_get_all(file_get_contents($f)); $n = count($toks); $c = 0;
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if (!is_array($t) || $t[0] !== T_STRING || !isset($names[strtolower($t[1])])) continue;
        $j = $i + 1; while ($j < $n && is_array($toks[$j]) && $toks[$j][0] === T_WHITESPACE) $j++;
        if (($toks[$j] ?? null) !== '(') continue;
        $p = $i - 1; while ($p >= 0 && is_array($toks[$p]) && $toks[$p][0] === T_WHITESPACE) $p--;
        if ($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], [T_FUNCTION, T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NULLSAFE_OBJECT_OPERATOR, T_NEW], true)) continue;
        $toks[$i] = [T_STRING, 'legacy_' . strtolower($t[1]), $t[2]]; $c++;
    }
    if ($c) { $total += $c; file_put_contents($f, implode('', array_map(fn ($t) => is_array($t) ? $t[1] : $t, $toks))); }
}
fwrite(STDERR, "renamed $total calls\n");
