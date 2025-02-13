<?php

error_reporting(0);

include("conecta.php");

$opcion = $_POST["idb"];

$ban = $_POST["ban"];

if ($ban == 1) {

   $result2 = $conexion ->query("SELECT idb,beneficio,
                                        CASE WHEN estado = 'A' THEN 'Activo'
                                             WHEN estado = 'I' THEN 'Inactivo' END AS estado,
                                        descripcion
								           FROM beneficios
                                  WHERE referencia = '$opcion'
					                   ORDER BY  beneficio asc");

   
    echo $html = "<table class='table'>
               <thead>
               <tr>
                  <th scope='col'>Id</th>
                  <th scope='col'>Beneficio</th>
                  <th scope='col'>Descripción</th>
                  <th scope='col'>Acción</th>
               </tr>
               </thead>";

               while($row2 = $result2->fetch_assoc()){

                  $id = $row2['idb'];

                echo $html = "<tbody>
                                 <tr>
                                    <th scope='row'>". $id."</th>
                                    <td><textarea class='form-control' name='benef'
                                         id='benef' rows='4' cols='50'>".$row2['beneficio']."</textarea></td>
                                    <td><textarea class='form-control' name='desc'
                                          id='desc' rows='10' cols='250'>".$row2['descripcion']."</textarea></td>
                                    <td><button type='button' class='btn btn-primary btn-xs' title='Guardar' onclick='redireccionar(".$id.")'>Guardar
                                          <span class='glyphicon glyphicon-floppy-saved' aria-hidden='true'>
                                        </button>
                                    </td>
                                    </tr>
                              </tbody>";
         
               }


  
   }

else {


   $result2 = $conexion ->query("SELECT idb,beneficio,
                                        CASE WHEN estado = 'A' THEN 'Activo'
                                             WHEN estado = 'I' THEN 'Inactivo' END AS estado
								           FROM beneficios
                                  WHERE referencia = '$opcion'
					                   ORDER BY  beneficio asc");


      while($row2 = $result2->fetch_assoc()){

         echo $html ="<div class='form-check'>
                     <input class='form-check-input' type='radio' name='beneficio' 
                        id='beneficio' value='{$row2['idb']}'>
                     <label class='form-check-label' style='width: 560px;' for='beneficio'>{$row2['beneficio']}
                     </label>
                     <label class='form-check-label' for='beneficio'>{$row2['estado']}
                     </label>
                     </div>";

      }
   }

 


?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>

   <script src="assets/js/jquery-3.6.0.min.js" type="text/javascript"></script>
  
   <script>
         function redireccionar(id) {
            alert(id);
         }
   </script>

</head>
<body>
   
</body>
</html>
