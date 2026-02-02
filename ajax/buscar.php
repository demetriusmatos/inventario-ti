<?php
// api/buscar.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

// Recebe o termo de busca
$termo = isset($_GET['termo']) ? trim($_GET['termo']) : '';

if (empty($termo)) {
    echo json_encode([
        'encontrado' => false,
        'erro' => 'Termo de busca vazio'
    ]);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    // Busca por patrimônio, nome do colaborador ou CPF
    $query = "
        SELECT 
            p.id_patrimonio,
            p.numero_ativo as asset_number,
            p.descricao_maquina as machine_description,
            p.setor as sector,
            p.andar as floor,
            p.equipamento as equipment,
            p.versao_so as os_version,
            p.monitor1,
            p.monitor2,
            p.numero_serie as s_n,
            p.data_vinculacao as binding_date,
            p.data_desvinculacao as dissociation_date,
            p.termo_gerado as generated_term,
            c.nome_colaborador as person_name,
            c.cpf,
            c.id_telefone,
            c.setor as colaborador_setor,
            c.andar as colaborador_andar,
            lider.nome_colaborador as leader,
            s.nome_status as status_equipamento,
            s.cor_indicador as cor_status,
            t.nome_tipo as tipo_equipamento
        FROM PATRIMONIO p
        LEFT JOIN COLABORADOR c ON p.id_colaborador = c.id_colaborador
        LEFT JOIN COLABORADOR lider ON c.id_lider = lider.id_colaborador
        LEFT JOIN STATUS_PATRIMONIO s ON p.id_status = s.id_status
        LEFT JOIN TIPO_PATRIMONIO t ON p.id_tipo = t.id_tipo
        WHERE p.numero_ativo LIKE :termo
           OR c.nome_colaborador LIKE :termo
           OR c.cpf LIKE :termo
        LIMIT 1
    ";

    $stmt = $conn->prepare($query);
    $termoBusca = "%{$termo}%";
    $stmt->bindParam(':termo', $termoBusca);
    $stmt->execute();

    $resultado = $stmt->fetch();

    if ($resultado) {
        // Buscar histórico
        $queryHistorico = "
            SELECT 
                h.observacao,
                h.data_movimentacao as data,
                u.nome_usuario as usuario,
                'Movimentação' as tipo_operacao,
                ca.nome_colaborador as valor_anterior,
                cn.nome_colaborador as valor_novo,
                'Colaborador' as campo
            FROM HISTORICO_PATRIMONIO h
            LEFT JOIN USUARIO u ON h.id_usuario = u.id_usuario
            LEFT JOIN COLABORADOR ca ON h.id_colaborador_anterior = ca.id_colaborador
            LEFT JOIN COLABORADOR cn ON h.id_colaborador_novo = cn.id_colaborador
            WHERE h.id_patrimonio = :id_patrimonio
            ORDER BY h.data_movimentacao DESC
            LIMIT 10
        ";

        $stmtHist = $conn->prepare($queryHistorico);
        $stmtHist->bindParam(':id_patrimonio', $resultado['id_patrimonio']);
        $stmtHist->execute();
        $historico = $stmtHist->fetchAll();

        echo json_encode([
            'encontrado' => true,
            'dados' => [
                'dados' => $resultado
            ],
            'historico' => $historico
        ], JSON_UNESCAPED_UNICODE);

    } else {
        echo json_encode([
            'encontrado' => false,
            'erro' => 'Nenhum resultado encontrado'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        'encontrado' => false,
        'erro' => 'Erro no banco de dados: ' . $e->getMessage()
    ]);
}
?>