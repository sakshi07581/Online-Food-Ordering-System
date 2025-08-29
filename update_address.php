<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
   exit();
}

if(isset($_POST['submit'])){

   // Only keep town, city, state, and country
   $town = trim($_POST['town']);
   $city = trim($_POST['city']);
   $state = trim($_POST['state']);
   $country = trim($_POST['country']);

   // Combine into one address string
   $address = $town . ', ' . $city . ', ' . $state . ', ' . $country;
   $address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

   if(!empty($user_id)){
      $update_address = $conn->prepare("UPDATE `users` SET address = ? WHERE id = ?");
      $update_address->execute([$address, $user_id]);
      $message[] = 'Address saved!';
   } else {
      $message[] = 'User not found!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Address</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php' ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Your Address</h3>
      <input type="text" class="box" placeholder="Town name" required maxlength="50" name="town">
      <input type="text" class="box" placeholder="City name" required maxlength="50" name="city">
      <input type="text" class="box" placeholder="State name" required maxlength="50" name="state">
      <input type="text" class="box" placeholder="Country name" required maxlength="50" name="country">
      <input type="submit" value="Save Address" name="submit" class="btn">
   </form>

</section>

<?php include 'components/footer.php' ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
