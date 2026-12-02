<h2>Задание 1</h2>
<?php
$nums = [2, 43, 0, 5, 77, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

$zeroIndex = array_search(0, $nums); //ищет позицию нуля
$result = array_slice($nums, 0, $zeroIndex + 1); //берёт элементы с начала до нуля включительно
//array_slice выбирает срез массива
echo 'Результат: ';
var_dump($result);
?>
<h2>Задание 2</h2>
<?php
$nums = [2, 43, 1, 5, 77, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

echo 'Произведение чисел массива через array_product: ' . array_product($nums) . '<br>'; //array_product вычисляет произведение всех символов массива
//альтернатива через array_reduce:
$product = array_reduce($nums, function ($carry, $item) {return $carry * $item;}, 1); // (массив, функция($carry накапливает; $item - обробатываемое значение массива), 1 - начальное значение $carry)
echo 'Произведение чисел массива через array_reduce: ' . $product;
?>
<h2>Задание 3</h2>
<?php
$nums = [2, 43, 1, 5, 77, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

$minIndex = array_search(min($nums), $nums); //функция (min) внутри функции (array_search) выполняется в первую очередь
$maxIndex = array_search(max($nums), $nums);

[$nums[$minIndex], $nums[$maxIndex]] = [$nums[$maxIndex], $nums[$minIndex]]; //меняет местами значения по индексам (1 и 77)

echo 'Результат: ';
echo implode(', ', $nums); //implode объединяет элементы массива в строку
?>
<h2>Задание 4</h2>
<?php
$nums = [0, 43, 0, 5, 77, 0];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';
$zeroIndexes = array_keys($nums, 0); //array_keys — Возвращает все или некоторое подмножество ключей массива (массив, что ищет)

echo 'Результат: ';
echo implode(', ', $zeroIndexes);
?>
<h2>Задание 5</h2>
<?php
$nums = [0, 43, 0, 5, 77, 0];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

//оставляет только те элементы, которые НЕ равны 0
$nums = array_filter($nums, function($value) {
    return $value !== 0;
});

$nums = array_values($nums); //array_values — Возвращает значения массива.  в данном случае нужен, чтобы поменять индексы для порядка после array_filter

echo 'Результат: ';
echo implode(', ', $nums);
?>
<h2>Задание 6</h2>
<?php
$nums = [0 => 2, 4 => 43, 12 => 0, 3 => 5, 8 => 77, 9 => 8];
echo 'Исходный массив: ';
var_dump($nums); echo '<br>';
$nums = array_values($nums);

echo 'Результат: ';
var_dump($nums);

echo "<br>Массив из 4 задания: ";
var_dump($zeroIndexes);

$zeroIndexes = array_values($zeroIndexes);
echo '<br>Результат: ';
var_dump($zeroIndexes);
?>