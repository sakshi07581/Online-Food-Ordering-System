<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
};

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
   $select_admin->execute([$name]);
   
   if($select_admin->rowCount() > 0){
      $message[] = 'username already exists!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm passowrd not matched!';
      }else{
         $insert_admin = $conn->prepare("INSERT INTO `admin`(name, password) VALUES(?,?)");
         $insert_admin->execute([$name, $cpass]);
         $message[] = 'new admin registered!';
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
   <title>register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/admin_style.css">

   <style>
      body {
         background-color: #f4f6f9;
         font-family: 'Inter', sans-serif;
         color: #333;
         margin: 0;
         padding: 0;
      }

      .form-container {
         display: flex;
         justify-content: center;
         align-items: center;
         min-height: 100vh;
         padding: 20px;
         background-color: #f4f6f9;
      }

      .form-container form {
         width: 100%;
         max-width: 450px;
         padding: 40px;
         background: #ffffff;
         border-radius: 15px;
         box-shadow: 0 15px 45px rgba(0, 0, 0, 0.15);
         text-align: center;
      }

      .form-container form h3 {
         font-size: 2.5rem;
         font-weight: 700;
         margin-bottom: 25px;
         color: #ff9800; /* Yellow-orange color */
         letter-spacing: 1px;
         text-transform: uppercase;
      }

      .form-container form .box {
         width: 100%;
         padding: 18px;
         margin-bottom: 20px;
         background: #f0f4f8;
         border: 1px solid #e0e0e0;
         border-radius: 8px;
         font-size: 1.2rem;
         color: #333;
         transition: border-color 0.3s ease;
      }

      .form-container form .box:focus {
         border-color: #ff9800; /* Yellow-orange border */
         outline: none;
      }

      .form-container form .btn {
         width: 100%;
         padding: 18px;
         font-size: 1.3rem;
         font-weight: 600;
         border-radius: 8px;
         text-transform: uppercase;
         background: #ff9800; /* Yellow-orange button */
         color: #fff;
         border: none;
         cursor: pointer;
         transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
      }

      .form-container form .btn:hover {
         background-color: #fb8c00; /* Slightly darker orange for hover */
         transform: translateY(-2px);
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      }

      .message-box {
         padding: 15px;
         margin-bottom: 20px;
         border-radius: 8px;
         text-align: left;
         font-size: 1.2rem;
      }

      .message-box.error {
         background-color: #f8d7da;
         color: #721c24;
         border: 1px solid #f5c6cb;
      }

      .message-box.success {
         background-color: #fff3e0; /* Lighter orange-yellow for success message */
         color: #e65100; /* Dark orange for success text */
         border: 1px solid #ffcc80; /* Orange border for success */
      }
   </style>

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- register admin section starts  -->

<section class="form-container">
   <form action="" method="POST">
      <h3>Register New Admin</h3>
      <?php
         if(isset($message)){
            foreach($message as $msg){
               $type = (strpos($msg, 'exists') !== false || strpos($msg, 'not matched') !== false) ? 'error' : 'success';
               echo '<div class="message-box ' . $type . '">' . $msg . '</div>';
            }
         }
      ?>
      <input type="text" name="name" maxlength="20" required placeholder="Enter your username" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="pass" maxlength="20" required placeholder="Enter your password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="cpass" maxlength="20" required placeholder="Confirm your password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="submit" value="Register Now" name="submit" class="btn">
   </form>

</section>

<!-- register admin section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
