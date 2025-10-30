<?php

include 'conexão.php';

$conn->select_db($dbname);

$stmt = $conn->prepare("
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100),
        data_nascimento DATE,
        endereco VARCHAR(150),
        telefone VARCHAR(20)
    )
");
$stmt->execute();
echo "Tabela 'usuarios' criada/verificada.<br>";

// 2. Tabela de filmes
$stmt = $conn->prepare("
    CREATE TABLE IF NOT EXISTS filmes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100),
        genero VARCHAR(50),
        ano_lancamento YEAR
    )
");
$stmt->execute();
echo "Tabela 'filmes' criada/verificada.<br>";

// 3. Tabela de filmes locados (relação entre usuários e filmes)
$stmt = $conn->prepare("
    CREATE TABLE IF NOT EXISTS filmes_locados (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT,
        id_filme INT,
        data_locacao DATE,
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
        FOREIGN KEY (id_filme) REFERENCES filmes(id)
    )
");
$stmt->execute();
echo "Tabela 'filmes_locados' criada/verificada.<br>";

// ======= FECHAR CONEXÃO =======
$stmt->close();
$conn->close();
?>