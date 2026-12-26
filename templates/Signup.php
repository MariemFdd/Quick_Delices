<!DOCTYPE html>
<html>
<head>

	<meta charset="UTF-8">

	<!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Title-->
	<title>Quick Délices | Se connecter</title>

	<!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/Signup.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
</head>

<body>

<!-------------------------------------------------------Header----------------------------------------------------->

	<div class="container">
	
		<div class="row">
		
			<div class="col-md-7">
				<a class="navbar-brand" href="Accueil.php">
					<img class="img-fluid" src="../images/logo1.png">
				</a>
				<p class="text-center">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
				tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
				quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
				consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
				cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
				proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
			</div>
			
			
			<div class="col-md-5">
			
				<div class="row button-box">
					<div id="btnn"></div>
					<div class="col-md-6">
						<button type="button" class="btn btnsignup" onclick="login()">Se connecter</button>
					</div>
					<div class="col-md-6">
						<button type="button" class="btn btnsignup" onclick="register()">Créer un compte</button>
					</div>
				</div>
				
				
				<div id="register" class="container">
					<form action="../php/registration.php" method="post">
					<div class="row">
						<div class="col-12">
							<input type="Email" class="champs" name="email" placeholder="Votre adresse e-mail" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="password" class="champs" name="password" placeholder="Votre mot de passe" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="text" class="champs" name="nom" placeholder="Votre nom" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="text" class="champs" name="prenom" placeholder="Votre prénom" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="text" class="champs" name="adresse" placeholder="Votre adresse" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="text" class="champs" name="tel" placeholder="Votre numéro de téléphone" required>
						</div>
					</div>
					<button type="submit" class="btn btncompte">Créer mon compte</button>
					
					</form>
				</div>


				<div id="login" class="container">
					<form action="../php/validation.php" method="post">
					<div class="row">
						<div class="col-12">
							<input type="Email" class="champs" name="email" placeholder="Votre adresse e-mail" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<input type="password" class="champs" name="password" placeholder="Votre mot de passe" required>
						</div>
					</div>
					<div class="row">
						<a href="MdpOublie.php" class="mdp_oublie">Mot de passe oublié ?</a>
					</div>
					<button type="submit" class="btn btncnx">Se connecter</button>
					</form>

					<?php 
						if (isset($_GET["newpwd"])) {
							if ($_GET["newpwd"] == "passwordupdated") {
								echo '<p class="signupsuccess"> <strong> Mot de passe modifié avec succès. <strong></p><p><strong>Veuillez renseigner votre adresse mail et nouveau mot de passe.<strong></p>';
							}
						}
					 ?>

				</div>
				
				
			</div>
		</div>
	</div>
	
	
<!----------------------------------------------------------------Scripts------------------------------------------------------->

	<!--FontAwesome-->
	<script src="https://kit.fontawesome.com/ba33ab971e.js"></script>

	<!--JQuery-->
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>


	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

	<!--Bootstrap-->
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

	<!--JS File-->
	<script src="../js/Signup.js" type="text/javascript"></script>


</body>
</html>