<?php  


/*********cnx avec bd*********/

$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');


/******************Tester la cnx avec la bd*******************/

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


/******************Modiffication des infos*******************/



$s = "UPDATE client SET nom='$nom', prenom='$prenom', tel='$tel', adresse='$adresse' WHERE email_client='$mail' && password_client='$pass'";

$result = mysqli_query($con, $s);

if($result){
	header('location: ../templates/myProfile.php');
}else{
	echo "Oops ....Erreur...";
}

?>