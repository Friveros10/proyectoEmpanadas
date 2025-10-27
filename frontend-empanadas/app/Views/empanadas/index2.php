<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Empanadas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 2rem;
      background-color: #f4f7fc;
    }
    h1 {
      color: #333;
      font-size: 24px;
      margin-bottom: 20px;
    }
    button {
      background-color: #1e88e5;
      color: white;
      border: none;
      padding: 10px 20px;
      margin: 10px 5px;
      cursor: pointer;
      border-radius: 5px;
    }
    button:hover {
      background-color: #1565c0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: left;
    }
    th {
      background-color: #0288d1;
      color: white;
    }
    td {
      background-color: #f9f9f9;
    }
    .acciones button {
      margin-right: 5px;
      padding: 5px 10px;
      font-size: 12px;
    }
    .acciones button.editar {
      background-color: #43a047;
      color: white;
    }
    .acciones button.eliminar {
      background-color: #e53935;
      color: white;
    }
    .acciones button.editar:hover,
    .acciones button.eliminar:hover {
      background-color: #2c6e3e;
    }
    /* Estilos del modal */
    #formularioModal, #eliminarModal {
      display: none; /* Ocultar por defecto */
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5); /* Fondo oscuro */
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    #formulario, #confirmarEliminar {
      background-color: #fff;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      width: 400px;
      max-width: 100%;
    }
    #formulario input {
      padding: 8px;
      margin-bottom: 10px;
      width: 100%;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    #formulario button {
      background-color: #0288d1;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      margin-right: 10px;
    }
    #formulario button:hover {
      background-color: #1565c0;
    }
    #formulario button.cancelar, #confirmarEliminar button.cancelar {
      background-color: #e53935;
    }
    #formulario button.cancelar:hover, #confirmarEliminar button.cancelar:hover {
      background-color: #b71c1c;
    }
    #confirmarEliminar p {
      margin-bottom: 20px;
    }
    /* Estilos del header del modal */
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }
    .modal-header h3 {
      margin: 0;
      font-size: 18px;
    }
    .close-btn {
      font-size: 18px;
      background: none;
      border: none;
      color: #aaa;
      cursor: pointer;
    }
    .close-btn:hover {
      color: #333;
    }
  </style>
</head>
<body>
  <h1>Gestión de Empanadas</h1>

  <button onclick="mostrarFormulario()">Agregar Empanada</button>

  <table id="tablaEmpanadas">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Tipo</th>
        <th>Relleno</th>
        <th>Precio</th>
        <th>Agotado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <!-- Modal para agregar y editar empanadas -->
  <div id="formularioModal">
    <div id="formulario">
      <div class="modal-header">
        <h3 id="tituloForm">Nueva Empanada</h3>
        <button class="close-btn" onclick="cancelarFormulario()">×</button>
      </div>
      <input type="hidden" id="empanadaId">
      <label>Nombre:</label> <input type="text" id="nombre"><br>
      <label>Tipo:</label> <input type="text" id="tipo"><br>
      <label>Relleno:</label> <input type="text" id="relleno"><br>
      <label>Precio:</label> <input type="number" id="precio" step="0.01"><br>
      <button onclick="guardarEmpanada()">Guardar</button>
      <button class="cancelar" onclick="cancelarFormulario()">Cancelar</button>
    </div>
  </div>

  <!-- Modal de confirmación para eliminar empanadas -->
  <div id="eliminarModal">
    <div id="confirmarEliminar">
      <div class="modal-header">
        <h3>Confirmar Eliminación</h3>
        <button class="close-btn" onclick="cancelarEliminar()">×</button>
      </div>
      <p>¿Estás seguro de que quieres eliminar esta empanada?</p>
      <button onclick="confirmarEliminar()">Sí</button>
      <button class="cancelar" onclick="cancelarEliminar()">Cancelar</button>
    </div>
  </div>

  <script>
    const API_URL = 'http://localhost:3000/empanadas';
    let empanadaAEliminar = null; // Variable para almacenar la empanada a eliminar

    async function cargarEmpanadas() {
      const res = await fetch(API_URL);
      const data = await res.json();
      const tbody = document.querySelector('#tablaEmpanadas tbody');
      tbody.innerHTML = '';
      data.forEach(emp => {
        tbody.innerHTML += `
          <tr>
            <td>${emp.id}</td>
            <td>${emp.name}</td>
            <td>${emp.type}</td>
            <td>${emp.filling}</td>
            <td>${emp.price}</td>
            <td>${emp.is_sold_out ? 'Sí' : 'No'}</td>
            <td class="acciones">
              <button class="editar" onclick="editarEmpanada(${emp.id})">Editar</button>
              <button class="eliminar" onclick="mostrarModalEliminar(${emp.id})">Eliminar</button>
            </td>
          </tr>
        `;
      });
    }

    function mostrarFormulario() {
      document.getElementById('formularioModal').style.display = 'flex'; // Mostrar modal
      document.getElementById('tituloForm').innerText = 'Nueva Empanada';
      document.getElementById('empanadaId').value = '';
      document.getElementById('nombre').value = '';
      document.getElementById('tipo').value = '';
      document.getElementById('relleno').value = '';
      document.getElementById('precio').value = '';
    }

    function cancelarFormulario() {
      document.getElementById('formularioModal').style.display = 'none'; // Ocultar modal
    }

    async function guardarEmpanada() {
      const id = document.getElementById('empanadaId').value;
      const emp = {
        name: document.getElementById('nombre').value,
        type: document.getElementById('tipo').value,
        filling: document.getElementById('relleno').value,
        price: parseFloat(document.getElementById('precio').value),
      };

      const method = id ? 'PUT' : 'POST';
      const url = id ? `${API_URL}/${id}` : API_URL;

      await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(emp)
      });

      cancelarFormulario();
      cargarEmpanadas();
    }

    async function editarEmpanada(id) {
      const res = await fetch(`${API_URL}/${id}`);
      const emp = await res.json();
      mostrarFormulario();
      document.getElementById('tituloForm').innerText = 'Editar Empanada';
      document.getElementById('empanadaId').value = emp.id;
      document.getElementById('nombre').value = emp.name;
      document.getElementById('tipo').value = emp.type;
      document.getElementById('relleno').value = emp.filling;
      document.getElementById('precio').value = emp.price;
    }

    function mostrarModalEliminar(id) {
      empanadaAEliminar = id; // Guardar la empanada que se quiere eliminar
      document.getElementById('eliminarModal').style.display = 'flex'; // Mostrar modal de eliminación
    }

    function cancelarEliminar() {
      empanadaAEliminar = null; // Limpiar la empanada seleccionada
      document.getElementById('eliminarModal').style.display = 'none'; // Ocultar modal
    }

    async function confirmarEliminar() {
      if (empanadaAEliminar !== null) {
        await fetch(`${API_URL}/${empanadaAEliminar}`, { method: 'DELETE' });
        cargarEmpanadas();
        cancelarEliminar(); // Ocultar modal y limpiar variable
      }
    }

    cargarEmpanadas();
  </script>
</body>
</html>
