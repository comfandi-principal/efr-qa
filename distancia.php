<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recibir datos del mapa</title>
  <style>
    #mapFrame {
      width: 100%;
      height: 550px;
      border: 1px solid #ccc;
      display: none;
    }
    #toggleMapa {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <h2>Mapa para calcular distancia</h2>

  <button id="toggleMapa">Mostrar Mapa</button>

  <iframe id="mapFrame" src="mapa.php"></iframe>

  <!-- Formulario con origen, destino, coordenadas y distancia -->
  <div id="formulario">
    <p>
      <label for="origen">Origen:</label>
      <input type="text" id="origen" name="origen" readonly>
    </p>
    <p>
      <label for="destino">Destino:</label>
      <input type="text" id="destino" name="destino" readonly>
    </p>
    <p>
      <label for="distancia">Distancia:</label>
      <input type="text" id="distancia" name="distancia" readonly>
    </p>
    <p>
      <label for="coord_origen">Coord Origen:</label>
      <input type="text" id="coord_origen" name="coord_origen" readonly>
    </p>
    <p>
      <label for="coord_destino">Coord Destino:</label>
      <input type="text" id="coord_destino" name="coord_destino" readonly>
    </p>
  </div>

  <script>
    const botonToggle = document.getElementById('toggleMapa');
    const iframeMapa = document.getElementById('mapFrame');

    botonToggle.addEventListener('click', () => {
      iframeMapa.style.display = iframeMapa.style.display === 'none' ? 'block' : 'none';
      botonToggle.textContent = iframeMapa.style.display === 'none' ? 'Mostrar Mapa' : 'Ocultar Mapa';
    });

    // Escuchar mensajes del iframe
    window.addEventListener('message', function (event) {
      if (event.origin !== window.location.origin) return;

      const data = event.data;
      if (data.tipo === 'distancia') {
        document.getElementById('origen').value = data.origen || '';
        document.getElementById('destino').value = data.destino || '';
        document.getElementById('distancia').value = data.valor + ' km';

        // También capturamos las coordenadas
        if (data.coord_origen) {
          document.getElementById('coord_origen').value = `${data.coord_origen.lat}, ${data.coord_origen.lng}`;
        }
        if (data.coord_destino) {
          document.getElementById('coord_destino').value = `${data.coord_destino.lat}, ${data.coord_destino.lng}`;
        }
      }
    });
  </script>

</body>
</html>
