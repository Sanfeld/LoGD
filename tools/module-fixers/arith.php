<?php
/**
 * Restore PHP 7 arithmetic on strings for old module code.
 *
 *   $a + $b            -> legacy_num($a) + legacy_num($b)
 *   -$x                -> -legacy_num($x)
 *   $x += expr         -> $x = legacy_num($x) + (expr)
 *   foo($y) * 2        -> legacy_num(foo($y)) * 2
 *
 * Only "primary" operands are wrapped (a variable with its [..] / -> / :: chain,
 * or a function/method call), so operator precedence never changes.
 * Literals, (parenthesised expressions), casts, array literals and calls to
 * functions that always return a number are left alone. "+" next to an array
 * literal (array union) is left alone. legacy_num() returns ints, floats,
 * arrays and objects unchanged, so array + array still works.
 *
 * Usage: php arith.php <root> [--dry]
 */
$root = $argv[1];
$dry = in_array('--dry', $argv, true);

const WS = [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT];
$numericFns = array_flip(['count', 'sizeof', 'strlen', 'intval', 'floatval', 'round', 'floor', 'ceil', 'abs',
    'max', 'min', 'rand', 'mt_rand', 'e_rand', 'r_rand', 'time', 'mktime', 'strtotime', 'array_sum', 'pow',
    'sqrt', 'db_num_rows', 'db_affected_rows', 'db_insert_id', 'legacy_num', 'microtime', 'date', 'ord',
    'array_product', 'log', 'exp', 'fmod', 'intdiv', 'bell_rand', 'mb_strlen', 'substr_count', 'random_int']);

function isWs($t): bool { return is_array($t) && in_array($t[0], WS, true); }

function prevSig(array $toks, int $i): int { $i--; while ($i >= 0 && isWs($toks[$i])) $i--; return $i; }
function nextSig(array $toks, int $i): int { $n = count($toks); $i++; while ($i < $n && isWs($toks[$i])) $i++; return $i; }

