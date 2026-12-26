<!doctype html>
<html xmlns:th="hhtp://www.w3.org/1999/xhtml" xmlns:sec="hhtp://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8"/>

    <!--Media Queries-->
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    
    <!--Title-->
    <title>Menu</title>

    <!--Bootstrap-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" 
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!--CSS File-->
    <link rel="stylesheet" type="text/css" href="../css/Menu.css">
    
    <!--Font Awsome-->
    <script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
	<link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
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
				<h5 class="display-4" data-aos="fade-right">Notre Menu</h5>
				<p class="lead mb-4" data-aos="fade-left">Découvrez notre menu et commandez de délicieux repas en ligne</p>
			</div>
		</div>
</header>




<!---  Burgers   --->
<div class="popular">
            <h2>Nos burgers</h2>
            <div class="popular-carousel" data-flickity='{ "autoPlay": true, "prevNextButtons": false, "wrapAround": true }'>
                <div class="single-item">
                    <div class="img" style="background-image: url('../images/BIG KING™ XL.jpg');"></div>
                    <div class="info">
                        <h3>BIG KING</h3>
                        <div class="item-flex">
                            <div class="price">
                                <h4>25 DHS</h4>
                            </div>
                        </div>
                        <div><button>Commander</button></div>

                    </div>
                </div>
    
                <div class="single-item">
                    <div class="img" style="background-image: url('../images/CHEESEBURGER.jpg');"></div>
                    <div class="info">
                        <h3>CHEESEBURGER</h3>
                        <div class="item-flex">
                            <div class="price">
                                <h4>23 DHS</h4>
                            </div>
                        </div>
                        <div><button>Commander</button></div>
                    </div>
                </div>
    
                <div class="single-item">
                    <div class="img" style="background-image: url('../images/CHICKEN STEAKHOUSE.jpg');"></div>
                    <div class="info">
                        <h3>CHICKEN-STEAK</h3>
                        <div class="item-flex">
                            <div class="price">
                                <h4>30 DHS</h4>
                            </div>
                        </div>
                        <div><button>Commander</button></div>
                    </div>
                </div>
    
                <div class="single-item">
                    <div class="img" style="background-image: url('../images/CHICKEN TENDERGRILL.jpg');"></div>
                    <div class="info">
                        <h3>CHICKEN-GRILL</h3>  
                        <div class="item-flex">
                            <div class="price">
                                <h4>27 DHS</h4>
                            </div>
                        </div>
                        <div><button>Commander</button></div>
                    </div>
                </div>
    
                <div class="single-item">
                    <div class="img" style="background-image: url('../images/FISH ROYALE.jpg');"></div>
                    <div class="info">
                        <h3>FISH ROYALE</h3>   
                        <div class="item-flex">
                            <div class="price">
                                <h4>29 DHS</h4>
                            </div>
                        </div>
                        <div><button>Commander</button></div>
                    </div>
                </div>
            </div>
</div>
 
<!---  Pizza   --->
<div class="popular">
    <h2>Nos Pizzas</h2>
    <div class="popular-carousel" data-flickity='{ "autoPlay": true, "prevNextButtons": false, "wrapAround": true }'>
        <div class="single-item">
            <div class="img" style="background-image: url('../images/PIZZA6.png');"></div>
            <div class="info">
                <h3>Americaine</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>25 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>

            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/PIZZA2.png');"></div>
            <div class="info">
                <h3>Vegan</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>23 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/PIZZA3.png');"></div>
            <div class="info">
                <h3>Chicken</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>30 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/PIZZA4.png');"></div>
            <div class="info">
                <h3>Vegetarien</h3>  
                <div class="item-flex">
                    <div class="price">
                        <h4>27 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/PIZZA1.png');"></div>
            <div class="info">
                <h3>Barbecue</h3>   
                <div class="item-flex">
                    <div class="price">
                        <h4>29 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>
    </div>
</div>

<!---  Boisson   --->
<div class="popular">
    <h2>Nos Boissons</h2>
    <div class="popular-carousel" data-flickity='{ "autoPlay": true, "prevNextButtons": false, "wrapAround": true }'>
        <div class="single-item">
            <div class="img" style="background-image: url('../images/BOISSON6.jpg');"></div>
            <div class="info">
                <h3>Blue Lemonade</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>25 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>

            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/BOISSON1.png');"></div>
            <div class="info">
                <h3>Jus fraise</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>23 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/BOISSON4.jpg');"></div>
            <div class="info">
                <h3>Lemonade Fraise</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>30 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/BOISSON2.png');"></div>
            <div class="info">
                <h3>Jus cerises</h3>  
                <div class="item-flex">
                    <div class="price">
                        <h4>27 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/BOISSON5.jpg');"></div>
            <div class="info">
                <h3>Fanta</h3>   
                <div class="item-flex">
                    <div class="price">
                        <h4>29 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>
    </div>
</div>

<!---  Dessert   --->
<div class="popular">
    <h2>Nos Desserts</h2>
    <div class="popular-carousel" data-flickity='{ "autoPlay": true, "prevNextButtons": false, "wrapAround": true }'>
        <div class="single-item">
            <div class="img" style="background-image: url('../images/DESSERT1.png');"></div>
            <div class="info">
                <h3>Cupcake</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>25 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>

            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/DESSERT5.JPG');"></div>
            <div class="info">
                <h3>Glace-Fraise</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>23 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/DESSERT3.png');"></div>
            <div class="info">
                <h3>Cake vanille</h3>
                <div class="item-flex">
                    <div class="price">
                        <h4>30 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/DESSERT6.JPG');"></div>
            <div class="info">
                <h3>Glace-Caramel</h3>  
                <div class="item-flex">
                    <div class="price">
                        <h4>27 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>

        <div class="single-item">
            <div class="img" style="background-image: url('../images/DESSERT2.png');"></div>
            <div class="info">
                <h3>Cake chocolat</h3>   
                <div class="item-flex">
                    <div class="price">
                        <h4>29 DHS</h4>
                    </div>
                </div>
                <div><button>Commander</button></div>
            </div>
        </div>
    </div>
</div>




<!----------------------------------------------------------------Footer------------------------------------------------------->

<footer class="text-center py-5">

	<!--Contact info-->		
			<div class="container">
				<div class="row text-center text-white">

					<div class="col-12 col-md-4 mb-4" data-aos="fade-right">
						<a href="Accueil.php">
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
				Copyright &copy; quick-delices.com Designed by FADADI Mariem & AIT AHMED OUALI Hanane
			</div>
		</footer>




<!----------------------------------------------------------------Scripts------------------------------------------------------->

<!--FontAwesome-->
<script src="https://kit.fontawesome.com/ba33ab971e.js"></script>

<!--JQuery-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

<!--Bootstrap-->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!--Java script File-->
<script src="../js/Accueil.js" type="text/javascript"></script>


<!----------  le menu   ----------->
	<!-- JavaScript -->
	<script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/easytimer@1.1.1/src/easytimer.min.js"></script>


    

</body>
</html>