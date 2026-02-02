<?php
// ajax/novo.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

// Recebe os dados via POST
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Nenhum dado recebido'
    ]);
    exit;
}

// Validação básica
if (empty($data['asset_number']) || empty($data['equipment'])) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Patrimônio e Tipo são obrigatórios'
    ]);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    // Verifica se o patrimônio já existe
    $queryCheck = "SELECT numero_ativo FROM PATRIMONIO WHERE numero_ativo = :numero_ativo";
    $stmtCheck = $conn->prepare($queryCheck);
    $stmtCheck->bindParam(':numero_ativo', $data['asset_number']);
    $stmtCheck->execute();

    if ($stmtCheck->fetch()) {
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Este número de patrimônio já existe!'
        ]);
        exit;
    }

    // Busca o ID do tipo (ou usa 1 como padrão)
    $queryTipo = "SELECT id_tipo FROM TIPO_PATRIMONIO WHERE nome_tipo LIKE :tipo LIMIT 1";
    $stmtTipo = $conn->prepare($queryTipo);
    $tipoParam = "%" . $data['equipment'] . "%";
    $stmtTipo->bindParam(':tipo', $tipoParam);
    $stmtTipo->execute();
    $tipoResult = $stmtTipo->fetch();
    $id_tipo = $tipoResult ? $tipoResult['id_tipo'] : 1;

    // Status padrão: Disponível (ID 1)
    $id_status = 1;

    // Empresa padrão: 1
    $id_empresa = 1;

    // Insere o novo patrimônio
    $query = "
        INSERT INTO PATRIMONIO (
            id_empresa,
            id_tipo,
            id_status,
            numero_ativo,
            descricao_maquina,
            monitor1,
            monitor2,
            setor,
            andar,
            equipamento
        ) VALUES (
            :id_empresa,
            :id_tipo,
            :id_status,
            :numero_ativo,
            :descricao_maquina,
            :monitor1,
            :monitor2,
            :setor,
            :andar,
            :equipamento
        )
    ";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':id_empresa', $id_empresa);
    $stmt->bindParam(':id_tipo', $id_tipo);
    $stmt->bindParam(':id_status', $id_status);
    $stmt->bindParam(':numero_ativo', $data['asset_number']);
    $stmt->bindParam(':descricao_maquina', $data['machine_description']);
    $stmt->bindParam(':monitor1', $data['monitor1']);
    $stmt->bindParam(':monitor2', $data['monitor2']);
    $stmt->bindParam(':setor', $data['sector']);
    $stmt->bindParam(':andar', $data['floor']);
    $stmt->bindParam(':equipamento', $data['equipment']);

    $stmt->execute();

    echo json_encode([
        'sucesso' => true,
        'patrimonio' => $data['asset_number'],
        'mensagem' => 'Equipamento cadastrado com sucesso!'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Erro ao cadastrar: ' . $e->getMessage()
    ]);
}
?>