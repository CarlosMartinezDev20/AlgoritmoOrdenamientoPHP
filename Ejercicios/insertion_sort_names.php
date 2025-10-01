<?php
// Insertion Sort ASC para nombres (case-insensitive, estable), ideal para listas pequeñas o casi ordenadas.
declare(strict_types=1);

// Datos de ejemplo
$nombres = ["María", "andrés", "zoe", "Álvaro", "ana", "Zoe", "ángel"];

function insertionSortNames(array $arr): array {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $actual = $arr[$i];
        $j = $i - 1;

        // Comparamos en minúsculas para no distinguir mayúsculas/minúsculas
        $actNorm = mb_strtolower($actual, 'UTF-8');

        while ($j >= 0 && mb_strtolower($arr[$j], 'UTF-8') > $actNorm) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        // Insertar el elemento en su posición
        $arr[$j + 1] = $actual;
    }
    return $arr;
}

function p(array $a): void { echo "[" . implode(", ", $a) . "]\n"; }

// Demostración
echo "Antes:  "; p($nombres);
$ordenado = insertionSortNames($nombres);
echo "Después:"; p($ordenado);
