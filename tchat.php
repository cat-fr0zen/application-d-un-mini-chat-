<?php

require_once 'connexion.php';
session_start();
if(!isset($_SESSION['pseudo']))
{
	$_SESSION['pseudo']='';	
}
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
			<form id="formulaire" action="traitement.php" method="post">
               <table id="champs">
					<tr class="lignes"><td> <label for="pseudo"> Pseudo (25 caractères max) : </label></td> <td> <input type="text" name="pseudo" id="pseudo" value="<?php echo $_SESSION['pseudo']?>" maxlength="25" onClick="this.value=\'\'" required /> </td></tr>
					<tr class="lignes"><td> <label for="message"> Message (255 caractères max) : </label></td> <td> <input type="text" name="message" id="message" maxlength="255" required/> </td></tr>
					<tr class="lignes" id="bouton"><td colspan="2"> <input type="submit" value="Envoyer" /> </td></tr>
				</table>
			</form>';
<?php			
	$reponse = $bdd->query('SELECT message_pseudo,DATE_FORMAT(message_dateE, \'%d/%m/%Y\') AS date,DATE_FORMAT(message_dateE, \'%Hh%imin%ss\') AS heure,messages_contenu FROM message ORDER BY message_dateE DESC LIMIT 0, 5'); ?>
	
				<p class="info"> Liste des 5 derniers messages </p>
				<div id="message">
				
	<?php while ($donnees = $reponse->fetch()){ ?>
		
		<p> Le <span class="date"><?php echo $donnees['date'] ?></span> à <span class="heure"><?php echo $donnees['heure'] ?></span> - <strong><?php echo $donnees['message_pseudo'] ?></strong> a posté : <?php echo $donnees['message_contenu'] ?></p>
	<?php }
	
	 $reponse->closeCursor(); ?>
	
				</div>
			</body>
		</html>