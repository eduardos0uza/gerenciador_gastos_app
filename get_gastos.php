<?php
session_start();
if(!isset($_SESSION['usuario_id'])) exit;
require 'db.php';

$stmt=$pdo->prepare("SELECT * FROM gastos WHERE usuario_id=? ORDER BY data");
$stmt->execute([$_SESSION['usuario_id']]);
$gastos=$stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($gastos);
?>