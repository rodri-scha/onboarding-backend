<?php

function validatePassword(string $password) {
    if (strlen($password) < 2)
        return false;
    $passwordWithoutSpaces = str_replace(' ', '', $password);
    if (preg_match("/^[A-Za-z0-9]+$/", $passwordWithoutSpaces))
        return true;
    return false;
}

$password = "Hello1234";
if (validatePassword($password)) {
    echo "The password is valid\n";
}
else {
    echo "The password is invalid\n";
}