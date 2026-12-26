<?php 

if (isset($_POST['reset_button'])) {

	$selector = $_POST['selector'];
	$validator = $_POST['validator'];
	$password = $_POST['password'];
	$conf_password = $_POST['conf_password'];

	if (empty($password) || empty($conf_password)) {
			header('location:../templates/Signup.php');
			exit();
	}else if ($password != $conf_password){
		header('location:../templates/Signup.php');
			exit();
	}

	$currentDate = date("U");

	$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');

	$sql = "SELECT * FROM mdpreset WHERE selector_mdpReset=? AND expires_mdpReset >= ?;";
	$stmt = mysqli_stmt_init($con);
	if (!mysqli_stmt_prepare($stmt, $sql)) {
		echo "Erreur requête selection ligne de la table mdpreset";
		exit();
	}else{
		mysqli_stmt_bind_param($stmt, "ss", $selector, $currentDate);
		mysqli_stmt_execute($stmt);

		$result = mysqli_stmt_get_result($stmt);

		if (!$row = mysqli_fetch_assoc($result)) {
			echo "Vous devez re-valider votre requete";
			exit();
		}else{

			$tokenBin = hex2bin($validator);
			$tokenCheck = password_verify($tokenBin, $row["token_mdpReset"]);

			if ($tokenCheck == false) {
				echo "Vous devez re-valider votre requete !!!";
				exit();
			}elseif ($tokenCheck == true)  {
				
				$tokenEmail = $row['email_mdpReset'];

				$sql = "SELECT * FROM client WHERE email_client=?";
				$stmt = mysqli_stmt_init($con);
				if (!mysqli_stmt_prepare($stmt, $sql)) {
					echo "Erreur requête selection de la table client!";
					exit();
				}else{
					mysqli_stmt_bind_param($stmt, "s", $tokenEmail);
					mysqli_stmt_execute($stmt);

					$result = mysqli_stmt_get_result($stmt);

					if (!$row = mysqli_fetch_assoc($result)) {
						echo "Il y a une erreur fetch";
						exit();
					}else{

						$sql = "UPDATE client SET password_client=? WHERE email_client=?";
						$stmt = mysqli_stmt_init($con);
							if (!mysqli_stmt_prepare($stmt, $sql)) {
								echo "Erreur requête modification du mot de passe dans la table client!";
								exit();
							}else{

								

								mysqli_stmt_bind_param($stmt, "ss", $password, $tokenEmail);
								mysqli_stmt_execute($stmt);

								$sql = "DELETE FROM mdpreset WHERE 	email_mdpReset=?;";
								$stmt = mysqli_stmt_init($con);
								if (!mysqli_stmt_prepare($stmt, $sql)) {
									echo "Erreur requête suppression du mdp dans la table mdpreset!";
									exit();
								}else{
									mysqli_stmt_bind_param($stmt, "s", $tokenEmail);
									mysqli_stmt_execute($stmt);
									header("location: ../templates/Signup.php?newpwd=passwordupdated");
								}
							}
					}
				}
			}
		}

	}


} else{
	header('location:../templates/Accueil.php');
}

 ?>