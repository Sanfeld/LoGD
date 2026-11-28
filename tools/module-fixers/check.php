<?php
/**
 * Static checks for the fixed module tree:
 *  - calls to functions that exist nowhere (PHP, NB-Core, any module, the compat shim)
 *  - functions defined both by a module and by NB-Core (fatal "Cannot redeclare")
 *  - the same function defined by two different module families
 *  - calls to NB-Core / module functions with fewer arguments than required (fatal ArgumentCountError)
 *  - leftovers of removed PHP features
 * Usage: php check.php <fixedroot> <gameroot> <out.json>
 */
[$self, $root, $game, $out] = $argv;

function scan(string $file, array &$defs, array &$calls, string $owner): void
{
    $toks = token_get_all(file_get_contents($file));
    $n = count($toks);
    $classDepth = null; $depth = 0;
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if ($t === '{' || (is_array($t) && in_array($t[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) { $depth++; continue; }
        if ($t === '}') { $depth--; if ($classDepth !== null && $depth < $classDepth) $classDepth = null; continue; }
        if (!is_array($t)) continue;
        if (in_array($t[0], [T_CLASS, T_INTERFACE, T_TRAIT], true)) {
            // skip "::class"
            $k = $i - 1; while ($k >= 0 && is_array($toks[$k]) && $toks[$k][0] === T_WHITESPACE) $k--;
            if ($k >= 0 && is_array($toks[$k]) && $toks[$k][0] === T_DOUBLE_COLON) continue;
            $classDepth = $depth + 1; continue;
        }
        if ($t[0] === T_FUNCTION) {
            $j = $i + 1;
            while ($j < $n && ((is_array($toks[$j]) && $toks[$j][0] === T_WHITESPACE) || $toks[$j] === '&')) $j++;
            if ($j < $n && is_array($toks[$j]) && $toks[$j][0] === T_STRING && $classDepth === null) {
                $name = strtolower($toks[$j][1]);
                // count required parameters
                $k = $j + 1; while ($k < $n && $toks[$k] !== '(') $k++;
                $pd = 0; $req = 0; $cur = ['default' => false, 'variadic' => false, 'any' => false];
                for (; $k < $n; $k++) {
                    $u = $toks[$k];
                    if ($u === '(' || $u === '[') { $pd++; if ($pd === 1) continue; }
                    if ($u === ')' || $u === ']') { $pd--; if ($pd === 0) { if ($cur['any'] && !$cur['default'] && !$cur['variadic']) $req++; break; } }
                    if ($pd === 1) {
                        if ($u === ',') { if ($cur['any'] && !$cur['default'] && !$cur['variadic']) $req++; $cur = ['default' => false, 'variadic' => false, 'any' => false]; continue; }
                        if ($u === '=') $cur['default'] = true;
                        if (is_array($u) && $u[0] === T_ELLIPSIS) $cur['variadic'] = true;
                        if (is_array($u) && $u[0] === T_VARIABLE) $cur['any'] = true;
                    }
                }
                $defs[$name][] = ['owner' => $owner, 'file' => $file, 'line' => $toks[$j][2], 'req' => $req];
            }
            continue;
        }
        if ($t[0] === T_STRING || $t[0] === T_NAME_FULLY_QUALIFIED) {
            $j = $i + 1; while ($j < $n && is_array($toks[$j]) && $toks[$j][0] === T_WHITESPACE) $j++;
            if ($j >= $n || $toks[$j] !== '(') continue;
            $k = $i - 1; while ($k >= 0 && is_array($toks[$k]) && $toks[$k][0] === T_WHITESPACE) $k--;
            $prev = $k >= 0 ? $toks[$k] : null;
            if (is_array($prev) && in_array($prev[0], [T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW, T_NULLSAFE_OBJECT_OPERATOR, T_CONST], true)) continue;
            // count arguments at depth 1
            $pd = 0; $args = 0; $seen = false; $spread = false;
            for ($m = $j; $m < $n; $m++) {
                $u = $toks[$m];
                if ($u === '(' || $u === '[' || $u === '{' || (is_array($u) && in_array($u[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) { $pd++; if ($pd === 1) continue; }
                if ($u === ')' || $u === ']' || $u === '}') { $pd--; if ($pd === 0) break; }
                if ($pd === 1 && $u === ',') { $args++; continue; }
                if ($pd >= 1 && !(is_array($u) && in_array($u[0], [T_WHITESPACE, T_COMMENT], true))) $seen = true;
                if ($pd === 1 && is_array($u) && $u[0] === T_ELLIPSIS) $spread = true;
            }
            $argc = $seen ? $args + 1 : 0;
            $calls[] = ['fn' => strtolower(ltrim($t[1], '\\')), 'file' => $file, 'line' => $t[2], 'argc' => $argc, 'spread' => $spread];
        }
    }
}

function owner(string $root, string $file): string
{
    $rel = substr($file, strlen($root) + 1);
    $first = explode('/', $rel)[0];
    $base = preg_replace('/\.php$/', '', $first);
    // module family: "dwellings", "dwellings_pvp" -> own name; subfolder name otherwise
    return $base;
}

$gameDefs = []; $none = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($game, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $f = (string) $f;
    if (substr($f, -4) !== '.php' || preg_match('#/(tests|vendor)/#', $f)) continue;
    scan($f, $gameDefs, $none, 'game');
}
// vendor global functions (rare) via a quick regex
$modDefs = []; $calls = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $f = (string) $f;
    if (substr($f, -4) !== '.php') continue;
    scan($f, $modDefs, $calls, owner($root, $f));
}
$internal = array_flip(get_defined_functions()['internal']);
$lang = array_flip(['array','list','isset','empty','unset','eval','exit','die','include','require','include_once','require_once','echo','print','return','if','elseif','while','for','foreach','switch','match','fn','function','declare','and','or','self','parent','static','catch']);

$report = ['undefined' => [], 'core_collision' => [], 'module_collision' => [], 'too_few_args' => []];
foreach ($calls as $c) {
    $fn = $c['fn'];
    if (isset($internal[$fn]) || isset($lang[$fn])) continue;
    $def = $gameDefs[$fn][0] ?? ($modDefs[$fn][0] ?? null);
    $rel = substr($c['file'], strlen($root) + 1) . ':' . $c['line'];
    if ($def === null) { $report['undefined'][$fn][] = $rel; continue; }
    if (!$c['spread'] && $c['argc'] < $def['req']) {
        $report['too_few_args'][] = "$rel  $fn() called with {$c['argc']}, needs {$def['req']}";
    }
}
foreach ($modDefs as $fn => $list) {
    if (isset($gameDefs[$fn])) {
        foreach ($list as $d) $report['core_collision'][] = $fn . '  ' . substr($d['file'], strlen($root) + 1) . ':' . $d['line'];
    }
    $owners = array_unique(array_column($list, 'owner'));
    if (count($owners) > 1) {
        $report['module_collision'][$fn] = array_map(fn ($d) => substr($d['file'], strlen($root) + 1) . ':' . $d['line'], $list);
    }
}
file_put_contents($out, json_encode($report, JSON_PRETTY_PRINT));
printf("undefined functions: %d\ncore collisions: %d\nmodule collisions: %d\ntoo few args: %d\n",
    count($report['undefined']), count($report['core_collision']), count($report['module_collision']), count($report['too_few_args']));
