<?php
error_reporting(0);
header('Content-Type: application/json');

$cc_colaborador = $_POST['cc_colaborador'] ?? '';
$tipo_cc = $_POST['tipo_cc'] ?? '';

if (empty($cc_colaborador) || empty($tipo_cc)) {
    echo json_encode(['error' => 'Parámetros incompletos']);
    exit;
}

// $url = "http://kamet.comfandi.com.co:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BS_VERIFICADOR_DE_DERECHOS_P&receiverParty=&receiverService=&interface=Verificador_convenios_Out&interfaceNamespace=urn:tcajas.adepcon.com:verificador_convenios:pscd_verificarderecho";
$url = "http://10.205.100.21:50000/XISOAPAdapter/MessageServlet?senderParty=&senderService=BS_VERIFICADOR_DE_DERECHOS_P&receiverParty=&receiverService=&interface=os_VERIFICADOR_DE_DERECHOS_PSCD_VerificarDerecho_SI&interfaceNamespace=urn:tcajas.adepcon.com:verificador_de_derechos:pscd_verificarderecho";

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
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: text/xml; charset=utf-8",
    "Content-Length: " . strlen($xml),
    "SOAPAction: \"\""
]);
curl_setopt($ch, CURLOPT_USERPWD, "interfaz_icg:1nt3rf4z1cg");

$response = curl_exec($ch);

if ($response) {
    $xml = simplexml_load_string($response);
    $titular = [
        'documento' => (string)$xml->xpath('//TitularNumeroDocumento')[0] ?? '',
        'nombre' => trim((string)$xml->xpath('//TitularPrimerNombre')[0] . ' ' . $xml->xpath('//TitularPrimerApellido')[0])
    ];
    
    $beneficiarios = [];
    foreach ($xml->xpath('//pacs') as $pac) {
        if (!empty(trim((string)$pac->PACNumeroDocumento))) {
            $beneficiarios[] = [
                'tipoDocumentoBen' => (string)$pac->PACTipoDocumento,
                'documento' => (string)$pac->PACNumeroDocumento,
                'nombre' => trim((string)$pac->PACPrimerNombre . ' ' . $pac->PACPrimerApellido),
                'parentesco' => (string)$pac->Parentesco,
                'catSalarial' => (string)$pac->PACCategoriaSalarial

            ];
        }
    }
    
    echo json_encode([
        'titular' => $titular,
        'beneficiarios' => $beneficiarios,
        'total' => count($beneficiarios)
    ]);
} else {
    echo json_encode(['error' => 'Error en el servicio']);
}

curl_close($ch);
?>