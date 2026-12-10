<?php

class VideojuegoModelo extends ModeloBase {

    function videojuegosTodos() {
        global $pdo;
        $query = $pdo->prepare("SELECT * FROM videojuego");
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    function videojuego($id) {
        global $pdo;
        $query = $pdo->prepare("SELECT * FROM videojuego WHERE id=?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    function valoracionesVideojuego($id) {
        global $pdo;
        $query = $pdo->prepare("SELECT * FROM valoracion WHERE videojuego_id=?");
        $query->execute([$id]);
        $valoraciones = $query->fetchAll(PDO::FETCH_ASSOC);
        
        $query = $pdo->prepare("SELECT AVG(puntuacion) as 'puntuacion_media', COUNT(*) as 'num_valoraciones' FROM valoracion WHERE videojuego_id=?");
        $query->execute([$id]);
        $valoracionMedia = $query->fetch(PDO::FETCH_ASSOC);
        
        // Corregido: llamada al método de la propia clase con $this->
        $videojuego = $this->videojuego($id);
        
        return [
            'videojuego' => $videojuego,
            'puntuacion_media' => $valoracionMedia['puntuacion_media'],
            'num_valoraciones' => $valoracionMedia['num_valoraciones'],
            'valoraciones' => $valoraciones
        ];
    }

    function categoriasVideojuego($id) {
        global $pdo;
        $query = $pdo->prepare("SELECT c.* FROM categoria c JOIN videojuego_categoria vc ON c.id=vc.categoria_id WHERE videojuego_id=?");
        $query->execute([$id]);
        $categoria = $query->fetchAll(PDO::FETCH_ASSOC);
        
        // Corregido: llamada al método de la propia clase con $this->
        $videojuego = $this->videojuego($id);
        
        return [
            'videojuego' => $videojuego,
            'categoria' => $categoria
        ];
    }

    // --- ESCRITURA (CREATE, UPDATE, DELETE) ---

    function insertaVideojuego($data) {
        global $pdo;
        try {
            $query = $pdo->prepare("INSERT INTO videojuego VALUES (NULL,:titulo,:descripcion,:desarrolladora,:fecha_lanzamiento,:imagen,:fecha_creacion)");
            $query->execute($data);
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            die();
            return false;
        }
        return $pdo->lastInsertId();
    }

    function actualizaVideojuego($id, $data) {
        global $pdo;
        $sql = "UPDATE videojuego SET ";
        foreach ($data as $key => $value) {
            $sql = $sql . "$key=:$key,";
        }
        $sql = substr($sql, 0, strlen($sql) - 1);
        $sql = $sql . " WHERE id=$id";
        
        try {
            $query = $pdo->prepare($sql);
            $query->execute($data);
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            die();
            return false;
        }
        return true;
    }

    function eliminaVideojuego($id) {
        global $pdo;
        try {
            $query = $pdo->prepare("DELETE FROM videojuego WHERE id=?");
            $query->execute([$id]);
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            die();
            return false;
        }
        return true;
    }

    // --- UTILIDADES ---

    function rellenaVacios($data) {
        $data['titulo'] = $data['titulo'] ?? "";
        $data['descripcion'] = $data['descripcion'] ?? "";
        $data['desarrolladora'] = $data['desarrolladora'] ?? "";
        $data['fecha_lanzamiento'] = $data['fecha_lanzamiento'] ?? "";
        $data['imagen'] = $data['imagen'] ?? "";
        $data['fecha_creacion'] = $data['fecha_creacion'] ?? "";
        return $data;
    }
}
