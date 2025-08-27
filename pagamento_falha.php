<?php
session_start();
if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

echo "<h2>Pagamento não aprovado!</h2>";
echo "<p>O pagamento não foi concluído. Tente novamente.</p>";
echo '<a href="planos.php">Escolher Plano</a>';
echo '<br><a href="index.php">Voltar ao Dashboard</a>';
?>
