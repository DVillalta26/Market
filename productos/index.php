<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include ('../app/controllers/productos/listado_productos.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Productos</h1>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-7">


                            <table id="table_productos" class="table table-hover table-sm" style="background-color: #FFFFFFFF">
                            <thead>
                            <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                </tr>
                                </thead>    
                                <tbody>
                                    <?php foreach($productos_datos as $productos_dato) {?>
                                        
                                        <tr>
                                            <td><?php echo $productos_dato['Nombre'];  ?></td>
                                            <td><?php echo $productos_dato['Precio'];  ?></td>
                                        </tr>

                                    <?php } ?>
                                </tbody>

                            </table>

                </div>
            </div>

        </div>

    </div>


</div>
<!-- /.content-wrapper -->


<?php include ('../layout/parte2.php'); ?>

<script>
  $(function () {
    $('#table_productos').DataTable({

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