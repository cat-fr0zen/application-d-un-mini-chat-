<?php

require_once 'connexion.php';

$_SESSION['pseudo']=strip_tags($_POST['pseudo']); 
$req = $bdd->prepare('INSERT INTO message (message_pseudo, message_dateE, message_contenu) VALUES(?,NOW(),?)');
$req->execute(array($_SESSION['pseudo'], strip_tags($_POST['message'])));

// Redirection du visiteur vers la page du minichat
header('Location: tchat.php');
?>