<?php
//1 задание
$products = [ //10 товаров в 4 категориях: сумки, чемоданы, рюкзаки, кошельки
    [
        'name' => 'Сумка женская кожаная Milan',
        'category' => 'Сумки',
        'price' => 5990,
        'brand' => 'Fabio Bruno',
        'imageUrl' => '7 pract/1 ex/products/images.jpg',
        'stock' => true,
        'offer' => 'Скидка 20% на первую покупку',
    ],
    [
        'name' => 'Сумка мужская через плечо Urban',
        'category' => 'Сумки',
        'price' => 3450,
        'brand' => 'Tiding',
        'imageUrl' => '',
        'stock' => true,
        'offer' => '7 pract/1 ex/products/22a0317e21dd88be6b1cf5b0a4nb--sumki-i-aksessuary-muzhskaya-sumka-kozhanaya-urban-br-cherez-.jpg',
    ],
    [
        'name' => 'Сумка спортивная Travel Pro',
        'category' => 'Сумки',
        'price' => 4200,
        'brand' => 'Rockland',
        'imageUrl' => '7 pract/1 ex/products/2502a2a353571618df9a8994999510dfee6e420d.webp',
        'stock' => false,
        'offer' => 'Подарок при покупке от 5000 ₽',
    ],
    [
        'name' => 'Чемодан пластиковый spinner 65 см',
        'category' => 'Чемоданы',
        'price' => 12990,
        'brand' => 'American Tourister',
        'imageUrl' => '7 pract/1 ex/products/echolac_pw005_24_forza_m_spinner_65sm_pine_green_1.jpg',
        'stock' => true,
        'offer' => 'Скидка 30%',
    ],
    [
        'name' => 'Чемодан тканевый 55 см',
        'category' => 'Чемоданы',
        'price' => 8700,
        'brand' => 'Samsonite',
        'imageUrl' => '7 pract/1 ex/products/7365123981.jpg',
        'stock' => true,
        'offer' => '',
    ],
    [
        'name' => 'Чемодан-кейс 20 см cabin',
        'category' => 'Чемоданы',
        'price' => 11500,
        'brand' => 'Rimowa',
        'imageUrl' => '7 pract/1 ex/products/50662137-60b6-40c9-a570-f622682eec2e-750x938.webp',
        'stock' => false,
        'offer' => '',
    ],
    [
        'name' => 'Рюкзак городской Canvas 20 л',
        'category' => 'Рюкзаки',
        'price' => 2790,
        'brand' => 'Herschel',
        'imageUrl' => '7 pract/1 ex/products/orig.webp',
        'stock' => true,
        'offer' => '2 по цене 1',
    ],
    [
        'name' => 'Рюкзак для ноутбука 15,6"',
        'category' => 'Рюкзаки',
        'price' => 4990,
        'brand' => 'Targus',
        'imageUrl' => '7 pract/1 ex/products/9lzph6s4ewfqc7n23nt6hq13jlne2czg.jpg',
        'stock' => true,
        'offer' => '',
    ],
    [
        'name' => 'Кошелёк женский из экокожи Slim',
        'category' => 'Кошельки',
        'price' => 1590,
        'brand' => 'Fabio Bruno',
        'imageUrl' => '7 pract/1 ex/products/37gnaxgd2yiowooc0804cwkkkks0sw.jpg',
        'stock' => true,
        'offer' => 'Скидка 15% по промокоду',
    ],
    [
        'name' => 'Кошелёк мужской кожаный Classic',
        'category' => 'Кошельки',
        'price' => 2450,
        'brand' => 'Tiding',
        'imageUrl' => '7 pract/1 ex/products/images (1).jpg',
        'stock' => true,
        'offer' => '',
    ],
];
//конец 1 задания

//2 задание
$outputLines = array_map(function ($product) {
    return "{$product['name']} - {$product['category']} - {$product['brand']} {$product['price']}р";
}, $products);

echo implode('<br>', $outputLines);
//конец 2  задания

//3 задание
//заголовки
$headers = ['Наименование', 'Категория', 'Бренд', 'Цена'];

//собирает заголовок
$table = '<table border="1" cellpadding="8">';
$table .= '<tr>' . implode('', array_map(fn($h) => "<th>$h</th>", $headers)) . '</tr>';

//каждая строка — результат array_map над массивом товаров
$rows = array_map(function ($product) {
    return '<tr>'
        . "<td>{$product['name']}</td>"
        . "<td>{$product['category']}</td>"
        . "<td>{$product['brand']}</td>"
        . "<td>{$product['price']}р</td>"
        . '</tr>';
}, $products);

$table .= implode('', $rows);
$table .= '</table>';

echo $table;
//конец 3 задания

//4 задание

    $c = 'сумки';
    $category = array_map(function($product){
    if ;
    })

?>