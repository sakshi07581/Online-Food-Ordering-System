<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    $delete_users = $conn->prepare("DELETE FROM `users` WHERE id = ?");
    $delete_users->execute([$delete_id]);
    $delete_order = $conn->prepare("DELETE FROM `orders` WHERE user_id = ?");
    $delete_order->execute([$delete_id]);
    $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
    $delete_cart->execute([$delete_id]);
    header('location:users_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Accounts</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../css/admin_style.css">

    <style>
        body {
            background-color: #fcf8e8;
            font-family: 'Inter', sans-serif;
            color: #4a4a4a;
            margin: 0;
            padding: 0;
        }

        .accounts {
            padding: 50px 20px;
        }

        .accounts .heading {
            font-size: 3rem; /* Increased font size */
            font-weight: 700;
            margin-bottom: 40px;
            color: #d4ac0d; /* Yellow color */
            letter-spacing: 2px;
            text-transform: uppercase;
            text-align: center;
        }

        .accounts .table-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .accounts .user-table {
            width: 100%;
            border-collapse: collapse;
        }

        .accounts .user-table th,
        .accounts .user-table td {
            padding: 25px 20px; /* Increased padding */
            border-bottom: 1px solid #f0e6c5;
            text-align: left;
            font-size: 1.5rem; /* Increased font size */
        }
        
        .accounts .user-table th {
            background-color: #d4ac0d; /* Yellow color */
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }

        .accounts .user-table tbody tr:nth-child(even) {
            background-color: #fffaf0;
        }

        .accounts .user-table tbody tr:hover {
            background-color: #f7e6a7;
            cursor: pointer;
        }
        
        .accounts .user-table td span {
            font-weight: 500;
            color: #4a4a4a;
        }

        .accounts .user-table .delete-btn {
            display: inline-block;
            padding: 12px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            background: #e74c3c;
            color: #fff;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .accounts .user-table .delete-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .empty {
            text-align: center;
            font-size: 2rem;
            color: #999;
            margin-top: 50px;
        }
    </style>

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- user accounts section starts  -->

<section class="accounts">

    <h1 class="heading">users account</h1>

    <div class="table-container">
        <?php
          $select_account = $conn->prepare("SELECT * FROM `users`");
          $select_account->execute();
          if($select_account->rowCount() > 0){
        ?>
        <table class="user-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
              while($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)){
            ?>
                <tr>
                    <td><?= $fetch_accounts['id']; ?></td>
                    <td><?= $fetch_accounts['name']; ?></td>
                    <td>
                        <a href="users_accounts.php?delete=<?= $fetch_accounts['id']; ?>" class="delete-btn" onclick="return confirm('Delete this account?');">Delete</a>
                    </td>
                </tr>
            <?php
                }
            ?>
            </tbody>
        </table>
        <?php
          }else{
            echo '<p class="empty">No accounts available</p>';
          }
        ?>
    </div>

</section>

<!-- user accounts section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
