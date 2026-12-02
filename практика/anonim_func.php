<h1>Анонимные функции</h1>
<h2>Анонимные функции в коллбеках</h2>
<?php
$nums = [23, 7, 889, 4, 55];
$res = array_map(function($item){
    return $item ** 2;
} , $nums);
var_dump($res);
?>
<p>Отфильтруйте массив, чтобы в него попали числа меньше 30, используя анонимную функцию</p>
<?php
$res = array_filter($nums, function($item){
    return $item < 30;
});
var_dump($res);
?>
<h2>Анонимные функции как переменные</h2>
<?php
$func = function($a){
    return $a ** 3;
};
echo $func(3);
?>