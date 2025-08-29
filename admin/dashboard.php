<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
    exit;
}

// Fetch counts and sums
$select_pendings = $conn->prepare("SELECT SUM(total_price) AS total_pending FROM `orders` WHERE payment_status = ?");
$select_pendings->execute(['pending']);
$total_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)['total_pending'] ?? 0;

$select_completes = $conn->prepare("SELECT SUM(total_price) AS total_complete FROM `orders` WHERE payment_status = ?");
$select_completes->execute(['completed']);
$total_completes = $select_completes->fetch(PDO::FETCH_ASSOC)['total_complete'] ?? 0;

$select_orders = $conn->prepare("SELECT COUNT(*) AS total_orders FROM `orders`");
$select_orders->execute();
$numbers_of_orders = $select_orders->fetch(PDO::FETCH_ASSOC)['total_orders'] ?? 0;

$select_products = $conn->prepare("SELECT COUNT(*) AS total_products FROM `products`");
$select_products->execute();
$numbers_of_products = $select_products->fetch(PDO::FETCH_ASSOC)['total_products'] ?? 0;

$select_users = $conn->prepare("SELECT COUNT(*) AS total_users FROM `users`");
$select_users->execute();
$numbers_of_users = $select_users->fetch(PDO::FETCH_ASSOC)['total_users'] ?? 0;

$select_admins = $conn->prepare("SELECT COUNT(*) AS total_admins FROM `admin`");
$select_admins->execute();
$numbers_of_admins = $select_admins->fetch(PDO::FETCH_ASSOC)['total_admins'] ?? 0;

