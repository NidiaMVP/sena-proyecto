<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liquidador de Nómina</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background: linear-gradient(135deg, #c9e4ff, #ffffff);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
    }

    .card {
      background: #ffffff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 580px;
      margin: 30px;
      border: solid #0077cc;
    }

    h2 {
      margin-bottom: 20px;
      color: #000000;
      text-align: center;
    }

    label {
      display: block;
      margin: 12px 0 6px;
      color: #333333;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #000000;
      border-radius: 6px;
      font-size: 1rem;
      margin-bottom: 8px;
    }

    button {
      margin-top: 15px;
      width: 100%;
      padding: 14px;
      background: #0077cc;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #005fa3;
    }

    button.red {
      background: #cc0000;
      margin-top: 10px;
    }

    button.red:hover {
      background: #a30000;
    }

    #resultado {
      margin-top: 20px;
      font-size: 1rem;
      color: #111111;
      background: #f9f9f9;
      border-radius: 6px;
      padding: 15px;
      border: 1px solid #ddd;
    }

    #resultado h3 {
      margin-top: 0;
      color: #0077cc;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Liquidador de Nómina</h2>

    <form id="formNomina">
      <label>Nombre del empleado</label>
      <input type="text" id="nombre" name="nombre_empleado" required>

      <label>Cédula de ciudadanía</label>
      <input type="text" id="cedula" name="cedula" required>

      <label>Salario mensual (COP)</label>
      <input type="number" id="salario" name="salario_mensual" required>

      <label>Días laborados</label>
      <input type="number" id="dias" name="dias_laborados" required>

      <label>Horas extras diurnas</label>
      <input type="number" id="hed" name="horas_extras_diurnas" value="0">

      <label>Horas extras nocturnas</label>
      <input type="number" id="hen" name="horas_extras_nocturnas" value="0">

      <label>Horas extras diurnas festivas</label>
      <input type="number" id="hedf" name="horas_extras_diurnas_festivas" value="0">

      <label>Horas extras nocturnas festivas</label>
      <input type="number" id="henf" name="horas_extras_nocturnas_festivas" value="0">

      <input type="hidden" id="total_liquidacion" name="total_liquidacion">

      <button type="button" onclick="liquidar()">Calcular liquidación</button>
      <div id="resultado"></div>
      <button type="button" id="imprimir" style="display:none;" onclick="imprimirPDF()">Imprimir Nómina</button>
      <button type="button" class="red" onclick="window.location.href='Acciones_jefe.html'">Volver al Índice</button>
    </form>
  </div>

  <script>
    const SMLV = 1423500;
    const SUB_TRANSPORTE = 200000;

    let idGuardado = null;

    function liquidar() {
      const nombre = document.getElementById('nombre').value.trim();
      const cedula = document.getElementById('cedula').value.trim();
      const salario = parseFloat(document.getElementById('salario').value);
      const dias = parseInt(document.getElementById('dias').value);
      const hed = parseInt(document.getElementById('hed').value) || 0;
      const hen = parseInt(document.getElementById('hen').value) || 0;
      const hedf = parseInt(document.getElementById('hedf').value) || 0;
      const henf = parseInt(document.getElementById('henf').value) || 0;

      if (!nombre || !cedula || salario <= 0 || dias <= 0) {
        alert("Por favor complete todos los campos correctamente.");
        return;
      }

      const valorDia = salario / 30;
      const salarioBasico = valorDia * dias;
      const subsidio = (salario <= 2 * SMLV) ? SUB_TRANSPORTE * (dias / 30) : 0;
      const valorHora = salario / 240;

      const pagoHED = hed * valorHora * 1.25;
      const pagoHEN = hen * valorHora * 1.75;
      const pagoHEDF = hedf * valorHora * 2;
      const pagoHENF = henf * valorHora * 2.5;

      const devengado = salarioBasico + subsidio + pagoHED + pagoHEN + pagoHEDF + pagoHENF;
      const eps = (devengado - subsidio) * 0.04;
      const pension = (devengado - subsidio) * 0.04;
      const totalDeducciones = eps + pension;
      const netoPagar = devengado - totalDeducciones;

      document.getElementById('total_liquidacion').value = netoPagar.toFixed(2);

      document.getElementById('resultado').innerHTML = `
        <h3>Liquidación</h3>
        <p><b>Empleado:</b> ${nombre}</p>
        <p><b>Cédula:</b> ${cedula}</p>
        <p><b>Salario básico:</b> $${salarioBasico.toLocaleString('es-CO')}</p>
        <p><b>Subsidio:</b> $${subsidio.toLocaleString('es-CO')}</p>
        <p><b>Total Neto a Pagar:</b> <span style="color:#cc0000;font-weight:bold;">$${netoPagar.toLocaleString('es-CO')}</span></p>
      `;

      // Guardar automáticamente
      guardarAutomaticamente();
    }

    function guardarAutomaticamente() {
      const datos = new FormData(document.getElementById('formNomina'));

      fetch("../Php/guardar_nomina.php", {
        method: "POST",
        body: datos
      })
      .then(res => res.text())
      .then(resp => {
        console.log("Respuesta:", resp);
        if (resp.startsWith("OK_")) {
          idGuardado = resp.replace("OK_", "");
          document.getElementById('imprimir').style.display = 'block';
        } else {
          alert("Error al guardar la nómina.");
        }
      })
      .catch(err => console.error("Error:", err));
    }

    function imprimirPDF() {
      if (idGuardado) {
        window.open(`../Php/imprimir_nomina.php?id_nomina=${idGuardado}`, "_blank");
      } else {
        alert("No se ha guardado la nómina.");
      }
    }
  </script>
</body>
</html>
