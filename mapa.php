<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Mapa - Selección Origen y Destino</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    #map { height: 500px; }
    body { font-family: Arial, sans-serif; padding: 10px; }
  </style>
</head>
<body>

<p>Clic para seleccionar Origen y luego Destino. <br>
Haz clic sobre un marcador para borrarlo individualmente.</p>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const apiKey = '5b3ce3597851110001cf6248ad770f30e9e54d2bbed94be5b377ce36'; // Tu API Key ORS
  const map = L.map('map').setView([3.4516, -76.5320], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  let origenMarker = null;
  let destinoMarker = null;
  let lineaRuta = null;

  let coordenadasOrigen = null;
  let coordenadasDestino = null;
  let direccionOrigen = '';
  let direccionDestino = '';

  map.on('click', async function (e) {
    const { lat, lng } = e.latlng;

    if (!origenMarker) {
      coordenadasOrigen = { lat, lng };
      origenMarker = L.marker([lat, lng]).addTo(map).bindPopup('Origen').openPopup();
      direccionOrigen = await obtenerDireccion(lat, lng);

      // Evento para borrar origen
      origenMarker.on('click', function () {
        map.removeLayer(origenMarker);
        origenMarker = null;
        coordenadasOrigen = null;
        direccionOrigen = '';

        // Si había línea de ruta, eliminarla
        if (lineaRuta) {
          map.removeLayer(lineaRuta);
          lineaRuta = null;
        }
      });

    } else if (!destinoMarker) {
      coordenadasDestino = { lat, lng };
      destinoMarker = L.marker([lat, lng]).addTo(map).bindPopup('Destino').openPopup();
      direccionDestino = await obtenerDireccion(lat, lng);
      await calcularDistancia();

      // Evento para borrar destino
      destinoMarker.on('click', function () {
        map.removeLayer(destinoMarker);
        destinoMarker = null;
        coordenadasDestino = null;
        direccionDestino = '';

        // Si había línea de ruta, eliminarla
        if (lineaRuta) {
          map.removeLayer(lineaRuta);
          lineaRuta = null;
        }
      });

    }
  });

  async function calcularDistancia() {
    if (!coordenadasOrigen || !coordenadasDestino) return;

    const url = `https://api.openrouteservice.org/v2/directions/driving-car?api_key=${apiKey}&start=${coordenadasOrigen.lng},${coordenadasOrigen.lat}&end=${coordenadasDestino.lng},${coordenadasDestino.lat}`;

    try {
      const res = await fetch(url);
      const data = await res.json();
      const distanciaKm = data.features[0].properties.summary.distance / 1000;

      // Dibujar la ruta
      const coords = data.features[0].geometry.coordinates.map(coord => [coord[1], coord[0]]);
      if (lineaRuta) map.removeLayer(lineaRuta);
      lineaRuta = L.polyline(coords, { color: 'blue' }).addTo(map);
      map.fitBounds(lineaRuta.getBounds());

      // Enviar datos al padre (si fuera necesario)
      window.parent.postMessage({
        tipo: 'distancia',
        origen: direccionOrigen,
        destino: direccionDestino,
        coord_origen: coordenadasOrigen,
        coord_destino: coordenadasDestino,
        valor: distanciaKm.toFixed(2)
      }, '*');

    } catch (error) {
      console.error('Error al calcular distancia', error);
    }
  }

  async function obtenerDireccion(lat, lng) {
    const url = `https://api.openrouteservice.org/geocode/reverse?api_key=${apiKey}&point.lat=${lat}&point.lon=${lng}&size=1`;

    try {
      const response = await fetch(url);
      const data = await response.json();
      if (data.features.length > 0) {
        return data.features[0].properties.label;
      } else {
        return "Dirección no encontrada";
      }
    } catch (error) {
      console.error('Error obteniendo la dirección:', error);
      return "Error al obtener dirección";
    }
  }
</script>
</body>
</html>
