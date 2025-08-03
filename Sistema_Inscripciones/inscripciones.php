<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Inscripción al Curso - ERS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", sans-serif; }

    body { background: #f4f8fb; padding: 20px; color: #333; }

    .container {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2, h3 { text-align: center; color: #004a99; margin-bottom: 20px; }

    form label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    form input[type="text"],
    form input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn:hover { background-color: #0056b3; }

    .info {
      background: #eaf6ff;
      border-left: 5px solid #007bff;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      font-size: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: center;
    }

    th {
      background: #004a99;
      color: white;
    }

    .edit-btn, .delete-btn {
      padding: 5px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 13px;
    }

    .edit-btn {
      background-color: #ffc107;
      color: #333;
      margin-right: 5px;
    }

    .delete-btn {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Inscripción al Curso</h2>

    <form id="form-participante">
      <label for="dni">DNI:</label>
      <input type="text" id="dni" name="dni" required>

      <label for="nombre">Apellidos y Nombres:</label>
      <input type="text" id="nombre" name="nombre" required>

      <label for="puesto">Puesto de trabajo:</label>
      <input type="text" id="puesto" name="puesto" required>

      <label for="empresa">Empresa:</label>
      <input type="text" id="empresa" name="empresa" required>

      <button type="button" class="btn" onclick="guardarParticipante()">Guardar Participante</button>
    </form>

    <div class="info">
      También puedes cargar varios participantes con nuestro formato Excel.
    </div>
    <p>
      📅 <a href="formato_inscripcion.xlsx" download>Descargar Formato Excel</a>
    </p>
    <form id="excel-form">
      <input type="file" id="excel-file" name="archivo_excel" accept=".xlsx" required>
      <button type="submit" class="btn">Enviar Participantes desde Excel</button>
    </form>

    <div style="margin-top: 40px;">
      <h3>Participantes Guardados (Ingreso Manual)</h3>
      <table id="tabla-participantes">
        <thead>
          <tr>
            <th>ID</th><th>DNI</th><th>Nombres</th><th>Puesto</th><th>Empresa</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

    <div id="verificacion-container" style="display:none; margin-top: 40px;">
      <h3>Participantes Cargados desde Excel</h3>
      <div class="info">✅ Revisa que los datos sean correctos antes de enviar.</div>
      <table id="tabla-excel">
        <thead>
          <tr>
            <th>ID</th><th>DNI</th><th>Nombres</th><th>Puesto</th><th>Empresa</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <button class="btn" onclick="confirmarInscripcion()">✅ Confirmar Inscripción</button>
      <!-- Botón Guardar Manual -->
<button class="btn" onclick="guardarManualEnBD()">💾 Guardar Participantes Manuales</button>

<form id="form-manual-db" method="POST" action="guardar_participantes.php" style="display: none;">
  <input type="hidden" name="datos" id="datos-json">
</form>

    </div>
  </div>

  <script>
    const tablaManual = document.querySelector("#tabla-participantes tbody");
    const tablaExcel = document.querySelector("#tabla-excel tbody");
    const verificacionContainer = document.getElementById("verificacion-container");

    let participantes = [];
    let participantesExcel = [];
    let indexEditar = null;

    function guardarParticipante() {
      const f = document.getElementById("form-participante");
      const participante = {
        dni: f.dni.value,
        nombre: f.nombre.value,
        puesto: f.puesto.value,
        empresa: f.empresa.value,
      };

      if (indexEditar !== null) {
        participantes[indexEditar] = participante;
        indexEditar = null;
      } else {
        participantes.push(participante);
      }

      actualizarTablaManual();
      f.reset();
    }

    function actualizarTablaManual() {
      tablaManual.innerHTML = "";
      participantes.forEach((p, index) => {
        tablaManual.innerHTML += `<tr>
          <td>${index + 1}</td>
          <td>${p.dni}</td>
          <td>${p.nombre}</td>
          <td>${p.puesto}</td>
          <td>${p.empresa}</td>
          <td>
            <button class="edit-btn" onclick="editar(${index})">Editar</button>
            <button class="delete-btn" onclick="eliminar(${index})">Eliminar</button>
          </td>
        </tr>`;
      });
    }

    function editar(index) {
      const p = participantes[index];
      const f = document.getElementById("form-participante");
      f.dni.value = p.dni;
      f.nombre.value = p.nombre;
      f.puesto.value = p.puesto;
      f.empresa.value = p.empresa;
      indexEditar = index;
    }

    function eliminar(index) {
      if (confirm("¿Eliminar este participante?")) {
        participantes.splice(index, 1);
        actualizarTablaManual();
      }
    }

    document.getElementById("excel-form").addEventListener("submit", function (e) {
      e.preventDefault();
      const file = document.getElementById("excel-file").files[0];
      if (!file) return alert("Selecciona un archivo Excel.");

      const reader = new FileReader();
      reader.onload = function (e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: "array" });
        const sheet = workbook.Sheets[workbook.SheetNames[0]];
        const json = XLSX.utils.sheet_to_json(sheet, { header: 1 });

        participantesExcel = [];

        for (let i = 4; i < json.length; i++) {
          const row = json[i];
          if (!row || row.length < 5) continue;

          participantesExcel.push({
            dni: row[1] || "",
            nombre: row[2] || "",
            puesto: row[3] || "",
            empresa: row[4] || "",
          });
        }

        actualizarTablaExcel();
        verificacionContainer.style.display = "block";
      };
      reader.readAsArrayBuffer(file);
    });

    function actualizarTablaExcel() {
      tablaExcel.innerHTML = "";
      participantesExcel.forEach((p, index) => {
        tablaExcel.innerHTML += `<tr>
          <td>${index + 1}</td>
          <td>${p.dni}</td>
          <td>${p.nombre}</td>
          <td>${p.puesto}</td>
          <td>${p.empresa}</td>
        </tr>`;
      });
    }

    function confirmarInscripcion() {
      alert("✅ Participantes confirmados correctamente.");
    }
    function guardarManualEnBD() {
  if (participantes.length === 0) {
    alert("No hay participantes manuales para guardar.");
    return;
  }

  const confirmacion = confirm("¿Deseas guardar todos los participantes en la base de datos?");
  if (!confirmacion) return;

  const datosJSON = JSON.stringify(participantes);
  document.getElementById("datos-json").value = datosJSON;
  document.getElementById("form-manual-db").submit();
}

  </script>
</body>
</html>
