<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- Custom CSS File -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #ff5722;
            --secondary-color: #ff9800;
            --text-color: #333;
            --light-bg: #f5f5f5;
            --white: #fff;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
            border: none;
            text-decoration: none;
        }

        html {
            font-size: 62.5%;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        .heading,
        .title {
            text-align: center;
            font-size: 3.5rem;
            color: var(--text-color);
            margin-bottom: 2rem;
            text-transform: capitalize;
        }

        .btn {
            display: inline-block;
            padding: 1rem 3rem;
            font-size: 1.7rem;
            color: var(--white);
            background-color: var(--primary-color);
            border-radius: 5rem;
            text-transform: capitalize;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .empty {
            padding: 2rem;
            text-align: center;
            background-color: var(--white);
            border-radius: 1rem;
            font-size: 2rem;
            color: var(--secondary-color);
            box-shadow: var(--box-shadow);
        }

        /* Hero Section Styling */
        .hero {
            padding-top: 10rem;
            padding-bottom: 5rem;
        }

        .hero .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            min-height: 70vh;
            background: linear-gradient(to right, var(--white) 50%, var(--light-bg) 50%);
            border-radius: 2rem;
            overflow: hidden;
            padding: 2rem;
            box-shadow: var(--box-shadow);
        }

        .hero .swiper-slide .content {
            flex: 1 1 40rem;
            text-align: center;
            animation: fadeIn 0.8s ease-out;
        }

        .hero .swiper-slide .content span {
            font-size: 2rem;
            color: var(--primary-color);
            text-transform: uppercase;
        }

        .hero .swiper-slide .content h3 {
            font-size: 5rem;
            color: var(--text-color);
            margin: 1rem 0;
            text-transform: capitalize;
        }

        .hero .swiper-slide .image {
            flex: 1 1 40rem;
            text-align: center;
        }

        .hero .swiper-slide .image img {
            width: 80%;
            object-fit: contain;
            animation: zoomIn 1.2s ease-out;
        }

        .hero .swiper-pagination-bullet {
            background: var(--primary-color);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes zoomIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Category Section Styling */
        .category {
            padding: 5rem 0;
        }

        .category .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr));
            gap: 2rem;
            padding: 0 2rem;
        }

        .category .box-container .box {
            background-color: var(--white);
            border-radius: 1.5rem;
            text-align: center;
            padding: 3rem 2rem;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .category .box-container .box:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .category .box-container .box img {
            height: 8rem;
            width: auto;
            object-fit: contain;
            margin-bottom: 1.5rem;
        }

        .category .box-container .box h3 {
            font-size: 2rem;
            color: var(--text-color);
            text-transform: capitalize;
        }

        /* Products Section Styling */
        .products {
            padding-bottom: 5rem;
        }

        .products .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
            gap: 2.5rem;
            padding: 0 2rem;
        }

        .products .box-container .box {
            background-color: var(--white);
            border-radius: 1.5rem;
            padding: 2rem;
            text-align: center;
            position: relative;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease;
        }

        .products .box-container .box:hover {
            transform: translateY(-5px);
        }

        .products .box-container .box .fas {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-size: 2rem;
            height: 4rem;
            width: 4rem;
            line-height: 4rem;
            text-align: center;
            border-radius: 50%;
            color: var(--text-color);
            background-color: var(--light-bg);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .products .box-container .box .fas:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .products .box-container .box img {
            height: 20rem;
            width: 100%;
            object-fit: contain;
            margin-bottom: 1.5rem;
        }

        .products .box-container .box .cat {
            display: inline-block;
            font-size: 1.4rem;
            color: var(--white);
            background-color: var(--secondary-color);
            padding: 0.5rem 1.5rem;
            border-radius: 5rem;
            margin-bottom: 1rem;
        }

        .products .box-container .box .name {
            font-size: 2rem;
            color: var(--text-color);
            margin-bottom: 1rem;
            text-transform: capitalize;
            font-weight: 600;
        }

        .products .box-container .box .flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .products .box-container .box .price {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        .products .box-container .box .price span {
            font-size: 1.5rem;
            color: var(--text-color);
        }

        .products .box-container .box .qty {
            width: 7rem;
            padding: 0.8rem;
            font-size: 1.6rem;
            text-align: center;
            border-radius: 0.8rem;
            border: 1px solid #ccc;
        }
        
        .products .more-btn {
            text-align: center;
            margin-top: 4rem;
        }
    </style>

</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- hero section starts  -->
<section class="hero">
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide slide">
                <div class="content">
                    <span>Order Online</span>
                    <h3>Thin Crust Pizza</h3>
                    <a href="menu.php" class="btn">See Menus</a>
                </div>
                <div class="image">
                    <img src="images/pizza.png" alt="Thin Crust Pizza">
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="content">
                    <span>Order Online</span>
                    <h3>Cheesy Hamburger</h3>
                    <a href="menu.php" class="btn">See Menus</a>
                </div>
                <div class="image">
                    <img src="images/home-img-2.png" alt="Cheesy Hamburger">
                </div>
            </div>

            <div class="swiper-slide slide">
                <div class="content">
                    <span>Order Online</span>
                    <h3>Roasted Chicken</h3>
                    <a href="menu.php" class="btn">See Menus</a>
                </div>
                <div class="image">
                    <img src="images/home-img-3.png" alt="Roasted Chicken">
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
<!-- hero section ends -->

<!-- category section starts -->
<section class="category">
    <h1 class="title">Food Category</h1>
    <div class="box-container">
        <a href="category.php?category=fast food" class="box">
            <img src="images/cat-1.png" alt="Fast Food">
            <h3>Fast Food</h3>
        </a>
        <a href="category.php?category=main dish" class="box">
            <img src="images/cat-2.png" alt="Main Dish">
            <h3>Main Dishes</h3>
        </a>
        <a href="category.php?category=drinks" class="box">
            <img src="images/cat-3.png" alt="Drinks">
            <h3>Drinks</h3>
        </a>
        <a href="category.php?category=desserts" class="box">
            <img src="images/cat-4.png" alt="Desserts">
            <h3>Desserts</h3>
        </a>
    </div>
</section>
<!-- category section ends -->

<!-- latest dishes section starts -->
<section class="products">
    <h1 class="title">Latest Dishes</h1>
    <div class="box-container">
        <?php
            $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
            $select_products->execute();
            if($select_products->rowCount() > 0){
                while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
        ?>
        <form action="" method="post" class="box">
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
            
            <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
            <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
            <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
            <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
            <div class="name"><?= $fetch_products['name']; ?></div>
            <div class="flex">
                <div class="price"><span>Rs.</span><?= $fetch_products['price']; ?></div>
                <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
            </div>
        </form>
        <?php
                }
            }else{
                echo '<p class="empty">No products added yet!</p>';
            }
        ?>
    </div>
    <div class="more-btn">
        <a href="menu.php" class="btn">View All</a>
    </div>
</section>
<!-- latest dishes section ends -->

<?php include 'components/footer.php'; ?>

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

<script>
    var swiper = new Swiper(".hero-slider", {
        loop:true,
        grabCursor: true,
        effect: "flip",
        pagination: {
            el: ".swiper-pagination",
            clickable:true,
        },
    });
</script>

</body>
</html>
