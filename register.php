<?php


$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "projectdb";

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

if($conexao->connect_errno) {
    echo "Erro na conexão!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $senha = $_POST['senha'] ?? '';

    // Validação simples
    if (empty($email) || empty($username) || empty($senha)) {
        echo "Preencha todos os campos!";
        exit();
    }

    // Hash da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Prepared statement para evitar SQL Injection
    $stmt = $conexao->prepare("INSERT INTO usuarios (email, username, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $username, $senhaHash);

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso!";
        // Redirecionar para login ou outra página, se quiser:
        // header("Location: login.html");
        // exit();
    } else {
        echo "Erro ao cadastrar: " . $conexao->error;
    }

    $stmt->close();
}

$conexao->close();
?>