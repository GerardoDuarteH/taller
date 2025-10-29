<?php
function obtenerConexionPDO($tipo = '') {
	// Credenciales de conexión (puedes modificar según tu entorno)
    $host = 'localhost';
    $puerto = '5432';
    $nombre_bd = 'urbano';
    $usuario = 'postgres';
    $contrasena = '123456';

    try {
        switch ($tipo) {
            case 'mysql':
                $dsn = "mysql:host=$host;dbname=$nombre_bd;charset=utf8mb4";
                $pdo = new PDO($dsn, $usuario, $contrasena, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                break;

            case 'pgsql':
                $dsn = "pgsql:host=$host;port=$puerto;dbname=$nombre_bd";
                $pdo = new PDO($dsn, $usuario, $contrasena, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                // Aseguramos UTF8 en la conexión
                $pdo->exec("SET NAMES 'UTF8'");
                break;

            case 'sqlsrv':
                // Agregamos CharacterSet=UTF-8 para conexión con UTF8
                $dsn = "sqlsrv:Server=$host;Database=$nombre_bd;CharacterSet=UTF-8";
                $pdo = new PDO($dsn, $usuario, $contrasena, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                break;

            case 'oci':
                $dsn = "oci:dbname=//$host/$nombre_bd;charset=AL32UTF8";
                $pdo = new PDO($dsn, $usuario, $contrasena, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                break;

            case 'sqlite':
				$rutaBD = __DIR__ . "/$nombre_bd.sqlite";
				if (!file_exists($rutaBD)) {
					throw new Exception("La base de datos SQLite no existe en: $rutaBD");
				}
				$dsn = "sqlite:" . $rutaBD;
                $pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                break;

            default:
                throw new Exception("Tipo de base de datos no soportado");
        }

        return $pdo;

    } catch (PDOException $e) {
        die("Error al conectar con la base de datos: " . $e->getMessage());
    }
}
