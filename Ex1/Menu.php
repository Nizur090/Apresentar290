<?php
// 1️⃣ Conexão com o banco
$conn = new mysqli('localhost', 'root', '', 'escolaa');

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 2️⃣ Pega o termo digitado (se houver)
$busca = isset($_POST['buscar']) ? $_POST['buscar'] : '';

// 3️⃣ Monta a consulta
$sql = "SELECT nome, cpf, mae, ano_nascimento FROM alunos WHERE nome LIKE '%$busca%'";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Buscar Alunos</title>
</head>
<body>

<h2>Buscar Alunos</h2>

<!-- 4️⃣ Formulário -->
<form method="post">
    <input type="text" name="buscar" placeholder="Digite o nome" value="<?php echo htmlspecialchars($busca); ?>">
    <button type="submit">Buscar</button>
</form>

<hr>

<!-- 5️⃣ Mostra resultados -->
<?php
if ($res && $res->num_rows > 0) {
    echo "<ul>";
    while ($row = $res->fetch_assoc()) {
        echo "<li><b>{$row['nome']}</b> - CPF: {$row['cpf']} - Mãe: {$row['mae']} - Nascimento: {$row['ano_nascimento']}</li>";
    }
    echo "</ul>";
} elseif (!empty($busca)) {
    echo "<p>Nenhum aluno encontrado.</p>";
}
$conn->close();
?>

</body>
</html>
