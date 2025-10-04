<?php
$host = "localhost";
$user = "root"; // ajuste conforme seu ambiente
$pass = "";     // ajuste conforme seu ambiente
$dbname = "banpara_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>
