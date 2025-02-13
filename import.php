<?php
include("conecta.php");

$cps = $_POST['centro'];

if(isset($_POST['import_data'])){
// validate to check uploaded file is a valid csv file

$file_mimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
if(!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'],$file_mimes)){

if(is_uploaded_file($_FILES['file']['tmp_name'])){

$csv_file = fopen($_FILES['file']['tmp_name'], 'r');
//fgetcsv($csv_file);
// get data records from csv file
while(($emp_record = fgetcsv($csv_file)) !== FALSE){
// Check if employee already exists with same email
$result = $conexion ->query("SELECT idr,cedula,nombres FROM rifa");
$resultset = $result->fetch_assoc();
// if employee already exist then update details otherwise insert new record


$result1 = $conexion ->query("INSERT INTO rifa (cedula,nombres,ganador,sede) VALUES('$emp_record[0]','$emp_record[1]','0','$cps')");

}
fclose($csv_file);
$import_status = '?import_status=success';
} else {
$import_status = '?import_status=error';
}
} else {
$import_status = '?import_status=invalid_file';
}
}
header("Location: inicio.php".$import_status);
?>
