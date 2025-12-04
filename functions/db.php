<?php
const HOST = 'localhost';
const USER = 'root';
const PWD = '';
const DBNAME = 'ccdilog';

function Connect() {
    $conn = new mysqli(HOST, USER, PWD, DBNAME);
    if ($conn -> connect_error) {
        die('Connection error');
        exit;
    }
    return $conn;
}
