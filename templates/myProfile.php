<?php 
	
	session_start(); 

	use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);


$userEmail = $_SESSION['email'];

	if (!isset($_SESSION['email'])) {
		header('location: Accueil.php');
	}

?>

<html>

<head>
    <meta charset="UTF-8">

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Title-->
    <title>Quick Délices | Un goût de légende</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/myProfile.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
</head>

<body>

<!----------------------------------------------------------------Header------------------------------------------------------->

	<header id="home">

	<!--Hamburger menu-->
		<div class="container">
			<div class="hamburger-menu">
				<i class="fas fa-bars toggle"></i>
				<i class="fas fa-times toggle"></i>
			</div>

	<!--Navigation bar + Logo-->
			<nav class="d-flex align-items-center justify-content-center justify-content-lg-between">
				<a class="navbar-brand" href="Acceuil.php">
					<img class="img-fluid" src="../images/logo1.png">	
				</a>
				<ul class="nav-list text-center p-0">
					<li class="nav-item">
						<a class="nav-link" href="Accueil.php">Acceuil</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../menu/Menu.php">Menu</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="Apropos.php">A propos</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../ContactUS/Contact.php">Contact</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../php/logout.php">Se déconnecter</a>
					</li>
				</ul>
			</nav>

	<!--Texte de bienvenue-->
			
		</div>
	</header>

	<main>

<!--------------------------------------------------------Middle section us---------------------------------------------------->
		
	<section class="about" id="about">
			<div class="container ">
				<div class="row rowdivs">

					<div class="col-12 col-md-3">
						<img class="img-fluid chef" src="../images/chef.jpg">
					</div>


					<div class="col-12 col-md-9">
						<ul class="nav nav-tabs">
							<li>
								<a class="nav-link" href="#tab-1" data-toggle="tab"><span class="span-tab">Mes informations personnelles</span></a>
							</li>
							<li>
								<a class="nav-link" href="#tab-2" data-toggle="tab"><span class="span-tab">Modifier mon mot de passe</span></a>
							</li>
							<li>
								<a class="nav-link" href="#tab-3" data-toggle="tab"><span class="span-tab">Mes commandes</span></a>
							</li>
						</ul>

	<!--Tab Pannel--*******************************************************************************************-->

						<div class="tab-content">

			<!------Mes informations personnelles---------------------------------------------------------------->

							<div class="tab-pane fade" id="tab-1">
								<div class="panel-group">
									<div class="panel panel-default" style="border: none">
										<div class="panel-body"
											 style="background-color: #ededed; margin-top: 20px; margin-left: 20px; margin-bottom: 40px; color: black;">
											 <?php 

											 	$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');
											 	$sqlpro = "SELECT email_client, password_client, nom, prenom, tel, adresse FROM client WHERE email_client = '$userEmail'";
												 $res = mysqli_query($con,$sqlpro);

												 
												 	while ($row = mysqli_fetch_array($res)) {
												 		?>

												 		<form action="../php/update_profil.php" method="post" style="width: 300px; margin-left: 250px; padding-top: 20px; padding-bottom: 20px">
												
															<label for="prenom">Adresse mail</label>
															<input type="email" class="form-control" id="email" name="email" value="<?php echo($row['email_client']); ?>" required/>
																										
															<label for="prenom">Prénom</label>
															<input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo($row['prenom']); ?>" required/>
																
															<label for="nom">Nom</label>
															<input type="text" class="form-control" id="nom" name="nom" value="<?php echo($row['nom']); ?>"  required/>
																
															<label for="tel">Téléphone</label>
															<input type="text" class="form-control" id="tel" name="tel" value="<?php echo($row['tel']); ?>"  required/>
																
															<label for="adresse">Adresse</label>
															<input type="text" class="form-control" id="adresse" name="adresse" value="<?php echo($row['adresse']); ?>"  required/>
															
															<label for="password">Mot de passe</label>
															<input type="password" class="form-control" id="password" name="password" value="<?php echo($row['password_client']); ?>" required/>
																
															<div class="row" style="margin-top: 30px">
																<p style="color: #828282; font-size: 11px"> Cliquez sur valider si toutes les informations saisies sont correctes.</p>
															</div>

															<button type="submit" class="btn btn-primary" style="margin-left: 80px">Valider</button>
														</form>

												 		<?php
												 	}
												 

											 ?>
											
										</div>
									</div>
								</div>
							</div>

	<!------Modifier mon mot de passe------------------------------------------------------------------------------>

							<div class="tab-pane fade" id="tab-2">
									<div class="panel-group">
									<div class="panel panel-default" style="border: none">
										<div class="panel-body"
											 style="background-color: #ededed; margin-top: 20px; margin-left: 20px; margin-bottom: 40px; color: black;">
											<form action="../php/update_mdp.php" method="post" style="width: 300px; margin-left: 250px; padding-top: 20px; padding-bottom: 20px">
												
														<label for="password">Mot de passe actuel </label>
														<input type="password" class="form-control" id="password" name="password" required/>

														<label for="password1">Nouveau mot de passe</label>
														<input type="password" class="form-control" id="password1" name="password1" required/>

														<label for="password2">Confirmation nouveau mot de passe</label>
														<input type="password" class="form-control" id="password2" name="password2" required />
													
												<div class="row" style="margin-top: 30px">
													<p style="color: #828282; font-size: 11px"> Cliquez sur 'Valider' si toutes les informations saisies sont correctes.</p>
												</div>

												<button type="submit" class="btn btn-primary" style="margin-left: 70px">Valider</button>
											</form>
										</div>
									</div>
								</div>								
							</div>

		<!------Mes commandes------------------------------------------------------------------------------>

							<div class="tab-pane fade" id="tab-3">
								<div class="panel-group">
									<div class="panel panel-default" style="border: none">
										<div class="panel-body" style="background-color: #ededed; margin-top: 20px; margin-left: 20px; margin-bottom: 40px; color: black;">

										  <form  method="post">
									        <h3 class="title2" style="margin-left: 220px">Les Détails du panier</h3>
									        <div class="table-responsive">
									            <table class="table table-bordered">
									            <tr>
									                <th width="30%">Nom du plat</th>
									                <th width="15%">Quantité</th>
									                <th width="25%">Prix unitaire</th>
									                <th width="25%">Total </th>
									            </tr>

									            <?php
									                if(!empty($_SESSION["cart"])){
									                    $total = 0;
									                    foreach ($_SESSION["cart"] as $key => $value) {
									            ?>
									                    <tr>
									                        <td><?php echo $value["item_name"]; ?></td>
									                        <td><?php echo $value["item_quantity"]; ?></td>
									                        <td> <?php echo $value["product_price"]; ?> dhs</td>
									                        <td>
									                    <?php echo number_format($value["item_quantity"] * $value["product_price"], 2); ?> dhs</td>
									                    </tr>
									                        <?php
									                        $total = $total + ($value["item_quantity"] * $value["product_price"]);
									               		}

									                    $name_p = $value["item_name"];
									                    $quantite = $value["item_quantity"];
									                    $prix = $value["product_price"];
									                    $total1 = $prix * $quantite;

									                    	?>
									                    <tr> <!-- Total panier  -->
									                        <td colspan="3" align="right">Total</td>
									                        <th align="right"> <?php echo number_format($total, 2); ?> dhs</th>
									                        <td></td>
									                    </tr>
									                        <?php
									                    }
									                   
									                ?>
									            </table>
									            <button type="submit" class="btn btn-primary" name="submit-command" style="width: 300px; margin-left: 230px">Confirmer ma commande</button>
									         </form>

				
				<!------Insertion d'une commande------------------------------------------------------------------------------>
									           	<?php 

									           		$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');

									           		if (isset($_POST['submit-command'])) {
									           			
									           			$reg = "INSERT INTO commande (name, prix, quantite, total, email_com) VALUES ('$name_p','$prix','$quantite','$total1','$userEmail')";

														mysqli_query($con, $reg);	


				//------Envoi confirmation par mail---------------------------------------------------------------------------------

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

												    $con=mysqli_connect('localhost','root','','quickdelicesdb','3308');
												     $query = "SELECT name, prix, quantite, total FROM commande";
												     $result = mysqli_query($con,$query);

												    $mail->Subject = 'Confirmation de votre commande';
												    $mail->Body    = '<p>Bonjour,</p> 
												    				  <p>Veuillez trouver ci-joint le détail de votre commande effectuée sur le site Quick Délices : </p>
												    				  		<table>
												    				  			<tr>
												    				  				<th>Plat</th>
												    				  				<th>Quantité</th>
												    				  				<th>Prix unitaire</th>
												    				  				<th>Total</th>
												    				  			</tr>
												    				  			<tr>
												    				  				<td>' . $name_p . '</td>
																					<td>' . $quantite . '</td>
																					<td>' . $prix . ' dhs</td>
																					<td>' . $total . ' dhs</td>
																				</tr>
																			</table>
																		<p> Vous receverez un appel de notre restaurant pour valider la commande et confirmer l\'adresse de livraison. </p>
																		<p> Nous vous remercions de votre confiance. </p> ';

												    $mail->send();
												?>

													<div class="row">
														<p style="color: green; margin-left: 32%"><strong><?php echo "Commande confirmée avec succès"; ?></strong></p>
													</div>

													<?php
									           		}									           		
									           	 ?>
									        </div>
										</div>	
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>				
			</div>
		</section>




