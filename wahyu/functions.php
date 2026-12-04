<?php

function helloWorld() {
    echo "Hello, World!";
}

function helloNopall() {
    echo "Hello, I'm `Nopall`";
function greet($name) {
    return "Hello, " . $name . "!";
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