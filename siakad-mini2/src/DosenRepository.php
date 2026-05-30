<?php

require_once "../config/database.php";

class DosenRepository{

    public static function all(){

        global $pdo;

        $stmt = $pdo->query("
            SELECT * FROM dosen
            WHERE deleted_at IS NULL
        ");

        return $stmt->fetchAll();
    }
}