function matchBack(array $toks, int $i, string $open, string $close): int
{
    $d = 0;
    for (; $i >= 0; $i--) {
        $t = $toks[$i];
        if ($t === $close) $d++;
        elseif ($t === $open || ($open === '{' && is_array($t) && in_array($t[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) { $d--; if ($d === 0) return $i; }
    }
    return -1;
}

function matchFwd(array $toks, int $i, string $open, string $close): int
{
    $d = 0; $n = count($toks);
    for (; $i < $n; $i++) {
        $t = $toks[$i];
        if ($t === $open) $d++;
        elseif ($t === $close) { $d--; if ($d === 0) return $i; }
    }
    return -1;
}

/** Left operand ending at $end: returns [start, end, kind] kind in var|call|none */
function leftOperand(array $toks, int $end, array $numericFns): array
{
    $pos = $end; $start = -1; $hasCore = false; $isCall = false;
    while ($pos >= 0) {
        $t = $toks[$pos];
        if ($t === ']' || $t === '}') {
            $o = matchBack($toks, $pos, $t === ']' ? '[' : '{', $t);
            if ($o < 0) return [-1, -1, 'none'];
            $pos = prevSig($toks, $o);
            continue;
        }
        if ($t === ')') {
            $o = matchBack($toks, $pos, '(', ')');
            if ($o < 0) return [-1, -1, 'none'];
            $b = prevSig($toks, $o);
            $bt = $toks[$b] ?? null;
            if (is_array($bt) && in_array($bt[0], [T_STRING, T_VARIABLE, T_NAME_FULLY_QUALIFIED], true) || $bt === ']' || $bt === ')') {
                $pos = $b; $isCall = true; continue;
            }
            return [-1, -1, 'none']; // ( expression ) or cast
        }
        if (is_array($t) && $t[0] === T_VARIABLE) {
            $start = $pos; $hasCore = true;
            $b = prevSig($toks, $pos);
            if ($b >= 0 && $toks[$b] === '$') return [-1, -1, 'none']; // variable variable
            if ($b >= 0 && is_array($toks[$b]) && $toks[$b][0] === T_DOUBLE_COLON) { $pos = prevSig($toks, $b); continue; }
            break;
        }
        if (is_array($t) && in_array($t[0], [T_STRING, T_NAME_FULLY_QUALIFIED, T_STATIC], true)) {
            $b = prevSig($toks, $pos);
            if ($b >= 0 && is_array($toks[$b]) && in_array($toks[$b][0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON], true)) {
                $pos = prevSig($toks, $b); continue;
            }
            // function name (only if a call follows), or a constant/class
            $nx = nextSig($toks, $pos);
            if (($toks[$nx] ?? null) === '(') {
                if ($pos === prevSig($toks, $end + 1) && false) {}
                $lname = strtolower(ltrim($t[1], '\\'));
                if (isset($numericFns[$lname]) || in_array($lname, ['array', 'isset', 'empty', 'list'], true)) return [-1, -1, 'none'];
                $start = $pos; $hasCore = true; $isCall = true;
                if ($b >= 0 && is_array($toks[$b]) && $toks[$b][0] === T_NEW) return [-1, -1, 'none'];
                break;
            }
            return [-1, -1, 'none'];
        }
        return [-1, -1, 'none'];
    }
    if (!$hasCore || $start < 0) return [-1, -1, 'none'];
    // already wrapped: legacy_num( <operand> )
    $b = prevSig($toks, $start);
    if (($toks[$b] ?? null) === '(') {
        $bb = prevSig($toks, $b);
        if (is_array($toks[$bb] ?? null) && $toks[$bb][0] === T_STRING && strtolower($toks[$bb][1]) === 'legacy_num') return [-1, -1, 'none'];
    }
    // cast in front
    if (is_array($toks[$b] ?? null) && in_array($toks[$b][0], [T_INT_CAST, T_DOUBLE_CAST, T_BOOL_CAST, T_ARRAY_CAST], true)) return [-1, -1, 'none'];
    if (($toks[$b] ?? null) === '@') return [-1, -1, 'none'];
    if (($toks[$b] ?? null) === '&') return [-1, -1, 'none'];
    return [$start, $end, $isCall ? 'call' : 'var'];
}

/** Right operand starting at $start */
function rightOperand(array $toks, int $start, array $numericFns): array
{
    $n = count($toks);
    $t = $toks[$start] ?? null;
    if ($t === null) return [-1, -1, 'none'];
    $pos = $start; $isCall = false;
    if (is_array($t) && $t[0] === T_VARIABLE) {
        $nx0 = $start - 1;
    } elseif (is_array($t) && in_array($t[0], [T_STRING, T_NAME_FULLY_QUALIFIED], true)) {
        $nx = nextSig($toks, $pos);
        if (($toks[$nx] ?? null) !== '(') {
            // Class::method() / Class::$prop
            if (is_array($toks[$nx] ?? null) && $toks[$nx][0] === T_DOUBLE_COLON) { /* fall through to chain */ }
            else return [-1, -1, 'none'];
        } else {
            $lname = strtolower(ltrim($t[1], '\\'));
            if (isset($numericFns[$lname]) || in_array($lname, ['array', 'isset', 'empty', 'list', 'legacy_num'], true)) return [-1, -1, 'none'];
            $isCall = true;
        }
    } else {
        return [-1, -1, 'none'];
    }
    // extend the chain forward
    $end = $pos;
    while (true) {
        $nx = nextSig($toks, $end);
        $u = $toks[$nx] ?? null;
        if ($u === '[') { $c = matchFwd($toks, $nx, '[', ']'); if ($c < 0) return [-1, -1, 'none']; $end = $c; continue; }
        if ($u === '{' && is_array($toks[$end]) && $toks[$end][0] === T_VARIABLE && $nx === $end + 1) { $c = matchFwd($toks, $nx, '{', '}'); if ($c < 0) return [-1, -1, 'none']; $end = $c; continue; }
        if ($u === '(') { $c = matchFwd($toks, $nx, '(', ')'); if ($c < 0) return [-1, -1, 'none']; $end = $c; $isCall = true; continue; }
        if (is_array($u) && in_array($u[0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON], true)) {
            $m = nextSig($toks, $nx);
            if (is_array($toks[$m] ?? null) && in_array($toks[$m][0], [T_STRING, T_VARIABLE], true)) { $end = $m; continue; }
            return [-1, -1, 'none'];
        }
        if (is_array($u) && in_array($u[0], [T_INC, T_DEC], true)) return [-1, -1, 'none']; // $x++ as operand: leave
        break;
    }
    if (($toks[nextSig($toks, $end)] ?? null) === '=') return [-1, -1, 'none']; // assignment target
    return [$start, $end, $isCall ? 'call' : 'var'];
}

$binary = ['+', '-', '*', '/', '%'];
$compound = [T_PLUS_EQUAL => '+', T_MINUS_EQUAL => '-', T_MUL_EQUAL => '*', T_DIV_EQUAL => '/', T_MOD_EQUAL => '%'];
$unaryCtx = ['(', ',', '=', '[', '?', ':', ';', '{', '}', '+', '-', '*', '/', '%', '.', '<', '>', '!', '&', '|', '^', '~'];
$total = 0; $files = 0;

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $f = (string) $f;
    if (substr($f, -4) !== '.php') continue;
    $toks = token_get_all(file_get_contents($f));
    $n = count($toks);
    $pre = array_fill(0, $n, '');
    $post = array_fill(0, $n, '');
    $replace = [];
    $inStr = false; $count = 0;
    $wrapped = []; // start index => true, to avoid double wrapping
    for ($i = 0; $i < $n; $i++) {
        $t = $toks[$i];
        if ($t === '"' || $t === '`') { $inStr = !$inStr; continue; }
        if (is_array($t) && $t[0] === T_START_HEREDOC) { $inStr = true; continue; }
        if (is_array($t) && $t[0] === T_END_HEREDOC) { $inStr = false; continue; }
        if ($inStr) continue;

        $isBin = is_string($t) && in_array($t, $binary, true);
        $isPow = is_array($t) && $t[0] === T_POW;
        if ($isBin || $isPow) {
            $p = prevSig($toks, $i);
            $pt = $toks[$p] ?? null;
            $unary = ($t === '-' || $t === '+') && ($p < 0 || in_array($pt, $unaryCtx, true)
                || (is_array($pt) && in_array($pt[0], [T_RETURN, T_ECHO, T_PRINT, T_OPEN_TAG, T_DOUBLE_ARROW, T_IS_EQUAL, T_IS_NOT_EQUAL,
                    T_IS_IDENTICAL, T_IS_NOT_IDENTICAL, T_IS_SMALLER_OR_EQUAL, T_IS_GREATER_OR_EQUAL, T_BOOLEAN_AND, T_BOOLEAN_OR,
                    T_LOGICAL_AND, T_LOGICAL_OR, T_PLUS_EQUAL, T_MINUS_EQUAL, T_MUL_EQUAL, T_DIV_EQUAL, T_CONCAT_EQUAL, T_CASE,
                    T_COALESCE, T_SPACESHIP, T_INT_CAST, T_DOUBLE_CAST, T_STRING_CAST, T_POW], true)));
            if ($unary && $t === '+') continue;
            // array union: + next to array( or [
            if ($t === '+') {
                $q = nextSig($toks, $i); $qt = $toks[$q] ?? null;
                if ($qt === '[' || (is_array($qt) && $qt[0] === T_ARRAY)) continue;
                if ($pt === ']' ) { $o = matchBack($toks, $p, '[', ']'); $ob = prevSig($toks, $o); if ($ob < 0 || !(is_array($toks[$ob]) && in_array($toks[$ob][0], [T_VARIABLE, T_STRING], true)) && $toks[$ob] !== ']' && $toks[$ob] !== ')') continue; }
                if ($pt === ')') { $o = matchBack($toks, $p, '(', ')'); $ob = prevSig($toks, $o); if ($ob >= 0 && is_array($toks[$ob]) && $toks[$ob][0] === T_ARRAY) continue; }
            }
            if (!$unary) {
                [$ls, $le, $lk] = leftOperand($toks, $p, $numericFns);
                if ($lk !== 'none' && !isset($wrapped[$ls . ':' . $le])) { $pre[$ls] .= 'legacy_num('; $post[$le] = ')' . $post[$le]; $wrapped[$ls . ':' . $le] = 1; $count++; }
            }
            $q = nextSig($toks, $i);
            [$rs, $re, $rk] = rightOperand($toks, $q, $numericFns);
            if ($rk !== 'none' && !isset($wrapped[$rs . ':' . $re])) { $pre[$rs] .= 'legacy_num('; $post[$re] = ')' . $post[$re]; $wrapped[$rs . ':' . $re] = 1; $count++; }
            continue;
        }
        if (is_array($t) && isset($compound[$t[0]])) {
            $p = prevSig($toks, $i);
            [$ls, $le, $lk] = leftOperand($toks, $p, $numericFns);
            if ($lk !== 'var') continue; // only plain variables / array elements / properties
            // the right-hand side runs to ; , ) ] at depth 0
            $d = 0; $j = $i + 1; $tern = 0;
            for (; $j < $n; $j++) {
                $u = $toks[$j];
                if ($u === '(' || $u === '[' || $u === '{' || (is_array($u) && in_array($u[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) $d++;
                elseif ($u === ')' || $u === ']' || $u === '}') { if ($d === 0) break; $d--; }
                elseif (($u === ';' || $u === ',') && $d === 0) break;
                elseif ($u === '?' && $d === 0) $tern++;
                elseif ($u === ':' && $d === 0) { if ($tern === 0) break; $tern--; }
                elseif (is_array($u) && in_array($u[0], [T_LOGICAL_AND, T_LOGICAL_OR, T_LOGICAL_XOR, T_AS, T_DOUBLE_ARROW], true) && $d === 0) break;
                elseif (is_array($u) && $u[0] === T_CLOSE_TAG && $d === 0) break;
            }
            if ($j >= $n) continue;
            $lhs = '';
            for ($k = $ls; $k <= $le; $k++) $lhs .= is_array($toks[$k]) ? $toks[$k][1] : $toks[$k];
            $replace[$i] = '= legacy_num(' . $lhs . ') ' . $compound[$t[0]] . ' legacy_num(';
            $post[$j - 1] .= ')';
            $count++;
        }
    }
    if ($count === 0) continue;
    $out = '';
    for ($i = 0; $i < $n; $i++) {
        $txt = is_array($toks[$i]) ? $toks[$i][1] : $toks[$i];
        $out .= $pre[$i] . ($replace[$i] ?? $txt) . $post[$i];
    }
    $total += $count; $files++;
    if (!$dry) file_put_contents($f, $out);
}
fwrite(STDERR, "wrapped $total operands in $files files" . ($dry ? ' (dry)' : '') . "\n");
