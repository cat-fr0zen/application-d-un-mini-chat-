<?php
try
{
    $bdd = new PDO('mysql:host=mysql-etu.unicaen.fr;dbname=ducret242_bd', 'ducret242', 'biuKo5shaeniehef');
}

catch(Exception $e)
{
        die('Erreur : '.$e->getMessage());
}
?>