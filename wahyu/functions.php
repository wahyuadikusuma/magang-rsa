<?php

function helloWorld() {
    echo "Hello, World!";
}

function helloNopall() {
    echo "Hello, I'm `Nopall`";
}

function greet($name) {
    return "Hello, " . $name . "!";
}

function farewell($name) {
    return "Goodbye, " . $name . "!";
}

function welcome($name) {
    return "Welcome, " . $name . "!";

}

function add($a, $b) {
    return $a + $b;
}   

function multiply($a, $b) {
    return $a * $b;
}     
function simmyGreet($buah) {
    return "Kabar gembira untuk kita semua. Kulit " . $buah . " kini ada ekstraknya.";
}

function countAge($birthYear) {
    $currentYear = date("Y");
    return "Umur saya " . ($currentYear - $birthYear);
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
