<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_message = $conn->prepare("DELETE FROM `messages` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:messages.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>messages</title>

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

      .messages {
         padding: 50px 20px;
      }

      .messages .heading {
         font-size: 3rem;
         font-weight: 700;
         margin-bottom: 40px;
         color: #d4ac0d;
         letter-spacing: 2px;
         text-transform: uppercase;
         text-align: center;
      }

      .messages .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
         gap: 30px;
         max-width: 1200px;
         margin: 0 auto;
      }

      .messages .box {
         background: #ffffff;
         border-radius: 15px;
         padding: 30px;
         box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
         text-align: left;
         transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .messages .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
      }

      .messages .box p {
         font-size: 1.4rem;
         line-height: 1.8;
         color: #666;
         margin: 0;
         padding: 10px 0;
         border-bottom: 1px solid #f0e6c5;
      }

      .messages .box p:last-child {
         border-bottom: none;
      }

      .messages .box p span {
         font-weight: 600;
         color: #4a4a4a;
      }

      .messages .box .delete-btn {
         display: inline-block;
         margin-top: 25px;
         padding: 12px 24px;
         font-size: 1.2rem;
         font-weight: 600;
         border-radius: 8px;
         text-decoration: none;
         text-align: center;
         background: #e74c3c;
         color: #fff;
         border: none;
         cursor: pointer;
         transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
      }

      .messages .box .delete-btn:hover {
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

<!-- messages section starts  -->

<section class="messages">

   <h1 class="heading">messages</h1>

   <div class="box-container">

   <?php
      $select_messages = $conn->prepare("SELECT * FROM `messages`");
      $select_messages->execute();
      if($select_messages->rowCount() > 0){
          while($fetch_messages = $select_messages->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p> name : <span><?= $fetch_messages['name']; ?></span> </p>
      <p> number : <span><?= $fetch_messages['number']; ?></span> </p>
      <p> email : <span><?= $fetch_messages['email']; ?></span> </p>
      <p> message : <span><?= $fetch_messages['message']; ?></span> </p>
      <a href="messages.php?delete=<?= $fetch_messages['id']; ?>" class="delete-btn" onclick="return confirm('delete this message?');">delete</a>
   </div>
   <?php
          }
      }else{
         echo '<p class="empty">you have no messages</p>';
      }
   ?>

   </div>

</section>

<!-- messages section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
