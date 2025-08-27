<?php
session_start();
require 'db.php';

if(isset($_POST['entrar'])){
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($senha, $user['senha'])){
        // Salva dados do usuário na sessão
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];

        header("Location: home.php");
        exit;
    } else {
        $erro = "Email ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
/* Mesmo estilo moderno */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#1e3c72,#2a5298);}
.card{background: rgba(255,255,255,0.1);padding:40px;border-radius:20px;backdrop-filter: blur(15px);box-shadow:0 8px 32px rgba(0,0,0,0.3);width:100%;max-width:400px;color:#fff;}
.card h2{text-align:center;margin-bottom:20px;}
.card form input,.card form button{width:100%;padding:12px;margin:10px 0;border-radius:12px;border:none;font-size:16px;}
.card form input{background: rgba(255,255,255,0.2);color:#fff;}
.card form button{background: linear-gradient(135deg,#00c6ff,#0072ff);color:#fff;font-weight:bold;cursor:pointer;}
.card form button:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(0,114,255,0.5);}
.error{color:#ff6b6b;text-align:center;margin-bottom:10px;}
</style>
</head>
<body>
<div class="card">
    <h2>Login</h2>
    <?php if(isset($erro)) echo "<p class='error'>$erro</p>"; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit" name="entrar">Entrar</button>
    </form>
    <p style="text-align:center;">Não tem conta? <a href="registro.php" style="color:#00c6ff;">Registrar</a></p>
</div>
</body>
</html>
