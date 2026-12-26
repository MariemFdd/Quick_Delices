<?php  

session_start();

/******************redirection vers la page mentionnée*******************/

header('location:Signup.php');

/*********cnx avec bd*********/

$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');


/******************Tester la cnx à la db*******************/

/*if(!$con){
	echo "failed";
}else{
	echo "yeeeeey, cnx OK";
}*/

$mail = $_POST['email'];
$pass = $_POST['password'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$adresse = $_POST['adresse'];
$tel = $_POST['tel'];



$s = "SELECT * FROM client WHERE email_client = '$mail'";

$result = mysqli_query($con, $s);

$num = mysqli_num_rows($result);


if($num == 1){

	header('location:../templates/Signup.php');
	
}else{
	$reg = "INSERT INTO client (email_client, password_client, nom, prenom, tel, adresse) VALUES ('$mail','$pass','$nom','$prenom','$tel','$adresse')";
	mysqli_query($con, $reg);

	$_SESSION['email'] = $mail;
	header('location:../templates/myProfile.php');
}


?>

