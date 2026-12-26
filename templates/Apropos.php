<!doctype html>
<html xmlns:th="hhtp://www.w3.org/1999/xhtml" xmlns:sec="hhtp://www.w3.org/1999/xhtml" >
<head>
    <meta charset="UTF-8" >

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" >
    <meta http-equiv="X-UA-Compatible" content="ie=edge" >

    <!--Title-->
    <title>Quick Délices | A propos de nous</title>

    <!--Bootstrap-->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <!--CSS File-->
    <link rel="stylesheet" href="../css/Apropos.css" />
</head>

<body>


<!----------------------------------------------------------------Header------------------------------------------------------->

    <header id="home">
        <div class="container">
	<!--Hamburger menu-->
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
				<h5 class="display-4" data-aos="fade-right">A propos de nous</h5>
				<p class="lead mb-4" data-aos="fade-left">Lorem ipsum dolor sit ameequi, voluptate voluptatem at dicta molestiae, debitis consequatur iste id? Inventore rerum est repudiandae eum.</p>

			</div>
		</div>
    </header>

    <main>
<!-------------------------------------------------------Presentation-------------------------------------------------->
        <section class="presentation" id="presentation"> 
            	<!--Bienvenue a Quick-Delices-->
            <div class="container">
                <div class="row align-items-lg-center">
                    <div class="col-12 col-md-6 order-sm-1 order-xl-1 order-md-1"   data-aos="fade-right">
                        <img class="img-fluid" src="../images/table.jpg" alt="">
                    </div>
                    <div class="col-12 col-md-6 order-sm-2 order-xl-2 order-md-2 text-center text-md-left" data-aos="fade-left">
                        <div class="section-presentation mb-3">
                                <h4>Bienvenue à</h4>
                                <h1 class="display-4">Quick Délices</h1>
                        </div>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Qui magnam, nemo atque laudantium nisi nihil ipsum. Distincti
                            o tenetur vitae qui minus error corporis esse ullam, architecto ipsam odio sequi nostrum.</p>
                    </div>
                </div>
            </div>
<hr>
<hr>
            	<!--Great Ambiance and Atmospher-->
            <div class="container">
                <div class="row align-items-lg-center">
                    <div class="col-12 col-md-6 order-sm-1 order-xl-2 order-md-2" data-aos="fade-right">
                        <img class="img-fluid" src="../images/interior2.jpg" alt="">
                    </div>
                    <div class="col-12 col-md-6 order-sm-2 order-xl-1 order-md-1 text-center text-md-left" data-aos="fade-left">
                        <div class="section-presentation mb-3">
                                <h4>Great</h4>
                                <h1 class="display-4">atmosphere</h1>
                        </div>
                        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Qui magnam, nemo atque laudantium nisi nihil
                             ipsum. Distinctio tenetur vitae qui minus error corporis esse ullam, architecto ipsam odio sequi nostrum.</p>
                    </div>
                </div>
            </div>
        </section>


<!-------------------------------------------------------Top Services de Quick-Delices-------------------------------------------------->
    <section class="services" id="services">
        <div class="container">
            <div class="text-center">
                <h1 id="title"  class="display-4" data-aos="fade-left">Quick-Délices vous offre</h1>
                <p id="titleDesc">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eos nisi ? on, quae nisi necessitatibus!<br>on, quae nisi necessitatib ecessitati</p>
            </div>

               <!----- Service row #1 ------->
            <div class="row text-center text-white">
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-right">
                    <div class="unService">
                        <i class="fas fa-heart mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-up">
                    <div class="unService">
                        <i class="	fas fa-mug-hot mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-left">
                    <div class="unService">
                        <i class="fas fa-headset	 mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
            </div>
            <hr>
               <!----- Service row #2 ------->
            <div class="row text-center text-white">
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-right">
                    <div class="unService">
                        <i class="fas fa-thumbs-up	 mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-up">
                    <div class="unService">
                        <i class="	fas fa-motorcycle mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-left">
                    <div class="unService">
                        <i class="fas fa-credit-card mb-3"></i>
                        <h1 class="mb-4">service</h1>
                        <p>Lorem ipsum dolor sit amet consectetur tas similique quo, id et eaque!</p>
                    </div>
                </div>
            </div>
        </div>

    </section>

<!------------------------------------------------------- Opinions -------------------------------------------------->
    <section class="opinions" id="menu">
        <div class="container">
            <div class="row text-center text-white">
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-down">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-down">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-down">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-up">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-down">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
                <div class="col-12 col-md-2 mb-4 mb-md-0" data-aos="fade-up">
                    <div class="client-opinion">
                        <i class="	fas fa-smile mb-3"></i>
                        <h1 class="mb-4">Client</h1>
                        <img id="stars" src="../images/5stars.png" alt="">
                        <p>Opinion</p>
                    </div>
                </div>
            </div>
 
        </div>
    
    </section>
</main>

    <!----------------------------------------------------------------Footer------------------------------------------------------->

		<footer class="text-center py-5">

            <!--Contact info-->		
                    <div class="container">
                        <div class="row text-center text-white">
        
                            <div class="col-12 col-md-4 mb-4" data-aos="fade-right">
                                <a href="Accueil.php">
                                    <img class="img-fluid" src="../images/logo1.png">	
                                </a>
                                <p>Quick-Délices cadre typiquement marocain pour un agréable moment de détente à partager en famille ou
                                     entre amis !</p>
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
                        Copyright &copy; quick-delices.com Designed by FADADI Mariem & AIT AHMED OUALI Hanane
                    </div>
                </footer>


<!----------------------------------------------------------------Scripts------------------------------------------------------->

	<!--FontAwesome-->
<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>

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