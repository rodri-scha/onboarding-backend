<?php

function validateNumberByLuhnAlgorithm(string $number) {
    $length = strlen($number);
    $index = 1;
    $sum = 0;
    while ($index <= $length) {
        if (($index % 2 ) == 0) {
            $aux = (int)$number[$length - $index] * 2;
            $sum += $aux > 10 ? 1 + $aux % 10 : $aux;
        }
        else {
            $sum += (int)$number[$length - $index];
        }
        $index++;
    }
    return ($sum % 10) == 0;
}
$number = "349308";

echo validateNumberByLuhnAlgorithm($number) ? "Is a valid number" : "Is not a valid number";
