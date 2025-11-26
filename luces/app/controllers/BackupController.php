<?php

// Incluir el modelo de respaldo
require_once '../models/BackupModel.php';

class BackupController {
    private $BackupModel;
    private $db_host;
    private $db_user;
    private $db_pass;
    private $db_name;

    public function __construct($connection) {
        // Obtener credenciales de la base de datos
        global $server, $user, $password, $db;
        $this->db_host = $server;
        $this->db_user = $user;
        $this->db_pass = $password;
        $this->db_name = $db;

        $this->BackupModel = new BackupModel($connection);
    }

    public function index() {
        
        echo "Controlador de Respaldo de Base de Datos.";
    }

    public function createBackup() {
        // Ejecutar la función de respaldo
        $result = $this->BackupModel->backup_tables(
            $this->db_host,
            $this->db_user,
            $this->db_pass,
            $this->db_name
        );

        
        // Redirigir de vuelta a la página de gestión de usuarios con un mensaje
        header("Location: index.php?action=consultar&message=" . urlencode($result));
        exit();
    }

    public function restaurarRespaldoDB(){

        
        $fecha = date("Y-m-d");

        $ruta = "../../config/backups/db-backup-" . $fecha . ".sql";
        
        // Usar $this->BackupModel en lugar de $this->model
        $restore = $this->BackupModel->restaurarBD($ruta);

        include_once "../views/restore_db.php";
    }
}



?>
