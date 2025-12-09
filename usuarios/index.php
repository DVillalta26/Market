<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include ('../app/controllers/usuarios/listado_usuarios.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Usuarios</h1>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-7">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Lista de Usuarios</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="card-refresh" data-source-selector="#card-refresh-content">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="table_usuarios" class="table table-hover table-sm"
                                style="background-color: #FFFFFFFF">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Contraseña</th>
                                        <th>Nombre</th>
                                        <th>F. creacion</th>
                                        <th>F. actualizacion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($usuarios_datos as $usuarios_dato) {?>

                                    <tr>
                                        <td><?php echo $usuarios_dato['Usuario'];  ?></td>
                                        <td><?php echo $usuarios_dato['Contrasena'];  ?></td>
                                        <td><?php echo $usuarios_dato['Nombre'];  ?></td>
                                        <td><?php echo $usuarios_dato['Fecha creacion'];  ?></td>
                                        <td><?php echo $usuarios_dato['Fecha actualizacion'];  ?></td>
                                    </tr>

                                    <?php } ?>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>
                <div class="col-md-5">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Registro de Usuarios</h3>
                        </div>
                        <div class="card-body" style="display: block;">
                            <form action="../app/controllers/usuarios/crear_usuarios.php" method="post">

                                <div class="form-group">
                                    <label for="">Nombre</label>
                                    <input type="text" name="usuario_nombres" class="form-control" placeholder="...">
                                </div>

                                <div class="form-group">
                                    <label for="">Usuario</label>
                                    <input type="text" name="usuario_nombre" class="form-control" placeholder="...">
                                </div>

                                <div class="form-group">
                                    <label for="">Contraseña</label>
                                    <input type="text" name="usuario_contrasena" class="form-control" placeholder="...">
                                </div>
                                <hr>
                                <div class="form-group">
                                    <button class="btn btn-primary">Guardar</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>


            </div>

        </div>


    </div>
    <!-- /.content-wrapper -->


    <?php include ('../layout/parte2.php'); ?>

    <script>
    $(function() {
        $('#table_usuarios').DataTable({

            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "decimal": "",
                "info": "Mostrando _START_ a _END_  de _TOTAL_ Jugadores",
                "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
                "infoFiltered": "(Filtrado de _MAX_ total Jugadores)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Jugadores",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "paging": false,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
        });
    });
    </script>