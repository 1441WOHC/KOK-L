<?php
// config/database.php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        // 1. Cargar la configuración segura desde fuera de htdocs
        // Ajusta la ruta si es necesario. '..' significa "subir un nivel"
        // Asumiendo que tu proyecto está en C:\xampp\htdocs\tu_proyecto\
        // Esta ruta relativa sube 3 niveles (proyecto, htdocs, xampp) y entra a config_segura
        
        // --- CALCULA LA RUTA SEGURA ---
        // __DIR__ es la carpeta actual (C:\xampp\htdocs\tu_proyecto\config)
        // dirname(__DIR__) es la raíz del proyecto (C:\xampp\htdocs\tu_proyecto)
        // dirname(dirname(__DIR__)) es htdocs (C:\xampp\htdocs)
        // dirname(dirname(dirname(__DIR__))) es xampp (C:\xampp)
        $configPath = dirname(dirname(dirname(__DIR__))) . '/config_segura/config_db.php';

        if (!file_exists($configPath)) {
            // Detener todo si no encontramos el archivo de config.
            die("Error crítico: No se encuentra el archivo de configuración de la base de datos.");
        }

        $config = require($configPath);
        
        $this->host = $config['host'];
        $this->db_name = $config['db_name'];
        $this->username = $config['username'];
        $this->password = $config['password'];
    }

    public function getConnection() {
        $this->conn = null;
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name;
        
        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Opciones de PDO
            $this->conn->exec("set names utf8");
            
            // ✅ MODO DE ERROR: Sigue lanzando excepciones (bueno)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // ✅ TIMEOUT: 5 segundos sigue siendo una buena idea
            $this->conn->setAttribute(PDO::ATTR_TIMEOUT, 5);

            // ✅ Emular prepares: Buena práctica para seguridad extra contra inyección SQL
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch(PDOException $exception) {
            
            // --- 4. MANEJO DE ERRORES EN PRODUCCIÓN ---
            // NO muestres el error al usuario.
            // echo "Error de conexión: " . $exception->getMessage(); // <-- Esto es INSEGURO
            
            // En su lugar, regístralo en el log de errores del servidor
            error_log("Error de conexión a BD: " . $exception->getMessage());
            
            // Muestra un mensaje genérico al usuario
            echo "Error de conexión: No se pudo conectar a la base de datos. Intente más tarde.";
            
            // Y detienes la ejecución
            exit;
        }
        
        return $this->conn;
    }
}

// Configuraciones generales del sistema (mejor mover esto al script principal que llame a la BD)
date_default_timezone_set('America/Panama');
?>