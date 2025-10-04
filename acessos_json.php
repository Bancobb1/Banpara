<?php
require 'db.php'; // Conexão PDO

header('Content-Type: application/json');

$sql = "SELECT * FROM acessos ORDER BY datahora DESC";
$stmt = $pdo->query($sql);
$acessos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($acessos);
