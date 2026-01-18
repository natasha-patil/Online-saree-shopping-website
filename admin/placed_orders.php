<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

// Check if a specific date is selected
if(isset($_GET['order_date'])) {
   $selected_date = $_GET['order_date'];
   $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE DATE(placed_on) = ?");
   $select_orders->execute([$selected_date]);
} else {
   // If no date is selected, fetch all orders
   $select_orders = $conn->prepare("SELECT * FROM `orders`");
   $select_orders->execute();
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

</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- placed orders section starts  -->

<section class="placed-orders">

   <h1 class="heading">Placed Orders</h1>

   <!-- Date Picker Form -->
  <!-- Date Picker Form -->
<form action="" method="GET" class="date-filter-form">
    <label for="order_date" class="filter-label">Select Date : </label>
    <div class="date-picker-container">
        <input type="date" id="order_date" name="order_date" class="date-picker">
        <input type="submit" value="Filter" class="filter-button">
    </div>
</form>


<div class="box-container">
    <!-- Orders will be displayed here -->
</div>



   <div class="box-container">

   <?php
      if($select_orders->rowCount() > 0){
         while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p>User ID: <span><?= $fetch_orders['user_id']; ?></span></p>
      <p>Placed On: <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>Name: <span><?= $fetch_orders['name']; ?></span></p>
      <p>Email: <span><?= $fetch_orders['email']; ?></span></p>
      <p>Number: <span><?= $fetch_orders['number']; ?></span></p>
      <p>Address: <span><?= $fetch_orders['address']; ?></span></p>
      <p>Total Products: <span><?= $fetch_orders['total_products']; ?></span></p>
      <p>Total Price: <span>₹<?= $fetch_orders['total_price']; ?>/-</span></p>
      <p>Payment Method: <span><?= $fetch_orders['method']; ?></span></p>
      <form action="" method="POST">
         <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
         <select name="payment_status" class="drop-down">
            <option value="" selected disabled><?= $fetch_orders['payment_status']; ?></option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
         </select>
         <div class="flex-btn">
            <input type="submit" value="Update" class="btn" name="update_payment">
            <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order?');">Delete</a>
         </div>
      </form>
   </div>
   <?php
         }
      } else {
         echo '<p class="empty">No orders placed on selected date!</p>';
      }
   ?>

   </div>

</section>

<!-- placed orders section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>
