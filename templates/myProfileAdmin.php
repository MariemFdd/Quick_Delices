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
						<img class="img-fluid admin" src="../images/admin.jpg">
					</div>


					<div class="col-12 col-md-9">
						<ul class="nav nav-tabs">
							<li>
								<a class="nav-link" href="#tab-1" data-toggle="tab"><span class="span-tab">Infos Clients</span></a>
							</li>
							<li>
								<a class="nav-link" href="#tab-2" data-toggle="tab"><span class="span-tab">Modifier mon mot de passe</span></a>
							</li>
							<li>
								<a class="nav-link" href="#tab-3" data-toggle="tab"><span class="span-tab">Commandes</span></a>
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

											<form  method="post" style=" padding-bottom: 20px">
									        <h3 class="title2" style="margin-left: 220px">Tous les clients</h3>
									        <div class="table-responsive">
									            <table class="table table-bordered">
									            <tr>
									                <th>Email</th>
									                <th>Nom</th>
									                <th>Prénom</th>
									                <th>Télephone</th>
									                <th>Adresse</th>
									                <th>Mot de passe</th>
									            </tr>

									            <?php 

											 		$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');
											 		$sqlclt = "SELECT email_client, password_client, nom, prenom, tel, adresse FROM client;";
												 	$res = mysqli_query($con,$sqlclt);
												 
												 	while ($row = mysqli_fetch_array($res)) {										 
												?>
									               		<tr>
									                        <td><?php echo $row['email_client']; ?></td>
									                        <td><?php echo $row['prenom']; ?></td>
									                        <td> <?php echo $row['nom']; ?></td>
									                        <td> <?php echo $row['tel']; ?></td>
									                        <td> <?php echo $row['adresse']; ?></td>
									                        <td> <?php echo $row['password_client']; ?></td>
									                    </tr>
									            <?php 

									                }

									            ?>
									              
									            </table>
									        	</div>
									         </form>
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

		<!------Commandes------------------------------------------------------------------------------>

							<div class="tab-pane fade" id="tab-3">
								<div class="panel-group">
									<div class="panel panel-default" style="border: none">
										<div class="panel-body" style="background-color: #ededed; margin-top: 20px; margin-left: 20px; margin-bottom: 40px; color: black;">

										 
									        <h3 class="title2" style="margin-left: 220px">Les commandes en attentes</h3>
									        <div class="table-responsive">

									        	<?php 
									        		if (isset($_POST['suppSubmit'])) {
									        			$key = $_POST['suppKey'];

									        			$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');
											 			$sqlsupp = "DELETE FROM commande WHERE id = '$key';";
												 		$res = mysqli_query($con,$sqlsupp);

												 		?>

												 		<div class="alert alert-success">
												 			<p>Commande supprimée de la base de données.</p>
												 		</div>

												 		<?php
									        		}
									        	 ?>

									            <table class="table table-bordered">
									            <tr>
									            	<th>No</th>
									                <th width="15%">Nom du plat</th>
									                <th width="10%">Qté</th>
									                <th width="20%">Prix unitaire</th>
									                <th width="15%">Total </th>
									                <th width="15%">Email client </th>
									            </tr>

									            <?php 

											 		$con=mysqli_connect('localhost','root','','quickdelicesdb','3308');
											 		$sqlcom = "SELECT id, name, prix, quantite, total, email_com FROM commande;";
												 	$res = mysqli_query($con,$sqlcom);
												 
												 $sr = 1;
												 	while ($row = mysqli_fetch_array($res)) {										 
												?>
									               		<tr>
									               		  <form method="post">									               		
									               		  	<td><?php echo $sr; ?></td>
									                        <td><?php echo $row['name']; ?></td>
									                        <td><?php echo $row['quantite']; ?></td>
									                        <td> <?php echo $row['prix']; ?> dhs</td>
									                        <td> <?php echo $row['total']; ?> dhs</td>
									                        <td> <?php echo $row['email_com']; ?></td>
									                        <td>
									                        	<input type="checkbox" name="suppKey" value="<?php echo $row['id'];?>" required>
									                        </td>	
									                        <td>
									                        	<input type="submit" name="suppSubmit" value="Supprimer" class="btn btn-info">
									                        </td>
									                      </form>		                    
									                    </tr>
									            <?php 

									               $sr++; }

									            ?>
									              
									            </table>
									            </div>
									         

				
				<!------Suppression d'une commande------------------------------------------------------------------------------>
									           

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