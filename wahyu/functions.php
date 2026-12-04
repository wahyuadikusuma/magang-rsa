<?php

function greet($name) {
    return "Hello, " . $name . "!";
}

function farewell($name) {
    return "Goodbye, " . $name . "!";
}

function welcome($name) {
    return "Welcome, " . $name . "!";
function countAge($birthYear) {
    $currentYear = date("Y");
    return "Umur saya " $currentYear - $birthYear;

function fibbonaci($n) {
    if ($n <= 0) {
        return 0;
    } elseif ($n == 1) {
        return 1;
    } else {
        return fibbonaci($n - 1) + fibbonaci($n - 2);
    }
}