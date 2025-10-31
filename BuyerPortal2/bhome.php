<?php
include("../Functions/functions.php");
?>
<?php include("../admin/includes/navbar_buyer.php"); ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Homepage</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <a href="https://icons8.com/icon/83325/roman-soldier"></a>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://kit.fontawesome.com/c587fc1763.js" crossorigin="anonymous"></script>
   
    <style>
        .myfooter {
            background-color: #292b2c;

            color: goldenrod;
            margin-top: 15px;
        }

        .aligncenter {
            text-align: center;
        }

        a {
            color: goldenrod;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        nav {
            background-color: #292b2c;
        }

        .navbar-custom {
            background-color: #292b2c;
        }

        /* change the brand and text color */
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text {
            background-color: #292b2c;
        }

        .navbar-custom .navbar-nav .nav-link {
            background-color: #292b2c;
        }

        .navbar-custom .nav-item.active .nav-link,
        .navbar-custom .nav-item:hover .nav-link {
            background-color: #292b2c;
        }

        .firstimage {
            height: 500px;
            width: 100%;
        }

        .mybtn {
            border-color: green;
            border-style: solid;
        }

        .card {
            width: 100%;
            height: 100%;
            margin: 10px;
        }

        .right {
            display: flex;
        }

        .left {
            display: none;
        }

        .cart {
            /* margin-left:10px; */
            margin-right: -9px;
        }

        .profile {
            margin-right: 2px;

        }

        .login {
            margin-right: -2px;
            margin-top: 12px;
            display: none;
        }

        .searchbox {
            width: 60%;
        }

        .lists {
            display: inline-block;
        }

        .moblists {
            display: none;
        }

        .logins {
            text-align: center;
            margin-right: -30%;
            margin-left: 35%;
        }

        /* .images {
            transition: 0.5s;
        } */

        .images:hover {

            height: 220px;
            box-shadow: 5px 5px 10px grey;
            transition: 0.3s;
        }

        .guard {
            width: 100%;
            text-align: center;
            border-bottom: 1px solid #ffc857;
            /* background-color: #ffc857; */
            line-height: 0.1em;
            margin: 10px 0 20px;
            /* font-family: serif; */
        }

        .guard span {
            background: white;
            padding: 0 10px;
        }

        /* .settings{
    margin-left:10px;
} */
        @media only screen and (min-device-width:320px) and (max-device-width:480px) {
            .mycarousel {
                display: none;
            }

            .firstimage {
                height: auto;
                width: 90%;
            }

            .card {
                width: 80%;
                margin-left: 10%;
                margin-right: 10%;

            }

            .col {
                margin-top: 20px;
            }

            .right {
                display: none;
                background-color: #ff5500;
            }

            /* 
            .settings{
            margin-left:79%;
        } */
            .left {
                display: flex;
            }

            .moblogo {
                display: none;
            }

            .logins {
                text-align: center;
                margin-right: 35%;
                padding: 15px;
            }

            .searchbox {
                width: 95%;
                margin-right: 5%;
                margin-left: 0%;
            }

            .moblists {
                display: inline-block;
                text-align: center;
                width: 100%;
            }

            .guard {
                /* width: 100%; */
                text-align: center;
                border-bottom: 1px solid #ffc857;
                /* background-color: #ffc857; */
                /* line-height: 0.1em; */
                /* margin: 10px 0 20px; */
                /* font-family: serif; */

            }

            .guard span {
                background: white;
                padding: 0 10px;
            }
        }

        /* Image Grig */


        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial;
        }

        .header {
            text-align: center;
            padding: 32px;
        }

        .row {
            display: -ms-flexbox;
            /* IE10 */
            display: flex;
            -ms-flex-wrap: wrap;
            /* IE10 */
            flex-wrap: wrap;
            padding: 0 4px;
        }

        /* Create four equal columns that sits next to each other */
        .column {
            -ms-flex: 25%;
            /* IE10 */
            flex: 25%;
            max-width: 25%;
            padding: 0 4px;
        }

        .column img {
            margin-top: 8px;
            vertical-align: middle;
            width: 100%;
        }

        .myfooter {
            background-color: #292b2c;
            color: goldenrod;
            margin-top: 15px;
        }

        .aligncenter {
            text-align: center;
        }

        a {
            color: goldenrod;
        }
        
        /* Products */
        .products {
            padding: 0.5rem 0;
        }

        .products h2 {
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1rem;
        }

        .products-intro {
            text-align: center;
            color: #6b7280;
            margin-bottom: 3rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s;
            position: relative;
        }

        .product-card:hover {
            transform: scale(1.05);
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #16a34a;
        }

        .product-card img {
            width: 100%;
            height: 305px;
            object-fit: cover;
        }

        .product-info {
            padding: 1rem;
        }

        .product-info h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .product-link {
            color: #16a34a;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .product-link:hover {
            text-decoration: underline;
        }
        
        /* Gallery */
        .gallery {
            padding: 0.5rem 0;
        }

        .gallery h1 {
            font-size: 3rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 2rem;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .gallery-item {
            border: 10px solid white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.3s;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 1.5rem;
        }
        
        .caros {
                margin-top: 30px;

           }


        #headings {
            /* text-shadow: 2px 1px #666666; */
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }

        @media screen and (max-width: 800px) {
            .kolum {
                flex: 50%;
                max-width: 50%;
                max-height: 40%;
            }
        }

        @media screen and (max-width: 600px) {
            .kolum {
                flex: 50%;
                max-width: 50%;
                max-height: 40%;
            }
        }

          #headings {
            /* text-shadow: 2px 1px #666666; */
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }

        /* Responsive layout - makes a two column-layout instead of four columns */
        /* @media screen and (max-width: 800px) {
            .column {
                -ms-flex: 50%;
                flex: 50%;
                max-width: 50%;
            }
        } */

        /* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
        /* @media screen and (max-width: 600px) {
            .column {
                -ms-flex: 100%;
                flex: 100%;
                max-width: 100%;
            }
        } */
    </style>
