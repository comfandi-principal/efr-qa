<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculador de Distancia</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      /* Tamaño del mapa */
      #map {
        height: 300px;
        width: 100%;
        margin-top: 20px;
      }
    </style>
  </head>
  <body>
    <div class="container mt-5">
      <h1 class="text-center">Calculador de Distancia entre Origen y Destino</h1>

      <!-- Formulario para ingresar origen y destino -->
      <form id="distanceForm">
        <div class="mb-3">
          <label for="origin" class="form-label">Origen</label>
          <input type="text" class="form-control" id="origin" placeholder="Ingrese la dirección de origen">
        </div>
        <div class="mb-3">
          <label for="destination" class="form-label">Destino</label>
          <input type="text" class="form-control" id="destination" placeholder="Ingrese la dirección de destino">
        </div>
        <button type="submit" class="btn btn-primary">Calcular Distancia</button>
      </form>

      <!-- Resultado -->
      <div class="mt-3">
        <h4>Distancia: <span id="output"></span></h4>
      </div>

      <!-- Mapa -->
      <div id="map"></div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Google Maps JavaScript API -->
    <script async defer
      src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places">
    </script>

    <script>
      function initMap() {
        // Mapa inicial
        var map = new google.maps.Map(document.getElementById('map'), {
          zoom: 8,
          center: { lat: 4.711, lng: -74.0721 }  // Centro inicial del mapa (Bogotá)
        });

        // Instancia del servicio Distance Matrix
        var service = new google.maps.DistanceMatrixService();

        // Manejo del formulario
        document.getElementById('distanceForm').addEventListener('submit', function (e) {
          e.preventDefault();
          
          var origin = document.getElementById('origin').value;
          var destination = document.getElementById('destination').value;

          // Petición a la API de Distance Matrix
          service.getDistanceMatrix({
            origins: [origin],
            destinations: [destination],
            travelMode: 'DRIVING',
            unitSystem: google.maps.UnitSystem.METRIC
          }, function (response, status) {
            if (status !== 'OK') {
              alert('Error al calcular la distancia: ' + status);
            } else {
              var distance = response.rows[0].elements[0].distance.text;
              var outputDiv = document.getElementById('output');
              outputDiv.innerHTML = distance;  // Mostrar distancia en el HTML

              // Ajustar el mapa a los puntos de origen y destino
              var bounds = new google.maps.LatLngBounds();
              bounds.extend(response.originAddresses[0]);
              bounds.extend(response.destinationAddresses[0]);
              map.fitBounds(bounds);
            }
          });
        });
      }

      // Llamada a la inicialización del mapa
      window.onload = initMap;
    </script>
  </body>
</html>
