<?php
// Merge Sort ASC para palabras (orden alfabético, case-insensitive, soporte UTF-8)

// Sugerencia: usar UTF-8 en todo el archivo
declare(strict_types=1);

// Datos de ejemplo
$palabras = ["perro", "Árbol", "zorro", "avión", "MESA", "canción", "niño", "árbol"];

// Comparación case-insensitive con soporte acentos
function cmp_ci(string $a, string $b): int {
    // Normalizamos a minúscula en UTF-8 (no establece orden por acentos/locale, pero es suficiente)
    $la = mb_strtolower($a, 'UTF-8');
    $lb = mb_strtolower($b, 'UTF-8');
    if ($la === $lb) return 0;
    return ($la < $lb) ? -1 : 1;
}

function merge(array $left, array $right): array {
    $i = $j = 0;
    $res = [];
    while ($i < count($left) && $j < count($right)) {
        // Estable: enviamos primero el de la izquierda cuando son "iguales"
        if (cmp_ci($left[$i], $right[$j]) <= 0) {
            $res[] = $left[$i++];
        } else {
            $res[] = $right[$j++];
        }
    }
    // Anexar remanentes
    while ($i < count($left))  { $res[] = $left[$i++]; }
    while ($j < count($right)) { $res[] = $right[$j++]; }
    return $res;
}

function mergeSortWords(array $arr): array {
    $n = count($arr);
    if ($n < 2) return $arr;
    $mid = intdiv($n, 2);
    $left  = array_slice($arr, 0, $mid);
    $right = array_slice($arr, $mid);
    return merge(mergeSortWords($left), mergeSortWords($right));
}

function p(array $a): void { echo "[" . implode(", ", $a) . "]\n"; }

// Demostración
echo "Antes:  "; p($palabras);
$ordenado = mergeSortWords($palabras);
echo "Después:"; p($ordenado);
