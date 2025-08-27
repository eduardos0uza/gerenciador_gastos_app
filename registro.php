<?php
session_start();
require 'db.php'; // conexão PDO

// Inicializar mensagens
$success_message = '';
$error_message = '';

if(isset($_POST['registrar'])){
    $nome = trim($_POST['nome']);
    $sobrenome = trim($_POST['sobrenome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirm_senha = $_POST['confirm_senha'];

    // Validar campos
    $errors = [];
    if(empty($nome)) $errors[] = "O nome é obrigatório.";
    if(empty($sobrenome)) $errors[] = "O sobrenome é obrigatório.";
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido.";
    if(empty($senha)) $errors[] = "A senha é obrigatória.";
    if($senha !== $confirm_senha) $errors[] = "As senhas não coincidem.";
    if(strlen($senha) < 8) $errors[] = "A senha deve ter pelo menos 8 caracteres.";

    if(empty($errors)){
        // Verifica se email já existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0){
            $error_message = "Este email já está cadastrado.";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $sobrenome, $email, $senha_hash]);

            // Salvar sessão
            $usuario_id = $pdo->lastInsertId();
            $_SESSION['usuario_id'] = $usuario_id;
            $_SESSION['usuario_nome'] = $nome;

            // Redirecionar para home
            header("Location: home.php");
            exit;
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro - FinançasPro</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-color:#00c6ff;
    --secondary-color:#0072ff;
    --background-light:#f0f4f8;
    --background-white:#ffffff;
    --text-color:#111827;
    --text-light:#6b7280;
    --border-color:#d1d5db;
    --shadow:0 4px 12px rgba(0,0,0,0.1);
    --success-color:#16a34a;
}
body {
    font-family: 'Roboto', sans-serif;
    background-color: var(--background-light);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
.auth-card {
    display:flex;
    max-width:900px;
    width:100%;
    background:var(--background-white);
    border-radius:10px;
    overflow:hidden;
    box-shadow:var(--shadow);
}
.auth-image {
    flex:1;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color:white;
    padding:40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
}
.auth-image::before {
    content:'';
    position:absolute;
    top:0;left:0;right:0;bottom:0;
    background-image:url('img/finance-pattern.svg');
    background-size:cover;
    opacity:0.1;
}
.auth-image-content {
    position:relative;
    z-index:1;
}
.auth-image h2 {font-size:2rem;margin-bottom:20px;}
.auth-image p {opacity:0.9;margin-bottom:30px;line-height:1.6;}
.auth-features {list-style:none;padding:0;margin:0;}
.auth-features li {margin-bottom:15px; display:flex;align-items:center;}
.auth-features i {margin-right:10px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;justify-content:center;align-items:center;font-size:0.9rem;}
.auth-form {flex:1;padding:40px;display:flex;flex-direction:column;justify-content:center;}
.auth-header{text-align:center;margin-bottom:30px;}
.auth-header h2{font-size:1.8rem;color:var(--text-color);margin-bottom:10px;}
.auth-header p{color:var(--text-light);}
.form-group{margin-bottom:20px;}
.form-group input{width:100%;padding:12px;border:1px solid var(--border-color);border-radius:5px;font-size:1rem;}
button{padding:12px;background:linear-gradient(135deg,#00c6ff,#0072ff);border:none;color:white;font-weight:500;border-radius:5px;cursor:pointer;transition:0.3s;}
button:hover{opacity:0.9;}
.alert{padding:10px;border-radius:5px;margin-bottom:15px;font-size:0.95rem;}
.alert-error{background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;}
@media(max-width:768px){.auth-card{flex-direction:column;}}
</style>
</head>
<body>

<div class="auth-card">
    <div class="auth-image">
        <div class="auth-image-content">
            <h2>Junte-se ao FinançasPro</h2>
            <p>Crie sua conta gratuita e comece a transformar sua vida financeira hoje mesmo.</p>
            <ul class="auth-features">
                <li><i class="fas fa-check"></i> Cadastro rápido e fácil</li>
                <li><i class="fas fa-check"></i> Acesso a todas funcionalidades</li>
                <li><i class="fas fa-check"></i> Suporte personalizado</li>
            </ul>
        </div>
    </div>

    <div class="auth-form">
        <div class="auth-header">
            <h2>Criar uma nova conta</h2>
            <p>Preencha os campos abaixo para se cadastrar</p>
        </div>

        <?php if($error_message): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <input type="text" name="nome" placeholder="Nome" required value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="text" name="sobrenome" placeholder="Sobrenome" required value="<?php echo isset($sobrenome) ? htmlspecialchars($sobrenome) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="password" name="senha" placeholder="Senha" required>
            </div>
            <div class="form-group">
                <input type="password" name="confirm_senha" placeholder="Confirmar Senha" required>
            </div>
            <button type="submit" name="registrar">Criar Conta</button>
        </form>
        <p style="margin-top:15px;">Já tem uma conta? <a href="login.php">Faça login</a></p>
    </div>
</div>

</body>
</html>
