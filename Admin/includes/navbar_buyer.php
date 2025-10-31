<?php 
include_once("../Functions/functions.php"); 
include("../Includes/db.php"); 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="bhome.php">
            <img src="agro.png" alt="Logo" style="height:50px;">
            <span class="ml-2 brand-text"></span>
        </a>

        <!-- Search -->
        <form class="d-flex mx-auto search-bar" action="SearchResult.php" method="get" enctype="multipart/form-data">
            <input class="form-control me-2" type="search" name="search" placeholder="Search for fruits, vegetables or crops" aria-label="Search">
            <button class="btn btn-success" type="submit"><i class="fas fa-search"></i></button>
        </form>

        <!-- Right Side -->
        <div class="d-flex align-items-center">

            <!-- Fruits Dropdown -->
            <div class="dropdown mx-2">
                <button class="btn btn-dark dropdown-toggle nav-btn" type="button" id="fruitsMenu" data-toggle="dropdown" aria-expanded="false">
                    Fruits
                </button>
                <div class="dropdown-menu shadow" aria-labelledby="fruitsMenu">
                    <?php getFruits(); ?>
                </div>
            </div>

            <!-- Vegetables Dropdown -->
            <div class="dropdown mx-2">
                <button class="btn btn-dark dropdown-toggle nav-btn" type="button" id="vegMenu" data-toggle="dropdown" aria-expanded="false">
                    Vegetables
                </button>
                <div class="dropdown-menu shadow" aria-labelledby="vegMenu">
                    <?php getVegetables(); ?>
                </div>
            </div>

            <!-- Crops Dropdown -->
            <div class="dropdown mx-2">
                <button class="btn btn-dark dropdown-toggle nav-btn" type="button" id="cropsMenu" data-toggle="dropdown" aria-expanded="false">
                    Crops
                </button>
                <div class="dropdown-menu shadow" aria-labelledby="cropsMenu">
                    <?php getCrops(); ?>
                </div>
            </div>

            <!-- Settings -->
            <div class="dropdown mx-3">
                <button class="btn btn-dark dropdown-toggle nav-btn" type="button" id="settingsMenu" data-toggle="dropdown" aria-expanded="false">
                    Settings
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="settingsMenu">
                    <?php
                    if (isset($_SESSION['phonenumber'])) {
                        echo "<a href='BuyerProfile2.php' class='dropdown-item'>Profile</a>";
                        echo "<a href='Transaction.php' class='dropdown-item'>Transactions</a>";
                        echo "<a href='saveforlater.php' class='dropdown-item'>Save For Later</a>";
                        echo "<a href='farmers.php' class='dropdown-item'>Farmers</a>";
                        echo "<a href='../Includes/logout.php' class='dropdown-item text-danger'>Logout</a>";
                    } else {
                        echo "<a href='../auth/BuyerLogin.php' class='dropdown-item'>Login</a>";
                    }
                    ?>
                </div>
            </div>

            <!-- Login / Hello Username -->
            <div class="ml-3">
                <?php 
                if (isset($_SESSION['phonenumber'])) {
                    $phonenumber = $_SESSION['phonenumber'];
                    $query = "SELECT buyer_name FROM buyerregistration WHERE buyer_phone = '$phonenumber'";
                    $result = mysqli_query($con, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $username = $row['buyer_name'];
                        echo "<a href='BuyerProfile2.php' class='text-success fw-bold' style='text-decoration:none;'>Hello, " . htmlspecialchars($username) . "</a>";
                    } else {
                        echo "<span class='text-success fw-bold'>Hello, User</span>";
                    }
                } else {
                    echo '<a href="../auth/BuyerLogin.php" class="btn btn-success px-3">Login</a>';
                }
                ?>
            </div>

            <!-- Cart -->
            <div class="ml-3">
                <a href="CartPage.php" class="text-success position-relative cart-icon">
                    <i class="fa fa-shopping-cart fa-2x"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
                        <?php echo totalItems(); ?>
                    </span>
                </a>
            </div>

        </div>
    </div>
</nav>

<!-- Navbar Styles -->
<style>
    .navbar {
        background-color: #1c1c1c !important;
        padding: 0.6rem 1.2rem;
    }

    .navbar-brand img {
        border-radius: 6px;
    }

    .brand-text {
        font-weight: 700;
        font-size: 1.2rem;
        color: #28a745; /* green */
        letter-spacing: 1px;
    }

    .search-bar input {
        border-radius: 30px;
        padding-left: 15px;
        min-width: 450px;
        max-width: 650px;
    }

    .search-bar button {
        border-radius: 30px;
        padding: 6px 15px;
    }

    .nav-btn {
        font-weight: 500;
        color: #fcfcfcff !important;

    }

    .nav-btn:hover {
        color: #28a745 !important;
        background-color: #2b2b2b;
    }

    .dropdown-menu {
        border-radius: 10px;
        padding: 10px 0;
    }

    .dropdown-item:hover {
        background-color: #28a745;
        color: #28a745 !important;
    }

    .cart-icon i {
        transition: transform 0.2s;
    }

    .cart-icon:hover i {
        transform: scale(1.1);
    }

    .badge {
        font-size: 0.75rem;
        font-weight: bold;
        color: #fff !important;        /* ensure number is visible */
        background-color: #28a745 !important;
        min-width: 18px;
        min-height: 18px;
        line-height: 18px;
        text-align: center;
        padding: 0 6px;
    }
</style>