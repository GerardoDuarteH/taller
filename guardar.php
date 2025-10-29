<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = obtenerConexionPDO('sqlite'); // Cambia a 'pgsql', 'mysql', etc.

        $imagen_nombre = null;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $archivoTmp = $_FILES['foto']['tmp_name'];
            $tipoMime = mime_content_type($archivoTmp);
            $tamanioMaximo = 2 * 1024 * 1024; // 2 MB
            $permitidos = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp'];

            // Validar tipo MIME
            if (!in_array($tipoMime, $permitidos)) {
                throw new Exception("Formato de imagen no permitido. Solo se permite JPEG, PNG o WEBP.");
            }

            // Validar tamaño del archivo
            if ($_FILES['foto']['size'] > $tamanioMaximo) {
                throw new Exception("El tamaño de la imagen excede el límite de 2 MB.");
            }

            // Obtener la extensión desde el MIME
            $extensiones = [
                'image/jpeg' => 'jpg',
                'image/pjpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];
            $extension = $extensiones[$tipoMime];

            // Crear nombre único
            $imagen_nombre = uniqid('foto_', true) . '.' . $extension;

            // Crear carpeta si no existe
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            // Mover el archivo a la carpeta uploads y verificar éxito
            if (!move_uploaded_file($archivoTmp, 'uploads/' . $imagen_nombre)) {
                throw new Exception("Error al guardar la imagen.");
            }
        }

        // Preparar datos para la inserción
        $stmt = $pdo->prepare("
            INSERT INTO ficha_predio (
                nomenclatura, nro_puerta, manzana, lote, material,
                pisos, suministro_luz, suministro_agua, foto,
                latitud, longitud, responsable, fecha, observaciones
            ) VALUES (
                :nomenclatura, :nro_puerta, :manzana, :lote, :material,
                :pisos, :suministro_luz, :suministro_agua, :foto,
                :latitud, :longitud, :responsable, :fecha, :observaciones
            )
        ");

        $stmt->execute([
            ':nomenclatura' => $_POST['via'],
            ':nro_puerta' => $_POST['nro_puerta'],
            ':manzana' => $_POST['manzana'],
            ':lote' => $_POST['lote'],
            ':material' => $_POST['material'],
            ':pisos' => $_POST['pisos'],
            ':suministro_luz' => $_POST['suministro_luz'],
            ':suministro_agua' => $_POST['suministro_agua'],
            ':foto' => $imagen_nombre,
            ':latitud' => $_POST['latitud'],
            ':longitud' => $_POST['longitud'],
            ':responsable' => $_POST['responsable'],
            ':fecha' => $_POST['fecha'],
            ':observaciones' => $_POST['observaciones']
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Datos guardados correctamente']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
}
