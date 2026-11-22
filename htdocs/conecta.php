<?php
// Evita erro caso a sessão já tenha sido iniciada anteriormente
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Inicia a sessão em todas as páginas que incluírem este arquivo
}

// Configurações do banco de dados MySQL
$host = "127.0.0.1";
$banco = "sistema";
$usuario = "root";
$senha = "";

// Conexão com o banco de dados usando PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    echo "Erro de conexão com o banco de dados: " . $e->getMessage();
    exit;
}