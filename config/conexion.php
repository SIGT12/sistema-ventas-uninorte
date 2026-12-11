<?php

// Clase encargada de realizar la conexión con la base de datos (PDO)
class Conectar
{
    protected $dbh;

    protected function Conexion()
    {
        try {
            $cfg = require __DIR__ . '/config.php';

            $this->dbh = new PDO(
                "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset={$cfg['charset']}",
                $cfg['user'],
                $cfg['pass']
            );

            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $this->dbh;

        } catch (Throwable $e) {
            error_log("Error de conexión: " . $e->getMessage());
            http_response_code(500);
            die("No se pudo conectar con la base de datos.");
        }
    }

    public function set_names()
    {
        return $this->dbh->query("SET NAMES utf8mb4");
    }
}
