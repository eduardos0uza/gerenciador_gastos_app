<?php
// webhook_teste.php - dispara o webhook local sem precisar do MercadoPago

// Simular envio de dados do pagamento
$_POST = [
    "type" => "payment",
    "user_id" => 1,  // ID do usuário que vai receber o plano
    "plano_id" => 2  // ID do plano que vai ser aplicado
];

// Converte POST em JSON para o webhook
file_put_contents('php://input', json_encode($_POST));

// Chama o webhook
require 'webhook.php';
