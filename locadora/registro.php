<?php
 include 'conexão.php';

//$id_usuario = 3; // ou $_POST['id_usuario'] se vier de um formulário

$stmt = $conn->prepare("
    SELECT u.nome AS usuario, f.nome AS filme, f.genero, f.ano_lancamento
    FROM filmes_locados fl
    JOIN usuarios u ON fl.id_usuario = u.id
    JOIN filmes f ON fl.id_filme = f.id
");


$result = $stmt->execute() ? $stmt->get_result() : false;

if ($result && $result->num_rows > 0) {
    echo "<h2>Filmes locados por todos os usuários</h2>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . $row['usuario'] . " → " . $row['filme'] . " (" . $row['genero'] . ", " . $row['ano_lancamento'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "Nenhuma locação encontrada.";
}

?>
