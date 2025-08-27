<?php
session_start();
require 'db.php';
require 'vendor/autoload.php';
MercadoPago\SDK::setAccessToken("APP_USR-6727546499013200-010902-beab26b32694e6f6bae2dc8c008afde7-1336692945");

if(!isset($_SESSION['usuario_id']) || !isset($_GET['plano_id'])){
    header("Location: index.php");
    exit;
}

$plano_id = intval($_GET['plano_id']);

// Atualizar plano do usuário
$stmt = $pdo->prepare("UPDATE usuarios SET plano_id = ? WHERE id = ?");
$stmt->execute([$plano_id, $_SESSION['usuario_id']]);

header("Location: index.php");
exit;
