<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
};

if(isset($_POST['update'])){

    $pid = $_POST['pid'];
    $pid = filter_var($pid, FILTER_SANITIZE_STRING);
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $price = $_POST['price'];
    $price = filter_var($price, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $description = $_POST['description'];
    $description = filter_var($description, FILTER_SANITIZE_STRING);

    $update_product = $conn->prepare("UPDATE `products` SET name = ?, category = ?, price = ?, description = ? WHERE id = ?");
    $update_product->execute([$name, $category, $price, $description, $pid]);

    $message[] = 'product updated!';

    $old_image = $_POST['old_image'];
    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/'.$image;

    if(!empty($image)){
        if($image_size > 2000000){
            $message[] = 'images size is too large!';
        }else{
            $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
            $update_image->execute([$image, $pid]);
            move_uploaded_file($image_tmp_name, $image_folder);
            unlink('../uploaded_img/'.$old_image);
            $message[] = 'image updated!';
        }
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../css/admin_style.css">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .update-product {
            padding: 50px 0;
        }

        .update-product .heading {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #1a237e;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .update-product form {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .update-product form img {
            width: 100%;
            height: auto; /* Adjust image height automatically */
            object-fit: contain; /* Ensures the whole image is visible within the frame */
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .update-product form span {
            display: block;
            text-align: left;
            font-size: 1.1rem;
            font-weight: 600;
            color: #4a4a4a;
            margin-bottom: 8px;
            margin-top: 15px;
        }

        .update-product form .box {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1.2rem;
            color: #555;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }
        
        .update-product form .box:focus {
            outline: none;
            border-color: #1a237e;
            box-shadow: 0 0 8px rgba(26, 35, 126, 0.2);
        }

        .update-product form textarea.box {
            height: 120px;
            resize: vertical;
        }
        
        .update-product .flex-btn {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }

        .update-product .flex-btn .btn,
        .update-product .flex-btn .option-btn {
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.3s ease;
            color: #fff;
        }

        .update-product .flex-btn .btn {
            background: #2ecc71; /* Green for update */
        }
        
        .update-product .flex-btn .btn:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }
        
        .update-product .flex-btn .option-btn {
            background: #e74c3c; /* Red for go back */
        }

        .update-product .flex-btn .option-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- update product section starts -->
<section class="update-product">
    <h1 class="heading">Update Product</h1>
    <?php
        $update_id = $_GET['update'];
        $show_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
        $show_products->execute([$update_id]);
        if($show_products->rowCount() > 0){
            while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){
    ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
        <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
        <img src="../uploaded_img/<?= $fetch_products['image']; ?>" alt="">
        <span>Update Name</span>
        <input type="text" required placeholder="Enter product name" name="name" maxlength="100" class="box" value="<?= $fetch_products['name']; ?>">
        <span>Update Price</span>
        <input type="number" min="0" max="9999999999" required placeholder="Enter product price" name="price" onkeypress="if(this.value.length == 10) return false;" class="box" value="<?= $fetch_products['price']; ?>">
        <span>Update Category</span>
        <select name="category" class="box" required>
            <option selected value="<?= $fetch_products['category']; ?>"><?= $fetch_products['category']; ?></option>
            <option value="main dish">Main Dish</option>
            <option value="fast food">Fast Food</option>
            <option value="drinks">Drinks</option>
            <option value="desserts">Desserts</option>
        </select>
        <span>Update Description</span>
        <textarea name="description" required placeholder="Enter product description" class="box" cols="30" rows="10"><?php echo isset($fetch_products['description']) ? $fetch_products['description'] : ''; ?></textarea>
        <span>Update Image</span>
        <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp">
        <div class="flex-btn">
            <input type="submit" value="Update" class="btn" name="update">
            <a href="products.php" class="option-btn">Go Back</a>
        </div>
    </form>
    <?php
            }
        }else{
            echo '<p class="empty">No product found to update!</p>';
        }
    ?>
</section>

<!-- update product section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
