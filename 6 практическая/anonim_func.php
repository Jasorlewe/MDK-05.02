<h2>Задание 1</h2>
<?php
$nums = [2, 43, 0, 5, 77, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

$res = array_filter($nums, function($item){
    if ($item % 2 == 0){
        return $item;
    };
});
var_dump($res);
?>
<h2>Задание 2</h2>
<?php
$nums = [2, 43, 4, 5, 77, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

$res = array_map(function($item){
    return $item ** 3;
} , $nums);
echo 'Результат';
var_dump($res);
?>
<h2>Задание 3</h2>
<?php
$nums = [2, 32, 10, 10, 76, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums);

echo '<br>Среднее арифметическое: ';
$sum = array_reduce($nums, function($carry, $item){
    return $carry + $item;
}, 0);
$avarage = $sum/count($nums);
var_dump($avarage);

echo '<br>Среднее геометрическое: ';
$pro = array_reduce($nums, function($carry, $item){
    return $carry * $item;
}, 1);
$avarage = $pro**(1/count($nums));
var_dump($avarage);
?>
<h2>Задание 4</h2>
<?php
$students = [
['name' => 'Вася', 'birth' => 2005, 'height'=> 175],
['name' => 'Саша', 'birth' => 2008, 'height' => 180],
['name' => 'Лёша', 'birth' => 2009, 'height' => 167]
];
$res = array_filter($students, function($student){
    return $student ['height'] > 170;
    }
);

echo 'Количество студентов выше 170: ' . count($res) . '<br>';
echo 'Список студентов выше 170: ';
echo implode(', ', array_column($res, 'name')); //array_column — Возвращает массив значений одного столбца входного массива
?>
<h2>Задание 5</h2>
<?php
$nums = [2, -43, 0, 5, -77, 0, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';

$resPlus = array_filter($nums, fn($item) => $item > 0);
$resMinus = array_filter($nums, fn($item) => $item < 0);
$resNull = array_filter($nums, fn($item) => $item == 0);

echo 'Положительные числа массива: ';
var_dump($resPlus);
echo '<br>Отрицательные числа массива: ';
var_dump($resMinus);
echo '<br>Нули массива: ';
var_dump($resNull);
?>
<h2>Задание 6</h2>
<?php
$nums = [2, 32, 10, 10, 76, 8];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';
$k = 10;
$resPlus = array_filter($nums, fn($item) => $item > $k);
$resMinus = array_filter($nums, fn($item) => $item < $k);
$resNull = array_filter($nums, fn($item) => $item == $k);

echo 'Числа массива больше k: ';
var_dump($resPlus);
echo '<br>Числа массива меньше k: ';
var_dump($resMinus);
echo '<br>Числа массива равные k: ';
var_dump($resNull);
?>
<h2>Задание 7</h2>
<?php
$nums = [2, 32, 10, 20, 76, 8, 35, 150, 45];
echo 'Исходный массив: ';
echo implode(', ', $nums); echo '<br>';
$m = 5;
$l = 5;
$n = 50;
$res = array_filter($nums, fn($item) => ($item%$m==0) and ($item>=$l) and ($item<=$n));

echo "Условия: M = $m, L = $l, N = $n";
echo '<br>Числа массива кратных M и заключенных в промежутке между L и N: ';
var_dump($res);
?>