</head>

<body>
    <br>
    <div class="text-center">
            <h1 id="headings" class="longguard"><span><b>Welcome To Agrocraft </b></span>
            </h1>
        </div>
    <div class="container caros">
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                     <div class="carousel-inner">
                          <div class="carousel-item active">
                               <img class="d-block w-100 resizing" src="../Images/Homepage/fruitsbasket.jpg" alt="First slide">
                          </div>
                          <div class="carousel-item">
                               <img class="d-block w-100 resizing" src="../Images/Website/farm1.jpeg" alt="Third slide">
                          </div>
                          <div class="carousel-item">
                               <img class="d-block w-100 resizing" src="../Images/Homepage/vegetables.jpg" alt="Second slide">
                          </div>

                     </div>
                     <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                          <span class="sr-only">Previous</span>
                     </a>
                     <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                          <span class="carousel-control-next-icon" aria-hidden="true"></span>
                          <span class="sr-only">Next</span>
                     </a>
                </div>
           </div>

    <section class="gallery container">
        <div class="text-center">
            <br>
            <h1 id="headings" class="longguard"><b>Our Gallery </b>
            </h1>
    
        </div>
        <div class="gallery-grid">
            <div class="gallery-item"><img src="../Images/Homepage/farmer.png" alt="Gallery 1"></div>
            <div class="gallery-item"><img src="./img/events/e2.jpg" alt="Gallery 2"></div>
            <div class="gallery-item"><img src="./img/events/e3.jpg" alt="Gallery 3"></div>
            <div class="gallery-item"><img src="./img/events/e4.jpg" alt="Gallery 4"></div>
            <div class="gallery-item"><img src="./img/events/e5.jpg" alt="Gallery 5"></div>
            <div class="gallery-item"><img src="./img/events/e6.jpg" alt="Gallery 6"></div>
            <div class="gallery-item"><img src="./img/events/e7.jpg" alt="Gallery 7"></div>
            <div class="gallery-item"><img src="./img/events/e8.jpg" alt="Gallery 8"></div>
        </div>
    </section>

    <section class="products container">
        <div class="text-center">
            <h1 id="headings" class="longguard"><b>Best Selling Products All Over India </b>
            </h1>
            <br>
        </div>
        <div class="products-grid">
            <article class="product-card">
                <img src="../Images/Fruits/Mango.jpg" alt="Black Rice">
                <div class="product-info">
                    <h3>Mango</h3>
                    <a href="../BuyerPortal2/ProductDetails.php?id=27" class="product-link">View Details</a>
                </div>
            </article>
            <article class="product-card">
                <img src="../Images/Crops/Sugarcane.jpg" alt="Red Rice">
                <div class="product-info">
                    <h3>Sugarcane</h3>
                    <a href="../BuyerPortal2/ProductDetails.php?id=37" class="product-link">View Details</a>
                </div>
            </article>
            <article class="product-card">
                <img src="../Images/Vegetables/Onion.jpg" alt="Kokam">
                <div class="product-info">
                    <h3>Onion</h3>
                    <a href="../BuyerPortal2/ProductDetails.php?id=30" class="product-link">View Details</a>
                </div>
            </article>
            <article class="product-card">
                <img src="../Images/Crops/Coconut.jpg" alt="Malvani Kulith Pith">
                <div class="product-info">
                    <h3>Coconut</h3>
                    <a href="../BuyerPortal2/ProductDetails.php?id=22" class="product-link">View Details</a>
                </div>
            </article>
        </div>
    </section>

    <!-- footer -->
    <section id="footer" class="myfooter bg-dark text-light py-4">
  <div class="container">
    <!-- Social Links -->
    <div class="row">
      <div class="col text-center mb-3">
        <ul class="list-unstyled list-inline social mb-0">
          <li class="list-inline-item">
            <a href="#" class="text-light fs-4 mx-2"><i class="fa fa-facebook"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-4 mx-2"><i class="fa fa-twitter"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-4 mx-2"><i class="fa fa-instagram"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-4 mx-2"><i class="fa fa-google-plus"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="mailto:info@agrocraft.com" class="text-light fs-4 mx-2"><i class="fa fa-envelope"></i></a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Company Info -->
    <div class="row">
      <div class="col text-center">
        <p class="mb-1">
          <u><a href="https://www.agrocraft.com/" class="text-decoration-none text-light">AgroCraft Corporation</a></u>  
          is a Multitrading Company for farmers and traders
        </p>
        <p class="small mb-0">
          &copy; 2025 All Rights Reserved.  
          <a href="https://www.google.com" target="_blank" class="text-success fw-bold">Agrotech</a>
        </p>
      </div>
    </div>
  </div>
</section>

    <!-- ./Footer a ,myfooter,aligncenter-->
</body>

</html>