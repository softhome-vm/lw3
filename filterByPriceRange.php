<?php

declare(strict_types=1);

function filterByPriceRange(array $products, float $min, float $max): array
{
    $result = [];

    foreach ($products as $product) {
        if (!isset($product['price'])) {
            continue;
        }

        $price = (float) $product['price'];

        if ($price >= $min && $price <= $max) {
            $result[] = $product;
        }
    }

    return $result;
}

const MAX_PRODUCTS = 20;

$count = (int) readline("Сколько товаров (макс. " . MAX_PRODUCTS . ")? ");
if ($count < 0) {
    $count = 0;
}
if ($count > MAX_PRODUCTS) {
    $count = MAX_PRODUCTS;
}

$products = [];

for ($i = 0; $i < $count; $i++) {
    $name = trim(readline("Название #" . ($i + 1) . ": "));
    $price = (float) readline("Цена #" . ($i + 1) . ": ");
    $products[] = ['name' => $name, 'price' => $price];
}

$min = (float) readline("Минимальная цена: ");
$max = (float) readline("Максимальная цена: ");

if ($min > $max) {
    [$min, $max] = [$max, $min];
}

$filtered = filterByPriceRange($products, $min, $max);
echo "Товары в диапазоне:" . PHP_EOL;
foreach ($filtered as $item) {
    echo $item['name'] . " - " . $item['price'] . PHP_EOL;
}
