<?php
include("../Functions/functions.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmers - AgroCraft</title>

  <!-- Bootstrap + Icons -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <script src="https://kit.fontawesome.com/c587fc1763.js" crossorigin="anonymous"></script>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1; /* pushes footer down */
    }

    .guard {
      width: 100%;
      text-align: center;
      border-bottom: 1px solid #f3f2efff;
      line-height: 0.1em;
      margin: 10px 0 20px;
      font-family: serif;
    }

    .guard span {
      background-color: white;
      padding: 0 10px;
    }

    .myfooter {
      background-color: #292b2c;
      color: goldenrod;
    }

    .social a {
      font-size: 1.5rem;
      margin: 0 10px;
      transition: color 0.3s ease;
    }

    .social a:hover {
      color: #28a745;
    }

    .card {
      width: 14rem;
    }

    @media only screen and (max-width: 480px) {
      .card {
        width: 90%;
        margin: 5% auto 10%;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-xl navbar-dark bg-dark">
    <a class="navbar-brand" href="bhome.php">
      <img src="agro.png" alt="Logo" style="height:50px;">
    </a>

    <button class="navbar-toggler" data-toggle="collapse" data-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"><i class="fas fa-bars p-1" style="color:green;font-size:28px;"></i></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- Search -->
      <div class="input-group mb-1 ml-2 searchbox">
        <div class="input-group-prepend">
          <div class="input-group-text"><i class="fas fa-search" style="font-size:20px;color:green;"></i></div>
        </div>
        <form action="SearchResult.php" method="get">
          <input type="text" class="form-control" name="search" placeholder="Search for fruits, vegetables or crops">
        </form>
      </div>

      <!-- Username -->
      <?php getUsername(); ?>
    </div>

    <!-- Cart -->
    <div class="ml-auto d-flex align-items-center">
      <a href="CartPage.php" class="text-success mr-3">
        <i class="fa fa-shopping-cart" style="font-size:30px;"></i>
        <span><?php echo totalItems(); ?></span>
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <main>
    <div class="container text-center mt-4">
      <h1 class="guard"><span><b>Farmers</b></span></h1>
    </div>

    <div class="container mt-5">
      <div class="row">
        <!-- Farmer 1 -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <div class="card border-dark">
            <div class="card-body text-center">
              <img src="iconbig3.png" alt="Farmer" class="mb-3">
              <h4 class="card-subtitle">Abhishek</h4>
              <p>Vashi, Maharashtra</p>
              <button class="btn border-dark" style="background-color:#FFD700;">View Profile</button>
            </div>
          </div>
        </div>
        <!-- Farmer 2 -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <div class="card border-dark">
            <div class="card-body text-center">
              <img src="iconbig.png" alt="Farmer" class="mb-3">
              <h4 class="card-subtitle">Ansh</h4>
              <p>Kopar, Maharashtra</p>
              <button class="btn border-dark" style="background-color:#FFD700;">View Profile</button>
            </div>
          </div>
        </div>
        <!-- Farmer 3 -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <div class="card border-dark">
            <div class="card-body text-center">
              <img src="iconbig2.png" alt="Farmer" class="mb-3">
              <h4 class="card-subtitle">Gladina</h4>
              <p>Thane, Maharashtra</p>
              <button class="btn border-dark" style="background-color:#FFD700;">View Profile</button>
            </div>
          </div>
        </div>
        <!-- Farmer 4 -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <div class="card border-dark">
            <div class="card-body text-center">
              <img src="iconbig4.png" alt="Farmer" class="mb-3">
              <h4 class="card-subtitle">Calista</h4>
              <p>Wadala, Maharashtra</p>
              <button class="btn border-dark" style="background-color:#FFD700;">View Profile</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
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
          <u><a href="https://www.indiamart.com/shantikamalindustries/profile.html?srsltid=AfmBOoqiGWKH1XdLfwrkrZ_eZNVuV_NgHitkYVmG7U49y2uqUuZ8GIPT" class="text-decoration-none text-light">Shantikamal Industries Private Limited </a></u>  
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
</body>
</html>
