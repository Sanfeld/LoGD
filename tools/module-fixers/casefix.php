<?php
// case word:  /  case word-word:   ->  case 'word':  (PHP 8: undefined constant is fatal)
$root = $argv[1]; $consts = array_flip(array_map('trim', file($argv[2])));
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$n = 0;
foreach ($it as $f) {
    $f = (string) $f; if (substr($f, -4) !== '.php') continue;
    $toks = token_get_all(file_get_contents($f)); $cnt = count($toks); $changed = false;
    for ($i = 0; $i < $cnt; $i++) {
        if (!is_array($toks[$i]) || $toks[$i][0] !== T_CASE) continue;
        $j = $i + 1; $parts = []; $idx = []; $ok = true;
        while ($j < $cnt && $toks[$j] !== ':' && $toks[$j] !== ';') {
            $t = $toks[$j];
            if (is_array($t) && $t[0] === T_WHITESPACE) { $j++; continue; }
            if (is_array($t) && $t[0] === T_STRING) { $parts[] = $t[1]; $idx[] = $j; }
            elseif ($t === '-') { $parts[] = '-'; $idx[] = $j; }
            else { $ok = false; break; }
            $j++;
        }
        if (!$ok || !$parts) continue;
        $words = array_filter($parts, fn ($p) => $p !== '-');
        $allConst = true;
        foreach ($words as $w) { if (!isset($consts[$w]) && !in_array(strtolower($w), ['true','false','null'], true)) $allConst = false; }
        if ($allConst) continue;
        $joined = implode('', $parts);
        foreach ($idx as $k => $pos) { $toks[$pos] = $k === 0 ? [T_CONSTANT_ENCAPSED_STRING, "'" . $joined . "'", 0] : [T_WHITESPACE, '', 0]; }
        $changed = true; $n++;
        echo substr($f, strlen($root) + 1), ": case '$joined'\n";
    }
    if ($changed) file_put_contents($f, implode('', array_map(fn ($t) => is_array($t) ? $t[1] : $t, $toks)));
}
fwrite(STDERR, "$n case labels quoted\n");
