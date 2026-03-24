<?php

declare(strict_types=1);

function mergeUnique(array $a, array $b): array
{
    $result = [];

    foreach ($a as $value) {
        if (!containsStrict($result, $value)) {
            $result[] = $value;
        }
    }

    foreach ($b as $value) {
        if (!containsStrict($result, $value)) {
            $result[] = $value;
        }
    }

    return $result;
}

function containsStrict(array $items, mixed $target): bool
{
    foreach ($items as $item) {
        if ($item === $target) {
            return true;
        }
    }

    return false;
}

const MAX_SIZE = 20;

$sizeA = (int) readline("Размер первого массива (макс. " . MAX_SIZE . "): ");
if ($sizeA < 0) {
    $sizeA = 0;
}
if ($sizeA > MAX_SIZE) {
    $sizeA = MAX_SIZE;
}

$a = [];
for ($i = 0; $i < $sizeA; $i++) {
    $a[] = trim(readline("Элемент A[" . $i . "]: "));
}

$sizeB = (int) readline("Размер второго массива (макс. " . MAX_SIZE . "): ");
if ($sizeB < 0) {
    $sizeB = 0;
}
if ($sizeB > MAX_SIZE) {
    $sizeB = MAX_SIZE;
}

$b = [];
for ($i = 0; $i < $sizeB; $i++) {
    $b[] = trim(readline("Элемент B[" . $i . "]: "));
}

$result = mergeUnique($a, $b);
echo "Результат: " . implode(' ', $result) . PHP_EOL;
