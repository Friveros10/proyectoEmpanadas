<div id="eliminarModal" class="modal" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background-color: rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
">
  <div id="confirmarEliminar" style="
      background-color:#fff;
      border-radius:8px;
      width: 400px;
      max-width:90%;
      overflow:hidden;
  ">
    <div class="modal-header" style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        background-color:#011627;
        padding:12px 15px;
        color:#fff;
    ">
      <h3 style="margin:0;">Confirmar Eliminación</h3>
      <button class="close-btn" onclick="cancelarEliminar()" style="
          background:#011627;
          border:none;
          color:#fff;
          font-size:18px;
          cursor:pointer;
      ">X</button>
    </div>
    <div style="padding:12px 15px; text-align:center;">
      <p style="color:#000;">¿Estás seguro de que quieres eliminar esta empanada?</p>
      <button onclick="confirmarEliminar()" style="
          margin:5px;
          padding:10px 15px;
          background-color:#011627;
          color:#fff;
          border:none;
          border-radius:5px;
          cursor:pointer;
      ">Confirmar</button>
    </div>
  </div>
</div>
