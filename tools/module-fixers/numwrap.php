<?php
/**
 * Wraps calls whose result is used directly in arithmetic with legacy_num():
 *   get_module_pref("x") + 1   ->  legacy_num(get_module_pref("x")) + 1
 * Only these getters (they return "" for values that were never set, and
 * "" + 1 is a fatal TypeError in PHP 8):
 *   get_module_pref, get_module_setting, get_module_objpref, httppost, httpget,
 *   httpallpost? (no: returns an array)
 * Usage: php numwrap.php <root> [--dry]
 */
$root = $argv[1];
$dry = in_array('--dry', $argv, true);
$getters = ['get_module_pref', 'get_module_setting', 'get_module_objpref', 'httppost', 'httpget', 'translate_inline' => false];
$getters = ['get_module_pref' => 1, 'get_module_setting' => 1, 'get_module_objpref' => 1, 'httppost' => 1, 'httpget' => 1];
$arith = ['+', '-', '*', '/', '%'];
$arithTok = [T_PLUS_EQUAL, T_MINUS_EQUAL, T_MUL_EQUAL, T_DIV_EQUAL, T_MOD_EQUAL, T_POW, T_POW_EQUAL];
$skip = [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT];
$total = 0; $files = 0;

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $f = (string) $f;
    if (substr($f, -4) !== '.php') continue;
    $code = file_get_contents($f);
    $toks = token_get_all($code);
    $n = count($toks);
    $txt = array_map(fn ($t) => is_array($t) ? $t[1] : $t, $toks);
    $wraps = [];
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if (!is_array($t) || $t[0] !== T_STRING || !isset($getters[strtolower($t[1])])) continue;
        // previous significant token must not be -> :: function
        $p = $i - 1; while ($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], $skip, true)) $p--;
        if ($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], [T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW], true)) continue;
        $j = $i + 1; while ($j < $n && is_array($toks[$j]) && in_array($toks[$j][0], $skip, true)) $j++;
        if ($j >= $n || $toks[$j] !== '(') continue;
        // matching ')'
        $d = 0;
        for ($k = $j; $k < $n; $k++) {
            if ($toks[$k] === '(') $d++;
            elseif ($toks[$k] === ')') { $d--; if ($d === 0) break; }
        }
        if ($k >= $n) continue;
        $q = $k + 1; while ($q < $n && is_array($toks[$q]) && in_array($toks[$q][0], $skip, true)) $q++;
        $prev = $p >= 0 ? $toks[$p] : null;
        $next = $q < $n ? $toks[$q] : null;
        $isArith = fn ($tok) => (is_string($tok) && in_array($tok, $arith, true)) || (is_array($tok) && in_array($tok[0], $arithTok, true));
        // a leading unary minus/plus after "(" "," "=" etc. is arithmetic too, harmless to wrap
        if ($isArith($prev) || $isArith($next)) {
            // skip if already wrapped
            $pp = $p;
            if ($prev === '(') continue;
            $wraps[] = [$i, $k];
        }
    }
    if (!$wraps) continue;
    // also skip when previous tokens are "legacy_num ("
    foreach (array_reverse($wraps) as [$a, $b]) {
        $txt[$b] = $txt[$b] . ')';
        $txt[$a] = 'legacy_num(' . $txt[$a];
    }
    $total += count($wraps); $files++;
    if (!$dry) file_put_contents($f, implode('', $txt));
}
fwrite(STDERR, "wrapped $total calls in $files files" . ($dry ? " (dry run)" : "") . "\n");
