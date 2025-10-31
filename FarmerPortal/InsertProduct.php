<?php
include("../Includes/db.php");
session_start();
$sessphonenumber = $_SESSION['phonenumber'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer - Insert Product</title>

    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/c587fc1763.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: #d7dce1ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
        }

        .card-header {
            background: #63c580ff;
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            border-radius: 12px 12px 0 0;
        }

        label {
            font-weight: 600;
            color: #333;
        }

        .form-control, select, textarea {
            border-radius: 8px;
        }

        .btn-primary {
            border-radius: 8px;
            padding: 10px 25px;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #537ac4ff;
        }

        .form-section {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <main class="my-form">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-7">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-leaf"></i> Insert Your New Product
                        </div>
                        <div class="card-body">

                            <form name="my-form" action="InsertProduct.php" method="post" enctype="multipart/form-data">

                                <!-- Product Title -->
                                <div class="form-group form-section">
                                    <label>Product Title</label>
                                    <input type="text" class="form-control" name="product_title" placeholder="Enter product title" required>
                                </div>

                                <!-- Stock -->
                                <div class="form-group form-section">
                                    <label>Product Stock (kg)</label>
                                    <input type="number" class="form-control" name="product_stock" placeholder="Enter product stock" required>
                                </div>

                                <!-- Category -->
                                <div class="form-group form-section">
                                    <label>Product Category</label>
                                    <select name="product_cat" class="form-control" required>
                                        <option value="">Select a Category</option>
                                        <?php
                                        $get_cats = "select * from categories";
                                        $run_cats = mysqli_query($con, $get_cats);
                                        while ($row_cats = mysqli_fetch_array($run_cats)) {
                                            $cat_id = $row_cats['cat_id'];
                                            $cat_title = $row_cats['cat_title'];
                                            echo "<option value='$cat_id'>$cat_title</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- Product Type -->
                                <div class="form-group form-section">
                                    <label>Product Type</label>
                                    <input type="text" class="form-control" name="product_type" placeholder="e.g. Potato" required>
                                </div>

                                <!-- Expiry -->
                                <div class="form-group form-section">
                                    <label>Product Expiry</label>
                                    <input type="date" class="form-control" name="product_expiry" required min="<?php echo date('Y-m-d'); ?>">
                                </div>

                                <!-- Image -->
                                <div class="form-group form-section">
                                    <label>Product Image</label>
                                    <input type="file" class="form-control-file" name="product_image">
                                </div>

                                <!-- Price -->
                                <div class="form-group form-section">
                                    <label>Product MRP (per kg)</label>
                                    <input type="number" step="0.01" class="form-control" name="product_price" placeholder="Enter price" required>
                                </div>

                                <!-- Description -->
                                <div class="form-group form-section">
                                    <label>Product Description</label>
                                    <textarea name="product_desc" class="form-control" rows="3" placeholder="Enter product description" required></textarea>
                                </div>

                                <!-- Keywords -->
                                <div class="form-group form-section">
                                    <label>Product Keywords</label>
                                    <input type="text" class="form-control" name="product_keywords" placeholder="e.g. best potatoes" required>
                                </div>

                                <!-- Delivery -->
                                <div class="form-group form-section">
                                    <label>Delivery Available?</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="product_delivery" value="yes" required>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="product_delivery" value="no">
                                        <label class="form-check-label">No</label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary" name="insert_pro">Insert Product</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

<?php
if (isset($_POST['insert_pro'])) {
    $product_title = $_POST['product_title'];
    $product_cat = $_POST['product_cat'];
    $product_type = $_POST['product_type'];
    $product_stock = $_POST['product_stock'];
    $product_price = $_POST['product_price'];
    $product_expiry = $_POST['product_expiry'];
    $product_desc = $_POST['product_desc'];
    $product_keywords = $_POST['product_keywords'];
    $product_delivery = $_POST['product_delivery'];

    // Extra security: Prevent past dates from being submitted
    if ($product_expiry < date('Y-m-d')) {
        echo "<script>alert('Expiry date cannot be in the past!'); window.history.back();</script>";
        exit();
    }

    $product_image = $_FILES['product_image']['name'];
    $product_image_tmp = $_FILES['product_image']['tmp_name'];

    if (isset($_SESSION['phonenumber'])) {
        move_uploaded_file($product_image_tmp, "../Admin/product_images/$product_image");

        $getting_id = "select * from farmerregistration where farmer_phone = $sessphonenumber";
        $run = mysqli_query($con, $getting_id);
        $row = mysqli_fetch_array($run);
        $id = $row['farmer_id'];

        $insert_product = "INSERT INTO products 
            (farmer_fk, product_title, product_cat, product_type, product_expiry, product_image, product_stock, product_price, product_desc, product_keywords, product_delivery) 
            VALUES 
            ('$id', '$product_title', '$product_cat', '$product_type', '$product_expiry', '$product_image', '$product_stock', '$product_price', '$product_desc', '$product_keywords', '$product_delivery')";

        $insert_query = mysqli_query($con, $insert_product);

        if ($insert_query) {
            echo "<script>alert('Product has been added successfully');</script>";
            echo "<script>window.open('farmerHomepage.php','_self');</script>";
        } else {
            echo "<script>alert('Error uploading data. Please check your connection.');</script>";
        }
    }
}
?>
