<?php


//user-defined funcions
//function sum123( $a, $b) {
//     return $a + $b;
//}

// echo sum123 (5,3);

//built - in functions

//$str = "Hello, Websys";
//echo strlen($str);

function calculate( $a, $b, $command): mixed {
    switch($command){
        case 'add':
            return $a + $b;
        case 'subtract':
            return $a + $b;
        default:
            return"invalid operation";
        }
}

echo calculate(a: 10, b: 20, command: 'add');
echo "\n";
echo calculate(a: 50, b: 70, command:) 'subtract');

//echo sum123(5, 3);
?>