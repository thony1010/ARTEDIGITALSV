<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'artedigital';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

// Opcional: establecer el conjunto de caracteres a utf8
$conn->set_charset('utf8');
?>