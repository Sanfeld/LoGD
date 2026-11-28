<?php
// $array[key] with an unquoted word outside strings -> $array['key'] (PHP 8: undefined constant = fatal).
$root = $argv[1]; $dry = in_array('--dry', $argv, true);
$consts = array_flip(array_map('trim', file($argv[2])));
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$total = 0; $files = 0;
foreach ($it as $f) {
    $f = (string) $f; if (substr($f, -4) !== '.php') continue;
    $toks = token_get_all(file_get_contents($f)); $n = count($toks); $inStr = false; $hits = 0;
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if ($t === '"' ) { $inStr = !$inStr; continue; }
        if (is_array($t) && $t[0] === T_START_HEREDOC) { $inStr = true; continue; }
        if (is_array($t) && $t[0] === T_END_HEREDOC) { $inStr = false; continue; }
        if ($inStr || $t !== '[') continue;
        // ws-tolerant: [ word ]
        $j = $i + 1; while ($j < $n && is_array($toks[$j]) && $toks[$j][0] === T_WHITESPACE) $j++;
        if ($j >= $n || !is_array($toks[$j]) || $toks[$j][0] !== T_STRING) continue;
        $k = $j + 1; while ($k < $n && is_array($toks[$k]) && $toks[$k][0] === T_WHITESPACE) $k++;
        if ($k >= $n || $toks[$k] !== ']') continue;
        $word = $toks[$j][1];
        if (isset($consts[$word]) || in_array(strtolower($word), ['true', 'false', 'null'], true)) continue;
        // previous token must make this an array access: variable, ], ), } or a property name
        $p = $i - 1; while ($p >= 0 && is_array($toks[$p]) && $toks[$p][0] === T_WHITESPACE) $p--;
        $prev = $toks[$p] ?? null;
        $ok = (is_array($prev) && in_array($prev[0], [T_VARIABLE, T_STRING], true)) || in_array($prev, [']', ')', '}'], true);
        if (!$ok) continue;
        $toks[$j] = [T_CONSTANT_ENCAPSED_STRING, "'" . $word . "'", $toks[$j][2]];
        $hits++;
    }
    if ($hits) {
        $total += $hits; $files++;
        if (!$dry) file_put_contents($f, implode('', array_map(fn ($t) => is_array($t) ? $t[1] : $t, $toks)));
    }
}
fwrite(STDERR, "quoted $total keys in $files files" . ($dry ? ' (dry)' : '') . "\n");
