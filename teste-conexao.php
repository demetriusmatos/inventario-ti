<?php
// teste-conexao.php

require_once 'config/database.php';

echo "<h1>Teste de Conexão com o Banco de Dados</h1>";

$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    echo "<p style='color: green; font-size: 20px;'>✅ Conexão estabelecida com sucesso!</p>";

    // Testa listando as tabelas
    try {
        $query = "SHOW TABLES";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);

        echo "<h2>Tabelas encontradas no banco:</h2>";
        echo "<ul>";
        foreach ($tabelas as $tabela) {
            echo "<li>$tabela</li>";
        }
        echo "</ul>";

    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro ao listar tabelas: " . $e->getMessage() . "</p>";
    }

} else {
    echo "<p style='color: red; font-size: 20px;'>❌ Falha na conexão!</p>";
}
?>
```

**👉 Salve o arquivo.**

**👉 Agora abra seu navegador e acesse:**
```
http://localhost/inventario-ti/teste-conexao.php