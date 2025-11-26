<?php

    class BackupModel {
        private $connection;

        public function __construct($connection) {
            $this->connection = $connection;
        }
        // La función de respaldo se adapta a un método de clase
        public function backup_tables($host, $user, $pass, $name, $tables = '*') {
            $return = '';
                $link = new mysqli($host, $user, $pass, $name);
        
                if ($link->connect_error) {
                    return "Error de conexión: " . $link->connect_error;
                }

            // Se obtienen los nombres de las tablas de datos si se eligen todas
            if ($tables == '*') {
                $tables = array();
                $result = $link->query('SHOW TABLES');
                // Guardar tablas de la base de datos
                while ($row = mysqli_fetch_row($result)) {
                    $tables[] = $row[0];
                }
            } else {
                $tables = is_array($tables) ? $tables : explode(',', $tables);
            }

            // Obtener los registros de la tabla de datos
            foreach ($tables as $table) {
                $result = $link->query('SELECT * FROM ' . $table);
                $num_fields = mysqli_num_fields($result);

                $row2 = mysqli_fetch_row($link->query('SHOW CREATE TABLE ' . $table));
                $return .= "\n\nDROP TABLE IF EXISTS `$table`;\n";
                $return .= "\n\n" . $row2[1] . ";\n\n";

                for ($i = 0; $i < $num_fields; $i++) {
                    while ($row = mysqli_fetch_row($result)) {
                        $return .= 'INSERT INTO ' . $table . ' VALUES(';
                        for ($j = 0; $j < $num_fields; $j++) {
                            $row[$j] = addslashes($row[$j]);
                            $row[$j] = preg_replace("/\n/", "\\n", $row[$j]);
                            if (isset($row[$j])) {
                                $return .= '"' . $row[$j] . '"';
                            } else {
                                $return .= '""';
                            }
                            if ($j < ($num_fields - 1)) {
                                $return .= ',';
                            }
                        }
                        $return .= ");\n";
                    }
                }
                $return .= "\n\n\n";
            }
    
            // Guardar el nombre de la tabla de datos
            $fecha = date("Y-m-d"); 
            $dir = '../../config/backups/';
            
            // Crear la carpeta si no existe
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            
            // Abrir el archivo para escribir las consultas.
            $filename = $dir . 'db-backup-' . $fecha . '.sql';
            $handle = fopen($filename, 'w+');
            if ($handle === false) {
                return "Error: No se pudo abrir el archivo para escritura en " . $filename;
            }
            
            fwrite($handle, $return);
            fclose($handle);
            
            return "Respaldo de base de datos creado exitosamente en: " . $filename;
        }

            public function restaurarBD($ruta){
                //leer archivo del scrpt
                $query_archivo = file_get_contents($ruta);
        
            if($query_archivo === false) {
                return "Error: No se pudo leer el archivo de respaldo en la ruta: " . $ruta;
            }

            // Deshabilitar la comprobación de claves externas para evitar errores de orden
            $this->connection->query("SET FOREIGN_KEY_CHECKS = 0;");

            if($this->connection->multi_query($query_archivo)){
                do {
                    if($result = $this -> connection -> store_result()){
                        $result -> free();
                    }
                }while ($this -> connection -> more_results() && $this -> connection -> next_result());

                // Re-habilitar la comprobación de claves externas
                $this->connection->query("SET FOREIGN_KEY_CHECKS = 1;");

                return "Restauración exitosa";
            } else {
                // Re-habilitar la comprobación de claves externas en caso de error
                $this->connection->query("SET FOREIGN_KEY_CHECKS = 1;");
                return "Error en la restauración: " . $this -> connection -> error;

            };
        }
    }
?>
