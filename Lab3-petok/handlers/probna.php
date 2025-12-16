<?php

//$numbers = range(1,10,1);
//foreach ($numbers as $number) {
//    echo $number;
//
//}


//$numbers = [1,2,3];
//$next = next($numbers);
//echo $next;
//echo prev($numbers);

//$text = "Hello world!How are you?\nI am fine.";
//
////echo nl2br($text);
//
//$output = lcfirst($text);
//echo $output;

$safeText = "O'Reilly";
$originalText = addslashes($safeText);

echo $originalText;
