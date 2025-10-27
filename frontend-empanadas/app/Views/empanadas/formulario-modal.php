<div id="formularioModal" class="modal" style="
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background-color: rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
">
  <div class="modal-content" style="
      background-color:#fff;
      border-radius:8px;
      width: 400px;
      max-width:90%;
      overflow:hidden; /* clave para que el header quede pegado a los bordes */
  ">
    <div class="modal-header" style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        background-color:#011627; /* azul oscuro igual que eliminar */
        padding:12px 15px;
        color:#fff;
    ">
      <h3 id="tituloForm" style="margin:0; color:#fff;">Nueva Empanada</h3>
      <button class="close-btn" onclick="cancelarFormulario()" style="
          background:none;
          border:none;
          color:#fff;
          font-size:18px;
          cursor:pointer;
      ">×</button>
    </div>

    <div style="padding:12px 15px;">
      <input type="hidden" id="empanadaId">

      <label style="color:#000; font-weight:bold;">Nombre:</label>
      <input type="text" id="nombre" style="width:100%; padding:8px 0px; margin-top:5px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;"><br>

      <label style="color:#000; font-weight:bold;">Tipo:</label>
      <select id="tipo" style="width:100%; padding:8px 0px; margin-top:5px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;">
        <option value="Horno">Horno</option>
        <option value="Frita">Frita</option>
      </select><br>

      <label style="color:#000; font-weight:bold;">Relleno:</label>
      <input type="text" id="relleno" style="width:100%; padding:8px 0px; margin-top:5px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;"><br>

      <label style="color:#000; font-weight:bold;">Precio:</label>
      <input type="number" id="precio" step="0.01" style="width:100%; padding:8px 0px; margin-top:5px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;"><br>

      <div id="agotadoContainer" style="display:none;">
        <label style="color:#000; font-weight:bold;">Agotado:</label>
        <select id="agotado" style="width:100%; padding:8px 0px; margin-top:5px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc;">
          <option value="false">No</option>
          <option value="true">Sí</option>
        </select>
      </div>

      <button onclick="guardarEmpanada()" style="
          margin-top:10px;
          padding:10px 15px;
          background-color:#011627;
          color:#fff;
          border:none;
          border-radius:5px;
          cursor:pointer;
      ">Guardar</button>
    </div>
  </div>
</div>
