<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quick Délices | Contact</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="Contact.css">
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
				<a class="navbar-brand" href="../templates/Accueil.php">
					<img class="img-fluid"  src="../images/logo1.png">	
				</a>
				<ul class="nav-list text-center p-0">
					<li class="nav-item">
						<a class="nav-link" href="../templates/Accueil.php">Accueil</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../menu/Menu.php">Menu</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../templates/Apropos.php">A propos</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="Contact.php">Contact</a>
					</li>

                    <?php 
                        session_start(); 
                        if (isset($_SESSION['email'])) {

                            if ($_SESSION['email']=='admin@example.com') {
                                echo '<li class="nav-item">
                                    <a class="nav-link" href="../templates/myProfileAdmin.php">Espace Client</a>
                                    </li>';
                                echo '<li class="nav-item">
                                    <a class="nav-link" href="../php/logout.php">Se déconnecter</a>
                                    </li>';
                            }else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="../templates/myProfile.php">Espace Client</a>
                            </li>';
                            echo '<li class="nav-item">
                                <a class="nav-link" href="../php/logout.php">Se déconnecter</a>
                                </li>';
                        }
                            
                            }else{
                            echo '<li class="nav-item">
                            <a class="nav-link" href="../templates/Signup.php">Espace Client</a>
                            </li>';
                        }
                    ?>
				</ul>
			</nav>

	<!--Texte de bienvenue-->
			<div class="bienvenue" w-100 text-white px-1 px-sm-0>
				<h5 class="display-4" data-aos="fade-right">Contactez nous</h5>
				<p class="lead mb-4" data-aos="fade-left">Vous savez pas ou commencer notre équipe du service client est à votre entiere disposition pour répondre à vos questions</p>
			</div>
		</div>
	</header>


<main>
<!-------------------------------------------------Cordonnées (Horaires + Adresse + Contact) ------------------------------------------------->

    <section class="cordonnees" id="menu">
        <div class="container">
            <div class="row text-center text-white">
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-right">
                    <div class="info">
                        <i class="far fa-clock mb-3"></i>
                        <h1 class="mb-4">Horaires d'ouverture</h1>
                        <p>Lundi à Vendredi: 8:00 - 18:00</p>
                        <p>Samedi à Dimanche: 8:00 - 1:00</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-up">
                    <div class="info">
                        <i class="fas fa-map-marked-alt mb-3"></i>
                        <h1 class="mb-4">Notre Adresse</h1>
                        <p>18 Rue de la liberté</p>
                        <p>Marrakech, 40000, Maroc</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0" data-aos="fade-left">
                    <div class="info">
                        <i class="fas fa-mobile-alt mb-3"></i>
                        <h1 class="mb-4">Contact</h1>
                        <p>Telephone:  05-22-12-34-56</p>
                        <p>Email: contact@quickdelices.com</p>
                    </div>
                </div>
            </div>
            <hr class="mt-5">
        </div>
    </section>

<!-------------------------------------------------Formulaire du Contact------------------------------------------------->

    <section class="formulaire"> 
        <div class="container">
            <div class="row align-items-lg-center">
                <div class="col-12 col-md-6 text-center text-md-left" data-aos="fade-right">
                    <div class="formulaire-heading mb-3">
                            <h4>Aves vous des questions ?</h4>
                            <h1 class="display-4">Nous avons les réponses</h1>

                    <p  class="mb-4">Besoin d'informations supplémentaires ou vous avez une question ou un commentaire? <br>
                        N'hésitez pas à laisser un message et nous vous répondrons dans les plus brefs délais<br></p><br>
                    </div>
                </div>
                <div class="col-12 col-md-6 text-center text-md-left"" data-aos="fade-left">
                    <form class="formul">
                        <input  id="name"  placeholder="Nom" class="myInput" >
                        <br>
                        <br>
                        <input id="email" placeholder="Email" class="myInput" >
                        <br>
                        <br>
                        <input  id="subject" placeholder="Sujet" class="myInput">
                        <br>
                        <br>
                        <textarea  id="body" placeholder="Message" class="myInput" rows="5"></textarea>
                        <br>
                        <br>
                        <input type="button" onclick="sendEmail()" value="Envoyer" class="btn btn-primary">                         
                    </form>

                </div>
            </div>
        </div>
    </section>





<!--------------------------------------------------Google map---------------------------------------------------->


    <!--------------------------------------------------Google map---------------------------------------------------->

    <section class="map" >
    <div class="container-map">
        <div  class="row align-items-lg-center">
            <div class="map1 col-12" data-aos="fade-up">
                <div id="map-container-google-1" class="z-depth-1-half map-container" style="height: 300px">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3398.2817198874905!2d-8.05204508551494!3d31.598739450431
                     04!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafe92a4d193da1%3A0xa10c213b688a8b3d!2sCAFE%20JAD!5e0!3m2!1sfr!2
                     sma!4v1593826802825!5m2!1sfr!2sma" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>
            </div>
        </div> 
    </div>
</section>


<!----------------------------------------------------------------Footer------------------------------------------------------->

    <footer class="text-center py-5">
	
		<div class="container">
			<div class="row text-center text-white">
                         	  <!-----infos------>	
                <div class="col-12 col-md-4 mb-4" data-aos="fade-right">
					<a href="Acceuil.html">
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
                             <!-----Contact info------>	
				<div class="col-12 col-md-4 mb-4" data-aos="fade-down">
					<h3>Contact Infos</h3>
					<span><i class="fas fa-phone"></i><br>&nbsp; 05-22-12-34-56</span><br>
					<span><i class="fas fa-envelope"></i><br>&nbsp; contact@quickdelices.com</span><br>
					<span><i class="fas fa-map-marker-alt"></i><br>&nbsp; 18 Rue de la liberté, Marrakech, 40000, Maroc</span><br>	
				</div>
                             <!--Horaires d'ouverture-->
				<div class="col-12 col-md-4 mb-4" data-aos="fade-left">
					<h3>Horaires d'ouverture</h3>
					<p>Lundi au Vendredi</p>
					<p>10h00 || 22h30</p>
					<p>Samedi & Dimanche</p>
					<p>10h30 || 00h00</p>
				</div>			
			</div>
	                     <!--------Copyright---------->
			<div class="footer-bottom text-center">
				Copyright &copy; quick-delices.com Designed by FADADI Mariem & AIT AHMED OUALI Hanane
            </div>
        </div>
	</footer>

</main>



<script
  src="http://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="  crossorigin="anonymous">
</script>
<script type="text/javascript">
    function sendEmail(){
        var name = $("#name");
        var email = $("#email");
        var subject = $("#subject");
        var body = $("#body");

        if (isNotEmpty(name) && isNotEmpty(email) && isNotEmpty(subject) && isNotEmpty(body)){
            $.ajax({
                url:'sendEmail.php',
                method:'POST',
                dataType:'json',
                data: {
                    name: name.val(),
                    email: email.val(),
                    subject: subject.val(),
                    body: body.val()
                }, success: function (response) {
                if (response.status  == "success")
                    alert ("l'email a été envoyé !");
                else  {
                    alert("Veuillez réessayer s'il vous plaît !");
                    console.log(response);
                 }
                }
            });
        }
    }
    function isNotEmpty(caller){
        if (caller.val() == ""){
            caller.css('border', '1px solid red');
            return false;
        } else
            caller.css('border', '');
        return true;
    }
</script>

<script src="https://kit.fontawesome.com/8f33f089a8.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="scripts.js" type="text/javascript"></script>

    </body>
</html>