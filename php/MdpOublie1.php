<?php 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

if(isset($_POST['send_pass'])){

	$selector = bin2hex(random_bytes(8));
	$token = random_bytes(32);


	$url = "http://localhost/QuickDelices_PFE/templates/NouveauMdp.php?selector=" . $selector . "&validator=" . bin2hex($token);

	$expires = date("U") + 1800;

	$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');

	$userEmail = $_POST['email'];

	$sql = "DELETE FROM mdpreset WHERE email_mdpReset=?";
	$stmt = mysqli_stmt_init($con);
	if (!mysqli_stmt_prepare($stmt, $sql)) {
		echo "Erreur requête suppression de la table mdpreset";
		exit();
	}else{
		mysqli_stmt_bind_param($stmt, "s", $userEmail);
		mysqli_stmt_execute($stmt);
	}

	$sql = "INSERT INTO mdpreset (email_mdpReset, selector_mdpReset, token_mdpReset, expires_mdpReset)VALUES (?, ?, ?, ?);";
	$stmt = mysqli_stmt_init($con);
	if (!mysqli_stmt_prepare($stmt, $sql)) {
		echo "Erreur requête insertion dans la table mdpreset";
		exit();
	}else{
		$hashedToken = password_hash($token, PASSWORD_DEFAULT);
		mysqli_stmt_bind_param($stmt, "ssss", $userEmail, $selector, $hashedToken, $expires);
		mysqli_stmt_execute($stmt);
	}

	mysqli_stmt_close($stmt);
	mysqli_close($con);

	//----------------------------- Infos mail

    $mail->isSMTP();                                           // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                      // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                  // Enable SMTP authentication
    $mail->Username   = 'votre.adresse@gmail.com';            // SMTP username
    $mail->Password   = 'VOTRE_MOT_DE_PASSE_APPLICATION';                          // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;        // Enable TLS encryption;
    $mail->Port       = 587; 								   // TCP port to connect to

    $mail->setFrom('votre.adresse@gmail.com', 'Quick Delices');   // The sender 
    $mail->addAddress($userEmail);                				   // The receiver

	//--------------------------- Corps du mail

    $mail->isHTML(true);                                  
    $mail->Subject = 'Reset mot de passe';
    $mail->Body    = '<p>Nous avons reçu une demande de réinitialisation de votre mot de passe. Si ce n\'est pas le cas, veuillez ne pas tenir compte de ce message ! </p> <p>Voici le lien pour réinitialiser le mot de passe de votre compte Quick Delices : </p> <p><a href="' . $url . '">' . $url . '</a></p>';

    $mail->send();

	header("location: ../templates/MdpOublie.php?reset=success");

}else{
	header('location:../templates/Accueil.php');
}

 ?>