$select_messages = $conn->prepare("SELECT COUNT(*) AS total_messages FROM `messages`");
$select_messages->execute();
$numbers_of_messages = $select_messages->fetch(PDO::FETCH_ASSOC)['total_messages'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- custom css file link -->
   <link rel="stylesheet" href="../css/admin_style.css">

   <!-- Chart.js CDN link for the graph -->
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   <style>
      body {
         background-color: #f0f2f5;
         font-family: 'Inter', sans-serif;
         color: #333;
         margin: 0;
         padding: 0;
      }
      .dashboard {
         max-width: 1000px;
         margin: 50px auto;
         background: #fff;
         padding: 40px;
         border-radius: 20px;
         box-shadow: 0 15px 45px rgba(0, 0, 0, 0.15);
      }
      .heading {
         text-align: center;
         font-size: 2.8rem;
         font-weight: 700;
         margin-bottom: 30px;
         color: #1a237e;
         letter-spacing: 1.5px;
         text-transform: uppercase;
      }
      .chart-container {
         position: relative;
         height: 500px;
         width: 100%;
         display: flex;
         justify-content: center;
         align-items: center;
         margin-top: 30px;
         background-color: #f8f9fa;
         border-radius: 15px;
         box-shadow: inset 0 2px 8px rgba(0,0,0,0.05);
         padding: 20px;
      }
      @media (max-width: 768px) {
         .chart-container {
            height: 400px;
         }
      }
      .chart-legend {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 25px;
         margin-top: 40px;
         padding: 25px;
         border-radius: 15px;
         background-color: #fff;
         box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      }
      .legend-item {
         display: flex;
         align-items: center;
         font-size: 1.1rem;
         font-weight: 500;
         color: #444;
         transition: transform 0.2s ease-in-out;
         cursor: pointer; /* Add cursor pointer to indicate clickability */
      }
      .legend-item:hover {
         transform: translateY(-3px);
      }
      .legend-color-box {
         width: 20px;
         height: 20px;
         border-radius: 6px;
         margin-right: 15px;
         box-shadow: 0 2px 5px rgba(0,0,0,0.25);
      }
      .legend-value {
         font-weight: 700;
         color: #2c3e50;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php' ?>

<section class="dashboard">
   <h1 class="heading">Admin Dashboard</h1>

   <div class="chart-container">
      <canvas id="dashboardChart"></canvas>
   </div>

   <div class="chart-legend">
      <div class="legend-item" onclick="window.location.href='placed_orders.php'">
         <div class="legend-color-box" style="background-color: #f1c40f;"></div>
         <span class="legend-label">Pending Payments: <span id="pending-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='placed_orders.php'">
         <div class="legend-color-box" style="background-color: #2ecc71;"></div>
         <span class="legend-label">Completed Payments: <span id="completed-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='placed_orders.php'">
         <div class="legend-color-box" style="background-color: #3498db;"></div>
         <span class="legend-label">Total Orders: <span id="orders-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='products.php'">
         <div class="legend-color-box" style="background-color: #9b59b6;"></div>
         <span class="legend-label">Products Added: <span id="products-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='users_accounts.php'">
         <div class="legend-color-box" style="background-color: #e67e22;"></div>
         <span class="legend-label">User Accounts: <span id="users-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='admin_accounts.php'">
         <div class="legend-color-box" style="background-color: #e74c3c;"></div>
         <span class="legend-label">Admin Accounts: <span id="admins-value" class="legend-value"></span></span>
      </div>
      <div class="legend-item" onclick="window.location.href='messages.php'">
         <div class="legend-color-box" style="background-color: #95a5a6;"></div>
         <span class="legend-label">New Messages: <span id="messages-value" class="legend-value"></span></span>
      </div>
   </div>
</section>

<script src="../js/admin_script.js"></script>

<script>
   // The PHP variables are embedded directly into the JavaScript
   const totalPendings = <?= $total_pendings; ?>;
   const totalCompletes = <?= $total_completes; ?>;
   const numbersOfOrders = <?= $numbers_of_orders; ?>;
   const numbersOfProducts = <?= $numbers_of_products; ?>;
   const numbersOfUsers = <?= $numbers_of_users; ?>;
   const numbersOfAdmins = <?= $numbers_of_admins; ?>;
   const numbersOfMessages = <?= $numbers_of_messages; ?>;

   // Update the values in the custom legend
   document.getElementById('pending-value').textContent = 'Rs. ' + totalPendings;
   document.getElementById('completed-value').textContent = 'Rs. ' + totalCompletes;
   document.getElementById('orders-value').textContent = numbersOfOrders;
   document.getElementById('products-value').textContent = numbersOfProducts;
   document.getElementById('users-value').textContent = numbersOfUsers;
   document.getElementById('admins-value').textContent = numbersOfAdmins;
   document.getElementById('messages-value').textContent = numbersOfMessages;
   
   // Map to store URLs for each data point
   const pageUrls = [
      'placed_orders.php',   // Pending Payments
      'placed_orders.php',   // Completed Payments
      'placed_orders.php',   // Total Orders
      'products.php',        // Products Added
      'users_accounts.php',  // User Accounts
      'admin_accounts.php',  // Admin Accounts
      'messages.php'         // New Messages
   ];

   // Get the canvas context for Chart.js
   const ctx = document.getElementById('dashboardChart').getContext('2d');

   // Create the doughnut chart
   const dashboardChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
         labels: [
            'Pending Payments',
            'Completed Payments',
            'Total Orders',
            'Products Added',
            'User Accounts',
            'Admin Accounts',
            'New Messages'
         ],
         datasets: [{
            label: 'Dashboard Stats',
            data: [
               totalPendings,
               totalCompletes,
               numbersOfOrders,
               numbersOfProducts,
               numbersOfUsers,
               numbersOfAdmins,
               numbersOfMessages
            ],
            backgroundColor: [
               '#f1c40f', // Pending
               '#2ecc71', // Completed
               '#3498db', // Orders
               '#9b59b6', // Products
               '#e67e22', // Users
               '#e74c3c', // Admins
               '#95a5a6'  // Messages
            ],
            hoverOffset: 10,
            borderWidth: 0 // No border between segments
         }]
      },
      options: {
         responsive: true,
         maintainAspectRatio: false,
         plugins: {
            legend: {
               display: false,
            },
            tooltip: {
               callbacks: {
                  label: function(tooltipItem) {
                     let label = tooltipItem.label || '';
                     if (label) {
                        label += ': ';
                     }
                     const value = tooltipItem.raw;
                     if (tooltipItem.dataIndex < 2) {
                        label += 'Rs.' + value + '/-';
                     } else {
                        label += value;
                     }
                     return label;
                  }
               }
            }
         },
         onClick: (event, elements) => {
            if (elements.length > 0) {
               const chartElement = elements[0];
               const dataIndex = chartElement.index;
               const url = pageUrls[dataIndex];
               if (url) {
                  window.location.href = url;
               }
            }
         }
      }
   });
</script>

</body>
</html>
