<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
};

if(isset($_POST['update_payment'])){

    $order_id = $_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $update_status = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
    $update_status->execute([$payment_status, $order_id]);
    $message[] = 'payment status updated!';

}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
    $delete_order->execute([$delete_id]);
    header('location:placed_orders.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placed Orders</title>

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

        .placed-orders {
            padding: 50px 20px;
        }

        .placed-orders .heading {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: #1a237e; /* Darker blue for a more serious tone */
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: center;
        }

        .placed-orders .box-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .placed-orders .box {
            background: #ffffff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); /* Softer shadow */
            text-align: left;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .placed-orders .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12); /* Slightly stronger shadow on hover */
        }

        .placed-orders .box p {
            font-size: 1rem;
            line-height: 1.6;
            color: #555;
            margin: 0;
            padding: 5px 0;
        }

        .placed-orders .box p span {
            font-weight: 600;
            color: #1a237e;
            word-wrap: break-word;
        }
        
        .placed-orders .box form {
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .placed-orders .box .drop-down {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #f9f9f9;
            margin-bottom: 15px;
        }

        .placed-orders .box .flex-btn {
            display: flex;
            gap: 10px;
            justify-content: flex-start;
        }

        .placed-orders .box .btn,
        .placed-orders .box .delete-btn {
            padding: 12px 20px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s ease, transform 0.2s ease;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .placed-orders .box .btn {
            background: #27ae60; /* Adjusted green */
        }

        .placed-orders .box .btn:hover {
            background-color: #2ecc71;
            transform: translateY(-2px);
        }

        .placed-orders .box .delete-btn {
            background: #e74c3c; /* Adjusted red */
        }

        .placed-orders .box .delete-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        /* Status badges for clarity */
        .placed-orders .box .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 15px;
        }

        .placed-orders .box .status.pending {
            background-color: #f39c12; /* Orange for pending */
        }

        .placed-orders .box .status.completed {
            background-color: #27ae60; /* Green for completed */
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

<!-- placed orders section starts  -->

<section class="placed-orders">

    <h1 class="heading">placed orders</h1>

    <div class="box-container">

    <?php
      $select_orders = $conn->prepare("SELECT * FROM `orders`");
      $select_orders->execute();
      if($select_orders->rowCount() > 0){
          while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
    ?>
    <div class="box">
      <p> user id : <span><?= $fetch_orders['user_id']; ?></span> </p>
      <p> placed on : <span><?= $fetch_orders['placed_on']; ?></span> </p>
      <p> name : <span><?= $fetch_orders['name']; ?></span> </p>
      <p> email : <span><?= $fetch_orders['email']; ?></span> </p>
      <p> number : <span><?= $fetch_orders['number']; ?></span> </p>
      <p> address : <span><?= $fetch_orders['address']; ?></span> </p>
      <p> total products : <span><?= $fetch_orders['total_products']; ?></span> </p>
      <p> total price : <span>Rs.<?= $fetch_orders['total_price']; ?>/-</span> </p>
      <p> payment method : <span><?= $fetch_orders['method']; ?></span> </p>
      <form action="" method="POST">
          <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
          <select name="payment_status" class="drop-down">
              <option value="" selected disabled><?= $fetch_orders['payment_status']; ?></option>
              <option value="pending">pending</option>
              <option value="completed">completed</option>
          </select>
          <div class="flex-btn">
              <input type="submit" value="update" class="btn" name="update_payment">
              <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('delete this order?');">delete</a>
          </div>
      </form>
    </div>
    <?php
        }
      }else{
        echo '<p class="empty">no orders placed yet!</p>';
      }
    ?>

    </div>

</section>

<!-- placed orders section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
