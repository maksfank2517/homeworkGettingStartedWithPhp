<?php 
// Задание 2
echo 'Файл: ' . __FILE__ . ' Строка: ' . __LINE__ ."\n\n";

$multiline = <<<EOT
Это многострочная
переменная, созданная
с использованием heredoc
синтаксиса.
EOT;

echo $multiline . "\n\n";


$first = 'Домашнее задание';
$second = 'для Netology';

echo "{$first} Знакомство с PHP {$second}\n\n";


//Задание 3
$variable = 3.14;
// $variable = 3;
// $variable = 'one';
// $variable = true;
// $variable = null;
// $variable = [];

//  Ваш программный код, в котором переменной $type
//  присваивается одно из значений: bool, float, 
//  int, string, null или other


if(is_bool($variable)) {
    $type = 'bool';
} elseif(is_float($variable)) {
    $type = 'float';
} elseif(is_int($variable)) {
    $type = 'int';
} elseif(is_string($variable)) {
    $type = 'string';
} elseif(is_null($variable)) {
    $type = 'null';
} else {
    $type = 'other';
}


echo "type is $type";
?>