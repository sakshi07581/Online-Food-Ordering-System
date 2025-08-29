<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
};

if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $price = $_POST['price'];
    $price = filter_var($price, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $description = $_POST['description'];
    $description = filter_var($description, FILTER_SANITIZE_STRING);

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/'.$image;

    $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
    $select_products->execute([$name]);

    if($select_products->rowCount() > 0){
        $message[] = 'product name already exists!';
    }else{
        if($image_size > 2000000){
            $message[] = 'image size is too large';
        }else{
            move_uploaded_file($image_tmp_name, $image_folder);

            $insert_product = $conn->prepare("INSERT INTO `products`(name, category, price, description, image) VALUES(?,?,?,?,?)");
            $insert_product->execute([$name, $category, $price, $description, $image]);

            $message[] = 'new product added!';
        }

    }

}

if(isset($_GET['delete'])){

    $delete_id = $_GET['delete'];
    $delete_product_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
    $delete_product_image->execute([$delete_id]);
    $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
    unlink('../uploaded_img/'.$fetch_delete_image['image']);
    $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
    $delete_product->execute([$delete_id]);
    $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
    $delete_cart->execute([$delete_id]);
    header('location:products.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- custom css file link -->
    <link rel="stylesheet" href="../css/admin_style.css">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .add-products form {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
        }

        .add-products h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #1a237e;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .add-products .box {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            color: #555;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        .add-products .box:focus {
            outline: none;
            border-color: #1a237e;
            box-shadow: 0 0 8px rgba(26, 35, 126, 0.2);
        }

        .add-products .btn {
            background: #2ecc71; /* Green color for add button */
            color: #fff;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .add-products .btn:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        .show-products {
            padding: 50px 0;
        }

        .show-products .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .show-products .box {
            background: #ffffff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease; /* Added box-shadow transition */
        }

        .show-products .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15); /* Slightly stronger shadow on hover */
        }

        .show-products .box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .show-products .box .flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .show-products .box .price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #27ae60; /* Changed color to a more positive green */
        }

        .show-products .box .category {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 600;
            background: #ffffff; /* Changed background color to white */
            color: #333; /* Changed text color to a dark color for readability */
            border: 1px solid #000; /* Added a black outline */
        }

        .show-products .box .name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .show-products .box .product-description {
            font-size: 1rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 20px;
            text-align: left;
        }

        .show-products .flex-btn {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .show-products .flex-btn .option-btn,
        .show-products .flex-btn .delete-btn {
            padding: 12px 20px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s ease;
            color: #fff;
        }

        .show-products .flex-btn .option-btn {
            background: #f39c12; /* Orange color for update */
        }

.show-products .flex-btn .option-btn:hover {
            background: #e67e22;
        }

        .show-products .flex-btn .delete-btn {
            background: #e74c3c; /* Red color for delete */
        }

        .show-products .flex-btn .delete-btn:hover {
            background: #c0392b;
        }

        .empty {
            text-align: center;
            font-size: 1.5rem;
            color: #999;
            margin-top: 50px;
        }
    </style>

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- add products section starts -->
<section class="add-products">
    <form action="" method="POST" enctype="multipart/form-data">
        <h3>Add Product</h3>
        <input type="text" required placeholder="Enter product name" name="name" maxlength="100" class="box">
        <input type="number" min="0" max="9999999999" required placeholder="Enter product price" name="price" onkeypress="if(this.value.length == 10) return false;" class="box">
        <select name="category" class="box" required>
            <option value="" disabled selected>Select category --</option>
            <option value="main dish">Main Dish</option>
            <option value="fast food">Fast Food</option>
            <option value="drinks">Drinks</option>
            <option value="desserts">Desserts</option>
        </select>
        <textarea name="description" required placeholder="Enter product description" class="box" cols="30" rows="10"></textarea>
        <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" required>
        <input type="submit" value="Add Product" name="add_product" class="btn">
    </form>
</section>
<!-- add products section ends -->

<!-- show products section starts -->
<section class="show-products">
    <div class="box-container">
    <?php
        $show_products = $conn->prepare("SELECT * FROM `products`");
        $show_products->execute();
        if($show_products->rowCount() > 0){
            while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){
    ?>
    <div class="box">
        <img src="../uploaded_img/<?= $fetch_products['image']; ?>" alt="">
        <div class="flex">
            <div class="price"><span>Rs.</span><?= $fetch_products['price']; ?><span>/-</span></div>
            <!-- Dynamic class based on category -->
            <div class="category <?= strtolower(str_replace(' ', '-', $fetch_products['category'])); ?>"><?= $fetch_products['category']; ?></div>
        </div>
        <div class="name"><?= $fetch_products['name']; ?></div>
        <?php if (isset($fetch_products['description'])): ?>
            <p class="product-description"><?= $fetch_products['description']; ?></p>
        <?php endif; ?>
        <div class="flex-btn">
            <a href="update_product.php?update=<?= $fetch_products['id']; ?>" class="option-btn">Update</a>
            <a href="products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">Delete</a>
        </div>
    </div>
    <?php
            }
        }else{
            echo '<p class="empty">No products added yet!</p>';
        }
    ?>
    </div>
</section>
<!-- show products section ends -->

<!-- custom js file link -->
<script src="../js/admin_script.js"></script>

</body>
</html>