<!----------------------------------------------------------------Footer------------------------------------------------------->

		<footer class="text-center py-5">

	<!--Contact info-->		
			<div class="container">
				<div class="row text-center text-white">

					<div class="col-12 col-md-4 mb-4" data-aos="fade-right">
						<a href="Acceuil.php">
							<img class="img-fluid" src="../images/logo1.png">	
						</a>
						<p>Quick-Délices cadre typiquement marocain pour un agréable moment de détente à partager en famille ou entre amis !</p>
						<div class="socials">
							<a href="#"><i class="fab fa-facebook"></i></a>
							<a href="#"><i class="fab fa-instagram"></i></a>	
							<a href="#"><i class="fab fa-twitter"></i></a>
							<a href="#"><i class="fab fa-youtube"></i></a>
						</div>
					</div>

					<div class="col-12 col-md-4 mb-4" data-aos="fade-down">
						<h3>Contact Infos</h3>
						<span><i class="fas fa-phone"></i><br>&nbsp; 05-22-12-34-56</span><br>
						<span><i class="fas fa-envelope"></i><br>&nbsp; contact@quickdelices.com</span><br>
						<span><i class="fas fa-map-marker-alt"></i><br>&nbsp; 18 Rue de la liberté, Marrakech, 40000, Maroc</span><br>	
					</div>

					<div class="col-12 col-md-4 mb-4" data-aos="fade-left">
						<h3>Horaires d'ouverture</h3>
						<p>Lundi au Vendredi</p>
						<p>10h00 || 22h30</p>
						<p>Samedi & Dimanche</p>
						<p>10h30 || 00h00</p>
					</div>			
			</div>

	<!--Copyright-->
			<div class="footer-bottom text-center">
				Copyright &copy; quick-delices.com Designed by Fadadi Mariem & Ait ahmed ouali Hanane
			</div>
		</footer>

	</main>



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
	<script src="../js/Accueil.js" type="text/javascript"></script>


</body>
</html>