<!DOCTYPE html>
<html>
<head>
	<title>Réinitialisation Mot de passe</title>
</head>
<body>

<section>
	<?php 


		$selector = $_GET['selector'];
		$validator = $_GET['validator'];


		if (empty($selector) || empty($validator)) {
			echo "Requete non valide";
		}else{
			if (ctype_xdigit($selector) !== false && ctype_xdigit($validator) !== false) {
	?>

			<form action="../php/reset_password.php" method="post" style="margin-top: 140px; margin-left: 30%">
				<input type="hidden" name="selector" value="<?php echo $selector ?>">
				<input type="hidden" name="validator" value="<?php echo $validator ?>">
				<input type="password" name="password" placeholder="Nouveau mot de passe">
				<input type="password" name="conf_password" placeholder="Confirmation mot de passe">
				<button type="submit" class="btn btn-primary" name="reset_button">Réinitialiser</button>
			</form>

	<?php
			}
		}

	 ?>

	
</section>





	
</body>
</html>