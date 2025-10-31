<?php
include("../Functions/functions.php");

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']); // ensure id is integer
    
    // fetch current qty from cart
    $sel_price = "SELECT * FROM cart WHERE product_id = '$product_id'";
    $run_price = mysqli_query($con, $sel_price);
    
    while ($p_price = mysqli_fetch_array($run_price)) {
        $qty = intval($p_price['qty']); // force integer
    }

    // fetch product price
    $pro_price = "SELECT * FROM products WHERE product_id='$product_id'";
    $run_pro_price = mysqli_query($con, $pro_price);
    
    while ($pp_price = mysqli_fetch_array($run_pro_price)) {
        $price = floatval($pp_price['product_price']); // force number
    }

    if ($qty > 0) {
        $qty = intval($qty) + 1; // ensure integer increment
        $subtotal = $price * $qty;

        $update_cart = "UPDATE cart 
                        SET qty = '$qty', subtotal = '$subtotal' 
                        WHERE product_id = '$product_id'";
        mysqli_query($con, $update_cart);
    }

    echo "<script>window.open('CartPage.php','_self')</script>";
}
?>