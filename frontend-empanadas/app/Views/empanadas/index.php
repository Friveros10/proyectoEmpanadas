<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Empanadas</title>

  <link rel="stylesheet" href="<?php echo base_url('./css/styles.css');?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body>
  <h1>Gestión de Empanadas</h1>

  <div class="contenedor-empanadas">
      <button class="btn-agregar" onclick="mostrarFormulario()" title="Agregar Empanada">
        <i class="fas fa-plus"></i> Agregar Empanada
      </button>
    <table id="tablaEmpanadas">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Tipo</th>
          <th>Relleno</th>
          <th>Precio</th>
          <th>Agotado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </div>

  <?php echo view('empanadas/formulario-modal');?>
  <?php echo view('empanadas/eliminar-modal');?>

  <script src="<?php echo base_url('./js/app.js');?>"></script>
</body>

</html>
