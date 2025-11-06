<?php

require_once 'connexion.php';
session_start();
?>

<!DOCTYPE html>

	<html lang="fr">
		<head>
			<meta charset="utf-8" />
			<title>Mini-chat amélioré</title>
			<link rel="stylesheet" href="css/style.css">
		</head>

		<body> 
			<p class="info"> Identifiez-vous </p>
			<form id="formulaire" action="traitementTchat.php" method="post">
    	// code pour la base de données
               <table id="champs">
					<tr class="lignes"><td> <label for="pseudo"> Pseudo (25 caractères max) : </label></td> <td> <input type="text" name="pseudo" id="pseudo" value="<?php echo $_SESSION['pseudo']?>" maxlength="25" onClick="this.value=\'\'" required /> </td></tr> 
					
						<!-- onClick="this.value=\'\'" efface le contenu du champ au clic et required pour demander à ce que le champ ne soit pas vide-->
						
					<tr class="lignes"><td> <label for="message"> Message (255 caractères max) : </label></td> <td> <input type="text" name="message" id="message" maxlength="255" required/> </td></tr>
					<tr class="lignes" id="bouton"><td colspan="2"> <input type="submit" value="Envoyer" /> </td></tr>
				</table>
			</form>';
'