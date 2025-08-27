<?php
// Conexão com banco
$conn = new mysqli("localhost", "root", "", "gerenciador_gastos");

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Verifica se recebeu ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Busca gasto no banco
    $sql = "SELECT * FROM gastos WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $gasto = $result->fetch_assoc();
    } else {
        die("⚠️ Gasto não encontrado.");
    }
} else {
    die("⚠️ Nenhum ID informado.");
}

// Se enviou formulário para salvar
if (isset($_POST['salvar'])) {
    $descricao = $conn->real_escape_string($_POST['descricao']);
    $categoria = $conn->real_escape_string($_POST['categoria']);
    $valor = floatval($_POST['valor']);

    $sql = "UPDATE gastos SET descricao='$descricao', categoria='$categoria', valor='$valor' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=Gasto atualizado com sucesso!");
        exit;
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Gasto</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        background: #1E90FF; 
        color: #fff; 
        margin: 0;
        padding-top: 70px;
        display: flex; 
        justify-content: center; 
        align-items: center; 
        height: 100vh; 
        flex-direction: column;
    }
    nav {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background: rgba(0,0,0,0.3);
        padding: 15px 0;
        display: flex;
        justify-content: center;
        gap: 20px;
        backdrop-filter: blur(8px);
        z-index: 1000;
    }
    nav a {
        text-decoration: none;
        background: linear-gradient(90deg, #0072ff, #00c6ff);
        padding: 10px 18px;
        border-radius: 12px;
        color: white;
        font-weight: bold;
        transition: 0.3s;
    }
    nav a:hover {
        background: linear-gradient(90deg, #005ecb, #00a3cc);
        transform: scale(1.05);
    }
    form { 
        background: rgba(255,255,255,0.1); 
        padding: 30px; 
        border-radius: 20px; 
        width: 350px;
        text-align: center; 
        box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }
    h2 { margin-bottom: 20px; }
    input, select { 
        display: block; 
        margin: 15px auto; 
        padding: 12px; 
        width: 90%; 
        border-radius: 10px; 
        border: none; 
        font-size: 16px; 
        background: rgba(255,255,255,0.2);
        color: #fff;
        text-align: center;
    }
    input::placeholder { color: #ddd; }
    select { text-align: center; color: #000; }
    button { 
        margin-top: 20px;
        padding: 12px 25px; 
        border-radius: 12px; 
        border: none; 
        font-size: 16px; 
        background: linear-gradient(90deg, #0072ff, #00c6ff); 
        color: #fff; 
        cursor: pointer; 
        transition: 0.3s; 
    }
    button:hover { 
        background: linear-gradient(90deg, #005ecb, #00a3cc);
        transform: scale(1.05);
    }
</style>
</head>
<body>

<nav>
    <a href="index.php">🏠 Início</a>
    <!-- <a href="adicionar.php">➕ Adicionar Gasto</a> -->
    <a href="logout.php">🚪 Sair</a>
</nav>

<form method="POST">
    <h2>✏️ Editar Gasto</h2>
    <input type="text" name="descricao" placeholder="Descrição" value="<?php echo htmlspecialchars($gasto['descricao']); ?>" required>
    
    <select name="categoria" required>
        <option value="Alimentação" <?php if($gasto['categoria']=='Alimentação') echo 'selected'; ?>>Alimentação</option>
        <option value="Transporte" <?php if($gasto['categoria']=='Transporte') echo 'selected'; ?>>Transporte</option>
        <option value="Lazer" <?php if($gasto['categoria']=='Lazer') echo 'selected'; ?>>Lazer</option>
        <option value="Saúde" <?php if($gasto['categoria']=='Saúde') echo 'selected'; ?>>Saúde</option>
        <option value="Outros" <?php if($gasto['categoria']=='Outros') echo 'selected'; ?>>Outros</option>
    </select>
    
    <input type="number" step="0.01" name="valor" placeholder="Valor" value="<?php echo $gasto['valor']; ?>" required>
    
    <button type="submit" name="salvar">💾 Salvar Alterações</button>
</form>

</body>
</html>
