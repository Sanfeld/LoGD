<?php
/**
 * PHP 8 fixer for old LoGD modules. Usage:
 *   php -d short_open_tag=1 fix.php <root> <corelibdir>
 *
 * Per file (tokenizer based, so strings and comments are never touched):
 *  1. "<?" short open tags  -> "<?php"
 *  2. $a{0} / $a[1]{2} / $o->p{0} curly offsets -> square brackets
 *  3. implode($array, "glue") (removed argument order) -> implode("glue", $array)
 *  4. require/include "lib/X.php" where X only exists in the old modules/lib
 *     -> "modules/lib/X.php" (the game's own lib/ is never touched)
 * Writes a log line per change to STDOUT.
 */

$root = rtrim($argv[1], '/');
$coreLib = rtrim($argv[2], '/');
$oldLib = $root . '/lib';

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
$stats = ['short' => 0, 'curly' => 0, 'implode' => 0, 'libpath' => 0, 'files' => 0];

foreach ($it as $file) {
    $path = (string) $file;
    if (substr($path, -4) !== '.php') {
        continue;
    }
    $rel = substr($path, strlen($root) + 1);
    $orig = file_get_contents($path);
    $code = $orig;
    $changes = [];

    // Only files that really use short tags are tokenized with short tags on,
    // so a "<?xml" in another file's HTML is never mistaken for PHP.
    $hasShort = (bool) preg_match('/<\?(?!php\b|=|xml)/i', $code);

    $tokens = $hasShort ? token_get_all($code) : token_get_all(str_replace('<?xml', "<\x01?xml", $code));
    if (!$hasShort) {
        // restore the placeholder inside tokens
        foreach ($tokens as &$t) {
            if (is_array($t)) { $t[1] = str_replace("<\x01?xml", '<?xml', $t[1]); }
            else { $t = str_replace("<\x01?xml", '<?xml', $t); }
        }
        unset($t);
    }

    $n = count($tokens);
    $text = [];
    for ($i = 0; $i < $n; $i++) {
        $text[$i] = is_array($tokens[$i]) ? $tokens[$i][1] : $tokens[$i];
    }

    // 1. short open tags
    for ($i = 0; $i < $n; $i++) {
        $t = $tokens[$i];
        if (is_array($t) && $t[0] === T_OPEN_TAG && !preg_match('/^<\?php/i', $t[1])) {
            $rest = substr($t[1], 2);
            $text[$i] = '<?php' . ($rest === '' ? ' ' : $rest);
            $changes[] = 'short-tag line ' . $t[2];
            $stats['short']++;
        }
    }

    // 2. curly brace offsets: {  directly after a variable, ']' or a property name
    for ($i = 1; $i < $n; $i++) {
        if ($tokens[$i] !== '{') {
            continue;
        }
        $p = $tokens[$i - 1];
        $isOffset = false;
        if (is_array($p) && $p[0] === T_VARIABLE) {
            $isOffset = true;
        } elseif ($p === ']') {
            $isOffset = true;
        } elseif (is_array($p) && $p[0] === T_STRING && $i >= 2 && is_array($tokens[$i - 2])
            && in_array($tokens[$i - 2][0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR], true)) {
            $isOffset = true;
        }
        if (!$isOffset) {
            continue;
        }
        // find the matching close brace
        $depth = 0;
        for ($j = $i; $j < $n; $j++) {
            $tok = $tokens[$j];
            if ($tok === '{' || (is_array($tok) && in_array($tok[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
                $depth++;
            } elseif ($tok === '}') {
                $depth--;
                if ($depth === 0) {
                    break;
                }
            }
        }
        if ($j < $n) {
            $text[$i] = '[';
            $text[$j] = ']';
            $line = is_array($p) ? $p[2] : '?';
            $changes[] = 'curly-offset line ' . $line;
            $stats['curly']++;
        }
    }

    $code = implode('', $text);

    // 3. implode(array, glue) -> implode(glue, array), only the unambiguous form
    $code = preg_replace_callback(
        '/\bimplode\s*\(\s*(\$[A-Za-z_][A-Za-z0-9_]*(?:\[[^\]\)]*\])*)\s*,\s*("[^"\\\\]*"|\'[^\'\\\\]*\')\s*\)/',
        function ($m) use (&$changes, &$stats) {
            $changes[] = 'implode-order';
            $stats['implode']++;
            return 'implode(' . $m[2] . ', ' . $m[1] . ')';
        },
        $code
    );

    // 4. lib/ paths that only exist in the old modules/lib
    $code = preg_replace_callback(
        '/\b(require|require_once|include|include_once)(\s*\(?\s*)(["\'])lib\/([A-Za-z0-9_\/\.\-]+\.php)\3/',
        function ($m) use ($coreLib, $oldLib, &$changes, &$stats) {
            $name = $m[4];
            $inOld = is_file($oldLib . '/' . $name) || $name === 'donator.php';
            $inCore = is_file($coreLib . '/' . $name);
            if ($inOld && !$inCore) {
                $changes[] = 'lib-path ' . $name;
                $stats['libpath']++;
                return $m[1] . $m[2] . $m[3] . 'modules/lib/' . $name . $m[3];
            }
            return $m[0];
        },
        $code
    );

    if ($code !== $orig) {
        file_put_contents($path, $code);
        $stats['files']++;
        echo $rel, ': ', implode(', ', array_unique($changes)), "\n";
    }
}
fwrite(STDERR, json_encode($stats) . "\n");
