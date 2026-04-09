<?php
$dbHost = "localhost";
$dbName = "produtos";
$dbUser = "root";
$dbPass = "aluno123";

try {
    $conn = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
