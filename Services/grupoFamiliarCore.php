<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set("America/Lima");
session_start();

$rol = $_SESSION['rol'] ?? null;
if ($rol == 2) {

  $_POST['cc_colaborador'] = '10558511';
  $_POST['tipo_cc'] = 'CO1C';
  $cc_colaborador = $_POST['cc_colaborador'];
  $tipo_cc = $_POST['tipo_cc'];


  $url = "http://kamet.comfandi.com.co:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BS_VERIFICADOR_DE_DERECHOS_P&receiverParty=&receiverService=&interface=Verificador_convenios_Out&interfaceNamespace=urn:tcajas.adepcon.com:verificador_convenios:pscd_verificarderecho";

  // XML
  $xml = <<<XML
  <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:urn="urn:tcajas.adepcon.com:verificador_de_derechos:pscd_verificarderecho">
    <soapenv:Header/>
    <soapenv:Body>
      <urn:VERIFICADOR_DE_DERECHOS_PSCD_VerificarDerecho_MT>
        <document>{$cc_colaborador}</document>
        <document_type>{$tipo_cc}</document_type>
        <service></service>
        <application>?</application>
        <IdSerialContacto>?</IdSerialContacto>
        <IdSerialProximidad>?</IdSerialProximidad>
        <attributes>
          <name>?</name>
          <value>?</value>
        </attributes>
      </urn:VERIFICADOR_DE_DERECHOS_PSCD_VerificarDerecho_MT>
    </soapenv:Body>
  </soapenv:Envelope>
XML;

  $ch = curl_init($url);

  // Opciones cURL
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: text/xml; charset=utf-8",
    "Content-Length: " . strlen($xml),
    "SOAPAction: \"\""
  ]);
  curl_setopt($ch, CURLOPT_USERPWD, "interfaz_icg:1nt3rf4z1cg");

  // Ejecutar la petición
  $response = curl_exec($ch);

  if (curl_errno($ch)) {
    echo 'Error en cURL: ' . curl_error($ch);
  } else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

    echo "<br><strong>HTTP Status:</strong> $httpCode";
    echo "<br><strong>Content-Type:</strong> $contentType";
    if ($response) {
      $xml = simplexml_load_string($response);

      // Extraer datos del titular
      $titular = [
        'documento' => (string)$xml->xpath('//TitularNumeroDocumento')[0],
        'tipo_documento' => (string)$xml->xpath('//TitularTipoDocumento')[0],
        'nombre' => (string)$xml->xpath('//TitularPrimerNombre')[0],
        'apellido' => (string)$xml->xpath('//TitularPrimerApellido')[0],
        'categoria' => (string)$xml->xpath('//TitularCategoriaSalarial')[0],
        'estado' => (string)$xml->xpath('//TitularEstado')[0],
        'fecha_inicio' => (string)$xml->xpath('//TitularFechaInicioVigencia')[0]
      ];

      // Extraer beneficiarios (pacs) si hay
      $beneficiarios = [];
      $pacsNodes = $xml->xpath('//pacs');

      if ($pacsNodes) {
        foreach ($pacsNodes as $pac) {
          // Verificar si el nodo pacs contiene datos reales
          $documento = trim((string)$pac->PACNumeroDocumento);
          $nombre = trim((string)$pac->PACPrimerNombre);
          $apellido = trim((string)$pac->PACPrimerApellido);

          // Si todos los campos clave están vacíos, saltar este registro
          if (empty($documento) && empty($nombre) && empty($apellido)) {
            continue;
          }

          $beneficiarios[] = [
            'documento' => $documento,
            'tipo_documento' => trim((string)$pac->PACTipoDocumento),
            'nombre' => $nombre,
            'apellido' => $apellido,
            'categoria' => trim((string)$pac->PACCategoriaSalarial),
            'estado' => trim((string)$pac->estadoBeneficiario),
            'parentesco' => trim((string)$pac->Parentesco),
            'descripcion_parentesco' => trim((string)$pac->DescripcionParentesco)
          ];
        }
      }

      $sinBeneficiarios = empty($beneficiarios);

      $resultado = [
        'titular' => $titular,
        'beneficiarios' => $sinBeneficiarios ? 'Sin beneficiarios registrados' : $beneficiarios,
        'mensaje' => $sinBeneficiarios ? 'No se encontraron beneficiarios activos' : 'Beneficiarios: ' . count($beneficiarios)
      ];

      // Convertir a JSON con formato
      $json = json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

      // Mostrar JSON formateado
      echo "<h3>Respuesta:</h3>";
      echo '<pre>' . htmlspecialchars($json) . '</pre>';
    }
  }

  curl_close($ch);
} else {
  header('location: ../Services/login.php');
  exit;
}
