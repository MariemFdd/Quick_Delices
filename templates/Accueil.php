<!doctype html>
<html>

<head>
    <meta charset="UTF-8"/>

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>

    <!--Title-->
    <title>Quick Délices | Un goût de légende</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
	<link rel="stylesheet" type="text/css" href="../css/Accueil.css">

	<!--Font Awsome-->
	<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
</head>

<body>

<!----------------------------------------------------------------Header------------------------------------------------------->

	<header>
	
		<!--Hamburger menu-->
			<div class="container">
				<div class="hamburger-menu">
					<i class="fas fa-bars toggle"></i>
					<i class="fas fa-times toggle"></i>
				</div>
	
		<!--Navigation bar + Logo-->
				<nav class="d-flex align-items-center justify-content-center justify-content-lg-between">
					<a class="navbar-brand" href="Accueil.php">
						<img class="img-fluid" src="../images/logo1.png">	
					</a>
					<ul class="nav-list text-center p-0">
						<li class="nav-item">
							<a class="nav-link" href="Accueil.php">Accueil</a>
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
						<?php 
                        session_start(); 
                        if (isset($_SESSION['email'])) {

                        	if ($_SESSION['email']=='admin@example.com') {
                        		echo '<li class="nav-item">
		                            <a class="nav-link" href="myProfileAdmin.php">Espace Client</a>
		                            </li>';
	                            echo '<li class="nav-item">
									<a class="nav-link" href="../php/logout.php">Se déconnecter</a>
									</li>';
                        	}else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="myProfile.php">Espace Client</a>
                            </li>';
                            echo '<li class="nav-item">
								<a class="nav-link" href="../php/logout.php">Se déconnecter</a>
								</li>';
                        }
                        	
                        	}else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="Signup.php">Espace Client</a>
                            </li>';
                        }
                    
                    	?>
					</ul>
				</nav>
	
		<!--Texte de bienvenue-->
				<div class="bienvenue" w-100 text-white px-1 px-sm-0>
					<h5 class="display-4" data-aos="fade-right">Bienvenue</h5>
					<p class="lead mb-4" data-aos="fade-left">Découvrez notre menu et commandez de délicieux repas en ligne</p>
					<a class="btn px-5 mr-2" href="../menu/Menu.php" data-aos="fade-right">Menu</a>
					<a class="btn px-5 ml-2" href="Signup.php" data-aos="fade-left">Se connecter</a>
				</div>
			</div>
		</header>

	<main>

<!--------------------------------------------------------About us---------------------------------------------------->
		
		<section class="about" id="about">
			<div class="container">
				<div class="row align-items-lg-center">
					<div class="col-12 col-md-7 text-center text-md-left" data-aos="fade-right">
						<div class="section-heading mb-3">
							<h4>Découvrez</h4>	
							<h1 class="display-4">Notre histoire</h1>
						</div>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmodtempor incididunt ut labore et olore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit essecillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat nonproident, sunt in culpa qui officia deserunt mollit anim id est 
					</p>
					<a class="btn mt-4 mb-5 mb-md-0" href="Apropos.php">En savoir plus</a>
					</div>
					<div class="col-12 col-md-5" data-aos="fade-left">
						<img class="img-about img-fluid" src="../images/story.jpg" alt="">
					</div>
				</div>
			</div>	
		</section>

<!------------------------------------------------------------Livraison------------------------------------------------------->

		<section class="menu" id="menu">
			<div class="container">

		<!--Title div livraison-->	
				<div class="cmt my-5 text-center">
					<h1 class="display-4" data-aos="fade-left">Commandez votre plat en 3 étapes</h1>
					<h4 class="text-white" data-aos="fade-right">Comment ça marche</h4>
				</div>

		<!--Etapes de livraison-->
				<div class="row text-center text-white">
					<div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-down">
						<div class="livraison">
							<i class="fas fa-mobile-alt mb-3"></i>
							<h1 class="mb-4">Commande</h1>
							<p>Selectionnez votre repas et passez votre commande en toute tranquilité</p>
						</div>
					</div>
					<div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-up">
						<div class="livraison">
							<i class="fas fa-pizza-slice mb-3"></i>
							<h1 class="mb-4">Préparation</h1>
							<p>Nous préparons votre plat avec soin et uniquement avec des produits frais</p>
						</div>
					</div>
					<div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-down">
						<div class="livraison">
							<i class="fas fa-truck mb-3"></i>
							<h1 class="mb-4">Livraison</h1>
							<p>Nous livrons votre repas jusqu'à chez vous, où que vous soyez</p>
						</div>
					</div>
				</div>
			</div>
		</section>

<!----------------------------------------------------------Nos best sellers---------------------------------------------------->
		
		<section class="best" id="best">

		<!--Title div bests-->
			<div class="container" data-aos="fade-in">
				<div class="section-heading my-5 text-center">
					<h4>Nos</h4>
					<h1 class=" nos display-4">Best sellers</h1>
				</div>

		<!--images bests-->
				<div class="row text-center">
					<div class="col-12 col-md-3" data-aos="fade-right">
						<img class="im1 img-fluid" src="../images/pizza1.jpg" alt="">
						<div class="card-body">
							<h1>49 dh</h1>
							<h6>nom pizza</h6>
							<p>ingredients de cette pizza</p>
						</div>
					</div>
					<div class="col-12 col-md-3" data-aos="fade-up">
						<img class="im2 img-fluid" src="../images/panna1.jpg" alt="">
						<div class="card-body">
							<h1>18 dh</h1>
							<h6>panna cotta</h6>
							<p>ingredients de la panna cotta</p>
						</div>
					</div>
					<div class="col-12 col-md-3" data-aos="fade-down">
						<img class="im3 img-fluid" src="../images/burger1.jpg" alt="">
						<div class="card-body">
							<h1>39 dh</h1>
							<h6>burger</h6>
							<p>ingredients du burgeeeer</p>
						</div>
					</div>
					<div class="col-12 col-md-3" data-aos="fade-left">
						<img class="im3 img-fluid" src="../images/taco1.jpg" alt="">
						<div class="card-body">
							<h1>55 dh</h1>
							<h6>Mexican Taco</h6>
							<p>ingredients du taco</p>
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