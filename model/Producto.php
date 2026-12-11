<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Productos activos
    public function get_product()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare("SELECT * FROM tm_producto WHERE est = 1 ORDER BY prod_id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare("SELECT * FROM tm_producto WHERE prod_id = ? AND est = 1");
        $stmt->bindValue(1, $prod_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Eliminación lógica
    public function delete_product($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "UPDATE tm_producto SET est = 0, fech_elim = NOW() WHERE prod_id = ? AND est = 1"
        );
        $stmt->bindValue(1, $prod_id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function insert_product($prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "INSERT INTO tm_producto (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
             VALUES (NULL, ?, NOW(), NULL, NULL, 1)"
        );
        $stmt->bindValue(1, $prod_nom);
        return $stmt->execute();
    }

    public function update_product($prod_id, $prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "UPDATE tm_producto SET prod_nom = ?, fech_modi = NOW() WHERE prod_id = ? AND est = 1"
        );
        $stmt->bindValue(1, $prod_nom);
        $stmt->bindValue(2, $prod_id);
        return $stmt->execute();
    }

    // Estadísticas para las tarjetas del Dashboard (consultas SQL reales)
    public function get_estadisticas()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->query(
            "SELECT
                COALESCE(SUM(est = 1), 0) AS activos,
                COALESCE(SUM(est = 0), 0) AS inactivos,
                COUNT(*) AS total
             FROM tm_producto"
        );
        $r = $stmt->fetch();
        return [
            "activos"   => (int)$r["activos"],
            "inactivos" => (int)$r["inactivos"],
            "total"     => (int)$r["total"],
        ];
    }
}
