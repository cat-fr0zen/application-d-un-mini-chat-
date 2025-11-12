<?php
    try {
        $pdo = new PDO('mysql:host=mysql-etu.unicaen.fr;dbname=ducret242_bd','ducret242','biuKo5shaeniehef');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Connexion réussie !";
    } catch(PDOException $e) {
        echo "Erreur de connexion : " . $e->getMessage();
    }
?>