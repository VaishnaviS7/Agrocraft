<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* Make navbar items display inline-flex and add spacing */
.navbar-nav.mx-auto,
.navbar-nav.ml-auto {
    display: flex !important;        /* Ensure flex layout */
    align-items: center;
}

/* Gap between each navbar item */
.navbar-nav.mx-auto > .nav-item,
.navbar-nav.ml-auto > .nav-item {
    margin-left: 20px;  /* Half of 20px total gap */
    margin-right: 20px; /* Half of 20px total gap */
}
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="farmerHomepage.php">
        <img src="agro.png" alt="Logo" style="height:40px;">
        
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Items -->
    <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Center Menu -->
        <ul class="navbar-nav mx-auto">
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center" href="farmerHomepage.php">
                    <i class="fa fa-home mr-1"></i> Home
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center" href="MyProducts.php">
                    <i class="fa fa-leaf mr-1"></i> My Products
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center" href="Transactions.php">
                    <i class="fa fa-exchange mr-1"></i> My Transactions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-light d-flex align-items-center" href="CallCenter.php">
                    <i class="fa fa-phone mr-1"></i> Call Center/SMS
                </a>
            </li>
        </ul>

        <!-- Right Side (Profile / Login) -->
        <ul class="navbar-nav ml-auto d-flex align-items-center">
            <?php if (isset($_SESSION['phonenumber'])): ?>
                <li class="nav-item dropdown">
                   <a class="nav-link dropdown-toggle text-success font-weight-bold d-flex align-items-center" 
   href="#" id="userMenu" role="button"
   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <?php echo getFarmerUsername(); ?>
</a>


                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="FarmerProfile.php">Profile</a>
                        <a class="dropdown-item" href="Transactions.php">Orders</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="logout.php">Logout</a>
                    </div>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="../auth/FarmerLogin.php" class="btn btn-success ml-2">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>