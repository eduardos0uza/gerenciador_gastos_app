<?php
session_start();
if(!isset($_SESSION['usuario_id'])) exit;
$data=json_decode(file_get_contents('php://input'),true);
require 'db.php';

$stmt=$pdo->prepare("INSERT INTO gastos (usuario_id,categoria,valor,data,descricao) VALUES (?,?,?,?,?)");
$stmt->execute([$_SESSION['usuario_id'],$data['categoria'],$data['valor'],$data['data'],$data['descricao']]);
?>