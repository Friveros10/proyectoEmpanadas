const API_URL = "http://localhost:3000/empanadas";
let empanadaAEliminar = null;

async function cargarEmpanadas() {
  const res = await fetch(API_URL);
  const data = await res.json();
  const tbody = document.querySelector("#tablaEmpanadas tbody");
  tbody.innerHTML = "";
  data.forEach((emp) => {
    tbody.innerHTML += `
      <tr>
        <td>${emp.name}</td>
        <td>${emp.type}</td>
        <td>${emp.filling}</td>
        <td> $ ${parseFloat(emp.price).toFixed(0)}</td>
        <td>${emp.is_sold_out ? "Sí" : "No"}</td>
        <td class="acciones">
            <button class="editar" style="background-color:#fff; color:#011627;" onclick="editarEmpanada(${
              emp.id
            })"><i class="fas fa-pencil-alt"></i></button>
            <button class="eliminar" style="background-color:#fff; color:#011627;" onclick="mostrarModalEliminar(${
              emp.id
            })"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
    `;
  });
}

function mostrarFormulario() {
  document.getElementById("formularioModal").style.display = "flex";
  document.getElementById("tituloForm").innerText = "Nueva Empanada";
  document.getElementById("empanadaId").value = "";
  document.getElementById("nombre").value = "";
  document.getElementById("tipo").value = "";
  document.getElementById("relleno").value = "";
  document.getElementById("precio").value = "";
  document.getElementById("agotadoContainer").style.display = "none";
  document.getElementById("agotado").value = "false";
}

function cancelarFormulario() {
  document.getElementById("formularioModal").style.display = "none";
}

async function guardarEmpanada() {
  const id = document.getElementById("empanadaId").value;
  const emp = {
    name: document.getElementById("nombre").value,
    type: document.getElementById("tipo").value,
    filling: document.getElementById("relleno").value,
    price: parseFloat(document.getElementById("precio").value),
    is_sold_out: document.getElementById("agotado").value === "true" ? 1 : 0,
  };
  const method = id ? "PUT" : "POST";
  const url = id ? `${API_URL}/${id}` : API_URL;
  await fetch(url, {
    method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(emp),
  });
  cancelarFormulario();
  cargarEmpanadas();
}

async function editarEmpanada(id) {
  const res = await fetch(`${API_URL}/${id}`);
  const emp = await res.json();
  mostrarFormulario();
  document.getElementById("tituloForm").innerText = "Editar Empanada";
  document.getElementById("empanadaId").value = emp.id;
  document.getElementById("nombre").value = emp.name;
  document.getElementById("tipo").value = emp.type;
  document.getElementById("relleno").value = emp.filling;
  document.getElementById("precio").value = parseFloat(emp.price).toFixed(0);
  
  const agotadoContainer = document.getElementById("agotadoContainer");
  agotadoContainer.style.display = "block";
  document.getElementById("agotado").value =
    emp.is_sold_out === 1 ? "true" : "false";
}

function mostrarModalEliminar(id) {
  empanadaAEliminar = id;
  document.getElementById("eliminarModal").style.display = "flex";
}

function cancelarEliminar() {
  empanadaAEliminar = null;
  document.getElementById("eliminarModal").style.display = "none";
}

async function confirmarEliminar() {
  if (empanadaAEliminar !== null) {
    await fetch(`${API_URL}/${empanadaAEliminar}`, { method: "DELETE" });
    cargarEmpanadas();
    cancelarEliminar();
  }
}

cargarEmpanadas();
