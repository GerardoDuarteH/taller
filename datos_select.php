<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
require_once 'conexion.php';

header('Content-Type: application/json');

try {
    $pdo = obtenerConexionPDO('sqlite'); // Cambia el tipo de BD aquí

    // Vías
    $vias = $pdo->query("SELECT id, nombre FROM vias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
	
	// Material
    $materiales = $pdo->query("SELECT id, nombre FROM materiales ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

    // Responsables
    $responsables = $pdo->query("SELECT id, nombre FROM responsables ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'vias' => $vias,
		'material' => $materiales,
        'responsables' => $responsables
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
