<?php

include("conecta.php");

$result = $conexion ->query("SELECT idr
                              FROM rifa
                             ORDER BY idr ASC");

echo "Total Participantes: ".$total = $result->num_rows;
echo "<br>";

 ?>
<!DOCTYPE html>
<html>
<meta charset="utf-8">
<head>
    <title>017</title>
    <script src="assets/js/017.js"></script>
    <link rel="stylesheet" type="text/css" href="css/017.css">


</head>
<body>
<textarea class="txt">
</textarea>
<br>
<button class="random">Jugar</button>
</div>
</body>
</html>
