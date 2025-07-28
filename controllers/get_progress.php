<?php
session_start();
header('Content-Type: application/json');

$progress = $_SESSION['upload_progress'] ?? [
    'status' => 'inactive',
    'message' => 'No hay carga en progreso',
    'total' => 0,
    'processed' => 0
];

echo json_encode($progress);