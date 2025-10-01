<?php
// Bubble Sort DESC (mayor → menor) para números
// Maneja duplicados y negativos sin cambios extra (comparación numérica).

declare(strict_types=1);

// Datos de ejemplo (incluye duplicados y negativos)
$nums = [5, -1, 3, 3, 10, 0, -7, 10, 2];

// --- Algoritmo: Bubble Sort descendente ---
function bubbleSortDesc(array $arr): array {
    $n = count($arr);
    if ($n < 2) return $arr;

    $swapped = true;
    // i pasadas; cada pasada "burbujea" el mayor hacia el principio (como es descendente)
    for ($i = 0; $i < $n - 1 && $swapped; $i++) {
        $swapped = false;
        for ($j = 0; $j < $n - 1 - $i; $j++) {
            // Descendente: si el actual es menor que el siguiente, intercambiamos
            if ($arr[$j] < $arr[$j + 1]) {
                [$arr[$j], $arr[$j + 1]] = [$arr[$j + 1], $arr[$j]];
                $swapped = true;
            }
        }
    }
    return $arr;
}

// Utilidad para imprimir bonito
function p(array $a): void { echo "[" . implode(", ", $a) . "]\n"; }

// Demostración
echo "Antes:  "; p($nums);
$ordenado = bubbleSortDesc($nums);
echo "Después:"; p($ordenado);
