<?php

function greet($name) {
    return "Hello, " . $name . "!";
}

function add($a, $b) {
    return $a + $b;
}   

function multiply($a, $b) {
    return $a * $b;
}     

function fibbonaci($n) {
    if ($n <= 0) {
        return 0;
    } elseif ($n == 1) {
        return 1;
    } else {
        return fibbonaci($n - 1) + fibbonaci($n - 2);
    }
}
