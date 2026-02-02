<?php
// ajax/alterar.php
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

// Validação
if (empty($data['patrimonio_atual']) || empty($data['patrimonio_novo'])) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Patrimônio atual e novo são obrigatórios'
    ]);
    exit;
}

if ($data['patrimonio_atual'] === $data['patrimonio_novo']) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'O novo número deve ser diferente do atual'
    ]);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    // Verifica se o patrimônio atual existe
    $queryCheck = "SELECT id_patrimonio FROM PATRIMONIO WHERE numero_ativo = :numero_atual";
    $stmtCheck = $conn->prepare($queryCheck);
    $stmtCheck->bindParam(':numero_atual', $data['patrimonio_atual']);
    $stmtCheck->execute();
    $patrimonioExiste = $stmtCheck->fetch();

    if (!$patrimonioExiste) {
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Patrimônio atual não encontrado'
        ]);
        exit;
    }

    // Verifica se o novo número já existe
    $queryCheckNovo = "SELECT numero_ativo FROM PATRIMONIO WHERE numero_ativo = :numero_novo";
    $stmtCheckNovo = $conn->prepare($queryCheckNovo);
    $stmtCheckNovo->bindParam(':numero_novo', $data['patrimonio_novo']);
    $stmtCheckNovo->execute();

    if ($stmtCheckNovo->fetch()) {
        echo json_encode([
            'sucesso' => false,
            'erro' => 'O novo número de patrimônio já existe no sistema'
        ]);
        exit;
    }

    // Atualiza o número do patrimônio
    $queryUpdate = "
        UPDATE PATRIMONIO 
        SET numero_ativo = :numero_novo,
            data_atualizacao = CURRENT_TIMESTAMP
        WHERE numero_ativo = :numero_atual
    ";

    $stmtUpdate = $conn->prepare($queryUpdate);
    $stmtUpdate->bindParam(':numero_novo', $data['patrimonio_novo']);
    $stmtUpdate->bindParam(':numero_atual', $data['patrimonio_atual']);
    $stmtUpdate->execute();

    // Registra no histórico (se houver tabela de usuário logado, usar aqui)
    // Por enquanto vamos usar id_usuario = 1 (padrão)
    $queryHistorico = "
        INSERT INTO HISTORICO_PATRIMONIO (
            id_patrimonio,
            id_usuario,
            observacao,
            data_movimentacao
        ) VALUES (
            :id_patrimonio,
            1,
            :observacao,
            CURRENT_TIMESTAMP
        )
    ";

    $stmtHist = $conn->prepare($queryHistorico);
    $stmtHist->bindParam(':id_patrimonio', $patrimonioExiste['id_patrimonio']);
    $observacao = "Número de patrimônio alterado de {$data['patrimonio_atual']} para {$data['patrimonio_novo']}";
    $stmtHist->bindParam(':observacao', $observacao);
    $stmtHist->execute();

    echo json_encode([
        'sucesso' => true,
        'patrimonioAntigo' => $data['patrimonio_atual'],
        'patrimonioNovo' => $data['patrimonio_novo'],
        'mensagem' => 'Patrimônio alterado com sucesso!'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Erro ao alterar: ' . $e->getMessage()
    ]);
}
?>