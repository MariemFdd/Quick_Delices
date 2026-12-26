<?php  


/*********cnx avec bd*********/

$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');


/******************Tester la cnx avec la bd*******************/

/*if(!$con){
	echo "failed";
}else{
	echo "yeeeeey, cnx OK";
}*/


$pass = $_POST['password'];
$pass1 = $_POST['password1'];
$pass2 = $_POST['password2'];


/******************Modiffication des infos*******************/

if ($pass1 == $pass1) {

	$s = "UPDATE client SET password_client= '$pass1' WHERE password_client='$pass';";

$result = mysqli_query($con, $s);

if($result){
	echo "well done";
}else{
	echo "oops ....";
}
}else{
	echo "Mot de passe incorrect";
}



?>