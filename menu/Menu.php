<?php
    session_start();
    $database_name = "quickdelicesdb";
    $con = mysqli_connect("localhost","root","",$database_name,"3308");

    if (isset($_POST["add"])){
        if (isset($_SESSION["cart"]) && ($_SESSION["email"])){
            $item_array_id = array_column($_SESSION["cart"],"product_id");
            if (!in_array($_GET["id"],$item_array_id)){
                $count = count($_SESSION["cart"]);
                $item_array = array(
                    'product_id' => $_GET["id"],
                    'item_name' => $_POST["hidden_name"],
                    'product_price' => $_POST["hidden_price"],
                    'item_quantity' => $_POST["quantity"],
                );
                $_SESSION["cart"][$count] = $item_array;
                echo '<script>window.location="Menu.php"</script>';
            }else{
                echo '<script>alert("Product is already Added to Cart")</script>';
                echo '<script>window.location="Menu.php"</script>';
            }
        }else{
            $item_array = array(
                'product_id' => $_GET["id"],
                'item_name' => $_POST["hidden_name"],
                'product_price' => $_POST["hidden_price"],
                'item_quantity' => $_POST["quantity"],
            );
            $_SESSION["cart"][0] = $item_array;
        }
    }

    if (isset($_GET["action"])){
        if ($_GET["action"] == "delete"){
            foreach ($_SESSION["cart"] as $keys => $value){
                if ($value["product_id"] == $_GET["id"]){
                    unset($_SESSION["cart"][$keys]);
                    echo '<script>alert("Ce produit a été supprimer de votre panier...!")</script>';
                    echo '<script>window.location="Menu.php"</script>';
                }
            }
        }
    }
?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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

    <!---Bootstrap---->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>



</head>


<body>
<style>
    
    @import url('https://fonts.googleapis.com/css?family=Titillium+Web');

    *{
        font-family: 'Titillium Web', sans-serif;
    }
    .product{
        border: 1px solid #eaeaec;
        margin: -1px 19px 3px -1px;
        padding: 10px;
        text-align: center;
        background-color: #efefef;
    }
    table, th, tr{
        text-align: center;
    }
    .title2{
        text-align: center;
        color: #66afe9;
        background-color: #efefef;
        padding: 2%;
    }
    h2{
        text-align: center;
        color: #66afe9;
        background-color: #efefef;
        padding: 2%;
    }
    table th{
        background-color: #efefef;
    }

</style>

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
				<a class="navbar-brand" href="Accueil.html">
					<img class="img-fluid" src="../images/logo1.png">	
				</a>
				<ul class="nav-list text-center p-0">
					<li class="nav-item">
						<a class="nav-link" href="../templates/Accueil.php">Accueil</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="Menu.php">Menu</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../templates/Apropos.php">A propos</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../ContactUs/Contact.php">Contact</a>
					</li>
					<?php 
                        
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
				<h5 class="display-4" data-aos="fade-right">Notre Menu</h5>
				<p class="lead mb-4" data-aos="fade-left">Découvrez notre menu et commandez de délicieux repas en ligne</p>
			</div>
		</div>
</header>





<div class="container" style="width: 65%">

<!----------------------------      Nos Plats    ------------------------------>
        <h2>Nos Délices</h2>
        <?php
            $query = "SELECT * FROM plat ORDER BY id ASC ";
            $result = mysqli_query($con,$query);
            if(mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_array($result)) {

                    ?>
                    <div class="col-md-3">

                        <form method="post" action="Menu.php?action=add&id=<?php echo $row["id"]; ?>">

                            <div class="product">
                                <img src="<?php echo $row["image"]; ?>" class="img-responsive">
                                <h5 class="text-info"><?php echo $row["libellePlat"]; ?></h5>
                                <h5 class="text-danger"><?php echo $row["prixPlat"]; ?></h5>
                                <input type="text" name="quantity" class="form-control" value="1">
                                <input type="hidden" name="hidden_name" value="<?php echo $row["libellePlat"]; ?>">
                                <input type="hidden" name="hidden_price" value="<?php echo $row["prixPlat"]; ?>">
                                <input type="submit" name="add" style="margin-top: 5px;" class="btn btn-success"
                                       value="Ajouter au panier">
                            </div>
                        </form>
                    </div>
                    <?php
                }
            }
        ?>
<!----------------------------      Les details du panier    ------------------------------>
        <div style="clear: both"></div>
        <h3 class="title2">Les Details du panier</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
            <tr>
                <th width="30%">Nom du produit</th>
                <th width="10%">Quantité</th>
                <th width="13%">Prix unitaire</th>
                <th width="10%">Total</th>
                <th width="17%">Supprimer</th>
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
                            <td><a href="Menu.php?action=delete&id=<?php echo $value["product_id"]; ?>"><span
                                        class="text-danger">Supprimer</span></a></td>

                        </tr>
                        <?php
                        $total = $total + ($value["item_quantity"] * $value["product_price"]);
                    }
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
        </div>

</div>




<!----------------------------------------------------------------Footer------------------------------------------------------->

<footer class="text-center py-5">

	<!--Contact info-->		
			<div class="container">
				<div class="row text-center text-white">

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
<!--JQuery-->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

<!--Bootstrap-->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!--Java script File-->
<script src="scripts.js" type="text/javascript"></script>



    

</body>
</html>