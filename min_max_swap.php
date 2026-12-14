<?php
// Практикалық жұмыс: массивтегі минимум мен максимумды табу және кілттері бойынша ауыстыру

// 1-қадам: бастапқы массив
$array = [1, 0, 6, 9, 4, 5, 2, 3, 8, 7];

echo "<pre>";
echo "Бастапқы массив:\n";
print_r($array);

// Экстремумдарды бастапқы инициализациялау: бірінші элемент пен оның кілті (0)
$min = $array[0];
$max = $array[0];
$min_index = 0;
$max_index = 0;

// 2-қадам: массивті foreach арқылы аралау
foreach ($array as $key => $value) {
    if ($min > $value) {
        $min = $value;
        $min_index = $key;
    }
    if ($max < $value) {
        $max = $value;
        $max_index = $key;
    }
}

echo "\nМинимум: $min (кілті: $min_index)\n";
echo "Максимум: $max (кілті: $max_index)\n";

// 3-қадам: $temp көмегімен кілттері бойынша ауыстыру
$temp = $array[$min_index];
$array[$min_index] = $array[$max_index];
$array[$max_index] = $temp;

// 4-қадам: нәтижені шығару
echo "\nАуыстырудан кейінгі массив:\n";
print_r($array);
echo "</pre>";
