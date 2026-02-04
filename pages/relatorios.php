<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.html');
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Relatórios - Inventário TI</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="../bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../dist/css/skins/skin-blue.min.css">
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <?php require_once 'ui/header.php'; ?>
        <?php require_once 'ui/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    Relatórios
                    <small>Visualizar e gerar relatórios</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="../home.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Relatórios</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <!-- Relatório de Colaboradores -->
                    <div class="col-md-4">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Colaboradores</h3>
                            </div>
                            <div class="box-body">
                                <p>Relatório completo de colaboradores cadastrados no sistema.</p>
                                <ul class="list-unstyled">
                                    <li><i class="fa fa-check text-success"></i> Lista completa</li>
                                    <li><i class="fa fa-check text-success"></i> Por empresa</li>
                                    <li><i class="fa fa-check text-success"></i> Por status</li>
                                </ul>
                            </div>
                            <div class="box-footer">
                                <button class="btn btn-primary btn-block" onclick="gerarRelatorio('colaboradores')">
                                    <i class="fa fa-file-pdf-o"></i> Gerar PDF
                                </button>
                                <button class="btn btn-success btn-block" onclick="exportarExcel('colaboradores')">
                                    <i class="fa fa-file-excel-o"></i> Exportar Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Relatório de Empresas -->
                    <div class="col-md-4">
                        <div class="box box-success">
                            <div class="box-header with-border">
                                <h3 class="box-title">Empresas</h3>
                            </div>
                            <div class="box-body">
                                <p>Relatório de empresas cadastradas e seus colaboradores.</p>
                                <ul class="list-unstyled">
                                    <li><i class="fa fa-check text-success"></i> Dados gerais</li>
                                    <li><i class="fa fa-check text-success"></i> Total colaboradores</li>
                                    <li><i class="fa fa-check text-success"></i> Patrimônio vinculado</li>
                                </ul>
                            </div>
                            <div class="box-footer">
                                <button class="btn btn-success btn-block" onclick="gerarRelatorio('empresas')">
                                    <i class="fa fa-file-pdf-o"></i> Gerar PDF
                                </button>
                                <button class="btn btn-primary btn-block" onclick="exportarExcel('empresas')">
                                    <i class="fa fa-file-excel-o"></i> Exportar Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Relatório de Patrimônio -->
                    <div class="col-md-4">
                        <div class="box box-warning">
                            <div class="box-header with-border">
                                <h3 class="box-title">Patrimônio</h3>
                            </div>
                            <div class="box-body">
                                <p>Relatório de itens patrimoniais e seu status atual.</p>
                                <ul class="list-unstyled">
                                    <li><i class="fa fa-check text-success"></i> Itens cadastrados</li>
                                    <li><i class="fa fa-check text-success"></i> Por tipo</li>
                                    <li><i class="fa fa-check text-success"></i> Histórico</li>
                                </ul>
                            </div>
                            <div class="box-footer">
                                <button class="btn btn-warning btn-block" onclick="gerarRelatorio('patrimonio')">
                                    <i class="fa fa-file-pdf-o"></i> Gerar PDF
                                </button>
                                <button class="btn btn-success btn-block" onclick="exportarExcel('patrimonio')">
                                    <i class="fa fa-file-excel-o"></i> Exportar Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros Avançados -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-info">
                            <div class="box-header with-border">
                                <h3 class="box-title">Relatório Personalizado</h3>
                            </div>
                            <div class="box-body">
                                <form id="form-relatorio-personalizado">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Tipo de Relatório</label>
                                                <select class="form-control" name="tipo">
                                                    <option value="">Selecione...</option>
                                                    <option value="colaboradores">Colaboradores</option>
                                                    <option value="empresas">Empresas</option>
                                                    <option value="patrimonio">Patrimônio</option>
                                                    <option value="historico">Histórico</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Data Início</label>
                                                <input type="date" class="form-control" name="data_inicio">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Data Fim</label>
                                                <input type="date" class="form-control" name="data_fim">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Formato</label>
                                                <select class="form-control" name="formato">
                                                    <option value="pdf">PDF</option>
                                                    <option value="excel">Excel</option>
                                                    <option value="csv">CSV</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <button type="button" class="btn btn-info" onclick="gerarPersonalizado()">
                                                <i class="fa fa-file-text-o"></i> Gerar Relatório
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php require_once 'ui/footer.php'; ?>

    </div>

    <script src="../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>
    <script>
        function gerarRelatorio(tipo) {
            alert('Gerando relatório de ' + tipo + '...');
            // Implementar lógica de geração
        }

        function exportarExcel(tipo) {
            alert('Exportando ' + tipo + ' para Excel...');
            // Implementar lógica de exportação
        }

        function gerarPersonalizado() {
            alert('Gerando relatório personalizado...');
            // Implementar lógica de geração personalizada
        }
    </script>
</body>

</html>