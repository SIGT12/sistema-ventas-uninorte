<?php

// La clase Usuario hereda las funciones de la clase Conectar
class Usuario extends Conectar
{
    // Lista usuarios activos (est = 1). Filtra por nombre o nombre de sesión.
    public function get_usuarios($buscar = "")
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                FROM tm_usuario
                WHERE est = 1";

        $buscar = trim($buscar);
        if ($buscar !== "") {
            $sql .= " AND (usu_nom LIKE ? OR usu_sesion LIKE ?)";
        }
        $sql .= " ORDER BY usu_id ASC";

        $stmt = $conectar->prepare($sql);
        if ($buscar !== "") {
            $like = "%" . $buscar . "%";
            $stmt->bindValue(1, $like);
            $stmt->bindValue(2, $like);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Usuario activo por ID (sin devolver la contraseña)
    public function get_usuario_activo_x_id($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "SELECT usu_id, usu_nom, usu_sesion FROM tm_usuario WHERE usu_id = ? AND est = 1"
        );
        $stmt->bindValue(1, $usu_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // ¿Existe otro usuario activo con ese nombre de sesión?
    public function existe_sesion($usu_sesion, $excluir_id = null)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id FROM tm_usuario WHERE usu_sesion = ? AND est = 1";
        if ($excluir_id !== null && $excluir_id !== "") {
            $sql .= " AND usu_id <> ?";
        }
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $usu_sesion);
        if ($excluir_id !== null && $excluir_id !== "") {
            $stmt->bindValue(2, $excluir_id);
        }
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    public function contar_activos()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $stmt = $conectar->query("SELECT COUNT(*) AS total FROM tm_usuario WHERE est = 1");
        return (int)$stmt->fetch()["total"];
    }

    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                    (usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                VALUES (?, ?, ?, NOW(), NULL, NULL, 1)";
        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $usu_nom);
        $stmt->bindValue(2, $usu_sesion);
        $stmt->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
        return $stmt->execute();
    }

    // Si $usu_clave viene vacía se conserva la contraseña actual
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = "")
    {
        $conectar = parent::conexion();
        parent::set_names();

        if ($usu_clave !== "") {
            $stmt = $conectar->prepare(
                "UPDATE tm_usuario
                 SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = NOW()
                 WHERE usu_id = ? AND est = 1"
            );
            $stmt->bindValue(1, $usu_nom);
            $stmt->bindValue(2, $usu_sesion);
            $stmt->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
            $stmt->bindValue(4, $usu_id);
        } else {
            $stmt = $conectar->prepare(
                "UPDATE tm_usuario
                 SET usu_nom = ?, usu_sesion = ?, fech_modi = NOW()
                 WHERE usu_id = ? AND est = 1"
            );
            $stmt->bindValue(1, $usu_nom);
            $stmt->bindValue(2, $usu_sesion);
            $stmt->bindValue(3, $usu_id);
        }
        return $stmt->execute();
    }

    // Eliminación lógica: est = 0 y fech_elim = ahora
    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "UPDATE tm_usuario SET est = 0, fech_elim = NOW() WHERE usu_id = ? AND est = 1"
        );
        $stmt->bindValue(1, $usu_id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    // Login: solo usuarios activos, contraseña verificada con password_verify()
    public function login($usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $stmt = $conectar->prepare(
            "SELECT usu_id, usu_nom, usu_sesion, usu_clave
             FROM tm_usuario WHERE usu_sesion = ? AND est = 1 LIMIT 1"
        );
        $stmt->bindValue(1, $usu_sesion);
        $stmt->execute();
        $u = $stmt->fetch();

        if ($u && password_verify($usu_clave, $u["usu_clave"])) {
            unset($u["usu_clave"]);
            return $u;
        }
        return false;
    }
}
