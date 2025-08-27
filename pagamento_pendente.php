<?php
session_start();
if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

echo "<h2>Pagamento pendente!</h2>";
echo "<p>Seu pagamento ainda está sendo processado. Assim que for aprovado, seu plano será atualizado automaticamente.</p>";
echo '<a href="index.php">Voltar ao Dashboard</a>';
?>
