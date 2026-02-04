<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../../login.html');
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Colaboradores - Inventário TI</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="../../bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../../dist/css/skins/skin-blue.min.css">
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <?php require_once '../ui/header.php'; ?>
        <?php require_once '../ui/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    Colaboradores
                    <small>Gerenciar colaboradores</small>
                </h1>
                <ol class="breadcrumb">
                    <li><a href="../../home.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Colaboradores</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-header">
                                <h3 class="box-title">Lista de Colaboradores</h3>
                                <div class="box-tools">
                                    <a href="novo.php" class="btn btn-primary btn-sm">
                                        <i class="fa fa-plus"></i> Novo Colaborador
                                    </a>
                                </div>
                            </div>

                            <div class="box-body">
                                <table id="colaboradores-table" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nome</th>
                                            <th>Email</th>
                                            <th>Telefone</th>
                                            <th>Empresa</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dados serão carregados via PHP/AJAX -->
                                        <tr>
                                            <td colspan="7" class="text-center">Nenhum colaborador cadastrado</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php require_once '../ui/footer.php'; ?>

    </div>

    <script src="../../bower_components/jquery/dist/jquery.min.js"></script>
    <script src="../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../../bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../../bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="../../dist/js/adminlte.min.js"></script>
    <script>
        $(function () {
            $('#colaboradores-table').DataTable({
                'paging': true,
                'lengthChange': true,
                'searching': true,
                'ordering': true,
                'info': true,
                'autoWidth': false,
                'language': {
                    'url': '//cdn.datatables.net/plug-ins/1.10.24/i18n/Portuguese-Brasil.json'
                }
            });
        });
    </script>
</body>

</html>