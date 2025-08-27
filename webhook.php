<?php
// webhook.php
require 'db.php'; // Conexão com o banco

header('Content-Type: application/json');

// Recebe dados do POST (simulado ou real do MercadoPago)
$input = json_decode(file_get_contents('php://input'), true);

// Para teste local, você pode simular assim:
// $input = ['type'=>'payment','user_id'=>1,'plano_id'=>2];

if(!isset($input['type']) || $input['type'] !== 'payment'){
    echo json_encode([
        "status" => "error",
        "message" => "Tipo de notificação inválido."
    ]);
    exit;
}

// Aqui assumimos que você envia o user_id e plano_id no webhook
$userId  = $input['user_id'] ?? null;
$planoId = $input['plano_id'] ?? null;

if(!$userId || !$planoId){
    echo json_encode([
        "status" => "error",
        "message" => "Parâmetros user_id ou plano_id faltando."
    ]);
    exit;
}

// Verifica se usuário existe
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$userId]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$usuario){
    echo json_encode([
        "status" => "error",
        "message" => "Usuário não encontrado."
    ]);
    exit;
}

// Atualiza plano do usuário
$stmt = $pdo->prepare("UPDATE usuarios SET plano_id = ? WHERE id = ?");
$stmt->execute([$planoId, $userId]);

// Busca dados do novo plano para retorno
$stmt = $pdo->prepare("SELECT * FROM planos WHERE id = ?");
$stmt->execute([$planoId]);
$plano = $stmt->fetch(PDO::FETCH_ASSOC);

// Retorno de sucesso
echo json_encode([
    "status" => "success",
    "message" => "Plano alterado com sucesso!",
    "usuario_id" => $userId,
    "plano" => $plano
]);
