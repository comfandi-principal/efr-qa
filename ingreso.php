<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>validacion de ingreso</title>
</head>
<body>

<?php

  include("conecta.php");
  include ("csrf.php");

  $usuario_LDAP = $_POST["login"];
  $contrasena_LDAP = $_POST["clave"];
  $token = $_POST["token"];

  //desactivamos los errores por seguridad
  //error_reporting(0);
  //error_reporting(E_ALL); //activar los errores (en modo depuración)

  $servidor_LDAP = "10.5.100.8";
  //$servidor_LDAP = "10.5.100.8:636";
  $servidor_dominio = "COMFANDI.COM.CO";
  $ldap_dn = "dc=Comfandi,dc=com,dc=co";


  $cons = ("SELECT COUNT(*) AS tot
              FROM colaboradores c
             WHERE c.cedula = '$usuario_LDAP'
               AND estado = 'A' ");

$result = $conexion->query($cons);
$row = $result->fetch_assoc();

$aux = $row['tot'];

if ($aux == 0){

  header("Location: login.php?r=3");

} 
else
{

  
  $result1 = $conexion -> query("SELECT distinct(cedula) cedula,tipo,codigo,clave,contrasena,menu,aprobadorefr
                                   FROM colaboradores c
                                  WHERE c.cedula = '$usuario_LDAP'
                                    AND estado = 'A' ");

  $row1 = $result1->fetch_assoc();
  $tipo = $row1['tipo'];
  $_SESSION['cli'] = $row1['cedula'];
  $_SESSION['tipo'] = $tipo;
  $_SESSION['rol'] = $row1['aprobadorefr'];
  $_SESSION['cod'] = $row1['codigo'];
  $_SESSION['clv'] = $row1['clave'];
  $_SESSION['menu'] = $row1['menu'];
  $actual = $row1['contrasena'];

  if ($tipo == 0)
  {
   
    

    $_SESSION['p'] == 1;
    $clave = md5($contrasena_LDAP);

    if ($actual == $clave )
    {

      if ($actual == MD5($usuario_LDAP))
      {
        header("Location: cambiarclave.php");
      }
      else
      {
                  
          $result2 = $conexion -> query ("SELECT COUNT(*) pen
                                            FROM solicitud 
                                          WHERE aprobador = '$usuario_LDAP'
                                            AND estado = 'P'");
                                              
          $row2 = $result2->fetch_assoc();

          if ($row2['pen'] > 0) 
          {
              header("Location: seguimiento.php");
          }
          else 
          { 
              header("Location: registroefr.php");
          }

      }

    } 
    else
    {
      header("Location: login.php?r=2");
    }

  }
  else if (isset($usuario_LDAP, $contrasena_LDAP) && csrf::checkTokenCSRF($token))
  {
                
      $conectado_LDAP = ldap_connect($servidor_LDAP);
      ldap_set_option($conectado_LDAP, LDAP_OPT_PROTOCOL_VERSION, 3);
      ldap_set_option($conectado_LDAP, LDAP_OPT_REFERRALS, 0);

     if (isset($conectado_LDAP))  // Valida conexion al servidor ldap
     { 
          //echo "<br>Conectado correctamente al servidor LDAP " . $servidor_LDAP;
          $autenticado_LDAP = ldap_bind($conectado_LDAP,
          $usuario_LDAP . "@" . $servidor_dominio, $contrasena_LDAP);

          /*if ($autenticado_LDAP)  //autentica usuarios del dominio
          {*/
              //echo "<br>Autenticación en servidor LDAP desde Apache y PHP correcta."; 

             
              $result1 = $conexion -> query ("SELECT COUNT(*) pen
                                                FROM solicitud 
                                               WHERE aprobador = '$usuario_LDAP'
                                                 AND estado = 'P'");
                                                
              $row1 = $result1->fetch_assoc();

              if ($row1['pen'] > 0) {
                  header("Location: seguimiento.php");
              }
              else { 
                    header("Location: registroefr.php");
                    
                    }
                
        /*}
        else
        {
          header("Location: login.php?r=5");
        }*/

      } 

    } 
    else 
    {

      header("Location: login.php?r=1");

    } 

  

}
  
?>

</body>
</html>
