<h2>Задание 1</h2>
<?php
$nums = [2, 43, 0, 5, 77, 8];
$res = array_filter($nums, function($item){
    if ($item % 2 == 0){
        return $item;
    };
});
var_dump($res);
?>