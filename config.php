<?php
$host = "localhost";
$port = "3307"; 
$user = "root";
$pass = "";
$db   = "fintrack_db";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`;");
    $pdo->exec("USE `$db`;");
    
   
    $sqlTabela = "CREATE TABLE IF NOT EXISTS transacoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        data_transacao DATE NOT NULL,
        descricao VARCHAR(255) NOT NULL,
        categoria VARCHAR(50) NOT NULL,
        valor DECIMAL(10,2) NOT NULL,
        tipo ENUM('receita', 'despesa') NOT NULL,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );";
    $pdo->exec($sqlTabela);

} catch (PDOException $e) {
    die("Erro na conexão ou criação do banco: " . $e->getMessage());
}
?>