<?php
$root = $argv[1]; $consts = array_flip(array_map('trim', file($argv[2])));
$skipPrev = [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NEW, T_FUNCTION, T_CLASS, T_CONST, T_USE, T_NAMESPACE, T_INSTANCEOF, T_EXTENDS, T_IMPLEMENTS, T_GOTO, T_INTERFACE, T_TRAIT, T_AS, T_INSTEADOF, T_CATCH, T_FN];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$res = [];
foreach ($it as $f) {
    $f = (string) $f; if (substr($f, -4) !== '.php') continue;
    $toks = token_get_all(file_get_contents($f)); $n = count($toks); $inStr = false; $classDepth = 0; $changed = false;
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if ($t === '"') { $inStr = !$inStr; continue; }
        if (is_array($t) && $t[0] === T_START_HEREDOC) { $inStr = true; continue; }
        if (is_array($t) && $t[0] === T_END_HEREDOC) { $inStr = false; continue; }
        if ($inStr || !is_array($t) || $t[0] !== T_STRING) continue;
        $w = $t[1]; $lw = strtolower($w);
        if (isset($consts[$w]) || in_array($lw, ['true','false','null','self','parent','static','array','int','string','bool','float','mixed','void','object','iterable','callable','never'], true)) continue;
        $j = $i + 1; while ($j < $n && is_array($toks[$j]) && in_array($toks[$j][0], [T_WHITESPACE, T_COMMENT], true)) $j++;
        $next = $toks[$j] ?? null;
        if ($next === '(' || (is_array($next) && in_array($next[0], [T_DOUBLE_COLON, T_VARIABLE, T_ELLIPSIS], true)) || $next === ':' ) continue; // call, class::, typed param, label/case
        $p = $i - 1; while ($p >= 0 && is_array($toks[$p]) && in_array($toks[$p][0], [T_WHITESPACE, T_COMMENT], true)) $p--;
        $prev = $toks[$p] ?? null;
        if (is_array($prev) && in_array($prev[0], $skipPrev, true)) continue;
        if ($prev === '?' || $prev === '|' && false) {}
        if (is_array($prev) && $prev[0] === T_CASE) continue;
        if ($prev === ':' ) continue; // return type
        if ($prev === ',' && is_array($toks[$p-2] ?? null)) {}
        $toks[$i] = [T_CONSTANT_ENCAPSED_STRING, "'" . $w . "'", $t[2]]; $res[] = $f; $changed = true;
    }
    if ($changed) file_put_contents($f, implode('', array_map(fn ($t) => is_array($t) ? $t[1] : $t, $toks)));
}
echo count($res), " barewords quoted in ", count(array_unique($res)), " files\n";
